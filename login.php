<?php

$conn = mysqli_connect('localhost','root','','hms_db') or die('connection failed');

if(isset($_POST['submit'])){
    $email = $_POST["email"];
    $password = $_POST["password"]; 
    
     
    $sql = "Select * from login where email='$email' AND password='$password'";
    $result = mysqli_query($conn, $sql);
    $num = mysqli_num_rows($result);
    if ($num == 1){
        $login = true;
        session_start();

        $_SESSION['email'] = $email;
        header("location: login_index.php");

    } 
    else{
        echo "<script>alert('invalid');</script>";
    }
}
    


if(isset($_POST['submit1'])){
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);
     $insert = mysqli_query($conn, "INSERT INTO `login`(name,email,password) VALUES('$name','$email','$password')") or die('query failed');
     if(isset($insert))
     {
        echo "<script>alert('successfully register')</script>";
        header('location:login.php');
        exit;
     }
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>FJ Hospital</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <div class="full-page">
        <div class=overlay-text>
            <header>
            <h> FJ HOSPITAL </h>
            <h1>"YOUR HEALTH OUR PRIORITY"</h1>
        </header>
            <p>Welcome to FJ Hospital,a leading healthcare provider committed to delivering exceptional care to our community.Our system offers convenient online appointment scheduling, secure medical record access. Explore our system, schedule an appointment, or contact us today! </p>
        </div>
        <div class="navbar">
           
            <nav>
                <ul id='MenuItems'>
                <li><button class='loginbtn' onclick="document.getElementById('login-form').style.display='block'" style="width:auto;">Login</button></li>
                    <li><button class='loginbtn' onclick="window.location.href='index.php'" style="width:auto;">Admin</button></li>
                </ul>
            </nav>
        </div>
        <div id='login-form'class='login-page'>
            <div class="form-box">
                <div class='button-box'>
                    <div id='btn'></div>
                    <button type='button'onclick='login()'class='toggle-btn'>User</button>
                    <button type='button'onclick='register()'class='toggle-btn'>register</button>
                </div>

                <form  method="post" id='login' class='input-group-login'>
                  
                    <input type='text' name="email" class='input-field'placeholder='Email Id' required >
		    <input type='password'name="password"class='input-field'placeholder='Enter Password' required>
		
		    <button type='submit'name="submit" class='submit-btn'>Log in</button>
        
		 </form>
		 <form   method="post" id='register' class='input-group-register'>
		     <input type='text'class='input-field' name="name" placeholder='First Name' required>
		   
		     <input type='email'class='input-field' name="email" placeholder='Email Id' required>
		     <input type='password'class='input-field' name="password" placeholder='Enter Password' required>
		 

                  <button type='submit1' name="submit1" class='submit-btn'>Log in</button>
                 
	         </form>
            </div>
        </div>
    </div>

    <script>
        var x=document.getElementById('login');
		var y=document.getElementById('register');
		var z=document.getElementById('btn');
		function register()
		{
			x.style.left='-400px';
			y.style.left='50px';
			z.style.left='110px';
		}
		function login()
		{
           
			x.style.left='50px';
			y.style.left='450px';
			z.style.left='0px';
		}
	</script>
	<script>
        var modal = document.getElementById('login-form');
        window.onclick = function(event) 
        {
            if (event.target == modal) 
            {
                modal.style.display = "none";
            }
        }
    </script>
</body>
</html>