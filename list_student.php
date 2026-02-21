

<!-- la liste complète des étudiants (avec leurs informations) -->
<h3 style="text-align: center; color:slateblue">LA  LISTE  DE  MES  ETUDIANTS </h3>

    <table border="1" cellpadind = 5 style="text-align:center">
        <!-- Le thaed prend les entete de la liste -->
        <thead>
        <tr style="color:cornflowerblue">
             <th rowspan="2">N°</th>
            <th rowspan="2">Nom</th>
            <th rowspan="2">Prénom</th>
            <th rowspan="2">Séxe</th>
            <th rowspan="2">Âge</th>
            <th rowspan="2">Moyenne</th>
            <th colspan="4" style="text-align: center;">Notes</th>
            <th rowspan="2">Supprimer</th> 
        </tr>

        <tr>
            <th>Mathématiques</th>
            <th>Programmation</th>
            <th>Réseaux</th>
            <th>Base de données</th>
        </tr>
        </thead>
        <!-- Le tbody prend en charge le devellopement du corps de notre tableaux   -->
        <tbody>
             <!-- Recuperation des mes données de recherche -->
         <?php
         $etudiant_trouver = [];
         
         if (!empty($_GET['search'])) {

            $mot_rechercher = $_GET['search'];
            foreach ($etudiants as $etudiant) {
               if (str_contains($mot_rechercher,$etudiant['nom'])) {
                 $etudiant_trouver [] = $etudiant ;
            }
            }
            $sexe_ind = $_GET['search'];
            foreach ($etudiants as $etudiant) {
                if (str_contains($sexe_ind,$etudiant['sexe'])) {
                   $etudiant_trouver [] = $etudiant;
                }
            }
            $age_ind = $_GET['search'];
            foreach ($etudiants as $etudiant) {
                if (str_contains($age_ind,$etudiant['age'])) {
                   $etudiant_trouver [] = $etudiant;
                }
            }
         }
         else{
               $etudiant_trouver = $etudiants ; 
            } 
         ?>
           <!-- Le début de l'affichage du grand tableau avec tous les données necessaire   -->
          <?php 
          foreach ($etudiant_trouver as $index =>$etudiant) {?>
        </tbody>
        <tr>
            <td><?=$index +=1  ?></td>
            <td><?=$etudiant["nom"]    ?></td>
            <td><?=$etudiant["prenom"] ?></td>
            <td><?=$etudiant["sexe"]   ?></td>
            <td><?=$etudiant["age"]    ?></td>  
            <td>
             <?=  
                // Calcule de la moyenne des etudiants

                $moyenne = 0;
                $total_notes =0;
                foreach ($etudiant['notes'] as $nom_cour => $point) {
                $total_notes += $point;
            
                }
                $moyenne = $total_notes / count($etudiant['notes']);
                echo "$moyenne";
                ?>
                </td> 

            <!-- Affichage des notes -->

            <td><?=$etudiant["notes"]['Mathématiques']   ?></td>
            <td><?=$etudiant["notes"]['Programmation']   ?></td>
            <td><?=$etudiant["notes"]['Réseaux']         ?></td>
            <td><?=$etudiant["notes"]['Base de données'] ?></td>

            <!-- Formulaire de suppression dans un tableau -->

            <td> <form  method="get">
                 <input type="hidden" name="index" value="<?= $index ?>">
                 <button type="submit"

                         style=" font-size:medium;
                                color:aqua; background-color:black;
                                padding:10px;
                                border-radius:10px;">Supprimer</button>
                 </form></td>
        </tr>
          <?php $etudiant_trouver ?>  
       <? }?>
                
    </table>
