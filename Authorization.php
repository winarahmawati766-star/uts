<?php

class Authorization {

    public static function checkLogin() {

        if (!isset($_SESSION['user_id'])) {
            header("Location: login.php");
            exit;
        }
    }

    public static function checkRole($role) {

        self::checkLogin();

        if ($_SESSION['role'] !== $role) {
            die("Akses ditolak!");
        }
    }

    public static function isAdmin() {

        return isset($_SESSION['role'])
            && $_SESSION['role'] === 'admin';
    }
}

?>