<?php
$page = $_GET['page'] ?? 'home';

switch($page){
    case 'about':
        include "pages/about.php";
        break;
    case 'contact':
        include "pages/contact.php";
        break;
    case 'studies':
        include "pages/studies.php";
        break;
    case 'level':
        include "pages/level.php";
        break;
    default:
        include "pages/home.php";
}
?>