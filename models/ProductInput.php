<?php
declare(strict_types=1);

final class ProductInput
{
    private function __construct(
        private readonly string $name,
        private readonly ?string $description,
        private readonly string $price,
        private readonly int $stock,
    ) {
    }

    /** @return array{?self, array<string, string>, array<string, string>} */
    public static function validate(array $input): array
    {
        $values = [];

        foreach (['name', 'description', 'price', 'stock'] as $key) {
            $values[$key] = is_string($input[$key] ?? null) ? trim($input[$key]) : '';
        }

        ['name' => $name, 'description' => $description, 'price' => $price, 'stock' => $stock] = $values;
        $errors = [];

        if ($name === '') {
            $errors['name'] = 'Ingresa el nombre del producto.';
        } elseif (!self::fits($name, 100)) {
            $errors['name'] = 'Ingresa un nombre válido de hasta 100 caracteres.';
        }
        if (!self::fits($description, 255)) {
            $errors['description'] = 'Ingresa una descripción válida de hasta 255 caracteres.';
        }
        if (!preg_match('/\A[0-9]{1,8}(?:[.,][0-9]{1,2})?\z/', $price)) {
            $errors['price'] = 'Ingresa un precio entre 0 y 99999999.99 con hasta dos decimales.';
        }
        $stockDigits = ltrim($stock, '0');
        if (!ctype_digit($stock) || strlen($stockDigits) > 10
            || (strlen($stockDigits) === 10 && strcmp($stockDigits, '2147483647') > 0)) {
            $errors['stock'] = 'Ingresa un número entero entre 0 y 2147483647.';
        }

        $product = $errors ? null : new self(
            $name,
            $description === '' ? null : $description,
            str_replace(',', '.', $price),
            (int) $stock,
        );

        return [$product, $values, $errors];
    }

    private static function fits(string $value, int $limit): bool
    {
        // NVARCHAR en SQL Server mide unidades UTF-16, incluidos los pares sustitutos.
        return mb_check_encoding($value, 'UTF-8')
            && strlen(mb_convert_encoding($value, 'UTF-16LE', 'UTF-8')) <= 2 * $limit;
    }

    public function name(): string { return $this->name; }
    public function description(): ?string { return $this->description; }
    public function price(): string { return $this->price; }
    public function stock(): int { return $this->stock; }
}
