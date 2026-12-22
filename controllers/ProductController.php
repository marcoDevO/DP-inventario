<?php
declare(strict_types=1);

final class ProductController
{
    public function __construct(private readonly ProductRepository $products)
    {
    }

    public function dispatch(string $method, array $query, array $input): void
    {
        $methods = match ($query['action'] ?? 'list') {
            'list' => ['GET', 'HEAD'],
            'create' => ['GET', 'HEAD', 'POST'],
            default => [],
        };

        if (!$methods) {
            self::error(404, 'Página no encontrada', 'Vuelve al catálogo para elegir un producto.');
            return;
        }

        if (!in_array($method, $methods, true)) {
            header('Allow: ' . implode(', ', $methods));
            self::error(405, 'Método no permitido', 'Abre el catálogo para continuar.');
            return;
        }
        if ($method === 'POST' && !$this->hasToken($input)) {
            self::error(403, 'No se pudo verificar la solicitud', 'Vuelve a abrir el formulario e inténtalo de nuevo.');
            return;
        }
        if (($query['action'] ?? 'list') === 'list') {
            $notice = $_SESSION['notice'] ?? null;
            unset($_SESSION['notice']);
            self::render('list', 'Productos', ['products' => $this->products->all(), 'notice' => $notice]);
            return;
        }
        $this->create($method, $input);
    }

    private function create(string $method, array $input): void
    {
        $values = ['name' => '', 'description' => '', 'price' => '', 'stock' => '0'];
        $errors = [];

        if ($method === 'POST') {

            [$product, $values, $errors] = ProductInput::validate($input);

            if ($product !== null) {
                $this->products->create($product);
                $this->redirect('Producto agregado.');
                return;
            }
            http_response_code(422);
        }
        $this->form('Agregar producto', '/?action=create', $values, $errors);
    }

    private function form(string $title, string $action, array $values, array $errors): void
    {
        $token = $this->token();
        self::render('form', $title, compact('action', 'values', 'errors', 'token'));
    }

    private function token(): string
    {
        return $_SESSION['form_token'] ??= bin2hex(random_bytes(32));
    }

    private function hasToken(array $input): bool
    {
        return is_string($input['_token'] ?? null) && hash_equals($this->token(), $input['_token']);
    }

    private function redirect(string $notice): void
    {
        $_SESSION['notice'] = $notice;
        header('Location: /', true, 303);
    }

    public static function error(int $status, string $title, string $message): void
    {
        http_response_code($status);
        self::render('error', $title, ['message' => $message]);
    }

    private static function render(string $view, string $title, array $data): void
    {
        $escape = static fn (string $text): string => htmlspecialchars($text, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
        require __DIR__ . '/../views/layout.php';
    }
}
