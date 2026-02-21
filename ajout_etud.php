<?php
    //include_once "index.php";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
     <link rel="stylesheet" href="pico.fluid.classless.green.min.css">
    <title>Formulaire d'ajout d'un etudiant</title>
</head>
<body>
    <!-- Formulaire d'ajout dans un tableau -->
   <form action="" method="post">
   <section style=" max-width:60%;
                    color:aqua; background-color:black;
                    border-radius:15px;
                    margin-left:20%;
                    margin-top:5%;"
                    >
     <fieldset style=" display:grid;
                        max-width:95%;
                        grid-template-columns: 1fr 1fr;
                        gap:0.5rem;
                        margin-left:15px;
                       ">
        <legend style="padding: 10px; padding-top:15px;text-align:center;"> <h4>L' ajout d'un étudiant</h4></legend>

        <input type="text" name="nom" id="nom" style="background-color: rgba(20, 42, 75, 0.651);color:aqua; border-radius: 10px;" placeholder="Tapez votre Nom : ">
      
        <input type="text" name="prenom" id="prenom"style="background-color: rgba(20, 42, 75, 0.651);color:aqua; border-radius: 10px;" placeholder="Tapez votre Prénom : ">

        <input type="text" name="sexe" id="sexe"style="background-color: rgba(20, 42, 75, 0.651);color:aqua; border-radius: 10px;" placeholder="Entrez votre Sexe: ">

        <input type="number" name="age" id="age"style="background-color: rgba(20, 42, 75, 0.651);color:aqua; border-radius: 10px;" placeholder=" Entrez votre Âge: ">

        <fieldset style=" display:grid;
                        max-width:100%;
                        grid-template-columns: 1fr 1fr;
                        gap:0.5rem;
                        margin-left:10px;
                        margin-right:10px;
                       " >
            
            <input type="number" name="math" id="math" style="color:aqua; background-color:black; border-radius: 10px;" placeholder="Notes_math : ">

            <input type="number" name="prog" id="prog"style="color:aqua; background-color:black; border-radius: 10px;" placeholder="Notes_prog :">

            <input type="number" name="reseaux" id="reseaux"style="color:aqua; background-color:black; border-radius: 10px;" placeholder="Note_réseau : ">

            <input type="number" name="bdd" id="bdd"style="color:aqua; background-color:black; border-radius: 10px;" placeholder="Notes_bdd : ">

        </fieldset>
   </section>
        <button type="submit"
                style="  font-size:medium;
                          color:aqua; background-color:black;
                          padding:10px;
                          margin-bottom:50px;
                          margin-left:21%;
                          max-width:10%;
                          border-radius:10px;">Ajouter</button>
    </fieldset>
    </label>
   </form>
  
     
   
</body>
</html>