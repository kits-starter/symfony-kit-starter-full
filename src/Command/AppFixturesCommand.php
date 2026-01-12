<?php

namespace App\Command;

use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Process\Process;

#[AsCommand(name: 'app:fixtures:load', description: 'Load app fixtures')]
class AppFixturesCommand extends Command
{
    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $environment = $this->getApplication()->getKernel()->getEnvironment();
        if ('prod' === $environment) {
            $output->writeln('<error>Cette commande ne peut pas être exécuté en environnement de production.</error>');

            return Command::FAILURE;
        }

        $commands = [
            ['php', 'bin/console', 'doctrine:database:drop', '--force', '--if-exists'],
            ['php', 'bin/console', 'doctrine:database:create'],
            ['php', 'bin/console', 'doctrine:migrations:migrate', '-n'],
            ['php', 'bin/console', 'doctrine:fixtures:load', '-n', '--append'],
        ];

        foreach ($commands as $cmd) {
            $process = new Process($cmd);
            $process->run(function ($type, $buffer) use ($output) {
                $output->write($buffer);
            });

            if (!$process->isSuccessful()) {
                $output->writeln(sprintf('<error>Erreur lors de l\'exécution : %s</error>', implode(' ', $cmd)));

                return Command::FAILURE;
            }
        }

        $output->writeln('<info>Base de données réinitialisée avec succès !</info>');

        return Command::SUCCESS;
    }
}
