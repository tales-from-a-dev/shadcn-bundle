<?php

declare(strict_types=1);

namespace TalesFromADev\ShadcnBundle\Tests\Fixtures;

use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\Flow\AbstractFlowType;
use Symfony\Component\Form\Flow\FormFlowBuilderInterface;
use Symfony\Component\Form\Flow\Type\NavigatorFlowType;
use Symfony\Component\Form\Flow\Type\ResetFlowType;
use Symfony\Component\OptionsResolver\OptionsResolver;

final class FlowDemoType extends AbstractFlowType
{
    public function buildFormFlow(FormFlowBuilderInterface $builder, array $options): void
    {
        foreach (['first', 'second', 'third'] as $step) {
            $builder->addStep($step, TextType::class);
        }

        $navigator = $builder->create('navigator', NavigatorFlowType::class, $options['navigator_options']);
        $navigator->add('reset', ResetFlowType::class, $options['reset_options']);
        $builder->add($navigator);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'step_property_path' => '[step]',
            'navigator_options' => [],
            'reset_options' => [],
        ]);
    }
}
