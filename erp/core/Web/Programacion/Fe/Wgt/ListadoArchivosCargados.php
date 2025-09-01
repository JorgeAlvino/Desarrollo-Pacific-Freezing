<?php

class Programacion_Fe_Wgt_ListadoArchivosCargados
{
	public function render()
	{
		$volt= new Volt();
	  
	  $volt->test_the_if = true;

	  $archivosOrdenPago = $_SESSION['_prepareEjecutarOrdenPago']['archivos'];

	  $volt->archivosOrdenPago = $archivosOrdenPago;

	  return $volt->render(PROGRAMACION_FE_DIR . DS . 'tpl' . DS . 'wgt_listado_archivos_cargados.tpl');

	}
}