<?php

declare(strict_types=1);

namespace TalesFromADev\ShadcnBundle\Tests\FormLayout;

use Symfony\Component\Form\Extension\Core\Type\BoundsType;
use Symfony\Component\Form\Extension\Core\Type\IntegerType;
use Symfony\Component\Form\FormError;
use Symfony\Component\Form\FormInterface;
use TalesFromADev\ShadcnBundle\Tests\AbstractShadcnLayoutTestCase;

final class BoundsLayoutTest extends AbstractShadcnLayoutTestCase
{
    protected function setUp(): void
    {
        if (!class_exists(BoundsType::class)) {
            $this->markTestSkipped('The "BoundsType" requires symfony/form 8.2 or higher.');
        }

        parent::setUp();
    }

    public function testBoundsAreSideBySide(): void
    {
        $form = $this->createForm(['attr' => ['class' => 'gap-8'], 'from_options' => ['row_attr' => ['class' => 'min-w-60']]]);

        $html = $this->renderWidget($form->createView()['price']);

        $this->assertMatchesXpath($html, '/div[@id="name_price"][count(./div[./label]/input[@type="number"])=2]');
        $this->assertClasses($html, '/div', ['flex', 'flex-wrap', 'gap-8'], ['gap-4']);
        $this->assertClasses($html, '/div/div[./input[@id="name_price_from"]]', ['flex-1', 'w-auto', 'min-w-60'], ['w-full', 'min-w-40']);
        $this->assertClasses($html, '/div/div[./input[@id="name_price_to"]]', ['flex-1', 'w-auto', 'min-w-40'], ['w-full']);
    }

    public function testRowHasTheLabelOfASingleField(): void
    {
        $form = $this->createForm();

        $html = $this->renderRow($form->createView()['price']);

        $this->assertMatchesXpath($html, '/fieldset[@data-slot="field-set"]/legend[@data-variant="label"][.="[trans]Price[/trans]"]');
    }

    public function testErrorOfABoundStaysUnderItsField(): void
    {
        $form = $this->createForm();
        $form->submit([]);
        $form->get('price')->get('from')->addError(new FormError('Error message'));

        $html = $this->renderRow($form->createView()['price']);

        $this->assertMatchesXpath($html,
            '/fieldset[not(@data-invalid)][not(./div[@role="alert"])]/div
                [./div[@data-invalid="true"][./input[@id="name_price_from"][@aria-invalid="true"]]/div[@role="alert"][.="Error message"]]
                [./div[not(@data-invalid)]/input[@id="name_price_to"][not(@aria-invalid)]]
            '
        );
    }

    public function testErrorOfTheRangeMarksBothBounds(): void
    {
        $form = $this->createForm();
        $form->submit([]);
        $form->get('price')->addError(new FormError('Error message'));

        $html = $this->renderRow($form->createView()['price']);

        $this->assertMatchesXpath($html, '/fieldset[@data-invalid="true"][./div[@role="alert"][.="Error message"]][count(./div/div/input[@aria-invalid="true"])=2]');
    }

    public function testBoundsIgnoreTheOrientationOfTheForm(): void
    {
        $form = $this->createForm(['row_orientation' => 'responsive']);

        $html = $this->renderWidget($form->createView()['price']);

        $this->assertMatchesXpath($html, '/div[count(./div[@data-orientation="vertical"])=2]');
    }

    public function testBoundAlreadyRenderedIsSkipped(): void
    {
        $view = $this->createForm()->createView()['price'];
        $this->renderRow($view['from']);

        $html = $this->renderWidget($view);

        $this->assertMatchesXpath($html, '/div[count(.//input)=1]//input[@id="name_price_to"]');
    }

    public function testErrorOfARootRangeIsNotAnAlert(): void
    {
        $form = $this->createInvalidForm(BoundsType::class, ['type' => IntegerType::class]);

        $html = $this->renderWidget($form->createView());

        $this->assertMatchesXpath($html, '/div/div[@id="name_errors"][@data-slot="field-error"][.="Error message"]');
    }

    /**
     * @param array<string, mixed> $options
     */
    private function createForm(array $options = []): FormInterface
    {
        return $this->factory->createNamedBuilder('name')
            ->add('price', BoundsType::class, ['type' => IntegerType::class, 'required' => false] + $options)
            ->getForm();
    }
}
