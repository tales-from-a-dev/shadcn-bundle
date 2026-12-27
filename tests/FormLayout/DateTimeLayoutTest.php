<?php

declare(strict_types=1);

namespace TalesFromADev\ShadcnBundle\Tests\FormLayout;

use PHPUnit\Framework\Attributes\DataProvider;
use Symfony\Component\Form\Extension\Core\Type\BirthdayType;
use Symfony\Component\Form\Extension\Core\Type\DateIntervalType;
use Symfony\Component\Form\Extension\Core\Type\DateTimeType;
use Symfony\Component\Form\Extension\Core\Type\DateType;
use Symfony\Component\Form\Extension\Core\Type\TimeType;
use Symfony\Component\Form\Extension\Core\Type\WeekType;
use TalesFromADev\ShadcnBundle\Tests\AbstractShadcnLayoutTestCase;

final class DateTimeLayoutTest extends AbstractShadcnLayoutTestCase
{
    /**
     * @param class-string $type
     */
    #[DataProvider('provideTypes')]
    public function testSingleText(string $type, int $controls, string $inputType): void
    {
        $form = $this->factory->createNamed('name', $type, null, ['widget' => 'single_text']);

        $html = $this->renderWidget($form->createView());

        $this->assertMatchesXpath($html, \sprintf('/input[@type="%s"][@data-slot="input"]', $inputType));
        $this->assertClasses($html, '/input', ['h-8']);
    }

    /**
     * @param class-string $type
     */
    #[DataProvider('provideTypes')]
    public function testSeparateControls(string $type, int $controls): void
    {
        $form = $this->factory->createNamed('name', $type, null, ['widget' => 'choice']);

        $html = $this->renderWidget($form->createView());

        $this->assertMatchesXpath($html, \sprintf('/div[@id="name"][count(.//select[not(@aria-invalid)])=%d]', $controls));
    }

    /**
     * @param class-string $type
     */
    #[DataProvider('provideTypes')]
    public function testInvalidStateReachesEveryControl(string $type, int $controls): void
    {
        $form = $this->createInvalidForm($type, ['widget' => 'choice']);

        $html = $this->renderWidget($form->createView());

        $this->assertMatchesXpath($html, \sprintf('/div[count(.//select[@aria-invalid="true"])=%d]', $controls));
    }

    /**
     * @param class-string $type
     */
    #[DataProvider('provideTypes')]
    public function testDisabledStateReachesEveryControl(string $type, int $controls): void
    {
        $form = $this->factory->createNamed('name', $type, null, ['widget' => 'choice', 'disabled' => true]);

        $html = $this->renderWidget($form->createView());

        $this->assertMatchesXpath($html, \sprintf('/div[count(.//select[@disabled="disabled"])=%d]', $controls));
    }

    /**
     * @param class-string $type
     */
    #[DataProvider('provideTypes')]
    public function testCustomClassOnTheContainer(string $type): void
    {
        $form = $this->factory->createNamed('name', $type, null, ['widget' => 'choice', 'attr' => ['class' => 'gap-8']]);

        $html = $this->renderWidget($form->createView());

        $this->assertClasses($html, '/div', ['gap-8'], ['gap-2', 'gap-4']);
    }

    public static function provideTypes(): iterable
    {
        yield 'date' => [DateType::class, 3, 'date'];
        yield 'birthday' => [BirthdayType::class, 3, 'date'];
        yield 'time' => [TimeType::class, 2, 'time'];
        yield 'datetime' => [DateTimeType::class, 5, 'datetime-local'];
        yield 'interval' => [DateIntervalType::class, 3, 'text'];
        yield 'week' => [WeekType::class, 2, 'week'];
    }

    #[DataProvider('provideTimeOptions')]
    public function testTimeSeparators(array $options, int $separators): void
    {
        $form = $this->factory->createNamed('name', TimeType::class, null, ['widget' => 'choice'] + $options);

        $html = $this->renderWidget($form->createView());

        $this->assertMatchesXpath($html, \sprintf('/div[count(./span[.=":"])=%d]', $separators));
    }

    public static function provideTimeOptions(): iterable
    {
        yield 'hours' => [['with_minutes' => false], 0];
        yield 'minutes' => [[], 1];
        yield 'seconds' => [['with_seconds' => true], 2];
    }

    public function testIntervalLabelsAndInvert(): void
    {
        $form = $this->factory->createNamed('name', DateIntervalType::class, null, ['widget' => 'integer', 'with_invert' => true]);

        $html = $this->renderWidget($form->createView());

        $this->assertMatchesXpath($html,
            '/div
                [./div[./label[@for="name_years"]]/input[@type="number"][@id="name_years"]]
                [./div[./span/input[@type="checkbox"][@id="name_invert"]]//label[@for="name_invert"]]
            '
        );
        $this->assertClasses($html, '/div/div[./input[@id="name_years"]]', ['flex-1', 'w-auto'], ['w-full']);
        $this->assertClasses($html, '/div/div[./span/input]', ['w-full'], ['flex-1']);
    }

    /**
     * @param class-string $type
     * @param list<string> $labels
     */
    #[DataProvider('provideControlLabels')]
    public function testControlsHaveAnAccessibleName(string $type, string $widget, array $labels): void
    {
        $form = $this->factory->createNamed('name', $type, null, ['widget' => $widget]);

        $html = $this->renderWidget($form->createView());

        foreach ($labels as $label) {
            $this->assertMatchesXpath($html, \sprintf('//*[self::select or self::input][@aria-label="[trans]%s[/trans]"]', $label));
        }
        $this->assertMatchesXpath($html, \sprintf('/div[count(.//*[@aria-label])=%d]', \count($labels)));
    }

    public static function provideControlLabels(): iterable
    {
        foreach (['choice', 'text'] as $widget) {
            yield 'date '.$widget => [DateType::class, $widget, ['Year', 'Month', 'Day']];
            yield 'time '.$widget => [TimeType::class, $widget, ['Hour', 'Minute']];
            yield 'week '.$widget => [WeekType::class, $widget, ['Year', 'Week']];
        }
        yield 'datetime' => [DateTimeType::class, 'choice', ['Year', 'Month', 'Day', 'Hour', 'Minute']];
    }

    public function testAccessibleNameIsEscapedOnce(): void
    {
        $view = $this->factory->createNamed('name', DateType::class, null, ['widget' => 'choice'])->createView();
        $view['month']->vars['label'] = 'Month & "more"';

        $html = $this->renderWidget($view);

        $this->assertStringContainsString('aria-label="[trans]Month &amp; &quot;more&quot;[/trans]"', $html);
    }
}
