<style>
body {
    font-family: Arial, sans-serif;
    background-color: #FFEBEB;
    display: flex;
    justify-content: center;
    align-items: center;
    height: 100vh;
    margin: 0;
}

.form-container {
    background-color: #ffffff;
    padding: 30px;
    border-radius: 20px;
    box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
    width: 100%;
    max-width: 500px;
}

h1 {
    text-align: center;
    margin-bottom: 20px;
}

.form-group {
    margin-bottom: 15px;
}

label {
    display: block;
    margin-bottom: 5px;
}

input[type="text"] {
    width: calc(100% - 20px);
    padding: 8px 10px;
    border: 1px solid #ccc;
    border-radius: 4px;
}

button {
    width: 100%;
    padding: 10px;
    border: none;
    border-radius: 4px;
    background-color: #FFEBEB;
    color: #000;
    font-size: 16px;
    cursor: pointer;
}

button:hover {
    background-color: #FFC0CB;
}
</style>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Online Order - Address Form</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <div class="form-container">
        <h1>Shipping Address</h1>
        <form action="" method="POST" id="address-form">
            <div class="form-group">
                <label for="first-name">First Name</label>
                <input type="text" id="first-name" name="first-name" required>
            </div>
            <div class="form-group">
                <label for="last-name">Last Name</label>
                <input type="text" id="last-name" name="last-name" required>
            </div>
            <div class="form-group">
                <label for="address-line1">Address Line 1</label>
                <input type="text" id="address-line1" name="address-line1" required>
            </div>
            <div class="form-group">
                <label for="address-line2">Address Line 2</label>
                <input type="text" id="address-line2" name="address-line2">
            </div>
            <div class="form-group">
                <label for="city">City</label>
                <input type="text" id="city" name="city" required>
            </div>
            <div class="form-group">
                <label for="state">State</label>
                <input type="text" id="state" name="state" required>
            </div>
            <div class="form-group">
                <label for="zip-code">Zip Code</label>
                <input type="text" id="zip-code" name="zip-code" required>
            </div>
            <div class="form-group">
                <label for="country">Country</label>
                <input type="text" id="country" name="country" required>
            </div>
            <button type="submit" name="submit">Submit Order</button>
        </form>
    </div>
    <script src="scripts.js"></script>
</body>
</html>

<script>
document.getElementById('address-form').addEventListener('submit', function(event) {
    // Validate the form before submission if needed
    // For now, we just prevent the default action for demonstration
    alert('order placed successfully!');
    event.preventDefault();

    // Placeholder for form submission logic
});
</script>

<?php
if (isset($_POST['submit'])) {
    // Database connection
    $servername = "your_server";
    $username = "your_username";
    $password = "your_password";
    $dbname = "your_database";

    $conn = new mysqli($servername, $username, $password, $dbname);

    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    $first_name = $_POST['first-name'];
    $last_name = $_POST['last-name'];
    $address1 = $_POST['address-line1'];
    $address2 = $_POST['address-line2'];
    $city = $_POST['city'];
    $state = $_POST['state'];
    $country = $_POST['country'];
    $zipcode = $_POST['zip-code'];
    
    $name = $first_name . " " . $last_name;
    $address = $address1 . " " . $address2 . " " . $city . " " . $state . " " . $zipcode . " " . $country;
    
    $sql = "INSERT INTO billing_details (name, address) VALUES ('$name', '$address')";
    $result = mysqli_query($conn, $sql);
    
    if ($result) {
        echo "Name: " . $name . "<br>";
        echo "Address: " . $address . "<br>";
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }
    
    $conn->close();
}
?>