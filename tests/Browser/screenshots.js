import { fileURLToPath } from 'node:url';
import { firefox } from '@playwright/test';

const screenshots = [
    { file: 'default.png', page: 'demo.html', colorScheme: 'light' },
    { file: 'default_error.png', page: 'demo_error.html', colorScheme: 'light' },
    { file: 'dark.png', page: 'demo.html', colorScheme: 'dark' },
    { file: 'dark_error.png', page: 'demo_error.html', colorScheme: 'dark' },
    { file: 'responsive.png', page: 'demo_responsive.html', colorScheme: 'light' },
    { file: 'responsive_dark.png', page: 'demo_responsive.html', colorScheme: 'dark' },
    { file: 'responsive_narrow.png', page: 'demo_responsive.html', colorScheme: 'light', width: 384 },
    { file: 'buttons.png', page: 'demo_buttons.html', colorScheme: 'light' },
];

const browser = await firefox.launch();
const page = await browser.newPage({ locale: 'en-US' });

for (const { file, page: name, colorScheme, width = 768 } of screenshots) {
    await page.setViewportSize({ width, height: 900 });
    await page.goto(new URL(`./build/${name}`, import.meta.url).href);
    await page.locator('html').evaluate(async (html, scheme) => {
        html.classList.add(scheme);
        await document.fonts.ready;
    }, colorScheme);
    await page.locator('main').screenshot({
        path: fileURLToPath(new URL(`../../docs/screenshots/${file}`, import.meta.url)),
        animations: 'disabled',
    });
}

await browser.close();
