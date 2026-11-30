
<!DOCTYPE html>
<html>
<head>
    <title>PHP Practical</title>
</head>
<body>

    <h1><?php echo "Hello, World!"; ?></h1>

    <h2>My Introduction</h2>

    <?php
        $name = "Hamza";
        $marks = 85;

        echo "My name is " . $name;
        echo "<br>";
        echo "My marks are " . $marks;
        echo "<br>";
        echo "Today's date is " . date("d-m-Y");
    ?>

    <h2>Mathematical Calculation</h2>

    <p>
        12 + 8 =
        <?php echo 12 + 8; ?>
    </p>
    <?php echo "Hamza php pe kaam karta hai?"?> 

</body>
</html>
