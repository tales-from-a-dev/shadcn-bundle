<?php

declare(strict_types=1);

namespace TalesFromADev\ShadcnBundle\Tests\FormLayout;

use Symfony\Component\Form\Extension\Core\Type\ColorType;
use TalesFromADev\ShadcnBundle\Tests\AbstractShadcnLayoutTestCase;

final class ColorLayoutTest extends AbstractShadcnLayoutTestCase
{
    public function testColor(): void
    {
        $form = $this->factory->createNamed('name', ColorType::class);

        $html = $this->renderWidget($form->createView());

        $this->assertMatchesXpath($html, '/input[@type="color"][@data-slot="input"][@id="name"][@name="name"][not(@aria-invalid)][not(@disabled)]');
        $this->assertClasses($html, '/input[@type="color"][@data-slot="input"]', ['p-1', 'aria-invalid:border-destructive']);
    }

    public function testColorInvalid(): void
    {
        $form = $this->createInvalidForm(ColorType::class);

        $html = $this->renderWidget($form->createView());

        $this->assertMatchesXpath($html, '/input[@type="color"][@data-slot="input"][@aria-invalid="true"]');
    }

    public function testColorDisabled(): void
    {
        $form = $this->factory->createNamed('name', ColorType::class, null, ['disabled' => true]);

        $html = $this->renderWidget($form->createView());

        $this->assertMatchesXpath($html, '/input[@type="color"][@data-slot="input"][@disabled="disabled"]');
        $this->assertClasses($html, '/input[@type="color"][@data-slot="input"]', ['disabled:opacity-50']);
    }

    public function testColorWithCustomClass(): void
    {
        $form = $this->factory->createNamed('name', ColorType::class, null, ['attr' => ['class' => 'p-2']]);

        $html = $this->renderWidget($form->createView());

        $this->assertClasses($html, '/input[@type="color"][@data-slot="input"]', ['p-2'], ['p-1']);
    }
}
