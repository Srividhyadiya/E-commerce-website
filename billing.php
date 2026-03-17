<?php
session_start();
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "billing";
$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_index'])) {
    $deleteIndex = intval($_POST['delete_index']);
    if (isset($_SESSION['cart'][$deleteIndex])) {
        unset($_SESSION['cart'][$deleteIndex]);
        $_SESSION['cart'] = array_values($_SESSION['cart']); // Re-index the array
    }

    $total = 0.0;
    foreach ($_SESSION['cart'] as $item) {
        $total += floatval(str_replace(',', '', $item['price'])) * $item['quantity'];
    }
    $_SESSION['total'] = $total;

    header("Location: " . $_SERVER['PHP_SELF']);
    exit();
}

$cartItems = isset($_SESSION['cart']) ? $_SESSION['cart'] : [];
$total = isset($_SESSION['total']) ? $_SESSION['total'] : 0.0;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['name'])) {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $address = $_POST['address'];
    $phone = $_POST['phone'];

    $sql = "INSERT INTO order_details (name, email, address, phone) VALUES ('$name', '$email','$address', '$phone')";

    if ($conn->query($sql) === TRUE) {
        $customerId = $conn->insert_id;

        foreach ($cartItems as $item) {
            $productName = $conn->real_escape_string($item['name']);
            $price = floatval(str_replace(',', '', $item['price']));
            $quantity = $item['quantity'];
            $image = $conn->real_escape_string($item['image']);
            $total = $price * $quantity; 

            $sql = "INSERT INTO cart_items (customer_id, product_name, product_image,quantity,price,total) VALUES ($customerId, '$productName', '$image','$quantity','$price','$total')";
            $conn->query($sql);
        }
        unset($_SESSION['cart']);
        unset($_SESSION['total']);
        header("Location: thank_you.php");
        exit();
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }
}
$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Billing Page</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        body {
            background-color: #E3E7E8;
            font-family: system-ui;
        }
        .container {
            width: 700px;
            margin: 50px auto 0;
            padding: 20px;
            background: white;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }
        h1 {
            text-align: center;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        th, td {
            padding: 10px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }
        th {
            background-color: #f2f2f2;
        }
        .total {
            text-align: right;
            padding: 10px;
            font-size: 1.2em;
            font-weight: bold;
        }
        #submit_button {
            display: block;
            width: 20%;
            padding: 10px;
            margin-top: 20px;
            background-color: #28a745;
            color: white;
            border: none;
            border-radius: 5px;
            font-size: 1.1em;
            cursor: pointer;
            margin-left: 550px;
        }
        #submit_button:hover {
            background-color: #218838;
        }
        .fa-trash {
            cursor: pointer;
            color: red;
        }
        .choose-payment {
            height: 50px;
            width: 400px;
            background-color: red;
            border-radius: 5px;
            color: white;
            display: flex;
            justify-content: center;
            align-items: center;
            text-align: center;
            margin-left: 100px;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Billing Page</h1>
        <table>
            <thead>
                <tr>
                    <th>Product Image</th>
                    <th>Product Name</th>
                    <th>Price</th>
                    <th>Quantity</th>
                    <th>Subtotal</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody id="cart-items">
                <?php foreach($cartItems as $index => $item): ?>
                    <tr data-index="<?php echo $index; ?>">
                        <td><img src="<?php echo htmlspecialchars('http/project/project_images/' . $item['image']); ?>" width="50" height="50"></td>
                        <td><?php echo htmlspecialchars($item['name']); ?></td>
                        <td><?php echo number_format(floatval(str_replace(',', '', $item['price'])), 2); ?></td>
                        <td><?php echo $item['quantity']; ?></td>
                        <td><?php echo number_format(floatval(str_replace(',', '', $item['price'])) * $item['quantity'], 2); ?></td>
                        <td><i class="fa fa-trash" onclick="deleteRow(<?php echo $index; ?>)"></i></td>
                    </tr>
                <?php endforeach; ?>
                <tr>
                    <td colspan="5" class="total">Total</td>
                    <td class="total"><?php echo number_format($total, 2); ?></td>
                </tr>
            </tbody>
        </table>
        <h2>Registration Form</h2>
        <form action="" method="post">
            <table border="1">
                <tr>
                    <td>Name:</td>
                    <td><input type="text" name="name" required></td>
                </tr>
                <tr>
                    <td>Email:</td>
                    <td><input type="email" name="email" required></td>
                </tr>
                <tr>
                    <td>Password:</td>
                    <td><input type="password" name="password" required></td>
                </tr>
                <tr>
                    <td>Address:</td>
                    <td><input type="text" name="address" required></td>
                </tr>
                <tr>
                    <td>Phone Number:</td>
                    <td><input type="tel" name="phone" required></td>
                </tr>
                <tr>
                    <td colspan="2" style="text-align:center;">
                        <input type="submit" value="Order Now">
                    </td>
                </tr>
            </table>
        </form>
    </div>
    <form id="delete-form" method="POST" style="display: none;">
        <input type="hidden" name="delete_index" id="delete-index">
    </form>
    <script>
        function deleteRow(index) {
            document.getElementById('delete-index').value = index;
            document.getElementById('delete-form').submit();
        }
    </script>
</body>
</html>
