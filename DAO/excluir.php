<?php
    namespace Clinica\Projeto\DAO;
    use Loja\Projeto\DAO\Conexao;

    class Excluir{
        function excluirCliente(Conexao $conexao, int $codigo){
            try{
                $conn = $conexao->conectar();
                $sql = "delete from cliente where codigo = '$codigo'";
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

                function excluirProduto(Conexao $conexao, int $codigo){
            try{
                $conn = $conexao->conectar();
                $sql = "delete from produto where codigo = '$codigo'";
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