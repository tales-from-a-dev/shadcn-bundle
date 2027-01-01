<?php

declare(strict_types=1);

namespace TalesFromADev\ShadcnBundle\Form\Extension;

use Symfony\Component\Form\AbstractTypeExtension;
use Symfony\Component\Form\Extension\Core\Type\ButtonType;
use Symfony\Component\Form\FormInterface;
use Symfony\Component\Form\FormView;
use Symfony\Component\OptionsResolver\OptionsResolver;

final class ButtonVariantTypeExtension extends AbstractTypeExtension
{
    public function buildView(FormView $view, FormInterface $form, array $options): void
    {
        $view->vars = array_replace($view->vars, [
            'button_variant' => $options['button_variant'],
            'button_size' => $options['button_size'],
        ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'button_variant' => null,
            'button_size' => 'default',
        ]);

        $resolver->setAllowedValues('button_variant', [null, 'default', 'outline', 'secondary', 'ghost', 'destructive', 'link']);
        $resolver->setAllowedValues('button_size', ['default', 'xs', 'sm', 'lg', 'icon']);
    }

    public static function getExtendedTypes(): iterable
    {
        return [ButtonType::class];
    }
}
