**create_شروحات.php**

<?php
// Start session
session_start();

// Check if user is logged in
if (!isset($_SESSION['logged_in'])) {
    header('Location: login.php');
    exit;
}

// Include header and navigation
require_once 'header.php';
?>

<div class="container mx-auto p-4 pt-6 md:p-6 lg:p-12 xl:p-12 2xl:p-12">
    <div class="bg-white rounded-lg shadow-md p-4 md:p-6 lg:p-8 xl:p-8 2xl:p-8">
        <h2 class="text-slate-900 font-bold text-lg mb-4">إضافة شروحات جديدة</h2>

        <form id="create-shuroohat-form" class="space-y-4">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label for="title" class="text-slate-900 font-bold">العنوان</label>
                    <input type="text" id="title" name="title" class="w-full p-2 text-slate-900 border border-slate-300 rounded-md focus:outline-none focus:border-indigo-500" required>
                </div>
                <div>
                    <label for="description" class="text-slate-900 font-bold">الوصف</label>
                    <textarea id="description" name="description" class="w-full p-2 text-slate-900 border border-slate-300 rounded-md focus:outline-none focus:border-indigo-500" required></textarea>
                </div>
            </div>

            <div class="flex justify-end">
                <button type="submit" class="bg-indigo-500 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded-md">حفظ</button>
            </div>
        </form>
    </div>
</div>

<script>
    $(document).ready(function() {
        $('#create-shuroohat-form').submit(function(e) {
            e.preventDefault();

            $.ajax({
                type: 'POST',
                url: '../backend/شروحات.php',
                data: $(this).serialize(),
                success: function(response) {
                    if (response === 'success') {
                        window.location.href = 'list_شروحات.php';
                    } else {
                        alert('Error: ' + response);
                    }
                }
            });
        });
    });
</script>

<?php
// Include footer
require_once 'footer.php';
?>


**backend/شروحات.php**

<?php
// Check if form data is submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Validate form data
    $title = trim($_POST['title']);
    $description = trim($_POST['description']);

    // Insert data into database
    $db = new PDO('dsn', 'username', 'password');
    $stmt = $db->prepare('INSERT INTO شروحات (title, description) VALUES (:title, :description)');
    $stmt->bindParam(':title', $title);
    $stmt->bindParam(':description', $description);
    $stmt->execute();

    // Redirect to list page
    echo 'success';
} else {
    // Handle invalid request
    echo 'Invalid request';
}
?>


Note: This code assumes you have a `header.php` and `footer.php` file that includes the necessary HTML for the header and footer of the page. You'll need to replace the `dsn`, `username`, and `password` placeholders in the `backend/شروحات.php` file with your actual database connection details. Additionally, this code uses the `PDO` extension to interact with the database, so make sure you have it enabled in your PHP configuration.