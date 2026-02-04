<?php
$tasks = json_decode(file_get_contents("data/tasks.json"), true);
$tasks = array_filter($tasks, fn($t) => $t['id'] != $_GET['id']);
file_put_contents("data/tasks.json", json_encode(array_values($tasks), JSON_PRETTY_PRINT));
header("Location: index.php");
