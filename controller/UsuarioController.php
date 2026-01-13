/<?php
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

        if ($requisicao === "POST") {
            $model = new Usuario(
                $_POST["nome_usuario"],
                $_POST["sobrenome_usuario"],
                $_POST["email_usuario"],
                $_POST["senha_usuario"],
                $_POST["data_contratacao_usuario"],
                $_POST["data_nascimento_usuario"],
                $_POST["ativo_usuario"],
                $_POST["adm_usuario"],
                $_POST["matricula_usuario"],
                $_POST["cpf_usuario"],
                $_POST["telefone_usuario"],
                $_POST["codigo_voto_usuario"]                
            );

            $resposta = $this->usuarioDAO->inserir($model);
            if ($resposta) {                
                header("Location: /code/cipa-t3/usuario/lista");
                exit;
            }
        }
    
    }

    public function listarTodosUsuario($requisicao) {
        if ($requisicao === "GET") {
            $resposta = $this->usuarioDAO->listarTodos();            
            if ($resposta) {
                $_SESSION["lista_usuario"] = $resposta;
                include "./view/usuario/lista.php";
            }
        }
    }

    public function atualizarUsuario($requisicao) {
        if ($requisicao === "GET") {
            include "./view/usuario/edita.php";
        }
    }
}
