<?php
    namespace Loja\Projeto\DAO;
    use Loja\Projeto\DAO\Conexao;

    class Excluir{
function excluirCliente(Conexao $conexao, int $codigo){
            try{
                $conn = $conexao->conectar();

                $sqlPedidos = "select codigo from pedido where cliente_codigo = '$codigo'";
                $resPedidos = mysqli_query($conn, $sqlPedidos);
                if(mysqli_num_rows($resPedidos) > 0){
                    return "Não é possível excluir: cliente possui pedidos!";
                }

                $sql = "delete from cliente where codigo = '$codigo'";
                $result = mysqli_query($conn, $sql);
                
                if($result && mysqli_affected_rows($conn) > 0){
                    return "Cliente Excluido com sucesso!";
                }
                return "Não Excluido! Código não encontrado.";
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
                    return "Produto excluido com sucesso!";
                }
                    return "<br><br>Não Atualizado!";
                }
            catch(Exception $erro){
                return "<br><br> Algo deu errado!";
            }
        }

        public function excluirEstoque(Conexao $conexao,
                                            int $codigo)
                {
                        try
                        {
                            $conn = $conexao->conectar();//conectando com o BD
                            $sql = "delete from estoque where codigo = '$codigo'";//Comando para o BD
                            $result = mysqli_query($conn,$sql);//Executar 

                            if($result && mysqli_affected_rows($conn) > 0){
                                return "<br><br>Excluído com Sucesso!";
                            }
                            return "<br><br>Código não encontrado!";
                        }

                        catch(Exception $erro){
                            echo "<br><br>Algo deu errado!<br><br>" .$erro;
                        }
                }
    }
?>