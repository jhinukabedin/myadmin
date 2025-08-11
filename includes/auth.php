<?php
require_once __DIR__ . "/config.php";
require_once __DIR__ . "/database.php";

function check_login() {
    if (!isset($_SESSION["admin_logged_in"]) || $_SESSION["admin_logged_in"] !== true) {
        header("Location: ../index.php");
        exit();
    }
}

function login($username, $password) {
    global $pdo;

    $stmt = $pdo->prepare("SELECT * FROM admins WHERE username = :username");
    $stmt->execute([":username" => $username]);
    $admin = $stmt->fetch();

    if ($admin && password_verify($password, $admin["password"])) {
        $_SESSION["admin_logged_in"] = true;
        $_SESSION["admin_username"] = $admin["username"];
        $_SESSION["admin_role"] = $admin["role"];
        return true;
    } else {
        return false;
    }
}

function logout() {
    $_SESSION = array();
    session_destroy();
    header("Location: ../index.php");
    exit();
}

function has_permission($required_role) {
    if (!isset($_SESSION["admin_role"])) {
        return false;
    }
    $user_role = $_SESSION["admin_role"];
    
    $roles = [
        "super_admin" => 3,
        "admin" => 2,
        "editor" => 1
    ];

    return $roles[$user_role] >= $roles[$required_role];
}

function change_password($admin_id, $new_password) {
    global $pdo;
    $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
    $stmt = $pdo->prepare("UPDATE admins SET password = ? WHERE id = ?");
    return $stmt->execute([$hashed_password, $admin_id]);
}
?>

