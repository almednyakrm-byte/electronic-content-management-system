<?php
// Start session
session_start();

// Session validation
if (!isset($_SESSION['username'])) {
    header('Location: login.php');
    exit;
}

// Include database connection
include '../backend/db.php';

// Get module slug
$mod_slug = 'مواضيع';

// Get current user
$current_user = $_SESSION['username'];

// Page title
$page_title = 'Create مواضيع';

// Include header
include 'header.php';
?>

<!-- Create مواضيع Form -->
<div class="max-w-5xl mx-auto p-4 sm:p-6 md:p-8 mb-12">
    <h1 class="text-3xl text-slate-900 font-bold mb-4">Create مواضيع</h1>
    <form id="create-moadee-form">
        <div class="mb-4">
            <label for="title" class="block text-sm font-medium text-slate-900">Title</label>
            <input type="text" id="title" name="title" class="mt-1 focus:ring-indigo-500 focus:border-indigo-500 block w-full shadow-sm sm:text-sm border-gray-300 rounded-md">
        </div>
        <div class="mb-4">
            <label for="description" class="block text-sm font-medium text-slate-900">Description</label>
            <textarea id="description" name="description" class="mt-1 focus:ring-indigo-500 focus:border-indigo-500 block w-full shadow-sm sm:text-sm border-gray-300 rounded-md"></textarea>
        </div>
        <div class="mb-4">
            <label for="category" class="block text-sm font-medium text-slate-900">Category</label>
            <select id="category" name="category" class="mt-1 block w-full py-2 px-3 border border-gray-300 bg-white rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                <option value="">Select Category</option>
                <?php
                // Get categories from database
                $categories = mysqli_query($conn, "SELECT * FROM categories");
                while ($category = mysqli_fetch_assoc($categories)) {
                    echo '<option value="' . $category['id'] . '">' . $category['name'] . '</option>';
                }
                ?>
            </select>
        </div>
        <div class="mb-4">
            <label for="status" class="block text-sm font-medium text-slate-900">Status</label>
            <select id="status" name="status" class="mt-1 block w-full py-2 px-3 border border-gray-300 bg-white rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                <option value="published">Published</option>
                <option value="draft">Draft</option>
            </select>
        </div>
        <button type="submit" class="py-2 px-4 bg-indigo-500 text-white rounded-md hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">Create مواضيع</button>
    </form>
</div>

<!-- Include footer -->
<?php include 'footer.php'; ?>

<!-- AJAX JavaScript to POST form data -->
<script>
    $(document).ready(function() {
        $('#create-moadee-form').submit(function(e) {
            e.preventDefault();
            var formData = $(this).serialize();
            $.ajax({
                type: 'POST',
                url: '../backend/مواضيع.php',
                data: formData,
                success: function(data) {
                    window.location.href = 'list_<?= $mod_slug; ?>.php';
                }
            });
        });
    });
</script>