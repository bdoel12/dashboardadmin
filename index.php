<?php
// Mulai session untuk login nanti
if( !session_id() ) session_start();

// Memanggil file inisialisasi MVC
require_once 'app/init.php';

// Menjalankan class App (Router)
$app = new App();