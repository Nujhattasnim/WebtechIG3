<?php

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

if (!isset($_SESSION["username"])) {
    header("Location: ../commonui/login.php");
    exit;
}

if (!in_array($_SESSION["role"], ["Admin", "Jailer"])) {
    header("Location: ../commonui/homepage.php");
    exit;
}

$nameError = $emailError = $phoneError = $dobError = $genderError = "";
$addressError = $badgeError = $shiftError = $blockError = $passcodeError = "";
$experienceError = $usernameError = $passwordError = $confirmError = "";
$termsError = $fileError = $hasError = "";
$successMessage = $operationError = "";
$selectedBadge = "";
$originalBadge = "";
$photoName = "";
$jailerList = false;
$connobj = false;

$formData = [
    "fullname" => "", "email" => "", "phone" => "", "dob" => "", "gender" => "",
    "address" => "", "badge" => "", "shift" => "", "block" => "",
    "experience" => "", "username" => ""
];

$badgePattern = "/^JLR-[0-9]{4}-[0-9]{3}$/";

include "../model/db.php";

$mydb = new mydb();

if (isset($_POST["clear"])) {
    header("Location: ../jailer/jailerReg.php");
    exit;
}

try {
    $connobj = $mydb->openConn();

    if ($connobj->connect_error) {
        $operationError = "Database connection failed";
        $connobj = false;
    }
}
catch (mysqli_sql_exception $e) {
    $operationError = "Database connection failed";
    $connobj = false;
}

if (isset($_GET["success"])) {
    $successMessage = "Jailer information saved successfully";
}

if (isset($_GET["deleted"])) {
    $successMessage = "Jailer deleted successfully";
}

// ---------- Load ----------
if ($connobj && isset($_POST["load_jailer"])) {
    $selectedBadge = trim($_POST["selected_badge"] ?? "");

    if (preg_match($badgePattern, $selectedBadge)) {
        $result = $mydb->searchJailerByBadge($connobj, "jailer", $selectedBadge);

        if ($result && $result->num_rows == 1) {
            $row = $result->fetch_assoc();

            $originalBadge = $row["badge"];
            $photoName = basename($row["filename"]);

            foreach ($formData as $key => $value) {
                $formData[$key] = (string)$row[$key];
            }
        }
        else {
            $operationError = "Selected jailer was not found";
        }
    }
    else {
        $operationError = "Please select a valid badge number";
    }
}

// ---------- Delete ----------
if ($connobj && isset($_POST["delete_jailer"])) {
    $selectedBadge = trim($_POST["selected_badge"] ?? "");

    if (preg_match($badgePattern, $selectedBadge)) {
        $result = $mydb->searchJailerByBadge($connobj, "jailer", $selectedBadge);

        if ($result && $result->num_rows == 1) {
            if ($mydb->deleteJailerByBadge($connobj, "jailer", $selectedBadge)) {
                header("Location: ../jailer/jailerReg.php?deleted=1");
                exit;
            }
            else {
                $operationError = "Jailer deletion failed";
            }
        }
        else {
            $operationError = "Selected jailer was not found";
        }
    }
    else {
        $operationError = "Please select a badge number to delete";
    }
}

// ---------- Register / Update ----------
if (isset($_POST["Reg"])) {

    $selectedBadge = trim($_POST["selected_badge"] ?? "");
    $originalBadge = trim($_POST["original_badge"] ?? "");
    $isUpdate = ($originalBadge != "");

    $fullname   = trim($_POST["fullname"]   ?? "");
    $email      = trim($_POST["email"]      ?? "");
    $phone      = trim($_POST["phone"]      ?? "");
    $dob        = trim($_POST["dob"]        ?? "");
    $gender     = $_POST["gender"]          ?? "";
    $address    = trim($_POST["address"]    ?? "");
    $badge      = trim($_POST["badge"]      ?? "");
    $shift      = $_POST["shift"]           ?? "";
    $block      = $_POST["block"]           ?? "";
    $passcode   = $_POST["passcode"]        ?? "";
    $experience = trim($_POST["experience"] ?? "");
    $username   = trim($_POST["username"]   ?? "");
    $password   = $_POST["password"]        ?? "";
    $confirm    = $_POST["confirm"]         ?? "";
    $terms      = $_POST["terms"]           ?? "";

    $formData = [
        "fullname" => $fullname, "email" => $email, "phone" => $phone, "dob" => $dob,
        "gender" => $gender, "address" => $address, "badge" => $badge, "shift" => $shift,
        "block" => $block, "experience" => $experience, "username" => $username
    ];

    if (empty($fullname)) {
        $nameError = "Full Name cannot be empty.";
        $hasError = 1;
    } elseif (!preg_match("/^[A-Za-z ]+$/", $fullname) || strlen($fullname) > 100) {
        $nameError = "Full Name should contain only letters and spaces (max 100).";
        $hasError = 1;
    }

    if (empty($email)) {
        $emailError = "Email cannot be empty.";
        $hasError = 1;
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 100) {
        $emailError = "Enter a valid email address.";
        $hasError = 1;
    }

    if (empty($phone)) {
        $phoneError = "Phone Number cannot be empty.";
        $hasError = 1;
    } elseif (!preg_match("/^01[0-9]{9}$/", $phone)) {
        $phoneError = "Phone must be 11 digits starting with 01.";
        $hasError = 1;
    }

    if (empty($dob)) {
        $dobError = "Date of Birth is required.";
        $hasError = 1;
    } elseif (!preg_match("/^([0-9]{4})-([0-9]{2})-([0-9]{2})$/", $dob, $parts) ||
              !checkdate((int)$parts[2], (int)$parts[3], (int)$parts[1])) {
        $dobError = "Please enter a valid date of birth. YYYY-MM-DD";
        $hasError = 1;
    } elseif ($dob > date("Y-m-d")) {
        $dobError = "Date of birth cannot be in the future.";
        $hasError = 1;
    }

    if (!in_array($gender, ["male", "female", "other"], true)) {
        $genderError = "Please select a gender.";
        $hasError = 1;
    }

    if (empty($address)) {
        $addressError = "Address cannot be empty.";
        $hasError = 1;
    } elseif (strlen($address) < 10 || strlen($address) > 255) {
        $addressError = "Address must be 10 to 255 characters.";
        $hasError = 1;
    }

    if (empty($badge)) {
        $badgeError = "Badge Number cannot be empty.";
        $hasError = 1;
    } elseif (!preg_match($badgePattern, $badge)) {
        $badgeError = "Badge format must be JLR-2024-001.";
        $hasError = 1;
    }

    if (!in_array($shift, ["morning", "evening", "night"], true)) {
        $shiftError = "Please select a shift schedule.";
        $hasError = 1;
    }

    if (!in_array($block, ["block_a", "block_b", "block_c", "block_d"], true)) {
        $blockError = "Please select an assigned block.";
        $hasError = 1;
    }

    // On update, an empty passcode keeps the old one
    if (!$isUpdate || $passcode != "") {
        if ($passcode == "") {
            $passcodeError = "Security Passcode cannot be empty.";
            $hasError = 1;
        } elseif (strlen($passcode) < 6 || !preg_match("/[0-9]/", $passcode)) {
            $passcodeError = "Passcode must be 6+ characters with at least one number.";
            $hasError = 1;
        }
    }

    if ($experience === "") {
        $experienceError = "Years of Service cannot be empty.";
        $hasError = 1;
    } elseif (!ctype_digit($experience) || (int)$experience > 50) {
        $experienceError = "Years of Service must be a whole number between 0 and 50.";
        $hasError = 1;
    }

    if (empty($username)) {
        $usernameError = "Username cannot be empty.";
        $hasError = 1;
    } elseif (!preg_match("/^[A-Za-z0-9]{4,50}$/", $username)) {
        $usernameError = "Username must be 4 to 50 letters/numbers (no symbols).";
        $hasError = 1;
    }

    // On update, an empty password keeps the old one
    if (!$isUpdate || $password != "" || $confirm != "") {
        if ($password == "") {
            $passwordError = "Password cannot be empty.";
            $hasError = 1;
        } elseif (strlen($password) < 6) {
            $passwordError = "Password must be at least 6 characters.";
            $hasError = 1;
        } elseif (!preg_match("/[0-9]/", $password) || !preg_match("/[A-Za-z]/", $password)) {
            $passwordError = "Password must contain at least one letter and one number.";
            $hasError = 1;
        }

        if ($confirm == "") {
            $confirmError = "Confirm Password cannot be empty.";
            $hasError = 1;
        } elseif ($password !== $confirm) {
            $confirmError = "Passwords do not match.";
            $hasError = 1;
        }
    }

    // The saved extension comes from the file content, never from the user's file name
    $photoExtension = "";
    $uploadStatus = $_FILES["photo"]["error"] ?? UPLOAD_ERR_NO_FILE;

    if ($uploadStatus == UPLOAD_ERR_NO_FILE) {
        if (!$isUpdate) {
            $fileError = "Please upload a profile photo.";
            $hasError = 1;
        }
    } elseif ($uploadStatus != UPLOAD_ERR_OK) {
        $fileError = "File upload failed. The file may be too large.";
        $hasError = 1;
    } else {
        $allowed = ["image/jpeg" => "jpg", "image/png" => "png"];
        $fileType = mime_content_type($_FILES["photo"]["tmp_name"]);

        if (!isset($allowed[$fileType])) {
            $fileError = "Only JPG and PNG files are allowed.";
            $hasError = 1;
        } elseif ($_FILES["photo"]["size"] > 2 * 1024 * 1024) {
            $fileError = "File size must not exceed 2 MB.";
            $hasError = 1;
        } else {
            $photoExtension = $allowed[$fileType];
        }
    }

    if ($terms != "yes") {
        $termsError = "You must agree to the terms and conditions.";
        $hasError = 1;
    }

    if ($isUpdate && !preg_match($badgePattern, $originalBadge)) {
        $operationError = "Please load a jailer before updating";
        $hasError = 1;
    }

    if (empty($hasError) && $connobj) {
        $newFile = "";

        try {
            $existingRow = false;

            if ($isUpdate) {
                $result = $mydb->searchJailerByBadge($connobj, "jailer", $originalBadge);
                $existingRow = ($result && $result->num_rows == 1) ? $result->fetch_assoc() : false;

                if (!$existingRow) {
                    $operationError = "The selected jailer could not be found";
                    $hasError = 1;
                }
            }

            // Duplicate check (the record being updated does not count)
            if (empty($hasError)) {
                $dup = $mydb->getJailerByUsername($connobj, "jailer", $username)->fetch_assoc();
                if ($dup && $dup["badge"] !== $originalBadge) {
                    $usernameError = "This username is already taken.";
                    $hasError = 1;
                }

                $dup = $mydb->getJailerByEmail($connobj, "jailer", $email)->fetch_assoc();
                if ($dup && $dup["badge"] !== $originalBadge) {
                    $emailError = "This email is already registered.";
                    $hasError = 1;
                }

                $dup = $mydb->searchJailerByBadge($connobj, "jailer", $badge)->fetch_assoc();
                if ($dup && $dup["badge"] !== $originalBadge) {
                    $badgeError = "This badge number is already registered.";
                    $hasError = 1;
                }
            }

            $filename = $existingRow ? $existingRow["filename"] : "";

            if (empty($hasError) && $photoExtension != "") {
                $uploadFolder = __DIR__ . "/../uploads/";

                if (!is_dir($uploadFolder)) {
                    mkdir($uploadFolder, 0755, true);
                }

                $storedName = uniqid() . "." . $photoExtension;

                if (move_uploaded_file($_FILES["photo"]["tmp_name"], $uploadFolder . $storedName)) {
                    $newFile = $uploadFolder . $storedName;
                    $filename = "../uploads/" . $storedName;
                }
                else {
                    $fileError = "Could not save uploaded file.";
                    $hasError = 1;
                }
            }

            if (empty($hasError)) {
                $hashedPassword = ($password != "") ? password_hash($password, PASSWORD_DEFAULT) : $existingRow["password"];
                $hashedPasscode = ($passcode != "") ? password_hash($passcode, PASSWORD_DEFAULT) : $existingRow["passcode"];

                if ($isUpdate) {
                    $saved = $mydb->updateJailerByBadge(
                        $connobj, "jailer", $originalBadge, $fullname, $email, $phone, $dob, $gender,
                        $address, $badge, $shift, $block, $hashedPasscode, $experience, $username,
                        $hashedPassword, $filename
                    );
                }
                else {
                    $saved = $mydb->insertJailer(
                        $connobj, "jailer", $fullname, $email, $phone, $dob, $gender, $address,
                        $badge, $shift, $block, $hashedPasscode, $experience, $username,
                        $hashedPassword, $filename
                    );
                }

                if ($saved) {
                    $mydb->closeConn($connobj);
                    header("Location: ../jailer/" . ($isUpdate ? "jailerReg.php?success=1" : "submitJailer.php"));
                    exit;
                }

                $operationError = "Jailer information could not be saved";
                $hasError = 1;
            }
        }
        catch (mysqli_sql_exception $e) {
            $operationError = "Jailer information could not be saved";
            $hasError = 1;
        }

        // Remove the new photo if the record was not saved
        if (!empty($hasError) && $newFile != "" && is_file($newFile)) {
            unlink($newFile);
        }

        if ($existingRow ?? false) {
            $photoName = basename($existingRow["filename"]);
        }
    }
}

if ($connobj) {
    $jailerList = $mydb->getAllJailers($connobj, "jailer");
    $mydb->closeConn($connobj);
}

?>
