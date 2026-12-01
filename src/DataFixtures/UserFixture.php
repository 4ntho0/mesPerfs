<?php

namespace App\DataFixtures;

use App\Entity\User;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

class UserFixture extends Fixture
{
    private UserPasswordHasherInterface $passwordHasher;

    public function __construct(UserPasswordHasherInterface $passwordHasher)
    {
        $this->passwordHasher = $passwordHasher;
    }

    public function load(ObjectManager $manager): void
    {
        $user = new User();

        // Identifiants
        $user->setUsername("admin");

        $plainPassword = "admin123";
        $hashedPassword = $this->passwordHasher->hashPassword(
            $user,
            $plainPassword
        );

        $user->setPassword($hashedPassword);
        $user->setRoles(['ROLE_ADMIN']);

        // Informations personnelles
        $user->setNom("N");
        $user->setPrenom("P");
        $user->setDateNaissance(new \DateTime("2001-01-01"));

        // Statistiques
        $user->setXp(0);
        $user->setPoids(74);
        $user->setTaille(183);

        // Compte
        $user->setDateInscription(new \DateTimeImmutable());
        $user->setVisible(true);
        $user->setBanni(false);

        $manager->persist($user);
        $manager->flush();
    }
}