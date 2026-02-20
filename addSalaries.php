<?php
require_once 'connexion.php';
require_once 'header.html';

// 1. Vérification avec les bons noms (minuscules pour correspondre au nouveau HTML plus bas)
if (!empty($_POST['nom']) && !empty($_POST['prenom'])) {

    // Récupération des données
    $nom = $_POST['nom'];
    $prenom = $_POST['prenom'];
    $salaire = $_POST['salaire'];
    $date_naissance = $_POST['date_naissance'];
    $date_embauche = $_POST['date_embauche'];
    $service = $_POST['service'];

    // 2. Requête d'insertion complète (toutes les colonnes doivent être listées)
    $sql = "INSERT INTO salaries (nom, prenom, salaire, date_naissance, date_embauche, service) 
            VALUES (:nom, :prenom, :salaire, :date_naissance, :date_embauche, :service)";
    
    $stmt = $conn->prepare($sql);
    
    // 3. Sécurisation avec les bons types
    $stmt->bindParam(':nom', $nom, PDO::PARAM_STR);
    $stmt->bindParam(':prenom', $prenom, PDO::PARAM_STR);
    $stmt->bindParam(':salaire', $salaire, PDO::PARAM_INT);
    $stmt->bindParam(':date_naissance', $date_naissance, PDO::PARAM_STR); 
    $stmt->bindParam(':date_embauche', $date_embauche, PDO::PARAM_STR);   
    $stmt->bindParam(':service', $service, PDO::PARAM_STR);

    if ($stmt->execute()) {
        header('Location: listeSalaries.php?add=success');
        exit();
    } else {
        echo "Erreur lors de l'ajout du salarié.";
        
    }
}
?>

<div class="container my-5">
    <form action="addSalaries.php" method="POST">
        <div class="mb-3">
            <label for="nom" class="form-label">Nom</label>
            <input type="text" class="form-control" id="nom" name="nom" required>
        </div>
        <div class="mb-3">
            <label for="prenom" class="form-label">Prénom</label>
            <input type="text" class="form-control" id="prenom" name="prenom" required>
        </div>
        <div class="mb-3">
            <label for="date_naissance" class="form-label">Date de Naissance</label>
            <input type="date" class="form-control" id="date_naissance" name="date_naissance" required>
        </div>
        <div class="mb-3">
            <label for="date_embauche" class="form-label">Date d'Embauche</label>
            <input type="date" class="form-control" id="date_embauche" name="date_embauche" required>
        </div>
        <div class="mb-3">
            <label for="salaire" class="form-label">Salaire</label>
            <input type="number" class="form-control" id="salaire" name="salaire" required>
        </div>
        <div class="mb-3">
            <label for="service" class="form-label">Service</label>
            <input type="text" class="form-control" id="service" name="service" required>
        </div>
        <button type="submit" class="btn btn-primary">Ajouter</button>
        <a href="listeSalaries.php" class="btn btn-secondary">Annuler</a>
    </form>
</div>

<?php require_once 'footer.html'; ?>