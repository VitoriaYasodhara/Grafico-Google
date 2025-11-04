<?php include("conn.php"); ?>


<?php
// Inserir / Atualizar
if (isset($_POST['salvar'])) {
    $id = $_POST['id'];
    $ano = $_POST['ano'];
    $cesta = $_POST['cesta'];
    $dolar = $_POST['dolar'];
    $gasolina = $_POST['gasolina'];


    if ($id == "") {
        // Inserir novo registro
        $stmt = $conn->prepare("INSERT INTO precos (ano, cesta_basica, dolar, gasolina) VALUES (?, ?, ?, ?)");
        $stmt->execute([$ano, $cesta, $dolar, $gasolina]);
    } else {
        // Atualizar registro existente
        $stmt = $conn->prepare("UPDATE precos SET ano=?, cesta_basica=?, dolar=?, gasolina=? WHERE id=?");
        $stmt->execute([$ano, $cesta, $dolar, $gasolina, $id]);
    }


    header("Location: index.php");
    exit;
}


// Excluir
if (isset($_GET['excluir'])) {
    $id = $_GET['excluir'];
    $stmt = $conn->prepare("DELETE FROM precos WHERE id=?");
    $stmt->execute([$id]);


    header("Location: index.php");
    exit;
}


// Selecionar para editar
$registro_editar = null;
if (isset($_GET['editar'])) {
    $id = $_GET['editar'];
    $stmt = $conn->prepare("SELECT * FROM precos WHERE id=?");
    $stmt->execute([$id]);
    $registro_editar = $stmt->fetch(PDO::FETCH_ASSOC);
}
?>


<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gráfico do Google || Matheus Oliveira e Vitória Yasodhara</title>
</head>
<body>


<h2><?php echo $registro_editar ? "Editar Registro" : "Inserir Novo Registro"; ?></h2>


<!-- Formulário único para Inserir e Editar -->
<form method="post">
    <input type="hidden" name="id" value="<?php echo $registro_editar['id'] ?? ''; ?>">


    Ano: <input type="number" name="ano" value="<?php echo $registro_editar['ano'] ?? ''; ?>" required><br><br>
    Cesta Básica: <input type="text" name="cesta" value="<?php echo $registro_editar['cesta_basica'] ?? ''; ?>" required><br><br>
    Dólar: <input type="text" name="dolar" value="<?php echo $registro_editar['dolar'] ?? ''; ?>" required><br><br>
    Gasolina: <input type="text" name="gasolina" value="<?php echo $registro_editar['gasolina'] ?? ''; ?>" required><br><br>


    <button type="submit" name="salvar"><?php echo $registro_editar ? "Atualizar" : "Inserir"; ?></button>
    <?php if ($registro_editar): ?>
        <a href="index.php">Cancelar</a>
    <?php endif; ?>
</form>


<hr>


<h2>Lista de Preços - Ver Gráfico:</h2>
<a href="grafico.php">Ver Gráfico</a>
<br><br>


<table border="1" cellpadding="5">
    <tr>
        <th>ID</th>
        <th>Ano</th>
        <th>Cesta Básica</th>
        <th>Dólar</th>
        <th>Gasolina</th>
        <th>Ações</th>
    </tr>


    <?php
    $stmt = $conn->query("SELECT * FROM precos ORDER BY ano ASC");
    $registros = $stmt->fetchAll(PDO::FETCH_ASSOC);


    foreach ($registros as $row) {
        echo "<tr>";
        echo "<td>".$row['id']."</td>";
        echo "<td>".$row['ano']."</td>";
        echo "<td>".$row['cesta_basica']."</td>";
        echo "<td>".$row['dolar']."</td>";
        echo "<td>".$row['gasolina']."</td>";
        echo "<td>
            <a href='index.php?editar=".$row['id']."'>Editar</a> |
            <a href='index.php?excluir=".$row['id']."' onclick='return confirm(\"Tem certeza que deseja excluir?\")'>Excluir</a>
        </td>";
        echo "</tr>";
    }
    ?>
</table>


</body>
</html>



