<?php
include("conn.php");


// Buscar dados
$sql = "SELECT ano, cesta_basica, dolar, gasolina FROM precos ORDER BY ano ASC";
$stmt = $conn->query($sql);


// Montar array do gráfico
$chartData = [];
$chartData[] = ['Ano', 'Cesta Básica', 'Dólar', 'Gasolina'];


while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
    $ano = (string) $row['ano']; // ano como string para exibição no gráfico
    $cesta = (float) $row['cesta_basica'];
    $dolar = (float) $row['dolar'];
    $gasolina = (float) $row['gasolina'];


    $chartData[] = [$ano, $cesta, $dolar, $gasolina];
}


// Codificar array como JSON para o JavaScript
$jsChartData = json_encode($chartData);
?>


<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Gráfico de Preços</title>
    <script type="text/javascript" src="https://www.gstatic.com/charts/loader.js"></script>
    <script type="text/javascript">
      google.charts.load('current', {'packages':['corechart']});
      google.charts.setOnLoadCallback(drawChart);


      function drawChart() {
        var data = google.visualization.arrayToDataTable(<?php echo $jsChartData; ?>);


        var options = {
          title: 'Variação de Preços por Ano',
          curveType: 'function',
          legend: { position: 'bottom' }
        };


        var chart = new google.visualization.LineChart(document.getElementById('curve_chart'));
        chart.draw(data, options);
      }
    </script>
</head>
<body>
    <h2>Gráfico de Preços</h2>
    <div id="curve_chart" style="width: 900px; height: 500px"></div>
    <br>
    <a href="index.php">← Voltar</a>
</body>
</html>



