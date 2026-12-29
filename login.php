<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }

// Database connection
require_once __DIR__ . '/db.php';

$msg = "";

if (isset($_POST['login'])) {
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    // Fetch user from register table using prepared statement
    $stmt = $conn->prepare("SELECT email, fname, lname, pass FROM register WHERE email = ? LIMIT 1");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result && $result->num_rows === 1) {
        $row = $result->fetch_assoc();

        if (isset($row['pass']) && password_verify($password, $row['pass'])) {
            // Store email in session
            $_SESSION['user'] = $row['email'];
            $_SESSION['fname'] = $row['fname'];
            $_SESSION['lname'] = $row['lname'];

            // Check if the user exists in customers table
            $customer_stmt = $conn->prepare("SELECT id FROM customers WHERE email = ? LIMIT 1");
            $customer_stmt->bind_param("s", $email);
            $customer_stmt->execute();
            $customer_check = $customer_stmt->get_result();

            if ($customer_check && $customer_check->num_rows === 0) {
                // Insert user into customers table
                $fullName = $row['fname'] . " " . $row['lname'];
                $insert_stmt = $conn->prepare("INSERT INTO customers (name, email) VALUES (?, ?)");
                $insert_stmt->bind_param("ss", $fullName, $email);
                $insert_stmt->execute();
                $customer_id = $insert_stmt->insert_id;
                $insert_stmt->close();
            } else {
                $customer_result = $customer_check->fetch_assoc();
                $customer_id = $customer_result['id'];
            }
            $customer_stmt->close();
            $stmt->close();

            // Set session customer_id for later use
            $_SESSION['customer_id'] = $customer_id;

            header("Location: home.php");
            exit();
        } else {
            $msg = "Incorrect password!";
        }
    } else {
        $msg = "No account found with that email.";
    }
    if (isset($stmt) && $stmt) {
        $stmt->close();
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <style>
        :root {
            --main-color: #ff9aa2;
            --bg-gradient: linear-gradient(135deg, #ffd6d6, #ffb6c1);
            --card-bg: #fff3e8;
            --text-color: #5a3825;
            --hover-color: #ff8088;
        }

        body {
            background: var(--bg-gradient);
            font-family: "Poppins", sans-serif;
            color: var(--text-color);
            margin: 0;
            padding: 0;
        }

        .login-container {
            max-width: 400px;
            margin: 100px auto;
            background: var(--card-bg);
            padding: 40px 30px;
            border-radius: 16px;
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.1);
            text-align: center;
        }

        .logo {
            display: block;
            margin: 0 auto 25px auto;
            width: 120px;
            height: auto;
        }

        h2 {
            font-weight: 600;
            font-size: 1.3rem;
            color: var(--text-color);
            margin-bottom: 25px;
        }

        label {
            text-align: left;
            display: block;
            margin-bottom: 5px;
            font-size: 0.9rem;
            font-weight: 500;
        }

        input[type="email"],
        input[type="password"] {
            width: 100%;
            padding: 12px 14px;
            margin-bottom: 18px;
            border: 1px solid #e2bfb3;
            border-radius: 8px;
            background: #fff;
            font-size: 1rem;
            color: var(--text-color);
            box-sizing: border-box;
        }

        input[type="email"]:focus,
        input[type="password"]:focus {
            border-color: var(--main-color);
            box-shadow: 0 0 6px rgba(255, 154, 162, 0.5);
            outline: none;
        }

        button[type="submit"] {
            width: 100%;
            background-color: var(--main-color);
            color: white;
            padding: 12px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-size: 1rem;
            font-weight: 500;
            transition: background-color 0.3s ease, transform 0.1s ease;
        }

        button[type="submit"]:hover {
            background-color: var(--hover-color);
            transform: scale(1.02);
        }

        a {
            color: var(--main-color);
            text-decoration: none;
            font-weight: 500;
        }

        a:hover {
            color: var(--hover-color);
        }

        p {
            font-size: 0.9rem;
        }

        .footer {
            font-size: 0.8rem;
            color: #7a5e4b;
            margin-top: 20px;
        }
    </style>
    <meta charset="UTF-8">
    <title>Login | Crumb Corner</title>
    <!-- Your CSS styles remain unchanged -->
</head>

<body>
    <div class="login-container">
        <img src="images/logo2.png" alt="Crumb Corner Logo" class="logo">
        <h2>User Login</h2>
        <form method="POST">
            <label>Email:</label>
            <input type="email" name="email" placeholder="Enter your email" required>

            <label>Password:</label>
            <input type="password" name="password" placeholder="Enter your password" required>

            <button type="submit" name="login">Login</button>
        </form>

        <p style="color:red; text-align:center;"><?= $msg ?></p>
        <p>
            Don’t have an account? <a href="register.php">Sign Up</a><br>
            <a href="forget.php">Forgot Password?</a>
        </p>
        <div class="footer">© 2025 Crumb Corner Bakery</div>
    </div>
</body>

</html>