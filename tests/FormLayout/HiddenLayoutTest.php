<?php

declare(strict_types=1);

namespace TalesFromADev\ShadcnBundle\Tests\FormLayout;

use Symfony\Component\Form\Extension\Core\Type\HiddenType;
use TalesFromADev\ShadcnBundle\Tests\AbstractShadcnLayoutTestCase;

final class HiddenLayoutTest extends AbstractShadcnLayoutTestCase
{
    public function testHidden(): void
    {
        $form = $this->createInvalidForm(HiddenType::class);

        $html = $this->renderRow($form->createView());

        $this->assertMatchesXpath($html, '/input[@type="hidden"][@id="name"][not(@class)][not(@aria-invalid)][not(@data-slot)]');
    }
}
