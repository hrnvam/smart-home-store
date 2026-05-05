<?php
class HomeController {
    private CatalogModel $catalog;

    public function __construct() {
        $this->catalog = new CatalogModel();
    }

    public function index(): void {
        $featured   = $this->catalog->getFeatured(8);
        $categories = $this->catalog->getCategories();
        require __DIR__ . '/../views/pages/home.php';
    }
}