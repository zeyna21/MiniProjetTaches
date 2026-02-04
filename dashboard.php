<?php include("header.php"); ?>
<?php
$tasks = json_decode(file_get_contents("data/tasks.json"), true);
$total = count($tasks);
$done = count(array_filter($tasks, fn($t) => $t['statut'] == "terminée"));
$late = count(array_filter($tasks, fn($t) => $t['statut'] != "terminée" && strtotime($t['date_limite']) < time()));
$percent = $total > 0 ? round($done / $total * 100, 2) : 0;
?>
<div class="row">
    <div class="col-md-3"><div class="card bg-primary text-white mb-4"><div class="card-body">Total: <?= $total ?></div></div></div>
    <div class="col-md-3"><div class="card bg-success text-white mb-4"><div class="card-body">Terminées: <?= $done ?></div></div></div>
    <div class="col-md-3"><div class="card bg-danger text-white mb-4"><div class="card-body">En retard: <?= $late ?></div></div></div>
    <div class="col-md-3"><div class="card bg-warning text-dark mb-4"><div class="card-body">Pourcentage: <?= $percent ?>%</div></div></div>
</div>
<?php include("footer.php"); ?>
