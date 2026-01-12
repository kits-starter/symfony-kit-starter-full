<?php

namespace App\Service\Manager;

use App\Dto\Input\BookInputDto;
use App\Entity\Book;
use App\Repository\BookRepository;
use App\Repository\UserRepository;
use App\Service\Factory\BookFactory;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\HttpKernel\Exception\BadRequestHttpException;

class BookManager
{
    public const int NB_PER_PAGE = 20;

    public function __construct(
        private readonly BookRepository $bookRepository,
        private readonly UserRepository $userRepository,
        private readonly BookFactory $bookFactory,
        private readonly EntityManagerInterface $entityManager,
    ) {
    }

    public function getList(?int $page = 1, ?int $nbPerPage = self::NB_PER_PAGE, ?string $search = null): array
    {
        $search = '' === $search ? null : $search;
        if (!$page || $page < 1) {
            $page = 1;
        }
        if (!$nbPerPage || $nbPerPage < 3) {
            $nbPerPage = 3;
        }

        return $this->bookRepository->getList($page, $nbPerPage, $search);
    }

    public function getListRowCount(?string $search = null): int
    {
        $search = '' === $search ? null : $search;

        return $this->bookRepository->getListRowCount($search);
    }

    public function get(int $id): Book
    {
        return $this->bookRepository->find($id);
    }

    public function create(BookInputDto $bookInputDto): Book
    {
        $author = $this->userRepository->find($bookInputDto->getAuthorId());
        if (null === $author) {
            throw new BadRequestHttpException('Invalid author');
        }

        $book = $this->bookFactory->create(
            $author,
            $bookInputDto->getTitle(),
        );
        $this->entityManager->persist($book);
        $this->entityManager->flush();

        return $book;
    }

    public function update(Book $book, BookInputDto $bookInputDto): Book
    {
        $author = $this->userRepository->find($bookInputDto->getAuthorId());
        if (null === $author) {
            throw new BadRequestHttpException('Invalid author');
        }

        $book->setTitle($bookInputDto->getTitle());
        $book->setAuthor($author);
        $this->entityManager->flush();

        return $book;
    }

    public function delete(?Book $book): void
    {
        if (null === $book) {
            return;
        }

        $this->entityManager->remove($book);
        $this->entityManager->flush();
    }
}
