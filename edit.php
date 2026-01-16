<?php
include 'db.php';
$id = $_GET['id'];

$sql = "SELECT * FROM students WHERE id = $id";
$result = $conn->query($sql);
$student = $result->fetch_assoc();

if(isset($_POST['update'])){
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $course = $_POST['course'];

    $sql = "UPDATE students SET name='$name',email='$email',phone ='$phone', course='$course' WHERE id=$id";
    if($conn->query ($sql)){
        header("Location: index.php");
    }else{
        echo"Error: ".$conn->error;
    }
}
?>

<!DOCTYPE html>
<html>
    <head>
        <title>Edit Student</title>
    </head>
    <body>
        <h2>Edit Student</h2>
        <form method ="POST" action ="">
            Name: <input type="text" name = "name" value="<?php echo $student['name']?>"required><br><br>
            Email: <input type="email" name = "email" value="<?php echo $student['email']?>"required><br><br>
            Phone: <input type="text" name = "phone" value="<?php echo $student['phone']?>"required><br><br>
            Course: <input type="text" name = "course" value="<?php echo $student['course']?>"required><br><br>
            <input type ="submit" name="update" value="Update submit">
        </form>
        <a href ="index.php">Back to list</a>  
    </body>
</html>