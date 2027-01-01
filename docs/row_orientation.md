# Row orientation

By default, the label, the control, the help and the errors of a field are stacked. The `row_orientation` option puts the label, the help and the errors beside the control instead, based on the [responsive layout](https://ui.shadcn.com/docs/components/base/field#responsive-layout) of shadcn/ui:

```php
$builder->add('name', TextType::class, [
    'help' => 'Provide your full name for identification.',
    'row_orientation' => 'responsive',
]);
```

The fields inherit the option from their parent, so set it on the form to change all its rows. A field can still override it:

```php
public function configureOptions(OptionsResolver $resolver): void
{
    $resolver->setDefaults([
        'row_orientation' => 'responsive',
    ]);
}
```

| Wide container                                | Narrow container                                       |
|-----------------------------------------------|--------------------------------------------------------|
| ![Wide container](screenshots/responsive.png) | ![Narrow container](screenshots/responsive_narrow.png) |

## Options

### `row_orientation`

**type**: `string` or `null` **default**: `null`

* `vertical`: the elements are stacked
* `horizontal`: the label is always beside the control
* `responsive`: the elements are stacked, then the label moves beside the control when the container of the fields is at least 28rem wide
* `null`: same as the parent, or `vertical` without parent

You can also set it in a template, for one row only:

```twig
{{ form_row(form.name, {row_orientation: 'responsive'}) }}
```

## Limits

These rows keep their own layout:

* compound fields, like expanded choices, dates with separate selects or the ranges of `BoundsType`. The fields of a sub-form or a collection follow the option.
* checkboxes, radios, switches and buttons
* fields without label (`'label' => false`)

The `responsive` orientation depends on the width of the closest `@container/field-group`, and not on the screen. `form(form)` and `form_widget(form)` add it. If you call `form_row()` for each field, add it to your own container, otherwise the rows stay stacked:

```twig
<div class="@container/field-group flex flex-col gap-5">
    {{ form_row(form.name) }}
    {{ form_row(form.email) }}
</div>
```

## Customization

The label and the control each take half of the row. To change it for all your forms, override the `class_row_responsive_content` or `class_row_horizontal_content` block, see [Overriding CSS classes](theme_customization.md#overriding-css-classes).
