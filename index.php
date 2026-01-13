<?php
    require_once __DIR__ . "/utils/Conexao.php";    
    require_once __DIR__ . "/model/Usuario.php";    
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    include "./routes.php";