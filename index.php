<?php
// CONNEXION PDO
$host = "localhost";
$dbname = "bibliotheque";
$user = "root";
$pass = "";

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    die("Erreur : " . $e->getMessage());
}

// AJOUT
if(isset($_POST['ajouter'])) {
    $sql = "INSERT INTO livres (titre, isbn, annee, quantite, auteur_id, categorie_id)
            VALUES (?, ?, ?, ?, ?, ?)";
    $pdo->prepare($sql)->execute([
        $_POST['titre'],
        $_POST['isbn'],
        $_POST['annee'],
        $_POST['quantite'],
        $_POST['auteur_id'],
        $_POST['categorie_id']
    ]);
}

// SUPPRESSION
if(isset($_GET['delete'])) {
    $pdo->prepare("DELETE FROM livres WHERE id=?")
        ->execute([$_GET['delete']]);
}

// RECUP POUR MODIFIER
$livre_edit = null;

if(isset($_GET['edit'])) {
    $stmt = $pdo->prepare("SELECT * FROM livres WHERE id=?");
    $stmt->execute([$_GET['edit']]);
    $livre_edit = $stmt->fetch(PDO::FETCH_ASSOC);
}

// UPDATE
if(isset($_POST['modifier'])) {
    $sql = "UPDATE livres 
            SET titre=?, isbn=?, annee=?, quantite=?, auteur_id=?, categorie_id=?
            WHERE id=?";
    $pdo->prepare($sql)->execute([
        $_POST['titre'],
        $_POST['isbn'],
        $_POST['annee'],
        $_POST['quantite'],
        $_POST['auteur_id'],
        $_POST['categorie_id'],
        $_POST['id']
    ]);
}

// DONNEES
$livres = $pdo->query("SELECT livres.*, auteurs.nom, categories.libelle
                       FROM livres
                       JOIN auteurs ON livres.auteur_id = auteurs.id
                       JOIN categories ON livres.categorie_id = categories.id");

$auteurs = $pdo->query("SELECT * FROM auteurs");
$categories = $pdo->query("SELECT * FROM categories");
?>

<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Bibliothèque</title>

<style>
body {
    font-family: Arial;
    background: linear-gradient(to right, #4facfe, #00f2fe);
    margin: 0;
    padding: 20px;
}
.container {
    max-width: 1000px;
    margin: auto;
}
h2 {
    color: white;
    text-align: center;
}
.card {
    background: white;
    padding: 20px;
    border-radius: 15px;
    margin-bottom: 20px;
}
form {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 10px;
}
input, select {
    padding: 10px;
    border-radius: 8px;
    border: 1px solid #ccc;
}
button {
    grid-column: span 2;
    padding: 10px;
    background: #4facfe;
    color: white;
    border: none;
    border-radius: 8px;
}
.edit {
    background: orange;
    color: white;
    padding: 5px 10px;
    text-decoration: none;
    border-radius: 5px;
}
.delete {
    background: red;
    color: white;
    padding: 5px 10px;
    text-decoration: none;
    border-radius: 5px;
}
table {
    width: 100%;
    border-collapse: collapse;
}
th {
    background: #4facfe;
    color: white;
}
td, th {
    padding: 10px;
    text-align: center;
}
</style>

</head>
<body>

<div class="container">

<h2>📚 Gestion de Bibliothèque</h2>

<div class="card">
<h3><?= $livre_edit ? "Modifier un livre" : "Ajouter un livre" ?></h3>

<form method="POST">
    <input type="hidden" name="id" value="<?= $livre_edit['id'] ?? '' ?>">

    <input type="text" name="titre" placeholder="Titre"
        value="<?= $livre_edit['titre'] ?? '' ?>" required>

    <input type="text" name="isbn" placeholder="ISBN"
        value="<?= $livre_edit['isbn'] ?? '' ?>" required>

    <input type="number" name="annee" placeholder="Année"
        value="<?= $livre_edit['annee'] ?? '' ?>" required>

    <input type="number" name="quantite" placeholder="Quantité"
        value="<?= $livre_edit['quantite'] ?? '' ?>" required>

    <select name="auteur_id">
        <?php foreach($auteurs as $a) { ?>
            <option value="<?= $a['id'] ?>"
                <?= ($livre_edit && $livre_edit['auteur_id'] == $a['id']) ? 'selected' : '' ?>>
                <?= $a['nom'] ?>
            </option>
        <?php } ?>
    </select>

    <select name="categorie_id">
        <?php foreach($categories as $c) { ?>
            <option value="<?= $c['id'] ?>"
                <?= ($livre_edit && $livre_edit['categorie_id'] == $c['id']) ? 'selected' : '' ?>>
                <?= $c['libelle'] ?>
            </option>
        <?php } ?>
    </select>

    <button type="submit" name="<?= $livre_edit ? 'modifier' : 'ajouter' ?>">
        <?= $livre_edit ? 'Modifier' : 'Ajouter' ?>
    </button>
</form>
</div>

<div class="card">
<h3>Liste des livres</h3>

<table>
<tr>
    <th>ID</th>
    <th>Titre</th>
    <th>Auteur</th>
    <th>Catégorie</th>
    <th>Action</th>
</tr>

<?php foreach($livres as $l) { ?>
<tr>
    <td><?= $l['id'] ?></td>
    <td><?= $l['titre'] ?></td>
    <td><?= $l['nom'] ?></td>
    <td><?= $l['libelle'] ?></td>
    <td>
        <a class="edit" href="?edit=<?= $l['id'] ?>">Modifier</a>
        <a class="delete" href="?delete=<?= $l['id'] ?>">Supprimer</a>
    </td>
</tr>
<?php } ?>

</table>
</div>

</div>

</body>
</html>