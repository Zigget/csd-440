<!DOCTYPE html>
<html lang='en'>
    <!--
      Professor Darrell Payne
      Bellevue University
     -->
    <!--
     Grabbed the example app_001.php and built on top of it for this assignment.
    -->
  <head>

    <title> Sidzyik_JSON </title>
    <meta charset='utf-8'>

  </head>
  JSONing a Drivers License </br></br>
  <form method="post">
      State:
      <select name="state">
          <option value=""></option>    
          <option value="NE">NE</option>
          <option value="IA">IA</option>
          <option value="KS">KS</option>
      </select>
      <br>

      Class:
      <select name="endorsement">
          <option value=""></option>    
          <option value="O">Operator</option>
          <option value="M">Motorcycle</option>
          <option value="A">CDL</option>
      </select><br>

      First Name:
      <input type="text" name="fname"><br>
      Last Name:
      <input type="text" name="lname"><br>

      Birthdate:
      <input type="date" name="bday"><br>

      Hair Color:
      <select name="hairColor">
          <option value=""></option>    
          <option value="BLK">Black</option>
          <option value="BRO">Brown</option>
          <option value="BLND">Blonde</option>
          <option value="BALD">Bald</option>
          <option value="Gray">Gray</option>
          <option value="SND">Sandy</option>
          <option value="RED">Red</option>
      </select><br>
      Eye Color:
      <select name="eyeColor">
          <option value=""></option>    
          <option value="BRO">Brown</option>
          <option value="BLU">Blue</option>
          <option value="GRN">Green</option>
          <option value="HZL">Hazel</option>
          <option value="NA">Missing Eyes</option>
      </select><br>

      Interlock:
      <select name="drinker">
          <option value=""></option>    
          <option value="True">True</option>
          <option value="">False</option>
      </select><br>
      <br><br>

      <input type="submit" value="JSON-ify">
  </form>
  <body bgcolor='ffa07a'>
    <?php

    if ($_SERVER["REQUEST_METHOD"] == "POST")
    {
        $state = $_POST["state"];
        $class = $_POST["endorsement"];
        $fullname = $_POST["lname"] . ", " . $_POST["fname"];
        $hcolor = $_POST["hairColor"];
        $ecolor = $_POST["eyeColor"];
        $drinker = $_POST["drinker"];

        $License = array('State' => $state, 'Class' => $class, 'Motorist' =>
                      array('Name' => $fullname, 'Hair Color' => $hcolor,
                      'Eye Color' => $ecolor, 'Interlock' => $drinker));
        
        # The json_encode() function is used to encode a value to JSON format.
        if (json_encode($License)){
            echo json_encode($License);
        }
        else{
            echo "Error";
        }
    }
    ?>
    
  </body>

</html>