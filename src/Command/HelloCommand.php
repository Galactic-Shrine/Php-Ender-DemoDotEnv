<?php
declare(strict_types=1);
namespace App\Command;
use GalacticShrine\Ender\Console\Command\CommandInterface;
use GalacticShrine\Ender\Console\Output\OutputInterface;
final class HelloCommand implements CommandInterface
{
    public function __construct(private readonly string $Greeting) {}
    public function GetName(): string { return 'hello'; }
    public function GetDescription(): string { return 'Print a greeting.'; }
    public function Execute(array $Arguments, OutputInterface $Output): int
    {
        $Output->Writeln($this->Greeting);
        return 0;
    }
}
