<?php
/**
 * Admin Categories View
 */
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Управление категориями - GIGA Shop</title>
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
        .category-tree {
            background: white;
            padding: 1rem;
            border-radius: var(--border-radius);
            box-shadow: var(--box-shadow);
        }
        .category-item-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 1rem;
            border-bottom: 1px solid var(--border-color);
        }
        .category-name {
            flex: 1;
        }
        .category-actions {
            display: flex;
            gap: 0.5rem;
        }
    </style>
</head>
<body>
    <div class="admin-container">
        <aside class="admin-sidebar">
            <h2 style="margin-bottom: 1.5rem; color: var(--primary-color);">ГИГА АДМИН</h2>
            <a href="/admin/dashboard">Панель управления</a>
            <a href="/admin/products">Товары</a>
            <a href="/admin/categories" style="background: var(--primary-color);">Категории</a>
            <a href="/admin/ads">Реклама</a>
            <a href="/admin/users">Пользователи</a>
            <a href="/admin/logout" style="margin-top: 1rem; background: var(--danger-color);">Выход</a>
        </aside>

        <main class="admin-content">
            <h1>Управление категориями</h1>

            <div class="category-tree">
                <h3>Текущие категории:</h3>
                <?php
                function renderCategories($categories) {
                    foreach ($categories as $cat) {
                        $prefix = '';
                        if (isset($cat['parent_id']) && $cat['parent_id'] !== null) {
                            $prefix = '&nbsp;&nbsp;→ ';
                        }
                        echo "<div class='category-item-row'>";
                        echo "<div class='category-name'>{$prefix}{$cat['name']}</div>";
                        echo "<div class='category-actions'>";
                        echo "<button class='btn btn-danger' onclick=\"deleteCategory({$cat['id']})\">Удалить</button>";
                        echo "</div>";
                        echo "</div>";
                        if (!empty($cat['children'])) {
                            renderCategories($cat['children']);
                        }
                    }
                }
                renderCategories($categories);
                ?>
            </div>

            <div style="background: white; padding: 2rem; margin-top: 2rem; border-radius: var(--border-radius);">
                <h3>Добавить категорию</h3>
                <form id="category-form">
                    <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($csrf_token); ?>">

                    <div class="form-group">
                        <label>Название</label>
                        <input type="text" name="name" required>
                    </div>

                    <div class="form-group">
                        <label>Родительская категория (опционально)</label>
                        <select name="parent_id">
                            <option value="">Нет (главная категория)</option>
                            <?php
                            function renderCategorySelectOptions($categories, $prefix = '') {
                                foreach ($categories as $cat) {
                                    echo "<option value='{$cat['id']}'>{$prefix}{$cat['name']}</option>";
                                    if (!empty($cat['children'])) {
                                        renderCategorySelectOptions($cat['children'], $prefix . '&nbsp;&nbsp;');
                                    }
                                }
                            }
                            renderCategorySelectOptions($categories);
                            ?>
                        </select>
                    </div>

                    <button type="submit" class="btn btn-primary">Добавить</button>
                </form>
            </div>
        </main>
    </div>

    <script>
        document.getElementById('category-form').addEventListener('submit', async (e) => {
            e.preventDefault();
            const formData = new FormData(e.target);
            try {
                const response = await fetch('/admin/categories/store', {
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

        function deleteCategory(id) {
            if (confirm('Удалить категорию?')) {
                fetch('/admin/categories/delete', {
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
