<?php

namespace App\Service\Factory;

use App\Entity\User;
use App\Entity\Book;

class BookFactory
{
    public function create(User $author, string $title): Book
    {
        return new Book()
            ->setAuthor($author)
            ->setTitle($title);
    }
}
