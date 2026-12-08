<?php

declare(strict_types=1);

namespace App\View\Helper;

use App\Format\MataUangTampil;
use Psr\Container\ContainerInterface;

final class UangFactory
{
    public function __invoke(ContainerInterface $container): Uang
    {
        return new Uang($container->has(MataUangTampil::class) ? $container->get(MataUangTampil::class) : new MataUangTampil());
    }
}
