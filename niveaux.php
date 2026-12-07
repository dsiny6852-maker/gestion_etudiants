<?php
include("connexion.php");

// SUPPRIMER
if (isset($_GET['sup'])) {
    $id = $_GET['sup'];
    mysqli_query($connexion, "DELETE FROM niveaux WHERE id = $id");
    header("Location: niveaux.php");
}

// AJOUTER
if (isset($_POST['ajouter'])) {
    $libelle = $_POST['libelle'];
    mysqli_query($connexion, "INSERT INTO niveaux(libelle) VALUES ('$libelle')");
    header("Location: niveaux.php");
}

// MODIFIER
if (isset($_POST['modifier'])) {
    $id = $_POST['id'];
    $libelle = $_POST['libelle'];
    mysqli_query($connexion, "UPDATE niveaux SET libelle='$libelle' WHERE id=$id");
    header("Location: niveaux.php");
}
?>

<html>
<head><title>Niveaux</title><link rel="stylesheet" href="style.css"></head>
<body>
<div class="container">
<h2>Les Niveaux</h2>
<a href="index.php">Accueil</a> | <a href="etudiants.php">Etudiants</a> | <a href="filieres.php">Filieres</a>
<hr>

<?php
if (isset($_GET['mod'])) {
    $id = $_GET['mod'];
    $res = mysqli_query($connexion, "SELECT * FROM niveaux WHERE id = $id");
    $n = mysqli_fetch_assoc($res);
?>
    <h3>Modifier un niveau</h3>
    <form method="POST">
        <input type="hidden" name="id" value="<?php echo $n['id']; ?>">
        Libelle : <input type="text" name="libelle" value="<?php echo $n['libelle']; ?>">
        <button name="modifier">Modifier</button>
    </form>
<?php } else { ?>
    <h3>Ajouter un niveau</h3>
    <form method="POST">
        Libelle : <input type="text" name="libelle">
        <button name="ajouter">Ajouter</button>
    </form>
<?php } ?>

<hr>
<table>
    <tr><th>Libelle</th><th>Action</th></tr>
    <?php
    $resultat = mysqli_query($connexion, "SELECT * FROM niveaux");
    while ($n = mysqli_fetch_assoc($resultat)) {
        echo "<tr>";
        echo "<td>".$n['libelle']."</td>";
        echo "<td><a href='niveaux.php?mod=".$n['id']."'>Modifier</a> - <a href='niveaux.php?sup=".$n['id']."'>Supprimer</a></td>";
        echo "</tr>";
    }
    ?>
</table>
</div>
</body>
</html>