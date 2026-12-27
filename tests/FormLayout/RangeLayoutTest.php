<?php

declare(strict_types=1);

namespace TalesFromADev\ShadcnBundle\Tests\FormLayout;

use Symfony\Component\Form\Extension\Core\Type\RangeType;
use TalesFromADev\ShadcnBundle\Tests\AbstractShadcnLayoutTestCase;

final class RangeLayoutTest extends AbstractShadcnLayoutTestCase
{
    public function testRange(): void
    {
        $form = $this->factory->createNamed('name', RangeType::class);

        $html = $this->renderWidget($form->createView());

        $this->assertMatchesXpath($html, '/input[@type="range"][@data-slot="input"][@id="name"][@name="name"][not(@aria-invalid)][not(@disabled)]');
        $this->assertClasses($html, '/input[@type="range"][@data-slot="input"]', ['appearance-none']);
    }

    public function testRangeInvalid(): void
    {
        $form = $this->createInvalidForm(RangeType::class);

        $html = $this->renderWidget($form->createView());

        $this->assertMatchesXpath($html, '/input[@type="range"][@data-slot="input"][@aria-invalid="true"]');
    }

    public function testRangeDisabled(): void
    {
        $form = $this->factory->createNamed('name', RangeType::class, null, ['disabled' => true]);

        $html = $this->renderWidget($form->createView());

        $this->assertMatchesXpath($html, '/input[@type="range"][@data-slot="input"][@disabled="disabled"]');
        $this->assertClasses($html, '/input[@type="range"][@data-slot="input"]', ['disabled:opacity-50']);
    }

    public function testRangeWithCustomClass(): void
    {
        $form = $this->factory->createNamed('name', RangeType::class, null, ['attr' => ['class' => 'h-6']]);

        $html = $this->renderWidget($form->createView());

        $this->assertClasses($html, '/input[@type="range"][@data-slot="input"]', ['h-6'], ['h-4']);
    }
}
