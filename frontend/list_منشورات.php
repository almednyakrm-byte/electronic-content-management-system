**list_منشورات.php**

<?php
// Session validation
if (!isset($_SESSION['username'])) {
    header('Location: login.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>منشورات</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f7f7f7;
        }
        .header {
            background-color: #1a1d23;
            color: #fff;
        }
        .header .logo {
            font-size: 24px;
            font-weight: bold;
            color: #fff;
        }
        .header .nav-links {
            list-style: none;
            margin: 0;
            padding: 0;
            display: flex;
            align-items: center;
        }
        .header .nav-links li {
            margin-right: 20px;
        }
        .header .nav-links a {
            color: #fff;
            text-decoration: none;
        }
        .table {
            border-collapse: collapse;
            width: 100%;
        }
        .table th, .table td {
            border: 1px solid #ddd;
            padding: 10px;
            text-align: left;
        }
        .table th {
            background-color: #1a1d23;
            color: #fff;
        }
        .search-bar {
            width: 50%;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 5px;
        }
        .search-bar input[type="search"] {
            width: 100%;
            padding: 10px;
            border: none;
            border-radius: 5px;
        }
        .search-bar button {
            background-color: #1a1d23;
            color: #fff;
            border: none;
            padding: 10px 20px;
            border-radius: 5px;
            cursor: pointer;
        }
        .search-bar button:hover {
            background-color: #1a1d23;
        }
    </style>
</head>
<body>
    <header class="header">
        <div class="container mx-auto p-4">
            <div class="flex justify-between items-center">
                <div class="logo">منشورات</div>
                <ul class="nav-links">
                    <li><a href="index.php">الرئيسية</a></li>
                    <li><a href="#">حسناً <?= $_SESSION['username'] ?></a></li>
                    <li><a href="logout.php">تسجيل الخروج</a></li>
                </ul>
            </div>
        </div>
    </header>
    <main class="container mx-auto p-4">
        <h1 class="text-3xl font-bold mb-4">قائمة المنشورات</h1>
        <div class="flex justify-between items-center mb-4">
            <button class="bg-indigo-500 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded" onclick="location.href='create_منشورات.php'">إضافة جديد</button>
            <div class="search-bar">
                <input type="search" id="search" placeholder="بحث...">
                <button onclick="searchRecords()">بحث</button>
            </div>
        </div>
        <table class="table">
            <thead>
                <tr>
                    <th>عنوان المنشور</th>
                    <th>تاريخ النشر</th>
                    <th>إجراءات</th>
                </tr>
            </thead>
            <tbody id="records">
                <?php
                // Fetch records from backend
                $records = json_decode(file_get_contents('../backend/منشورات.php'), true);
                foreach ($records as $record) {
                    echo '<tr>';
                    echo '<td>' . $record['title'] . '</td>';
                    echo '<td>' . $record['date'] . '</td>';
                    echo '<td>';
                    echo '<a href="edit_منشورات.php?id=' . $record['id'] . '">تعديل</a> | ';
                    echo '<button class="bg-red-500 hover:bg-red-700 text-white font-bold py-2 px-4 rounded" onclick="deleteRecord(' . $record['id'] . ')">حذف</button>';
                    echo '</td>';
                    echo '</tr>';
                }
                ?>
            </tbody>
        </table>
    </main>
    <script>
        function searchRecords() {
            const searchValue = document.getElementById('search').value;
            fetch('../backend/منشورات.php?search=' + searchValue)
                .then(response => response.json())
                .then(data => {
                    const records = document.getElementById('records');
                    records.innerHTML = '';
                    data.forEach(record => {
                        const row = document.createElement('tr');
                        row.innerHTML = `
                            <td>${record.title}</td>
                            <td>${record.date}</td>
                            <td>
                                <a href="edit_منشورات.php?id=${record.id}">تعديل</a> | 
                                <button class="bg-red-500 hover:bg-red-700 text-white font-bold py-2 px-4 rounded" onclick="deleteRecord(${record.id})">حذف</button>
                            </td>
                        `;
                        records.appendChild(row);
                    });
                });
        }

        function deleteRecord(id) {
            if (confirm('هل تريد حذف هذا المنشور؟')) {
                fetch('../backend/منشورات.php', {
                    method: 'DELETE',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({ id: id })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        alert('تم حذف المنشور بنجاح');
                        location.reload();
                    } else {
                        alert('حدث خطأ أثناء حذف المنشور');
                    }
                });
            }
        }
    </script>
</body>
</html>

**backend/منشورات.php**

<?php
// Fetch records from database
$records = array();
// Replace with your database connection and query
$records = array(
    array('id' => 1, 'title' => 'عنوان المنشور 1', 'date' => '2022-01-01'),
    array('id' => 2, 'title' => 'عنوان المنشور 2', 'date' => '2022-01-15'),
    array('id' => 3, 'title' => 'عنوان المنشور 3', 'date' => '2022-02-01')
);
// Return records as JSON
header('Content-Type: application/json');
echo json_encode($records);
?>

Note: This code assumes you have a database connection and query to fetch records. You should replace the `backend/منشورات.php` file with your actual database connection and query.