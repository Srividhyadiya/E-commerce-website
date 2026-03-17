 <?php
// Place session_start() at the beginning of the script
session_start();
$servername = "localhost";
$username = "root"; // replace with your MySQL username
$password = ""; // replace with your MySQL password
$dbname = "sk-fashion"; // replace with your database name

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if(isset($_POST['submit'])){
    $adminName = mysqli_real_escape_string($conn, $_POST['adminName']);
    $adminPassword = mysqli_real_escape_string($conn, $_POST['adminPassword']);

    $query = "SELECT * FROM adminlogin WHERE name ='$adminName' AND password='$adminPassword'";

    $result = mysqli_query($conn, $query);

    if(mysqli_num_rows($result) == 1){
        $_SESSION['AdminLoginId'] = $adminName;
        header("location: billing.php");
        exit(); // Ensure that script execution stops after redirecting
    } else {
        echo "<script>alert('Incorrect password');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        body{
            background: url('project_images/bg3.jpg') no-repeat center center fixed;
            background-size: cover;
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        
            
        }

        .login{
            width:400px;
            padding:40px;
            background-color:rgba(0,0,0,.5);
            box-sizing:border-box;
            box-shadow:0 15px 25px rgba(0,0,0,.5);
            border-radius:10px;
        }
        h2{
            color:white;
        }
        .login .input-field input{
            margin-bottom: 10px;
            width: 100%;
            padding:10px 0;
            font-size:16px;
            color:#fff;
            border:none;
            border-bottom:1px solid #fff;
            outline:none;
            background-color:transparent;


        }
        .login .button {
            font-size:16px;
            color:#fff;
            border:none;
            border-bottom:1px solid #fff;
            outline:none;
            background-color:transparent;
        }

        .spacer {
        height: 20px; 
        }
        .login .inputfield input:focus ~label,
        .login .inputfield input:active ~label{
            top: ~20px;
            left:0;
            color:#03e94
        }
        .login form button:hover{
           
            color:#fff;
            border-radius:5px;
            box-shadow:0 0 5px #03e9f4,
                        0 0 25px #03e9f4,
                        0 0 50px #03e9f4,
                        0 0 100px #03e9f4;

        }
        .login form button{
            position:relative;
            display:inline-block;
            padding:10px 20px;
            color:#03e9f4;
            font-size:16px;
            text-decoration:none;
            text-transform:uppercase;
            overflow:hidden;
            transition:.5s;
            margin-top:40px;
            letter-spacing:4px;
            background-color: transparent;
            border: none;



        }

        .login form button:hover{
            background-color:#03e9f4;
            color:#fff;
            border-radius:5px;
            box-shadow:0 0 5px #03e9f4;
            box-shadow:0 0 5px #03e9f4,
                        0 0 25px #03e9f4,
                        0 0 50px #03e9f4,
                        0 0 100px #03e9f4;


        }
        .login form a:hover{
            background-color:#03e9f4;
            color:#fff;
            border-radius:5px;
            box-shadow:0 0 5px #03e9f4,
                        0 0 25px #03e9f4,
                        0 0 50px #03e9f4,
                        0 0 100px #03e9f4;

        }
        .login form a{
            position:relative;
            display:inline-block;
            padding:10px 20px;
            color:#03e9f4;
            font-size:16px;
            text-decoration:none;
            text-transform:uppercase;
            overflow:hidden;
            transition:.5s;
            margin-top:40px;
            letter-spacing:4px;



        }

        .login form a:hover{
            background-color:#03e9f4;
            color:#fff;
            border-radius:5px;
            box-shadow:0 0 5px #03e9f4;
            box-shadow:0 0 5px #03e9f4,
                        0 0 25px #03e9f4,
                        0 0 50px #03e9f4,
                        0 0 100px #03e9f4;


        }   
    </style> 
</head>
<body>
    <div class="login">
        <h2>ADMIN LOGIN</h2>
        <form method="POST" action="">
            <div class="input-field">
                <i class="user"></i>
                <input type="text"  placeholder="admin name" name="adminName">
            </div>

            <div class="spacer"></div>

            <div class="input-field">
                <i class="user"></i>
                <input type="password" placeholder="password" name="adminPassword">

            </div>
            <button  name="submit">submit</button>
            
           
        </form>
    </div>

</body>
</html>