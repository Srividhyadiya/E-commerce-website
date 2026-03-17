<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SK Fashion</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <style>
        /* Your CSS styles here */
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
            background-color:#CBC3E3;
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
            border: 2px ;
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
            border: 1px white;
            background-color: white;
            cursor: pointer;
            color: black; /* Added for black text */
        }

        .search-bar button:hover {
            background-color: solid white;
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
      
        

        .panel-bar {
            width: 70%;
            font-size: 1.5rem;
            justify-content: center;
        }

        .welcome-message {
            text-align: center;
            color: black; /* Changed to black */
            background-color: #CBC3E3;
            padding: 10px 0;
            font-size: 3.5rem;
            animation: slideDown 1s ease-out;
        }

        @keyframes slideDown {
            0% { transform: translateY(-100%); opacity: 0; }
            100% { transform: translateY(0); opacity: 1; }
        }

        .hero {
            position: relative;
            height: 100vh;
            overflow: hidden;
        }     

        @keyframes fadeIn {
            0% { opacity: 0; }
            100% { opacity: 1; }
        }

        .about, .contact {
            padding: 20px;
            text-align: center;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
        }

        footer {
            background-color: #CBC3E3;;
            color: white;
            text-align: center;
            padding: 10px 0;
        }

        .box{
                height:400px;
                
                width:23%;
                background-color:white;
                padding:20px 0px 15px;
                margin-top:15px;
        }
        .shop-section{
            display:flex;
            flex-wrap:wrap;
            justify-content:space-evenly;
            background-color: #CBC3E3;
        }
        .box-img{
            height:300px;
            background-size:cover;
            margin-top:1rem;


        }
        .box-content{
            margin-left:1rem;
            margin-right:1rem;
        }

        .foot-panel1{
            background-color:#CBC3E3;
            color:black;
            height:50px;
            display:flex;
            justify-content:center;
            align-items:center;
            font-size:0.85rem;
        }
        footer{
            margin-top:15px;
        }
                     /* about */
        .foot-panel2{
            background-color:#CBC3E3 ;
            color:black;
            height:400px;
            display:flex;
            justify-content:space-evenly;   
        }
        .gallery {
        display:flex;
        width: 900px;
        overflow-x:scroll;
    }

    .gallery div img {
        height: 300px;
        width: 200px;
        margin-right: 10px; 
        filter:grayscale(50%);
        transition:0.5s;/* Adjust spacing between images */
    }
   .gallery div{
    width:100%;
    display:flex;
    grid-template-columns:auto auto auto;
    grid-gap:20px;
    padding:30px;
    flex:none;
   }
   .gallery:: -webkit-scrollbar{
    display:none;
   }
   .gallery-wrap{
    display:flex;
    align-items:center;
    justify-content:center;
    margin:10% auto;
   }
   #back-btn,#front-btn{
    width:50px;
    cursor:pointer;
    margin:40px;

   }
   .gallery div img:hover{
    filter:grayscale(0);
    cursor:pointer;
    transform:scale(1.1);
   }
   .home .show .form-container{
    opacity:1;
    pointer-events:none;
   }
   .form-container{
    position:absolute;
    top:50%;
    left:50%;
    transform:translate(-50%,-50%);
    z-index:101;
    background:white;
    padding:25px;
    border-radius:12px;
    box-shadow:rgba(0,0,0,0.1);
    max-width:320px;
    width:100%;

   }
   .form-container1{
    position:absolute;
    top:50%;
    left:50%;
    transform:translate(-50%,-50%);
    z-index:101;
    background:solid #CBC3E3;;
    padding:25px;
    border-radius:12px;
    box-shadow:rgba(0,0,0,0.1);
    max-width:320px;
    width:100%;
    display:none;
  

   }
   .form-close{
    position:absolute;
    top:5px;
    right:20px;
    color:black;
    font-size:20px;
    opacity:0.7;
    cursor:pointer;

   }
   .form-close1{
    position:absolute;
    top:5px;
    right:20px;
    color:black;
    font-size:20px;
    opacity:0.7;
    cursor:pointer;

   }
   .form-container h2{
    font-size:22px;
    color:black;
    text-align:center;
   }
   .form-container1 h2{
    font-size:22px;
    color:black;
    text-align:center;
   }
   .input-box{
    margin-top:30px;
    position:relative;
    width: 100%;
    height:40px;
   }
   .input-box input{
    height:100%;
    width:100%;
    border:none;
    outline:none;
    border-bottom:2px solid #aaaaaa;
    padding:0 30px;
    color:#333;
    transition:all 0.2s ease;
    border-bottom:1.5px solid #aaaaaa;
   }
   .input-box input:focus{
    border-color:#7d2ae8;
   }
   .input-box i{
    position:absolute;
    top:50%;
    transform:translateY(-50%);
    font-size:20px;

   }
   .input-box i.fa.fa-envelope {
    left: 0px;
    color: black;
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
.option-field{
    margin-top:14px;
    display:flex;
    align-items:center;
    justify-content:space-between;
}
.form-container a{
    color:#7d2ae8;
    font-size:12px;
}
.form-container1 a{
    color:#7d2ae8;
    font-size:12px;
}
.form-container a:hover{
    text-decoration:underline;
}
.form-container1 a:hover{
    text-decoration:underline;
}
.checkbox{
    display:flex;
    white-space:nowrap;
    column-gap:8px;
    font-size:12px;
    cursor: pointer;
}
.checkbox label{
    font-size:12px;
    user-select:none;
    color:#0b0217;
    
}
.form-container .button{
    background:black;
    margin-top:30px;
    width:100%;
    padding:10px 0;
    border-radius:10px;
    color:white;
   
}
.form-container1 .button1{
    background:black;
    margin-top:30px;
    width:100%;
    padding:10px 0;
    border-radius:10px;
    color:white;
}

/*=============== GOOGLE FONTS ===============*/
@import url("https://fonts.googleapis.com/css2?family=Poppins:wght@400;500&display=swap");

/*=============== VARIABLES CSS ===============*/
:root {
  /*========== Colors ==========*/
  /*Color mode HSL(hue, saturation, lightness)*/
  --first-color: hsl(82, 60%, 28%);
  --title-color: hsl(0, 0%, 15%);
  --text-color: hsl(0, 0%, 35%);
  --body-color: hsl(0, 0%, 95%);
  --container-color: hsl(0, 0%, 100%);

  /*========== Font and typography ==========*/
  /*.5rem = 8px | 1rem = 16px ...*/
  --body-font: "Poppins", sans-serif;
  --h2-font-size: 1.25rem;
  --small-font-size: .813rem;
}

/*========== Responsive typography ==========*/
@media screen and (min-width: 1120px) {
  :root {
    --h2-font-size: 1.5rem;
    --small-font-size: .875rem;
  }
}

/*=============== BASE ===============*/
* {
  box-sizing: border-box;
  padding: 0;
  margin: 0;
}

body {
  font-family: var(--body-font);
  background-color: var(--body-color);
  color: var(--text-color);
}

img {
  display: block;
  max-width: 100%;
  height: auto;
}

/*=============== CARD ===============*/
.container {
  display: grid;
  place-items: center;
  margin-inline: 1.5rem;
  padding-block: 5rem;
}

.card__container {
  display: grid;
  row-gap: 3.5rem;
}

.card__article {
  position: relative;
  overflow: hidden;
}

.card__img {
  width: 328px;
  border-radius: 1.5rem;
}

.card__data {
  width: 280px;
  background-color: var(--container-color);
  padding: 1.5rem 2rem;
  box-shadow: 0 8px 24px hsla(0, 0%, 0%, .15);
  border-radius: 1rem;
  position: absolute;
  bottom: -9rem;
  left: 0;
  right: 0;
  margin-inline: auto;
  opacity: 0;
  transition: opacity 1s 1s;
}

.card__description {
  display: block;
  font-size: var(--small-font-size);
  margin-bottom: .25rem;
}

.card__title {
  font-size: var(--h2-font-size);
  font-weight: 500;
  color: var(--title-color);
  margin-bottom: .75rem;
}

.card__button {
  text-decoration: none;
  font-size: var(--small-font-size);
  font-weight: 500;
  color: var(--first-color);
}

.card__button:hover {
  text-decoration: underline;
}

/* Naming animations in hover */
.card__article:hover .card__data {
  animation: show-data 1s forwards;
  opacity: 1;
  transition: opacity .3s;
}

.card__article:hover {
  animation: remove-overflow 2s forwards;
}

.card__article:not(:hover) {
  animation: show-overflow 2s forwards;
}

.card__article:not(:hover) .card__data {
  animation: remove-data 1s forwards;
}

/* Card animation */
@keyframes show-data {
  50% {
    transform: translateY(-10rem);
  }
  100% {
    transform: translateY(-7rem);
  }
}

@keyframes remove-overflow {
  to {
    overflow: initial;
  }
}

@keyframes remove-data {
  0% {
    transform: translateY(-7rem);
  }
  50% {
    transform: translateY(-10rem);
  }
  100% {
    transform: translateY(.5rem);
  }
}

@keyframes show-overflow {
  0% {
    overflow: initial;
    pointer-events: none;
  }
  50% {
    overflow: hidden;
  }
}

/*=============== BREAKPOINTS ===============*/
/* For small devices */
@media screen and (max-width: 340px) {
  .container {
    margin-inline: 1rem;
  }

  .card__data {
    width: 250px;
    padding: 1rem;
  }
}

/* For medium devices */
@media screen and (min-width: 768px) {
  .card__container {
    grid-template-columns: repeat(2, 1fr);
    column-gap: 1.5rem;
  }
}

/* For large devices */
@media screen and (min-width: 1120px) {
  .container {
    height: 100vh;
  }

  .card__container {
    grid-template-columns: repeat(3, 1fr);
  }
  .card__img {
    width: 348px;
  }
  .card__data {
    width: 316px;
    padding-inline: 2.5rem;
  }
}
h1 {
    text-align: center;
  }

  * {
            margin: 0;
            padding: 0;
            font-family: Arial, sans-serif;
            box-sizing: border-box;
            
        }

        
        /* General Styles */
body {
    font-family: Arial, sans-serif;
    line-height: 1.6;
    margin: 0;
    padding: 0;
}

/* Container */
.container {
    max-width: 1200px;
    margin: 0 auto;
    padding: 0 20px;
}

/* About and Contact Sections */
.about, .contact {
    padding: 40px 20px;
    text-align: center;
    background-color: #f4f4f4;
    margin-bottom: 40px;
}

.about h2, .contact h2 {
    font-size: 2.5em;
    margin-bottom: 20px;
    color: #333;
}

.about p, .contact p {
    font-size: 1.2em;
    color: #666;
    margin: 10px 0;
}

/* Footer */
footer {
    background-color: #333;
    color: #fff;
    padding: 20px 0;
    text-align: center;
}

.foot-panel1 {
    cursor: pointer;
    margin-bottom: 20px;
}

.foot-panel1:hover {
    text-decoration: underline;
}
@keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        
  
 
</style>
</head>
<body>
<header>
        <div class="navbar">
            <div class="nav-logo border">
                <div class="logo"></div>
            </div>
            
            <div class="search-bar">
                <form>
                    <input type="text" name="q" placeholder="Search...">
                    <button type="submit">Search</button>
                </form>
            </div>
            
        </div>
        <div class="panel">
            <div class="panel-bar">
                <p><a href="Girl_kid.php"> Kids Wear </a></p>
                <p><a href="traditional.php"> Traditional Wear </a></p>
                <p><a href="ethnic_wear.php">Ethnic Wear</a></p>
                <p><a href="summer_wear.php">Summer Wear</a></p>
                <p><a href="winter_wear.php">Winter Wear</a></p>
            </div>
        </div>
        <div class="welcome-message">
            Welcome To SK Fashion
        </div>
    </header>
    <div>
          <h1>All Kinds of Fashion Wear<h1>

    </div>
    <div class="shop-section">
        <div class="box1 box ">
            <div class="box-content">
            <h2>Fashion Wear</h2>
            <a href="fashion_wear.php">
                <div class="box-img" style="background-image: url('project_images/fashion6.jpg');"></div>
            </a>
        </div>
        </div>
        <div class="box2 box ">
        <div class="box-content">
            <h2>party Wear</h2>
            <a href="party_Wear.php"><div class="box-img" style="background-image: url('project_images/party_wear 2.jpg');"></div></a>
        </div>
        </div>
        <div class="box3 box">
        <div class="box-content">
            <h2>Casual Wear Dresses</h2>
            <a href="casual_wear.php"><div class="box-img" style="background-image: url('project_images/casual1.jpg');"></div></a>
        </div>
        </div>
        <div class="box4 box">
        <div class="box-content">
            <h2>Shararas</h2>
            <a href="Shararas.php"><div class="box-img" style="background-image: url('project_images/sharara9.jpg');"></div></a>
        </div>
        </div>
        <div class="box5 box">
        <div class="box-content">
            <h2>Kurtas For Women </h2>
            <a href="Kurtas_for_women.php"><div class="box-img" style="background-image: url('project_images/kurta9.jpg');"></div></a>
        </div>
        </div>
        <div class="box6 box">
        <div class="box-content">
            <h2>Kurtas For Men</h2>
            <a href="Kurtas_for_men.php"><div class="box-img" style="background-image: url('project_images/kurtas.jpg');"></div></a>
        </div>
        </div>
        <div class="box7 box">
        <div class="box-content">
            <h2>Men wear</h2>
            <a href="men_Fashion.php"><div class="box-img" style="background-image: url('project_images/men_fashine5.jpg');"></div></a>
        </div>
        </div>
        <div class="box8 box">
        <div class="box-content">
            <h2>jeans Wear</h2>
            <a href="jeans.php"><div class="box-img" style="background-image: url('project_images/jeans5.jpg');"></div></a>
        </div>
        </div>
    </div><br><br>
     
                           <h1>WEDDING COLLECTIONS<h1>
                            <br>
    <div class="container">
        
         <div class="card__container">
            <article class="card__article">
               <img src="project_images/bridal.jpg" alt="image" class="card__img">
               <div class="card__data">
                  <h2 class="card__title">Bridal collections</h2>
                  <a href="bridal_collections.php" class="card__button">Click here for More collections</a>
               </div>
            </article>

            <article class="card__article">
               <img src="project_images/reception1.jpg" alt="image" class="card__img">
               <div class="card__data">
                  <h2 class="card__title">Reception Outfit</h2>
                  <a href="reception.php" class="card__button">Click here for More collections</a>
               </div>
            </article>

            <article class="card__article">
               <img src="project_images/engagment1.jpg" alt="image" class="card__img">
               <div class="card__data">
                  <h2 class="card__title">Engagement Outfit</h2>
                  <a href="engagement_outfit.php" class="card__button">Click here for More collections</a>
               </div><br><br><br><br>

            </article>
            <article class="card__article">
               <img src="project_images/haldi1.jpg" alt="image" class="card__img">

               <div class="card__data">
                  <h2 class="card__title">Haldi Outfit</h2>
                  <a href="haldi_outfit.php" class="card__button">Click here for More collections</a>
               </div>
            </article>
            <article class="card__article">
               <img src="project_images/saree1.jpg" alt="image" class="card__img">

               <div class="card__data">
                  <h2 class="card__title">Saree Collections</h2>
                  <a href="sarees.php" class="card__button">Click here for More collections</a>
               </div>
            </article>
            <article class="card__article">
               <img src="project_images/groom.jpg" alt="image" class="card__img">

               <div class="card__data">
                  <h2 class="card__title">Groom Outfit</h2>
                  <a href="groom_outfit.php" class="card__button">Click here for More collections</a>
               </div><br><br><br>
            </article>
         </div>
      </div><br><br><br><br><br><br><br><br><br>
  
      <footer>
           <div class="foot-panel1">
            Back To Top
        </div>

        <div class="foot-panel2">
            <ul>
               <a>About us</a>
               <a>Contact us</a>
                
            </ul>
        </div>
    </footer>

    <script>
        function scrollToTop() {
            window.scrollTo({ top: 0, behavior: 'smooth' });
        }
    </script>
   <script>
        document.addEventListener("DOMContentLoaded", function() {
            const backToTopBtn = document.querySelector('.foot-panel1');

            // Event listener for clicking the "Back to Top" button
            backToTopBtn.addEventListener('click', scrollToTop);
        });

        document.addEventListener('DOMContentLoaded', function() {
            const slides = document.querySelectorAll('.slideshow img');
            let currentSlide = 0;

            setInterval(() => {
                slides[currentSlide].classList.remove('active');
                currentSlide = (currentSlide + 1) % slides.length;
                slides[currentSlide].classList.add('active');
            }, 2000);
        });

        // Updated search bar functionality
        const searchForm = document.querySelector('.search-bar form');

        searchForm.addEventListener('submit', function(event) {
            event.preventDefault(); // Prevent the default form submission behavior

            const searchInput = document.querySelector('.search-bar input[name="q"]');
            const searchQuery = searchInput.value.toLowerCase();

            // Check if the search query matches any of the predefined keywords
            if (searchQuery.includes('boys kid wear')) {
                window.location.href = 'boys_kid.php';
            } else if (searchQuery.includes('bridal wear')) {
                window.location.href = 'bridal_collections.php';
            } else if (searchQuery.includes('casual wear')) {
                window.location.href = 'casual_wear.php';
            } else if (searchQuery.includes('engagment wear')) {
                window.location.href = 'engagement_outfit.php';
            } else if (searchQuery.includes('ethnic wear')) {
                window.location.href = 'ethnic_wear.php';
            } else if (searchQuery.includes('fashion wear')) {
                window.location.href = 'fashion_wear.php';
            } else if (searchQuery.includes('girl kids wear')) {
                window.location.href = 'girl_kid.php';
            } else if (searchQuery.includes('groom wear')) {
                window.location.href = 'groom_outfit.php';
            } else if (searchQuery.includes('haldi wear')) {
                window.location.href = 'haldi_outfit.php';
            } else if (searchQuery.includes('jeans wear')) {
                window.location.href = 'jeans.php';
            } else if (searchQuery.includes('kurtas for men')) {
                window.location.href = 'kurtas_for_men.php';
            } else if (searchQuery.includes('kurtas for women')) {
                window.location.href = 'kurtas_for_women.php';
            } else if (searchQuery.includes('mens fashion wear')) {
                window.location.href = 'men_fashion.php';
            } else if (searchQuery.includes('party wear')) {
                window.location.href = 'party_wear.php';
            } else if (searchQuery.includes('reception wear')) {
                window.location.href = 'reception.php';
            } else if (searchQuery.includes('sarees wear')) {
                window.location.href = 'sarees.php';
            } else if (searchQuery.includes('summer wear')) {
                window.location.href = 'summer_wear.php';
            } else if (searchQuery.includes('winter wear')) {
                window.location.href = 'winter_wear.php';
            } else if (searchQuery.includes('traditional wear')) {
                window.location.href = 'traditional.php';
            } else {
                window.location.href = 'homepage.php';
            }
        });

       
    </script>
</body>
</html>