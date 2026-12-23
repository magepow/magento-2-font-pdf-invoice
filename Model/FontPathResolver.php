<?php

namespace Magepow\CustomPdfFont\Model;

use Magento\Framework\App\Filesystem\DirectoryList;
use Magento\Framework\Component\ComponentRegistrar;
use Magento\Framework\Component\ComponentRegistrarInterface;
use Magento\Framework\Filesystem;

class FontPathResolver
{
    private $filesystem;

    private $componentRegistrar;

    public function __construct(
        Filesystem $filesystem,
        ComponentRegistrarInterface $componentRegistrar
    ) {
        $this->filesystem = $filesystem;
        $this->componentRegistrar = $componentRegistrar;
    }

    public function resolve(string $relativePath): string
    {
        $rootDirectory = $this->filesystem->getDirectoryRead(DirectoryList::ROOT);
        if ($rootDirectory->isFile($relativePath)) {
            return $rootDirectory->getAbsolutePath($relativePath);
        }

        return $this->componentRegistrar->getPath(
            ComponentRegistrar::MODULE,
            'Magepow_CustomPdfFont'
        ) . '/' . $relativePath;
    }
}
