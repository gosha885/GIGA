<?php
/**
 * Admin Login View
 */
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Вход в админ-панель - GIGA Shop</title>
    <link rel="stylesheet" href="/css/style.css">
    <style>
        .admin-login {
            max-width: 400px;
            margin: 5rem auto;
            padding: 2rem;
            background: var(--light-color);
            border-radius: var(--border-radius);
            box-shadow: var(--box-shadow);
        }
        .admin-login h1 {
            text-align: center;
            margin-bottom: 2rem;
            color: var(--primary-color);
        }
    </style>
</head>
<body>
    <div class="admin-login">
        <h1>Админ панель</h1>
        <form id="admin-login-form" method="POST" action="/admin/login">
            <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($csrf_token); ?>">
            
            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" required>
            </div>

            <div class="form-group">
                <label for="password">Пароль</label>
                <input type="password" id="password" name="password" required>
            </div>

            <button type="submit" class="btn btn-primary" style="width: 100%;">Войти</button>
        </form>
    </div>

    <script>
        document.getElementById('admin-login-form').addEventListener('submit', async (e) => {
            e.preventDefault();
            
            const formData = new FormData(e.target);
            
            try {
                const response = await fetch('/admin/login', {
                    method: 'POST',
                    body: formData
                });
                
                const data = await response.json();
                
                if (data.success) {
                    window.location.href = data.redirect || '/admin/dashboard';
                } else {
                    alert(data.message || 'Ошибка при входе');
                }
            } catch (error) {
                alert('Ошибка: ' + error.message);
            }
        });
    </script>
</body>
</html>
