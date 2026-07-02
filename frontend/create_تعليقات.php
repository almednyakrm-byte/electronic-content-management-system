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

// Define module slug
$mod_slug = 'تعليقات';

// Define form fields
$form_fields = array(
    'name' => '',
    'email' => '',
    'comment' => '',
);

// Define form errors
$form_errors = array();

// Check if form is submitted
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Validate form fields
    foreach ($form_fields as $field => $value) {
        if (empty($_POST[$field])) {
            $form_errors[$field] = 'This field is required';
        }
    }

    // Check if form has errors
    if (empty($form_errors)) {
        // Create new record
        $query = "INSERT INTO تعليقات (name, email, comment) VALUES (:name, :email, :comment)";
        $stmt = $pdo->prepare($query);
        $stmt->bindParam(':name', $_POST['name']);
        $stmt->bindParam(':email', $_POST['email']);
        $stmt->bindParam(':comment', $_POST['comment']);
        $stmt->execute();

        // Redirect to list page
        echo '<script>location.href = "list_' . $mod_slug . '.php";</script>';
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create تعليقات</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body>
    <div class="max-w-md mx-auto mt-10 bg-slate-900 p-8 rounded-xl shadow-md">
        <h2 class="text-3xl text-indigo-500 font-bold mb-4">Create تعليقات</h2>
        <form id="create-form">
            <div class="mb-4">
                <label for="name" class="block text-sm font-medium text-indigo-500">Name</label>
                <input type="text" id="name" name="name" class="mt-1 focus:ring-indigo-500 focus:border-indigo-500 block w-full shadow-sm sm:text-sm border-gray-300 rounded-md" value="<?php echo $form_fields['name']; ?>">
                <?php if (isset($form_errors['name'])) : ?>
                    <p class="mt-2 text-sm text-red-600"><?php echo $form_errors['name']; ?></p>
                <?php endif; ?>
            </div>
            <div class="mb-4">
                <label for="email" class="block text-sm font-medium text-indigo-500">Email</label>
                <input type="email" id="email" name="email" class="mt-1 focus:ring-indigo-500 focus:border-indigo-500 block w-full shadow-sm sm:text-sm border-gray-300 rounded-md" value="<?php echo $form_fields['email']; ?>">
                <?php if (isset($form_errors['email'])) : ?>
                    <p class="mt-2 text-sm text-red-600"><?php echo $form_errors['email']; ?></p>
                <?php endif; ?>
            </div>
            <div class="mb-4">
                <label for="comment" class="block text-sm font-medium text-indigo-500">Comment</label>
                <textarea id="comment" name="comment" class="mt-1 focus:ring-indigo-500 focus:border-indigo-500 block w-full shadow-sm sm:text-sm border-gray-300 rounded-md" rows="5"><?php echo $form_fields['comment']; ?></textarea>
                <?php if (isset($form_errors['comment'])) : ?>
                    <p class="mt-2 text-sm text-red-600"><?php echo $form_errors['comment']; ?></p>
                <?php endif; ?>
            </div>
            <button type="submit" class="py-2 px-4 bg-indigo-500 text-white rounded-md hover:bg-indigo-700">Create</button>
        </form>
    </div>

    <script>
        const form = document.getElementById('create-form');

        form.addEventListener('submit', (e) => {
            e.preventDefault();

            const formData = new FormData(form);

            fetch('../backend/تعليقات.php', {
                method: 'POST',
                body: formData,
            })
            .then((response) => response.json())
            .then((data) => {
                if (data.success) {
                    location.href = 'list_<?php echo $mod_slug; ?>.php';
                } else {
                    console.error(data.error);
                }
            })
            .catch((error) => console.error(error));
        });
    </script>
</body>
</html>