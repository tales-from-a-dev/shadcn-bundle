<?php

declare(strict_types=1);

namespace TalesFromADev\ShadcnBundle\Form\Type;

use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\FormInterface;
use Symfony\Component\Form\FormView;
use Symfony\Component\OptionsResolver\OptionsResolver;

final class ToggleGroupType extends AbstractType
{
    public function finishView(FormView $view, FormInterface $form, array $options): void
    {
        foreach ($view as $entryView) {
            array_splice($entryView->vars['block_prefixes'], -1, 0, 'toggle_group_entry');
            $entryView->vars['cache_key'] .= '_toggle_group_entry';
        }
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'expanded' => true,
        ]);

        $resolver->setAllowedValues('expanded', true);

        // Added in symfony/form 8.2, a button has no room to display it
        if ($resolver->isDefined('choice_help')) {
            $resolver->setAllowedValues('choice_help', null);
        }
    }

    public function getParent(): string
    {
        return ChoiceType::class;
    }

    public function getBlockPrefix(): string
    {
        return 'toggle_group';
    }
}
