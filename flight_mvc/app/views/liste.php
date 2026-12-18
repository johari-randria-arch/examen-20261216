<?php ob_start(); $title = 'Liste par jour'; ?>
<h1>Liste par jour</h1>
<?php if (!empty($ok)): ?><p class="succes">Intervention enregistrée.</p><?php endif; ?>
<?php if (!empty($error)): ?><p class="erreur"><?= htmlspecialchars($error) ?></p><?php endif; ?>

<form method="get" action="/liste">
  <label for="date">Filtrer par date</label>
  <input type="date" name="date" id="date" value="<?= htmlspecialchars($date) ?>">
  <button>Filtrer</button>
  <?php if ($date !== ''): ?><a href="/liste">Tout afficher</a><?php endif; ?>
</form>

<?php if (!$lignes): ?>
<p>Aucune intervention<?= $date !== '' ? ' pour le ' . htmlspecialchars($date) : '' ?>.</p>
<?php else: ?>
<table>
<tr><th>Jour</th><th>Tracteur</th><th>Chauffeur</th><th class="num">Hectares travaillés</th><th class="num">Recette (Ar)</th><th class="num">Gasoil (Ar)</th></tr>
<?php foreach ($lignes as $l): ?>
<tr>
  <td><?= htmlspecialchars($l['jour']) ?></td>
  <td><?= htmlspecialchars($l['model_tracteur']) ?></td>
  <td><?= htmlspecialchars($l['chauffeur']) ?></td>
  <td class="num"><?= number_format((float) $l['hectares'], 1, ',', ' ') ?></td>
  <td class="num"><?= number_format((float) $l['recette'], 0, ',', ' ') ?></td>
  <td class="num"><?= number_format((float) $l['gasoil'], 0, ',', ' ') ?></td>
</tr>
<?php endforeach; ?>
</table>
<?php endif; ?>
<?php $content = ob_get_clean(); include __DIR__ . '/layout.php'; ?>
