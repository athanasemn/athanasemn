<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login</title>

    <!-- Tailwind CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 flex items-center justify-center h-screen">

<div class="bg-white p-8 rounded-2xl shadow-lg w-96">
    <h2 class="text-2xl font-bold text-center mb-6">Login</h2>

    <?php if(isset($_SESSION['error'])): ?>
        <p class="bg-red-100 text-red-600 p-2 rounded mb-4">
            <?= $_SESSION['error']; unset($_SESSION['error']); ?>
        </p>
    <?php endif; ?>

    <form action="../controller/login.php" method="POST" class="space-y-4">

        <input type="text" name="username" placeholder="Username"
            class="w-full p-3 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-400" required>

        <input type="password" name="password" placeholder="Password"
            class="w-full p-3 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-400" required>

        <button type="submit" name="login"
            class="w-full bg-blue-500 text-white p-3 rounded-lg hover:bg-blue-600 transition">
            Login
        </button>

        <p class="text-center text-sm">
            Don't have an account?
            <a href="register.php" class="text-blue-500">Register</a>
        </p>

    </form>
</div>

</body>
</html>