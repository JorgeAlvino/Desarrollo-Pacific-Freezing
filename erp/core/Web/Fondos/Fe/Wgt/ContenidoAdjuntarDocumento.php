<?php

class Fondos_Fe_Wgt_ContenidoAdjuntarDocumento
{
    public function render()
    {
        $idFondoDetalle = $_POST['idItem'];
        $fondoIdSemanaProgramacionItem = $_POST['fondoIdSemanaProgramacionItem'];

        if (isset($_POST['idFondo'])) {
            $firstFondoDetalle = (array) (new R())->get(TBL_FONDO_DETALLE, 'fod_fon_id', $_POST['idFondo']);
            $idFondoDetalle = $firstFondoDetalle['fod_id'];
        }

        $volt = new Volt();
        $volt->test_the_if = true;

        $tblFondoDetale = new Fondos_Ds_FondoDetalle();
        $rsFondoDetalle = $tblFondoDetale->getRow(['fod_id' => $idFondoDetalle]);

        $tblFondo = new Fondos_Ds_Fondo();
        $rsFondo = $tblFondo->getRow(['fon_id' => $rsFondoDetalle['fod_fon_id']]);

        $tblEmpresa = new Personas_Ds_PersonaEmpresa();
        $tblEmpresaOrganizacion = new Personas_Ds_PersonaEmpresaOrganizacion();

        $rsEmpresasEntornoTrabajo = $tblEmpresa->getEmpresasEntornoTrabajoPersona();
        $idEmpresaEntornoTrabajo = $_SESSION[FE_USER_SESSION]['__persona_empresa_entorno_trabajo']['emp_id'];

        $tblEmpresaArea = new Empresas_Ds_EmpresaArea();
        $rsEmpresaAreas = $tblEmpresaArea->getLista();
        $idEmpresaArea = $_SESSION[FE_USER_SESSION]['__persona_empresa_area']['ema_id'];

        $tblPeriodoSemana = new Main_Ds_PeriodoSemana();
        $rsPeriodoSemanaRestantes = $tblPeriodoSemana->getPeriodoSemanaPosteriores();

        $tblLocalidades = new Main_Ds_Localidad();
        $rsLocalidades = $tblLocalidades->getAll();
        $idLocalidad = $tblLocalidades->getLocalidadSesion();

        $tblDcnClaseDocumento = new Documentos_Ds_DcnClaseDocumento();
        $rsClasesDocumento = $tblDcnClaseDocumento->getAllExcept(5);

        $tblDcnTipoDocumento = new Documentos_Ds_DcnTipoDocumento();
        $rsDcnTiposDocumento = $tblDcnTipoDocumento->getAll();

        $tblDcnTipoMotivo = new Documentos_Ds_DcnTipoMotivo();
        $rsDcnTipoMotivo = $tblDcnTipoMotivo->getAll();

        $tblDcnTipoPago = new Documentos_Ds_DcnTipoPago();
        $rsDcnTipoPago = $tblDcnTipoPago->getAll();

        $tblDcnFormaPago = new Documentos_Ds_DcnFormaPago();
        $rsDcnFormaPago = $tblDcnFormaPago->getAll();

        $tblFctTipoMoneda = new Facturacion_Ds_FctTipoMoneda();
        $rsFctTiposMoneda = $tblFctTipoMoneda->getAll();

        $listadoArchivosCargados = Documentos_Fe_Wgt_ListadoArchivosCargados::render();
        $listadoComplementos = Documentos_Fe_Wgt_ListadoComplementos::render();

        $tblDcnTipoArchivo = new Documentos_Ds_DcnTipoArchivo();
        $rsDcnTipoArchivo = $tblDcnTipoArchivo->getAll(['tia_estado' => 1]);

        $tblPeriodoSemanaIso = new Main_Ds_PeriodoSemanaIso();
        $rsPeriodoSemanaIsoRestantes = $tblPeriodoSemanaIso->getPeriodoSemanaPosteriores();
        $rsPeriodoSemanaIsoActual = $tblPeriodoSemanaIso->getPeriodoSemanaActual();

        $fechaRecepcion = new DateTime();

        $volt->rsFondoDetalle = $rsFondoDetalle;
        $volt->rsFondo = $rsFondo;
        $volt->rsEmpresasEntornoTrabajo = $rsEmpresasEntornoTrabajo;
        $volt->idEmpresaEntornoTrabajo = $idEmpresaEntornoTrabajo;
        $volt->rsEmpresaAreas = $rsEmpresaAreas;
        $volt->idEmpresaArea = $idEmpresaArea;
        $volt->rsLocalidades = $rsLocalidades;
        $volt->idLocalidad = $idLocalidad;
        $volt->rsClasesDocumento = $rsClasesDocumento;
        $volt->rsDcnTiposDocumento = $rsDcnTiposDocumento;
        $volt->rsDcnTiposDocumento = $rsDcnTiposDocumento;
        $volt->rsDcnTipoPago = $rsDcnTipoPago;
        $volt->rsDcnFormaPago = $rsDcnFormaPago;
        $volt->rsFctTiposMoneda = $rsFctTiposMoneda;
        $volt->listadoArchivosCargados = $listadoArchivosCargados;
        $volt->listadoComplementos = $listadoComplementos;
        $volt->rsDcnFormaPago = $rsDcnFormaPago;
        $volt->listaCondicionPago = $listaCondicionPago;
        $volt->fechaRecepcionFormat = $fechaRecepcion->format('d/m/Y');
        $volt->rsDcnTipoArchivo = $rsDcnTipoArchivo;
        $volt->rsPeriodoSemanaIsoRestantes = $rsPeriodoSemanaIsoRestantes;
        $volt->idFondoDetalle = $idFondoDetalle;
        $volt->fondoIdSemanaProgramacionItem = $fondoIdSemanaProgramacionItem;
        $volt->rsPeriodoSemanaIsoActual = $rsPeriodoSemanaIsoActual['pdi_id'];

        echo $volt->render(FONDOS_FE_DIR . DS . 'tpl' . DS . 'wgt_contenido_adjuntar_documento.tpl');
    }
}
