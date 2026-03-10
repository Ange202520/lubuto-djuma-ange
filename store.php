<?php

require "config/database.php";

$sql = "INSERT INTO students (nom, postnom, prenom, email, promotion)
VALUES (:nom, :postnom, :prenom, :email, :promotion)";

$stmt = $pdo->prepare($sql);

$stmt->execute([
    ':nom' => $_POST['nom'],
    ':postnom' => $_POST['postnom'],
    ':prenom' => $_POST['prenom'],
    ':email' => $_POST['email'],
    ':promotion' => $_POST['promotion']
]);

header("Location: index.php");