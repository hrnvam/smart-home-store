<?php
class AuthController {
    private UserModel $userModel;
    private CartModel $cartModel;

    public function __construct() {
        $this->userModel = new UserModel();
        $this->cartModel = new CartModel();
    }

    public function index(): void { $this->login(); }

    public function login(): void {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email    = trim($_POST['email'] ?? '');
            $password = $_POST['password'] ?? '';
            $user     = $this->userModel->findByEmail($email);

            if ($user && $this->userModel->verify($password, $user['password'])) {
                $_SESSION['user_id']   = $user['id'];
                $_SESSION['user_name'] = $user['name'];
                $_SESSION['user_role'] = $user['role'];
                $this->cartModel->mergeSessionCart($user['id']);
                header('Location: ' . APP_URL . '/');
                exit;
            }
            $error = 'Invalid email or password.';
        }
        require __DIR__ . '/../views/pages/login.php';
    }

    public function register(): void {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $name     = trim($_POST['name'] ?? '');
            $email    = trim($_POST['email'] ?? '');
            $password = $_POST['password'] ?? '';
            $confirm  = $_POST['confirm'] ?? '';

            if ($password !== $confirm) {
                $error = 'Passwords do not match.';
            } elseif (strlen($password) < 6) {
                $error = 'Password must be at least 6 characters.';
            } elseif ($this->userModel->emailExists($email)) {
                $error = 'Email already registered.';
            } else {
                $userId = $this->userModel->create($name, $email, $password);
                $_SESSION['user_id']   = $userId;
                $_SESSION['user_name'] = $name;
                $_SESSION['user_role'] = 'customer';
                $this->cartModel->mergeSessionCart($userId);
                header('Location: ' . APP_URL . '/');
                exit;
            }
        }
        require __DIR__ . '/../views/pages/register.php';
    }

    public function logout(): void {
        session_destroy();
        header('Location: ' . APP_URL . '/');
        exit;
    }
}