<?php
// Place session_start() at the beginning of the script
session_start();

// Establishing database connection
$con = mysqli_connect("localhost", "root", "", "sk-fashion");

// Checking the database connection
if ($con) {
    echo "connected!";
} else {
    die("Connection failed: " . mysqli_connect_error());
}

if (isset($_POST['submit'])) {
    // Sanitizing and validating inputs
    $name = mysqli_real_escape_string($con, htmlspecialchars($_POST['name']));
    $email = mysqli_real_escape_string($con, htmlspecialchars($_POST['email']));
    $contact = mysqli_real_escape_string($con, htmlspecialchars($_POST['contact']));
    $password = mysqli_real_escape_string($con, htmlspecialchars($_POST['password']));

    // Preparing the SQL statement
    $stmt = $con->prepare("INSERT INTO registration (name, email, contact, password) VALUES (?, ?, ?, ?)");
    
    // Check if the preparation was successful
    if ($stmt === false) {
        die('Prepare failed: ' . htmlspecialchars($con->error));
    }

    // Binding the parameters
    $stmt->bind_param("ssss", $name, $email, $contact, $password);

    // Executing the statement and checking if it was successful
    if ($stmt->execute()) {
        echo "<script>alert('Registration successfully completed!');</script>";
    } else {
        echo "<script>alert('Registration failed: " . htmlspecialchars($stmt->error) . "');</script>";
    }

    // Closing the statement
    $stmt->close();
}

// Closing the database connection
mysqli_close($con);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <style>
        /* Your CSS styles here */
        * {
            margin: 0;
            font-family: Arial;
            box-sizing: border-box;
        }
        body {
            background: url('project_images/bg2.jpg') no-repeat center center fixed;
            background-size: cover;
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .form-container {
            position: absolute;
            background: rgba(255, 255, 255, 0.1);
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 4px 30px rgba(0, 0, 0, 0.1);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.3);
            max-width: 400px;
            width: 100%;
        }

        .form-close {
            position: absolute;
            top: 5px;
            right: 20px;
            color: white;
            font-size: 20px;
            opacity: 0.7;
            cursor: pointer;
        }

        .form-container h2 {
            font-size: 22px;
            color: black;
            text-align: center;
        }

        .input-box {
            margin-top: 30px;
            position: relative;
            width: 100%;
            height: 40px;
        }

        .input-box input {
            height: 100%;
            width: 100%;
            border: none;
            outline: none;
            border-bottom: 2px solid black;
            padding: 0 30px;
            transition: all 0.2s ease;
            background: transparent;
            color: black;
        }

        .input-box input:focus {
            border-color: black;
        }

        .input-box i {
            position: absolute;
            top: 50%;
            transform: translateY(-50%);
            font-size: 20px;
            color: black;
        }

        .input-box i.fa.fa-envelope {
            left: 0px;
        }

        .input-box {
            display: flex;
            align-items: center;
        }

        .input-box input[type="password"] {
            flex: 1;
            margin-left: 10px; /* Adjust the spacing between the icons and the input field */
        }

        .input-box .fa-eye-slash {
            margin-left: 250px; /* Adjust the spacing between the input field and the eye-slash icon */
        }

        .checkbox {
            display: flex;
            white-space: nowrap;
            column-gap: 8px;
            font-size: 12px;
            cursor: pointer;
            margin-top: 20px; /* Adjust the margin to move the checkbox down */
        }

        .checkbox label {
            font-size: 12px;
            user-select: none;
            color: black;
        }

        .form-container .button {
            background: black;
            margin-top: 30px;
            width: 100%;
            padding: 10px 0;
            border-radius: 10px;
            color: white;
            text-align: center;
            border: none;
            cursor: pointer;
        }

        .form-container a {
            color: black;
            font-size: 12px;
            display: block;
            text-align: center;
            margin-top: 20px;
        }

        .form-container a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="form-container">
        <form action="" method="POST" class="form signup-form">
            <h2>Registration</h2>
            <img src="project_images/12.jpg" alt="sri" style="width: 100%; max-width: 300px; max-height:300px; display: block; margin: 0 auto;">
            <div class="input-box">
                <input type="text" name="name" placeholder="Enter your name" required />
                <i class="fa fa-user"></i>
            </div>
            <div class="input-box">
                <input type="email" name="email" placeholder="Enter your email id" required />
                <i class="fa fa-envelope"></i>
            </div>
            <div class="input-box">
                <input type="tel" name="contact" placeholder="Enter your phone number" required />
                <i class="fa fa-phone-volume"></i>
            </div>
            <div class="input-box">
                <input type="password" name="password" placeholder="Create new password" required />
                <i class="fa fa-lock" onclick="togglePasswordVisibility(this)"></i>
            </div>
            
            <button type="submit" name="submit" class="button">Register</button>
        </form>
        <br><p>Already a user?  <a href="login.php">Login here</a></p>
    </div>

    <script>
        function togglePasswordVisibility(icon) {
            const inputField = icon.previousElementSibling;
            if (inputField.type === "password") {
                inputField.type = "text";
                icon.classList.remove("fa-eye-slash");
                icon.classList.add("fa-eye");
            } else {
                inputField.type = "password";
                icon.classList.remove("fa-eye");
                icon.classList.add("fa-eye-slash");
            }
        }
    </script>
</body>
</html>
