<?php
session_start();
require_once 'config.php';

if(isset($_POST['register'])){
    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $confirm_password = $_POST['confirm_password'];
    $role = $_POST['role'];

    $checkEmail = $conn->query("SELECT * FROM users WHERE email='$email'");
    if($checkEmail->num_rows > 0){
        $_SESSION['register_error'] = "Email already exists!";
        $_SESSION['active_form'] = 'register';
    }else{
        $conn->query("INSERT INTO users (name, email, password, role) VALUES ('$name', '$email', '$password', '$role')");
    }
    
    header("location:index.php");
    exit();
}
if(isset($_POST['login'])){
    $email = $_POST['email'];
    $password = $_POST['password'];
    var_dump($password);

    $result = $conn->query("SELECT * FROM users WHERE email='$email'");
    if($result->num_rows > 0){
        $user = $result->fetch_assoc()
        
        if(password_verify($password, $user['password'])){
            $_SESSION['user'] = $user;
            $_SESSION['email'] = $email;

            if ($user['role'] === 'admin') {
                header("location:admin_page.php");
            } else {
                header("Location:user_page.php");
            }
            exit();
        }
    }

    $_SESSION['login_error'] = "incorrect email or password!";
    $_SESSION['active_form'] = 'login';
    header("location:index.php");
    exit();
}

?>