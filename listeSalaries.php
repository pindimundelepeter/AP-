<?php
 
  require_once 'header.html';
  require_once 'fonctions.php';
  $lesSalaries = getLesSalaries();
  $nbsalarie = getNombresSalarie();
  $salairemoyen = getSalaireMoyen();
  $salaireminetmax = getSalaireMINetMAX();
  $salarieparservice= getSalariesparService();
?>
<div class="container my-5">
  <td>
      <a href="addSalaries.php?id=<?= htmlspecialchars($leSalarie['id']); ?>"class="btn btn-success btn-sm">
      <i class="bi bi-plus-circle"></i> Ajouter
</a>

  <table class="table table-hover">
      <th>id</th> 
      <th>nom</th>
      <th>prenom</th>
      <th>date-naissance</th>
      <th>date-embauche</th>
      <th>salaire</th>
      <th>service</th>
      <th>Actions</th>
    <?php foreach ($lesSalaries as $leSalarie): ?>    
      <tr>      
        <td><?= htmlspecialchars( $leSalarie['id']); ?></td> 
        <td><?= htmlspecialchars( $leSalarie['nom']); ?></td>  
        <td><?= htmlspecialchars($leSalarie['prenom']); ?></td>
        <td><?= htmlspecialchars( $leSalarie['date_naissance']); ?></td> 
        <td><?= htmlspecialchars( $leSalarie['date_embauche']); ?></td>
        <td><?= htmlspecialchars( $leSalarie['salaire']); ?></td>
        <td><?= htmlspecialchars( $leSalarie['service']); ?></td>
        <td>
          <a href="updateSalaries.php?id=<?= htmlspecialchars($leSalarie['id']); ?>" class="btn btn-primary btn-sm me-1"><i class="bi bi-pencil"></i> Modifier</a>
          <a href="deleteSalaries.php?id=<?= htmlspecialchars($leSalarie['id']); ?>" class="btn btn-danger btn-sm" onclick="return confirm('Voulez-vous vraiment supprimer <?= htmlspecialchars($leSalarie['nom'] . ' ' . $leSalarie['prenom']); ?> ?');"><i class="bi bi-trash"></i> Supprimer</a>
        </td>
      </tr> 
    <?php endforeach; ?>
  </table>

  <p>nombre de salariés :<?= $nbsalarie; ?></p>
  <p>salaire moyen :<?= $salairemoyen; ?></p>
  <p>salaire min et max :<?= $salaireminetmax; ?></p>
  <p>Nombre total de salariés : <strong><?= count($salarieparservice); ?></strong></p>
</div>
<?php
include 'footer.html';