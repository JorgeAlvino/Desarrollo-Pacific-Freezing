<?php

class Documentos_Fe_RegistroCargoDocumento
{
	public function render()
	{
		$tblEmpresa = new Personas_Ds_PersonaEmpresa();
    $tblEmpresaOrganizacion = new Personas_Ds_PersonaEmpresaOrganizacion();    

    $rsEmpresasEntornoTrabajo = $tblEmpresa->getEmpresasEntornoTrabajoPersona();
    $idEmpresaEntornoTrabajo = $_SESSION[FE_USER_SESSION]['__persona_empresa_entorno_trabajo']['emp_id'];

    $tblEmpresaArea = new Empresas_Ds_EmpresaArea();

    $rsEmpresaAreas = $tblEmpresaArea->getLista();

    $personaEmpresaArea = $_SESSION[FE_USER_SESSION]['__persona_empresa_area'];
    
    $tblPeriodoSemana = new Main_Ds_PeriodoSemana();
    $rsPeriodoSemanaRestantes = $tblPeriodoSemana->getPeriodoSemanaPosteriores();

    $tblLocalidades = new Main_Ds_Localidad();
    $rsLocalidades = $tblLocalidades->getAll();

    $idLocalidad = $tblLocalidades->getLocalidadSesion();

    $tblDcnClaseDocumento = new Documentos_Ds_DcnClaseDocumento();
    $rsClasesDocumento = $tblDcnClaseDocumento->getAll(['cdo_estado' => 1]);

    $tblDcnTipoDocumento = new Documentos_Ds_DcnTipoDocumento();
    $rsDcnTiposDocumento = $tblDcnTipoDocumento->getAll();

    $tblFctTipoMoneda = new Facturacion_Ds_FctTipoMoneda();
    $rsFctTiposMoneda = $tblFctTipoMoneda->getAll();                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                          
    
    $listadoArchivosCargados = Documentos_Fe_Wgt_ListadoArchivosCargados::render();

    $listadoComplementos = Documentos_Fe_Wgt_ListadoComplementos::render();

    $tblDcnComplemento = new Documentos_Ds_DcnComplemento();
    $rsComplemento = $tblDcnComplemento->getAll();

    $listaFormaPago = [['id' => 1, 'nombre' => 'Efectivo'], ['id' => 2, 'nombre' => 'Transferencia'], ['id' => 3, 'nombre' => 'Cheque']];

    $listaCondicionPago = [['id' => 1, 'nombre' => '30 días'], ['id' => 2, 'nombre' => '60 días'], ['id' => 3, 'nombre' => '90 días']];

    $fechaRecepcion = new DateTime();

		$volt = new Volt();
    $volt->test_the_if = true;

    $volt->rsEmpresasEntornoTrabajo = $rsEmpresasEntornoTrabajo;
    $volt->idEmpresaEntornoTrabajo = $idEmpresaEntornoTrabajo;
    $volt->rsEmpresaAreas = $rsEmpresaAreas;
    $volt->personaEmpresaArea = $personaEmpresaArea;
    $volt->rsLocalidades = $rsLocalidades;
    $volt->idLocalidad = $idLocalidad;
    $volt->rsClasesDocumento = $rsClasesDocumento;
    $volt->rsDcnTiposDocumento = $rsDcnTiposDocumento;
    $volt->rsFctTiposMoneda = $rsFctTiposMoneda;
    $volt->listadoArchivosCargados = $listadoArchivosCargados;
    $volt->listadoComplementos = $listadoComplementos;
    $volt->listaFormaPago = $listaFormaPago;
    $volt->listaCondicionPago = $listaCondicionPago;
    $volt->fechaRecepcionFormat = $fechaRecepcion->format('Y-m-d');
    $volt->rsComplemento = $rsComplemento;
    
    $volt->SessionSubModulo = 'Registro Cargo Documento';
	$volt->SessionModulo = 'Documentos';

    sendJson ($volt->render(DOCUMENTOS_FE_DIR . DS . 'tpl' . DS . 'registro_cargo_documento.tpl'));
	}
}