<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form method="POST" action="">
    <h2>Registration Form</h2>

    Name: <input type="text" name="name" required><br>
    Email: <input type="email" name="email" required><br>
    Age: <input type="number" name="age" required><br>
    Company: <input type="text" name="company"><br>
    Mobile: <input type="number" name="mobile" required><br>

    <div class="mobile-box">
      <span class="code">+91</span>
      Alternative: <input type="number" name="alternative">
    </div>

    <input type="submit" value="Submit">
</form>
<?php

$nameErr = $emailErr = $mobileErr = $altErr = "";
$message = "";

$con = mysqli_connect("localhost","root","","form");

if (!$con) {
    die("DB Error");
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = htmlspecialchars($_POST['name']);
    $email = htmlspecialchars($_POST['email']);
    $age = (int)$_POST['age'];
    $company = htmlspecialchars($_POST['company']);
    $mobile = htmlspecialchars($_POST['mobile']);
    $alternative = htmlspecialchars($_POST['alternative']);

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $emailErr = "Invalid email format";
    }

    if (!preg_match("/^[6-9]\d{9}$/", $mobile)) {
        $mobileErr = "Invalid mobile number";
    }

    if ($alternative != "" && !preg_match("/^[6-9]\d{9}$/", $alternative)) {
        $altErr = "Invalid alternative number";
    }

    if ($emailErr == "" && $mobileErr == "" && $altErr == "") {

        if ($age < 18) {
            $message = "<p style='color:red;'>You are not eligible.</p>";
        } else {
            $message = "<p style='color:green;'>You are eligible.</p>";
        }

        $query = "INSERT INTO form (name,email,age,company,mobile,alternative)
                  VALUES ('$name','$email','$age','$company','$mobile','$alternative')";

        mysqli_query($con,$query);

    }
}
if ($emailErr || $mobileErr || $altErr) {
    echo "<p style='color:red;'>$emailErr</p>";
    echo "<p style='color:red;'>$mobileErr</p>";
    echo "<p style='color:red;'>$altErr</p>";
}

echo $message;
?>


</body>
</html>