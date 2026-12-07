<!---
Base code taken from example provided in this week's example folder.
Edits by Samuel Sidzyik 11/28/26
Update by Sam 12/6/26
--->
<html>
<body bgcolor='ffa07a'>
<center>
<a href="SidzyikIndex.php">Return to Home Page</a>
</br> </br>

Adding game to table </br></br>
 <form method="post">
    Title:
    <input type="text" name="title"><br>

    Platform:
    <input type="text" name="platform"><br>

    Hours Played:
    <input type="number" name="hoursPlayed"><br>

    Release Year:
    <input type="number" name="releaseYear"><br>

    Favorite:
    <select name="favorite">
        <option value="1">Yes</option>
        <option value="0">No</option>
    </select>
    <br><br>

    <input type="submit" value="Add Game">
</form>
<?php

if ($_SERVER["REQUEST_METHOD"] == "POST")
{
    $conn = new mysqli("localhost", "student1", "pass", "baseball_01");

    $title = $_POST["title"];
    $platform = $_POST["platform"];
    $hoursPlayed = $_POST["hoursPlayed"];
    $releaseYear = $_POST["releaseYear"];
    $favorite = $_POST["favorite"];

    $sql = "INSERT INTO sam_game_collection
            (title, platform, hoursPlayed, releaseYear, favorite)
            VALUES
            ('$title', '$platform', $hoursPlayed, $releaseYear, $favorite)";

    if (mysqli_query($conn, $sql))
    {
        echo "<br>Game added successfully.";
    }
    else
    {
        echo "<br>Error: " . mysqli_error($conn);
    }

    $conn->close();
}
?>
</center>
</body>
</html>