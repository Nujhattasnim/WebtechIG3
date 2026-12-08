
<?php
$searchEmployeeError = $usernameError = $emailError = $passwordError = $confirmPasswordError = "";
$roleError = $statusError = $employeeIdError = $departmentError = $designationError = "";
$joiningDateError = $experienceError = $startTimeError = $endTimeError = $nameError = "";
$phoneError = $genderError = $dobError = $addressError = $nidError = $identityDocumentError = "";
$profilePhotoError = $creationDateError = $confirmationError = $hasError = "";

if (isset($_POST["clear"])) {
    header("Location: ../admin/adminregistration.php");
}

if (isset($_POST["register"])) {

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

    if (empty($confirmPassword)) {
        $confirmPasswordError = "Please confirm your password";
        $hasError = 1;
    }
    else if ($password != $confirmPassword) {
        $confirmPasswordError = "Passwords do not match";
        $hasError = 1;
    }

    if (empty($role)) {
        $roleError = "Please select a user role";
        $hasError = 1;
    }
    else if (!in_array($role, array("Admin", "Jailer", "Prison Doctor", "Visitor Manager"))) {
        $roleError = "Select a valid user role";
        $hasError = 1;
    }

    if (!in_array($status, array("active", "suspended"))) {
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

    if (!in_array($department, array("admin", "jailer", "doctor", "visitor"))) {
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

    if (!in_array($experience, array("Less than 1 Year", "1-3 Years", "4-6 Years", "7 or More Years"))) {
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

    if (!in_array($gender, array("male", "female"))) {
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

    if (empty($hasError)) {
        header("Location: ../admin/adminregistration.php");
    }
}
?>