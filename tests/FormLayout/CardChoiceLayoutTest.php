<?php

declare(strict_types=1);

namespace TalesFromADev\ShadcnBundle\Tests\FormLayout;

use PHPUnit\Framework\Attributes\DataProvider;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\OptionsResolver\Exception\InvalidOptionsException;
use Symfony\Component\PropertyAccess\PropertyPath;
use Symfony\Component\Translation\TranslatableMessage;
use TalesFromADev\ShadcnBundle\Form\Type\CardChoiceType;
use TalesFromADev\ShadcnBundle\Tests\AbstractShadcnLayoutTestCase;

use function Symfony\Component\Translation\t;

final class CardChoiceLayoutTest extends AbstractShadcnLayoutTestCase
{
    private const CHOICES = ['Choice&A' => '&a', 'Choice&B' => '&b'];

    #[DataProvider('provideMultiple')]
    public function testCards(bool $multiple, string $group, string $slot, string $type): void
    {
        $form = $this->factory->createNamed('name', CardChoiceType::class, $multiple ? ['&a'] : '&a', [
            'choices' => self::CHOICES,
            'multiple' => $multiple,
            'choice_help' => ['Choice&A' => 'Help&A'],
        ]);

        $html = $this->renderWidget($form->createView());

        $this->assertMatchesXpath($html, \sprintf(
            '/div[@id="name"][@data-slot="%s"][count(./label)=2]
                [
                    ./label[@for="name_0"][not(@data-invalid)][not(@data-disabled)]
                        [./span[@data-slot="field-content"]
                            [./span[@data-slot="field-title"][.="[trans]Choice&A[/trans]"]]
                            [./span[@data-slot="field-description"][.="[trans]Help&A[/trans]"]]
                        ]
                        [./span[@data-slot="%s"]/input[@type="%s"][@id="name_0"][@value="&a"][@checked="checked"]]
                ]
                [./label[@for="name_1"][count(./span[@data-slot="field-content"]/span)=1]//input[not(@checked)]]
            ', $group, $slot, $type)
        );
    }

    #[DataProvider('provideMultiple')]
    public function testCardsInvalid(bool $multiple): void
    {
        $form = $this->createInvalidForm(CardChoiceType::class, ['choices' => self::CHOICES, 'multiple' => $multiple]);

        $html = $this->renderWidget($form->createView());

        $this->assertMatchesXpath($html, '/div[count(./label[@data-invalid="true"]/span/input[@aria-invalid="true"])=2]');
    }

    #[DataProvider('provideMultiple')]
    public function testCardsDisabled(bool $multiple): void
    {
        $form = $this->factory->createNamed('name', CardChoiceType::class, null, ['choices' => self::CHOICES, 'multiple' => $multiple, 'disabled' => true]);

        $html = $this->renderWidget($form->createView());

        $this->assertMatchesXpath($html, '/div[count(./label[@data-disabled="true"]/span/input[@disabled="disabled"])=2]');
    }

    public static function provideMultiple(): iterable
    {
        yield 'radio' => [false, 'radio-group', 'radio-group-item', 'radio'];
        yield 'checkbox' => [true, 'checkbox-group', 'checkbox', 'checkbox'];
    }

    public function testCardsWithOneDisabledChoice(): void
    {
        $form = $this->factory->createNamed('name', CardChoiceType::class, null, [
            'choices' => self::CHOICES,
            'choice_attr' => ['Choice&A' => ['disabled' => true]],
        ]);

        $html = $this->renderWidget($form->createView());

        $this->assertMatchesXpath($html, '/div[./label[@data-disabled="true"]//input[@id="name_0"][@disabled]][./label[not(@data-disabled)]//input[@id="name_1"][not(@disabled)]]');
    }

    public function testCardsWithCustomClass(): void
    {
        $form = $this->factory->createNamed('name', CardChoiceType::class, null, ['choices' => self::CHOICES, 'attr' => ['class' => 'gap-6 sm:grid-cols-2']]);

        $html = $this->renderWidget($form->createView());

        $this->assertClasses($html, '/div', ['grid', 'gap-6', 'sm:grid-cols-2'], ['gap-3']);
    }

    #[DataProvider('provideChoiceHelp')]
    public function testChoiceHelp(string|PropertyPath|callable $choiceHelp, string $expected): void
    {
        $choice = new class {
            public string $name = 'Name&A';
            public string $description = 'Help&A';
        };
        $form = $this->factory->createNamed('name', CardChoiceType::class, null, [
            'choices' => ['Group' => ['Choice&A' => $choice]],
            'choice_label' => 'name',
            'choice_help' => $choiceHelp,
        ]);

        $html = $this->renderWidget($form->createView());

        $this->assertMatchesXpath($html, \sprintf('/div/label//span[@data-slot="field-description"][.="[trans]%s[/trans]"]', $expected));
    }

    public static function provideChoiceHelp(): iterable
    {
        yield 'property path' => ['description', 'Help&A'];
        yield 'property path object' => [new PropertyPath('description'), 'Help&A'];
        yield 'callable' => [static fn (object $choice, string $key, string $value): string => implode('|', [$choice->name, $key, $value]), 'Name&A|Choice&A|0'];
    }

    public function testChoiceHelpWithHtml(): void
    {
        $form = $this->factory->createNamed('name', CardChoiceType::class, null, [
            'choices' => self::CHOICES,
            'choice_help' => ['Choice&A' => '<b>Help</b>'],
            'help_html' => true,
        ]);

        $html = $this->renderWidget($form->createView());

        $this->assertMatchesXpath($html, '/div/label[1]//span[@data-slot="field-description"]/b[.="Help"]');
    }

    public function testChoiceHelpIsEscaped(): void
    {
        $form = $this->factory->createNamed('name', CardChoiceType::class, null, [
            'choices' => self::CHOICES,
            'choice_help' => ['Choice&A' => '<b>Help</b>'],
        ]);

        $html = $this->renderWidget($form->createView());

        $this->assertMatchesXpath($html, '/div/label[1]//span[@data-slot="field-description"][not(./b)][.="[trans]<b>Help</b>[/trans]"]');
    }

    public function testTranslatableChoiceHelpWithHelpTranslationParameters(): void
    {
        $form = $this->factory->createNamed('name', CardChoiceType::class, null, [
            'choices' => self::CHOICES,
            'choice_help' => static fn (): TranslatableMessage => t('Help&A'),
            'help_translation_parameters' => ['%name%' => 'Name'],
        ]);

        $html = $this->renderWidget($form->createView());

        $this->assertMatchesXpath($html, '/div[count(.//span[@data-slot="field-description"][.="[trans]Help&A[/trans]"])=2]');
    }

    public function testPlaceholderHasNoHelp(): void
    {
        $form = $this->factory->createNamed('name', CardChoiceType::class, null, [
            'choices' => self::CHOICES,
            'required' => false,
            'choice_help' => static fn (): string => 'Help',
        ]);

        $html = $this->renderWidget($form->createView());

        $this->assertMatchesXpath($html, '/div[count(.//span[@data-slot="field-description"])=2]/label[@for="name_placeholder"][not(.//span[@data-slot="field-description"])]');
    }

    public function testRowIsAFieldset(): void
    {
        $form = $this->factory->createNamed('name', CardChoiceType::class, null, ['choices' => self::CHOICES]);

        $html = $this->renderRow($form->createView());

        $this->assertMatchesXpath($html, '/fieldset[./legend[@data-variant="label"]]/div[count(./label)=2]');
    }

    public function testSameNameAsChoiceType(): void
    {
        $choice = $this->factory->createNamed('name', ChoiceType::class, null, ['choices' => self::CHOICES, 'expanded' => true]);
        $cardChoice = $this->factory->createNamed('name', CardChoiceType::class, null, ['choices' => self::CHOICES]);
        $this->renderWidget($choice->createView());

        $html = $this->renderWidget($cardChoice->createView());

        $this->assertMatchesXpath($html, '/div[count(./label)=2]');
    }

    public function testCannotBeCollapsed(): void
    {
        $this->expectException(InvalidOptionsException::class);

        $this->factory->createNamed('name', CardChoiceType::class, null, ['expanded' => false]);
    }
}
