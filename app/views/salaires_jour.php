<h1>Salaires journaliers</h1>
<?php if (!empty($message)): ?>
    <p class="success"><?php $this->e((string) $message); ?></p>
<?php endif; ?>
<?php if (!empty($erreur)): ?>
    <p class="error"><?php $this->e((string) $erreur); ?></p>
<?php endif; ?>

<form method="get" action="/salaires">
    <label>Journée
        <input type="date" name="date" required value="<?php $this->e((string) $date); ?>">
    </label>
    <button type="submit">Afficher</button>
</form>
<form method="post" action="/salaires/calculer">
    <input type="hidden" name="date" value="<?php $this->e((string) $date); ?>">
    <button type="submit">Calculer les salaires de cette journée</button>
</form>

<?php if ($lignes === []): ?>
    <p>Aucun salaire enregistré pour cette journée. Vérifiez les tournées et les paramètres, puis lancez le calcul.</p>
<?php else: ?>
    <table>
        <thead>
            <tr>
                <th>Livreur</th>
                <th>Moto</th>
                <th>Versement de la moto</th>
                <th>Minimum appliqué</th>
                <th>Taux appliqué</th>
                <th>Salaire</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($lignes as $ligne): ?>
                <tr>
                    <td><?php $this->e((string) $ligne['livreur']); ?></td>
                    <td><?php $this->e((string) $ligne['immatriculation']); ?></td>
                    <td><?php $this->e((string) $ligne['versement']); ?></td>
                    <td><?php $this->e((string) $ligne['minimum_applique']); ?></td>
                    <td><?php $this->e(number_format((float) $ligne['taux_pourcentage'], 2, '.', '')); ?> %</td>
                    <td><?php $this->e((string) $ligne['salaire']); ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
<?php endif; ?>
