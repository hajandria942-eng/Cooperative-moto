<h1>Liste par jour : motos, livreurs, kilomètres, recette et carburant</h1>
<?php if (!empty($erreur)): ?><p><?php $this->e((string) $erreur); ?></p><?php endif; ?>
<table>
<tr><th>Jour</th><th>Moto</th><th>Livreur</th><th>Km</th><th>Recette</th><th>Carburant</th></tr>
<?php foreach ($lignes as $ligne): ?>
<tr>
<td><?php $this->e((string) $ligne['jour']); ?></td>
<td><?php $this->e((string) $ligne['moto']); ?></td>
<td><?php $this->e((string) $ligne['livreur']); ?></td>
<td><?php $this->e((string) $ligne['km']); ?></td>
<td><?php $this->e((string) $ligne['recette']); ?></td>
<td><?php $this->e((string) $ligne['carburant']); ?></td>
</tr>
<?php endforeach; ?>
</table>