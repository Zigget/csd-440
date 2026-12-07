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
<?php

  $lineBreak = '<br />';
  # MySQLi extension 
  # MySQL Improved Extension
  # Connection between PHP and MySQL
  # The MySQLi extension is designed to work with MySQL version 4.1.13 or newer
  //Connection to DB
  $conn = new mysqli("localhost", "student1", "pass", "baseball_01");

  //Populate Table
  $sql = "INSERT INTO sam_game_collection
    (title, platform, hoursPlayed, releaseYear, favorite)
    VALUES
    ('CS:GO / Counter-Strike 2', 'Steam', 1096, 2023, TRUE),
    ('Baldur''s Gate 3', 'Steam', 20, 2023, FALSE),
    ('Hades', 'Switch', 80, 2020, FALSE),
    ('Chess.com', 'Android', 60, 2007, TRUE);";

  if (mysqli_query($conn, $sql)) {
      echo "Table populated successfully.";
  } else {
      echo "Error populating table: " . mysqli_error($conn);
  }
  $conn->close();
?>
</center>
</body>
</html>