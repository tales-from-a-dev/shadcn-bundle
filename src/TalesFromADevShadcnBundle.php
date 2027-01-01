<?php

declare(strict_types=1);

namespace TalesFromADev\ShadcnBundle;

use Symfony\Component\DependencyInjection\ContainerBuilder;
use Symfony\Component\DependencyInjection\Loader\Configurator\ContainerConfigurator;
use Symfony\Component\HttpKernel\Bundle\AbstractBundle;
use TalesFromADev\ShadcnBundle\Form\Extension\AddonTypeExtension;
use TalesFromADev\ShadcnBundle\Form\Extension\ButtonVariantTypeExtension;
use TalesFromADev\ShadcnBundle\Form\Extension\RowOrientationTypeExtension;

final class TalesFromADevShadcnBundle extends AbstractBundle
{
    /**
     * @param array<string, mixed> $config
     */
    public function loadExtension(array $config, ContainerConfigurator $container, ContainerBuilder $builder): void
    {
        $container->services()
            ->set('tales_from_a_dev_shadcn.form.type_extension.addon', AddonTypeExtension::class)
                ->tag('form.type_extension')
            ->set('tales_from_a_dev_shadcn.form.type_extension.button_variant', ButtonVariantTypeExtension::class)
                ->tag('form.type_extension')
            ->set('tales_from_a_dev_shadcn.form.type_extension.row_orientation', RowOrientationTypeExtension::class)
                ->tag('form.type_extension')
        ;
    }
}
