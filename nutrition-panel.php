<?php

namespace Grav\Plugin;

use Grav\Common\Plugin;
use Grav\Plugin\NutritionPanel\Nutrition;
use Twig\TwigFunction;

require_once __DIR__ . '/classes/Nutrition.php';

/**
 * Nutrition facts for recipe pages, read from the page header.
 */
class NutritionPanelPlugin extends Plugin
{
    public static function getSubscribedEvents(): array
    {
        return [
            'onPluginsInitialized' => ['onPluginsInitialized', 0],
            'onGetPageBlueprints'  => ['onGetPageBlueprints', 0],
        ];
    }

    public function onPluginsInitialized(): void
    {
        if ($this->isAdmin()) {
            return;
        }

        $this->enable([
            'onTwigTemplatePaths' => ['onTwigTemplatePaths', 0],
            'onTwigInitialized'   => ['onTwigInitialized', 0],
            'onTwigSiteVariables' => ['onTwigSiteVariables', 0],
        ]);
    }

    /** Makes the "Recipe with nutrition" page type available in the Admin. */
    public function onGetPageBlueprints($event): void
    {
        $event->types->scanBlueprints('plugin://nutrition-panel/blueprints');
    }

    public function onTwigTemplatePaths(): void
    {
        $this->grav['twig']->twig_paths[] = __DIR__ . '/templates';
    }

    public function onTwigInitialized(): void
    {
        $twig = $this->grav['twig']->twig();
        $twig->addFunction(new TwigFunction('nutrition_panel', [$this, 'panel'], ['is_safe' => ['html']]));
        $twig->addFunction(new TwigFunction('nutrition_schema', [$this, 'schema']));
    }

    public function onTwigSiteVariables(): void
    {
        // Only pages that have nutrition data need the stylesheet.
        if ($this->config->get('plugins.nutrition-panel.built_in_css') && $this->nutrition(null) !== null) {
            $this->grav['assets']->addCss('plugin://nutrition-panel/css/nutrition-panel.css');
        }
    }

    /** {{ nutrition_panel() }}, {{ nutrition_panel(some_page) }} */
    public function panel($page = null, ?string $caption = null): string
    {
        $nutrition = $this->nutrition($page);
        if ($nutrition === null || $nutrition->isEmpty()) {
            return '';
        }

        return $this->grav['twig']->processTemplate('partials/nutrition-panel.html.twig', [
            'nutrition' => $nutrition,
            'caption'   => $caption ?? 'Nutrition per serving',
        ]);
    }

    /** A schema.org NutritionInformation array, or null when there is no data. */
    public function schema($page = null): ?array
    {
        $nutrition = $this->nutrition($page);

        return $nutrition === null || $nutrition->isEmpty() ? null : $nutrition->toSchema();
    }

    private function nutrition($page): ?Nutrition
    {
        $page ??= $this->grav['page'];
        $values = $page ? ($page->header()->nutrition ?? null) : null;
        if (!is_array($values)) {
            return null;
        }

        $total = ($values['basis'] ?? 'serving') === 'recipe';
        if ($total && !(Nutrition::number($values['servings'] ?? null) > 0)) {
            // Recipe totals cannot be divided without a number of servings.
            return null;
        }

        return new Nutrition($values, $total);
    }
}
