<?php

namespace App\Dto\Output;

use Symfony\Component\Serializer\Attribute\Groups;

#[Groups(['collection'])]
class CollectionMetaOutputDto
{
    public function __construct(private int $rowCount, private int $nbPerPage)
    {
    }

    public function getRowCount(): int
    {
        return $this->rowCount;
    }

    public function getNbPerPage(): int
    {
        return $this->nbPerPage;
    }
}
