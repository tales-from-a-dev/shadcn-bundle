import { readFileSync } from 'node:fs';
import { fileURLToPath } from 'node:url';
import { test as base, expect } from '@playwright/test';

const pagePath = new URL('./build/index.html', import.meta.url);
const stylesheetPath = fileURLToPath(new URL('./build/theme.css', import.meta.url));

const test = base.extend({
    theme: ['light', { option: true }],
    page: async ({ page, theme }, use) => {
        await page.goto(pagePath.href);
        await page.addStyleTag({ content: '*, ::before, ::after { transition: none !important; }' });
        await page.locator('html').evaluate((html, name) => html.classList.add(name), theme);
        await use(page);
    },
});

const field = (page, name, selector = 'input, select, textarea, button') => page.locator(`[data-case="${name}"]`).locator(selector);
const frame = (page, name) => field(page, name, ['money', 'percent', 'addons', 'bounds'].some((type) => name.startsWith(type)) ? '[data-slot="input-group"]' : undefined);
const style = (locator, property, pseudo) => locator.evaluate((element, [name, target]) => getComputedStyle(element, target)[name], [property, pseudo]);
const styles = (locator, property) => locator.evaluateAll((elements, name) => elements.map((element) => getComputedStyle(element)[name]), property);
const boxes = (locator) => locator.evaluateAll((elements) => elements.map((element) => element.getBoundingClientRect().toJSON()));

const contrastBetween = (page, ...images) => page.evaluate(async (sources) => {
    const [first, second] = await Promise.all(sources.map(async (source) => {
        const image = new Image();
        image.src = `data:image/png;base64,${source}`;
        await image.decode();
        const context = new OffscreenCanvas(image.width, image.height).getContext('2d');
        context.drawImage(image, 0, 0);

        return context.getImageData(0, 0, image.width, image.height).data;
    }));

    return first.reduce((max, value, index) => Math.max(max, Math.abs(value - second[index])), 0);
}, images.map((image) => image.toString('base64')));

for (const name of ['text', 'textarea', 'select', 'multiple', 'checkbox', 'radio', 'file', 'color', 'money', 'percent', 'addons']) {
    test(`${name} has a visible border`, async ({ page }) => {
        const control = frame(page, name);

        const border = await style(control, 'borderTopColor');

        await expect(control).toHaveCSS('border-top-width', '1px');
        await expect(control).not.toHaveCSS('background-color', border);
    });
}

for (const name of ['text', 'textarea', 'select', 'multiple', 'radios', 'checkboxes', 'cards', 'checkbox', 'radio', 'switch', 'file', 'color', 'money', 'percent', 'addons', 'date', 'time', 'datetime', 'interval', 'week', 'bounds']) {
    test(`${name} shows its error state on every control`, async ({ page }) => {
        const normal = await style(frame(page, name).first(), 'borderTopColor');

        const borders = await styles(frame(page, `${name}-error`), 'borderTopColor');
        const shadows = await styles(frame(page, `${name}-error`), 'boxShadow');

        expect(borders).not.toHaveLength(0);
        expect(borders).not.toContain(normal);
        expect(shadows.filter((shadow) => !shadow.includes('3px'))).toEqual([]);
    });
}

for (const name of ['text', 'radios', 'cards', 'toggles', 'checkbox', 'switch', 'range', 'date', 'interval', 'bounds']) {
    test(`${name} shows its label and message in the error color`, async ({ page }) => {
        const message = await style(field(page, `${name}-error`, '[role="alert"]'), 'color');

        const labels = await styles(field(page, `${name}-error`, 'label, legend'), 'color');

        expect(new Set(labels)).toEqual(new Set([message]));
        await expect(field(page, name, 'label, legend').first()).not.toHaveCSS('color', message);
    });
}

for (const name of ['form-error', 'form-errors']) {
    test(`${name} is a bordered alert above the fields`, async ({ page }) => {
        const alert = field(page, name, '[role="alert"]');
        const message = await style(field(page, 'text-error', '[role="alert"]'), 'color');

        const [[box], [icon], [description], [text]] = await Promise.all([alert, alert.locator('svg'), alert.locator('[data-slot="alert-description"]'), field(page, name)].map(boxes));

        await expect(alert).toHaveCSS('border-top-width', '1px');
        await expect(alert).toHaveCSS('color', message);
        expect(box.width).toBeCloseTo(text.width, 0);
        expect(box.bottom).toBeLessThan(text.top);
        expect(description.left).toBeCloseTo(icon.right + 8, 0);
        expect(description.right).toBeLessThan(box.right);
    });
}

test('an error on a collection does not color its valid entries', async ({ page }) => {
    const message = await style(field(page, 'collection-error', '[role="alert"]'), 'color');
    const text = await style(field(page, 'text'), 'color');

    await expect(field(page, 'collection-error', 'legend')).toHaveCSS('color', message);
    await expect(field(page, 'collection-error', 'label')).toHaveCSS('color', text);
    await expect(field(page, 'collection-error')).toHaveCSS('color', text);
});

for (const name of ['select', 'file', 'color', 'money', 'percent', 'addons', 'date', 'time', 'interval', 'week', 'date-single']) {
    test(`${name} is as high as a text input`, async ({ page }) => {
        const [text] = await boxes(field(page, 'text'));

        const controls = await boxes(frame(page, name));

        for (const control of controls) {
            expect(control.height).toBeCloseTo(text.height, 0);
        }
    });
}

for (const [name, count] of Object.entries({ date: 3, time: 3, interval: 3, week: 2 })) {
    test(`${name} is displayed on one row`, async ({ page }) => {
        const controls = await boxes(field(page, name));

        expect(controls).toHaveLength(count);
        expect(new Set(controls.map(({ top }) => top)).size).toBe(1);
    });
}

for (const name of ['interval', 'interval-invert']) {
    test(`${name} fills the width of its row`, async ({ page }) => {
        const [row] = await boxes(page.locator(`#form_${name}`));

        const controls = await boxes(field(page, name, 'input[type="number"]'));

        expect(controls).toHaveLength(3);
        expect(controls[0].left).toBeCloseTo(row.left, 0);
        expect(controls[2].right).toBeCloseTo(row.right, 0);
    });
}

test('bounds are side by side and fill the width of their row', async ({ page }) => {
    const [row] = await boxes(page.locator('#form_bounds'));

    const [from, to] = await boxes(field(page, 'bounds', '[data-slot="input-group"]'));

    expect(from.top).toBe(to.top);
    expect(from.width).toBeCloseTo(to.width, 0);
    expect(from.left).toBeCloseTo(row.left, 0);
    expect(to.right).toBeCloseTo(row.right, 0);
});

test('bounds are stacked in a narrow container', async ({ page }) => {
    await page.locator('[data-case="bounds"]').evaluate((element) => { element.style.width = '300px'; });

    const [from, to] = await boxes(field(page, 'bounds', '[data-slot="input-group"]'));

    expect(to.top).toBeGreaterThan(from.bottom);
    expect(to.width).toBeCloseTo(300, 0);
});

for (const { viewport, width, stacked } of [{ viewport: 375, width: 343, stacked: true }, { viewport: 1280, width: 464, stacked: false }]) {
    test(`datetime bounds have room for their value in a container of ${width}px`, async ({ page }) => {
        await page.setViewportSize({ width: viewport, height: 720 });
        await page.locator('[data-case="bounds-datetimes"]').evaluate((element, value) => { element.style.width = `${value}px`; }, width);
        const inputs = field(page, 'bounds-datetimes', 'input[type="datetime-local"]');

        const [from, to] = await boxes(inputs);
        const needed = await inputs.first().evaluate((input) => {
            input.style.width = 'max-content';

            return input.getBoundingClientRect().width;
        });

        expect(to.top > from.top).toBe(stacked);
        expect(from.width).toBeGreaterThanOrEqual(needed);
        expect(to.width).toBeGreaterThanOrEqual(needed);
    });
}

test('the error of a root range is above its fields', async ({ page }) => {
    const [error] = await boxes(field(page, 'bounds-root', '[role="alert"]'));

    const [from, to] = await boxes(field(page, 'bounds-root', '[data-slot="field"]'));

    expect(error.bottom).toBeLessThan(from.top);
    expect(from.top).toBe(to.top);
});

test('bounds made of several controls are stacked', async ({ page }) => {
    const [row] = await boxes(page.locator('#form_bounds-dates'));

    const [from, to] = await boxes(page.locator('#form_bounds-dates > fieldset'));

    expect(to.top).toBeGreaterThan(from.bottom);
    expect(from.width).toBeCloseTo(row.width, 0);
});

test('datetime separates its date and time rows', async ({ page }) => {
    const [date, time] = await boxes(page.locator('#form_datetime > div'));

    expect(time.top - date.bottom).toBeGreaterThanOrEqual(8);
});

test('no field overflows its container', async ({ page }) => {
    await page.setViewportSize({ width: 1000, height: 720 });

    const overflowing = await page.locator('[data-case]').evaluateAll((elements) => elements
        .filter((element) => element.scrollWidth > element.clientWidth)
        .map((element) => element.dataset.case));

    expect(overflowing).toEqual([]);
});

test('fields of a form are evenly separated', async ({ page }) => {
    const rows = await boxes(page.locator('#group > *'));

    const gaps = rows.slice(1).map((row, index) => Math.round(row.top - rows[index].bottom));

    expect(rows).toHaveLength(5);
    expect(new Set(gaps)).toEqual(new Set([20]));
});

for (const name of ['checkbox', 'radio', 'switch']) {
    test(`${name} is aligned with its label`, async ({ page }) => {
        const [control] = await boxes(field(page, name));
        const [label] = await boxes(field(page, name, 'label'));

        expect(label.left).toBeGreaterThan(control.right);
        expect(Math.abs((control.top + control.bottom) / 2 - (label.top + label.bottom) / 2)).toBeLessThanOrEqual(1);
    });
}

for (const name of ['checkbox', 'radio']) {
    for (const state of ['on', 'on-disabled']) {
        test(`${name}-${state} shows its icon`, async ({ page }) => {
            const container = field(page, `${name}-${state}`, `[data-slot^="${name}"]`);
            const withIcon = await container.screenshot();
            await container.locator('svg').evaluate((icon) => icon.remove());
            const withoutIcon = await container.screenshot();

            const contrast = await contrastBetween(page, withIcon, withoutIcon);

            expect(contrast).toBeGreaterThan(64);
        });
    }

    test(`${name} hides its icon when it is off`, async ({ page }) => {
        await expect(field(page, name, 'svg')).toHaveCSS('opacity', '0');
    });
}

for (const [direction, moves] of Object.entries({ ltr: 1, rtl: -1 })) {
    test(`switch moves its thumb when it is on in ${direction}`, async ({ page }) => {
        await page.locator('html').evaluate((html, dir) => { html.dir = dir; }, direction);
        const background = await style(field(page, 'switch'), 'backgroundColor');

        const off = await style(field(page, 'switch'), 'translate', '::before');
        const on = await style(field(page, 'switch-on'), 'translate', '::before');

        expect(off).toBe('none');
        expect(on).toBe(moves === 1 ? 'calc(100% - 2px)' : 'calc(-100% + 2px)');
        await expect(field(page, 'switch-on')).not.toHaveCSS('background-color', background);
    });
}

for (const [name, width] of Object.entries({ select: null, 'override-select-w-40': 160 })) {
    test(`${name} shows its icon inside the control`, async ({ page }) => {
        const [select] = await boxes(field(page, name));
        const [icon] = await boxes(field(page, name, 'svg'));

        expect(icon.left).toBeGreaterThan((select.left + select.right) / 2);
        expect(select.right - icon.right).toBeCloseTo(10, 0);
        expect(icon.top).toBeGreaterThan(select.top);
        expect(icon.bottom).toBeLessThan(select.bottom);
        if (width) {
            expect(select.width).toBe(width);
        }
    });
}

for (const name of ['text', 'textarea', 'select', 'checkbox', 'radio', 'switch', 'money']) {
    test(`${name} shows a ring on keyboard focus`, async ({ page }) => {
        const before = await style(frame(page, name), 'boxShadow');

        await field(page, name).focus();
        await page.keyboard.press('Shift');

        expect(before).not.toContain('3px');
        expect(await style(frame(page, name), 'boxShadow')).toContain('3px');
    });
}

for (const name of ['text', 'textarea', 'select', 'multiple', 'checkbox', 'radio', 'switch', 'file', 'color', 'range', 'money', 'percent', 'button', 'submit']) {
    test(`disabled ${name} looks disabled`, async ({ page }) => {
        await expect(frame(page, name)).toHaveCSS('opacity', '1');
        await expect(frame(page, `${name}-disabled`)).toHaveCSS('opacity', '0.5');
    });
}

for (const name of ['text', 'checkbox', 'switch', 'date', 'radios']) {
    test(`disabled ${name} has a disabled label`, async ({ page }) => {
        const opacities = await styles(field(page, `${name}-disabled`, 'label, legend'), 'opacity');

        expect(new Set(opacities)).toEqual(new Set(['0.5']));
    });
}

test('only the label of the disabled choice looks disabled', async ({ page }) => {
    const opacities = await styles(field(page, 'one-disabled-choice', 'label'), 'opacity');

    expect(opacities).toEqual(['0.5', '1']);
});

test('a selected card stands out, and shows a single ring on focus', async ({ page }) => {
    const card = field(page, 'cards-on', '[data-slot="field-label"]');
    const other = await style(card.last(), 'borderTopColor');

    await field(page, 'cards-on').first().focus();
    await page.keyboard.press('Shift');

    await expect(card.first()).not.toHaveCSS('border-top-color', other);
    expect(await style(card.first(), 'boxShadow')).toContain('3px');
    expect(await style(field(page, 'cards-on').first(), 'boxShadow')).not.toContain('3px');
});

test('an invalid card has a red border', async ({ page }) => {
    const normal = await style(field(page, 'cards', '[data-slot="field-label"]').first(), 'borderTopColor');

    const borders = await styles(field(page, 'cards-error', '[data-slot="field-label"]'), 'borderTopColor');

    expect(borders).toHaveLength(2);
    expect(borders).not.toContain(normal);
});

test('only the disabled card looks disabled', async ({ page }) => {
    const opacities = await styles(field(page, 'cards-one-disabled', '[data-slot="field-content"]'), 'opacity');
    const cursors = await styles(field(page, 'cards-one-disabled', '[data-slot="field-label"]'), 'cursor');

    expect(opacities).toEqual(['0.5', '1']);
    expect(cursors).toEqual(['not-allowed', 'pointer']);
});

test('a click on the description of a card selects it', async ({ page }) => {
    await field(page, 'cards', '[data-slot="field-description"]').click();

    await expect(field(page, 'cards').first()).toBeChecked();
});

test('every button variant has its own style', async ({ page }) => {
    const looks = await Promise.all(['default', 'outline', 'secondary', 'ghost', 'destructive', 'link'].map(async (variant) => {
        const button = field(page, `button-${variant}`);

        return [await style(button, 'backgroundColor'), await style(button, 'color'), await style(button, 'borderTopColor')].join(' ');
    }));

    expect(new Set(looks).size).toBe(looks.length);
});

for (const variant of ['default', 'outline', 'secondary', 'ghost', 'destructive']) {
    test(`button ${variant} changes on hover`, async ({ page }) => {
        const button = field(page, `button-${variant}`);
        const before = await style(button, 'backgroundColor');

        await button.hover();

        await expect(button).not.toHaveCSS('background-color', before);
    });
}

test('button link is underlined on hover', async ({ page }) => {
    const button = field(page, 'button-link');
    await expect(button).toHaveCSS('text-decoration-line', 'none');

    await button.hover();

    await expect(button).toHaveCSS('text-decoration-line', 'underline');
});

for (const [size, [height, radius, fontSize]] of Object.entries({ xs: ['24px', '8px', '12px'], sm: ['28px', '8px', '12.8px'], lg: ['36px', '10px', '14px'], icon: ['32px', '10px', '14px'] })) {
    test(`button size ${size} overrides the default size`, async ({ page }) => {
        const button = field(page, `button-size-${size}`);

        await expect(button).toHaveCSS('height', height);
        await expect(button).toHaveCSS('border-top-left-radius', radius);
        await expect(button).toHaveCSS('font-size', fontSize);
    });
}

test('an icon button is a square', async ({ page }) => {
    await expect(field(page, 'button-size-icon')).toHaveCSS('width', '32px');
});

test('the buttons of a form flow are on one row, and only one is primary', async ({ page }) => {
    const buttons = field(page, 'flow', 'button');
    const primary = await style(field(page, 'submit'), 'backgroundColor');

    const tops = (await boxes(buttons)).map(({ top }) => top);
    const backgrounds = await styles(buttons, 'backgroundColor');

    expect(tops).toHaveLength(3);
    expect(new Set(tops).size).toBe(1);
    expect(backgrounds.map((background) => background === primary)).toEqual([false, true, false]);
});

test('the buttons of a toggle group are connected', async ({ page }) => {
    const items = field(page, 'toggles', '[data-slot="toggle-group-item"]');

    const [first, second] = await boxes(items);

    expect(second.left).toBeCloseTo(first.right, 1);
    expect(second.top).toBe(first.top);
    await expect(items.first()).toHaveCSS('border-top-width', '1px');
    await expect(items.last()).toHaveCSS('border-left-width', '0px');
});

test('a selected toggle stands out, and shows its focus', async ({ page }) => {
    const items = field(page, 'toggles-on', '[data-slot="toggle-group-item"]');
    const other = await style(items.last(), 'backgroundColor');

    await field(page, 'toggles-on').first().focus();
    await page.keyboard.press('Shift');

    await expect(items.first()).not.toHaveCSS('background-color', other);
    expect(await style(items.first(), 'boxShadow')).toContain('3px');
    expect(await style(items.last(), 'boxShadow')).not.toContain('3px');
});

test('an invalid toggle group has a red border and ring', async ({ page }) => {
    const normal = await style(field(page, 'toggles', '[data-slot="toggle-group-item"]').first(), 'borderTopColor');

    const borders = await styles(field(page, 'toggles-error', '[data-slot="toggle-group-item"]'), 'borderTopColor');
    const shadow = await style(field(page, 'toggles-error', '[data-slot="toggle-group"]'), 'boxShadow');

    expect(borders).toHaveLength(2);
    expect(borders).not.toContain(normal);
    expect(shadow).toContain('3px');
});

test('only the disabled toggle looks disabled', async ({ page }) => {
    const opacities = await styles(field(page, 'toggles-one-disabled', '[data-slot="toggle-group-item"]'), 'opacity');

    expect(opacities).toEqual(['0.5', '1']);
});

test('toggles are selected with a click or the arrow keys', async ({ page }) => {
    const inputs = field(page, 'toggles');

    await field(page, 'toggles', '[data-slot="toggle-group-item"]').first().click();
    await expect(inputs.first()).toBeChecked();
    await page.keyboard.press('ArrowRight');

    await expect(inputs.last()).toBeChecked();
});

test('addons sit inside the border of the input', async ({ page }) => {
    const [group] = await boxes(field(page, 'addons', '[data-slot="input-group"]'));
    const [start, end] = await boxes(field(page, 'addons', '[data-slot="input-group-addon"]'));
    const [input] = await boxes(field(page, 'addons'));

    expect(start.left).toBeGreaterThanOrEqual(group.left);
    expect(input.left).toBeCloseTo(start.right, 1);
    expect(end.left).toBeCloseTo(input.right, 1);
    expect(end.right).toBeLessThanOrEqual(group.right);
});

test('the icon of an addon has the size of the other icons', async ({ page }) => {
    const [icon] = await boxes(field(page, 'addon-icon', 'svg'));

    expect([icon.width, icon.height]).toEqual([16, 16]);
});

for (const [name, labels] of Object.entries({ date: ['Month', 'Day', 'Year'], time: ['Hour', 'Minute', 'Second'], week: ['Year', 'Week'] })) {
    test(`every control of ${name} has an accessible name`, async ({ page }) => {
        const names = field(page, name);

        await expect(names).toHaveCount(labels.length);
        for (const [index, label] of labels.entries()) {
            await expect(names.nth(index)).toHaveAccessibleName(label);
        }
    });
}

for (const name of ['text', 'date-single', 'select', 'textarea']) {
    test(`${name} draws its native parts for the current theme`, async ({ page, theme }) => {
        await expect(field(page, name)).toHaveCSS('color-scheme', theme === 'dark' ? 'dark' : 'normal');
    });
}

test('color shows a usable swatch', async ({ page }) => {
    const height = await field(page, 'color').evaluate((element) => {
        const { paddingTop, paddingBottom } = getComputedStyle(element);

        return element.clientHeight - parseFloat(paddingTop) - parseFloat(paddingBottom);
    });

    expect(height).toBeGreaterThanOrEqual(20);
});

test('textarea follows its rows, or its content without rows', async ({ page }) => {
    const [oneRow] = await boxes(field(page, 'textarea-1-row'));
    const [empty] = await boxes(field(page, 'textarea'));
    const [tenRows] = await boxes(field(page, 'textarea-10-rows'));
    const [long] = await boxes(field(page, 'textarea-long'));

    expect(oneRow.height).toBeLessThan(empty.height);
    expect(tenRows.height).toBeGreaterThanOrEqual(200);
    expect(long.height).toBeGreaterThanOrEqual(200);
});

test('a label with links reads as a sentence', async ({ page }) => {
    const gap = await field(page, 'label-html', 'label').evaluate((label) => {
        const range = document.createRange();
        range.selectNodeContents(label.lastChild);

        return range.getBoundingClientRect().left - label.querySelector('a:last-of-type').getBoundingClientRect().right;
    });

    expect(Math.abs(gap)).toBeLessThan(1);
});

test('html in the help keeps the style of the help', async ({ page }) => {
    const help = field(page, 'help-html', '#form_help-html_help');

    await expect(help).toHaveText('Help');
    await expect(help.locator('li')).toHaveCSS('color', await style(help, 'color'));
    await expect(help).not.toHaveCSS('color', await style(field(page, 'help-html', 'label'), 'color'));
});

for (const [className, property] of Object.entries({
    'h-12': 'height',
    'rounded-none': 'borderTopLeftRadius',
    'border-transparent': 'borderTopColor',
    'bg-muted': 'backgroundColor',
    'px-8': 'paddingLeft',
    'w-40': 'width',
})) {
    test(`${className} overrides the theme`, async ({ page, theme }) => {
        test.skip(theme === 'dark' && className === 'bg-muted', 'The theme sets the dark background with its own variant');
        const expected = await page.locator('body').evaluate((body, [name, key]) => {
            const reference = document.createElement('div');
            reference.className = name;
            body.append(reference);

            return getComputedStyle(reference)[key];
        }, [className, property]);

        const actual = await style(field(page, `override-${className}`), property);

        expect(actual).toBe(expected);
    });
}

test('money applies the height to the whole group', async ({ page }) => {
    await expect(field(page, 'override-money-h-12', '[data-slot="input-group"]')).toHaveCSS('height', '48px');
    await expect(field(page, 'override-money-h-12')).toHaveCSS('height', '46px');
});

const sideBySideFields = ['text', 'textarea', 'select', 'multiple', 'file', 'color', 'range', 'money', 'addons'];
const rowBoxes = async (page, name, type) => {
    const row = field(page, name, `[data-slot="field"]:has(> [data-slot="field-content"] [for="${name}_${type}"])`);
    const [[outer], [content], [control]] = await Promise.all([boxes(row), boxes(row.locator('> [data-slot="field-content"]')), boxes(row.locator('> :last-child'))]);

    return { outer, content, control };
};

for (const name of ['responsive-wide', 'horizontal-narrow']) {
    for (const type of sideBySideFields) {
        test(`${type} is beside its label in ${name}`, async ({ page }) => {
            const { outer, content, control } = await rowBoxes(page, name, type);

            expect(content.width).toBeCloseTo(outer.width / 2, 0);
            expect(control.left).toBeCloseTo(content.right + 16, 0);
            expect(control.right).toBeCloseTo(outer.right, 0);
        });
    }
}

for (const type of sideBySideFields) {
    test(`${type} is under its label in responsive-narrow`, async ({ page }) => {
        const { outer, content, control } = await rowBoxes(page, 'responsive-narrow', type);

        expect(control.top).toBeGreaterThanOrEqual(content.bottom);
        expect(control.width).toBeCloseTo(outer.width, 0);
    });
}

for (const name of ['responsive-wide', 'responsive-narrow', 'horizontal-narrow']) {
    test(`long words stay in the label column in ${name}`, async ({ page }) => {
        const texts = field(page, name, `[data-slot="field-content"]:has([for="${name}_long"]) > *`);
        const { content } = await rowBoxes(page, name, 'long');

        const overflows = await texts.evaluateAll((elements) => elements.map((element) => element.scrollWidth - element.clientWidth));
        const rights = (await boxes(texts)).map(({ right }) => right);

        expect(overflows).toEqual([0, 0, 0]);
        expect(Math.max(...rights)).toBeLessThanOrEqual(content.right + 0.5);
    });
}

test('a width of the user wins in a responsive row', async ({ page }) => {
    await expect(field(page, 'responsive-wide', '#responsive-wide_custom')).toHaveCSS('width', '160px');
    await expect(field(page, 'responsive-narrow', '#responsive-narrow_custom')).toHaveCSS('width', '160px');
});

test('a long text does not widen a textarea beside its label', async ({ page }) => {
    await field(page, 'responsive-wide', 'textarea').fill('a'.repeat(300));

    const { outer, content, control } = await rowBoxes(page, 'responsive-wide', 'textarea');

    expect(content.width).toBeCloseTo(outer.width / 2, 0);
    expect(control.right).toBeCloseTo(outer.right, 0);
});

test('every class of the theme exists in the stylesheet', async ({ page }) => {
    const stylesheet = readFileSync(stylesheetPath, 'utf8');
    const markers = /^(peer|required|group\/[\w-]+)$/;

    const selectors = await page.locator('main').evaluate((main) => [
        ...new Set([...main.querySelectorAll('[class]')].flatMap((element) => [...element.classList])),
    ].map((name) => [name, `.${CSS.escape(name)}`]));
    const missing = selectors.filter(([name, selector]) => !markers.test(name) && !stylesheet.includes(selector)).map(([name]) => name);

    expect(selectors.length).toBeGreaterThan(50);
    expect(missing).toEqual([]);
});
