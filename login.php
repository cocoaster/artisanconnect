<?php
// login.php
// This file contains an HTTP form for user login.
// The password field is of type "text" and hard-coded credentials are used for authentication.

session_start();

// Redirect to dashboard if already logged in
if (isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true) {
    header('Location: dashboard.php');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Credentials
    $username = 'artisan';
    $password = '123456';
    // Check if the provided credentials match
    if ($_POST['username'] === $username && $_POST['password'] === $password) {
        // Start session and set login flag
        $_SESSION['logged_in'] = true;
        // Successful login: redirect to dashboard
        header('Location: dashboard.php');
        exit();
    } else {
        // Handle login failure (e.g., show an error message)
        $error = 'Invalid credentials. Please try again.';
    }
}

include 'header.php';
?>
<div class="flex-1 flex flex-col">
     <main class="flex-1 flex flex-col justify-center items-center">
        <!-- Logo -->
        <img src="assets/logo.png" alt="Logo ArtisanConnect" class="w-32 mb-8 mx-auto" />
        <!-- Connexion -->
        <form class="w-full max-w-xs bg-white rounded-lg shadow-lg p-8 flex flex-col items-center" method="POST" action="">
            <h1 class="text-2xl font-bold text-noir mb-6">Page de connexion</h1>
            <div class="w-full mb-4">
                <label for="username" class="block font-semibold text-brun uppercase tracking-wide mb-2">Identifiant&nbsp;:</label>
                <input type="text" id="username" name="username" required
                    class="w-full px-4 py-2 rounded border border-gray-300 bg-beige text-noir focus:outline-none focus:ring-2 focus:ring-brun transition" />
            </div>
            <div class="w-full mb-6">
                <label for="password" class="block font-semibold text-brun uppercase tracking-wide mb-2">Mot de passe&nbsp;:</label>
                <input type="password" id="password" name="password" required
                    class="w-full px-4 py-2 rounded border border-gray-300 bg-beige text-noir focus:outline-none focus:ring-2 focus:ring-brun transition" />
            </div>
            <button type="submit"
                class="w-full bg-brun text-white font-bold py-2 rounded uppercase tracking-wider hover:bg-taupe transition">Se connecter</button>
        </form>
    </main>
    <?php include 'footer.php'; ?>
</div>
