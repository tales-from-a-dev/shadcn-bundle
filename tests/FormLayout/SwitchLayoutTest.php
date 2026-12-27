<?php

declare(strict_types=1);

namespace TalesFromADev\ShadcnBundle\Tests\FormLayout;

use TalesFromADev\ShadcnBundle\Form\Type\SwitchType;
use TalesFromADev\ShadcnBundle\Tests\AbstractShadcnLayoutTestCase;

final class SwitchLayoutTest extends AbstractShadcnLayoutTestCase
{
    public function testSwitch(): void
    {
        $form = $this->factory->createNamed('name', SwitchType::class);

        $html = $this->renderWidget($form->createView());

        $this->assertMatchesXpath($html, '/input[@type="checkbox"][@role="switch"][@data-slot="switch"][@id="name"][@name="name"][not(@aria-invalid)][not(@disabled)]');
        $this->assertClasses($html, '/input[@type="checkbox"][@role="switch"][@data-slot="switch"]', ['w-8', 'aria-invalid:border-destructive']);
    }

    public function testSwitchInvalid(): void
    {
        $form = $this->createInvalidForm(SwitchType::class);

        $html = $this->renderWidget($form->createView());

        $this->assertMatchesXpath($html, '/input[@type="checkbox"][@role="switch"][@data-slot="switch"][@aria-invalid="true"]');
    }

    public function testSwitchDisabled(): void
    {
        $form = $this->factory->createNamed('name', SwitchType::class, null, ['disabled' => true]);

        $html = $this->renderWidget($form->createView());

        $this->assertMatchesXpath($html, '/input[@type="checkbox"][@role="switch"][@data-slot="switch"][@disabled="disabled"]');
        $this->assertClasses($html, '/input[@type="checkbox"][@role="switch"][@data-slot="switch"]', ['disabled:opacity-50']);
    }

    public function testSwitchWithCustomClass(): void
    {
        $form = $this->factory->createNamed('name', SwitchType::class, null, ['attr' => ['class' => 'w-12']]);

        $html = $this->renderWidget($form->createView());

        $this->assertClasses($html, '/input[@type="checkbox"][@role="switch"][@data-slot="switch"]', ['w-12'], ['w-8']);
    }
}
