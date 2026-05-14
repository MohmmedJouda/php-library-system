<?php

declare(strict_types=1);

namespace App\Models;

use App\Contracts\Discountable;
use App\Traits\Timestampable;

class Book implements Discountable
{
  // Inject the reusable timestamp logic
  use Timestampable;

  public function __construct(
    public readonly int $id,
    public string $title,
    public string $author,
    public float $price,
    public int $stock = 0
  ) {
    // Initialize the createdAt property from the trait
    $this->initTimestamps();
  }


  public function summary(): string
  {
    return "[{$this->id}] {$this->title} by {$this->author} — \${$this->price} ({$this->stock} in stock)";
  }


  public function isAvailable(): bool
  {
    return $this->stock > 0;
  }


  public function checkout(): void
  {
    if (!$this->isAvailable()) {
      throw new \Exception("Book '{$this->title}' is out of stock.");
    }
    $this->stock--;
  }
  public function __toString()
  {
    return $this->summary();
  }
  public function applyDiscount(float $pct): float
  {
    return $this->price * (1 - $pct / 100);
  }
}
