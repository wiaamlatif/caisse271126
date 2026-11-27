<?php
session_start();

if (!isset($_SESSION['user']['id_user'])) {
        header('Location:http://localhost:8000/include/connexion.php');
        exit;
}


$idUser = isset($_GET['idUser']) ? (int)$_GET['idUser'] : 0;

if ($idUser == 0) {
        return;
}

$idTicket = null;


//**************************/
//* find the $lastNrTicket,$totalTicket */
//**************************/
require_once '../include/database.php';


//***Find the last nr of tickets ***********************/

$sql = "SELECT nr_ticket FROM `tickets`        
      ORDER BY  `id_ticket` DESC LIMIT 1;";

$result = mysqli_query($conn, $sql);

$ticket = mysqli_fetch_assoc($result);

if ($ticket == null || $ticket == false || empty($ticket)) {

        $ticket = null;
}

if ($ticket) {
        $lastNrTicket = $ticket['nr_ticket'];
} else {
        $lastNrTicket = "0";
}

//***Interdit d'ajouter a new ticket if total ticket = 0 ***********************/

$sql = "SELECT total_ticket FROM `tickets` 
        WHERE `id_user` = '$idUser' AND total_ticket = 0";


$result = mysqli_query($conn, $sql);

$ticket = mysqli_fetch_all($result);

$ajoutTicket = false;

if ($ticket == null || $ticket == false || empty($ticket)) {

        $ajoutTicket = true;
}


//***************************************************/
//* Insert a new empty records in the table tickets */
//***************************************************/

if ($ajoutTicket) {

        $lastNrTicket = (int) $lastNrTicket + 1;

        //Put eight 0 at left of the numbre of tickets
        $lastNrTicket = str_pad($lastNrTicket, 8, '0', STR_PAD_LEFT);

        $idZ = 0; //'etat_z'
        $setZ = 0;
        $printed = 0;
        $nrTicket = $lastNrTicket;
        $totalTicket = 0;

        $sql = "INSERT INTO `tickets`
                 (`id_user`,
                  `id_z`,
                  `set_z`,                  
                  `printed`,
                  `nr_ticket`,
                  `total_ticket`                  
                  )                                   
          VALUES ('$idUser',
                  '$idZ',
                  '$setZ',                 
                  '$printed',
                  '$nrTicket',
                  '$totalTicket');";

        $result = mysqli_query($conn, $sql);

        $idTicket = mysqli_insert_id($conn);
}


$dataToSend = [
        'ajoutTicket' => $ajoutTicket,
        'idUser'      => $idUser,
        'idTicket'    => $idTicket
];
//tickets
//`id_ticket`, `id_user`, `id_z`, `set_z`, `printed`, `nr_ticket`, `total_ticket`, `ticket_created_at`
/*
// init Ticket and Lines Ticket 
$sql = "DELETE FROM `tickets`;
        ALTER TABLE `tickets`  AUTO_INCREMENT = 1;
        DELETE FROM `lignes_ticket`;
        ALTER TABLE `lignes_ticket`  AUTO_INCREMENT = 1;";
*/

print_r(json_encode($dataToSend));
