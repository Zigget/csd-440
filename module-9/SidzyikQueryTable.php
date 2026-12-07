<!---
Base code taken from example provided in this week's example folder.
Edits by Samuel Sidzyik 11/28/26
--->
<html>
<body bgcolor='ffa07a'>
<center>
<a href="SidzyikIndex.php">Return to Home Page</a>
</br> </br>
<?php
  # MySQLi extension 
  # MySQL Improved Extension
  # Connection between PHP and MySQL
  # The MySQLi extension is designed to work with MySQL version 4.1.13 or newer
  //Connection to DB
  $conn = new mysqli("localhost", "student1", "pass", "baseball_01");
  
  //Query Table
  $sql = "select * from sam_game_collection";
  $result = mysqli_query($conn, $sql);
  if ($result) {
    while ($row = mysqli_fetch_assoc($result)) {
        echo "Game ID: " . $row['gameID'] . "<br>";
        echo "Title: " . $row['title'] . "<br>";
        echo "Platform: " . $row['platform'] . "<br>";
        echo "Hours Played: " . $row['hoursPlayed'] . "<br>";
        echo "Release Year: " . $row['releaseYear'] . "<br>";
        echo "Favorite: " . ($row['favorite'] ? "Yes" : "No") . "<br><br>";
    }
  } else {
    echo "Error: " . mysqli_error($conn);
  }

  $conn->close();
?>
</center>
</body>
</html>