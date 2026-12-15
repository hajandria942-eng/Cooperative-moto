<h1>Nouvelle tournée</h1>
<?php if (!empty($message)): ?><p class="success"><?= htmlspecialchars($message, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></p><?php endif; ?>
<?php if (!empty($erreur)): ?><p class="error"><?= htmlspecialchars($erreur, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></p><?php endif; ?>
<form method="post" action="/tournees">
<label>Début <input type="datetime-local" name="date_debut" required
 value="<?= $tournee ? htmlspecialchars(str_replace(' ','T',substr($tournee['date_debut'],0,16)), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') : '' ?>"></label>
<label>Fin <input type="datetime-local" name="date_fin" required
 value="<?= $tournee ? htmlspecialchars(str_replace(' ','T',substr($tournee['date_fin'],0,16)), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') : '' ?>"></label>
<label>Livreur <select name="livreur_id" required>
<?php foreach ($livreurs as $l): ?>
<option value="<?= $l['id'] ?>" <?= $tournee && $tournee['livreur_id']==$l['id']?'selected':'' ?>>
<?= htmlspecialchars($l['nom'].' '.$l['prenom'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></option>
<?php endforeach; ?></select></label>
<label>Moto <select name="moto_id" required>
<?php foreach ($motos as $m): ?>
<option value="<?= $m['id'] ?>" <?= $tournee && $tournee['moto_id']==$m['id']?'selected':'' ?>>
<?= htmlspecialchars($m['immatriculation'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></option>
<?php endforeach; ?></select></label>
<label>Dépôt <select name="depot_id" required>
<?php foreach ($depots as $d): ?>
<option value="<?= $d['id'] ?>" <?= $tournee && $tournee['depot_id']==$d['id']?'selected':'' ?>>
<?= htmlspecialchars($d['nom'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></option>
<?php endforeach; ?></select></label>
<label>Zone <select name="zone_id" required>
<?php foreach ($zones as $z): ?>
<option value="<?= $z['id'] ?>" <?= $tournee && $tournee['zone_id']==$z['id']?'selected':'' ?>>
<?= htmlspecialchars($z['nom'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></option>
<?php endforeach; ?></select></label>
<label>Recette <input type="number" step="0.01" min="0" name="recette" required
 value="<?= $tournee ? htmlspecialchars($tournee['recette'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') : '0' ?>"></label>
<label>Carburant <input type="number" step="0.01" min="0" name="carburant" required
 value="<?= $tournee ? htmlspecialchars($tournee['carburant'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') : '0' ?>"></label>
<button type="submit">Enregistrer</button>
</form>
