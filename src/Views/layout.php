<?php
/**
 * Main Layout
 * Header and navigation
 */
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($title ?? 'GIGA Shop'); ?></title>
    <link rel="stylesheet" href="/css/style.css">
</head>
<body>
    <header>
        <div class="header-top">
            <a href="/" class="logo">GIGA</a>
            <div class="search-box">
                <form method="GET" action="/search" style="display: flex;">
                    <input type="text" name="q" placeholder="Поиск товаров..." required>
                    <button type="submit">🔍</button>
                </form>
            </div>
            <div class="user-menu">
                <a href="/api/cart/get" class="cart-icon">
                    🛒
                    <span class="cart-count" id="cart-count">0</span>
                </a>
                <?php if ($isLoggedIn ?? false): ?>
                    <span><?php echo htmlspecialchars($userName ?? ''); ?></span>
                    <a href="/account/dashboard">Профиль</a>
                    <a href="/auth/logout">Выход</a>
                <?php else: ?>
                    <a href="/auth/login">Вход</a>
                    <a href="/auth/register">Регистрация</a>
                <?php endif; ?>
            </div>
        </div>
    </header>

    <div class="container-main">
        <!-- LEFT SIDEBAR: Categories -->
        <aside class="sidebar">
            <h3>Категории</h3>
            <ul class="category-list">
                <li class="category-item">
                    <a href="/">ВСЕ ТОВАРЫ</a>
                </li>
                <?php foreach ($categories as $category): ?>
                    <li class="category-item <?php echo isset($category['children']) && !empty($category['children']) ? 'has-children' : ''; ?>">
                        <a href="/?slug=<?php echo htmlspecialchars($category['slug']); ?>">
                            <?php echo htmlspecialchars($category['name']); ?>
                        </a>
                        <?php if (isset($category['children']) && !empty($category['children'])): ?>
                            <div class="subcategories">
                                <?php foreach ($category['children'] as $subcategory): ?>
                                    <a href="/?slug=<?php echo htmlspecialchars($subcategory['slug']); ?>">
                                        → <?php echo htmlspecialchars($subcategory['name']); ?>
                                    </a>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                    </li>
                <?php endforeach; ?>
            </ul>

            <?php if (!empty($leftAds)): ?>
                <div class="sidebar-section">
                    <h4>Акции</h4>
                    <?php foreach ($leftAds as $ad): ?>
                        <a href="<?php echo htmlspecialchars($ad['link'] ?? '#'); ?>" class="ad-block">
                            <img src="/images/<?php echo htmlspecialchars($ad['image']); ?>" alt="<?php echo htmlspecialchars($ad['title']); ?>">
                        </a>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </aside>

        <!-- MAIN CONTENT -->
        <main class="main-content">
            <?php
            // Show flash messages
            if (isset($_SESSION['flash'])):
                $flash = $_SESSION['flash'];
                unset($_SESSION['flash']);
            ?>
                <div class="alert alert-<?php echo htmlspecialchars($flash['type']); ?>">
                    <?php echo htmlspecialchars($flash['message']); ?>
                </div>
            <?php endif; ?>

            <?php require_once __DIR__ . '/../../Views/' . $viewContent; ?>
        </main>

        <!-- RIGHT SIDEBAR: Ads -->
        <aside class="sidebar">
            <?php if (!empty($rightAds)): ?>
                <div class="sidebar-section">
                    <h4>Популярное</h4>
                    <?php foreach ($rightAds as $ad): ?>
                        <a href="<?php echo htmlspecialchars($ad['link'] ?? '#'); ?>" class="ad-block">
                            <img src="/images/<?php echo htmlspecialchars($ad['image']); ?>" alt="<?php echo htmlspecialchars($ad['title']); ?>">
                        </a>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </aside>
    </div>

    <footer>
        <p>&copy; 2024 GIGA Shop. Все права защищены.</p>
    </footer>

    <script src="/js/app.js"></script>
</body>
</html>
