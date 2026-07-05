<?php

namespace App\Core;

class View
{
    private $viewPath;
    private $layoutPath;

    public function __construct()
    {
        $this->viewPath = ROOT . '/views/';
        $this->layoutPath = ROOT . '/views/layouts/';
    }

    public function render($view, $data = [])
    {
        extract($data);
        ob_start();
        require $this->viewPath . $view . '.php';
        $content = ob_get_clean();
        require $this->layoutPath . 'layout.php';
    }
}
