<?php
session_start();
require_once "config/dbConfig.php";
require_once "core/User.php";

$user = new User($dbConfig['host'], $dbConfig['dbname'], $dbConfig['user'], $dbConfig['pass']);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user->register($_POST['username'], $_POST['password'], $_POST['role']);
    header("Location: login.php");
    exit;
}
?>
<?php include "templates/header.php"; ?>
<div class="min-h-screen flex items-center justify-center bg-gradient-to-r from-red-400 via-red-300 to-red-400">
    <div class="bg-white shadow-lg rounded-2xl p-8 w-full max-w-md">
        <div class="text-center mb-6">
            <h2 class="text-2xl font-bold text-blue-700">Register Account</h2>
            <p class="text-gray-600">Join the School Newspaper System</p>
        </div>
        <form method="POST" class="space-y-4">
            <div>
                <label class="block text-sm font-medium text-gray-700">Username</label>
                <input type="text" name="username" required placeholder="Enter username"
                       class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-400">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700">Password</label>
                <input type="password" name="password" required placeholder="Enter password"
                       class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-400">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700">Role</label>
                <select name="role"
                        class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-green-400">
                    <option value="writer">✍️ Writer</option>
                    <option value="admin">🛡️ Admin</option>
                </select>
            </div>
            <button type="submit"
                    class="w-full bg-blue-500 hover:bg-blue-600 text-white font-bold py-2 px-4 rounded-lg shadow-md transition duration-200">
                Register
            </button>
        </form>
        <p class="text-center text-sm text-gray-600 mt-4">
            Already have an account?
            <a href="login.php" class="text-blue-500 hover:underline">Login here</a>
        </p>
    </div>
</div>
<?php include "templates/footer.php"; ?>
