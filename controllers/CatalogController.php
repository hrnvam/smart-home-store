<?php
class CatalogController {
    private CatalogModel $catalog;

    public function __construct() {
        $this->catalog = new CatalogModel();
    }

    public function index(): void {
        $category   = $_GET['category'] ?? '';
        $search     = $_GET['search'] ?? '';
        $sort       = $_GET['sort'] ?? 'price_asc';
        $categories = $this->catalog->getCategories();

        if ($search) {
            $products = $this->catalog->searchProducts($search);
        } elseif ($category) {
            $products = $this->catalog->getProductsByCategory($category);
        } else {
            $products = $this->catalog->getAllProducts();
        }

        usort($products, match($sort) {
            'price_asc'  => fn($a, $b) => $a['price'] <=> $b['price'],
            'price_desc' => fn($a, $b) => $b['price'] <=> $a['price'],
        });

        require __DIR__ . '/../views/pages/catalog.php';
    }

    public function show(): void {
        $id = $_GET['id'] ?? '';
        $product = $this->catalog->getProductById($id);
        if (!$product) {
            http_response_code(404);
            echo '<h1>Product not found</h1>';
            return;
        }
        $related = $this->catalog->getProductsByCategory($product['category']);
        $related = array_filter($related, fn($p) => $p['id'] !== $product['id']);
        $related = array_slice(array_values($related), 0, 4);
        require __DIR__ . '/../views/pages/product.php';
    }
}