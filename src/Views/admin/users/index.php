<?php
/**
 * Admin Users View
 */
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Управление пользователями - GIGA Shop</title>
    <link rel="stylesheet" href="/css/style.css">
    <style>
        .admin-container {
            display: grid;
            grid-template-columns: 200px 1fr;
            min-height: 100vh;
        }
        .admin-sidebar {
            background: var(--dark-color);
            color: white;
            padding: 1rem;
            position: sticky;
            top: 0;
            height: 100vh;
            overflow-y: auto;
        }
        .admin-sidebar a {
            display: block;
            padding: 0.75rem;
            color: white;
            text-decoration: none;
            border-radius: var(--border-radius);
            margin-bottom: 0.5rem;
        }
        .admin-content {
            padding: 2rem;
            background: #f5f5f5;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
            box-shadow: var(--box-shadow);
            border-radius: var(--border-radius);
            overflow: hidden;
        }
        th, td {
            padding: 1rem;
            text-align: left;
            border-bottom: 1px solid var(--border-color);
        }
        th {
            background: var(--light-color);
        }
    </style>
</head>
<body>
    <div class="admin-container">
        <aside class="admin-sidebar">
            <h2 style="margin-bottom: 1.5rem; color: var(--primary-color);">ГИГА АДМИН</h2>
            <a href="/admin/dashboard">Панель управления</a>
            <a href="/admin/products">Товары</a>
            <a href="/admin/categories">Категории</a>
            <a href="/admin/ads">Реклама</a>
            <a href="/admin/users" style="background: var(--primary-color);">Пользователи</a>
            <a href="/admin/logout" style="margin-top: 1rem; background: var(--danger-color);">Выход</a>
        </aside>

        <main class="admin-content">
            <h1>Управление пользователями</h1>

            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Имя</th>
                        <th>Email</th>
                        <th>Дата регистрации</th>
                        <th>Действия</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($users as $user): ?>
                        <tr>
                            <td><?php echo $user['id']; ?></td>
                            <td><?php echo htmlspecialchars($user['name']); ?></td>
                            <td><?php echo htmlspecialchars($user['email']); ?></td>
                            <td><?php echo date('d.m.Y', strtotime($user['created_at'])); ?></td>
                            <td>
                                <a href="/admin/users/view?id=<?php echo $user['id']; ?>" class="btn btn-secondary">Просмотр</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </main>
    </div>
</body>
</html>
