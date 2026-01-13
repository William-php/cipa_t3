<?php
    class Conexao {        
        public static function pegarConexao() {
            try {
                $dsn = "mysql:host=127.0.0.1;dbname=cipa_t3";
                $user = "will";
                $password = "12345678";
                $pdo = new PDO(
                    $dsn,
                    $user,
                    $password
                );

                $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
                return $pdo;
            } catch (PDOException $e) {
                throw new Exception("Deu erro: " . $e->getMessage());
            }
        }

        
    }