<?php
require 'connectdb.php';

if (isset($_POST['verzenden'])) { // Controleer of het formulier is verzonden
// Haal de team-ID en de nieuwe leider op uit het formulier
    $teamId = $_POST['team_id'];
    $leader = $_POST['leider'];

    // Controleer of de team-ID en leider geldig zijn   
    if ($teamId === false || $teamId === null || $teamId < 1 || $leader === '') {
        $message = 'Vul een geldig team-ID en een teamleider in.';
    } else {
        try {
            $update = $db->prepare('UPDATE team SET leaders = :leaders WHERE id = :id');
            // Bind de parameters en voer de update uit
            // deze waarden komen van het formulier
            // de waarde van $leader wordt in het formulier in de code vastgelegd in de input met name "leider"
            $update->bindParam(':leaders', $leader, PDO::PARAM_STR);
            $update->bindParam(':id', $teamId, PDO::PARAM_INT);

            if ($update->execute()) {
                // rowCount() geeft het aantal rijen dat is bijgewerkt. Als dit groter is dan 0, betekent dit dat de update succesvol was.
                if ($update->rowCount() > 0) {
                    $message = 'De teamleider is bijgewerkt.';
                } else {
                    $message = 'Geen team aangepast (het ID bestaat niet of deze teamleider was al ingesteld).';
                }
            } else {
                $message = 'Er is een fout opgetreden bij het bijwerken.';
            }
        } catch (PDOException $e) {
            $message = 'Er is een fout opgetreden bij het bijwerken.';
        }
    }
}

// Haal de teams op voor we de HTML renderen en tonen in de tabel
$query = $db->prepare("SELECT id, teamname, leaders, datum FROM team");
$query->execute();
$result = $query->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="nl">
<head>
    <title>Teamoverzicht</title>
    <link rel="stylesheet" href="styleteam.css">
</head>
<body>
    <h2>Teamoverzicht</h2>
    <form method="post">
        <label for="team_id">Team-ID:</label>
        <input type="text" id="team_id" name="team_id" inputmode="numeric" required>

        <label for="leider">Nieuwe teamleider:</label>
        <input type="text" id="leider" name="leider" required>

        <button type="submit" name="verzenden" value="1">Teamleider bijwerken</button>
    </form>
    <?php if (isset($message)): ?>
        <p><?php echo htmlspecialchars($message, ENT_QUOTES, 'UTF-8'); ?></p>
    <?php endif; ?>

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
            <?php foreach ($result as $data): ?>
            <tr>
                <td><?php echo htmlspecialchars((string) $data['id'], ENT_QUOTES, 'UTF-8'); ?></td>
                <td><?php echo htmlspecialchars((string) $data['teamname'], ENT_QUOTES, 'UTF-8'); ?></td>
                <td><?php echo htmlspecialchars((string) $data['leaders'], ENT_QUOTES, 'UTF-8'); ?></td>
                <td><?php echo htmlspecialchars((string) $data['datum'], ENT_QUOTES, 'UTF-8'); ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <p><a href="upload.php">Meer scores uploaden</a></p>

</body>
</html>
