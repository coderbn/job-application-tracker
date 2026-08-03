<?php

namespace App\Core;

abstract class Controller
{
    protected function view(string $view, array $data = []): void
    {
        extract($data);

        $viewFile = dirname(__DIR__) . "/Views/{$view}.php";
        if (!file_exists($viewFile)) {
            die("View not found: {$view}");
        }

        // Render the page first, capture it as a string, then hand it
        // to the layout as $content - so header/nav/footer live in ONE file.
        ob_start();
        require $viewFile;
        $content = ob_get_clean();

        require dirname(__DIR__) . "/Views/layouts/main.php";
    }

    protected function redirect(string $path): void
    {
        header("Location: " . url($path));
        exit;
    }

    protected function input(string $key, string $default = ''): string
    {
        return trim($_POST[$key] ?? $default);
    }

    protected function requireAuth(): void
    {
        if (!Session::has('user_id')) {
            Session::flash('error', 'Please log in to continue.');
            $this->redirect('/login');
        }
    }
}