<?php

class Documentos_Fe_Wgt_ContenidoCalculosContablesNuevo
{
	public function render()
	{

		$idOrden = $_POST['idOrden'];
		//echo $idOrden.'||';
		$tblDcnDocumentoOrdenPago = new Documentos_Ds_DcnDocumentoOrdenPago();
		$rsDcnDocumentoOrdenPago = $tblDcnDocumentoOrdenPago->getRow(['op_id' => $idOrden]);
		
		$idDocumento = $rsDcnDocumentoOrdenPago['op_dcu_id'];

		$tblUsuario = new Usuarios_Ds_Usuario();
		$tblDcnDocumento = new Documentos_Ds_DcnDocumento();
		$tblFctTipoMonedaCambio = new Facturacion_Ds_FctTipoMonedaCambio();
		$tblFctTipoMoneda = new Facturacion_Ds_FctTipoMoneda();
		$tblDcnDocumentoRegimen = new Documentos_Ds_DcnDocumentoRegimen();

		$rsDcnDocumento = $tblDcnDocumento->getRow(['dcu_id' => $idDocumento]);
		$fechaEmision = validateDate($rsDcnDocumento['dcu_fecha_emision'],'Y-m-d');
		if($fechaEmision===FALSE){
			$fechaEmision= new DateTime();
		}
		$valorTipoCambio = $tblFctTipoMonedaCambio->tipoCambioFecha($fechaEmision->format('Y-m-d'));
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
		$volt->rsDcnDocumentoOrdenPago = $rsDcnDocumentoOrdenPago;

		echo $volt->render(DOCUMENTOS_FE_DIR . DS . 'tpl' . DS . 'wgt_contenido_calculos_contables_nuevo.tpl');
	}
}