<?php

class Fondos_Fe_Wgt_ContenidoModificarDocumentoReposicion
{
    public function render()
    {
        $idFondoDetalle = $_POST['idFondoDetalle'];

        $sql = new Fw_Ds_Select;
        $sql->select()
            ->from(array('fd' => TBL_FONDO_DETALLE))
            ->joinLeft(array('fo' => TBL_FONDO), 'fo.fon_id = fd.fod_fon_id')
            ->joinLeft(array('do' => TBL_DCN_DOCUMENTO), 'do.dcu_fod_id = fd.fod_id')
            ->joinLeft(array('em' => TBL_EMPRESA), 'em.emp_id = do.dcu_emp_id')
            ->joinLeft(array('ema' => TBL_EMPRESA_AREA), 'ema.ema_id = do.dcu_ema_id')
            ->joinLeft(array('lo' => TBL_LOCALIDAD), 'lo.loc_id = do.dcu_loc_id')
            ->joinLeft(array('tm' => TBL_FCT_TIPO_MONEDA), 'tm.tim_id = do.dcu_tim_id')
            ->joinLeft(array('tp' => TBL_DCN_TIPO_PAGO), 'tp.dtp_id = do.dcu_dtp_id')
            ->joinLeft(array('fp' => TBL_DCN_FORMA_PAGO), 'fp.dfp_id = do.dcu_dfp_id')
            ->joinLeft(array('ds' => TBL_DCN_DOCUMENTO_SUNAT), 'ds.dcs_dcu_id = do.dcu_id')
            ->where('fd.fod_id = :idFondo', array('idFondo' => $idFondoDetalle), TRUE);
        $sql->prepare();
        $rsFondoDetalle = $sql->fetchRow();

        $tblDcnClaseDocumento = new Documentos_Ds_DcnClaseDocumento();
        $claseDocumento = $tblDcnClaseDocumento->getRow(['cdo_id' => $rsFondoDetalle['dcu_cdo_id']]);

        $tblDcnTipoDocumento = new Documentos_Ds_DcnTipoDocumento();
        $tipoDocumento = $tblDcnTipoDocumento->getRow(['tdo_id' => $rsFondoDetalle['dcu_tdo_id']]);

        $fechaRecepcion = DateTime::createFromFormat('Y-m-d', $rsFondoDetalle['dcu_fecha_recepcion']);
        $fechaRecepcion = $fechaRecepcion->format('d/m/Y');

        $empresa = [
            'emp_id' => $rsFondoDetalle['emp_id'],
            'emp_nombre' => $rsFondoDetalle['emp_nombre'],
        ];
        $area = [
            'ema_id' => $rsFondoDetalle['ema_id'],
            'ema_area' => $rsFondoDetalle['ema_area'],
        ];
        $localidad = [
            'loc_id' => $rsFondoDetalle['loc_id'],
            'loc_nombre' => $rsFondoDetalle['loc_nombre'],
        ];

        $tblDcnTipoMotivo = new Documentos_Ds_DcnTipoMotivo();
        $rsDcnTipoMotivo = $tblDcnTipoMotivo->getAll(['dtm_tdo_id' => $rsFondoDetalle['dcu_tdo_id']]);

        $tblDcnTipoArchivo = new Documentos_Ds_DcnTipoArchivo();
        $rsDcnTipoArchivo = $tblDcnTipoArchivo->getAll(['tia_estado' => 1]);

        $listadoArchivosGuardados = (new Documentos_Fe_Wgt_ListadoArchivosGuardados)->render($rsFondoDetalle['dcu_id']);

        $volt = new Volt();
        //Cabecera
        $volt->rsFondoDetalle = $rsFondoDetalle;
        $volt->claseDocumento = $claseDocumento;
        $volt->tipoDocumento = $tipoDocumento;
        $volt->fechaRecepcion = $fechaRecepcion;
        $volt->rsDcnTipoMotivo = $rsDcnTipoMotivo;
        $volt->empresa = $empresa;
        $volt->area = $area;
        $volt->localidad = $localidad;
        //Menú ingresar archivos adjuntos
        $volt->rsDcnTipoArchivo = $rsDcnTipoArchivo;
        //Ver archivos adjunto
        $volt->listadoArchivosGuardados = $listadoArchivosGuardados;

        echo $volt->render(FONDOS_FE_DIR . DS . 'tpl' . DS . 'wgt_contenido_modificar_documento_reposicion.tpl');
    }
}
