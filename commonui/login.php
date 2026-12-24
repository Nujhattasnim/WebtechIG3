<?php include "../control/login_control.php"; ?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Login - Prison Cell Management System</title>

    <link rel="stylesheet" href="../CSS/login.css">
</head>

<body>

    <header class="main-header">
        <h1>Prison Cell Management System</h1>
        <h2>System Authentication Portal</h2>
    </header>

    <nav class="navbar">
        <ul class="nav-links">
            <li><a href="login.php">Login</a></li>
        </ul>
    </nav>

    <main class="container">

        <div class="form-container">

            <form id="loginForm" method="POST">

                <h2>User Login</h2>

                <div class="input-group">

                    <label for="role">Select User Role:</label>

                    <select id="role" name="role">

                        <option value="">-- Choose Role --</option>
                        <option value="admin">System Admin</option>
                        <option value="jailer">Jailer / Warden</option>
                        <option value="doctor">Prison Doctor</option>
                        <option value="visitor">Visitor Manager</option>

                    </select>

                    <span id="roleError" class="error-msg">
                        <?php echo $roleError; ?>
                    </span>

                </div>

                <div class="input-group">

                    <label for="username">Username / ID / Email:</label>

                    <input type="text" id="username" name="username">

                    <span id="usernameError" class="error-msg">
                        <?php echo $usernameError; ?>
                    </span>

                </div>

                <div class="input-group">

                    <label for="password">Password:</label>

                    <input type="password" id="password" name="password">

                    <span id="passwordError" class="error-msg">
                        <?php echo $passwordError; ?>
                    </span>

                </div>

                <div class="button-group">

                    <input type="submit" name="login"
                           value="Login" class="btn btn-primary">

                    <input type="submit" name="clear"
                           value="Clear" class="btn btn-secondary">

                </div>

                <div id="loginMessage"
                     style="margin-top: 15px; font-weight: bold; text-align: center;">
                </div>

            </form>

        </div>

    </main>

</body>
</html>