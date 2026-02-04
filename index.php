<?php include("header.php"); ?>
<div class="container-fluid px-4">
    <h1 class="mt-4">Liste des tâches</h1>
    <div class="card mb-4">
        <div class="card-header"><i class="fas fa-table me-1"></i> Tâches</div>
        <div class="card-body">
            <table id="datatablesSimple" class="table table-bordered">
                <thead>
                    <tr>
                        <th>Titre</th>
                        <th>Description</th>
                        <th>Priorité</th>
                        <th>Statut</th>
                        <th>Date limite</th>
                        <th>Responsable</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                <?php
                $tasks = json_decode(file_get_contents("data/tasks.json"), true);
                if ($tasks) {
                    foreach ($tasks as $task): ?>
                        <tr>
                            <td><?= $task['titre'] ?></td>
                            <td><?= $task['description'] ?></td>
                            <td><?= ucfirst($task['priorite']) ?></td>
                            <td>
                                <?php 
                                if ($task['statut'] == "à faire") echo "<span class='badge bg-secondary'>À faire</span>";
                                elseif ($task['statut'] == "en cours") echo "<span class='badge bg-warning text-dark'>En cours</span>";
                                else echo "<span class='badge bg-success'>Terminée</span>";
                                ?>
                            </td>
                            <td><?= $task['date_limite'] ?></td>
                            <td><?= $task['responsable'] ?></td>
                            <td>
                                <a href="change_status.php?id=<?= $task['id'] ?>" class="btn btn-sm btn-warning">Changer</a>
                                <a href="edit_task.php?id=<?= $task['id'] ?>" class="btn btn-sm btn-info">Modifier</a>
                                <a href="delete_task.php?id=<?= $task['id'] ?>" class="btn btn-sm btn-danger">Supprimer</a>
                            </td>
                        </tr>
                    <?php endforeach;
                } ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?php include("footer.php"); ?>
