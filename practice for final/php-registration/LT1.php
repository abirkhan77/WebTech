<?php
// Initialize variables
$name = $email = "";
$errors = [];
$success = false;

// Function to sanitize input
function sanitize($data) {
    return htmlspecialchars(stripslashes(trim($data)));
}

// Form submission check
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Get raw inputs
    $name = $_POST["name"] ?? "";
    $email = $_POST["email"] ?? "";
    $password = $_POST["password"] ?? "";
    $confirm_password = $_POST["confirm_password"] ?? "";

    // 3a) Check all fields are filled
    if (empty($name) || empty($email) || empty($password) || empty($confirm_password)) {
        $errors[] = "All fields are required.";
    }

    // 3b) Validate email format
    if (!empty($email) && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Invalid email format.";
    }

    // 3c) Check password match
    if ($password !== $confirm_password) {
        $errors[] = "Passwords do not match.";
    }

    // 4) If no errors
    if (empty($errors)) {
        // 4a) Sanitize input data
        $name = sanitize($name);
        $email = sanitize($email);
        $success = true;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>PHP Registration Form</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f4f4;
        }
        .container {
            width: 400px;
            background: #fff;
            padding: 20px;
            margin: 60px auto;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        h2 {
            text-align: center;
        }
        input {
            width: 100%;
            padding: 8px;
            margin: 8px 0;
        }
        button {
            width: 100%;
            padding: 10px;
            background: #28a745;
            color: white;
            border: none;
            cursor: pointer;
        }
        button:hover {
            background: #218838;
        }
        .error {
            background: #f8d7da;
            color: #721c24;
            padding: 10px;
            margin-bottom: 10px;
            border-radius: 5px;
        }
        .success {
            background: #d4edda;
            color: #155724;
            padding: 10px;
            margin-top: 10px;
            border-radius: 5px;
        }
    </style>
</head>

<body>
<div class="container">

    <h2>User Registration</h2>

    <!-- 3d) Display error messages -->
    <?php if (!empty($errors)): ?>
        <div class="error">
            <?php foreach ($errors as $error) {
                echo $error . "<br>";
            } ?>
        </div>
    <?php endif; ?>

    <!-- 4b & 4c) Success message with sanitized data -->
    <?php if ($success): ?>
        <div class="success">
            <strong>Registration Successful!</strong><br><br>
            Name: <?php echo $name; ?><br>
            Email: <?php echo $email; ?>
        </div>
    <?php else: ?>

    <!-- 2a) HTML Form -->
    <form method="POST" action="">
        <input type="text" name="name" placeholder="Full Name" value="<?php echo htmlspecialchars($name); ?>">
        <input type="email" name="email" placeholder="Email Address" value="<?php echo htmlspecialchars($email); ?>">
        <input type="password" name="password" placeholder="Password">
        <input type="password" name="confirm_password" placeholder="Confirm Password">
        <button type="submit">Register</button>
    </form>

    <?php endif; ?>

</div>
</body>
</html>
