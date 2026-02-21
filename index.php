


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="pico.fluid.classless.green.min.css">
    <title>Gestion des étudiants</title>
</head>
<header>
    <nav     style="display: flex;
                    justify-content:space-between; 
                    /* background-color: darkslategrey; */
                    border-radius:5px ;
                    ">
        

            <h2 style="color:cornflowerblue;
                       padding-left:15px;
                       padding-top:20px"> GEST_E</h2>
        
        <div style="margin-top:8px;
                    margin-right:8px;
                    
                    ">

                <a href="?trie=nom"
                   style="text-decoration: none;
                          font-size:medium;
                          color:aqua; background-color:black;
                          padding:5px;
                          border-radius:10px;">Trie-N</a>
                       
                <a href="?trie=moyenne" 
                   style="text-decoration: none;
                          font-size:medium;
                          color:aqua; background-color:black;
                          padding:5px;
                          margin-bottom:50px;
                          border-radius:10px;">Trie-M</a>        
        </div>
        
    </nav>

   <section>

     <!-- Formulaire de recherche d'un étudiant dans un tableau -->
   <form action="" method="get">
        <fieldset role="group"style="gap:10px">
            <input type="search" 
                name="search" 
                id="search" 
                placeholder="Search..."
                    style=" max-width:45%;
                            color:aqua; background-color:black;
                            border-radius:35px;
                            margin-left:25%">
                            
            <input type="submit" 
                   value="🔍Nom"
                   style=" font-size:medium;
                           max-width:7%;
                           color: darkcyan; background-color:black;
                           padding:3px;
                           border-radius:25px;">
                           
             <input type="submit" value="🔍Sexe"
                    style=" font-size:medium;
                                max-width:7%;
                                color: darkcyan; background-color:black;
                                padding:3px;
                                border-radius:25px;
                                ">
                           
            <input type="submit" value="🔍Âge"
                   style=" font-size:medium;
                                max-width:7%;
                                color: darkcyan; background-color:black;
                                padding:3px;
                                border-radius:25px;">               
        </fieldset>      
    </form>

    <!-- Formulaire pour filtrer les étudiant selon leur sexe ou selon leur âge 
    <form action="" method="get">
     <input type="search" name="chercher" 
            style=" max-width:45%;
                            color:aqua; background-color:black;
                            border-radius:35px;
                            margin-left:25%"id="chercher">

    
     
    </form>-->
   </section>
</header>

<!-- Récupération et régroupement des fichier  -->
<?php require_once "data.php"; 
      require_once "recuperation.php";
      require_once "list_student.php";
      require_once "ajout_etud.php";
      
?>
</html>