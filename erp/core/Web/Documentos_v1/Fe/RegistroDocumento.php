<?php

class Documentos_Fe_RegistroDocumento
{
	public function render()
	{
		$volt = new Volt();

		$tblEmpresa = new Personas_Ds_PersonaEmpresa();

		$rsEmpresasEntornoTrabajo = $tblEmpresa->getEmpresasEntornoTrabajoPersona();
		$idEmpresaEntornoTrabajo = $_SESSION[FE_USER_SESSION]['__persona_empresa_entorno_trabajo']['emp_id'];

		$tblEmpresaArea = new Empresas_Ds_EmpresaArea();
		$rsEmpresaAreas = $tblEmpresaArea->getLista();
		$personaEmpresaArea = $_SESSION[FE_USER_SESSION]['__persona_empresa_area'];

		$tblLocalidades = new Main_Ds_Localidad();
		$rsLocalidades = $tblLocalidades->getLocalidadesAsignadas($idEmpresaEntornoTrabajo, $_SESSION[FE_USER_SESSION]['__persona']['prs_id']);
		$idLocalidad = $tblLocalidades->getLocalidadSesion();

		$tblDcnClaseDocumento = new Documentos_Ds_DcnClaseDocumento();
		$rsClasesDocumento = $tblDcnClaseDocumento->getAllExcept(2); // Excepto documentos internos

		$tblDcnTipoDocumento = new Documentos_Ds_DcnTipoDocumento();
		$rsDcnTiposDocumento = $tblDcnTipoDocumento->getAll();

		$tblDcnTipoMotivo = new Documentos_Ds_DcnTipoMotivo();
		$rsDcnTipoMotivo = $tblDcnTipoMotivo->getAll();

		$tblDcnTipoPago = new Documentos_Ds_DcnTipoPago();
		$rsDcnTipoPago = $tblDcnTipoPago->getAll(['dtp_id' => 2]);

		$tblDcnFormaPago = new Documentos_Ds_DcnFormaPago();
		$rsDcnFormaPago = $tblDcnFormaPago->getAll(['dfp_estado' => 1]);

		$tblFctTipoMoneda = new Facturacion_Ds_FctTipoMoneda();
		$rsFctTiposMoneda = $tblFctTipoMoneda->getAll();

		$tblFctTipoNotaCredito = new Facturacion_Ds_FctTipoNotaCredito();
		$rsFctTiposNotaCredito = $tblFctTipoNotaCredito->getAll();

		$tblFctTipoNotaDebito = new Facturacion_Ds_FctTipoNotaDebito();
		$rsFctTiposNotaDebito = $tblFctTipoNotaDebito->getAll();

		$listadoArchivosCargados = (new Documentos_Fe_Wgt_ListadoArchivosCargados())->render();

		$tblDcnTipoArchivo = new Documentos_Ds_DcnTipoArchivo();
		$rsDcnTipoArchivo = $tblDcnTipoArchivo->getAll(['tia_estado' => 1]);

		$tblPeriodoSemanaIso = new Main_Ds_PeriodoSemanaIso();
		$rsPeriodoSemanaIsoRestantes = $tblPeriodoSemanaIso->getPeriodoSemanaPosteriores();

		$fechaRecepcion = new DateTime();
		
		$LocalidadActual = [$_SESSION[FE_USER_SESSION]['__persona_empresa_organizacion_entorno_trabajo']['emo_loc_id'], 
							$_SESSION[FE_USER_SESSION]['__persona_empresa_organizacion_entorno_trabajo']['emo_organizacion']
						   ];
							   
		$EmpresaActual = [$_SESSION[FE_USER_SESSION]['__persona_empresa_entorno_trabajo']['emp_id'],
						  $_SESSION[FE_USER_SESSION]['__persona_empresa_entorno_trabajo']['emp_nombre']
						 ];
		
		if($_GET["key"] != ''){
			$volt->validDocNuevo = 1;
		}
		
		
		$volt->EmpresaActual = $EmpresaActual;
		$volt->LocalidadActual = $LocalidadActual;
		
		$volt->rsEmpresasEntornoTrabajo = $rsEmpresasEntornoTrabajo;
		$volt->idEmpresaEntornoTrabajo = $idEmpresaEntornoTrabajo;
		$volt->rsEmpresaAreas = $rsEmpresaAreas;
		$volt->personaEmpresaArea = $personaEmpresaArea;
		$volt->rsLocalidades = $rsLocalidades;
		$volt->idLocalidad = $idLocalidad;
		$volt->rsClasesDocumento = $rsClasesDocumento;
		$volt->rsDcnTiposDocumento = $rsDcnTiposDocumento;
		$volt->rsDcnTipoMotivo = $rsDcnTipoMotivo;
		$volt->rsDcnTipoPago = $rsDcnTipoPago;
		$volt->rsDcnFormaPago = $rsDcnFormaPago;
		$volt->rsFctTiposMoneda = $rsFctTiposMoneda;
		$volt->rsFctTiposNotaCredito = $rsFctTiposNotaCredito;
		$volt->rsFctTiposNotaDebito = $rsFctTiposNotaDebito;
		$volt->importeConvertidoSoles = importeConvertidoSoles;
		$volt->listadoArchivosCargados = $listadoArchivosCargados;
		$volt->listaCondicionPago = $listaCondicionPago;
		$volt->fechaRecepcionFormat = $fechaRecepcion->format('Y-m-d');
		$volt->rsDcnTipoArchivo = $rsDcnTipoArchivo;
		$volt->rsPeriodoSemanaIsoRestantes = $rsPeriodoSemanaIsoRestantes;
		
		$volt->SessionSubModulo = 'Registro Documento';
		$volt->SessionModulo = 'Documentos';

		sendJson($volt->render(DOCUMENTOS_FE_DIR . DS . 'tpl' . DS . 'registro_documento.tpl'));
	}
}
