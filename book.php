<?php session_start(); ?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>book</title>



    <!-- custom css file link  -->
    <link rel="stylesheet" href=css/style.css>

   <script>
      $(document).ready(function(){
          $(".scroll-top").click(function() {
              $("html, body").animate({ 
                  scrollTop: 0 
              }, "slow");
              return false;
          });
      });
   </script>
   <style>

.heading {
  background-size: cover !important;
  background-position: center !important;
  padding-top: 10rem;
  padding-bottom: 15rem;
  display: flex;
  align-items: center;
  justify-content: center;
}
.heading h1 {
  font-size: 10rem;
  text-transform: uppercase;
  color: white
  
}

       #head{
              font-size:100%;

       }
       body {
    font-family: Arial, sans-serif;
    background-color: #f4f4f4;
    margin: 0;
    padding: 0;
}

.booking-container {
    width: 50%;
    margin: 50px auto;
    background: white;
    padding: 20px;
    box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
}

h1 {
    text-align: center;
    color: #333;
}

form {
    display: flex;
    flex-direction: column;
}

label {
    margin: 10px 0 5px;
}

input, select, textarea, button {
    padding: 10px;
    margin-bottom: 20px;
    border: 1px solid #ddd;
    border-radius: 5px;
}

button {
    background-color: #28a745;
    color: white;
    border: none;
    cursor: pointer;
}

button:hover {
    background-color: #218838;
}

.confirmation-message {
    display: none;
    text-align: center;
    margin-top: 20px;
    color: #28a745;
    font-weight: bold;
}

       
    </style>
    
</head>

<body>

    
<nav>
            <img src="./files/logo.png" class="logo" alt="Logo" title="Book&Go">

            <ul class="navbar">
                <li>
                <a href="./index.php">Home</a>
                <a href="./index.php#locations">Locations</a>
                <a href="./index.php#package">Packages</a>
                <a href="./about.php">About Us</a>
                <a href="./contact.php">Contact Us</a>
                <a href="./viewbooking.php">View Booking</a>
                <a href="admin">Admin</a>
                </li>
            </ul>
        </nav>
   
    <!-- header section  -->

    <div class="heading" style="background:url(img/header-bg-3.png) no-repeat">
    <h1>book now</h1>
    </div>

  <!-- booking section start  -->
  
    <div class="booking-container" >
        <h1>Book Your Trip</h1>
        <form action="book_form.php" method="POST" >

            <label for="Name">Name:</label>
            <input type="text" id="name" name="name" required>
            
            <label for="Email">Email :</label>
            <input type="text" id="email" name="email" required>
            
            <label for="number">Number :</label>
            <input type="text" id="number" name="number" required>
            
            <label for="adress">Adress :</label>
            <input type="text" id="adress" name="adress" required>
           
            
            <label for="FromDate">FromDate:</label>
            <input type="date" id="FromDate" name="fromdate" required>
            
            <label for="ToDate">ToDate:</label>
            <input type="date" id="ToDate" name="todate" required>


            <div class="inputBox">
               <span>Destination:</span>
               <select name="destination" id="destination">
                  <option value="">Select a destination</option>
                  <option value="India-kashmir">India-kashmir</option>
                  <option value="France-paris">France-paris</option>
                  <option value="Turkey-Istanbul">Turkey-Istanbul</option>
                  <option value="Indonesia-Bali">Indonesia-Bali</option>
                  <option value="United Arab Emirates-Dubai">United Arab Emirates-Dubai</option>
                  <option value="Switzerland-Geneva">Switzerland-Geneva</option>
                  <option value="Italy-Rome">Italy-Rome</option>
                  <option value="rajasthan">triangle,udaypur-rajasthan</option>
                  <option value="Kach-gujarat">kachh Gujarat</option>

               </select>
            </div>

            <label for="members">Members:</label>
            <input type="members" id="members" name="members" required>

            <div class="inputBox">
               <span>Package:</span>
               <select name="package" id="package-select">
                  <option value="">Select a package</option>
                  <option value="bronze">bronze</option>
                  <option value="silver">silver</option>
                  <option value="gold">gold</option>
                  <option value="platinum">platinum</option>
                  <option value="family">family package</option>
                  <option value="group">gorup package</option>
                  <option value="couple">couple package</option>

               </select>
            </div>
                      
            <button type="submit" name="booksend" herf="#" class="submitbtn">book now</button>
        </form>
        
    </div>

  <!-- <button type="button" class="scroll-top" ><i class="fa fa-angle-double-up" aria-hidden="true"></i></button> -->

 <!-- booking section end  -->






    <!-- footer section  -->
    <section class="footer">
    <div class="foot">
        <div class="footer-content">
            
            <div class="footlinks">
                <h4>Quick Links</h4>
                <ul>
                    <li><a href="Book.php">Book</a></li>
                    <li><a href="about.php">About Us</a></li>
                    <li><a href="contact.php">Contact Us</a></li>
                </ul>
            </div>

            <div class="footlinks">
                <h4>Connect</h4>
                <div class="social">
                <a href="https://www.facebook.com/" target="_blank"><i class='bx bxl-facebook'></i></a>
                    <a href="https://www.instagram.com/" target="_blank"><i class='bx bxl-instagram' ></i></a>
                    <a href="https://www.twitter.com/" target="_blank"><i class='bx bxl-twitter' ></i></a>
                    <a href="https://www.linkedin.com/in/" target="_blank"><i class='bx bxl-linkedin' ></i></a>
                    <a href="https://www.youtube.com/" target="_blank"><i class='bx bxl-youtube' ></i></a>
                    <a href="https://www.wikipedia.org/" target="_blank"><i class='bx bxl-wordpress' ></i></a>
                    <a href="https://github.com/" target="_blank"><i class='bx bxl-github'></i></a>
                </div>
            </div>
            
        </div>
    </div>

    <div class="end">
        <p>Copyright © 2025 Book&Go All Rights Reserved.<br></p>
    </div>
</section>
  

<!-- custom js file link  -->

<script src="js/script.js"></script>
</body>
</html>