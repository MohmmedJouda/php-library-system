<?php

declare(strict_types=1);

// Autoloader 
require_once __DIR__ . '/vendor/autoload.php';

// importing classes
use App\Models\Book;
use App\Models\BookCollection;
use App\Helpers\LibraryHelper;
use App\Services\CsvReader;
use App\Services\ReportWriter;


// creating a new library collection
$library = new BookCollection();

// adding some books to the library
$book1 = new Book(1, "The Great Gatsby", "F. Scott Fitzgerald", 15.99, 5);
$book2 = new Book(2, "1984", "George Orwell", 12.50, 0); // Out of stock
$book3 = new Book(3, "The Hobbit", "J.R.R. Tolkien", 20.00, 10);

$library->add($book1);
$library->add($book2);
$library->add($book3);

// Library Summary View

echo "--- Library Summary ---\n";
echo $library; // it will call __toString() method of BookCollection which summarizes all books

echo "\n\n--- Testing Logic ---\n";

// dating the creation time of a book
echo "Book 1 created at: " . $book1->getCreatedAt() . "\n";

// Example of applying a discount to a book's price
$discountedPrice = $book1->applyDiscount(10); // discount of 10%
echo "Book 1 price after 10% discount: $" . $discountedPrice . "\n";

// Example of checking out a book (which reduces stock)

echo "\n--- Testing Logic ---\n";

try {
  echo "Attempting to checkout '1984' (Current Stock: {$book2->stock})...\n";
  $book2->checkout();
  echo "Checkout successful!\n";
} catch (\Exception $e) {
  // catching the expected error since '1984' is out of stock
  echo "Caught expected error: " . $e->getMessage() . "\n";
}

echo "\nProgram finished safely.\n";

// ------------

// Example of calculating total inventory value
$total = LibraryHelper::totalValue([$book1, $book2, $book3]);
echo "Total Inventory Value: $" . $total . "\n";

// Example of formatting a book title
echo "Formatted Title: " . LibraryHelper::formatTitle("  the   art of   WAR  ") . "\n";



// ------ Full Workflow: Load -> Filter -> Sort -> Write Report ------

// 1.loading books from CSV
$rawBooks = CsvReader::load(__DIR__ . '/data/books.csv');

// 2. building the collection
$collection = new BookCollection();
foreach ($rawBooks as $book) {
  $collection->add($book);
}

// 3. filtering available books (Filter)
$availableBooks = array_filter($rawBooks, fn($b) => $b->isAvailable());

// 4. sorting: by price (Sort)
$sortedBooks = LibraryHelper::sortByPrice($availableBooks, 'asc');

// 5. writing the report (Write)
ReportWriter::write($sortedBooks, __DIR__ . '/data/report.txt');

echo "Report written to data/report.txt successfully.\n";
echo "Found " . count($sortedBooks) . " available books out of " . count($rawBooks) . " total.";