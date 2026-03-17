<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "sk-fashion";
$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
$category = 'casual_glasses'; 
$sql = "SELECT * FROM products WHERE category='$category'";
$result = $conn->query($sql);

$products = [];
if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        $products[] = $row;
    }
}
$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SK Fashion</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            font-family: Arial, sans-serif;
            box-sizing: border-box;
        }
        header {
            position: relative;
            z-index: 2;
        }
        .navbar {
            height: 80px;
            background-color: #CBC3E3;
            color: black;
            display: flex;
            align-items: center;
            justify-content: space-evenly;
        }
        .nav-logo {
            height: 50px;
            width: 100px;
        }
        .logo {
            background-image: url("project_images/.jpg");
            background-size: cover;
            height: 100px;
            width: 100px;
        }
        .border {
            border: 2px solid transparent;
            border-radius: 50px;
            padding: 10px;
        }
        .border:hover {
            border: 2px solid black;
        }





        .add-first,
        .add-sec {
            margin: 0;
            margin-left: 10px;
        }

        .add-icon {
            display: flex;
            align-items: center;
        }

        .search-bar {
            display: flex;
            position: absolute;
            margin: 50px 0;
        }
        .search-bar input[type="text"] {
            padding: 10px;
            border-radius: 10px 0 0 10px;
            border: 1px solid white;
            border-right: none;
            width: 600px;
        }
        .search-bar button {
            padding: 10px;
            border-radius: 0 10px 10px 0;
            border: 1px solid white;
            background-color: white;
            cursor: pointer;
            color: black;
        }
        .search-bar button:hover {
            background-color: #f1f1f1;
        }
        .nav-register, .nav-login {
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
        }
        .panel {
            height: 40px;
            background-color: #CBC3E3;
            color: black;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .panel-bar p {
            display: inline-block;
            margin-left: 50px;
        }
        .panel-bar a {
            color: black;
            text-decoration: none;
            padding: 8px 15px;
            border-radius: 5px;
            transition: background-color 0.3s, color 0.3s;
        }
        .panel-bar a:hover {
            background-color: #f1f1f1;
        }
        
        @keyframes slideDown {
            0% { transform: translateY(-100%); opacity: 0; }
            100% { transform: translateY(0); opacity: 1; }
        }
        .shop-section {
            display: flex;
            flex-wrap: wrap;
            justify-content: space-evenly;
            background-color: #f8f8f8; /* Optional background color */
            padding: 20px;
        }
        .shop-button {
            background-color: #CBC3E3;
            color: black;
            border: none;
            padding: 15px 30px;
            border-radius: 5px;
            cursor: pointer;
            transition: background-color 0.3s, color 0.3s;
            margin: 10px;
        }
        .shop-button:hover {
            background-color: #f1f1f1;
            color: black;
        }
.container{
    width: 1500px;
    margin: auto;
    transition: 0.5s;
}
header{
    display: grid;
    grid-template-columns: 1fr 50px;
    margin-top: 50px;
    margin-left:30px;
}

header .shopping {
    width: 60px;
    position:fixed;  
}
header .shopping span{
    background: blue;
    border-radius: 50%;
    display: flex;
    justify-content: center;
    align-items: center;
    color: #fff;
    position: absolute;
    top: -5px;
    left: 50%;
    padding: 3px 8px;
}
.list{
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    column-gap: 20px;
    row-gap: 20px;
    margin-top: 50px;
}
.list .item{
    text-align: center;
    background-color:#CBC3E3;
    padding: 20px;
    box-shadow: 0 50px 50px #757676;
    letter-spacing: 1px;
}
.list .item img{
    width: 90%;
    height: 430px;
    object-fit: cover;
}
.list .item .title{
    font-weight: 600;
}
.list .item .price{
    margin: 10px;
}
.list .item button{
    background-color: black;
    color: #fff;
    width: 100%;
    padding: 10px;
}



.card{
    position: fixed;
    top:0;
    left: 100%;
    width: 500px;
    background-color: #CBC3E3;
    height: 100vh;
    transition: 0.5s;
}
.active .card{
    left: calc(100% - 500px);
}
.active .container{
   transform: translateX(-200px);
}
.card h1{
    color: solid black;
    font-weight: 100;
    margin: 0;
    padding: 0 20px;
    height: 80px;
    display: flex;
    align-items: center;
}
.card .checkOut{
    position: absolute;
    bottom: 0;
    width: 100%;
    display: grid;
    grid-template-columns: repeat(2, 1fr);

}
.card .checkOut div{
    background-color: white;
    width: 100%;
    height: 70px;
    display: flex;
    justify-content: center;
    align-items: center;
    font-weight: bold;
    cursor: pointer;
}
.card .checkOut div:nth-child(2){
    background-color: #1C1F25;
    color: #fff;
}
.listCard li{
    display: grid;
    grid-template-columns: 100px repeat(3, 1fr);
    color: black;
    row-gap: 10px;
}
.listCard li div{
    display: flex;
    justify-content: center;
    align-items: center;
}
.listCard li img{
    width: 90%;
}
.listCard li button{
    background-color: #fff5;
    border: none;
}
.listCard .count{
    margin: 0 10px;
}
.shopping {
    display: flex;
    align-items: center; 
}

.quantity {
    margin-top:20px; 
    margin-right:11px;
    
}
.item {
    margin-bottom: 20px; 
}

.item .title {
    text-align: center;
   
    
}
.listCard li div:nth-child(2) {
    text-align: center;
}
.listCard li div {
    margin-bottom: 20px; 
}



    </style>
</head>
<body>
<header>
        <div class="navbar">
            <div class="nav-logo border">
                <div class="logo"></div>
            </div>
            <div class="nav-address border">
                <p class="add-first">deliver to</p>
                <div class="add-icon">
                    <i class="fas fa-map-marker-alt"></i> <!-- Changed the class to Font Awesome 5 class -->
                    <p class="add-sec">India</p>
                </div>
            </div>
            <div class="nav-search border">
                <select class="search-select">
                    <option>ALL</option>
                </select>
                <input placeholder="search" class="search-input">
                <div class="search-icon">
                 <i class="fas fa-search"></i> <!-- Changed the class to Font Awesome 5 class -->
                </div>
            </div>

            <div class="nav-register border">
            <i class="fas fa-registered fa-2x"></i>
         </div>
        <div class="nav-login border">
        <i class="fa-sharp fa fa-user-plus fa-2x "></i>
        </div>

            <div class="nav-wish border">
            <i class="fa fa-hand-holding-heart fa-2x"></i>
            </div>

           

        </div>
         <br><br>

         <div class="panel">
            <div class="panel-bar">
                <p><a href="Girl_kid.php"> KIDS WEAR FOR GIRLS</a></p>
                <p><a href="Boy_kid.php">KIDS WEAR FOR BOYS</a></p>
                <p><a href="traditional.php">TRADITIONAL WEAR</a></p>
                <p><a href="ethnic_wear.php">ETHNIC WEAR</a></p>
                <p><a href="summer_wear.php">SUMMER WEAR</a></p>
                <p><a href="winter_wear.php">WINTER WEAR</a></p>
            </div>
        </div>
        
    </header>
    <div class="container">
    <header>
        <div class="shopping">
            <div class="nav-cart">
                <i class="fas fa-shopping-cart fa-2x"></i>
            </div>
            <span class="quantity">0</span>
        </div>
    </header>
    <div class="list">
        <div class="item">
            <img src="project_images/suit1.jpg">
            <div class="title">PRODUCT NAME 1</div>
            <div class="price">120,000</div>
            <button onclick="addToCard(0)">Add To Card</button>
        </div>
        <div class="item">
            <img src="project_images/suit2.jpg">
            <div class="title">PRODUCT NAME 2</div>
            <div class="price">120,000</div>
            <button onclick="addToCard(1)">Add To Card</button>
        </div>
        <div class="item">
            <img src="project_images/suit3.jpg">
            <div class="title">PRODUCT NAME 3</div>
            <div class="price">220,000</div>
            <button onclick="addToCard(2)">Add To Card</button>
        </div>
        <br>
        <header>
        <div class="shopping">
            <div class="nav-cart">
                <i class="fas fa-shopping-cart fa-2x"></i>
            </div>
            <span class="quantity">0</span>
        </div>
    </header>
        
    <h1 class="heading">Ethnic Wear</h1>
        <div class="item">
            <img src="project_images/ethnic 3.jpg">
            <div class="title">PRODUCT NAME 4</div>
            <div class="price">123,000</div>
            <button onclick="addToCard(3)">Add To Card</button>
        </div>
        <div class="item">
            <img src="project_images/ethnic 1.jpg">
            <div class="title">PRODUCT NAME 5</div>
            <div class="price">320,000</div>
            <button onclick="addToCard(4)">Add To Card</button>
        </div>
        <div class="item">
            <img src="project_images/ethnic 2.jpg">
            <div class="title">PRODUCT NAME 6</div>
            <div class="price">120,000</div>
            <button onclick="addToCard(5)">Add To Card</button>
        </div>

    </div>
</div>
<div class="card">
        <h1>Card</h1>
        <ul class="listCard"><li>
                <div><img src="project_images/suit1.jpg"></div>
                <div>PRODUCT NAME 1</div>
                <div>120,000</div>
                <div>
                    <button onclick="changeQuantity(0, 0)">-</button>
                    <div class="count">1</div>
                    <button onclick="changeQuantity(0, 2)">+</button>
                </div></li><li>
                <div><img src="project_images/suit2.jpg"></div>
                <div>PRODUCT NAME 2</div>
                <div>120,000</div>
                <div>
                    <button onclick="changeQuantity(1, 0)">-</button>
                    <div class="count">1</div>
                    <button onclick="changeQuantity(1, 2)">+</button>
                </div></li><li>
                <div><img src="project_images/suit3.jpg"></div>
                <div>PRODUCT NAME 3</div>
                <div>120,000</div>
                <div>
                    <button onclick="changeQuantity(0, 0)">-</button>
                    <div class="count">1</div>
                    <button onclick="changeQuantity(0, 2)">+</button>
                </div></li><li>
                <div><img src="project_images/ethnic 3.jpg"></div>
                <div>PRODUCT NAME 4</div>
                <div>120,000</div>
                <div>
                    <button onclick="changeQuantity(0, 0)">-</button>
                    <div class="count">1</div>
                    <button onclick="changeQuantity(0, 2)">+</button>
                </div></li><li>
                <div><img src="project_images/ethnic 1.jpg"></div>
                <div>PRODUCT NAME 5</div>
                <div>120,000</div>
                <div>
                    <button onclick="changeQuantity(0, 0)">-</button>
                    <div class="count">1</div>
                    <button onclick="changeQuantity(0, 2)">+</button>
                </div></li><li>
                <div><img src="project_images/ethnic 2.jpg"></div>
                <div>PRODUCT NAME 6</div>
                <div>220,000</div>
                <div>
                    <button onclick="changeQuantity(2, 0)">-</button>
                    <div class="count">1</div>
                    <button onclick="changeQuantity(2, 2)">+</button>
                </div></li></ul>
        <div class="checkOut">
            <div class="total" onclick="storeCartDetails()">Rs 0</div>
            <div class="closeShopping">Close</div>
        </div>
    </div>
    <script>
        let openShopping = document.querySelector('.shopping');
        let closeShopping = document.querySelector('.closeShopping');
        let list = document.querySelector('.list');
        let listCard = document.querySelector('.listCard');
        let body = document.querySelector('body');
        let total = document.querySelector('.total');
        let quantity = document.querySelector('.quantity');

openShopping.addEventListener('click', ()=>{
    body.classList.add('active');
})
closeShopping.addEventListener('click', ()=>{
    body.classList.remove('active');
})

let products = [
    {
        id: 1,
        name: 'PRODUCT NAME 1',
        image: 'project_images/suite1.jjg',
        price: 120000
    },
    {
        id: 2,
        name: 'PRODUCT NAME 2',
        image: 'project_images/suite2.jpg',
        price: 120000
    },
    {
        id: 3,
        name: 'PRODUCT NAME 3',
        image: 'project_images/suite3.jpg',
        price: 220000
    },
    {
        id: 4,
        name: 'PRODUCT NAME 4',
        image: 'project_images/ethnic 3.jpg',
        price: 123000
    },
    {
        id: 5,
        name: 'PRODUCT NAME 5',
        image: 'project_images/ethnic 1.jpg',
        price: 320000
    },
    {
        id: 6,
        name: 'PRODUCT NAME 6',
        image: 'project_images/ethnic 2.jpg',
        price: 120000
    }
];
let listCards  = [];

initApp();
function addToCard(key){
    if(listCards[key] == null){
        // copy product form list to list card
        listCards[key] = JSON.parse(JSON.stringify(products[key]));
        listCards[key].quantity = 1;
    }
    reloadCard();
}
function reloadCard(){
    listCard.innerHTML = '';
    let count = 0;
    let totalPrice = 0;
    listCards.forEach((value, key)=>{
        totalPrice = totalPrice + value.price;
        count = count + value.quantity;
        if(value != null){
            let newDiv = document.createElement('li');
            newDiv.innerHTML = `
                <div><img src="${value.image}"/></div> <!-- Corrected image source -->
                <div>${value.name}</div>
                <div>${value.price.toLocaleString()}</div>
                <div>
                    <button onclick="changeQuantity(${key}, ${value.quantity - 1})">-</button>
                    <div class="count">${value.quantity}</div>
                    <button onclick="changeQuantity(${key}, ${value.quantity + 1})">+</button>
                </div>`;
                listCard.appendChild(newDiv);
        }
    })
    total.innerText = totalPrice.toLocaleString();
    quantity.innerText = count;
}
function changeQuantity(key, quantity){
    if(quantity == 0){
        delete listCards[key];
    }else{
        listCards[key].quantity = quantity;
        listCards[key].price = quantity * products[key].price;
    }
    reloadCard();
}
function storeCartDetails() {
    let cartDetails = listCards.filter(item => item != null); // Filter out null items

    let totalPrice = listCards.reduce((sum, item) => sum + (item ? item.price : 0), 0);

    fetch('store_cart_session.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
        },
        body: JSON.stringify({
            cartItems: cartDetails,
            total: totalPrice
        })
    }).then(response => {
        if (response.ok) {
            window.location.href = 'billing.php'; // Redirect to the billing page
        }
    });
}

window.location.href = 'billing.php';

    </script>
</body>
</html>