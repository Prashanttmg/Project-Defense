<?php
session_start();
$conn = mysqli_connect("localhost","root","","kuma");

if(isset($_POST['login'])){
    $User = $_POST['name'];
    $Password = $_POST['password'];

    $sql = "SELECT * FROM patient WHERE Username='$User' AND Password='$Password'";
    $result = mysqli_query($conn,$sql);

    if(mysqli_num_rows($result) > 0){
        $row = mysqli_fetch_assoc($result);

        // Store all data in session
        $_SESSION['Name'] = $row['Name'];
        $_SESSION['Age'] = $row['Age'];
        $_SESSION['Specialist'] = $row['Specialist'];
        $_SESSION['Condition'] = $row['P_Condition'];
        $_SESSION['Report'] = $row['Report'];
        $_SESSION['Patient_Id'] = $row['Patient_Id'];

        header("Location: dashboard.php");
        exit();
    } else {
        echo "Invalid Login";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        html{
            background: rgb(46, 39, 91);
        }
        #main{
            display:flex;
            border:1px solid;
            width:60%;
            height:60vh;
            margin-left:20%;
            margin-top:20vh;
            border-radius:20px;
        }
        img{
            width:150px;
            height:70px;
            margin-top:12px;
        }
        #head{
            display:flex;
            gap:30px;
            margin-left:5%;
        }
        #left{
            width:50%;
            padding-top:5%;
            background-color:lightgrey;
            border-radius:20px 0px 0px 20px;
        }
        #right{
            border-left:1px solid;
            width:50%;
            background-color:#2BB8A6;
            border-radius: 0px 20px 20px 0px;
        }
        fieldset{
            height:80%;
            margin:10%;
            border-radius:20px;
            padding-left:12%;
            background-color:white;
            border-color:#2F446E;
            box-shadow:2px 2px #2F446E;
        }
       
        button{
            width:82.5%;
            margin:10px;
            height:35px;
            background-color:#2F446E;
            border: 1px solid #ccc;
            outline:none;
            color:white;
            margin-bottom:30px;
        }
        input{
            width:80%;
            margin:10px;
            height:30px;
            border: 1px solid #ccc;
            outline:none;
        }
        button:hover{
            background-color:#2BB8A6;
        }
        input:focus{
            border-color:#2BB8A6;
        }
        a:hover{
            color:#2BB8A6;
        }
        #min{
            border:1px solid lightgrey;
            border-radius:20px;
            padding-left:8px;
            padding:8px;
            width:80%;
            margin-right:8%;
            margin-left:8%;
            background-color:white;
            text-align:justify;
            height:30%;
        }
        hr{
            width:80%;
        }
        #s{
            margin:20px;
        }
        #r{
            margin:8%;
        }
        #a{
            margin-left:10px;
        }
        b{
            font-weight:normal;
            margin-left:10px;
        }
    </style>
</head>
<body>
    <div id="main">
        <div id="left">
            <div id="head">
            <div><img src="logo.png" alt=""></div>
            <div><h2>Patient Portal</h2>
            <p>Patient Medical Records</p></div><br>
            </div><br><br>
            <div id="min">
                <p id="s">Get instant and secure access to your medical records,
                appointments, and prescriptions. Manage your healthcare 
                journey conveniently from anywhere, anytime.</p>
            </div><br>
            <hr>
            <p id="r">24/7 Medical Record Access</p>
        </div>
        <div id="right">
            <fieldset>
            <h2 id="a">Sign In to Your Account</h2>
            <form action="" method="POST">
                <b>Username</b>
                <br>
                <input type="text" name="name"><br>
                <b>Password</b>
                <br>
                <input type="password" name="password"><br>
                <button name="login">Sign In</button><br>
                <a href="" id="a" >Forgot Password?</a>
            </form></fieldset>
        </div>
    </div>
<?php
$conn = mysqli_connect("localhost","root","","kuma");

if(isset($_POST['login'])){
    $User = $_POST['name'];
    $Password = $_POST['password'];

    // FIXED variable name ($Password instead of $Pass)
    $sql = "SELECT Name, Age, Specialist, P_Condition, Report, Patient_Id FROM patient WHERE Username='$User' AND Password='$Password'";
    
    $result = mysqli_query($conn,$sql);

    if(mysqli_num_rows($result) > 0){
        echo "<div id='result'>";
        echo "<h2>Patient Details</h2>";

        while($row = mysqli_fetch_assoc($result)){
            echo "<p><b>Name:</b> ".$row['Name']."</p>";
            echo "<p><b>Age:</b> ".$row['Age']."</p>";
            echo "<p><b>Doctor:</b> ".$row['Specialist']."</p>";
            echo "<p><b>Condition:</b> ".$row['P_Condition']."</p>";
            echo "<p><b>Report:</b> ".$row['Report']."</p>";
            echo "<p><b>Patient ID:</b> ".$row['Patient_Id']."</p>";
        }

        echo "</div>";
    } else {
        echo "<div id='result'><p>Invalid Login Details</p></div>";
    }
}
?>
</body>
</html>
