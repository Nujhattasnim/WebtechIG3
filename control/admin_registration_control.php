<?php

$searchEmployeeError = $usernameError = $emailError = $passwordError = $confirmPasswordError = "";
$roleError = $statusError = $employeeIdError = $departmentError = $designationError = "";
$joiningDateError = $experienceError = $startTimeError = $endTimeError = $nameError = "";
$phoneError = $genderError = $dobError = $addressError = $nidError = $identityDocumentError = "";
$profilePhotoError = $creationDateError = $confirmationError = $hasError = "";
$successMessage = $operationError = "";
$selectedEmployeeID = "";
$originalEmployeeID = "";
$identityName = "";
$photoName = "";

$formData = [
    "username" => "", "email" => "", "role" => "", "status" => "active",
    "employeeId" => "", "department" => "admin", "designation" => "",
    "joiningDate" => "", "experience" => "", "startTime" => "", "endTime" => "",
    "name" => "", "phone" => "", "gender" => "", "dob" => "", "address" => "",
    "nid" => "", "creationDate" => ""
];

include "../model/db.php";

$mydb = new mydb();
$connobj = $mydb->openConn();

if ($connobj->connect_error) {
    $operationError = "Database connection failed";
    $adminList = false;
}
else {
    $adminList = $mydb->getAllAdmins($connobj, "admin");
}

if (isset($_POST["clear"])) {
    header("Location: ../admin/adminregistration.php");
}

if (isset($_POST["load_user"])) {
    $selectedEmployeeID = trim($_POST["selected_employee_id"] ?? "");

    if ($selectedEmployeeID != "" && preg_match("/^[A-Z]{2}[0-9]{4}$/", $selectedEmployeeID)) {
        $result = $mydb->getAdminByEmployeeID($connobj, "admin", $selectedEmployeeID);

        if ($result && $result->num_rows == 1) {
            $row = $result->fetch_assoc();

            $originalEmployeeID = $row["employee_id"];
            $identityName = $row["identity_document"];
            $photoName = $row["profile_photo"];

            $formData = [
                "username" => $row["username"],
                "email" => $row["email"],
                "role" => $row["role"],
                "status" => $row["account_status"],
                "employeeId" => $row["employee_id"],
                "department" => $row["department"],
                "designation" => $row["designation"],
                "joiningDate" => date("d/m/Y", strtotime($row["joining_date"])),
                "experience" => $row["experience"],
                "startTime" => substr($row["start_time"], 0, 5),
                "endTime" => substr($row["end_time"], 0, 5),
                "name" => $row["fullname"],
                "phone" => $row["phone"],
                "gender" => $row["gender"],
                "dob" => date("d/m/Y", strtotime($row["dob"])),
                "address" => $row["address"],
                "nid" => $row["nid"],
                "creationDate" => date("Y-m-d\TH:i", strtotime($row["account_creation_datetime"]))
            ];
        }
        else {
            $operationError = "Selected user was not found";
        }
    }
    else {
        $operationError = "Please select a valid employee ID";
    }
}

if (isset($_POST["delete_user"])) {
    $selectedEmployeeID = trim($_POST["selected_employee_id"] ?? "");

    if ($selectedEmployeeID != "" && preg_match("/^[A-Z]{2}[0-9]{4}$/", $selectedEmployeeID)) {
        $result = $mydb->getAdminByEmployeeID($connobj, "admin", $selectedEmployeeID);

        if ($result && $result->num_rows == 1) {
            $row = $result->fetch_assoc();

            if ($mydb->deleteAdminByEmployeeID($connobj, "admin", $selectedEmployeeID)) {
                header("Location: ../admin/adminregistration.php");
            }
            else {
                $operationError = "User deletion failed";
            }
        }
        else {
            $operationError = "Selected user was not found";
        }
    }
    else {
        $operationError = "Please select an employee ID to delete";
    }
}

if (isset($_GET["deleted"])) {
    $successMessage = "User deleted successfully";
}

if (isset($_GET["success"])) {
    $successMessage = "User information saved successfully";
}

if (isset($_POST["register"])) {

    $selectedEmployeeID = trim($_POST["selected_employee_id"] ?? "");
    $originalEmployeeID = trim($_POST["original_employee_id"] ?? "");
    $isUpdate = ($originalEmployeeID != "");

    $searchEmployee = trim($_POST["search_emp"] ?? "");
    $username = trim($_POST["user"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $password = $_POST["pass"] ?? "";
    $confirmPassword = $_POST["confirm_pass"] ?? "";
    $role = trim($_POST["user_role"] ?? "");
    $status = trim($_POST["account_status"] ?? "");
    $employeeId = trim($_POST["emp_id"] ?? "");
    $department = trim($_POST["dept"] ?? "");
    $designation = trim($_POST["desig"] ?? "");
    $joiningDate = trim($_POST["join_date"] ?? "");
    $experience = trim($_POST["exp"] ?? "");
    $startTime = trim($_POST["start_time"] ?? "");
    $endTime = trim($_POST["end_time"] ?? "");
    $name = trim($_POST["name"] ?? "");
    $phone = trim($_POST["phone"] ?? "");
    $gender = trim($_POST["gender"] ?? "");
    $dob = trim($_POST["dob"] ?? "");
    $address = trim($_POST["addr"] ?? "");
    $nid = trim($_POST["nid"] ?? "");
    $creationDate = trim($_POST["creation_datetime"] ?? "");
    $confirmation = trim($_POST["info_verify"] ?? "");

    $formData = [
        "username" => $username, "email" => $email, "role" => $role, "status" => $status,
        "employeeId" => $employeeId, "department" => $department, "designation" => $designation,
        "joiningDate" => $joiningDate, "experience" => $experience, "startTime" => $startTime,
        "endTime" => $endTime, "name" => $name, "phone" => $phone, "gender" => $gender,
        "dob" => $dob, "address" => $address, "nid" => $nid, "creationDate" => $creationDate
    ];

    if (empty($username)) {
        $usernameError = "Username must not be empty";
        $hasError = 1;
    }

    if (empty($email)) {
        $emailError = "Email must not be empty";
        $hasError = 1;
    }
    else if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $emailError = "Enter a valid email address";
        $hasError = 1;
    }

    if (!$isUpdate || $password != "") {
        if (empty($password)) {
            $passwordError = "Password must not be empty";
            $hasError = 1;
        }
        else if (strlen($password) < 8) {
            $passwordError = "Password must contain at least 8 characters";
            $hasError = 1;
        }
        else if (!preg_match("/[A-Za-z]/", $password) || !preg_match("/[0-9]/", $password) ||
                 !preg_match("/[^A-Za-z0-9]/", $password)) {
            $passwordError = "Password must contain letters, numbers and symbols";
            $hasError = 1;
        }
    }

    if (!$isUpdate || $password != "" || $confirmPassword != "") {
        if (empty($confirmPassword)) {
            $confirmPasswordError = "Please confirm your password";
            $hasError = 1;
        }
        else if ($password != $confirmPassword) {
            $confirmPasswordError = "Passwords do not match";
            $hasError = 1;
        }
    }

    if (empty($role)) {
        $roleError = "Please select a user role";
        $hasError = 1;
    }
    else if (!in_array($role, ["Admin", "Jailer", "Prison Doctor", "Visitor Manager"])) {
        $roleError = "Select a valid user role";
        $hasError = 1;
    }

    if (!in_array($status, ["active", "suspended"])) {
        $statusError = "Select a valid account status";
        $hasError = 1;
    }

    if (empty($employeeId)) {
        $employeeIdError = "Employee ID must not be empty";
        $hasError = 1;
    }
    else if (!preg_match("/^[A-Z]{2}[0-9]{4}$/", $employeeId)) {
        $employeeIdError = "Employee ID must contain 2 capital letters followed by 4 digits";
        $hasError = 1;
    }

    if (!in_array($department, ["admin", "jailer", "doctor", "visitor"])) {
        $departmentError = "Select a valid department";
        $hasError = 1;
    }

    if (empty($designation)) {
        $designationError = "Designation must not be empty";
        $hasError = 1;
    }
    else if (!preg_match("/^[A-Za-z ]+$/", $designation)) {
        $designationError = "Designation can contain only letters and spaces";
        $hasError = 1;
    }

    if (empty($joiningDate)) {
        $joiningDateError = "Joining date must not be empty";
        $hasError = 1;
    }
    else if (!preg_match("/^[0-9]{2}\/[0-9]{2}\/[0-9]{4}$/", $joiningDate)) {
        $joiningDateError = "Date must be in dd/mm/yyyy format";
        $hasError = 1;
    }
    else {
        $dateParts = explode("/", $joiningDate);

        if (!checkdate($dateParts[1], $dateParts[0], $dateParts[2])) {
            $joiningDateError = "Enter a valid date";
            $hasError = 1;
        }
        else {
            $joiningTimestamp = strtotime($dateParts[2] . "-" . $dateParts[1] . "-" . $dateParts[0]);

            if ($joiningTimestamp > strtotime(date("Y-m-d"))) {
                $joiningDateError = "Joining date cannot be in the future";
                $hasError = 1;
            }
        }
    }

    if (!in_array($experience, ["Less than 1 Year", "1-3 Years", "4-6 Years", "7 or More Years"])) {
        $experienceError = "Select a valid work experience";
        $hasError = 1;
    }

    if (empty($startTime)) {
        $startTimeError = "Start time must not be empty";
        $hasError = 1;
    }
    else if (!preg_match("/^([01][0-9]|2[0-3]):[0-5][0-9]$/", $startTime)) {
        $startTimeError = "Enter time in HH:MM format";
        $hasError = 1;
    }

    if (empty($endTime)) {
        $endTimeError = "End time must not be empty";
        $hasError = 1;
    }
    else if (!preg_match("/^([01][0-9]|2[0-3]):[0-5][0-9]$/", $endTime)) {
        $endTimeError = "Enter time in HH:MM format";
        $hasError = 1;
    }
    else if (!empty($startTime) &&
             preg_match("/^([01][0-9]|2[0-3]):[0-5][0-9]$/", $startTime) &&
             $endTime <= $startTime) {
        $endTimeError = "End time must be later than start time";
        $hasError = 1;
    }

    if (empty($name)) {
        $nameError = "Full name must not be empty";
        $hasError = 1;
    }
    else if (!preg_match("/^[A-Za-z]+([ ]+[A-Za-z]+)*$/", $name)) {
        $nameError = "Enter a valid name using letters and spaces";
        $hasError = 1;
    }

    if (empty($phone)) {
        $phoneError = "Phone number must not be empty";
        $hasError = 1;
    }
    else if (!preg_match("/^01[0-9]{9}$/", $phone)) {
        $phoneError = "Phone number must contain 11 digits and start with 01";
        $hasError = 1;
    }

    if (!in_array($gender, ["male", "female"])) {
        $genderError = "Please select your gender";
        $hasError = 1;
    }

    if (empty($dob)) {
        $dobError = "Date of birth must not be empty";
        $hasError = 1;
    }
    else if (!preg_match("/^[0-9]{2}\/[0-9]{2}\/[0-9]{4}$/", $dob)) {
        $dobError = "Date must be in dd/mm/yyyy format";
        $hasError = 1;
    }
    else {
        $dobParts = explode("/", $dob);

        if (!checkdate($dobParts[1], $dobParts[0], $dobParts[2])) {
            $dobError = "Enter a valid date";
            $hasError = 1;
        }
        else {
            $dobTimestamp = strtotime($dobParts[2] . "-" . $dobParts[1] . "-" . $dobParts[0]);

            if ($dobTimestamp > strtotime(date("Y-m-d"))) {
                $dobError = "Date of birth cannot be in the future";
                $hasError = 1;
            }
        }
    }

    if (empty($address)) {
        $addressError = "Permanent address must not be empty";
        $hasError = 1;
    }

    if (empty($nid)) {
        $nidError = "NID number must not be empty";
        $hasError = 1;
    }
    else if (!preg_match("/^[0-9]{10}$/", $nid)) {
        $nidError = "NID number must contain exactly 10 digits";
        $hasError = 1;
    }

    if (!$isUpdate || (isset($_FILES["id_doc"]) && $_FILES["id_doc"]["error"] != UPLOAD_ERR_NO_FILE)) {
        if (!isset($_FILES["id_doc"]) || $_FILES["id_doc"]["error"] == UPLOAD_ERR_NO_FILE) {
            $identityDocumentError = "Please upload an identity document";
            $hasError = 1;
        }
        else if ($_FILES["id_doc"]["error"] != UPLOAD_ERR_OK) {
            $identityDocumentError = "There was a problem uploading the document";
            $hasError = 1;
        }
        else {
            $identityFileName = trim($_FILES["id_doc"]["name"]);
            $identityExtension = strtolower(pathinfo($identityFileName, PATHINFO_EXTENSION));

            if ($identityExtension != "pdf" && $identityExtension != "jpg" && $identityExtension != "png") {
                $identityDocumentError = "Only PDF, JPG and PNG files are allowed";
                $hasError = 1;
            }
        }
    }

    if (!$isUpdate || (isset($_FILES["pfp"]) && $_FILES["pfp"]["error"] != UPLOAD_ERR_NO_FILE)) {
        if (!isset($_FILES["pfp"]) || $_FILES["pfp"]["error"] == UPLOAD_ERR_NO_FILE) {
            $profilePhotoError = "Please upload a profile photo";
            $hasError = 1;
        }
        else if ($_FILES["pfp"]["error"] != UPLOAD_ERR_OK) {
            $profilePhotoError = "There was a problem uploading the photo";
            $hasError = 1;
        }
        else {
            $photoFileName = trim($_FILES["pfp"]["name"]);
            $photoExtension = strtolower(pathinfo($photoFileName, PATHINFO_EXTENSION));

            if ($photoExtension != "jpg" && $photoExtension != "png") {
                $profilePhotoError = "Only JPG and PNG photos are allowed";
                $hasError = 1;
            }
        }
    }

    if (empty($creationDate)) {
        $creationDateError = "Account creation date and time must not be empty";
        $hasError = 1;
    }
    else {
        $creationTimestamp = strtotime($creationDate);

        if ($creationTimestamp === false) {
            $creationDateError = "Enter a valid date and time";
            $hasError = 1;
        }
        else if ($creationTimestamp > time()) {
            $creationDateError = "Account creation date cannot be in the future";
            $hasError = 1;
        }
    }

    if ($confirmation != "yes") {
        $confirmationError = "Please confirm that the information is accurate";
        $hasError = 1;
    }

    if ($isUpdate && ($originalEmployeeID == "" || !preg_match("/^[A-Z]{2}[0-9]{4}$/", $originalEmployeeID))) {
        $operationError = "Please select an employee ID from the dropdown before updating";
        $hasError = 1;
    }

    if (empty($hasError)) {

        if (!$connobj->connect_error) {

            $joiningDateDB = $dateParts[2] . "-" . $dateParts[1] . "-" . $dateParts[0];
            $dobDB = $dobParts[2] . "-" . $dobParts[1] . "-" . $dobParts[0];
            $creationDateDB = date("Y-m-d H:i:s", strtotime($creationDate));

            $existingResult = $isUpdate ? $mydb->getAdminByEmployeeID($connobj, "admin", $originalEmployeeID) : false;
            $existingRow = ($existingResult && $existingResult->num_rows == 1) ? $existingResult->fetch_assoc() : false;

            if ($isUpdate && !$existingRow) {
                $operationError = "The selected user could not be found";
            }
            else {
                if ($isUpdate && $password == "") {
                    $hashedPassword = $existingRow["password"];
                }
                else {
                    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
                }

                $identityName = ($isUpdate) ? $existingRow["identity_document"] : "";
                $photoName = ($isUpdate) ? $existingRow["profile_photo"] : "";

                if (isset($_FILES["id_doc"]) && $_FILES["id_doc"]["error"] == UPLOAD_ERR_OK) {
                    $identityName = uniqid() . "." . $identityExtension;
                    $identityFolder = "/../uploads/identity_documents/";

                    if (!move_uploaded_file($_FILES["id_doc"]["tmp_name"], $identityFolder . $identityName)) {
                        $identityDocumentError = "File upload failed";
                        $hasError = 1;
                    }
                }

                if (isset($_FILES["pfp"]) && $_FILES["pfp"]["error"] == UPLOAD_ERR_OK) {
                    $photoName = uniqid() . "." . $photoExtension;
                    $photoFolder = "/../uploads/profile_photos/";

                    if (!move_uploaded_file($_FILES["pfp"]["tmp_name"], $photoFolder . $photoName)) {
                        $profilePhotoError = "File upload failed";
                        $hasError = 1;
                    }
                }

                if (empty($hasError)) {
                    if ($isUpdate) {
                        $saved = $mydb->updateAdminByEmployeeID(
                            $connobj, "admin", $originalEmployeeID, $username, $email, $hashedPassword,
                            $role, $status, $employeeId, $department, $designation, $joiningDateDB,
                            $experience, $startTime, $endTime, $name, $phone, $gender, $dobDB,
                            $address, $nid, $identityName, $photoName, $creationDateDB
                        );
                    }
                    else {
                        $saved = $mydb->insertAdmin(
                            $connobj, "admin", $username, $email, $hashedPassword, $role, $status,
                            $employeeId, $department, $designation, $joiningDateDB, $experience,
                            $startTime, $endTime, $name, $phone, $gender, $dobDB, $address, $nid,
                            $identityName, $photoName, $creationDateDB
                        );
                    }

                    if ($saved) {
                        header("Location: ../admin/adminregistration.php");
                    }
                    else {
                        $emailError = "Registration failed. Email, username, employee ID or NID may already exist.";
                    }
                }
            }
        }
        else {
            $operationError = "Database connection failed";
        }
    }
}

if (isset($_POST["register"]) && $originalEmployeeID != "" && empty($hasError)) {
    $originalEmployeeID = "";
}

if (isset($connobj) && !$connobj->connect_error) {
    $adminList = $mydb->getAllAdmins($connobj, "admin");
    $mydb->closeConn($connobj);
}

?>