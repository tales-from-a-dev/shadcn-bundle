# Custom form types

This bundle provides the following form types:

* [CardChoiceType](#cardchoicetype)
* [SwitchType](#switchtype)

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
                'choice_description' => [
                    'Standard' => 'Delivered in 3 to 5 days',
                    'Express' => 'Delivered tomorrow',
                ],
                'attr' => ['class' => 'sm:grid-cols-2'], // one card per row by default
            ])
        ;
    }
}
```

It accepts the options of `ChoiceType`, except that `expanded` is always `true`, and the following one:

### `choice_description`

**type**: `array`, `callable` or `null` **default**: `null`

The text displayed under the label of each choice. It is translated like the label. Use an array with the same keys as `choices`, or a callable that returns the description, or `null` for none:

```php
$builder->add('plan', CardChoiceType::class, [
    'choices' => $plans,
    'choice_label' => 'name',
    'choice_description' => fn (Plan $plan, int|string $key, string $value): ?string => $plan->getDescription(),
]);
```

With Symfony 8.2 or higher, a choice without description displays its `choice_help` instead.

## SwitchType

`SwitchType` behaves like `CheckboxType`, accepts the same options, and is displayed as a [switch](https://ui.shadcn.com/docs/components/switch):

```php
$builder->add('newsletter', SwitchType::class, [
    'required' => false,
    'help' => 'Receive one email per month.',
]);
```
