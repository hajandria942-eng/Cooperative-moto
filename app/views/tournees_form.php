<h1>Nouvelle tournée</h1>
<?php if (!empty($message)): ?><p class="success"><?php $this->e((string) $message); ?></p><?php endif; ?>
<?php if (!empty($erreur)): ?><p class="error"><?php $this->e((string) $erreur); ?></p><?php endif; ?>
<form method="post" action="/tournees">
<label>Début <input type="datetime-local" name="date_debut" required
 value="<?php if ($tournee) { $this->e(str_replace(' ','T',substr($tournee['date_debut'],0,16))); } ?>"></label>
<label>Fin <input type="datetime-local" name="date_fin" required
 value="<?php if ($tournee) { $this->e(str_replace(' ','T',substr($tournee['date_fin'],0,16))); } ?>"></label>
<label>Livreur <select name="livreur_id" required>
<?php foreach ($livreurs as $l): ?>
<option value="<?= (int) $l['id'] ?>" <?= $tournee && $tournee['livreur_id']==$l['id']?'selected':'' ?>>
<?php $this->e($l['nom'].' '.$l['prenom']); ?></option>
<?php endforeach; ?></select></label>
<label>Moto <select name="moto_id" required>
<?php foreach ($motos as $m): ?>
<option value="<?= (int) $m['id'] ?>" <?= $tournee && $tournee['moto_id']==$m['id']?'selected':'' ?>>
<?php $this->e((string) $m['immatriculation']); ?></option>
<?php endforeach; ?></select></label>
<label>Dépôt <select name="depot_id" required>
<?php foreach ($depots as $d): ?>
<option value="<?= (int) $d['id'] ?>" <?= $tournee && $tournee['depot_id']==$d['id']?'selected':'' ?>>
<?php $this->e((string) $d['nom']); ?></option>
<?php endforeach; ?></select></label>
<label>Zone <select name="zone_id" required>
<?php foreach ($zones as $z): ?>
<option value="<?= (int) $z['id'] ?>" <?= $tournee && $tournee['zone_id']==$z['id']?'selected':'' ?>>
<?php $this->e((string) $z['nom']); ?></option>
<?php endforeach; ?></select></label>
<label>Recette <input type="number" step="0.01" min="0" name="recette" required
 value="<?php if ($tournee) { $this->e((string) $tournee['recette']); } else { echo '0'; } ?>"></label>
<label>Carburant <input type="number" step="0.01" min="0" name="carburant" required
 value="<?php if ($tournee) { $this->e((string) $tournee['carburant']); } else { echo '0'; } ?>"></label>
<button type="submit">Enregistrer</button>
</form>
