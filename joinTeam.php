<?php
require 'connectdb.php';

try {
    $db = new PDO("mysql:host=localhost;dbname=escaperoom", "root");
    $query = $db->prepare("SELECT teamname, leaders, datum FROM team");
// Fetch gamers sorted by highest score first
    $query = $db->prepare("SELECT id, teamname, leaders, datum FROM team");
    $query->execute();
    $result = $query->fetchAll (PDO::FETCH_ASSOC);
echo "<body>";
    echo "<table>";
    foreach($result as &$data) {
        echo "<tr>";
            echo $data["teamname"] . "";
            echo $data["leaders"] . "";
            echo $data["datum"] . "<br>";
        echo "</tr>";
        }
    echo "</table>";
echo "</body>";
    } catch (PDOException $e) {
        die ("Error!: " . $e->getMessage());
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="StyleTeam.css">
    <title>Gamer Leaderboard</title>
    <link rel="stylesheet" href="styleTeam.css">
</head>
<body>
    <h2>Gamer Leaderboard</h2>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Team</th>
                <th>Leader</th>
                <th>Date Added</th>
            </tr>
        </thead>
        <tbody>
                <?php foreach ($result as &$data): ?>
                <tr>
                    <td><?php echo $data["id"]; ?></td>
                    <td><?php echo $data["teamname"]; ?></td>
                    <td><?php echo $data["leaders"]; ?></td>
                    <td><?php echo $data["datum"]; ?></td>
                </tr>
                <?php endforeach; ?>
        </tbody>
    </table>

    <p><a href="AddTeam.php">Upload more teams</a></p>

    <p><a href="AddTeam.php">maak een team</a></p>
</body>
</html>