<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form method="post" action="">
        <lebel>Usermane</lebel>
        <input type="text" name="username">

        <lebel>Password</lebel>
        <input type="text" name="wachtword">

        <input type="submit" name="verzenden" value="opslaan">
    </form>
</body>
</html>
<?php
    include("connectdb.php");

        try {
 
if(isset($_POST['verzenden'])) {
  $username = filter_input(INPUT_POST, "username", FILTER_SANITIZE_STRING);
  $wachtword = filter_input(INPUT_POST, "wachtword", FILTER_SANITIZE_STRING);
 
  $verzenden = filter_input(INPUT_POST, "verzenden", FILTER_SANITIZE_NUMBER_FLOAT,
  FILTER_FLAG_ALLOW_FRACTION);
  $query = $db->prepare("INSERT INTO player (username, wachtword) VALUES (:username, :wachtword)");
 
  $query->bindParam ("username", $username);
  $query->bindParam ("wachtword", $wachtword);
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