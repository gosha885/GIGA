<?php
/**
 * Application Router
 * Routes all requests to appropriate controllers
 */

// Start session
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Auto-loader for classes
spl_autoload_register(function ($class) {
    $prefix = '';
    $base_dir = __DIR__ . '/src/';

    $parts = explode('\\', $class);
    if ($parts[0] === 'Controllers' || $parts[0] === 'Models' || $parts[0] === 'Helpers') {
        $relative_class = implode('/', array_slice($parts, 1)) . '.php';
        $file = $base_dir . implode('/', $parts) . '.php';

        if (file_exists($file)) {
            require_once $file;
        }
    }
});

// Get request path
$request_path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$request_path = str_replace('/GIGA', '', $request_path); // Remove base path if needed
$parts = array_filter(explode('/', $request_path));

// Convert request to controller action
$routes = [
    'auth' => [
        'login' => ['AuthController', 'loginPage', 'GET'],
        'login-post' => ['AuthController', 'login', 'POST'],
        'register' => ['AuthController', 'registerPage', 'GET'],
        'register-post' => ['AuthController', 'register', 'POST'],
        'logout' => ['AuthController', 'logout', 'GET'],
    ],
    'account' => [
        'dashboard' => ['AccountController', 'dashboard', 'GET'],
        'update-profile' => ['AccountController', 'updateProfile', 'POST'],
        'change-password' => ['AccountController', 'changePassword', 'POST'],
    ],
    'api' => [
        'cart' => [
            'get' => ['ApiCartController', 'getCart', 'GET'],
            'add' => ['ApiCartController', 'addToCart', 'POST'],
            'remove' => ['ApiCartController', 'removeFromCart', 'POST'],
            'update' => ['ApiCartController', 'updateQuantity', 'POST'],
            'clear' => ['ApiCartController', 'clearCart', 'POST'],
        ],
        'favorite' => [
            'toggle' => ['ApiFavoriteController', 'toggle', 'POST'],
            'get' => ['ApiFavoriteController', 'getFavorites', 'GET'],
            'remove' => ['ApiFavoriteController', 'remove', 'POST'],
        ],
    ],
    'admin' => [
        'login' => ['Admin\\AuthController', 'login', 'GET'],
        'login-post' => ['Admin\\AuthController', 'handleLogin', 'POST'],
        'logout' => ['Admin\\AuthController', 'logout', 'GET'],
        'dashboard' => ['Admin\\DashboardController', 'index', 'GET'],
        'products' => [
            '' => ['Admin\\ProductsController', 'index', 'GET'],
            'create' => ['Admin\\ProductsController', 'create', 'GET'],
            'store' => ['Admin\\ProductsController', 'store', 'POST'],
            'edit' => ['Admin\\ProductsController', 'edit', 'GET'],
            'update' => ['Admin\\ProductsController', 'update', 'POST'],
            'delete' => ['Admin\\ProductsController', 'delete', 'POST'],
        ],
        'categories' => [
            '' => ['Admin\\CategoriesController', 'index', 'GET'],
            'store' => ['Admin\\CategoriesController', 'store', 'POST'],
            'update' => ['Admin\\CategoriesController', 'update', 'POST'],
            'delete' => ['Admin\\CategoriesController', 'delete', 'POST'],
        ],
        'users' => [
            '' => ['Admin\\UsersController', 'index', 'GET'],
            'view' => ['Admin\\UsersController', 'view', 'GET'],
        ],
        'ads' => [
            '' => ['Admin\\AdsController', 'index', 'GET'],
            'store' => ['Admin\\AdsController', 'store', 'POST'],
            'update' => ['Admin\\AdsController', 'update', 'POST'],
            'delete' => ['Admin\\AdsController', 'delete', 'POST'],
        ],
    ],
];

// Simple routing logic
$method = $_SERVER['REQUEST_METHOD'];
$controller = null;
$action = null;

// Main routes
if (count($parts) === 0 || (reset($parts) === 'index.php')) {
    // Home page
    $controller = 'Controllers\\HomeController';
    $action = 'index';
} else {
    $first = array_shift($parts);

    if ($first === 'category') {
        $controller = 'Controllers\\HomeController';
        $action = 'category';
    } elseif ($first === 'product' || $first === 'products') {
        $controller = 'Controllers\\HomeController';
        $action = 'product';
    } elseif ($first === 'search') {
        $controller = 'Controllers\\HomeController';
        $action = 'search';
    } elseif ($first === 'auth') {
        $second = array_shift($parts) ?? 'login';
        $key = $second === 'login' && $method === 'POST' ? 'login-post' : $second;
        if (isset($routes['auth'][$key])) {
            [$controller, $action] = array_slice($routes['auth'][$key], 0, 2);
            $controller = "Controllers\\{$controller}";
        }
    } elseif ($first === 'account') {
        $second = array_shift($parts) ?? 'dashboard';
        if (isset($routes['account'][$second])) {
            [$controller, $action] = array_slice($routes['account'][$second], 0, 2);
            $controller = "Controllers\\{$controller}";
        }
    } elseif ($first === 'api') {
        $second = array_shift($parts) ?? '';
        if ($second === 'cart') {
            $third = array_shift($parts) ?? 'get';
            $key = $third === 'add' && $method === 'POST' ? 'add' : ($third === 'remove' ? 'remove' : ($third === 'update' ? 'update' : ($third === 'clear' ? 'clear' : 'get')));
            if (isset($routes['api']['cart'][$key])) {
                [$controller, $action] = array_slice($routes['api']['cart'][$key], 0, 2);
                $controller = "Controllers\\{$controller}";
            }
        } elseif ($second === 'favorite') {
            $third = array_shift($parts) ?? 'toggle';
            if (isset($routes['api']['favorite'][$third])) {
                [$controller, $action] = array_slice($routes['api']['favorite'][$third], 0, 2);
                $controller = "Controllers\\{$controller}";
            }
        }
    } elseif ($first === 'admin') {
        $second = array_shift($parts) ?? 'login';

        if ($second === 'login') {
            if ($method === 'POST') {
                [$controller, $action] = ['Admin\\AuthController', 'handleLogin'];
            } else {
                [$controller, $action] = ['Admin\\AuthController', 'login'];
            }
        } elseif ($second === 'logout') {
            [$controller, $action] = ['Admin\\AuthController', 'logout'];
        } elseif ($second === 'dashboard') {
            [$controller, $action] = ['Admin\\DashboardController', 'index'];
        } elseif ($second === 'products') {
            $third = array_shift($parts) ?? '';
            if ($third === 'create') {
                [$controller, $action] = ['Admin\\ProductsController', 'create'];
            } elseif ($third && is_numeric($third)) {
                $fourth = array_shift($parts) ?? '';
                if ($fourth === 'edit') {
                    $_GET['id'] = $third;
                    [$controller, $action] = ['Admin\\ProductsController', 'edit'];
                }
            } else {
                if ($method === 'POST') {
                    $third = array_shift($parts) ?? '';
                    if ($third === 'store') {
                        [$controller, $action] = ['Admin\\ProductsController', 'store'];
                    } elseif ($third === 'update') {
                        [$controller, $action] = ['Admin\\ProductsController', 'update'];
                    } elseif ($third === 'delete') {
                        [$controller, $action] = ['Admin\\ProductsController', 'delete'];
                    }
                } else {
                    [$controller, $action] = ['Admin\\ProductsController', 'index'];
                }
            }
        }

        if ($controller) {
            $controller = "Controllers\\{$controller}";
        }
    }
}

if ($controller && $action) {
    try {
        $obj = new $controller();
        $obj->$action();
    } catch (Exception $e) {
        http_response_code(500);
        echo "Error: " . $e->getMessage();
    }
} else {
    // Default: show home
    $obj = new Controllers\HomeController();
    $obj->index();
}
