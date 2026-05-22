<?php

class AuthController
{
    private $userModel;

    public function __construct()
    {
        $this->userModel = new User();
    }

    public function register()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            $token = bin2hex(random_bytes(32));

            $data = [
                'name'     => trim($_POST['name']),
                'email'    => trim($_POST['email']),
                'password' => $_POST['password'],
                'token'    => $token
            ];

            $this->userModel->create($data);

            /*
            |--------------------------------------------------------------------------
            | EMAIL VERIFICATION LINK
            |--------------------------------------------------------------------------
            */

            $verifyLink = BASE_URL . "verify-email?token=" . $token;

            $message = "
                <h2>Email Verification</h2>
                <p>Thank you for registration.</p>
                <p>Click below button to verify email.</p>
                <a href='{$verifyLink}' style='background:#0d6efd; color:#fff; padding:12px 20px; text-decoration:none; border-radius:5px;'>
                    Verify Email
                </a>
            ";

            Mail::send(
                $data['email'],
                'Verify Email Address',
                $message
            );

            $_SESSION['success'] = "Registration successful. Please verify email.";

            header("Location: " . BASE_URL . "login");
            exit;
        }

        // Fixed: Moved outside the POST block to load form correctly on standard GET request
        require '../app/views/auth/register.php';
    }

    public function verifyEmail()
    {
        if (!isset($_GET['token'])) {
            die("Invalid verification token");
        }

        $token = $_GET['token'];

        $this->userModel->verifyEmail($token);

        $_SESSION['success'] = "Email verified successfully.";

        header("Location: " . BASE_URL . "login");
    }

    public function login()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            $user = $this->userModel->findByEmail($_POST['email']);

            if ($user && password_verify($_POST['password'], $user['password'])) {
                if (!$user['email_verified']) {
                    $_SESSION['error'] = "Please verify your email address.";
                    header("Location: " . BASE_URL . "login");
                    exit;
                }
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['user_name'] = $user['name'];

                /*
                |--------------------------------------------------------------------------
                | REMEMBER ME SET COOKIE LOGIC
                |--------------------------------------------------------------------------
                */
                if (!empty($_POST['remember_me'])) {
                    $selector = bin2hex(random_bytes(6)); 
                    $validator = random_bytes(32);        

                    $cookieDuration = 86400 * 30; 
                    $expiryTimestamp = time() + $cookieDuration;
                    $expiryDateTime = date('Y-m-d H:i:s', $expiryTimestamp);

                    $hashedValidator = hash('sha256', $validator);

                    $this->userModel->storeRememberToken($selector, $hashedValidator, $user['id'], $expiryDateTime);

                    $cookieValue = $selector . ':' . bin2hex($validator);

                    setcookie(
                        'remember_me',
                        $cookieValue,
                        $expiryTimestamp,
                        '/',
                        '',
                        false, 
                        true   
                    );
                }

                header("Location: " . BASE_URL . "dashboard");
                exit;
            }

            $_SESSION['error'] = "Invalid credentials";
        }

        require '../app/views/auth/login.php';
    }

    public function logout()
    {
        if (isset($_COOKIE['remember_me'])) {
            $parts = explode(':', $_COOKIE['remember_me']);
            if (count($parts) === 2) {
                $selector = $parts[0];
                $this->userModel->deleteTokenBySelector($selector);
            }
            setcookie('remember_me', '', time() - 3600, '/');
        }

        $_SESSION = [];
        if (ini_get("session.use_cookies")) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000,
                $params["path"], $params["domain"],
                $params["secure"], $params["httponly"]
            );
        }

        session_destroy();

        header("Location: " . BASE_URL . "login");
    }

    public function checkAutoLogin()
    {
        if (!isset($_SESSION['user_id']) && isset($_COOKIE['remember_me'])) {
            
            $parts = explode(':', $_COOKIE['remember_me']);
            if (count($parts) === 2) {
                $selector = $parts[0];
                $validatorBytes = hex2bin($parts[1]);

                $tokenRecord = $this->userModel->findTokenBySelector($selector);

                if ($tokenRecord && strtotime($tokenRecord['expires']) > time()) {
                    if (hash_equals($tokenRecord['hashed_validator'], hash('sha256', $validatorBytes))) {
                        
                        $db = (new Database())->connect();
                        $stmt = $db->prepare("SELECT * FROM users WHERE id = :id LIMIT 1");
                        $stmt->execute([':id' => $tokenRecord['user_id']]);
                        $user = $stmt->fetch(PDO::FETCH_ASSOC);

                        if ($user) {
                            $_SESSION['user_id'] = $user['id'];
                            $_SESSION['user_name'] = $user['name'];
                        }
                    }
                }
            }
        }
    }

    // Displays the forgot password request view form
    public function showForgotForm() {
        require '../app/views/auth/forgot.php';
    }

    // Handles processing the email check and generating tokens
    public function handleForgotRequest() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email = trim($_POST['email']);
            $userModel = new User();
            $user = $userModel->findByEmail($email);

            // Always display a generic response screen to avoid letting bad actors scrape active emails
            $_SESSION['success'] = "If the email exists in our records, a secure reset link has been dispatched to your inbox.";

            if ($user) {
                $token = bin2hex(random_bytes(32));
                $expiry = date('Y-m-d H:i:s', strtotime('+30 minutes'));

                $userModel->setResetToken($email, $token, $expiry);

                $resetLink = BASE_URL . "reset-password?token=" . $token;

                // Built cleanly around your native Mail utility architecture
                $message = "
                    <h2>Password Reset Request</h2>
                    <p>We received a request to update your password. Click the button below to complete the action. This link expires in 30 minutes.</p>
                    <br>
                    <a href='{$resetLink}' style='background:#0d6efd; color:#fff; padding:12px 20px; text-decoration:none; border-radius:5px; display:inline-block; font-weight:bold;'>
                        Reset Password
                    </a>
                    <br><br>
                    <p style='color:#666; font-size:12px;'>If you did not request this change, you can safely ignore this email.</p>
                ";

                Mail::send(
                    $email,
                    'Password Reset Link',
                    $message
                );
            }
            
            header('Location: ' . BASE_URL . 'forgot-password');
            exit;
        }
    }

    // Displays the actual update credentials form if token is authentic
    public function showResetForm() {
        $token = $_GET['token'] ?? '';
        $userModel = new User();
        
        if (empty($token) || !$userModel->findUserByResetToken($token)) {
            $_SESSION['error'] = "This security validation token is invalid or has expired.";
            header('Location: ' . BASE_URL . 'forgot-password');
            exit;
        }
        require '../app/views/auth/reset.php';
    }

    // Process saving down the new clean password value
    public function handleResetSubmit() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $token = $_POST['token'] ?? '';
            $password = $_POST['password'] ?? '';

            if (empty($password)) {
                $_SESSION['error'] = "Password field cannot be empty.";
                header('Location: ' . $_SERVER['HTTP_REFERER']);
                exit;
            }

            $userModel = new User();
            $user = $userModel->findUserByResetToken($token);

            if ($user) {
                $userModel->updatePasswordAndClearToken($user['id'], $password);
                $_SESSION['success'] = "Password successfully updated! You can now log in.";
                header('Location: ' . BASE_URL . 'login');
                exit;
            } else {
                $_SESSION['error'] = "An error occurred. Your token may have expired.";
                header('Location: ' . BASE_URL . 'forgot-password');
                exit;
            }
        }
    }
}