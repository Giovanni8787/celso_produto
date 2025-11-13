<?php

if( $_SERVER ['REQUEST_METHOD'] == 'POST'){

  

$Nome = $_POST['nome'];
$Cpf = $_POST['cpf'];
$Telefone = $_POST['telefone'];
$Endereco = $_POST['endereco'];
$Data = $_POST['data'];

 


}





if ( $Nome <> '' && $Cpf <> '' && $Telefone <> '' && $Endereco <> '' && $Data <> '') {
    $mysqli  = new mysqli("localhost", "root", "12345678", "dbnoite");

        $mysqli->query("insert dbnoite.cliente (nome, cpf, telefone, endereco, data_nacimento) values ('$Nome','$Cpf','$Telefone','$Endereco');  ");

    }else{
        echo "prencha todos  os dados";   
    }
   
   
    $mysqli new mysqli("localhost", "root", "root", "dsnoite");




    if (isset($_POST["gravar"])) {

    $mysqli->query("insert into dsnoite.tb_usuario (nome, cpf, telefone, endereco, data_nacimento)  values('$Nome','$Cpf','$Telefone','$Endereco')");

    }   

    //o botão pesquisar foi clicado ???
    if (isset($_POST["pesquisar"])) {

    $mysqli->query("SELECT FROM dsnoite.tb_usuario");
    //recuperar os valores e preencher a tela

    }

    //o botão excluir foi clicado

    if (isset($_POST["excluir"])) {
    $mysqli->query("delete from dsnoite.tb_usuario where ");
    //recuperar os valores e preencher a tela


?>







<!DOCTYPE html>

<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <form  method="POST">
      <div>
     <table align="center" border="1">
     <tr>
     <td><label for="Nome">Nome</label> </td>
     <td> <input type="text" name="nome"> </input> </td>
     </tr>
     <tr>
        
     <td><label for="CPF">CPF</label> </td>
     <td> <input type="number"  name ="cpf"> cpf</input></td> 
     
     <td><label for="telefone">Telefone</label> </td>
     <td> <input type="number" name= "telefone"> telefone</input> </td>
     </tr>
     
    <tr>
     <td><label for="Endereco"></label>endereço </td>
     <td> <input type="text" name= "endereco">endereço</input></td>
     <td><label for="Data"></label> </td>
     <td> <input type="number" name="data">data</input> </td>
    </tr>
    </table>
    </div>
    <div>  <button id="procurar"  action="submit">pesquisar</button> </div>
    <div>  <button id="excluir" action="submit">excluir</button> </div>
    <div>   <button id= "Salvar" action="submit">Salvar</button> </div>
    </div>
    </form>
</body>
</html>