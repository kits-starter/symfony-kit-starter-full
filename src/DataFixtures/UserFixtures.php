<?php

namespace App\DataFixtures;

use App\Service\Factory\UserFactory;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class UserFixtures extends Fixture
{
    public const string KEY = 'user-%s';
    private const array DATA = [
        ["firstName" => "John", "lastName" => "Doe"],
        ["firstName" => "Jane", "lastName" => "Doe"],
        ["firstName" => "Victor", "lastName" => "Hugo"],
        ["firstName" => "Albert", "lastName" => "Camus"],
        ["firstName" => "Marguerite", "lastName" => "Duras"],
    ];

    public function __construct(private readonly UserFactory $factory)
    {
    }

    public function load(ObjectManager $manager): void
    {
        $i = 0;
        foreach (self::DATA as $element) {
            $entity = $this->factory->create(...$element);
            $manager->persist($entity);
            $this->setReference(sprintf(self::KEY, $i), $entity);
            ++$i;
        }

        $manager->flush();
    }
}
