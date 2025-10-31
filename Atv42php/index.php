<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta http-equiv="X-UA-Compatible" content="IE=Edge">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>trabalho 1</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <form action="index2.php?campanha=assistenciaHome&versao=2.0" method="POST">
    <header> Assistencia Técnica especializada</header>

  <div class="caixa">
    <label>Nome:</label><br>
        <input type="text" name="nome" required><br><br>
        
    <label>Telefone/Celular: </label><br>
        <input type="tel" name="cel" required><br><br>
        
    <label>Selecione o aparelho: </label><br>
        <select name="aparelho" required>
          <option value=""></option>
          <option value="geladeira">Geladeira</option>
          <option value="microOndas">Micro-ondas</option>
          <option value="maquinaLavar">Máquina de lavar</option>
          <option value="fogao">Fogão</option>
        </select><br><br>
        
    <label>Data preferida para atendimento: </label><br>
        <input type="date" name="data" required><br>
        
    <label>Descrição do problema: </label><br>
        <input type="text" name="problema" required><br><br>

        <input type="submit" name="enviar" value="Enviar">
    </div>
   </form>

</body>
</html>