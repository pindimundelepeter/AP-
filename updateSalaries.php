<?php
require_once 'connexion.php';
require_once 'header.html';
 
$salarie = null;
if (isset($_GET['id'])) {
    $id_get = $_GET['id'];
    $stmt_select = $conn->prepare("SELECT * FROM salaries WHERE id = :id");
    $stmt_select->execute([':id' => $id_get]);
    $salarie = $stmt_select->fetch(PDO::FETCH_ASSOC);
}

// --- PARTIE 2 : TRAITEMENT DE LA MISE À JOUR ---
if (isset($_POST['id']) && !empty($_POST['nom'])) {
    
    $id = $_POST['id'];
    $nom = $_POST['nom'];
    $prenom = $_POST['prenom'];
    $salaire = $_POST['salaire'];
    $date_naissance = $_POST['date_naissance'];
    $date_embauche = $_POST['date_embauche'];
    $service = $_POST['service'];

    $sql = "UPDATE salaries 
            SET nom = :nom, 
                prenom = :prenom, 
                salaire = :salaire,
                date_naissance = :date_naissance,
                date_embauche = :date_embauche,
                service = :service
            WHERE id = :id";
    
    $stmt = $conn->prepare($sql);
    
    // Correction des BindParam (STR pour les dates et le service, pas de virgule dans le nom du paramètre)
    $stmt->bindParam(':nom', $nom, PDO::PARAM_STR);
    $stmt->bindParam(':prenom', $prenom, PDO::PARAM_STR);
    $stmt->bindParam(':salaire', $salaire, PDO::PARAM_INT);
    $stmt->bindParam(':date_naissance', $date_naissance, PDO::PARAM_STR);
    $stmt->bindParam(':date_embauche', $date_embauche, PDO::PARAM_STR);
    $stmt->bindParam(':service', $service, PDO::PARAM_STR);
    $stmt->bindParam(':id', $id, PDO::PARAM_INT);
    
    if ($stmt->execute()) {
        header('Location: listeSalaries.php?update=success');
        exit();
    } else {
        echo "<div class='alert alert-danger'>Erreur lors de la mise à jour.</div>";
    }
}

// Si on n'a pas trouvé de salarié, on arrête là
if (!$salarie) {
    echo "<div class='container'>Salarié introuvable. <a href='listeSalaries.php'>Retour</a></div>";
    exit();
}
?>

<div class="container my-5">
    <h2>Modifier le salarié</h2>
    <form action="updateSalaries.php?id=<?= $salarie['id'] ?>" method="POST">
        
        <input type="hidden" name="id" value="<?= $salarie['id'] ?>">

        <div class="mb-3">
            <label for="nom" class="form-label">Nom</label>
            <input type="text" class="form-control" id="nom" name="nom" value="<?= htmlspecialchars($salarie['nom']) ?>" required>
        </div>
        <div class="mb-3">
            <label for="prenom" class="form-label">Prénom</label>
            <input type="text" class="form-control" id="prenom" name="prenom" value="<?= htmlspecialchars($salarie['prenom']) ?>" required>
        </div>
        <div class="mb-3">
            <label for="date_naissance" class="form-label">Date de Naissance</label>
            <input type="date" class="form-control" id="date_naissance" name="date_naissance" value="<?= $salarie['date_naissance'] ?>" required>
        </div>
        <div class="mb-3">
            <label for="date_embauche" class="form-label">Date d'Embauche</label>
            <input type="date" class="form-control" id="date_embauche" name="date_embauche" value="<?= $salarie['date_embauche'] ?>" required>
        </div>
        <div class="mb-3">
            <label for="salaire" class="form-label">Salaire</label>
            <input type="number" class="form-control" id="salaire" name="salaire" value="<?= $salarie['salaire'] ?>" required>
        </div>
        <div class="mb-3">
            <label for="service" class="form-label">Service</label>
            <input type="text" class="form-control" id="service" name="service" value="<?= htmlspecialchars($salarie['service']) ?>" required>
        </div>
        
        <button type="submit" class="btn btn-warning">Enregistrer les modifications</button>
        <a href="listeSalaries.php" class="btn btn-secondary">Annuler</a>
    </form>
</div>

<?php require_once 'footer.html'; ?>