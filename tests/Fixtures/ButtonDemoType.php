<?php

declare(strict_types=1);

namespace TalesFromADev\ShadcnBundle\Tests\Fixtures;

use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ButtonType;
use Symfony\Component\Form\Extension\Core\Type\FormType;
use Symfony\Component\Form\FormBuilderInterface;

final class ButtonDemoType extends AbstractType
{
    private const ICON = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14"/><path d="M12 5v14"/></svg>';

    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $row = ['label' => false, 'attr' => ['class' => 'flex-row flex-wrap items-center gap-2']];
        $button = ['row_attr' => ['class' => 'w-auto']];

        $variants = $builder->create('variants', FormType::class, $row);
        foreach (['default', 'outline', 'secondary', 'ghost', 'destructive', 'link'] as $variant) {
            $variants->add($variant, ButtonType::class, ['button_variant' => $variant] + $button);
        }

        $sizes = $builder->create('sizes', FormType::class, $row);
        foreach (['xs' => 'Extra small', 'sm' => 'Small', 'default' => 'Default', 'lg' => 'Large'] as $size => $label) {
            $sizes->add($size, ButtonType::class, ['label' => $label, 'button_size' => $size] + $button);
        }
        $sizes->add('icon', ButtonType::class, ['label' => self::ICON, 'label_html' => true, 'button_size' => 'icon', 'attr' => ['aria-label' => 'Add']] + $button);

        $builder->add($variants)->add($sizes);
    }
}
