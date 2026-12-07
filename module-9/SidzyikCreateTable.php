<!---
Base code taken from example provided in this week's example folder.
Edits by Samuel Sidzyik 11/28/26
--->
<html>
<body bgcolor='ffa07a'>
<center>
<a href="SidzyikIndex.php">Return to Home Page</a>
</br></br>
<?php
  # MySQLi extension 
  # MySQL Improved Extension
  # Connection between PHP and MySQL
  # The MySQLi extension is designed to work with MySQL version 4.1.13 or newer
  //Connection to DB
  $conn = new mysqli("localhost", "student1", "pass", "baseball_01");

  // Dropping Table
  $sql = "DROP TABLE IF EXISTS sam_game_collection;";
  if (!mysqli_query($conn, $sql)) {
      echo "Error dropping table: " . mysqli_error($conn);
  }

  //Creating Table
  $sql = "CREATE TABLE sam_game_collection (
        gameID INT AUTO_INCREMENT PRIMARY KEY,
        title VARCHAR(100) NOT NULL,
        platform VARCHAR(50),
        hoursPlayed INT,
        releaseYear YEAR,
        favorite BOOLEAN
        )";

  if (mysqli_query($conn, $sql)) {
      echo "Table created successfully.";
  } else {
      echo "Error creating table: " . mysqli_error($conn);
  }
  $conn->close();
?>
</center>
</body>
</html>