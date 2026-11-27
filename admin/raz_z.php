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

    $sql = 'UPDATE `tickets` SET `id_z` = 0,`set_z`=0;';
    $result = mysqli_query($conn, $sql);
    $conn->commit();

    $sql = 'UPDATE `lignes_ticket` SET `id_z` = 0;';
    $result = mysqli_query($conn, $sql);
    $conn->commit();

    $sql = 'TRUNCATE etat_z;';
    $result = mysqli_query($conn, $sql);
    $conn->commit();


    $transactionStarted = false;
    respond(200, [
        'message' => ' Z sont remis a zero.'
    ]);
} catch (mysqli_sql_exception $exception) {
    if (!empty($transactionStarted)) {
        $conn->rollback();
    }

    error_log($exception->getMessage());
    respond(500, ['error' => 'Une erreur est survenue pendant la remize à zero.']);
}
