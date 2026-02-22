<?php
require_once("connexion.php");
function getLesSalaries()
{
    try {
        /*Sélectionne toutes les valeurs dans la table contact*/
        global $conn;
        $sql = "SELECT * FROM salaries";
        $stmt = $conn->prepare($sql);
        $stmt->execute();
        /*Retourne un tableau associatif pour chaque entrée de notre table
         *avec le nom des colonnes sélectionnées en clefs*/
        $resultat = $stmt->fetchAll(PDO::FETCH_ASSOC);
        return $resultat;
    } catch (PDOException $e) {
        echo "Erreur : " . $e->getMessage();
    }
}

function nombreSalaries()
{
    try {
        /*Sélectionne toutes les valeurs dans la table contact*/
        global $conn;
        $sql = "SELECT COUNT(*) AS nbSalarie FROM `salaries`";
        $stmt = $conn->prepare($sql);
        $stmt->execute();
        /*Retourne un tableau associatif pour chaque entrée de notre table
         *avec le nom des colonnes sélectionnées en clefs*/
        $resultat = $stmt->fetch(PDO::FETCH_ASSOC);
        return $resultat ['nbSalarie'];
    } catch (PDOException $e) {
        echo "Erreur : " . $e->getMessage();
    }
}

function salaireMoyen()
{
    try {
        /*Sélectionne toutes les valeurs dans la table contact*/
        global $conn;
        $sql = "SELECT AVG(`salaire`) AS salairemoy FROM `salaries`";
        $stmt = $conn->prepare($sql);
        $stmt->execute();
        /*Retourne un tableau associatif pour chaque entrée de notre table
         *avec le nom des colonnes sélectionnées en clefs*/
        $resultat = $stmt->fetch(PDO::FETCH_ASSOC);
        return $resultat ['salairemoy'];
    } catch (PDOException $e) {
        echo "Erreur : " . $e->getMessage();
    }
}

function salaireMax()
{
    try {
        /*Sélectionne toutes les valeurs dans la table contact*/
        global $conn;
        $sql = "SELECT MAX(`salaire`) AS salaireMax FROM `salaries`";
        $stmt = $conn->prepare($sql);
        $stmt->execute();
        /*Retourne un tableau associatif pour chaque entrée de notre table
         *avec le nom des colonnes sélectionnées en clefs*/
        $resultat = $stmt->fetch(PDO::FETCH_ASSOC);
        return $resultat ['salaireMax'];
    } catch (PDOException $e) {
        echo "Erreur : " . $e->getMessage();
    }
}

function salaireMin()
{
    try {
        /*Sélectionne toutes les valeurs dans la table contact*/
        global $conn;
        $sql = "SELECT MIN(`salaire`) AS salaireMin FROM `salaries`";
        $stmt = $conn->prepare($sql);
        $stmt->execute();
        /*Retourne un tableau associatif pour chaque entrée de notre table
         *avec le nom des colonnes sélectionnées en clefs*/
        $resultat = $stmt->fetch(PDO::FETCH_ASSOC);
        return $resultat ['salaireMin'];
    } catch (PDOException $e) {
        echo "Erreur : " . $e->getMessage();
    }
}

function salarieService()
{
    try {
        /*Sélectionne toutes les valeurs dans la table contact*/
        global $conn;
        $sql = "SELECT `service`, COUNT(*) AS salServ FROM `salaries` GROUP BY `service`";
        $stmt = $conn->prepare($sql);
        $stmt->execute();
        /*Retourne un tableau associatif pour chaque entrée de notre table
         *avec le nom des colonnes sélectionnées en clefs*/
        $resultat = $stmt->fetch(PDO::FETCH_ASSOC);
        return $resultat ['salServ'];
    } catch (PDOException $e) {
        echo "Erreur : " . $e->getMessage();
    }
}

?>


<!-- SELECT COUNT(*) AS nombreSalarié FROM `salaries` ;
-- SELECT AVG(`salaire`) AS moyennesal FROM `salaries`;
-- SELECT MAX(`salaire`) AS salaireMax,MIN(`salaire`) AS salaireMin FROM `salaries`;
-- SELECT `service`, COUNT(*) AS nombreSalarié FROM `salaries` GROUP BY `service`;  -->