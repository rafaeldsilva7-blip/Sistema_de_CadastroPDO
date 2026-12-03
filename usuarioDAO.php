<?php
require_once "Conexao.php";

class usuarioDAO{
    // Cria um atributo privado da conexão
    private $conexao;

    // No método construtor fazemas a conexão com o banco
    public function __construct(){
        $banco = new Conexao();
        $this->conexao = $banco->conectar();
    }

    // Método para listar um item pelo id
    public function buscarPorEmail($email){
        $sql="SELECT * FROM usuarios WHERE email = :email";

        $comandoId = $this->conexao->prepare($sql);

        $comandoId->execute([
            "email" => $email
        ]);

        return $comandoId->fetch();
    }
}

?>