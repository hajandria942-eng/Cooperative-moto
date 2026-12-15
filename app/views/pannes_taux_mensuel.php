<h1>Taux de panne mensuel par moto</h1>
<form method="get" action="/rapports/taux-pannes">
    <label>Année
        <input type="number" name="annee" min="1000" max="9999" required
            value="<?php $this->e((string) $annee); ?>">
    </label>
    <button type="submit">Afficher</button>
</form>
<?php if (!empty($erreur)): ?>
    <p class="error"><?php $this->e((string) $erreur); ?></p>
<?php else: ?>
    <p>Le taux est calculé sur 25 jours ouvrés par mois; les jours de panne sont comptés par date calendaire, bornes incluses.</p>
    <?php if ($lignes === []): ?>
        <p>Aucune moto enregistrée.</p>
    <?php else: ?>
        <?php
        $moisNoms = [
            1 => 'Janvier', 2 => 'Février', 3 => 'Mars', 4 => 'Avril',
            5 => 'Mai', 6 => 'Juin', 7 => 'Juillet', 8 => 'Août',
            9 => 'Septembre', 10 => 'Octobre', 11 => 'Novembre', 12 => 'Décembre',
        ];
        ?>
        <table>
            <thead>
                <tr><th>Moto</th><th>Mois</th><th>Jours en panne</th><th>Taux de panne</th></tr>
            </thead>
            <tbody>
                <?php foreach ($lignes as $ligne): ?>
                    <tr>
                        <td><?php $this->e((string) $ligne['immatriculation']); ?></td>
                        <td><?= $moisNoms[(int) $ligne['numero_mois']] ?> <?= (int) $annee ?></td>
                        <td><?= (int) $ligne['jours_panne'] ?></td>
                        <td><?php $this->e((string) $ligne['taux_panne_pct']); ?> %</td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
<?php endif; ?>
