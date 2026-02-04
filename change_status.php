<?php
$tasks = json_decode(file_get_contents("data/tasks.json"), true);
foreach ($tasks as &$task) {
    if ($task['id'] == $_GET['id']) {
        if ($task['statut'] == "à faire") $task['statut'] = "en cours";
        elseif ($task['statut'] == "en cours") $task['statut'] = "terminée";
    }
}
file_put_contents("data/tasks.json", json_encode($tasks, JSON_PRETTY_PRINT));
header("Location: index.php");
