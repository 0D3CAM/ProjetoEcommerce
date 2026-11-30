<?php
    namespace Loja\Projeto\DAO;
    
    class Conexao{
        function conectar(){
            try{
                $conn = mysqli_connect('localhost','root','','ecommerce');
                if($conn){
                    echo "";
                    return $conn;
                }else{
                    echo "Conexão Falhou!";
                }
            }
            catch(\Exception $erro){
                echo "Algo deu errado!<br><br>" .$erro;
            }
        }
    }
?>