<?php

namespace FSchmidDev\AuthBundle\DependencyInjection;

use Symfony\Component\Config\FileLocator;
use Symfony\Component\DependencyInjection\ContainerBuilder;
use Symfony\Component\DependencyInjection\Extension\Extension;
use Symfony\Component\DependencyInjection\Loader\YamlFileLoader;

class FSchmidDevAuthExtension extends Extension
{
    public function getAlias(): string
    {
        return 'fschmid_auth';
    }

    public function load(array $configs, ContainerBuilder $container)
    {
        $configuration = new Configuration();
        $config = $this->processConfiguration($configuration, $configs);

        $loader = new YamlFileLoader(
            $container,
            new FileLocator(__DIR__ . '/../../config')
        );

        // Set the Webhook Secret as Parameter, so Services can access it
        $container->setParameter('fschmid_auth.webhook_secret', $config['webhook_secret']);

        // Load Shared Services (necessary for both Sides)
        // e.g. DTOs, WebhookSigner, Enums, ...
        $loader->load('services.yaml');

        if ($this->isConfigEnabled($container, $config['idp'])) {
            $loader->load('idp.yaml');
        }

        if ($this->isConfigEnabled($container, $config['sp'])) {
            $loader->load('sp.yaml');
        }
    }
}