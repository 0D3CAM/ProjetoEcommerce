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

        public function atualizarEstoque(Conexao $conexao,
                                         int $codigo,
                                         int $qtde)
        {
                try
                {
                    $conn = $conexao->conectar();//conectando com o BD
                    $sql = "update estoque set qtde = '$qtde' where codigo = '$codigo'";//Comando para o BD
                    $result = mysqli_query($conn,$sql);//Executar 

                    if($result && mysqli_affected_rows($conn) > 0){
                        return "<br><br>Atualizado com Sucesso!";
                    }
                    return "<br><br>Código não encontrado ou mesmo valor!";
                }

                catch(Exception $erro){
                    echo "<br><br>Algo deu errado!<br><br>" .$erro;
                }
        }

        public function marcarPedidoEnviado(Conexao $conexao,
                                                    int $codigo)
                {
                        try
                        {
                            $conn = $conexao->conectar();//conectando com o BD
                            $sqlConsulta = "select status from pedido where codigo = '$codigo'";//Verifica se o código existe
                            $resConsulta = mysqli_query($conn, $sqlConsulta);

                            if(mysqli_num_rows($resConsulta) == 0){
                                return "<br><br>Código de pedido inexistente!";
                            }

                            $dados = mysqli_fetch_assoc($resConsulta);

                            if($dados['status'] != 'Pago'){
                                return "<br><br>Não é possível enviar! Status atual: " . $dados['status'];
                            }

                            $sql = "update pedido set status = 'Enviado' where codigo = '$codigo'";//Comando para o BD
                            $result = mysqli_query($conn,$sql);//Executar 

                            if($result){
                                return "<br><br>Pedido marcado como Enviado!";
                            }
                            return "<br><br>Não Atualizado";
                        }

                        catch(Exception $erro){
                            echo "<br><br>Algo deu errado!<br><br>" .$erro;
                        }
                }
    }
?>