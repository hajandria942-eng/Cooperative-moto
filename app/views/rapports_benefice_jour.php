<h1>Bénéfice total par jour</h1>
<?php if (!empty($erreur)): ?><p><?php $this->e((string) $erreur); ?></p><?php endif; ?>
<table>
<tr><th>Jour</th><th>Bénéfice</th></tr>
<?php foreach ($lignes as $ligne): ?>
<tr>
<td><?php $this->e((string) $ligne['jour']); ?></td>
<td><?php $this->e((string) $ligne['benefice']); ?></td>
</tr>
<?php endforeach; ?>
</table>