<?php
session_start();

// If not logged in → redirect
if(!isset($_SESSION['Name'])){
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Patient Dashboard</title>
    <style>
        body{
            font-family: Arial;
            background:#f4f6f9;
            margin:0;
            
        }

        .container{
            width:80%;
            margin:40px auto;
            background:white;
            padding:30px;
            border-radius:10px;
            box-shadow:0 5px 15px rgba(0,0,0,0.1);
        }

        h1{
            text-align:center;
            color:#2F446E;
        }

        .info{
            display:grid;
            grid-template-columns: 1fr 1fr;
            gap:20px;
            margin-top:30px;
        }

        .card{
            background:#f9fafb;
            padding:20px;
            border-radius:8px;
            border-left:5px solid #2BB8A6;
        }

        .card b{
            display:block;
            margin-bottom:5px;
            color:#333;
        }

        .report{
            text-align:center;
            margin-top:30px;
        }

        .report img{
            max-width:100%;
            height:auto;
            border-radius:10px;
            border:1px solid #ccc;
        }

        .logout{
            float:right;
            background:#e74c3c;
            color:white;
            padding:10px 15px;
            text-decoration:none;
            border-radius:5px;
        }
    </style>
</head>

<body>

<div class="container">
    <a href="index.html" class="logout">Logout</a>

    <h1>Patient Dashboard</h1>

    <div class="info">
        <div class="card">
            <b>Name:</b>
            <?php echo $_SESSION['Name']; ?>
        </div>

        <div class="card">
            <b>Age:</b>
            <?php echo $_SESSION['Age']; ?>
        </div>

        <div class="card">
            <b>Doctor:</b>
            <?php echo $_SESSION['Specialist']; ?>
        </div>

        <div class="card">
            <b>Condition:</b>
            <?php echo $_SESSION['Condition']; ?>
        </div>

        <div class="card">
            <b>Patient ID:</b>
            <?php echo $_SESSION['Patient_Id']; ?>
        </div>
    </div>

    <div class="report">
        <h2>Medical Report</h2>
        <a href="image.html">View Report</a>
    </div>

</div>

</body>
</html>