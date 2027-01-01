[![Tests](https://img.shields.io/github/actions/workflow/status/tales-from-a-dev/shadcn-bundle/ci.yml?label=tests&style=for-the-badge)](https://github.com/tales-from-a-dev/shadcn-bundle/actions/workflows/ci.yml)
![PHP Version](https://img.shields.io/badge/php->=8.1-4f5b93.svg?style=for-the-badge)
![Symfony Version](https://img.shields.io/badge/symfony->=6.4-000.svg?style=for-the-badge)
![Tailwind Version](https://img.shields.io/badge/tailwind->=4.1-00bcff.svg?style=for-the-badge)

# Shadcn bundle

This bundle provides a Symfony form theme for [shadcn/ui](https://ui.shadcn.com/). It renders native HTML form controls with the classes of the Nova style, the one used by the [Shadcn kit of Symfony UX Toolkit](https://ux.symfony.com/toolkit/kits/shadcn), and needs no JavaScript.

## Documentation

The bulk of the documentation is stored in the [`docs`](docs/index.md) directory of this bundle:

* [Getting started](docs/index.md#getting-started)
    * [Prerequisites](docs/index.md#prerequisites)
    * [Installation](docs/index.md#installation)
    * [Usage](docs/index.md#usage)
* [Theme customization](docs/theme_customization.md#theme-customization)
    * [Customizing one field](docs/theme_customization.md#customizing-one-field)
    * [Overriding CSS classes](docs/theme_customization.md#overriding-css-classes)
    * [Class blocks list](docs/theme_customization.md#class-blocks-list)
* [Input addons](docs/input_addons.md#input-addons)
* [Row orientation](docs/row_orientation.md#row-orientation)
* [Buttons](docs/buttons.md#buttons)
* [Custom form types](docs/custom_form_types.md#custom-form-types)
    * [CardChoiceType](docs/custom_form_types.md#cardchoicetype)
    * [SwitchType](docs/custom_form_types.md#switchtype)
    * [ToggleGroupType](docs/custom_form_types.md#togglegrouptype)

## Screenshots

| Default theme                                                    | Dark theme                                                    |
|------------------------------------------------------------------|---------------------------------------------------------------|
| ![Default theme](docs/screenshots/default.png)                   | ![Dark theme](docs/screenshots/dark.png)                      |
| ![Default theme with errors](docs/screenshots/default_error.png) | ![Dark theme with errors](docs/screenshots/dark_error.png)    |
| ![Responsive rows](docs/screenshots/responsive.png)              | ![Dark responsive rows](docs/screenshots/responsive_dark.png) |

## Contributing

`composer test` runs the PHPUnit tests. The browser tests check the styles once the theme is compiled with Tailwind CSS, in light and dark mode:

```bash
cd tests/Browser
npm ci && npx playwright install --only-shell chromium
npm test
```

After a visible change of the theme, run `npm run screenshots` in the same directory to update the images of the documentation from `DemoType`, `ResponsiveDemoType` and `ButtonDemoType`. It needs Firefox (`npx playwright install firefox`), the only browser where the filled part of a range is colored.

## Credits

* [Romain Monteil](https://github.com/ker0x)
* [All contributors](https://github.com/tales-from-a-dev/shadcn-bundle/graphs/contributors)

## License

This bundle is under the MIT license.  
For the whole copyright, see the [LICENSE](LICENSE) file distributed with this source code.
