<?php
declare(strict_types=1);
use GalacticShrine\Ender\Console\Application;
use GalacticShrine\Ender\DependencyInjection\Container;
return static function (Container $Services): void {
    $Services->Get(Application::class)->Add(new App\Command\HelloCommand());
};
