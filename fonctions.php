<?php
require_once("connexion.php");

function getLesSalaries(){
    try {
    /*Sélectionne toutes les valeurs dans la table contact*/
    global $conn ;
    $sql = "SELECT * FROM salaries";
    $stmt = $conn->prepare($sql);
    $stmt->execute();
    /*Retourne un tableau associatif pour chaque entrée de notre table
    *avec le nom des colonnes sélectionnées en clefs*/
    $resultat = $stmt->fetchAll(PDO::FETCH_ASSOC);
    return $resultat ;
    }
    catch(PDOException $e){
    echo "Erreur : " . $e->getMessage();
    }
}
function getNombresSalarie(){
    try{
    /*Sélectionne toutes les valeurs dans la table contact*/
    global $conn ;
    $sql = "SELECT COUNT(*) as nb FROM salaries";
    $stmt = $conn->prepare($sql);
    $stmt->execute();
    /*Retourne un tableau associatif pour chaque entrée de notre table
    *avec le nom des colonnes sélectionnées en clefs*/
    $resultat = $stmt->fetch(PDO::FETCH_ASSOC);
    return $resultat['nb'] ;
    }
    catch(PDOException $e){
    echo "Erreur : " . $e->getMessage();
    } 
}
function getSalaireMoyen(){
    try{
    /*Sélectionne toutes les valeurs dans la table contact*/
    global $conn ;
    $sql = "SELECT AVG(salaire) AS SM FROM salaries";
    $stmt = $conn->prepare($sql);
    $stmt->execute();
    /*Retourne un tableau associatif pour chaque entrée de notre table
    *avec le nom des colonnes sélectionnées en clefs*/
    $resultat = $stmt->fetch(PDO::FETCH_ASSOC);
    return $resultat['SM'] ;
    }
    catch(PDOException $e){
    echo "Erreur : " . $e->getMessage();
    } 
}
function getSalaireMINetMAX(){
    try{
    /*Sélectionne toutes les valeurs dans la table contact*/
    global $conn ;
    $sql = "SELECT MIN(salaire),MAX(SALAIRE) AS MAN FROM salaries";
    $stmt = $conn->prepare($sql);
    $stmt->execute();
    /*Retourne un tableau associatif pour chaque entrée de notre table
    *avec le nom des colonnes sélectionnées en clefs*/
    $resultat = $stmt->fetch(PDO::FETCH_ASSOC);
    return $resultat['MAN'] ;
    }
    catch(PDOException $e){
    echo "Erreur : " . $e->getMessage();
    } 
}
function getSalariesparService(){
    try{
    global $conn ;
    $sql = "SELECT service,COUNT(*) as nbre FROM salaries GROUP BY service ORDER BY `salaries`.`service` DESC;";
    $stmt = $conn->prepare($sql);
    $stmt->execute();
    /*Retourne un tableau associatif pour chaque entrée de notre table
    *avec le nom des colonnes sélectionnées en clefs*/
    $resultat = $stmt->fetchAll(PDO::FETCH_ASSOC);
    return $resultat ;
    }
    catch(PDOException $e){
    echo "Erreur : " . $e->getMessage();
    }
}