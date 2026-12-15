<?php

declare(strict_types=1);

namespace BEAR\Skeleton\Module;

use BEAR\Package\Context\ProdModule as PackageProdModule;
use BEAR\Package\Module\ReadOnlyAppModule;
use Ray\Di\AbstractModule;

/**
 * Production context: prefix the app context with `prod-` (`prod-hal-app`, `prod-cli-hal-app`)
 *
 * var/tmp and var/log are written under sys_get_temp_dir(); pass directories to ReadOnlyAppModule to fix them.
 */
final class ProdModule extends AbstractModule
{
    protected function configure(): void
    {
        $this->install(new ReadOnlyAppModule());
        $this->install(new PackageProdModule());
    }
}
