<?php

class Documentos_Fe_ModificarDocumento
{
	public function render()
	{
		$idDocumento = bmgPrm(2);

		$tblDcnDocumento = new Documentos_Ds_DcnDocumento();
		$tblDcnDocumentoSunat = new Documentos_Ds_DcnDocumentoSunat();

		if ($idDocumento != '') {
			$rsDcnDocumento = $tblDcnDocumento->getRow(['dcu_id' => $idDocumento]);
			$rsDcnDocumentoSunat = $tblDcnDocumentoSunat->getRow(['dcs_dcu_id' => $idDocumento]);
		}

		$tblEmpresa = new Personas_Ds_PersonaEmpresa();

		$rsEmpresasEntornoTrabajo = $tblEmpresa->getEmpresasEntornoTrabajoPersona();
		$idEmpresaEntornoTrabajo = $_SESSION[FE_USER_SESSION]['__persona_empresa_entorno_trabajo']['emp_id'];

		$tblEmpresaArea = new Empresas_Ds_EmpresaArea();

		$rsEmpresaAreas = $tblEmpresaArea->getLista();

		$personaEmpresaArea = $_SESSION[FE_USER_SESSION]['__persona_empresa_area'];

		$tblPeriodoSemana = new Main_Ds_PeriodoSemana();

		$tblLocalidades = new Main_Ds_Localidad();
		$rsLocalidades = $tblLocalidades->getAll();

		$idLocalidad = $tblLocalidades->getLocalidadSesion();

		$tblDcnClaseDocumento = new Documentos_Ds_DcnClaseDocumento();
		$rsClasesDocumento = $tblDcnClaseDocumento->getAll(['cdo_estado' => 1]);

		$tblDcnTipoDocumento = new Documentos_Ds_DcnTipoDocumento();
		$rsDcnTiposDocumento = $tblDcnTipoDocumento->getAll();

		$tblDcnTipoDocumento = new Documentos_Ds_DcnTipoDocumento();
		$rsDcnTiposDocumento = $tblDcnTipoDocumento->getAll();

		$tblDcnTipoMotivo = new Documentos_Ds_DcnTipoMotivo();
		$rsDcnTiposMotivo = $tblDcnTipoMotivo->getAll(['dtm_estado' => 1, 'dtm_tdo_id' => $rsDcnDocumento['dcu_tdo_id']]);

		$tblDcnTipoPago = new Documentos_Ds_DcnTipoPago();

		if ($rsDcnDocumento['dcu_fod_id'] != '') { // VIA FONDOS
			$rsDcnTipoPago = $tblDcnTipoPago->getAll();
		} else { // VIA DOCUMENTOS
			$rsDcnTipoPago = $tblDcnTipoPago->getAll(['dtp_id' => 2]);
		}

		$tblDcnFormaPago = new Documentos_Ds_DcnFormaPago();
		$rsDcnFormaPago = $tblDcnFormaPago->getAll();

		$tblFctTipoMoneda = new Facturacion_Ds_FctTipoMoneda();
		$rsFctTiposMoneda = $tblFctTipoMoneda->getAll();

		$tblFctTipoNotaCredito = new Facturacion_Ds_FctTipoNotaCredito();
		$rsFctTiposNotaCredito = $tblFctTipoNotaCredito->getAll();

		$listadoArchivosGuardados = (new Documentos_Fe_Wgt_ListadoArchivosGuardados())->render($idDocumento);

		$tblDcnTipoArchivo = new Documentos_Ds_DcnTipoArchivo();
		$rsDcnTipoArchivo = $tblDcnTipoArchivo->getAll(['tia_estado' => 1]);

		$tblPeriodoSemanaIso = new Main_Ds_PeriodoSemanaIso();
		$rsPeriodoSemanaIsoRestantes = $tblPeriodoSemanaIso->getPeriodoSemanaPosteriores();
		$rsPeriodoSemanaIso = $tblPeriodoSemanaIso->getRow(['pdi_id' => $rsDcnDocumento['dcu_pdi_id']]);
		$fechaSemanaInicio = new DateTime($rsPeriodoSemanaIso['pdi_fecha_inicio']);
		$fechaSemanaFin = new DateTime($rsPeriodoSemanaIso['pdi_fecha_fin']);
		$rsPeriodoSemanaIso['pdi_fecha_inicio_format'] = $fechaSemanaInicio->format('d/m/Y');
		$rsPeriodoSemanaIso['pdi_fecha_fin_format'] = $fechaSemanaFin->format('d/m/Y');

		$fechaRecepcion = new DateTime();

		$fechaVencimiento = new DateTime($rsDcnDocumento['dcu_fecha_vencimiento']);
		$rsDcnDocumento['dcu_semana_vencimiento_format'] = $fechaVencimiento->format('W');

		$tblUsuario = new Usuarios_Ds_Usuario();
		$rsUsuario = $tblUsuario->getRow(['usu_id' => $_SESSION[FE_USER_SESSION]['usu_id']]);
		if ($rsUsuario['usu_nuevo_permiso'] == 0) {
			$tipoUsuario = (new Usuarios_Ds_UsuarioModulo())->getTipoUsuario($_SESSION[FE_USER_SESSION]['usu_id'], MOD_SUB_DOCUMENTO);
		} elseif ($rsUsuario['usu_nuevo_permiso'] == 1) {
			$tipoUsuario = (new Usuarios_Ds_UsuarioEmpresaLocalidadModuloPermiso())->getTipoUsuario($_SESSION[FE_USER_SESSION]['usu_id'], $_SESSION[FE_USER_SESSION]['__persona_empresa_entorno_trabajo']['emp_id'], $_SESSION[FE_USER_SESSION]['__persona_empresa_organizacion_entorno_trabajo']['emo_loc_id'], MOD_SUB_DOCUMENTO);
		}

		$volt = new Volt();

		$volt->rsDcnDocumento = $rsDcnDocumento;
		$volt->rsDcnDocumentoSunat = $rsDcnDocumentoSunat;
		$volt->rsEmpresasEntornoTrabajo = $rsEmpresasEntornoTrabajo;
		$volt->idEmpresaEntornoTrabajo = $idEmpresaEntornoTrabajo;
		$volt->rsEmpresaAreas = $rsEmpresaAreas;
		$volt->personaEmpresaArea = $personaEmpresaArea;
		$volt->rsLocalidades = $rsLocalidades;
		$volt->idLocalidad = $idLocalidad;
		$volt->rsClasesDocumento = $rsClasesDocumento;
		$volt->rsDcnTiposDocumento = $rsDcnTiposDocumento;
		$volt->rsDcnTiposMotivo = $rsDcnTiposMotivo;
		$volt->rsDcnTipoPago = $rsDcnTipoPago;
		$volt->rsDcnFormaPago = $rsDcnFormaPago;
		$volt->rsFctTiposMoneda = $rsFctTiposMoneda;
		$volt->listadoArchivosGuardados = $listadoArchivosGuardados;
		$volt->rsDcnFormaPago = $rsDcnFormaPago;
		$volt->fechaRecepcionFormat = $fechaRecepcion->format('Y-m-d');
		$volt->rsDcnTipoArchivo = $rsDcnTipoArchivo;
		$volt->rsPeriodoSemanaIsoRestantes = $rsPeriodoSemanaIsoRestantes;
		$volt->rsPeriodoSemanaIso = $rsPeriodoSemanaIso;
		$volt->tipoUsuario = $tipoUsuario;
		
		$volt->SessionSubModulo = 'Modificar Documento';
		$volt->SessionModulo = 'Documentos';

		sendJson($volt->render(DOCUMENTOS_FE_DIR . DS . 'tpl' . DS . 'modificar_documento.tpl'));
	}
}
