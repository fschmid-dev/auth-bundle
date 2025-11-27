<?php

namespace FSchmidDev\AuthBundle\DependencyInjection;

use Symfony\Component\Config\Definition\Builder\TreeBuilder;
use Symfony\Component\Config\Definition\ConfigurationInterface;

class Configuration implements ConfigurationInterface
{
    public function getConfigTreeBuilder(): TreeBuilder
    {
        $treeBuilder = new TreeBuilder('fschmid_auth');
        $rootNode = $treeBuilder->getRootNode();

        $rootNode
            ->children()
                // Shared Secret für Webhooks (required!)
                ->scalarNode('webhook_secret')
                    ->isRequired()
                    ->cannotBeEmpty()
                    ->info('Shared secret used to sign and verify webhooks (HMAC SHA256)')
                ->end()

                // Identity Provider Section (active for account.fschmid.dev)
                ->arrayNode('idp')
                    ->canBeEnabled()
                    ->info('Enable this if the app acts as the OAuth2 Server')
                ->end()

                // Service Provider Section (Apps)
                ->arrayNode('sp')
                    ->canBeEnabled()
                    ->info('Enable this if the app is a client/consumer')
                ->end()
            ->end();

        return $treeBuilder;
    }
}