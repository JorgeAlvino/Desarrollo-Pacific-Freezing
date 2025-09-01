<?php

class Encuestas_Fe_Wgt_ContenidoEditarEncuesta
{
	public function render()
	{
		$idEncuesta = $_POST['idEncuesta'];

		$tblEncuesta = new Encuestas_Ds_Encuesta();

		$rsEncuesta = $tblEncuesta->getRow(['enc_id' => $idEncuesta]);

		$volt= new Volt();
		$volt->test_the_if = true;

		$volt->rsEncuesta = $rsEncuesta;

		return $volt->render(ENCUESTAS_FE_DIR . DS . 'tpl' . DS . 'wgt_editar_encuesta.tpl');
	}
}