<?php

namespace App\Core;

class Controller
{
    protected $view;
    protected $security;
    protected $db;

    public function __construct()
    {
        $this->view = new View();
        $this->security = new Security();
        $this->db = Database::getInstance();
    }

    protected function render($view, $data = [])
    {
        $data['csrf_token'] = $this->security->getToken();
        $data['user'] = Session::get('user') ?: null;
        $this->view->render($view, $data);
    }

    protected function json($data, $status = 200)
    {
        http_response_code($status);
        header('Content-Type: application/json');
        echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
        exit;
    }

    protected function redirect($url)
    {
        // Отладка: если header не работает, используем meta refresh
        if (headers_sent($file, $line)) {
            echo "<!DOCTYPE html><html><head><meta charset='utf-8'>";
            echo "<meta http-equiv='refresh' content='0;url=" . htmlspecialchars($url) . "'>";
            echo "<script>window.location.href='" . htmlspecialchars($url) . "';</script>";
            echo "</head><body><a href='" . htmlspecialchars($url) . "'>Перейти</a></body></html>";
            exit;
        }
        header("Location: $url");
        exit;
    }

    protected function back()
    {
        $referer = isset($_SERVER['HTTP_REFERER']) ? $_SERVER['HTTP_REFERER'] : '/';
        $this->redirect($referer);
    }
}
