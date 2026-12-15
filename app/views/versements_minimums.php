<h1>Versement minimum par moto</h1>
<?php if (!empty($message)): ?>
    <p class="success"><?php $this->e((string) $message); ?></p>
<?php endif; ?>
<?php if (!empty($erreur)): ?>
    <p class="error"><?php $this->e((string) $erreur); ?></p>
<?php endif; ?>

<form method="post" action="/versements-minimums">
    <label>Moto
        <select name="moto_id" required>
            <option value="">Choisir une moto</option>
            <?php foreach ($versements as $versement): ?>
                <option value="<?= (int) $versement['moto_id'] ?>"
                    <?= (string) $moto_id === (string) $versement['moto_id'] ? 'selected' : '' ?>>
                    <?php $this->e((string) $versement['immatriculation']); ?>
                </option>
            <?php endforeach; ?>
        </select>
    </label>
    <label>Montant minimum
        <input type="number" name="montant_min" min="0" step="0.01" required
            value="<?php $this->e((string) $montant_min); ?>">
    </label>
    <button type="submit">Enregistrer le minimum</button>
</form>

<h2>Minimums configurés</h2>
<table>
    <thead><tr><th>Moto</th><th>Versement minimum</th></tr></thead>
    <tbody>
        <?php foreach ($versements as $versement): ?>
            <tr>
                <td><?php $this->e((string) $versement['immatriculation']); ?></td>
                <td>
                    <?php if ($versement['montant_min'] === null): ?>
                        Non configuré
                    <?php else: ?>
                        <?php $this->e((string) $versement['montant_min']); ?>
                    <?php endif; ?>
                </td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>
