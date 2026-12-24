<?php
class mydb
{
    function openConn()
    {
        return new mysqli("localhost", "root", "", "jailer");
    }

    function insertAdmin($conn, $table, $username, $email, $password, $role, $status, $employeeId, $department, $designation,
                        $joiningDate, $experience, $startTime, $endTime, $name, $phone, $gender, $dob, $address, $nid,
                        $identityDocument, $profilePhoto, $creationDate)
    {
        $sql = "INSERT INTO $table (
            username, email, password, role, account_status,
            employee_id, department, designation, joining_date,
            experience, start_time, end_time, fullname, phone,
            gender, dob, address, nid, identity_document,
            profile_photo, account_creation_datetime
        )
        VALUES (
            '$username', '$email', '$password', '$role', '$status',
            '$employeeId', '$department', '$designation', '$joiningDate',
            '$experience', '$startTime', '$endTime', '$name', '$phone',
            '$gender', '$dob', '$address', '$nid', '$identityDocument',
            '$profilePhoto', '$creationDate'
        )";

        return $conn->query($sql);
    }

    function getAdminByEmployeeID($conn, $table, $employeeId)
    {
        $sql = "SELECT * FROM $table WHERE employee_id='$employeeId'";
        return $conn->query($sql);
    }

    function getAdminByUsername($conn, $table, $username)
    {
        $sql = "SELECT * FROM $table WHERE username='$username'";
        return $conn->query($sql);
    }

    function searchAdminByUsername($conn, $table, $username)
    {
        $sql = "SELECT
                    employee_id,
                    username,
                    fullname,
                    email,
                    role,
                    account_status,
                    department,
                    designation,
                    joining_date,
                    experience,
                    start_time,
                    end_time,
                    phone,
                    gender,
                    dob,
                    address,
                    nid,
                    identity_document,
                    profile_photo,
                    account_creation_datetime
                FROM $table
                WHERE username='$username'";

        return $conn->query($sql);
    }

    function getAllAdmins($conn, $table)
    {
        $sql = "SELECT employee_id, username FROM $table ORDER BY employee_id";
        return $conn->query($sql);
    }

    function checkLogin($conn, $table, $username, $password, $role)
    {
        $sql = "SELECT * FROM $table
                WHERE (username = ? OR employee_id = ? OR email = ?)
                AND role = ?
                AND account_status = 'active'";

        $stmt = $conn->prepare($sql);

        if ($stmt) {

            $stmt->bind_param("ssss", $username, $username, $username, $role);

            $stmt->execute();

            $result = $stmt->get_result();

            if ($result && $result->num_rows == 1) {

                $row = $result->fetch_assoc();

                if (password_verify($password, $row["password"])) {
                    $stmt->close();
                    return $row;
                }
            }

            $stmt->close();
        }

        return false;
    }

    function updateAdminByEmployeeID($conn, $table, $oldEmployeeId, $username, $email, $password, $role, $status, $employeeId, $department, $designation,
                                    $joiningDate, $experience, $startTime, $endTime, $name, $phone, $gender, $dob, $address, $nid,
                                    $identityDocument, $profilePhoto, $creationDate)
    {
        $sql = "UPDATE $table SET
            username='$username',
            email='$email',
            password='$password',
            role='$role',
            account_status='$status',
            employee_id='$employeeId',
            department='$department',
            designation='$designation',
            joining_date='$joiningDate',
            experience='$experience',
            start_time='$startTime',
            end_time='$endTime',
            fullname='$name',
            phone='$phone',
            gender='$gender',
            dob='$dob',
            address='$address',
            nid='$nid',
            identity_document='$identityDocument',
            profile_photo='$profilePhoto',
            account_creation_datetime='$creationDate'
            WHERE employee_id='$oldEmployeeId'";

        return $conn->query($sql);
    }

    function deleteAdminByEmployeeID($conn, $table, $employeeId)
    {
        $sql = "DELETE FROM $table WHERE employee_id='$employeeId'";
        return $conn->query($sql);
    }

    function closeConn($conn)
    {
        $conn->close();
    }

    // ---------------- Jailer functions ----------------

    function insertJailer($conn, $table, $fullname, $email, $phone, $dob, $gender, $address, $badge, $shift, $block,
                        $passcode, $experience, $username, $password, $filename)
    {
        $sql = "INSERT INTO $table (
            fullname, email, phone, dob, gender, address, badge,
            shift, block, passcode, experience, username, password, filename
        )
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssssssssssisss", $fullname, $email, $phone, $dob, $gender, $address, $badge,
                          $shift, $block, $passcode, $experience, $username, $password, $filename);
        return $stmt->execute();
    }

    function getAllJailers($conn, $table)
    {
        $sql = "SELECT badge, username FROM $table ORDER BY badge";
        return $conn->query($sql);
    }

    function searchJailerByBadge($conn, $table, $badge)
    {
        $stmt = $conn->prepare("SELECT * FROM $table WHERE badge = ?");
        $stmt->bind_param("s", $badge);
        $stmt->execute();
        return $stmt->get_result();
    }

    function getJailerByUsername($conn, $table, $username)
    {
        $stmt = $conn->prepare("SELECT * FROM $table WHERE username = ?");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        return $stmt->get_result();
    }

    function getJailerByEmail($conn, $table, $email)
    {
        $stmt = $conn->prepare("SELECT * FROM $table WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        return $stmt->get_result();
    }

    // Search by username or badge number; password and passcode are not selected
    function searchJailer($conn, $table, $searchkey)
    {
        $sql = "SELECT fullname, email, phone, dob, gender, address, badge,
                       shift, block, experience, username, filename
                FROM $table
                WHERE username = ? OR badge = ?";

        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ss", $searchkey, $searchkey);
        $stmt->execute();
        return $stmt->get_result();
    }

    function updateJailerByBadge($conn, $table, $oldBadge, $fullname, $email, $phone, $dob, $gender, $address, $badge,
                                $shift, $block, $passcode, $experience, $username, $password, $filename)
    {
        $sql = "UPDATE $table SET
            fullname = ?, email = ?, phone = ?, dob = ?, gender = ?, address = ?, badge = ?,
            shift = ?, block = ?, passcode = ?, experience = ?, username = ?, password = ?, filename = ?
            WHERE badge = ?";

        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssssssssssissss", $fullname, $email, $phone, $dob, $gender, $address, $badge,
                          $shift, $block, $passcode, $experience, $username, $password, $filename, $oldBadge);
        return $stmt->execute();
    }

    function deleteJailerByBadge($conn, $table, $badge)
    {
        $stmt = $conn->prepare("DELETE FROM $table WHERE badge = ?");
        $stmt->bind_param("s", $badge);
        return $stmt->execute();
    }

    // Jailer login: username, badge number or email
    function checkJailerLogin($conn, $table, $username, $password)
    {
        $stmt = $conn->prepare("SELECT * FROM $table WHERE username = ? OR badge = ? OR email = ?");
        $stmt->bind_param("sss", $username, $username, $username);
        $stmt->execute();
        $row = $stmt->get_result()->fetch_assoc();
        $stmt->close();

        if ($row && password_verify($password, $row["password"])) {
            // login.php expects these two values
            $row["employee_id"] = $row["badge"];
            $row["role"] = "Jailer";
            return $row;
        }

        return false;
    }
}

?>
