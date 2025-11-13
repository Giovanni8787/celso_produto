<?php

if( $_SERVER ['REQUEST_METHOD'] == 'POST'){

  


 


}



$email = $_POST['email'];
$senha = $_POST['senha'];
$confirmacao = $_POST['confirmar'];

if ($senha == $confirmacao) {
    $mysqli  = new mysqli("localhost", "root", "12345678", "dbnoite");

        $mysqli->query("update dbnoite.tb_usuario set senha = '$senha' where email = '$email'");

    }else{
        echo "senhas Inconsistentes";   
    }


?>








<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="">
</head>
<body>
<br><br><br><br><br><br>
<form action = "recuperarsenha.php" method="POST">
    <tr>
        <table align="center" border="1" >
        <td><label for="email">E-mail</label></td>
        <td>  <input name="email" placeholder="digite seu e-mail" type="text"></td>
    </tr>
    <tr>
        <td><label for="Senha">Senha</label></td>
        <td><input  name="senha" placeholder="digite sua senha" type="text"></td>
    </tr>
    <tr>
        <td><label for="ConfirmarSenha">Confirmar Senha</label></td>
        <td><input name="confirmar" placeholder="confirme sua senha"  type="text"></td>
    </tr>
</table>
<div align="center">
  <button  >Salvar</button> <br>
  </div>


 </div>
 </form>    

</body>
</html>
