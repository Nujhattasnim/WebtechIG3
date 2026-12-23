<?php

session_start();

include "../model/db.php";

$usernameError = "";
$passwordError = "";

if (isset($_SESSION["username"])) {
    header("Location: ../commonui/homepage.php");
    exit;
}

if (isset($_POST["clear"])) {
    $usernameError = "";
    $passwordError = "";
}

if (isset($_POST["login"])) {

    $username = trim($_POST["username"] ?? "");
    $password = $_POST["password"] ?? "";

    if (empty($username)) {
        $usernameError = "Username must not be empty";
    }

    if (empty($password)) {
        $passwordError = "Password must not be empty";
    }

    if (empty($usernameError) && empty($passwordError)) {

        $mydb = new mydb();
        $connobj = $mydb->openConn();

        if (!$connobj->connect_error) {

            $row = $mydb->checkLogin($connobj, "admin", $username, $password);

            if ($row) {

                if (isset($_POST["keep_logged_in"])) {
                    setcookie("user", $username, time() + (600), "/");
                }
                else{
                    setcookie("user", "", time() - 3600, "/");
                }

                $_SESSION["username"] = $row["username"];
                $_SESSION["employee_id"] = $row["employee_id"];
                $_SESSION["email"] = $row["email"];
                $_SESSION["role"] = $row["role"];
                $_SESSION["fullname"] = $row["fullname"];

                $mydb->closeConn($connobj);

                header("Location: ../commonui/homepage.php");
                exit;

            }
            else {
                $usernameError = "Invalid username or password";
            }

            $mydb->closeConn($connobj);

        }
        else {
            $usernameError = "Database connection failed";
        }

    }

}

?>