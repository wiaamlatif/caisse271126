<?php
session_start();

if ((int) ($_SESSION['user']['role'] ?? 0) !== 1) {
    http_response_code(403);
    exit('Accès interdit.');
}




require_once '../include/database.php';

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}


?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-rbsA2VBKQhggwzxH7pPCaAqO46MgnOM80zW1RWuH61DGLwZJEdK2Kadq2F9CUG65" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link rel="stylesheet" href="/asset/css/style.css">
    <meta name="csrf-token" content="<?= htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8') ?>">
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <title>Home</title>
</head>

<body>

    <div class="container text-center mx-0">

        <div class="d-flex flex-row justify-content-center align-items-start gap-2 mt-3">

            <!---------(/uploads/employees/6780d515c22b9default_employe.png)--------------->

            <div class="d-flex flex-column justify-content-center align-items-center gap-2 mt-3">

                <div>
                    <span id="displayTime" class="badge rounded-pill text-bg-primary fs-4 fs-bold py-2 my-1"></span>
                </div>

                <div class="col border border-0 rounded-pill text-bg-light fs-6 fs-bold py-2 my-1">
                    <?php include '../include/navAdmin.php'; ?>
                </div>


                <!--div class="col" -->
                <div class="btn-group gap-1 text" role="group" aria-label="Basic radio toggle button group">

                    <input type="radio" class="btn-check" name="btnradio" id="btnradio1" autocomplete="off" checked>
                    <label class="btn btn-outline-success rounded" for="btnradio1"><span>Creer Tables</span></label>

                    <input type="radio" class="btn-check" name="btnradio" id="btnradio2" autocomplete="off">
                    <label class="btn btn-outline-danger rounded " for="btnradio2"><span>Vider Tables</span></label>

                    <input type="radio" class="btn-check" name="btnradio" id="btnradio3" autocomplete="off">
                    <label class="btn btn-outline-primary rounded" for="btnradio3"><span>Lire Tables</span></label>

                    <input type="radio" class="btn-check" name="btnradio" id="btnradio4" autocomplete="off">
                    <label class="btn btn-outline-primary rounded" for="btnradio4"><span>Print Tables</span></label>

                    <input type="radio" class="btn-check" name="btnradio" id="btnradio5" autocomplete="off">
                    <label class="btn btn-outline-success rounded text-nowrap" for="btnradio5"><span>Init. Tickets</span></label>

                    <input type="radio" class="btn-check" name="btnradio" id="btnradio6" autocomplete="off">
                    <label class="btn btn-outline-danger rounded text-nowrap" for="btnradio6"><span>RAZ Z</span></label>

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

            <button type="button" class="btn btn-primary btn-lg" onclick="printTicket(1)">Ticket</button>

            <button type="button" class="btn btn-primary btn-lg" onclick="feedThermalPaper(15)">Avance Papier</button>

        </div>

    </div><!----------(class="container text-center mx-0")----------------->

    <script src="..\asset\js\admin.js"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {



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