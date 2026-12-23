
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

    function checkLogin($conn, $table, $username, $password)
    {
        $sql = "SELECT * FROM $table WHERE username='$username'";

        $result = $conn->query($sql);

        if ($result && $result->num_rows == 1) {

            $row = $result->fetch_assoc();

            if (password_verify($password, $row["password"])) {
                return $row;
            }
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
}

?>