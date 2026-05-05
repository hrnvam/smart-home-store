<?php
class AdminController {
    private CatalogModel $catalog;

    public function __construct() {
        $this->requireAdmin();
        $this->catalog = new CatalogModel();
    }

    public function index(): void {
        $products   = $this->catalog->getAllProducts();
        $categories = $this->catalog->getCategories();
        $flash      = $_SESSION['admin_flash'] ?? null;
        unset($_SESSION['admin_flash']);
        require __DIR__ . '/../views/pages/admin.php';
    }

    public function create(): void {
        $categories = $this->catalog->getCategories();
        $product    = null;
        $flash      = null;
        require __DIR__ . '/../views/pages/admin_form.php';
    }

    public function store(): void {
        $uploadedPath = $this->uploadImage();
        $image = $uploadedPath ? $uploadedPath : ''; 
        
        $data = $this->buildDataArray($image);
        $errors = $this->validate($data, true);

        if ($errors) {
            $categories = $this->catalog->getCategories();
            $product    = null;
            $flash      = ['type' => 'error', 'msg' => implode(' ', $errors)];
            require __DIR__ . '/../views/pages/admin_form.php';
            return;
        }

        $this->catalog->addProduct($data);
        $_SESSION['admin_flash'] = ['type' => 'success', 'msg' => "Product \"{$data['name']}\" added successfully."];
        header('Location: '.APP_URL.'/?page=admin');
        exit;
    }

    public function edit(): void {
        $product = $this->findOrFail();
        $categories = $this->catalog->getCategories();
        $flash      = null;
        require __DIR__ . '/../views/pages/admin_form.php';
    }

    public function update(): void {
        $product = $this->findOrFail();
        
        $uploadedPath = $this->uploadImage();
        $image = $uploadedPath ? $uploadedPath : $product['image'];
        
        $data = $this->buildDataArray($image);
        $errors  = $this->validate($data, false);

        if ($errors) {
            $categories = $this->catalog->getCategories();
            $flash      = ['type' => 'error', 'msg' => implode(' ', $errors)];
            require __DIR__ . '/../views/pages/admin_form.php';
            return;
        }

        $this->catalog->updateProduct((int)$product['id'], $data);
        $_SESSION['admin_flash'] = ['type' => 'success', 'msg' => "Product \"{$data['name']}\" updated."];
        header('Location: '.APP_URL.'/?page=admin');
        exit;
    }

    public function delete(): void {
        $id = (int)($_POST['id'] ?? 0);
        if ($id && $this->catalog->deleteProduct($id)) {
            $_SESSION['admin_flash'] = ['type' => 'success', 'msg' => 'Product deleted.'];
        } else {
            $_SESSION['admin_flash'] = ['type' => 'error', 'msg' => 'Product not found.'];
        }
        header('Location: '.APP_URL.'/?page=admin');
        exit;
    }

    private function buildDataArray(string $imageValue): array {
        $features = array_values(array_filter(
            array_map('trim', explode("\n", $_POST['features'] ?? ''))
        ));
        
        return [
            'name'        => trim($_POST['name']        ?? ''),
            'category_id' => trim($_POST['category_id'] ?? ''),
            'price'       => (float)($_POST['price']    ?? 0),
            'image'       => trim($imageValue),
            'description' => trim($_POST['description'] ?? ''),
            'features'    => $features,
            'in_stock'    => isset($_POST['in_stock']),
        ];
    }

    private function uploadImage(): ?string {
        if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
            $uploadDir = __DIR__ . '/../uploads/'; 
            
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0777, true);
            }

            $ext = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
            $allowed = ['jpg', 'jpeg', 'png', 'webp', 'gif'];
            if (!in_array($ext, $allowed)) {
                return null;
            }

            $filename = uniqid('prod_') . '.' . $ext;
            $targetPath = $uploadDir . $filename;

            if (move_uploaded_file($_FILES['image']['tmp_name'], $targetPath)) {
                return APP_URL . '/uploads/' . $filename; 
            }
        }
        return null;
    }

    private function validate(array $d, bool $isCreate): array {
        $errors = [];
        if (!$d['name'])        $errors[] = 'Name is required.';
        if (!$d['category_id']) $errors[] = 'Category is required.';
        if ($d['price'] <= 0)   $errors[] = 'Price must be greater than 0.';
        if (!$d['description']) $errors[] = 'Description is required.';
        
        if ($isCreate && empty($d['image'])) {
            $errors[] = 'A valid image file is required.';
        }
        
        return $errors;
    }

    private function findOrFail(): array {
        $id      = (int)($_GET['id'] ?? 0);
        $product = $id ? $this->catalog->getProductById($id) : null;
        if (!$product) {
            http_response_code(404);
            exit('<h1 style="font-family:sans-serif;padding:40px">404 — Product not found</h1>');
        }
        return $product;
    }

    private function requireAdmin(): void {
        if (($_SESSION['user_role'] ?? '') !== 'admin') {
            http_response_code(403);
            exit('<h1 style="font-family:sans-serif;color:#ef4444;padding:40px">403 — Admins only</h1>');
        }
    }
}