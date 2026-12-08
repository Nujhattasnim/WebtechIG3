
<?php include "../control/admin_registration_control.php"; ?>

<!DOCTYPE html>
<html>
    <head>
        <title>Admin Registration - PCMS</title>
        <link rel="stylesheet" href="../css/style.css">
        <script src="js/myJS.js" defer></script>
    </head>

    <body>

        <header>
            <a href="../commonui/homepage.html">
                <img src="../images/logo.png" alt="PCMS Logo">
            </a>
            <h2 id="page-title">Prison Cell Management System</h2>
        </header>

        <nav class="navbar">
            <a href="../commonui/homepage.html">Home</a>
            <a href="../commonui/login.html">Login</a>
        </nav>

        <h2>User Registration Form</h2>

        <form method="POST" enctype="multipart/form-data" onsubmit="return validateAdminForm()">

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
                                   placeholder="Enter employee username"
                                   oninput="validateSearchEmployee()">

                            <span id="searchEmployeeError"><?php echo $searchEmployeeError; ?></span>
                        </td>

                        <td>
                            <input type="button" value="Check User">
                        </td>
                    </tr>
                </table>
            </fieldset>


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
                                   oninput="validateUsername()">

                            <span id="usernameError"><?php echo $usernameError; ?></span>
                        </td>

                        <td>
                            <label for="user_email">Email Address:</label>
                        </td>

                        <td>
                            <input type="text" id="user_email" name="email"
                                   placeholder="example@gmail.com"
                                   oninput="validateEmail()">

                            <span id="emailError"><?php echo $emailError; ?></span>
                        </td>
                    </tr>

                    <tr>
                        <td>
                            <label for="user_pass">Password:</label>
                        </td>

                        <td>
                            <input type="password" id="user_pass" name="pass"
                                   placeholder="Enter password"
                                   oninput="validatePassword()">

                            <span id="passwordError"><?php echo $passwordError; ?></span>
                        </td>

                        <td>
                            <label for="confirm_password">Confirm Password:</label>
                        </td>

                        <td>
                            <input type="password" id="confirm_password"
                                   name="confirm_pass"
                                   placeholder="Re-enter password"
                                   oninput="validateConfirmPassword()">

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
                                   oninput="validateRole()">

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
                            <select id="status_options" name="account_status"
                                    onchange="validateStatus()">

                                <option value="active">Active</option>
                                <option value="suspended">Suspended</option>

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
                                   oninput="validateEmployeeID()">

                            <span id="employeeIdError"><?php echo $employeeIdError; ?></span>
                        </td>

                        <td>
                            <label for="department_options">Department:</label>
                        </td>

                        <td>
                            <select id="department_options" name="dept"
                                    onchange="validateDepartment()">

                                <option value="admin">Administration</option>
                                <option value="jailer">Jailer Operations</option>
                                <option value="doctor">Medical Center</option>
                                <option value="visitor">Visitor Management</option>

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
                                   oninput="validateDesignation()">

                            <span id="designationError"><?php echo $designationError; ?></span>
                        </td>

                        <td>
                            <label for="joining_date">Joining Date:</label>
                        </td>

                        <td>
                            <input type="text" id="joining_date" name="join_date"
                                   placeholder="dd/mm/yyyy"
                                   oninput="validateJoiningDate()">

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
                                   oninput="validateExperience()">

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
                                   oninput="validateStartTime()">

                            <span id="startTimeError"><?php echo $startTimeError; ?></span>

                            <label for="end_time">End:</label>

                            <input type="text" id="end_time" name="end_time"
                                   placeholder="HH:MM"
                                   oninput="validateEndTime()">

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
                                   oninput="validateName()">

                            <span id="nameError"><?php echo $nameError; ?></span>
                        </td>

                        <td>
                            <label for="user_phone">Phone Number:</label>
                        </td>

                        <td>
                            <input type="text" id="user_phone" name="phone"
                                   placeholder="01XXXXXXXXX"
                                   oninput="validatePhone()">

                            <span id="phoneError"><?php echo $phoneError; ?></span>
                        </td>
                    </tr>

                    <tr>
                        <td>Gender:</td>

                        <td>
                            <input type="radio" id="gender_m" name="gender"
                                   value="male"
                                   onchange="validateGender()">

                            <label for="gender_m">Male</label>

                            <input type="radio" id="gender_f" name="gender"
                                   value="female"
                                   onchange="validateGender()">

                            <label for="gender_f">Female</label>

                            <span id="genderError"><?php echo $genderError; ?></span>
                        </td>

                        <td>
                            <label for="date_of_birth">Date of Birth:</label>
                        </td>

                        <td>
                            <input type="text" id="date_of_birth" name="dob"
                                   placeholder="dd/mm/yyyy"
                                   oninput="validateDOB()">

                            <span id="dobError"><?php echo $dobError; ?></span>
                        </td>
                    </tr>

                    <tr>
                        <td>
                            <label for="address">Permanent Address:</label>
                        </td>

                        <td colspan="3">
                            <textarea id="address" name="addr" rows="3"
                                      placeholder="Enter permanent address"
                                      oninput="validateAddress()"></textarea>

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
                                   oninput="validateNID()">

                            <span id="nidError"><?php echo $nidError; ?></span>
                        </td>

                        <td>
                            <label for="identity_document">Identity Document:</label>
                        </td>

                        <td>
                            <input type="file" id="identity_document" name="id_doc"
                                   onchange="validateIdentityDocument()">

                            <span id="identityDocumentError"><?php echo $identityDocumentError; ?></span>
                        </td>
                    </tr>

                    <tr>
                        <td>
                            <label for="profile_photo">Profile Picture:</label>
                        </td>

                        <td>
                            <input type="file" id="profile_photo" name="pfp"
                                   onchange="validateProfilePhoto()">

                            <span id="profilePhotoError"><?php echo $profilePhotoError; ?></span>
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
                                   onchange="validateCreationDate()">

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
                                   name="info_verify" value="yes"
                                   onchange="validateConfirmation()">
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
                <input type="submit" name="clear" value="Clear Form"></input>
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
                    <li>Fill in the account information and select the appropriate role.</li>
                    <li>Enter the employee's employment and personal details.</li>
                    <li>Provide the identity details and upload the required documents.</li>
                    <li>Confirm that the information is accurate, then click Register User.</li>
                    <li>Click Clear Form to reset the fields.</li>
                    <li>Use Home or Login in the navigation bar to visit another page.</li>
                </ul>
            </div>
        </div>

    </body>
</html>