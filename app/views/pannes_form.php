<h1>Saisir une période de panne</h1>
<?php if (!empty($message)): ?>
    <p class="success"><?php $this->e((string) $message); ?></p>
<?php endif; ?>
<?php if (!empty($erreur)): ?>
    <p class="error"><?php $this->e((string) $erreur); ?></p>
<?php endif; ?>
<form method="post" action="/pannes">
    <label>Moto
        <select name="moto_id" required>
            <option value="">Choisir une moto</option>
            <?php foreach ($motos as $moto): ?>
                <option value="<?= (int) $moto['id'] ?>"
                    <?= isset($panne['moto_id']) && (int) $panne['moto_id'] === (int) $moto['id'] ? 'selected' : '' ?>>
                    <?php $this->e((string) $moto['immatriculation']); ?>
                </option>
            <?php endforeach; ?>
        </select>
    </label>
    <label>Début
        <input type="datetime-local" name="date_debut" required
            value="<?php $this->e((string) ($panne['date_debut'] ?? '')); ?>">
    </label>
    <label>Fin
        <input type="datetime-local" name="date_fin" required
            value="<?php $this->e((string) ($panne['date_fin'] ?? '')); ?>">
    </label>
    <label>Motif
        <textarea name="motif"><?php $this->e((string) ($panne['motif'] ?? '')); ?></textarea>
    </label>
    <button type="submit">Enregistrer la panne</button>
</form>
