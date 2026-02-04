<?php include("header.php"); ?>
<div class="container-fluid px-4">
    <h1 class="mt-4">Ajouter une tâche</h1>
    <form method="POST">
        <div class="mb-3">
            <label>Titre</label>
            <input type="text" name="titre" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Description</label>
            <textarea name="description" class="form-control"></textarea>
        </div>
        <div class="mb-3">
            <label>Priorité</label>
            <select name="priorite" class="form-control">
                <option>basse</option>
                <option>moyenne</option>
                <option>haute</option>
            </select>
        </div>
        <div class="mb-3">
            <label>Date limite</label>
            <input type="date" name="date_limite" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Responsable</label>
            <input type="text" name="responsable" class="form-control" required>
        </div>
        <button type="submit" class="btn btn-primary">Ajouter</button>
    </form>
</div>
<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $tasks = json_decode(file_get_contents("data/tasks.json"), true);
    if (!$tasks) $tasks = [];
    $newTask = [
        "id" => count($tasks) + 1,
        "titre" => $_POST['titre'],
        "description" => $_POST['description'],
        "priorite" => $_POST['priorite'],
        "statut" => "à faire",
        "date_creation" => date("Y-m-d"),
        "date_limite" => $_POST['date_limite'],
        "responsable" => $_POST['responsable']
    ];
    $tasks[] = $newTask;
    file_put_contents("data/tasks.json", json_encode($tasks, JSON_PRETTY_PRINT));
    header("Location: index.php");
}
?>
<?php include("footer.php"); ?>
