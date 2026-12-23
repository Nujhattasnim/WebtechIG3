<?php

session_start();

if (!isset($_SESSION["username"])) {
    header("Location: ../commonui/login.php");
    exit;
}

if ($_SESSION["role"] != "Admin") {
    header("Location: ../commonui/homepage.php");
    exit;
}

include "../control/admin_registration_control.php";

?>

<!DOCTYPE html>
<html>
    <head>
        <title>Admin Registration - PCMS</title>
        <link rel="stylesheet" href="../css/style.css">
        <script src="js/myJS.js"></script>
    </head>

    <body>

        <header>
            <a href="../commonui/homepage.php">
                <img src="../images/logo.png" alt="PCMS Logo">
            </a>
            <h2 id="page-title">Prison Cell Management System</h2>
        </header>

        <nav class="navbar">
            <a href="../commonui/homepage.php">Home</a>
            <a href="../control/logout.php">Logout</a>
        </nav>

        <h2>User Registration Form</h2>

        <?php if (!empty($successMessage)) { echo "<p>" . htmlspecialchars($successMessage) . "</p>"; } ?>
        <?php if (!empty($operationError)) { echo "<p>" . htmlspecialchars($operationError) . "</p>"; } ?>

        <form method="POST" enctype="multipart/form-data">

            <fieldset>
                <legend>Existing User Verification</legend>

                <table>
                    <tr>
                        <td>
                            <label for="search_employee">Search Existing User:</label>
                        </td>

                        <td>
                            <input type="search" id="search_employee"
                                   name="search_emp"
                                   placeholder="Enter employee username">

                            <span id="searchEmployeeError"><?php echo $searchEmployeeError; ?></span>
                        </td>

                        <td>
                            <input type="button" value="Check User" onclick="searchAdmin()">
                            <span id="searchResult"></span>
                        </td>
                    </tr>
                    <tr>
                        <td>
                            <label for="selected_employee_id">Select Employee ID:</label>
                        </td>
                        <td>
                            <select id="selected_employee_id" name="selected_employee_id">
                                <option value="">Select Employee ID</option>
                                <?php
                                if ($adminList) {
                                    while ($admin = $adminList->fetch_assoc()) {
                                        $selectedOption = ($selectedEmployeeID == $admin["employee_id"]) ? "selected" : "";
                                        echo "<option value=\"" . htmlspecialchars($admin["employee_id"]) . "\" $selectedOption>" .
                                             htmlspecialchars($admin["employee_id"]) . "</option>";
                                    }
                                }
                                ?>
                            </select>
                        </td>
                        <td>
                            <input type="submit" name="load_user" value="Load User" formnovalidate>
                        </td>
                    </tr>
                </table>
            </fieldset>

            <input type="hidden" name="original_employee_id" value="<?php echo htmlspecialchars($selectedEmployeeID, ENT_QUOTES); ?>">

            <fieldset>
                <legend>Account Information</legend>

                <table>
                    <tr>
                        <td>
                            <label for="user_name">Username:</label>
                        </td>

                        <td>
                            <input type="text" id="user_name" name="user"
                                   placeholder="Enter username"
                                   value="<?php echo htmlspecialchars($formData["username"], ENT_QUOTES); ?>">

                            <span id="usernameError"><?php echo $usernameError; ?></span>
                        </td>

                        <td>
                            <label for="user_email">Email Address:</label>
                        </td>

                        <td>
                            <input type="text" id="user_email" name="email"
                                   placeholder="example@gmail.com"
                                   value="<?php echo htmlspecialchars($formData["email"], ENT_QUOTES); ?>">

                            <span id="emailError"><?php echo $emailError; ?></span>
                        </td>
                    </tr>

                    <tr>
                        <td>
                            <label for="user_pass">Password:</label>
                        </td>

                        <td>
                            <input type="password" id="user_pass" name="pass"
                                   placeholder="Enter password">

                            <span id="passwordError"><?php echo $passwordError; ?></span>
                        </td>

                        <td>
                            <label for="confirm_password">Confirm Password:</label>
                        </td>

                        <td>
                            <input type="password" id="confirm_password"
                                   name="confirm_pass"
                                   placeholder="Re-enter password">

                            <span id="confirmPasswordError"><?php echo $confirmPasswordError; ?></span>
                        </td>
                    </tr>

                    <tr>
                        <td>
                            <label for="user_role">User Role:</label>
                        </td>

                        <td>
                            <input type="text" id="user_role" name="user_role"
                                   list="role_options"
                                   placeholder="Select user role"
                                   value="<?php echo htmlspecialchars($formData["role"], ENT_QUOTES); ?>">

                            <datalist id="role_options">
                                <option value="Admin">
                                <option value="Jailer">
                                <option value="Prison Doctor">
                                <option value="Visitor Manager">
                            </datalist>

                            <span id="roleError"><?php echo $roleError; ?></span>
                        </td>

                        <td>
                            <label for="status_options">Account Status:</label>
                        </td>

                        <td>
                            <select id="status_options" name="account_status">

                                <option value="active" <?php echo ($formData["status"] == "active") ? "selected" : ""; ?>>Active</option>
                                <option value="suspended" <?php echo ($formData["status"] == "suspended") ? "selected" : ""; ?>>Suspended</option>

                            </select>

                            <span id="statusError"><?php echo $statusError; ?></span>
                        </td>
                    </tr>
                </table>
            </fieldset>

            <fieldset>
                <legend>Employment Information</legend>

                <table>
                    <tr>
                        <td>
                            <label for="employee_id">Employee ID:</label>
                        </td>

                        <td>
                            <input type="text" id="employee_id" name="emp_id"
                                   placeholder="Enter employee ID"
                                   value="<?php echo htmlspecialchars($formData["employeeId"], ENT_QUOTES); ?>">

                            <span id="employeeIdError"><?php echo $employeeIdError; ?></span>
                        </td>

                        <td>
                            <label for="department_options">Department:</label>
                        </td>

                        <td>
                            <select id="department_options" name="dept">

                                <option value="admin" <?php echo ($formData["department"] == "admin") ? "selected" : ""; ?>>Administration</option>
                                <option value="jailer" <?php echo ($formData["department"] == "jailer") ? "selected" : ""; ?>>Jailer Operations</option>
                                <option value="doctor" <?php echo ($formData["department"] == "doctor") ? "selected" : ""; ?>>Medical Center</option>
                                <option value="visitor" <?php echo ($formData["department"] == "visitor") ? "selected" : ""; ?>>Visitor Management</option>

                            </select>

                            <span id="departmentError"><?php echo $departmentError; ?></span>
                        </td>
                    </tr>

                    <tr>
                        <td>
                            <label for="designation">Designation:</label>
                        </td>

                        <td>
                            <input type="text" id="designation" name="desig"
                                   placeholder="Enter designation"
                                   value="<?php echo htmlspecialchars($formData["designation"], ENT_QUOTES); ?>">

                            <span id="designationError"><?php echo $designationError; ?></span>
                        </td>

                        <td>
                            <label for="joining_date">Joining Date:</label>
                        </td>

                        <td>
                            <input type="text" id="joining_date" name="join_date"
                                   placeholder="dd/mm/yyyy"
                                   value="<?php echo htmlspecialchars($formData["joiningDate"], ENT_QUOTES); ?>">

                            <span id="joiningDateError"><?php echo $joiningDateError; ?></span>
                        </td>
                    </tr>

                    <tr>
                        <td>
                            <label for="experience">Work Experience:</label>
                        </td>

                        <td>
                            <input type="text" id="experience" name="exp"
                                   list="experience_options"
                                   placeholder="Select work experience"
                                   value="<?php echo htmlspecialchars($formData["experience"], ENT_QUOTES); ?>">

                            <datalist id="experience_options">
                                <option value="Less than 1 Year">
                                <option value="1-3 Years">
                                <option value="4-6 Years">
                                <option value="7 or More Years">
                            </datalist>

                            <span id="experienceError"><?php echo $experienceError; ?></span>
                        </td>
                    </tr>

                    <tr>
                        <td>Working Hours:</td>

                        <td>
                            <label for="start_time">Start:</label>

                            <input type="text" id="start_time" name="start_time"
                                   placeholder="HH:MM"
                                   value="<?php echo htmlspecialchars($formData["startTime"], ENT_QUOTES); ?>">

                            <span id="startTimeError"><?php echo $startTimeError; ?></span>

                            <label for="end_time">End:</label>

                            <input type="text" id="end_time" name="end_time"
                                   placeholder="HH:MM"
                                   value="<?php echo htmlspecialchars($formData["endTime"], ENT_QUOTES); ?>">

                            <span id="endTimeError"><?php echo $endTimeError; ?></span>
                        </td>
                    </tr>
                </table>
            </fieldset>

            <fieldset>
                <legend>Personal and Contact Details</legend>

                <table>
                    <tr>
                        <td>
                            <label for="fullname">Full Name:</label>
                        </td>

                        <td>
                            <input type="text" id="fullname" name="name"
                                   placeholder="Enter full name"
                                   value="<?php echo htmlspecialchars($formData["name"], ENT_QUOTES); ?>">

                            <span id="nameError"><?php echo $nameError; ?></span>
                        </td>

                        <td>
                            <label for="user_phone">Phone Number:</label>
                        </td>

                        <td>
                            <input type="text" id="user_phone" name="phone"
                                   placeholder="01XXXXXXXXX"
                                   value="<?php echo htmlspecialchars($formData["phone"], ENT_QUOTES); ?>">

                            <span id="phoneError"><?php echo $phoneError; ?></span>
                        </td>
                    </tr>

                    <tr>
                        <td>Gender:</td>

                        <td>
                            <input type="radio" id="gender_m" name="gender"
                                   value="male"
                                   <?php echo ($formData["gender"] == "male") ? "checked" : ""; ?>>

                            <label for="gender_m">Male</label>

                            <input type="radio" id="gender_f" name="gender"
                                   value="female"
                                   <?php echo ($formData["gender"] == "female") ? "checked" : ""; ?>>

                            <label for="gender_f">Female</label>

                            <span id="genderError"><?php echo $genderError; ?></span>
                        </td>

                        <td>
                            <label for="date_of_birth">Date of Birth:</label>
                        </td>

                        <td>
                            <input type="text" id="date_of_birth" name="dob"
                                   placeholder="dd/mm/yyyy"
                                   value="<?php echo htmlspecialchars($formData["dob"], ENT_QUOTES); ?>">

                            <span id="dobError"><?php echo $dobError; ?></span>
                        </td>
                    </tr>

                    <tr>
                        <td>
                            <label for="address">Permanent Address:</label>
                        </td>

                        <td colspan="3">
                            <textarea id="address" name="addr" rows="3"
                                      placeholder="Enter permanent address"><?php echo htmlspecialchars($formData["address"]); ?></textarea>

                            <span id="addressError"><?php echo $addressError; ?></span>
                        </td>
                    </tr>
                </table>
            </fieldset>

            <fieldset>
                <legend>Identity and Account Verification</legend>

                <table>
                    <tr>
                        <td>
                            <label for="identity_number">NID Number:</label>
                        </td>

                        <td>
                            <input type="text" id="identity_number" name="nid"
                                   placeholder="Enter NID number"
                                   value="<?php echo htmlspecialchars($formData["nid"], ENT_QUOTES); ?>">

                            <span id="nidError"><?php echo $nidError; ?></span>
                        </td>

                        <td>
                            <label for="identity_document">Identity Document:</label>
                        </td>

                        <td>
                            <input type="file" id="identity_document" name="id_doc">

                            <span id="identityDocumentError"><?php echo $identityDocumentError; ?></span>
                            <?php if ($identityName != "") { echo "<p>Current document: " . htmlspecialchars($identityName) . "</p>"; } ?>
                        </td>
                    </tr>

                    <tr>
                        <td>
                            <label for="profile_photo">Profile Picture:</label>
                        </td>

                        <td>
                            <input type="file" id="profile_photo" name="pfp">

                            <span id="profilePhotoError"><?php echo $profilePhotoError; ?></span>
                            <?php if ($photoName != "") { echo "<p>Current photo: " . htmlspecialchars($photoName) . "</p>"; } ?>
                        </td>

                        <td>
                            <label for="account_creation_datetime">
                                Account Creation Date and Time:
                            </label>
                        </td>

                        <td>
                            <input type="datetime-local"
                                   id="account_creation_datetime"
                                   name="creation_datetime"
                                   value="<?php echo htmlspecialchars($formData["creationDate"], ENT_QUOTES); ?>">

                            <span id="creationDateError"><?php echo $creationDateError; ?></span>
                        </td>
                    </tr>
                </table>
            </fieldset>

            <fieldset>
                <legend>Confirmation</legend>

                <table>
                    <tr>
                        <td>
                            <input type="checkbox" id="information_verified"
                                   name="info_verify" value="yes">
                        </td>

                        <td>
                            <label for="information_verified">
                                I confirm that all the information provided in this form is accurate.
                            </label>

                            <span id="confirmationError"><?php echo $confirmationError; ?></span>
                        </td>
                    </tr>
                </table>
            </fieldset>

            <div class="form-buttons">
                <input type="submit" name="register" value="Register User">
                <input type="submit" name="delete_user" value="Delete User" formnovalidate onclick="return confirm('Are you sure you want to delete the selected user?')">
                <input type="submit" name="clear" value="Clear Form" formnovalidate>
            </div>

        </form>

        <footer>
            <p><b>Prison Cell Management System (PCMS)</b></p>
            <p>Organized Records | Efficient Management | Secure Access</p>
        </footer>

        <div class="help-widget">
            <button type="button" class="help-button">
                Help
            </button>

            <div class="help-panel">
                <h3>PCMS Help</h3>
                <p>How can I use this page?</p>

                <ul>
                    <li>Enter the existing user's username to check their details.</li>
                    <li>Select an employee ID from the dropdown and click Load User to display the user's information.</li>
                    <li>Update the information and click Register User to save the changes.</li>
                    <li>Select an employee ID and click Delete User to remove that user.</li>
                    <li>Click Clear Form to reset the fields.</li>
                    <li>Use Home or Logout in the navigation bar to visit another page.</li>
                </ul>
            </div>
        </div>

    </body>
</html>