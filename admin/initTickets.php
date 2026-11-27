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

    /*    $result = $conn->query(
        'SELECT u.id_user
         FROM users AS u       
           WHERE u.role = 1
           AND u.approved = 1 
           AND NOT EXISTS (
               SELECT 1
               FROM tickets AS t
               WHERE t.id_user = u.id_user
                 AND t.total_ticket = 0
           )
         ORDER BY u.id_user'
    );
    $userIds = $result->fetch_all(MYSQLI_ASSOC);  */


    $result = $conn->query(
        'SELECT id_user
         FROM users 
         ORDER BY id_user'
    );
    $userIds = $result->fetch_all(MYSQLI_ASSOC);

    $result = $conn->query('SELECT MAX(CAST(nr_ticket AS UNSIGNED)) AS last_number FROM tickets');
    $lastNumber = (int) ($result->fetch_assoc()['last_number'] ?? 0);

    $insert = $conn->prepare(
        'INSERT INTO tickets (id_user, id_z, set_z, printed, nr_ticket, total_ticket)
         VALUES (?, 0, 0, 0, ?, 0)'
    );

    $update = $conn->prepare(
        'UPDATE users SET firstIdTicket = ? WHERE id_user = ?;'
    );


    foreach ($userIds as $user) {
        $userId = (int) $user['id_user'];
        $lastNumber++;
        $ticketNumber = str_pad((string) $lastNumber, 8, '0', STR_PAD_LEFT);

        $insert->bind_param('is', $userId, $ticketNumber);
        $insert->execute();

        $update->bind_param('ii', $ticketNumber, $userId);
        $update->execute();
    }

    $insertedCount = count($userIds);

    $insert->close();
    $update->close();

    $conn->commit();

    $transactionStarted = false;

    respond(200, [
        'message' => $insertedCount . ' ticket(s) vide(s) créé(s).'
    ]);
} catch (mysqli_sql_exception $exception) {
    if (!empty($transactionStarted)) {
        $conn->rollback();
    }

    error_log($exception->getMessage());
    respond(500, ['error' => 'Une erreur est survenue pendant l’initialisation des tickets.']);
}

/*  WHERE u.role <> 1 */
