<?php
// edit_تعليقات.php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

if (!isset($_GET['id'])) {
    header('Location: list_تعليقات.php');
    exit;
}

$id = $_GET['id'];

?>

<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تعديل تعليقات</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body>
    <div class="max-w-md mx-auto mt-10 p-4 bg-slate-100 rounded-lg shadow-md">
        <h2 class="text-2xl text-indigo-500 font-bold mb-4">تعديل تعليقات</h2>
        <form id="edit-form">
            <div class="mb-4">
                <label for="name" class="block text-slate-900 font-bold mb-2">الاسم</label>
                <input type="text" id="name" name="name" class="block w-full p-2 bg-slate-100 border border-slate-300 rounded-lg">
            </div>
            <div class="mb-4">
                <label for="comment" class="block text-slate-900 font-bold mb-2">التعليق</label>
                <textarea id="comment" name="comment" class="block w-full p-2 bg-slate-100 border border-slate-300 rounded-lg"></textarea>
            </div>
            <button type="submit" class="bg-indigo-500 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded-lg">حفظ</button>
        </form>
    </div>

    <script>
        const id = <?php echo $id; ?>;
        const form = document.getElementById('edit-form');

        // Fetch existing record details
        fetch(`../backend/تعليقات.php?id=${id}`)
            .then(response => response.json())
            .then(data => {
                document.getElementById('name').value = data.name;
                document.getElementById('comment').value = data.comment;
            });

        // Submit form using AJAX
        form.addEventListener('submit', (e) => {
            e.preventDefault();
            const formData = new FormData(form);
            fetch('../backend/تعليقات.php', {
                method: 'PUT',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    window.location.href = 'list_تعليقات.php';
                } else {
                    console.error(data.error);
                }
            })
            .catch(error => console.error(error));
        });
    </script>
</body>
</html>