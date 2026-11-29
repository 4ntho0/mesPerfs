<?php

namespace App\Command;

use App\Repository\SeanceRepository;
use Doctrine\ORM\EntityManagerInterface;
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
        private EntityManagerInterface $entityManager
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

        foreach ($seances as $seance) {

            $heureDebut = $seance->getHeureDebut();

            if ($heureDebut === null) {
                continue;
            }

            // La séance est considérée comme ayant duré une heure.
            $heureFin = clone $heureDebut;
            $heureFin->modify('+1 hour');

            $seance->setHeureFin($heureFin);
            $seance->setClotureeAutomatiquement(true);

            $nombreCloturees++;
        }

        $this->entityManager->flush();

        $output->writeln(sprintf(
            '<info>%d séance(s) clôturée(s) automatiquement.</info>',
            $nombreCloturees
        ));

        return Command::SUCCESS;
    }
}
