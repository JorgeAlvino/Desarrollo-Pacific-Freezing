<?php

class Documentos_Fe_Wgt_ContenidoCalculosContables
{
	public function render()
	{
		$idDocumento = $_POST['idDocumento'];

		$tblUsuario = new Usuarios_Ds_Usuario();
		$tblDcnDocumento = new Documentos_Ds_DcnDocumento();
		$tblFctTipoMonedaCambio = new Facturacion_Ds_FctTipoMonedaCambio();
		$tblFctTipoMoneda = new Facturacion_Ds_FctTipoMoneda();
		$tblDcnDocumentoRegimen = new Documentos_Ds_DcnDocumentoRegimen();

		$rsDcnDocumento = $tblDcnDocumento->getRow(['dcu_id' => $idDocumento]); //datos del documento de la tabla ws_dcn_documento 
		$valorTipoCambio = $tblFctTipoMonedaCambio->getTipoCambioFecha($rsDcnDocumento['dcu_fecha_emision']); //enviar mensaje de que no existe fecha de emisión si no encuentra
		
		$rsTipoMoneda = $tblFctTipoMoneda->getRow(['tim_id' => $rsDcnDocumento['dcu_tim_id']]);
		$rsTiposMonedas = $tblFctTipoMoneda->getAll();
		$rsDcnDocumentoRegimen = $tblDcnDocumentoRegimen->getRow(['dcr_dcu_id' => $rsDcnDocumento['dcu_id']]);

		$volt= new Volt();
		$volt->test_the_if = true;

		$volt->rsDcnDocumento = $rsDcnDocumento;
		$volt->valorTipoCambio = $valorTipoCambio;
		$volt->rsTipoMoneda = $rsTipoMoneda;
		$volt->rsTiposMonedas = $rsTiposMonedas;
		$volt->rsDcnDocumentoRegimen = $rsDcnDocumentoRegimen;

		if($_POST['idOrden'] != '')
		{
			$volt->idOrden = $_POST['idOrden'];
			
			if($_POST['tipoRegimen'] == 2)
			{
				echo $volt->render(DOCUMENTOS_FE_DIR . DS . 'tpl' . DS . 'wgt_contenido_calculos_contables_detraccion.tpl');
			}
			elseif($_POST['tipoRegimen'] == 4)
			{
				echo $volt->render(DOCUMENTOS_FE_DIR . DS . 'tpl' . DS . 'wgt_contenido_calculos_contables_percepcion.tpl');
			}
			
		}
		else
		{
			echo $volt->render(DOCUMENTOS_FE_DIR . DS . 'tpl' . DS . 'wgt_contenido_calculos_contables.tpl');
		}
		
	}
}