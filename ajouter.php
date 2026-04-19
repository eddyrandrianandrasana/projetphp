<?php
include "db.php";

if (isset($_POST['submit'])) {
    $nom = $_POST['nom'];
    $prenom = $_POST['prenom'];
    $age = $_POST['age'];

    $sql = "INSERT INTO etudiant (nom, prenom, age)
            VALUES ('$nom', '$prenom', $age)";
    mysqli_query($conn, $sql);

    header("Location: index.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Ajouter étudiant</title>
</head>
<body>

<h2>Ajouter un étudiant</h2>

<form method="post">
    Nom: <input type="text" name="nom"><br><br>
    Prénom: <input type="text" name="prenom"><br><br>
    Âge: <input type="number" name="age"><br><br>
    <input type="submit" name="submit" value="Ajouter">
</form>

</body>
</html>
