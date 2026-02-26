<?php
/**
 * Admin Product Form View (Create/Edit)
 */
$isEdit = isset($product);
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $isEdit ? 'Редактирование' : 'Добавление'; ?> товара - GIGA Shop</title>
    <link rel="stylesheet" href="/css/style.css">
    <style>
        .form-container {
            max-width: 600px;
            margin: 2rem auto;
            background: white;
            padding: 2rem;
            border-radius: var(--border-radius);
            box-shadow: var(--box-shadow);
        }
    </style>
</head>
<body>
    <div class="form-container">
        <h1><?php echo $isEdit ? 'Редактирование товара' : 'Добавление нового товара'; ?></h1>

        <form id="product-form" method="POST" action="<?php echo $isEdit ? '/admin/products/update' : '/admin/products/store'; ?>">
            <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($csrf_token); ?>">
            <?php if ($isEdit): ?>
                <input type="hidden" name="id" value="<?php echo $product['id']; ?>">
            <?php endif; ?>

            <div class="form-group">
                <label for="name">Название</label>
                <input type="text" id="name" name="name" value="<?php echo $isEdit ? htmlspecialchars($product['name']) : ''; ?>" required>
            </div>

            <div class="form-group">
                <label for="price">Цена (₽)</label>
                <input type="number" id="price" name="price" step="0.01" value="<?php echo $isEdit ? $product['price'] : ''; ?>" required>
            </div>

            <div class="form-group">
                <label for="category_id">Категория</label>
                <select id="category_id" name="category_id" required>
                    <option value="">Выберите категорию</option>
                    <?php
                    function renderCategoryOptions($categories, $selected = null, $prefix = '') {
                        foreach ($categories as $cat) {
                            $isSelected = $selected == $cat['id'] ? 'selected' : '';
                            echo "<option value='{$cat['id']}' {$isSelected}>{$prefix}{$cat['name']}</option>";
                            if (!empty($cat['children'])) {
                                renderCategoryOptions($cat['children'], $selected, $prefix . '&nbsp;&nbsp;');
                            }
                        }
                    }
                    renderCategoryOptions($categories, $isEdit ? $product['category_id'] : null);
                    ?>
                </select>
            </div>

            <div class="form-group">
                <label for="description">Описание</label>
                <textarea id="description" name="description"><?php echo $isEdit ? htmlspecialchars($product['description']) : ''; ?></textarea>
            </div>

            <?php if ($isEdit): ?>
                <div class="form-group">
                    <label for="status">Статус</label>
                    <select id="status" name="status">
                        <option value="active" <?php echo $product['status'] === 'active' ? 'selected' : ''; ?>>Активен</option>
                        <option value="inactive" <?php echo $product['status'] === 'inactive' ? 'selected' : ''; ?>>Неактивен</option>
                        <option value="archived" <?php echo $product['status'] === 'archived' ? 'selected' : ''; ?>>В архиве</option>
                    </select>
                </div>
            <?php endif; ?>

            <div style="display: flex; gap: 1rem;">
                <button type="submit" class="btn btn-primary" style="flex: 1;">
                    <?php echo $isEdit ? 'Сохранить изменения' : 'Добавить товар'; ?>
                </button>
                <a href="/admin/products" class="btn btn-secondary" style="flex: 1; text-align: center;">Отмена</a>
            </div>
        </form>
    </div>

    <script>
        document.getElementById('product-form').addEventListener('submit', async (e) => {
            e.preventDefault();
            
            const formData = new FormData(e.target);
            
            try {
                const response = await fetch(e.target.action, {
                    method: 'POST',
                    body: formData
                });
                
                const data = await response.json();
                
                if (data.success) {
                    alert(data.message || 'Успешно');
                    window.location.href = data.redirect || '/admin/products';
                } else {
                    alert(data.message || 'Ошибка');
                }
            } catch (error) {
                alert('Ошибка: ' + error.message);
            }
        });
    </script>
</body>
</html>
