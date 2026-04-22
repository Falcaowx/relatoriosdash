<?php
require_once __DIR__ . '/vendor/autoload.php';

include("conexao.php");

$mpdf = new \Mpdf\Mpdf();

// CONSULTA
$sql = "SELECT * FROM usuarios";
$result = mysqli_query($conn, $sql);

// HTML do relatório
$html = "
<h1 style='text-align:center;'>Relatório de Usuários</h1>
<hr>
<table border='1' width='100%' style='border-collapse: collapse;'>
<tr>
    <th>ID</th>
    <th>Usuário</th>
</tr>
";

while($row = mysqli_fetch_assoc($result)){
    $html .= "
    <tr>
        <td>{$row['id']}</td>
        <td>{$row['usuario']}</td>
    </tr>
    ";
}

$html .= "</table>";

// Cabeçalho e rodapé
$mpdf->SetHeader('Relatório de Usuários');
$mpdf->SetFooter('Davi Holanda Pereira Falcão - 2026');

// Gerar PDF
$mpdf->WriteHTML($html);
$mpdf->Output();