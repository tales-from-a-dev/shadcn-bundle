<?php

declare(strict_types=1);

namespace TalesFromADev\ShadcnBundle\Tests;

use PHPUnit\Framework\Attributes\DataProvider;
use Symfony\Bundle\FrameworkBundle\Test\KernelTestCase;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\HttpKernel\KernelInterface;
use TalesFromADev\ShadcnBundle\Tests\Fixtures\TestKernel;

final class BundleTest extends KernelTestCase
{
    private const THEME = '@TalesFromADevShadcn/form/default.html.twig';

    /**
     * @param list<string> $formThemes
     */
    #[DataProvider('provideFormThemes')]
    public function testRenderWithConfiguredThemes(array $formThemes, string $expectedClasses): void
    {
        self::bootKernel(['form_themes' => $formThemes]);
        $container = self::getContainer();
        $form = $container->get('test.form.factory')->createNamed('name', TextType::class, null, ['attr' => ['class' => 'w-40']]);

        $html = $container->get('twig')->createTemplate('{{ form_widget(form) }}')->render(['form' => $form->createView()]);

        $this->assertStringContainsString($expectedClasses, $html);
        $this->assertStringContainsString('w-40', $html);
        $this->assertStringNotContainsString('w-full', $html);
    }

    public static function provideFormThemes(): iterable
    {
        yield 'bundle theme' => [[self::THEME], 'class="h-8 min-w-0 rounded-lg'];
        yield 'block overridden for all forms' => [[self::THEME, 'custom.html.twig'], 'class="custom-input h-12 w-40"'];
    }

    public function testAddonOptionsAreRegistered(): void
    {
        self::bootKernel(['form_themes' => [self::THEME]]);
        $container = self::getContainer();
        $form = $container->get('test.form.factory')->createNamed('name', TextType::class, null, ['addon_start' => 'https://']);

        $html = $container->get('twig')->createTemplate('{{ form_widget(form) }}')->render(['form' => $form->createView()]);

        $this->assertStringContainsString('data-slot="input-group"', $html);
        $this->assertStringContainsString('>https://</span>', $html);
    }

    public function testButtonOptionsAreRegistered(): void
    {
        self::bootKernel(['form_themes' => [self::THEME]]);
        $container = self::getContainer();
        $form = $container->get('test.form.factory')->createNamed('name', SubmitType::class, null, ['button_variant' => 'secondary']);

        $html = $container->get('twig')->createTemplate('{{ form_widget(form) }}')->render(['form' => $form->createView()]);

        $this->assertStringContainsString('bg-secondary', $html);
    }

    public function testRowOrientationOptionIsRegistered(): void
    {
        self::bootKernel(['form_themes' => [self::THEME]]);
        $container = self::getContainer();
        $form = $container->get('test.form.factory')->createNamed('name', TextType::class, null, ['row_orientation' => 'responsive']);

        $html = $container->get('twig')->createTemplate('{{ form_row(form) }}')->render(['form' => $form->createView()]);

        $this->assertStringContainsString('data-orientation="responsive"', $html);
    }

    /**
     * @param array{form_themes?: list<string>} $options
     */
    protected static function createKernel(array $options = []): KernelInterface
    {
        return new TestKernel($options['form_themes'] ?? []);
    }
}
