<?php

declare(strict_types=1);

namespace TalesFromADev\ShadcnBundle\Tests;

use Symfony\Bridge\Twig\Extension\FormExtension;
use Symfony\Bridge\Twig\Extension\TranslationExtension;
use Symfony\Bridge\Twig\Test\FormLayoutTestCase;
use Symfony\Component\Cache\Adapter\ArrayAdapter;
use Symfony\Component\Form\FormError;
use Symfony\Component\Form\FormInterface;
use Symfony\Component\Form\FormRenderer;
use TalesFromADev\ShadcnBundle\Form\Extension\AddonTypeExtension;
use TalesFromADev\ShadcnBundle\Form\Extension\ButtonVariantTypeExtension;
use TalesFromADev\ShadcnBundle\Form\Extension\RowOrientationTypeExtension;
use TalesFromADev\ShadcnBundle\Tests\Fixtures\StubTranslator;
use TalesFromADev\Twig\Extra\Tailwind\TailwindExtension;
use TalesFromADev\Twig\Extra\Tailwind\TailwindRuntime;
use Twig\Environment;
use Twig\RuntimeLoader\FactoryRuntimeLoader;

abstract class AbstractShadcnLayoutTestCase extends FormLayoutTestCase
{
    protected function registerTwigRuntimeLoader(Environment $environment, FormRenderer $renderer): void
    {
        parent::registerTwigRuntimeLoader($environment, $renderer);

        $environment->addRuntimeLoader(new FactoryRuntimeLoader([
            TailwindRuntime::class => static fn (): TailwindRuntime => new TailwindRuntime([], new ArrayAdapter()),
        ]));
    }

    /**
     * @param array<string, mixed> $options
     */
    protected function createInvalidForm(string $type, array $options = []): FormInterface
    {
        $form = $this->factory->createNamed('name', $type, null, $options);
        $form->submit(null);
        $form->addError(new FormError('Error message'));

        return $form;
    }

    /**
     * @param list<string> $expected
     * @param list<string> $unexpected
     */
    protected function assertClasses(string $html, string $xpath, array $expected, array $unexpected = []): void
    {
        $document = new \DOMDocument();
        $document->loadXML('<root>'.$html.'</root>');
        $nodes = (new \DOMXPath($document))->query('/root'.$xpath);
        $this->assertCount(1, $nodes, \sprintf('"%s" matches one element in %s', $xpath, $html));

        $classes = explode(' ', $nodes->item(0)->getAttribute('class'));
        $this->assertSame([], array_values(array_diff($expected, $classes)), 'Missing classes');
        $this->assertSame([], array_values(array_intersect($unexpected, $classes)), 'Unexpected classes');
    }

    protected function getTemplatePaths(): array
    {
        return [
            __DIR__.'/../vendor/symfony/twig-bridge/Resources/views/Form',
            __DIR__.'/../templates/form',
            __DIR__.'/Fixtures/templates',
        ];
    }

    protected function getTypeExtensions(): array
    {
        return [
            new AddonTypeExtension(),
            new ButtonVariantTypeExtension(),
            new RowOrientationTypeExtension(),
        ];
    }

    protected function getTwigExtensions(): array
    {
        return [
            new TranslationExtension(new StubTranslator()),
            new FormExtension(),
            new TailwindExtension(),
        ];
    }

    protected function getThemes(): array
    {
        return [
            'default.html.twig',
        ];
    }
}
