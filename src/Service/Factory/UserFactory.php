<?php

namespace App\Service\Factory;

use App\Entity\User;

class UserFactory
{
    public function create(string $firstName, string $lastName): User
    {
        return new User()
            ->setFirstName($firstName)
            ->setLastName($lastName);
    }
}
