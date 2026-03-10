<!DOCTYPE html>
<html>
<head>
<title>Add Student</title>
<script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100 p-10">

<div class="max-w-xl mx-auto bg-white p-6 rounded shadow">

<h2 class="text-xl font-bold mb-4">Add Student</h2>

<form action="store.php" method="POST" class="space-y-4">

<input type="text" name="nom" placeholder="Nom" class="w-full border p-2 rounded">

<input type="text" name="postnom" placeholder="Postnom" class="w-full border p-2 rounded">

<input type="text" name="prenom" placeholder="Prenom" class="w-full border p-2 rounded">

<input type="email" name="email" placeholder="Email" class="w-full border p-2 rounded">

<input type="text" name="promotion" placeholder="Promotion" class="w-full border p-2 rounded">

<button class="bg-blue-500 text-white px-4 py-2 rounded">Save</button>

</form>

</div>

</body>
</html>