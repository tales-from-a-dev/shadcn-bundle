<?php

declare(strict_types=1);

namespace TalesFromADev\ShadcnBundle\Tests\FormLayout;

use PHPUnit\Framework\Attributes\DataProvider;
use Symfony\Component\Form\Extension\Core\Type\CheckboxType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\DateIntervalType;
use Symfony\Component\Form\Extension\Core\Type\FormType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\OptionsResolver\Exception\InvalidOptionsException;
use TalesFromADev\ShadcnBundle\Tests\AbstractShadcnLayoutTestCase;

final class RowOrientationLayoutTest extends AbstractShadcnLayoutTestCase
{
    /**
     * @param list<string> $rowClasses
     * @param list<string> $contentClasses
     */
    #[DataProvider('provideOrientations')]
    public function testLabelIsBesideTheWidget(string $orientation, array $rowClasses, array $contentClasses): void
    {
        $form = $this->createInvalidForm(TextType::class, ['row_orientation' => $orientation, 'help' => 'Help text']);

        $html = $this->renderRow($form->createView());

        $this->assertMatchesXpath($html, \sprintf(
            '/div[@data-slot="field"][@data-orientation="%s"][@data-invalid="true"]
                [
                    ./div[@data-slot="field-content"][./label[@for="name"]][./div[@id="name_help"]][./div[@id="name_errors"]]
                    /following-sibling::input[@id="name"][@aria-describedby="name_help name_errors"]
                ]
            ', $orientation)
        );
        $this->assertClasses($html, '/div', $rowClasses);
        $this->assertClasses($html, '/div/div[@data-slot="field-content"]', $contentClasses);
    }

    public static function provideOrientations(): iterable
    {
        yield 'horizontal' => ['horizontal', ['flex-row', 'items-center'], ['w-1/2']];
        yield 'responsive' => ['responsive', ['flex-col', '@md/field-group:flex-row', '@md/field-group:items-center'], ['@md/field-group:w-1/2']];
    }

    public function testChildrenInheritTheOrientation(): void
    {
        $form = $this->factory->createNamedBuilder('name', FormType::class, null, ['row_orientation' => 'responsive'])
            ->add('first', TextType::class)
            ->add('second', TextType::class, ['row_orientation' => 'vertical'])
            ->add($this->factory->createNamedBuilder('address', FormType::class)->add('city', TextType::class))
            ->getForm();

        $html = $this->renderWidget($form->createView());

        $this->assertMatchesXpath($html, '/div/div[@data-orientation="responsive"]/input[@id="name_first"]');
        $this->assertMatchesXpath($html, '/div/div[@data-orientation="vertical"]/input[@id="name_second"]');
        $this->assertMatchesXpath($html, '/div/fieldset[@data-orientation="vertical"]//div[@data-orientation="responsive"]/input[@id="name_address_city"]');
    }

    public function testOrientationFromTheTemplate(): void
    {
        $form = $this->factory->createNamed('name', TextType::class);

        $html = $this->renderRow($form->createView(), ['row_orientation' => 'responsive']);

        $this->assertMatchesXpath($html, '/div[@data-orientation="responsive"]/div[@data-slot="field-content"]/label');
    }

    public function testRowWithCustomClass(): void
    {
        $form = $this->factory->createNamed('name', TextType::class, null, ['row_orientation' => 'responsive', 'row_attr' => ['class' => '@md/field-group:gap-8']]);

        $html = $this->renderRow($form->createView());

        $this->assertClasses($html, '/div', ['gap-2', '@md/field-group:gap-8'], ['@md/field-group:gap-4']);
    }

    public function testRowWithoutLabelStaysVertical(): void
    {
        $form = $this->factory->createNamed('name', TextType::class, null, ['row_orientation' => 'responsive', 'label' => false]);

        $html = $this->renderRow($form->createView());

        $this->assertMatchesXpath($html, '/div[@data-orientation="vertical"][not(./div)]/input');
    }

    public function testCompoundRowStaysVertical(): void
    {
        $form = $this->factory->createNamed('name', ChoiceType::class, null, ['row_orientation' => 'responsive', 'choices' => ['A' => 'a'], 'expanded' => true]);

        $html = $this->renderRow($form->createView());

        $this->assertMatchesXpath($html, '/fieldset[@data-orientation="vertical"][./legend]');
    }

    public function testDateIntervalFieldsStayVertical(): void
    {
        $form = $this->factory->createNamed('name', DateIntervalType::class, null, ['row_orientation' => 'responsive', 'widget' => 'integer']);

        $html = $this->renderWidget($form->createView());

        $this->assertMatchesXpath($html, '/div[count(./div[@data-orientation="vertical"]/input)=3]');
    }

    public function testCheckboxStaysBeforeItsLabel(): void
    {
        $form = $this->factory->createNamed('name', CheckboxType::class, null, ['row_orientation' => 'responsive']);

        $html = $this->renderRow($form->createView());

        $this->assertMatchesXpath($html, '/div[@data-orientation="horizontal"]/span[@data-slot="checkbox"]/following-sibling::div[@data-slot="field-content"]/label');
    }

    public function testInvalidOrientation(): void
    {
        $this->expectException(InvalidOptionsException::class);

        $this->factory->createNamed('name', TextType::class, null, ['row_orientation' => 'diagonal']);
    }
}
