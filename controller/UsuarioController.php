<?php
require_once __DIR__ .  "/../repos/UsuarioDAO.php";
require_once __DIR__ . "/../model/Usuario.php";
class UsuarioController {
    private $usuarioDAO;
    public function __construct() {
        $this->usuarioDAO = new UsuarioDAO();
    }
    public function inserirUsuario($requisicao) {
        
        if ($requisicao === "GET") {
            include "./view/usuario/cadastro.php";
        }
    
    }
}
