<?php

declare(strict_types=1);

namespace App\Helpers;

use App\Models\Book;

class LibraryHelper
{
  /**
   * 4a: cleaning and formatting book titles (e.g., trimming, reducing multiple spaces, capitalizing)
    * 
   */
  public static function formatTitle(string $title): string
  {
    // removing extra spaces and capitalizing each word
    $clean = preg_replace('/\s+/', ' ', trim($title));
    return ucwords(strtolower($clean));
  }

  /**
   * 4b: filtering books by author (Case-insensitive)
   */
  public static function filterByAuthor(array $books, string $author): array
  {
    $result = array_filter($books, function (Book $book) use ($author) {
      return strtolower($book->author) === strtolower($author);
    });

    return array_values($result); // إعادة ترتيب الفهرس (0, 1, 2...)
  }

  /**
   * 4c: sorting books by price (using the Spaceship Operator)
   */
  public static function sortByPrice(array $books, string $dir = 'asc'): array
  {
    usort($books, function (Book $a, Book $b) use ($dir) {
      $comparison = $a->price <=> $b->price;
      return ($dir === 'desc') ? -$comparison : $comparison;
    });

    return $books;
  }

  /**
   * 4d: calculating the total value of the inventory using array_reduce
   */
  public static function totalValue(array $books): float
  {
    return array_reduce($books, function (float $carry, Book $book) {
      return $carry + ($book->price * $book->stock);
    }, 0.0);
  }

  /**
   * 4e: searching for books by a keyword in the title or author
   */
  public static function searchByKeyword(array $books, string $kw): array
  {
    $kw = strtolower($kw);
    return array_values(array_filter($books, function (Book $book) use ($kw) {
      return str_contains(strtolower($book->title), $kw) ||
        str_contains(strtolower($book->author), $kw);
    }));
  }
}
