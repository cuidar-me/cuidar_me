<?php
abstract class Controller {
    protected array $config;

    public function __construct() {
        $this->config = require __DIR__ . '/../../config/config.php';
    }

    /** Renderiza view com layout e variáveis */
    protected function view(string $view, array $data = [], string $layout = 'default'): void {
        extract($data);
        $config = $this->config;
        $viewFile = __DIR__ . "/../Views/$view.php";
        if (!file_exists($viewFile)) { http_response_code(500); die("View não encontrada: $view"); }

        if ($layout === 'admin') {
            require __DIR__ . '/../Views/layouts/admin_sidebar.php';
        }
        require __DIR__ . '/../Views/layouts/header.php';
        require __DIR__ . '/../Views/layouts/navbar.php';
        require $viewFile;
        require __DIR__ . '/../Views/layouts/footer.php';
    }

    protected function redirect(string $path): void {
        header('Location: ' . $this->config['base_url'] . $path);
        exit;
    }

    protected function json(array $data, int $status = 200): void {
        http_response_code($status);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($data, JSON_UNESCAPED_UNICODE);
        exit;
    }

    /** Sanitiza POST */
    protected function post(string $key, $default = null) {
        return isset($_POST[$key]) ? trim((string)$_POST[$key]) : $default;
    }
}