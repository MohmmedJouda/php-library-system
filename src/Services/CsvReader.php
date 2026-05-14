<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\Book;

class CsvReader
{
  public static function load(string $path): array
  {
    $books = [];
    if (!file_exists($path) || ($handle = fopen($path, 'r')) === false) {
      return [];
    }

    // skipping the header row
    fgetcsv($handle);

    while (($data = fgetcsv($handle)) !== false) {
      // converting each row to a Book object
      $books[] = new Book(
        (int)$data[0],
        $data[1],
        $data[2],
        (float)$data[3],
        (int)$data[4]
      );
    }

    fclose($handle);
    return $books;
  }
}
