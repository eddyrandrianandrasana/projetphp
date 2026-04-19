<?php
include "db.php";
$result = mysqli_query($conn, "SELECT * FROM etudiant");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Liste des étudiants</title>
</head>
<body>

<h2>Étudiants</h2>

<table border="1">
    <tr>
        <th>ID</th>
        <th>Nom</th>
        <th>Prénom</th>
        <th>Âge</th>
    </tr>

    <?php while ($row = mysqli_fetch_assoc($result)) { ?>
        <tr>
            <td><?= $row['id'] ?></td>
            <td><?= $row['nom'] ?></td>
            <td><?= $row['prenom'] ?></td>
            <td><?= $row['age'] ?></td>
        </tr>
    <?php } ?>
</table>

<br>
<a href="ajouter.php">Ajouter un étudiant</a>

</body>
</html>
