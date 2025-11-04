<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>atvGET&POST</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="resultado">
<?php 

        //Verifica se o botão "Enviar" foi enviado atravez de um POST e se foi clicado
        if($_SERVER["REQUEST_METHOD"]=="POST"){if(isset($_POST['enviar'])){
            // Aqui processa os dados antes de redirecionar
            $nome = $_POST['nome'] ?? '';
            $cel = $_POST['cel'] ?? '';
            $aparelho = $_POST['aparelho'];
            $data = $_POST['data'] ?? '';
            $problema =$_POST['problema'] ?? '';

        //conexao banco de dados
        $conn = new mysqli("localhost","root","aluno","aparelhos");
        if($conn->connect_error) {
            die("<p style='color:red;'>Erro na conexao com banco de dados: " .$conn->connect_error."</p>");
        }

        $sql ="INSERT INTO produtos(nome, telefone, aparelho, datas, descricao)
                VALUES('$nome', '$cel', '$aparelho', '$data', '$problema')";

        if($conn->query($sql) === TRUE){
          
            //exibição      
            echo "<h3>Agendamento:</h3>";
            echo "Nome: $nome <br>";
            echo "Celular: $cel <br>";
            echo "Aparelho: $aparelho <br>";
            echo "Data: $data <br>";
            echo "Problema: $problema<br>";
        }else{
            echo "<p style='color:red;'> Erro ao salvar: " .$conn->connect_error."</p>";
        }    

        $conn->close();
        }}   

?> 

<a href="index.php" class="voltar">Voltar</a>

</div>
</body>
</html>