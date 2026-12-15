<h1>Tournée la plus rentable par jour</h1>
<?php if (!empty($erreur)): ?><p><?php $this->e((string) $erreur); ?></p><?php endif; ?>
<table>
<tr><th>Jour</th><th>Moto</th><th>Livreur</th><th>Zone</th><th>Bénéfice</th></tr>
<?php foreach ($lignes as $ligne): ?>
<tr>
<td><?php $this->e((string) $ligne['jour']); ?></td>
<td><?php $this->e((string) $ligne['moto']); ?></td>
<td><?php $this->e((string) $ligne['livreur']); ?></td>
<td><?php $this->e((string) $ligne['zone']); ?></td>
<td><?php $this->e((string) $ligne['benefice']); ?></td>
</tr>
<?php endforeach; ?>
</table>