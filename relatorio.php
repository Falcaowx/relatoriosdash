<?php
require_once __DIR__ . '/vendor/autoload.php';

use Mpdf\QrCode\QrCode;
use Mpdf\QrCode\Output;

$mpdf = new \Mpdf\Mpdf();

$mpdf->SetHTMLHeader('
<div style="text-align: right; font-weight: bold;">
    Relatório de ???
</div>');

$pagina = "...";

$mpdf->SetHTMLFooter('
<table width="100%">
    <tr>
        <td width="33%">{DATE j-m-Y}</td>
        <td width="33%" align="center">{PAGENO}/{nbpg}</td>
        <td width="33%" style="text-align: right;">(seu nome completo)</td>
    </tr>
</table>');

// Write some HTML code:
$mpdf->WriteHTML($pagina);

// Output a PDF file directly to the browser
$mpdf->Output();
//$mpdf->Output('documento_assinado.pdf', 'I');
?>