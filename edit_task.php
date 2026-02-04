<?php include("header.php"); ?>
<?php
$tasks = json_decode(file_get_contents("data/tasks.json"), true);
$id = $_GET['id'];
$task = null;
foreach ($tasks as $t) {
    if ($t['id'] == $id) { $task = $t; break; }
}
?>
<div class="container-fluid px-4">
    <h1 class="mt-4">Modifier une tâche</h1>
    <?php if ($task && $task['statut'] != "terminée"): ?>
    <form method="POST">
        <div class="mb-3">
            <label>Titre</label>
            <input type="text" name="titre" class="form-control" value="<?= $task['titre'] ?>" required>
        </div>
        <div class="mb-3">
            <label>Description</label>
            <textarea name="description" class="form-control"><?= $task['description'] ?></textarea>
        </div>
        <div class="mb-3">
            <label>Priorité</label>
            <select name="priorite" class="form-control">
                <option <?= $task['priorite']=="basse"?"selected":"" ?>>basse</option>
                <option <?= $task['priorite']=="moyenne"?"selected":"" ?>>moyenne</option>
                <option <?= $task['priorite']=="haute"?"selected":"" ?>>haute</option>
            </select>
        </div>
        <div class="mb-3">
            <label>Date limite</label>
            <input type="date" name="date_limite" class="form-control" value="<?= $task['date_limite'] ?>" required>
        </div>
        <div class="mb-3">
            <label>Responsable</label>
            <input type="text" name="responsable" class="form-control" value="<?= $task['responsable'] ?>" required>
        </div>
        <button type="submit" class="btn btn-primary">Enregistrer</button>
    </form>
    <?php else: ?>
        <p class="text-danger">Cette tâche ne peut pas être modifiée (déjà terminée).</p>
    <?php endif; ?>
</div>

<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($tasks as &$t) {
        if ($t['id'] == $id) {
            $t['titre'] = $_POST['titre'];
            $t['description'] = $_POST['description'];
            $t['priorite'] = $_POST['priorite'];
            $t['date_limite'] = $_POST['date_limite'];
            $t['responsable'] = $_POST['responsable'];
        }
    }
    file_put_contents("data/tasks.json", json_encode($tasks, JSON_PRETTY_PRINT));
    header("Location: index.php");
}
?>
<?php include("footer.php"); ?>
