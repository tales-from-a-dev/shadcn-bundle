# Input addons

The `addon_start` and `addon_end` options display a text or an icon inside the border of an input, based on the [input group](https://ui.shadcn.com/docs/components/input-group):

```php
$builder
    ->add('website', TextType::class, [
        'addon_start' => 'https://',
    ])
    ->add('weight', NumberType::class, [
        'addon_end' => 'kg',
    ])
;
```

They are available on `TextType`, `IntegerType`, `NumberType` and the types based on `TextType`, like `EmailType` or `PasswordType`. `ColorType`, `RangeType` and `TextareaType` do not support them and throw an exception. `MoneyType` and `PercentType` already display their symbol this way.

An addon is only decorative: it is not part of the submitted value, and screen readers do not link it to the input. When it matters, repeat it in the label or the help.

## Options

### `addon_start` and `addon_end`

**type**: `string`, `TranslatableInterface` or `null` **default**: `null`

The content displayed before and after the input. It is translated with the `translation_domain` of the field.

### `addon_html`

**type**: `boolean` **default**: `false`

Set it to `true` to use HTML in the addons, for example to display an icon. It disables their escaping, so never use it with a text you do not trust:

```php
$builder->add('query', SearchType::class, [
    'addon_start' => '<svg aria-hidden="true">...</svg>',
    'addon_html' => true,
]);
```

## Customization

The classes of the `attr` option go on the group, which draws the border. See the [class blocks list](theme_customization.md#class-blocks-list) to change the classes of the group and its addons for all your forms.
