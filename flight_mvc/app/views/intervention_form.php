<?php ob_start(); $title = 'Saisie d\'une intervention'; ?>
<h1>Saisie d'une intervention</h1>
<?php if (!empty($errors)): ?>
<div class="erreur"><ul>
<?php foreach ($errors as $err): ?><li><?= htmlspecialchars($err) ?></li><?php endforeach; ?>
</ul></div>
<?php endif; ?>
<form method="post" action="/intervention">
  <label for="tracteur">Tracteur</label>
  <select name="tracteur" id="tracteur" required>
    <option value="">-- choisir --</option>
    <?php foreach ($tracteurs as $t): ?>
    <option value="<?= $t['id_tracteur'] ?>" <?= ($old['tracteur'] ?? '') == $t['id_tracteur'] ? 'selected' : '' ?>><?= htmlspecialchars($t['model_tracteur']) ?></option>
    <?php endforeach; ?>
  </select>

  <label for="chauffeur">Chauffeur</label>
  <select name="chauffeur" id="chauffeur" required>
    <option value="">-- choisir --</option>
    <?php foreach ($chauffeurs as $c): ?>
    <option value="<?= $c['id_chauffeur'] ?>" <?= ($old['chauffeur'] ?? '') == $c['id_chauffeur'] ? 'selected' : '' ?>><?= htmlspecialchars($c['nom']) ?></option>
    <?php endforeach; ?>
  </select>

  <label for="parcelle">Parcelle</label>
  <select name="parcelle" id="parcelle" required>
    <option value="">-- choisir --</option>
    <?php foreach ($parcelles as $p): ?>
    <option value="<?= $p['id_parcelle'] ?>" <?= ($old['parcelle'] ?? '') == $p['id_parcelle'] ? 'selected' : '' ?>><?= htmlspecialchars($p['nom'] . ' (' . $p['client'] . ', ' . $p['surface_ha'] . ' ha)') ?></option>
    <?php endforeach; ?>
  </select>

  <label for="debut">Date et heure de début</label>
  <input type="datetime-local" name="debut" id="debut" value="<?= htmlspecialchars($old['debut'] ?? '') ?>" required>

  <label for="fin">Date et heure de fin</label>
  <input type="datetime-local" name="fin" id="fin" value="<?= htmlspecialchars($old['fin'] ?? '') ?>" required>

  <label for="recette">Recette (Ar)</label>
  <input type="number" name="recette" id="recette" min="0" step="1" value="<?= htmlspecialchars($old['recette'] ?? '') ?>" required>

  <label for="gasoil">Gasoil (Ar)</label>
  <input type="number" name="gasoil" id="gasoil" min="0" step="1" value="<?= htmlspecialchars($old['gasoil'] ?? '') ?>" required>

  <p><button>Enregistrer</button></p>
</form>
<?php $content = ob_get_clean(); include __DIR__ . '/layout.php'; ?>
