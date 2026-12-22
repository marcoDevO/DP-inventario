<?php
declare(strict_types=1);

final class Product
{
    public function __construct(
        private readonly int $id,
        private readonly string $name,
        private readonly ?string $description,
        private readonly string $price,
        private readonly int $stock,
        private readonly string $registeredOn,
    ) {
    }

    public function id(): int { return $this->id; }
    public function name(): string { return $this->name; }
    public function description(): ?string { return $this->description; }
    public function price(): string { return $this->price; }
    public function stock(): int { return $this->stock; }
    public function registeredOn(): string { return $this->registeredOn; }
}
