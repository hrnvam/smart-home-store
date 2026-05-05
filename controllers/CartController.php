<?php
class CartController {
    private CartModel  $cartModel;
    private CatalogModel $catalog;

    public function __construct() {
        $this->cartModel = new CartModel();
        $this->catalog   = new CatalogModel();
    }

    public function index(): void {
        $userId = $_SESSION['user_id'] ?? null;
        if ($userId) {
            $cartItems = $this->cartModel->getItems($userId);
        } else {
            $cartItems = CartModel::sessionItems();
        }
        $productIds = array_column($cartItems, 'product_id');
        $products   = $this->catalog->getProductsByIds($productIds);
        $productMap = array_column($products, null, 'id');

        $subtotal = 0;
        foreach ($cartItems as $item) {
            $p = $productMap[$item['product_id']] ?? null;
            if ($p) $subtotal += $p['price'] * $item['quantity'];
        }

        require __DIR__ . '/../views/pages/cart.php';
    }

    public function add(): void {
        $productId = $_POST['product_id'] ?? '';
        $qty       = max(1, (int)($_POST['quantity'] ?? 1));
        if (!$productId) { $this->jsonError('Invalid product'); return; }

        $userId = $_SESSION['user_id'] ?? null;
        if ($userId) {
            $this->cartModel->addItem($userId, $productId, $qty);
            $count = $this->cartModel->countItems($userId);
        } else {
            CartModel::sessionAdd($productId, $qty);
            $count = CartModel::sessionCount();
        }
        echo json_encode(['success' => true, 'cart_count' => $count]);
    }

    public function update(): void {
        $productId = $_POST['product_id'] ?? '';
        $qty       = (int)($_POST['quantity'] ?? 0);
        $userId    = $_SESSION['user_id'] ?? null;

        if ($userId) {
            $this->cartModel->updateItem($userId, $productId, $qty);
            $count = $this->cartModel->countItems($userId);
            $items = $this->cartModel->getItems($userId);
        } else {
            CartModel::sessionUpdate($productId, $qty);
            $count = CartModel::sessionCount();
            $items = CartModel::sessionItems();
        }

        $productIds = array_column($items, 'product_id');
        $products   = $this->catalog->getProductsByIds($productIds);
        $productMap = array_column($products, null, 'id');
        $subtotal   = 0;
        $lineTotals = [];
        foreach ($items as $item) {
            $p = $productMap[$item['product_id']] ?? null;
            if ($p) {
                $line = round($p['price'] * $item['quantity'], 2);
                $subtotal += $line;
                $lineTotals[$item['product_id']] = $line;
            }
        }
        $shipping = $subtotal >= 99 ? 0 : 9.99;
        $total    = $subtotal + $shipping;

        echo json_encode([
            'success'     => true,
            'cart_count'  => $count,
            'subtotal'    => number_format($subtotal, 2),
            'shipping'    => $shipping === 0 ? 'FREE' : '$' . number_format($shipping, 2),
            'total'       => number_format($total, 2),
            'line_totals' => $lineTotals,
        ]);
    }

    public function remove(): void {
        $productId = $_POST['product_id'] ?? '';
        $userId    = $_SESSION['user_id'] ?? null;

        if ($userId) {
            $this->cartModel->removeItem($userId, $productId);
            $count = $this->cartModel->countItems($userId);
            $items = $this->cartModel->getItems($userId);
        } else {
            CartModel::sessionRemove($productId);
            $count = CartModel::sessionCount();
            $items = CartModel::sessionItems();
        }

        $productIds = array_column($items, 'product_id');
        $products   = $this->catalog->getProductsByIds($productIds);
        $productMap = array_column($products, null, 'id');
        $subtotal   = 0;
        foreach ($items as $item) {
            $p = $productMap[$item['product_id']] ?? null;
            if ($p) $subtotal += $p['price'] * $item['quantity'];
        }
        $shipping = $subtotal >= 99 ? 0 : 9.99;
        $total    = $subtotal + $shipping;

        echo json_encode([
            'success'    => true,
            'cart_count' => $count,
            'subtotal'   => number_format($subtotal, 2),
            'shipping'   => $shipping === 0 ? 'FREE' : '$' . number_format($shipping, 2),
            'total'      => number_format($total, 2),
        ]);
    }

    public function order(): void {
        $userId = $_SESSION['user_id'] ?? null;
        if (!$userId) {
            header('Location: ' . APP_URL . '/?page=auth&action=login');
            exit;
        }
        $this->cartModel->clearCart($userId);
        require __DIR__ . '/../views/pages/order_confirm.php';
    }

    private function jsonError(string $msg): void {
        http_response_code(400);
        echo json_encode(['success' => false, 'error' => $msg]);
    }

    public function checkout_ajax(): void {
    $userId = $_SESSION['user_id'] ?? null;
    if ($userId) {
        $this->cartModel->clearCart($userId);
    } else {
        $_SESSION['cart'] = [];
    }
    
    echo json_encode(['success' => true]);
}
}