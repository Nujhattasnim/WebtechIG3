<?php

session_start();

include "../model/db.php";

$roleError = "";
$usernameError = "";
$passwordError = "";

if (isset($_SESSION["username"])) {
    header("Location: ../commonui/homepage.php");
    exit;
}

if (isset($_POST["clear"])) {
    $roleError = "";
    $usernameError = "";
    $passwordError = "";
}

if (isset($_POST["login"])) {

    $role = trim($_POST["role"] ?? "");
    $username = trim($_POST["username"] ?? "");
    $password = $_POST["password"] ?? "";

    if (empty($role)) {
        $roleError = "Please select your user role";
    }

    if (empty($username)) {
        $usernameError = "Username, ID or Email must not be empty";
    }

    if (empty($password)) {
        $passwordError = "Password must not be empty";
    }

    if (empty($roleError) && empty($usernameError) && empty($passwordError)) {

        if ($role == "admin") {
            $databaseRole = "Admin";
        }
        else if ($role == "jailer") {
            $databaseRole = "Jailer";
        }
        else if ($role == "doctor") {
            $databaseRole = "Prison Doctor";
        }
        else if ($role == "visitor") {
            $databaseRole = "Visitor Manager";
        }
        else {
            $databaseRole = "";
            $roleError = "Invalid user role";
        }

        if ($databaseRole != "") {

            $mydb = new mydb();
            $connobj = $mydb->openConn();

            if (!$connobj->connect_error) {

                $row = $mydb->checkLogin(
                    $connobj,
                    "admin",
                    $username,
                    $password,
                    $databaseRole
                );

                if (!$row && $databaseRole == "Jailer") {
                    $row = $mydb->checkJailerLogin($connobj, "jailer", $username, $password);
                }

                if ($row) {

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
                    $usernameError = "Invalid username, password or user role";
                }

                $mydb->closeConn($connobj);

            }
            else {
                $usernameError = "Database connection failed";
            }

        }

    }

}

?>
