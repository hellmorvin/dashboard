<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Session;

class SettingsController extends Controller
{
    public function profile()
    {
        if (!Session::has('user')) { $this->redirect('/auth/login'); return; }
        $this->render('settings/profile', [
            'user' => Session::get('user'),
            'success' => Session::flash('success'),
            'error' => Session::flash('error'),
        ]);
    }

    public function updateProfile()
    {
        if (!Session::has('user')) { $this->redirect('/auth/login'); return; }
        $userId = Session::get('user')['id'];
        $name = $_POST['name'] ?? '';
        $email = $_POST['email'] ?? '';

        if (empty($name) || empty($email)) {
            Session::flash('error', 'Заполните все поля');
            $this->redirect('/settings/profile');
            return;
        }

        $name = htmlspecialchars($name, ENT_QUOTES, 'UTF-8');
        $email = htmlspecialchars($email, ENT_QUOTES, 'UTF-8');

        $this->db->query('UPDATE users SET name=?, email=? WHERE id=?', [$name, $email, $userId]);

        // Обновляем сессию правильно (вложенный массив)
        $userData = Session::get('user');
        $userData['name'] = $name;
        $userData['email'] = $email;
        Session::set('user', $userData);

        Session::flash('success', 'Профиль обновлён');
        $this->redirect('/settings/profile');
    }

    public function changePassword()
    {
        if (!Session::has('user')) { $this->redirect('/auth/login'); return; }
        $userId = Session::get('user')['id'];
        $current = $_POST['current_password'] ?? '';
        $new = $_POST['new_password'] ?? '';
        $confirm = $_POST['confirm_password'] ?? '';

        $user = $this->db->fetch('SELECT password FROM users WHERE id=?', [$userId]);
        if (!$user || !$this->security->verifyPassword($current, $user['password'])) {
            Session::flash('error', 'Неверный текущий пароль');
            $this->redirect('/settings/profile');
            return;
        }

        $errors = $this->security->validatePasswordStrength($new);
        if (!empty($errors) || $new !== $confirm) {
            $msg = !empty($errors) ? implode(', ', $errors) : 'Пароли не совпадают или слабые';
            Session::flash('error', $msg);
            $this->redirect('/settings/profile');
            return;
        }

        $this->db->query('UPDATE users SET password=? WHERE id=?', [$this->security->hashPassword($new), $userId]);
        Session::flash('success', 'Пароль изменён');
        $this->redirect('/settings/profile');
    }
}
