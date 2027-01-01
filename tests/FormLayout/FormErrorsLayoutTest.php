<?php

declare(strict_types=1);

namespace TalesFromADev\ShadcnBundle\Tests\FormLayout;

use PHPUnit\Framework\Attributes\DataProvider;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\DateType;
use Symfony\Component\Form\Extension\Core\Type\FormType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormError;
use Symfony\Component\Form\FormInterface;
use TalesFromADev\ShadcnBundle\Form\Type\CardChoiceType;
use TalesFromADev\ShadcnBundle\Tests\AbstractShadcnLayoutTestCase;

final class FormErrorsLayoutTest extends AbstractShadcnLayoutTestCase
{
    public function testErrorOfTheFormIsAnAlert(): void
    {
        $form = $this->createForm();
        $form->addError(new FormError('Error message'));

        $html = $this->renderWidget($form->createView());

        $this->assertMatchesXpath($html,
            '/div[@data-slot="field-group"]
                [
                    ./div[@id="name_errors"][@role="alert"][@data-slot="alert"]
                        [./*[local-name()="svg"][@aria-hidden="true"]/following-sibling::div[@data-slot="alert-description"][.="Error message"]]
                    /following-sibling::div[@data-slot="field"]
                ]
            '
        );
        $this->assertClasses($html, '/div/div[@role="alert"]', ['border', 'text-destructive']);
    }

    public function testSeveralErrorsOfTheFormAreListed(): void
    {
        $form = $this->createForm();
        $form->addError(new FormError('Error message'));
        $form->addError(new FormError('Second message'));

        $html = $this->renderErrors($form->createView());

        $this->assertMatchesXpath($html, '/div[@data-slot="alert"]/div/ul[count(./li)=2][./li[1][.="Error message"]][./li[2][.="Second message"]]');
    }

    public function testErrorsOfFieldsAndSubFormsAreNotAlerts(): void
    {
        $form = $this->createForm();
        $form->get('first')->addError(new FormError('Field message'));
        $form->get('address')->addError(new FormError('Sub-form message'));

        $html = $this->renderWidget($form->createView());

        $this->assertMatchesXpath($html, '/div[not(.//*[@data-slot="alert"])][count(.//div[@data-slot="field-error"])=2]');
    }

    /**
     * @param array<string, mixed> $options
     */
    #[DataProvider('provideSingleFields')]
    public function testErrorOfASingleFieldIsNotAnAlert(string $type, array $options): void
    {
        $form = $this->createInvalidForm($type, $options);

        $html = $this->renderRow($form->createView());

        $this->assertMatchesXpath($html, '/*[not(.//*[@data-slot="alert"])]/div[@id="name_errors"][@data-slot="field-error"][.="Error message"]');
    }

    public static function provideSingleFields(): iterable
    {
        yield 'text' => [TextType::class, []];
        yield 'date' => [DateType::class, ['widget' => 'choice']];
        yield 'expanded choice' => [ChoiceType::class, ['choices' => ['A' => 'a'], 'expanded' => true]];
        yield 'card choice' => [CardChoiceType::class, ['choices' => ['A' => 'a']]];
    }

    public function testFormWithoutError(): void
    {
        $form = $this->createForm();

        $html = $this->renderWidget($form->createView());

        $this->assertMatchesXpath($html, '/div[not(.//*[@role="alert"])]');
    }

    private function createForm(): FormInterface
    {
        return $this->factory->createNamedBuilder('name')
            ->add('first', TextType::class)
            ->add('address', FormType::class, ['error_bubbling' => false])
            ->getForm();
    }
}
