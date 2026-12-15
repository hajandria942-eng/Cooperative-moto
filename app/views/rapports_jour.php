<h1>Liste par jour : motos, livreurs, kilomètres, recette et carburant</h1>
<?php if (!empty($erreur)): ?><p><?= htmlspecialchars($erreur, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></p><?php endif; ?>
<table>
<tr><th>Jour</th><th>Moto</th><th>Livreur</th><th>Km</th><th>Recette</th><th>Carburant</th></tr>
<?php foreach ($lignes as $ligne): ?>
<tr>
<td><?= htmlspecialchars((string) $ligne['jour'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></td>
<td><?= htmlspecialchars((string) $ligne['moto'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></td>
<td><?= htmlspecialchars((string) $ligne['livreur'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></td>
<td><?= htmlspecialchars((string) $ligne['km'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></td>
<td><?= htmlspecialchars((string) $ligne['recette'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></td>
<td><?= htmlspecialchars((string) $ligne['carburant'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></td>
</tr>
<?php endforeach; ?>
</table>