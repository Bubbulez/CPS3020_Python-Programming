<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rectangle Area Calculator</title>
</head>
<body>

    <h1>Rectangle Area Calculator</h1>

    <h2>Created by Delali Doe</h2>

    <p>
        This application calculates the area of a rectangle using the formula:
        <strong>Area = Length × Width</strong>
    </p>

    <form method="POST">

        <label>Length:</label>
        <input type="text" name="length">

        <br><br>

        <label>Width:</label>
        <input type="text" name="width">

        <br><br>

        <input type="submit" value="Calculate Area">

    </form>

<?php

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $length = $_POST["length"];
    $width = $_POST["width"];

    $command = escapeshellcmd("python3 area.py $length $width");

    $output = shell_exec($command);

    echo "<h3>Result:</h3>";
    echo "<p>$output</p>";
}

?>

</body>
</html>
