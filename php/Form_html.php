<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Registration</title>
</head>
<body>
    <center>
    <form method="post" action="user.php">
        Name:
        <input type="text" name="name"><br><br>
        Email
        <input type="email" name="email"><br><br>
        Password:
        <input type="password" name="password"><br><br>
        Gender:<br>
        <input type="radio" name="gender" value="Female">Female<br>
        <input type="radio" name="gender" value="Male">Male<br><br>
        Skills:<br>
        <input type="checkbox" name="skills[]" value="Programming">Programming<br>
        <input type="checkbox" name="skills[]" value="Communication">Communication<br>
        <input type="checkbox" name="skills[]" value="Academics">Academics<br><br>
        Course:
        <select name="course">
            <option name="CSE" value="CSE">CSE</option>
            <option name="ECE" value="ECE">ECE</option>
            <option name="EEE" value="EEE">EEE</option>
        </select><br><br>
        <input type="submit" name="submit">
</form>
<center>
</body>
</html>
<?php
    if(isset($_POST["submit"])){
        $name=$_POST["name"];
        $email=$_POST["email"];
        $pass=$_POST["password"];
        $gender=$_POST["gender"] ?? "";
        $skills=$_POST["skills"] ?? [];
        $course=$_POST["course"];

        if(empty($name) || empty($email) || empty($pass) || count($skills)==0 || empty($gender)){
            echo "<br>Enter all values";
        }else if(!(filter_var($email,FILTER_VALIDATE_EMAIL))){
            echo "Enter proper email";
        }else{
            echo "Name:$name<br>Email:$email<br>Gender:$gender<br>Course:$course<br>Skills: ";
            foreach($skills as $s)echo"$s ";
        }
    }
?>
