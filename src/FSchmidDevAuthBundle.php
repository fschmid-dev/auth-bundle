<?php

namespace FSchmidDev\AuthBundle;

use FSchmidDev\AuthBundle\DependencyInjection\FSchmidDevAuthExtension;
use Symfony\Component\DependencyInjection\Extension\ExtensionInterface;
use Symfony\Component\HttpKernel\Bundle\AbstractBundle;
use function dirname;

class FSchmidDevAuthBundle extends AbstractBundle
{
    public function getPath(): string
    {
        return dirname(__DIR__);
    }

    public function getContainerExtension(): ?ExtensionInterface
    {
        if (null === $this->extension) {
            $this->extension = new FSchmidDevAuthExtension();
        }

        return $this->extension;
    }
}