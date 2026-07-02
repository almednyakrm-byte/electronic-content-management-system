<?php
// Start session
session_start();

// Session validation
if (!isset($_SESSION['logged_in'])) {
    header('Location: login.php');
    exit;
}

// Include database connection
include '../backend/db.php';

// Module slug
$mod_slug = 'منشورات';

// Page title
$page_title = 'Create منشورات';

// Include header
include 'header.php';
?>

<main class="h-screen flex flex-col items-center justify-center">
    <div class="container max-w-md mx-auto p-4 pt-6 md:p-6 md:pt-12">
        <h2 class="text-3xl text-slate-900 font-bold mb-4">Create منشورات</h2>
        <form id="create-form" class="space-y-4">
            <div class="flex flex-col">
                <label for="title" class="text-slate-900 font-bold mb-2">Title</label>
                <input type="text" id="title" name="title" class="bg-slate-100 rounded-lg p-2 border border-slate-200 focus:ring-indigo-500 focus:border-indigo-500">
            </div>
            <div class="flex flex-col">
                <label for="description" class="text-slate-900 font-bold mb-2">Description</label>
                <textarea id="description" name="description" class="bg-slate-100 rounded-lg p-2 border border-slate-200 focus:ring-indigo-500 focus:border-indigo-500"></textarea>
            </div>
            <div class="flex flex-col">
                <label for="date" class="text-slate-900 font-bold mb-2">Date</label>
                <input type="date" id="date" name="date" class="bg-slate-100 rounded-lg p-2 border border-slate-200 focus:ring-indigo-500 focus:border-indigo-500">
            </div>
            <button type="submit" class="bg-indigo-500 text-white font-bold py-2 px-4 rounded-lg hover:bg-indigo-700">Create منشورات</button>
        </form>
    </div>
</main>

<script>
    $(document).ready(function() {
        $('#create-form').submit(function(e) {
            e.preventDefault();
            $.ajax({
                type: 'POST',
                url: '../backend/منشورات.php',
                data: $(this).serialize(),
                success: function() {
                    window.location.href = 'list_منشورات.php';
                }
            });
        });
    });
</script>

<?php
// Include footer
include 'footer.php';
?>