<?php
$servername = "localhost";
$username = "root";
$password = ""; 
$dbname= "sk-fashion"; 

$conn_billing = new mysqli($servername, $username, $password, $dbname_billing);


if ($conn_billing->connect_error) {
    die("Connection failed: " . $conn_billing->connect_error);
}


$sql_row_count = "SELECT COUNT(*) as count FROM cart_items";
$result_row_count = $conn_billing->query($sql_row_count);
$row_count = $result_row_count->fetch_assoc()['count'];

// Fetch the total price from the cart_items table
$sql_total_price = "SELECT SUM(price) as total FROM cart_items";
$result_total_price = $conn_billing->query($sql_total_price);
$total_price = $result_total_price->fetch_assoc()['total'];

$conn_->close();

// Create connection to the dataentry database
$conn_dataentry = new mysqli($servername, $username, $password, $dbname_dataentry);

// Check connection
if ($conn_dataentry->connect_error) {
    die("Connection failed: " . $conn_dataentry->connect_error);
}

// Fetch the most frequent category from the products table
$sql_most_frequent_category = "
    SELECT category, COUNT(*) as count 
    FROM products 
    GROUP BY category 
    ORDER BY count DESC 
    LIMIT 1";
$result_most_frequent_category = $conn_dataentry->query($sql_most_frequent_category);
$most_frequent_category = $result_most_frequent_category->fetch_assoc()['category'];

// Fetch all categories and their counts
$sql_category_counts = "
    SELECT category, COUNT(*) as count 
    FROM products 
    GROUP BY category";
$result_category_counts = $conn_dataentry->query($sql_category_counts);

$categories = [];
$counts = [];

while ($row = $result_category_counts->fetch_assoc()) {
    $categories[] = $row['category'];
    $counts[] = $row['count'];
}

$conn_dataentry->close();


?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Monitoring Panel</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <style>
        body {
            background-color: #E3E7E8;
            font-family: system-ui;
        }
        .panel {
            height: 800px;
            width: 200px;
            background-color: #6495ED;
            flex-direction: column;
            align-items: center;
            
            display: flex;
            color:white;
        }
        .panel img{
            height:100px;
            width:100px;
            border-radius:50px;
            object-fit:cover;
        }
        
        .heading {
            color: white;
            margin-left: 60px;
        }
      
        .update-list {
            height: 750px;
            width: 1200px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            background: white;
            margin-top: -800px;
            margin-left: 250px;
            display: flex;
            flex-wrap: wrap;
            padding: 30px 0;
        }
        .panel-list {
            height: 250px;
            width: 600px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            background: linear-gradient(to right, #FC5C7D, #6A82FB);
            position: relative;
            top: -5px;
            left: 50px;
            border-radius: 25px;
            color: white;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            text-align: center;
            font-size: 30px;
        }
        .panel-list2 {
            height: 200px;
            width: 200px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            background: linear-gradient(to right, #FC5C7D, #6A82FB);
            position: relative;
            top: -5px;
            left: 110px;
            border-radius: 25px;
            color: white;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            text-align: center;
            font-size: 25px;
        }
        .panel-list3 {
            height: 200px;
            width: 200px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            background: linear-gradient(to right, #FC5C7D, #6A82FB);
            position: relative;
            top: -5px;
            left: 170px;
            border-radius: 25px;
            font-size: 25px;
            color: white;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            text-align: center;
        }
        .panel-list4 {
            height: 400px;
            width: 600px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            background: linear-gradient(to right, #FC5C7D, #6A82FB);
            position: relative;
            top: -5px;
            left: 50px;
            border-radius: 25px;
        }
        .panel-list5 {
            height: 400px;
            width: 470px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            background: linear-gradient(to right, #FC5C7D, #6A82FB);
            position: relative;
            top: -5px;
            left: 100px;
            border-radius: 25px;
        }
        #menu {
            height: 100px;
            width: 200px;
            background-color: #4CAF50;
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 10px;
            transition: transform 0.3s, background-color 0.3s;
            cursor: pointer;
        }
        .menu:hover {
            transform: scale(1.05);
            background-color: #45a049;
        }
        .panel-list img {
            height: 100px;
            width: 250px;
        }
        .panel-list2 img {
            height: 100px;
            width: 100px;
        }
        .head {
            height: 50px;
            width: 100%;
            background-color: #6495ED;
            color: white;
            align-items: center;
            justify-content: center;
            text-align: center;
            font-weight: bold; 
            font-size:40px;
        }
        .navigation {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            margin-top: 10px; /* Add margin to create space between the navigation and the text */
        }
        .navigation a {
            color: white;
            text-decoration: none;
            margin-bottom: 10px; 
            padding: 10px 20px;
            border-radius: 5px; 
            transition: background-color 0.3s, transform 0.3s;z
            font-weight:bold;
        }
        .navigation a:hover {
            background-color: rgba(255, 255, 255, 0.1); /* Change background color on hover */
            transform: scale(1.05); /* Scale up on hover */
        }
    </style>
</head>
<body>
    <div class="head">ADMIN MONITORING PANEL</div><br>
    <div class="panel">
        RAMYA S<br>
        <img src="/project_images/ramya.jpeg"><br>admin<br><br><br>
        
        <div class="navigation">
            <a href="#">Add Product</a>
            <a href="#">view orders</a>
            <a href="#">Review</a>
        </div>
    </div>
    <div class="update-list">
        <div class="panel-list">Total Orders Received:<br><img src="/project_images/order.jpg" alt="Order Image"><br><?php echo $row_count; ?></div>
        <div class="panel-list2">Total Amount Received:<br><img src="/project_images/amount.png" alt="Amount Image"><span><?php echo $total_price; ?></span></div>
        <div class="panel-list3">Most Frequent Category:<br><?php echo $most_frequent_category; ?></div>
        <div class="panel-list4">
            <canvas id="categoryPieChart"></canvas>
        </div>
        <div class="panel-list5">
            <canvas id="commentBarChart"></canvas>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        const ctxPie = document.getElementById('categoryPieChart').getContext('2d');
const categoryPieChart = new Chart(ctxPie, {
    type: 'pie',
    data: {
        labels: <?php echo json_encode($categories); ?>,
        datasets: [{
            data: <?php echo json_encode($counts); ?>,
            backgroundColor: [
                'rgba(255, 99, 132, 0.7)', // Red
                'rgba(255, 159, 64, 0.7)', // Orange
                'rgba(255, 205, 86, 0.7)', // Yellow
                'rgba(75, 192, 192, 0.7)', // Green
                'rgba(54, 162, 235, 0.7)', // Blue
                'rgba(153, 102, 255, 0.7)', // Purple
                'rgba(201, 203, 207, 0.7)'  // Gray
                // Add more colors if you have more categories
            ],
            borderColor: [
                'rgba(255, 99, 132, 1)',
                'rgba(255, 159, 64, 1)',
                'rgba(255, 205, 86, 1)',
                'rgba(75, 192, 192, 1)',
                'rgba(54, 162, 235, 1)',
                'rgba(153, 102, 255, 1)',
                'rgba(201, 203, 207, 1)'
            ],
            borderWidth: 1
        }]
    },
    options: {
        responsive: true,
        plugins: {
            legend: {
                position: 'top',
            },
            title: {
                display: true,
                text: 'Product Categories'
            }
        }
    }
});


        const ctxBar = document.getElementById('commentBarChart').getContext('2d');
        const commentBarChart = new Chart(ctxBar, {
            type: 'bar',
            data: {
                labels: ['Positive', 'Negative'],
                datasets: [{
                    label: 'Comments Percentage',
                    data: [
                        <?php echo $positive_percentage; ?>,
                        <?php echo $negative_percentage; ?>
                    ],
                    backgroundColor: [
                        'rgba(75, 192, 192, 1)', // green
                        'rgba(255, 99, 132, 1)' // red
                    ],
                    borderColor: [
                        'rgba(75, 192, 192, 1)', // green
                        'rgba(255, 99, 132, 1)' // red
                    ],
                    borderWidth: 1
                }]
            },
            options: {
                indexAxis: 'y', // This makes the bar chart horizontal
                responsive: true,
                plugins: {
                    legend: {
                        position: 'top',
                    },
                    title: {
                        display: true,
                        text: 'Comments Percentage'
                    }
                },
                scales: {
                    x: {
                        beginAtZero: true
                    }
                }
            }
        });
    </script>
</body>
</html>