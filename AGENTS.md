# AGENTS.md

This file provides guidance to coding agents when working with code in this repository.

Symfony bundle providing a Twig form theme for shadcn/ui (Nova style) and Tailwind CSS 4.1+.

## Commands

```bash
composer install
composer cs        # php-cs-fixer, dry run
composer cs:fix
composer test -- --no-coverage
composer test -- --no-coverage --filter testRowDisabled
composer test -- --no-coverage tests/FormLayout/RowLayoutTest.php
```

Use `--no-coverage`: `phpunit.xml.dist` enables coverage reports and `failOnWarning`, so a plain `composer test` can fail without a coverage driver.

CI runs `composer cs` on PHP 8.1, the PHPUnit tests on PHP 8.1 to 8.6 with Symfony 6.4, 7.4 and 8.2, and the browser tests. Code must stay compatible with PHP 8.1 and Symfony 6.4.

The `all tests passed` job of the CI fails unless every other job succeeded: add any new job to its `needs`.

## Architecture

Nearly everything lives in `templates/form/default.html.twig`. The bundle class only registers three form type extensions: `AddonTypeExtension` adds the `addon_*` options to the text and number inputs, `ButtonVariantTypeExtension` adds `button_variant` and `button_size` to the buttons, and `RowOrientationTypeExtension` adds `row_orientation` to every field. It has no configuration. There are three custom form types. `SwitchType` is a `CheckboxType` child with its own `switch_widget` block. `CardChoiceType` is an always expanded `ChoiceType` child: it adds a `card_choice_entry` block prefix to its children, so `card_choice_entry_widget` renders the whole card. `ToggleGroupType` works the same way with `toggle_group_entry`.

The theme `{% use %}`s Symfony's `form_div_layout.html.twig` and overrides its blocks. Two kinds of blocks coexist:

- **Rendering blocks** (`*_widget`, `form_label`, `form_row`...) build the markup and merge the classes into `attr`.
- **`class_*` blocks** hold only Tailwind class strings. They are the public customization API, with the `icon_*` blocks. Never hardcode a class in a rendering block, and treat renaming or removing one of these blocks as a BC break. The list in `docs/theme_customization.md` must be kept in sync.

Mechanics to know before editing the theme:

- Classes are combined as `(block('class_x') ~ ' ' ~ attr.class|default(''))|tailwind_merge`. The last class wins a conflict, so user classes go last.
- There are no `class_*_error` or `class_*_disabled` blocks. `widget_attributes` adds `aria-invalid="true"` when `valid` is false, and the `aria-invalid:` and `disabled:` variants do the rest. Compound widgets pass their `valid` variable down to their children.
- `form_row` does not delegate to the parent block, because the parent differs between Symfony 6.4 and 8. It renders a `<fieldset>` with a `<legend>` for compound fields and a `<div>` for the others. `checkbox_row` only sets `widget_first`, which puts the control before the label.
- `row_orientation` is inherited through the view variables and puts the label beside the control, except when `widget_first` is set. The label takes half of the row and the control keeps `w-full`, so that a width in the user classes still wins.
- `button_widget` builds the names of the `class_button_*` and `class_button_size_*` blocks from `button_variant` and `button_size`: a new value needs a block with the same name.
- `form_errors` displays an alert for the root form, and a plain message for its fields and sub-forms.
- An error on a sub-form or a collection must not color its valid children: `class_row_fieldset` colors the legend only, and `class_row_fieldset_single` colors the whole field for dates, ranges (`BoundsType`) and expanded choices.
- The selects of dates, times and weeks have no visible label: `label_as_attr` makes `widget_attributes` print it as `aria-label`.
- `form_widget_simple` delegates to `input_group_widget` when the field has an addon, which calls it back with `input_group` set to render the control. For these inputs, `money_widget` and `percent_widget`, the user classes go on the group, which draws the border, and not on the input.
- An input with `opacity` paints over its icon unless the icon is positioned, hence `relative` in the `class_*_icon` blocks.

## Tests

`tests/FormLayout/` extends `AbstractShadcnLayoutTestCase` (built on twig-bridge's `FormLayoutTestCase`, no kernel). Use XPath for the markup and `assertClasses()` for the classes that matter, not the full class string. `BundleTest` boots `TestKernel` to check the bundle wiring, and `ThemeOverrideTest` covers customization. Translated strings appear as `[trans]...[/trans]` because of `StubTranslator`.

`tests/Browser/` checks what XPath cannot, once the theme is compiled with Tailwind, in light and dark mode. `render.php` renders the cases to a static page and `theme.spec.js` runs the assertions on it with Playwright. Add a check there when a bug only shows in the browser.

```bash
cd tests/Browser
npm ci && npx playwright install --only-shell chromium
npm test
npm test -- -g "switch"
```

`npm run screenshots`, in the same directory, regenerates the images of `docs/screenshots/` from `DemoType`, `ResponsiveDemoType` and `ButtonDemoType`, with the errors listed in `demo.php`. It needs Firefox (`npx playwright install firefox`). Run it after a visible change of the theme. CI does not compare the images, but it does build the page.
