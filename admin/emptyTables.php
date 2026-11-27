<?php
session_start();
header('Content-Type: application/json; charset=utf-8');

function respond(int $status, array $data): void
{
    http_response_code($status);
    echo json_encode($data);
    exit;
}

if ((int) ($_SESSION['user']['role'] ?? 0) !== 1) {
    respond(403, ['error' => 'Accès interdit.']);
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Allow: POST');
    respond(405, ['error' => 'Méthode non autorisée.']);
}

$sessionToken = $_SESSION['csrf_token'] ?? '';
$requestToken = $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '';
if ($sessionToken === '' || !hash_equals($sessionToken, $requestToken)) {
    respond(403, ['error' => 'Jeton de sécurité invalide. Rechargez la page puis réessayez.']);
}

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

try {
    require_once '../include/database.php';

    $conn->begin_transaction();
    $transactionStarted = true;

    $conn->query('DELETE FROM `lignes_ticket`');
    $conn->query('DELETE FROM `tickets`');
    $conn->query('DELETE FROM `etat_z`');
    $conn->commit();
    $transactionStarted = false;

    $conn->query('ALTER TABLE `tickets`       AUTO_INCREMENT = 1');
    $conn->query('ALTER TABLE `lignes_ticket` AUTO_INCREMENT = 1');
    $conn->query('ALTER TABLE `etat_z`        AUTO_INCREMENT = 1');

    respond(200, ['message' => 'Les trois tables : tickets, lignes_ticket et etat_z sont maintenant vides .']);
} catch (mysqli_sql_exception $exception) {
    if (!empty($transactionStarted)) {
        $conn->rollback();
    }

    error_log($exception->getMessage());
    respond(500, ['error' => 'Une erreur est survenue pendant le vidage des tables.']);
}
