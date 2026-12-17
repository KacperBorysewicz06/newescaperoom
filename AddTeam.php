<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>

<form method="post" action="">
  <label for="Team naam">Team name:</label><br>
  <input type="text" name="teamname" value="TheWinners"><br>

  <label for="Leider">Leider's name:</label><br>
  <input type="text" name="leaders" value="ProGamer"><br><br>

  <input type="submit" name="verzenden" value="Opslaan">
</form> 
  <p><a href="teamTable.php">see teams</a></p>

</body>
</html>
<?php
include ("connectdb.php");

try {

if(isset($_POST['verzenden'])) {
  $teamname = filter_input(INPUT_POST, "teamname", FILTER_SANITIZE_STRING);
  $leaders = filter_input(INPUT_POST, "leaders", FILTER_SANITIZE_STRING);

  $verzenden = filter_input(INPUT_POST, "verzenden", FILTER_SANITIZE_NUMBER_FLOAT, 
  FILTER_FLAG_ALLOW_FRACTION);
  $query = $db->prepare("INSERT INTO team (teamname, leaders) VALUES (:teamname, :leaders)");
  
  $query->bindParam ("teamname", $teamname);
  $query->bindParam ("leaders", $leaders);
  if ($query->execute()) {
    echo "De nieuwe gegevens zijn toegevoegd.";
  } else {
    echo "Er is een fout opgetreden!";
  }
  echo "<br>";
}
} catch (PDOException $e) {
  die("Error!: " . $e->getMessage()) ;
}
?>