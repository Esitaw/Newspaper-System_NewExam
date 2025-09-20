<?php include "templates/header.php"; ?>
<div class="min-h-screen flex items-center justify-center bg-gradient-to-r from-red-400 via-red-300 to-red-400">
    <div class="bg-white shadow-xl rounded-2xl p-10 w-full max-w-2xl text-center">
        <div class="mb-6">
            <img src="public/images/eac.png" alt="School Newspaper" class="mx-auto w-24 h-24 mb-4">
            <h1 class="text-4xl font-bold text-blue-700">Welcome to the School Newspaper! 📰</h1>
            <p class="text-gray-600 mt-3 text-lg">
                Stay updated with the latest news, stories, and creative works from our school community.  
                Join as a <span class="font-semibold text-green-600">Writer</span> or manage the system as an <span class="font-semibold text-purple-600">Admin</span>.
            </p>
        </div>

        <div class="mt-8 flex flex-col md:flex-row gap-4 justify-center">
            <a href="register.php"
               class="bg-green-500 hover:bg-green-600 text-white font-semibold py-3 px-6 rounded-lg shadow-md transition duration-200">
                ✍️ Register
            </a>
            <a href="login.php"
               class="bg-blue-500 hover:bg-blue-600 text-white font-semibold py-3 px-6 rounded-lg shadow-md transition duration-200">
                🔑 Login
            </a>
        </div>
    </div>
</div>
<?php include "templates/footer.php"; ?>
