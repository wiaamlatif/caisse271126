<?php
session_start();

if (!isset($_SESSION['user']['id_user'])) {
    header('Location:http://localhost:8000/include/connexion.php');
    exit;
}

/*
echo "_GET :";
echo "<pre>";
var_dump($_GET);
echo "</pre>";
*/

$idUser = isset($_GET['idUser'])   ?   (int)$_GET['idUser'] : 0;
$idTicket = isset($_GET['idTicket']) ? (int)$_GET['idTicket'] : 0;

$imgUser = "";
$userSelected = false;
$firstIdTicket = null;

//photo and name of selected user
if ($idUser > 0 && $idTicket == 0) { //(1)

    $idUser = (int) $_GET['idUser'];

    require_once 'include/database.php';

    $sql = "SELECT id_user, first_name, firstIdTicket, img_user FROM users             
            WHERE users.id_user = $idUser;";

    $result = mysqli_query($conn, $sql);

    if ($result) {

        $user = mysqli_fetch_assoc($result);

        $userSelected = true;

        $idUser = $user['id_user'];

        $nameUser = $user['first_name'];

        $firstIdTicket = $user['firstIdTicket'];

        $imgUser = "/uploads/employees/" . $user['img_user'];

        echo "<script>localStorage.setItem('idUser',$idUser)</script>";

        echo "<script>localStorage.setItem('firstIdTicket',$firstIdTicket)</script>";
    }
} //(1)



?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-rbsA2VBKQhggwzxH7pPCaAqO46MgnOM80zW1RWuH61DGLwZJEdK2Kadq2F9CUG65" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link rel="stylesheet" href="/asset/css/style.css">
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <title>Home</title>
</head>

<body>

    <div class="container text-center mx-0">

        <div class="d-flex flex-row justify-content-center align-items-start gap-2 mt-3">

            <?php
            if ($userSelected) { ?>
                <!---------(photo Server)--------------->
                <div id="photoServer" class="badge border border-success border-5 rounded-pill text-bg-light fs-6 fs-bold py-2 my-1 col-md-4 mx-4 ">
                    <div class="d-flex flex-column justify-content-center align-items-center gap-2 mt-3">
                        <img id="idImgUser" class="img img-fluid" src="<?= $imgUser ?>" style="width:100px;">
                        <span id="idSpanFirstName" class="badge badge-pill text-bg-success fst-italic fw-normal fs-5"><?= $nameUser ?></span>
                    </div>
                </div>
            <?php } ?>

            <div class="d-flex flex-column justify-content-center align-items-center gap-2 mt-3">

                <div>
                    <span id="displayTime" class="badge rounded-pill text-bg-primary fs-4 fs-bold py-2 my-1"></span>
                </div>

                <div class="col border border-0 rounded-pill text-bg-light fs-6 fs-bold py-2 my-1">
                    <?php include './include/nav.php'; ?>
                </div>

                <div>
                    <a class="btn btn-outline-danger rounded" href="http://localhost:8000/etatZ/connexion.php">Creation Z </a>
                </div>

                <!--div class="col" -->
                <div class="btn-group gap-1 text text-nowrap" role="group" aria-label="Basic radio toggle button group">

                    <input type="radio" class="btn-check" name="btnradio" id="btnradio1" autocomplete="off" checked>
                    <label class="btn btn-outline-primary rounded" for="btnradio1"><span>List Users</span></label>

                    <input type="radio" class="btn-check" name="btnradio" id="btnradio2" autocomplete="off">
                    <label class="btn btn-outline-primary rounded " for="btnradio2"><span>List Tickets</span></label>

                    <input type="radio" class="btn-check" name="btnradio" id="btnradio3" autocomplete="off">
                    <label class="btn btn-outline-primary rounded" for="btnradio3"><span>Edit a Ticket</span></label>

                    <input type="radio" class="btn-check" name="btnradio" id="btnradio4" autocomplete="off">
                    <label class="btn btn-outline-primary rounded" for="btnradio4"><span>Products</span></label>

                </div>

            </div><!-----(class="d-flex flex-column justify-content-center align-items-center gap-2 mt-3")------->

        </div><!--------(class="d-flex flex-row justify-content-center align-items-start gap-2 mt-3")--------->

        <div class="d-flex flex-row justify-content-center align-items-start gap-2 mt-3">

            <div class="col col-3" id="divTab2">
                <table id="idTable2" class="table-2 table-striped table-sm table-border border-1 caption-top table-hover" data-id="2">
                </table>
            </div>

            <div class="col col-3" id="divTab3">
                <table id="idTable3" class="table-3 table-striped table-sm caption-top table-hover" data-id="3">

                </table>
            </div>

            <div class="col col-4" id="divTab4">
                <table id="idTable4" class="table-4 table-striped table-sm caption-top table-hover" data-id="4">

                </table>
            </div>

        </div> <!----(class="d-flex flex-row justify-content-center align-items-start gap-2 mt-3")----->

        <div class="d-flex flex-column justify-content-center align-items-center gap-2 mt-3">

            <button type="button" class="btn btn-primary btn-lg" onclick="printEtatZ2(1);">Ticket</button>

            <button type="button" class="btn btn-primary btn-lg" onclick="feedThermalPaper(15)">Avance Papier</button>

        </div>

    </div><!----------(class="container text-center mx-0")----------------->

    <script src=".\asset\js\index.js"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {

            var setZ = localStorage.getItem('setZ');
            if (setZ == '1') {

                localStorage.setItem('setZ', '0');

                var lastZ = localStorage.getItem('lastZ');

                printEtatZ1(lastZ);
            }

            idUserIdTicket(<?= $idUser ?>, <?= $idTicket ?>);

            initKeyboardNavigation();

        }); //addEventListener  
    </script>

    <script>
        /*
    Swal.fire({
        title: "Succès",
        text: "Données sauvegardées !",
        icon: "success"
    });
    */
    </script>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-kenU1KFdBIe4zVF0s0G1M5b4hcpxyD9F7jL+jjXkk+Q2h455rYXK/7HAuoJl+0I4" crossorigin="anonymous"></script>

</body>

</html>