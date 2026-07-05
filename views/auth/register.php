<div class="auth-container">
    <div class="auth-card">
        <div class="auth-header">
            <div class="auth-logo">
                <span class="logo-icon">◆</span>
                <h1>SmartDash</h1>
            </div>
            <p>Создайте новый аккаунт</p>
        </div>

        <form method="POST" action="/auth/register" class="auth-form" autocomplete="off">
            <input type="hidden" name="csrf_token" value="<?= $csrf_token ?>">
            
            <?php if (!empty($error)): ?>
            <div class="form-error">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <circle cx="12" cy="12" r="10"/>
                    <line x1="12" y1="8" x2="12" y2="12"/>
                    <line x1="12" y1="16" x2="12.01" y2="16"/>
                </svg>
                <?= htmlspecialchars($error) ?>
            </div>
            <?php endif; ?>

            <?php if (!empty($success)): ?>
            <div class="form-success">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/>
                    <polyline points="22 4 12 14.01 9 11.01"/>
                </svg>
                <?= htmlspecialchars($success) ?>
            </div>
            <?php endif; ?>

            <div class="form-group">
                <label for="name">Имя</label>
                <div class="input-wrapper">
                    <input type="text" id="name" name="name" value="<?= htmlspecialchars($old['name'] ?? '') ?>" placeholder="Ваше имя" required autofocus>
                </div>
            </div>

            <div class="form-group">
                <label for="email">Email</label>
                <div class="input-wrapper">
                    <input type="email" id="email" name="email" value="<?= htmlspecialchars($old['email'] ?? '') ?>" placeholder="name@example.com" required>
                </div>
            </div>

            <div class="form-group">
                <label for="password">Пароль</label>
                <div class="input-wrapper">
                    <input type="password" id="password" name="password" placeholder="Минимум 8 символов" required>
                </div>
            </div>

            <div class="form-group">
                <label for="password_confirm">Подтверждение пароля</label>
                <div class="input-wrapper">
                    <input type="password" id="password_confirm" name="password_confirm" placeholder="Повторите пароль" required>
                </div>
            </div>

            <button type="submit" class="btn-primary btn-full">Зарегистрироваться</button>
        </form>

        <div class="auth-footer">
            <p>Уже есть аккаунт? <a href="/auth/login">Войти</a></p>
        </div>
    </div>
</div>
