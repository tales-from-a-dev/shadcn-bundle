# Getting started

## Prerequisites

This bundle requires **PHP 8.1+**, **Symfony 6.4+** and **Tailwind CSS 4.1+**.

The theme uses the CSS variables of shadcn/ui (`--primary`, `--input`, `--ring`, `--destructive`...). If your project does not define them yet, copy the CSS from the [installation guide of the Shadcn kit](https://ux.symfony.com/toolkit/kits/shadcn) or from the [manual installation of shadcn/ui](https://ui.shadcn.com/docs/installation/manual).

## Installation

```bash
composer require tales-from-a-dev/shadcn-bundle
```

### Register the bundles

Symfony Flex does this automatically if you accept the contrib recipe of `tales-from-a-dev/twig-tailwind-extra`. If you refuse it, install with `--no-interaction` or do not use Flex, add the missing lines to `config/bundles.php`:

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

### Configure Twig

Add the form theme to your Twig configuration:

```yaml
# config/packages/twig.yaml

twig:
    # ...
    form_themes:
        - '@TalesFromADevShadcn/form/default.html.twig'
```

Then build your CSS, for example with `php bin/console tailwind:build` if you use the [Tailwind bundle](https://symfony.com/bundles/TailwindBundle/current/index.html).

## Usage

Render your forms as usual:

```twig
{{ form(form) }}
```

`form(form)` and `form_widget(form)` put the fields in a container that sets the space between them. The rows have no margin of their own, so if you call `form_row()` for each field, wrap them in your own container:

```twig
{{ form_start(form) }}
    <div class="flex flex-col gap-5">
        {{ form_errors(form) }}
        {{ form_row(form.name) }}
        {{ form_row(form.email) }}
    </div>
{{ form_end(form) }}
```

`form_errors(form)` displays the errors of the form itself, like invalid credentials, in an [alert](https://ui.shadcn.com/docs/components/base/alert). `form(form)` and `form_widget(form)` already call it.

The label of a required field has a `required` class. The theme does not style it, so that you can choose how to mark these fields.

Next: [customize the theme](theme_customization.md), add [addons to your inputs](input_addons.md), put the [labels beside the fields](row_orientation.md), change the [style of your buttons](buttons.md) or use the [custom form types](custom_form_types.md).
