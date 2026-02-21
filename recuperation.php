<?php
    require_once "data.php";
    require_once "index.php";
          // Ajout d'un etudiant dans le tableau

                if ($_SERVER["REQUEST_METHOD"] === "POST") {

            $new_etudiant = [
                "nom"    => $_POST["nom"]    ?? "",
                "prenom" => $_POST["prenom"] ?? "",
                "sexe"   => $_POST["sexe"]   ?? "",
                "age"    => $_POST["age"]    ?? "",
                "notes"  => [
                    "Mathématiques"   => $_POST["math"]    ?? null,
                    "Programmation"   => $_POST["prog"]    ?? null,
                    "Réseaux"         => $_POST["reseaux"] ?? null,
                    "Base de données" => $_POST["bdd"]     ?? null,
                ]
            ];

            // Ajout dans le tableau
            $etudiants[] = $new_etudiant;
        }
          //echo "<pre>";
          //print_r($_POST);
         // echo "</pre>"; 


       // Supression d'un etudiant dans le tableau
          if (isset ($_GET['index'])) {
            $etudiant_a_sup=$_GET['index'];
              unset ($etudiants[$etudiant_a_sup]); 
            $etudiants = array_values($etudiants);
          }
    ?>
      
    <?php 
        // Le triage des étudiants selon l'ordre alphabtique
        $trie = $_GET["trie"]??null;
          if ($trie==="nom") {
            usort ($etudiants, function ($a ,$b){
              return strcasecmp($a["nom"],$b["nom"]);

            });
        }
      // Le triage des étudiants selon la moyenne obtenue
      $trie = $_GET ["trie"] ?? null;
      if ($trie === "moyenne") {
        usort($etudiants, function ($x, $y) {
           $moyenneX = array_sum($x['notes']) / count($x['notes']);
           $moyenneY = array_sum($y['notes']) / count($y ['notes']);
          return $moyenneX -$moyenneY;
          echo "<pre>";
          print_r($moyenneX );
          echo "</pre>"; 
        });
        
      }
    ?>
