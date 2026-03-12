<?php

//Entidad de DB:Webapp Table:ws_orden_pago

class Documentos_Ds_DcnDocumentoOrdenPago extends Fw_Ds_Ds
{
    private $tableName = TBL_DCN_DOCUMENTO_ORDEN_PAGO;

    function __construct()
    {
        $this->table = $this->tableName;
    }

    //Mostrar datos del documento
    public function getDocumentoOrdenPago($idDocumento, $esReporte = false)
    {

        $sql = new Fw_Ds_Select();

        $sql->select()
            ->from(array('op' => $this->tableName))
            ->joinLeft(array('do' => TBL_DCN_DOCUMENTO), 'op.op_dcu_id = do.dcu_id', array('dcu_tim_id, dcu_serie_numero, dcu_importe, dcu_importe_neto, dcu_fod_id'))
            ->where('op.op_dcu_id = :iddocumento', array('iddocumento' => $idDocumento), TRUE)
            ->where('op.op_eliminado = :eliminado', array('eliminado' => 0), TRUE);

        $order = 'op.op_fecha_venc ASC';

        $sql->order($order);

        $sql->prepare();

        $TotalRegistros = count($sql->fetchAll());

        $sql->prepare();

        return ['rs' => $sql->fetchAll(), 'total' => $TotalRegistros];
    }

    public function actualizarEstadoNuevo($idOrden = '', $estado = '', $motivo = '')
    {
        if ($idOrden != '' && $estado != '') {
            //registro sucesos
            global $scs;

            //registro notificacion
            global $ntf;

            $listaEstadoDocumento = [
                1  => HITO_ORDEN_PAGO_INGRESADO,
                2  => HITO_ORDEN_PAGO_APROBADO,
                3  => HITO_ORDEN_PAGO_DESAPROBADO,
                4  => HITO_ORDEN_PAGO_VERIFICADO,
                5  => HITO_ORDEN_PAGO_ANULADO,
                6  => HITO_ORDEN_PAGO_PROGRAMADO,
                7  => HITO_ORDEN_PAGO_CANCELADO,
                8  => HITO_ORDEN_PAGO_EJECUTADO,
                9  => HITO_ORDEN_PAGO_PAGADO,
                10 => HITO_ORDEN_PAGO_EN_CUOTAS,
                11 => HITO_ORDEN_PAGO_REPROGRAMADO,
                12 => HITO_ORDEN_PAGO_APROBADO_ADM,
                13 => HITO_ORDEN_PAGO_DESAPROBADO_ADM,
                14 => HITO_ORDEN_PAGO_ANULADO_NOTA_CREDITO,
                15 => HITO_ORDEN_PAGO_APLICADO,
                19 => HITO_ORDEN_PAGO_APLICADO_PARCIAL,
                18 => HITO_ORDEN_PAGO_APLICADO_COMPLETO
            ];

            $this->update(['op_estado' => $estado], ['conditions' => 'op_id = ?', 'bind' => [$idOrden]]);

            /*registrar suceso*/
            $idSuceso = $scs->registrarSuceso(PROC_ORDEN_PAGO, $idOrden, $listaEstadoDocumento[$estado], $_SESSION[FE_USER_SESSION]['__persona_empresa']['emp_id'], $_SESSION[FE_USER_SESSION]['__persona_empresa_area']['ema_id']);

            if ($idSuceso !== FALSE) {
                if ($estado == DCN_ORDEN_ESTADO_ID_INGRESADO) {
                    // Registrar la acción
                    $tblDcnDocumentoAccion = new Documentos_Ds_DcnDocumentoOrdenPagoAccion();
                    
                    $DcnDocumentoOrdenPago = $tblDcnDocumentoAccion->getRow(['opa_op_id' => $idOrden, 'opa_tipo' => DCN_DOCUMENTO_ESTADO_ID_INGRESADO]);
                    
                    if(!$DcnDocumentoOrdenPago){
                    	
                    	$fechaRegistro = new DateTime();

	                    $datosDocumentoAccion = [
	                        'opa_op_id'             => $idOrden,
	                        'opa_usu_id'            => $_SESSION[FE_USER_SESSION]['usu_id'],
	                        'opa_tipo'              => DCN_DOCUMENTO_ESTADO_ID_INGRESADO,
	                        'opa_fecha_registro'    => $fechaRegistro->format('Y-m-d'),
	                        'opa_hora_registro'     => $fechaRegistro->format('H:i:s')
	                    ];
	
	                    if ($motivo != '') {
	                        $datosDocumentoAccion['opa_comentario'] = $motivo;
	                    } else {
	                        $datosDocumentoAccion['opa_comentario'] = '';
	                    }
	
	                    $tblDcnDocumentoAccion->insert($datosDocumentoAccion);
                    
                    }
                    // Notificar al supervisor
                    //$ntf->notificarIngresoDocumentoSupervisor($idSuceso, $idDocumento);

                } elseif ($estado == DCN_ORDEN_ESTADO_ID_APROBADO) {
                    // Registrar la acción
                    $tblDcnDocumentoAccion = new Documentos_Ds_DcnDocumentoOrdenPagoAccion();
                    
                    $DcnDocumentoOrdenPago = $tblDcnDocumentoAccion->getRow(['opa_op_id' => $idOrden, 'opa_tipo' => DCN_ORDEN_ESTADO_ID_APROBADO]);
                    
                    if(!$DcnDocumentoOrdenPago){
                    	
                    	 $fechaRegistro = new DateTime();

	                    $datosDocumentoAccion = [
	                        'opa_op_id'             => $idOrden,
	                        'opa_usu_id'            => $_SESSION[FE_USER_SESSION]['usu_id'],
	                        'opa_tipo'              => DCN_DOCUMENTO_ESTADO_ID_APROBADO,
	                        'opa_fecha_registro'    => $fechaRegistro->format('Y-m-d'),
	                        'opa_hora_registro'     => $fechaRegistro->format('H:i:s')
	                    ];
	
	                    if ($motivo != '') {
	                        $datosDocumentoAccion['opa_comentario'] = $motivo;
	                    } else {
	                        $datosDocumentoAccion['opa_comentario'] = '';
	                    }
	
	                    $tblDcnDocumentoAccion->insert($datosDocumentoAccion);
	                    
                    }

                    // Notifica a contabilidad
                    //$ntf->notificarAprobacionDocumentoContador($idSuceso, $idDocumento);

                } elseif ($estado == DCN_ORDEN_ESTADO_ID_DESAPROBADO) {
                    // Registrar la acción
                    $tblDcnDocumentoAccion = new Documentos_Ds_DcnDocumentoOrdenPagoAccion();
                    
                    $DcnDocumentoOrdenPago = $tblDcnDocumentoAccion->getRow(['opa_op_id' => $idOrden, 'opa_tipo' => DCN_ORDEN_ESTADO_ID_DESAPROBADO]);
                    
                    if(!$DcnDocumentoOrdenPago){
                    	
                    	$fechaRegistro = new DateTime();

	                    $datosDocumentoAccion = [
	                        'opa_op_id'     => $idOrden,
	                        'opa_usu_id'     => $_SESSION[FE_USER_SESSION]['usu_id'],
	                        'opa_tipo'         => DCN_DOCUMENTO_ESTADO_ID_DESAPROBADO,
	                        'opa_fecha_registro'     => $fechaRegistro->format('Y-m-d'),
	                        'opa_hora_registro'        => $fechaRegistro->format('H:i:s')
	                    ];
	
	                    if ($motivo != '') {
	                        $datosDocumentoAccion['opa_comentario'] = $motivo;
	                    } else {
	                        $datosDocumentoAccion['opa_comentario'] = '';
	                    }
	
	                    $tblDcnDocumentoAccion->insert($datosDocumentoAccion);
                    
                    }

                    // Notifica al propietario del documento
                    //$ntf->notificarDesaprobacionDocumentoPropietario($idSuceso, $idDocumento);
                } elseif ($estado == DCN_ORDEN_ESTADO_ID_VERIFICADO) {
                    // Registrar la acción
                    $tblDcnDocumentoAccion = new Documentos_Ds_DcnDocumentoOrdenPagoAccion();
                    
                    $DcnDocumentoOrdenPago = $tblDcnDocumentoAccion->getRow(['opa_op_id' => $idOrden, 'opa_tipo' => DCN_ORDEN_ESTADO_ID_VERIFICADO]);
                    
                    if(!$DcnDocumentoOrdenPago){
                    	
                    	$fechaRegistro = new DateTime();

	                    $datosDocumentoAccion = [
	                        'opa_op_id'     => $idOrden,
	                        'opa_usu_id'     => $_SESSION[FE_USER_SESSION]['usu_id'],
	                        'opa_tipo'         => DCN_DOCUMENTO_ESTADO_ID_VERIFICADO,
	                        'opa_fecha_registro'     => $fechaRegistro->format('Y-m-d'),
	                        'opa_hora_registro'        => $fechaRegistro->format('H:i:s')
	                    ];
	
	                    if ($motivo != '') {
	                        $datosDocumentoAccion['opa_comentario'] = $motivo;
	                    } else {
	                        $datosDocumentoAccion['opa_comentario'] = '';
	                    }
	
	                    $tblDcnDocumentoAccion->insert($datosDocumentoAccion);
                    
                    }

                    // Notifica al contador supervisor
                    //$ntf->notificarVerificacionDocumentoContador($idSuceso, $idDocumento);

                    // Notifica al propietario del documento
                    //$ntf->notificarVerificacionDocumentoPropietario($idSuceso, $idDocumento);

                
                } elseif ($estado == DCN_ORDEN_ESTADO_ID_ANULADO) {
                    // Registrar la acción
                    $tblDcnDocumentoAccion = new Documentos_Ds_DcnDocumentoOrdenPagoAccion();

					$DcnDocumentoOrdenPago = $tblDcnDocumentoAccion->getRow(['opa_op_id' => $idOrden, 'opa_tipo' => DCN_ORDEN_ESTADO_ID_ANULADO]);
					
					if(!$DcnDocumentoOrdenPago){
						
						$fechaRegistro = new DateTime();

	                    $datosDocumentoAccion = [
	                        'opa_op_id'     => $idOrden,
	                        'opa_usu_id'     => $_SESSION[FE_USER_SESSION]['usu_id'],
	                        'opa_tipo'         => DCN_DOCUMENTO_ESTADO_ID_ANULADO,
	                        'opa_fecha_registro'     => $fechaRegistro->format('Y-m-d'),
	                        'opa_hora_registro'        => $fechaRegistro->format('H:i:s')
	                    ];
	
	                    if ($motivo != '') {
	                        $datosDocumentoAccion['opa_comentario'] = $motivo;
	                    } else {
	                        $datosDocumentoAccion['opa_comentario'] = '';
	                    }
	
	                    $tblDcnDocumentoAccion->insert($datosDocumentoAccion);
                    
					}

                    // Notifica al supervisor del propietario
                    //$ntf->notificarAnulacionDocumentoSupervisor($idSuceso, $idDocumento);

                    // Notifica al propietario
                    //$ntf->notificarAnulacionDocumentoPropietario($idSuceso, $idDocumento);
                } elseif ($estado == DCN_ORDEN_ESTADO_ID_PROGRAMADO) {
                    // Registrar la acción
                    $tblDcnDocumentoAccion = new Documentos_Ds_DcnDocumentoOrdenPagoAccion();
                    
                    $DcnDocumentoOrdenPago = $tblDcnDocumentoAccion->getRow(['opa_op_id' => $idOrden, 'opa_tipo' => DCN_ORDEN_ESTADO_ID_PROGRAMADO]);
                    
                    if(!$DcnDocumentoOrdenPago){
                    	
                    	
	                    $fechaRegistro = new DateTime();
	
	                    $datosDocumentoAccion = [
	                        'opa_op_id'     => $idOrden,
	                        'opa_usu_id'     => $_SESSION[FE_USER_SESSION]['usu_id'],
	                        'opa_tipo'         => DCN_DOCUMENTO_ESTADO_ID_PROGRAMADO,
	                        'opa_fecha_registro'     => $fechaRegistro->format('Y-m-d'),
	                        'opa_hora_registro'        => $fechaRegistro->format('H:i:s')
	                    ];
	
	                    if ($motivo != '') {
	                        $datosDocumentoAccion['opa_comentario'] = $motivo;
	                    } else {
	                        $datosDocumentoAccion['opa_comentario'] = '';
	                    }
	
	                    $tblDcnDocumentoAccion->insert($datosDocumentoAccion);
                    
                    }


                    // Notifica al propietario del documento
                    //$ntf->notificarProgramacionDocumentoPropietario($idSuceso, $idDocumento);

                } elseif ($estado == DCN_ORDEN_ESTADO_ID_CANCELADO) {
                    // Registrar la acción
                    $tblDcnDocumentoAccion = new Documentos_Ds_DcnDocumentoOrdenPagoAccion();
                    
                    $DcnDocumentoOrdenPago = $tblDcnDocumentoAccion->getRow(['opa_op_id' => $idOrden, 'opa_tipo' => DCN_ORDEN_ESTADO_ID_CANCELADO]);
                    
                    if(!$DcnDocumentoOrdenPago){
                    	
                    	$fechaRegistro = new DateTime();

	                    $datosDocumentoAccion = [
	                        'opa_op_id'     => $idOrden,
	                        'opa_usu_id'     => $_SESSION[FE_USER_SESSION]['usu_id'],
	                        'opa_tipo'         => DCN_DOCUMENTO_ESTADO_ID_CANCELADO,
	                        'opa_fecha_registro'     => $fechaRegistro->format('Y-m-d'),
	                        'opa_hora_registro'        => $fechaRegistro->format('H:i:s')
	                    ];
	
	                    if ($motivo != '') {
	                        $datosDocumentoAccion['opa_comentario'] = $motivo;
	                    } else {
	                        $datosDocumentoAccion['opa_comentario'] = '';
	                    }
	
	                    $tblDcnDocumentoAccion->insert($datosDocumentoAccion);
                    
                    }
                    // Notifica al propietario del documento
                    //$ntf->notificarCancelacionDocumentoPropietario($idSuceso, $idDocumento);

                    // Notifica al contador
                    //$ntf->notificarCancelacionDocumentoContador($idSuceso, $idDocumento);
                } elseif ($estado == DCN_ORDEN_ESTADO_ID_EJECUTADO) {
                    // Registrar la acción
                    $tblDcnDocumentoAccion = new Documentos_Ds_DcnDocumentoOrdenPagoAccion();
                    
                     $DcnDocumentoOrdenPago = $tblDcnDocumentoAccion->getRow(['opa_op_id' => $idOrden, 'opa_tipo' => DCN_ORDEN_ESTADO_ID_EJECUTADO]);
                     
                     if(!$DcnDocumentoOrdenPago){
                     	
                     	$fechaRegistro = new DateTime();

	                    $datosDocumentoAccion = [
	                        'opa_op_id'     => $idOrden,
	                        'opa_usu_id'     => $_SESSION[FE_USER_SESSION]['usu_id'],
	                        'opa_tipo'         => DCN_DOCUMENTO_ESTADO_ID_EJECUTADO,
	                        'opa_fecha_registro'     => $fechaRegistro->format('Y-m-d'),
	                        'opa_hora_registro'        => $fechaRegistro->format('H:i:s')
	                    ];
	
	                    if ($motivo != '') {
	                        $datosDocumentoAccion['opa_comentario'] = $motivo;
	                    } else {
	                        $datosDocumentoAccion['opa_comentario'] = '';
	                    }
	
	                    $tblDcnDocumentoAccion->insert($datosDocumentoAccion);
                     	
                     }

                    

                    // Notifica al propietario del documento
                    //$ntf->notificarEjecucionDocumentoPropietario($idSuceso, $idDocumento);
                } elseif ($estado == DCN_ORDEN_ESTADO_ID_PAGADO) {
                    // Registrar la acción
                    $tblDcnDocumentoAccion = new Documentos_Ds_DcnDocumentoOrdenPagoAccion();

					$DcnDocumentoOrdenPago = $tblDcnDocumentoAccion->getRow(['opa_op_id' => $idOrden, 'opa_tipo' => DCN_ORDEN_ESTADO_ID_PAGADO]);
					
					if(!$DcnDocumentoOrdenPago){
						
						$fechaRegistro = new DateTime();

	                    $datosDocumentoAccion = [
	                        'opa_op_id'             => $idOrden,
	                        'opa_usu_id'            => $_SESSION[FE_USER_SESSION]['usu_id'],
	                        'opa_tipo'              => DCN_DOCUMENTO_ESTADO_ID_PAGADO,
	                        'opa_fecha_registro'    => $fechaRegistro->format('Y-m-d'),
	                        'opa_hora_registro'     => $fechaRegistro->format('H:i:s')
	                    ];
	
	                    if ($motivo != '') {
	                        $datosDocumentoAccion['opa_comentario'] = $motivo;
	                    } else {
	                        $datosDocumentoAccion['opa_comentario'] = '';
	                    }
	
	                    $tblDcnDocumentoAccion->insert($datosDocumentoAccion);
						
					}
					
                   

                    // Notifica al propietario del documento
                    //$ntf->notificarPagoDocumentoPropietario($idSuceso, $idDocumento);
                } elseif ($estado == DCN_ORDEN_ESTADO_ID_EN_CUOTAS) {
                    // Registrar la acción
                    $tblDcnDocumentoAccion = new Documentos_Ds_DcnDocumentoOrdenPagoAccion();
                    
                    $DcnDocumentoOrdenPago = $tblDcnDocumentoAccion->getRow(['opa_op_id' => $idOrden, 'opa_tipo' => DCN_ORDEN_ESTADO_ID_EN_CUOTAS]);
                    
                    if(!$DcnDocumentoOrdenPago){
                    	
                    	 $fechaRegistro = new DateTime();

	                    $datosDocumentoAccion = [
	                        'opa_op_id'     => $idOrden,
	                        'opa_usu_id'     => $_SESSION[FE_USER_SESSION]['usu_id'],
	                        'opa_tipo'         => DCN_DOCUMENTO_ESTADO_ID_EN_CUOTAS,
	                        'opa_fecha_registro'     => $fechaRegistro->format('Y-m-d'),
	                        'opa_hora_registro'        => $fechaRegistro->format('H:i:s')
	                    ];
	
	                    if ($motivo != '') {
	                        $datosDocumentoAccion['opa_comentario'] = $motivo;
	                    } else {
	                        $datosDocumentoAccion['opa_comentario'] = '';
	                    }
	
	                    $tblDcnDocumentoAccion->insert($datosDocumentoAccion);
                    
                    }

                   
                } elseif ($estado == DCN_ORDEN_ESTADO_ID_REPROGRAMADO) {
                    // Registrar la acción
                    $tblDcnDocumentoAccion = new Documentos_Ds_DcnDocumentoOrdenPagoAccion();
                    
                    $DcnDocumentoOrdenPago = $tblDcnDocumentoAccion->getRow(['opa_op_id' => $idOrden, 'opa_tipo' => DCN_ORDEN_ESTADO_ID_REPROGRAMADO]);
                    
                    if(!$DcnDocumentoOrdenPago){
                    	
                    	$fechaRegistro = new DateTime();

	                    $datosDocumentoAccion = [
	                        'opa_op_id'     => $idOrden,
	                        'opa_usu_id'     => $_SESSION[FE_USER_SESSION]['usu_id'],
	                        'opa_tipo'         => DCN_DOCUMENTO_ESTADO_ID_REPROGRAMADO,
	                        'opa_fecha_registro'     => $fechaRegistro->format('Y-m-d'),
	                        'opa_hora_registro'        => $fechaRegistro->format('H:i:s')
	                    ];
	
	                    if ($motivo != '') {
	                        $datosDocumentoAccion['opa_comentario'] = $motivo;
	                    } else {
	                        $datosDocumentoAccion['opa_comentario'] = '';
	                    }
	
	                    $tblDcnDocumentoAccion->insert($datosDocumentoAccion);
                    	
                    }

                    

                    // Notifica al propietario del documento
                    //$ntf->notificarPagoDocumentoPropietario($idSuceso, $idDocumento);
                } elseif ($estado == DCN_ORDEN_ESTADO_ID_APROBADO_ADM) {
                    // Registrar la acción
                    $tblDcnDocumentoAccion = new Documentos_Ds_DcnDocumentoOrdenPagoAccion();
                    
                    $DcnDocumentoOrdenPago = $tblDcnDocumentoAccion->getRow(['opa_op_id' => $idOrden, 'opa_tipo' => DCN_ORDEN_ESTADO_ID_APROBADO_ADM]);
                    
                    if(!$DcnDocumentoOrdenPago){
                    	
                    	$fechaRegistro = new DateTime();

	                    $datosDocumentoAccion = [
	                        'opa_op_id'             => $idOrden,
	                        'opa_usu_id'             => $_SESSION[FE_USER_SESSION]['usu_id'],
	                        'opa_tipo'                 => DCN_DOCUMENTO_ESTADO_ID_APROBADO_ADM,
	                        'opa_fecha_registro'     => $fechaRegistro->format('Y-m-d'),
	                        'opa_hora_registro'        => $fechaRegistro->format('H:i:s')
	                    ];
	
	                    if ($motivo != '') {
	                        $datosDocumentoAccion['opa_comentario'] = $motivo;
	                    } else {
	                        $datosDocumentoAccion['opa_comentario'] = '';
	                    }
	
	                    $tblDcnDocumentoAccion->insert($datosDocumentoAccion);
                    	
                    }
                    
                    
                } elseif ($estado == DCN_ORDEN_ESTADO_ID_DESAPROBADO_ADM) {
                    // Registrar la acción
                    $tblDcnDocumentoAccion = new Documentos_Ds_DcnDocumentoOrdenPagoAccion();
                    
                    $DcnDocumentoOrdenPago = $tblDcnDocumentoAccion->getRow(['opa_op_id' => $idOrden, 'opa_tipo' => DCN_ORDEN_ESTADO_ID_DESAPROBADO_ADM]);
                    
                    if(!$DcnDocumentoOrdenPago){
                    	
                    	$fechaRegistro = new DateTime();

	                    $datosDocumentoAccion = [
	                        'opa_op_id'             => $idOrden,
	                        'opa_usu_id'             => $_SESSION[FE_USER_SESSION]['usu_id'],
	                        'opa_tipo'                 => DCN_DOCUMENTO_ESTADO_ID_DESAPROBADO_ADM,
	                        'opa_fecha_registro'     => $fechaRegistro->format('Y-m-d'),
	                        'opa_hora_registro'        => $fechaRegistro->format('H:i:s')
	                    ];
	
	                    if ($motivo != '') {
	                        $datosDocumentoAccion['opa_comentario'] = $motivo;
	                    } else {
	                        $datosDocumentoAccion['opa_comentario'] = '';
	                    }
	
	                    $tblDcnDocumentoAccion->insert($datosDocumentoAccion);
                    	
                    }

                    
                } elseif ($estado == DCN_ORDEN_ESTADO_ID_ANULADO_NOTA_CREDITO) {
                    // Registrar la acción
                    $tblDcnDocumentoAccion = new Documentos_Ds_DcnDocumentoOrdenPagoAccion();
                    
                    $DcnDocumentoOrdenPago = $tblDcnDocumentoAccion->getRow(['opa_op_id' => $idOrden, 'opa_tipo' => DCN_ORDEN_ESTADO_ID_ANULADO_NOTA_CREDITO]);
                    
                    if(!$DcnDocumentoOrdenPago){
                    	
                    	 $fechaRegistro = new DateTime();

	                    $datosDocumentoAccion = [
	                        'opa_op_id'             => $idOrden,
	                        'opa_usu_id'             => $_SESSION[FE_USER_SESSION]['usu_id'],
	                        'opa_tipo'                 => DCN_DOCUMENTO_ESTADO_ID_ANULADO_NOTA_CREDITO,
	                        'opa_fecha_registro'     => $fechaRegistro->format('Y-m-d'),
	                        'opa_hora_registro'        => $fechaRegistro->format('H:i:s')
	                    ];
	
	                    if ($motivo != '') {
	                        $datosDocumentoAccion['opa_comentario'] = $motivo;
	                    } else {
	                        $datosDocumentoAccion['opa_comentario'] = '';
	                    }
	
	                    $tblDcnDocumentoAccion->insert($datosDocumentoAccion);
                    	
                    }

                   
                } elseif ($estado == DCN_ORDEN_ESTADO_ID_APLICADO) {
                    // Registrar la acción
                    $tblDcnDocumentoAccion = new Documentos_Ds_DcnDocumentoOrdenPagoAccion();
                    
                    $DcnDocumentoOrdenPago = $tblDcnDocumentoAccion->getRow(['opa_op_id' => $idOrden, 'opa_tipo' => DCN_ORDEN_ESTADO_ID_APLICADO]);
                    
                    if(!$DcnDocumentoOrdenPago){
                    	
                    	$fechaRegistro = new DateTime();

	                    $datosDocumentoAccion = [
	                        'opa_op_id'             => $idOrden,
	                        'opa_usu_id'             => $_SESSION[FE_USER_SESSION]['usu_id'],
	                        'opa_tipo'                 => DCN_DOCUMENTO_ESTADO_ID_APLICADO,
	                        'opa_fecha_registro'     => $fechaRegistro->format('Y-m-d'),
	                        'opa_hora_registro'        => $fechaRegistro->format('H:i:s')
	                    ];
	
	                    if ($motivo != '') {
	                        $datosDocumentoAccion['opa_comentario'] = $motivo;
	                    } else {
	                        $datosDocumentoAccion['opa_comentario'] = '';
	                    }
	
	                    $tblDcnDocumentoAccion->insert($datosDocumentoAccion);
                    	
                    }

                    
                } elseif ($estado == DCN_ORDEN_ESTADO_ID_APLICADO_COMPLETO) {
                    // Registrar la acción
                    $tblDcnDocumentoAccion = new Documentos_Ds_DcnDocumentoOrdenPagoAccion();
                    
                    $DcnDocumentoOrdenPago = $tblDcnDocumentoAccion->getRow(['opa_op_id' => $idOrden, 'opa_tipo' => DCN_ORDEN_ESTADO_ID_APLICADO_COMPLETO]);
                    
                    if(!$DcnDocumentoOrdenPago){
                    	
                    	$fechaRegistro = new DateTime();

	                    $datosDocumentoAccion = [
	                        'opa_op_id'             => $idOrden,
	                        'opa_usu_id'             => $_SESSION[FE_USER_SESSION]['usu_id'],
	                        'opa_tipo'                 => DCN_ORDEN_ESTADO_ID_APLICADO_COMPLETO,
	                        'opa_fecha_registro'     => $fechaRegistro->format('Y-m-d'),
	                        'opa_hora_registro'        => $fechaRegistro->format('H:i:s')
	                    ];
	
	                    if ($motivo != '') {
	                        $datosDocumentoAccion['opa_comentario'] = $motivo;
	                    } else {
	                        $datosDocumentoAccion['opa_comentario'] = '';
	                    }
	
	                    $tblDcnDocumentoAccion->insert($datosDocumentoAccion);
                    	
                    }

                    
                } elseif ($estado == DCN_ORDEN_ESTADO_ID_APLICADO_PARCIAL) {
                    // Registrar la acción
                    $tblDcnDocumentoAccion = new Documentos_Ds_DcnDocumentoOrdenPagoAccion();
                    
                    $DcnDocumentoOrdenPago = $tblDcnDocumentoAccion->getRow(['opa_op_id' => $idOrden, 'opa_tipo' => DCN_ORDEN_ESTADO_ID_APLICADO_PARCIAL]);
                    
                    if(!$DcnDocumentoOrdenPago){
                    	
                    	$fechaRegistro = new DateTime();

	                    $datosDocumentoAccion = [
	                        'opa_op_id'             => $idOrden,
	                        'opa_usu_id'             => $_SESSION[FE_USER_SESSION]['usu_id'],
	                        'opa_tipo'                 => DCN_ORDEN_ESTADO_ID_APLICADO_PARCIAL,
	                        'opa_fecha_registro'     => $fechaRegistro->format('Y-m-d'),
	                        'opa_hora_registro'        => $fechaRegistro->format('H:i:s')
	                    ];
	
	                    if ($motivo != '') {
	                        $datosDocumentoAccion['opa_comentario'] = $motivo;
	                    } else {
	                        $datosDocumentoAccion['opa_comentario'] = '';
	                    }
	
	                    $tblDcnDocumentoAccion->insert($datosDocumentoAccion);
                    	
                    }

                    
                }
                
                 try {
                 		
                 		$ordenPago = (new Documentos_Ds_DcnDocumentoOrdenPago())->getRow(['op_id' => $idOrden]);
                        //Completar tarea de registrado
                        $tblTarea = new Tareas_Ds_Tarea();
                        $tblTarea->crearTarea($ordenPago['op_dcu_id'],$ordenPago['op_id'], $listaEstadoDocumento[$estado], MOD_SUB_DOCUMENTO_NUEVO);
    
                    } catch (\Throwable $th) {
                        $fd = fopen(DOC_ROOT . DS . 'tarea.log', "a");
                        $str = $th->getMessage();
                        fwrite($fd, $th->getMessage() . "\n\n");
                        fclose($fd);
                    }
            }
        }
    }

    // ORDENES DE CLASIFICACION **FINANCIERO**

    public function getDocumentosFinancierosAdministradorNuevo($params = '', $esReporte = false)
    {

        
        $listaCampos = [
            'id_orden'          => 'do.dcu_id',
            'tipo_documento'    => 'do.dcu_tdo_id',
            'fondo_codigo'      => 'fo.fon_codigo',
            'contiene'          => 'do.dcu_contiene',
            'estado'            => 'op.op_estado',
            'estado_sunat'      => 'ds.dcs_consulta_xml_code',
            'ruc_dni'           => 'do.dcu_rte_numero',
            'persona'           => 'do.dcu_rte_nombre',
            'serie'             => 'do.dcu_serie',
            'numero'            => 'do.dcu_numero',
            'f_emision'         => 'do.dcu_fecha_emision',
            'importe'           => 'do.dcu_importe',
            'empresa'           => 'do.dcu_emp_id',
            'area'              => 'ea.ema_area',
            'localidad'         => 'lo.loc_nombre',
            'semana'            => 'pi.pdi_numero',
            'banco'             => 'IF(ef.efi_id != "", efi_id, "0")',
            'detraccion'        => 'IF(dr.dcr_tipo_regimen = 2, dr.drc_monto_pct, "- - -")',
            'retencion'         => 'IF(dr.dcr_tipo_regimen = 3, dr.drc_monto_pct, "- - -")',
            'codigo_libro'      => 'do.dcu_codigo_libro',
            'correlativo'       => 'do.dcu_correlativo_libro',
            'f_registro'        => 'do.dcu_fecha_registro',
            'h_registro'        => 'do.dcu_hora_registro',
            'importeOrden'      => 'op.op_importe',
            // 'fvncorden'         => 'op.op_fecha_venc',
            'fvncorden'         => "DATE_FORMAT( CONVERT_TZ(op.op_fecha_venc, @@session.time_zone, '+00:00')  ,'%Y-%m-%dT%H:%i:%s.000Z')",
            'tipo_pago'         => 'ti.dtp_nombre'
        ];

        $listaOperadores = [
            'eq'                => ['expr' => '%s = :%s', 'val' => '%s'],
            'neq'               => ['expr' => '%s != :%s', 'val' => '%s'],
            'isnull'            => ['expr' => '%s IS NULL', 'val' => '%s'],
            'isnotnull'         => ['expr' => '%s IS NOT NULL', 'val' => '%s'],
            'lt'                => ['expr' => '%s < :%s', 'val' => '%s'],
            'lte'               => ['expr' => '%s <= :%s', 'val' => '%s'],
            'gt'                => ['expr' => '%s > :%s', 'val' => '%s'],
            'gte'               => ['expr' => '%s >= :%s', 'val' => '%s'],
            'startswith'        => ['expr' => '%s LIKE :%s', 'val' => '%s%%'],
            'endswith'          => ['expr' => '%s LIKE :%s', 'val' => '%%%s'],
            'contains'          => ['expr' => '%s LIKE :%s', 'val' => '%%%s%%'],
            'doesnotcontain'    => ['expr' => '%s NOT LIKE :%s', 'val' => '%%%s%%'],
            'isempty'           => ['expr' => 'TRIM(%s) IS NULL', 'val' => ''],
            'isnotempty'        => ['expr' => 'TRIM(%s) IS NOT NULL', 'val' => '']
        ];

        $sql = new Fw_Ds_Select();

        $sql->select()
            ->from(array('op' => $this->tableName), array('op_importe', 'op_fecha_venc', 'op_id', 'op_dcu_id', 'op_estado', 'op_usu_id_creador', 'op_pdi_id', 'op_tipo_regimen', 'op_importe_retenido'))
            ->joinLeft(array('do' => TBL_DCN_DOCUMENTO), 'do.dcu_id = op.op_dcu_id', array('dcu_id', 'dcu_formateo', 'dcu_nota_dcu_id', 'dcu_anexos', 'dcu_correlativo_libro', 'dcu_codigo_libro', 'dcu_serie' => 'IF(dcu_serie != "", dcu_serie, "- - -")', 'dcu_numero' => 'IF(dcu_numero != "", dcu_numero, "- - -")', 'dcu_rte_numero', 'dcu_rte_nombre', 'dcu_fecha_emision', 'dcu_importe', 'dcu_importe_neto', 'dcu_estado', 'dcu_contiene' => 'CASE WHEN dcu_contiene = 1 THEN "- - -" WHEN dcu_contiene = 2 THEN "LE" ELSE "FN" END', 'dcu_prs_id_propietario', 'dcu_usu_id_propietario', 'dcu_fecha_registro', 'dcu_hora_registro', 'dcu_tipo_regimen'))
            ->joinLeft(array('ds' => TBL_DCN_DOCUMENTO_SUNAT), 'ds.dcs_dcu_id = do.dcu_id', array('dcs_consulta_xml_code', 'dcs_consulta_xml_description'))
            ->joinLeft(array('td' => TBL_DCN_TIPO_DOCUMENTO), 'do.dcu_tdo_id = td.tdo_id', array('tdo_id', 'tdo_nombre', 'tdo_abreviatura'))
            ->joinLeft(array('dr' => TBL_DCN_DOCUMENTO_REGIMEN), 'dr.dcr_dcu_id = op.op_dcu_id', array('dcr_id', 'detraccion' => 'IF(dr.dcr_tipo_regimen = 2, dr.drc_monto_pct, "- - -")', 'retencion' => 'IF(dr.dcr_tipo_regimen = 3, dr.drc_monto_pct, "- - -")', 'drc_importe_total'))
            ->joinLeft(array('pi' => TBL_PERIODO_SEMANA_ISO), 'op.op_pdi_id = pi.pdi_id', array('pdi_numero' => 'IF(pdi_numero != "", pdi_numero, "- - -")'))
            ->joinLeft(array('tm' => TBL_FCT_TIPO_MONEDA), 'do.dcu_tim_id = tm.tim_id', array('tim_id', 'tim_descripcion', 'tim_simbolo', 'tim_terminacion'))
            ->joinLeft(array('dc' => TBL_DCN_DOCUMENTO_DCN_REMITENTE_CUENTA), 'dc.dre_dcu_id = op.op_dcu_id and dc.dre_dcc_id IS NULL', array('dre_id'))
            ->joinLeft(array('rc' => TBL_DCN_REMITENTE_CUENTA), 'dc.dre_drc_id = rc.drc_id', array('drc_id'))
            ->joinLeft(array('ef' => TBL_ENTIDAD_FINANCIERA), 'rc.drc_efi_id = ef.efi_id', array('efi_id', 'efi_abreviacion' => 'IF(efi_abreviacion != "", efi_abreviacion, "- - -")'))
            ->joinLeft(array('em' => TBL_EMPRESA), 'do.dcu_emp_id = em.emp_id', array('emp_id', 'emp_nombre', 'emp_abreviatura'))
            ->joinLeft(array('ea' => TBL_EMPRESA_AREA), 'do.dcu_ema_id = ea.ema_id', array('ema_id', 'ema_area'))
            ->joinLeft(array('lo' => TBL_LOCALIDAD), 'do.dcu_loc_id = lo.loc_id', array('loc_id', 'loc_nombre'))
            ->joinLeft(array('ti' => TBL_DCN_TIPO_PAGO), 'do.dcu_dtp_id = ti.dtp_id', array('dtp_nombre'))
            ->joinLeft(array('fd' => TBL_FONDO_DETALLE), 'do.dcu_fod_id = fd.fod_id', array('fod_id'))
            ->joinLeft(array('fo' => TBL_FONDO), 'fd.fod_fon_id = fo.fon_id', array('fon_id', 'fon_codigo' => 'IF(fon_codigo != "", fon_codigo, "- - -")', 'fon_pfp_id', 'fon_fot_id'))
            ->where('do.dcu_cdo_id = :clasificacion', array('clasificacion' => 1), TRUE) // Documentos financieros
            ->where('do.dcu_eliminado = :eliminado', array('eliminado' => 0), TRUE)
            ->where('op.op_eliminado = :eliminadoOr', array('eliminadoOr' => 0), TRUE)
            ->where('op.op_estado != :estadoOr', array('estadoOr' => DCN_ORDEN_ESTADO_ID_ANULADO), TRUE);

        if ($_SESSION['modulo_documentos']['listado_documentos_financieros_nuevo']['fondos'] and $_SESSION['modulo_documentos']['listado_documentos_financieros_nuevo']['documentos']) {
            # code...
        } elseif (!$_SESSION['modulo_documentos']['listado_documentos_financieros_nuevo']['fondos'] and $_SESSION['modulo_documentos']['listado_documentos_financieros_nuevo']['documentos']) {
            $sql->where('do.dcu_fod_id is :nulo', array('nulo' => null), true);
        } elseif ($_SESSION['modulo_documentos']['listado_documentos_financieros_nuevo']['fondos'] and !$_SESSION['modulo_documentos']['listado_documentos_financieros_nuevo']['documentos']) {
            $sql->where('do.dcu_fod_id is not :nulo', array('nulo' => null), true);
        } elseif (!$_SESSION['modulo_documentos']['listado_documentos_financieros_nuevo']['fondos'] and !$_SESSION['modulo_documentos']['listado_documentos_financieros_nuevo']['documentos']) {
            $sql->where('do.dcu_fod_id is :nulo', array('nulo' => null), true);
            $sql->where('do.dcu_fod_id is not :nulo', array('nulo' => null), true);
        }

        $idEmpresa = $_SESSION[FE_USER_SESSION]['__persona_empresa_entorno_trabajo']['emp_id'];
        $idLocalidad = $_SESSION[FE_USER_SESSION]['__persona_empresa_organizacion_entorno_trabajo']['emo_loc_id'];

        $sql->where('do.dcu_emp_id = :empresa', array('empresa' => $idEmpresa), TRUE);
        $sql->where('do.dcu_loc_id = :localidad', array('localidad' => $idLocalidad), TRUE);

        $order = 'op.op_id DESC';

        if ($params != '' && is_array($params)) // Para aplicación de filtros y órdenes según envío del kendo
        {
            if (is_object($params[0]->filter)) {
                if (count($params[0]->filter->filters) <= 2) {
                    $where = [];
                    $valWhere = [];

                    foreach ($params[0]->filter->filters as $key => $filter) {
                        if (count($filter->filters) == 2) {
                            $iWhere = [];
                            $iValWhere = [];

                            foreach ($filter->filters as $iKey => $iFilter) {
                                if ($iFilter->field == 'f_registro') // Excepción para campo del tipo fecha
                                {
                                    if ($iFilter->value != '') {
                                        $fechaFiltro = new DateTime($iFilter->value);
                                        $iValFilter = $fechaFiltro->format('Y-m-d');
                                    } else {
                                        $iValFilter = $iFilter->value;
                                    }
                                } elseif ($iFilter->field == 'f_emision'){ // Excepción para campo del tipo fecha{
                                    if ($iFilter->value != '') {
                                        $fechaFiltro = new DateTime($iFilter->value);
                                        $iValFilter = $fechaFiltro->format('Y-m-d');
                                    } else {
                                        $iValFilter = $iFilter->value;
                                    }
                                } else {
                                    $iValFilter = $iFilter->value;
                                }

                                $iWhere[] = sprintf($listaOperadores[$iFilter->operator]['expr'], $listaCampos[$iFilter->field], $iFilter->field . $iKey);
                                $iValWhere[$iFilter->field . $iKey] = sprintf($listaOperadores[$iFilter->operator]['val'], $iValFilter);
                            }

                            $iExpWhere = implode(' ' . $filter->logic . ' ', $iWhere);

                            $sql->where($iExpWhere, $iValWhere, TRUE);
                        } else {
                            if ($filter->field == 'f_registro') // Excepción para campo del tipo fecha
                            {
                                if ($filter->value != '') {
                                    $fechaFiltro = new DateTime($filter->value);
                                    $valFilter = $fechaFiltro->format('Y-m-d');
                                } else {
                                    $valFilter = $filter->value;
                                }
                            } elseif ($filter->field == 'f_emision') // Excepción para campo del tipo fecha
                            {
                                if ($filter->value != '') {
                                    $fechaFiltro = new DateTime($filter->value);
                                    $valFilter = $fechaFiltro->format('Y-m-d');
                                } else {
                                    $valFilter = $filter->value;
                                }
                            } else {
                                $valFilter = $filter->value;
                            }

                            $where[] = sprintf($listaOperadores[$filter->operator]['expr'], $listaCampos[$filter->field], $filter->field . $key);
                            $valWhere[$filter->field . $key] = sprintf($listaOperadores[$filter->operator]['val'], $valFilter);
                        }
                    }

                    $expWhere = implode(' ' . $params[0]->filter->logic . ' ', $where);
                    $sql->where($expWhere, $valWhere, TRUE);
                } else {
                    $where = [];
                    $valWhere = [];

                    foreach ($params[0]->filter->filters as $key => $filter) {
                        if (count($filter->filters) == 2) {
                            $iWhere = [];
                            $iValWhere = [];

                            foreach ($filter->filters as $iKey => $iFilter) {
                                if ($iFilter->field == 'f_registro') // Excepción para campo del tipo fecha
                                {
                                    if ($iFilter->value != '') {
                                        $fechaFiltro = new DateTime($iFilter->value);
                                        $iValFilter = $fechaFiltro->format('Y-m-d');
                                    } else {
                                        $iValFilter = $iFilter->value;
                                    }
                                } elseif ($iFilter->field == 'f_emision') {
                                    if ($iFilter->value != '') {
                                        $fechaFiltro = new DateTime($iFilter->value);
                                        $iValFilter = $fechaFiltro->format('Y-m-d');
                                    } else {
                                        $iValFilter = $iFilter->value;
                                    }
                                } else {
                                    $iValFilter = $iFilter->value;
                                }

                                $iWhere[] = sprintf($listaOperadores[$iFilter->operator]['expr'], $listaCampos[$iFilter->field], $iFilter->field . $iKey);
                                $iValWhere[$iFilter->field . $iKey] = sprintf($listaOperadores[$iFilter->operator]['val'], $iValFilter);
                            }
                            $iExpWhere = implode(' ' . $filter->logic . ' ', $iWhere);
                            $sql->where($iExpWhere, $iValWhere, TRUE);
                        } else {
                            if ($filter->field == 'f_registro') // Excepción para campo del tipo fecha
                            {
                                if ($filter->value != '') {
                                    $fechaFiltro = new DateTime($filter->value);
                                    $valFilter = $fechaFiltro->format('Y-m-d');
                                } else {
                                    $valFilter = $filter->value;
                                }
                            } elseif ($iFilter->field == 'f_emision') {
                                if ($iFilter->value != '') {
                                    $fechaFiltro = new DateTime($iFilter->value);
                                    $iValFilter = $fechaFiltro->format('Y-m-d');
                                } else {
                                    $iValFilter = $iFilter->value;
                                }
                            } else {
                                $valFilter = $filter->value;
                            }

                            $where[] = sprintf($listaOperadores[$filter->operator]['expr'], $listaCampos[$filter->field], $filter->field . $key);
                            $valWhere[$filter->field . $key] = sprintf($listaOperadores[$filter->operator]['val'], $valFilter);
                        }
                    }

                    $expWhere = implode(' ' . $params[0]->filter->logic . ' ', $where);

                    $sql->where($expWhere, $valWhere, TRUE);
                }
            }

            if (is_array($params[0]->sort)) {
                $orders = [];

                foreach ($params[0]->sort as $sort) {
                    $orders[] = $listaCampos[$sort->field] . ' ' . $sort->dir;
                }

                if (count($orders) > 0) {
                    $sql->order(implode(', ', $orders));
                } else {
                    $sql->order($order);
                }
            } else {
                $sql->order($order);
            }
        } else {
            $sql->order($order);
        }

        $sql->prepare();

        $TotalRegistros = count($sql->fetchAll());

        if (!$esReporte) {
            if ($params != '' && is_array($params)) {
                if (is_object($params[0])) {
                    $sql->limit($params[0]->skip, $params[0]->pageSize);
                }
            }
        }

        $sql->prepare();

        return ['rs' => $sql->fetchAll(), 'total' => $TotalRegistros];
    }

    public function getDocumentosFinancierosPropietarioNuevo($params = '', $esReporte = false)
    {
        $listaCampos = [
            'id_orden'          => 'do.dcu_id',
            'tipo_documento'    => 'do.dcu_tdo_id',
            'fondo_codigo'      => 'fo.fon_codigo',
            'contiene'          => 'do.dcu_contiene',
            'estado'            => 'op.op_estado',
            'estado_sunat'      => 'ds.dcs_consulta_xml_code',
            'ruc_dni'           => 'do.dcu_rte_numero',
            'persona'           => 'do.dcu_rte_nombre',
            'serie'             => 'do.dcu_serie',
            'numero'            => 'do.dcu_numero',
            'f_emision'         => 'do.dcu_fecha_emision',
            'fvncorden'         => 'op.op_fecha_venc',
            'importe'           => 'do.dcu_importe',
            'empresa'           => 'do.dcu_emp_id',
            'area'              => 'ea.ema_area',
            'localidad'         => 'lo.loc_nombre',
            'semana'            => 'pi.pdi_numero',
            'banco'             => 'IF(ef.efi_id != "", efi_id, "0")',
            'detraccion'        => 'IF(dr.dcr_tipo_regimen = 2, dr.drc_monto_pct, "- - -")',
            'retencion'         => 'IF(dr.dcr_tipo_regimen = 3, dr.drc_monto_pct, "- - -")',
            'codigo_libro'      => 'do.dcu_codigo_libro',
            'correlativo'       => 'do.dcu_correlativo_libro',
            'f_registro'        => 'do.dcu_fecha_registro',
            'h_registro'        => 'do.dcu_hora_registro',
            'tipo_pago'         => 'ti.dtp_nombre'
        ];

        $listaOperadores = [
            'eq'                => ['expr' => '%s = :%s', 'val' => '%s'],
            'neq'               => ['expr' => '%s != :%s', 'val' => '%s'],
            'isnull'            => ['expr' => '%s IS NULL', 'val' => '%s'],
            'isnotnull'         => ['expr' => '%s IS NOT NULL', 'val' => '%s'],
            'lt'                => ['expr' => '%s < :%s', 'val' => '%s'],
            'lte'               => ['expr' => '%s <= :%s', 'val' => '%s'],
            'gt'                => ['expr' => '%s > :%s', 'val' => '%s'],
            'gte'               => ['expr' => '%s >= :%s', 'val' => '%s'],
            'startswith'        => ['expr' => '%s LIKE :%s', 'val' => '%s%%'],
            'endswith'          => ['expr' => '%s LIKE :%s', 'val' => '%%%s'],
            'contains'          => ['expr' => '%s LIKE :%s', 'val' => '%%%s%%'],
            'doesnotcontain'    => ['expr' => '%s NOT LIKE :%s', 'val' => '%%%s%%'],
            'isempty'           => ['expr' => 'TRIM(%s) IS NULL', 'val' => ''],
            'isnotempty'        => ['expr' => 'TRIM(%s) IS NOT NULL', 'val' => '']
        ];

        $sql = new Fw_Ds_Select();

        $sql->select()
            ->from(array('op' => $this->tableName), array('op_importe', 'op_fecha_venc', 'op_id', 'op_dcu_id', 'op_estado', 'op_usu_id_creador', 'op_pdi_id', 'op_tipo_regimen', 'op_importe_retenido'))
            ->joinLeft(array('do' => TBL_DCN_DOCUMENTO), 'do.dcu_id = op.op_dcu_id', array('dcu_id', 'dcu_formateo', 'dcu_nota_dcu_id', 'dcu_anexos', 'dcu_correlativo_libro', 'dcu_codigo_libro', 'dcu_serie' => 'IF(dcu_serie != "", dcu_serie, "- - -")', 'dcu_numero' => 'IF(dcu_numero != "", dcu_numero, "- - -")', 'dcu_rte_numero', 'dcu_rte_nombre', 'dcu_fecha_emision', 'dcu_importe', 'dcu_importe_neto', 'dcu_estado', 'dcu_contiene' => 'CASE WHEN dcu_contiene = 1 THEN "- - -" WHEN dcu_contiene = 2 THEN "LE" ELSE "FN" END', 'dcu_prs_id_propietario', 'dcu_usu_id_propietario', 'dcu_fecha_registro', 'dcu_hora_registro', 'dcu_tipo_regimen'))
            ->joinLeft(array('ds' => TBL_DCN_DOCUMENTO_SUNAT), 'ds.dcs_dcu_id = do.dcu_id', array('dcs_consulta_xml_code', 'dcs_consulta_xml_description'))
            ->joinLeft(array('td' => TBL_DCN_TIPO_DOCUMENTO), 'do.dcu_tdo_id = td.tdo_id', array('tdo_id', 'tdo_nombre', 'tdo_abreviatura'))
            ->joinLeft(array('dr' => TBL_DCN_DOCUMENTO_REGIMEN), 'dr.dcr_dcu_id = op.op_dcu_id', array('dcr_id', 'detraccion' => 'IF(dr.dcr_tipo_regimen = 2, dr.drc_monto_pct, "- - -")', 'retencion' => 'IF(dr.dcr_tipo_regimen = 3, dr.drc_monto_pct, "- - -")', 'drc_importe_total'))
            ->joinLeft(array('pi' => TBL_PERIODO_SEMANA_ISO), 'op.op_pdi_id = pi.pdi_id', array('pdi_numero' => 'IF(pdi_numero != "", pdi_numero, "- - -")'))
            ->joinLeft(array('tm' => TBL_FCT_TIPO_MONEDA), 'do.dcu_tim_id = tm.tim_id', array('tim_id', 'tim_descripcion', 'tim_simbolo', 'tim_terminacion'))
            ->joinLeft(array('dc' => TBL_DCN_DOCUMENTO_DCN_REMITENTE_CUENTA), 'dc.dre_dcu_id = op.op_dcu_id and dc.dre_dcc_id IS NULL', array('dre_id'))
            ->joinLeft(array('rc' => TBL_DCN_REMITENTE_CUENTA), 'dc.dre_drc_id = rc.drc_id', array('drc_id'))
            ->joinLeft(array('ef' => TBL_ENTIDAD_FINANCIERA), 'rc.drc_efi_id = ef.efi_id', array('efi_id', 'efi_abreviacion' => 'IF(efi_abreviacion != "", efi_abreviacion, "- - -")'))
            ->joinLeft(array('em' => TBL_EMPRESA), 'do.dcu_emp_id = em.emp_id', array('emp_id', 'emp_nombre', 'emp_abreviatura'))
            ->joinLeft(array('ea' => TBL_EMPRESA_AREA), 'do.dcu_ema_id = ea.ema_id', array('ema_id', 'ema_area'))
            ->joinLeft(array('lo' => TBL_LOCALIDAD), 'do.dcu_loc_id = lo.loc_id', array('loc_id', 'loc_nombre'))
            ->joinLeft(array('ti' => TBL_DCN_TIPO_PAGO), 'do.dcu_dtp_id = ti.dtp_id', array('dtp_nombre'))
            ->joinLeft(array('fd' => TBL_FONDO_DETALLE), 'do.dcu_fod_id = fd.fod_id', array('fod_id'))
            ->joinLeft(array('fo' => TBL_FONDO), 'fd.fod_fon_id = fo.fon_id', array('fon_id', 'fon_codigo' => 'IF(fon_codigo != "", fon_codigo, "- - -")', 'fon_pfp_id', 'fon_fot_id'))
            ->where('do.dcu_cdo_id = :clasificacion', array('clasificacion' => 1), TRUE) // Documentos financieros
            ->where('do.dcu_eliminado = :eliminado', array('eliminado' => 0), TRUE)
            ->where('op.op_eliminado = :eliminadoOr', array('eliminadoOr' => 0), TRUE)
            ->where('op.op_estado != :estadoOr', array('estadoOr' => DCN_ORDEN_ESTADO_ID_ANULADO), TRUE);

        if ($_SESSION['modulo_documentos']['listado_documentos_financieros_nuevo']['fondos'] and $_SESSION['modulo_documentos']['listado_documentos_financieros_nuevo']['documentos']) {
            # code...
        } elseif (!$_SESSION['modulo_documentos']['listado_documentos_financieros_nuevo']['fondos'] and $_SESSION['modulo_documentos']['listado_documentos_financieros_nuevo']['documentos']) {
            $sql->where('do.dcu_fod_id is :nulo', array('nulo' => null), true);
        } elseif ($_SESSION['modulo_documentos']['listado_documentos_financieros_nuevo']['fondos'] and !$_SESSION['modulo_documentos']['listado_documentos_financieros_nuevo']['documentos']) {
            $sql->where('do.dcu_fod_id is not :nulo', array('nulo' => null), true);
        } elseif (!$_SESSION['modulo_documentos']['listado_documentos_financieros_nuevo']['fondos'] and !$_SESSION['modulo_documentos']['listado_documentos_financieros_nuevo']['documentos']) {
            $sql->where('do.dcu_fod_id is :nulo', array('nulo' => null), true);
            $sql->where('do.dcu_fod_id is not :nulo', array('nulo' => null), true);
        }

        $idEmpresa = $_SESSION[FE_USER_SESSION]['__persona_empresa_entorno_trabajo']['emp_id'];
        $idLocalidad = $_SESSION[FE_USER_SESSION]['__persona_empresa_organizacion_entorno_trabajo']['emo_loc_id'];

        $sql->where('do.dcu_emp_id = :empresa', array('empresa' => $idEmpresa), TRUE);
        $sql->where('do.dcu_loc_id = :localidad', array('localidad' => $idLocalidad), TRUE);

        $tblPersonaPersona = new Personas_Ds_PersonaPersona();

        $rsPersonaUsuario = $tblPersonaPersona->getListaPersonaUsuarioDependienteModulo($_SESSION[FE_USER_SESSION]['usu_prs_id'], MOD_DOCUMENTOS);

        if ($rsPersonaUsuario !== FALSE) {
            foreach ($rsPersonaUsuario as $item) {
                $listaItems[] = $item['usu_id'];
            }

            $listaItems[] = $_SESSION[FE_USER_SESSION]['usu_id'];

            if ($whereOrCreator) {
                $sql->whereOr('dcu_usu_id_propietario IN (' . implode(', ', $listaItems) . ')', array(), FALSE);
            } else {
                $sql->where('dcu_usu_id_propietario IN (' . implode(', ', $listaItems) . ')', array(), FALSE);
            }
        } else {
            $sql->where('dcu_usu_id_propietario = :idpropietario', array('idpropietario' => $_SESSION[FE_USER_SESSION]['usu_id']), TRUE);
        }

        $order = 'op.op_id DESC';

        if ($params != '' && is_array($params)) // Para aplicación de filtros y órdenes según envío del kendo
        {
            if (is_object($params[0]->filter)) {
                if (count($params[0]->filter->filters) <= 2) {
                    $where = [];
                    $valWhere = [];

                    foreach ($params[0]->filter->filters as $key => $filter) {
                        if (count($filter->filters) == 2) {
                            $iWhere = [];
                            $iValWhere = [];

                            foreach ($filter->filters as $iKey => $iFilter) {
                                if ($iFilter->field == 'f_registro') // Excepción para campo del tipo fecha
                                {
                                    if ($iFilter->value != '') {
                                        $fechaFiltro = new DateTime($iFilter->value);
                                        $iValFilter = $fechaFiltro->format('Y-m-d');
                                    } else {
                                        $iValFilter = $iFilter->value;
                                    }
                                } elseif ($iFilter->field == 'f_emision' || $iFilter->field == 'fvncorden'){ // Excepción para campo del tipo fecha{
                                    if ($iFilter->value != '') {
                                        $fechaFiltro = new DateTime($iFilter->value);
                                        $iValFilter = $fechaFiltro->format('Y-m-d');
                                    } else {
                                        $iValFilter = $iFilter->value;
                                    }
                                } else {
                                    $iValFilter = $iFilter->value;
                                }

                                $iWhere[] = sprintf($listaOperadores[$iFilter->operator]['expr'], $listaCampos[$iFilter->field], $iFilter->field . $iKey);
                                $iValWhere[$iFilter->field . $iKey] = sprintf($listaOperadores[$iFilter->operator]['val'], $iValFilter);
                            }

                            $iExpWhere = implode(' ' . $filter->logic . ' ', $iWhere);

                            $sql->where($iExpWhere, $iValWhere, TRUE);
                        } else {
                            if ($filter->field == 'f_registro') // Excepción para campo del tipo fecha
                            {
                                if ($filter->value != '') {
                                    $fechaFiltro = new DateTime($filter->value);
                                    $valFilter = $fechaFiltro->format('Y-m-d');
                                } else {
                                    $valFilter = $filter->value;
                                }
                            } elseif ($filter->field == 'f_emision' || $iFilter->field == 'fvncorden') // Excepción para campo del tipo fecha
                            {
                                if ($filter->value != '') {
                                    $fechaFiltro = new DateTime($filter->value);
                                    $valFilter = $fechaFiltro->format('Y-m-d');
                                } else {
                                    $valFilter = $filter->value;
                                }
                            } else {
                                $valFilter = $filter->value;
                            }

                            $where[] = sprintf($listaOperadores[$filter->operator]['expr'], $listaCampos[$filter->field], $filter->field . $key);
                            $valWhere[$filter->field . $key] = sprintf($listaOperadores[$filter->operator]['val'], $valFilter);
                        }
                    }

                    $expWhere = implode(' ' . $params[0]->filter->logic . ' ', $where);
                    $sql->where($expWhere, $valWhere, TRUE);
                } else {
                    $where = [];
                    $valWhere = [];

                    foreach ($params[0]->filter->filters as $key => $filter) {
                        if (count($filter->filters) == 2) {
                            $iWhere = [];
                            $iValWhere = [];

                            foreach ($filter->filters as $iKey => $iFilter) {
                                if ($iFilter->field == 'f_registro') // Excepción para campo del tipo fecha
                                {
                                    if ($iFilter->value != '') {
                                        $fechaFiltro = new DateTime($iFilter->value);
                                        $iValFilter = $fechaFiltro->format('Y-m-d');
                                    } else {
                                        $iValFilter = $iFilter->value;
                                    }
                                } elseif ($iFilter->field == 'f_emision' || $iFilter->field == 'fvncorden') {
                                    if ($iFilter->value != '') {
                                        $fechaFiltro = new DateTime($iFilter->value);
                                        $iValFilter = $fechaFiltro->format('Y-m-d');
                                    } else {
                                        $iValFilter = $iFilter->value;
                                    }
                                } else {
                                    $iValFilter = $iFilter->value;
                                }

                                $iWhere[] = sprintf($listaOperadores[$iFilter->operator]['expr'], $listaCampos[$iFilter->field], $iFilter->field . $iKey);
                                $iValWhere[$iFilter->field . $iKey] = sprintf($listaOperadores[$iFilter->operator]['val'], $iValFilter);
                            }
                            $iExpWhere = implode(' ' . $filter->logic . ' ', $iWhere);
                            $sql->where($iExpWhere, $iValWhere, TRUE);
                        } else {
                            if ($filter->field == 'f_registro') // Excepción para campo del tipo fecha
                            {
                                if ($filter->value != '') {
                                    $fechaFiltro = new DateTime($filter->value);
                                    $valFilter = $fechaFiltro->format('Y-m-d');
                                } else {
                                    $valFilter = $filter->value;
                                }
                            } elseif ($iFilter->field == 'f_emision' || $iFilter->field == 'fvncorden') {
                                if ($iFilter->value != '') {
                                    $fechaFiltro = new DateTime($iFilter->value);
                                    $iValFilter = $fechaFiltro->format('Y-m-d');
                                } else {
                                    $iValFilter = $iFilter->value;
                                }
                            } else {
                                $valFilter = $filter->value;
                            }

                            $where[] = sprintf($listaOperadores[$filter->operator]['expr'], $listaCampos[$filter->field], $filter->field . $key);
                            $valWhere[$filter->field . $key] = sprintf($listaOperadores[$filter->operator]['val'], $valFilter);
                        }
                    }

                    $expWhere = implode(' ' . $params[0]->filter->logic . ' ', $where);

                    $sql->where($expWhere, $valWhere, TRUE);
                }
            }

            if (is_array($params[0]->sort)) {
                $orders = [];

                foreach ($params[0]->sort as $sort) {
                    $orders[] = $listaCampos[$sort->field] . ' ' . $sort->dir;
                }

                if (count($orders) > 0) {
                    $sql->order(implode(', ', $orders));
                } else {
                    $sql->order($order);
                }
            } else {
                $sql->order($order);
            }
        } else {
            $sql->order($order);
        }

        $sql->prepare();

        $TotalRegistros = count($sql->fetchAll());

        if (!$esReporte) {
            if ($params != '' && is_array($params)) {
                if (is_object($params[0])) {
                    $sql->limit($params[0]->skip, $params[0]->pageSize);
                }
            }
        }

        $sql->prepare();

        return ['rs' => $sql->fetchAll(), 'total' => $TotalRegistros];
    }

    public function getDocumentosFinancierosAlmaceneroNuevo($params = '', $esReporte = false)
    {
        $listaCampos = [
            'id_orden'          => 'do.dcu_id',
            'tipo_documento'    => 'do.dcu_tdo_id',
            'fondo_codigo'      => 'fo.fon_codigo',
            'contiene'          => 'do.dcu_contiene',
            'estado'            => 'op.op_estado',
            'estado_sunat'      => 'ds.dcs_consulta_xml_code',
            'ruc_dni'           => 'do.dcu_rte_numero',
            'persona'           => 'do.dcu_rte_nombre',
            'serie'             => 'do.dcu_serie',
            'numero'            => 'do.dcu_numero',
            'f_emision'         => 'do.dcu_fecha_emision',
            'fvncorden'         => 'op.op_fecha_venc',
            'importe'           => 'do.dcu_importe',
            'empresa'           => 'do.dcu_emp_id',
            'area'              => 'ea.ema_area',
            'localidad'         => 'lo.loc_nombre',
            'semana'            => 'pi.pdi_numero',
            'banco'             => 'IF(ef.efi_id != "", efi_id, "0")',
            'detraccion'        => 'IF(dr.dcr_tipo_regimen = 2, dr.drc_monto_pct, "- - -")',
            'retencion'         => 'IF(dr.dcr_tipo_regimen = 3, dr.drc_monto_pct, "- - -")',
            'codigo_libro'      => 'do.dcu_codigo_libro',
            'correlativo'       => 'do.dcu_correlativo_libro',
            'f_registro'        => 'do.dcu_fecha_registro',
            'h_registro'        => 'do.dcu_hora_registro',
            'tipo_pago'         => 'ti.dtp_nombre'
        ];

        $listaOperadores = [
            'eq'                => ['expr' => '%s = :%s', 'val' => '%s'],
            'neq'               => ['expr' => '%s != :%s', 'val' => '%s'],
            'isnull'            => ['expr' => '%s IS NULL', 'val' => '%s'],
            'isnotnull'         => ['expr' => '%s IS NOT NULL', 'val' => '%s'],
            'lt'                => ['expr' => '%s < :%s', 'val' => '%s'],
            'lte'               => ['expr' => '%s <= :%s', 'val' => '%s'],
            'gt'                => ['expr' => '%s > :%s', 'val' => '%s'],
            'gte'               => ['expr' => '%s >= :%s', 'val' => '%s'],
            'startswith'        => ['expr' => '%s LIKE :%s', 'val' => '%s%%'],
            'endswith'          => ['expr' => '%s LIKE :%s', 'val' => '%%%s'],
            'contains'          => ['expr' => '%s LIKE :%s', 'val' => '%%%s%%'],
            'doesnotcontain'    => ['expr' => '%s NOT LIKE :%s', 'val' => '%%%s%%'],
            'isempty'           => ['expr' => 'TRIM(%s) IS NULL', 'val' => ''],
            'isnotempty'        => ['expr' => 'TRIM(%s) IS NOT NULL', 'val' => '']
        ];

        $sql = new Fw_Ds_Select();

        $sql->select()
            ->from(array('op' => $this->tableName), array('op_importe', 'op_fecha_venc', 'op_id', 'op_dcu_id', 'op_estado', 'op_usu_id_creador', 'op_pdi_id', 'op_tipo_regimen', 'op_importe_retenido'))
            ->joinLeft(array('do' => TBL_DCN_DOCUMENTO), 'do.dcu_id = op.op_dcu_id', array('dcu_id', 'dcu_formateo', 'dcu_nota_dcu_id', 'dcu_anexos', 'dcu_correlativo_libro', 'dcu_codigo_libro', 'dcu_serie' => 'IF(dcu_serie != "", dcu_serie, "- - -")', 'dcu_numero' => 'IF(dcu_numero != "", dcu_numero, "- - -")', 'dcu_rte_numero', 'dcu_rte_nombre', 'dcu_fecha_emision', 'dcu_importe', 'dcu_importe_neto', 'dcu_estado', 'dcu_contiene' => 'CASE WHEN dcu_contiene = 1 THEN "- - -" WHEN dcu_contiene = 2 THEN "LE" ELSE "FN" END', 'dcu_prs_id_propietario', 'dcu_usu_id_propietario', 'dcu_fecha_registro', 'dcu_hora_registro', 'dcu_tipo_regimen'))
            ->joinLeft(array('ds' => TBL_DCN_DOCUMENTO_SUNAT), 'ds.dcs_dcu_id = do.dcu_id', array('dcs_consulta_xml_code', 'dcs_consulta_xml_description'))
            ->joinLeft(array('td' => TBL_DCN_TIPO_DOCUMENTO), 'do.dcu_tdo_id = td.tdo_id', array('tdo_id', 'tdo_nombre', 'tdo_abreviatura'))
            ->joinLeft(array('dr' => TBL_DCN_DOCUMENTO_REGIMEN), 'dr.dcr_dcu_id = op.op_dcu_id', array('dcr_id', 'detraccion' => 'IF(dr.dcr_tipo_regimen = 2, dr.drc_monto_pct, "- - -")', 'retencion' => 'IF(dr.dcr_tipo_regimen = 3, dr.drc_monto_pct, "- - -")', 'drc_importe_total'))
            ->joinLeft(array('pi' => TBL_PERIODO_SEMANA_ISO), 'op.op_pdi_id = pi.pdi_id', array('pdi_numero' => 'IF(pdi_numero != "", pdi_numero, "- - -")'))
            ->joinLeft(array('tm' => TBL_FCT_TIPO_MONEDA), 'do.dcu_tim_id = tm.tim_id', array('tim_id', 'tim_descripcion', 'tim_simbolo', 'tim_terminacion'))
            ->joinLeft(array('dc' => TBL_DCN_DOCUMENTO_DCN_REMITENTE_CUENTA), 'dc.dre_dcu_id = op.op_dcu_id and dc.dre_dcc_id IS NULL', array('dre_id'))
            ->joinLeft(array('rc' => TBL_DCN_REMITENTE_CUENTA), 'dc.dre_drc_id = rc.drc_id', array('drc_id'))
            ->joinLeft(array('ef' => TBL_ENTIDAD_FINANCIERA), 'rc.drc_efi_id = ef.efi_id', array('efi_id', 'efi_abreviacion' => 'IF(efi_abreviacion != "", efi_abreviacion, "- - -")'))
            ->joinLeft(array('em' => TBL_EMPRESA), 'do.dcu_emp_id = em.emp_id', array('emp_id', 'emp_nombre', 'emp_abreviatura'))
            ->joinLeft(array('ea' => TBL_EMPRESA_AREA), 'do.dcu_ema_id = ea.ema_id', array('ema_id', 'ema_area'))
            ->joinLeft(array('lo' => TBL_LOCALIDAD), 'do.dcu_loc_id = lo.loc_id', array('loc_id', 'loc_nombre'))
            ->joinLeft(array('ti' => TBL_DCN_TIPO_PAGO), 'do.dcu_dtp_id = ti.dtp_id', array('dtp_nombre'))
            ->joinLeft(array('fd' => TBL_FONDO_DETALLE), 'do.dcu_fod_id = fd.fod_id', array('fod_id'))
            ->joinLeft(array('fo' => TBL_FONDO), 'fd.fod_fon_id = fo.fon_id', array('fon_id', 'fon_codigo' => 'IF(fon_codigo != "", fon_codigo, "- - -")', 'fon_pfp_id', 'fon_fot_id'))
            ->where('do.dcu_cdo_id = :clasificacion', array('clasificacion' => 1), TRUE) // Documentos financieros
            ->where('do.dcu_ema_id in (9, 58, 94, 114, 116, 61)', [], false) // Solo facturas del área de logística ws_empresa_area ema_area like %logistica%
            ->where('do.dcu_eliminado = :eliminado', array('eliminado' => 0), TRUE)
            ->where('op.op_eliminado = :eliminadoOr', array('eliminadoOr' => 0), TRUE)
            ->where('op.op_estado != :estadoOr', array('estadoOr' => DCN_ORDEN_ESTADO_ID_ANULADO), TRUE);

        if ($_SESSION['modulo_documentos']['listado_documentos_financieros_nuevo']['fondos'] and $_SESSION['modulo_documentos']['listado_documentos_financieros_nuevo']['documentos']) {
            # code...
        } elseif (!$_SESSION['modulo_documentos']['listado_documentos_financieros_nuevo']['fondos'] and $_SESSION['modulo_documentos']['listado_documentos_financieros_nuevo']['documentos']) {
            $sql->where('do.dcu_fod_id is :nulo', array('nulo' => null), true);
        } elseif ($_SESSION['modulo_documentos']['listado_documentos_financieros_nuevo']['fondos'] and !$_SESSION['modulo_documentos']['listado_documentos_financieros_nuevo']['documentos']) {
            $sql->where('do.dcu_fod_id is not :nulo', array('nulo' => null), true);
        } elseif (!$_SESSION['modulo_documentos']['listado_documentos_financieros_nuevo']['fondos'] and !$_SESSION['modulo_documentos']['listado_documentos_financieros_nuevo']['documentos']) {
            $sql->where('do.dcu_fod_id is :nulo', array('nulo' => null), true);
            $sql->where('do.dcu_fod_id is not :nulo', array('nulo' => null), true);
        }

        $idEmpresa = $_SESSION[FE_USER_SESSION]['__persona_empresa_entorno_trabajo']['emp_id'];
        $idLocalidad = $_SESSION[FE_USER_SESSION]['__persona_empresa_organizacion_entorno_trabajo']['emo_loc_id'];

        $sql->where('do.dcu_emp_id = :empresa', array('empresa' => $idEmpresa), TRUE);
        $sql->where('do.dcu_loc_id = :localidad', array('localidad' => $idLocalidad), TRUE);

        $order = 'op.op_id DESC';

        if ($params != '' && is_array($params)) // Para aplicación de filtros y órdenes según envío del kendo
        {
            if (is_object($params[0]->filter)) {
                if (count($params[0]->filter->filters) <= 2) {
                    $where = [];
                    $valWhere = [];

                    foreach ($params[0]->filter->filters as $key => $filter) {
                        if (count($filter->filters) == 2) {
                            $iWhere = [];
                            $iValWhere = [];

                            foreach ($filter->filters as $iKey => $iFilter) {
                                if ($iFilter->field == 'f_registro') // Excepción para campo del tipo fecha
                                {
                                    if ($iFilter->value != '') {
                                        $fechaFiltro = new DateTime($iFilter->value);
                                        $iValFilter = $fechaFiltro->format('Y-m-d');
                                    } else {
                                        $iValFilter = $iFilter->value;
                                    }
                                } elseif ($iFilter->field == 'f_emision' || $iFilter->field == 'fvncorden') {
                                    if ($iFilter->value != '') {
                                        $fechaFiltro = new DateTime($iFilter->value);
                                        $iValFilter = $fechaFiltro->format('Y-m-d');
                                    } else {
                                        $iValFilter = $iFilter->value;
                                    }
                                } else {
                                    $iValFilter = $iFilter->value;
                                }

                                $iWhere[] = sprintf($listaOperadores[$iFilter->operator]['expr'], $listaCampos[$iFilter->field], $iFilter->field . $iKey);
                                $iValWhere[$iFilter->field . $iKey] = sprintf($listaOperadores[$iFilter->operator]['val'], $iValFilter);
                            }

                            $iExpWhere = implode(' ' . $filter->logic . ' ', $iWhere);

                            $sql->where($iExpWhere, $iValWhere, TRUE);
                        } else {
                            if ($filter->field == 'f_registro') // Excepción para campo del tipo fecha
                            {
                                if ($filter->value != '') {
                                    $fechaFiltro = new DateTime($filter->value);
                                    $valFilter = $fechaFiltro->format('Y-m-d');
                                } else {
                                    $valFilter = $filter->value;
                                }
                            } elseif ($filter->field == 'f_emision' || $filter->field == 'fvncorden') // Excepción para campo del tipo fecha
                            {
                                if ($filter->value != '') {
                                    $fechaFiltro = new DateTime($filter->value);
                                    $valFilter = $fechaFiltro->format('Y-m-d');
                                } else {
                                    $valFilter = $filter->value;
                                }
                            } else {
                                $valFilter = $filter->value;
                            }

                            $where[] = sprintf($listaOperadores[$filter->operator]['expr'], $listaCampos[$filter->field], $filter->field . $key);
                            $valWhere[$filter->field . $key] = sprintf($listaOperadores[$filter->operator]['val'], $valFilter);
                        }
                    }

                    $expWhere = implode(' ' . $params[0]->filter->logic . ' ', $where);
                    $sql->where($expWhere, $valWhere, TRUE);
                } else {
                    $where = [];
                    $valWhere = [];

                    foreach ($params[0]->filter->filters as $key => $filter) {
                        if (count($filter->filters) == 2) {
                            $iWhere = [];
                            $iValWhere = [];

                            foreach ($filter->filters as $iKey => $iFilter) {
                                if ($iFilter->field == 'f_registro') // Excepción para campo del tipo fecha
                                {
                                    if ($iFilter->value != '') {
                                        $fechaFiltro = new DateTime($iFilter->value);
                                        $iValFilter = $fechaFiltro->format('Y-m-d');
                                    } else {
                                        $iValFilter = $iFilter->value;
                                    }
                                } elseif ($iFilter->field == 'f_emision' || $iFilter->field == 'fvncorden') {
                                    if ($iFilter->value != '') {
                                        $fechaFiltro = new DateTime($iFilter->value);
                                        $iValFilter = $fechaFiltro->format('Y-m-d');
                                    } else {
                                        $iValFilter = $iFilter->value;
                                    }
                                } else {
                                    $iValFilter = $iFilter->value;
                                }

                                $iWhere[] = sprintf($listaOperadores[$iFilter->operator]['expr'], $listaCampos[$iFilter->field], $iFilter->field . $iKey);
                                $iValWhere[$iFilter->field . $iKey] = sprintf($listaOperadores[$iFilter->operator]['val'], $iValFilter);
                            }
                            $iExpWhere = implode(' ' . $filter->logic . ' ', $iWhere);
                            $sql->where($iExpWhere, $iValWhere, TRUE);
                        } else {
                            if ($filter->field == 'f_registro') // Excepción para campo del tipo fecha
                            {
                                if ($filter->value != '') {
                                    $fechaFiltro = new DateTime($filter->value);
                                    $valFilter = $fechaFiltro->format('Y-m-d');
                                } else {
                                    $valFilter = $filter->value;
                                }
                            } elseif ($iFilter->field == 'f_emision' || $iFilter->field == 'fvncorden') {
                                if ($iFilter->value != '') {
                                    $fechaFiltro = new DateTime($iFilter->value);
                                    $iValFilter = $fechaFiltro->format('Y-m-d');
                                } else {
                                    $iValFilter = $iFilter->value;
                                }
                            } else {
                                $valFilter = $filter->value;
                            }

                            $where[] = sprintf($listaOperadores[$filter->operator]['expr'], $listaCampos[$filter->field], $filter->field . $key);
                            $valWhere[$filter->field . $key] = sprintf($listaOperadores[$filter->operator]['val'], $valFilter);
                        }
                    }

                    $expWhere = implode(' ' . $params[0]->filter->logic . ' ', $where);

                    $sql->where($expWhere, $valWhere, TRUE);
                }
            }

            if (is_array($params[0]->sort)) {
                $orders = [];

                foreach ($params[0]->sort as $sort) {
                    $orders[] = $listaCampos[$sort->field] . ' ' . $sort->dir;
                }

                if (count($orders) > 0) {
                    $sql->order(implode(', ', $orders));
                } else {
                    $sql->order($order);
                }
            } else {
                $sql->order($order);
            }
        } else {
            $sql->order($order);
        }

        $sql->prepare();

        $TotalRegistros = count($sql->fetchAll());

        if (!$esReporte) {
            if ($params != '' && is_array($params)) {
                if (is_object($params[0])) {
                    $sql->limit($params[0]->skip, $params[0]->pageSize);
                }
            }
        }

        $sql->prepare();

        return ['rs' => $sql->fetchAll(), 'total' => $TotalRegistros];
    }

    // ORDENES DE CLASIFICACION **INTERNO**

    public function getDocumentosInternosAdministradorNuevo($params = '', $esReporte = false)
    {
        $listaCampos = [
            'id_orden'      => 'do.dcu_id',
            'fondo_codigo'  => 'fo.fon_codigo',
            'estado'        => 'op.op_estado',
            'ruc_dni'       => 'do.dcu_rte_numero',
            'creador'       => 'CONCAT(pe.prs_nombres," ",pe.prs_apellido_paterno," ",pe.prs_apellido_materno)',
            'importe'       => 'do.dcu_importe',
            'empresa'       => 'do.dcu_emp_id',
            'area'          => 'ea.ema_area',
            'localidad'     => 'lo.loc_nombre',
            'codigo_libro'  => 'do.dcu_codigo_libro',
            'correlativo'   => 'do.dcu_correlativo_libro',
            'semana'        => 'pi.pdi_numero',
            'f_registro'    => 'do.dcu_fecha_registro',
            'tipo_pago'     => 'ti.dtp_nombre'
        ];

        $listaOperadores = [
            'eq'                => ['expr' => '%s = :%s', 'val' => '%s'],
            'neq'               => ['expr' => '%s != :%s', 'val' => '%s'],
            'isnull'            => ['expr' => '%s IS NULL', 'val' => '%s'],
            'isnotnull'         => ['expr' => '%s IS NOT NULL', 'val' => '%s'],
            'lt'                => ['expr' => '%s < :%s', 'val' => '%s'],
            'lte'               => ['expr' => '%s <= :%s', 'val' => '%s'],
            'gt'                => ['expr' => '%s > :%s', 'val' => '%s'],
            'gte'               => ['expr' => '%s >= :%s', 'val' => '%s'],
            'startswith'        => ['expr' => '%s LIKE :%s', 'val' => '%s%%'],
            'endswith'          => ['expr' => '%s LIKE :%s', 'val' => '%%%s'],
            'contains'          => ['expr' => '%s LIKE :%s', 'val' => '%%%s%%'],
            'doesnotcontain'    => ['expr' => '%s NOT LIKE :%s', 'val' => '%%%s%%'],
            'isempty'           => ['expr' => 'TRIM(%s) IS NULL', 'val' => ''],
            'isnotempty'        => ['expr' => 'TRIM(%s) IS NOT NULL', 'val' => '']
        ];

        $sql = new Fw_Ds_Select();

        $sql->select()
            ->from(array('op' => $this->tableName), array('op_importe', 'op_fecha_venc', 'op_id', 'op_dcu_id', 'op_estado', 'op_usu_id_creador', 'op_pdi_id', 'op_tipo_regimen', 'op_importe_retenido'))
            ->joinLeft(array('do' => TBL_DCN_DOCUMENTO), 'do.dcu_id = op.op_dcu_id', array('dcu_id', 'dcu_estado', 'dcu_anexos', 'dcu_correlativo_libro', 'dcu_codigo_libro', 'dcu_serie' => 'IF(dcu_serie != "", dcu_serie, "- - -")', 'dcu_numero' => 'IF(dcu_numero != "", dcu_numero, "- - -")', 'dcu_rte_numero' => 'IF(dcu_rte_numero != "", dcu_rte_numero, "- - -")', 'dcu_rte_nombre' => 'IF(dcu_rte_nombre != "", dcu_rte_nombre, "- - -")', 'dcu_fecha_emision' => 'IF(dcu_fecha_emision != "", dcu_fecha_emision, "0000-01-01")', 'dcu_importe', 'dcu_estado', 'dcu_contiene' => 'CASE WHEN dcu_contiene = 1 THEN "- - -" WHEN dcu_contiene = 2 THEN "LE" ELSE "FN" END', 'dcu_prs_id_propietario', 'dcu_usu_id_propietario', 'dcu_fecha_registro', 'dcu_hora_registro'))
            ->joinLeft(array('pe' => TBL_PERSONA), 'do.dcu_prs_id_creador = pe.prs_id', array('creador' => 'CONCAT(prs_nombres," ",prs_apellido_paterno," ",prs_apellido_materno)'))
            ->joinLeft(array('td' => TBL_DCN_TIPO_DOCUMENTO), 'do.dcu_tdo_id = td.tdo_id', array('tdo_id', 'tdo_nombre', 'tdo_abreviatura'))
            ->joinLeft(array('pi' => TBL_PERIODO_SEMANA_ISO), 'op.op_pdi_id = pi.pdi_id', array('pdi_numero' => 'IF(pdi_numero != "", pdi_numero, "- - -")'))
            ->joinLeft(array('tm' => TBL_FCT_TIPO_MONEDA), 'do.dcu_tim_id = tm.tim_id', array('tim_id', 'tim_descripcion', 'tim_simbolo', 'tim_terminacion'))
            ->joinLeft(array('em' => TBL_EMPRESA), 'do.dcu_emp_id = em.emp_id', array('emp_id', 'emp_nombre', 'emp_abreviatura'))
            ->joinLeft(array('ea' => TBL_EMPRESA_AREA), 'do.dcu_ema_id = ea.ema_id', array('ema_id', 'ema_area'))
            ->joinLeft(array('lo' => TBL_LOCALIDAD), 'do.dcu_loc_id = lo.loc_id', array('loc_id', 'loc_nombre'))
            ->joinLeft(array('ti' => TBL_DCN_TIPO_PAGO), 'do.dcu_dtp_id = ti.dtp_id', array('dtp_nombre'))
            ->joinLeft(array('fd' => TBL_FONDO_DETALLE), 'do.dcu_fod_id = fd.fod_id', array('fod_id'))
            ->joinLeft(array('fo' => TBL_FONDO), 'fd.fod_fon_id = fo.fon_id', array('fon_id', 'fon_codigo' => 'IF(fon_codigo != "", fon_codigo, "- - -")', 'fon_pfp_id', 'fon_fot_id'))
            ->where('do.dcu_cdo_id = :clasificacion', array('clasificacion' => 2), TRUE) // Documentos internos
            ->where('do.dcu_eliminado = :eliminado', array('eliminado' => 0), TRUE)
            ->where('op.op_eliminado = :eliminadoOr', array('eliminadoOr' => 0), TRUE)
            ->where('op.op_estado != :estadoOr', array('estadoOr' => DCN_ORDEN_ESTADO_ID_ANULADO), TRUE);

        if ($_SESSION['modulo_documentos']['listado_documentos_financieros_nuevo']['fondos'] and $_SESSION['modulo_documentos']['listado_documentos_financieros_nuevo']['documentos']) {
            # code...
        } elseif (!$_SESSION['modulo_documentos']['listado_documentos_financieros_nuevo']['fondos'] and $_SESSION['modulo_documentos']['listado_documentos_financieros_nuevo']['documentos']) {
            $sql->where('do.dcu_fod_id is :nulo', array('nulo' => null), true);
        } elseif ($_SESSION['modulo_documentos']['listado_documentos_financieros_nuevo']['fondos'] and !$_SESSION['modulo_documentos']['listado_documentos_financieros_nuevo']['documentos']) {
            $sql->where('do.dcu_fod_id is not :nulo', array('nulo' => null), true);
        } elseif (!$_SESSION['modulo_documentos']['listado_documentos_financieros_nuevo']['fondos'] and !$_SESSION['modulo_documentos']['listado_documentos_financieros_nuevo']['documentos']) {
            $sql->where('do.dcu_fod_id is :nulo', array('nulo' => null), true);
            $sql->where('do.dcu_fod_id is not :nulo', array('nulo' => null), true);
        }

        $idEmpresa = $_SESSION[FE_USER_SESSION]['__persona_empresa_entorno_trabajo']['emp_id'];
        $idLocalidad = $_SESSION[FE_USER_SESSION]['__persona_empresa_organizacion_entorno_trabajo']['emo_loc_id'];

        $sql->where('do.dcu_emp_id = :empresa', array('empresa' => $idEmpresa), TRUE);
        $sql->where('do.dcu_loc_id = :localidad', array('localidad' => $idLocalidad), TRUE);

        $order = 'op.op_id DESC';

        if ($params != '' && is_array($params)) // Para aplicación de filtros y órdenes según envío del kendo
        {
            if (is_object($params[0]->filter)) {
                if (count($params[0]->filter->filters) <= 2) {
                    $where = [];
                    $valWhere = [];

                    foreach ($params[0]->filter->filters as $key => $filter) {
                        if (count($filter->filters) == 2) {
                            $iWhere = [];
                            $iValWhere = [];

                            foreach ($filter->filters as $iKey => $iFilter) {
                                if ($iFilter->field == 'f_registro') // Excepción para campo del tipo fecha
                                {
                                    if ($iFilter->value != '') {
                                        $fechaFiltro = new DateTime($iFilter->value);
                                        $iValFilter = $fechaFiltro->format('Y-m-d');
                                    } else {
                                        $iValFilter = $iFilter->value;
                                    }
                                } else {
                                    $iValFilter = $iFilter->value;
                                }

                                $iWhere[] = sprintf($listaOperadores[$iFilter->operator]['expr'], $listaCampos[$iFilter->field], $iFilter->field . $iKey);
                                $iValWhere[$iFilter->field . $iKey] = sprintf($listaOperadores[$iFilter->operator]['val'], $iValFilter);
                            }

                            $iExpWhere = implode(' ' . $filter->logic . ' ', $iWhere);

                            $sql->where($iExpWhere, $iValWhere, TRUE);
                        } else {
                            if ($filter->field == 'f_registro') // Excepción para campo del tipo fecha
                            {
                                if ($filter->value != '') {
                                    $fechaFiltro = new DateTime($filter->value);
                                    $valFilter = $fechaFiltro->format('Y-m-d');
                                } else {
                                    $valFilter = $filter->value;
                                }
                            } else {
                                $valFilter = $filter->value;
                            }

                            $where[] = sprintf($listaOperadores[$filter->operator]['expr'], $listaCampos[$filter->field], $filter->field . $key);
                            $valWhere[$filter->field . $key] = sprintf($listaOperadores[$filter->operator]['val'], $valFilter);
                        }
                    }

                    $expWhere = implode(' ' . $params[0]->filter->logic . ' ', $where);
                    $sql->where($expWhere, $valWhere, TRUE);
                } else {
                    $where = [];
                    $valWhere = [];

                    foreach ($params[0]->filter->filters as $key => $filter) {
                        if (count($filter->filters) == 2) {
                            $iWhere = [];
                            $iValWhere = [];

                            foreach ($filter->filters as $iKey => $iFilter) {
                                if ($iFilter->field == 'f_registro') // Excepción para campo del tipo fecha
                                {
                                    if ($iFilter->value != '') {
                                        $fechaFiltro = new DateTime($iFilter->value);
                                        $iValFilter = $fechaFiltro->format('Y-m-d');
                                    } else {
                                        $iValFilter = $iFilter->value;
                                    }
                                } else {
                                    $iValFilter = $iFilter->value;
                                }

                                $iWhere[] = sprintf($listaOperadores[$iFilter->operator]['expr'], $listaCampos[$iFilter->field], $iFilter->field . $iKey);
                                $iValWhere[$iFilter->field . $iKey] = sprintf($listaOperadores[$iFilter->operator]['val'], $iValFilter);
                            }
                            $iExpWhere = implode(' ' . $filter->logic . ' ', $iWhere);
                            $sql->where($iExpWhere, $iValWhere, TRUE);
                        } else {
                            if ($filter->field == 'f_registro') // Excepción para campo del tipo fecha
                            {
                                if ($filter->value != '') {
                                    $fechaFiltro = new DateTime($filter->value);
                                    $valFilter = $fechaFiltro->format('Y-m-d');
                                } else {
                                    $valFilter = $filter->value;
                                }
                            } else {
                                $valFilter = $filter->value;
                            }

                            $where[] = sprintf($listaOperadores[$filter->operator]['expr'], $listaCampos[$filter->field], $filter->field . $key);
                            $valWhere[$filter->field . $key] = sprintf($listaOperadores[$filter->operator]['val'], $valFilter);
                        }
                    }

                    $expWhere = implode(' ' . $params[0]->filter->logic . ' ', $where);

                    $sql->where($expWhere, $valWhere, TRUE);
                }
            }

            if (is_array($params[0]->sort)) {
                $orders = [];

                foreach ($params[0]->sort as $sort) {
                    $orders[] = $listaCampos[$sort->field] . ' ' . $sort->dir;
                }

                if (count($orders) > 0) {
                    $sql->order(implode(', ', $orders));
                } else {
                    $sql->order($order);
                }
            } else {
                $sql->order($order);
            }
        } else {
            $sql->order($order);
        }

        $sql->prepare();

        $TotalRegistros = count($sql->fetchAll());

        if (!$esReporte) {
            if ($params != '' && is_array($params)) {
                if (is_object($params[0])) {
                    $sql->limit($params[0]->skip, $params[0]->pageSize);
                }
            }
        }

        $sql->prepare();

        return ['rs' => $sql->fetchAll(), 'total' => $TotalRegistros];
    }

    public function getDocumentosInternosContadorNuevo($params = '', $esReporte = false)
    {
        $listaCampos = [
            'id_orden'      => 'do.dcu_id',
            'fondo_codigo'  => 'fo.fon_codigo',
            'estado'        => 'op.op_estado',
            'ruc_dni'       => 'do.dcu_rte_numero',
            'creador'       => 'CONCAT(pe.prs_nombres," ",pe.prs_apellido_paterno," ",pe.prs_apellido_materno)',
            'importe'       => 'do.dcu_importe',
            'empresa'       => 'do.dcu_emp_id',
            'area'          => 'ea.ema_area',
            'localidad'     => 'lo.loc_nombre',
            'codigo_libro'  => 'do.dcu_codigo_libro',
            'correlativo'   => 'do.dcu_correlativo_libro',
            'semana'        => 'pi.pdi_numero',
            'f_registro'    => 'do.dcu_fecha_registro',
            'tipo_pago'     => 'ti.dtp_nombre'
        ];

        $listaOperadores = [
            'eq'                => ['expr' => '%s = :%s', 'val' => '%s'],
            'neq'               => ['expr' => '%s != :%s', 'val' => '%s'],
            'isnull'            => ['expr' => '%s IS NULL', 'val' => '%s'],
            'isnotnull'         => ['expr' => '%s IS NOT NULL', 'val' => '%s'],
            'lt'                => ['expr' => '%s < :%s', 'val' => '%s'],
            'lte'               => ['expr' => '%s <= :%s', 'val' => '%s'],
            'gt'                => ['expr' => '%s > :%s', 'val' => '%s'],
            'gte'               => ['expr' => '%s >= :%s', 'val' => '%s'],
            'startswith'        => ['expr' => '%s LIKE :%s', 'val' => '%s%%'],
            'endswith'          => ['expr' => '%s LIKE :%s', 'val' => '%%%s'],
            'contains'          => ['expr' => '%s LIKE :%s', 'val' => '%%%s%%'],
            'doesnotcontain'    => ['expr' => '%s NOT LIKE :%s', 'val' => '%%%s%%'],
            'isempty'           => ['expr' => 'TRIM(%s) IS NULL', 'val' => ''],
            'isnotempty'        => ['expr' => 'TRIM(%s) IS NOT NULL', 'val' => '']
        ];

        $sql = new Fw_Ds_Select();

        $sql->select()
            ->from(array('op' => $this->tableName), array('op_importe', 'op_fecha_venc', 'op_id', 'op_dcu_id', 'op_estado', 'op_usu_id_creador', 'op_pdi_id', 'op_tipo_regimen', 'op_importe_retenido'))
            ->joinLeft(array('do' => TBL_DCN_DOCUMENTO), 'do.dcu_id = op.op_dcu_id', array('dcu_id', 'dcu_estado', 'dcu_anexos', 'dcu_correlativo_libro', 'dcu_codigo_libro', 'dcu_serie' => 'IF(dcu_serie != "", dcu_serie, "- - -")', 'dcu_numero' => 'IF(dcu_numero != "", dcu_numero, "- - -")', 'dcu_rte_numero' => 'IF(dcu_rte_numero != "", dcu_rte_numero, "- - -")', 'dcu_rte_nombre' => 'IF(dcu_rte_nombre != "", dcu_rte_nombre, "- - -")', 'dcu_fecha_emision' => 'IF(dcu_fecha_emision != "", dcu_fecha_emision, "0000-01-01")', 'dcu_importe', 'dcu_estado', 'dcu_contiene' => 'CASE WHEN dcu_contiene = 1 THEN "- - -" WHEN dcu_contiene = 2 THEN "LE" ELSE "FN" END', 'dcu_prs_id_propietario', 'dcu_usu_id_propietario', 'dcu_fecha_registro', 'dcu_hora_registro'))
            ->joinLeft(array('pe' => TBL_PERSONA), 'do.dcu_prs_id_creador = pe.prs_id', array('creador' => 'CONCAT(prs_nombres," ",prs_apellido_paterno," ",prs_apellido_materno)'))
            ->joinLeft(array('td' => TBL_DCN_TIPO_DOCUMENTO), 'do.dcu_tdo_id = td.tdo_id', array('tdo_id', 'tdo_nombre', 'tdo_abreviatura'))
            ->joinLeft(array('pi' => TBL_PERIODO_SEMANA_ISO), 'op.op_pdi_id = pi.pdi_id', array('pdi_numero' => 'IF(pdi_numero != "", pdi_numero, "- - -")'))
            ->joinLeft(array('tm' => TBL_FCT_TIPO_MONEDA), 'do.dcu_tim_id = tm.tim_id', array('tim_id', 'tim_descripcion', 'tim_simbolo', 'tim_terminacion'))
            ->joinLeft(array('em' => TBL_EMPRESA), 'do.dcu_emp_id = em.emp_id', array('emp_id', 'emp_nombre', 'emp_abreviatura'))
            ->joinLeft(array('ea' => TBL_EMPRESA_AREA), 'do.dcu_ema_id = ea.ema_id', array('ema_id', 'ema_area'))
            ->joinLeft(array('lo' => TBL_LOCALIDAD), 'do.dcu_loc_id = lo.loc_id', array('loc_id', 'loc_nombre'))
            ->joinLeft(array('ti' => TBL_DCN_TIPO_PAGO), 'do.dcu_dtp_id = ti.dtp_id', array('dtp_nombre'))
            ->joinLeft(array('fd' => TBL_FONDO_DETALLE), 'do.dcu_fod_id = fd.fod_id', array('fod_id'))
            ->joinLeft(array('fo' => TBL_FONDO), 'fd.fod_fon_id = fo.fon_id', array('fon_id', 'fon_codigo' => 'IF(fon_codigo != "", fon_codigo, "- - -")', 'fon_pfp_id', 'fon_fot_id'))
            ->where('do.dcu_cdo_id = :clasificacion', array('clasificacion' => 2), TRUE) // Documentos internos
            ->where('do.dcu_eliminado = :eliminado', array('eliminado' => 0), TRUE)
            ->where('op.op_eliminado = :eliminadoOr', array('eliminadoOr' => 0), TRUE)
            ->where('op.op_estado != :estadoOr', array('estadoOr' => DCN_ORDEN_ESTADO_ID_ANULADO), TRUE);

        if ($_SESSION['modulo_documentos']['listado_documentos_financieros_nuevo']['fondos'] and $_SESSION['modulo_documentos']['listado_documentos_financieros_nuevo']['documentos']) {
            # code...
        } elseif (!$_SESSION['modulo_documentos']['listado_documentos_financieros_nuevo']['fondos'] and $_SESSION['modulo_documentos']['listado_documentos_financieros_nuevo']['documentos']) {
            $sql->where('do.dcu_fod_id is :nulo', array('nulo' => null), true);
        } elseif ($_SESSION['modulo_documentos']['listado_documentos_financieros_nuevo']['fondos'] and !$_SESSION['modulo_documentos']['listado_documentos_financieros_nuevo']['documentos']) {
            $sql->where('do.dcu_fod_id is not :nulo', array('nulo' => null), true);
        } elseif (!$_SESSION['modulo_documentos']['listado_documentos_financieros_nuevo']['fondos'] and !$_SESSION['modulo_documentos']['listado_documentos_financieros_nuevo']['documentos']) {
            $sql->where('do.dcu_fod_id is :nulo', array('nulo' => null), true);
            $sql->where('do.dcu_fod_id is not :nulo', array('nulo' => null), true);
        }

        $idEmpresa = $_SESSION[FE_USER_SESSION]['__persona_empresa_entorno_trabajo']['emp_id'];
        $idLocalidad = $_SESSION[FE_USER_SESSION]['__persona_empresa_organizacion_entorno_trabajo']['emo_loc_id'];

        $sql->where('do.dcu_emp_id = :empresa', array('empresa' => $idEmpresa), TRUE);
        $sql->where('do.dcu_loc_id = :localidad', array('localidad' => $idLocalidad), TRUE);

        $order = 'op.op_id DESC';

        if ($params != '' && is_array($params)) // Para aplicación de filtros y órdenes según envío del kendo
        {
            if (is_object($params[0]->filter)) {
                if (count($params[0]->filter->filters) <= 2) {
                    $where = [];
                    $valWhere = [];

                    foreach ($params[0]->filter->filters as $key => $filter) {
                        if (count($filter->filters) == 2) {
                            $iWhere = [];
                            $iValWhere = [];

                            foreach ($filter->filters as $iKey => $iFilter) {
                                if ($iFilter->field == 'f_registro') // Excepción para campo del tipo fecha
                                {
                                    if ($iFilter->value != '') {
                                        $fechaFiltro = new DateTime($iFilter->value);
                                        $iValFilter = $fechaFiltro->format('Y-m-d');
                                    } else {
                                        $iValFilter = $iFilter->value;
                                    }
                                } else {
                                    $iValFilter = $iFilter->value;
                                }

                                $iWhere[] = sprintf($listaOperadores[$iFilter->operator]['expr'], $listaCampos[$iFilter->field], $iFilter->field . $iKey);
                                $iValWhere[$iFilter->field . $iKey] = sprintf($listaOperadores[$iFilter->operator]['val'], $iValFilter);
                            }

                            $iExpWhere = implode(' ' . $filter->logic . ' ', $iWhere);

                            $sql->where($iExpWhere, $iValWhere, TRUE);
                        } else {
                            if ($filter->field == 'f_registro') // Excepción para campo del tipo fecha
                            {
                                if ($filter->value != '') {
                                    $fechaFiltro = new DateTime($filter->value);
                                    $valFilter = $fechaFiltro->format('Y-m-d');
                                } else {
                                    $valFilter = $filter->value;
                                }
                            } else {
                                $valFilter = $filter->value;
                            }

                            $where[] = sprintf($listaOperadores[$filter->operator]['expr'], $listaCampos[$filter->field], $filter->field . $key);
                            $valWhere[$filter->field . $key] = sprintf($listaOperadores[$filter->operator]['val'], $valFilter);
                        }
                    }

                    $expWhere = implode(' ' . $params[0]->filter->logic . ' ', $where);
                    $sql->where($expWhere, $valWhere, TRUE);
                } else {
                    $where = [];
                    $valWhere = [];

                    foreach ($params[0]->filter->filters as $key => $filter) {
                        if (count($filter->filters) == 2) {
                            $iWhere = [];
                            $iValWhere = [];

                            foreach ($filter->filters as $iKey => $iFilter) {
                                if ($iFilter->field == 'f_registro') // Excepción para campo del tipo fecha
                                {
                                    if ($iFilter->value != '') {
                                        $fechaFiltro = new DateTime($iFilter->value);
                                        $iValFilter = $fechaFiltro->format('Y-m-d');
                                    } else {
                                        $iValFilter = $iFilter->value;
                                    }
                                } else {
                                    $iValFilter = $iFilter->value;
                                }

                                $iWhere[] = sprintf($listaOperadores[$iFilter->operator]['expr'], $listaCampos[$iFilter->field], $iFilter->field . $iKey);
                                $iValWhere[$iFilter->field . $iKey] = sprintf($listaOperadores[$iFilter->operator]['val'], $iValFilter);
                            }
                            $iExpWhere = implode(' ' . $filter->logic . ' ', $iWhere);
                            $sql->where($iExpWhere, $iValWhere, TRUE);
                        } else {
                            if ($filter->field == 'f_registro') // Excepción para campo del tipo fecha
                            {
                                if ($filter->value != '') {
                                    $fechaFiltro = new DateTime($filter->value);
                                    $valFilter = $fechaFiltro->format('Y-m-d');
                                } else {
                                    $valFilter = $filter->value;
                                }
                            } else {
                                $valFilter = $filter->value;
                            }

                            $where[] = sprintf($listaOperadores[$filter->operator]['expr'], $listaCampos[$filter->field], $filter->field . $key);
                            $valWhere[$filter->field . $key] = sprintf($listaOperadores[$filter->operator]['val'], $valFilter);
                        }
                    }

                    $expWhere = implode(' ' . $params[0]->filter->logic . ' ', $where);

                    $sql->where($expWhere, $valWhere, TRUE);
                }
            }

            if (is_array($params[0]->sort)) {
                $orders = [];

                foreach ($params[0]->sort as $sort) {
                    $orders[] = $listaCampos[$sort->field] . ' ' . $sort->dir;
                }

                if (count($orders) > 0) {
                    $sql->order(implode(', ', $orders));
                } else {
                    $sql->order($order);
                }
            } else {
                $sql->order($order);
            }
        } else {
            $sql->order($order);
        }

        $sql->prepare();

        $TotalRegistros = count($sql->fetchAll());

        if (!$esReporte) {
            if ($params != '' && is_array($params)) {
                if (is_object($params[0])) {
                    $sql->limit($params[0]->skip, $params[0]->pageSize);
                }
            }
        }

        $sql->prepare();

        return ['rs' => $sql->fetchAll(), 'total' => $TotalRegistros];
    }

    public function getDocumentosInternosPropietarioNuevo($params = '', $esReporte = false)
    {
        $listaCampos = [
            'id_orden'      => 'do.dcu_id',
            'fondo_codigo'  => 'fo.fon_codigo',
            'estado'        => 'do.dcu_estado',
            'ruc_dni'       => 'do.dcu_rte_numero',
            'creador'       => 'CONCAT(pe.prs_nombres," ",pe.prs_apellido_paterno," ",pe.prs_apellido_materno)',
            'importe'       => 'do.dcu_importe',
            'empresa'       => 'do.dcu_emp_id',
            'area'          => 'ea.ema_area',
            'localidad'     => 'lo.loc_nombre',
            'semana'        => 'pi.pdi_numero',
            'codigo_libro'  => 'do.dcu_codigo_libro',
            'correlativo'   => 'do.dcu_correlativo_libro',
            'f_registro'    => 'do.dcu_fecha_registro',
            'tipo_pago'     => 'ti.dtp_nombre'
        ];

        $listaOperadores = [
            'eq'                => ['expr' => '%s = :%s', 'val' => '%s'],
            'neq'               => ['expr' => '%s != :%s', 'val' => '%s'],
            'isnull'            => ['expr' => '%s IS NULL', 'val' => '%s'],
            'isnotnull'         => ['expr' => '%s IS NOT NULL', 'val' => '%s'],
            'lt'                => ['expr' => '%s < :%s', 'val' => '%s'],
            'lte'               => ['expr' => '%s <= :%s', 'val' => '%s'],
            'gt'                => ['expr' => '%s > :%s', 'val' => '%s'],
            'gte'               => ['expr' => '%s >= :%s', 'val' => '%s'],
            'startswith'        => ['expr' => '%s LIKE :%s', 'val' => '%s%%'],
            'endswith'          => ['expr' => '%s LIKE :%s', 'val' => '%%%s'],
            'contains'          => ['expr' => '%s LIKE :%s', 'val' => '%%%s%%'],
            'doesnotcontain'    => ['expr' => '%s NOT LIKE :%s', 'val' => '%%%s%%'],
            'isempty'           => ['expr' => 'TRIM(%s) IS NULL', 'val' => ''],
            'isnotempty'        => ['expr' => 'TRIM(%s) IS NOT NULL', 'val' => '']
        ];

        $sql = new Fw_Ds_Select();

        $sql->select()
            ->from(array('op' => $this->tableName), array('op_importe', 'op_fecha_venc', 'op_id', 'op_dcu_id', 'op_estado', 'op_usu_id_creador', 'op_pdi_id', 'op_tipo_regimen', 'op_importe_retenido'))
            ->joinLeft(array('do' => TBL_DCN_DOCUMENTO), 'do.dcu_id = op.op_dcu_id', array('dcu_id', 'dcu_anexos', 'dcu_correlativo_libro', 'dcu_codigo_libro', 'dcu_serie' => 'IF(dcu_serie != "", dcu_serie, "- - -")', 'dcu_numero' => 'IF(dcu_numero != "", dcu_numero, "- - -")', 'dcu_rte_numero' => 'IF(dcu_rte_numero != "", dcu_rte_numero, "- - -")', 'dcu_rte_nombre' => 'IF(dcu_rte_nombre != "", dcu_rte_nombre, "- - -")', 'dcu_fecha_emision' => 'IF(dcu_fecha_emision != "", dcu_fecha_emision, "0000-01-01")', 'dcu_importe', 'dcu_estado', 'dcu_contiene' => 'CASE WHEN dcu_contiene = 1 THEN "- - -" WHEN dcu_contiene = 2 THEN "LE" ELSE "FN" END', 'dcu_prs_id_propietario', 'dcu_usu_id_propietario', 'dcu_fecha_registro', 'dcu_hora_registro'))
            ->joinLeft(array('pe' => TBL_PERSONA), 'do.dcu_prs_id_creador = pe.prs_id', array('creador' => 'CONCAT(prs_nombres," ",prs_apellido_paterno," ",prs_apellido_materno)'))
            ->joinLeft(array('td' => TBL_DCN_TIPO_DOCUMENTO), 'do.dcu_tdo_id = td.tdo_id', array('tdo_id', 'tdo_nombre', 'tdo_abreviatura'))
            ->joinLeft(array('pi' => TBL_PERIODO_SEMANA_ISO), 'op.op_pdi_id = pi.pdi_id', array('pdi_numero' => 'IF(pdi_numero != "", pdi_numero, "- - -")'))
            ->joinLeft(array('tm' => TBL_FCT_TIPO_MONEDA), 'do.dcu_tim_id = tm.tim_id', array('tim_id', 'tim_descripcion', 'tim_simbolo', 'tim_terminacion'))
            ->joinLeft(array('em' => TBL_EMPRESA), 'do.dcu_emp_id = em.emp_id', array('emp_id', 'emp_nombre', 'emp_abreviatura'))
            ->joinLeft(array('ea' => TBL_EMPRESA_AREA), 'do.dcu_ema_id = ea.ema_id', array('ema_id', 'ema_area'))
            ->joinLeft(array('lo' => TBL_LOCALIDAD), 'do.dcu_loc_id = lo.loc_id', array('loc_id', 'loc_nombre'))
            ->joinLeft(array('ti' => TBL_DCN_TIPO_PAGO), 'do.dcu_dtp_id = ti.dtp_id', array('dtp_nombre'))
            ->joinLeft(array('fd' => TBL_FONDO_DETALLE), 'do.dcu_fod_id = fd.fod_id', array('fod_id'))
            ->joinLeft(array('fo' => TBL_FONDO), 'fd.fod_fon_id = fo.fon_id', array('fon_id', 'fon_codigo' => 'IF(fon_codigo != "", fon_codigo, "- - -")', 'fon_pfp_id', 'fon_fot_id'))
            ->where('do.dcu_cdo_id = :clasificacion', array('clasificacion' => 2), TRUE) // Documentos internos
            ->where('do.dcu_eliminado = :eliminado', array('eliminado' => 0), TRUE)
            ->where('op.op_eliminado = :eliminadoOr', array('eliminadoOr' => 0), TRUE)
            ->where('op.op_estado != :estadoOr', array('estadoOr' => DCN_ORDEN_ESTADO_ID_ANULADO), TRUE);

        if ($_SESSION['modulo_documentos']['listado_documentos_financieros_nuevo']['fondos'] and $_SESSION['modulo_documentos']['listado_documentos_financieros_nuevo']['documentos']) {
            # code...
        } elseif (!$_SESSION['modulo_documentos']['listado_documentos_financieros_nuevo']['fondos'] and $_SESSION['modulo_documentos']['listado_documentos_financieros_nuevo']['documentos']) {
            $sql->where('do.dcu_fod_id is :nulo', array('nulo' => null), true);
        } elseif ($_SESSION['modulo_documentos']['listado_documentos_financieros_nuevo']['fondos'] and !$_SESSION['modulo_documentos']['listado_documentos_financieros_nuevo']['documentos']) {
            $sql->where('do.dcu_fod_id is not :nulo', array('nulo' => null), true);
        } elseif (!$_SESSION['modulo_documentos']['listado_documentos_financieros_nuevo']['fondos'] and !$_SESSION['modulo_documentos']['listado_documentos_financieros_nuevo']['documentos']) {
            $sql->where('do.dcu_fod_id is :nulo', array('nulo' => null), true);
            $sql->where('do.dcu_fod_id is not :nulo', array('nulo' => null), true);
        }

        $idEmpresa = $_SESSION[FE_USER_SESSION]['__persona_empresa_entorno_trabajo']['emp_id'];
        $idLocalidad = $_SESSION[FE_USER_SESSION]['__persona_empresa_organizacion_entorno_trabajo']['emo_loc_id'];

        $sql->where('do.dcu_emp_id = :empresa', array('empresa' => $idEmpresa), TRUE);
        $sql->where('do.dcu_loc_id = :localidad', array('localidad' => $idLocalidad), TRUE);

        $tblPersonaPersona = new Personas_Ds_PersonaPersona();
        $rsPersonaUsuario = $tblPersonaPersona->getListaPersonaUsuarioDependienteModulo($_SESSION[FE_USER_SESSION]['usu_prs_id'], MOD_DOCUMENTOS);

        if ($rsPersonaUsuario !== FALSE) {
            foreach ($rsPersonaUsuario as $item) {
                $listaItems[] = $item['usu_id'];
            }

            $listaItems[] = $_SESSION[FE_USER_SESSION]['usu_id'];

            if ($whereOrCreator) {
                $sql->whereOr('dcu_usu_id_propietario IN (' . implode(', ', $listaItems) . ')', array(), FALSE);
            } else {
                $sql->where('dcu_usu_id_propietario IN (' . implode(', ', $listaItems) . ')', array(), FALSE);
            }
        } else {
            $sql->where('dcu_usu_id_propietario = :idpropietario', array('idpropietario' => $_SESSION[FE_USER_SESSION]['usu_id']), TRUE);
        }

        $order = 'op.op_id DESC';

        if ($params != '' && is_array($params)) // Para aplicación de filtros y órdenes según envío del kendo
        {
            if (is_object($params[0]->filter)) {
                if (count($params[0]->filter->filters) <= 2) {
                    $where = [];
                    $valWhere = [];

                    foreach ($params[0]->filter->filters as $key => $filter) {
                        if (count($filter->filters) == 2) {
                            $iWhere = [];
                            $iValWhere = [];

                            foreach ($filter->filters as $iKey => $iFilter) {
                                if ($iFilter->field == 'f_registro') // Excepción para campo del tipo fecha
                                {
                                    if ($iFilter->value != '') {
                                        $fechaFiltro = new DateTime($iFilter->value);
                                        $iValFilter = $fechaFiltro->format('Y-m-d');
                                    } else {
                                        $iValFilter = $iFilter->value;
                                    }
                                } else {
                                    $iValFilter = $iFilter->value;
                                }

                                $iWhere[] = sprintf($listaOperadores[$iFilter->operator]['expr'], $listaCampos[$iFilter->field], $iFilter->field . $iKey);
                                $iValWhere[$iFilter->field . $iKey] = sprintf($listaOperadores[$iFilter->operator]['val'], $iValFilter);
                            }

                            $iExpWhere = implode(' ' . $filter->logic . ' ', $iWhere);

                            $sql->where($iExpWhere, $iValWhere, TRUE);
                        } else {
                            if ($filter->field == 'f_registro') // Excepción para campo del tipo fecha
                            {
                                if ($filter->value != '') {
                                    $fechaFiltro = new DateTime($filter->value);
                                    $valFilter = $fechaFiltro->format('Y-m-d');
                                } else {
                                    $valFilter = $filter->value;
                                }
                            } else {
                                $valFilter = $filter->value;
                            }

                            $where[] = sprintf($listaOperadores[$filter->operator]['expr'], $listaCampos[$filter->field], $filter->field . $key);
                            $valWhere[$filter->field . $key] = sprintf($listaOperadores[$filter->operator]['val'], $valFilter);
                        }
                    }

                    $expWhere = implode(' ' . $params[0]->filter->logic . ' ', $where);

                    $sql->where($expWhere, $valWhere, TRUE);
                } else {
                    $where = [];
                    $valWhere = [];

                    foreach ($params[0]->filter->filters as $key => $filter) {
                        if (count($filter->filters) == 2) {
                            $iWhere = [];
                            $iValWhere = [];

                            foreach ($filter->filters as $iKey => $iFilter) {
                                if ($iFilter->field == 'f_registro') // Excepción para campo del tipo fecha
                                {
                                    if ($iFilter->value != '') {
                                        $fechaFiltro = new DateTime($iFilter->value);
                                        $iValFilter = $fechaFiltro->format('Y-m-d');
                                    } else {
                                        $iValFilter = $iFilter->value;
                                    }
                                } else {
                                    $iValFilter = $iFilter->value;
                                }

                                $iWhere[] = sprintf($listaOperadores[$iFilter->operator]['expr'], $listaCampos[$iFilter->field], $iFilter->field . $iKey);
                                $iValWhere[$iFilter->field . $iKey] = sprintf($listaOperadores[$iFilter->operator]['val'], $iValFilter);
                            }
                            $iExpWhere = implode(' ' . $filter->logic . ' ', $iWhere);
                            //var_dump($iValWhere);
                            $sql->where($iExpWhere, $iValWhere, TRUE);
                        } else {
                            if ($filter->field == 'f_registro') // Excepción para campo del tipo fecha
                            {
                                if ($filter->value != '') {
                                    $fechaFiltro = new DateTime($filter->value);
                                    $valFilter = $fechaFiltro->format('Y-m-d');
                                } else {
                                    $valFilter = $filter->value;
                                }
                            } else {
                                $valFilter = $filter->value;
                            }

                            $where[] = sprintf($listaOperadores[$filter->operator]['expr'], $listaCampos[$filter->field], $filter->field . $key);
                            $valWhere[$filter->field . $key] = sprintf($listaOperadores[$filter->operator]['val'], $valFilter);
                        }
                    }

                    $expWhere = implode(' ' . $params[0]->filter->logic . ' ', $where);

                    $sql->where($expWhere, $valWhere, TRUE);
                }
            }

            if (is_array($params[0]->sort)) {
                $orders = [];

                foreach ($params[0]->sort as $sort) {
                    $orders[] = $listaCampos[$sort->field] . ' ' . $sort->dir;
                }

                if (count($orders) > 0) {
                    $sql->order(implode(', ', $orders));
                } else {
                    $sql->order($order);
                }
            } else {
                $sql->order($order);
            }
        } else {
            $sql->order($order);
        }

        $sql->prepare();

        $TotalRegistros = count($sql->fetchAll());

        if (!$esReporte) {
            if ($params != '' && is_array($params)) {
                if (is_object($params[0])) {
                    $sql->limit($params[0]->skip, $params[0]->pageSize);
                }
            }
        }

        $sql->prepare();

        return ['rs' => $sql->fetchAll(), 'total' => $TotalRegistros];
    }

    // ORDENES DE CLASIFICACION **SERVICIOS PÚBLICOS**

    public function getDocumentosServiciosPublicosAdministradorNuevo($params = '', $esReporte = false)
    {
        $listaCampos = [
            'id_orden'          => 'do.dcu_id',
            'tipo_documento'    => 'do.dcu_tdo_id',
            'fondo_codigo'      => 'fo.fon_codigo',
            'estado'            => 'do.dcu_estado',
            'emisor_ruc'        => 'do.dcu_rte_numero',
            'emisor_nombre'     => 'do.dcu_rte_nombre',
            'suministro'        => 'do.dcu_numero_suministro',
            'recibo'            => 'do.dcu_numero_recibo',
            'p_facturacion'     => 'do.dcu_periodo_facturacion',
            'f_emision'         => 'do.dcu_fecha_emision',
            'f_vencimiento'     => 'do.dcu_fecha_vencimiento',
            'importe'           => 'do.dcu_importe',
            'empresa'           => 'do.dcu_emp_id',
            'area'              => 'ea.ema_area',
            'localidad'         => 'lo.loc_nombre',
            'semana'            => 'pi.pdi_numero',
            'codigo_libro'      => 'do.dcu_codigo_libro',
            'correlativo'       => 'do.dcu_correlativo_libro',
            'f_registro'        => 'do.dcu_fecha_registro',
            'h_registro'        => 'do.dcu_hora_registro',
            'tipo_pago'         => 'ti.dtp_nombre'
        ];

        $listaOperadores = [
            'eq'                => ['expr' => '%s = :%s', 'val' => '%s'],
            'neq'               => ['expr' => '%s != :%s', 'val' => '%s'],
            'isnull'            => ['expr' => '%s IS NULL', 'val' => '%s'],
            'isnotnull'         => ['expr' => '%s IS NOT NULL', 'val' => '%s'],
            'lt'                => ['expr' => '%s < :%s', 'val' => '%s'],
            'lte'               => ['expr' => '%s <= :%s', 'val' => '%s'],
            'gt'                => ['expr' => '%s > :%s', 'val' => '%s'],
            'gte'               => ['expr' => '%s >= :%s', 'val' => '%s'],
            'startswith'        => ['expr' => '%s LIKE :%s', 'val' => '%s%%'],
            'endswith'          => ['expr' => '%s LIKE :%s', 'val' => '%%%s'],
            'contains'          => ['expr' => '%s LIKE :%s', 'val' => '%%%s%%'],
            'doesnotcontain'    => ['expr' => '%s NOT LIKE :%s', 'val' => '%%%s%%'],
            'isempty'           => ['expr' => 'TRIM(%s) IS NULL', 'val' => ''],
            'isnotempty'        => ['expr' => 'TRIM(%s) IS NOT NULL', 'val' => '']
        ];

        $sql = new Fw_Ds_Select();

        $sql->select()
            ->from(array('op' => $this->tableName), array('op_importe', 'op_fecha_venc', 'op_id', 'op_dcu_id', 'op_estado', 'op_usu_id_creador', 'op_pdi_id', 'op_tipo_regimen', 'op_importe_retenido'))
            ->joinLeft(array('do' => TBL_DCN_DOCUMENTO), 'do.dcu_id = op.op_dcu_id', array('dcu_id', 'dcu_nota_dcu_id', 'dcu_anexos',  'dcu_correlativo_libro', 'dcu_codigo_libro', 'dcu_rte_numero', 'dcu_numero_suministro', 'dcu_numero_recibo', 'dcu_periodo_facturacion', 'dcu_rte_nombre', 'dcu_fecha_emision', 'dcu_fecha_vencimiento', 'dcu_importe', 'dcu_estado', 'dcu_prs_id_propietario', 'dcu_usu_id_propietario', 'dcu_fecha_registro', 'dcu_hora_registro'))
            ->joinLeft(array('pe' => TBL_PERSONA), 'do.dcu_prs_id_creador = pe.prs_id', array('creador' => 'CONCAT(prs_nombres," ",prs_apellido_paterno," ",prs_apellido_materno)'))
            ->joinLeft(array('td' => TBL_DCN_TIPO_DOCUMENTO), 'do.dcu_tdo_id = td.tdo_id', array('tdo_id', 'tdo_nombre', 'tdo_abreviatura'))
            ->joinLeft(array('pi' => TBL_PERIODO_SEMANA_ISO), 'op.op_pdi_id = pi.pdi_id', array('pdi_numero' => 'IF(pdi_numero != "", pdi_numero, "- - -")'))
            ->joinLeft(array('tm' => TBL_FCT_TIPO_MONEDA), 'do.dcu_tim_id = tm.tim_id', array('tim_id', 'tim_descripcion', 'tim_simbolo', 'tim_terminacion'))
            ->joinLeft(array('dc' => TBL_DCN_DOCUMENTO_DCN_REMITENTE_CUENTA), 'dc.dre_dcu_id = do.dcu_id', array('dre_id'))
            ->joinLeft(array('rc' => TBL_DCN_REMITENTE_CUENTA), 'dc.dre_drc_id = rc.drc_id', array('drc_id'))
            ->joinLeft(array('ef' => TBL_ENTIDAD_FINANCIERA), 'rc.drc_efi_id = ef.efi_id', array('efi_id', 'efi_abreviacion' => 'IF(efi_abreviacion != "", efi_abreviacion, "- - -")'))
            ->joinLeft(array('em' => TBL_EMPRESA), 'do.dcu_emp_id = em.emp_id', array('emp_id', 'emp_nombre', 'emp_abreviatura'))
            ->joinLeft(array('ea' => TBL_EMPRESA_AREA), 'do.dcu_ema_id = ea.ema_id', array('ema_id', 'ema_area'))
            ->joinLeft(array('lo' => TBL_LOCALIDAD), 'do.dcu_loc_id = lo.loc_id', array('loc_id', 'loc_nombre'))
            ->joinLeft(array('ti' => TBL_DCN_TIPO_PAGO), 'do.dcu_dtp_id = ti.dtp_id', array('dtp_nombre'))
            ->joinLeft(array('fd' => TBL_FONDO_DETALLE), 'do.dcu_fod_id = fd.fod_id', array('fod_id'))
            ->joinLeft(array('fo' => TBL_FONDO), 'fd.fod_fon_id = fo.fon_id', array('fon_id', 'fon_codigo' => 'IF(fon_codigo != "", fon_codigo, "- - -")', 'fon_pfp_id', 'fon_fot_id', 'fon_fot_id'))
            ->where('do.dcu_cdo_id = :clasificacion', array('clasificacion' => 3), TRUE) // Documentos internos
            ->where('do.dcu_eliminado = :eliminado', array('eliminado' => 0), TRUE)
            ->where('op.op_eliminado = :eliminadoOr', array('eliminadoOr' => 0), TRUE);
            //->where('op.op_estado != :estadoOr', array('estadoOr' => DCN_ORDEN_ESTADO_ID_ANULADO), TRUE);

        if ($_SESSION['modulo_documentos']['listado_documentos_financieros_nuevo']['fondos'] and $_SESSION['modulo_documentos']['listado_documentos_financieros_nuevo']['documentos']) {
            # code...
        } elseif (!$_SESSION['modulo_documentos']['listado_documentos_financieros_nuevo']['fondos'] and $_SESSION['modulo_documentos']['listado_documentos_financieros_nuevo']['documentos']) {
            $sql->where('do.dcu_fod_id is :nulo', array('nulo' => null), true);
        } elseif ($_SESSION['modulo_documentos']['listado_documentos_financieros_nuevo']['fondos'] and !$_SESSION['modulo_documentos']['listado_documentos_financieros_nuevo']['documentos']) {
            $sql->where('do.dcu_fod_id is not :nulo', array('nulo' => null), true);
        } elseif (!$_SESSION['modulo_documentos']['listado_documentos_financieros_nuevo']['fondos'] and !$_SESSION['modulo_documentos']['listado_documentos_financieros_nuevo']['documentos']) {
            $sql->where('do.dcu_fod_id is :nulo', array('nulo' => null), true);
            $sql->where('do.dcu_fod_id is not :nulo', array('nulo' => null), true);
        }

        $idEmpresa = $_SESSION[FE_USER_SESSION]['__persona_empresa_entorno_trabajo']['emp_id'];
        $idLocalidad = $_SESSION[FE_USER_SESSION]['__persona_empresa_organizacion_entorno_trabajo']['emo_loc_id'];

        $sql->where('do.dcu_emp_id = :empresa', array('empresa' => $idEmpresa), TRUE);
        $sql->where('do.dcu_loc_id = :localidad', array('localidad' => $idLocalidad), TRUE);

        $order = 'op.op_id DESC';

        if ($params != '' && is_array($params)) // Para aplicación de filtros y órdenes según envío del kendo
        {
            if (is_object($params[0]->filter)) {
                if (count($params[0]->filter->filters) <= 2) {
                    $where = [];
                    $valWhere = [];

                    foreach ($params[0]->filter->filters as $key => $filter) {
                        if (count($filter->filters) == 2) {
                            $iWhere = [];
                            $iValWhere = [];

                            foreach ($filter->filters as $iKey => $iFilter) {
                                if ($iFilter->field == 'f_registro') {
                                    if ($iFilter->value != '') {
                                        $fechaFiltro = new DateTime($iFilter->value);
                                        $iValFilter = $fechaFiltro->format('Y-m-d');
                                    } else {
                                        $iValFilter = $iFilter->value;
                                    }
                                } elseif ($iFilter->field == 'f_emision') {
                                    if ($iFilter->value != '') {
                                        $fechaFiltro = new DateTime($iFilter->value);
                                        $iValFilter = $fechaFiltro->format('Y-m-d');
                                    } else {
                                        $iValFilter = $iFilter->value;
                                    }
                                } elseif ($iFilter->field == 'f_vencimiento') {
                                    if ($iFilter->value != '') {
                                        $fechaFiltro = new DateTime($iFilter->value);
                                        $iValFilter = $fechaFiltro->format('Y-m-d');
                                    } else {
                                        $iValFilter = $iFilter->value;
                                    }
                                } else {
                                    $iValFilter = $iFilter->value;
                                }

                                $iWhere[] = sprintf($listaOperadores[$iFilter->operator]['expr'], $listaCampos[$iFilter->field], $iFilter->field . $iKey);
                                $iValWhere[$iFilter->field . $iKey] = sprintf($listaOperadores[$iFilter->operator]['val'], $iValFilter);
                            }

                            $iExpWhere = implode(' ' . $filter->logic . ' ', $iWhere);

                            $sql->where($iExpWhere, $iValWhere, TRUE);
                        } else {
                            if ($filter->field == 'f_registro') // Excepción para campo del tipo fecha
                            {
                                if ($filter->value != '') {
                                    $fechaFiltro = new DateTime($filter->value);
                                    $valFilter = $fechaFiltro->format('Y-m-d');
                                } else {
                                    $valFilter = $filter->value;
                                }
                            } elseif ($iFilter->field == 'f_emision') {
                                if ($iFilter->value != '') {
                                    $fechaFiltro = new DateTime($iFilter->value);
                                    $iValFilter = $fechaFiltro->format('Y-m-d');
                                } else {
                                    $iValFilter = $iFilter->value;
                                }
                            } elseif ($iFilter->field == 'f_vencimiento') {
                                if ($iFilter->value != '') {
                                    $fechaFiltro = new DateTime($iFilter->value);
                                    $iValFilter = $fechaFiltro->format('Y-m-d');
                                } else {
                                    $iValFilter = $iFilter->value;
                                }
                            } else {
                                $valFilter = $filter->value;
                            }

                            $where[] = sprintf($listaOperadores[$filter->operator]['expr'], $listaCampos[$filter->field], $filter->field . $key);
                            $valWhere[$filter->field . $key] = sprintf($listaOperadores[$filter->operator]['val'], $valFilter);
                        }
                    }

                    $expWhere = implode(' ' . $params[0]->filter->logic . ' ', $where);

                    $sql->where($expWhere, $valWhere, TRUE);
                } else {
                    $where = [];
                    $valWhere = [];

                    foreach ($params[0]->filter->filters as $key => $filter) {
                        if (count($filter->filters) == 2) {
                            $iWhere = [];
                            $iValWhere = [];

                            foreach ($filter->filters as $iKey => $iFilter) {
                                if ($iFilter->field == 'f_registro') // Excepción para campo del tipo fecha
                                {
                                    if ($iFilter->value != '') {
                                        $fechaFiltro = new DateTime($iFilter->value);
                                        $iValFilter = $fechaFiltro->format('Y-m-d');
                                    } else {
                                        $iValFilter = $iFilter->value;
                                    }
                                } elseif ($iFilter->field == 'f_emision') {
                                    if ($iFilter->value != '') {
                                        $fechaFiltro = new DateTime($iFilter->value);
                                        $iValFilter = $fechaFiltro->format('Y-m-d');
                                    } else {
                                        $iValFilter = $iFilter->value;
                                    }
                                } elseif ($iFilter->field == 'f_vencimiento') {
                                    if ($iFilter->value != '') {
                                        $fechaFiltro = new DateTime($iFilter->value);
                                        $iValFilter = $fechaFiltro->format('Y-m-d');
                                    } else {
                                        $iValFilter = $iFilter->value;
                                    }
                                } else {
                                    $iValFilter = $iFilter->value;
                                }

                                $iWhere[] = sprintf($listaOperadores[$iFilter->operator]['expr'], $listaCampos[$iFilter->field], $iFilter->field . $iKey);
                                $iValWhere[$iFilter->field . $iKey] = sprintf($listaOperadores[$iFilter->operator]['val'], $iValFilter);
                            }
                            $iExpWhere = implode(' ' . $filter->logic . ' ', $iWhere);
                            //var_dump($iValWhere);
                            $sql->where($iExpWhere, $iValWhere, TRUE);
                        } else {
                            if ($filter->field == 'f_registro') // Excepción para campo del tipo fecha
                            {
                                if ($filter->value != '') {
                                    $fechaFiltro = new DateTime($filter->value);
                                    $valFilter = $fechaFiltro->format('Y-m-d');
                                } else {
                                    $valFilter = $filter->value;
                                }
                            } elseif ($iFilter->field == 'f_emision') {
                                if ($iFilter->value != '') {
                                    $fechaFiltro = new DateTime($iFilter->value);
                                    $iValFilter = $fechaFiltro->format('Y-m-d');
                                } else {
                                    $iValFilter = $iFilter->value;
                                }
                            } elseif ($iFilter->field == 'f_vencimiento') {
                                if ($iFilter->value != '') {
                                    $fechaFiltro = new DateTime($iFilter->value);
                                    $iValFilter = $fechaFiltro->format('Y-m-d');
                                } else {
                                    $iValFilter = $iFilter->value;
                                }
                            } else {
                                $valFilter = $filter->value;
                            }

                            $where[] = sprintf($listaOperadores[$filter->operator]['expr'], $listaCampos[$filter->field], $filter->field . $key);
                            $valWhere[$filter->field . $key] = sprintf($listaOperadores[$filter->operator]['val'], $valFilter);
                        }
                    }

                    $expWhere = implode(' ' . $params[0]->filter->logic . ' ', $where);

                    $sql->where($expWhere, $valWhere, TRUE);
                }
            }

            if (is_array($params[0]->sort)) {
                $orders = [];

                foreach ($params[0]->sort as $sort) {
                    $orders[] = $listaCampos[$sort->field] . ' ' . $sort->dir;
                }

                if (count($orders) > 0) {
                    $sql->order(implode(', ', $orders));
                } else {
                    $sql->order($order);
                }
            } else {
                $sql->order($order);
            }
        } else {
            $sql->order($order);
        }

        $sql->prepare();

        $TotalRegistros = count($sql->fetchAll());

        if (!$esReporte) {
            if ($params != '' && is_array($params)) {
                if (is_object($params[0])) {
                    $sql->limit($params[0]->skip, $params[0]->pageSize);
                }
            }
        }

        $sql->prepare();

        return ['rs' => $sql->fetchAll(), 'total' => $TotalRegistros];
    }

    public function getDocumentosServiciosPublicosPropietarioNuevo($params = '', $esReporte = false)
    {
        $listaCampos = [
            'id_orden'          => 'do.dcu_id',
            'tipo_documento'    => 'do.dcu_tdo_id',
            'fondo_codigo'      => 'fo.fon_codigo',
            'estado'            => 'do.dcu_estado',
            'emisor_ruc'        => 'do.dcu_rte_numero',
            'emisor_nombre'     => 'do.dcu_rte_nombre',
            'suministro'        => 'do.dcu_numero_suministro',
            'recibo'            => 'do.dcu_numero_recibo',
            'p_facturacion'     => 'do.dcu_periodo_facturacion',
            'f_emision'         => 'do.dcu_fecha_emision',
            'f_vencimiento'     => 'do.dcu_fecha_vencimiento',
            'importe'           => 'do.dcu_importe',
            'empresa'           => 'do.dcu_emp_id',
            'area'              => 'ea.ema_area',
            'localidad'         => 'lo.loc_nombre',
            'semana'            => 'pi.pdi_numero',
            'codigo_libro'      => 'do.dcu_codigo_libro',
            'correlativo'       => 'do.dcu_correlativo_libro',
            'f_registro'        => 'do.dcu_fecha_registro',
            'h_registro'        => 'do.dcu_hora_registro',
            'tipo_pago'         => 'ti.dtp_nombre'
        ];

        $listaOperadores = [
            'eq'                => ['expr' => '%s = :%s', 'val' => '%s'],
            'neq'               => ['expr' => '%s != :%s', 'val' => '%s'],
            'isnull'            => ['expr' => '%s IS NULL', 'val' => '%s'],
            'isnotnull'         => ['expr' => '%s IS NOT NULL', 'val' => '%s'],
            'lt'                => ['expr' => '%s < :%s', 'val' => '%s'],
            'lte'               => ['expr' => '%s <= :%s', 'val' => '%s'],
            'gt'                => ['expr' => '%s > :%s', 'val' => '%s'],
            'gte'               => ['expr' => '%s >= :%s', 'val' => '%s'],
            'startswith'        => ['expr' => '%s LIKE :%s', 'val' => '%s%%'],
            'endswith'          => ['expr' => '%s LIKE :%s', 'val' => '%%%s'],
            'contains'          => ['expr' => '%s LIKE :%s', 'val' => '%%%s%%'],
            'doesnotcontain'    => ['expr' => '%s NOT LIKE :%s', 'val' => '%%%s%%'],
            'isempty'           => ['expr' => 'TRIM(%s) IS NULL', 'val' => ''],
            'isnotempty'        => ['expr' => 'TRIM(%s) IS NOT NULL', 'val' => '']
        ];

        $sql = new Fw_Ds_Select();

        $sql->select()
            ->from(array('op' => $this->tableName), array('op_importe', 'op_fecha_venc', 'op_id', 'op_dcu_id', 'op_estado', 'op_usu_id_creador', 'op_pdi_id', 'op_tipo_regimen', 'op_importe_retenido'))
            ->joinLeft(array('do' => TBL_DCN_DOCUMENTO), 'do.dcu_id = op.op_dcu_id', array('dcu_id', 'dcu_nota_dcu_id', 'dcu_anexos', 'dcu_correlativo_libro', 'dcu_codigo_libro', 'dcu_rte_numero', 'dcu_numero_suministro', 'dcu_numero_recibo', 'dcu_periodo_facturacion', 'dcu_rte_nombre', 'dcu_fecha_emision', 'dcu_fecha_vencimiento', 'dcu_importe', 'dcu_estado', 'dcu_prs_id_propietario', 'dcu_usu_id_propietario', 'dcu_fecha_registro', 'dcu_hora_registro'))
            ->joinLeft(array('pe' => TBL_PERSONA), 'do.dcu_prs_id_creador = pe.prs_id', array('creador' => 'CONCAT(prs_nombres," ",prs_apellido_paterno," ",prs_apellido_materno)'))
            ->joinLeft(array('td' => TBL_DCN_TIPO_DOCUMENTO), 'do.dcu_tdo_id = td.tdo_id', array('tdo_id', 'tdo_nombre', 'tdo_abreviatura'))
            ->joinLeft(array('pi' => TBL_PERIODO_SEMANA_ISO), 'do.dcu_pdi_id = pi.pdi_id', array('pdi_numero' => 'IF(pdi_numero != "", pdi_numero, "- - -")'))
            ->joinLeft(array('tm' => TBL_FCT_TIPO_MONEDA), 'do.dcu_tim_id = tm.tim_id', array('tim_id', 'tim_descripcion', 'tim_simbolo', 'tim_terminacion'))
            ->joinLeft(array('dc' => TBL_DCN_DOCUMENTO_DCN_REMITENTE_CUENTA), 'dc.dre_dcu_id = do.dcu_id', array('dre_id'))
            ->joinLeft(array('rc' => TBL_DCN_REMITENTE_CUENTA), 'dc.dre_drc_id = rc.drc_id', array('drc_id'))
            ->joinLeft(array('ef' => TBL_ENTIDAD_FINANCIERA), 'rc.drc_efi_id = ef.efi_id', array('efi_id', 'efi_abreviacion' => 'IF(efi_abreviacion != "", efi_abreviacion, "- - -")'))
            ->joinLeft(array('em' => TBL_EMPRESA), 'do.dcu_emp_id = em.emp_id', array('emp_id', 'emp_nombre', 'emp_abreviatura'))
            ->joinLeft(array('ea' => TBL_EMPRESA_AREA), 'do.dcu_ema_id = ea.ema_id', array('ema_id', 'ema_area'))
            ->joinLeft(array('lo' => TBL_LOCALIDAD), 'do.dcu_loc_id = lo.loc_id', array('loc_id', 'loc_nombre'))
            ->joinLeft(array('ti' => TBL_DCN_TIPO_PAGO), 'do.dcu_dtp_id = ti.dtp_id', array('dtp_nombre'))
            ->joinLeft(array('fd' => TBL_FONDO_DETALLE), 'do.dcu_fod_id = fd.fod_id', array('fod_id'))
            ->joinLeft(array('fo' => TBL_FONDO), 'fd.fod_fon_id = fo.fon_id', array('fon_id', 'fon_codigo' => 'IF(fon_codigo != "", fon_codigo, "- - -")', 'fon_pfp_id', 'fon_fot_id'))
            ->where('do.dcu_cdo_id = :clasificacion', array('clasificacion' => 3), TRUE) // Documentos internos
            ->where('do.dcu_eliminado = :eliminado', array('eliminado' => 0), TRUE)
            ->where('op.op_eliminado = :eliminadoOr', array('eliminadoOr' => 0), TRUE);
            //->where('op.op_estado != :estadoOr', array('estadoOr' => DCN_ORDEN_ESTADO_ID_ANULADO), TRUE);

        if ($_SESSION['modulo_documentos']['listado_documentos_financieros_nuevo']['fondos'] and $_SESSION['modulo_documentos']['listado_documentos_financieros_nuevo']['documentos']) {
            # code...
        } elseif (!$_SESSION['modulo_documentos']['listado_documentos_financieros_nuevo']['fondos'] and $_SESSION['modulo_documentos']['listado_documentos_financieros_nuevo']['documentos']) {
            $sql->where('do.dcu_fod_id is :nulo', array('nulo' => null), true);
        } elseif ($_SESSION['modulo_documentos']['listado_documentos_financieros_nuevo']['fondos'] and !$_SESSION['modulo_documentos']['listado_documentos_financieros_nuevo']['documentos']) {
            $sql->where('do.dcu_fod_id is not :nulo', array('nulo' => null), true);
        } elseif (!$_SESSION['modulo_documentos']['listado_documentos_financieros_nuevo']['fondos'] and !$_SESSION['modulo_documentos']['listado_documentos_financieros_nuevo']['documentos']) {
            $sql->where('do.dcu_fod_id is :nulo', array('nulo' => null), true);
            $sql->where('do.dcu_fod_id is not :nulo', array('nulo' => null), true);
        }

        $idEmpresa = $_SESSION[FE_USER_SESSION]['__persona_empresa_entorno_trabajo']['emp_id'];
        $idLocalidad = $_SESSION[FE_USER_SESSION]['__persona_empresa_organizacion_entorno_trabajo']['emo_loc_id'];
        
        $sql->where('do.dcu_emp_id = :empresa', array('empresa' => $idEmpresa), TRUE);
        $sql->where('do.dcu_loc_id = :localidad', array('localidad' => $idLocalidad), TRUE);

        $tblPersonaPersona = new Personas_Ds_PersonaPersona();
        $rsPersonaUsuario = $tblPersonaPersona->getListaPersonaUsuarioDependienteModulo($_SESSION[FE_USER_SESSION]['usu_prs_id'], MOD_DOCUMENTOS);

        if ($rsPersonaUsuario !== FALSE) {
            foreach ($rsPersonaUsuario as $item) {
                $listaItems[] = $item['usu_id'];
            }

            $listaItems[] = $_SESSION[FE_USER_SESSION]['usu_id'];

            if ($whereOrCreator) {
                $sql->whereOr('dcu_usu_id_propietario IN (' . implode(', ', $listaItems) . ')', array(), FALSE);
            } else {
                $sql->where('dcu_usu_id_propietario IN (' . implode(', ', $listaItems) . ')', array(), FALSE);
            }
        } else {
            $sql->where('dcu_usu_id_propietario = :idpropietario', array('idpropietario' => $_SESSION[FE_USER_SESSION]['usu_id']), TRUE);
        }

        $order = 'op.op_id DESC';

        if ($params != '' && is_array($params)) // Para aplicación de filtros y órdenes según envío del kendo
        {
            if (is_object($params[0]->filter)) {
                if (count($params[0]->filter->filters) <= 2) {
                    $where = [];
                    $valWhere = [];

                    foreach ($params[0]->filter->filters as $key => $filter) {
                        if (count($filter->filters) == 2) {
                            $iWhere = [];
                            $iValWhere = [];

                            foreach ($filter->filters as $iKey => $iFilter) {
                                if ($iFilter->field == 'f_registro') {
                                    if ($iFilter->value != '') {
                                        $fechaFiltro = new DateTime($iFilter->value);
                                        $iValFilter = $fechaFiltro->format('Y-m-d');
                                    } else {
                                        $iValFilter = $iFilter->value;
                                    }
                                } elseif ($iFilter->field == 'f_emision') {
                                    if ($iFilter->value != '') {
                                        $fechaFiltro = new DateTime($iFilter->value);
                                        $iValFilter = $fechaFiltro->format('Y-m-d');
                                    } else {
                                        $iValFilter = $iFilter->value;
                                    }
                                } elseif ($iFilter->field == 'f_vencimiento') {
                                    if ($iFilter->value != '') {
                                        $fechaFiltro = new DateTime($iFilter->value);
                                        $iValFilter = $fechaFiltro->format('Y-m-d');
                                    } else {
                                        $iValFilter = $iFilter->value;
                                    }
                                } else {
                                    $iValFilter = $iFilter->value;
                                }

                                $iWhere[] = sprintf($listaOperadores[$iFilter->operator]['expr'], $listaCampos[$iFilter->field], $iFilter->field . $iKey);
                                $iValWhere[$iFilter->field . $iKey] = sprintf($listaOperadores[$iFilter->operator]['val'], $iValFilter);
                            }

                            $iExpWhere = implode(' ' . $filter->logic . ' ', $iWhere);

                            $sql->where($iExpWhere, $iValWhere, TRUE);
                        } else {
                            if ($filter->field == 'f_registro') // Excepción para campo del tipo fecha
                            {
                                if ($filter->value != '') {
                                    $fechaFiltro = new DateTime($filter->value);
                                    $valFilter = $fechaFiltro->format('Y-m-d');
                                } else {
                                    $valFilter = $filter->value;
                                }
                            } elseif ($iFilter->field == 'f_emision') {
                                if ($iFilter->value != '') {
                                    $fechaFiltro = new DateTime($iFilter->value);
                                    $iValFilter = $fechaFiltro->format('Y-m-d');
                                } else {
                                    $iValFilter = $iFilter->value;
                                }
                            } elseif ($iFilter->field == 'f_vencimiento') {
                                if ($iFilter->value != '') {
                                    $fechaFiltro = new DateTime($iFilter->value);
                                    $iValFilter = $fechaFiltro->format('Y-m-d');
                                } else {
                                    $iValFilter = $iFilter->value;
                                }
                            } else {
                                $valFilter = $filter->value;
                            }

                            $where[] = sprintf($listaOperadores[$filter->operator]['expr'], $listaCampos[$filter->field], $filter->field . $key);
                            $valWhere[$filter->field . $key] = sprintf($listaOperadores[$filter->operator]['val'], $valFilter);
                        }
                    }

                    $expWhere = implode(' ' . $params[0]->filter->logic . ' ', $where);

                    $sql->where($expWhere, $valWhere, TRUE);
                } else {
                    $where = [];
                    $valWhere = [];

                    foreach ($params[0]->filter->filters as $key => $filter) {
                        if (count($filter->filters) == 2) {
                            $iWhere = [];
                            $iValWhere = [];

                            foreach ($filter->filters as $iKey => $iFilter) {
                                if ($iFilter->field == 'f_registro') // Excepción para campo del tipo fecha
                                {
                                    if ($iFilter->value != '') {
                                        $fechaFiltro = new DateTime($iFilter->value);
                                        $iValFilter = $fechaFiltro->format('Y-m-d');
                                    } else {
                                        $iValFilter = $iFilter->value;
                                    }
                                } elseif ($iFilter->field == 'f_emision') {
                                    if ($iFilter->value != '') {
                                        $fechaFiltro = new DateTime($iFilter->value);
                                        $iValFilter = $fechaFiltro->format('Y-m-d');
                                    } else {
                                        $iValFilter = $iFilter->value;
                                    }
                                } elseif ($iFilter->field == 'f_vencimiento') {
                                    if ($iFilter->value != '') {
                                        $fechaFiltro = new DateTime($iFilter->value);
                                        $iValFilter = $fechaFiltro->format('Y-m-d');
                                    } else {
                                        $iValFilter = $iFilter->value;
                                    }
                                } else {
                                    $iValFilter = $iFilter->value;
                                }

                                $iWhere[] = sprintf($listaOperadores[$iFilter->operator]['expr'], $listaCampos[$iFilter->field], $iFilter->field . $iKey);
                                $iValWhere[$iFilter->field . $iKey] = sprintf($listaOperadores[$iFilter->operator]['val'], $iValFilter);
                            }
                            $iExpWhere = implode(' ' . $filter->logic . ' ', $iWhere);
                            //var_dump($iValWhere);
                            $sql->where($iExpWhere, $iValWhere, TRUE);
                        } else {
                            if ($filter->field == 'f_registro') // Excepción para campo del tipo fecha
                            {
                                if ($filter->value != '') {
                                    $fechaFiltro = new DateTime($filter->value);
                                    $valFilter = $fechaFiltro->format('Y-m-d');
                                } else {
                                    $valFilter = $filter->value;
                                }
                            } elseif ($iFilter->field == 'f_emision') {
                                if ($iFilter->value != '') {
                                    $fechaFiltro = new DateTime($iFilter->value);
                                    $iValFilter = $fechaFiltro->format('Y-m-d');
                                } else {
                                    $iValFilter = $iFilter->value;
                                }
                            } elseif ($iFilter->field == 'f_vencimiento') {
                                if ($iFilter->value != '') {
                                    $fechaFiltro = new DateTime($iFilter->value);
                                    $iValFilter = $fechaFiltro->format('Y-m-d');
                                } else {
                                    $iValFilter = $iFilter->value;
                                }
                            } else {
                                $valFilter = $filter->value;
                            }

                            $where[] = sprintf($listaOperadores[$filter->operator]['expr'], $listaCampos[$filter->field], $filter->field . $key);
                            $valWhere[$filter->field . $key] = sprintf($listaOperadores[$filter->operator]['val'], $valFilter);
                        }
                    }

                    $expWhere = implode(' ' . $params[0]->filter->logic . ' ', $where);

                    $sql->where($expWhere, $valWhere, TRUE);
                }
            }

            if (is_array($params[0]->sort)) {
                $orders = [];

                foreach ($params[0]->sort as $sort) {
                    $orders[] = $listaCampos[$sort->field] . ' ' . $sort->dir;
                }

                if (count($orders) > 0) {
                    $sql->order(implode(', ', $orders));
                } else {
                    $sql->order($order);
                }
            } else {
                $sql->order($order);
            }
        } else {
            $sql->order($order);
        }

        $sql->prepare();

        $TotalRegistros = count($sql->fetchAll());

        if (!$esReporte) {
            if ($params != '' && is_array($params)) {
                if (is_object($params[0])) {
                    $sql->limit($params[0]->skip, $params[0]->pageSize);
                }
            }
        }

        $sql->prepare();

        return ['rs' => $sql->fetchAll(), 'total' => $TotalRegistros];
    }

    // ORDENES DE CLASIFICACION **OTROS**

    public function getDocumentosOtrosAdministradorNuevo($params = '', $esReporte = false)
    {
        $listaCampos = [
            'id_orden'          => 'do.dcu_id',
            'tipo_documento'    => 'do.dcu_tdo_id',
            'fondo_codigo'      => 'fo.fon_codigo',
            'estado'            => 'op.op_estado',
            'emisor_nombre'     => 'do.dcu_rte_nombre',
            'numero'            => 'do.dcu_numero',
            'f_emision'         => 'do.dcu_fecha_emision',
            'f_vencimiento'     => 'do.dcu_fecha_vencimiento',
            'importe'           => 'do.dcu_importe',
            'area'              => 'ea.ema_area',
            'localidad'         => 'lo.loc_nombre',
            'semana'            => 'pi.pdi_numero',
            'banco'             => 'IF(ef.efi_id != "", efi_id, "0")',
            'f_registro'        => 'do.dcu_fecha_registro',
            'h_registro'        => 'do.dcu_hora_registro',
            'codigo_libro'      => 'do.dcu_codigo_libro',
            'correlativo'       => 'do.dcu_correlativo_libro',
            'tipo_pago'         => 'ti.dtp_nombre'
        ];

        $listaOperadores = [
            'eq'                => ['expr' => '%s = :%s', 'val' => '%s'],
            'neq'               => ['expr' => '%s != :%s', 'val' => '%s'],
            'isnull'            => ['expr' => '%s IS NULL', 'val' => '%s'],
            'isnotnull'         => ['expr' => '%s IS NOT NULL', 'val' => '%s'],
            'lt'                => ['expr' => '%s < :%s', 'val' => '%s'],
            'lte'               => ['expr' => '%s <= :%s', 'val' => '%s'],
            'gt'                => ['expr' => '%s > :%s', 'val' => '%s'],
            'gte'               => ['expr' => '%s >= :%s', 'val' => '%s'],
            'startswith'        => ['expr' => '%s LIKE :%s', 'val' => '%s%%'],
            'endswith'          => ['expr' => '%s LIKE :%s', 'val' => '%%%s'],
            'contains'          => ['expr' => '%s LIKE :%s', 'val' => '%%%s%%'],
            'doesnotcontain'    => ['expr' => '%s NOT LIKE :%s', 'val' => '%%%s%%'],
            'isempty'           => ['expr' => 'TRIM(%s) IS NULL', 'val' => ''],
            'isnotempty'        => ['expr' => 'TRIM(%s) IS NOT NULL', 'val' => '']
        ];

        $sql = new Fw_Ds_Select();

        $sql->select()
            ->from(array('op' => $this->tableName), array('op_importe', 'op_fecha_venc', 'op_id', 'op_dcu_id', 'op_estado', 'op_usu_id_creador', 'op_pdi_id', 'op_tipo_regimen', 'op_importe_retenido'))
            ->joinLeft(array('do' => TBL_DCN_DOCUMENTO), 'do.dcu_id = op.op_dcu_id', array('dcu_id', 'dcu_anexos', 'dcu_correlativo_libro', 'dcu_codigo_libro', 'dcu_numero' => 'IF(dcu_numero != "", dcu_numero, "- - -")', 'dcu_rte_nombre' => 'IF(dcu_rte_nombre != "", dcu_rte_nombre, "- - -")', 'dcu_fecha_emision', 'dcu_fecha_vencimiento', 'dcu_codigo_cda' => 'IF(dcu_codigo_cda != "", dcu_codigo_cda, "- - -")', 'dcu_importe', 'dcu_estado', 'dcu_prs_id_propietario', 'dcu_usu_id_propietario', 'dcu_fecha_registro', 'dcu_hora_registro'))
            ->joinLeft(array('td' => TBL_DCN_TIPO_DOCUMENTO), 'do.dcu_tdo_id = td.tdo_id', array('tdo_id', 'tdo_nombre', 'tdo_abreviatura'))
            ->joinLeft(array('pi' => TBL_PERIODO_SEMANA_ISO), 'op.op_pdi_id = pi.pdi_id', array('pdi_numero' => 'IF(pdi_numero != "", pdi_numero, "- - -")'))
            ->joinLeft(array('tm' => TBL_FCT_TIPO_MONEDA), 'do.dcu_tim_id = tm.tim_id', array('tim_id', 'tim_descripcion', 'tim_simbolo', 'tim_terminacion'))
            ->joinLeft(array('dc' => TBL_DCN_DOCUMENTO_DCN_REMITENTE_CUENTA), 'dc.dre_dcu_id = do.dcu_id', array('dre_id'))
            ->joinLeft(array('rc' => TBL_DCN_REMITENTE_CUENTA), 'dc.dre_drc_id = rc.drc_id', array('drc_id'))
            ->joinLeft(array('ef' => TBL_ENTIDAD_FINANCIERA), 'rc.drc_efi_id = ef.efi_id', array('efi_id', 'efi_abreviacion' => 'IF(efi_abreviacion != "", efi_abreviacion, "- - -")'))
            ->joinLeft(array('em' => TBL_EMPRESA), 'do.dcu_emp_id = em.emp_id', array('emp_id', 'emp_nombre', 'emp_abreviatura'))
            ->joinLeft(array('ea' => TBL_EMPRESA_AREA), 'do.dcu_ema_id = ea.ema_id', array('ema_id', 'ema_area'))
            ->joinLeft(array('lo' => TBL_LOCALIDAD), 'do.dcu_loc_id = lo.loc_id', array('loc_id', 'loc_nombre'))
            ->joinLeft(array('ti' => TBL_DCN_TIPO_PAGO), 'do.dcu_dtp_id = ti.dtp_id', array('dtp_nombre'))
            ->joinLeft(array('fd' => TBL_FONDO_DETALLE), 'do.dcu_fod_id = fd.fod_id', array('fod_id'))
            ->joinLeft(array('fo' => TBL_FONDO), 'fd.fod_fon_id = fo.fon_id', array('fon_id', 'fon_codigo' => 'IF(fon_codigo != "", fon_codigo, "- - -")', 'fon_pfp_id', 'fon_fot_id'))
            ->where('do.dcu_cdo_id = :clasificacion', array('clasificacion' => 4), TRUE) // Documentos otros
            ->where('do.dcu_eliminado = :eliminado', array('eliminado' => 0), TRUE)
            ->where('op.op_eliminado = :eliminadoOr', array('eliminadoOr' => 0), TRUE)
            ->where('op.op_estado != :estadoOr', array('estadoOr' => DCN_ORDEN_ESTADO_ID_ANULADO), TRUE);

        if ($_SESSION['modulo_documentos']['listado_documentos_financieros_nuevo']['fondos'] and $_SESSION['modulo_documentos']['listado_documentos_financieros_nuevo']['documentos']) {
            # code...
        } elseif (!$_SESSION['modulo_documentos']['listado_documentos_financieros_nuevo']['fondos'] and $_SESSION['modulo_documentos']['listado_documentos_financieros_nuevo']['documentos']) {
            $sql->where('do.dcu_fod_id is :nulo', array('nulo' => null), true);
        } elseif ($_SESSION['modulo_documentos']['listado_documentos_financieros_nuevo']['fondos'] and !$_SESSION['modulo_documentos']['listado_documentos_financieros_nuevo']['documentos']) {
            $sql->where('do.dcu_fod_id is not :nulo', array('nulo' => null), true);
        } elseif (!$_SESSION['modulo_documentos']['listado_documentos_financieros_nuevo']['fondos'] and !$_SESSION['modulo_documentos']['listado_documentos_financieros_nuevo']['documentos']) {
            $sql->where('do.dcu_fod_id is :nulo', array('nulo' => null), true);
            $sql->where('do.dcu_fod_id is not :nulo', array('nulo' => null), true);
        }

        $idEmpresa = $_SESSION[FE_USER_SESSION]['__persona_empresa_entorno_trabajo']['emp_id'];
        $idLocalidad = $_SESSION[FE_USER_SESSION]['__persona_empresa_organizacion_entorno_trabajo']['emo_loc_id'];

        $sql->where('do.dcu_emp_id = :empresa', array('empresa' => $idEmpresa), TRUE);
        $sql->where('do.dcu_loc_id = :localidad', array('localidad' => $idLocalidad), TRUE);

        $order = 'op.op_id DESC';

        if ($params != '' && is_array($params)) // Para aplicación de filtros y órdenes según envío del kendo
        {
            if (is_object($params[0]->filter)) {
                if (count($params[0]->filter->filters) <= 2) {
                    $where = [];
                    $valWhere = [];

                    foreach ($params[0]->filter->filters as $key => $filter) {
                        if (count($filter->filters) == 2) {
                            $iWhere = [];
                            $iValWhere = [];

                            foreach ($filter->filters as $iKey => $iFilter) {
                                if ($iFilter->field == 'f_registro') // Excepción para campo del tipo fecha
                                {
                                    if ($iFilter->value != '') {
                                        $fechaFiltro = new DateTime($iFilter->value);
                                        $iValFilter = $fechaFiltro->format('Y-m-d');
                                    } else {
                                        $iValFilter = $iFilter->value;
                                    }
                                } elseif ($iFilter->field == 'f_emision') {
                                    if ($iFilter->value != '') {
                                        $fechaFiltro = new DateTime($iFilter->value);
                                        $iValFilter = $fechaFiltro->format('Y-m-d');
                                    } else {
                                        $iValFilter = $iFilter->value;
                                    }
                                } elseif ($iFilter->field == 'f_vencimiento') {
                                    if ($iFilter->value != '') {
                                        $fechaFiltro = new DateTime($iFilter->value);
                                        $iValFilter = $fechaFiltro->format('Y-m-d');
                                    } else {
                                        $iValFilter = $iFilter->value;
                                    }
                                } else {
                                    $iValFilter = $iFilter->value;
                                }

                                $iWhere[] = sprintf($listaOperadores[$iFilter->operator]['expr'], $listaCampos[$iFilter->field], $iFilter->field . $iKey);
                                $iValWhere[$iFilter->field . $iKey] = sprintf($listaOperadores[$iFilter->operator]['val'], $iValFilter);
                            }

                            $iExpWhere = implode(' ' . $filter->logic . ' ', $iWhere);

                            $sql->where($iExpWhere, $iValWhere, TRUE);
                        } else {
                            if ($filter->field == 'f_registro') // Excepción para campo del tipo fecha
                            {
                                if ($filter->value != '') {
                                    $fechaFiltro = new DateTime($filter->value);
                                    $valFilter = $fechaFiltro->format('Y-m-d');
                                } else {
                                    $valFilter = $filter->value;
                                }
                            } elseif ($filter->field == 'f_emision') // Excepción para campo del tipo fecha
                            {
                                if ($filter->value != '') {
                                    $fechaFiltro = new DateTime($filter->value);
                                    $valFilter = $fechaFiltro->format('Y-m-d');
                                } else {
                                    $valFilter = $filter->value;
                                }
                            } elseif ($iFilter->field == 'f_vencimiento') {
                                if ($iFilter->value != '') {
                                    $fechaFiltro = new DateTime($iFilter->value);
                                    $iValFilter = $fechaFiltro->format('Y-m-d');
                                } else {
                                    $iValFilter = $iFilter->value;
                                }
                            } else {
                                $valFilter = $filter->value;
                            }

                            $where[] = sprintf($listaOperadores[$filter->operator]['expr'], $listaCampos[$filter->field], $filter->field . $key);
                            $valWhere[$filter->field . $key] = sprintf($listaOperadores[$filter->operator]['val'], $valFilter);
                        }
                    }

                    $expWhere = implode(' ' . $params[0]->filter->logic . ' ', $where);
                    $sql->where($expWhere, $valWhere, TRUE);
                } else {
                    $where = [];
                    $valWhere = [];

                    foreach ($params[0]->filter->filters as $key => $filter) {
                        if (count($filter->filters) == 2) {
                            $iWhere = [];
                            $iValWhere = [];

                            foreach ($filter->filters as $iKey => $iFilter) {
                                if ($iFilter->field == 'f_registro') // Excepción para campo del tipo fecha
                                {
                                    if ($iFilter->value != '') {
                                        $fechaFiltro = new DateTime($iFilter->value);
                                        $iValFilter = $fechaFiltro->format('Y-m-d');
                                    } else {
                                        $iValFilter = $iFilter->value;
                                    }
                                } elseif ($iFilter->field == 'f_emision') {
                                    if ($iFilter->value != '') {
                                        $fechaFiltro = new DateTime($iFilter->value);
                                        $iValFilter = $fechaFiltro->format('Y-m-d');
                                    } else {
                                        $iValFilter = $iFilter->value;
                                    }
                                } elseif ($iFilter->field == 'f_vencimiento') {
                                    if ($iFilter->value != '') {
                                        $fechaFiltro = new DateTime($iFilter->value);
                                        $iValFilter = $fechaFiltro->format('Y-m-d');
                                    } else {
                                        $iValFilter = $iFilter->value;
                                    }
                                } else {
                                    $iValFilter = $iFilter->value;
                                }

                                $iWhere[] = sprintf($listaOperadores[$iFilter->operator]['expr'], $listaCampos[$iFilter->field], $iFilter->field . $iKey);
                                $iValWhere[$iFilter->field . $iKey] = sprintf($listaOperadores[$iFilter->operator]['val'], $iValFilter);
                            }
                            $iExpWhere = implode(' ' . $filter->logic . ' ', $iWhere);
                            $sql->where($iExpWhere, $iValWhere, TRUE);
                        } else {
                            if ($filter->field == 'f_registro') // Excepción para campo del tipo fecha
                            {
                                if ($filter->value != '') {
                                    $fechaFiltro = new DateTime($filter->value);
                                    $valFilter = $fechaFiltro->format('Y-m-d');
                                } else {
                                    $valFilter = $filter->value;
                                }
                            } elseif ($iFilter->field == 'f_emision') {
                                if ($iFilter->value != '') {
                                    $fechaFiltro = new DateTime($iFilter->value);
                                    $iValFilter = $fechaFiltro->format('Y-m-d');
                                } else {
                                    $iValFilter = $iFilter->value;
                                }
                            } elseif ($iFilter->field == 'f_vencimiento') {
                                if ($iFilter->value != '') {
                                    $fechaFiltro = new DateTime($iFilter->value);
                                    $iValFilter = $fechaFiltro->format('Y-m-d');
                                } else {
                                    $iValFilter = $iFilter->value;
                                }
                            } else {
                                $valFilter = $filter->value;
                            }

                            $where[] = sprintf($listaOperadores[$filter->operator]['expr'], $listaCampos[$filter->field], $filter->field . $key);
                            $valWhere[$filter->field . $key] = sprintf($listaOperadores[$filter->operator]['val'], $valFilter);
                        }
                    }

                    $expWhere = implode(' ' . $params[0]->filter->logic . ' ', $where);

                    $sql->where($expWhere, $valWhere, TRUE);
                }
            }

            if (is_array($params[0]->sort)) {
                $orders = [];

                foreach ($params[0]->sort as $sort) {
                    $orders[] = $listaCampos[$sort->field] . ' ' . $sort->dir;
                }

                if (count($orders) > 0) {
                    $sql->order(implode(', ', $orders));
                } else {
                    $sql->order($order);
                }
            } else {
                $sql->order($order);
            }
        } else {
            $sql->order($order);
        }

        $sql->prepare();

        $TotalRegistros = count($sql->fetchAll());

        if (!$esReporte) {
            if ($params != '' && is_array($params)) {
                if (is_object($params[0])) {
                    $sql->limit($params[0]->skip, $params[0]->pageSize);
                }
            }
        }

        $sql->prepare();

        return ['rs' => $sql->fetchAll(), 'total' => $TotalRegistros];
    }

    public function getDocumentosOtrosPropietarioNuevo($params = '', $esReporte = false)
    {
        $listaCampos = [
            'id_orden'          => 'do.dcu_id',
            'tipo_documento'    => 'do.dcu_tdo_id',
            'fondo_codigo'      => 'fo.fon_codigo',
            'estado'            => 'op.op_estado',
            'emisor_nombre'     => 'do.dcu_rte_nombre',
            'numero'            => 'do.dcu_numero',
            'f_emision'         => 'do.dcu_fecha_emision',
            'f_vencimiento'     => 'do.dcu_fecha_vencimiento',
            'importe'           => 'do.dcu_importe',
            'area'              => 'ea.ema_area',
            'localidad'         => 'lo.loc_nombre',
            'semana'            => 'pi.pdi_numero',
            'codigo_libro'      => 'do.dcu_codigo_libro',
            'correlativo'       => 'do.dcu_correlativo_libro',
            'banco'             => 'IF(ef.efi_id != "", efi_id, "0")',
            'f_registro'        => 'do.dcu_fecha_registro',
            'h_registro'        => 'do.dcu_hora_registro',
            'tipo_pago'         => 'ti.dtp_nombre'
        ];

        $listaOperadores = [
            'eq'                => ['expr' => '%s = :%s', 'val' => '%s'],
            'neq'               => ['expr' => '%s != :%s', 'val' => '%s'],
            'isnull'            => ['expr' => '%s IS NULL', 'val' => '%s'],
            'isnotnull'         => ['expr' => '%s IS NOT NULL', 'val' => '%s'],
            'lt'                => ['expr' => '%s < :%s', 'val' => '%s'],
            'lte'               => ['expr' => '%s <= :%s', 'val' => '%s'],
            'gt'                => ['expr' => '%s > :%s', 'val' => '%s'],
            'gte'               => ['expr' => '%s >= :%s', 'val' => '%s'],
            'startswith'        => ['expr' => '%s LIKE :%s', 'val' => '%s%%'],
            'endswith'          => ['expr' => '%s LIKE :%s', 'val' => '%%%s'],
            'contains'          => ['expr' => '%s LIKE :%s', 'val' => '%%%s%%'],
            'doesnotcontain'    => ['expr' => '%s NOT LIKE :%s', 'val' => '%%%s%%'],
            'isempty'           => ['expr' => 'TRIM(%s) IS NULL', 'val' => ''],
            'isnotempty'        => ['expr' => 'TRIM(%s) IS NOT NULL', 'val' => '']
        ];

        $sql = new Fw_Ds_Select();

        $sql->select()
            ->from(array('op' => $this->tableName), array('op_importe', 'op_fecha_venc', 'op_id', 'op_dcu_id', 'op_estado', 'op_usu_id_creador', 'op_pdi_id', 'op_tipo_regimen', 'op_importe_retenido'))
            ->joinLeft(array('do' => TBL_DCN_DOCUMENTO), 'do.dcu_id = op.op_dcu_id', array('dcu_id', 'dcu_anexos', 'dcu_correlativo_libro', 'dcu_codigo_libro', 'dcu_numero' => 'IF(dcu_numero != "", dcu_numero, "- - -")', 'dcu_rte_nombre' => 'IF(dcu_rte_nombre != "", dcu_rte_nombre, "- - -")', 'dcu_fecha_emision', 'dcu_fecha_vencimiento', 'dcu_codigo_cda' => 'IF(dcu_codigo_cda != "", dcu_codigo_cda, "- - -")', 'dcu_importe', 'dcu_estado', 'dcu_prs_id_propietario', 'dcu_usu_id_propietario', 'dcu_fecha_registro', 'dcu_hora_registro'))
            ->joinLeft(array('td' => TBL_DCN_TIPO_DOCUMENTO), 'do.dcu_tdo_id = td.tdo_id', array('tdo_id', 'tdo_nombre', 'tdo_abreviatura'))
            ->joinLeft(array('pi' => TBL_PERIODO_SEMANA_ISO), 'op.op_pdi_id = pi.pdi_id', array('pdi_numero' => 'IF(pdi_numero != "", pdi_numero, "- - -")'))
            ->joinLeft(array('tm' => TBL_FCT_TIPO_MONEDA), 'do.dcu_tim_id = tm.tim_id', array('tim_id', 'tim_descripcion', 'tim_simbolo', 'tim_terminacion'))
            ->joinLeft(array('dc' => TBL_DCN_DOCUMENTO_DCN_REMITENTE_CUENTA), 'dc.dre_dcu_id = do.dcu_id', array('dre_id'))
            ->joinLeft(array('rc' => TBL_DCN_REMITENTE_CUENTA), 'dc.dre_drc_id = rc.drc_id', array('drc_id'))
            ->joinLeft(array('ef' => TBL_ENTIDAD_FINANCIERA), 'rc.drc_efi_id = ef.efi_id', array('efi_id', 'efi_abreviacion' => 'IF(efi_abreviacion != "", efi_abreviacion, "- - -")'))
            ->joinLeft(array('em' => TBL_EMPRESA), 'do.dcu_emp_id = em.emp_id', array('emp_id', 'emp_nombre', 'emp_abreviatura'))
            ->joinLeft(array('ea' => TBL_EMPRESA_AREA), 'do.dcu_ema_id = ea.ema_id', array('ema_id', 'ema_area'))
            ->joinLeft(array('lo' => TBL_LOCALIDAD), 'do.dcu_loc_id = lo.loc_id', array('loc_id', 'loc_nombre'))
            ->joinLeft(array('ti' => TBL_DCN_TIPO_PAGO), 'do.dcu_dtp_id = ti.dtp_id', array('dtp_nombre'))
            ->joinLeft(array('fd' => TBL_FONDO_DETALLE), 'do.dcu_fod_id = fd.fod_id', array('fod_id'))
            ->joinLeft(array('fo' => TBL_FONDO), 'fd.fod_fon_id = fo.fon_id', array('fon_id', 'fon_codigo' => 'IF(fon_codigo != "", fon_codigo, "- - -")', 'fon_pfp_id', 'fon_fot_id'))
            ->where('do.dcu_cdo_id = :clasificacion', array('clasificacion' => 4), TRUE) // Documentos otros
            ->where('do.dcu_eliminado = :eliminado', array('eliminado' => 0), TRUE)
            ->where('op.op_eliminado = :eliminadoOr', array('eliminadoOr' => 0), TRUE)
            ->where('op.op_estado != :estadoOr', array('estadoOr' => DCN_ORDEN_ESTADO_ID_ANULADO), TRUE);

        if ($_SESSION['modulo_documentos']['listado_documentos_financieros_nuevo']['fondos'] and $_SESSION['modulo_documentos']['listado_documentos_financieros_nuevo']['documentos']) {
            # code...
        } elseif (!$_SESSION['modulo_documentos']['listado_documentos_financieros_nuevo']['fondos'] and $_SESSION['modulo_documentos']['listado_documentos_financieros_nuevo']['documentos']) {
            $sql->where('do.dcu_fod_id is :nulo', array('nulo' => null), true);
        } elseif ($_SESSION['modulo_documentos']['listado_documentos_financieros_nuevo']['fondos'] and !$_SESSION['modulo_documentos']['listado_documentos_financieros_nuevo']['documentos']) {
            $sql->where('do.dcu_fod_id is not :nulo', array('nulo' => null), true);
        } elseif (!$_SESSION['modulo_documentos']['listado_documentos_financieros_nuevo']['fondos'] and !$_SESSION['modulo_documentos']['listado_documentos_financieros_nuevo']['documentos']) {
            $sql->where('do.dcu_fod_id is :nulo', array('nulo' => null), true);
            $sql->where('do.dcu_fod_id is not :nulo', array('nulo' => null), true);
        }

        $idEmpresa = $_SESSION[FE_USER_SESSION]['__persona_empresa_entorno_trabajo']['emp_id'];
        $idLocalidad = $_SESSION[FE_USER_SESSION]['__persona_empresa_organizacion_entorno_trabajo']['emo_loc_id'];

        $sql->where('do.dcu_emp_id = :empresa', array('empresa' => $idEmpresa), TRUE);
        $sql->where('do.dcu_loc_id = :localidad', array('localidad' => $idLocalidad), TRUE);

        $tblPersonaPersona = new Personas_Ds_PersonaPersona();

        $rsPersonaUsuario = $tblPersonaPersona->getListaPersonaUsuarioDependienteModulo($_SESSION[FE_USER_SESSION]['usu_prs_id'], MOD_DOCUMENTOS);

        if ($rsPersonaUsuario !== FALSE) {
            foreach ($rsPersonaUsuario as $item) {
                $listaItems[] = $item['usu_id'];
            }

            $listaItems[] = $_SESSION[FE_USER_SESSION]['usu_id'];

            if ($whereOrCreator) {
                $sql->whereOr('dcu_usu_id_propietario IN (' . implode(', ', $listaItems) . ')', array(), FALSE);
            } else {
                $sql->where('dcu_usu_id_propietario IN (' . implode(', ', $listaItems) . ')', array(), FALSE);
            }
        } else {
            $sql->where('dcu_usu_id_propietario = :idpropietario', array('idpropietario' => $_SESSION[FE_USER_SESSION]['usu_id']), TRUE);
        }

        $order = 'op.op_id DESC';

        if ($params != '' && is_array($params)) // Para aplicación de filtros y órdenes según envío del kendo
        {
            if (is_object($params[0]->filter)) {
                if (count($params[0]->filter->filters) <= 2) {
                    $where = [];
                    $valWhere = [];

                    foreach ($params[0]->filter->filters as $key => $filter) {
                        if (count($filter->filters) == 2) {
                            $iWhere = [];
                            $iValWhere = [];

                            foreach ($filter->filters as $iKey => $iFilter) {
                                if ($iFilter->field == 'f_registro') // Excepción para campo del tipo fecha
                                {
                                    if ($iFilter->value != '') {
                                        $fechaFiltro = new DateTime($iFilter->value);
                                        $iValFilter = $fechaFiltro->format('Y-m-d');
                                    } else {
                                        $iValFilter = $iFilter->value;
                                    }
                                } elseif ($iFilter->field == 'f_emision') {
                                    if ($iFilter->value != '') {
                                        $fechaFiltro = new DateTime($iFilter->value);
                                        $iValFilter = $fechaFiltro->format('Y-m-d');
                                    } else {
                                        $iValFilter = $iFilter->value;
                                    }
                                } elseif ($iFilter->field == 'f_vencimiento') {
                                    if ($iFilter->value != '') {
                                        $fechaFiltro = new DateTime($iFilter->value);
                                        $iValFilter = $fechaFiltro->format('Y-m-d');
                                    } else {
                                        $iValFilter = $iFilter->value;
                                    }
                                } else {
                                    $iValFilter = $iFilter->value;
                                }

                                $iWhere[] = sprintf($listaOperadores[$iFilter->operator]['expr'], $listaCampos[$iFilter->field], $iFilter->field . $iKey);
                                $iValWhere[$iFilter->field . $iKey] = sprintf($listaOperadores[$iFilter->operator]['val'], $iValFilter);
                            }

                            $iExpWhere = implode(' ' . $filter->logic . ' ', $iWhere);

                            $sql->where($iExpWhere, $iValWhere, TRUE);
                        } else {
                            if ($filter->field == 'f_registro') // Excepción para campo del tipo fecha
                            {
                                if ($filter->value != '') {
                                    $fechaFiltro = new DateTime($filter->value);
                                    $valFilter = $fechaFiltro->format('Y-m-d');
                                } else {
                                    $valFilter = $filter->value;
                                }
                            } elseif ($filter->field == 'f_emision') // Excepción para campo del tipo fecha
                            {
                                if ($filter->value != '') {
                                    $fechaFiltro = new DateTime($filter->value);
                                    $valFilter = $fechaFiltro->format('Y-m-d');
                                } else {
                                    $valFilter = $filter->value;
                                }
                            } elseif ($iFilter->field == 'f_vencimiento') {
                                if ($iFilter->value != '') {
                                    $fechaFiltro = new DateTime($iFilter->value);
                                    $iValFilter = $fechaFiltro->format('Y-m-d');
                                } else {
                                    $iValFilter = $iFilter->value;
                                }
                            } else {
                                $valFilter = $filter->value;
                            }

                            $where[] = sprintf($listaOperadores[$filter->operator]['expr'], $listaCampos[$filter->field], $filter->field . $key);
                            $valWhere[$filter->field . $key] = sprintf($listaOperadores[$filter->operator]['val'], $valFilter);
                        }
                    }

                    $expWhere = implode(' ' . $params[0]->filter->logic . ' ', $where);
                    $sql->where($expWhere, $valWhere, TRUE);
                } else {
                    $where = [];
                    $valWhere = [];

                    foreach ($params[0]->filter->filters as $key => $filter) {
                        if (count($filter->filters) == 2) {
                            $iWhere = [];
                            $iValWhere = [];

                            foreach ($filter->filters as $iKey => $iFilter) {
                                if ($iFilter->field == 'f_registro') // Excepción para campo del tipo fecha
                                {
                                    if ($iFilter->value != '') {
                                        $fechaFiltro = new DateTime($iFilter->value);
                                        $iValFilter = $fechaFiltro->format('Y-m-d');
                                    } else {
                                        $iValFilter = $iFilter->value;
                                    }
                                } elseif ($iFilter->field == 'f_emision') {
                                    if ($iFilter->value != '') {
                                        $fechaFiltro = new DateTime($iFilter->value);
                                        $iValFilter = $fechaFiltro->format('Y-m-d');
                                    } else {
                                        $iValFilter = $iFilter->value;
                                    }
                                } elseif ($iFilter->field == 'f_vencimiento') {
                                    if ($iFilter->value != '') {
                                        $fechaFiltro = new DateTime($iFilter->value);
                                        $iValFilter = $fechaFiltro->format('Y-m-d');
                                    } else {
                                        $iValFilter = $iFilter->value;
                                    }
                                } else {
                                    $iValFilter = $iFilter->value;
                                }

                                $iWhere[] = sprintf($listaOperadores[$iFilter->operator]['expr'], $listaCampos[$iFilter->field], $iFilter->field . $iKey);
                                $iValWhere[$iFilter->field . $iKey] = sprintf($listaOperadores[$iFilter->operator]['val'], $iValFilter);
                            }
                            $iExpWhere = implode(' ' . $filter->logic . ' ', $iWhere);
                            $sql->where($iExpWhere, $iValWhere, TRUE);
                        } else {
                            if ($filter->field == 'f_registro') // Excepción para campo del tipo fecha
                            {
                                if ($filter->value != '') {
                                    $fechaFiltro = new DateTime($filter->value);
                                    $valFilter = $fechaFiltro->format('Y-m-d');
                                } else {
                                    $valFilter = $filter->value;
                                }
                            } elseif ($iFilter->field == 'f_emision') {
                                if ($iFilter->value != '') {
                                    $fechaFiltro = new DateTime($iFilter->value);
                                    $iValFilter = $fechaFiltro->format('Y-m-d');
                                } else {
                                    $iValFilter = $iFilter->value;
                                }
                            } elseif ($iFilter->field == 'f_vencimiento') {
                                if ($iFilter->value != '') {
                                    $fechaFiltro = new DateTime($iFilter->value);
                                    $iValFilter = $fechaFiltro->format('Y-m-d');
                                } else {
                                    $iValFilter = $iFilter->value;
                                }
                            } else {
                                $valFilter = $filter->value;
                            }

                            $where[] = sprintf($listaOperadores[$filter->operator]['expr'], $listaCampos[$filter->field], $filter->field . $key);
                            $valWhere[$filter->field . $key] = sprintf($listaOperadores[$filter->operator]['val'], $valFilter);
                        }
                    }

                    $expWhere = implode(' ' . $params[0]->filter->logic . ' ', $where);

                    $sql->where($expWhere, $valWhere, TRUE);
                }
            }

            if (is_array($params[0]->sort)) {
                $orders = [];

                foreach ($params[0]->sort as $sort) {
                    $orders[] = $listaCampos[$sort->field] . ' ' . $sort->dir;
                }

                if (count($orders) > 0) {
                    $sql->order(implode(', ', $orders));
                } else {
                    $sql->order($order);
                }
            } else {
                $sql->order($order);
            }
        } else {
            $sql->order($order);
        }

        $sql->prepare();

        $TotalRegistros = count($sql->fetchAll());

        if (!$esReporte) {
            if ($params != '' && is_array($params)) {
                if (is_object($params[0])) {
                    $sql->limit($params[0]->skip, $params[0]->pageSize);
                }
            }
        }

        $sql->prepare();

        return ['rs' => $sql->fetchAll(), 'total' => $TotalRegistros];
    }

    public function getDocumentosOtrosAlmaceneroNuevo($params = "", $esReporte = false)
    {
        $listaCampos = [
            'id_orden'          => 'do.dcu_id',
            'tipo_documento'    => 'do.dcu_tdo_id',
            'fondo_codigo'      => 'fo.fon_codigo',
            'estado'            => 'op.op_estado',
            'emisor_nombre'     => 'do.dcu_rte_nombre',
            'numero'            => 'do.dcu_numero',
            'f_emision'         => 'do.dcu_fecha_emision',
            'f_vencimiento'     => 'do.dcu_fecha_vencimiento',
            'importe'           => 'do.dcu_importe',
            'area'              => 'ea.ema_area',
            'localidad'         => 'lo.loc_nombre',
            'semana'            => 'pi.pdi_numero',
            'codigo_libro'      => 'do.dcu_codigo_libro',
            'correlativo'       => 'do.dcu_correlativo_libro',
            'banco'             => 'IF(ef.efi_id != "", efi_id, "0")',
            'f_registro'        => 'do.dcu_fecha_registro',
            'h_registro'        => 'do.dcu_hora_registro',
            'tipo_pago'         => 'ti.dtp_nombre'
        ];

        $listaOperadores = [
            'eq'                => ['expr' => '%s = :%s', 'val' => '%s'],
            'neq'               => ['expr' => '%s != :%s', 'val' => '%s'],
            'isnull'            => ['expr' => '%s IS NULL', 'val' => '%s'],
            'isnotnull'         => ['expr' => '%s IS NOT NULL', 'val' => '%s'],
            'lt'                => ['expr' => '%s < :%s', 'val' => '%s'],
            'lte'               => ['expr' => '%s <= :%s', 'val' => '%s'],
            'gt'                => ['expr' => '%s > :%s', 'val' => '%s'],
            'gte'               => ['expr' => '%s >= :%s', 'val' => '%s'],
            'startswith'        => ['expr' => '%s LIKE :%s', 'val' => '%s%%'],
            'endswith'          => ['expr' => '%s LIKE :%s', 'val' => '%%%s'],
            'contains'          => ['expr' => '%s LIKE :%s', 'val' => '%%%s%%'],
            'doesnotcontain'    => ['expr' => '%s NOT LIKE :%s', 'val' => '%%%s%%'],
            'isempty'           => ['expr' => 'TRIM(%s) IS NULL', 'val' => ''],
            'isnotempty'        => ['expr' => 'TRIM(%s) IS NOT NULL', 'val' => '']
        ];

        $sql = new Fw_Ds_Select();

        $sql->select()
            ->from(array('op' => $this->tableName), array('op_importe', 'op_fecha_venc', 'op_id', 'op_dcu_id', 'op_estado', 'op_usu_id_creador', 'op_pdi_id', 'op_tipo_regimen', 'op_importe_retenido'))
            ->joinLeft(array('do' => TBL_DCN_DOCUMENTO), 'do.dcu_id = op.op_dcu_id', array('dcu_id', 'dcu_anexos', 'dcu_correlativo_libro', 'dcu_codigo_libro', 'dcu_numero' => 'IF(dcu_numero != "", dcu_numero, "- - -")', 'dcu_rte_nombre' => 'IF(dcu_rte_nombre != "", dcu_rte_nombre, "- - -")', 'dcu_fecha_emision', 'dcu_fecha_vencimiento', 'dcu_codigo_cda' => 'IF(dcu_codigo_cda != "", dcu_codigo_cda, "- - -")', 'dcu_importe', 'dcu_estado', 'dcu_prs_id_propietario', 'dcu_usu_id_propietario', 'dcu_fecha_registro', 'dcu_hora_registro'))
            ->joinLeft(array('td' => TBL_DCN_TIPO_DOCUMENTO), 'do.dcu_tdo_id = td.tdo_id', array('tdo_id', 'tdo_nombre', 'tdo_abreviatura'))
            ->joinLeft(array('pi' => TBL_PERIODO_SEMANA_ISO), 'op.op_pdi_id = pi.pdi_id', array('pdi_numero' => 'IF(pdi_numero != "", pdi_numero, "- - -")'))
            ->joinLeft(array('tm' => TBL_FCT_TIPO_MONEDA), 'do.dcu_tim_id = tm.tim_id', array('tim_id', 'tim_descripcion', 'tim_simbolo', 'tim_terminacion'))
            ->joinLeft(array('dc' => TBL_DCN_DOCUMENTO_DCN_REMITENTE_CUENTA), 'dc.dre_dcu_id = do.dcu_id', array('dre_id'))
            ->joinLeft(array('rc' => TBL_DCN_REMITENTE_CUENTA), 'dc.dre_drc_id = rc.drc_id', array('drc_id'))
            ->joinLeft(array('ef' => TBL_ENTIDAD_FINANCIERA), 'rc.drc_efi_id = ef.efi_id', array('efi_id', 'efi_abreviacion' => 'IF(efi_abreviacion != "", efi_abreviacion, "- - -")'))
            ->joinLeft(array('em' => TBL_EMPRESA), 'do.dcu_emp_id = em.emp_id', array('emp_id', 'emp_nombre', 'emp_abreviatura'))
            ->joinLeft(array('ea' => TBL_EMPRESA_AREA), 'do.dcu_ema_id = ea.ema_id', array('ema_id', 'ema_area'))
            ->joinLeft(array('lo' => TBL_LOCALIDAD), 'do.dcu_loc_id = lo.loc_id', array('loc_id', 'loc_nombre'))
            ->joinLeft(array('ti' => TBL_DCN_TIPO_PAGO), 'do.dcu_dtp_id = ti.dtp_id', array('dtp_nombre'))
            ->joinLeft(array('fd' => TBL_FONDO_DETALLE), 'do.dcu_fod_id = fd.fod_id', array('fod_id'))
            ->joinLeft(array('fo' => TBL_FONDO), 'fd.fod_fon_id = fo.fon_id', array('fon_id', 'fon_codigo' => 'IF(fon_codigo != "", fon_codigo, "- - -")', 'fon_pfp_id', 'fon_fot_id'))
            ->where('do.dcu_cdo_id = :clasificacion', array('clasificacion' => 4), TRUE) // Documentos otros
            ->where('do.dcu_ema_id in (9, 58, 94, 114, 116)', [], false) // Solo facturas del área de logística ws_empresa_area ema_area like %logistica%
            ->where('do.dcu_eliminado = :eliminado', array('eliminado' => 0), TRUE)
            ->where('op.op_eliminado = :eliminadoOr', array('eliminadoOr' => 0), TRUE)
            ->where('op.op_estado != :estadoOr', array('estadoOr' => DCN_ORDEN_ESTADO_ID_ANULADO), TRUE);

        if ($_SESSION['modulo_documentos']['listado_documentos_financieros_nuevo']['fondos'] and $_SESSION['modulo_documentos']['listado_documentos_financieros_nuevo']['documentos']) {
            # code...
        } elseif (!$_SESSION['modulo_documentos']['listado_documentos_financieros_nuevo']['fondos'] and $_SESSION['modulo_documentos']['listado_documentos_financieros_nuevo']['documentos']) {
            $sql->where('do.dcu_fod_id is :nulo', array('nulo' => null), true);
        } elseif ($_SESSION['modulo_documentos']['listado_documentos_financieros_nuevo']['fondos'] and !$_SESSION['modulo_documentos']['listado_documentos_financieros_nuevo']['documentos']) {
            $sql->where('do.dcu_fod_id is not :nulo', array('nulo' => null), true);
        } elseif (!$_SESSION['modulo_documentos']['listado_documentos_financieros_nuevo']['fondos'] and !$_SESSION['modulo_documentos']['listado_documentos_financieros_nuevo']['documentos']) {
            $sql->where('do.dcu_fod_id is :nulo', array('nulo' => null), true);
            $sql->where('do.dcu_fod_id is not :nulo', array('nulo' => null), true);
        }

        $idEmpresa = $_SESSION[FE_USER_SESSION]['__persona_empresa_entorno_trabajo']['emp_id'];
        $idLocalidad = $_SESSION[FE_USER_SESSION]['__persona_empresa_organizacion_entorno_trabajo']['emo_loc_id'];

        $sql->where('do.dcu_emp_id = :empresa', array('empresa' => $idEmpresa), TRUE);
        $sql->where('do.dcu_loc_id = :localidad', array('localidad' => $idLocalidad), TRUE);

        $order = 'op.op_id DESC';

        if ($params != '' && is_array($params)) // Para aplicación de filtros y órdenes según envío del kendo
        {
            if (is_object($params[0]->filter)) {
                if (count($params[0]->filter->filters) <= 2) {
                    $where = [];
                    $valWhere = [];

                    foreach ($params[0]->filter->filters as $key => $filter) {
                        if (count($filter->filters) == 2) {
                            $iWhere = [];
                            $iValWhere = [];

                            foreach ($filter->filters as $iKey => $iFilter) {
                                if ($iFilter->field == 'f_registro') // Excepción para campo del tipo fecha
                                {
                                    if ($iFilter->value != '') {
                                        $fechaFiltro = new DateTime($iFilter->value);
                                        $iValFilter = $fechaFiltro->format('Y-m-d');
                                    } else {
                                        $iValFilter = $iFilter->value;
                                    }
                                } elseif ($iFilter->field == 'f_emision') {
                                    if ($iFilter->value != '') {
                                        $fechaFiltro = new DateTime($iFilter->value);
                                        $iValFilter = $fechaFiltro->format('Y-m-d');
                                    } else {
                                        $iValFilter = $iFilter->value;
                                    }
                                } else {
                                    $iValFilter = $iFilter->value;
                                }

                                $iWhere[] = sprintf($listaOperadores[$iFilter->operator]['expr'], $listaCampos[$iFilter->field], $iFilter->field . $iKey);
                                $iValWhere[$iFilter->field . $iKey] = sprintf($listaOperadores[$iFilter->operator]['val'], $iValFilter);
                            }

                            $iExpWhere = implode(' ' . $filter->logic . ' ', $iWhere);

                            $sql->where($iExpWhere, $iValWhere, TRUE);
                        } else {
                            if ($filter->field == 'f_registro') // Excepción para campo del tipo fecha
                            {
                                if ($filter->value != '') {
                                    $fechaFiltro = new DateTime($filter->value);
                                    $valFilter = $fechaFiltro->format('Y-m-d');
                                } else {
                                    $valFilter = $filter->value;
                                }
                            } elseif ($filter->field == 'f_emision') // Excepción para campo del tipo fecha
                            {
                                if ($filter->value != '') {
                                    $fechaFiltro = new DateTime($filter->value);
                                    $valFilter = $fechaFiltro->format('Y-m-d');
                                } else {
                                    $valFilter = $filter->value;
                                }
                            } else {
                                $valFilter = $filter->value;
                            }

                            $where[] = sprintf($listaOperadores[$filter->operator]['expr'], $listaCampos[$filter->field], $filter->field . $key);
                            $valWhere[$filter->field . $key] = sprintf($listaOperadores[$filter->operator]['val'], $valFilter);
                        }
                    }

                    $expWhere = implode(' ' . $params[0]->filter->logic . ' ', $where);
                    $sql->where($expWhere, $valWhere, TRUE);
                } else {
                    $where = [];
                    $valWhere = [];

                    foreach ($params[0]->filter->filters as $key => $filter) {
                        if (count($filter->filters) == 2) {
                            $iWhere = [];
                            $iValWhere = [];

                            foreach ($filter->filters as $iKey => $iFilter) {
                                if ($iFilter->field == 'f_registro') // Excepción para campo del tipo fecha
                                {
                                    if ($iFilter->value != '') {
                                        $fechaFiltro = new DateTime($iFilter->value);
                                        $iValFilter = $fechaFiltro->format('Y-m-d');
                                    } else {
                                        $iValFilter = $iFilter->value;
                                    }
                                } elseif ($iFilter->field == 'f_emision') {
                                    if ($iFilter->value != '') {
                                        $fechaFiltro = new DateTime($iFilter->value);
                                        $iValFilter = $fechaFiltro->format('Y-m-d');
                                    } else {
                                        $iValFilter = $iFilter->value;
                                    }
                                } else {
                                    $iValFilter = $iFilter->value;
                                }

                                $iWhere[] = sprintf($listaOperadores[$iFilter->operator]['expr'], $listaCampos[$iFilter->field], $iFilter->field . $iKey);
                                $iValWhere[$iFilter->field . $iKey] = sprintf($listaOperadores[$iFilter->operator]['val'], $iValFilter);
                            }
                            $iExpWhere = implode(' ' . $filter->logic . ' ', $iWhere);
                            $sql->where($iExpWhere, $iValWhere, TRUE);
                        } else {
                            if ($filter->field == 'f_registro') // Excepción para campo del tipo fecha
                            {
                                if ($filter->value != '') {
                                    $fechaFiltro = new DateTime($filter->value);
                                    $valFilter = $fechaFiltro->format('Y-m-d');
                                } else {
                                    $valFilter = $filter->value;
                                }
                            } elseif ($iFilter->field == 'f_emision') {
                                if ($iFilter->value != '') {
                                    $fechaFiltro = new DateTime($iFilter->value);
                                    $iValFilter = $fechaFiltro->format('Y-m-d');
                                } else {
                                    $iValFilter = $iFilter->value;
                                }
                            } else {
                                $valFilter = $filter->value;
                            }

                            $where[] = sprintf($listaOperadores[$filter->operator]['expr'], $listaCampos[$filter->field], $filter->field . $key);
                            $valWhere[$filter->field . $key] = sprintf($listaOperadores[$filter->operator]['val'], $valFilter);
                        }
                    }

                    $expWhere = implode(' ' . $params[0]->filter->logic . ' ', $where);

                    $sql->where($expWhere, $valWhere, TRUE);
                }
            }

            if (is_array($params[0]->sort)) {
                $orders = [];

                foreach ($params[0]->sort as $sort) {
                    $orders[] = $listaCampos[$sort->field] . ' ' . $sort->dir;
                }

                if (count($orders) > 0) {
                    $sql->order(implode(', ', $orders));
                } else {
                    $sql->order($order);
                }
            } else {
                $sql->order($order);
            }
        } else {
            $sql->order($order);
        }

        $sql->prepare();

        $TotalRegistros = count($sql->fetchAll());

        if (!$esReporte) {
            if ($params != '' && is_array($params)) {
                if (is_object($params[0])) {
                    $sql->limit($params[0]->skip, $params[0]->pageSize);
                }
            }
        }

        $sql->prepare();

        return ['rs' => $sql->fetchAll(), 'total' => $TotalRegistros];
    }

    // ORDENES DE CLASIFICACIÓN **NOTAS**

    public function getDocumentosNotasAdministradorNuevo($params = '', $esReporte = false)
    {
        $listaCampos = [
            'id_orden'            => 'do.dcu_id',
            'tipo_documento'    => 'do.dcu_tdo_id',
            'estado'              => 'do.dcu_estado',
            'estado_sunat'        => 'ds.dcs_consulta_xml_code',
            'ruc_dni'             => 'do.dcu_rte_numero',
            'persona'             => 'do.dcu_rte_nombre',
            'serie'                => 'do.dcu_serie',
            'numero'            => 'do.dcu_numero',
            'f_emision'            => 'do.dcu_fecha_emision',
            'importe'             => 'do.dcu_importe',
            'empresa'             => 'do.dcu_emp_id',
            'area'                => 'ea.ema_area',
            'localidad'            => 'lo.loc_nombre',
            'codigo_libro'        => 'do.dcu_codigo_libro',
            'correlativo'        => 'do.dcu_correlativo_libro',
            'f_registro'          => 'do.dcu_fecha_registro',
            'h_registro'          => 'do.dcu_hora_registro'
        ];

        $listaOperadores = [
            'eq'                => ['expr' => '%s = :%s',                 'val' => '%s'],
            'neq'                => ['expr' => '%s != :%s',                'val' => '%s'],
            'isnull'             => ['expr' =>    '%s IS NULL',             'val' => '%s'],
            'isnotnull'         => ['expr' =>    '%s IS NOT NULL',         'val' => '%s'],
            'lt'                 => ['expr' =>    '%s < :%s',             'val' => '%s'],
            'lte'                 => ['expr' =>    '%s <= :%s',             'val' => '%s'],
            'gt'                 => ['expr' =>    '%s > :%s',             'val' => '%s'],
            'gte'                 => ['expr' =>    '%s >= :%s',             'val' => '%s'],
            'startswith'         => ['expr' =>    '%s LIKE :%s',             'val' => '%s%%'],
            'endswith'             => ['expr' =>    '%s LIKE :%s',             'val' => '%%%s'],
            'contains'             => ['expr' =>    '%s LIKE :%s',             'val' => '%%%s%%'],
            'doesnotcontain'    => ['expr' =>    '%s NOT LIKE :%s',         'val' => '%%%s%%'],
            'isempty'             => ['expr' =>    'TRIM(%s) IS NULL',     'val' => ''],
            'isnotempty'         => ['expr' =>    'TRIM(%s) IS NOT NULL', 'val' => '']
        ];

        $sql = new Fw_Ds_Select();

        $sql->select()
            ->from(array('op' => $this->tableName), array('op_importe', 'op_fecha_venc', 'op_id', 'op_dcu_id', 'op_estado', 'op_usu_id_creador', 'op_pdi_id', 'op_tipo_regimen', 'op_importe_retenido'))
            ->joinLeft(array('do' => TBL_DCN_DOCUMENTO), 'do.dcu_id = op.op_dcu_id', array('dcu_id', 'dcu_anexos', 'dcu_correlativo_libro', 'dcu_codigo_libro', 'dcu_serie', 'dcu_numero', 'dcu_rte_numero', 'dcu_rte_nombre', 'dcu_fecha_emision', 'dcu_importe','dcu_importe_aplicable', 'dcu_tnc_id', 'dcu_estado', 'dcu_prs_id_propietario', 'dcu_usu_id_propietario', 'dcu_fecha_registro', 'dcu_hora_registro', 'tipo_nota_credito' => 'IF(do.dcu_tnc_id != "", nc.tnc_descripcion, "- - -")', 'tipo_nota_debito' => 'IF(do.dcu_tnd_id != "", nd.tnd_descripcion, "- - -")'))
            ->joinLeft(array('ds' => TBL_DCN_DOCUMENTO_SUNAT), 'ds.dcs_dcu_id = do.dcu_id', array('dcs_consulta_xml_code', 'dcs_consulta_xml_description'))
            ->joinLeft(array('td' => TBL_DCN_TIPO_DOCUMENTO), 'do.dcu_tdo_id = td.tdo_id', array('tdo_id', 'tdo_nombre', 'tdo_abreviatura'))
            ->joinLeft(array('tm' => TBL_FCT_TIPO_MONEDA), 'do.dcu_tim_id = tm.tim_id', array('tim_id', 'tim_descripcion', 'tim_simbolo', 'tim_terminacion'))
            ->joinLeft(array('nc' => TBL_FCT_TIPO_NOTA_CREDITO), 'do.dcu_tnc_id = nc.tnc_id', array('tnc_id', 'tnc_descripcion'))
            ->joinLeft(array('nd' => TBL_FCT_TIPO_NOTA_DEBITO), 'do.dcu_tnd_id = nd.tnd_id', array('tnd_id', 'tnd_descripcion'))
            ->joinLeft(array('em' => TBL_EMPRESA), 'do.dcu_emp_id = em.emp_id', array('emp_id', 'emp_nombre', 'emp_abreviatura'))
            ->joinLeft(array('ea' => TBL_EMPRESA_AREA), 'do.dcu_ema_id = ea.ema_id', array('ema_id', 'ema_area'))
            ->joinLeft(array('lo' => TBL_LOCALIDAD), 'do.dcu_loc_id = lo.loc_id', array('loc_id', 'loc_nombre'))
            ->where('do.dcu_cdo_id = :clasificacion', array('clasificacion' => 5), TRUE) // Documentos notas
            ->where('do.dcu_eliminado = :eliminado', array('eliminado' => 0), TRUE)
            ->where('op.op_eliminado = :eliminadoOr', array('eliminadoOr' => 0), TRUE)
            ->where('op.op_estado != :estadoOr', array('estadoOr' => DCN_ORDEN_ESTADO_ID_ANULADO), TRUE);

        $idEmpresa = $_SESSION[FE_USER_SESSION]['__persona_empresa_entorno_trabajo']['emp_id'];
        $idLocalidad = $_SESSION[FE_USER_SESSION]['__persona_empresa_organizacion_entorno_trabajo']['emo_loc_id'];

        $sql->where('do.dcu_emp_id = :empresa', array('empresa' => $idEmpresa), TRUE);
        $sql->where('do.dcu_loc_id = :localidad', array('localidad' => $idLocalidad), TRUE);

        $order = 'do.dcu_id DESC';

        if ($params != '' && is_array($params)) // Para aplicación de filtros y órdenes según envío del kendo
        {
            if (is_object($params[0]->filter)) {
                if (count($params[0]->filter->filters) <= 2) {
                    $where = [];
                    $valWhere = [];

                    foreach ($params[0]->filter->filters as $key => $filter) {
                        if (count($filter->filters) == 2) {
                            $iWhere = [];
                            $iValWhere = [];

                            foreach ($filter->filters as $iKey => $iFilter) {
                                if ($iFilter->field == 'f_registro') // Excepción para campo del tipo fecha
                                {
                                    if ($iFilter->value != '') {
                                        $fechaFiltro = new DateTime($iFilter->value);
                                        $iValFilter = $fechaFiltro->format('Y-m-d');
                                    } else {
                                        $iValFilter = $iFilter->value;
                                    }
                                } elseif ($iFilter->field == 'f_emision') {
                                    if ($iFilter->value != '') {
                                        $fechaFiltro = new DateTime($iFilter->value);
                                        $iValFilter = $fechaFiltro->format('Y-m-d');
                                    } else {
                                        $iValFilter = $iFilter->value;
                                    }
                                } else {
                                    $iValFilter = $iFilter->value;
                                }

                                $iWhere[] = sprintf($listaOperadores[$iFilter->operator]['expr'], $listaCampos[$iFilter->field], $iFilter->field . $iKey);
                                $iValWhere[$iFilter->field . $iKey] = sprintf($listaOperadores[$iFilter->operator]['val'], $iValFilter);
                            }

                            $iExpWhere = implode(' ' . $filter->logic . ' ', $iWhere);

                            $sql->where($iExpWhere, $iValWhere, TRUE);
                        } else {
                            if ($filter->field == 'f_registro') // Excepción para campo del tipo fecha
                            {
                                if ($filter->value != '') {
                                    $fechaFiltro = new DateTime($filter->value);
                                    $valFilter = $fechaFiltro->format('Y-m-d');
                                } else {
                                    $valFilter = $filter->value;
                                }
                            } elseif ($filter->field == 'f_emision') // Excepción para campo del tipo fecha
                            {
                                if ($filter->value != '') {
                                    $fechaFiltro = new DateTime($filter->value);
                                    $valFilter = $fechaFiltro->format('Y-m-d');
                                } else {
                                    $valFilter = $filter->value;
                                }
                            } else {
                                $valFilter = $filter->value;
                            }

                            $where[] = sprintf($listaOperadores[$filter->operator]['expr'], $listaCampos[$filter->field], $filter->field . $key);
                            $valWhere[$filter->field . $key] = sprintf($listaOperadores[$filter->operator]['val'], $valFilter);
                        }
                    }

                    $expWhere = implode(' ' . $params[0]->filter->logic . ' ', $where);
                    $sql->where($expWhere, $valWhere, TRUE);
                } else {
                    $where = [];
                    $valWhere = [];

                    foreach ($params[0]->filter->filters as $key => $filter) {
                        if (count($filter->filters) == 2) {
                            $iWhere = [];
                            $iValWhere = [];

                            foreach ($filter->filters as $iKey => $iFilter) {
                                if ($iFilter->field == 'f_registro') // Excepción para campo del tipo fecha
                                {
                                    if ($iFilter->value != '') {
                                        $fechaFiltro = new DateTime($iFilter->value);
                                        $iValFilter = $fechaFiltro->format('Y-m-d');
                                    } else {
                                        $iValFilter = $iFilter->value;
                                    }
                                } elseif ($iFilter->field == 'f_emision') {
                                    if ($iFilter->value != '') {
                                        $fechaFiltro = new DateTime($iFilter->value);
                                        $iValFilter = $fechaFiltro->format('Y-m-d');
                                    } else {
                                        $iValFilter = $iFilter->value;
                                    }
                                } else {
                                    $iValFilter = $iFilter->value;
                                }

                                $iWhere[] = sprintf($listaOperadores[$iFilter->operator]['expr'], $listaCampos[$iFilter->field], $iFilter->field . $iKey);
                                $iValWhere[$iFilter->field . $iKey] = sprintf($listaOperadores[$iFilter->operator]['val'], $iValFilter);
                            }
                            $iExpWhere = implode(' ' . $filter->logic . ' ', $iWhere);
                            $sql->where($iExpWhere, $iValWhere, TRUE);
                        } else {
                            if ($filter->field == 'f_registro') // Excepción para campo del tipo fecha
                            {
                                if ($filter->value != '') {
                                    $fechaFiltro = new DateTime($filter->value);
                                    $valFilter = $fechaFiltro->format('Y-m-d');
                                } else {
                                    $valFilter = $filter->value;
                                }
                            } elseif ($iFilter->field == 'f_emision') {
                                if ($iFilter->value != '') {
                                    $fechaFiltro = new DateTime($iFilter->value);
                                    $iValFilter = $fechaFiltro->format('Y-m-d');
                                } else {
                                    $iValFilter = $iFilter->value;
                                }
                            } else {
                                $valFilter = $filter->value;
                            }

                            $where[] = sprintf($listaOperadores[$filter->operator]['expr'], $listaCampos[$filter->field], $filter->field . $key);
                            $valWhere[$filter->field . $key] = sprintf($listaOperadores[$filter->operator]['val'], $valFilter);
                        }
                    }

                    $expWhere = implode(' ' . $params[0]->filter->logic . ' ', $where);

                    $sql->where($expWhere, $valWhere, TRUE);
                }
            }

            if (is_array($params[0]->sort)) {
                $orders = [];

                foreach ($params[0]->sort as $sort) {
                    $orders[] = $listaCampos[$sort->field] . ' ' . $sort->dir;
                }

                if (count($orders) > 0) {
                    $sql->order(implode(', ', $orders));
                } else {
                    $sql->order($order);
                }
            } else {
                $sql->order($order);
            }
        } else {
            $sql->order($order);
        }

        $sql->prepare();

        $TotalRegistros = count($sql->fetchAll());

        if (!$esReporte) {
            if ($params != '' && is_array($params)) {
                if (is_object($params[0])) {
                    $sql->limit($params[0]->skip, $params[0]->pageSize);
                }
            }
        }

        $sql->prepare();

        return ['rs' => $sql->fetchAll(), 'total' => $TotalRegistros];
    }

    public function getDocumentosNotasPropietarioNuevo($params = '', $esReporte = false)
    {
        $listaCampos = [
            'id_orden'            => 'do.dcu_id',
            'tipo_documento'    => 'do.dcu_tdo_id',
            'estado'              => 'do.dcu_estado',
            'estado_sunat'        => 'ds.dcs_consulta_xml_code',
            'ruc_dni'             => 'do.dcu_rte_numero',
            'persona'             => 'do.dcu_rte_nombre',
            'serie'                => 'do.dcu_serie',
            'numero'            => 'do.dcu_numero',
            'f_emision'            => 'do.dcu_fecha_emision',
            'importe'             => 'do.dcu_importe',
            'tipo_nota_credito'    => 'do.dcu_tnc_id',
            'tipo_nota_debito'    => 'do.dcu_tnd_id',
            'importe'             => 'do.dcu_importe',
            'empresa'             => 'do.dcu_emp_id',
            'area'                => 'ea.ema_area',
            'localidad'            => 'lo.loc_nombre',
            'codigo_libro'        => 'do.dcu_codigo_libro',
            'correlativo'        => 'do.dcu_correlativo_libro',
            'f_registro'          => 'do.dcu_fecha_registro',
            'h_registro'          => 'do.dcu_hora_registro'
        ];

        $listaOperadores = [
            'eq'                => ['expr' => '%s = :%s',                 'val' => '%s'],
            'neq'                => ['expr' => '%s != :%s',                'val' => '%s'],
            'isnull'             => ['expr' =>    '%s IS NULL',             'val' => '%s'],
            'isnotnull'         => ['expr' =>    '%s IS NOT NULL',         'val' => '%s'],
            'lt'                 => ['expr' =>    '%s < :%s',             'val' => '%s'],
            'lte'                 => ['expr' =>    '%s <= :%s',             'val' => '%s'],
            'gt'                 => ['expr' =>    '%s > :%s',             'val' => '%s'],
            'gte'                 => ['expr' =>    '%s >= :%s',             'val' => '%s'],
            'startswith'         => ['expr' =>    '%s LIKE :%s',             'val' => '%s%%'],
            'endswith'             => ['expr' =>    '%s LIKE :%s',             'val' => '%%%s'],
            'contains'             => ['expr' =>    '%s LIKE :%s',             'val' => '%%%s%%'],
            'doesnotcontain'    => ['expr' =>    '%s NOT LIKE :%s',         'val' => '%%%s%%'],
            'isempty'             => ['expr' =>    'TRIM(%s) IS NULL',     'val' => ''],
            'isnotempty'         => ['expr' =>    'TRIM(%s) IS NOT NULL', 'val' => '']
        ];

        $sql = new Fw_Ds_Select();

        $sql->select()
            ->from(array('op' => $this->tableName), array('op_importe', 'op_fecha_venc', 'op_id', 'op_dcu_id', 'op_estado', 'op_usu_id_creador', 'op_pdi_id', 'op_tipo_regimen', 'op_importe_retenido'))
            ->joinLeft(array('do' => TBL_DCN_DOCUMENTO), 'do.dcu_id = op.op_dcu_id', array('dcu_id', 'dcu_anexos', 'dcu_correlativo_libro', 'dcu_codigo_libro', 'dcu_serie', 'dcu_numero', 'dcu_rte_numero', 'dcu_rte_nombre', 'dcu_fecha_emision', 'dcu_importe','dcu_importe_aplicable', 'dcu_tnc_id', 'dcu_estado', 'dcu_prs_id_propietario', 'dcu_usu_id_propietario', 'dcu_fecha_registro', 'dcu_hora_registro', 'tipo_nota_credito' => 'IF(do.dcu_tnc_id != "", nc.tnc_descripcion, "- - -")', 'tipo_nota_debito' => 'IF(do.dcu_tnd_id != "", nd.tnd_descripcion, "- - -")'))
            ->joinLeft(array('ds' => TBL_DCN_DOCUMENTO_SUNAT), 'ds.dcs_dcu_id = do.dcu_id', array('dcs_consulta_xml_code', 'dcs_consulta_xml_description'))
            ->joinLeft(array('td' => TBL_DCN_TIPO_DOCUMENTO), 'do.dcu_tdo_id = td.tdo_id', array('tdo_id', 'tdo_nombre', 'tdo_abreviatura'))
            ->joinLeft(array('tm' => TBL_FCT_TIPO_MONEDA), 'do.dcu_tim_id = tm.tim_id', array('tim_id', 'tim_descripcion', 'tim_simbolo', 'tim_terminacion'))
            ->joinLeft(array('nc' => TBL_FCT_TIPO_NOTA_CREDITO), 'do.dcu_tnc_id = nc.tnc_id', array('tnc_id', 'tnc_descripcion' => 'IF(nc.tnc_id != "", tnc_descripcion, "- - -")'))
            ->joinLeft(array('nd' => TBL_FCT_TIPO_NOTA_DEBITO), 'do.dcu_tnd_id = nd.tnd_id', array('tnd_id', 'tnd_descripcion' => 'IF(nd.tnd_id != "", tnd_descripcion, "- - -")'))
            ->joinLeft(array('em' => TBL_EMPRESA), 'do.dcu_emp_id = em.emp_id', array('emp_id', 'emp_nombre', 'emp_abreviatura'))
            ->joinLeft(array('ea' => TBL_EMPRESA_AREA), 'do.dcu_ema_id = ea.ema_id', array('ema_id', 'ema_area'))
            ->joinLeft(array('lo' => TBL_LOCALIDAD), 'do.dcu_loc_id = lo.loc_id', array('loc_id', 'loc_nombre'))
            ->where('do.dcu_cdo_id = :clasificacion', array('clasificacion' => 5), TRUE) // Documentos notas
            ->where('do.dcu_eliminado = :eliminado', array('eliminado' => 0), TRUE)
            ->where('op.op_eliminado = :eliminadoOr', array('eliminadoOr' => 0), TRUE)
            ->where('op.op_estado != :estadoOr', array('estadoOr' => DCN_ORDEN_ESTADO_ID_ANULADO), TRUE);

        $idEmpresa = $_SESSION[FE_USER_SESSION]['__persona_empresa_entorno_trabajo']['emp_id'];
        $idLocalidad = $_SESSION[FE_USER_SESSION]['__persona_empresa_organizacion_entorno_trabajo']['emo_loc_id'];

        $sql->where('do.dcu_emp_id = :empresa', array('empresa' => $idEmpresa), TRUE);
        $sql->where('do.dcu_loc_id = :localidad', array('localidad' => $idLocalidad), TRUE);

        $tblPersonaPersona = new Personas_Ds_PersonaPersona();

        $rsPersonaUsuario = $tblPersonaPersona->getListaPersonaUsuarioDependienteModulo($_SESSION[FE_USER_SESSION]['usu_prs_id'], MOD_DOCUMENTOS);

        if ($rsPersonaUsuario !== FALSE) {
            foreach ($rsPersonaUsuario as $item) {
                $listaItems[] = $item['usu_id'];
            }

            $listaItems[] = $_SESSION[FE_USER_SESSION]['usu_id'];

            if ($whereOrCreator) {
                $sql->whereOr('dcu_usu_id_propietario IN (' . implode(', ', $listaItems) . ')', array(), FALSE);
            } else {
                $sql->where('dcu_usu_id_propietario IN (' . implode(', ', $listaItems) . ')', array(), FALSE);
            }
        } else {
            $sql->where('dcu_usu_id_propietario = :idpropietario', array('idpropietario' => $_SESSION[FE_USER_SESSION]['usu_id']), TRUE);
        }

        $order = 'op.op_id DESC';

        if ($params != '' && is_array($params)) // Para aplicación de filtros y órdenes según envío del kendo
        {
            if (is_object($params[0]->filter)) {
                if (count($params[0]->filter->filters) <= 2) {
                    $where = [];
                    $valWhere = [];

                    foreach ($params[0]->filter->filters as $key => $filter) {
                        if (count($filter->filters) == 2) {
                            $iWhere = [];
                            $iValWhere = [];

                            foreach ($filter->filters as $iKey => $iFilter) {
                                if ($iFilter->field == 'f_registro') // Excepción para campo del tipo fecha
                                {
                                    if ($iFilter->value != '') {
                                        $fechaFiltro = new DateTime($iFilter->value);
                                        $iValFilter = $fechaFiltro->format('Y-m-d');
                                    } else {
                                        $iValFilter = $iFilter->value;
                                    }
                                } elseif ($iFilter->field == 'f_emision') {
                                    if ($iFilter->value != '') {
                                        $fechaFiltro = new DateTime($iFilter->value);
                                        $iValFilter = $fechaFiltro->format('Y-m-d');
                                    } else {
                                        $iValFilter = $iFilter->value;
                                    }
                                } else {
                                    $iValFilter = $iFilter->value;
                                }

                                $iWhere[] = sprintf($listaOperadores[$iFilter->operator]['expr'], $listaCampos[$iFilter->field], $iFilter->field . $iKey);
                                $iValWhere[$iFilter->field . $iKey] = sprintf($listaOperadores[$iFilter->operator]['val'], $iValFilter);
                            }

                            $iExpWhere = implode(' ' . $filter->logic . ' ', $iWhere);

                            $sql->where($iExpWhere, $iValWhere, TRUE);
                        } else {
                            if ($filter->field == 'f_registro') // Excepción para campo del tipo fecha
                            {
                                if ($filter->value != '') {
                                    $fechaFiltro = new DateTime($filter->value);
                                    $valFilter = $fechaFiltro->format('Y-m-d');
                                } else {
                                    $valFilter = $filter->value;
                                }
                            } elseif ($filter->field == 'f_emision') // Excepción para campo del tipo fecha
                            {
                                if ($filter->value != '') {
                                    $fechaFiltro = new DateTime($filter->value);
                                    $valFilter = $fechaFiltro->format('Y-m-d');
                                } else {
                                    $valFilter = $filter->value;
                                }
                            } else {
                                $valFilter = $filter->value;
                            }

                            $where[] = sprintf($listaOperadores[$filter->operator]['expr'], $listaCampos[$filter->field], $filter->field . $key);
                            $valWhere[$filter->field . $key] = sprintf($listaOperadores[$filter->operator]['val'], $valFilter);
                        }
                    }

                    $expWhere = implode(' ' . $params[0]->filter->logic . ' ', $where);
                    $sql->where($expWhere, $valWhere, TRUE);
                } else {
                    $where = [];
                    $valWhere = [];

                    foreach ($params[0]->filter->filters as $key => $filter) {
                        if (count($filter->filters) == 2) {
                            $iWhere = [];
                            $iValWhere = [];

                            foreach ($filter->filters as $iKey => $iFilter) {
                                if ($iFilter->field == 'f_registro') // Excepción para campo del tipo fecha
                                {
                                    if ($iFilter->value != '') {
                                        $fechaFiltro = new DateTime($iFilter->value);
                                        $iValFilter = $fechaFiltro->format('Y-m-d');
                                    } else {
                                        $iValFilter = $iFilter->value;
                                    }
                                } elseif ($iFilter->field == 'f_emision') {
                                    if ($iFilter->value != '') {
                                        $fechaFiltro = new DateTime($iFilter->value);
                                        $iValFilter = $fechaFiltro->format('Y-m-d');
                                    } else {
                                        $iValFilter = $iFilter->value;
                                    }
                                } else {
                                    $iValFilter = $iFilter->value;
                                }

                                $iWhere[] = sprintf($listaOperadores[$iFilter->operator]['expr'], $listaCampos[$iFilter->field], $iFilter->field . $iKey);
                                $iValWhere[$iFilter->field . $iKey] = sprintf($listaOperadores[$iFilter->operator]['val'], $iValFilter);
                            }
                            $iExpWhere = implode(' ' . $filter->logic . ' ', $iWhere);
                            $sql->where($iExpWhere, $iValWhere, TRUE);
                        } else {
                            if ($filter->field == 'f_registro') // Excepción para campo del tipo fecha
                            {
                                if ($filter->value != '') {
                                    $fechaFiltro = new DateTime($filter->value);
                                    $valFilter = $fechaFiltro->format('Y-m-d');
                                } else {
                                    $valFilter = $filter->value;
                                }
                            } elseif ($iFilter->field == 'f_emision') {
                                if ($iFilter->value != '') {
                                    $fechaFiltro = new DateTime($iFilter->value);
                                    $iValFilter = $fechaFiltro->format('Y-m-d');
                                } else {
                                    $iValFilter = $iFilter->value;
                                }
                            } else {
                                $valFilter = $filter->value;
                            }

                            $where[] = sprintf($listaOperadores[$filter->operator]['expr'], $listaCampos[$filter->field], $filter->field . $key);
                            $valWhere[$filter->field . $key] = sprintf($listaOperadores[$filter->operator]['val'], $valFilter);
                        }
                    }

                    $expWhere = implode(' ' . $params[0]->filter->logic . ' ', $where);

                    $sql->where($expWhere, $valWhere, TRUE);
                }
            }

            if (is_array($params[0]->sort)) {
                $orders = [];

                foreach ($params[0]->sort as $sort) {
                    $orders[] = $listaCampos[$sort->field] . ' ' . $sort->dir;
                }

                if (count($orders) > 0) {
                    $sql->order(implode(', ', $orders));
                } else {
                    $sql->order($order);
                }
            } else {
                $sql->order($order);
            }
        } else {
            $sql->order($order);
        }

        $sql->prepare();

        $TotalRegistros = count($sql->fetchAll());

        if (!$esReporte) {
            if ($params != '' && is_array($params)) {
                if (is_object($params[0])) {
                    $sql->limit($params[0]->skip, $params[0]->pageSize);
                }
            }
        }

        $sql->prepare();

        return ['rs' => $sql->fetchAll(), 'total' => $TotalRegistros];
    }
}
