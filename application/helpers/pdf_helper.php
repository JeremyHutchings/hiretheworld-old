<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

function pdf_create($html, $filename, $stream=FALSE)

{

    require_once("pdf/dompdf_config.inc.php");



    $dompdf = new DOMPDF();

    $dompdf->load_html($html);

    $dompdf->render();

    if ($stream) {

        $dompdf->stream($filename.".pdf");

    } else {

        file_put_contents("./system/application/files/$filename.pdf", $dompdf->output());

    }
}
?>