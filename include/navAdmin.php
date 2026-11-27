<?php

//echo $_SERVER['PHP_SELF'];

if (session_status() !== PHP_SESSION_ACTIVE) {
  session_start();
}

$role = (int) ($_SESSION['user']['role'] ?? 0);

$approved = (int) ($_SESSION['user']['approved'] ?? 0);


$urlNav = [

  0 => "#",                                 //  >Rapports Z
  1 => "#",                                 //  >Paramètres
  2 => "../admin/adminUsers.php",           //  >Validation
  3 => "../admin/manageDatabase.php",       //  >Database
  4 => "../include/deconnexion.php",        //  >Deconnexion
  5 => "../index.php"                       //  >front side

];

for ($i = 0; $i < count($urlNav); $i++) {
  $coloredNav[$i] = "";
}

$clickedNav = array_search($_SERVER['PHP_SELF'], $urlNav);

$coloredNav[$clickedNav] = "bg-primary text-white active";

?>

<ul class="navbar-nav d-flex flex-row justify-content-center py-2 gap-2 gap-lg-3 me-auto mb-2 mb-lg-0">


  <li class="nav-item">
    <a class="nav-link <?= $coloredNav[0] ?> rounded-pill px-3" aria-current="page" href="<?= $urlNav[0] ?>">Rapports Z</a>
  </li>

  <li class="nav-item">
    <a class="nav-link <?= $coloredNav[1] ?> rounded-pill px-3" href="<?= $urlNav[1] ?>">Paramètres</a>
  </li>

  <li class="nav-item">
    <a class="nav-link text-nowrap <?= $coloredNav[2] ?> rounded-pill px-3" href="<?= $urlNav[2] ?>">Validation</a>
  </li>


  <li class="nav-item">
    <a class="nav-link <?= $coloredNav[3] ?> rounded-pill px-3" href="<?= $urlNav[3] ?>">Database</a>
  </li>

  <li class="nav-item">
    <a class="nav-link <?= $coloredNav[4] ?> rounded-pill px-3" href="<?= $urlNav[4] ?>">Deconnexion</a>
  </li>

  <li class="nav-item">
    <a class="nav-link <?= $coloredNav[5] ?> rounded-pill px-3" href="<?= $urlNav[5] ?>">Front Side</a>
  </li>

</ul>