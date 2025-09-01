<?php

class Documentos_Fe_Wgt_VistaDocumento
{
	public function render($idDocumento = '')
	{
		$volt= new Volt();	  
	  $volt->test_the_if = true; 

		if($idDocumento != '')
		{
			$tblDcnDocumento = new Documentos_Ds_DcnDocumento();
			$tblDncDocumentoSunat = new Documentos_Ds_DcnDocumentoSunat();
			$tblEmpresa = new Empresas_Ds_Empresa();
      $tblEmpresaArea = new Empresas_Ds_EmpresaArea();
      $tblLocalidad = new Main_Ds_Localidad();
      $tblPersonaPersona = new Personas_Ds_PersonaPersona();
      $tblPersona = new Personas_Ds_Persona();
      $tblDcnClaseDocumento = new Documentos_Ds_DcnClaseDocumento();
      $tblDcnTipoDocumento = new Documentos_Ds_DcnTipoDocumento();
      $tblDcnTipoPago = new Documentos_Ds_DcnTipoPago();
    	$tblDcnFormaPago = new Documentos_Ds_DcnFormaPago();
      $tblFctTipoMoneda = new Facturacion_Ds_FctTipoMoneda();
      $tblDcnDocumentoDcnComplemento = new Documentos_Ds_DcnDocumentoDcnComplemento();
      $tblDcnDocumentoArchivo = new Documentos_Ds_DcnDocumentoArchivo();

    	$rsDcnDocumento = $tblDcnDocumento->getRow(['dcu_id' => $idDocumento]);    	

    	if($rsDcnDocumento !== FALSE)
    	{
    		$fechaEmision = new DateTime($rsDcnDocumento['dcu_fecha_emision'] . ' ' . $rsDcnDocumento['dcu_hora_emision']);
    		$rsDcnDocumento['dcu_fecha_emision_format'] = $fechaEmision->format('d/m/Y');

    		$fechaRecepcion = new DateTime($rsDcnDocumento['dcu_fecha_recepcion'] . ' ' . $rsDcnDocumento['dcu_hora_recepcion']);
    		$rsDcnDocumento['dcu_fecha_recepcion_format'] = $fechaRecepcion->format('d/m/Y');
    		$rsDcnDocumento['dcu_hora_recepcion_format'] = $fechaRecepcion->format('H:i:s');

    		$fechaVencimiento = new DateTime($rsDcnDocumento['dcu_fecha_vencimiento']);
    		$rsDcnDocumento['dcu_fecha_vencimiento_format'] = $fechaVencimiento->format('d/m/Y');
    		$rsDcnDocumento['dcu_semana_vencimiento_format'] = $fechaVencimiento->format('W');

    		$rsDcnDocumentoSunat = $tblDncDocumentoSunat->getRow(['dcs_dcu_id' => $idDocumento]);
	      $rsEmpresa = $tblEmpresa->getRow(['emp_id' => $rsDcnDocumento['dcu_emp_id']]);
	      $rsEmpresaArea = $tblEmpresaArea->getRow(['ema_id' => $rsDcnDocumento['dcu_ema_id']]);
	      $rsLocalidad = $tblLocalidad->getRow(['loc_id' => $rsDcnDocumento['dcu_loc_id']]);
	      $rsDcnClaseDocumento = $tblDcnClaseDocumento->getRow(['cdo_id' => $rsDcnDocumento['dcu_cdo_id']]);
	      $rsDcnTipoDocumento = $tblDcnTipoDocumento->getRow(['tdo_id' => $rsDcnDocumento['dcu_tdo_id']]);
	      $rsDcnTipoPago = $tblDcnTipoPago->getRow(['dtp_id' => $rsDcnDocumento['dcu_dtp_id']]);
      	$rsDcnFormaPago = $tblDcnFormaPago->getRow(['dfp_id' => $rsDcnDocumento['dcu_dfp_id']]);
	      $rsTipoMoneda = $tblFctTipoMoneda->getRow(['tim_id' => $rsDcnDocumento['dcu_tim_id']]);
	      $rsDocumentoComplementos = $tblDcnDocumentoDcnComplemento->getDocumentosComplementos($idDocumento);
	      $rsDocumentoArchivo = $tblDcnDocumentoArchivo->getAll(['dca_dcu_id' => $idDocumento, 'dca_estado' => 1]);
    	}

    	$volt->rsDcnDocumento = $rsDcnDocumento;
    	$volt->rsDcnDocumentoSunat = $rsDcnDocumentoSunat;
      $volt->rsEmpresa = $rsEmpresa;
      $volt->rsEmpresaArea = $rsEmpresaArea;
      $volt->rsLocalidad = $rsLocalidad;
      $volt->rsDcnClaseDocumento = $rsDcnClaseDocumento;
      $volt->rsDcnTipoDocumento = $rsDcnTipoDocumento;
      $volt->rsDcnTipoPago = $rsDcnTipoPago;
      $volt->rsDcnFormaPago = $rsDcnFormaPago;
      $volt->rsTipoMoneda = $rsTipoMoneda;
      $volt->rsDocumentoComplementos = $rsDocumentoComplementos;
      $volt->rsDocumentoArchivo = $rsDocumentoArchivo;

	  	$volt->rsTiposDocumento = $rsTiposDocumento;
	  	$volt->idTipo = $idTipo;
		}

	  return $volt->render(DOCUMENTOS_FE_DIR . DS . 'tpl' . DS . 'wgt_vista_documento.tpl');

	}
}