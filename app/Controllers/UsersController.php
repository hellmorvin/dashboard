<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Session;
use App\Models\User;

class UsersController extends Controller
{
    public function index()
    {
        if (!Session::has('user')) { $this->redirect('/auth/login'); return; }

        $page = max(1, (int)($_GET['page'] ?? 1));
        $perPage = 15;
        $search = $_GET['search'] ?? '';
        $role = $_GET['role'] ?? '';

        $userModel = new User();
        $users = $userModel->getAll($page, $perPage, $search, $role);
        $total = $userModel->getCount($search, $role);
        $totalPages = ceil($total / $perPage);

        $this->render('users/index', [
            'users' => $users,
            'pagination' => ['current' => $page, 'total' => $totalPages, 'per_page' => $perPage],
            'filters' => ['search' => $search, 'role' => $role],
            'roles' => ['admin' => 'РђРґРјРёРЅ', 'moderator' => 'РњРѕРґРµСЂР°С‚РѕСЂ', 'user' => 'РџРѕР»СЊР·РѕРІР°С‚РµР»СЊ'],
        ]);
    }

    public function updateRole($id)
    {
        if (!Session::has('user')) { $this->redirect('/auth/login'); return; }
        if (Session::get('user')['role'] !== 'admin') { $this->json(['error' => 'Denied'], 403); return; }

        $role = $this->security->sanitizeInput($_POST['role'] ?? '');
        if (!in_array($role, ['user', 'moderator', 'admin'])) { $this->json(['error' => 'Invalid role'], 400); return; }

        (new User())->updateRole((int)$id, $role);
        $this->json(['success' => 'Updated']);
    }

    public function toggleStatus($id)
    {
        if (!Session::has('user')) { $this->redirect('/auth/login'); return; }
        if (Session::get('user')['role'] !== 'admin') { $this->json(['error' => 'Denied'], 403); return; }

        $user = (new User())->find((int)$id);
        if (!$user) { $this->json(['error' => 'Not found'], 404); return; }

        $status = $user['status'] === 'active' ? 'blocked' : 'active';
        (new User())->updateStatus((int)$id, $status);
        $this->json(['success' => 'Updated', 'status' => $status]);
    }

    public function delete($id)
    {
        if (!Session::has('user')) { $this->redirect('/auth/login'); return; }
        if (Session::get('user')['role'] !== 'admin') { $this->json(['error' => 'Denied'], 403); return; }
        if ((int)Session::get('user')['id'] === (int)$id) { $this->json(['error' => 'Cannot delete self'], 400); return; }

        (new User())->delete((int)$id);
        $this->json(['success' => 'Deleted']);
    }
}
