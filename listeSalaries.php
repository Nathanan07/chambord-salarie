<?php
require_once('header.html');
require_once("fonctions.php");
$lesSalaries = getLesSalaries();
$nb_salaries = nombreSalaries();
$salaire_moyen = salaireMoyen();
$salaire_max = salaireMax();
$salaire_min = salaireMin();
$nb_SalariesService = salarieService();

?>

<div class="container my-5">
  <a href="ajouter.html"
           class="btn btn-success float-end" >
          + Ajouter salarié
        </a>
  <table class="table table-hover">
<th>id</th>
<th>nom</th>
<th>prenom</th>
<th>date-naissance</th>
<th>date-embauche</th>
<th>salaire</th>
<th>service</th>
<th>update</th>
<th>delete</th>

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
      <button type="button" class="btn btn-primary btn-sm mb-2"><i class="bi bi-pen"></i> 
        <a href="updateForm.php?id=<?= $leSalarie['id']; ?>"
           class="btn btn-primary" >
          Update
        </a>
      </button>
    </td>

    <td>
        <button type="button" class="btn btn-danger btn-sm mb-2"><i class="bi bi-trash"></i> 
        <a href="deleteContact.php?id=<?= $leSalarie['id']; ?>"
           class="btn btn-danger" 
           onclick="return confirm('Êtes-vous sûr de vouloir supprimer ce contact ?');">
            Supprimer
        </a>
      </button>
    </td>
</tr>
<?php endforeach; ?>
</table>
</div>
 
<p>Nombre salariés : <?= $nb_salaries?></p>
<p>Salaire moyen : <?= $salaire_moyen ?></p>
<p>Salaire maximum : <?= $salaire_max ?></p>
<p>Salaire minimum : <?= $salaire_min ?></p>
<p>Nombre de services : <?= $nb_SalariesService ?></p>

<?php
require_once('footer.html');
?>

