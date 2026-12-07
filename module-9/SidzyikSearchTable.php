<!---
Base code taken from example provided in this week's example folder.
Edits by Samuel Sidzyik 11/28/26
Updated 12/6/2026
--->
<html>
<body bgcolor='ffa07a'>
<center>
<a href="SidzyikIndex.php">Return to Home Page</a>
</br> </br>

<form method="post">
    Select Query:
    <select name="queryType">
        <option value="hours">Games by Most Hours Played</option>
        <option value="favorite">Favorite Games</option>
        <option value="alphabetical">Games Alphabetically</option>
        <option value="year">Games by Release Year</option>
        <option value="platform">Games by Platform</option>
    </select>

    <input type="submit" value="Run Query">
</form>
<br>

<?php
$conn = new mysqli("localhost", "student1", "pass", "baseball_01");
if ($_SERVER["REQUEST_METHOD"] == "POST")
{
    $queryType = $_POST["queryType"];

    switch ($queryType)
    {
        case "hours":
            $sql = "SELECT * FROM sam_game_collection ORDER BY hoursPlayed DESC";
            break;

        case "favorite":
            $sql = "SELECT * FROM sam_game_collection WHERE favorite = 1";
            break;

        case "alphabetical":
            $sql = "SELECT * FROM sam_game_collection ORDER BY title ASC";
            break;

        case "year":
            $sql = "SELECT * FROM sam_game_collection ORDER BY releaseYear ASC";
            break;

        case "platform":
            $sql = "SELECT * FROM sam_game_collection ORDER BY platform ASC";
            break;

        default:
            $sql = "SELECT * FROM sam_game_collection";
    }

    $result = mysqli_query($conn, $sql);

    if ($result)
    {
        echo "<table border='1'>";
        echo "<tr>";
        echo "<th>Game ID</th>";
        echo "<th>Title</th>";
        echo "<th>Platform</th>";
        echo "<th>Hours Played</th>";
        echo "<th>Release Year</th>";
        echo "<th>Favorite</th>";
        echo "</tr>";

        while ($row = mysqli_fetch_assoc($result))
        {
            echo "<tr>";
            echo "<td>" . $row['gameID'] . "</td>";
            echo "<td>" . $row['title'] . "</td>";
            echo "<td>" . $row['platform'] . "</td>";
            echo "<td>" . $row['hoursPlayed'] . "</td>";
            echo "<td>" . $row['releaseYear'] . "</td>";
            echo "<td>" . ($row['favorite'] ? "Yes" : "No") . "</td>";
            echo "</tr>";
        }

        echo "</table>";
    }
    else
    {
        echo "Error: " . mysqli_error($conn);
    }
}
$conn->close();
?>

</center>
</body>
</html>