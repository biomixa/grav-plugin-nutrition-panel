# Nutrition Panel Plugin

The **Nutrition Panel** plugin for [Grav CMS](https://getgrav.org) adds nutrition
facts to recipe pages. You type the numbers once, in the page header or in Admin.
Visitors get an HTML table with percent Daily Values, and your theme can use the
same numbers as schema.org data.

Tested with Grav 1.7.53.12 and 2.2.45 on PHP 8.3. Needs PHP 8.1 or later.

## Installation

Unpack the [latest release](https://github.com/biomixa/grav-plugin-nutrition-panel/releases)
to `user/plugins/nutrition-panel`. The folder name must be `nutrition-panel`.

## Add the numbers

In a page header:

```yaml
title: Lentil soup
nutrition:
  basis: recipe
  serving: 1 bowl (250 g)
  servings: 4
  calories: 840
  fat: 31.2
  sodium: 2300
  fiber: 40
```

`basis: recipe` means the numbers are for the whole recipe, and the plugin divides
them by `servings`. Without it, the numbers are taken as one serving. Recipe totals
without a number of servings print nothing, because the result would be wrong.

Other keys: `saturatedfat`, `transfat`, `cholesterol`, `carbohydrate`, `sugars`,
`addedsugars`, `protein`, `vitamind`, `calcium`, `iron`, `potassium`. Sodium,
cholesterol, calcium, iron and potassium are in mg, vitamin D in mcg, the rest in g.

In Admin, choose the page type **Nutrition-recipe** to get a Nutrition tab with
these fields. Its template extends `partials/base.html.twig` and prints the content,
the table and the schema.org data.

## Use it in your own template

```twig
{{ nutrition_panel() }}
{{ nutrition_panel(page, 'Per bowl') }}

{% set data = nutrition_schema() %}
```

`nutrition_schema()` returns a `NutritionInformation` array to put under `nutrition`
in your Recipe data, or `null` if the page has no numbers. To change the table, copy
`templates/partials/nutrition-panel.html.twig` into your theme.

## Configuration

```yaml
enabled: true
built_in_css: true
```

The stylesheet is loaded only on pages that have nutrition data. The plugin has no
JavaScript and does not contact any server.

## Good to know

- Daily Values are the US ones for adults and children 4 and older
  (21 CFR 101.9). Protein has no percent, because the rule bases it on an amount
  corrected for protein quality.
- This is for recipes and blog posts. It is not a package label and does not follow
  the FDA layout or rounding steps for labels.

Made by [BIOMIXA](https://biomixa.com/) with AI assistance. MIT license.
