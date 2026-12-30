<?php

declare(strict_types=1);

namespace TalesFromADev\ShadcnBundle\Form\Type;

use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\ChoiceList\ChoiceListInterface;
use Symfony\Component\Form\ChoiceList\View\ChoiceView;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\FormInterface;
use Symfony\Component\Form\FormView;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\PropertyAccess\PropertyAccess;
use Symfony\Component\PropertyAccess\PropertyPath;
use Symfony\Contracts\Translation\TranslatableInterface;

final class CardChoiceType extends AbstractType
{
    public function finishView(FormView $view, FormInterface $form, array $options): void
    {
        // Added in symfony/form 8.2
        if (!property_exists(ChoiceView::class, 'help')) {
            $this->addChoiceHelp($view, $form, $options);
        }

        foreach ($view as $entryView) {
            array_splice($entryView->vars['block_prefixes'], -1, 0, 'card_choice_entry');
            $entryView->vars['cache_key'] .= '_card_choice_entry';
        }
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'expanded' => true,
        ]);

        $resolver->setAllowedValues('expanded', true);

        // Added in symfony/form 8.2
        if (!$resolver->isDefined('choice_help')) {
            $resolver->setDefault('choice_help', null);
            $resolver->setAllowedTypes('choice_help', ['null', 'array', 'callable', 'string', PropertyPath::class]);
        }
    }

    public function getParent(): string
    {
        return ChoiceType::class;
    }

    public function getBlockPrefix(): string
    {
        return 'card_choice';
    }

    private function addChoiceHelp(FormView $view, FormInterface $form, array $options): void
    {
        /** @var ChoiceListInterface $choiceList */
        $choiceList = $form->getConfig()->getAttribute('choice_list');
        $choices = $choiceList->getChoices();
        $keys = $choiceList->getOriginalKeys();
        $choiceHelp = $options['choice_help'];

        if (\is_string($choiceHelp) || $choiceHelp instanceof PropertyPath) {
            $accessor = PropertyAccess::createPropertyAccessor();
            $path = $choiceHelp;
            $choiceHelp = static fn (mixed $choice): mixed => $accessor->getValue($choice, $path);
        }

        foreach ($view as $entryView) {
            $value = $entryView->vars['value'];

            // The placeholder is an entry without a matching choice
            if (!\array_key_exists($value, $choices)) {
                continue;
            }

            $help = \is_callable($choiceHelp)
                ? $choiceHelp($choices[$value], $keys[$value], $value)
                : $choiceHelp[$keys[$value]] ?? null;

            // The "trans" filter rejects parameters for a translatable message
            if ($help instanceof TranslatableInterface) {
                $entryView->vars['help_translation_parameters'] = [];
            } elseif (null !== $help) {
                $help = (string) $help;
            }

            $entryView->vars['help'] = $help;
            $entryView->vars['help_html'] = $options['help_html'];
        }
    }
}
