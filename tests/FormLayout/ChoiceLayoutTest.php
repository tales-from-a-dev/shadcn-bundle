<?php

declare(strict_types=1);

namespace TalesFromADev\ShadcnBundle\Tests\FormLayout;

use PHPUnit\Framework\Attributes\DataProvider;
use Symfony\Component\Form\ChoiceList\Factory\Cache\ChoiceHelp;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use TalesFromADev\ShadcnBundle\Tests\AbstractShadcnLayoutTestCase;

final class ChoiceLayoutTest extends AbstractShadcnLayoutTestCase
{
    private const CHOICES = ['Foo' => 'foo', 'Bar' => 'bar'];

    public function testSelect(): void
    {
        $form = $this->factory->createNamed('name', ChoiceType::class, 'bar', ['choices' => self::CHOICES]);

        $html = $this->renderWidget($form->createView());

        $this->assertMatchesXpath($html,
            '/div[@data-slot="native-select-wrapper"]
                [
                    ./select[@id="name"][@name="name"][@data-slot="native-select"][not(@multiple)][not(@aria-invalid)]
                        [./option[@value="bar"][@selected="selected"]]
                        [count(./option)=2]
                    /following-sibling::*[local-name()="svg"][@aria-hidden="true"]
                ]
            '
        );
        $this->assertClasses($html, '/div/select', ['h-8', 'pe-8', 'appearance-none']);
    }

    public function testSelectInvalid(): void
    {
        $form = $this->createInvalidForm(ChoiceType::class, ['choices' => self::CHOICES]);

        $html = $this->renderWidget($form->createView());

        $this->assertMatchesXpath($html, '/div/select[@aria-invalid="true"]');
    }

    public function testSelectDisabled(): void
    {
        $form = $this->factory->createNamed('name', ChoiceType::class, null, ['choices' => self::CHOICES, 'disabled' => true]);

        $html = $this->renderWidget($form->createView());

        $this->assertMatchesXpath($html, '/div/select[@disabled="disabled"]');
        $this->assertClasses($html, '/div/select', ['disabled:opacity-50']);
    }

    public function testSelectWithCustomClass(): void
    {
        $form = $this->factory->createNamed('name', ChoiceType::class, null, ['choices' => self::CHOICES, 'attr' => ['class' => 'w-40']]);

        $html = $this->renderWidget($form->createView());

        $this->assertClasses($html, '/div/select', ['w-40'], ['w-full']);
    }

    /**
     * @param array<string, mixed> $options
     */
    #[DataProvider('provideListboxOptions')]
    public function testListboxHasNoIcon(array $options): void
    {
        $form = $this->factory->createNamed('name', ChoiceType::class, null, ['choices' => self::CHOICES] + $options);

        $html = $this->renderWidget($form->createView());

        $this->assertMatchesXpath($html, '/select[@data-slot="native-select"][count(./option)=2]');
        $this->assertClasses($html, '/select', ['h-auto', 'pe-2.5'], ['h-8', 'pe-8']);
    }

    public static function provideListboxOptions(): iterable
    {
        yield 'multiple' => [['multiple' => true]];
        yield 'size' => [['attr' => ['size' => 4]]];
    }

    #[DataProvider('provideExpanded')]
    public function testExpanded(bool $multiple, string $group, string $slot, string $type): void
    {
        $form = $this->factory->createNamed('name', ChoiceType::class, $multiple ? ['foo'] : 'foo', [
            'choices' => self::CHOICES,
            'expanded' => true,
            'multiple' => $multiple,
        ]);

        $html = $this->renderWidget($form->createView());

        $this->assertMatchesXpath($html, \sprintf(
            '/div[@id="name"][@data-slot="%s"]
                [count(./div[@data-slot="field"][@data-orientation="horizontal"][not(@data-disabled)])=2]
                [
                    ./div
                        [./span[@data-slot="%s"]/input[@type="%s"][@id="name_0"][@checked="checked"]]
                        [./label[@for="name_0"][not(contains(@class, "required"))][.="[trans]Foo[/trans]"]]
                ]
            ', $group, $slot, $type)
        );
    }

    #[DataProvider('provideExpanded')]
    public function testExpandedInvalid(bool $multiple): void
    {
        $form = $this->createInvalidForm(ChoiceType::class, ['choices' => self::CHOICES, 'expanded' => true, 'multiple' => $multiple]);

        $html = $this->renderWidget($form->createView());

        $this->assertMatchesXpath($html, '/div[count(./div[@data-invalid="true"]/span/input[@aria-invalid="true"])=2]');
    }

    #[DataProvider('provideExpanded')]
    public function testExpandedDisabled(bool $multiple): void
    {
        $form = $this->factory->createNamed('name', ChoiceType::class, null, [
            'choices' => self::CHOICES,
            'expanded' => true,
            'multiple' => $multiple,
            'disabled' => true,
        ]);

        $html = $this->renderWidget($form->createView());

        $this->assertMatchesXpath($html, '/div[count(./div[@data-disabled="true"]/span/input[@disabled="disabled"])=2]');
    }

    #[DataProvider('provideExpanded')]
    public function testExpandedWithOneDisabledChoice(bool $multiple): void
    {
        $form = $this->factory->createNamed('name', ChoiceType::class, null, [
            'choices' => self::CHOICES,
            'expanded' => true,
            'multiple' => $multiple,
            'choice_attr' => ['Foo' => ['disabled' => true]],
        ]);

        $html = $this->renderWidget($form->createView());

        $this->assertMatchesXpath($html,
            '/div
                [./div[@data-disabled="true"]/span/input[@id="name_0"][@disabled="disabled"]]
                [./div[not(@data-disabled)]/span/input[@id="name_1"][not(@disabled)]]
            '
        );
    }

    #[DataProvider('provideExpanded')]
    public function testExpandedWithChoiceHelp(bool $multiple): void
    {
        if (!class_exists(ChoiceHelp::class)) {
            $this->markTestSkipped('The "choice_help" option requires symfony/form 8.2 or higher.');
        }

        $form = $this->factory->createNamed('name', ChoiceType::class, null, [
            'choices' => self::CHOICES,
            'expanded' => true,
            'multiple' => $multiple,
            'choice_help' => ['Foo' => 'Foo help'],
        ]);

        $html = $this->renderWidget($form->createView());

        $this->assertMatchesXpath($html,
            '/div
                [
                    ./div
                        [./span/input[@id="name_0"][@aria-describedby="name_0_help"]]
                        [./div[@data-slot="field-content"][./label[@for="name_0"]]/div[@id="name_0_help"][.="[trans]Foo help[/trans]"]]
                ]
                [./div[./label[@for="name_1"]]/span/input[@id="name_1"][not(@aria-describedby)]]
            '
        );
    }

    #[DataProvider('provideExpanded')]
    public function testExpandedWithCustomClass(bool $multiple): void
    {
        $form = $this->factory->createNamed('name', ChoiceType::class, null, [
            'choices' => self::CHOICES,
            'expanded' => true,
            'multiple' => $multiple,
            'attr' => ['class' => 'flex gap-8'],
        ]);

        $html = $this->renderWidget($form->createView());

        $this->assertClasses($html, '/div', ['flex', 'gap-8'], ['grid', 'gap-2', 'gap-3']);
    }

    public static function provideExpanded(): iterable
    {
        yield 'radio' => [false, 'radio-group', 'radio-group-item', 'radio'];
        yield 'checkbox' => [true, 'checkbox-group', 'checkbox', 'checkbox'];
    }
}
