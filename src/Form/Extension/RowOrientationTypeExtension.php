<?php

declare(strict_types=1);

namespace TalesFromADev\ShadcnBundle\Form\Extension;

use Symfony\Component\Form\AbstractTypeExtension;
use Symfony\Component\Form\Extension\Core\Type\FormType;
use Symfony\Component\Form\FormInterface;
use Symfony\Component\Form\FormView;
use Symfony\Component\OptionsResolver\OptionsResolver;

final class RowOrientationTypeExtension extends AbstractTypeExtension
{
    public function buildView(FormView $view, FormInterface $form, array $options): void
    {
        $view->vars['row_orientation'] = $options['row_orientation'] ?? $view->parent?->vars['row_orientation'] ?? 'vertical';
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'row_orientation' => null,
        ]);

        $resolver->setAllowedValues('row_orientation', [null, 'vertical', 'horizontal', 'responsive']);
    }

    public static function getExtendedTypes(): iterable
    {
        return [FormType::class];
    }
}
