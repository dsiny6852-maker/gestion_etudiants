<?php
include "connexion.php";

if (isset($_GET['sup'])) {
    $id = $_GET['sup'];
    mysqli_query($connexion, "DELETE FROM filieres WHERE id = $id");
    header("Location: filieres.php");
}


if (isset($_POST['ajouter'])) {
    $nom = $_POST['nom_filiere'];
    $desc = $_POST['description'];
    mysqli_query($connexion, "INSERT INTO filieres(nom_filiere, description) VALUES ('$nom', '$desc')");
    header("Location: filieres.php");
}


if (isset($_POST['modifier'])) {
    $id = $_POST['id'];
    $nom = $_POST['nom_filiere'];
    $desc = $_POST['description'];
    mysqli_query($connexion, "UPDATE filieres SET nom_filiere='$nom', description='$desc' WHERE id=$id");
    header("Location: filieres.php");
}
?>

<html>
<head><title>Filieres</title><link rel="stylesheet" href="style.css"></head>
<body>
<div class="container">
<h2>Les Filieres</h2>
<a href="index.php">Accueil</a> | <a href="etudiants.php">Etudiants</a> | <a href="niveaux.php">Niveaux</a>
<hr>

<?php
if (isset($_GET['mod'])) {
    $id = $_GET['mod'];
    $res = mysqli_query($connexion, "SELECT * FROM filieres WHERE id = $id");
    $f = mysqli_fetch_assoc($res);
?>
    <h3>Modifier une filiere</h3>
    <form method="POST">
        <input type="hidden" name="id" value="<?php echo $f['id']; ?>">
        Nom : <input type="text" name="nom_filiere" value="<?php echo $f['nom_filiere']; ?>">
        Description : <input type="text" name="description" value="<?php echo $f['description']; ?>">
        <button name="modifier">Modifier</button>
    </form>
<?php } else { ?>
    <h3>Ajouter une filiere</h3>
    <form method="POST">
        Nom : <input type="text" name="nom_filiere">
        Description : <input type="text" name="description">
        <button name="ajouter">Ajouter</button>
    </form>
<?php } ?>

<hr>
<table>
    <tr><th>Nom</th><th>Description</th><th>Action</th></tr>
    <?php
    $resultat = mysqli_query($connexion, "SELECT * FROM filieres");
    while ($f = mysqli_fetch_assoc($resultat)) {
        echo "<tr>";
        echo "<td>".$f['nom_filiere']."</td>";
        echo "<td>".$f['description']."</td>";
        echo "<td><a href='filieres.php?mod=".$f['id']."'>Modifier</a> - <a href='filieres.php?sup=".$f['id']."'>Supprimer</a></td>";
        echo "</tr>";
    }
    ?>
</table>
</div>
</body>
</html>