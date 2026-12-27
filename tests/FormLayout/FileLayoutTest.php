<?php

declare(strict_types=1);

namespace TalesFromADev\ShadcnBundle\Tests\FormLayout;

use Symfony\Component\Form\Extension\Core\Type\FileType;
use TalesFromADev\ShadcnBundle\Tests\AbstractShadcnLayoutTestCase;

final class FileLayoutTest extends AbstractShadcnLayoutTestCase
{
    public function testFile(): void
    {
        $form = $this->factory->createNamed('name', FileType::class);

        $html = $this->renderWidget($form->createView());

        $this->assertMatchesXpath($html, '/input[@type="file"][@data-slot="input"][@id="name"][@name="name"][not(@aria-invalid)][not(@disabled)]');
        $this->assertClasses($html, '/input[@type="file"][@data-slot="input"]', ['file:h-6', 'aria-invalid:border-destructive']);
    }

    public function testFileInvalid(): void
    {
        $form = $this->createInvalidForm(FileType::class);

        $html = $this->renderWidget($form->createView());

        $this->assertMatchesXpath($html, '/input[@type="file"][@data-slot="input"][@aria-invalid="true"]');
    }

    public function testFileDisabled(): void
    {
        $form = $this->factory->createNamed('name', FileType::class, null, ['disabled' => true]);

        $html = $this->renderWidget($form->createView());

        $this->assertMatchesXpath($html, '/input[@type="file"][@data-slot="input"][@disabled="disabled"]');
        $this->assertClasses($html, '/input[@type="file"][@data-slot="input"]', ['disabled:opacity-50']);
    }

    public function testFileWithCustomClass(): void
    {
        $form = $this->factory->createNamed('name', FileType::class, null, ['attr' => ['class' => 'h-12']]);

        $html = $this->renderWidget($form->createView());

        $this->assertClasses($html, '/input[@type="file"][@data-slot="input"]', ['h-12'], ['h-8']);
    }
}
