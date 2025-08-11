<?php
require_once 'db.php';

function updatePost($id, $title, $content) {
    global $pdo;
    $stmt = $pdo->prepare("UPDATE posts SET title = ?, content = ? WHERE id = ?");
    return $stmt->execute([$title, $content, $id]);
}

function addPost($title, $content) {
    global $pdo;
    $stmt = $pdo->prepare("INSERT INTO posts (title, content) VALUES (?, ?)");
    return $stmt->execute([$title, $content]);
}

function getPosts() {
    global $pdo;
    // Ensure pinned column exists, otherwise remove it
    $stmt = $pdo->query("SELECT * FROM posts ORDER BY pinned DESC, created_at DESC");
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function setPinStatus($id, $pinned) {
    global $pdo;
    $stmt = $pdo->prepare("UPDATE posts SET pinned = ? WHERE id = ?");
    return $stmt->execute([$pinned, $id]);
}

function deletePost($id) {
    global $pdo;
    $stmt = $pdo->prepare("DELETE FROM posts WHERE id = ?");
    return $stmt->execute([$id]);
}
