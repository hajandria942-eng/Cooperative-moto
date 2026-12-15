<h1>Pourcentages des salaires</h1>
<?php if (!empty($message)): ?>
    <p class="success"><?php $this->e((string) $message); ?></p>
<?php endif; ?>
<?php if (!empty($erreur)): ?>
    <p class="error"><?php $this->e((string) $erreur); ?></p>
<?php endif; ?>
<p>Les nouveaux taux s’appliquent à partir de la date d’effet. Les salaires déjà calculés conservent leurs valeurs et leur taux appliqué.</p>

<form method="post" action="/parametres-salaires">
    <label>Date d’effet
        <input type="date" name="date_effective" required
            value="<?php $this->e((string) $date_effective); ?>">
    </label>
    <label>Taux si versement inférieur au minimum (%)
        <input type="number" name="taux_inferieur" min="0" max="100" step="0.01" required
            value="<?php $this->e((string) $taux_inferieur); ?>">
    </label>
    <label>Taux si versement égal ou supérieur au minimum (%)
        <input type="number" name="taux_superieur" min="0" max="100" step="0.01" required
            value="<?php $this->e((string) $taux_superieur); ?>">
    </label>
    <button type="submit">Enregistrer les taux</button>
</form>

<h2>Historique des taux</h2>
<table>
    <thead>
        <tr><th>Date d’effet</th><th>Versement inférieur (%)</th><th>Versement égal/supérieur (%)</th></tr>
    </thead>
    <tbody>
        <?php foreach ($parametres as $parametre): ?>
            <tr>
                <td><?php $this->e((string) $parametre['date_effective']); ?></td>
                <td><?php $this->e(number_format((float) $parametre['taux_inferieur'] * 100, 2, '.', '')); ?></td>
                <td><?php $this->e(number_format((float) $parametre['taux_superieur'] * 100, 2, '.', '')); ?></td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>
