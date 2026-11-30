
<?php
$name = "";
$course = "";
$level = "";
$interests = [];
$comments = "";
$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = htmlspecialchars($_POST["student"]);
    $course = htmlspecialchars($_POST["course"]);
    $level = htmlspecialchars($_POST["level"]);
    $comments = htmlspecialchars($_POST["notes"]);

    if (isset($_POST["like"])) {
        $interests = $_POST["like"];
    }

    $message = "Registration Successful!";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Student Registration</title>
</head>
<body>

    <h1>Student Registration Form</h1>

    <form action="registration.php" method="post">

        Name:
        <input type="text" name="student" required>
        <br><br>

        Course:
        <select name="course">
            <option>Web Development</option>
            <option>Database Systems</option>
        </select>
        <br><br>

        Interests:
        <input type="checkbox" name="like[]" value="HTML"> HTML

        <input type="checkbox" name="like[]" value="CSS"> CSS

        <br><br>

        Level:
        <input type="radio" name="level" value="Beginner" required>
        Beginner

        <input type="radio" name="level" value="Advanced">
        Advanced

        <br><br>

        Comments:
        <textarea name="notes" rows="3"></textarea>

        <input type="hidden" name="form_id" value="REG-2026">

        <br><br>

        <input type="submit" value="Register">

    </form>

    <?php
    if ($message != "") {
        echo "<h2>$message</h2>";
        echo "Name: $name <br>";
        echo "Course: $course <br>";
        echo "Level: $level <br>";
        echo "Interests: " . htmlspecialchars(implode(", ", $interests)) . "<br>";
        echo "Comments: $comments";
    }
    ?>

</body>
</html>
