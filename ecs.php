<?php

declare(strict_types=1);

use fostercommerce\ecs\ECSConfig;

return ECSConfig::configure()->withPaths([
    __DIR__ . '/sets',
    __DIR__ . '/src',
    __FILE__,
]);
