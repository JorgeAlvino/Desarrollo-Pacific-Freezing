<?php

class Documentos_Fe_Wgt_ContenidoRegularizarDocumento
{
	public function render()
	{
		$idDocumento = $_POST['idDocumento'];

		$volt = new Volt();
    	$volt->test_the_if = true;

		$tblDcnDocumento = new Documentos_Ds_DcnDocumento();
		$rsDcnDocumento = $tblDcnDocumento->getRow(['dcu_id' => $idDocumento]);

		$tblEmpresa = new Personas_Ds_PersonaEmpresa();
		$rsEmpresa = $tblEmpresa->getEmpresasEntornoTrabajoPersona();

		$tblEmpresaArea = new Empresas_Ds_EmpresaArea();
		$rsEmpresaArea = $tblEmpresaArea->getLista();

		$tblLocalidad = new Main_Ds_Localidad();
		$rsLocalidad = $tblLocalidad->getAll();

		$tblDcnClaseDocumento = new Documentos_Ds_DcnClaseDocumento();
		$rsDcnClaseDocumento = $tblDcnClaseDocumento->getAll();

		$tblDcnTipoDocumento = new Documentos_Ds_DcnTipoDocumento();
		$rsDcnTipoDocumento = $tblDcnTipoDocumento->getAllMatching($rsDcnDocumento['dcu_cdo_id'], 'Factura', 'tdo_id');

		$tblDcnTipoPago = new Documentos_Ds_DcnTipoPago();
		$rsDcnTipoPago = $tblDcnTipoPago->getAll();

		$tblDcnFormaPago = new Documentos_Ds_DcnFormaPago();
		$rsDcnFormaPago = $tblDcnFormaPago->getAll();

		$tblFctTipoMoneda = new Facturacion_Ds_FctTipoMoneda();
		$rsFctTipoMoneda = $tblFctTipoMoneda->getAll();

		$listadoArchivosGuardados = Documentos_Fe_Wgt_ListadoArchivosGuardados::render($idDocumento);

		$tblDcnTipoArchivo = new Documentos_Ds_DcnTipoArchivo();
	    $rsDcnTipoArchivo = $tblDcnTipoArchivo->getAll(['tia_estado' => 1]);

		$fechaRecepcion = new DateTime();

		$volt->idDocumento = $idDocumento;
		$volt->rsDcnDocumento = $rsDcnDocumento;
		$volt->rsEmpresa = $rsEmpresa;
		$volt->rsEmpresaArea = $rsEmpresaArea;
		$volt->rsLocalidad = $rsLocalidad;
		$volt->rsDcnClaseDocumento = $rsDcnClaseDocumento;
		$volt->rsDcnTipoDocumento = $rsDcnTipoDocumento;
		$volt->rsDcnTipoPago = $rsDcnTipoPago;
		$volt->rsDcnFormaPago = $rsDcnFormaPago;
		$volt->rsFctTipoMoneda = $rsFctTipoMoneda;
		$volt->listadoArchivosGuardados = $listadoArchivosGuardados;
		$volt->fechaRecepcionFormat = $fechaRecepcion->format('d/m/Y');
		$volt->rsDcnTipoArchivo = $rsDcnTipoArchivo;

		echo $volt->render(DOCUMENTOS_FE_DIR . DS . 'tpl' . DS . 'wgt_contenido_regularizar_documento.tpl');
	}
}