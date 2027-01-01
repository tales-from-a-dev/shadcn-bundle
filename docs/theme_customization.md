# Theme customization

## Customizing one field

The classes of the `attr`, `label_attr`, `row_attr` and `help_attr` options are merged with those of the theme by [Twig Tailwind Extra](https://github.com/tales-from-a-dev/twig-tailwind-extra). Yours win in case of conflict:

```php
$builder->add('name', TextType::class, [
    'attr' => ['class' => 'h-12'], // replaces h-8
    'row_attr' => ['class' => 'gap-4'], // replaces gap-2
]);
```

The `attr` classes go on the element that draws the field:

* the control itself for inputs, selects, textareas, checkboxes, radios and switches
* the group that wraps the input for `MoneyType`, `PercentType` and the inputs with [addons](input_addons.md)
* the container for the types made of several controls, like expanded choices or dates with separate selects

A class with a variant only replaces a class with the same variant. For example, the theme sets `text-base md:text-sm` on inputs, so use `text-lg md:text-lg` to change the size on every screen.

## Overriding CSS classes

All the CSS classes are in `class_*` [Twig blocks](../templates/form/default.html.twig). To change them for all your forms, create a theme that contains only the blocks you want to replace:

```twig
{# templates/form/theme.html.twig #}

{% block class_input_text -%}
    h-10 w-full rounded-none border border-input px-3
{%- endblock %}
```

Then register it after the theme of the bundle:

```yaml
# config/packages/twig.yaml

twig:
    # ...
    form_themes:
        - '@TalesFromADevShadcn/form/default.html.twig'
        - 'form/theme.html.twig'
```

To change them for a single form, use the `form_theme` tag instead:

```twig
{% form_theme form 'form/theme.html.twig' %}

{{ form(form) }}
```

### Extending the default classes

A block replaces all the classes of the original one. To keep them and add yours, import the theme of the bundle with `use` and call `parent()`. Conflicts are resolved in favor of the last class:

```twig
{# templates/form/theme.html.twig #}

{% use '@TalesFromADevShadcn/form/default.html.twig' %}

{% block class_input_text -%}
    {{ parent() }} h-10 rounded-none
{%- endblock %}
```

### Invalid and disabled states

These states have no dedicated block. Invalid controls have an `aria-invalid="true"` attribute and disabled ones a `disabled` attribute, so style them with the `aria-invalid:` and `disabled:` variants. Rows have `data-invalid="true"` and `data-disabled="true"` attributes.

## Class blocks list

* Layout
  * class_field_group
  * class_row
  * class_row_checkbox (checkboxes, radios and switches)
  * class_row_checkbox_content (label, help and errors)
  * class_row_horizontal (`horizontal` [row orientation](row_orientation.md))
  * class_row_horizontal_content (label, help and errors)
  * class_row_responsive (`responsive` [row orientation](row_orientation.md))
  * class_row_responsive_content (label, help and errors)
  * class_row_fieldset (compound fields)
  * class_row_fieldset_single (added to class_row_fieldset for dates, ranges and expanded choices)
  * class_row_button
* Label
  * class_label
  * class_legend (label of a compound field)
* Input
  * class_input_text
  * class_input_file (defaults to class_input_text)
  * class_input_color (extends class_input_text)
  * class_input_range
  * class_textarea
  * class_textarea_rows (added to class_textarea when the `rows` attribute is set)
* Checkbox, radio and switch
  * class_input_checkbox
  * class_input_checkbox_container
  * class_input_checkbox_icon
  * class_input_radio
  * class_input_radio_container (defaults to class_input_checkbox_container)
  * class_input_radio_icon
  * class_input_switch
  * class_checkbox_group
  * class_radio_group
* Choice cards
  * class_card_choice_group
  * class_card_choice_entry
  * class_card_choice_content (label and description)
  * class_card_choice_label
  * class_card_choice_description
* Toggle group
  * class_toggle_group
  * class_toggle_group_entry
  * class_toggle_group_input (hides the native control)
* Select
  * class_select
  * class_select_multiple (added to class_select)
  * class_select_container
  * class_select_icon
* Input with addons, money and percent
  * class_input_group
  * class_input_group_control
  * class_addon
  * class_addon_start
  * class_addon_end
* Date and time
  * class_date_group (date, time and week)
  * class_datetime_group
  * class_dateinterval_group
  * class_dateinterval_row
  * class_bounds_group (`BoundsType`, Symfony 8.2+)
  * class_bounds_row
  * class_time_separator
  * class_week_separator (defaults to class_time_separator)
* Button
  * class_button_base (shared by all the buttons)
  * class_button (button and reset, extends class_button_base and class_button_outline)
  * class_submit (extends class_button_base and class_button_default)
  * class_button_default ([`button_variant`](buttons.md#button_variant) option, added to class_button_base)
  * class_button_outline
  * class_button_secondary
  * class_button_ghost
  * class_button_destructive
  * class_button_link
  * class_button_size_xs ([`button_size`](buttons.md#button_size) option, added to the variant)
  * class_button_size_sm
  * class_button_size_lg
  * class_button_size_icon
  * class_navigator_flow_group (buttons of a [form flow](buttons.md#form-flows))
  * class_navigator_flow_row
* Help and errors
  * class_help
  * class_error
  * class_error_list
  * class_alert (errors of the form itself)
  * class_alert_icon
  * class_alert_description

## Icons

The icons are inline SVG in the `icon_checkbox`, `icon_radio`, `icon_select` and `icon_alert` blocks. Override them the same way, and keep the matching `class_*_icon` block on your icon:

```twig
{% block icon_select -%}
    {{ ux_icon('lucide:chevrons-up-down', {class: block('class_select_icon')}) }}
{%- endblock %}
```
