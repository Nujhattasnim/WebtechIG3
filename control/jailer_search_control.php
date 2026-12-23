<?php

session_start();

header("Content-Type: application/json");

if (!isset($_SESSION["username"]) || !in_array($_SESSION["role"], ["Admin", "Jailer"])) {
    http_response_code(403);
    echo json_encode(["status" => "unauthorized"]);
    exit;
}

include "../model/db.php";

$searchdata = trim($_GET["searchkey"] ?? "");

if ($searchdata == "") {
    echo json_encode(["status" => "not_found"]);
    exit;
}

try {
    $db = new mydb();
    $conn = $db->openConn();

    $result = $db->searchJailer($conn, "jailer", $searchdata);

    if ($result && $result->num_rows > 0) {
        $jailer = $result->fetch_assoc();
        $jailer["filename"] = basename($jailer["filename"]);
        echo json_encode($jailer);
    }
    else {
        echo json_encode(["status" => "not_found"]);
    }

    $db->closeConn($conn);
}
catch (mysqli_sql_exception $e) {
    http_response_code(500);
    echo json_encode(["status" => "error"]);
}

?>
