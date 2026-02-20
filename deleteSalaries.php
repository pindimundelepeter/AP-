<?php
  require_once 'connexion.php';

  if (isset($_GET['id']) && !empty($_GET['id'])) {
    $id = $_GET['id'];
    $sql = "DELETE FROM salaries WHERE id = :id";
    $stmt = $conn->prepare($sql);
    $stmt->bindParam(':id', $id, PDO::PARAM_INT);
    $stmt->execute();
    
    header('Location: listeSalaries.php');
    exit();
  } else {
    echo "ID du salarié non spécifié.";
    exit();
  }
?>