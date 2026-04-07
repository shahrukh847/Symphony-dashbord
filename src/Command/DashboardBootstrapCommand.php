<?php

declare(strict_types=1);

namespace App\Command;

use App\Dashboard\Application\Command\SeedDashboardDatasetCommand;
use App\Dashboard\Application\Command\SeedDashboardDatasetHandler;
use App\Dashboard\Infrastructure\Schema\DashboardSchemaManager;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Input\InputOption;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Style\SymfonyStyle;

#[AsCommand(name: 'app:dashboard:bootstrap', description: 'Creates schema and seeds the dashboard dataset.')]
final class DashboardBootstrapCommand extends Command
{
    public function __construct(
        private readonly DashboardSchemaManager $schemaManager,
        private readonly SeedDashboardDatasetHandler $seedHandler,
        private readonly int $defaultRecordCount,
    ) {
        parent::__construct();
    }

    protected function configure(): void
    {
        $this
            ->addOption('records', null, InputOption::VALUE_REQUIRED, 'Number of synthetic records to generate.', (string) $this->defaultRecordCount)
            ->addOption('force', null, InputOption::VALUE_NONE, 'Re-seed even if enough rows already exist.');
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $io = new SymfonyStyle($input, $output);
        $this->schemaManager->synchronize();

        $records = (int) $input->getOption('records');
        $seeded = ($this->seedHandler)(new SeedDashboardDatasetCommand($records, (bool) $input->getOption('force')));

        $io->success(sprintf(
            'Dashboard storage is ready. %d records are available on the write side and a projection rebuild has been queued on the async transport.',
            $seeded,
        ));
        $io->writeln('Next step: run `php bin/console messenger:consume async --limit=1` to build the optimized dashboard read model.');

        return Command::SUCCESS;
    }
}
