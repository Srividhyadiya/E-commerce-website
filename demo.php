<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <style>
        /* Your CSS styles here */
        * {
            margin: 0;
            font-family: Arial;
            box-sizing: border-box;
        }
        header {
        /* Add your header styles */
        position: relative;
        z-index: 2; /* Ensure header is on top */
         }

        .navbar {
            height: 80px;
            background-color:  ;
            color: black;
            display: flex;
            align-items: right;
            justify-content:space-evenly;
        }

        .nav-logo {
            height: 50px;
            width: 100px;
        }

        .logo {
            background-image: url("/images/logo.jpg");
            background-size: cover;
            height: 60px;
            width: 70%;
        }

        .border {
            border: 4px solid transparent;
            border-radius:50px;
            padding:10px;
        }

        .border:hover {
            border: 2px solid white;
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

        .search-icon {
            margin-left: 10px; /* Adjust the margin as needed */
        }
        .nav-search{
            display:flex;
            justify-content:center;
            background-color:#febd68;
            height:70px;
            width: 700px;;
            border-radius:50px;
            
        }
        .search-select{
            background-color:#f3f3f3;
            width:50px;
            text-align:center;
            border-top-left-radius:4px;
            border-bottom-left-radius:30px;
            border:none;

        }
        .search-input{
            width:600px;
            border:none;

        }
        .search-icon{
          width:70px;  
          display:flex;
          justify-content:center;
          align-items:center;
          font-size:1.3rem;
          background-color:#febd68;
          border-top-right-radius: 4px;
          border-bottom-right-radius:4px;
          color:#0f1111;

        }
        .panel{
            height:40px;
            background-color:black;
            display:flex;
            
            color:white;
            align-items:center;
            justify-content:center;
        }
        .panel-bar p{
            display:inline;
            margin-left:50px;
        }
        .panel-bar a{
            color:white;
            text-decoration:none;
        }
       

        .panel-bar{
            width:70%;
            font-size:0.85rem;
        }
        .hero-section{
           
            height:600px;
            background-size:cover;
            display:flex;
            justify-content:center;
            align-items:flex-end;
            position: relative;
            z-index: 1;
            
        }
        .slideshow img {
        display: none;
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
    }

    .slideshow img.active {
        display: block;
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
            background-color: #e2e7e6;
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
            background-color:#37475a;
            color:white;
            height:50px;
            display:flex;
            justify-content:center;
            align-items:center;
            font-size:0.85rem;

        }
        footer{
            margin-top:15px;
        }
        .foot-panel2{
            background-color:#222f3d;
            color:white;
            height:300px;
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
    background:white;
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
    background:#7d2ae8;
    margin-top:30px;
    width:100%;
    padding:10px 0;
    border-radius:10px;
    color:white;
   
}
.form-container1 .button1{
    background:#7d2ae8;
    margin-top:30px;
    width:100%;
    padding:10px 0;
    border-radius:10px;
    color:white;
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

         

        </div>
         

        <div class="panel">
            <div class="panel-bar">
                <p><a href="Girl_kid.php"> KIDS WEAR FOR GIRLS</a></p>
                <p><a href="Boy_kid.php">KIDS WEAR FOR BOYS</a></p>
                <p><a href="traditional.php">TRADITIONAL WEAR</a></p>
                <p><a href="summer_wear.php">SUMMER WEAR</a></p>
                <p><a href="winter_wear.php">WINTER WEAR</a></p>
            </div>
        </div>
        
    </header>
    <div class="hero-section">
    <div class="slideshow">
    
        <img src="/project_images/glass1.jpg" alt="Slide 1">
        <img src="/project_images/glass2.jpg" alt="Slide 2">
        <img src="/project_images/glass3.jpg" alt="Slide 3">
        
    </div>
    </div>
   
    <section class="home">
        <div class="form-container">
        <i class="fa fa-times form-close"></i>
        <div class="forms-wrapper">
            <div class=" form login-form">
                 <form action="#">
                    <h2>login</h2>
                    <div class="input-box">
                        <input type="email" placeholder="enter your email id" requried/>
                        <i class="fa fa-envelope"></i><br><br>
                    </div>
                    <div class="input-box">
                        <input type="password" placeholder="enter your password" required/>
                        <i class="fa fa-lock"></i>
                        <i class="fa fa-eye-slash pw-hide"></i>
                    </div>
                    <div class="option-field">
                        <span class="checkbox" >
                            <input type="checkbox" id="check">
                            <label for="check">remember me</label>
                        </span>
                        <a href="#" class="forgot-pw">forgot password?</a>
                    </div>
                <button class="button"> Login Now</button>
                
                <div class="login-signup">
                    already have an account? <a href="#" id ="signup">Signup</a>
                    </form>
                </div>
                
               
            </div>
        </div>
        </div>
    </section>

<!---section 2---->
<section class="home1">
        <div class="form-container1">
        <i class="fa fa-times form-close1"></i>
        <div class="forms-wrapper1">
            <div class=" form signup-form">
                 <form action="#">
                    <h2>Signup</h2>
                    <div class="input-box">
                        <input type="email" placeholder="enter your email id" requried/>
                        <i class="fa fa-envelope"></i><br><br>
                    </div>
                    <div class="input-box">
                    <input type="number" placeholder="enter your phone number" required/> <!-- Corrected spelling -->
                    <i class="fa fa-phone-arrow-up-right"></i><br><br> <!-- Removed the extra closing </i> tag -->
                    </div>

                    <div class="input-box">
                        <input type="password" placeholder="create new  password" required/>
                        <i class="fa fa-lock"></i>
                        <i class="fa fa-eye-slash"></i>
                    </div>
                    <div class="input-box">
                        <input type="password" placeholder="confirm your password" required/>
                        <i class="fa fa-lock"></i>
                        <i class="fa fa-eye-slash"></i>
                    </div>
                    
                  
                <button class="button1"> Signup Now</button>
                
                <div class="login-signup">
                    already have an account? <a href="#" id ="login">Login</a>
                    </form>
                </div>


            </div>
        </div>
        </div>
    </section>



    <div class="shop-section">
        <div class="box1 box ">
            <div class="box-content">
            <h2>Fashion Wear</h2>
            <a href="fashion_wear.php">
                <div class="box-img" style="background-image: url('/images/fashion6.jpg');"></div>
            </a>
        </div>
        </div>
        <div class="box2 box ">
        <div class="box-content">
            <h2>party Wear</h2>
            <a href="party_Wear.php"><div class="box-img" style="background-image: url('/images/party_wear 2.jpg');"></div></a>
        </div>
        </div>
        <div class="box3 box">
        <div class="box-content">
            <h2>Casual Wear Dresses</h2>
            <a href="casual_wear.php"><div class="box-img" style="background-image: url('/images/casual1.jpg');"></div></a>
        </div>
        </div>
        <div class="box4 box">
        <div class="box-content">
            <h2>Shararas</h2>
            <a href="Shararas.php"><div class="box-img" style="background-image: url('/images/sharara9.jpg');"></div></a>
        </div>
        </div>
        <div class="box5 box">
        <div class="box-content">
            <h2>Kurtas For Women </h2>
            <a href="Kurtas_for_women.php"><div class="box-img" style="background-image: url('/images/kurta9.jpg');"></div></a>
        </div>
        </div>
        <div class="box6 box">
        <div class="box-content">
            <h2>Kurtas For Men</h2>
            <a href="Kurtas_for_men.php"><div class="box-img" style="background-image: url('/images/kurtas.jpg');"></div></a>
        </div>
        </div>
        <div class="box7 box">
        <div class="box-content">
            <h2>Men wear</h2>
            <a href="men_Fashion.php"><div class="box-img" style="background-image: url('/images/men_fashine5.jpg');"></div></a>
        </div>
        </div>
        <div class="box8 box">
        <div class="box-content">
            <h2>jeans Wear</h2>
            <a href="jeans.php"><div class="box-img" style="background-image: url('/images/jeans5.jpg');"></div></a>
        </div>
        </div>
    </div>
    <div class="gallery-wrap">
        <img src="/images/left.jpg" id="back-btn">
        <div class="gallery">
        <div>
        <a href="sarees.php"><span><img src="/images/saree6.jpg" style="height:350px; width:250px;">Sarees Wear</span></a>
            
        <a href="bridal_collections.php"><span><img src="/images/bridal2.jpg" style="height:350px; width:250px;">Bridal Collections</span></a>

        <a href="reception.php"><span><img src="/images/reception .jpg" style="height:350px; width:250px;">Reception Outfit </span></a>
        
        <a href="haldi_outfit.php"><span><img src="/images/haldi7.jpg" style="height:350px; width:300px;">Haldi Outfit</span></a>

        <a href="groom_outfit.php"><span><img src="/images/groom.jpg" style="height:350px;width: 300px;"> Groom Outfit</span></a>

        <a href="engagement_outfit.php"><span><img src="/images/engagment.jpg" style="height:350px;width:300px;">Engagement Outfit </span></a>

        <a href="ethnic_wear.php"><span><img src="/images/ethnic .jpg" style="height:350px;width:300px;">Ethnic Wear</span></a>
        </div>
       </div>
       <img src="/images/right.jpg" id="front-btn">
    </div>

  
    <footer>
        .   <div class="foot-panel1">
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
       document.addEventListener('DOMContentLoaded', function() {
    const slides = document.querySelectorAll('.slideshow img');
    let currentSlide = 0;

    setInterval(() => {
        slides[currentSlide].classList.remove('active');
        currentSlide = (currentSlide + 1) % slides.length;
        slides[currentSlide].classList.add('active');
    }, 2000);
});


        /**script for scrollling */
        let scrollContainer=document.querySelector(".gallery");
        let backbtn=document.getElementById('back-btn');
        let frontbtn=document.getElementById('front-btn');
        frontbtn.addEventListener("click",()=>{
            scrollContainer.scrollLeft+=900;

        });
        backbtn.addEventListener("click",()=>{
            scrollContainer.scrollLeft-=900;

        });


        document.addEventListener("DOMContentLoaded", function() {
            const formCloseBtn = document.querySelector('.form-close');
            const formContainer = document.querySelector('.form-container');
            const registerBtn = document.querySelector('.nav-register');

            // Function to open the form
            function openForm() {
                formContainer.style.display = 'block';
            }

            // Function to close the form
            function closeForm() {
                formContainer.style.display = 'none';
            }

            // Event listener for closing the form
            formCloseBtn.addEventListener('click', closeForm);

            // Event listener for opening the form when register button is clicked
            registerBtn.addEventListener('click', openForm);
        });
        
        document.addEventListener("DOMContentLoaded", function() {
    const formCloseBtn = document.querySelector('.form-close1');
    const formContainer = document.querySelector('.form-container1');

    // Function to close the form
    function closeForm() {
        formContainer.style.display = 'none';
    }

    // Event listener for closing the form
    formCloseBtn.addEventListener('click', closeForm);
    
});
document.addEventListener("DOMContentLoaded", function() {
    const registerBtn = document.querySelector('.nav-login');
    const formContainer = document.querySelector('.form-container1');

    // Function to display the form
    function displayForm() {
        formContainer.style.display = 'block';
    }

    // Event listener for displaying the form when the icon is clicked
    registerBtn.addEventListener('click', displayForm);
});

/**LINKS FOR SIGNUP AND LOGIN */
document.addEventListener("DOMContentLoaded", function() {
    const signupLinks = document.querySelectorAll('#signup'); // Corrected the selector
    const loginLinks = document.querySelectorAll('#login'); // Corrected the selector
    const loginFormContainer = document.querySelector('.home .form-container');
    const signupFormContainer = document.querySelector('.home1 .form-container1');

    // Add event listeners to all signup links
    signupLinks.forEach(function(link) {
        link.addEventListener('click', function(event) {
            event.preventDefault(); // Prevent the default behavior of the link
            loginFormContainer.style.display = 'none'; // Hide the login form container
            signupFormContainer.style.display = 'block'; 
        });
    });

    // Add event listeners to all login links
    loginLinks.forEach(function(link) {
        link.addEventListener('click', function(event) {
            event.preventDefault(); // Prevent the default behavior of the link
            loginFormContainer.style.display = 'block'; // Show the login form container
            signupFormContainer.style.display = 'none'; // Hide the signup form container
        });
    });
});

        




 

    </script>
</body>
</html>