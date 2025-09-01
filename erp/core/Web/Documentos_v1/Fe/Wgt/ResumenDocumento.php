<?php

class Documentos_Fe_Wgt_ResumenDocumento
{
	public function render($idDocumento = '')
	{
		$volt= new Volt();
		$volt->test_the_if = true; 

		if($idDocumento != '')
		{
			$tblDcnDocumento = new Documentos_Ds_DcnDocumento;

			$verDocumento = $tblDcnDocumento->verificarVerDocumento($idDocumento);

			$volt->verDocumento = $verDocumento;

			if($verDocumento)
			{
				$tblEmpresa = new Empresas_Ds_Empresa();
				$tblEmpresaArea = new Empresas_Ds_EmpresaArea();
				$tblLocalidad = new Main_Ds_Localidad();
				$tblPersonaPersona = new Personas_Ds_PersonaPersona();
				$tblPersona = new Personas_Ds_Persona();
				$tblDcnClaseDocumento = new Documentos_Ds_DcnClaseDocumento();
				$tblDcnTipoDocumento = new Documentos_Ds_DcnTipoDocumento();
				$tblDcnFormaPago = new Documentos_Ds_DcnFormaPago();
				$tblFctTipoMoneda = new Facturacion_Ds_FctTipoMoneda();
				$tblDcnDocumentoDcnRemitenteCuenta = new Documentos_Ds_DcnDocumentoDcnRemitenteCuenta();
				$tblDcnDocumentoRegimen = new Documentos_Ds_DcnDocumentoRegimen();

				$rsDcnDocumento = $tblDcnDocumento->getRow(['dcu_id' => $idDocumento]);
				$rsEmpresa = $tblEmpresa->getRow(['emp_id' => $rsDcnDocumento['dcu_emp_id']]);
				$rsEmpresaArea = $tblEmpresaArea->getRow(['ema_id' => $rsDcnDocumento['dcu_ema_id']]);
				$rsLocalidad = $tblLocalidad->getRow(['loc_id' => $rsDcnDocumento['dcu_loc_id']]);
				$rsDcnClaseDocumento = $tblDcnClaseDocumento->getRow(['cdo_id' => $rsDcnDocumento['dcu_cdo_id']]);
				$rsDcnTipoDocumento = $tblDcnTipoDocumento->getRow(['tdo_id' => $rsDcnDocumento['dcu_tdo_id']]);
				$rsTipoMoneda = $tblFctTipoMoneda->getRow(['tim_id' => $rsDcnDocumento['dcu_tim_id']]);
				$rsFormaPago = $tblDcnFormaPago->getRow(['dfp_id' => $rsDcnDocumento['dcu_dfp_id']]);
				$rsDocumentoCuentas = $tblDcnDocumentoDcnRemitenteCuenta->getCuentasPorIdDocumento($idDocumento);
				$rsDcnDocumentoRegimen = $tblDcnDocumentoRegimen->getRow(['dcr_dcu_id' => $idDocumento]);

				$fechaRecepcion = new DateTime($rsDcnDocumento['dcu_fecha_recepcion']. ' ' . $rsDcnDocumento['dcu_hora_recepcion']);
				$rsDcnDocumento['dcu_fecha_recepcion_format'] = $fechaRecepcion->format('d/m/Y');
				$rsDcnDocumento['dcu_hora_recepcion_format'] = $fechaRecepcion->format('H:i:s');

				$fechaEmision = new DateTime($rsDcnDocumento['dcu_fecha_emision'] . ' ' . $rsDcnDocumento['dcu_hora_emision']);
				$rsDcnDocumento['dcu_fecha_emision_format'] = $fechaEmision->format('d/m/Y');

				$fechaVencimiento = new DateTime($rsDcnDocumento['dcu_fecha_vencimiento']);
				$rsDcnDocumento['dcu_fecha_vencimiento_format'] = $fechaVencimiento->format('d/m/Y');
				$rsDcnDocumento['dcu_semana_vencimiento_format'] = $fechaVencimiento->format('W');

				$volt->rsDcnDocumento = $rsDcnDocumento;
				$volt->rsEmpresa = $rsEmpresa;
				$volt->rsEmpresaArea = $rsEmpresaArea;
				$volt->rsLocalidad = $rsLocalidad;
				$volt->rsDcnClaseDocumento = $rsDcnClaseDocumento;
				$volt->rsDcnTipoDocumento = $rsDcnTipoDocumento;
				$volt->rsTipoMoneda = $rsTipoMoneda;
				$volt->rsFormaPago = $rsFormaPago;
				$volt->rsDcnDocumentoRegimen = $rsDcnDocumentoRegimen;

				if(count($rsDocumentoCuentas) > 0)
				{	  	
					$volt->rsDocumentoCuentas = $rsDocumentoCuentas;
				}
			}
		}
		return $volt->render(DOCUMENTOS_FE_DIR . DS . 'tpl' . DS . 'wgt_resumen_documento.tpl');
	}
}