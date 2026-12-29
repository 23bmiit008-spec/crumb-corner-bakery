<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/db.php';

$error_msg = '';

if (isset($_POST['submit'])) {
    $fname = trim($_POST['fname'] ?? '');
    $lname = trim($_POST['lname'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $mono = trim($_POST['phone'] ?? '');
    $pass = $_POST['password'] ?? '';
    $c_pass = $_POST['cpassword'] ?? '';
    $address = trim($_POST['address'] ?? '');

    if ($pass !== $c_pass) {
        $error_msg = 'Passwords do not match!';
    } else {
        $hashed_pass = password_hash($pass, PASSWORD_DEFAULT);

        // Lowercase table name for Linux MySQL compatibility
        $sql = "INSERT INTO register (fname, lname, email, mono, pass, address) VALUES (?, ?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssssss", $fname, $lname, $email, $mono, $hashed_pass, $address);

        if ($stmt->execute()) {
            $_SESSION['name'] = $email;
            $stmt->close();
            $conn->close();
            header("Location: login.php");
            exit();
        } else {
            $error_msg = 'Registration failed. This email may already be registered.';
            error_log('Register error: ' . $stmt->error);
        }

        $stmt->close();
    }
}
$conn->close();
?>
<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <title>Register | Crumb Corner</title>
    <link rel="stylesheet" href="navbar.css" />
    <link rel="stylesheet" href="registerdesign.css" />
</head>

<body>
    <header class="header">
        <a href="home.php" class="logo">
            <img src="images/logo2.png" alt="Crumb Corner Logo">
        </a>
        <nav class="navbar">
            <a href="home.php#home">Home</a>
            <a href="home.php#categories">Categories</a>
            <a href="home.php#new-arrivals">New Arrivals</a>
            <a href="home.php#review">Review</a>
            <a href="home.php#about">About</a>
            <a href="home.php#contact">Contact</a>
        </nav>

        <div class="icons">
            <div class="search-icon"><i class="fa-solid fa-magnifying-glass"></i></div>
            <div class="cart-icon"><i class="fa-solid fa-cart-arrow-down"></i></div>
            <div class="menu-icon"><i class="fa-solid fa-bars"></i></div>
        </div>

        <div class="search-form">
            <input type="search" name="search" id="search-box" placeholder="search here...">
            <label for="search-box" class="fa-solid fa-magnifying-glass"></label>
        </div>
    </header>
    <div class="container">
        <div class="opacity">
            <h2>User Registration</h2>
            <?php if ($error_msg !== ''): ?>
                <p style="color:red; text-align:center;"><?= htmlspecialchars($error_msg) ?></p>
            <?php endif; ?>
            <form action="" method="post">
                <label for="fname">First Name:</label>
                <input type="text" id="fname" name="fname" placeholder="Enter first name" pattern="[A-Za-z\s]+" required>

                <label for="lname">Last Name:</label>
                <input type="text" id="lname" name="lname" placeholder="Enter last name" pattern="[A-Za-z\s]+" required>

                <label for="email">Email Address:</label>
                <input type="email" id="email" name="email" required placeholder="Enter E-mail address" />

                <label for="phone">Phone Number:</label>
                <input type="tel" id="phone" name="phone" pattern="[0-9]{10}" required placeholder="Enter mobile no" />

                <label for="address">Address:</label>
                <textarea id="address" name="address" rows="4" cols="50" placeholder="Enter your full address here..."
                    required></textarea>

                <label for="password">Create Password:</label>
                <input type="password" id="password" name="password" required placeholder="Enter password" />

                <label for="cpassword">Confirm Password:</label>
                <input type="password" id="cpassword" name="cpassword" required placeholder="Enter Confirm Password" />

                <div class="controal">
                    <button type="submit" name="submit">Register</button>
                    <button type="reset">Reset</button>
                </div>
                <br><a href="login.php">
                    <p style="color:red;">If already Registered ? Login</p>
                </a>
            </form>
        </div>
    </div>

    <script src="script.js"></script>
</body>

</html>
