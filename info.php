<?php
include 'connect.php';

$ID = isset($_GET['ID']) ? intval($_GET['ID']) : 0;

$sql = "SELECT * FROM doctors WHERE ID = $ID";
$result = mysqli_query($conn, $sql);

if ($result && mysqli_num_rows($result) > 0) {
    $row = mysqli_fetch_assoc($result);

    $image = $row['Image'];
    $name = $row['Doctor Name'];
    $specialization = $row['Specialization'];
    $description = $row['Description'];
} else {
    echo "Doctor not found";
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Doctor Info</title>

<style>
body{
    font-family: Arial;
    background: linear-gradient(to right, white, lightgreen);
}

.container{
    width: 70%;
    margin: 100px auto;
    background: white;
    padding: 30px;
    border-radius: 10px;
    box-shadow: 0 10px 25px rgba(0,0,0,0.2);
    text-align: center;
}

.container img{
    width: 200px;
    height: 200px;
    border-radius: 50%;
    object-fit: cover;
}

h2{
    margin: 10px 0;
}

.section{
    margin-top: 20px;
    text-align: justify;
}
</style>

</head>
<body>

<div class="container">

<img src="<?php echo $image; ?>">

<h2><?php echo $name; ?></h2>
<p><?php echo $specialization; ?></p>

<div class="section">
    <h3>Profile</h3>
    <p><?php echo $description; ?></p>
</div>

<br>
<a href="doctors.php">⬅ Back to Doctors</a>

</div>

</body>
</html>