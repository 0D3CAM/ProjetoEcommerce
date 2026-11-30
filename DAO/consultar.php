<?php
    namespace Loja\Projeto\DAO;
    use Loja\Projeto\DAO\Conexao;

    class Consultar{
        function consultarCliente(Conexao $conexao, int $codigo){
            try{
                $conn = $conexao->conectar();
                $sql = "select * from cliente where codigo = '$codigo'";
                $result = mysqli_query($conn, $sql);
                while($dados = mysqli_fetch_Array($result)){
                    if($dados['codigo'] == $codigo)
                    return  "<br> Código : ".$dados['codigo'].
                            "<br> Nome : "  .$dados['nome'].
                            "<br> CPF : "  .$dados['CPF'].
                            "<br> Telefone : ".$dados['telefone'].
                            "<br> email: "  .$dados['email'].
                            "<br> Senha : ".$dados['senha'].
                            "<br> Perfil : ".$dados['perfil'];
                }
            }
            catch(Exception $erro){
                return "<br><br>Algo deu errado!<br><br>$erro";
            }
        }
    }
?>