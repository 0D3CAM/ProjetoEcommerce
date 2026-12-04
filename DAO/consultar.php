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

        public function realizarLogin(Conexao $conexao, string $email, string $senha)
        {
            try {
                $conn = $conexao->conectar();
                $sql = "SELECT codigo, nome, email, senha FROM cliente";
                $result = mysqli_query($conn, $sql);

                while ($dados = mysqli_fetch_Array($result)) {
                    if ($dados['email'] == $email && password_verify($senha, $dados['senha'])) {
                        session_start();
                        $_SESSION['codigo'] = $dados['codigo'];
                        $_SESSION['nome']   = $dados['nome'];

                        header('location:boasvindas.php');
                        exit;
                    } 
                }
                return "Login e/ou senha incorretos!";
            }
            catch (Exception $erro) {
                return "<br><br>Algo deu errado!<br><br>$erro";
            }
        }

        function consultarProduto(Conexao $conexao, int $codigo){
            try{
                $conn = $conexao->conectar();
                $sql = "select * from produto where codigo = '$codigo'";
                $result = mysqli_query($conn, $sql);
                while($dados = mysqli_fetch_Array($result)){
                    if($dados['codigo'] == $codigo)
                    return  "<br> Código : ".$dados['codigo'].
                            "<br> Nome : "  .$dados['nome'].
                            "<br> Descrição : "  .$dados['descricao'].
                            "<br> Preço : ".$dados['preco'].
                            "<br> Categoria: "  .$dados['categoria'].
                            "<br> Coleção : ".$dados['colecao'].
                            "<br> Imagem Frente : ".$dados['imagemFrente'].
                            "<br> Imagem Frente : ".$dados['imagemFrente'].
                            "<br> Ativo : ".$dados['ativo'];
                }
            }
            catch(Exception $erro){
                return "<br><br>Algo deu errado!<br><br>$erro";
            }
        }
        
        public function ConsultarDados(Conexao $conexao, int $codigo){
            try{
                $conn = $conexao->conectar();

            }
            catch(Exception $erro){
                return "<br><br>Algo deu errado!<br><br>$erro";
            }
        }
        
    }

?>