<?php

class Documentos_Fe_Wgt_ListadoArchivosCargados
{
	public function render()
	{
		$volt= new Volt();
	  
	  $volt->test_the_if = true;

	  $archivosDocumento = $_SESSION['_prepareDocumento']['archivos'];

	  $volt->archivosDocumento = $archivosDocumento;

	  return $volt->render(DOCUMENTOS_FE_DIR . DS . 'tpl' . DS . 'wgt_listado_archivos_cargados.tpl');

	}
}