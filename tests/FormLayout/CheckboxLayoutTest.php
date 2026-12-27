<?php

declare(strict_types=1);

namespace TalesFromADev\ShadcnBundle\Tests\FormLayout;

use Symfony\Component\Form\Extension\Core\Type\CheckboxType;
use TalesFromADev\ShadcnBundle\Tests\AbstractShadcnLayoutTestCase;

final class CheckboxLayoutTest extends AbstractShadcnLayoutTestCase
{
    public function testCheckbox(): void
    {
        $form = $this->factory->createNamed('name', CheckboxType::class);

        $html = $this->renderWidget($form->createView());

        $this->assertMatchesXpath($html, '/span[@data-slot="checkbox"]/input[@type="checkbox"][@id="name"][@name="name"][not(@aria-invalid)][not(@disabled)]');
        $this->assertClasses($html, '/span[@data-slot="checkbox"]/input[@type="checkbox"]', ['size-4', 'aria-invalid:border-destructive']);
    }

    public function testCheckboxInvalid(): void
    {
        $form = $this->createInvalidForm(CheckboxType::class);

        $html = $this->renderWidget($form->createView());

        $this->assertMatchesXpath($html, '/span[@data-slot="checkbox"]/input[@type="checkbox"][@aria-invalid="true"]');
    }

    public function testCheckboxDisabled(): void
    {
        $form = $this->factory->createNamed('name', CheckboxType::class, null, ['disabled' => true]);

        $html = $this->renderWidget($form->createView());

        $this->assertMatchesXpath($html, '/span[@data-slot="checkbox"]/input[@type="checkbox"][@disabled="disabled"]');
        $this->assertClasses($html, '/span[@data-slot="checkbox"]/input[@type="checkbox"]', ['disabled:opacity-50']);
    }

    public function testCheckboxWithCustomClass(): void
    {
        $form = $this->factory->createNamed('name', CheckboxType::class, null, ['attr' => ['class' => 'size-6']]);

        $html = $this->renderWidget($form->createView());

        $this->assertClasses($html, '/span[@data-slot="checkbox"]/input[@type="checkbox"]', ['size-6'], ['size-4']);
    }
}
