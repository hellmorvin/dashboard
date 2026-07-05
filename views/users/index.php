<div class="users-page">
    <div class="page-header">
        <h2>Управление пользователями</h2>
        <form class="search-form" method="GET" action="">
            <div class="search-input">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/>
                </svg>
                <input type="text" name="search" id="searchInput" placeholder="Поиск по имени или email..." value="<?= htmlspecialchars($search ?? '') ?>">
            </div>
            <select name="role" id="roleFilter" class="filter-select">
                <option value="">Все роли</option>
                <option value="admin" <?= ($role ?? '') === 'admin' ? 'selected' : '' ?>>Админ</option>
                <option value="moderator" <?= ($role ?? '') === 'moderator' ? 'selected' : '' ?>>Модератор</option>
                <option value="user" <?= ($role ?? '') === 'user' ? 'selected' : '' ?>>Пользователь</option>
            </select>
        </form>
    </div>

    <div class="table-card">
        <table class="data-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Имя</th>
                    <th>Email</th>
                    <th>Роль</th>
                    <th>Статус</th>
                    <th>Последний вход</th>
                    <th>Действия</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($users as $user): ?>
                <tr>
                    <td><?= $user['id'] ?></td>
                    <td>
                        <div class="table-user">
                            <div class="table-avatar"><?= strtoupper(substr($user['name'], 0, 1)) ?></div>
                            <div>
                                <div class="table-name"><?= htmlspecialchars($user['name']) ?></div>
                            </div>
                        </div>
                    </td>
                    <td><span class="table-email"><?= htmlspecialchars($user['email']) ?></span></td>
                    <td>
                        <select onchange="updateRole(<?= $user['id'] ?>, this.value)" class="role-select">
                            <option value="user" <?= $user['role'] === 'user' ? 'selected' : '' ?>>Пользователь</option>
                            <option value="moderator" <?= $user['role'] === 'moderator' ? 'selected' : '' ?>>Модератор</option>
                            <option value="admin" <?= $user['role'] === 'admin' ? 'selected' : '' ?>>Админ</option>
                        </select>
                    </td>
                    <td>
                        <span class="status-badge status-<?= $user['status'] ?>">
                            <?= $user['status'] === 'active' ? 'Активен' : 'Заблокирован' ?>
                        </span>
                    </td>
                    <td><?= htmlspecialchars($user['last_login'] ?? 'Никогда') ?></td>
                    <td>
                        <div class="table-actions">
                            <button onclick="toggleStatus(<?= $user['id'] ?>)" class="btn-sm btn-text">
                                <?= $user['status'] === 'active' ? 'Заблокировать' : 'Разблокировать' ?>
                            </button>
                            <button onclick="deleteUser(<?= $user['id'] ?>)" class="btn-sm btn-text btn-delete">Удалить</button>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
                <?php if (empty($users)): ?>
                <tr>
                    <td colspan="7" class="empty-row">Пользователи не найдены</td>
                </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <div class="pagination">
        <?php if (isset($page) && $page > 1): ?>
            <a href="?page=<?= $page - 1 ?>&search=<?= urlencode($search ?? '') ?>&role=<?= urlencode($role ?? '') ?>" class="page-btn">← Назад</a>
        <?php endif; ?>
        <span>Страница <?= isset($page) ? $page : 1 ?> из <?= isset($totalPages) ? $totalPages : 1 ?></span>
        <?php if (isset($page, $totalPages) && $page < $totalPages): ?>
            <a href="?page=<?= $page + 1 ?>&search=<?= urlencode($search ?? '') ?>&role=<?= urlencode($role ?? '') ?>" class="page-btn">Далее →</a>
        <?php endif; ?>
    </div>
</div>
