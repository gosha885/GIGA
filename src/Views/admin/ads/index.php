<?php
/**
 * Admin Ads View
 */
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Управление объявлениями - GIGA Shop</title>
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
        .ads-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 1rem;
        }
        .ad-card {
            background: white;
            border-radius: var(--border-radius);
            overflow: hidden;
            box-shadow: var(--box-shadow);
            padding: 1rem;
        }
        .ad-card h3 {
            margin-bottom: 0.5rem;
        }
        .ad-position {
            display: inline-block;
            padding: 0.25rem 0.75rem;
            background: var(--primary-color);
            color: white;
            border-radius: 20px;
            font-size: 0.85rem;
            margin-bottom: 0.5rem;
        }
        .ad-actions {
            display: flex;
            gap: 0.5rem;
            margin-top: 1rem;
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
            <a href="/admin/ads" style="background: var(--primary-color);">Реклама</a>
            <a href="/admin/users">Пользователи</a>
            <a href="/admin/logout" style="margin-top: 1rem; background: var(--danger-color);">Выход</a>
        </aside>

        <main class="admin-content">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
                <h1>Управление объявлениями</h1>
                <button class="btn btn-primary" id="add-ad-btn">+ Добавить объявление</button>
            </div>

            <div class="ads-grid">
                <?php foreach ($ads as $ad): ?>
                    <div class="ad-card">
                        <h3><?php echo htmlspecialchars($ad['title']); ?></h3>
                        <div class="ad-position"><?php echo $ad['position']; ?></div>
                        <p style="font-size: 0.9rem; color: #666;">
                            Ссылка: <a href="<?php echo htmlspecialchars($ad['link']); ?>" target="_blank"><?php echo htmlspecialchars($ad['link']); ?></a>
                        </p>
                        <div class="ad-actions">
                            <button class="btn btn-secondary" onclick="editAd(<?php echo $ad['id']; ?>)">Редактировать</button>
                            <button class="btn btn-danger" onclick="deleteAd(<?php echo $ad['id']; ?>)">Удалить</button>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>

            <div id="ad-form-container" style="display: none; background: white; padding: 2rem; border-radius: var(--border-radius); margin-top: 2rem;">
                <h3>Форма объявления</h3>
                <form id="ad-form">
                    <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($csrf_token); ?>">
                    <input type="hidden" name="id" id="ad-id">

                    <div class="form-group">
                        <label>Название</label>
                        <input type="text" name="title" required>
                    </div>

                    <div class="form-group">
                        <label>Позиция</label>
                        <select name="position" required>
                            <option value="left">Левая сторона</option>
                            <option value="right">Правая сторона</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Ссылка</label>
                        <input type="url" name="link">
                    </div>

                    <div style="display: flex; gap: 1rem;">
                        <button type="submit" class="btn btn-primary">Сохранить</button>
                        <button type="button" class="btn btn-secondary" onclick="document.getElementById('ad-form-container').style.display='none'">Отмена</button>
                    </div>
                </form>
            </div>
        </main>
    </div>

    <script>
        document.getElementById('add-ad-btn').addEventListener('click', () => {
            document.getElementById('ad-form-container').style.display = 'block';
            document.getElementById('ad-form').reset();
            document.getElementById('ad-id').value = '';
        });

        document.getElementById('ad-form').addEventListener('submit', async (e) => {
            e.preventDefault();
            const formData = new FormData(e.target);
            const adId = document.getElementById('ad-id').value;
            const action = adId ? '/admin/ads/update' : '/admin/ads/store';

            try {
                const response = await fetch(action, {
                    method: 'POST',
                    body: formData
                });
                const data = await response.json();
                alert(data.message);
                if (data.success) location.reload();
            } catch (error) {
                alert('Ошибка: ' + error.message);
            }
        });

        function deleteAd(id) {
            if (confirm('Удалить объявление?')) {
                fetch('/admin/ads/delete', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ id: id })
                }).then(r => r.json()).then(data => {
                    if (data.success) location.reload();
                    else alert(data.message);
                });
            }
        }
    </script>
</body>
</html>
