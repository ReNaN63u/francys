<?php

//conexão com o banco
$conn = new mysqli("localhost","orangedi_vai","1234567890","orangedi_vai");

//buscar dados (Quando você vai selecionar alguma coisa do banco de dados você temq ue buscar antes)
$sql = "SELECT * FROM alunos_renan";
$result = $conn ->query(sql);

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link href="Style/listar.css" rel="stylesheet">
    
</head>
<body>

    <h2>Lista de Alunos</h2>
    <table border="1">
        <tr>

            <th>Nome</th>
            <th>CPF</th>
            <th>Sexo</th>
            <th>Telefone</th>
            <th>Email</th>
            <th>Endereço</th>
            <th>Serie</th>
            <th>Responsável</th>
            <th>Telefone Resp.</th>
        
        </tr>
    <?php

    //mostrar os dados
    while($row = $result-> fetch_assoc()){
        echo "<tr>";
        echo "<td>".$row['nome']."</td>";
        echo "<td>".$row['cpf']."</td>";
        echo "<td>".$row['sexo']."</td>";
        echo "<td>".$row['telefone']."</td>";
        echo "<td>".$row['email']."</td>";
        echo "<td>".$row['endereco']."</td>";
        echo "<td>".$row['serie']."</td>";
        echo "<td>".$row['responsavel_nome']."</td>";
        echo "<td>".$row['responsavel_telefone']."</td>";
        echo "</tr>";
    }

    ?>
    </table>
</body>
</html>



