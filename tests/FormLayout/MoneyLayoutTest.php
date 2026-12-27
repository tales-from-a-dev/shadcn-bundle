<?php

declare(strict_types=1);

namespace TalesFromADev\ShadcnBundle\Tests\FormLayout;

use Symfony\Component\Form\Extension\Core\Type\MoneyType;
use TalesFromADev\ShadcnBundle\Tests\AbstractShadcnLayoutTestCase;

final class MoneyLayoutTest extends AbstractShadcnLayoutTestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        \Locale::setDefault('en');
    }

    public function testMoneyWithSymbolBefore(): void
    {
        $form = $this->factory->createNamed('name', MoneyType::class, 12);

        $html = $this->renderWidget($form->createView());

        $this->assertMatchesXpath($html,
            '/div[@data-slot="input-group"]
                [count(./span)=1]
                [
                    ./span[@data-align="inline-start"][.="€"]
                    /following-sibling::input[@type="text"][@id="name"][@data-slot="input-group-control"][@value="12.00"]
                ]
            '
        );
    }

    public function testMoneyWithSymbolAfter(): void
    {
        \Locale::setDefault('fr');
        $form = $this->factory->createNamed('name', MoneyType::class);

        $html = $this->renderWidget($form->createView());

        $this->assertMatchesXpath($html, '/div[count(./span)=1][./input/following-sibling::span[@data-align="inline-end"][.="€"]]');
    }

    public function testMoneyWithoutCurrency(): void
    {
        $form = $this->factory->createNamed('name', MoneyType::class, null, ['currency' => false]);

        $html = $this->renderWidget($form->createView());

        $this->assertMatchesXpath($html, '/input[@data-slot="input"]');
    }

    public function testMoneyInvalid(): void
    {
        $form = $this->createInvalidForm(MoneyType::class);

        $html = $this->renderWidget($form->createView());

        $this->assertMatchesXpath($html, '/div/input[@aria-invalid="true"]');
        $this->assertClasses($html, '/div', ['has-aria-invalid:border-destructive']);
    }

    public function testMoneyDisabled(): void
    {
        $form = $this->factory->createNamed('name', MoneyType::class, null, ['disabled' => true]);

        $html = $this->renderWidget($form->createView());

        $this->assertMatchesXpath($html, '/div/input[@disabled="disabled"]');
        $this->assertClasses($html, '/div', ['has-disabled:opacity-50']);
    }

    public function testMoneyWithCustomClassOnTheGroup(): void
    {
        $form = $this->factory->createNamed('name', MoneyType::class, null, ['attr' => ['class' => 'h-12', 'placeholder' => 'Amount']]);

        $html = $this->renderWidget($form->createView());

        $this->assertClasses($html, '/div', ['h-12'], ['h-8']);
        $this->assertClasses($html, '/div/input[@placeholder="[trans]Amount[/trans]"]', ['h-full'], ['h-12']);
    }
}
