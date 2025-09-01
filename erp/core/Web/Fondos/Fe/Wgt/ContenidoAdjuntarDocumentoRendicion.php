<?php

class Fondos_Fe_Wgt_ContenidoAdjuntarDocumentoRendicion
{
    public function render()
    {
        $_idFondoTemporal = $_POST['idFondoTemporal'];
        $_semanaProgramacion = $_POST['semanaProgramacion'];
        $_idPeriodoSemana = $_POST['idPeriodoSemana'];
        $_area = $_POST['area'];
        $_localidad = $_POST['localidad'];
        $_moneda = $_POST['moneda'];
        $_tipoPago = $_POST['tipoPago'];
        $_formaPago = $_POST['formaPago'];
        $_motivo = $_POST['motivo'];

        $volt = new Volt();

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
            'emp_id'        => $_SESSION[FE_USER_SESSION]['__persona_empresa_entorno_trabajo']['emp_id'],
            'emp_nombre'    => $_SESSION[FE_USER_SESSION]['__persona_empresa_entorno_trabajo']['emp_nombre'],
        ];

        //Área
        $tblEmpresaArea = new Empresas_Ds_EmpresaArea();
        $rsEmpresaAreas = $tblEmpresaArea->getLista();
        foreach ($rsEmpresaAreas as $areas) {
            if ($areas['id'] == $_area) {
                $rsEmpresaArea = [
                    'id'        => $areas['id'],
                    'nombre'    => $areas['nombre'],
                ];
            }
        }

        //Localidad
        $tblLocalidades = new Main_Ds_Localidad();
        $rsLocalidades = $tblLocalidades->getAll();
        foreach ($rsLocalidades as $localidades) {
            if ($localidades['loc_id'] == $_localidad) {
                $rsLocalidad = [
                    'loc_id'        => $localidades['loc_id'],
                    'loc_nombre'    => $localidades['loc_nombre'],
                ];
            }
        }

        //Moneda
        $tblTipoMonedas = new Facturacion_Ds_FctTipoMoneda();
        $rsTipoMonedas = $tblTipoMonedas->getAll();
        foreach ($rsTipoMonedas as $monedas) {
            if ($monedas['tim_id'] == $_moneda) {
                $rsTipoMoneda = [
                    'tim_id'            => $monedas['tim_id'],
                    'tim_descripcion'   => $monedas['tim_descripcion'],
                ];
            }
        }

        //Tipo de pago
        $tblDcnTipoPagos = new Documentos_Ds_DcnTipoPago();
        $rsDcnTipoPagos = $tblDcnTipoPagos->getAll();
        foreach ($rsDcnTipoPagos as $tipoPagos) {
            if ($tipoPagos['dtp_id'] == $_tipoPago) {
                $rsDcnTipoPago = [
                    'dtp_id'        => $tipoPagos['dtp_id'],
                    'dtp_nombre'    => $tipoPagos['dtp_nombre'],
                ];
            }
        }

        //Forma de pago
        $tblDcnFormaPagos = new Documentos_Ds_DcnFormaPago();
        $rsDcnFormaPagos = $tblDcnFormaPagos->getAll();
        foreach ($rsDcnFormaPagos as $formaPagos) {
            if ($formaPagos['dfp_id'] == $_formaPago) {
                $rsDcnFormaPago = [
                    'dfp_id'        => $formaPagos['dfp_id'],
                    'dfp_nombre'    => $formaPagos['dfp_nombre'],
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

        //Semanas posteriores a la semana de programación
        $tblPeriodoSemanaIso = new Main_Ds_PeriodoSemanaIso();
        $rsPeriodoSemanaIsoRestantes = $tblPeriodoSemanaIso->getPeriodoSemanaPosteriores();
        
        $tblEmpresa = new Empresas_Ds_Empresa();
        $rsEmpresa = $tblEmpresa->getRow(['emp_id' => $_SESSION[FE_USER_SESSION]['__persona_empresa_entorno_trabajo']['emp_id']]);
        
        $tblLocalidad = new Main_Ds_Localidad();
        $rsLocalidad = $tblLocalidad->getRow(['loc_id' => $_localidad]);
        
        $tblDocumento = new Documentos_Ds_DcnDocumento();
        $rsDocumento = $tblDocumento->cantidadDocumentosRegistradosPorTipo(4);

        $volt->rsClasesDocumento = $rsClasesDocumento;
        $volt->rsDcnTiposDocumento = $rsDcnTiposDocumento;
        $volt->fechaRecepcionFormat = $fechaRecepcion->format('d/m/Y');
        $volt->rsEmpresaEntornoTrabajo = $rsEmpresaEntornoTrabajo;
        $volt->rsEmpresaArea = $rsEmpresaArea;
        $volt->rsLocalidad = $rsLocalidad;
        $volt->rsTipoMoneda = $rsTipoMoneda;
        $volt->rsDcnTipoPago = $rsDcnTipoPago;
        $volt->rsDcnFormaPago = $rsDcnFormaPago;
        $volt->rsDcnTipoMotivo = $rsDcnTipoMotivo;
        $volt->_idFondoTemporal = $_idFondoTemporal;
        $volt->_semanaProgramacion = $_semanaProgramacion;
        $volt->_idPeriodoSemana = $_idPeriodoSemana;
        $volt->listadoArchivosCargados = $listadoArchivosCargados;
        $volt->rsDcnTipoArchivo = $rsDcnTipoArchivo;
        $volt->rsPeriodoSemanaIsoRestantes = $rsPeriodoSemanaIsoRestantes;
        $volt->_motivo = $_motivo;
        
        $volt->correlativo = $rsEmpresa['emp_abreviatura'].'-'.$rsLocalidad['loc_abreviatura'].'-'.str_pad($rsDocumento + 1, 7, "0", STR_PAD_LEFT);
        $volt->nameEmpresa = $_SESSION[FE_USER_SESSION]['__persona_empresa_entorno_trabajo']['emp_nombre'];
        $volt->nameLocalidad = $rsLocalidad['loc_nombre'];

        echo $volt->render(FONDOS_FE_DIR . DS . 'tpl' . DS . 'wgt_contenido_adjuntar_documento_rendicion.tpl');
    }
}
