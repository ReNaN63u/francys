<?php
//Mostrar erros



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
</head>
<body>

<h2>Deletar Alunos</h2>

<form action="processa_delete.php" method="post">

    <label>Selecione o aluno</label>
    <br><br>

    <select name="id" required>
    <option value="">-- Escolha um aluno --</option>

    <?php

    while($row = $result->fetch_assoc()){

        echo "option value='".$row['id']."'>'";

        echo "</option>";
    }

    ?>

    <button type="submit">Deletar</button>

    </select>

</form>

</body>
</html>

