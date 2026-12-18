<?php ob_start(); $title = 'Salaires'; ?>
<h1>Salaire journalier des chauffeurs</h1>
<?php if (!empty($ok)): ?><p class="succes">Pourcentages modifiés.</p><?php endif; ?>

<table>
<tr><th>Jour</th><th>Chauffeur</th><th>Tracteur</th><th class="num">Recette du jour (Ar)</th><th class="num">Recette minimum (Ar)</th><th class="num">Taux</th><th class="num">Salaire (Ar)</th></tr>
<?php foreach ($salaires as $s): ?>
<tr>
  <td><?= htmlspecialchars($s['jour']) ?></td>
  <td><?= htmlspecialchars($s['chauffeur']) ?></td>
  <td><?= htmlspecialchars($s['model_tracteur']) ?></td>
  <td class="num"><?= number_format((float) $s['recette'], 0, ',', ' ') ?></td>
  <td class="num"><?= number_format((float) $s['recette_min'], 0, ',', ' ') ?></td>
  <td class="num"><?= rtrim(rtrim(number_format((float) $s['taux'], 2, ',', ''), '0'), ',') ?> %</td>
  <td class="num"><?= number_format((float) $s['salaire'], 0, ',', ' ') ?></td>
</tr>
<?php endforeach; ?>
</table>

<h2>Modifier les pourcentages</h2>
<?php if (!empty($errors)): ?>
<div class="erreur"><ul>
<?php foreach ($errors as $err): ?><li><?= htmlspecialchars($err) ?></li><?php endforeach; ?>
</ul></div>
<?php endif; ?>
<form method="post" action="/salaires/taux">
  <label for="taux_bas">Taux si recette inférieure au minimum (%)</label>
  <input type="text" name="taux_bas" id="taux_bas" value="<?= htmlspecialchars((string) ($actuel['taux_bas'] ?? '')) ?>" required>

  <label for="taux_haut">Taux si recette supérieure ou égale au minimum (%)</label>
  <input type="text" name="taux_haut" id="taux_haut" value="<?= htmlspecialchars((string) ($actuel['taux_haut'] ?? '')) ?>" required>

  <label for="date_effet">À partir du (date d'effet)</label>
  <input type="date" name="date_effet" id="date_effet" value="<?= date('Y-m-d') ?>" required>

  <p><button>Modifier</button></p>
</form>
<p>Les jours avant la date d'effet gardent l'ancien taux : leurs salaires ne changent pas.</p>

<h2>Historique des taux</h2>
<table>
<tr><th>Du</th><th>Au</th><th class="num">Taux bas</th><th class="num">Taux haut</th></tr>
<?php foreach ($historique as $h): ?>
<tr>
  <td><?= htmlspecialchars($h['date_debut']) ?></td>
  <td><?= $h['date_fin'] === null ? 'en cours' : htmlspecialchars($h['date_fin']) ?></td>
  <td class="num"><?= htmlspecialchars((string) $h['taux_bas']) ?> %</td>
  <td class="num"><?= htmlspecialchars((string) $h['taux_haut']) ?> %</td>
</tr>
<?php endforeach; ?>
</table>
<?php $content = ob_get_clean(); include __DIR__ . '/layout.php'; ?>
