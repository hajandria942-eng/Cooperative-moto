<h1>Tournée la plus rentable par jour</h1>
<?php if (!empty($erreur)): ?><p><?= htmlspecialchars($erreur, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></p><?php endif; ?>
<table>
<tr><th>Jour</th><th>Moto</th><th>Livreur</th><th>Zone</th><th>Bénéfice</th></tr>
<?php foreach ($lignes as $ligne): ?>
<tr>
<td><?= htmlspecialchars((string) $ligne['jour'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></td>
<td><?= htmlspecialchars((string) $ligne['moto'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></td>
<td><?= htmlspecialchars((string) $ligne['livreur'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></td>
<td><?= htmlspecialchars((string) $ligne['zone'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></td>
<td><?= htmlspecialchars((string) $ligne['benefice'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></td>
</tr>
<?php endforeach; ?>
</table>