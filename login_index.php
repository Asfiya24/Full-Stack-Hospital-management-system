<?php

$conn = mysqli_connect('localhost','root','','hms_db') or die('connection failed');

if(isset($_POST['submit'])){

   $name = mysqli_real_escape_string($conn, $_POST['name']);
   $email = mysqli_real_escape_string($conn, $_POST['email']);
   $dob =mysqli_real_escape_string($conn, $_POST['dob']);
   $number =mysqli_real_escape_string($conn, $_POST['number']);
    $gender = mysqli_real_escape_string($conn, $_POST['gender']);
   $address = mysqli_real_escape_string($conn, $_POST['address']);
   $message = mysqli_real_escape_string($conn, $_POST['message']);

   $insert = mysqli_query($conn, "INSERT INTO `appoinment`(name,email,dob,number,gender,address,message) VALUES('$name','$email','$dob','$number','$gender','$address','$message')") or die('query failed');

}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FJ Hospital</title>

    <!-- font awesome cdn link  -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">

    <!-- custom css file link  -->
    <link rel="stylesheet" href="style1.css">

</head>
<body>
    
<!-- header section starts  -->

<header class="header">

    <a href="#" class="logo"> <i class="fas fa-hospital"></i> <strong>FJ</strong>  hospital </a>

    <nav class="navbar">
        <a href="#home">Home</a>
        <a href="#about">About</a>
        <a href="#services">Services</a>
        <a href="#doctors">Doctors</a>
        <a href="#appointment">Appointment</a>
        <a href="#review">Review</a>
        <a href="login.php">Logout</a>
      
    </nav>

    <div id="menu-btn" class="fas fa-bars"></div>

</header>

<!-- header section ends -->

<!-- home section starts  -->

<section class="home" id="home">

    <div class="image">
        <img src="img.png" alt="">
    </div>

    <div class="content">
        <h3>Your Well-being is Our Priority</h3>
        <p> We take a holistic approach to wellness, addressing your physical, mental, and emotional needs. Through a comprehensive range of services, we help you thrive in all aspects of your life.</p>
   
    </div>

</section>

<!-- home section ends -->

<!-- icons section starts  -->

<section class="icons-container">

    <div class="icons">
        <i class="fas fa-user-md"></i>
        <h3>50+</h3>
        <p>Doctors at work</p>
    </div>

    <div class="icons">
        <i class="fas fa-users"></i>
        <h3>500+</h3>
        <p>Satisfied patients</p>
    </div>

    <div class="icons">
        <i class="fas fa-procedures"></i>
        <h3>150+</h3>
        <p>bed facility</p>
    </div>

    <div class="icons">
        <i class="fas fa-ambulance"></i>
        <h3>10+</h3>
        <p>24x7 ambulance</p>
    </div>

</section>

<!-- icons section ends -->

<!-- about section starts  -->

<section class="about" id="about">

    <h1 class="heading"> <span>about</span> us </h1>

    <div class="row">

        <div class="image">
            <img src="about-img.svg" alt="">
        </div>

        <div class="content">
            <h3>take the world's best quality treatment</h3>
            <p>Are you seeking exceptional healthcare services? Look no further than HealWell Hospital, where compassion meets cutting-edge medicine. Our commitment to your well-being is unwavering, and we invite you to experience the difference.</p>
            <p>At FJ Hospital, you are family. We listen, empathize, and tailor treatments to your unique needs.Your comfort and recovery matter to us.</p>
            <a href="#" class="btn"> learn more <span class="fas fa-chevron-right"></span> </a>
        </div>

    </div>

</section>

<!-- about section ends -->

<!-- services section starts  -->

<section class="services" id="services">

    <h1 class="heading"> our <span>services</span> </h1>

    <div class="box-container">

        <div class="box">
            <i class="fas fa-notes-medical"></i>
            <!-- <h3>Free checkups</h3> -->
            <h3>🌟 Free Health Checkup Camp </h3>
               <p> Are you prioritizing your health? Join us for a complimentary health checkup at FJ Hospital. </p>
          
        </div>

        <div class="box">
            <i class="fas fa-ambulance"></i>
            <h3>&#x1F31F;24/7 Ambulance</h3>
            <p>🚑 Emergency Ambulance Services Available 24/7! 🚑<p>

            <p>When every second counts, trust Medulance for swift and reliable emergency medical assistance.</p>
           
        </div>

        <div class="box">
            <i class="fas fa-user-md"></i>
            <h3>&#x1F31F;We have expert doctors</h3>
            <p>Highly skilled surgeons and specialists, recognized for their innovation and dedication, lead a team of well-trained professionals, delivering cutting-edge treatments.</p>
           
        </div>

        <div class="box">
            <i class="fas fa-users"></i>
            <h3>&#x1F31F;well staff facility</h3>
            <p>Our team of world-class physicians, surgeons, and specialists bring decades of experience to the table.</p>
            
        </div>

        <div class="box">
            <i class="fas fa-procedures"></i>
            <h3>🌟bed facility</h3>
            
            <p>At FJ Hospital, we understand that a restful environment is crucial for healing. Our state-of-the-art bed facilities ensure your comfort during your stay.</p>
            
        </div>

        <div class="box">
            <i class="fas fa-heartbeat"></i>
           <h3>🌟Compassionate Care </h3>
            <p> When it comes to your health, choose FJ Hospital where excellence meets empathy. Our commitment to your well-being goes beyond medical expertise; it’s about providing holistic care. </p>
           
        </div>

    </div>

</section>

<!-- services section ends -->



<!-- doctors section starts  -->

<section class="doctors" id="doctors">

    <h1 class="heading"> our <span> Expert </span> <span>doctors</span> </h1>

    <div class="box-container">

        <div class="box">
        <img src="9.jpg" alt="">
            
            <h3>Dr.jawad</h3>
            <span>Cardiologist,Surgeon</span>
            <div class="share">
           
            </div>
        </div>

        <div class="box">
            <img src="2.jpg" alt="">
            <h3>Dr.Furqan</h3>
            <span>Neurologist,Surgeon</span>
            <div class="share">
           
            </div>
        </div>

        <div class="box">
            <img src="3.jpg" alt="">
            <h3>Dr.Alicia</h3>
            <span>Oncologist</span>
            <div class="share">
           
            </div>
        </div>

        <div class="box">
            <img src="8.jpg" alt="">
            <h3>Dr.Alexandre</h3>
            <span>Pedeatrisian</span>
            <div class="share">
           
            </div>
        </div>

        <div class="box">
            <img src="5.jpg" alt="">
            <h3>Dr.Amir</h3>
            <span>Dermatologist</span>
            <div class="share">
            
            </div>
        </div>

        <div class="box">
            <img src="6.jpg" alt="">
            <h3>Dr.Brayden</h3>
            <span>Gynecologist</span>
            <div class="share">
           
            
            </div>
        </div>
        <div class="box">
            <img src="7.jpg" alt="">
            <h3>Dr.Josephine</h3>
            <span>Ophthalmologist</span>
            <div class="share">
                
                </div>
        </div>
        <div class="box">
            <img src="8.jpg" alt="">
            <h3>Dr.Angelika</h3>
            <span>Otolaryngologist</span>
            <div class="share">
            
            </div>
        </div>
        <div class="box">
        <img src="1.jpg" alt="">
            <h3>Dr.Aiday</h3>
            <span>Radiologist</span>
          
        </div>

    </div>

</section>

<!-- doctors section ends -->

<!-- appointmenting section starts   -->

<section class="appointment" id="appointment">

    <h1 class="heading"> <span>appointment</span> now </h1>    

    <div class="row">

        <div class="image">
            <img src="appointment-img.svg" alt="">
        </div>

        <form action="<?php echo $_SERVER['PHP_SELF'];?>" method="post">
        
      
            <h3>make appointment</h3>
            <input type="text"name="name" placeholder="Name" class="box">
            <input type="email"name="email" placeholder="Email" class="box">

            <input type="dob"name="dob" placeholder="dob" class="box">
            
  
            <input type="number"name="number" placeholder="number" class="box">
            <input type="gender"name="gender" placeholder="gender" class="box">
            <input type="address"name="address" placeholder="address" class="box">
            <input type="message"name="message" placeholder="write message" class="box">
            <input type="submit" name="submit" value="appointment now" class="btn">
        </form>

    </div>

</section>

<!-- appointmenting section ends -->

<!-- review section starts  -->

<section class="review" id="review">
    
    <h1 class="heading"> client's <span>review</span> </h1>

    <div class="box-container">

        <div class="box">
            <img src="" alt="">
            <h3>abdul</h3>
            <div class="stars">
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star-half-alt"></i>
            </div>
            <p class="text">Abdul from India recently visited the health check-up department at FJ Hospital. The entire process, from check-in to completion, was seamless. The staff was courteous, helpful, and attentive. Rajnish highly recommends this hospital for similar services.</p>
        </div>

        <div class="box">
            <img src="" alt="">
            <h3>Apsar</h3>
            <div class="stars">
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star-half-alt"></i>
            </div>
            <p class="text">FJ Hospital is one of the best and most trusted hospitals in Asia. Patients have treated some of their relatives there and found it to be an excellent choice.</p>
        </div>

        <div class="box">
            <img src="" alt="">
            <h3>Maheboob</h3>
            <div class="stars">
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star-half-alt"></i>
            </div>
            <p class="text">It’s a well-mannered staff with good coordination with patients.The doctors assisted very well and took good care of patients. Overall experience is satisfactory.</p>
        </div>

    </div>

</section>




<!-- footer -->

<section class="footer">

    <div class="box-container">

       

        <div class="box">
            <h3>our services</h3>
            <a href="#"> <i class="fas fa-chevron-right"></i> dental care </a>
            <a href="#"> <i class="fas fa-chevron-right"></i> message therapy </a>
            <a href="#"> <i class="fas fa-chevron-right"></i> cardioloty </a>
            <a href="#"> <i class="fas fa-chevron-right"></i> diagnosis </a>
            <a href="#"> <i class="fas fa-chevron-right"></i> ambulance service </a>
        </div>

        <div class="box">
            <h3>appointment info</h3>
            <a href="#"> <i class="fas fa-phone"></i> +8801688238801 </a>
            <a href="#"> <i class="fas fa-phone"></i> +8801782546978 </a>
            <a href="#"> <i class="fas fa-envelope"></i> wincoder9@gmail.com </a>
            <a href="#"> <i class="fas fa-envelope"></i> sujoncse26@gmail.com </a>
            <a href="#"> <i class="fas fa-map-marker-alt"></i> sylhet, bangladesh </a>
        </div>

        <div class="box">
            <h3>follow us</h3>
            <a href="#"> <i class="fab fa-faceappointment-f"></i> faceappointment </a>
            <a href="#"> <i class="fab fa-twitter"></i> twitter </a>
            <a href="#"> <i class="fab fa-twitter"></i> twitter </a>
            <a href="#"> <i class="fab fa-instagram"></i> instagram </a>
            <a href="#"> <i class="fab fa-linkedin"></i> linkedin </a>
            <a href="#"> <i class="fab fa-pinterest"></i> pinterest </a>
        </div>

    </div>

    <div class="credit"> created by <span>jawad and furqan</span> | all rights reserved </div>

</section>

<!-- footer section ends -->


<!-- js file link  -->
<script src="js/script.js"></script>
</body>
</html>