<?php

declare(strict_types=1);

namespace TalesFromADev\ShadcnBundle\Form\Extension;

use Symfony\Component\Form\AbstractTypeExtension;
use Symfony\Component\Form\Exception\LogicException;
use Symfony\Component\Form\Extension\Core\Type\ColorType;
use Symfony\Component\Form\Extension\Core\Type\IntegerType;
use Symfony\Component\Form\Extension\Core\Type\NumberType;
use Symfony\Component\Form\Extension\Core\Type\RangeType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\Form\FormInterface;
use Symfony\Component\Form\FormView;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Contracts\Translation\TranslatableInterface;

final class AddonTypeExtension extends AbstractTypeExtension
{
    // They inherit the options of TextType
    private const UNSUPPORTED_TYPES = [
        ColorType::class,
        RangeType::class,
        TextareaType::class,
    ];

    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        if (null === $options['addon_start'] && null === $options['addon_end']) {
            return;
        }

        for ($type = $builder->getType(); null !== $type; $type = $type->getParent()) {
            if (\in_array($type->getInnerType()::class, self::UNSUPPORTED_TYPES, true)) {
                throw new LogicException(\sprintf('The "addon_start" and "addon_end" options are not supported by "%s".', $type->getInnerType()::class));
            }
        }
    }

    public function buildView(FormView $view, FormInterface $form, array $options): void
    {
        $view->vars = array_replace($view->vars, [
            'addon_start' => $options['addon_start'],
            'addon_end' => $options['addon_end'],
            'addon_html' => $options['addon_html'],
        ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'addon_start' => null,
            'addon_end' => null,
            'addon_html' => false,
        ]);

        $resolver->setAllowedTypes('addon_start', ['null', 'string', TranslatableInterface::class]);
        $resolver->setAllowedTypes('addon_end', ['null', 'string', TranslatableInterface::class]);
        $resolver->setAllowedTypes('addon_html', 'bool');
    }

    public static function getExtendedTypes(): iterable
    {
        return [TextType::class, IntegerType::class, NumberType::class];
    }
}
