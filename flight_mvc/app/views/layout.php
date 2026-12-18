<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= htmlspecialchars($title ?? 'Coopérative agricole') ?></title>
<style>
body{font-family:system-ui,sans-serif;max-width:960px;margin:2rem auto;padding:0 1rem;color:#222}
table{width:100%;border-collapse:collapse;margin:1rem 0}th,td{padding:.5rem;border-bottom:1px solid #ddd;text-align:left}
th{background:#222E76;color:#fff}a{color:#222E76}
nav{display:flex;gap:1rem;flex-wrap:wrap;padding-bottom:.5rem;border-bottom:2px solid #222E76;margin-bottom:1rem}
.num{text-align:right}label{display:block;margin:.6rem 0 .2rem}
input,select{padding:.4rem;min-width:14rem}button{padding:.5rem 1rem;margin-top:1rem;cursor:pointer}
.erreur{color:#b00;background:#fee;padding:.5rem 1rem;border-radius:4px}
.succes{color:#060;background:#efe;padding:.5rem 1rem;border-radius:4px}
.fin td{font-weight:bold}
</style>
</head>
<body>
<?php if (!empty($_SESSION['user'])): ?>
<nav>
  <a href="/intervention/nouvelle">Saisie d'une intervention</a>
  <a href="/liste">Liste par jour</a>
  <a href="/salaires">Salaires</a>
  <span style="margin-left:auto">Connecté : <?= htmlspecialchars($_SESSION['user']) ?> — <a href="/logout">Déconnexion</a></span>
</nav>
<?php endif; ?>
<?= $content ?></body>
</html>
