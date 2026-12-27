<?php

declare(strict_types=1);

namespace TalesFromADev\ShadcnBundle\Tests\FormLayout;

use PHPUnit\Framework\Attributes\DataProvider;
use Symfony\Component\Form\Extension\Core\Type\CheckboxType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\CollectionType;
use Symfony\Component\Form\Extension\Core\Type\DateType;
use Symfony\Component\Form\Extension\Core\Type\FormType;
use Symfony\Component\Form\Extension\Core\Type\PasswordType;
use Symfony\Component\Form\Extension\Core\Type\RadioType;
use Symfony\Component\Form\Extension\Core\Type\RepeatedType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormError;
use TalesFromADev\ShadcnBundle\Form\Type\SwitchType;
use TalesFromADev\ShadcnBundle\Tests\AbstractShadcnLayoutTestCase;

final class RowLayoutTest extends AbstractShadcnLayoutTestCase
{
    public function testRow(): void
    {
        $form = $this->factory->createNamed('name', TextType::class);

        $html = $this->renderRow($form->createView());

        $this->assertMatchesXpath($html,
            '/div[@data-slot="field"][@data-orientation="vertical"][not(@data-invalid)][not(@data-disabled)]
                [
                    ./label[@for="name"][@data-slot="field-label"][contains(@class, "required")][.="[trans]Name[/trans]"]
                    /following-sibling::input[@id="name"][not(@aria-describedby)]
                ]
            '
        );
    }

    public function testRowDescribesTheWidget(): void
    {
        $form = $this->createInvalidForm(TextType::class, ['help' => 'Help text']);

        $html = $this->renderRow($form->createView());

        $this->assertMatchesXpath($html,
            '/div[@data-invalid="true"]
                [
                    ./input[@aria-invalid="true"][@aria-describedby="name_help name_errors"]
                    /following-sibling::div[@id="name_help"][@data-slot="field-description"][.="[trans]Help text[/trans]"]
                    /following-sibling::div[@id="name_errors"][@role="alert"][.="Error message"]
                ]
            '
        );
    }

    public function testRowDisabled(): void
    {
        $form = $this->factory->createNamed('name', TextType::class, null, ['disabled' => true]);

        $html = $this->renderRow($form->createView());

        $this->assertMatchesXpath($html, '/div[@data-disabled="true"]/input[@disabled="disabled"]');
    }

    public function testRowWithCustomClasses(): void
    {
        $form = $this->factory->createNamed('name', TextType::class, null, [
            'required' => false,
            'help' => 'Help text',
            'row_attr' => ['class' => 'gap-6'],
            'label_attr' => ['class' => 'text-lg'],
            'help_attr' => ['class' => 'text-xs'],
        ]);

        $html = $this->renderRow($form->createView());

        $this->assertClasses($html, '/div', ['gap-6'], ['gap-2']);
        $this->assertClasses($html, '/div/label', ['text-lg'], ['text-sm', 'required']);
        $this->assertClasses($html, '/div/div[@data-slot="field-description"]', ['text-xs'], ['text-sm']);
    }

    public function testRowWithoutLabel(): void
    {
        $form = $this->factory->createNamed('name', TextType::class, null, ['label' => false]);

        $html = $this->renderRow($form->createView());

        $this->assertMatchesXpath($html, '/div[./input][not(./label)]');
    }

    public function testSeveralErrorsAreListed(): void
    {
        $form = $this->createInvalidForm(TextType::class);
        $form->addError(new FormError('Second message'));

        $html = $this->renderErrors($form->createView());

        $this->assertMatchesXpath($html, '/div[@role="alert"]/ul[count(./li)=2][./li[1][.="Error message"]][./li[2][.="Second message"]]');
    }

    public function testNoErrors(): void
    {
        $form = $this->factory->createNamed('name', TextType::class);

        $html = $this->renderErrors($form->createView());

        $this->assertSame('', $html);
    }

    /**
     * @param class-string $type
     */
    #[DataProvider('provideHorizontalTypes')]
    public function testHorizontalRow(string $type): void
    {
        $form = $this->createInvalidForm($type, ['help' => 'Help text']);

        $html = $this->renderRow($form->createView());

        $this->assertMatchesXpath($html,
            '/div[@data-orientation="horizontal"][@data-invalid="true"]
                [.//input[@aria-describedby="name_help name_errors"]]
                [count(.//label)=1]
                [./div[@data-slot="field-content"][./label[@for="name"]][./div[@id="name_help"]][./div[@id="name_errors"]]]
            '
        );
    }

    public static function provideHorizontalTypes(): iterable
    {
        yield 'checkbox' => [CheckboxType::class];
        yield 'radio' => [RadioType::class];
        yield 'switch' => [SwitchType::class];
    }

    /**
     * @param class-string         $type
     * @param array<string, mixed> $options
     */
    #[DataProvider('provideCompoundTypes')]
    public function testCompoundRowIsAFieldset(string $type, array $options, string $variant): void
    {
        $form = $this->createInvalidForm($type, ['help' => 'Help text', 'error_bubbling' => false] + $options);

        $html = $this->renderRow($form->createView());

        $this->assertMatchesXpath($html, \sprintf(
            '/fieldset[@data-invalid="true"][@aria-describedby="name_help name_errors"]
                [
                    ./legend[@data-variant="%s"][not(@for)][.="[trans]Name[/trans]"]
                    /following-sibling::div[@id="name"][not(@aria-describedby)]
                ]
            ', $variant)
        );
    }

    public static function provideCompoundTypes(): iterable
    {
        yield 'choice' => [ChoiceType::class, ['choices' => ['Foo' => 'foo'], 'expanded' => true], 'label'];
        yield 'date' => [DateType::class, ['widget' => 'choice'], 'label'];
        yield 'form' => [FormType::class, [], 'legend'];
        yield 'collection' => [CollectionType::class, [], 'legend'];
    }

    public function testInvalidChildDoesNotMarkItsParentNorItsSiblings(): void
    {
        $builder = $this->factory->createNamedBuilder('name');
        $builder->add($this->factory->createNamedBuilder('child')->add('foo', TextType::class)->add('bar', CheckboxType::class));
        $form = $builder->getForm();
        $form->submit(['child' => ['foo' => 'foo', 'bar' => '1']]);
        $form->get('child')->get('foo')->addError(new FormError('Error message'));

        $html = $this->renderWidget($form->createView());

        $this->assertMatchesXpath($html,
            '/div
                [./fieldset[not(@data-invalid)]]
                [count(.//*[@data-invalid])=1]
                [count(.//*[@aria-invalid])=1]
                [.//div[@data-invalid]/input[@id="name_child_foo"][@aria-invalid]]
            '
        );
    }

    public function testHelpAcceptsBlockHtml(): void
    {
        $form = $this->factory->createNamed('name', TextType::class, null, ['help' => '<ul><li>Help text</li></ul>', 'help_html' => true, 'translation_domain' => false]);

        $html = $this->renderHelp($form->createView());

        $this->assertMatchesXpath($html, '/div[@id="name_help"]/ul/li[.="Help text"]');
    }

    public function testLabelContentFlowsAsText(): void
    {
        $form = $this->factory->createNamed('name', CheckboxType::class, null, ['label' => 'I accept the <a href="#">terms</a>.', 'label_html' => true, 'translation_domain' => false]);

        $html = $this->renderLabel($form->createView());

        $this->assertMatchesXpath($html, '/label[.="I accept the terms."]/a');
        $this->assertClasses($html, '/label', ['block'], ['flex', 'gap-2']);
    }

    public function testErrorOnASubFormOnlyColorsItsLegend(): void
    {
        $form = $this->createInvalidForm(CollectionType::class, ['error_bubbling' => false]);

        $html = $this->renderRow($form->createView());

        $this->assertClasses($html, '/fieldset[@data-invalid="true"]', ['data-[invalid=true]:[&>legend]:text-destructive'], ['data-[invalid=true]:text-destructive']);
    }

    public function testErrorOnADateColorsTheWholeField(): void
    {
        $form = $this->createInvalidForm(DateType::class, ['widget' => 'choice']);

        $html = $this->renderRow($form->createView());

        $this->assertClasses($html, '/fieldset[@data-invalid="true"]', ['data-[invalid=true]:text-destructive']);
    }

    public function testCompoundWidget(): void
    {
        $form = $this->factory->createNamedBuilder('name', FormType::class, null, ['attr' => ['class' => 'gap-8']])
            ->add('foo', TextType::class)
            ->add('password', RepeatedType::class, ['type' => PasswordType::class])
            ->getForm();

        $html = $this->renderWidget($form->createView());

        $this->assertMatchesXpath($html, '/div[@data-slot="field-group"][count(./div[@data-slot="field"])=3]');
        $this->assertClasses($html, '/div', ['gap-8'], ['gap-5']);
    }

    public function testCollectionPrototype(): void
    {
        $form = $this->factory->createNamed('name', CollectionType::class, null, ['entry_type' => TextType::class, 'allow_add' => true]);

        $html = $this->renderWidget($form->createView());

        $this->assertMatchesXpath($html, '/div[contains(@data-prototype, "name___name__")][contains(@data-prototype, \'data-slot="field"\')]');
    }

    public function testRowKeepsTheDescriptionOfTheUser(): void
    {
        $form = $this->createInvalidForm(TextType::class, ['help' => 'Help text', 'attr' => ['aria-describedby' => 'custom']]);

        $html = $this->renderRow($form->createView());

        $this->assertMatchesXpath($html, '/div/input[@aria-describedby="custom name_help name_errors"]');
    }

    public function testCompoundRowKeepsTheDescriptionOfTheUser(): void
    {
        $form = $this->factory->createNamed('name', DateType::class, null, ['widget' => 'choice', 'help' => 'Help text', 'attr' => ['aria-describedby' => 'custom']]);

        $html = $this->renderRow($form->createView());

        $this->assertMatchesXpath($html, '/fieldset[@aria-describedby="custom name_help"]/div[@id="name"][not(@aria-describedby)]');
    }
}
