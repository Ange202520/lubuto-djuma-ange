<?php
require "config/database.php";

$stmt = $pdo->query("SELECT * FROM students");
$students = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html>
<head>
<title>CRUD Operation</title>
<script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100 p-10">

<div class="max-w-6xl mx-auto bg-white p-6 rounded shadow">

<h1 class="text-2xl font-bold mb-4">Students List</h1>

<a href="create.php" class="bg-blue-500 text-white px-4 py-2 rounded">Add Student</a>

<table class="w-full mt-5 border">

<thead class="bg-gray-200">
<tr>
<th class="p-2">ID</th>
<th class="p-2">Nom</th>
<th class="p-2">Postnom</th>
<th class="p-2">Prenom</th>
<th class="p-2">Email</th>
<th class="p-2">Promotion</th>
<th class="p-2">Actions</th>
</tr>
</thead>

<tbody>

<?php foreach($students as $student): ?>

<tr class="text-center border-t">

<td><?= $student['id'] ?></td>
<td><?= $student['nom'] ?></td>
<td><?= $student['postnom'] ?></td>
<td><?= $student['prenom'] ?></td>
<td><?= $student['email'] ?></td>
<td><?= $student['promotion'] ?></td>

<td class="space-x-2">

<a href="edit.php?id=<?= $student['id'] ?>" class="bg-yellow-500 text-white px-3 py-1 rounded">Edit</a>

<a href="delete.php?id=<?= $student['id'] ?>" class="bg-red-500 text-white px-3 py-1 rounded">Delete</a>

</td>

</tr>

<?php endforeach; ?>

</tbody>

</table>

</div>

</body>
</html>