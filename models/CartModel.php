<?php
class CartModel {
    private PDO $db;

    public function __construct() {
        $this->db = Database::getInstance();
    }

    public function getItems(int $userId): array {
        $stmt = $this->db->prepare(
            'SELECT product_id, quantity FROM cart_items WHERE user_id = ? ORDER BY added_at DESC'
        );
        $stmt->execute([$userId]);
        return $stmt->fetchAll();
    }

    public function addItem(int $userId, string $productId, int $qty = 1): void {
        $stmt = $this->db->prepare(
            'INSERT INTO cart_items (user_id, product_id, quantity)
             VALUES (?, ?, ?)
             ON DUPLICATE KEY UPDATE quantity = quantity + VALUES(quantity)'
        );
        $stmt->execute([$userId, $productId, $qty]);
    }

    public function updateItem(int $userId, string $productId, int $qty): void {
        if ($qty <= 0) { $this->removeItem($userId, $productId); return; }
        $stmt = $this->db->prepare(
            'UPDATE cart_items SET quantity = ? WHERE user_id = ? AND product_id = ?'
        );
        $stmt->execute([$qty, $userId, $productId]);
    }

    public function removeItem(int $userId, string $productId): void {
        $stmt = $this->db->prepare(
            'DELETE FROM cart_items WHERE user_id = ? AND product_id = ?'
        );
        $stmt->execute([$userId, $productId]);
    }

    public function clearCart(int $userId): void {
        $stmt = $this->db->prepare('DELETE FROM cart_items WHERE user_id = ?');
        $stmt->execute([$userId]);
    }

    public function countItems(int $userId): int {
        $stmt = $this->db->prepare(
            'SELECT COALESCE(SUM(quantity), 0) FROM cart_items WHERE user_id = ?'
        );
        $stmt->execute([$userId]);
        return (int)$stmt->fetchColumn();
    }

    public static function sessionAdd(string $productId, int $qty = 1): void {
        if (!isset($_SESSION['cart'])) $_SESSION['cart'] = [];
        $_SESSION['cart'][$productId] = ($_SESSION['cart'][$productId] ?? 0) + $qty;
    }

    public static function sessionUpdate(string $productId, int $qty): void {
        if ($qty <= 0) unset($_SESSION['cart'][$productId]);
        else           $_SESSION['cart'][$productId] = $qty;
    }

    public static function sessionRemove(string $productId): void {
        unset($_SESSION['cart'][$productId]);
    }

    public static function sessionCount(): int {
        if (!isset($_SESSION['cart'])) return 0;
        return array_sum($_SESSION['cart']);
    }

    public static function sessionItems(): array {
        if (!isset($_SESSION['cart'])) return [];
        return array_map(
            fn($pid, $qty) => ['product_id' => $pid, 'quantity' => $qty],
            array_keys($_SESSION['cart']),
            array_values($_SESSION['cart'])
        );
    }

    public function mergeSessionCart(int $userId): void {
        foreach (self::sessionItems() as $item) {
            $this->addItem($userId, $item['product_id'], $item['quantity']);
        }
        $_SESSION['cart'] = [];
    }
}