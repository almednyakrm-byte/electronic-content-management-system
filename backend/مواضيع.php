<?php

require_once 'db.php';

// Check if user is logged in
if (!isset($_SESSION['user_id']) || !isset($_SESSION['user_role'])) {
    http_response_code(401);
    echo json_encode(array('error' => 'Unauthorized'));
    exit;
}

// Get input data
$input = json_decode(file_get_contents('php://input'), true);

// Define routes
$routes = array(
    '/topics' => function() {
        // GET all topics
        $stmt = $pdo->prepare('SELECT * FROM مواضيع');
        $stmt->execute();
        $topics = $stmt->fetchAll(PDO::FETCH_ASSOC);
        http_response_code(200);
        header('Content-Type: application/json');
        echo json_encode($topics);
    },
    '/topics/:id' => function($id) {
        // GET single topic by ID
        $stmt = $pdo->prepare('SELECT * FROM مواضيع WHERE id = :id');
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        $topic = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($topic) {
            http_response_code(200);
            header('Content-Type: application/json');
            echo json_encode($topic);
        } else {
            http_response_code(404);
            echo json_encode(array('error' => 'Topic not found'));
        }
    },
    '/topics' => function() {
        // POST new topic
        if (!isset($input['title']) || !isset($input['content'])) {
            http_response_code(400);
            echo json_encode(array('error' => 'Invalid request data'));
            exit;
        }
        $title = filter_var($input['title'], FILTER_SANITIZE_STRING);
        $content = filter_var($input['content'], FILTER_SANITIZE_STRING);
        $stmt = $pdo->prepare('INSERT INTO مواضيع (title, content, user_id) VALUES (:title, :content, :user_id)');
        $stmt->bindParam(':title', $title);
        $stmt->bindParam(':content', $content);
        $stmt->bindParam(':user_id', $_SESSION['user_id']);
        if ($stmt->execute()) {
            http_response_code(201);
            header('Content-Type: application/json');
            echo json_encode(array('message' => 'Topic created successfully'));
        } else {
            http_response_code(500);
            echo json_encode(array('error' => 'Failed to create topic'));
        }
    },
    '/topics/:id' => function($id) {
        // PUT update topic
        if (!isset($input['title']) || !isset($input['content'])) {
            http_response_code(400);
            echo json_encode(array('error' => 'Invalid request data'));
            exit;
        }
        $title = filter_var($input['title'], FILTER_SANITIZE_STRING);
        $content = filter_var($input['content'], FILTER_SANITIZE_STRING);
        if ($_SESSION['user_role'] !== 'admin') {
            http_response_code(403);
            echo json_encode(array('error' => 'Forbidden'));
            exit;
        }
        $stmt = $pdo->prepare('UPDATE مواضيع SET title = :title, content = :content WHERE id = :id AND user_id = :user_id');
        $stmt->bindParam(':title', $title);
        $stmt->bindParam(':content', $content);
        $stmt->bindParam(':id', $id);
        $stmt->bindParam(':user_id', $_SESSION['user_id']);
        if ($stmt->execute()) {
            http_response_code(200);
            header('Content-Type: application/json');
            echo json_encode(array('message' => 'Topic updated successfully'));
        } else {
            http_response_code(500);
            echo json_encode(array('error' => 'Failed to update topic'));
        }
    },
    '/topics/:id' => function($id) {
        // DELETE topic
        if ($_SESSION['user_role'] !== 'admin') {
            http_response_code(403);
            echo json_encode(array('error' => 'Forbidden'));
            exit;
        }
        $stmt = $pdo->prepare('DELETE FROM مواضيع WHERE id = :id AND user_id = :user_id');
        $stmt->bindParam(':id', $id);
        $stmt->bindParam(':user_id', $_SESSION['user_id']);
        if ($stmt->execute()) {
            http_response_code(200);
            header('Content-Type: application/json');
            echo json_encode(array('message' => 'Topic deleted successfully'));
        } else {
            http_response_code(500);
            echo json_encode(array('error' => 'Failed to delete topic'));
        }
    }
);

// Get route
$route = explode('/', $_SERVER['REQUEST_URI']);
array_shift($route); // Remove empty string
array_shift($route); // Remove 'topics'
$route = implode('/', $route);

// Check if route is valid
if (isset($routes[$route])) {
    $routes[$route]();
} else {
    http_response_code(404);
    echo json_encode(array('error' => 'Route not found'));
}