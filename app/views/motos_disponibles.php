<h1>Motos disponibles à une date</h1>
<form method="get" action="/motos/disponibles">
    <label>Date
        <input type="date" name="date" required
            value="<?php $this->e($date); ?>">
    </label>
    <button type="submit">Rechercher</button>
</form>

<?php if (!empty($erreur)): ?>
    <p class="error"><?php $this->e((string) $erreur); ?></p>
<?php elseif ($date !== ''): ?>
    <h2>Résultat du <?php $this->e($date); ?></h2>
    <?php if ($motos === []): ?>
        <p>Aucune moto disponible à cette date.</p>
    <?php else: ?>
        <ul>
            <?php foreach ($motos as $moto): ?>
                <li>
                    <?php $this->e((string) $moto['immatriculation']); ?>
                    <?php if ($moto['modele'] !== null): ?>
                        — <?php $this->e((string) $moto['modele']); ?>
                    <?php endif; ?>
                </li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>
<?php endif; ?>
