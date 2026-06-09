<?php
include 'connect.php';

$sql = "SELECT ID FROM doctors LIMIT 4";
$result = mysqli_query($conn, $sql);

$row1 = mysqli_fetch_assoc($result);
$row2 = mysqli_fetch_assoc($result);
$row3 = mysqli_fetch_assoc($result);
$row4 = mysqli_fetch_assoc($result);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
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
            nav a:hover, nav a.active{
                padding: 1rem;
                border-radius: 0.5rem;
                border-bottom: 0.5rem solid grey;
            }
        }
        nav a:hover, nav a.active{
        padding: 1rem;
        border-radius: 0.5rem;
        border-bottom: 0.5rem solid grey;
        color: rgb(104, 80, 2);
        }
        .card {
            margin-top: 10rem; /* push below header */
            width: 90%;
            max-width: 1000px;
            padding: 2rem;
            margin-left: auto;
            margin-right: auto;
            background-color: rgba(255, 255, 255, 0.3);
            border-radius: 1rem;
            backdrop-filter: blur(10px);
            text-align: center;
        }
        .card h2 {
            font-size: 2.5rem;
            margin-bottom: 2rem;
        }
        .card-container {
            display: grid;
            grid-template-columns: repeat(3, 1fr); /* 3 columns */
            gap: 1.5rem;
        }
        .card-container h3 {
            background: rgba(40, 0, 134, 0.516);
            color: white;
            padding: 1rem;
            border-radius: 0.5rem;
            font-size: 1.4rem;
            transition: 0.3s;
            cursor: pointer;
        }

        .card-container h3:hover {
            background: rgb(2, 206, 242);
            transform: scale(1.05);
        }
        @media(max-width: 900px){
            .card-container {
                grid-template-columns: repeat(2, 1fr); /* 2 columns */
            }
        }
        @media(max-width: 500px){
            .card-container {
                grid-template-columns: 1fr; /* 1 column on mobile */
            }
        }
        h3{
            border: none;
            border-bottom: 3px solid black;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
            margin: 1rem 0;
            color: white;
            padding: 0.5rem 2rem;
            border-radius: 0.5rem;
        }
        .doctor-section {
            width: 90%;
            margin: 5rem auto 0rem; /* space top + bottom */
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 2.5rem;
        }
        .doctor-card {
            background: #f5f5f5;
            border-radius: 1rem;
            overflow: hidden;
            text-align: center;
            padding-bottom: 1.5rem;
            transition: 0.3s ease;
        }
        .doctor-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.2);
        }
        .doctor-card img {
            width: 100%;
            height: 250px;
            object-fit: cover;
        }
        .doctor-card h3 {
            font-size: 1.8rem;
            margin-top: 1rem;
            color: black;
            background: none;
        }
        .doctor-card p {
            font-size: 1.4rem;
            color: gray;
        }
        @media(max-width: 1000px){
            .doctor-section {
                grid-template-columns: repeat(2, 1fr);
            }
        }
        @media(max-width: 500px){
            .doctor-section {
                grid-template-columns: 1fr;
            }
        }
        .footer{
            position: relative;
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
<body>
    <header>
        <a href="index.html" class="logo"><img src="logo.png" alt=""></a>
        <nav>
            <a href="index.html">Home</a>
            <a href="About.html">About</a>
            <a href="services.html">Services</a>
            <a href="patient.php">Patient Portal</a>
            <a href="doctors.php" class="active">Doctors</a>
            <a href="contact.php">Contact</a>
        </nav>
    </header>
    <div class="card">
        <h2>Meet Our Specialists</h2>
        <div class="card-container">
            <h3>All Departments</h3>
            <h3>Anesthesiology</h3>
            <h3>Cardiology</h3>
            <h3>Dental</h3>
            <h3>Dermatology</h3>
            <h3>24x7 Emergency & Trauma Care</h3>
            <h3>ENT(Ear, Nose & Throat)</h3>
            <h3>Gastroenterology and Hepatology</h3>
            <h3>GI and HPB Surgery</h3>
            <h3>Internal Medicine</h3>
            <h3>GI Surgery and Digestive Disease</h3>
            <h3>Orthopedics</h3>
        </div>
    </div>
    <div class="doctor-section">

    <div class="doctor-card">
        <a href="info.php?ID=<?php echo $row1['ID']; ?>">
            <img src="Dr.prashant.png">
        </a>
        <h3>Dr. Prashant Ghole</h3>
        <p>Orthopedics</p>
    </div>

    <div class="doctor-card">
        <a href="info.php?ID=<?php echo $row2['ID']; ?>">
            <img src="riya.png">
        </a>
        <h3>Dr. Riya Chakradhar</h3>
        <p>Gynaecology</p>
    </div>

    <div class="doctor-card">
        <a href="info.php?ID=<?php echo $row3['ID']; ?>">
            <img src="Dr.khusbukapali.png">
        </a>
        <h3>Dr. Khusbu Kapali</h3>
        <p>Pediatrician</p>
    </div>

    <div class="doctor-card">
        <a href="info.php?ID=<?php echo $row4['ID']; ?>">
            <img src="Dr.dilish.png">
        </a>
        <h3>Dr. Dilish KC</h3>
        <p>Internal Medicine</p>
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