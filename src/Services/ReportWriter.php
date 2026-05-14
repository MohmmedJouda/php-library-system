<?php

declare(strict_types=1);

namespace App\Services;

use App\Helpers\LibraryHelper;

class ReportWriter
{
  public static function write(array $books, string $path): void
  {
    $content = "LIBRARY REPORT\n" . str_repeat("=", 20) . "\n";

    foreach ($books as $book) {
      $content .= $book->summary() . "\n";
    }

    $total = LibraryHelper::totalValue($books);
    $content .= "\n" . str_repeat("-", 20) . "\n";
    $content .= "Total inventory value: $" . number_format($total, 2);

    file_put_contents($path, $content);
  }
}
