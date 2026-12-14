<?php
/**
 * delete.php - DELETE: remove one record, POST only, prepared statement.
 */
session_start();
require __DIR__ . '/db.php';

// Only POST may delete. A plain link or typing the URL does nothing.
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    $_SESSION['flash'] = ['type' => 'danger', 'message' => 'Invalid request. Records can only be deleted from the records page.'];
    header('Location: index.php');
    exit;
}

$id = filter_var($_POST['id'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);

if ($id === false || $id === null) {
    $_SESSION['flash'] = ['type' => 'danger', 'message' => 'Invalid student ID. Nothing was deleted.'];
    header('Location: index.php');
    exit;
}

try {
    // Make sure the record exists (also gives us the name for the message)
    $stmt = $pdo->prepare('SELECT first_name, last_name FROM students WHERE id = :id');
    $stmt->execute([':id' => $id]);
    $student = $stmt->fetch();

    if (!$student) {
        $_SESSION['flash'] = ['type' => 'warning', 'message' => 'Student record not found. It may have already been deleted.'];
        header('Location: index.php');
        exit;
    }

    // Prepared DELETE, primary key in WHERE
    $stmt = $pdo->prepare('DELETE FROM students WHERE id = :id');
    $stmt->execute([':id' => $id]);

    $_SESSION['flash'] = ['type' => 'success', 'message' => $student['first_name'] . ' ' . $student['last_name'] . ' was deleted from the student records.'];
} catch (PDOException $ex) {
    error_log('Delete failed: ' . $ex->getMessage());
    $_SESSION['flash'] = ['type' => 'danger', 'message' => 'The record could not be deleted because of a database error. Please try again.'];
}

header('Location: index.php');
exit;