<?php //essa parte é do login do admin, nao sei se isso é seguro de fazer mas é o jeito mais facil
    namespace Loja\Projeto\DAO\Admin\Consultar;
    use Loja\Projeto\DAO\Conexao;

    class ConsultarAdmin{

public function realizarLoginAdmin(Conexao $conexao, string $nome, string $senha){
            try{
                $conn = $conexao->conectar();
                $sql = "SELECT nome, senha FROM administrador";
                $result = mysqli_query($conn, $sql);
                
                while($dados = mysqli_fetch_Array($result)){
                    if($dados['nome'] == $nome && $dados['senha'] == $senha){
                        session_start();
                        $_SESSION['admin_nome'] = $dados['nome'];

                        header('location:../painelAdmin.php');
                        exit;
                    } 
                }
                return "Login e/ou senha incorretos!";
            }
            catch(\Exception $erro){
                return "<br><br>Algo deu errado!<br><br>$erro";
            }
        }
    }
?>