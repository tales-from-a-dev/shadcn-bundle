<?php

declare(strict_types=1);

namespace TalesFromADev\ShadcnBundle\Tests\FormLayout;

use Symfony\Component\Form\Extension\Core\Type\RadioType;
use TalesFromADev\ShadcnBundle\Tests\AbstractShadcnLayoutTestCase;

final class RadioLayoutTest extends AbstractShadcnLayoutTestCase
{
    public function testRadio(): void
    {
        $form = $this->factory->createNamed('name', RadioType::class);

        $html = $this->renderWidget($form->createView());

        $this->assertMatchesXpath($html, '/span[@data-slot="radio-group-item"]/input[@type="radio"][@id="name"][@name="name"][not(@aria-invalid)][not(@disabled)]');
        $this->assertClasses($html, '/span[@data-slot="radio-group-item"]/input[@type="radio"]', ['rounded-full', 'aria-invalid:border-destructive']);
    }

    public function testRadioInvalid(): void
    {
        $form = $this->createInvalidForm(RadioType::class);

        $html = $this->renderWidget($form->createView());

        $this->assertMatchesXpath($html, '/span[@data-slot="radio-group-item"]/input[@type="radio"][@aria-invalid="true"]');
    }

    public function testRadioDisabled(): void
    {
        $form = $this->factory->createNamed('name', RadioType::class, null, ['disabled' => true]);

        $html = $this->renderWidget($form->createView());

        $this->assertMatchesXpath($html, '/span[@data-slot="radio-group-item"]/input[@type="radio"][@disabled="disabled"]');
        $this->assertClasses($html, '/span[@data-slot="radio-group-item"]/input[@type="radio"]', ['disabled:opacity-50']);
    }

    public function testRadioWithCustomClass(): void
    {
        $form = $this->factory->createNamed('name', RadioType::class, null, ['attr' => ['class' => 'size-6']]);

        $html = $this->renderWidget($form->createView());

        $this->assertClasses($html, '/span[@data-slot="radio-group-item"]/input[@type="radio"]', ['size-6'], ['size-4']);
    }
}
