<?php

declare(strict_types=1);

namespace TalesFromADev\ShadcnBundle\Tests;

use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\FormType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormView;

final class ThemeOverrideTest extends AbstractShadcnLayoutTestCase
{
    public function testOverrideForOneForm(): void
    {
        $customView = $this->createView('custom');
        $otherView = $this->createView('other');
        $this->setTheme($customView, ['custom.html.twig']);

        $customHtml = $this->renderWidget($customView);
        $otherHtml = $this->renderWidget($otherView);

        $this->assertClasses($customHtml, '//input', ['custom-input', 'h-12'], ['h-8']);
        $this->assertClasses($customHtml, '//label', ['font-medium']);
        $this->assertClasses($otherHtml, '//input', ['h-8'], ['custom-input']);
    }

    public function testExtendDefaultClasses(): void
    {
        $view = $this->createView('custom');
        $this->setTheme($view, ['extended.html.twig']);

        $html = $this->renderWidget($view);

        $this->assertClasses($html, '//input', ['w-full', 'h-12'], ['h-8']);
    }

    public function testOverrideIcon(): void
    {
        $view = $this->factory->createNamed('name', ChoiceType::class)->createView();
        $this->setTheme($view, ['extended.html.twig']);

        $html = $this->renderWidget($view);

        $this->assertClasses($html, '/div[not(.//*[local-name()="svg"])]/i', ['size-4']);
    }

    public function testAttrWinsOverAnOverriddenBlock(): void
    {
        $view = $this->createView('custom', ['class' => 'h-16']);
        $this->setTheme($view, ['custom.html.twig']);

        $html = $this->renderWidget($view);

        $this->assertClasses($html, '//input', ['custom-input', 'h-16'], ['h-12']);
    }

    /**
     * @param array<string, string> $attr
     */
    private function createView(string $name, array $attr = []): FormView
    {
        return $this->factory->createNamedBuilder($name, FormType::class)
            ->add('text', TextType::class, ['attr' => $attr])
            ->getForm()
            ->createView();
    }
}
