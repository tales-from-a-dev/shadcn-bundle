<?php

declare(strict_types=1);

namespace TalesFromADev\ShadcnBundle\Tests\FormLayout;

use PHPUnit\Framework\Attributes\DataProvider;
use Symfony\Component\Form\Extension\Core\Type\ButtonType;
use Symfony\Component\Form\Extension\Core\Type\ResetType;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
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

    public function testButtonRow(): void
    {
        $form = $this->factory->createNamed('name', SubmitType::class, null, ['row_attr' => ['class' => 'justify-end']]);

        $html = $this->renderRow($form->createView());

        $this->assertClasses($html, '/div[./button]', ['flex', 'justify-end']);
    }
}
