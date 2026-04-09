<?php

function showForm(string $type = 'login', array $errors = [], string $message = ''): string {
    $type = strtolower($type);
    $isLogin = ($type === 'login');

    ob_start();
    ?>
    <div class="container">
        <?php if (!empty($message)): ?>
            <div class="message success"><?php echo htmlspecialchars($message, ENT_QUOTES); ?></div>
        <?php endif; ?>

        <!-- LOGIN FORM -->
        <div class="form-box<?php echo $isLogin ? ' active' : ''; ?>" id="login-form">
            <form action="" method="post">
                <h2>Login</h2>
                <?php if (!empty($errors['login'])): ?>
                    <div class="message error"><?php echo htmlspecialchars($errors['login'], ENT_QUOTES); ?></div>
                <?php endif; ?>
                <input type="email" name="email" placeholder="Email" required>
                <input type="password" name="password" placeholder="Password" required>
                <button type="submit" name="action" value="login">Login</button>
                <p>Don't have an account? <a href="?form=register">Sign up</a></p>
            </form>
        </div>

        <!-- REGISTER FORM -->
        <div class="form-box<?php echo !$isLogin ? ' active' : ''; ?>" id="register-form">
            <form action="" method="post">
                <h2>Register</h2>
                <?php if (!empty($errors['register'])): ?>
                    <div class="message error"><?php echo htmlspecialchars($errors['register'], ENT_QUOTES); ?></div>
                <?php endif; ?>
                <input type="email" name="email" placeholder="Email" required>
                <input type="password" name="password" placeholder="Password" required>
                <input type="password" name="confirm_password" placeholder="Confirm Password" required>
                <select name="role_id" id="role" required>
                    <option value="">-- Select Role --</option>
                    <option value="1">Admin</option>
                    <option value="2">Vendeur</option>
                    <option value="3">Gestionnaire de stock</option>
                    <option value="4">Superviseur</option>
                </select>
                <button type="submit" name="action" value="register">Register</button>
                <p>Already have an account? <a href="?form=login">Login</a></p>
            </form>
        </div>
    </div>
    <?php
    return ob_get_clean();
}

function handleFormSubmission(): array {
    $errors  = ['login' => '', 'register' => ''];
    $message = '';
    $activeForm = isset($_GET['form']) && $_GET['form'] === 'register' ? 'register' : 'login';

    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        return ['errors' => $errors, 'message' => $message, 'activeForm' => $activeForm];
    }

    // Load DB connection
    require_once __DIR__ . '/config.php';

    $action = $_POST['action'] ?? '';

    // -------------------------------------------------------
    // LOGIN
    // -------------------------------------------------------
    if ($action === 'login') {
        $activeForm = 'login';
        $email    = trim($_POST['email'] ?? '');
        $password = trim($_POST['password'] ?? '');

        if ($email === '' || $password === '') {
            $errors['login'] = 'Email and password are required.';
            return ['errors' => $errors, 'message' => $message, 'activeForm' => $activeForm];
        }

        // Query using your actual column name: usermail
        $stmt = $conn->prepare("SELECT * FROM `user` WHERE `usermail` = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows === 0) {
            $errors['login'] = 'Incorrect email or passworddd.';
        } else {
            $user = $result->fetch_assoc();
            if (password_verify($password, $user['password'])) {
                // Store full user in session for role checks
                session_regenerate_id(true);
                $_SESSION['user'] = $user;

                // Redirect based on role (1 = Admin)
                if ($user['role_id_role'] == 1) {
                    header('Location: admin_page.php');
                } else {
                    header('Location: user_page.php');
                }
                exit();
             }else {
                $errors['login'] = 'Incorrect email or passworddd.';
            }
        }
    }

    // -------------------------------------------------------
    // REGISTER
    // -------------------------------------------------------
    if ($action === 'register') {
        $activeForm      = 'register';
        $email           = trim($_POST['email'] ?? '');
        $password        = trim($_POST['password'] ?? '');
        $confirmPassword = trim($_POST['confirm_password'] ?? '');
        $role_id         = trim($_POST['role_id'] ?? '');

        // Validation
        if ($email === '' || $password === '' || $confirmPassword === '' || $role_id === '') {
            $errors['register'] = 'All fields are required.';
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors['register'] = 'Invalid email address.';
        } elseif ($password !== $confirmPassword) {
            $errors['register'] = 'Passwords do not match.';
        } elseif (strlen($password) < 6) {
            $errors['register'] = 'Password must be at least 6 characters.';
        } else {
            // Check if email already exists
            $stmt = $conn->prepare("SELECT `iduser` FROM `user` WHERE `usermail` = ?");
            $stmt->bind_param("s", $email);
            $stmt->execute();
            $stmt->store_result();

            if ($stmt->num_rows > 0) {
                $errors['register'] = 'This email is already registered.';
            } else {
                // Hash password and insert
                $hashed = password_hash($password, PASSWORD_DEFAULT);
                $insert = $conn->prepare(
                    "INSERT INTO `user` (`usermail`, `password`, `role_id_role`) VALUES (?, ?, ?)"
                );
                $insert->bind_param("ssi", $email, $hashed, $role_id);

                if ($insert->execute()) {
                    $message    = 'Account created successfully! You can now log in.';
                    $activeForm = 'login';
                } else {
                    $errors['register'] = 'Registration failed. Please try again.';
                }
            }
        }
    }

    return ['errors' => $errors, 'message' => $message, 'activeForm' => $activeForm];
}