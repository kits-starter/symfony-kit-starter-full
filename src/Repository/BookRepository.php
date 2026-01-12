<?php

namespace App\Repository;

use App\Entity\Book;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\ORM\QueryBuilder;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Book>
 */
class BookRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Book::class);
    }

    public function getList(int $page, int $nbPerPage, ?string $search): array
    {
        $offset = ($page - 1) * $nbPerPage;
        $qb = $this->createQbGetList($search);

        return $qb
            ->orderBy('b.id', 'ASC')
            ->getQuery()
            ->setFirstResult($offset)
            ->setMaxResults($nbPerPage)
            ->getResult();
    }

    public function getListRowCount(?string $search = null): int
    {
        $qb = $this->createQbGetList($search);

        return $qb
            ->select('COUNT(g.id)')
            ->getQuery()
            ->getSingleScalarResult();
    }

    private function createQbGetList(?string $search = null): QueryBuilder
    {
        $qb = $this->createQueryBuilder('b');
        if ($search) {
            $qb->andWhere($qb->expr()->orX(
                $qb->expr()->like('b.title', ':search'),
            ))->setParameter('search', '%'.$search.'%');
        }

        return $qb;
    }
}
