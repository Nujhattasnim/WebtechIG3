<?php

session_start();

if (!isset($_SESSION["username"])) {
    header("Location: ../commonui/login.php");
    exit;
}

if (!in_array($_SESSION["role"], ["Admin", "Jailer"])) {
    header("Location: ../commonui/homepage.php");
    exit;
}

include "../control/JailerReg_control.php";

?>

<!DOCTYPE html>
<html>
    <head>
        <title>Jailer Registration - PCMS</title>
        <link rel="stylesheet" href="../css/style.css">
        <link rel="stylesheet" href="../css/jailer_style.css">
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

        <h2>Jailer / Warden Registration</h2>

        <?php if (!empty($successMessage)) { echo "<p>" . htmlspecialchars($successMessage) . "</p>"; } ?>
        <?php if (!empty($operationError)) { echo "<p>" . htmlspecialchars($operationError) . "</p>"; } ?>

        <form method="POST" enctype="multipart/form-data" onsubmit="return validateJailerForm(event)">

            <!-- Pressing Enter in a text box uses this button, so it saves instead of loading -->
            <input type="submit" name="Reg" value="Register" tabindex="-1" aria-hidden="true"
                   style="position:absolute; left:-9999px;">

            <fieldset>
                <legend>Existing Jailer Verification</legend>

                <table>
                    <tr>
                        <td><label for="search_jailer">Search Existing Jailer:</label></td>
                        <td>
                            <input type="search" id="search_jailer" name="search_jailer"
                                   placeholder="Username or Badge Number"
                                   onkeydown="if (event.key === 'Enter') { event.preventDefault(); searchJailer(); }">
                            <span id="searchJailerError"></span>
                        </td>
                        <td>
                            <input type="button" value="Check Jailer" onclick="searchJailer()">
                            <span id="searchResult"></span>
                        </td>
                    </tr>
                    <tr>
                        <td><label for="selected_badge">Select Badge Number:</label></td>
                        <td>
                            <select id="selected_badge" name="selected_badge">
                                <option value="">Select Badge Number</option>
                                <?php
                                if ($jailerList) {
                                    while ($jailer = $jailerList->fetch_assoc()) {
                                        $selectedOption = ($selectedBadge == $jailer["badge"]) ? "selected" : "";
                                        echo "<option value=\"" . htmlspecialchars($jailer["badge"]) . "\" $selectedOption>" .
                                             htmlspecialchars($jailer["badge"]) . "</option>";
                                    }
                                }
                                ?>
                            </select>
                        </td>
                        <td><input type="submit" name="load_jailer" value="Load Jailer" formnovalidate></td>
                    </tr>
                </table>
            </fieldset>

            <input type="hidden" id="original_badge" name="original_badge"
                   value="<?php echo htmlspecialchars($originalBadge, ENT_QUOTES); ?>">

            <fieldset>
                <legend>Personal Information</legend>

                <table cellpadding="6">
                    <tr>
                        <td><label for="fullname">Full Name:</label></td>
                        <td>
                            <input type="text" id="fullname" name="fullname" placeholder="Enter full name"
                                   value="<?php echo htmlspecialchars($formData["fullname"], ENT_QUOTES); ?>">
                            <span id="nameError" class="error-text"><?php echo $nameError; ?></span>
                        </td>
                    </tr>
                    <tr>
                        <td><label for="email">Email:</label></td>
                        <td>
                            <input type="text" id="email" name="email" placeholder="example@prison.gov"
                                   value="<?php echo htmlspecialchars($formData["email"], ENT_QUOTES); ?>">
                            <span id="emailError" class="error-text"><?php echo $emailError; ?></span>
                        </td>
                    </tr>
                    <tr>
                        <td><label for="phone">Phone Number:</label></td>
                        <td>
                            <input type="text" id="phone" name="phone" placeholder="01XXXXXXXXX"
                                   value="<?php echo htmlspecialchars($formData["phone"], ENT_QUOTES); ?>">
                            <span id="phoneError" class="error-text"><?php echo $phoneError; ?></span>
                        </td>
                    </tr>
                    <tr>
                        <td><label for="dob">Date of Birth:</label></td>
                        <td>
                            <input type="text" id="dob" name="dob" placeholder="YYYY-MM-DD"
                                   value="<?php echo htmlspecialchars($formData["dob"], ENT_QUOTES); ?>">
                            <span id="dobError" class="error-text"><?php echo $dobError; ?></span>
                        </td>
                    </tr>
                    <tr>
                        <td>Gender:</td>
                        <td>
                            <input type="radio" id="male" name="gender" value="male"
                                   <?php echo ($formData["gender"] == "male") ? "checked" : ""; ?>>
                            <label for="male">Male</label>
                            <input type="radio" id="female" name="gender" value="female"
                                   <?php echo ($formData["gender"] == "female") ? "checked" : ""; ?>>
                            <label for="female">Female</label>
                            <input type="radio" id="other" name="gender" value="other"
                                   <?php echo ($formData["gender"] == "other") ? "checked" : ""; ?>>
                            <label for="other">Other</label>
                            <span id="genderError" class="error-text"><?php echo $genderError; ?></span>
                        </td>
                    </tr>
                    <tr>
                        <td><label for="address">Address:</label></td>
                        <td>
                            <textarea id="address" name="address" rows="3" cols="30"
                                      placeholder="Enter address"><?php echo htmlspecialchars($formData["address"]); ?></textarea>
                            <span id="addressError" class="error-text"><?php echo $addressError; ?></span>
                        </td>
                    </tr>
                    <tr>
                        <td><label for="photo">Profile Photo:</label></td>
                        <td>
                            <input type="file" id="photo" name="photo" accept="image/jpeg,image/png">
                            <span id="fileError" class="error-text"><?php echo $fileError; ?></span>
                            <p id="currentPhoto"><?php if ($photoName != "") { echo "Current photo: " . htmlspecialchars($photoName); } ?></p>
                        </td>
                    </tr>
                </table>
            </fieldset>

            <fieldset>
                <legend>Jailer Official Information (Unique Inputs)</legend>

                <table cellpadding="6">
                    <tr>
                        <td><label for="badge">Badge Number:</label></td>
                        <td>
                            <input type="text" id="badge" name="badge" placeholder="e.g., JLR-2024-001"
                                   value="<?php echo htmlspecialchars($formData["badge"], ENT_QUOTES); ?>">
                            <span id="badgeError" class="error-text"><?php echo $badgeError; ?></span>
                        </td>
                    </tr>
                    <tr>
                        <td><label for="shift">Shift Schedule:</label></td>
                        <td>
                            <select id="shift" name="shift">
                                <option value="">-- Select Shift --</option>
                                <option value="morning" <?php echo ($formData["shift"] == "morning") ? "selected" : ""; ?>>Morning (6AM - 2PM)</option>
                                <option value="evening" <?php echo ($formData["shift"] == "evening") ? "selected" : ""; ?>>Evening (2PM - 10PM)</option>
                                <option value="night" <?php echo ($formData["shift"] == "night") ? "selected" : ""; ?>>Night (10PM - 6AM)</option>
                            </select>
                            <span id="shiftError" class="error-text"><?php echo $shiftError; ?></span>
                        </td>
                    </tr>
                    <tr>
                        <td><label for="block">Assigned Block / Wing:</label></td>
                        <td>
                            <select id="block" name="block">
                                <option value="">-- Select Block --</option>
                                <option value="block_a" <?php echo ($formData["block"] == "block_a") ? "selected" : ""; ?>>Block A - High Security</option>
                                <option value="block_b" <?php echo ($formData["block"] == "block_b") ? "selected" : ""; ?>>Block B - Medium Security</option>
                                <option value="block_c" <?php echo ($formData["block"] == "block_c") ? "selected" : ""; ?>>Block C - Low Security</option>
                                <option value="block_d" <?php echo ($formData["block"] == "block_d") ? "selected" : ""; ?>>Block D - Medical Wing</option>
                            </select>
                            <span id="blockError" class="error-text"><?php echo $blockError; ?></span>
                        </td>
                    </tr>
                    <tr>
                        <td><label for="passcode">Security Passcode:</label></td>
                        <td>
                            <input type="password" id="passcode" name="passcode" placeholder="Enter secure passcode">
                            <span id="passcodeError" class="error-text"><?php echo $passcodeError; ?></span>
                        </td>
                    </tr>
                    <tr>
                        <td><label for="experience">Years of Service:</label></td>
                        <td>
                            <input type="number" id="experience" name="experience" min="0" max="50" placeholder="e.g., 5"
                                   value="<?php echo htmlspecialchars($formData["experience"], ENT_QUOTES); ?>">
                            <span id="experienceError" class="error-text"><?php echo $experienceError; ?></span>
                        </td>
                    </tr>
                </table>
            </fieldset>

            <fieldset>
                <legend>Account Credentials</legend>

                <table>
                    <tr>
                        <td><label for="username">Username:</label></td>
                        <td>
                            <input type="text" id="username" name="username" placeholder="Choose a username"
                                   value="<?php echo htmlspecialchars($formData["username"], ENT_QUOTES); ?>">
                            <span id="usernameError" class="error-text"><?php echo $usernameError; ?></span>
                        </td>
                    </tr>
                    <tr>
                        <td><label for="password">Password:</label></td>
                        <td>
                            <input type="password" id="password" name="password" placeholder="Enter password">
                            <span id="passwordError" class="error-text"><?php echo $passwordError; ?></span>
                        </td>
                    </tr>
                    <tr>
                        <td><label for="confirm">Confirm Password:</label></td>
                        <td>
                            <input type="password" id="confirm" name="confirm" placeholder="Re-enter password">
                            <span id="confirmError" class="error-text"><?php echo $confirmError; ?></span>
                        </td>
                    </tr>
                </table>
            </fieldset>

            <fieldset>
                <legend>Confirmation</legend>
                <input type="checkbox" id="terms" name="terms" value="yes">
                <label for="terms">I agree to the terms and conditions of the Prison Department.</label>
                <span id="termsError" class="error-text"><?php echo $termsError; ?></span>
            </fieldset>

            <div class="form-buttons">
                <input type="submit" name="Reg" value="Register Jailer">
                <input type="submit" name="delete_jailer" value="Delete Jailer" formnovalidate onclick="return window.confirm('Are you sure you want to delete the selected jailer?')">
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
                    <li>Enter a jailer's username or badge number and click Check Jailer.</li>
                    <li>Or select a badge number and click Load Jailer.</li>
                    <li>Update the information and click Register Jailer to save the changes.</li>
                    <li>Leave password, passcode and photo empty to keep the old ones.</li>
                    <li>Select a badge number and click Delete Jailer to remove that jailer.</li>
                    <li>Click Clear Form to reset the fields.</li>
                </ul>
            </div>
        </div>

    </body>
</html>
