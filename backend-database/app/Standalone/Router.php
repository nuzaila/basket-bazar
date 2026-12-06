<?php

declare(strict_types=1);

namespace App\Standalone;

use App\Libraries\TokenAuth;
use PDO;
use Throwable;

/**
 * Pure PHP 8.2 PDO REST Router implementing all Basket Bazaar API routes
 * for instant execution under XAMPP PHP without requiring Composer first.
 */
class Router
{
    private const ALLOWED_CITIES = ['Akkaraipattu', 'Addalaichenai', 'Palamunai'];
    private const DELIVERY_FEE = 100.00;

    private PDO $pdo;

    public function __construct()
    {
        $host = getenv('DB_HOST') ?: '127.0.0.1';
        $port = getenv('DB_PORT') ?: '3306';
        $db   = getenv('DB_NAME') ?: 'basket_bazar';
        $user = getenv('DB_USER') ?: 'root';
        $pass = getenv('DB_PASS') ?: '';

        $dsn = "mysql:host={$host};port={$port};dbname={$db};charset=utf8mb4";
        $this->pdo = new PDO($dsn, $user, $pass, [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]);
    }

    public function dispatch(): void
    {
        $method = strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET');
        $uriPath = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
        // Strip optional /backend prefix if forwarded unrewritten
        $uriPath = preg_replace('#^/backend#', '', $uriPath);

        try {
            if ($uriPath === '/api/health' && $method === 'GET') {
                $this->json(['status' => 'ok', 'service' => 'Basket Bazaar REST API']);
            }

            // Auth routes
            if ($uriPath === '/api/auth/register' && $method === 'POST') {
                $this->register();
            }
            if ($uriPath === '/api/auth/login' && $method === 'POST') {
                $this->customerLogin();
            }
            if ($uriPath === '/api/auth/logout' && $method === 'POST') {
                $this->json(['message' => 'Logged out successfully.']);
            }
            if ($uriPath === '/api/auth/forgot-password' && $method === 'POST') {
                $this->forgotPassword();
            }
            if ($uriPath === '/api/auth/me' && $method === 'GET') {
                $this->me();
            }
            if ($uriPath === '/api/admin/login' && $method === 'POST') {
                $this->adminLogin();
            }
            if ($uriPath === '/api/admin/dashboard' && $method === 'GET') {
                $this->dashboard();
            }

            // Categories
            if ($uriPath === '/api/categories' && $method === 'GET') {
                $this->listCategories();
            }
            if ($uriPath === '/api/categories' && $method === 'POST') {
                $this->createCategory();
            }
            if (preg_match('#^/api/categories/(\d+)$#', $uriPath, $m)) {
                $id = (int) $m[1];
                if ($method === 'PUT') {
                    $this->updateCategory($id);
                }
                if ($method === 'DELETE') {
                    $this->deleteCategory($id);
                }
            }

            // Products
            if ($uriPath === '/api/products' && $method === 'GET') {
                $this->listProducts();
            }
            if ($uriPath === '/api/products' && $method === 'POST') {
                $this->createProduct();
            }
            if (preg_match('#^/api/products/(\d+)$#', $uriPath, $m)) {
                $id = (int) $m[1];
                if ($method === 'GET') {
                    $this->showProduct($id);
                }
                if ($method === 'PUT') {
                    $this->updateProduct($id);
                }
                if ($method === 'DELETE') {
                    $this->deleteProduct($id);
                }
            }

            // Promotions
            if ($uriPath === '/api/promotions' && $method === 'GET') {
                $this->listPromotions();
            }
            if ($uriPath === '/api/promotions' && $method === 'POST') {
                $this->createPromotion();
            }
            if (preg_match('#^/api/promotions/(\d+)$#', $uriPath, $m)) {
                $id = (int) $m[1];
                if ($method === 'PUT') {
                    $this->updatePromotion($id);
                }
                if ($method === 'DELETE') {
                    $this->deletePromotion($id);
                }
            }

            // Cart
            if ($uriPath === '/api/cart' && $method === 'GET') {
                $this->getCart();
            }
            if ($uriPath === '/api/cart/items' && $method === 'POST') {
                $this->addCartItem();
            }
            if (preg_match('#^/api/cart/items/(\d+)$#', $uriPath, $m)) {
                $id = (int) $m[1];
                if ($method === 'PUT') {
                    $this->updateCartItem($id);
                }
                if ($method === 'DELETE') {
                    $this->deleteCartItem($id);
                }
            }

            // Orders
            if ($uriPath === '/api/orders' && $method === 'GET') {
                $this->listOrders();
            }
            if ($uriPath === '/api/orders' && $method === 'POST') {
                $this->createOrder();
            }
            if (preg_match('#^/api/orders/(\d+)/status$#', $uriPath, $m) && $method === 'PUT') {
                $this->updateOrderStatus((int) $m[1]);
            }

            // Inquiries
            if ($uriPath === '/api/inquiries' && $method === 'GET') {
                $this->listInquiries();
            }
            if ($uriPath === '/api/inquiries' && $method === 'POST') {
                $this->createInquiry();
            }
            if (preg_match('#^/api/inquiries/(\d+)/respond$#', $uriPath, $m) && $method === 'PUT') {
                $this->respondInquiry((int) $m[1]);
            }

            $this->error('Endpoint not found.', 404);
        } catch (Throwable $e) {
            $this->error('Server error: ' . $e->getMessage(), 500);
        }
    }

    private function body(): array
    {
        $raw = file_get_contents('php://input');
        $decoded = $raw ? json_decode($raw, true) : null;
        return is_array($decoded) ? $decoded : $_POST;
    }

    private function json(array $data, int $status = 200): never
    {
        http_response_code($status);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($data);
        exit;
    }

    private function error(string $message, int $status = 400): never
    {
        $this->json(['error' => $message], $status);
    }

    private function authUser(): ?array
    {
        $header = $_SERVER['HTTP_AUTHORIZATION'] ?? $_SERVER['REDIRECT_HTTP_AUTHORIZATION'] ?? '';
        return TokenAuth::verify($header);
    }

    private function requireCustomer(): array
    {
        $user = $this->authUser();
        if (!$user || ($user['role'] ?? '') !== 'customer') {
            $this->error('Please log in as a customer to continue.', 401);
        }
        return $user;
    }

    private function requireAdmin(): array
    {
        $user = $this->authUser();
        if (!$user || ($user['role'] ?? '') !== 'admin') {
            $this->error('Admin authentication required.', 403);
        }
        return $user;
    }

    private function register(): never
    {
        $in = $this->body();
        $name = trim((string) ($in['name'] ?? ''));
        $phone = trim((string) ($in['phone'] ?? ''));
        $email = strtolower(trim((string) ($in['email'] ?? '')));
        $password = (string) ($in['password'] ?? '');
        $address = trim((string) ($in['address'] ?? ''));
        $city = trim((string) ($in['city'] ?? 'Akkaraipattu'));

        if ($name === '' || $phone === '' || $email === '' || strlen($password) < 6) {
            $this->error('Name, phone, email, and password (min 6 chars) are required.', 422);
        }
        if (!in_array($city, self::ALLOWED_CITIES, true)) {
            $this->error('Delivery is limited to Akkaraipattu, Addalaichenai, and Palamunai.', 422);
        }

        $check = $this->pdo->prepare('SELECT id FROM `customer` WHERE email = ? OR phone = ? LIMIT 1');
        $check->execute([$email, $phone]);
        if ($check->fetch()) {
            $this->error('An account with this email or phone number already exists.', 409);
        }

        $stmt = $this->pdo->prepare('INSERT INTO `customer` (name, phone, email, password_hash, address, city) VALUES (?, ?, ?, ?, ?, ?)');
        $stmt->execute([$name, $phone, $email, password_hash($password, PASSWORD_BCRYPT), $address, $city]);
        $id = (int) $this->pdo->lastInsertId();

        $userStmt = $this->pdo->prepare('SELECT id, name, phone, email, address, city, created_at FROM `customer` WHERE id = ?');
        $userStmt->execute([$id]);
        $user = $userStmt->fetch();
        $token = TokenAuth::issue(['id' => $id, 'role' => 'customer', 'name' => $name]);

        $this->json(['token' => $token, 'user' => $user, 'role' => 'customer'], 201);
    }

    private function customerLogin(): never
    {
        $in = $this->body();
        $identifier = trim((string) ($in['identifier'] ?? $in['email'] ?? ''));
        $password = (string) ($in['password'] ?? '');

        $stmt = $this->pdo->prepare('SELECT * FROM `customer` WHERE email = ? OR phone = ? LIMIT 1');
        $stmt->execute([strtolower($identifier), $identifier]);
        $user = $stmt->fetch();

        if (!$user || !password_verify($password, $user['password_hash'])) {
            $this->error('Invalid email/phone number or password.', 401);
        }
        unset($user['password_hash']);
        $token = TokenAuth::issue(['id' => (int) $user['id'], 'role' => 'customer', 'name' => $user['name']]);
        $this->json(['token' => $token, 'user' => $user, 'role' => 'customer']);
    }

    private function adminLogin(): never
    {
        $in = $this->body();
        $username = trim((string) ($in['username'] ?? ''));
        $password = (string) ($in['password'] ?? '');

        $stmt = $this->pdo->prepare('SELECT * FROM `admin` WHERE username = ? OR email = ? LIMIT 1');
        $stmt->execute([$username, strtolower($username)]);
        $admin = $stmt->fetch();

        if (!$admin || !password_verify($password, $admin['password_hash'])) {
            $this->error('Invalid admin credentials.', 401);
        }
        unset($admin['password_hash']);
        $token = TokenAuth::issue(['id' => (int) $admin['id'], 'role' => 'admin', 'name' => $admin['name']]);
        $this->json(['token' => $token, 'admin' => $admin, 'role' => 'admin']);
    }

    private function forgotPassword(): never
    {
        $in = $this->body();
        $identifier = trim((string) ($in['identifier'] ?? ''));
        $newPassword = (string) ($in['new_password'] ?? '');
        if ($identifier === '' || strlen($newPassword) < 6) {
            $this->error('Valid identifier and new password (min 6 chars) are required.', 422);
        }
        $stmt = $this->pdo->prepare('SELECT id FROM `customer` WHERE email = ? OR phone = ? LIMIT 1');
        $stmt->execute([strtolower($identifier), $identifier]);
        $user = $stmt->fetch();
        if (!$user) {
            $this->error('No account matched that email or phone number.', 404);
        }
        $upd = $this->pdo->prepare('UPDATE `customer` SET password_hash = ? WHERE id = ?');
        $upd->execute([password_hash($newPassword, PASSWORD_BCRYPT), $user['id']]);
        $this->json(['message' => 'Password updated successfully.']);
    }

    private function me(): never
    {
        $auth = $this->authUser();
        if (!$auth) {
            $this->error('Unauthorized.', 401);
        }
        if ($auth['role'] === 'admin') {
            $stmt = $this->pdo->prepare('SELECT id, username, name, email, role FROM `admin` WHERE id = ?');
            $stmt->execute([$auth['id']]);
            $this->json(['user' => $stmt->fetch(), 'role' => 'admin']);
        }
        $stmt = $this->pdo->prepare('SELECT id, name, phone, email, address, city, created_at FROM `customer` WHERE id = ?');
        $stmt->execute([$auth['id']]);
        $this->json(['user' => $stmt->fetch(), 'role' => 'customer']);
    }

    private function dashboard(): never
    {
        $this->requireAdmin();
        $products = (int) $this->pdo->query('SELECT COUNT(*) FROM `product`')->fetchColumn();
        $offers = (int) $this->pdo->query('SELECT COUNT(*) FROM `promotion` WHERE is_active = 1')->fetchColumn();
        $orders = (int) $this->pdo->query('SELECT COUNT(*) FROM `order`')->fetchColumn();
        $customers = (int) $this->pdo->query('SELECT COUNT(*) FROM `customer`')->fetchColumn();
        $recent = $this->pdo->query('SELECT * FROM `order` ORDER BY id DESC LIMIT 10')->fetchAll();

        $this->json([
            'stats' => [
                'products'  => $products,
                'offers'    => $offers,
                'orders'    => $orders,
                'customers' => $customers,
            ],
            'recent_orders' => $recent,
        ]);
    }

    private function listCategories(): never
    {
        $rows = $this->pdo->query('SELECT c.*, (SELECT COUNT(*) FROM `product` p WHERE p.category_id = c.id) AS item_count FROM `category` c ORDER BY c.id ASC')->fetchAll();
        foreach ($rows as &$r) {
            $r['id'] = (int) $r['id'];
            $r['item_count'] = (int) $r['item_count'];
        }
        $this->json(['categories' => $rows]);
    }

    private function createCategory(): never
    {
        $this->requireAdmin();
        $in = $this->body();
        $name = trim((string) ($in['name'] ?? ''));
        if ($name === '') {
            $this->error('Category name is required.', 422);
        }
        $slug = strtolower(trim((string) preg_replace('/[^a-zA-Z0-9]+/', '-', $name), '-'));
        $stmt = $this->pdo->prepare('INSERT INTO `category` (name, slug, image_url, description) VALUES (?, ?, ?, ?)');
        $stmt->execute([$name, $slug, $in['image_url'] ?? '/images/categories/groceries.svg', $in['description'] ?? '']);
        $id = (int) $this->pdo->lastInsertId();
        $cat = $this->pdo->query("SELECT * FROM `category` WHERE id = {$id}")->fetch();
        $this->json(['category' => $cat], 201);
    }

    private function updateCategory(int $id): never
    {
        $this->requireAdmin();
        $in = $this->body();
        $stmt = $this->pdo->prepare('UPDATE `category` SET name = ?, image_url = ?, description = ? WHERE id = ?');
        $stmt->execute([trim((string) ($in['name'] ?? '')), $in['image_url'] ?? '/images/categories/groceries.svg', $in['description'] ?? '', $id]);
        $cat = $this->pdo->query("SELECT * FROM `category` WHERE id = {$id}")->fetch();
        $this->json(['category' => $cat]);
    }

    private function deleteCategory(int $id): never
    {
        $this->requireAdmin();
        $countStmt = $this->pdo->prepare('SELECT COUNT(*) FROM `product` WHERE category_id = ?');
        $countStmt->execute([$id]);
        $count = (int) $countStmt->fetchColumn();
        if ($count > 0) {
            $this->error("Cannot delete category: {$count} product(s) are still assigned to it.", 409);
        }
        $del = $this->pdo->prepare('DELETE FROM `category` WHERE id = ?');
        $del->execute([$id]);
        $this->json(['message' => 'Category deleted successfully.']);
    }

    private function enrichProducts(array $products): array
    {
        $promos = $this->pdo->query('SELECT * FROM `promotion` WHERE is_active = 1')->fetchAll();
        $today = date('Y-m-d');
        $promoMap = [];
        foreach ($promos as $pr) {
            if (!empty($pr['product_id']) && $pr['valid_from'] <= $today && (empty($pr['valid_to']) || $pr['valid_to'] >= $today)) {
                $pid = (int) $pr['product_id'];
                if (!isset($promoMap[$pid]) || (float) $pr['discount_percent'] > (float) $promoMap[$pid]['discount_percent']) {
                    $promoMap[$pid] = $pr;
                }
            }
        }
        foreach ($products as &$p) {
            $pid = (int) $p['id'];
            $p['id'] = $pid;
            $p['category_id'] = (int) $p['category_id'];
            $p['price'] = (float) $p['price'];
            $p['stock'] = (int) $p['stock'];
            $p['in_stock'] = ((int) $p['is_available'] === 1) && $p['stock'] > 0;
            if (isset($promoMap[$pid])) {
                $disc = (float) $promoMap[$pid]['discount_percent'];
                $p['discount_percent'] = $disc;
                $p['offer_name'] = $promoMap[$pid]['offer_name'];
                $p['discounted_price'] = round($p['price'] * (1 - $disc / 100), 2);
            } else {
                $p['discount_percent'] = 0;
                $p['offer_name'] = null;
                $p['discounted_price'] = $p['price'];
            }
        }
        return $products;
    }

    private function listProducts(): never
    {
        $sql = 'SELECT p.*, c.name AS category_name FROM `product` p JOIN `category` c ON c.id = p.category_id WHERE 1=1';
        $params = [];
        if (!empty($_GET['category_id'])) {
            $sql .= ' AND p.category_id = ?';
            $params[] = (int) $_GET['category_id'];
        }
        if (!empty($_GET['search'])) {
            $term = '%' . trim((string) $_GET['search']) . '%';
            $sql .= ' AND (p.name LIKE ? OR p.subtitle LIKE ? OR p.description LIKE ?)';
            $params[] = $term;
            $params[] = $term;
            $params[] = $term;
        }
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);
        $products = $this->enrichProducts($stmt->fetchAll());

        if (($_GET['offers_only'] ?? '') === '1') {
            $products = array_values(array_filter($products, static fn($p) => $p['discount_percent'] > 0));
        }
        $sort = $_GET['sort'] ?? '';
        if ($sort === 'price_asc') {
            usort($products, static fn($a, $b) => $a['discounted_price'] <=> $b['discounted_price']);
        } elseif ($sort === 'price_desc') {
            usort($products, static fn($a, $b) => $b['discounted_price'] <=> $a['discounted_price']);
        } elseif ($sort === 'name_asc') {
            usort($products, static fn($a, $b) => strcasecmp($a['name'], $b['name']));
        }
        $this->json(['products' => $products]);
    }

    private function showProduct(int $id): never
    {
        $stmt = $this->pdo->prepare('SELECT p.*, c.name AS category_name FROM `product` p JOIN `category` c ON c.id = p.category_id WHERE p.id = ?');
        $stmt->execute([$id]);
        $row = $stmt->fetch();
        if (!$row) {
            $this->error('Product not found.', 404);
        }
        $enriched = $this->enrichProducts([$row]);
        $this->json(['product' => $enriched[0]]);
    }

    private function createProduct(): never
    {
        $this->requireAdmin();
        $in = $this->body();
        $name = trim((string) ($in['name'] ?? ''));
        $price = $in['price'] ?? null;
        $stock = $in['stock'] ?? 0;
        if ($name === '' || !is_numeric($price) || (float) $price < 0 || !is_numeric($stock) || (int) $stock < 0) {
            $this->error('Valid product name, non-negative price, and non-negative stock are required.', 422);
        }
        $stmt = $this->pdo->prepare('INSERT INTO `product` (category_id, name, subtitle, description, price, stock, image_url, is_available) VALUES (?, ?, ?, ?, ?, ?, ?, ?)');
        $stmt->execute([
            (int) ($in['category_id'] ?? 1),
            $name,
            trim((string) ($in['subtitle'] ?? '')),
            trim((string) ($in['description'] ?? '')),
            (float) $price,
            (int) $stock,
            $in['image_url'] ?? '/images/products/apple.svg',
            ((int) $stock > 0) ? 1 : 0,
        ]);
        $this->showProduct((int) $this->pdo->lastInsertId());
    }

    private function updateProduct(int $id): never
    {
        $this->requireAdmin();
        $stmt = $this->pdo->prepare('SELECT * FROM `product` WHERE id = ?');
        $stmt->execute([$id]);
        $existing = $stmt->fetch();
        if (!$existing) {
            $this->error('Product not found.', 404);
        }
        $in = $this->body();
        $price = $in['price'] ?? $existing['price'];
        $stock = $in['stock'] ?? $existing['stock'];
        if (!is_numeric($price) || (float) $price < 0 || !is_numeric($stock) || (int) $stock < 0) {
            $this->error('Price and stock must be valid non-negative numbers.', 422);
        }
        $upd = $this->pdo->prepare('UPDATE `product` SET category_id = ?, name = ?, subtitle = ?, description = ?, price = ?, stock = ?, image_url = ?, is_available = ? WHERE id = ?');
        $upd->execute([
            (int) ($in['category_id'] ?? $existing['category_id']),
            trim((string) ($in['name'] ?? $existing['name'])),
            trim((string) ($in['subtitle'] ?? $existing['subtitle'])),
            trim((string) ($in['description'] ?? $existing['description'])),
            (float) $price,
            (int) $stock,
            $in['image_url'] ?? $existing['image_url'],
            ((int) $stock > 0) ? 1 : 0,
            $id,
        ]);
        $this->showProduct($id);
    }

    private function deleteProduct(int $id): never
    {
        $this->requireAdmin();
        $del = $this->pdo->prepare('DELETE FROM `product` WHERE id = ?');
        $del->execute([$id]);
        $this->json(['message' => 'Product removed successfully.']);
    }

    private function listPromotions(): never
    {
        $includeAll = (($_GET['all'] ?? '') === '1');
        $sql = $includeAll
            ? 'SELECT pr.*, p.name AS product_name FROM `promotion` pr LEFT JOIN `product` p ON p.id = pr.product_id ORDER BY pr.id ASC'
            : 'SELECT pr.*, p.name AS product_name FROM `promotion` pr LEFT JOIN `product` p ON p.id = pr.product_id WHERE pr.is_active = 1 ORDER BY pr.id ASC';
        $rows = $this->pdo->query($sql)->fetchAll();
        $this->json(['promotions' => $rows]);
    }

    private function createPromotion(): never
    {
        $this->requireAdmin();
        $in = $this->body();
        $name = trim((string) ($in['offer_name'] ?? ''));
        $disc = $in['discount_percent'] ?? null;
        if ($name === '' || !is_numeric($disc) || (float) $disc <= 0 || (float) $disc > 95) {
            $this->error('Offer name and discount (1-95%) are required.', 422);
        }
        $stmt = $this->pdo->prepare('INSERT INTO `promotion` (offer_name, product_id, discount_percent, valid_from, valid_to, is_active) VALUES (?, ?, ?, ?, ?, ?)');
        $stmt->execute([
            $name,
            !empty($in['product_id']) ? (int) $in['product_id'] : null,
            (float) $disc,
            $in['valid_from'] ?? date('Y-m-d'),
            !empty($in['valid_to']) ? $in['valid_to'] : null,
            isset($in['is_active']) ? ((int) $in['is_active'] ? 1 : 0) : 1,
        ]);
        $id = (int) $this->pdo->lastInsertId();
        $row = $this->pdo->query("SELECT * FROM `promotion` WHERE id = {$id}")->fetch();
        $this->json(['promotion' => $row], 201);
    }

    private function updatePromotion(int $id): never
    {
        $this->requireAdmin();
        $in = $this->body();
        $stmt = $this->pdo->prepare('UPDATE `promotion` SET offer_name = ?, product_id = ?, discount_percent = ?, valid_from = ?, valid_to = ?, is_active = ? WHERE id = ?');
        $stmt->execute([
            trim((string) ($in['offer_name'] ?? '')),
            !empty($in['product_id']) ? (int) $in['product_id'] : null,
            (float) ($in['discount_percent'] ?? 10),
            $in['valid_from'] ?? date('Y-m-d'),
            !empty($in['valid_to']) ? $in['valid_to'] : null,
            isset($in['is_active']) ? ((int) $in['is_active'] ? 1 : 0) : 1,
            $id,
        ]);
        $row = $this->pdo->query("SELECT * FROM `promotion` WHERE id = {$id}")->fetch();
        $this->json(['promotion' => $row]);
    }

    private function deletePromotion(int $id): never
    {
        $this->requireAdmin();
        $del = $this->pdo->prepare('DELETE FROM `promotion` WHERE id = ?');
        $del->execute([$id]);
        $this->json(['message' => 'Promotion deleted successfully.']);
    }

    private function getOrCreateCartId(int $customerId): int
    {
        $stmt = $this->pdo->prepare('SELECT id FROM `cart` WHERE customer_id = ?');
        $stmt->execute([$customerId]);
        $id = $stmt->fetchColumn();
        if ($id) {
            return (int) $id;
        }
        $ins = $this->pdo->prepare('INSERT INTO `cart` (customer_id) VALUES (?)');
        $ins->execute([$customerId]);
        return (int) $this->pdo->lastInsertId();
    }

    private function activePromoDiscountMap(): array
    {
        $promos = $this->pdo->query('SELECT * FROM `promotion` WHERE is_active = 1')->fetchAll();
        $today = date('Y-m-d');
        $map = [];
        foreach ($promos as $pr) {
            if (!empty($pr['product_id']) && $pr['valid_from'] <= $today && (empty($pr['valid_to']) || $pr['valid_to'] >= $today)) {
                $pid = (int) $pr['product_id'];
                $map[$pid] = max($map[$pid] ?? 0, (float) $pr['discount_percent']);
            }
        }
        return $map;
    }

    private function buildCartResponse(int $cartId): array
    {
        $stmt = $this->pdo->prepare('SELECT ci.id, ci.product_id, ci.quantity, p.name, p.price, p.stock, p.image_url FROM `cartitem` ci JOIN `product` p ON p.id = ci.product_id WHERE ci.cart_id = ?');
        $stmt->execute([$cartId]);
        $items = $stmt->fetchAll();
        $discountMap = $this->activePromoDiscountMap();

        $subtotal = 0.0;
        $detailed = [];
        foreach ($items as $item) {
            $pid = (int) $item['product_id'];
            $disc = $discountMap[$pid] ?? 0;
            $unit = round((float) $item['price'] * (1 - $disc / 100), 2);
            $line = round($unit * (int) $item['quantity'], 2);
            $subtotal += $line;
            $detailed[] = [
                'id'         => (int) $item['id'],
                'product_id' => (int) $item['product_id'],
                'name'       => $item['name'],
                'image_url'  => $item['image_url'],
                'unit_price' => $unit,
                'quantity'   => (int) $item['quantity'],
                'stock'      => (int) $item['stock'],
                'line_total' => $line,
            ];
        }
        return [
            'items'        => $detailed,
            'subtotal'     => round($subtotal, 2),
            'delivery_fee' => count($detailed) > 0 ? self::DELIVERY_FEE : 0.00,
            'total'        => count($detailed) > 0 ? round($subtotal + self::DELIVERY_FEE, 2) : 0.00,
        ];
    }

    private function getCart(): never
    {
        $user = $this->requireCustomer();
        $cartId = $this->getOrCreateCartId((int) $user['id']);
        $this->json($this->buildCartResponse($cartId));
    }

    private function addCartItem(): never
    {
        $user = $this->requireCustomer();
        $in = $this->body();
        $pid = (int) ($in['product_id'] ?? 0);
        $qty = (int) ($in['quantity'] ?? 1);
        $cartId = $this->getOrCreateCartId((int) $user['id']);

        $pStmt = $this->pdo->prepare('SELECT * FROM `product` WHERE id = ?');
        $pStmt->execute([$pid]);
        $product = $pStmt->fetch();
        if (!$product || (int) $product['stock'] <= 0) {
            $this->error('This product is out of stock.', 409);
        }

        $exStmt = $this->pdo->prepare('SELECT * FROM `cartitem` WHERE cart_id = ? AND product_id = ?');
        $exStmt->execute([$cartId, $pid]);
        $existing = $exStmt->fetch();
        $newQty = ($existing ? (int) $existing['quantity'] : 0) + $qty;
        if ($newQty > (int) $product['stock']) {
            $this->error("Only {$product['stock']} unit(s) available.", 409);
        }
        if ($existing) {
            $this->pdo->prepare('UPDATE `cartitem` SET quantity = ? WHERE id = ?')->execute([$newQty, $existing['id']]);
        } else {
            $this->pdo->prepare('INSERT INTO `cartitem` (cart_id, product_id, quantity) VALUES (?, ?, ?)')->execute([$cartId, $pid, $qty]);
        }
        $this->json($this->buildCartResponse($cartId), 201);
    }

    private function updateCartItem(int $id): never
    {
        $user = $this->requireCustomer();
        $cartId = $this->getOrCreateCartId((int) $user['id']);
        $in = $this->body();
        $qty = (int) ($in['quantity'] ?? 1);
        if ($qty <= 0) {
            $this->pdo->prepare('DELETE FROM `cartitem` WHERE id = ? AND cart_id = ?')->execute([$id, $cartId]);
        } else {
            $this->pdo->prepare('UPDATE `cartitem` SET quantity = ? WHERE id = ? AND cart_id = ?')->execute([$qty, $id, $cartId]);
        }
        $this->json($this->buildCartResponse($cartId));
    }

    private function deleteCartItem(int $id): never
    {
        $user = $this->requireCustomer();
        $cartId = $this->getOrCreateCartId((int) $user['id']);
        $this->pdo->prepare('DELETE FROM `cartitem` WHERE id = ? AND cart_id = ?')->execute([$id, $cartId]);
        $this->json($this->buildCartResponse($cartId));
    }

    private function listOrders(): never
    {
        $auth = $this->authUser();
        if (!$auth) {
            $this->error('Authentication required.', 401);
        }
        if ($auth['role'] === 'admin') {
            $orders = $this->pdo->query('SELECT * FROM `order` ORDER BY id DESC')->fetchAll();
        } else {
            $stmt = $this->pdo->prepare('SELECT * FROM `order` WHERE customer_id = ? ORDER BY id DESC');
            $stmt->execute([(int) $auth['id']]);
            $orders = $stmt->fetchAll();
        }
        $itemStmt = $this->pdo->prepare('SELECT * FROM `orderitem` WHERE order_id = ?');
        foreach ($orders as &$o) {
            $itemStmt->execute([$o['id']]);
            $o['items'] = $itemStmt->fetchAll();
        }
        $this->json(['orders' => $orders]);
    }

    private function createOrder(): never
    {
        $user = $this->requireCustomer();
        $in = $this->body();
        $fullName = trim((string) ($in['full_name'] ?? ''));
        $phone = trim((string) ($in['phone'] ?? ''));
        $address = trim((string) ($in['address'] ?? ''));
        $city = trim((string) ($in['city'] ?? ''));
        $items = $in['items'] ?? [];

        if ($fullName === '' || $phone === '' || $address === '' || $city === '') {
            $this->error('Full name, phone number, address, and city are required.', 422);
        }
        if (!in_array($city, self::ALLOWED_CITIES, true)) {
            $this->error('Delivery is limited to Akkaraipattu, Addalaichenai, and Palamunai.', 422);
        }
        if (!is_array($items) || count($items) === 0) {
            $this->error('Your cart is empty.', 422);
        }

        $this->pdo->beginTransaction();
        try {
            $discountMap = $this->activePromoDiscountMap();
            $prepared = [];
            $subtotal = 0.0;
            $pStmt = $this->pdo->prepare('SELECT * FROM `product` WHERE id = ? FOR UPDATE');
            foreach ($items as $entry) {
                $pid = (int) ($entry['product_id'] ?? 0);
                $qty = (int) ($entry['quantity'] ?? 0);
                $pStmt->execute([$pid]);
                $product = $pStmt->fetch();
                if (!$product || $qty <= 0 || (int) $product['stock'] < $qty) {
                    throw new \RuntimeException('Insufficient stock for product #' . $pid);
                }
                $disc = $discountMap[$pid] ?? 0;
                $unit = round((float) $product['price'] * (1 - $disc / 100), 2);
                $line = round($unit * $qty, 2);
                $subtotal += $line;
                $prepared[] = ['product' => $product, 'qty' => $qty, 'unit' => $unit, 'line' => $line];
            }

            $total = round($subtotal + self::DELIVERY_FEE, 2);
            $insOrder = $this->pdo->prepare('INSERT INTO `order` (order_code, customer_id, full_name, phone, address, city, payment_method, subtotal, delivery_fee, total, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)');
            $insOrder->execute(['#TMP' . time(), (int) $user['id'], $fullName, $phone, $address, $city, 'COD', $subtotal, self::DELIVERY_FEE, $total, 'Pending']);
            $orderId = (int) $this->pdo->lastInsertId();
            $orderCode = '#' . str_pad((string) $orderId, 4, '0', STR_PAD_LEFT);
            $this->pdo->prepare('UPDATE `order` SET order_code = ? WHERE id = ?')->execute([$orderCode, $orderId]);

            $insItem = $this->pdo->prepare('INSERT INTO `orderitem` (order_id, product_id, product_name, unit_price, quantity, line_total) VALUES (?, ?, ?, ?, ?, ?)');
            $updStock = $this->pdo->prepare('UPDATE `product` SET stock = ?, is_available = ? WHERE id = ?');
            foreach ($prepared as $item) {
                $insItem->execute([$orderId, $item['product']['id'], $item['product']['name'], $item['unit'], $item['qty'], $item['line']]);
                $rem = max(0, (int) $item['product']['stock'] - $item['qty']);
                $updStock->execute([$rem, $rem > 0 ? 1 : 0, $item['product']['id']]);
            }

            $this->pdo->commit();
            $order = $this->pdo->query("SELECT * FROM `order` WHERE id = {$orderId}")->fetch();
            $this->json(['order' => $order], 201);
        } catch (Throwable $e) {
            $this->pdo->rollBack();
            $this->error($e->getMessage(), 409);
        }
    }

    private function updateOrderStatus(int $id): never
    {
        $this->requireAdmin();
        $in = $this->body();
        $status = trim((string) ($in['status'] ?? ''));
        $allowed = ['Pending', 'Out for Delivery', 'Shipped', 'Delivered', 'Cancelled'];
        if (!in_array($status, $allowed, true)) {
            $this->error('Invalid order status.', 422);
        }
        $this->pdo->prepare('UPDATE `order` SET status = ? WHERE id = ?')->execute([$status, $id]);
        $order = $this->pdo->query("SELECT * FROM `order` WHERE id = {$id}")->fetch();
        $this->json(['order' => $order]);
    }

    private function listInquiries(): never
    {
        $this->requireAdmin();
        $rows = $this->pdo->query('SELECT * FROM `inquiry` ORDER BY id DESC')->fetchAll();
        $this->json(['inquiries' => $rows]);
    }

    private function createInquiry(): never
    {
        $in = $this->body();
        $name = trim((string) ($in['name'] ?? ''));
        $address = trim((string) ($in['address'] ?? ''));
        $phone = trim((string) ($in['phone'] ?? ''));
        $message = trim((string) ($in['message'] ?? ''));
        if ($name === '' || $phone === '' || $message === '') {
            $this->error('Name, phone number, and message are required.', 422);
        }
        $stmt = $this->pdo->prepare('INSERT INTO `inquiry` (name, address, phone, message, status) VALUES (?, ?, ?, ?, ?)');
        $stmt->execute([$name, $address, $phone, $message, 'Pending']);
        $id = (int) $this->pdo->lastInsertId();
        $row = $this->pdo->query("SELECT * FROM `inquiry` WHERE id = {$id}")->fetch();
        $this->json(['message' => 'Your inquiry has been sent successfully!', 'inquiry' => $row], 201);
    }

    private function respondInquiry(int $id): never
    {
        $this->requireAdmin();
        $in = $this->body();
        $resp = trim((string) ($in['admin_response'] ?? ''));
        if ($resp === '') {
            $this->error('Response cannot be empty.', 422);
        }
        $stmt = $this->pdo->prepare('UPDATE `inquiry` SET admin_response = ?, status = ?, responded_at = NOW() WHERE id = ?');
        $stmt->execute([$resp, 'Resolved', $id]);
        $row = $this->pdo->query("SELECT * FROM `inquiry` WHERE id = {$id}")->fetch();
        $this->json(['inquiry' => $row]);
    }
}
