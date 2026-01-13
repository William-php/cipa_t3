<?php
require_once __DIR__ . "/controller/UsuarioController.php";
$usuarioController = new UsuarioController();
$url = parse_url($_SERVER["REQUEST_URI"], PHP_URL_PATH);
$requisicao = $_SERVER["REQUEST_METHOD"];

switch ($url) {
    case "/code/cipa-t3/":
        include "./view/home.php";
        break;
    case "/code/cipa-t3/usuario/cadastro":
        $usuarioController->inserirUsuario($requisicao);
        break;
    case "/code/cipa-t3/usuario/lista":
        $usuarioController->listarTodosUsuario($requisicao);
        break;
    case "/code/cipa-t3/usuario/edita":        
        $usuarioController->atualizarUsuario($requisicao);
        break;
    default:
        break;
}
