<?php
include 'db.php';
if(isset($_POST['submit'])){
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $course = $_POST['course'];

    $sql = "INSERT INTO students(name,email,phone,course) VALUE('$name','$email','$phone','$course')";
    if($conn->query ($sql)){
        echo"Data is inserted successfully!";
    }else{
        echo"Error: ".$conn->error;
    }
}
?>
<!DOCTYPE html>
<html>
    <head></head>
    <body>
        <h1>Add New Student</h1>
        <form method="POST" action = "">
            <label>Name:</label>
            <input type = "text"; name="name"><br><br>
            <label>Email:</label>
            <input type = "email"; name="email"><br><br>
            <label>Phone:</label>
            <input type = "text"; name="phone"><br><br>
            <label>Course:</label>
            <input type = "text"; name="course"><br><br>
            <input type ="submit" name="submit" value="Add submit">
        </form>
        <a href ="index.php">Back to list</a>
    </body>
</html>