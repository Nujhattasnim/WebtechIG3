<?php

include "../model/db.php";

$db = new mydb();
$conn = $db->openConn();

if (isset($_GET["searchkey"])) {

    $searchdata = $_GET["searchkey"];

    $result = $db->searchAdminByUsername($conn, "admin", $searchdata);

    if ($result && $result->num_rows > 0) {

        $admin = $result->fetch_assoc();

        $myJSON = json_encode($admin);

        echo $myJSON;

    }
    else {

        echo json_encode(["status" => "not_found"]);

    }
}

$db->closeConn($conn);

?>