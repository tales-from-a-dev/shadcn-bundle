<?php

declare(strict_types=1);

use Symfony\Component\Form\Extension\Core\Type\BoundsType;
use Symfony\Component\Form\Extension\Core\Type\ButtonType;
use Symfony\Component\Form\Extension\Core\Type\CheckboxType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\CollectionType;
use Symfony\Component\Form\Extension\Core\Type\ColorType;
use Symfony\Component\Form\Extension\Core\Type\DateIntervalType;
use Symfony\Component\Form\Extension\Core\Type\DateTimeType;
use Symfony\Component\Form\Extension\Core\Type\DateType;
use Symfony\Component\Form\Extension\Core\Type\FileType;
use Symfony\Component\Form\Extension\Core\Type\FormType;
use Symfony\Component\Form\Extension\Core\Type\MoneyType;
use Symfony\Component\Form\Extension\Core\Type\PercentType;
use Symfony\Component\Form\Extension\Core\Type\RadioType;
use Symfony\Component\Form\Extension\Core\Type\RangeType;
use Symfony\Component\Form\Extension\Core\Type\RepeatedType;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\Extension\Core\Type\TimeType;
use Symfony\Component\Form\Extension\Core\Type\WeekType;
use Symfony\Component\Form\FormError;
use Symfony\Component\Form\Forms;
use TalesFromADev\ShadcnBundle\Form\Extension\AddonTypeExtension;
use TalesFromADev\ShadcnBundle\Form\Extension\ButtonVariantTypeExtension;
use TalesFromADev\ShadcnBundle\Form\Extension\RowOrientationTypeExtension;
use TalesFromADev\ShadcnBundle\Form\Type\CardChoiceType;
use TalesFromADev\ShadcnBundle\Form\Type\SwitchType;
use TalesFromADev\ShadcnBundle\Form\Type\ToggleGroupType;
use TalesFromADev\ShadcnBundle\Tests\Fixtures\FlowDemoType;
use TalesFromADev\ShadcnBundle\Tests\Fixtures\FormRendererFactory;

require dirname(__DIR__, 2).'/vendor/autoload.php';

Locale::setDefault('en');

$choices = ['choices' => ['One' => 1, 'Two' => 2]];

$fields = [
    'text' => [TextType::class],
    'textarea' => [TextareaType::class],
    'select' => [ChoiceType::class, $choices],
    'multiple' => [ChoiceType::class, ['multiple' => true] + $choices],
    'radios' => [ChoiceType::class, ['expanded' => true] + $choices],
    'checkboxes' => [ChoiceType::class, ['expanded' => true, 'multiple' => true] + $choices],
    'cards' => [CardChoiceType::class, ['choice_help' => ['One' => 'Description']] + $choices],
    'toggles' => [ToggleGroupType::class, $choices],
    'checkbox' => [CheckboxType::class],
    'radio' => [RadioType::class],
    'switch' => [SwitchType::class],
    'file' => [FileType::class],
    'color' => [ColorType::class],
    'range' => [RangeType::class],
    'money' => [MoneyType::class],
    'percent' => [PercentType::class],
    'addons' => [TextType::class, ['addon_start' => 'https://', 'addon_end' => '.com']],
    'date' => [DateType::class, ['widget' => 'choice']],
    'time' => [TimeType::class, ['widget' => 'choice', 'with_seconds' => true]],
    'datetime' => [DateTimeType::class, ['widget' => 'choice']],
    'interval' => [DateIntervalType::class, ['widget' => 'integer']],
    'week' => [WeekType::class, ['widget' => 'choice']],
    'bounds' => [BoundsType::class, ['type' => MoneyType::class]],
    'button' => [ButtonType::class],
    'submit' => [SubmitType::class],
];

$cases = [
    'bounds-datetimes' => [BoundsType::class, ['type' => DateTimeType::class]],
    'bounds-dates' => [BoundsType::class, ['type' => DateType::class, 'options' => ['widget' => 'choice']]],
    'date-single' => [DateType::class],
    'interval-invert' => [DateIntervalType::class, ['widget' => 'integer', 'with_invert' => true]],
    'help-html' => [TextType::class, ['help' => '<ul><li>Help</li></ul>', 'help_html' => true]],
    'label-html' => [CheckboxType::class, ['label' => 'I accept the <a href="#">terms</a>, and the <a href="#">policy</a>.', 'label_html' => true]],
    'collection-error' => [CollectionType::class, ['error_bubbling' => false, 'data' => ['valid']], 'Error message', ['valid']],
    'cards-on' => [CardChoiceType::class, ['data' => 1] + $choices],
    'cards-one-disabled' => [CardChoiceType::class, ['choice_attr' => ['One' => ['disabled' => true]]] + $choices],
    'toggles-on' => [ToggleGroupType::class, ['data' => 1] + $choices],
    'toggles-one-disabled' => [ToggleGroupType::class, ['choice_attr' => ['One' => ['disabled' => true]]] + $choices],
    'one-disabled-choice' => [ChoiceType::class, ['expanded' => true, 'choice_attr' => ['One' => ['disabled' => true]]] + $choices],
    'textarea-1-row' => [TextareaType::class, ['attr' => ['rows' => 1]]],
    'textarea-10-rows' => [TextareaType::class, ['attr' => ['rows' => 10]]],
    'textarea-long' => [TextareaType::class, ['data' => str_repeat("Line\n", 10)]],
    'override-select-w-40' => [ChoiceType::class, ['attr' => ['class' => 'w-40']] + $choices],
    'addon-icon' => [TextType::class, ['addon_start' => '<svg viewBox="0 0 24 24"></svg>', 'addon_html' => true]],
    'override-money-h-12' => [MoneyType::class, ['attr' => ['class' => 'h-12']]],
];
foreach (['checkbox' => CheckboxType::class, 'radio' => RadioType::class, 'switch' => SwitchType::class] as $name => $type) {
    $cases[$name.'-on'] = [$type, ['data' => true]];
    $cases[$name.'-on-disabled'] = [$type, ['data' => true, 'disabled' => true]];
}
foreach ($fields as $name => $field) {
    [$type, $options] = $field + [1 => []];
    $cases[$name] = [$type, $options];
    $cases[$name.'-disabled'] = [$type, ['disabled' => true] + $options];
    if (!in_array($type, [ButtonType::class, SubmitType::class], true)) {
        $cases[$name.'-error'] = [$type, $options, 'Error message'];
    }
}
foreach (['h-12', 'rounded-none', 'border-transparent', 'bg-muted', 'px-8', 'w-40'] as $class) {
    $cases['override-'.$class] = [TextType::class, ['attr' => ['class' => $class]]];
}

foreach (['default', 'outline', 'secondary', 'ghost', 'destructive', 'link'] as $variant) {
    $cases['button-'.$variant] = [ButtonType::class, ['button_variant' => $variant]];
}
foreach (['xs', 'sm', 'lg', 'icon'] as $size) {
    $cases['button-size-'.$size] = [ButtonType::class, ['button_size' => $size]];
}

$factory = Forms::createFormFactoryBuilder()->addTypeExtensions([new AddonTypeExtension(), new ButtonVariantTypeExtension(), new RowOrientationTypeExtension()])->getFormFactory();
$renderer = FormRendererFactory::create();
$html = '';
foreach ($cases as $name => $case) {
    [$type, $options, $error, $submitted] = $case + [1 => [], 2 => null, 3 => null];
    $form = $factory->createNamedBuilder('form')->add($name, $type, $options + ['label' => $name])->getForm();
    if (null !== $error) {
        $form->submit([$name => $submitted]);
        $form->get($name)->addError(new FormError($error));
    }

    $html .= sprintf('<div data-case="%s">%s</div>', $name, $renderer->searchAndRenderBlock($form->createView()[$name], 'row'));
}

$form = $factory->createNamedBuilder('group')
    ->add('first', TextType::class)
    ->add('password', RepeatedType::class)
    ->add('address', FormType::class)
    ->add('last', CheckboxType::class)
    ->getForm();
$form->get('address')->add('street', TextType::class)->add('city', TextType::class);
$html .= sprintf('<div data-case="group">%s</div>', $renderer->searchAndRenderBlock($form->createView(), 'widget'));

$flow = $factory->createNamed('flow', FlowDemoType::class, ['step' => 'second'])->getStepForm();
$html .= sprintf('<div data-case="flow">%s</div>', $renderer->searchAndRenderBlock($flow->createView(), 'widget'));

$form = $factory->createNamed('bounds-root', BoundsType::class);
$form->addError(new FormError('Error message'));
$html .= sprintf('<div data-case="bounds-root">%s</div>', $renderer->searchAndRenderBlock($form->createView(), 'widget'));

foreach (['form-error' => ['Error message'], 'form-errors' => ['First message', str_repeat('message', 100)]] as $name => $messages) {
    $form = $factory->createNamedBuilder($name)->add('text', TextType::class)->getForm();
    foreach ($messages as $message) {
        $form->addError(new FormError($message));
    }
    $html .= sprintf('<div data-case="%s">%s</div>', $name, $renderer->searchAndRenderBlock($form->createView(), 'widget'));
}

foreach (['responsive-wide' => ['responsive', 'w-[40rem]'], 'responsive-narrow' => ['responsive', 'w-80'], 'horizontal-narrow' => ['horizontal', 'w-80']] as $name => [$orientation, $width]) {
    $builder = $factory->createNamedBuilder($name, FormType::class, null, ['row_orientation' => $orientation]);
    foreach (['text', 'textarea', 'select', 'multiple', 'file', 'color', 'range', 'money', 'addons', 'radios', 'interval', 'switch'] as $field) {
        $builder->add($field, $fields[$field][0], ['help' => 'Help'] + ($fields[$field][1] ?? []));
    }
    $builder->add('custom', TextType::class, ['attr' => ['class' => 'w-40']]);
    $builder->add('long', TextType::class, ['label' => str_repeat('label', 15), 'help' => str_repeat('help', 20)]);
    $form = $builder->getForm();
    $form->get('long')->addError(new FormError(str_repeat('error', 15)));
    $html .= sprintf('<div data-case="%s" class="col-span-3 %s">%s</div>', $name, $width, $renderer->searchAndRenderBlock($form->createView(), 'widget'));
}

if (!is_dir(__DIR__.'/build')) {
    mkdir(__DIR__.'/build');
}
file_put_contents(__DIR__.'/build/index.html', <<<HTML
    <!DOCTYPE html>
    <html lang="en">
        <head>
            <meta charset="utf-8">
            <title>shadcn/ui form theme</title>
            <link rel="stylesheet" href="theme.css">
        </head>
        <body>
            <main class="grid grid-cols-3 gap-8 p-8">{$html}</main>
        </body>
    </html>

    HTML);
