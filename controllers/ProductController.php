<?php
declare(strict_types=1);

final class ProductController
{
    public function __construct(private readonly ProductRepository $products)
    {
    }

    public function dispatch(string $method, array $query, array $input): void
    {
        $action = $query['action'] ?? 'list';

        $methods = match ($action) {
            'list' => ['GET', 'HEAD'],
            'create', 'edit', 'delete' => ['GET', 'HEAD', 'POST'],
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
        if ($action === 'list') {
            $notice = $_SESSION['notice'] ?? null;
            if ($method === 'GET') {
                unset($_SESSION['notice']);
            }
            self::render('list', 'Productos', ['products' => $this->products->all(), 'notice' => $notice]);
            return;
        }
        if ($action === 'create') {
            $this->save($method, $input);
            return;
        }

        $rawId = $query['id'] ?? null;
        $id = is_string($rawId)
            ? filter_var($rawId, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => 2147483647]])
            : false;

        $product = $id === false ? null : $this->products->find($id);

        if ($product === null) {
            $this->missingProduct();
            return;
        }
        if ($action === 'edit') {
            $this->save($method, $input, $product);
        } else {
            $this->delete($method, $product);
        }
    }

    private function save(string $method, array $input, ?Product $existing = null): void
    {
        $values = [
            'name' => $existing?->name() ?? '',
            'description' => $existing?->description() ?? '',
            'price' => $existing?->price() ?? '',
            'stock' => (string) ($existing?->stock() ?? 0),
        ];

        $errors = [];

        if ($method === 'POST') {

            [$product, $values, $errors] = ProductInput::validate($input);

            if ($product !== null) {
                if ($existing === null) {
                    $this->products->create($product);
                    $this->redirect('Producto agregado.');
                } elseif ($this->products->update($existing->id(), $product)) {
                    $this->redirect('Producto actualizado.');
                } else {
                    $this->missingProduct();
                }

                return;
            }
            http_response_code(422);
        }

        $title = $existing === null ? 'Agregar producto' : 'Editar producto';
        $action = $existing === null ? '/?action=create' : '/?action=edit&id=' . $existing->id();

        $this->form($title, $action, $values, $errors);
    }

    private function delete(string $method, Product $product): void
    {
        if ($method === 'POST') {
            if ($this->products->delete($product->id())) {
                $this->redirect('Producto eliminado.');
            } else {
                $this->missingProduct();
            }
            return;
        }

        $token = $this->token();

        self::render('delete', '¿Eliminar el producto?', compact('product', 'token'));
    }

    private function missingProduct(): void
    {
        self::error(404, 'Producto no encontrado', 'Es posible que el producto se haya eliminado. Vuelve al catálogo e inténtalo de nuevo.');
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
