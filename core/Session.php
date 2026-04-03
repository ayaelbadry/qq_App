<?php
// this file is the guard for the admin panel 
// to check the user try to control in the site is an admin already login
require_once __DIR__ . '/../config/app.php';
class Auth {
    public static function check()
    {
        //open the data file because browser can't remember user between pages so 
        // need to store variable stored like 'id and name or email'
        session_start();

        if (!isset($_SESSION['admin'])) {
            header("Location: " . BASE_URL . "/admin/login");
            exit;
        }
    }
}