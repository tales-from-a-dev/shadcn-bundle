<?php

declare(strict_types=1);

namespace TalesFromADev\ShadcnBundle\Tests\FormLayout;

use PHPUnit\Framework\Attributes\DataProvider;
use Symfony\Component\Form\Exception\LogicException;
use Symfony\Component\Form\Extension\Core\Type\ColorType;
use Symfony\Component\Form\Extension\Core\Type\EmailType;
use Symfony\Component\Form\Extension\Core\Type\IntegerType;
use Symfony\Component\Form\Extension\Core\Type\NumberType;
use Symfony\Component\Form\Extension\Core\Type\PasswordType;
use Symfony\Component\Form\Extension\Core\Type\RangeType;
use Symfony\Component\Form\Extension\Core\Type\SearchType;
use Symfony\Component\Form\Extension\Core\Type\TelType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\Extension\Core\Type\UrlType;
use Symfony\Component\Translation\TranslatableMessage;
use Symfony\Contracts\Translation\TranslatableInterface;
use TalesFromADev\ShadcnBundle\Tests\AbstractShadcnLayoutTestCase;

final class AddonLayoutTest extends AbstractShadcnLayoutTestCase
{
    #[DataProvider('provideSupportedTypes')]
    public function testAddons(string $type, string $inputType): void
    {
        $form = $this->factory->createNamed('name', $type, null, ['addon_start' => 'Start&', 'addon_end' => 'End']);

        $html = $this->renderWidget($form->createView());

        $this->assertMatchesXpath($html, \sprintf(
            '/div[@data-slot="input-group"][count(./span)=2]
                [
                    ./span[@data-align="inline-start"][.="[trans]Start&[/trans]"]
                    /following-sibling::input[@type="%s"][@id="name"][@data-slot="input-group-control"]
                    /following-sibling::span[@data-align="inline-end"][.="[trans]End[/trans]"]
                ]
            ', $inputType)
        );
    }

    public static function provideSupportedTypes(): iterable
    {
        yield 'text' => [TextType::class, 'text'];
        yield 'email' => [EmailType::class, 'email'];
        yield 'password' => [PasswordType::class, 'password'];
        yield 'search' => [SearchType::class, 'search'];
        yield 'tel' => [TelType::class, 'tel'];
        yield 'integer' => [IntegerType::class, 'number'];
        yield 'number' => [NumberType::class, 'text'];
    }

    public function testAddonOnAUrl(): void
    {
        $form = $this->factory->createNamed('name', UrlType::class, null, ['default_protocol' => null, 'addon_start' => 'Link']);

        $html = $this->renderWidget($form->createView());

        $this->assertMatchesXpath($html, '/div[count(./span)=1]/input[@type="url"]');
    }

    public function testAddonZero(): void
    {
        $form = $this->factory->createNamed('name', TextType::class, null, ['addon_start' => '0', 'translation_domain' => false]);

        $html = $this->renderWidget($form->createView());

        $this->assertMatchesXpath($html, '/div/span[.="0"]');
    }

    public function testAddonWithTranslatableMessage(): void
    {
        $form = $this->factory->createNamed('name', TextType::class, null, ['addon_end' => new TranslatableMessage('unit')]);

        $html = $this->renderWidget($form->createView());

        $this->assertMatchesXpath($html, '/div[count(./span)=1]/span[@data-align="inline-end"][.="[trans]unit[/trans]"]');
    }

    public function testAddonTranslatedToAnEmptyString(): void
    {
        $addon = $this->createStub(TranslatableInterface::class);
        $addon->method('trans')->willReturn('');
        $form = $this->factory->createNamed('name', TextType::class, null, ['addon_start' => $addon]);

        $html = $this->renderWidget($form->createView());

        $this->assertMatchesXpath($html, '/input[@data-slot="input"]');
    }

    public function testAddonIsEscapedByDefault(): void
    {
        $form = $this->factory->createNamed('name', TextType::class, null, ['addon_start' => '<b>B</b>']);

        $html = $this->renderWidget($form->createView());

        $this->assertMatchesXpath($html, '/div/span[not(./b)][.="[trans]<b>B</b>[/trans]"]');
    }

    public function testAddonWithHtml(): void
    {
        $form = $this->factory->createNamed('name', TextType::class, null, ['addon_start' => '<svg></svg>', 'addon_html' => true]);

        $html = $this->renderWidget($form->createView());

        $this->assertMatchesXpath($html, '/div/span/svg');
    }

    public function testInvalid(): void
    {
        $form = $this->createInvalidForm(TextType::class, ['addon_start' => 'Start', 'help' => 'Help text']);

        $html = $this->renderRow($form->createView());

        $this->assertMatchesXpath($html, '/div/div[@data-slot="input-group"]/input[@aria-invalid="true"][@aria-describedby="name_help name_errors"]');
    }

    public function testCustomClassOnTheGroup(): void
    {
        $form = $this->factory->createNamed('name', TextType::class, null, ['addon_start' => 'Start', 'attr' => ['class' => 'h-12']]);

        $html = $this->renderWidget($form->createView());

        $this->assertClasses($html, '/div', ['h-12'], ['h-8']);
        $this->assertClasses($html, '/div/input', ['h-full'], ['h-12']);
    }

    public function testWithoutAddon(): void
    {
        $form = $this->factory->createNamed('name', TextType::class);

        $html = $this->renderWidget($form->createView());

        $this->assertMatchesXpath($html, '/input[@data-slot="input"]');
    }

    #[DataProvider('provideUnsupportedTypes')]
    public function testUnsupportedType(string $type): void
    {
        $this->expectException(LogicException::class);
        $this->expectExceptionMessage(\sprintf('not supported by "%s"', $type));

        $this->factory->createNamed('name', $type, null, ['addon_end' => 'End']);
    }

    public static function provideUnsupportedTypes(): iterable
    {
        yield 'color' => [ColorType::class];
        yield 'range' => [RangeType::class];
        yield 'textarea' => [TextareaType::class];
    }
}
