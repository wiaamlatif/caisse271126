<?php
session_start();

/*
if (isset($_SESSION['user']['id_user'])) {

    header('Location: http://localhost:8000/index.php');
    exit;
} else {

    header('Location: http://localhost:8000/include/connexion.php');
    exit;
}
*/

require_once '../include/database.php';

//lastNrEtatZ
$sql = "SELECT id_z , nr_etatZ FROM etat_z ORDER BY id_z DESC LIMIT 1 ";

$result = mysqli_query($conn, $sql);

$etatZ  = mysqli_fetch_assoc($result);

if ($etatZ == null || $etatZ == false || empty($etatZ)) {

    $etatZ = null;
}

if ($etatZ) {
    $lastNrEtatZ = $etatZ['nr_etatZ'];
    $lastIdZ = $etatZ['id_z'];
} else {
    $lastNrEtatZ = "0";
    $lastIdZ = 0;
}

$lastNrEtatZ = (int)$lastNrEtatZ + 1;

$lastNrEtatZ = str_pad($lastNrEtatZ, 8, '0', STR_PAD_LEFT);

$lastIdZ++;

//nr_tk_debut=============================
$sql = "SELECT * FROM tickets WHERE `set_z` = 0 ORDER BY id_ticket LIMIT 1;";

$result = mysqli_query($conn, $sql);

$ticketForZ = mysqli_fetch_assoc($result);

$nr_tk_debut = (string)$ticketForZ['nr_ticket'];

$nr_tk_debut = str_pad($nr_tk_debut, 8, '0', STR_PAD_LEFT);

//nr_tk_fin=================================
$sql = "SELECT * FROM `tickets` WHERE `set_z` = 0 ORDER BY `id_ticket` DESC LIMIT 1;";

$result = mysqli_query($conn, $sql);

$ticketForZ = mysqli_fetch_assoc($result);

$nr_tk_fin = (string)$ticketForZ['nr_ticket'];

$nr_tk_fin = str_pad($nr_tk_fin, 8, '0', STR_PAD_LEFT);


//total_z ===================================
$sql = "SELECT SUM(`total_ticket`) FROM `tickets` WHERE `set_z` = 0;";

$result = mysqli_query($conn, $sql);

$ticketForZ = mysqli_fetch_assoc($result);

$total_z = $ticketForZ['SUM(`total_ticket`)'];

//Add a new line to 'etat_z'

$sql = "INSERT INTO etat_z 
                  ( nr_etatZ,
                    nr_tk_debut,
                    nr_tk_fin, 
                    total_z )        
           VALUES ( '$lastNrEtatZ',
                    '$nr_tk_debut',
                    '$nr_tk_fin', 
                    '$total_z' );";

$result = mysqli_query($conn, $sql);

$lastId = mysqli_insert_id($conn);

//Update table tickets (id_z and set_z) ===================================

$set_z = 1;

$sql = "UPDATE tickets
         SET    id_z  = $lastId,
                set_z = $set_z                                          
          WHERE set_z=0
        ";

$result = mysqli_query($conn, $sql);


//Update table tickets (id_z and validate) ===================================


$sql = "UPDATE lignes_ticket
         SET    id_z = $lastId               
          WHERE id_z=0
        ";

$result = mysqli_query($conn, $sql);

echo "<script>localStorage.setItem('setZ','1');</script>";
echo "<script>localStorage.setItem('lastZ','$lastIdZ');</script>";

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>

    <h1>Bjr</h1>;

    <script>
        document.addEventListener("DOMContentLoaded", (event) => {

            window.location = "http://localhost:8000/index.php";

        });
    </script>


</body>

</html>