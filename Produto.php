
<?php

if( $_SERVER ['REQUEST_METHOD'] == 'POST'){

  

$Codigo = $_POST['cod'];
$Descricao = $_POST['descricao'];
$CodBarras = $_POST['CodBarras'];
$Preco= $_POST['preco'];

 


}


$mysqli new mysqli("localhost", "root", "root", "dsnoite");

if (isset($_POST["gravar"])) {
$mysqli->query("insert into dsnoite.tb_produto (cod, descricao, codBarras, preco, )values('$codigo', '$descricao', '$codbarras', $preco, '$img_local')");
}

if (isset($_POST["pesquisar"])) {

$mysqli->query("SELECT FROM dsnoite.tb_produto");
//recuperar os valores e preencher a tela


//o botão excluir foi clicado if (isset($_POST["excluir"])) {
$mysqli->query("delete from dsnoite.tb_produto where codigo = '$codigo*");






?>







<!DOCTYPE html>


<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="">
</head>
<body>
    <form  method="POST">
      <div>
     <table align="center" border="1">
     <tr>
     <td><label for="codigo">Codigo</label> </td>
     <td> <input type="text" name="cod"> </input> </td>
     </tr>
     <tr>
        wdfefref
     <td><label for="descricao">Descrição</label> </td>
     <td> <input type="text"  name ="descricao"> </input></td> 
     </tr>
     <tr>
     <td><label for="CodigoBarras">Codigos de Barras</label> </td>
     <td> <input type="number" name= "CodBarras"> </input> </td>
     </tr>
    <tr>
     <td><label for="preco"></label> Preço </td>
     <td> <input type="number" name= "preco"></input></td>
    </tr>
    </table>
  </div>
    <div align="cent">  <button id="procurar"  action="submit">pesquisar</button> </div>
    <div align="center">  <button id="excluir" action="submit">excluir</button> </div>
    <div align="center">   <button id= "Salvar" action="submit">Salvar</button> </div>
    </div>
    </form>
    echo " <img src='\fotos\tennis2v.jpg'/> ";
      <img src=",/" alt="Descriçao do prodito">
</body>
<body>
    
</body>
</html>




if ( $Nome <> '' && $Cpf <> '' && $Telefone <> '' && $Endereco <> '' && $Data <> '') {
    $mysqli  = new mysqli("localhost", "root", "12345678", "dbnoite");

        $mysqli->query("insert dbnoite.cliente (nome, cpf, telefone, endereco, data_nacimento) values ('$Nome','$Cpf','$Telefone','$Endereco', '$Data');  ");

    }else{
        echo "prencha todos  os dados";   
    }
   