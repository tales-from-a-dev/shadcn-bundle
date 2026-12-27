# Getting started

## Prerequisites

This bundle requires **PHP 8.1+**, **Symfony 6.4+** and **Tailwind CSS 4**.

The theme uses the CSS variables of shadcn/ui (`--primary`, `--input`, `--ring`, `--destructive`...). If your project does not define them yet, copy the CSS from the [installation guide of the Shadcn kit](https://ux.symfony.com/toolkit/kits/shadcn) or from the [manual installation of shadcn/ui](https://ui.shadcn.com/docs/installation/manual).

## Installation

```bash
composer require tales-from-a-dev/shadcn-bundle
```

Symfony Flex asks whether to execute the contrib recipes of this bundle and of `tales-from-a-dev/twig-tailwind-extra`. If you accept them, it does the next three steps for you and you only have to [build your CSS](#build-your-css). If you refuse them, install with `--no-interaction` or do not use Flex, follow all the steps.

### Register the bundles

Add the following lines to `config/bundles.php`:

```php
// config/bundles.php

return [
    // ...
    TalesFromADev\Twig\Extra\Tailwind\Bridge\Symfony\Bundle\TalesFromADevTwigExtraTailwindBundle::class => ['all' => true],
    TalesFromADev\ShadcnBundle\TalesFromADevShadcnBundle::class => ['all' => true],
];
```

The `Unknown "tailwind_merge" filter` error means that `TalesFromADevTwigExtraTailwindBundle` is not registered.

### Configure Tailwind CSS

Tailwind CSS does not scan the `vendor` directory. Add the templates of the bundle to its sources:

```css
/* assets/styles/app.css */

@source "../../vendor/tales-from-a-dev/shadcn-bundle/templates/**/*.html.twig";
```

If your project has no `assets/styles/app.css` file, Symfony Flex displays this line instead of adding it. Copy it to your own CSS file and adapt the path.

### Configure Twig

Add the form theme to your Twig configuration:

```yaml
# config/packages/twig.yaml

twig:
    # ...
    form_themes:
        - '@TalesFromADevShadcn/form/default.html.twig'
```

### Build your CSS

Build your CSS, for example with `php bin/console tailwind:build` if you use the [Tailwind bundle](https://symfony.com/bundles/TailwindBundle/current/index.html).

## Usage

Render your forms as usual:

```twig
{{ form(form) }}
```

`form(form)` and `form_widget(form)` put the fields in a container that sets the space between them. The rows have no margin of their own, so if you call `form_row()` for each field, wrap them in your own container:

```twig
{{ form_start(form) }}
    <div class="flex flex-col gap-5">
        {{ form_row(form.name) }}
        {{ form_row(form.email) }}
    </div>
{{ form_end(form) }}
```

The label of a required field has a `required` class. The theme does not style it, so that you can choose how to mark these fields.

Next: [customize the theme](theme_customization.md), add [addons to your inputs](input_addons.md) or use the [custom form types](custom_form_types.md).
