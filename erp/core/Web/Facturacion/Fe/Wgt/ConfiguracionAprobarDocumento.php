<?php

class Facturacion_Fe_Wgt_ConfiguracionAprobarDocumento
{
	public function render()
	{
		$idDocumento = $_POST['idDocumento'];

		$volt = new Volt();
		
    $volt->test_the_if = true;

		if($idDocumento != '')
		{
			$tblFctDocumento = new Facturacion_Ds_FctDocumento();

			$rsFctDocumento = $tblFctDocumento->getRow(['doc_id' => $idDocumento]);

			$fechaEmision = $tblFctDocumento->getFechaUltimaEmision($rsFctDocumento['doc_emp_id'], $rsFctDocumento['doc_tdd_id'], $rsFctDocumento['doc_dos_id']);

			$objFechaEmision = new DateTime($fechaEmision);

			//var_dump($objFechaEmision);

			$volt->fechaEmision = $objFechaEmision->format('d/m/Y');

			$volt->fechaEmisionFormatMin = $objFechaEmision->format('Y, M, d'); 

			$volt->rsFctDocumento = $rsFctDocumento;
		}
		else
		{
			$volt->msjError = 'No esta establecido el documento a aprobar';
		}
    
    echo $volt->render(FACTURACION_FE_DIR . DS . 'tpl' . DS . 'wgt_configuracion_aprobar_documento.tpl');
	}
}