<?php

declare(strict_types=1);

namespace InSquare\PimcoreLinkedinBundle;

use InSquare\PimcoreLinkedinBundle\DependencyInjection\InSquarePimcoreLinkedinExtension;
use Pimcore\Extension\Bundle\AbstractPimcoreBundle;
use Pimcore\Extension\Bundle\Installer\InstallerInterface;
use Symfony\Component\DependencyInjection\Extension\ExtensionInterface;

final class InSquarePimcoreLinkedinBundle extends AbstractPimcoreBundle
{
    public function getRoutesPath(): ?string
    {
        return __DIR__ . '/Resources/config/routing.yaml';
    }

    public function getInstaller(): ?InstallerInterface
    {
        return $this->container->get(Installer::class);
    }

    public function getContainerExtension(): ?ExtensionInterface
    {
        if (null === $this->extension) {
            $this->extension = new InSquarePimcoreLinkedinExtension();
        }

        return $this->extension;
    }
}
