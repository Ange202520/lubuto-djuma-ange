<?php

require "config/database.php";

$id = $_GET['id'];

$stmt = $pdo->prepare("SELECT * FROM students WHERE id=?");
$stmt->execute([$id]);

$student = $stmt->fetch(PDO::FETCH_ASSOC);

if(isset($_POST['update'])){

$sql = "UPDATE students SET nom=?, postnom=?, prenom=?, email=?, promotion=? WHERE id=?";

$stmt = $pdo->prepare($sql);

$stmt->execute([
$_POST['nom'],
$_POST['postnom'],
$_POST['prenom'],
$_POST['email'],
$_POST['promotion'],
$id
]);

header("Location: index.php");

}

?>

<!DOCTYPE html>
<html>
<head>
<script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100 p-10">

<div class="max-w-xl mx-auto bg-white p-6 rounded shadow">

<h2 class="text-xl font-bold mb-4">Edit Student</h2>

<form method="POST" class="space-y-4">

<input type="text" name="nom" value="<?= $student['nom'] ?>" class="w-full border p-2 rounded">

<input type="text" name="postnom" value="<?= $student['postnom'] ?>" class="w-full border p-2 rounded">

<input type="text" name="prenom" value="<?= $student['prenom'] ?>" class="w-full border p-2 rounded">

<input type="email" name="email" value="<?= $student['email'] ?>" class="w-full border p-2 rounded">

<input type="text" name="promotion" value="<?= $student['promotion'] ?>" class="w-full border p-2 rounded">

<button name="update" class="bg-green-500 text-white px-4 py-2 rounded">Update</button>

</form>

</div>

</body>
</html>