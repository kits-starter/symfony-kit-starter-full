<?php

namespace App\Dto\Output;

use Symfony\Component\Serializer\Attribute\Groups;

#[Groups(['collection'])]
class CollectionOutputDto
{
    public function __construct(private CollectionMetaOutputDto $meta, private array $data)
    {
    }

    public function getMeta(): CollectionMetaOutputDto
    {
        return $this->meta;
    }

    public function getData(): array
    {
        return $this->data;
    }
}
