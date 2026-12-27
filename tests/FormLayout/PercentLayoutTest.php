<?php

declare(strict_types=1);

namespace TalesFromADev\ShadcnBundle\Tests\FormLayout;

use PHPUnit\Framework\Attributes\DataProvider;
use Symfony\Component\Form\Extension\Core\Type\PercentType;
use TalesFromADev\ShadcnBundle\Tests\AbstractShadcnLayoutTestCase;

final class PercentLayoutTest extends AbstractShadcnLayoutTestCase
{
    #[DataProvider('provideSymbols')]
    public function testPercent(string|bool $symbol, string $expected): void
    {
        $form = $this->factory->createNamed('name', PercentType::class, null, ['symbol' => $symbol, 'rounding_mode' => \NumberFormatter::ROUND_CEILING]);

        $html = $this->renderWidget($form->createView());

        $this->assertMatchesXpath($html, \sprintf('/div[@data-slot="input-group"][./input[@id="name"]/following-sibling::span[@data-align="inline-end"][.="%s"]]', $expected));
    }

    public static function provideSymbols(): iterable
    {
        yield 'default' => ['%', '%'];
        yield 'custom' => ['‱', '‱'];
    }

    public function testPercentWithoutSymbol(): void
    {
        $form = $this->factory->createNamed('name', PercentType::class, null, ['symbol' => false, 'rounding_mode' => \NumberFormatter::ROUND_CEILING]);

        $html = $this->renderWidget($form->createView());

        $this->assertMatchesXpath($html, '/input[@data-slot="input"]');
    }

    public function testPercentInvalid(): void
    {
        $form = $this->createInvalidForm(PercentType::class, ['rounding_mode' => \NumberFormatter::ROUND_CEILING]);

        $html = $this->renderWidget($form->createView());

        $this->assertMatchesXpath($html, '/div/input[@aria-invalid="true"]');
    }
}
