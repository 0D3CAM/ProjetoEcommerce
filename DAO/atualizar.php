<?php
    namespace Loja\Projeto\DAO;
    use Loja\Projeto\DAO\Conexao;

    class Atualizar{
        function atualizarCliente(Conexao $conexao, int $codigo,string $campo, string $novoDado){
            try{
                $conn = $conexao->conectar();
                $sql = "update cliente set $campo = '$novoDado' where codigo = '$codigo'";
                $result = mysqli_query($conn, $sql);
                
                if($result){
                    return "<br><br>Dado Atualizado com sucesso!";
                }
                    return "<br><br>Não Atualizado!";
                }
            catch(Exception $erro){
                return "<br><br> Algo deu errado!";
            }
        }

                function atualizarProduto(Conexao $conexao, int $codigo,string $campo, string $novoDado){
            try{
                $conn = $conexao->conectar();
                $sql = "update produto set $campo = '$novoDado' where codigo = '$codigo'";
                $result = mysqli_query($conn, $sql);
                
                if($result){
                    return "<br><br>Dado Atualizado com sucesso!";
                }
                    return "<br><br>Não Atualizado!";
                }
            catch(Exception $erro){
                return "<br><br> Algo deu errado!";
            }
        }
    }
?>