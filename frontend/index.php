<?php
// Session check
session_start();
if (!isset($_SESSION['authenticated'])) {
    header('Location: login.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>نظام إدارة المحتوى الإلكتروني</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body class="bg-slate-900 text-white">
    <div class="container mx-auto p-4 pt-6 md:p-6 lg:p-12 xl:p-24">
        <div class="flex justify-between items-center mb-4">
            <h1 class="text-3xl font-bold">مرحباً <?php echo $_SESSION['username']; ?></h1>
            <button class="bg-indigo-500 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded" onclick="logout()">تسجيل الخروج</button>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
            <div class="bg-white bg-opacity-10 rounded shadow-md p-4">
                <h2 class="text-lg font-bold mb-2">منشورات</h2>
                <p id="posts-count" class="text-3xl font-bold">0</p>
            </div>
            <div class="bg-white bg-opacity-10 rounded shadow-md p-4">
                <h2 class="text-lg font-bold mb-2">تعليقات</h2>
                <p id="comments-count" class="text-3xl font-bold">0</p>
            </div>
            <div class="bg-white bg-opacity-10 rounded shadow-md p-4">
                <h2 class="text-lg font-bold mb-2">شروحات</h2>
                <p id="explanations-count" class="text-3xl font-bold">0</p>
            </div>
            <div class="bg-white bg-opacity-10 rounded shadow-md p-4">
                <h2 class="text-lg font-bold mb-2">مواضيع</h2>
                <p id="topics-count" class="text-3xl font-bold">0</p>
            </div>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 mt-4">
            <a href="posts.php" class="bg-indigo-500 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded">إدارة المنشورات</a>
            <a href="comments.php" class="bg-indigo-500 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded">إدارة التعليقات</a>
            <a href="explanations.php" class="bg-indigo-500 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded">إدارة الشروحات</a>
            <a href="topics.php" class="bg-indigo-500 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded">إدارة المواضيع</a>
        </div>
    </div>

    <script>
        function logout() {
            window.location.href = 'logout.php';
        }

        // Fetch stats dynamically via Javascript API calls from the backend files
        fetch('api/posts.php')
            .then(response => response.json())
            .then(data => {
                document.getElementById('posts-count').innerHTML = data.count;
            });

        fetch('api/comments.php')
            .then(response => response.json())
            .then(data => {
                document.getElementById('comments-count').innerHTML = data.count;
            });

        fetch('api/explanations.php')
            .then(response => response.json())
            .then(data => {
                document.getElementById('explanations-count').innerHTML = data.count;
            });

        fetch('api/topics.php')
            .then(response => response.json())
            .then(data => {
                document.getElementById('topics-count').innerHTML = data.count;
            });
    </script>
</body>
</html>