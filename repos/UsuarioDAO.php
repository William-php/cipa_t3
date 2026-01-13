<?php
    require_once __DIR__ . "/../utils/Conexao.php";
    require_once __DIR__ . "/../model/Usuario.php";

    class UsuarioDAO {
        private $conexao;
        public function __construct() {
            $this->conexao = Conexao::pegarConexao();
        }

        public function inserir(Usuario $model) {
            try {
                $sql = "INSERT INTO usuario (                    
                    nome_usuario,
                    sobrenome_usuario,
                    email_usuario,
                    senha_usuario,
                    data_nascimento_usuario,
                    data_contratacao_usuario,
                    ativo_usuario,
                    adm_usuario,
                    matricula_usuario,
                    cpf_usuario,
                    telefone_usuario,
                    codigo_voto_usuario,
                    data_codigo_expiracao,
                    ultimo_acesso_usuario
                ) VALUES (
                    
                    :nome,
                    :sobrenome,
                    :email,
                    :senha,
                    :data_nascimento,
                    :data_contratacao,
                    :ativo,
                    :adm,
                    :matricula,
                    :cpf,
                    :telefone,
                    :codigo,
                    :data_codigo,
                    :ultimo_acesso
                );";

                $stmt = $this->conexao->prepare($sql);
                $stmt->bindValue(":nome", $model->getNomeUsuario(), PDO::PARAM_STR);
                $stmt->bindValue(":sobrenome", $model->getSobrenomeUsuario(), PDO::PARAM_STR);
                $stmt->bindValue(":email", $model->getEmailUsuario(), PDO::PARAM_STR);
                $stmt->bindValue(":senha", $model->getSenhaUsuario(), PDO::PARAM_STR);
                $stmt->bindValue(":data_nascimento", $model->getDataNascimentoUsuario(), PDO::PARAM_STR);
                $stmt->bindValue(":data_contratacao", $model->getDataContratacaoUsuario(), PDO::PARAM_STR);
                // Campos booleanos/numéricos (TinyInt no banco)
                $stmt->bindValue(":ativo", $model->getAtivoUsuario(), PDO::PARAM_INT);
                $stmt->bindValue(":adm", $model->getAdmUsuario(), PDO::PARAM_INT);
                $stmt->bindValue(":matricula", $model->getMatriculaUsuario(), PDO::PARAM_STR);
                $stmt->bindValue(":cpf", $model->getCpfUsuario(), PDO::PARAM_STR);
                $stmt->bindValue(":telefone", $model->getTelefoneUsuario(), PDO::PARAM_STR);
                $stmt->bindValue(":codigo", $model->getCodigoVotoUsuario(), PDO::PARAM_STR);
                // Datas podem ser NULL, o bindValue aceita null naturalmente
                $stmt->bindValue(":data_codigo", $model->getDataCodigoExpiracao(), PDO::PARAM_STR);
                $stmt->bindValue(":ultimo_acesso", $model->getUltimoAcessoUsuario(), PDO::PARAM_STR);

                return $stmt->execute();

            } catch (PDOException $e) {
                throw new Exception("Deu ruim aqui: " . $e->getMessage());
            }
        }

        public function listarTodos() {
            try {
                $sql = "SELECT * FROM usuario";
                $stmt = $this->conexao->prepare($sql);
                $stmt->execute();
                $lista = [];
                foreach ($stmt->fetchAll(PDO::FETCH_ASSOC) as $usuario) {
                    $lista[] = new Usuario(
                        $usuario["nome_usuario"],
                        $usuario["sobrenome_usuario"],
                        $usuario["email_usuario"],
                        $usuario["senha_usuario"],
                        $usuario["data_contratacao_usuario"],
                        $usuario["data_nascimento_usuario"],
                        $usuario["ativo_usuario"],
                        $usuario["adm_usuario"],
                        $usuario["matricula_usuario"],
                        $usuario["cpf_usuario"],
                        $usuario["telefone_usuario"],
                        $usuario["codigo_voto_usuario"],
                        $usuario["data_codigo_expiracao"],
                        $usuario["ultimo_acesso_usuario"],
                        $usuario["id_usuario"]
            
                    );
                }
                return $lista;
            } catch (PDOException $e) {
                throw new Exception("Deu ruim aqui: " . $e->getMessage());
            }
        }

        public function atualizar(Usuario $model) {
            try {
                $sql = "UPDATE usuario SET
                    nome_usuario = :nome,
                    sobrenome_usuario = :sobrenome,
                    email_usuario = :email,
                    senha_usuario = :senha,
                    data_nascimento_usuario = :data_nascimento,
                    data_contratacao_usuario = :data_contratacao,
                    ativo_usuario = :ativo,
                    adm_usuario = :adm,
                    matricula_usuario = :matricula,
                    cpf_usuario = :cpf,
                    telefone_usuario = :telefone,
                    codigo_voto_usuario = :codigo_voto,
                    data_codigo_expiracao = :data_codigo,
                    ultimo_acesso_usuario = :ultimo_acesso
                    WHERE id_usuario = :id
                ";

                $stmt = $this->conexao->prepare($sql);
                $stmt = $this->conexao->prepare($sql);
                $stmt->bindValue(":nome", $model->getNomeUsuario(), PDO::PARAM_STR);
                $stmt->bindValue(":sobrenome", $model->getSobrenomeUsuario(), PDO::PARAM_STR);
                $stmt->bindValue(":email", $model->getEmailUsuario(), PDO::PARAM_STR);
                $stmt->bindValue(":senha", $model->getSenhaUsuario(), PDO::PARAM_STR);
                $stmt->bindValue(":data_nascimento", $model->getDataNascimentoUsuario(), PDO::PARAM_STR);
                $stmt->bindValue(":data_contratacao", $model->getDataContratacaoUsuario(), PDO::PARAM_STR);
                // Campos booleanos/numéricos (TinyInt no banco)
                $stmt->bindValue(":ativo", $model->getAtivoUsuario(), PDO::PARAM_INT);
                $stmt->bindValue(":adm", $model->getAdmUsuario(), PDO::PARAM_INT);
                $stmt->bindValue(":matricula", $model->getMatriculaUsuario(), PDO::PARAM_STR);
                $stmt->bindValue(":cpf", $model->getCpfUsuario(), PDO::PARAM_STR);
                $stmt->bindValue(":telefone", $model->getTelefoneUsuario(), PDO::PARAM_STR);
                $stmt->bindValue(":codigo", $model->getCodigoVotoUsuario(), PDO::PARAM_STR);
                // Datas podem ser NULL, o bindValue aceita null naturalmente
                $stmt->bindValue(":data_codigo", $model->getDataCodigoExpiracao(), PDO::PARAM_STR);
                $stmt->bindValue(":ultimo_acesso", $model->getUltimoAcessoUsuario(), PDO::PARAM_STR);
                $stmt->bindValue(":id", $model->getIdUsuario(), PDO::PARAM_INT);
                $resposta = $stmt->execute();
                return $resposta;
            } catch (PDOException $e) {
                throw new Exception("Erro qualquer: " . $e->getMessage());
            }
        }
    }