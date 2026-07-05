<!-- HERO STATS -->
<div class="crm-hero">
    <div class="crm-hero-header">
        <div>
            <h2 class="crm-hero-title">Обзор системы</h2>
            <p class="crm-hero-subtitle">Сводка активности за сегодня · <?= date('d.m.Y') ?></p>
        </div>
        <div class="crm-hero-actions">
            <button class="crm-btn-ghost" onclick="refreshStats()">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="23 4 23 10 17 10"/><polyline points="1 20 1 14 7 14"/><path d="M3.51 9a9 9 0 0 1 14.85-3.36L23 10M1 14l4.64 4.36A9 9 0 0 0 20.49 15"/></svg>
                Обновить
            </button>
        </div>
    </div>

    <div class="crm-stats-grid">
        <div class="crm-stat-card crm-stat-blue">
            <div class="crm-stat-top">
                <div class="crm-stat-icon">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                </div>
                <div class="crm-stat-trend <?= ($stats['growth_week'] ?? 0) >= 0 ? 'up' : 'down' ?>">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                        <?php if (($stats['growth_week'] ?? 0) >= 0): ?>
                        <polyline points="23 6 13.5 15.5 8.5 10.5 1 18"/><polyline points="17 6 23 6 23 12"/>
                        <?php else: ?>
                        <polyline points="23 18 13.5 8.5 8.5 13.5 1 6"/><polyline points="17 18 23 18 23 12"/>
                        <?php endif; ?>
                    </svg>
                    <?= abs($stats['growth_week'] ?? 0) ?>%
                </div>
            </div>
            <div class="crm-stat-value" data-target="<?= $stats['total_users'] ?? 0 ?>">0</div>
            <div class="crm-stat-label">Всего клиентов</div>
            <div class="crm-stat-bar"><div class="crm-stat-bar-fill" style="width: <?= min(100, $stats['active_percentage'] ?? 0) ?>%"></div></div>
            <div class="crm-stat-sub"><?= $stats['active_users'] ?? 0 ?> активных · <?= $stats['blocked_users'] ?? 0 ?> заблокировано</div>
        </div>

        <div class="crm-stat-card crm-stat-green">
            <div class="crm-stat-top">
                <div class="crm-stat-icon">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
                </div>
                <div class="crm-stat-trend <?= ($stats['growth_today'] ?? 0) >= 0 ? 'up' : 'down' ?>">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                        <?php if (($stats['growth_today'] ?? 0) >= 0): ?>
                        <polyline points="23 6 13.5 15.5 8.5 10.5 1 18"/><polyline points="17 6 23 6 23 12"/>
                        <?php else: ?>
                        <polyline points="23 18 13.5 8.5 8.5 13.5 1 6"/><polyline points="17 18 23 18 23 12"/>
                        <?php endif; ?>
                    </svg>
                    <?= abs($stats['growth_today'] ?? 0) ?>%
                </div>
            </div>
            <div class="crm-stat-value" data-target="<?= $stats['new_users_today'] ?? 0 ?>">0</div>
            <div class="crm-stat-label">Новых сегодня</div>
            <div class="crm-stat-bar"><div class="crm-stat-bar-fill" style="width: <?= min(100, ($stats['new_users_week'] ?? 0) > 0 ? ($stats['new_users_today'] ?? 0) / $stats['new_users_week'] * 100 : 0) ?>%"></div></div>
            <div class="crm-stat-sub"><?= $stats['new_users_week'] ?? 0 ?> за неделю</div>
        </div>

        <div class="crm-stat-card crm-stat-purple">
            <div class="crm-stat-top">
                <div class="crm-stat-icon">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 12h-4l-3 9L9 3l-3 9H2"/></svg>
                </div>
                <div class="crm-stat-trend up">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="23 6 13.5 15.5 8.5 10.5 1 18"/><polyline points="17 6 23 6 23 12"/></svg>
                    <?= $stats['activities_today'] ?? 0 ?>
                </div>
            </div>
            <div class="crm-stat-value" data-target="<?= $stats['total_activities'] ?? 0 ?>">0</div>
            <div class="crm-stat-label">Всего действий</div>
            <div class="crm-stat-bar"><div class="crm-stat-bar-fill" style="width: <?= min(100, ($stats['total_activities'] ?? 0) > 0 ? ($stats['activities_today'] ?? 0) / max($stats['total_activities'], 1) * 100 : 0) ?>%"></div></div>
            <div class="crm-stat-sub"><?= $stats['activities_today'] ?? 0 ?> действий сегодня</div>
        </div>

        <div class="crm-stat-card crm-stat-orange">
            <div class="crm-stat-top">
                <div class="crm-stat-icon">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
                </div>
                <div class="crm-stat-trend up">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="23 6 13.5 15.5 8.5 10.5 1 18"/><polyline points="17 6 23 6 23 12"/></svg>
                    <?= $stats['active_percentage'] ?? 0 ?>%
                </div>
            </div>
            <div class="crm-stat-value" data-target="<?= $stats['total_logins'] ?? 0 ?>">0</div>
            <div class="crm-stat-label">Всего входов</div>
            <div class="crm-stat-bar"><div class="crm-stat-bar-fill" style="width: <?= $stats['active_percentage'] ?? 0 ?>%"></div></div>
            <div class="crm-stat-sub">Активность пользователей</div>
        </div>
    </div>
</div>

<!-- CHARTS ROW -->
<div class="crm-charts-row">
    <div class="crm-chart-card crm-chart-large">
        <div class="crm-card-header">
            <div>
                <h3>Регистрации и активность</h3>
                <span class="crm-card-subtitle">Последние 14 дней</span>
            </div>
            <div class="crm-chart-legend">
                <span class="crm-legend-item"><span class="crm-legend-dot" style="background:#3b82f6"></span>Регистрации</span>
                <span class="crm-legend-item"><span class="crm-legend-dot" style="background:#8b5cf6"></span>Активность</span>
            </div>
        </div>
        <canvas id="registrationsChart" height="280"></canvas>
    </div>

    <div class="crm-chart-card crm-chart-small">
        <div class="crm-card-header">
            <div>
                <h3>Роли пользователей</h3>
                <span class="crm-card-subtitle">Распределение</span>
            </div>
        </div>
        <canvas id="rolesChart" height="280"></canvas>
    </div>
</div>

<!-- SECOND ROW: Activity Feed + Top Users -->
<div class="crm-content-row">
    <div class="crm-feed-card">
        <div class="crm-card-header">
            <div>
                <h3>Лента активности</h3>
                <span class="crm-card-subtitle">Последние события</span>
            </div>
            <a href="/users" class="crm-link">Все →</a>
        </div>
        <div class="crm-feed-list">
            <?php foreach ($activities as $act): ?>
            <div class="crm-feed-item">
                <div class="crm-feed-avatar"><?= strtoupper(mb_substr($act['user_name'] ?? 'U', 0, 1)) ?></div>
                <div class="crm-feed-body">
                    <div class="crm-feed-text">
                        <strong><?= htmlspecialchars($act['user_name'] ?? 'Неизвестный') ?></strong>
                        <span class="crm-feed-action crm-action-<?= htmlspecialchars($act['action']) ?>"><?= htmlspecialchars($act['action']) ?></span>
                    </div>
                    <div class="crm-feed-desc"><?= htmlspecialchars($act['description']) ?></div>
                    <div class="crm-feed-meta">
                        <span class="crm-feed-time"><?= htmlspecialchars($act['created_at']) ?></span>
                        <?php if (!empty($act['ip_address'])): ?>
                        <span class="crm-feed-ip"><?= htmlspecialchars($act['ip_address']) ?></span>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
            <?php if (empty($activities)): ?>
            <div class="crm-empty">Активность отсутствует</div>
            <?php endif; ?>
        </div>
    </div>

    <div class="crm-side-card">
        <div class="crm-card-header">
            <div>
                <h3>Топ пользователей</h3>
                <span class="crm-card-subtitle">По количеству входов</span>
            </div>
        </div>
        <div class="crm-leaderboard">
            <?php foreach ($topUsers as $i => $u): ?>
            <div class="crm-leader-item">
                <div class="crm-leader-rank <?= $i < 3 ? 'rank-' . ($i + 1) : '' ?>"><?= $i + 1 ?></div>
                <div class="crm-leader-avatar"><?= strtoupper(mb_substr($u['name'], 0, 1)) ?></div>
                <div class="crm-leader-info">
                    <div class="crm-leader-name"><?= htmlspecialchars($u['name']) ?></div>
                    <div class="crm-leader-email"><?= htmlspecialchars($u['email']) ?></div>
                </div>
                <div class="crm-leader-score">
                    <span class="crm-score-value"><?= $u['login_count'] ?></span>
                    <span class="crm-score-label">входов</span>
                </div>
            </div>
            <?php endforeach; ?>
            <?php if (empty($topUsers)): ?>
            <div class="crm-empty">Нет данных</div>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- THIRD ROW: Recent Users + System Health -->
<div class="crm-content-row">
    <div class="crm-table-card">
        <div class="crm-card-header">
            <div>
                <h3>Новые пользователи</h3>
                <span class="crm-card-subtitle">Недавние регистрации</span>
            </div>
            <a href="/users" class="crm-link">Все →</a>
        </div>
        <div class="crm-mini-table">
            <?php foreach ($recentUsers as $ru): ?>
            <div class="crm-mini-row">
                <div class="crm-mini-user">
                    <div class="crm-mini-avatar"><?= strtoupper(mb_substr($ru['name'], 0, 1)) ?></div>
                    <div>
                        <div class="crm-mini-name"><?= htmlspecialchars($ru['name']) ?></div>
                        <div class="crm-mini-email"><?= htmlspecialchars($ru['email']) ?></div>
                    </div>
                </div>
                <div class="crm-mini-badge crm-role-<?= htmlspecialchars($ru['role']) ?>"><?= htmlspecialchars($ru['role']) ?></div>
                <div class="crm-mini-date"><?= date('d.m.Y', strtotime($ru['created_at'])) ?></div>
            </div>
            <?php endforeach; ?>
            <?php if (empty($recentUsers)): ?>
            <div class="crm-empty">Нет новых пользователей</div>
            <?php endif; ?>
        </div>
    </div>

    <div class="crm-health-card">
        <div class="crm-card-header">
            <div>
                <h3>Состояние системы</h3>
                <span class="crm-card-subtitle">Мониторинг</span>
            </div>
        </div>
        <div class="crm-health-grid">
            <div class="crm-health-item">
                <div class="crm-health-icon crm-health-green">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
                </div>
                <div class="crm-health-info">
                    <div class="crm-health-label">База данных</div>
                    <div class="crm-health-value" style="color: var(--accent-green);">Работает</div>
                </div>
            </div>
            <div class="crm-health-item">
                <div class="crm-health-icon crm-health-blue">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                </div>
                <div class="crm-health-info">
                    <div class="crm-health-label">PHP версия</div>
                    <div class="crm-health-value"><?= htmlspecialchars($systemHealth['php']) ?></div>
                </div>
            </div>
            <div class="crm-health-item">
                <div class="crm-health-icon crm-health-purple">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/></svg>
                </div>
                <div class="crm-health-info">
                    <div class="crm-health-label">Память</div>
                    <div class="crm-health-value"><?= htmlspecialchars($systemHealth['memory']) ?></div>
                </div>
            </div>
            <div class="crm-health-item">
                <div class="crm-health-icon crm-health-orange">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="2" y1="12" x2="22" y2="12"/><path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"/></svg>
                </div>
                <div class="crm-health-info">
                    <div class="crm-health-label">Сервер</div>
                    <div class="crm-health-value" style="font-size: 0.8rem;"><?= htmlspecialchars(mb_substr($systemHealth['server'], 0, 20)) ?></div>
                </div>
            </div>
        </div>
        <div class="crm-health-footer">
            <div class="crm-health-time">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                <?= htmlspecialchars($systemHealth['time']) ?>
            </div>
            <div class="crm-health-tz"><?= htmlspecialchars($systemHealth['timezone']) ?></div>
        </div>
    </div>
</div>
