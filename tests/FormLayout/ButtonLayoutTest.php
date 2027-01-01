<?php

declare(strict_types=1);

namespace TalesFromADev\ShadcnBundle\Tests\FormLayout;

use PHPUnit\Framework\Attributes\DataProvider;
use Symfony\Component\Form\Extension\Core\Type\ButtonType;
use Symfony\Component\Form\Extension\Core\Type\ResetType;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Symfony\Component\OptionsResolver\Exception\InvalidOptionsException;
use TalesFromADev\ShadcnBundle\Tests\AbstractShadcnLayoutTestCase;

final class ButtonLayoutTest extends AbstractShadcnLayoutTestCase
{
    /**
     * @param class-string $type
     */
    #[DataProvider('provideButtons')]
    public function testButton(string $type, string $htmlType, string $background): void
    {
        $form = $this->factory->createNamed('name', $type);

        $html = $this->renderWidget($form->createView());

        $this->assertMatchesXpath($html, \sprintf('/button[@type="%s"][@name="name"][@data-slot="button"][.="[trans]Name[/trans]"]', $htmlType));
        $this->assertClasses($html, '/button', ['h-8', $background, 'disabled:opacity-50']);
    }

    /**
     * @param class-string $type
     */
    #[DataProvider('provideButtons')]
    public function testButtonDisabled(string $type): void
    {
        $form = $this->factory->createNamed('name', $type, null, ['disabled' => true]);

        $html = $this->renderWidget($form->createView());

        $this->assertMatchesXpath($html, '/button[@disabled="disabled"]');
    }

    /**
     * @param class-string $type
     */
    #[DataProvider('provideButtons')]
    public function testButtonWithCustomClass(string $type, string $htmlType, string $background): void
    {
        $form = $this->factory->createNamed('name', $type, null, ['attr' => ['class' => 'bg-destructive']]);

        $html = $this->renderWidget($form->createView());

        $this->assertClasses($html, '/button', ['bg-destructive'], [$background]);
    }

    public static function provideButtons(): iterable
    {
        yield 'button' => [ButtonType::class, 'button', 'bg-background'];
        yield 'reset' => [ResetType::class, 'reset', 'bg-background'];
        yield 'submit' => [SubmitType::class, 'submit', 'bg-primary'];
    }

    /**
     * @param list<string> $expected
     */
    #[DataProvider('provideVariants')]
    public function testVariant(string $variant, array $expected): void
    {
        $form = $this->factory->createNamed('name', SubmitType::class, null, ['button_variant' => $variant]);

        $html = $this->renderWidget($form->createView());

        $this->assertClasses($html, '/button[@type="submit"]', ['h-8', ...$expected], 'default' === $variant ? [] : ['bg-primary', 'text-primary-foreground']);
    }

    public static function provideVariants(): iterable
    {
        yield 'default' => ['default', ['bg-primary', 'text-primary-foreground']];
        yield 'outline' => ['outline', ['bg-background', 'border-border']];
        yield 'secondary' => ['secondary', ['bg-secondary', 'text-secondary-foreground']];
        yield 'ghost' => ['ghost', ['border-transparent', 'hover:bg-muted']];
        yield 'destructive' => ['destructive', ['bg-destructive/10', 'text-destructive', 'focus-visible:ring-destructive/20']];
        yield 'link' => ['link', ['text-primary', 'hover:underline']];
    }

    /**
     * @param list<string> $expected
     * @param list<string> $unexpected
     */
    #[DataProvider('provideSizes')]
    public function testSize(string $size, array $expected, array $unexpected): void
    {
        $form = $this->factory->createNamed('name', SubmitType::class, null, ['button_size' => $size]);

        $html = $this->renderWidget($form->createView());

        $this->assertClasses($html, '/button', ['bg-primary', 'text-primary-foreground', ...$expected], $unexpected);
    }

    public static function provideSizes(): iterable
    {
        yield 'xs' => ['xs', ['h-6', 'px-2', 'text-xs'], ['h-8', 'px-2.5', 'text-sm', 'rounded-lg']];
        yield 'sm' => ['sm', ['h-7', 'px-2.5', 'text-[0.8rem]'], ['h-8', 'text-sm', 'rounded-lg']];
        yield 'default' => ['default', ['h-8', 'px-2.5', 'text-sm'], []];
        yield 'lg' => ['lg', ['h-9', 'px-2.5', 'text-sm'], ['h-8']];
        yield 'icon' => ['icon', ['size-8', 'px-0'], ['h-8', 'px-2.5']];
    }

    public function testVariantAndSizeWithCustomClass(): void
    {
        $form = $this->factory->createNamed('name', ButtonType::class, null, ['button_variant' => 'secondary', 'button_size' => 'sm', 'attr' => ['class' => 'h-12 bg-muted']]);

        $html = $this->renderWidget($form->createView());

        $this->assertClasses($html, '/button', ['h-12', 'bg-muted', 'text-secondary-foreground'], ['h-7', 'bg-secondary']);
    }

    public function testVariantFromTheTemplate(): void
    {
        $form = $this->factory->createNamed('name', SubmitType::class);

        $html = $this->renderWidget($form->createView(), ['button_variant' => 'ghost', 'button_size' => 'lg']);

        $this->assertClasses($html, '/button', ['h-9', 'hover:bg-muted'], ['bg-primary']);
    }

    #[DataProvider('provideInvalidOptions')]
    public function testInvalidOption(string $option): void
    {
        $this->expectException(InvalidOptionsException::class);

        $this->factory->createNamed('name', ButtonType::class, null, [$option => 'invalid']);
    }

    public static function provideInvalidOptions(): iterable
    {
        yield 'variant' => ['button_variant'];
        yield 'size' => ['button_size'];
    }

    public function testButtonRow(): void
    {
        $form = $this->factory->createNamed('name', SubmitType::class, null, ['row_attr' => ['class' => 'justify-end']]);

        $html = $this->renderRow($form->createView());

        $this->assertClasses($html, '/div[./button]', ['flex', 'justify-end']);
    }
}
