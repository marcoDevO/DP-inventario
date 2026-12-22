<?php
declare(strict_types=1);

final class Database
{
    public function __construct(
        private readonly string $server,
        private readonly string $name,
    ) {
    }

    public static function fromEnvironment(): self
    {
        return new self(
            getenv('INVENTORY_DB_SERVER') ?: '.\SQLEXPRESS',
            getenv('INVENTORY_DB_NAME') ?: 'InventarioExamen',
        );
    }

    public function connect(): PDO
    {
        if (!preg_match('/\A[.a-z0-9_,\\\\-]+\z/i', $this->server)
            || !preg_match('/\A[a-z_][a-z0-9_]{0,127}\z/i', $this->name)) {
            throw new InvalidArgumentException('El nombre de la instancia de SQL Server o de la base de datos no es válido.');
        }

        $host = explode('\\', $this->server, 2)[0];
        $trustLocalCertificate = in_array(strtolower($host), ['.', 'localhost', '127.0.0.1'], true);
        $certificate = $trustLocalCertificate ? 'yes' : 'no';
        $dsn = 'odbc:Driver={ODBC Driver 18 for SQL Server};'
            . "Server={$this->server};Database={$this->name};"
            . "Trusted_Connection=yes;Encrypt=yes;TrustServerCertificate=$certificate";

        return new PDO($dsn, options: [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]);
    }
}
