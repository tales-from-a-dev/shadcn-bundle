<?php

declare(strict_types=1);

namespace TalesFromADev\ShadcnBundle\Tests\Fixtures;

use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ButtonType;
use Symfony\Component\Form\Extension\Core\Type\CheckboxType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\CollectionType;
use Symfony\Component\Form\Extension\Core\Type\ColorType;
use Symfony\Component\Form\Extension\Core\Type\DateIntervalType;
use Symfony\Component\Form\Extension\Core\Type\DateTimeType;
use Symfony\Component\Form\Extension\Core\Type\DateType;
use Symfony\Component\Form\Extension\Core\Type\EmailType;
use Symfony\Component\Form\Extension\Core\Type\FileType;
use Symfony\Component\Form\Extension\Core\Type\IntegerType;
use Symfony\Component\Form\Extension\Core\Type\MoneyType;
use Symfony\Component\Form\Extension\Core\Type\PasswordType;
use Symfony\Component\Form\Extension\Core\Type\PercentType;
use Symfony\Component\Form\Extension\Core\Type\RangeType;
use Symfony\Component\Form\Extension\Core\Type\RepeatedType;
use Symfony\Component\Form\Extension\Core\Type\ResetType;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\Extension\Core\Type\TimeType;
use Symfony\Component\Form\Extension\Core\Type\WeekType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use TalesFromADev\ShadcnBundle\Form\Type\CardChoiceType;
use TalesFromADev\ShadcnBundle\Form\Type\SwitchType;
use TalesFromADev\ShadcnBundle\Form\Type\ToggleGroupType;

final class DemoType extends AbstractType
{
    private const PLANS = ['Free' => 'free', 'Pro' => 'pro', 'Team' => 'team'];

    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $years = range(2020, 2030);
        $date = new \DateTimeImmutable('2026-03-14 09:30:00');

        $builder
            ->add('name', TextType::class, ['help' => 'This is your public display name.', 'attr' => ['placeholder' => 'shadcn']])
            ->add('email', EmailType::class, ['attr' => ['placeholder' => 'm@example.com']])
            ->add('username', TextType::class, ['disabled' => true, 'data' => 'evilrabbit', 'help' => 'Your username cannot be changed.'])
            ->add('password', RepeatedType::class, [
                'type' => PasswordType::class,
                'first_options' => ['label' => 'Password', 'help' => '<ul class="ms-4 list-disc"><li>8 characters or more</li><li>At least one digit</li></ul>', 'help_html' => true],
                'second_options' => ['label' => 'Confirm password'],
            ])
            ->add('website', TextType::class, ['addon_start' => 'https://', 'attr' => ['placeholder' => 'example.com']])
            ->add('bio', TextareaType::class, ['attr' => ['rows' => 3, 'placeholder' => 'Tell us about yourself']])
            ->add('plan', ChoiceType::class, ['choices' => self::PLANS, 'help' => 'You can change it at any time.'])
            ->add('support', CardChoiceType::class, [
                'choices' => ['Community' => 'community', 'Priority' => 'priority'],
                'choice_description' => ['Community' => 'Answers from other users.', 'Priority' => 'A reply within one day.'],
                'placeholder' => false,
                'data' => 'priority',
                'attr' => ['class' => 'sm:grid-cols-2'],
            ])
            ->add('interests', ChoiceType::class, ['choices' => ['Design' => 'design', 'Development' => 'development', 'Marketing' => 'marketing'], 'multiple' => true])
            ->add('billing', ChoiceType::class, [
                'choices' => ['Monthly' => 'monthly', 'Yearly' => 'yearly', 'Lifetime (sold out)' => 'lifetime'],
                'expanded' => true,
                'placeholder' => false,
                'data' => 'monthly',
                'choice_attr' => ['Lifetime (sold out)' => ['disabled' => true]],
                'help' => 'Yearly plans are cheaper.',
            ])
            ->add('period', ToggleGroupType::class, ['choices' => ['Day' => 'day', 'Week' => 'week', 'Month' => 'month'], 'placeholder' => false, 'data' => 'week'])
            ->add('channels', ChoiceType::class, ['choices' => ['Email' => 'email', 'SMS' => 'sms', 'Push' => 'push'], 'expanded' => true, 'multiple' => true, 'data' => ['email'], 'attr' => ['class' => 'flex gap-4']])
            ->add('seats', IntegerType::class, ['data' => 5])
            ->add('budget', MoneyType::class, ['data' => 1200, 'help' => 'Per month.'])
            ->add('discount', PercentType::class, ['type' => 'integer', 'data' => 15])
            ->add('volume', RangeType::class, ['data' => 40])
            ->add('color', ColorType::class, ['data' => '#e11d48'])
            ->add('avatar', FileType::class, ['help' => 'PNG or JPEG, 2 MB maximum.'])
            ->add('birthday', DateType::class, ['widget' => 'choice', 'years' => $years, 'data' => $date])
            ->add('start', DateType::class, ['data' => $date])
            ->add('reminder', TimeType::class, ['widget' => 'choice', 'with_seconds' => true, 'data' => $date])
            ->add('meeting', DateTimeType::class, ['widget' => 'choice', 'years' => $years, 'data' => $date])
            ->add('duration', DateIntervalType::class, ['widget' => 'integer', 'with_invert' => true, 'labels' => ['invert' => 'Count backwards']])
            ->add('week', WeekType::class, ['widget' => 'choice', 'input' => 'array', 'years' => $years, 'data' => ['year' => 2026, 'week' => 11]])
            ->add('guests', CollectionType::class, ['entry_type' => EmailType::class, 'entry_options' => ['label' => 'Guest'], 'data' => ['guest@example.com'], 'error_bubbling' => false])
            ->add('newsletter', SwitchType::class, ['data' => true, 'help' => 'Receive one email per month.'])
            ->add('public', SwitchType::class, ['label' => 'Public profile'])
            ->add('terms', CheckboxType::class, ['label' => 'I have read and accept the <a class="underline" href="#">terms of service</a>, and the <a class="underline" href="#">privacy policy</a>.', 'label_html' => true])
            ->add('preview', ButtonType::class)
            ->add('reset', ResetType::class)
            ->add('save', SubmitType::class)
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'required' => false,
        ]);
    }
}
