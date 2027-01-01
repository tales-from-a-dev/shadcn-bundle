# Custom form types

This bundle provides the following form types:

* [CardChoiceType](#cardchoicetype)
* [SwitchType](#switchtype)
* [ToggleGroupType](#togglegrouptype)

## CardChoiceType

`CardChoiceType` behaves like an expanded `ChoiceType` and displays each choice as a [choice card](https://ui.shadcn.com/docs/components/radio-group#choice-card). It renders radio buttons, or checkboxes when the `multiple` option is `true`:

```php
namespace App\Form;

use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use TalesFromADev\ShadcnBundle\Form\Type\CardChoiceType;

class OrderType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('delivery', CardChoiceType::class, [
                'choices' => [
                    'Standard' => 'standard',
                    'Express' => 'express',
                ],
                'choice_help' => [
                    'Standard' => 'Delivered in 3 to 5 days',
                    'Express' => 'Delivered tomorrow',
                ],
                'attr' => ['class' => 'sm:grid-cols-2'], // one card per row by default
            ])
        ;
    }
}
```

It accepts the options of `ChoiceType`, except that `expanded` is always `true`.

### `choice_help`

**type**: `array`, `callable`, `string`, `PropertyPath` or `null` **default**: `null`

The text displayed under the label of each choice. It is translated like the label, and `help_html` applies to it. Use an array with the same keys as `choices`, a property path, or a callable that returns the text, or `null` for none:

```php
$builder->add('plan', CardChoiceType::class, [
    'choices' => $plans,
    'choice_label' => 'name',
    'choice_help' => fn (Plan $plan, int|string $key, string $value): ?string => $plan->getDescription(),
]);
```

A string is always read as a property path, so pass a static method or a function as `Plan::describe(...)` and not as `'App\Plan::describe'`.

> [!WARNING]
> `help_html` applies to the help of the field and to the text of every choice. When it is `true`, escape the texts that come from your users.

This is the `choice_help` option added to `ChoiceType` in Symfony 8.2. `CardChoiceType` also provides it on lower versions, with two differences: the `ChoiceList::help()` wrapper does not exist, and property paths ignore the `framework.property_access` configuration.

## SwitchType

`SwitchType` behaves like `CheckboxType`, accepts the same options, and is displayed as a [switch](https://ui.shadcn.com/docs/components/switch):

```php
$builder->add('newsletter', SwitchType::class, [
    'required' => false,
    'help' => 'Receive one email per month.',
]);
```

## ToggleGroupType

`ToggleGroupType` behaves like an expanded `ChoiceType` and displays its choices as a row of connected buttons, based on the [toggle group](https://ui.shadcn.com/docs/components/toggle-group). It suits a few short choices. It renders radio buttons, or checkboxes when the `multiple` option is `true`:

```php
$builder->add('period', ToggleGroupType::class, [
    'choices' => [
        'Day' => 'day',
        'Week' => 'week',
        'Month' => 'month',
    ],
]);
```

It accepts the options of `ChoiceType`, except that `expanded` is always `true` and that `choice_help` is not available, since a button has no room for it.

To display icons, return their HTML from `choice_label` and give each choice an accessible name. `label_html` disables the escaping of the labels, so never use it with a text you do not trust:

```php
$builder->add('alignment', ToggleGroupType::class, [
    'choices' => ['Left' => 'left', 'Right' => 'right'],
    'choice_label' => fn (string $choice): string => $this->icons[$choice], // '<svg>...</svg>'
    'choice_translation_domain' => false,
    'choice_attr' => fn (string $choice, string $key): array => ['aria-label' => $key],
    'label_html' => true,
]);
```
