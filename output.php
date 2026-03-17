<!DOCTYPE html>
<html>
<head>

<title>Registration Output</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{
background:#f4f6f9;
}

.card{
margin-top:80px;
border-radius:15px;
}

</style>

</head>

<body>

<div class="container">

<div class="card shadow p-4">

<h3 class="text-success text-center">Registration Successful</h3>

<hr>

<?php

function clean($data){
return htmlspecialchars(trim($data));
}

echo "<p><strong>Full Name:</strong> ".clean($_POST['fullname'])."</p>";
echo "<p><strong>Email:</strong> ".clean($_POST['email'])."</p>";
echo "<p><strong>Username:</strong> ".clean($_POST['username'])."</p>";
echo "<p><strong>Password:</strong> ********</p>";
echo "<p><strong>Phone:</strong> ".clean($_POST['phone'])."</p>";
echo "<p><strong>City:</strong> ".clean($_POST['city'])."</p>";
echo "<p><strong>Address:</strong> ".clean($_POST['address'])."</p>";
echo "<p><strong>Gender:</strong> ".clean($_POST['gender'])."</p>";
echo "<p><strong>DOB:</strong> ".clean($_POST['dob'])."</p>";
echo "<p><strong>Hobbies:</strong> ".clean($_POST['hobbies'])."</p>";

?>

</div>

</div>

</body>
</html>