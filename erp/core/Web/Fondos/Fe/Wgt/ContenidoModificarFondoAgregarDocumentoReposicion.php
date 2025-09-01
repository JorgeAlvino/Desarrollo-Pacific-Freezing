<?php

class Fondos_Fe_Wgt_ContenidoModificarFondoAgregarDocumentoReposicion
{
    public function render()
    {
        $idFondo = $_POST['idFondo'];
        $motivo = $_POST['motivo'];

        $rsFondo = (array) (new R())->get(TBL_FONDO, 'fon_id', $idFondo);

        //Clase de documento (Financiero, Interno, Servicios públicos, Otros)
        $tblDcnClaseDocumento = new Documentos_Ds_DcnClaseDocumento();
        $rsClasesDocumento = $tblDcnClaseDocumento->getAllExcept(5);

        //Tipo de documento
        $tblDcnTipoDocumento = new Documentos_Ds_DcnTipoDocumento();
        $rsDcnTiposDocumento = $tblDcnTipoDocumento->getAll(['tdo_estado' => 1]);

        //Fecha recepción
        $fechaRecepcion = new DateTime();

        //Empresa
        $rsEmpresaEntornoTrabajo = [
            'emp_id' => $_SESSION[FE_USER_SESSION]['__persona_empresa_entorno_trabajo']['emp_id'],
            'emp_nombre' => $_SESSION[FE_USER_SESSION]['__persona_empresa_entorno_trabajo']['emp_nombre'],
        ];

        //Área
        $tblEmpresaArea = new Empresas_Ds_EmpresaArea();
        $rsEmpresaAreas = $tblEmpresaArea->getLista();
        foreach ($rsEmpresaAreas as $areas) {
            if ($areas['id'] == $rsFondo['fon_ema_id']) {
                $rsEmpresaArea = [
                    'id' => $areas['id'],
                    'nombre' => $areas['nombre'],
                ];
            }
        }

        //Localidad
        $tblLocalidades = new Main_Ds_Localidad();
        $rsLocalidades = $tblLocalidades->getAll();
        foreach ($rsLocalidades as $localidades) {
            if ($localidades['loc_id'] == $rsFondo['fon_loc_id']) {
                $rsLocalidad = [
                    'loc_id' => $localidades['loc_id'],
                    'loc_nombre' => $localidades['loc_nombre'],
                ];
            }
        }

        //Moneda
        $tblTipoMonedas = new Facturacion_Ds_FctTipoMoneda();
        $rsTipoMonedas = $tblTipoMonedas->getAll();
        foreach ($rsTipoMonedas as $monedas) {
            if ($monedas['tim_id'] == $rsFondo['fon_tim_id']) {
                $rsTipoMoneda = [
                    'tim_id' => $monedas['tim_id'],
                    'tim_descripcion' => $monedas['tim_descripcion'],
                ];
            }
        }

        //Tipo de pago
        $tblDcnTipoPagos = new Documentos_Ds_DcnTipoPago();
        $rsDcnTipoPagos = $tblDcnTipoPagos->getAll();
        foreach ($rsDcnTipoPagos as $tipoPagos) {
            if ($tipoPagos['dtp_id'] == $rsFondo['fon_ptp_id']) {
                $rsDcnTipoPago = [
                    'dtp_id' => $tipoPagos['dtp_id'],
                    'dtp_nombre' => $tipoPagos['dtp_nombre'],
                ];
            }
        }

        //Forma de pago
        $tblDcnFormaPagos = new Documentos_Ds_DcnFormaPago();
        $rsDcnFormaPagos = $tblDcnFormaPagos->getAll();
        foreach ($rsDcnFormaPagos as $formaPagos) {
            if ($formaPagos['dfp_id'] == $rsFondo['fon_pfp_id']) {
                $rsDcnFormaPago = [
                    'dfp_id' => $formaPagos['dfp_id'],
                    'dfp_nombre' => $formaPagos['dfp_nombre'],
                ];
            }
        }

        //Tipo de motivo
        $tblDcnTipoMotivo = new Documentos_Ds_DcnTipoMotivo();
        $rsDcnTipoMotivo = $tblDcnTipoMotivo->getAll();

        //Lista de archivos cargados
        $listadoArchivosCargados = (new Documentos_Fe_Wgt_ListadoArchivosCargados)->render();

        //Tipos de archivos
        $tblDcnTipoArchivo = new Documentos_Ds_DcnTipoArchivo();
        $rsDcnTipoArchivo = $tblDcnTipoArchivo->getAllInOrder(['tia_estado' => 1], 'tia_nombre');

        $volt = new Volt();
        $volt->rsFondo = $rsFondo;
        $volt->motivo = $motivo;
        $volt->rsClasesDocumento = $rsClasesDocumento;
        $volt->rsDcnTiposDocumento = $rsDcnTiposDocumento;
        $volt->fechaRecepcion = $fechaRecepcion->format('d/m/Y');
        $volt->rsEmpresaEntornoTrabajo = $rsEmpresaEntornoTrabajo;
        $volt->rsEmpresaArea = $rsEmpresaArea;
        $volt->rsLocalidad = $rsLocalidad;
        $volt->rsTipoMoneda = $rsTipoMoneda;
        $volt->rsDcnTipoPago = $rsDcnTipoPago;
        $volt->rsDcnFormaPago = $rsDcnFormaPago;
        $volt->rsDcnTipoMotivo = $rsDcnTipoMotivo;
        $volt->listadoArchivosCargados = $listadoArchivosCargados;
        $volt->rsDcnTipoArchivo = $rsDcnTipoArchivo;

        echo $volt->render(FONDOS_FE_DIR . DS . 'tpl' . DS . 'wgt_contenido_modificar_fondo_agregar_documento_reposicion.tpl');
    }
}
