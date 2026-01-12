<?php

namespace App\Controller;

use App\Dto\Input\BookInputDto;
use App\Dto\Output\CollectionMetaOutputDto;
use App\Dto\Output\CollectionOutputDto;
use App\Entity\Book;
use App\Service\Manager\BookManager;
use FOS\RestBundle\Controller\Annotations\View;
use Symfony\Bridge\Doctrine\Attribute\MapEntity;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpKernel\Attribute\MapQueryParameter;
use Symfony\Component\HttpKernel\Attribute\MapRequestPayload;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/api/books')]
class BookController extends AbstractController
{
    public function __construct(
        private readonly BookManager $bookManager,
    ) {
    }

    #[Route('', methods: ['GET'])]
    #[View(statusCode: 200, serializerGroups: ['collection', 'book:view-list'])]
    public function viewList(
        #[MapQueryParameter] ?int $page,
        #[MapQueryParameter] ?int $nbPerPage,
        #[MapQueryParameter] ?string $search,
    ): CollectionOutputDto
    {
        $books = $this->bookManager->getList(page: $page, nbPerPage: $nbPerPage, search: $search);
        $rowCount = $this->bookManager->getListRowCount($search);
        $meta = new CollectionMetaOutputDto($rowCount, $nbPerPage ?: BookManager::NB_PER_PAGE);

        return new CollectionOutputDto($meta, $books);
    }

    #[Route('/{book_id<\d+>}', methods: ['GET'])]
    #[View(statusCode: 200, serializerGroups: ['book:view'])]
    public function view(
        #[MapEntity(mapping: ['book_id' => 'id'])] Book $book,
    ): Book {
        return $book;
    }

    #[Route('', methods: ['POST'])]
    #[View(statusCode: 201, serializerGroups: ['book:view'])]
    public function create(#[MapRequestPayload] BookInputDto $inputDto): Book
    {
        return $this->bookManager->create($inputDto);
    }

    #[Route('/{book_id<\d+>}', methods: ['PUT'])]
    #[View(statusCode: 200, serializerGroups: ['book:view'])]
    public function update(
        #[MapEntity(mapping: ['book_id' => 'id'])] Book $book,
        #[MapRequestPayload] BookInputDto $inputDto,
    ): Book {
        return $this->bookManager->update($book, $inputDto);
    }

    #[Route('/{book_id<\d+>}', methods: ['DELETE'])]
    #[View(statusCode: 204)]
    public function delete(
        #[MapEntity(mapping: ['book_id' => 'id'])] ?Book $book,
    ): void {
        $this->bookManager->delete($book);
    }
}
