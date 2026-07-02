<?php
require_once 'db.php';

// Get user role and ID from session
$userRole = $_SESSION['userRole'];
$userID = $_SESSION['userID'];

// Read input data from JSON or POST request
$inputData = json_decode(file_get_contents('php://input'), true) ?: $_POST;

// Handle GET request
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    // Validate and sanitize input parameters
    $limit = filter_var($inputData['limit'] ?? 10, FILTER_VALIDATE_INT);
    $offset = filter_var($inputData['offset'] ?? 0, FILTER_VALIDATE_INT);

    // Prepare SQL query to retrieve comments
    $sql = "SELECT * FROM تعليقات ORDER BY id DESC LIMIT :limit OFFSET :offset";
    $stmt = $pdo->prepare($sql);
    $stmt->bindParam(':limit', $limit, PDO::PARAM_INT);
    $stmt->bindParam(':offset', $offset, PDO::PARAM_INT);
    $stmt->execute();

    // Fetch and return comments
    $comments = $stmt->fetchAll(PDO::FETCH_ASSOC);
    http_response_code(200);
    header('Content-Type: application/json');
    echo json_encode($comments);
}

// Handle POST request
elseif ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Validate and sanitize input data
    $title = filter_var($inputData['title'] ?? '', FILTER_SANITIZE_STRING);
    $content = filter_var($inputData['content'] ?? '', FILTER_SANITIZE_STRING);

    // Check if user is logged in
    if (!$userRole) {
        http_response_code(401);
        header('Content-Type: application/json');
        echo json_encode(['error' => 'Unauthorized']);
        exit;
    }

    // Prepare SQL query to insert comment
    $sql = "INSERT INTO تعليقات (title, content, user_id, created_at) VALUES (:title, :content, :user_id, NOW())";
    $stmt = $pdo->prepare($sql);
    $stmt->bindParam(':title', $title);
    $stmt->bindParam(':content', $content);
    $stmt->bindParam(':user_id', $userID, PDO::PARAM_INT);
    $stmt->execute();

    // Return inserted comment ID
    http_response_code(201);
    header('Content-Type: application/json');
    echo json_encode(['id' => $pdo->lastInsertId()]);
}

// Handle PUT request
elseif ($_SERVER['REQUEST_METHOD'] === 'PUT') {
    // Validate and sanitize input data
    $id = filter_var($inputData['id'] ?? 0, FILTER_VALIDATE_INT);
    $title = filter_var($inputData['title'] ?? '', FILTER_SANITIZE_STRING);
    $content = filter_var($inputData['content'] ?? '', FILTER_SANITIZE_STRING);

    // Check if user is logged in and has admin role
    if (!$userRole || $userRole !== 'admin') {
        http_response_code(401);
        header('Content-Type: application/json');
        echo json_encode(['error' => 'Unauthorized']);
        exit;
    }

    // Prepare SQL query to update comment
    $sql = "UPDATE تعليقات SET title = :title, content = :content WHERE id = :id";
    $stmt = $pdo->prepare($sql);
    $stmt->bindParam(':title', $title);
    $stmt->bindParam(':content', $content);
    $stmt->bindParam(':id', $id, PDO::PARAM_INT);
    $stmt->execute();

    // Return updated comment ID
    http_response_code(200);
    header('Content-Type: application/json');
    echo json_encode(['id' => $id]);
}

// Handle DELETE request
elseif ($_SERVER['REQUEST_METHOD'] === 'DELETE') {
    // Validate and sanitize input data
    $id = filter_var($inputData['id'] ?? 0, FILTER_VALIDATE_INT);

    // Check if user is logged in and has admin role
    if (!$userRole || $userRole !== 'admin') {
        http_response_code(401);
        header('Content-Type: application/json');
        echo json_encode(['error' => 'Unauthorized']);
        exit;
    }

    // Prepare SQL query to delete comment
    $sql = "DELETE FROM تعليقات WHERE id = :id";
    $stmt = $pdo->prepare($sql);
    $stmt->bindParam(':id', $id, PDO::PARAM_INT);
    $stmt->execute();

    // Return deleted comment ID
    http_response_code(200);
    header('Content-Type: application/json');
    echo json_encode(['id' => $id]);
}

// Return error response for invalid request method
else {
    http_response_code(405);
    header('Content-Type: application/json');
    echo json_encode(['error' => 'Method Not Allowed']);
}