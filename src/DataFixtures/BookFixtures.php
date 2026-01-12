<?php

namespace App\DataFixtures;

use App\Entity\User;
use App\Service\Factory\BookFactory;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Common\DataFixtures\DependentFixtureInterface;
use Doctrine\Persistence\ObjectManager;

class BookFixtures extends Fixture implements DependentFixtureInterface
{
    public const string KEY = 'book-%s';
    private const array DATA = [
        ["author" => 0, "title" => "Le rivage de la mer"],
        ["author" => 1, "title" => "Les ombres du passé"],
        ["author" => 2, "title" => "Les misérables"],
        ["author" => 2, "title" => "Notre-Dame de Paris"],
        ["author" => 3, "title" => "L'étranger"],
        ["author" => 3, "title" => "La peste"],
        ["author" => 4, "title" => "L'amant"],
    ];

    public function __construct(private readonly BookFactory $factory)
    {
    }

    public function load(ObjectManager $manager): void
    {
        $i = 0;
        foreach (self::DATA as $element) {
            $element['author'] = $this->getReference(sprintf(UserFixtures::KEY, $element['author']), User::class);
            $entity = $this->factory->create(...$element);
            $manager->persist($entity);
            $this->setReference(sprintf(self::KEY, $i), $entity);
            ++$i;
        }

        $manager->flush();
    }

    public function getDependencies(): array
    {
        return [
            UserFixtures::class,
        ];
    }
}
