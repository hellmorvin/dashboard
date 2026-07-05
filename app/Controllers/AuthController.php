<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Session;
use App\Models\User;

class AuthController extends Controller
{
    public function __construct()
    {
        parent::__construct();
        if (!empty($_SERVER['REQUEST_METHOD']) && $_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!$this->security->preventCSRF()) {
                Session::flash('error', 'Ошибка безопасности (CSRF). Попробуйте обновить страницу.');
                $this->redirect('/auth/login');
                return;
            }
        }
    }

    public function login()
    {
        if (Session::has('user')) { $this->redirect('/dashboard'); return; }
        $error = Session::flash('error');
        $success = Session::flash('success');
        $old = Session::flash('old');
        if (!is_array($old)) { $old = []; }
        $this->render('auth/login', ['error' => $error, 'success' => $success, 'old' => $old]);
    }

    public function authenticate()
    {
        $email = $this->security->sanitizeInput($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';

        if (empty($email) || empty($password)) {
            Session::flash('error', 'Заполните все поля');
            Session::flash('old', ['email' => $email]);
            $this->redirect('/auth/login');
            return;
        }

        if (!$this->security->validateEmail($email)) {
            Session::flash('error', 'Некорректный email');
            Session::flash('old', ['email' => $email]);
            $this->redirect('/auth/login');
            return;
        }

        if (!$this->security->rateLimit('login_' . $email)) {
            Session::flash('error', 'Слишком много попыток. Подождите 5 минут.');
            Session::flash('old', ['email' => $email]);
            $this->redirect('/auth/login');
            return;
        }

        $userModel = new User();
        $user = $userModel->findByEmail($email);

        if (!$user) {
            Session::flash('error', 'Неверный email или пароль');
            Session::flash('old', ['email' => $email]);
            $this->redirect('/auth/login');
            return;
        }

        if (!password_verify($password, $user['password'])) {
            Session::flash('error', 'Неверный email или пароль');
            Session::flash('old', ['email' => $email]);
            $this->redirect('/auth/login');
            return;
        }

        if ($user['status'] !== 'active') {
            Session::flash('error', 'Аккаунт заблокирован');
            Session::flash('old', ['email' => $email]);
            $this->redirect('/auth/login');
            return;
        }

        Session::regenerate();
        Session::set('user', [
            'id' => $user['id'],
            'name' => $user['name'],
            'email' => $user['email'],
            'role' => $user['role'],
        ]);

        $this->security->regenerateToken();
        $userModel->updateLoginActivity($user['id'], $_SERVER['REMOTE_ADDR']);

        $activity = new \App\Models\Activity();
        $activity->log($user['id'], 'login', 'Пользователь вошёл в систему');

        Session::flash('success', 'Добро пожаловать!');
        $this->redirect('/dashboard');
    }

    public function register()
    {
        if (Session::has('user')) { $this->redirect('/dashboard'); return; }
        $error = Session::flash('error');
        $old = Session::flash('old');
        if (!is_array($old)) { $old = []; }
        $this->render('auth/register', ['error' => $error, 'old' => $old]);
    }

    public function create()
    {
        $name = $_POST['name'] ?? '';
        $email = $_POST['email'] ?? '';
        $password = $_POST['password'] ?? '';
        $confirm = $_POST['password_confirm'] ?? '';

        if (empty($name) || empty($email) || empty($password)) {
            Session::flash('error', 'Заполните все поля');
            Session::flash('old', ['name' => $name, 'email' => $email]);
            $this->redirect('/auth/register');
            return;
        }

        if (!$this->security->validateEmail($email)) {
            Session::flash('error', 'Некорректный email');
            Session::flash('old', ['name' => $name, 'email' => $email]);
            $this->redirect('/auth/register');
            return;
        }

        $errors = $this->security->validatePasswordStrength($password);
        if (!empty($errors)) {
            Session::flash('error', implode(', ', $errors));
            Session::flash('old', ['name' => $name, 'email' => $email]);
            $this->redirect('/auth/register');
            return;
        }

        if ($password !== $confirm) {
            Session::flash('error', 'Пароли не совпадают');
            Session::flash('old', ['name' => $name, 'email' => $email]);
            $this->redirect('/auth/register');
            return;
        }

        $userModel = new User();
        if ($userModel->findByEmail($email)) {
            Session::flash('error', 'Email занят');
            Session::flash('old', ['name' => $name, 'email' => $email]);
            $this->redirect('/auth/register');
            return;
        }

        $userModel->create($name, $email, $this->security->hashPassword($password));
        Session::flash('success', 'Регистрация успешна! Войдите в систему.');
        $this->redirect('/auth/login');
    }

    public function logout()
    {
        Session::destroy();
        $this->redirect('/auth/login');
    }
}