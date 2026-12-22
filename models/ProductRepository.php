<?php
declare(strict_types=1);

final class ProductRepository
{
    // Transmite Unicode como hexadecimal ASCII por PDO_ODBC y conserva las columnas NVARCHAR.
    private const SELECT_PRODUCT = <<<'SQL'
        SELECT Id,
            CONVERT(VARCHAR(400), CONVERT(VARBINARY(200), Nombre), 2) AS NameHex,
            CONVERT(VARCHAR(1020), CONVERT(VARBINARY(510), Descripcion), 2) AS DescriptionHex,
            CONVERT(VARCHAR(13), Precio) AS Price,
            Stock,
            CONVERT(CHAR(10), FechaRegistro, 23) AS RegisteredOn
        FROM dbo.Productos
        SQL;

    private const NAME_VALUE = 'CONVERT(NVARCHAR(100), CONVERT(VARBINARY(200), CAST(? AS VARCHAR(400)), 2))';
    private const DESCRIPTION_VALUE = 'CONVERT(NVARCHAR(255), CONVERT(VARBINARY(510), CAST(? AS VARCHAR(1020)), 2))';

    public function __construct(private readonly PDO $connection)
    {
    }

    /** @return list<Product> */
    public function all(): array
    {
        $rows = $this->connection->query(self::SELECT_PRODUCT . ' ORDER BY Id DESC')->fetchAll();
        return array_map($this->hydrate(...), $rows);
    }

    public function create(ProductInput $product): void
    {
        $statement = $this->connection->prepare(
            'INSERT dbo.Productos (Nombre, Descripcion, Precio, Stock) VALUES ('
            . self::NAME_VALUE . ', ' . self::DESCRIPTION_VALUE . ', CAST(? AS DECIMAL(10,2)), CAST(? AS INT))'
        );
        $statement->execute($this->values($product));
    }

    public function find(int $id): ?Product
    {
        $statement = $this->connection->prepare(self::SELECT_PRODUCT . ' WHERE Id = CAST(? AS INT)');
        $statement->execute([$id]);
        $row = $statement->fetch();
        return $row === false ? null : $this->hydrate($row);
    }

    public function update(int $id, ProductInput $product): bool
    {
        $statement = $this->connection->prepare(
            'UPDATE dbo.Productos SET Nombre = ' . self::NAME_VALUE
            . ', Descripcion = ' . self::DESCRIPTION_VALUE . ', Precio = CAST(? AS DECIMAL(10,2)),'
            . ' Stock = CAST(? AS INT) OUTPUT INSERTED.Id WHERE Id = CAST(? AS INT)'
        );
        $statement->execute([...$this->values($product), $id]);
        return $statement->fetchColumn() !== false;
    }

    public function delete(int $id): bool
    {
        $statement = $this->connection->prepare('DELETE dbo.Productos OUTPUT DELETED.Id WHERE Id = CAST(? AS INT)');
        $statement->execute([$id]);
        return $statement->fetchColumn() !== false;
    }

    private function values(ProductInput $product): array
    {
        return [
            $this->encode($product->name()),
            $this->encode($product->description()),
            $product->price(),
            $product->stock(),
        ];
    }

    private function encode(?string $value): ?string
    {
        return $value === null ? null : bin2hex(mb_convert_encoding($value, 'UTF-16LE', 'UTF-8'));
    }

    private function decode(string $hex): string
    {
        return mb_convert_encoding(hex2bin($hex), 'UTF-8', 'UTF-16LE');
    }

    private function hydrate(array $row): Product
    {
        return new Product(
            (int) $row['Id'],
            $this->decode($row['NameHex']),
            $row['DescriptionHex'] === null ? null : $this->decode($row['DescriptionHex']),
            $row['Price'],
            (int) $row['Stock'],
            $row['RegisteredOn'],
        );
    }
}
