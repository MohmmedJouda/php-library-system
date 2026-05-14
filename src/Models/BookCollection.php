<?php

declare(strict_types=1);

namespace App\Models;

class BookCollection
{
  private array $books = [];

  public function add(Book $book): self
  {
    $this->books[$book->id] = $book;
    return $this;
  }


  public function findById(int $id): ?Book
  {
    foreach ($this->books as $book) {
      if ($book->id === $id) {
        return $book;
      }
    }

    return null;
  }


  public function count(): int
  {
    return count($this->books);
  }


  public function __toString(): string
  {
    $summaries = array_map(fn(Book $book) => $book->summary(), $this->books);

    return implode("\n", $summaries);
  }
}
