<?php
$conn = mysqli_connect('localhost', 'root', '', 'sk-fashion');

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['email']) && isset($_POST['password'])) {
    $email = $_POST['email'];
    $password = $_POST['password'];

    // Check connection
    if ($conn->connect_error) {
        die("Sorry, failed to connect: " . $conn->connect_error);
    } else {
        $stmt = $conn->prepare("SELECT * FROM registration WHERE email=?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $stmt_result = $stmt->get_result();
        if ($stmt_result->num_rows > 0) {
            $data = $stmt_result->fetch_assoc();
            if ($data['password'] == $password) {
                echo "<h2>Login successful!</h2>";
            } else {
                echo "Invalid email or password";
            }
        } else {
            echo "<h2>User not exists</h2>";
        }
    }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <style>
        /* Your CSS styles here */
        * {
            margin: 0;
            font-family: Arial;
            box-sizing: border-box;
        }
        body {
            background: url('project_images/bg4.jpg') no-repeat center center fixed;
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
    <h2>Login</h2> <br>
    <img src="project_images/12.jpg" alt="sri" style="width: 100%; max-width: 300px; max-height:300px; display: block; margin: 0 auto;">
        
        <form action="#">
            <div class="input-box">
                <input type="email" name="email" placeholder="Enter your email" required>
                <i class="fa fa-envelope"></i>
            </div>
            <div class="input-box">
                <input type="password" name="password" placeholder="Enter your password" required>
                <i class="fa fa-lock"></i>
                
            </div>
            <div class="option-field">
                <span class="checkbox">
                    <input type="checkbox" id="check">
                    <label for="check">Remember me</label>
                </span>
            </div>
            <button class="button">Login Now</button>
            <div class="login-signup">
            <br><p>Already a user?  <a href="register.php">register here</a></p>
    </div>
        </form>
    </div>

 
</body>
</html>
