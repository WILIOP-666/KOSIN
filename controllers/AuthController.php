<?php
require_once 'BaseController.php';

class AuthController extends BaseController {
    private $userModel;

    public function __construct() {
        parent::__construct();
        $this->userModel = new UserModel($this->db);
    }

    // Handle user registration
    public function register() {
        $errors = [];
        
        if ($_POST) {
            $name = trim($_POST['name']);
            $email = trim($_POST['email']);
            $password = $_POST['password'];
            $confirm_password = $_POST['confirm_password'];
            $phone = trim($_POST['phone']);
            $role = isset($_POST['role']) ? $_POST['role'] : 'user';

            // Validation
            if (empty($name)) {
                $errors[] = "Nama harus diisi";
            }
            
            if (empty($email)) {
                $errors[] = "Email harus diisi";
            } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $errors[] = "Format email tidak valid";
            }
            
            if (empty($password)) {
                $errors[] = "Password harus diisi";
            } elseif (strlen($password) < 6) {
                $errors[] = "Password minimal 6 karakter";
            }
            
            if ($password !== $confirm_password) {
                $errors[] = "Konfirmasi password tidak cocok";
            }
            
            if (empty($phone)) {
                $errors[] = "Nomor telepon harus diisi";
            }

            // Check if email already exists
            if (empty($errors)) {
                $existingUser = $this->userModel->getUserByEmail($email);
                if ($existingUser) {
                    $errors[] = "Email sudah terdaftar";
                }
            }

            // If no errors, create user
            if (empty($errors)) {
                if ($this->userModel->create($name, $email, $password, $phone, $role)) {
                    $_SESSION['success'] = "Registrasi berhasil! Silakan login.";
                    $this->redirect('login');
                } else {
                    $errors[] = "Terjadi kesalahan saat registrasi. Silakan coba lagi.";
                }
            }
        }
        
        // Pass errors to view
        return $errors;
    }

    // Handle user login
    public function login() {
        $errors = [];
        
        if ($_POST) {
            $email = trim($_POST['email']);
            $password = $_POST['password'];

            // Validation
            if (empty($email)) {
                $errors[] = "Email harus diisi";
            }
            
            if (empty($password)) {
                $errors[] = "Password harus diisi";
            }

            // If no errors, check credentials
            if (empty($errors)) {
                $user = $this->userModel->getUserByEmail($email);
                
                if ($user && $this->userModel->verifyPassword($password, $user['password'])) {
                    // Set session
                    $_SESSION['user_id'] = $user['user_id'];
                    $_SESSION['user_name'] = $user['name'];
                    $_SESSION['user_role'] = $user['role'];
                    
                    // Redirect based on role
                    if ($user['role'] === 'admin') {
                        $this->redirect('admin/dashboard');
                    } elseif ($user['role'] === 'owner') {
                        $this->redirect('owner/dashboard');
                    } else {
                        $this->redirect('home');
                    }
                } else {
                    $errors[] = "Email atau password salah";
                }
            }
        }
        
        // Pass errors to view
        return $errors;
    }

    // Handle user logout
    public function logout() {
        // Unset all session variables
        $_SESSION = array();

        // Destroy the session
        session_destroy();

        // Redirect to home
        $this->redirect('home');
    }
}
?>