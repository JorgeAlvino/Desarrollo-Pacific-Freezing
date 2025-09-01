<?php

class Fondos_Fe_Wgt_ContenidoVerArchivo
{
	public function render()
	{
		$idArchivo = $_POST['idArchivo'];

		$tblFondoRendicionArchivo = new Fondos_Ds_FondoRendicionArchivo();
		$rsFondoRendicionArchivo = $tblFondoRendicionArchivo->getRow(['rar_id' => $idArchivo]);

		$tblFondoRendicion = new Fondos_Ds_FondoRendicion();
		$rsFondoRendicion = $tblFondoRendicion->getRow(['fre_id' => $rsFondoRendicionArchivo['rar_fre_id']]);

		$volt= new Volt();
		$volt->test_the_if = true;

		$volt->rsFondoRendicionArchivo = $rsFondoRendicionArchivo;
		$volt->rsFondoRendicion = $rsFondoRendicion;

		echo $volt->render(FONDOS_FE_DIR . DS . 'tpl' . DS . 'wgt_contenido_ver_archivo.tpl');
	}
}