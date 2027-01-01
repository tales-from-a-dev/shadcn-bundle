<?php

declare(strict_types=1);

use Symfony\Component\Form\FormError;
use Symfony\Component\Form\Forms;
use TalesFromADev\ShadcnBundle\Form\Extension\AddonTypeExtension;
use TalesFromADev\ShadcnBundle\Form\Extension\ButtonVariantTypeExtension;
use TalesFromADev\ShadcnBundle\Form\Extension\RowOrientationTypeExtension;
use TalesFromADev\ShadcnBundle\Tests\Fixtures\ButtonDemoType;
use TalesFromADev\ShadcnBundle\Tests\Fixtures\DemoType;
use TalesFromADev\ShadcnBundle\Tests\Fixtures\FormRendererFactory;
use TalesFromADev\ShadcnBundle\Tests\Fixtures\ResponsiveDemoType;

require dirname(__DIR__, 2).'/vendor/autoload.php';

Locale::setDefault('en');

$errors = [
    'This value should not be blank.' => ['name', 'website', 'bio', 'seats', 'budget', 'discount', 'start', 'interests'],
    'This value is not a valid email address.' => ['email'],
    'The selected choice is invalid.' => ['plan', 'support', 'billing', 'period', 'channels', 'color'],
    'This value should be greater than 50.' => ['volume'],
    'Please select a file.' => ['avatar'],
    'Please enter a valid date.' => ['birthday', 'meeting', 'week'],
    'Please enter a valid time.' => ['reminder', 'duration'],
    'You must add at least two guests.' => ['guests'],
    'This value should be true.' => ['newsletter', 'public', 'terms'],
];

$factory = Forms::createFormFactoryBuilder()->addTypeExtensions([new AddonTypeExtension(), new ButtonVariantTypeExtension(), new RowOrientationTypeExtension()])->getFormFactory();
$form = $factory->createNamed('demo', DemoType::class);

$formWithErrors = $factory->createNamed('demo', DemoType::class);
$formWithErrors->submit(['email' => 'invalid', 'color' => '#e11d48', 'volume' => '40', 'guests' => ['guest@example.com']]);
foreach ($errors as $message => $fields) {
    foreach ($fields as $field) {
        $formWithErrors->get($field)->addError(new FormError($message));
    }
}
$formWithErrors->get('password')->get('first')->addError(new FormError('This value is too short.'));
$formWithErrors->get('password')->get('first')->addError(new FormError('This value should contain a digit.'));

$formWithErrors->addError(new FormError('Your changes could not be saved. Check the fields below.'));

if (!is_dir(__DIR__.'/build')) {
    mkdir(__DIR__.'/build');
}
$demos = [
    'demo' => $form,
    'demo_error' => $formWithErrors,
    'demo_responsive' => $factory->createNamed('demo', ResponsiveDemoType::class),
    'demo_buttons' => $factory->createNamed('demo', ButtonDemoType::class),
];
foreach ($demos as $name => $demo) {
    $width = 'demo_buttons' === $name ? 'max-w-xl' : 'max-w-lg';
    $html = FormRendererFactory::create()->renderBlock($demo->createView(), 'form');

    file_put_contents(sprintf('%s/build/%s.html', __DIR__, $name), <<<HTML
        <!DOCTYPE html>
        <html lang="en">
            <head>
                <meta charset="utf-8">
                <title>shadcn/ui form theme</title>
                <link rel="stylesheet" href="../node_modules/inter-ui/inter.css">
                <link rel="stylesheet" href="theme.css">
            </head>
            <body>
                <main class="mx-auto w-full {$width} px-6 py-8">{$html}</main>
            </body>
        </html>

        HTML);
}
