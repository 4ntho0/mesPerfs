<?php

namespace App\Command;

use App\Repository\SeanceRepository;
use App\Service\SeanceXpService;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;

#[AsCommand(
    name: 'app:seances:cloturer-expirees',
    description: 'Clôture automatiquement les séances en cours depuis plus de 24 heures.'
)]
class SeancesCloturerExpireesCommand extends Command
{
    public function __construct(
        private SeanceRepository $seanceRepository,
        private SeanceXpService $seanceXpService
    ) {
        parent::__construct();
    }

    protected function execute(
        InputInterface $input,
        OutputInterface $output
    ): int {

        $seances = $this->seanceRepository
            ->findSeancesACloturerAutomatiquement();

        $nombreCloturees = 0;
        $totalXp = 0;

        foreach ($seances as $seance) {

            $xp = $this->seanceXpService
                ->cloturerAutomatiquement($seance);

            $totalXp += $xp;
            $nombreCloturees++;
        }

        $output->writeln(sprintf(
            '<info>%d séance(s) clôturée(s) automatiquement.</info>',
            $nombreCloturees
        ));

        $output->writeln(sprintf(
            '<info>%d XP attribués au total.</info>',
            $totalXp
        ));

        return Command::SUCCESS;
    }
}