<?php

namespace App\Dto\Input;

use Symfony\Component\Validator\Constraints as Assert;

class BookInputDto
{
    #[Assert\NotBlank]
    #[Assert\Length(max: 80)]
    private string $title;

    private int $authorId;

    public function __construct(string $title, int $authorId)
    {
        $this->title = $title;
        $this->authorId = $authorId;
    }

    public function getTitle(): string
    {
        return $this->title;
    }

    public function getAuthorId(): int
    {
        return $this->authorId;
    }
}
