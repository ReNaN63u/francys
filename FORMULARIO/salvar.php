<?php
// variavel que armazena uma nova conexão de banco de dados
$conn = new mysqli("localhost","orangedi_TI2","1234567890","orangedi_TI2");
               //  conexão com banco, nome do banco, senha, usuário
//pegando dados do formulário

$name = $_POST['nome'];
$cpf = $_POST['cpf'];
$genero = $_POST['genero'];
$telefone = $_POST['telefone'];
$email = $_POST['email'];
$endereco = $_POST['endereco'];
$nome_responsavel = $_POST['nome_responsavel'];
$telefone_responsavel = $_POST['telefone_responsavel'];
$serie = $_POST['serie'];

//Inserção simples  no banco
$sql = "INSERT INTO alunos
(nome, cpf, genero, telefone, email, endereco, nome_responsavel, telefone_responsavel, serie)
Values
('$nome', '$cpf', '$data_nascimento' ,'$sexo',
'$telefone','$email','$endereco','$serie','$responsavel_telefone')";

$conn->query($sql);

//redireciona para listar.php
header("Location: lista.php");
exit();

//fecha conexão
$conn->close();

?>