# Getting started

## Prerequisites

This bundle requires **PHP 8.1+**, **Symfony 6.4+** and **Tailwind CSS 4**.

The theme uses the CSS variables of shadcn/ui (`--primary`, `--input`, `--ring`, `--destructive`...). If your project does not define them yet, copy the CSS from the [installation guide of the Shadcn kit](https://ux.symfony.com/toolkit/kits/shadcn) or from the [manual installation of shadcn/ui](https://ui.shadcn.com/docs/installation/manual).

## Installation

```bash
composer require tales-from-a-dev/shadcn-bundle
```

### Register the bundles

If you are using Symfony Flex, this is done automatically. Otherwise, add the following lines to `config/bundles.php`:

```php
// config/bundles.php

return [
    // ...
    TalesFromADev\Twig\Extra\Tailwind\Bridge\Symfony\Bundle\TalesFromADevTwigExtraTailwindBundle::class => ['all' => true],
    TalesFromADev\ShadcnBundle\TalesFromADevShadcnBundle::class => ['all' => true],
];
```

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
        {{ form_row(form.name) }}
        {{ form_row(form.email) }}
    </div>
{{ form_end(form) }}
```

The label of a required field has a `required` class. The theme does not style it, so that you can choose how to mark these fields.

## SwitchType

`SwitchType` behaves like `CheckboxType`, accepts the same options, and is displayed as a [switch](https://ui.shadcn.com/docs/components/switch):

```php
namespace App\Form;

use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use TalesFromADev\ShadcnBundle\Form\Type\SwitchType;

class NotificationType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('newsletter', SwitchType::class, [
                'required' => false,
                'help' => 'Receive one email per month.',
            ])
        ;
    }
}
```

Next: [customize the theme](theme_customization.md).
