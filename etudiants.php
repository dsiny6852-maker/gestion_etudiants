<?php
include 'connexion.php';

if (isset($_POST['matricule'])) {
    $matricule = $_POST['matricule'];
    $nom = $_POST['nom'];
    $prenom = $_POST['prenom'];
    $date_naissance = $_POST['date_naissance'];
    $email = $_POST['email'];
    $filiere = $_POST['filiere'];
    $niveau = $_POST['niveau'];
    $sql = "INSERT INTO etudiants(matricule, nom, prenom, date_naissance, email, id_filiere, id_niveau) VALUES ('$matricule', '$nom', '$prenom', '$date_naissance', '$email', '$filiere', '$niveau')";
    mysqli_query($connexion, $sql);
}
?>

<html>
<head>
    <title>Etudiants</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">

<h2>Les Etudiants</h2>
<a href="index.php">Accueil</a> |
<a href="filieres.php">Filieres</a> |
<a href="niveaux.php">Niveaux</a>
<hr>

<?php
if (isset($_GET['mod'])) {
    $id = $_GET['mod'];
    $resultat = mysqli_query($connexion, "SELECT * FROM etudiants WHERE id = $id");
    $etudiant = mysqli_fetch_assoc($resultat);
?>
    <h3>Modifier un etudiant</h3>
    <form method="POST">
        <input type="hidden" name="id" value="<?php echo $etudiant['id']; ?>">
        Matricule : <input type="text" name="matricule" value="<?php echo $etudiant['matricule']; ?>">
        Nom : <input type="text" name="nom" value="<?php echo $etudiant['nom']; ?>">
        Prenom : <input type="text" name="prenom" value="<?php echo $etudiant['prenom']; ?>">
        Date de naissance : <input type="date" name="date_naissance" value="<?php echo $etudiant['date_naissance']; ?>">
        Email : <input type="text" name="email" value="<?php echo $etudiant['email']; ?>">
        Filiere :
        <select name="filiere">
            <?php
            $res_f = mysqli_query($connexion, "SELECT * FROM filieres");
            while ($f = mysqli_fetch_assoc($res_f)) {
                echo "<option value='".$f['id']."'>".$f['nom_filiere']."</option>";
            }
            ?>
        </select><br><br>
        Niveau :
        <select name="niveau">
            <?php
            $res_n = mysqli_query($connexion, "SELECT * FROM niveaux");
            while ($n = mysqli_fetch_assoc($res_n)) {
                echo "<option value='".$n['id']."'>".$n['libelle']."</option>";
            }
            ?>
        </select><br><br>
        <button name="modifier">Modifier</button>
    </form>

<?php
} else {
?>
    <h3>Ajouter un etudiant</h3>
    <form method="POST">
        Matricule : <input type="text" name="matricule">
        Nom : <input type="text" name="nom">
        Prenom : <input type="text" name="prenom">
        Date de naissance : <input type="date" name="date_naissance">
        Email : <input type="text" name="email">
        Filiere :
        <select name="filiere">
            <?php
            $res_f = mysqli_query($connexion, "SELECT * FROM filieres");
            while ($f = mysqli_fetch_assoc($res_f)) {
                echo "<option value='".$f['id']."'>".$f['nom_filiere']."</option>";
            }
            ?>
        </select><br><br>
        Niveau :
        <select name="niveau">
            <?php
            $res_n = mysqli_query($connexion, "SELECT * FROM niveaux");
            while ($n = mysqli_fetch_assoc($res_n)) {
                echo "<option value='".$n['id']."'>".$n['libelle']."</option>";
            }
            ?>
        </select><br><br>
        <button name="ajouter">Ajouter</button>
    </form>
<?php
}
?>

<hr>
<h3>Liste des etudiants</h3>
<table>
    <tr>
        <th>Matricule</th>
        <th>Nom</th>
        <th>Prenom</th>
        <th>Email</th>
        <th>Filiere</th>
        <th>Niveau</th>
        <th>Action</th>
    </tr>

    <?php

    $sql = "SELECT etudiants.*, filieres.nom_filiere, niveaux.libelle FROM etudiants, filieres, niveaux WHERE etudiants.id_filiere = filieres.id AND etudiants.id_niveau = niveaux.id";
    $resultat = mysqli_query($connexion, $sql);

    while ($e = mysqli_fetch_assoc($resultat)) {
        echo "<tr>";
        echo "<td>".$e['matricule']."</td>";
        echo "<td>".$e['nom']."</td>";
        echo "<td>".$e['prenom']."</td>";
        echo "<td>".$e['email']."</td>";
        echo "<td>".$e['nom_filiere']."</td>";
        echo "<td>".$e['libelle']."</td>";
        echo "<td><a href='etudiants.php?mod=".$e['id']."'>Modifier</a> - <a href='etudiants.php?sup=".$e['id']."'>Supprimer</a></td>";
        echo "</tr>";
    }
    ?>
</table>

</div>
</body>
</html>