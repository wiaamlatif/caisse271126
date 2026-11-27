<?php

$idZ = 1;

require_once '..\include\database.php';

$sql = " SELECT tickets.id_user,                                       
                tickets.id_z,
                tickets.total_ticket,
                users.id_user,
                users.first_name,            
                etat_z.nr_etatZ,
                etat_z.nr_tk_debut,
                etat_z.nr_tk_fin,  
                etat_z.total_z                   
            FROM
                `tickets`
            INNER JOIN etat_z         ON etat_z.id_z  = tickets.id_z
            INNER JOIN users          ON users.id_user = tickets.id_user
            WHERE tickets.id_z = $idZ  
            ORDER BY
                tickets.id_z,
                tickets.id_user;";

$result = mysqli_query($conn, $sql);

$items = mysqli_fetch_all($result, MYSQLI_ASSOC);


$listLignes = [];
foreach ($items as $item) {

    $ligne = [
        'id_user'       => $item['id_user'],
        'first_name'    => $item['first_name'],
        'nr_etatZ'      => $item['nr_etatZ'],
        'nr_tk_debut'   => $item['nr_tk_debut'],
        'nr_tk_fin'     => $item['nr_tk_fin'],
        'total_z'       => $item['total_z'],
        'total_ticket'  => $item['total_ticket']

    ];

    array_push($listLignes, $ligne);
}


//extraire users
$listUsers = [];
$somUser = [];
foreach ($listLignes as $ligne) {

    $idUser = $ligne['id_user'];
    $listUsers[$idUser] = [$ligne['id_user'], $ligne['first_name']];
    $somUser[$idUser] = 0;
}


foreach ($listUsers as $user) { //1

    $idUser = $user[0];
    foreach ($listLignes as $ligne) {

        if ($ligne['id_user'] == $user[0]) {

            $somUser[$idUser] += $ligne['total_ticket'];
        }
    }
}

$lines = [];
foreach ($listUsers as $user) { //1

    $idUser = $user[0];
    $firstName = $user[1];
    $totalUser = $somUser[$idUser];

    $dataUser = [
        'idUser' => $idUser,
        'firstName' => $firstName,
        'somUser' => $totalUser
    ];

    array_push($lines, $dataUser);
} //1
