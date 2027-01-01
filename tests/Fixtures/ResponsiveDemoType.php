<?php

declare(strict_types=1);

namespace TalesFromADev\ShadcnBundle\Tests\Fixtures;

use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\EmailType;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use TalesFromADev\ShadcnBundle\Form\Type\SwitchType;

final class ResponsiveDemoType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('name', TextType::class, ['help' => 'Provide your full name for identification.', 'attr' => ['placeholder' => 'Evil Rabbit']])
            ->add('email', EmailType::class, ['attr' => ['placeholder' => 'm@example.com']])
            ->add('website', TextType::class, ['addon_start' => 'https://', 'help' => 'Displayed on your public profile.', 'attr' => ['placeholder' => 'example.com']])
            ->add('plan', ChoiceType::class, ['choices' => ['Free' => 'free', 'Pro' => 'pro', 'Team' => 'team'], 'placeholder' => false])
            ->add('bio', TextareaType::class, ['help' => 'A few words about yourself.', 'attr' => ['rows' => 3, 'placeholder' => 'I like to...']])
            ->add('newsletter', SwitchType::class, ['data' => true, 'help' => 'Receive one email per month.'])
            ->add('save', SubmitType::class)
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'required' => false,
            'row_orientation' => 'responsive',
        ]);
    }
}
