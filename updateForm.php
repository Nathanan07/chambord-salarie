<?php
require_once('header.html');
?>

    <?php

      $id = $_GET['id'];

	  $servername = 'localhost';
      $username = 'root';
      $password = '';
      $dbname = "chambord";
            
     //On essaie de se connecter
      try{
          $conn = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password);
          //On définit le mode d'erreur de PDO sur Exception
          $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
          echo 'Connexion réussie';
      }
            
    /*On capture les exceptions si une exception est lancée et on affiche
    *les informations relatives à celle-ci*/
    catch(PDOException $e){
         echo "Erreur : " . $e->getMessage();
    }

    try { 
      /*Sélectionne toutes les valeurs dans la table contact*/
      $sql = "SELECT * FROM salaries where id = $id";
      $stmt = $conn->query($sql);
 
        /*Retourne un tableau associatif pour chaque entrée de notre table
        *avec le nom des colonnes sélectionnées en clefs*/
      $leSalarie = $stmt->fetch(PDO::FETCH_ASSOC);

      //print_r($leSalarie);

       }
                  
   catch(PDOException $e){
         echo "Erreur : " . $e->getMessage();
     }
    ?>

    

 <!-- formulaire de contact-->
        <div class="col-md-7 my-5">
          <div class="row justify-content-center">
            <div class="col-lg-9">
              <form
                id="contact-form"
                method="get"
                action="updateContact.php"
                style="max-width: 500px"
                class="mx-auto"
              >
                <h2 class="mb-3">Contactez Nous :</h2>
                <div class="row g-3">
                  <div class="col-md-6">
                    <label for="name" class="form-label">Nom</label>

                    <input
                      type="hidden"
                      name="id"
                      value="<?= $leSalarie['id']; ?>"
                      required
                    />

                    <input
                      type="text"
                      value="<?= $leSalarie['nom']; ?>"
                      class="form-control"
                      id="name"
                      name="name"
                      required
                    />

                    <label for="name" class="form-label">Prénom</label>
                    <input
                      type="text"
                      value="<?= $leSalarie['prenom']; ?>"
                      class="form-control"
                      id="prenom"
                      name="prenom"
                      required
                    />
                  <div class="col-md-6">
                    <label for="sujet" class="form-label"
                      >Date Naissance</label
                    >
                    <input
                      type="date"
                      value="<?= $leSalarie['date_naissance']; ?>"
                      class="form-control"
                      id="date_naissance"
                      name="date_naissance"
                      required
                    />
                  </div>
                  <div class="col-md-6">
                    <label for="sujet" class="form-label"
                      >Date Embauche</label
                    >
                    <input
                      type="date"
                      value="<?= $leSalarie['date_embauche']; ?>"
                      class="form-control"
                      id="date_embauche"
                      name="date_embauche"
                      required
                    />

                  <label for="name" class="form-label">Salaire</label>
                  <input
                      type="text"
                      value="<?= $leSalarie['salaire']; ?>"
                      class="form-control"
                      id="salaire"
                      name="salaire"
                      required
                    />

                  </div>
                  <div class="col-12">
                     <div class="form-group">
                        <label for="sel1">Votre service</label>
                        <select class="form-control" id="sel1" name="service" required>
                            <option value="cuisine">Cuisine</option>
                            <option value="commercial">Commercial</option>
                            <option value="entretien">Entretien</option>
                            <option value="comptable">Comptable</option>
                        </select>
                     </div> 
                  </div>
                  <div class="col-12">
                    <div class="row justify-content-md-end">
                      <div class="col-md-6">
                        <button
                          type="submit"
                          class="btn btn-dark w-100 fw-bold"
                        >
                          Envoyer
                        </button>
                      </div>
                    </div>
                  </div>
                </div>
              </form>
            </div>
          </div>
        </div>
      

<?php
require_once('footer.html');
?>