<?php

class Documentos_Fe_Wgt_ListaFormaPagos
{
	public function render()
	{
		$idTipoPago = $_POST['idTipoPago'];
		$idFormaPago = $_POST['idFormaPago'];

		$tblDcnFormaPago = new Documentos_Ds_DcnFormaPago();

		$rsFormaPago = $tblDcnFormaPago->getAll(['dfp_dtp_id' => $idTipoPago]);

		$volt= new Volt();	  
	  $volt->test_the_if = true;

	  $volt->rsFormaPago = $rsFormaPago;
	  $volt->idFormaPago = $idFormaPago;

	  return $volt->render(DOCUMENTOS_FE_DIR . DS . 'tpl' . DS . 'wgt_lista_forma_pagos.tpl');

	}
}