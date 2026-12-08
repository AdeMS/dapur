<?php

declare(strict_types=1);

namespace App\Format;

use Psr\Container\ContainerInterface;

final class FormatJamFactory
{
    public function __invoke(ContainerInterface $container): FormatJam
    {
        $config = $container->has('config') ? $container->get('config') : [];

        return new FormatJam((string) ($config['format']['jam'] ?? FormatJam::JAM_24));
    }
}
