<?php

session_start();

if (!isset($_SESSION["username"])) {
    header("Location: login.php");
    exit;
}

?>

<!DOCTYPE html>
<html>
    <head>
        <title>PCMS - Home</title>
        <link rel="stylesheet" href="../css/style.css">
    </head>

    <body>
        <header>
            <a href="../commonui/homepage.php">
                <img src="../images/logo.png" alt="PCMS Logo">
            </a>
            <h2 id="page-title">Prison Cell Management System</h2>
        </header>

        <hr>

        <h3>Navigation Menu</h3>

        <nav class="navbar">
            <a class="active" href="../commonui/homepage.php">Home</a>
            <a href="../control/logout.php">Logout</a>
        </nav>

        <hr>

        <h2>Welcome to the Prison Cell Management System</h2>

        <p>
            Welcome, <?php echo htmlspecialchars($_SESSION["fullname"]); ?>!
        </p>

        <p>
            Your Role: <?php echo htmlspecialchars($_SESSION["role"]); ?>
        </p>

        <p>
            The Prison Cell Management System (PCMS) is a web-based application designed to manage prison
            activities and information efficiently. The system aims to maintain organized records of
            prisoners, manage cell allocation, monitor medical services and handle visitor information.
        </p>

        <p>
            PCMS provides access for four categories of users: Admin, Jailer, Prison Doctor and Visitor
            Manager. Each user has different responsibilities and can access the relevant features of the
            system according to their role.
        </p>

        <hr>

        <fieldset>
            <legend>
                <h3>User Registration</h3>
            </legend>

            <p>
                Select the appropriate option for your role.
            </p>

            <?php if ($_SESSION["role"] == "Admin") { ?>

                <p>
                    <b>Admin:</b>
                    <a href="../admin/adminregistration.php">
                        Add or Manage Users
                    </a>
                </p>

            <?php } ?>

            <?php if ($_SESSION["role"] == "Jailer") { ?>

                <p>
                    <b>Jailer:</b>
                    <a href="../jailer/jailerReg.php">
                        Register as Jailer
                    </a>
                </p>

            <?php } ?>

            <?php if ($_SESSION["role"] == "Prison Doctor") { ?>

                <p>
                    <b>Patient:</b>
                    <a href="../doctor/paitientreg.php">
                        Register a Prisoner as Patient
                    </a>
                </p>

            <?php } ?>

            <?php if ($_SESSION["role"] == "Visitor Manager") { ?>

                <p>
                    <b>Visitor Manager:</b>
                    <a href="../visitor/visitor.php">
                        Register a Visitor
                    </a>
                </p>

            <?php } ?>

        </fieldset>

        <hr>

        <h3>About Our Services</h3>

        <ul>
            <li>
                <b>Prisoner Management:</b>
                Maintain organized records of prisoners, including personal
                details, crimes and sentence duration.
            </li>

            <li>
                <b>Cell Allocation:</b>
                Assign and transfer prisoners to appropriate cells.
            </li>

            <li>
                <b>Medical Services:</b>
                Maintain medical records, health checkups and prescription details.
            </li>

            <li>
                <b>Visitor Management:</b>
                Register visitors and manage requests for prisoner visits.
            </li>

            <li>
                <b>Security Logs:</b>
                Maintain records of system activities for security monitoring.
            </li>

            <li>
                <b>Staff Management:</b>
                Register and manage system users and prison staff.
            </li>
        </ul>

        <h3>Why Choose PCMS?</h3>

        <ol>
            <li>Role-based access for four different user categories</li>
            <li>Organized and centralized prison data management</li>
            <li>Improved monitoring of prison activities</li>
            <li>Efficient management of medical and visitor records</li>
            <li>A simple and user-friendly interface</li>
        </ol>

        <hr>

        <footer>
            <p>
                <b>Prison Cell Management System (PCMS)</b>
            </p>

            <p>
                Organized Records | Efficient Management | Secure Access
            </p>
        </footer>

        <div class="help-widget">
            <button type="button" class="help-button">
                Help
            </button>

            <div class="help-panel">
                <h3>PCMS Help</h3>
                <p>How can I use PCMS?</p>

                <ul>
                    <li>Log in using your registered username and password.</li>
                    <li>Your name and role will be displayed on the homepage.</li>
                    <li>Access the registration feature available for your role.</li>
                    <li>Click Logout to end your session.</li>
                </ul>
            </div>
        </div>

    </body>
</html>