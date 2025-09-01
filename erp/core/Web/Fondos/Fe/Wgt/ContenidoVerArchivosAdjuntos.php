<?php

class Fondos_Fe_Wgt_ContenidoVerArchivosAdjuntos
{
	public function render()
	{
		$idRendicion = $_POST['idRendicion'];

		$tblFondoRendicionArchivo = new Fondos_Ds_FondoRendicionArchivo();
		$rsFondoRendicionArchivo = $tblFondoRendicionArchivo->getArchivosByRendicion($idRendicion);

		$volt= new Volt();
		$volt->test_the_if = true;

		$volt->rsFondoRendicionArchivo = $rsFondoRendicionArchivo;  

		echo $volt->render(FONDOS_FE_DIR . DS . 'tpl' . DS . 'wgt_contenido_ver_archivos_adjuntos.tpl');
	}
}