<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Register</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 flex items-center justify-center h-screen">

<div class="bg-white p-8 rounded-2xl shadow-lg w-96">
    <h2 class="text-2xl font-bold text-center mb-6">Register</h2>

    <form action="../controller/register.php" method="POST" class="space-y-4">

        <input type="text" name="username" placeholder="Username"
            class="w-full p-3 border rounded-lg" required>

        <input type="password" name="password" placeholder="Password"
            class="w-full p-3 border rounded-lg" required>

        <button type="submit" name="submit"
            class="w-full bg-green-500 text-white p-3 rounded-lg hover:bg-green-600">
            Register
        </button>

        <p class="text-center text-sm">
            Already have an account?
            <a href="login.php" class="text-blue-500">Login</a>
        </p>

    </form>
</div>

</body>
</html>