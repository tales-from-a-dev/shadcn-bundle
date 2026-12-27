<?php

declare(strict_types=1);

namespace TalesFromADev\ShadcnBundle\Tests\FormLayout;

use PHPUnit\Framework\Attributes\DataProvider;
use Symfony\Component\Form\ChoiceList\Factory\Cache\ChoiceHelp;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\OptionsResolver\Exception\InvalidOptionsException;
use TalesFromADev\ShadcnBundle\Form\Type\CardChoiceType;
use TalesFromADev\ShadcnBundle\Tests\AbstractShadcnLayoutTestCase;

final class CardChoiceLayoutTest extends AbstractShadcnLayoutTestCase
{
    private const CHOICES = ['Choice&A' => '&a', 'Choice&B' => '&b'];

    #[DataProvider('provideMultiple')]
    public function testCards(bool $multiple, string $group, string $slot, string $type): void
    {
        $form = $this->factory->createNamed('name', CardChoiceType::class, $multiple ? ['&a'] : '&a', [
            'choices' => self::CHOICES,
            'multiple' => $multiple,
            'choice_description' => ['Choice&A' => 'Description&A'],
        ]);

        $html = $this->renderWidget($form->createView());

        $this->assertMatchesXpath($html, \sprintf(
            '/div[@id="name"][@data-slot="%s"][count(./label)=2]
                [
                    ./label[@for="name_0"][not(@data-invalid)][not(@data-disabled)]
                        [./span[@data-slot="field-content"]
                            [./span[@data-slot="field-title"][.="[trans]Choice&A[/trans]"]]
                            [./span[@data-slot="field-description"][.="[trans]Description&A[/trans]"]]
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

    public function testDescriptionCallable(): void
    {
        $form = $this->factory->createNamed('name', CardChoiceType::class, null, [
            'choices' => ['Group' => self::CHOICES],
            'choice_description' => static fn (string $choice, string $key, string $value): string => implode('|', [$choice, $key, $value]),
        ]);

        $html = $this->renderWidget($form->createView());

        $this->assertMatchesXpath($html, '/div[count(.//span[@data-slot="field-description"])=2]/label[1]//span[@data-slot="field-description"][.="[trans]&a|Choice&A|&a[/trans]"]');
    }

    public function testChoiceHelpIsTheDefaultDescription(): void
    {
        if (!class_exists(ChoiceHelp::class)) {
            $this->markTestSkipped('The "choice_help" option requires symfony/form 8.2 or higher.');
        }

        $form = $this->factory->createNamed('name', CardChoiceType::class, null, [
            'choices' => self::CHOICES,
            'choice_help' => ['Choice&A' => 'Help&A', 'Choice&B' => 'Help&B'],
            'choice_description' => ['Choice&A' => 'Description&A'],
        ]);

        $html = $this->renderWidget($form->createView());

        $this->assertMatchesXpath($html,
            '/div
                [./label[1]//span[@data-slot="field-description"][.="[trans]Description&A[/trans]"]]
                [./label[2]//span[@data-slot="field-description"][.="[trans]Help&B[/trans]"]]
            '
        );
    }

    public function testPlaceholderHasNoDescription(): void
    {
        $form = $this->factory->createNamed('name', CardChoiceType::class, null, [
            'choices' => self::CHOICES,
            'required' => false,
            'choice_description' => static fn (): string => 'Description',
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
