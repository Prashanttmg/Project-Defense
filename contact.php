<?php
    include 'connect.php';
    if(isset($_POST['submit'])){
        $Name=$_POST['name'];
        $Email=$_POST['email'];
        $Phone=$_POST['phone'];
        $Message=$_POST['message'];

        $sql="INSERT INTO message(Name, Email, Phone, Message)
        VALUES ('$Name', '$Email', '$Phone', '$Message')";
        $result= mysqli_query($conn,$sql);
        if($result){
           header("Location: http://localhost/project/success.html");
           exit(); 
        } else {
           echo "Error: " . mysqli_error($conn);
        }
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Contact Form</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<style>
    *{
        margin: 0;
        padding: 0;
        box-sizing: border-box;
        text-decoration: none;
        border: none;
        outline: none;
        font-family:'Poppins', sans-serif;
        }
        html{
            font-size: 62.5%;
        }
        body{
            width: 100%;
            height: 100vh;
            overflow-x: hidden;
            background: linear-gradient(to right, white, rgb(36, 246, 123));
            color:  black;
        }
        header{
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            padding: 1rem 9%;
            background-color: transparent;
            filter: drop-shadow(10px);
            display: flex;
            justify-content: space-between;
            align-items: center;
            z-index: 100;
            background: linear-gradient(to right, white, rgb(26, 179, 230));
        }
        img{
            padding: 0;
            height: 5rem;
            cursor: pointer;
            transition: 0.5s ease;
        }
        .logo:hover{
            transform: scale(1.1);
        }
        nav a{
            font-size: 1.8rem;
            color: black;
            margin-left: 4rem;
            font-weight: 500;
            transition: 0.3s ease;
            border-bottom: 3px solid transparent;
        }
        nav a:hover, nav a.active{
            color: white;
            border-bottom: 3px solid white;
        }
        @media(max-width:995px){
        nav{
            position: absolute;
            top: 100%;
            right: 0;
            width: 40%;
            border-left: 3px solid grey;
            border-bottom: 3px solid grey;
            border-bottom-left-radius: 2rem;
            padding: 1rem solid;
            background-color: black;
            border-top: 1rem solid black;
        }
        nav.active{
                display: block;
        }
        nav a{
                display: block;
                font-size: 2rem;
                margin: 3rem 0;
        }
    }
    .container {
        display: flex;
        gap: 40px;
        max-width: 1100px;
        margin: 10% auto 0;
        font-size: 1.6rem;
    }
    nav a:hover, nav a.active{
        padding: 1rem;
        border-radius: 0.5rem;
        border-bottom: 0.5rem solid grey;
        color: rgb(104, 80, 2);
    }
    .info {
        width: 50%;
        color: #13064e;
    }
    .info h3 {
        margin-bottom: 10px;
    }
    .info p {
        margin: 5px 0 20px;
        color: #0f050d;
    }
    .form-box {
        width: 50%;
        background: rgb(2, 10, 79);
        padding: 30px;
        border-radius: 15px;
        color: #fff;
    }
    .form-box h2 {
        text-align: center;
        margin-bottom: 20px;
    }
    .form-group {
        margin-bottom: 15px;
    }

    input, textarea {
        width: 100%;
        margin-top: 15px;
        padding: 12px 15px;
        border-radius: 8px;
        border: none;
        border-radius: 5px;
        background: #eee4ec;
        font-size: 14px;
    }

    textarea {
        height: 100px;
        resize: none;
    }
    .error {
        color: rgb(223, 223, 63);
        font-size: 12px;
        margin-top: 5px;
        display: none;
    }
    button {
        width: 100%;
        padding: 15px;
        background: #5fec64;
        border: none;
        border-radius: 25px;
        font-weight: bold;
        cursor: pointer;
        margin-top: 10px;
    }

    button:hover {
        background: #4394b9;
    }
    .footer{
            position: fixed;
            bottom: 0;
            width: 100%;
            padding: 1.5rem 9%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: linear-gradient(to right, white, rgb(26, 179, 230));
        }
        .footer h2{
            font-size: 1.5rem;
            color: black;
        }
        .social-icons a{
            color: black;
            margin-left: 15px;
            font-size: 1.8rem;
            transition: 0.3s;
        }
        .social-icons a:hover{
            color: white;
            transform: scale(1.2);
        }
</style>
</head>
<body>
<header>
        <a href="index.html" class="logo"><img src="logo.png" alt=""></a>
        <nav>
            <a href="index.html">Home</a>
            <a href="About.html">About</a>
            <a href="services.html">Services</a>
            <a href="patient.php">Patient Portal</a>
            <a href="doctors.php">Doctors</a>
            <a href="contact.php" class="active">Contact</a>
        </nav>
    </header>
<div class="container">
    <iframe
  src="https://www.google.com/maps?q=Jawalakhel,Lalitpur,Nepal&output=embed"
  width="600"
  height="450"
  style="border:0;"
  allowfullscreen=""
  loading="lazy">
</iframe>
    <div class="info">
        <p>For any inquiries, kindly call or drop us a line.</p>

        <h3>ADDRESS</h3>
        Jawalakhel, Lalitpur</p>

        <h3>TELEPHONE NUMBER</h3>
        <p>01-5921710, 9512207, 9512370, 5143216</p>

        <h3>EMAIL</h3>
        <p>info@Kuma Lifecare.com<br>appointment@kuma Lifecare.com</p>

        <h3>OPENING HOURS</h3>
        <p>Sunday to Saturday: 7:00 am - 9:00 pm</p>
        <p>Emergency Services Available 24/7.</p>
    </div>
    <div class="form-box">
        <h2>Drop us a Line</h2>

        <form method="POST" >

            <div class="form">
                <input type="text" id="name" name="name" placeholder="Enter your name" required>
            </div>

            <div class="form">
                <input type="email" id="email" name="email" placeholder="Enter your email" required>
            </div>

            <div class="form">
                <input type="text" id="phone" name="phone" placeholder="Enter your phone number" required>
            </div>
            <div class="form">
                <textarea id="message" name="message" placeholder="Write your message" required></textarea>
            </div>
            <button type="submit" name="submit">SUBMIT NOW</button>
        </form>
    </div>

</div>
<div class="footer">
            <h2>&copy;2021,Kuma lifeCare Hospital. All right Reserved</h2>
            <div class="social-icons">
            <a href="https://www.facebook.com"><i class="fab fa-facebook-f"></i></a>
            <a href="https://www.instagram.com"><i class="fab fa-instagram"></i></a>
            <a href="https://www.linkedin.com"><i class="fab fa-linkedin-in"></i></a>
        </div>
</body>
</html>
