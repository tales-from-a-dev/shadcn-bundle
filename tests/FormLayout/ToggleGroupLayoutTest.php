<?php

declare(strict_types=1);

namespace TalesFromADev\ShadcnBundle\Tests\FormLayout;

use PHPUnit\Framework\Attributes\DataProvider;
use Symfony\Component\Form\ChoiceList\Factory\Cache\ChoiceHelp;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\OptionsResolver\Exception\InvalidOptionsException;
use TalesFromADev\ShadcnBundle\Form\Type\ToggleGroupType;
use TalesFromADev\ShadcnBundle\Tests\AbstractShadcnLayoutTestCase;

final class ToggleGroupLayoutTest extends AbstractShadcnLayoutTestCase
{
    private const CHOICES = ['Choice&A' => '&a', 'Choice&B' => '&b'];

    #[DataProvider('provideMultiple')]
    public function testToggleGroup(bool $multiple, string $type): void
    {
        $form = $this->factory->createNamed('name', ToggleGroupType::class, $multiple ? ['&a'] : '&a', ['choices' => self::CHOICES, 'multiple' => $multiple]);

        $html = $this->renderWidget($form->createView());

        $this->assertMatchesXpath($html, \sprintf(
            '/div[@id="name"][@data-slot="toggle-group"][count(./label)=2]
                [./label[@for="name_0"][@data-slot="toggle-group-item"][not(@data-invalid)][not(@data-disabled)][normalize-space()="[trans]Choice&A[/trans]"]/input[@type="%1$s"][@id="name_0"][@value="&a"][@checked="checked"]]
                [./label[@for="name_1"][normalize-space()="[trans]Choice&B[/trans]"]/input[@type="%1$s"][@id="name_1"][@value="&b"][not(@checked)]]
            ', $type)
        );
    }

    #[DataProvider('provideMultiple')]
    public function testToggleGroupInvalid(bool $multiple): void
    {
        $form = $this->createInvalidForm(ToggleGroupType::class, ['choices' => self::CHOICES, 'multiple' => $multiple]);

        $html = $this->renderWidget($form->createView());

        $this->assertMatchesXpath($html, '/div[count(./label[@data-invalid="true"]/input[@aria-invalid="true"])=2]');
    }

    #[DataProvider('provideMultiple')]
    public function testToggleGroupDisabled(bool $multiple): void
    {
        $form = $this->factory->createNamed('name', ToggleGroupType::class, null, ['choices' => self::CHOICES, 'multiple' => $multiple, 'disabled' => true]);

        $html = $this->renderWidget($form->createView());

        $this->assertMatchesXpath($html, '/div[count(./label[@data-disabled="true"]/input[@disabled="disabled"])=2]');
    }

    public static function provideMultiple(): iterable
    {
        yield 'radio' => [false, 'radio'];
        yield 'checkbox' => [true, 'checkbox'];
    }

    public function testToggleGroupWithOneDisabledChoice(): void
    {
        $form = $this->factory->createNamed('name', ToggleGroupType::class, null, [
            'choices' => self::CHOICES,
            'choice_attr' => ['Choice&A' => ['disabled' => true]],
        ]);

        $html = $this->renderWidget($form->createView());

        $this->assertMatchesXpath($html, '/div[./label[@data-disabled="true"]/input[@id="name_0"][@disabled]][./label[not(@data-disabled)]/input[@id="name_1"][not(@disabled)]]');
    }

    public function testToggleGroupWithIcons(): void
    {
        $form = $this->factory->createNamed('name', ToggleGroupType::class, null, [
            'choices' => ['Left' => 'left'],
            'choice_label' => static fn (): string => '<svg></svg>',
            'choice_attr' => static fn (string $choice, string $key): array => ['aria-label' => $key],
            'choice_translation_domain' => false,
            'label_html' => true,
        ]);

        $html = $this->renderWidget($form->createView());

        $this->assertMatchesXpath($html, '/div/label[./svg]/input[@aria-label="Left"]');
    }

    public function testToggleGroupWithCustomClass(): void
    {
        $form = $this->factory->createNamed('name', ToggleGroupType::class, null, ['choices' => self::CHOICES, 'attr' => ['class' => 'w-full']]);

        $html = $this->renderWidget($form->createView());

        $this->assertClasses($html, '/div', ['flex', 'w-full'], ['w-fit']);
    }

    public function testRowIsAFieldset(): void
    {
        $form = $this->factory->createNamed('name', ToggleGroupType::class, null, ['choices' => self::CHOICES]);

        $html = $this->renderRow($form->createView());

        $this->assertMatchesXpath($html, '/fieldset[./legend[@data-variant="label"]]/div[count(./label)=2]');
    }

    public function testSameNameAsChoiceType(): void
    {
        $choice = $this->factory->createNamed('name', ChoiceType::class, null, ['choices' => self::CHOICES, 'expanded' => true]);
        $toggleGroup = $this->factory->createNamed('name', ToggleGroupType::class, null, ['choices' => self::CHOICES]);
        $this->renderWidget($choice->createView());

        $html = $this->renderWidget($toggleGroup->createView());

        $this->assertMatchesXpath($html, '/div[count(./label)=2]');
    }

    public function testCannotBeCollapsed(): void
    {
        $this->expectException(InvalidOptionsException::class);

        $this->factory->createNamed('name', ToggleGroupType::class, null, ['expanded' => false]);
    }

    public function testCannotHaveChoiceHelp(): void
    {
        if (!class_exists(ChoiceHelp::class)) {
            $this->markTestSkipped('The "choice_help" option requires symfony/form 8.2 or higher.');
        }

        $this->expectException(InvalidOptionsException::class);

        $this->factory->createNamed('name', ToggleGroupType::class, null, ['choices' => self::CHOICES, 'choice_help' => ['Choice&A' => 'Help&A']]);
    }
}
