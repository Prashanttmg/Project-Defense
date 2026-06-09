<?php
    include 'connect.php';
    if(isset($_POST['submit'])){
        $Specialist=$_POST['specialist'];
        $Name=$_POST['name'];
        $Age=$_POST['age'];
        $Phone=$_POST['Phone'];
        $Email=$_POST['email'];
        $Date=$_POST['date'];
        $Time=$_POST['time'];
        $Message=$_POST['message'];

        $sql="INSERT INTO kumalifecare(Specialist, Name, Age, Phone, Email, Date, Time, Message)
        VALUES ('$Specialist', '$Name', '$Age', '$Phone', '$Email', '$Date', '$Time', '$Message')";
        $result= mysqli_query($conn,$sql);
        
        if($result){
            header("Location:http://localhost/project/success.html");
        }
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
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
        b{
            color: #2BB8A6;
        }
        h1{
            margin-left:5%;
        }
        input:focus{
            border-color:#2BB8A6;
        }
        textarea:focus{
            border-color:#2BB8A6;
        }
        input, select, textarea{
            border: 1px solid #ddd;
            outline: none;
            width:90%;
            margin-left:5%;
            margin-top: 15px;
            padding: 12px 15px;
            border-radius: 8px;
            font-size: 14px;  
            transition: 0.3s ease;
            background: #f9f9f9;
        }
        input:focus, select:focus, textarea:focus{
            border-color:#2BB8A6;
            background: white;
            box-shadow: 0 0 5px rgba(43, 184, 166, 0.3);
        }
        .tick{
            width:15px;
            height:15px;
        }   
        button{
            width: 90%;
            height: 50px;
            margin-top:20px;
            margin-left:5%;
            border-radius: 8px;
            background: linear-gradient(to right, #2F446E, #2BB8A6);
            color:white;
            font-size:16px;
            font-weight: 500;
            cursor: pointer;
            transition: 0.3s;
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 10px;
        }
        button:hover{
           transform: translateY(-2px);
              box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
        }
        fieldset{
            border: none;
            width:40%;
            margin: 8rem auto;
            padding: 30px 20px;
            border-radius: 12px;
            background: white;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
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
            <a href="contact.php">Contact</a>
        </nav>
    </header>
    <div class="container">
        <fieldset>
            <form action="" method="POST">
                <h1>Book an <b>Appointment</b></h1>
                <select name="specialist" id="" required>
                    <option value="Select a specialist">Select a specialist</option>
                    <option value="Dr. Prashant Ghole">Dr. Prashant Ghole</option>
                    <option value="Dr. Riya Chakradhar">Dr. Riya Chakradhar</option>
                    <option value="Dr. Khusbu Kapali">Dr. Khusbu Kapali</option>
                    <option value="Dr. Dilish KC">Dr. Dilish KC</option>
                    <option value="Dr. Arnab Maharjan">Dr. Arnab Maharjan</option>
                </select><br>
                <input type="text" name="name" placeholder="Your name" required><br>
                <input type="number" name="age" placeholder="Your age" required><br>
                <input type="number" name="Phone" placeholder="Phone number" required><br>
                <input type="email" name="email" placeholder="Email Address" required><br>
                <?php
                    echo '<input type="text" name="date" placeholder="Select Date" required
                    onfocus="this.type=\'date\'"
                    onblur="if(!this.value)this.type=\'text\'">';
                ?><br>
                <?php
                    echo '<input type="text" name="time" placeholder="Select Time" required
                    onfocus="this.type=\'time\'"
                    onblur="if(!this.value)this.type=\'text\'">';
                ?><br>
                <textarea name="message" id="" placeholder="Type your message here." required></textarea><br>
                <button type="submit" name="submit"><img src="tick2.png" alt="" class="tick"> Make an Appointment</button>
            </form>
        </fieldset>
        <div class="footer">
            <h2>&copy;2021,Kuma lifeCare Hospital. All right Reserved</h2>
            <div class="social-icons">
            <a href="https://www.facebook.com"><i class="fab fa-facebook-f"></i></a>
            <a href="https://www.instagram.com"><i class="fab fa-instagram"></i></a>
            <a href="https://www.linkedin.com"><i class="fab fa-linkedin-in"></i></a>
        </div>
    </div>
</body>
</html>
