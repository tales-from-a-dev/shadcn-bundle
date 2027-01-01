# Buttons

By default, `SubmitType` is displayed as a primary button, and `ButtonType` and `ResetType` as outlined buttons. The `button_variant` and `button_size` options give them another style of the [shadcn/ui button](https://ui.shadcn.com/docs/components/base/button):

```php
$builder
    ->add('save', SubmitType::class)
    ->add('delete', SubmitType::class, [
        'button_variant' => 'destructive',
        'button_size' => 'sm',
    ])
;
```

![Variants and sizes](screenshots/buttons.png)

## Options

### `button_variant`

**type**: `string` or `null` **default**: `null`

One of `default` (primary), `outline`, `secondary`, `ghost`, `destructive` or `link`. With `null`, the style depends on the type of the button, see also [form flows](#form-flows).

### `button_size`

**type**: `string` **default**: `default`

One of `xs`, `sm`, `default`, `lg` or `icon`. `icon` is a square button, for an icon without text. Give it a name for screen readers:

```php
$builder->add('search', SubmitType::class, [
    'label' => '<svg aria-hidden="true">...</svg>',
    'label_html' => true,
    'button_size' => 'icon',
    'attr' => ['aria-label' => 'Search'],
]);
```

Both options can also be set in a template:

```twig
{{ form_widget(form.delete, {button_variant: 'destructive'}) }}
```

## Form flows

The buttons of a [form flow](https://symfony.com/doc/current/form/form_flow.html) have their own default variant: `outline` for `PreviousFlowType` and `ghost` for `ResetFlowType`. `NextFlowType` and `FinishFlowType` are primary, like `SubmitType`. Use `button_variant` to change them.

`NavigatorFlowType` displays its buttons on one row. Its `attr` classes go on this row, for example to align the buttons to the end:

```php
$builder->add('navigator', NavigatorFlowType::class, [
    'attr' => ['class' => 'justify-end'],
]);
```

## Customization

Each variant and each size has its own block, see the [class blocks list](theme_customization.md#class-blocks-list). `class_submit` and `class_button` only style the buttons without `button_variant`.
