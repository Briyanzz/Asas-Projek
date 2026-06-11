<?php
session_start();
require_once __DIR__ . '/User.php';

class Auth {
    public static function login($username, $password) {
        $user = new User();
        $user->username = $username;
        $user->password = $password;

        if($user->login()) {
            $_SESSION['user_id'] = $user->id;
            $_SESSION['username'] = $user->username;
            $_SESSION['role'] = $user->role;
            return true;
        }
        return false;
    }

    public static function logout() {
        session_destroy();
        return true;
    }

    public static function isLoggedIn() {
        return isset($_SESSION['user_id']);
    }

    public static function isAdmin() {
        return isset($_SESSION['role']) && $_SESSION['role'] == 'admin';
    }

    public static function isUser() {
        return isset($_SESSION['role']) && $_SESSION['role'] == 'user';
    }

    public static function getCurrentUserId() {
        return $_SESSION['user_id'] ?? null;
    }

    public static function getCurrentUsername() {
        return $_SESSION['username'] ?? null;
    }

    public static function requireLogin() {
        if(!self::isLoggedIn()) {
            header("Location: login.php");
            exit();
        }
    }

    public static function requireAdmin() {
        if(!self::isLoggedIn() || !self::isAdmin()) {
            header("Location: ../index.php");
            exit();
        }
    }
}
?>