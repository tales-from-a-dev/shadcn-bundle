<?php

declare(strict_types=1);

namespace TalesFromADev\ShadcnBundle\Tests\FormLayout;

use Symfony\Component\Form\Extension\Core\Type\TextType;
use TalesFromADev\ShadcnBundle\Tests\AbstractShadcnLayoutTestCase;

final class TextLayoutTest extends AbstractShadcnLayoutTestCase
{
    public function testText(): void
    {
        $form = $this->factory->createNamed('name', TextType::class);

        $html = $this->renderWidget($form->createView());

        $this->assertMatchesXpath($html, '/input[@type="text"][@data-slot="input"][@id="name"][@name="name"][not(@aria-invalid)][not(@disabled)]');
        $this->assertClasses($html, '/input[@type="text"][@data-slot="input"]', ['h-8', 'aria-invalid:border-destructive']);
    }

    public function testTextInvalid(): void
    {
        $form = $this->createInvalidForm(TextType::class);

        $html = $this->renderWidget($form->createView());

        $this->assertMatchesXpath($html, '/input[@type="text"][@data-slot="input"][@aria-invalid="true"]');
    }

    public function testTextDisabled(): void
    {
        $form = $this->factory->createNamed('name', TextType::class, null, ['disabled' => true]);

        $html = $this->renderWidget($form->createView());

        $this->assertMatchesXpath($html, '/input[@type="text"][@data-slot="input"][@disabled="disabled"]');
        $this->assertClasses($html, '/input[@type="text"][@data-slot="input"]', ['disabled:opacity-50']);
    }

    public function testTextWithCustomClass(): void
    {
        $form = $this->factory->createNamed('name', TextType::class, null, ['attr' => ['class' => 'h-12']]);

        $html = $this->renderWidget($form->createView());

        $this->assertClasses($html, '/input[@type="text"][@data-slot="input"]', ['h-12'], ['h-8']);
    }
}
