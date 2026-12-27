<?php

declare(strict_types=1);

namespace TalesFromADev\ShadcnBundle\Tests\FormLayout;

use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use TalesFromADev\ShadcnBundle\Tests\AbstractShadcnLayoutTestCase;

final class TextareaLayoutTest extends AbstractShadcnLayoutTestCase
{
    public function testTextarea(): void
    {
        $form = $this->factory->createNamed('name', TextareaType::class);

        $html = $this->renderWidget($form->createView());

        $this->assertMatchesXpath($html, '/textarea[@data-slot="textarea"][@id="name"][@name="name"][not(@aria-invalid)][not(@disabled)]');
        $this->assertClasses($html, '/textarea[@data-slot="textarea"]', ['min-h-16', 'aria-invalid:border-destructive']);
    }

    public function testTextareaInvalid(): void
    {
        $form = $this->createInvalidForm(TextareaType::class);

        $html = $this->renderWidget($form->createView());

        $this->assertMatchesXpath($html, '/textarea[@data-slot="textarea"][@aria-invalid="true"]');
    }

    public function testTextareaDisabled(): void
    {
        $form = $this->factory->createNamed('name', TextareaType::class, null, ['disabled' => true]);

        $html = $this->renderWidget($form->createView());

        $this->assertMatchesXpath($html, '/textarea[@data-slot="textarea"][@disabled="disabled"]');
        $this->assertClasses($html, '/textarea[@data-slot="textarea"]', ['disabled:opacity-50']);
    }

    public function testTextareaWithCustomClass(): void
    {
        $form = $this->factory->createNamed('name', TextareaType::class, null, ['attr' => ['class' => 'min-h-32']]);

        $html = $this->renderWidget($form->createView());

        $this->assertClasses($html, '/textarea[@data-slot="textarea"]', ['min-h-32'], ['min-h-16']);
    }

    public function testTextareaKeepsItsRows(): void
    {
        $form = $this->factory->createNamed('name', TextareaType::class, null, ['attr' => ['rows' => 10]]);

        $html = $this->renderWidget($form->createView());

        $this->assertClasses($html, '/textarea[@rows="10"]', ['field-sizing-fixed'], ['field-sizing-content', 'min-h-16']);
    }
}
