<?php
class CatalogModel {
    private PDO $db;

    public function __construct() {
        $this->db = Database::getInstance();
    }

    public function getCategories(): array {
        return $this->db->query('SELECT * FROM categories ORDER BY name')->fetchAll();
    }

    public function getAllProducts(): array {
        return $this->fetchProducts('SELECT p.*, c.name AS category_name
                                     FROM products p
                                     JOIN categories c ON c.id = p.category_id
                                     ORDER BY p.id');
    }

    public function getProductById(int $id): ?array {
        $rows = $this->fetchProducts(
            'SELECT p.*, c.name AS category_name
             FROM products p
             JOIN categories c ON c.id = p.category_id
             WHERE p.id = ?',
            [$id]
        );
        return $rows[0] ?? null;
    }

    public function getProductsByCategory(string $categoryId): array {
        return $this->fetchProducts(
            'SELECT p.*, c.name AS category_name
             FROM products p
             JOIN categories c ON c.id = p.category_id
             WHERE p.category_id = ?
             ORDER BY p.price DESC',
            [$categoryId]
        );
    }

    public function searchProducts(string $query): array {
        $like = '%' . $query . '%';
        return $this->fetchProducts(
            'SELECT p.*, c.name AS category_name
             FROM products p
             JOIN categories c ON c.id = p.category_id
             WHERE p.name LIKE ? OR p.description LIKE ?
             ORDER BY p.price DESC',
            [$like, $like]
        );
    }

    public function getProductsByIds(array $ids): array {
        if (empty($ids)) return [];
        $ids  = array_map('intval', $ids);
        $ph   = implode(',', array_fill(0, count($ids), '?'));
        return $this->fetchProducts(
            "SELECT p.*, c.name AS category_name
             FROM products p
             JOIN categories c ON c.id = p.category_id
             WHERE p.id IN ($ph)",
            $ids
        );
    }

    public function getFeatured(int $limit = 8): array {
        return $this->fetchProducts(
            'SELECT p.*, c.name AS category_name
             FROM products p
             JOIN categories c ON c.id = p.category_id
             ORDER BY p.price DESC
             LIMIT ?',
            [$limit]
        );
    }

    public function getSorted(string $sort, string $category = '', string $search = ''): array {
        $orderBy = match($sort) {
            'price_asc'  => 'p.price ASC',
            'price_desc' => 'p.price DESC',
        };
        $where  = [];
        $params = [];
        if ($category) { $where[] = 'p.category_id = ?'; $params[] = $category; }
        if ($search)   { $where[] = '(p.name LIKE ? OR p.description LIKE ?)'; $like = "%$search%"; $params[] = $like; $params[] = $like; }
        $whereSQL = $where ? 'WHERE ' . implode(' AND ', $where) : '';
        return $this->fetchProducts(
            "SELECT p.*, c.name AS category_name
             FROM products p
             JOIN categories c ON c.id = p.category_id
             $whereSQL
             ORDER BY $orderBy",
            $params
        );
    }

    public function addProduct(array $d): int {
        $stmt = $this->db->prepare(
            'INSERT INTO products
               (name, category_id, price, image, description, features, in_stock)
             VALUES (?, ?, ?, ?, ?, ?, ?)'
        );
        $stmt->execute([
            $d['name'], $d['category_id'], $d['price'],
            $d['image'], $d['description'],
            json_encode($d['features'], JSON_UNESCAPED_UNICODE),
            $d['in_stock'] ? 1 : 0,
        ]);
        return (int)$this->db->lastInsertId();
    }

    public function updateProduct(int $id, array $d): bool {
        $stmt = $this->db->prepare(
            'UPDATE products SET
               name=?, category_id=?, price=?, image=?,
               description=?, features=?, in_stock=?
             WHERE id=?'
        );
        return $stmt->execute([
            $d['name'], $d['category_id'], $d['price'],
            $d['image'], $d['description'],
            json_encode($d['features'], JSON_UNESCAPED_UNICODE),
            $d['in_stock'] ? 1 : 0,
            $id,
        ]);
    }

    public function deleteProduct(int $id): bool {
        $stmt = $this->db->prepare('DELETE FROM products WHERE id = ?');
        $stmt->execute([$id]);
        return $stmt->rowCount() > 0;
    }

    private function fetchProducts(string $sql, array $params = []): array {
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        $rows = $stmt->fetchAll();
        foreach ($rows as &$row) {
            $row['features']  = json_decode($row['features'] ?? '[]', true) ?: [];
            $row['in_stock']  = (bool)$row['in_stock'];
            $row['price']     = (float)$row['price'];
            $row['category']  = $row['category_id'];
        }
        return $rows;
    }
}
