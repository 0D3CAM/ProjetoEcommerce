<?php
    namespace Loja\Projeto\DAO;
    use Loja\Projeto\DAO\Conexao;

    class Cadastrar
    {
        public function cadastrarCliente(Conexao $conexao,
                                            string $nome,
                                            string $CPF,
                                            string $telefone,
                                            string $email,
                                            string $senha,
                                            string $perfil = 'cliente')
        {
                try
                {
                    $conn = $conexao->conectar();//conectando com o BD
                    $senhaHash = password_hash($senha, PASSWORD_DEFAULT);//HASH SENHA
                    $sql = "insert into cliente(codigo,nome,CPF,telefone,email,senha) 
                            values('','$nome','$CPF','$telefone','$email','$senhaHash')";//Comando para o BD
                    $result = mysqli_query($conn,$sql);//Executar 

                    if($result){
                        return "<br><br>Cadastrado com Sucesso!";
                    }
                    return "<br><br>Não Cadastrado";
                }

                catch(Exception $erro){
                    echo "<br><br>Algo deu errado!<br><br>" .$erro;
                }
        }

        public function cadastrarEndereco(Conexao $conexao,
                                            string $logradouro,
                                            int    $numero,
                                            string $telefone,
                                            string $email,
                                            string $senha,
                                            string $perfil)
        {
                try
                {
                    $conn = $conexao->conectar();//conectando com o BD
                    $sql = "insert into endereco(codigo,nome,telefone,salario,) 
                            values('','$nome','$CPF''$telefone','$email','$senha','$perfil')";//Comando para o BD
                    $result = mysqli_query($conn,$sql);//Executar 

                    if($result){
                        return "<br><br>Cadastrado com Sucesso!";
                    }
                    return "<br><br>Não Cadastrado";
                }

                catch(Exception $erro){
                    echo "<br><br>Algo deu errado!<br><br>" .$erro;
                }
        }
        public function cadastrarProduto(Conexao $conexao,
                                            string $nome,
                                            string $descricao,
                                            float $preco,
                                            string $categoria,
                                            string $colecao,
                                            string $imagemFrente,
                                            string $imagemCostas,
                                            string $ativo)
        {
            $ativo = 1;
                try
                {
                    $conn = $conexao->conectar();//conectando com o BD
                    $sql = "insert into produto(codigo,nome,descricao,preco,categoria,colecao,imagemFrente,imagemCostas,ativo) 
                            values('','$nome','$descricao','$preco','$categoria','$colecao','$imagemFrente','$imagemCostas','$ativo')";//Comando para o BD
                    $result = mysqli_query($conn,$sql);//Executar 

                    if($result){
                        return "Produto Cadastrado com Sucesso!";
                    }
                    return "<br><br>Não Cadastrado";
                }

                catch(Exception $erro){
                    echo "<br><br>Algo deu errado!<br><br>" .$erro;
                }
        }       
    

        public function cadastrarEstoque(Conexao $conexao,
                                                string $tamanho,
                                                int $qtde,
                                                int $produto_codigo)
        {
                        try
                        {
                            $conn = $conexao->conectar();
                            $sql = "insert into estoque(codigo,tamanho,qtde,produto_codigo) 
                                    values('','$tamanho','$qtde','$produto_codigo')";
                            $result = mysqli_query($conn,$sql);//Executar 

                            if($result){
                                return "<br><br>Cadastrado com Sucesso!";
                            }
                            return "<br><br>Não Cadastrado";
                        }

                        catch(Exception $erro){
                            echo "<br><br>Algo deu errado!<br><br>" .$erro;
                        }
        }

    }
?>