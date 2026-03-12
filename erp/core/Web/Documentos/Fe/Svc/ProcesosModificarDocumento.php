<?php

class Documentos_Fe_Svc_ProcesosModificarDocumento
{
    public function actualizarDocumentoNuevo()
    {
        header('Content-Type: application/json');
        
         if($_POST['RD_iptBloqueo']){
			if($_POST['RD_iptObservacion'] == ''){
				$error['RD_iptObservacion'] = 'Ingrese la Observación.';
			}
		}

        if ($_POST['RD_iptIdFondoDetalle'] != '') { // VIA FONDOS
            if ($_POST['RD_iptTipoDocumento'] == ID_TIPO_DOC_FACTURA_ELECTRONICA) {
                if ($_POST['RD_iptContiene'] == 0) {
                    $error['RD_iptContiene'] = 'Seleccione una opcion';
                }
            } elseif ($_POST['RD_iptTipoDocumento'] == ID_TIPO_DOC_FACTURA_MANUAL) {
                if ($_POST['RD_iptFechaVencimiento'] == '') {
                    $error['RD_iptFechaVencimiento'] = 'Ingrese fecha de vencimiento';
                }
                if ($_POST['RD_iptImporte'] == '') {
                    $error['RD_iptImporte'] = 'Ingrese un importe';
                }
                if ($_POST['RD_iptContiene'] == 0) {
                    $error['RD_iptContiene'] = 'Seleccione una opción';
                }
                if ($_POST['RD_iptEmpresa'] != 0 && $_POST['RD_iptNumeroIdentidadRemitente'] != '') {
                    $tblEmpresa = new Empresas_Ds_Empresa();
                    $rsEmpresa = $tblEmpresa->getEmpresaRuc($_POST['RD_iptNumeroIdentidadRemitente']);

                    if ($rsEmpresa) {
                        if ($rsEmpresa['emp_id'] == $_POST['RD_iptEmpresa']) {
                            $error['RD_iptNumeroIdentidadRemitente'] = 'No puede ser la misma empresa';
                        }
                    }
                }
            } elseif ($_POST['RD_iptTipoDocumento'] == ID_TIPO_DOC_FACTURA_POR_REGULARIZAR) {
                if ($_POST['RD_iptImporte'] == '') {
                    $error['RD_iptImporte'] = 'Ingrese el importe';
                }
            } elseif ($_POST['RD_iptTipoDocumento'] == ID_TIPO_DOC_PLANILLA_MOVILIDAD) {
                if ($_POST['RD_iptImporte'] == '') {
                    $error['RD_iptImporte'] = 'Ingrese el importe';
                }
            } elseif ($_POST['RD_iptTipoDocumento'] == ID_TIPO_DOC_RECIBO_HONORARIO_ELECTRONICO) {
                if ($_POST['RD_iptFechaVencimiento'] == '') {
                    $error['RD_iptFechaVencimiento'] = 'Ingrese la fecha de vencimiento';
                }
                if ($_POST['RD_iptReferencia'] == '') {
                    $error['RD_iptReferencia'] = 'Ingrese una referencia';
                }
            } elseif ($_POST['RD_iptTipoDocumento'] == ID_TIPO_DOC_FACTURA_NO_DOMICILIADA || $_POST['RD_iptTipoDocumento'] == ID_TIPO_DOC_OTRO_DOCUMENTO) {
                if ($_POST['RD_iptNombreRemitente'] == '') {
                    $error['RD_iptNombreRemitente'] = 'Ingrese el nombre del remitente';
                }
                if ($_POST['RD_iptNumeroDocumento'] == '') {
                    $error['RD_iptNumeroDocumento'] = 'Ingrese el número de documento';
                }
                if ($_POST['RD_iptFechaEmision'] == '') {
                    $error['RD_iptFechaEmision'] = 'Ingrese fecha de emision';
                }
                if ($_POST['RD_iptFechaVencimiento'] == '') {
                    $error['RD_iptFechaVencimiento'] = 'Ingrese fecha de vencimiento';
                }
                if ($_POST['RD_iptImporte'] == '') {
                    $error['RD_iptImporte'] = 'Ingrese un importe';
                }
                if ($_POST['RD_iptEmpresa'] != 0 && $_POST['RD_iptNumeroIdentidadRemitente'] != '') {
                    $tblEmpresa = new Empresas_Ds_Empresa();
                    $rsEmpresa = $tblEmpresa->getEmpresaRuc($_POST['RD_iptNumeroIdentidadRemitente']);

                    if ($rsEmpresa) {
                        if ($rsEmpresa['emp_id'] == $_POST['RD_iptEmpresa']) {
                            $error['RD_iptNumeroIdentidadRemitente'] = 'No puede ser la misma empresa';
                        }
                    }
                }
            } elseif ($_POST['RD_iptTipoDocumento'] == ID_TIPO_DOC_PLANILLA || $_POST['RD_iptTipoDocumento'] == ID_TIPO_DOC_TRIBUTO) {
                if ($_POST['RD_iptTipoMotivo'] == 0) {
                    $error['RD_iptTipoMotivo'] = 'Seleccione un motivo';
                }
                if ($_POST['RD_iptReferencia'] == '') {
                    $error['RD_iptReferencia'] = 'Ingrese la referencia';
                }
                if ($_POST['RD_iptFechaEmision'] == '') {
                    $error['RD_iptFechaEmision'] = 'Ingrese fecha de emision';
                }
                if ($_POST['RD_iptFechaVencimiento'] == '') {
                    $error['RD_iptFechaVencimiento'] = 'Ingrese fecha de vencimiento';
                }
                if ($_POST['RD_iptImporte'] == '') {
                    $error['RD_iptImporte'] = 'Ingrese un importe';
                }
            } elseif ($_POST['RD_iptTipoDocumento'] == ID_TIPO_DOC_COMPROBANTE_PAGO_BANCARIO) {
                if ($_POST['RD_iptCodigoCdaDocumento'] == '') {
                    $error['RD_iptCodigoCdaDocumento'] = 'Ingrese el numero de codigo CDA';
                }
                if ($_POST['RD_iptFechaEmision'] == '') {
                    $error['RD_iptFechaEmision'] = 'Ingrese fecha de emision';
                }
                if ($_POST['RD_iptFechaVencimiento'] == '') {
                    $error['RD_iptFechaVencimiento'] = 'Ingrese fecha de vencimiento';
                }
                if ($_POST['RD_iptReferencia'] == '') {
                    $error['RD_iptReferencia'] = 'Ingrese la referencia';
                }
                if ($_POST['RD_iptImporte'] == '') {
                    $error['RD_iptImporte'] = 'Ingrese un importe';
                }
            } else {
                print_r('Error en el tipo de documento');
                exit();
            }
        } else { // VIA DOCUMENTOS
            if ($_POST['RD_iptEmpresaArea'] == 0) {
                $error['RD_iptEmpresaArea'] = 'Seleccione un area';
            }
            if ($_POST['RD_iptLocalidad'] == 0) {
                $error['RD_iptLocalidad'] = 'Seleccione una localidad';
            }
            if ($_POST['RD_iptTipoDocumento'] == ID_TIPO_DOC_FACTURA_ELECTRONICA) {
                if ($_POST['RD_iptTipoPago'] == 0) {
                    $error['RD_iptTipoPago'] = 'Ingrese un tipo de pago';
                }
                if ($_POST['RD_iptFormaPago'] == 0) {
                    $error['RD_iptFormaPago'] = 'Ingrese una forma de pago';
                }
                if ($_POST['RD_iptContiene'] == 0) {
                    $error['RD_iptContiene'] = 'Ingrese el dato';
                }
            } elseif ($_POST['RD_iptTipoDocumento'] == ID_TIPO_DOC_FACTURA_MANUAL) {
                if ($_POST['RD_iptEmpresa'] == 0) {
                    $error['RD_iptEmpresa'] = 'Seleccione la empresa';
                }
                if ($_POST['RD_iptNumeroIdentidadRemitente'] == '') {
                    $error['RD_iptNumeroIdentidadRemitente'] = 'Ingrese el numero de indentidad del remitente';
                }
                if ($_POST['RD_iptNombreRemitente'] == '') {
                    $error['RD_iptNombreRemitente'] = 'Ingrese el nombre del remitente';
                }
                if ($_POST['RD_iptDireccionRemitente'] == '') {
                    $error['RD_iptDireccionRemitente'] = 'Ingrese dirección del remitente';
                }
                if ($_POST['RD_iptEstadoRemitente'] == '') {
                    $error['RD_iptEstadoRemitente'] = 'Ingrese el estado del remitente';
                }
                if ($_POST['RD_iptCondicionRemitente'] == '') {
                    $error['RD_iptCondicionRemitente'] = 'Ingrese la condición del remitente';
                }
                if ($_POST['RD_iptSerieDocumento'] == '') {
                    $error['RD_iptSerieDocumento'] = 'Ingrese la serie del documento';
                }
                if ($_POST['RD_iptNumeroDocumento'] == '') {
                    $error['RD_iptNumeroDocumento'] = 'Ingrese el número de documento';
                }
                if ($_POST['RD_iptFechaEmision'] == '') {
                    $error['RD_iptFechaEmision'] = 'Ingrese fecha de emision';
                }
                if ($_POST['RD_iptFechaVencimiento'] == '') {
                    $error['RD_iptFechaVencimiento'] = 'Ingrese fecha de vencimiento';
                }
                if ($_POST['RD_iptTipoMoneda'] == 0) {
                    $error['RD_iptTipoMoneda'] = 'Seleccione una tipo de moneda';
                }
                if ($_POST['RD_iptImporte'] == '') {
                    $error['RD_iptImporte'] = 'Ingrese un importe';
                }
                if ($_POST['RD_iptTipoPago'] == 0) {
                    $error['RD_iptTipoPago'] = 'Seleccione un tipo de pago';
                }
                if ($_POST['RD_iptFormaPago'] == 0) {
                    $error['RD_iptFormaPago'] = 'Seleccione una forma de pago';
                }
                if ($_POST['RD_iptContiene'] == 0) {
                    $error['RD_iptContiene'] = 'Seleccione una opción';
                }
                if ($_POST['RD_iptEmpresa'] != 0 && $_POST['RD_iptNumeroIdentidadRemitente'] != '') {
                    $tblEmpresa = new Empresas_Ds_Empresa();

                    $rsEmpresa = $tblEmpresa->getEmpresaRuc($_POST['RD_iptNumeroIdentidadRemitente']);

                    if ($rsEmpresa) {
                        if ($rsEmpresa['emp_id'] == $_POST['RD_iptEmpresa']) {
                            $error['RD_iptNumeroIdentidadRemitente'] = 'No puede ser la misma empresa';
                        }
                    }
                }
            } elseif ($_POST['RD_iptTipoDocumento'] == ID_TIPO_DOC_FACTURA_POR_REGULARIZAR) {
                if ($_POST['RD_iptEmpresa'] == 0) {
                    $error['RD_iptEmpresa'] = 'Seleccione la empresa';
                }
                if ($_POST['RD_iptNumeroIdentidadRemitente'] == '') {
                    $error['RD_iptNumeroIdentidadRemitente'] = 'Ingrese el numero de indentidad del remitente';
                }
                if ($_POST['RD_iptNombreRemitente'] == '') {
                    $error['RD_iptNombreRemitente'] = 'Ingrese el nombre del remitente';
                }
                if ($_POST['RD_iptDireccionRemitente'] == '') {
                    $error['RD_iptDireccionRemitente'] = 'Ingrese dirección del remitente';
                }
                if ($_POST['RD_iptEstadoRemitente'] == '') {
                    $error['RD_iptEstadoRemitente'] = 'Ingrese el estado del remitente';
                }
                if ($_POST['RD_iptCondicionRemitente'] == '') {
                    $error['RD_iptCondicionRemitente'] = 'Ingrese la condición del remitente';
                }
                if ($_POST['RD_iptImporte'] == '') {
                    $error['RD_iptImporte'] = 'Ingrese un importe';
                }
                if ($_POST['RD_iptTipoMoneda'] == 0) {
                    $error['RD_iptTipoMoneda'] = 'Seleccione una tipo de moneda';
                }
                if ($_POST['RD_iptTipoPago'] == 0) {
                    $error['RD_iptTipoPago'] = 'Seleccione un tipo de pago';
                }
                if ($_POST['RD_iptFormaPago'] == 0) {
                    $error['RD_iptFormaPago'] = 'Seleccione una forma de pago';
                }

                if ($_POST['RD_iptEmpresa'] != 0 && $_POST['RD_iptNumeroIdentidadRemitente'] != '') {
                    $tblEmpresa = new Empresas_Ds_Empresa();

                    $rsEmpresa = $tblEmpresa->getEmpresaRuc($_POST['RD_iptNumeroIdentidadRemitente']);

                    if ($rsEmpresa) {
                        if ($rsEmpresa['emp_id'] == $_POST['RD_iptEmpresa']) {
                            $error['RD_iptNumeroIdentidadRemitente'] = 'No puede ser la misma empresa';
                        }
                    }
                }
            } elseif (
                $_POST['RD_iptTipoDocumento'] == ID_TIPO_DOC_RECIBO_INTERNET || $_POST['RD_iptTipoDocumento'] == ID_TIPO_DOC_RECIBO_LUZ ||
                $_POST['RD_iptTipoDocumento'] == ID_TIPO_DOC_RECIBO_AGUA || $_POST['RD_iptTipoDocumento'] == ID_TIPO_DOC_RECIBO_GAS ||
                $_POST['RD_iptTipoDocumento'] == ID_TIPO_DOC_RECIBO_TELEFONIA || $_POST['RD_iptTipoDocumento'] == ID_TIPO_DOC_OTRO_SERVICIO_PUBLICO
            ) {
                if ($_POST['RD_iptEmpresa'] == 0) {
                    $error['RD_iptEmpresa'] = 'Seleccione la empresa';
                }
                if ($_POST['RD_iptNumeroIdentidadRemitente'] == '') {
                    $error['RD_iptNumeroIdentidadRemitente'] = 'Ingrese el numero de indentidad del remitente';
                }
                if ($_POST['RD_iptNumeroSuministroDocumento'] == '') {
                    $error['RD_iptNumeroSuministroDocumento'] = 'Ingrese el numero de suministro';
                }
                if ($_POST['RD_iptNumeroReciboDocumento'] == '') {
                    $error['RD_iptNumeroReciboDocumento'] = 'Ingrese el numero de recibo';
                }
                if ($_POST['RD_iptFechaEmision'] == '') {
                    $error['RD_iptFechaEmision'] = 'Ingrese fecha de emision';
                }
                if ($_POST['RD_iptFechaVencimiento'] == '') {
                    $error['RD_iptFechaVencimiento'] = 'Ingrese fecha de vencimiento';
                }
                if ($_POST['RD_ipPeriodoFacturacionDocumento'] == '') {
                    $error['RD_ipPeriodoFacturacionDocumento'] = 'Ingrese el periodo de facturacion';
                }
                if ($_POST['RD_iptReferencia'] == '') {
                    $error['RD_iptReferencia'] = 'Ingrese una referencia';
                }
                if ($_POST['RD_iptTipoMoneda'] == 0) {
                    $error['RD_iptTipoMoneda'] = 'Seleccione una tipo de moneda';
                }
                if ($_POST['RD_iptImporte'] == '') {
                    $error['RD_iptImporte'] = 'Ingrese un importe';
                }
                if ($_POST['RD_iptTipoPago'] == 0) {
                    $error['RD_iptTipoPago'] = 'Seleccione un tipo de pago';
                }
                if ($_POST['RD_iptFormaPago'] == 0) {
                    $error['RD_iptFormaPago'] = 'Seleccione una forma de pago';
                }
                if ($_POST['RD_iptEmpresa'] != 0 && $_POST['RD_iptNumeroIdentidadRemitente'] != '') {
                    $tblEmpresa = new Empresas_Ds_Empresa();
                    $rsEmpresa = $tblEmpresa->getEmpresaRuc($_POST['RD_iptNumeroIdentidadRemitente']);

                    if ($rsEmpresa) {
                        if ($rsEmpresa['emp_id'] == $_POST['RD_iptEmpresa']) {
                            $error['RD_iptNumeroIdentidadRemitente'] = 'No puede ser la misma empresa';
                        }
                    }
                }
            } elseif ($_POST['RD_iptTipoDocumento'] == ID_TIPO_DOC_RECIBO_HONORARIO_ELECTRONICO) {
                if ($_POST['RD_iptTipoPago'] == 0) {
                    $error['RD_iptTipoPago'] = 'Seleccione un tipo de pago';
                }
                if ($_POST['RD_iptFormaPago'] == 0) {
                    $error['RD_iptFormaPago'] = 'Seleccione una forma de pago';
                }
            } elseif ($_POST['RD_iptTipoDocumento'] == ID_TIPO_DOC_FACTURA_NO_DOMICILIADA || $_POST['RD_iptTipoDocumento'] == ID_TIPO_DOC_OTRO_DOCUMENTO) {
                if ($_POST['RD_iptEmpresa'] == 0) {
                    $error['RD_iptEmpresa'] = 'Seleccione la empresa';
                }
                if ($_POST['RD_iptNombreRemitente'] == '') {
                    $error['RD_iptNombreRemitente'] = 'Ingrese el nombre del remitente';
                }
                if ($_POST['RD_iptNumeroDocumento'] == '') {
                    $error['RD_iptNumeroDocumento'] = 'Ingrese el número de documento';
                }
                if ($_POST['RD_iptFechaEmision'] == '') {
                    $error['RD_iptFechaEmision'] = 'Ingrese fecha de emision';
                }
                if ($_POST['RD_iptFechaVencimiento'] == '') {
                    $error['RD_iptFechaVencimiento'] = 'Ingrese fecha de vencimiento';
                }
                if ($_POST['RD_iptTipoMoneda'] == 0) {
                    $error['RD_iptTipoMoneda'] = 'Seleccione una tipo de moneda';
                }
                if ($_POST['RD_iptImporte'] == '') {
                    $error['RD_iptImporte'] = 'Ingrese un importe';
                }
                if ($_POST['RD_iptTipoPago'] == 0) {
                    $error['RD_iptTipoPago'] = 'Seleccione un tipo de pago';
                }
                if ($_POST['RD_iptFormaPago'] == 0) {
                    $error['RD_iptFormaPago'] = 'Seleccione una forma de pago';
                }
                if ($_POST['RD_iptEmpresa'] != 0 && $_POST['RD_iptNumeroIdentidadRemitente'] != '') {
                    $tblEmpresa = new Empresas_Ds_Empresa();
                    $rsEmpresa = $tblEmpresa->getEmpresaRuc($_POST['RD_iptNumeroIdentidadRemitente']);

                    if ($rsEmpresa) {
                        if ($rsEmpresa['emp_id'] == $_POST['RD_iptEmpresa']) {
                            $error['RD_iptNumeroIdentidadRemitente'] = 'No puede ser la misma empresa';
                        }
                    }
                }
            } elseif ($_POST['RD_iptTipoDocumento'] == ID_TIPO_DOC_PLANILLA || $_POST['RD_iptTipoDocumento'] == ID_TIPO_DOC_TRIBUTO) {
                if ($_POST['RD_iptEmpresa'] == 0) {
                    $error['RD_iptEmpresa'] = 'Seleccione la empresa';
                }
                if ($_POST['RD_iptTipoMotivo'] == 0) {
                    $error['RD_iptTipoMotivo'] = 'Seleccione un motivo';
                }
                if ($_POST['RD_iptReferencia'] == '') {
                    $error['RD_iptReferencia'] = 'Ingrese la referencia';
                }
                if ($_POST['RD_iptFechaEmision'] == '') {
                    $error['RD_iptFechaEmision'] = 'Ingrese fecha de emision';
                }
                if ($_POST['RD_iptFechaVencimiento'] == '') {
                    $error['RD_iptFechaVencimiento'] = 'Ingrese fecha de vencimiento';
                }
                if ($_POST['RD_iptTipoMoneda'] == 0) {
                    $error['RD_iptTipoMoneda'] = 'Seleccione una tipo de moneda';
                }
                if ($_POST['RD_iptImporte'] == '') {
                    $error['RD_iptImporte'] = 'Ingrese un importe';
                }
                if ($_POST['RD_iptTipoPago'] == 0) {
                    $error['RD_iptTipoPago'] = 'Seleccione un tipo de pago';
                }
                if ($_POST['RD_iptFormaPago'] == 0) {
                    $error['RD_iptFormaPago'] = 'Seleccione una forma de pago';
                }
                if ($_POST['RD_iptEmpresa'] != 0 && $_POST['RD_iptNumeroIdentidadRemitente'] != '') {
                    $tblEmpresa = new Empresas_Ds_Empresa();
                    $rsEmpresa = $tblEmpresa->getEmpresaRuc($_POST['RD_iptNumeroIdentidadRemitente']);

                    if ($rsEmpresa) {
                        if ($rsEmpresa['emp_id'] == $_POST['RD_iptEmpresa']) {
                            $error['RD_iptNumeroIdentidadRemitente'] = 'No puede ser la misma empresa';
                        }
                    }
                }
            } elseif ($_POST['RD_iptTipoDocumento'] == ID_TIPO_DOC_PLANILLA_MOVILIDAD) {
                if ($_POST['RD_iptEmpresa'] == 0) {
                    $error['RD_iptEmpresa'] = 'Seleccione la empresa';
                }
                if ($_POST['RD_iptTipoMoneda'] == 0) {
                    $error['RD_iptTipoMoneda'] = 'Seleccione una tipo de moneda';
                }
                if ($_POST['RD_iptImporte'] == '') {
                    $error['RD_iptImporte'] = 'Ingrese un importe';
                }
                if ($_POST['RD_iptTipoPago'] == 0) {
                    $error['RD_iptTipoPago'] = 'Seleccione un tipo de pago';
                }
                if ($_POST['RD_iptFormaPago'] == 0) {
                    $error['RD_iptFormaPago'] = 'Seleccione una forma de pago';
                }
            }

            /** Validación de semana de programación **/
            if ($_POST['RD_iptIdFondoDetalle'] != '') // VIA FONDOS
            {
                $time = time();
                $rsDias = array("domingo", "lunes", "martes", "miércoles", "jueves", "viernes", "sábado");
                $dia = $rsDias[date("w")]; // Variable que almacena el día actual en el servidor
                $hora = date("H:i:s", $time); // Variable que almacena la hora actual en el servidor

                if ($dia == 'sábado') {
                    if ($hora >= '18:00:00') {
                        $error['error_semana_programacion'] = 'Solo se puede adjuntar documentos hasta antes del sabado a las 6:00 PM. Intente la otra semana.';
                    }
                } elseif ($dia == 'domingo') {
                    $error['error_semana_programacion'] = 'Solo se puede adjuntar documentos hasta antes del sabado a las 6:00 PM. Intente la otra semana.';
                }
            }
        }

        if (count($error) > 0) {
            echo json_encode(['status' => 1, 'error' => $error]);
            exit();
        }
        
        $tblOrdenPago = new Documentos_Ds_DcnDocumentoOrdenPago();
        
        $idOrdenDocumento = $tblOrdenPago->getRow(['op_dcu_id' => $_POST['RD_iptIdDocumento']]);

        $tblDcnDocumento = new Documentos_Ds_DcnDocumento();

        if ($_POST['RD_iptIdFondoDetalle'] != '') { // VIA FONDOS
            if ($_POST['RD_iptTipoDocumento'] == ID_TIPO_DOC_FACTURA_ELECTRONICA) {
                $fechaVencimiento = DateTime::createFromFormat('d/m/Y', $_POST['RD_iptFechaVencimiento']);

                $dataDocumentoUpdate = [
                    'dcu_fecha_vencimiento' => $fechaVencimiento->format('Y-m-d'),
                    'dcu_contiene'          => $_POST['RD_iptContiene'],
                    'dcu_observacion'       => $_POST['RD_iptObservacion']
                ];

                $tblDcnDocumento->update($dataDocumentoUpdate, ['conditions' => 'dcu_id = ?', 'bind' => [$_POST['RD_iptIdDocumento']]]);

                // Registro sucesos
                global $scs;

                $scs->registrarSuceso(PROC_DOCUMENTO, $_POST['RD_iptIdDocumento'], HITO_DOCUMENTO_EDITADO, $_SESSION[FE_USER_SESSION]['__persona_empresa']['emp_id'], $_SESSION[FE_USER_SESSION]['__persona_empresa_area']['ema_id']);

                if ($_POST['RD_iptCodigoEstadoDocumento'] != '') {
                    $dataDocumentoSunat = [
                        'dcs_consulta_xml_code'         => $_POST['RD_iptCodigoEstadoDocumento'],
                        'dcs_consulta_xml_description'  => $_POST['RD_iptEstadoDocumento']
                    ];

                    $tblDcnDocumentoSunat = new Documentos_Ds_DcnDocumentoSunat();
                    $tblDcnDocumentoSunat->update($dataDocumentoSunat, ['conditions' => 'dcs_dcu_id = ?', 'bind' => [$_POST['RD_iptIdDocumento']]]);
                }

                $response = ['status' => 2];
                echo json_encode($response);
                exit();
            } elseif ($_POST['RD_iptTipoDocumento'] == ID_TIPO_DOC_FACTURA_MANUAL) {
                $fechaEmision = DateTime::createFromFormat('d/m/Y', $_POST['RD_iptFechaEmision']);
                $fechaVencimiento = DateTime::createFromFormat('d/m/Y', $_POST['RD_iptFechaVencimiento']);

                $dataDocumentoUpdate = [
                    'dcu_rte_numero'        => $_POST['RD_iptNumeroIdentidadRemitente'],
                    'dcu_rte_nombre'        => $_POST['RD_iptNombreRemitente'],
                    'dcu_rte_direccion'     => $_POST['RD_iptDireccionRemitente'],
                    'dcu_rte_estado'        => $_POST['RD_iptEstadoRemitente'],
                    'dcu_rte_condicion'     => $_POST['RD_iptCondicionRemitente'],
                    'dcu_serie'             => $_POST['RD_iptSerieDocumento'],
                    'dcu_numero'            => $_POST['RD_iptNumeroDocumento'],
                    'dcu_serie_numero'      => $_POST['RD_iptSerieDocumento'] . '-' . $_POST['RD_iptNumeroDocumento'],
                    'dcu_fecha_emision'     => $fechaEmision->format('Y-m-d'),
                    'dcu_hora_emision'      => $fechaEmision->format('H:i:s'),
                    'dcu_fecha_vencimiento' => $fechaVencimiento->format('Y-m-d'),
                    'dcu_importe'           => $_POST['RD_iptImporte'],
                    'dcu_importe_neto'      => $_POST['RD_iptImporte'],
                    'dcu_importe_aplicable' => $_POST['RD_iptImporte'],
                    'dcu_contiene'          => $_POST['RD_iptContiene']
                ];
                
                if($_POST['RD_iptBloqueo'])
				{
					$dataDocumentoUpdate['dcu_bloqueo'] = 1;
				}else{
					$dataDocumentoUpdate['dcu_bloqueo'] = 0;
				}

                $tblDcnDocumento->update($dataDocumentoUpdate, ['conditions' => 'dcu_id = ?', 'bind' => [$_POST['RD_iptIdDocumento']]]);

                // Registro sucesos
                global $scs;

                $scs->registrarSuceso(PROC_DOCUMENTO, $_POST['RD_iptIdDocumento'], HITO_DOCUMENTO_EDITADO, $_SESSION[FE_USER_SESSION]['__persona_empresa']['emp_id'], $_SESSION[FE_USER_SESSION]['__persona_empresa_area']['ema_id']);

                $response = ['status' => 2];
                echo json_encode($response);
                exit();
            } elseif ($_POST['RD_iptTipoDocumento'] == ID_TIPO_DOC_FACTURA_POR_REGULARIZAR) {
            	
                $dataDocumentoUpdate =     [
                    'dcu_rte_numero'         => $_POST['RD_iptNumeroIdentidadRemitente'],
                    'dcu_rte_nombre'         => $_POST['RD_iptNombreRemitente'],
                    'dcu_rte_direccion'     => $_POST['RD_iptDireccionRemitente'],
                    'dcu_rte_estado'         => $_POST['RD_iptEstadoRemitente'],
                    'dcu_rte_condicion'     => $_POST['RD_iptCondicionRemitente'],
                    'dcu_importe'             => $_POST['RD_iptImporte'],
                    'dcu_importe_neto'         => $_POST['RD_iptImporte'],
                    'dcu_importe_aplicable'    => $_POST['RD_iptImporte'],
                    'dcu_observacion'         => $_POST['RD_iptObservacion']
                ];
                
                if($_POST['RD_iptBloqueo'])
				{
					$dataDocumentoUpdate['dcu_bloqueo'] = 1;
				}else{
					$dataDocumentoUpdate['dcu_bloqueo'] = 0;
				}

                $tblDcnDocumento->update($dataDocumentoUpdate, ['conditions' => 'dcu_id = ?', 'bind' => [$_POST['RD_iptIdDocumento']]]);

                // Registro sucesos
                global $scs;

                $scs->registrarSuceso(PROC_DOCUMENTO, $_POST['RD_iptIdDocumento'], HITO_DOCUMENTO_EDITADO, $_SESSION[FE_USER_SESSION]['__persona_empresa']['emp_id'], $_SESSION[FE_USER_SESSION]['__persona_empresa_area']['ema_id']);

                $response = ['status' => 2];
                echo json_encode($response);
                exit();
            } elseif ($_POST['RD_iptTipoDocumento'] == ID_TIPO_DOC_PLANILLA || $_POST['RD_iptTipoDocumento'] == ID_TIPO_DOC_TRIBUTO) {
                $fechaEmision = DateTime::createFromFormat('d/m/Y', $_POST['RD_iptFechaEmision']);
                $fechaVencimiento = DateTime::createFromFormat('d/m/Y', $_POST['RD_iptFechaVencimiento']);

                $dataDocumentoUpdate =     [
                    'dcu_dtm_id'                => $_POST['RD_iptTipoMotivo'],
                    'dcu_fecha_emision'         => $fechaEmision->format('Y-m-d'),
                    'dcu_hora_emision'            => $fechaEmision->format('H:i:s'),
                    'dcu_fecha_vencimiento'        => $fechaVencimiento->format('Y-m-d'),
                    'dcu_referencia'            => $_POST['RD_iptReferencia'],
                    'dcu_importe'                => $_POST['RD_iptImporte'],
                    'dcu_importe_neto'            => $_POST['RD_iptImporte'],
                    'dcu_importe_aplicable'        => $_POST['RD_iptImporte'],
                    'dcu_observacion'             => $_POST['RD_iptObservacion']
                ];
                
                if($_POST['RD_iptBloqueo'])
				{
					$dataDocumentoUpdate['dcu_bloqueo'] = 1;
				}else{
					$dataDocumentoUpdate['dcu_bloqueo'] = 0;
				}

                $tblDcnDocumento->update($dataDocumentoUpdate, ['conditions' => 'dcu_id = ?', 'bind' => [$_POST['RD_iptIdDocumento']]]);

                // Registro sucesos
                global $scs;

                $scs->registrarSuceso(PROC_DOCUMENTO, $_POST['RD_iptIdDocumento'], HITO_DOCUMENTO_EDITADO, $_SESSION[FE_USER_SESSION]['__persona_empresa']['emp_id'], $_SESSION[FE_USER_SESSION]['__persona_empresa_area']['ema_id']);

                $response = ['status' => 2];
                echo json_encode($response);
                exit();
            } else {
                print_r('Error en el tipo de documento');
                exit();
            }
        } else { // VIA DOCUMENTOS
            if ($_POST['RD_iptTipoDocumento'] == ID_TIPO_DOC_FACTURA_ELECTRONICA) {
                $fechaVencimiento = DateTime::createFromFormat('d/m/Y', $_POST['RD_iptFechaVencimiento']);

                $dataDocumentoUpdate = [
                    'dcu_ema_id'            => $_POST['RD_iptEmpresaArea'],
                    'dcu_loc_id'            => $_POST['RD_iptLocalidad'],
                    'dcu_fecha_vencimiento' => $fechaVencimiento->format('Y-m-d'),
                    'dcu_dtp_id'            => $_POST['RD_iptTipoPago'],
                    'dcu_dfp_id'            => $_POST['RD_iptFormaPago'],
                    'dcu_pdi_id' 			=> $_POST['RD_iptPeriodoSemana'],
                    'dcu_contiene'          => $_POST['RD_iptContiene'],
                    'dcu_observacion'       => $_POST['RD_iptObservacion']
                ];


                
                if($_POST['RD_iptBloqueo'])
				{
					$dataDocumentoUpdate['dcu_bloqueo'] = 1;
				}else{
					$dataDocumentoUpdate['dcu_bloqueo'] = 0;
				}
				
				$rsDocumentoAnt  = $tblDcnDocumento->getRow(['dcu_id' => $_POST['RD_iptIdDocumento']]);
				
                $tblDcnDocumento->update($dataDocumentoUpdate, ['conditions' => 'dcu_id = ?', 'bind' => [$_POST['RD_iptIdDocumento']]]);

                // Registro sucesos
                global $scs;

                $scs->registrarSuceso(PROC_DOCUMENTO, $_POST['RD_iptIdDocumento'], HITO_DOCUMENTO_EDITADO, $_SESSION[FE_USER_SESSION]['__persona_empresa']['emp_id'], $_SESSION[FE_USER_SESSION]['__persona_empresa_area']['ema_id']);
                
                $tblDcnDocumentoAccion = new Documentos_Ds_DcnDocumentoOrdenPagoAccion();
                $fechaRegistro = new DateTime();
                
                $datosDocumentoAccion = [
                	'opa_op_id'             => $idOrdenDocumento['op_id'],
                	'opa_usu_id'            => $_SESSION[FE_USER_SESSION]['usu_id'],
                	'opa_fecha_registro'    => $fechaRegistro->format('Y-m-d'),
                	'opa_hora_registro'     => $fechaRegistro->format('H:i:s')
                ];
                
            	if($_POST['RD_iptBloqueo'])
				{
                	
                	$datosDocumentoAccion['opa_tipo'] = DCN_DOCUMENTO_ESTADO_ID_BLOQUEO;
                	
				}else{
					
					$datosDocumentoAccion['opa_tipo'] = DCN_DOCUMENTO_ESTADO_ID_DESBLOQUEO;
					
				}
				
				if($rsDocumentoAnt['dcu_bloqueo'] != $dataDocumentoUpdate['dcu_bloqueo']){
					
					
				$update = $tblDcnDocumentoAccion->insert($datosDocumentoAccion);
					
				}
				
				
					
				if ($_POST['RD_iptCodigoEstadoDocumento'] != '') {
                    $dataDocumentoSunat = [
                        'dcs_consulta_xml_code'         => $_POST['RD_iptCodigoEstadoDocumento'],
                        'dcs_consulta_xml_description'  => $_POST['RD_iptEstadoDocumento']
                    ];

                    $tblDcnDocumentoSunat = new Documentos_Ds_DcnDocumentoSunat();
                    $tblDcnDocumentoSunat->update($dataDocumentoSunat, ['conditions' => 'dcs_dcu_id = ?', 'bind' => [$_POST['RD_iptIdDocumento']]]);
                }

                $response = ['status' => 2];
                echo json_encode($response);
                exit();
            } elseif ($_POST['RD_iptTipoDocumento'] == ID_TIPO_DOC_FACTURA_MANUAL) {
                $fechaEmision = DateTime::createFromFormat('d/m/Y', $_POST['RD_iptFechaEmision']);
                $fechaVencimiento = DateTime::createFromFormat('d/m/Y', $_POST['RD_iptFechaVencimiento']);

                $dataDocumentoUpdate = [
                    'dcu_rte_numero'        => $_POST['RD_iptNumeroIdentidadRemitente'],
                    'dcu_rte_nombre'        => $_POST['RD_iptNombreRemitente'],
                    'dcu_rte_direccion'     => $_POST['RD_iptDireccionRemitente'],
                    'dcu_rte_estado'        => $_POST['RD_iptEstadoRemitente'],
                    'dcu_rte_condicion'     => $_POST['RD_iptCondicionRemitente'],
                    'dcu_ema_id'            => $_POST['RD_iptEmpresaArea'],
                    'dcu_loc_id'            => $_POST['RD_iptLocalidad'],
                    'dcu_serie'             => $_POST['RD_iptSerieDocumento'],
                    'dcu_numero'            => $_POST['RD_iptNumeroDocumento'],
                    'dcu_serie_numero'      => $_POST['RD_iptSerieDocumento'] . '-' . $_POST['RD_iptNumeroDocumento'],
                    'dcu_fecha_emision'     => $fechaEmision->format('Y-m-d'),
                    'dcu_hora_emision'      => $fechaEmision->format('H:i:s'),
                    'dcu_fecha_vencimiento' => $fechaVencimiento->format('Y-m-d'),
                    'dcu_tim_id'            => $_POST['RD_iptTipoMoneda'],
                    'dcu_importe'           => $_POST['RD_iptImporte'],
                    'dcu_importe_neto'      => $_POST['RD_iptImporte'],
                    'dcu_importe_aplicable' => $_POST['RD_iptImporte'],
                    'dcu_dtp_id'            => $_POST['RD_iptTipoPago'],
                    'dcu_dfp_id'            => $_POST['RD_iptFormaPago'],
                    //'dcu_pdi_id' 			=> $_POST['RD_iptPeriodoSemana'],
                    'dcu_contiene'          => $_POST['RD_iptContiene'],
                    'dcu_observacion'       => $_POST['RD_iptObservacion']
                ];
                
                if($_POST['RD_iptBloqueo'])
				{
					$dataDocumentoUpdate['dcu_bloqueo'] = 1;
				}else{
					$dataDocumentoUpdate['dcu_bloqueo'] = 0;
				}

                //AGREGADO para la edicion de improte de un documento
                $rsDcnDocumento = $tblDcnDocumento->getRow(['dcu_id' => $_POST['RD_iptIdDocumento']]);

                if ($rsDcnDocumento['dcu_version'] == 2) {
                    $nuevoImporte = $_POST['RD_iptImporte'];
                    $cantidadOrden = 0;
                    $tblOrdenPago = new Documentos_Ds_DcnDocumentoOrdenPago();
                    $rsData = $tblOrdenPago->getRow(['op_dcu_id' => $_POST['RD_iptIdDocumento']]);
                    $rsdato =  (new Select())->from(['dop' => TBL_DCN_DOCUMENTO_ORDEN_PAGO])
                        ->where('dop.op_dcu_id = ' . $_POST['RD_iptIdDocumento'] . '')
                        ->order('dop.op_estado desc')
                        ->fetchAll();

                    foreach ($rsdato as $item) {
                        if ($item->op_estado != DCN_ORDEN_ESTADO_ID_ANULADO && $item->op_eliminado != 1) {
                            $cantidadOrden++;
                        }
                    }

                    if ($cantidadOrden == 1) {
                        foreach ($rsdato as $item) {
                            (new R())->update(TBL_DCN_DOCUMENTO_ORDEN_PAGO, ['op_importe_total' => $nuevoImporte, 'op_importe' => $nuevoImporte], 'op_id', $item->op_id);
                        }
                    } else {
                        if ($rsData['op_importe_total'] > $nuevoImporte) {
                            foreach ($rsdato as $item) {
                                if ($item->op_estado != DCN_ORDEN_ESTADO_ID_ANULADO && $item->op_eliminado != 1 && $item->op_estado != DCN_ORDEN_ESTADO_ID_PAGADO && $item->op_estado != DCN_ORDEN_ESTADO_ID_PROGRAMADO && $item->op_estado != DCN_ORDEN_ESTADO_ID_REPROGRAMADO) {
                                    $importeNoPagado = $importeNoPagado + $item->op_importe;
                                } elseif ($item->op_estado == DCN_ORDEN_ESTADO_ID_PAGADO && $item->op_estado != DCN_ORDEN_ESTADO_ID_PROGRAMADO && $item->op_estado != DCN_ORDEN_ESTADO_ID_REPROGRAMADO) {
                                    $importePagado = $importePagado + $item->op_importe;
                                }
                            }
                            if ($importePagado > $nuevoImporte) {
                                print('No se permite editar, Anular alguna letra');
                                exit();
                            } else {
                                $importe = 0;
                                $tope = $nuevoImporte - $importePagado;
                                foreach ($rsdato as $item) {
                                    if ($item->op_estado != DCN_ORDEN_ESTADO_ID_ANULADO && $item->op_eliminado != 1 && $item->op_estado != DCN_ORDEN_ESTADO_ID_PAGADO && $item->op_estado != DCN_ORDEN_ESTADO_ID_PROGRAMADO && $item->op_estado != DCN_ORDEN_ESTADO_ID_REPROGRAMADO) {
                                        if ($tope > $importe) {
                                            $importe = $importe + $item->op_importe;
                                            $primerosKey[] = $item->op_id;
                                        } else {
                                            $utlimosKey[] = $item->op_id;
                                        }
                                    }
                                }
                                if (count($primerosKey) > 0) {
                                    if ($importe != $tope) {
                                        $ordenPago = $tblOrdenPago->getRow(['op_id' => $primerosKey[count($primerosKey) - 1]]);
                                        foreach ($primerosKey as $key => $item) {
                                            if ($key != (count($primerosKey) - 1)) {
                                                $ordenImp = $tblOrdenPago->getRow(['op_id' => $primerosKey[$key]]);
                                                $acumulado = $acumulado + $ordenImp['op_importe'];
                                            }
                                        }
                                        $valorN = $nuevoImporte - ($acumulado + $importePagado);

                                        R::update(TBL_DCN_DOCUMENTO_ORDEN_PAGO, ['op_importe' => $valorN], 'op_id', $primerosKey[count($primerosKey) - 1]);
                                        foreach ($rsdato as $item) {
                                            R::update(TBL_DCN_DOCUMENTO_ORDEN_PAGO, ['op_importe_total' => $nuevoImporte], 'op_id', $item->op_id);
                                        }
                                    }
                                }

                                if (count($utlimosKey) > 0) {
                                    foreach ($utlimosKey as $key => $item) {
                                        R::update(TBL_DCN_DOCUMENTO_ORDEN_PAGO, ['op_eliminado' => 1], 'op_id', $utlimosKey[$key]);
                                        foreach ($rsdato as $item) {
                                            R::update(TBL_DCN_DOCUMENTO_ORDEN_PAGO, ['op_importe_total' => $nuevoImporte], 'op_id', $item->op_id);
                                        }
                                    }
                                }
                            }
                        } elseif ($rsData['op_importe_total'] < $nuevoImporte) {
                            if (count($rsdato) == 1) {
                                $listaguardado = [
                                    'op_importe'           => $nuevoImporte,
                                    'op_importe_total'     => $nuevoImporte,
                                    'op_usu_id_creador'    => $_SESSION[FE_USER_SESSION]['usu_id'],
                                    'op_prs_id_creador'    => $_SESSION[FE_USER_SESSION]['usu_prs_id'],
                                ];
                                foreach ($rsdato as $item) {
                                    R::update(TBL_DCN_DOCUMENTO_ORDEN_PAGO, $listaguardado, 'op_id', $item->op_id);
                                }
                            } else {
                                $rsdatoFecha =  (new Select())->from(['dop' => TBL_DCN_DOCUMENTO_ORDEN_PAGO])
                                    ->where('dop.op_dcu_id = ' . $_POST['RD_iptIdDocumento'] . '')
                                    ->where('dop.op_estado != 5')
                                    ->order('dop.op_importe asc')
                                    ->fetchAll();

                                $sem_pdi_id = $rsdato[count($rsdatoFecha) - 1]->op_pdi_id + 1;

                                $rsSemana = (new Select())->from(['iso' => TBL_PERIODO_SEMANA_ISO])
                                    ->where('pdi_id = ' . $sem_pdi_id . '')
                                    ->fetchRow();


                                $periodoSemana = $rsSemana->pdi_id;

                                $listaguardado = [
                                    'op_dcu_id'            => $_POST['RD_iptIdDocumento'],
                                    'op_pdi_id'            => $periodoSemana,
                                    'op_fecha_venc'        => $rsSemana->pdi_fecha_fin,
                                    'op_importe'           => $nuevoImporte - $rsData['op_importe_total'],
                                    'op_estado'            => 0,
                                    'op_importe_total'     => $nuevoImporte,
                                    'op_usu_id_creador'    => $_SESSION[FE_USER_SESSION]['usu_id'],
                                    'op_prs_id_creador'    => $_SESSION[FE_USER_SESSION]['usu_prs_id'],
                                ];
                                foreach ($rsdato as $item) {
                                    R::update(TBL_DCN_DOCUMENTO_ORDEN_PAGO, ['op_importe_total' => $nuevoImporte], 'op_id', $item->op_id);
                                }
                                $tblOrdenPago->insert($listaguardado);
                            }
                        }
                    }
                }
                //FIN
                $rsDocumentoAnt  = $tblDcnDocumento->getRow(['dcu_id' => $_POST['RD_iptIdDocumento']]);

                $tblDcnDocumento->update($dataDocumentoUpdate, ['conditions' => 'dcu_id = ?', 'bind' => [$_POST['RD_iptIdDocumento']]]);

                // Registro sucesos
                global $scs;

                $scs->registrarSuceso(PROC_DOCUMENTO, $_POST['RD_iptIdDocumento'], HITO_DOCUMENTO_EDITADO, $_SESSION[FE_USER_SESSION]['__persona_empresa']['emp_id'], $_SESSION[FE_USER_SESSION]['__persona_empresa_area']['ema_id']);
                
                
                $tblDcnDocumentoAccion = new Documentos_Ds_DcnDocumentoOrdenPagoAccion();
                $fechaRegistro = new DateTime();
                
                $datosDocumentoAccion = [
                	'opa_op_id'             => $idOrdenDocumento['op_id'],
                	'opa_usu_id'            => $_SESSION[FE_USER_SESSION]['usu_id'],
                	'opa_fecha_registro'    => $fechaRegistro->format('Y-m-d'),
                	'opa_hora_registro'     => $fechaRegistro->format('H:i:s')
                ];
                
            	if($_POST['RD_iptBloqueo'])
				{
                	
                	$datosDocumentoAccion['opa_tipo'] = DCN_DOCUMENTO_ESTADO_ID_BLOQUEO;
                	
				}else{
					
					$datosDocumentoAccion['opa_tipo'] = DCN_DOCUMENTO_ESTADO_ID_DESBLOQUEO;
					
				}
				
				if($rsDocumentoAnt['dcu_bloqueo'] != $dataDocumentoUpdate['dcu_bloqueo']){
					
					$tblDcnDocumentoAccion->insert($datosDocumentoAccion);
					
				}

                if ($_POST['idFondoDetalle'] != '') {
                    $dataFondoDetalle = [
                        'fod_monto_estimado'    => $_POST['RD_iptImporte'],
                        'fod_monto_real'        => $_POST['RD_iptImporte'],
                    ];
                    (new R())->update(TBL_FONDO_DETALLE, $dataFondoDetalle, 'fod_id', $_POST['idFondoDetalle']);
                }

                $response = ['status' => 2];
                echo json_encode($response);
                exit();
            } elseif ($_POST['RD_iptTipoDocumento'] == ID_TIPO_DOC_FACTURA_POR_REGULARIZAR) {
                $dataDocumentoUpdate = [
                    'dcu_rte_numero'        => $_POST['RD_iptNumeroIdentidadRemitente'],
                    'dcu_loc_id'            => $_POST['RD_iptLocalidad'],
                    'dcu_rte_nombre'        => $_POST['RD_iptNombreRemitente'],
                    'dcu_rte_direccion'     => $_POST['RD_iptDireccionRemitente'],
                    'dcu_rte_estado'        => $_POST['RD_iptEstadoRemitente'],
                    'dcu_rte_condicion'     => $_POST['RD_iptCondicionRemitente'],
                    'dcu_rte_numero'        => $_POST['RD_iptNumeroIdentidadRemitente'],
                    'dcu_rte_nombre'        => $_POST['RD_iptNombreRemitente'],
                    'dcu_rte_direccion'     => $_POST['RD_iptDireccionRemitente'],
                    'dcu_rte_estado'        => $_POST['RD_iptEstadoRemitente'],
                    'dcu_rte_condicion'     => $_POST['RD_iptCondicionRemitente'],
                    'dcu_importe'           => $_POST['RD_iptImporte'],
                    'dcu_importe_neto'      => $_POST['RD_iptImporte'],
                    'dcu_importe_aplicable' => $_POST['RD_iptImporte'],
                    'dcu_observacion'       => $_POST['RD_iptObservacion']
                ];
                
                if($_POST['RD_iptBloqueo'])
				{
					$dataDocumentoUpdate['dcu_bloqueo'] = 1;
				}else{
					$dataDocumentoUpdate['dcu_bloqueo'] = 0;
				}

                //AGREGADO para la edicion de improte de un documento
                $rsDcnDocumento = $tblDcnDocumento->getRow(['dcu_id' => $_POST['RD_iptIdDocumento']]);

                if ($rsDcnDocumento['dcu_version'] == 2) {
                    $nuevoImporte = $_POST['RD_iptImporte'];
                    $cantidadOrden = 0;
                    $tblOrdenPago = new Documentos_Ds_DcnDocumentoOrdenPago();
                    $rsData = $tblOrdenPago->getRow(['op_dcu_id' => $_POST['RD_iptIdDocumento']]);
                    $rsdato =  (new Select())->from(['dop' => TBL_DCN_DOCUMENTO_ORDEN_PAGO])
                        ->where('dop.op_dcu_id = ' . $_POST['RD_iptIdDocumento'] . '')
                        ->order('dop.op_estado desc')
                        ->fetchAll();

                    foreach ($rsdato as $item) {
                        if ($item->op_estado != DCN_ORDEN_ESTADO_ID_ANULADO && $item->op_eliminado != 1) {
                            $cantidadOrden++;
                        }
                    }

                    if ($cantidadOrden == 1) {
                        foreach ($rsdato as $item) {
                            (new R())->update(TBL_DCN_DOCUMENTO_ORDEN_PAGO, ['op_importe_total' => $nuevoImporte, 'op_importe' => $nuevoImporte], 'op_id', $item->op_id);
                        }
                    } else {
                        if ($rsData['op_importe_total'] > $nuevoImporte) {
                            foreach ($rsdato as $item) {
                                if ($item->op_estado != DCN_ORDEN_ESTADO_ID_ANULADO && $item->op_eliminado != 1 && $item->op_estado != DCN_ORDEN_ESTADO_ID_PAGADO && $item->op_estado != DCN_ORDEN_ESTADO_ID_PROGRAMADO && $item->op_estado != DCN_ORDEN_ESTADO_ID_REPROGRAMADO) {

                                    $importeNoPagado = $importeNoPagado + $item->op_importe;
                                } elseif (
                                    $item->op_estado == DCN_ORDEN_ESTADO_ID_PAGADO && $item->op_estado != DCN_ORDEN_ESTADO_ID_PROGRAMADO &&
                                    $item->op_estado != DCN_ORDEN_ESTADO_ID_REPROGRAMADO
                                ) {

                                    $importePagado = $importePagado + $item->op_importe;
                                }
                            }
                            if ($importePagado > $nuevoImporte) {
                                print('No se permite editar, Anular alguna letra');
                                exit();
                            } else {
                                $importe = 0;
                                $tope = $nuevoImporte - $importePagado;
                                foreach ($rsdato as $item) {
                                    if ($item->op_estado != DCN_ORDEN_ESTADO_ID_ANULADO && $item->op_eliminado != 1 && $item->op_estado != DCN_ORDEN_ESTADO_ID_PAGADO && $item->op_estado != DCN_ORDEN_ESTADO_ID_PROGRAMADO && $item->op_estado != DCN_ORDEN_ESTADO_ID_REPROGRAMADO) {
                                        if ($tope > $importe) {
                                            $importe = $importe + $item->op_importe;
                                            $primerosKey[] = $item->op_id;
                                        } else {
                                            $utlimosKey[] = $item->op_id;
                                        }
                                    }
                                }
                                if (count($primerosKey) > 0) {
                                    if ($importe != $tope) {
                                        $ordenPago = $tblOrdenPago->getRow(['op_id' => $primerosKey[count($primerosKey) - 1]]);
                                        foreach ($primerosKey as $key => $item) {
                                            if ($key != (count($primerosKey) - 1)) {
                                                $ordenImp = $tblOrdenPago->getRow(['op_id' => $primerosKey[$key]]);
                                                $acumulado = $acumulado + $ordenImp['op_importe'];
                                            }
                                        }
                                        $valorN = $nuevoImporte - ($acumulado + $importePagado);

                                        R::update(TBL_DCN_DOCUMENTO_ORDEN_PAGO, ['op_importe' => $valorN], 'op_id', $primerosKey[count($primerosKey) - 1]);
                                        foreach ($rsdato as $item) {
                                            R::update(TBL_DCN_DOCUMENTO_ORDEN_PAGO, ['op_importe_total' => $nuevoImporte], 'op_id', $item->op_id);
                                        }
                                    }
                                }

                                if (count($utlimosKey) > 0) {
                                    foreach ($utlimosKey as $key => $item) {

                                        R::update(TBL_DCN_DOCUMENTO_ORDEN_PAGO, ['op_eliminado' => 1], 'op_id', $utlimosKey[$key]);
                                        foreach ($rsdato as $item) {
                                            R::update(TBL_DCN_DOCUMENTO_ORDEN_PAGO, ['op_importe_total' => $nuevoImporte], 'op_id', $item->op_id);
                                        }
                                    }
                                }
                            }
                        } elseif ($rsData['op_importe_total'] < $nuevoImporte) {
                            if (count($rsdato) == 1) {
                                $listaguardado = [
                                    'op_importe'           => $nuevoImporte,
                                    'op_importe_total'     => $nuevoImporte,
                                    'op_usu_id_creador'    => $_SESSION[FE_USER_SESSION]['usu_id'],
                                    'op_prs_id_creador'    => $_SESSION[FE_USER_SESSION]['usu_prs_id'],
                                ];
                                foreach ($rsdato as $item) {
                                    R::update(TBL_DCN_DOCUMENTO_ORDEN_PAGO, $listaguardado, 'op_id', $item->op_id);
                                }
                            } else {
                                $rsdatoFecha =  (new Select())->from(['dop' => TBL_DCN_DOCUMENTO_ORDEN_PAGO])
                                    ->where('dop.op_dcu_id = ' . $_POST['RD_iptIdDocumento'] . '')
                                    ->where('dop.op_estado != 5')
                                    ->order('dop.op_importe asc')
                                    ->fetchAll();

                                $sem_pdi_id = $rsdato[count($rsdatoFecha) - 1]->op_pdi_id + 1;

                                $rsSemana = (new Select())->from(['iso' => TBL_PERIODO_SEMANA_ISO])
                                    ->where('pdi_id = ' . $sem_pdi_id . '')
                                    ->fetchRow();


                                $periodoSemana = $rsSemana->pdi_id;

                                $listaguardado = [
                                    'op_dcu_id'            => $_POST['RD_iptIdDocumento'],
                                    'op_pdi_id'            => $periodoSemana,
                                    'op_fecha_venc'        => $rsSemana->pdi_fecha_fin,
                                    'op_importe'           => $nuevoImporte - $rsData['op_importe_total'],
                                    'op_estado'            => 0,
                                    'op_importe_total'     => $nuevoImporte,
                                    'op_usu_id_creador'    => $_SESSION[FE_USER_SESSION]['usu_id'],
                                    'op_prs_id_creador'    => $_SESSION[FE_USER_SESSION]['usu_prs_id'],
                                ];
                                foreach ($rsdato as $item) {
                                    R::update(TBL_DCN_DOCUMENTO_ORDEN_PAGO, ['op_importe_total' => $nuevoImporte], 'op_id', $item->op_id);
                                }
                                $tblOrdenPago->insert($listaguardado);
                            }
                        }
                    }
                }
                //FIN
                $rsDocumentoAnt  = $tblDcnDocumento->getRow(['dcu_id' => $_POST['RD_iptIdDocumento']]);

                $tblDcnDocumento->update($dataDocumentoUpdate, ['conditions' => 'dcu_id = ?', 'bind' => [$_POST['RD_iptIdDocumento']]]);

                // Registro sucesos
                global $scs;

                $scs->registrarSuceso(PROC_DOCUMENTO, $_POST['RD_iptIdDocumento'], HITO_DOCUMENTO_EDITADO, $_SESSION[FE_USER_SESSION]['__persona_empresa']['emp_id'], $_SESSION[FE_USER_SESSION]['__persona_empresa_area']['ema_id']);
                
                $tblDcnDocumentoAccion = new Documentos_Ds_DcnDocumentoOrdenPagoAccion();
                $fechaRegistro = new DateTime();
                
                $datosDocumentoAccion = [
                	'opa_op_id'             => $idOrdenDocumento['op_id'],
                	'opa_usu_id'            => $_SESSION[FE_USER_SESSION]['usu_id'],
                	'opa_fecha_registro'    => $fechaRegistro->format('Y-m-d'),
                	'opa_hora_registro'     => $fechaRegistro->format('H:i:s')
                ];
                
            	if($_POST['RD_iptBloqueo'])
				{
                	
                	$datosDocumentoAccion['opa_tipo'] = DCN_DOCUMENTO_ESTADO_ID_BLOQUEO;
                	
				}else{
					
					$datosDocumentoAccion['opa_tipo'] = DCN_DOCUMENTO_ESTADO_ID_DESBLOQUEO;
					
				}
				
				if($rsDocumentoAnt['dcu_bloqueo'] != $dataDocumentoUpdate['dcu_bloqueo']){
					
					$tblDcnDocumentoAccion->insert($datosDocumentoAccion);
					
				}

                if ($_POST['idFondoDetalle'] != '') {
                    $dataFondoDetalle = [
                        'fod_monto_estimado'    => $_POST['RD_iptImporte'],
                        'fod_monto_real'        => $_POST['RD_iptImporte'],
                    ];
                    (new R())->update(TBL_FONDO_DETALLE, $dataFondoDetalle, 'fod_id', $_POST['idFondoDetalle']);
                }

                $response = ['status' => 2];
                echo json_encode($response);
                exit();
            } elseif ($_POST['RD_iptTipoDocumento'] == ID_TIPO_DOC_RECIBO_INTERNET || $_POST['RD_iptTipoDocumento'] == ID_TIPO_DOC_RECIBO_LUZ || $_POST['RD_iptTipoDocumento'] == ID_TIPO_DOC_RECIBO_AGUA || $_POST['RD_iptTipoDocumento'] == ID_TIPO_DOC_RECIBO_GAS || $_POST['RD_iptTipoDocumento'] == ID_TIPO_DOC_RECIBO_TELEFONIA || $_POST['RD_iptTipoDocumento'] == ID_TIPO_DOC_OTRO_SERVICIO_PUBLICO) {
                $fechaEmision = DateTime::createFromFormat('d/m/Y', $_POST['RD_iptFechaEmision']);
                $fechaVencimiento = DateTime::createFromFormat('d/m/Y', $_POST['RD_iptFechaVencimiento']);

                $dataDocumentoUpdate = [
                    'dcu_ema_id'                => $_POST['RD_iptEmpresaArea'],
                    'dcu_loc_id'                => $_POST['RD_iptLocalidad'],
                    'dcu_numero_suministro'     => $_POST['RD_iptNumeroSuministroDocumento'],
                    'dcu_numero_recibo'         => $_POST['RD_iptNumeroReciboDocumento'],
                    'dcu_fecha_emision'         => $fechaEmision->format('Y-m-d'),
                    'dcu_hora_emision'          => $fechaEmision->format('H:i:s'),
                    'dcu_fecha_vencimiento'     => $fechaVencimiento->format('Y-m-d'),
                    'dcu_periodo_facturacion'   => $_POST['RD_ipPeriodoFacturacionDocumento'],
                    'dcu_referencia'            => $_POST['RD_iptReferencia'],
                    'dcu_tim_id'                => $_POST['RD_iptTipoMoneda'],
                    'dcu_importe'               => $_POST['RD_iptImporte'],
                    'dcu_importe_neto'          => $_POST['RD_iptImporte'],
                    'dcu_importe_aplicable'     => $_POST['RD_iptImporte'],
                    'dcu_dtp_id'                => $_POST['RD_iptTipoPago'],
                    'dcu_dfp_id'                => $_POST['RD_iptFormaPago'],
                    //'dcu_pdi_id' 				=> $_POST['RD_iptPeriodoSemana'],
                    'dcu_observacion'           => $_POST['RD_iptObservacion']
                ];
                
                if($_POST['RD_iptBloqueo'])
				{
					$dataDocumentoUpdate['dcu_bloqueo'] = 1;
				}else{
					$dataDocumentoUpdate['dcu_bloqueo'] = 0;
				}

                //Agregado
                $rsDcnDocumento = $tblDcnDocumento->getRow(['dcu_id' => $_POST['RD_iptIdDocumento']]);

                if ($rsDcnDocumento['dcu_version'] == 2) {
                    $nuevoImporte = $_POST['RD_iptImporte'];
                    $cantidadOrden = 0;
                    $tblOrdenPago = new Documentos_Ds_DcnDocumentoOrdenPago();
                    $rsData = $tblOrdenPago->getRow(['op_dcu_id' => $_POST['RD_iptIdDocumento']]);
                    $rsdato =  (new Select())->from(['dop' => TBL_DCN_DOCUMENTO_ORDEN_PAGO])
                        ->where('dop.op_dcu_id = ' . $_POST['RD_iptIdDocumento'] . '')
                        ->order('dop.op_estado desc')
                        ->fetchAll();

                    foreach ($rsdato as $item) {
                        if ($item->op_estado != DCN_ORDEN_ESTADO_ID_ANULADO && $item->op_eliminado != 1) {
                            $cantidadOrden++;
                        }
                    }

                    if ($cantidadOrden == 1) {
                        foreach ($rsdato as $item) {
                            R::update(TBL_DCN_DOCUMENTO_ORDEN_PAGO, ['op_importe_total' => $nuevoImporte, 'op_importe' => $nuevoImporte], 'op_id', $item->op_id);
                        }
                    } else {
                        if ($rsData['op_importe_total'] > $nuevoImporte) {
                            foreach ($rsdato as $item) {
                                if ($item->op_estado != DCN_ORDEN_ESTADO_ID_ANULADO && $item->op_eliminado != 1 && $item->op_estado != DCN_ORDEN_ESTADO_ID_PAGADO && $item->op_estado != DCN_ORDEN_ESTADO_ID_PROGRAMADO && $item->op_estado != DCN_ORDEN_ESTADO_ID_REPROGRAMADO) {
                                    $importeNoPagado = $importeNoPagado + $item->op_importe;
                                } elseif ($item->op_estado == DCN_ORDEN_ESTADO_ID_PAGADO && $item->op_estado != DCN_ORDEN_ESTADO_ID_PROGRAMADO && $item->op_estado != DCN_ORDEN_ESTADO_ID_REPROGRAMADO) {
                                    $importePagado = $importePagado + $item->op_importe;
                                }
                            }
                            if ($importePagado > $nuevoImporte) {
                                print('No se permite editar, Anular alguna letra');
                                exit();
                            } else {
                                $importe = 0;
                                $tope = $nuevoImporte - $importePagado;
                                foreach ($rsdato as $item) {
                                    if ($item->op_estado != DCN_ORDEN_ESTADO_ID_ANULADO && $item->op_eliminado != 1 && $item->op_estado != DCN_ORDEN_ESTADO_ID_PAGADO && $item->op_estado != DCN_ORDEN_ESTADO_ID_PROGRAMADO && $item->op_estado != DCN_ORDEN_ESTADO_ID_REPROGRAMADO) {
                                        if ($tope > $importe) {
                                            $importe = $importe + $item->op_importe;
                                            $primerosKey[] = $item->op_id;
                                        } else {
                                            $utlimosKey[] = $item->op_id;
                                        }
                                    }
                                }
                                if (count($primerosKey) > 0) {
                                    if ($importe != $tope) {
                                        $ordenPago = $tblOrdenPago->getRow(['op_id' => $primerosKey[count($primerosKey) - 1]]);
                                        foreach ($primerosKey as $key => $item) {
                                            if ($key != (count($primerosKey) - 1)) {
                                                $ordenImp = $tblOrdenPago->getRow(['op_id' => $primerosKey[$key]]);
                                                $acumulado = $acumulado + $ordenImp['op_importe'];
                                            }
                                        }
                                        $valorN = $nuevoImporte - ($acumulado + $importePagado);

                                        R::update(TBL_DCN_DOCUMENTO_ORDEN_PAGO, ['op_importe' => $valorN], 'op_id', $primerosKey[count($primerosKey) - 1]);
                                        foreach ($rsdato as $item) {
                                            R::update(TBL_DCN_DOCUMENTO_ORDEN_PAGO, ['op_importe_total' => $nuevoImporte], 'op_id', $item->op_id);
                                        }
                                    }
                                }

                                if (count($utlimosKey) > 0) {
                                    foreach ($utlimosKey as $key => $item) {

                                        R::update(TBL_DCN_DOCUMENTO_ORDEN_PAGO, ['op_eliminado' => 1], 'op_id', $utlimosKey[$key]);
                                        foreach ($rsdato as $item) {
                                            R::update(TBL_DCN_DOCUMENTO_ORDEN_PAGO, ['op_importe_total' => $nuevoImporte], 'op_id', $item->op_id);
                                        }
                                    }
                                }
                            }
                        } elseif ($rsData['op_importe_total'] < $nuevoImporte) {
                            if (count($rsdato) == 1) {
                                $listaguardado = [
                                    'op_importe'           => $nuevoImporte,
                                    'op_importe_total'     => $nuevoImporte,
                                    'op_usu_id_creador'    => $_SESSION[FE_USER_SESSION]['usu_id'],
                                    'op_prs_id_creador'    => $_SESSION[FE_USER_SESSION]['usu_prs_id'],
                                ];
                                foreach ($rsdato as $item) {
                                    R::update(TBL_DCN_DOCUMENTO_ORDEN_PAGO, $listaguardado, 'op_id', $item->op_id);
                                }
                            } else {
                                $rsdatoFecha =  (new Select())->from(['dop' => TBL_DCN_DOCUMENTO_ORDEN_PAGO])
                                    ->where('dop.op_dcu_id = ' . $_POST['RD_iptIdDocumento'] . '')
                                    ->where('dop.op_estado != 5')
                                    ->order('dop.op_importe asc')
                                    ->fetchAll();

                                $sem_pdi_id = $rsdato[count($rsdatoFecha) - 1]->op_pdi_id + 1;

                                $rsSemana = (new Select())->from(['iso' => TBL_PERIODO_SEMANA_ISO])
                                    ->where('pdi_id = ' . $sem_pdi_id . '')
                                    ->fetchRow();


                                $periodoSemana = $rsSemana->pdi_id;

                                $listaguardado = [
                                    'op_dcu_id'            => $_POST['RD_iptIdDocumento'],
                                    'op_pdi_id'            => $periodoSemana,
                                    'op_fecha_venc'        => $rsSemana->pdi_fecha_fin,
                                    'op_importe'           => $nuevoImporte - $rsData['op_importe_total'],
                                    'op_estado'            => 0,
                                    'op_importe_total'     => $nuevoImporte,
                                    'op_usu_id_creador'    => $_SESSION[FE_USER_SESSION]['usu_id'],
                                    'op_prs_id_creador'    => $_SESSION[FE_USER_SESSION]['usu_prs_id'],
                                ];
                                foreach ($rsdato as $item) {
                                    R::update(TBL_DCN_DOCUMENTO_ORDEN_PAGO, ['op_importe_total' => $nuevoImporte], 'op_id', $item->op_id);
                                }
                                $tblOrdenPago->insert($listaguardado);
                            }
                        }
                    }
                }
                //Fin
                
                $rsDocumentoAnt  = $tblDcnDocumento->getRow(['dcu_id' => $_POST['RD_iptIdDocumento']]);

                $tblDcnDocumento->update($dataDocumentoUpdate, ['conditions' => 'dcu_id = ?', 'bind' => [$_POST['RD_iptIdDocumento']]]);

                // Registro sucesos
                global $scs;

                $scs->registrarSuceso(PROC_DOCUMENTO, $_POST['RD_iptIdDocumento'], HITO_DOCUMENTO_EDITADO, $_SESSION[FE_USER_SESSION]['__persona_empresa']['emp_id'], $_SESSION[FE_USER_SESSION]['__persona_empresa_area']['ema_id']);
                
                $tblDcnDocumentoAccion = new Documentos_Ds_DcnDocumentoOrdenPagoAccion();
                $fechaRegistro = new DateTime();
                
                $datosDocumentoAccion = [
                	'opa_op_id'             => $idOrdenDocumento['op_id'],
                	'opa_usu_id'            => $_SESSION[FE_USER_SESSION]['usu_id'],
                	'opa_fecha_registro'    => $fechaRegistro->format('Y-m-d'),
                	'opa_hora_registro'     => $fechaRegistro->format('H:i:s')
                ];
                
            	if($_POST['RD_iptBloqueo'])
				{
                	
                	$datosDocumentoAccion['opa_tipo'] = DCN_DOCUMENTO_ESTADO_ID_BLOQUEO;
                	
				}else{
					
					$datosDocumentoAccion['opa_tipo'] = DCN_DOCUMENTO_ESTADO_ID_DESBLOQUEO;
					
				}
				
				if($rsDocumentoAnt['dcu_bloqueo'] != $dataDocumentoUpdate['dcu_bloqueo']){
					
					$tblDcnDocumentoAccion->insert($datosDocumentoAccion);
					
				}

                if ($_POST['idFondoDetalle'] != '') {
                    $dataFondoDetalle = [
                        'fod_monto_estimado'    => $_POST['RD_iptImporte'],
                        'fod_monto_real'        => $_POST['RD_iptImporte'],
                    ];
                    (new R())->update(TBL_FONDO_DETALLE, $dataFondoDetalle, 'fod_id', $_POST['idFondoDetalle']);
                }

                $response = ['status' => 2];
                echo json_encode($response);
                exit();
            } elseif ($_POST['RD_iptTipoDocumento'] == ID_TIPO_DOC_RECIBO_HONORARIO_ELECTRONICO) {
                $fechaVencimiento = DateTime::createFromFormat('d/m/Y', $_POST['RD_iptFechaVencimiento']);

                $dataDocumentoUpdate = [
                    'dcu_ema_id'            => $_POST['RD_iptEmpresaArea'],
                    'dcu_loc_id'            => $_POST['RD_iptLocalidad'],
                    'dcu_fecha_vencimiento' => $fechaVencimiento->format('Y-m-d'),
                    'dcu_dtp_id'            => $_POST['RD_iptTipoPago'],
                    'dcu_dfp_id'            => $_POST['RD_iptFormaPago'],
                    //'dcu_pdi_id' 			=> $_POST['RD_iptPeriodoSemana'],
                    'dcu_observacion'       => $_POST['RD_iptObservacion']
                ];
                
                if($_POST['RD_iptBloqueo'])
				{
					$dataDocumentoUpdate['dcu_bloqueo'] = 1;
				}else{
					$dataDocumentoUpdate['dcu_bloqueo'] = 0;
				}
				
				$rsDocumentoAnt  = $tblDcnDocumento->getRow(['dcu_id' => $_POST['RD_iptIdDocumento']]);

                $tblDcnDocumento->update($dataDocumentoUpdate, ['conditions' => 'dcu_id = ?', 'bind' => [$_POST['RD_iptIdDocumento']]]);

                // Registro sucesos
                global $scs;

                $scs->registrarSuceso(PROC_DOCUMENTO, $_POST['RD_iptIdDocumento'], HITO_DOCUMENTO_EDITADO, $_SESSION[FE_USER_SESSION]['__persona_empresa']['emp_id'], $_SESSION[FE_USER_SESSION]['__persona_empresa_area']['ema_id']);
                
                $tblDcnDocumentoAccion = new Documentos_Ds_DcnDocumentoOrdenPagoAccion();
                $fechaRegistro = new DateTime();
                
                $datosDocumentoAccion = [
                	'opa_op_id'             => $idOrdenDocumento['op_id'],
                	'opa_usu_id'            => $_SESSION[FE_USER_SESSION]['usu_id'],
                	'opa_fecha_registro'    => $fechaRegistro->format('Y-m-d'),
                	'opa_hora_registro'     => $fechaRegistro->format('H:i:s')
                ];
                
            	if($_POST['RD_iptBloqueo'])
				{
                	
                	$datosDocumentoAccion['opa_tipo'] = DCN_DOCUMENTO_ESTADO_ID_BLOQUEO;
                	
				}else{
					
					$datosDocumentoAccion['opa_tipo'] = DCN_DOCUMENTO_ESTADO_ID_DESBLOQUEO;
					
				}
				
				if($rsDocumentoAnt['dcu_bloqueo'] != $dataDocumentoUpdate['dcu_bloqueo']){
					
					$tblDcnDocumentoAccion->insert($datosDocumentoAccion);
					
				}

                if ($_POST['RD_iptCodigoEstadoDocumento'] != '') {
                    $dataDocumentoSunat = [
                        'dcs_consulta_xml_code'         => $_POST['RD_iptCodigoEstadoDocumento'],
                        'dcs_consulta_xml_description'  => $_POST['RD_iptEstadoDocumento']
                    ];

                    $tblDcnDocumentoSunat = new Documentos_Ds_DcnDocumentoSunat();
                    $tblDcnDocumentoSunat->update($dataDocumentoSunat, ['conditions' => 'dcs_dcu_id = ?', 'bind' => [$_POST['RD_iptIdDocumento']]]);
                }

                $response = ['status' => 2];
                echo json_encode($response);
                exit();
            } elseif ($_POST['RD_iptTipoDocumento'] == ID_TIPO_DOC_FACTURA_NO_DOMICILIADA || $_POST['RD_iptTipoDocumento'] == ID_TIPO_DOC_OTRO_DOCUMENTO) {
                $fechaEmision = DateTime::createFromFormat('d/m/Y', $_POST['RD_iptFechaEmision']);
                $fechaVencimiento = DateTime::createFromFormat('d/m/Y', $_POST['RD_iptFechaVencimiento']);

                $dataDocumentoUpdate = [
                    'dcu_ema_id'                => $_POST['RD_iptEmpresaArea'],
                    'dcu_loc_id'                => $_POST['RD_iptLocalidad'],
                    'dcu_rte_nombre'            => $_POST['RD_iptNombreRemitente'],
                    'dcu_numero'                => $_POST['RD_iptNumeroDocumento'],
                    'dcu_fecha_emision'         => $fechaEmision->format('Y-m-d'),
                    'dcu_hora_emision'          => $fechaEmision->format('H:i:s'),
                    'dcu_fecha_vencimiento'     => $fechaVencimiento->format('Y-m-d'),
                    'dcu_referencia'            => $_POST['RD_iptReferencia'],
                    'dcu_tim_id'                => $_POST['RD_iptTipoMoneda'],
                    'dcu_importe'               => $_POST['RD_iptImporte'],
                    'dcu_importe_neto'          => $_POST['RD_iptImporte'],
                    'dcu_importe_aplicable'     => $_POST['RD_iptImporte'],
                    'dcu_porcentaje_igv'        => $_POST['RD_iptPorcentajeIgv'] != "" ? $_POST['RD_iptPorcentajeIgv'] : null,
                    'dcu_monto_porcentaje_igv'  => $_POST['RD_InfoMontoPorcentajeIgv'] != "" ? $_POST['RD_InfoMontoPorcentajeIgv'] : null,
                    'dcu_dtp_id'                => $_POST['RD_iptTipoPago'],
                    'dcu_dfp_id'                => $_POST['RD_iptFormaPago'],
                    //'dcu_pdi_id' 				=> $_POST['RD_iptPeriodoSemana'],
                    'dcu_observacion'           => $_POST['RD_iptObservacion']
                ];
                
                if($_POST['RD_iptBloqueo'])
				{
					$dataDocumentoUpdate['dcu_bloqueo'] = 1;
				}else{
					$dataDocumentoUpdate['dcu_bloqueo'] = 0;
				}

                //Agregado						
                $rsDcnDocumento = $tblDcnDocumento->getRow(['dcu_id' => $_POST['RD_iptIdDocumento']]);

                if ($rsDcnDocumento['dcu_version'] == 2) {

                    $nuevoImporte = $_POST['RD_iptImporte'];
                    $cantidadOrden = 0;
                    $tblOrdenPago = new Documentos_Ds_DcnDocumentoOrdenPago();
                    $rsData = $tblOrdenPago->getRow(['op_dcu_id' => $_POST['RD_iptIdDocumento']]);
                    $rsdato =  (new Select())->from(['dop' => TBL_DCN_DOCUMENTO_ORDEN_PAGO])
                        ->where('dop.op_dcu_id = ' . $_POST['RD_iptIdDocumento'] . '')
                        ->order('dop.op_estado desc')
                        ->fetchAll();

                    foreach ($rsdato as $item) {
                        if ($item->op_estado != DCN_ORDEN_ESTADO_ID_ANULADO && $item->op_eliminado != 1) {
                            $cantidadOrden++;
                        }
                    }

                    if ($cantidadOrden == 1) {
                        foreach ($rsdato as $item) {
                            R::update(TBL_DCN_DOCUMENTO_ORDEN_PAGO, ['op_importe_total' => $nuevoImporte, 'op_importe' => $nuevoImporte], 'op_id', $item->op_id);
                        }
                    } else {
                        if ($rsData['op_importe_total'] > $nuevoImporte) {
                            foreach ($rsdato as $item) {
                                if (
                                    $item->op_estado != DCN_ORDEN_ESTADO_ID_ANULADO && $item->op_eliminado != 1 && $item->op_estado != DCN_ORDEN_ESTADO_ID_PAGADO
                                    && $item->op_estado != DCN_ORDEN_ESTADO_ID_PROGRAMADO && $item->op_estado != DCN_ORDEN_ESTADO_ID_REPROGRAMADO
                                ) {

                                    $importeNoPagado = $importeNoPagado + $item->op_importe;
                                } elseif (
                                    $item->op_estado == DCN_ORDEN_ESTADO_ID_PAGADO && $item->op_estado != DCN_ORDEN_ESTADO_ID_PROGRAMADO &&
                                    $item->op_estado != DCN_ORDEN_ESTADO_ID_REPROGRAMADO
                                ) {

                                    $importePagado = $importePagado + $item->op_importe;
                                }
                            }
                            if ($importePagado > $nuevoImporte) {
                                print('No se permite editar, Anular alguna letra');
                                exit();
                            } else {
                                $importe = 0;
                                $tope = $nuevoImporte - $importePagado;
                                foreach ($rsdato as $item) {
                                    if (
                                        $item->op_estado != DCN_ORDEN_ESTADO_ID_ANULADO && $item->op_eliminado != 1 && $item->op_estado != DCN_ORDEN_ESTADO_ID_PAGADO
                                        && $item->op_estado != DCN_ORDEN_ESTADO_ID_PROGRAMADO && $item->op_estado != DCN_ORDEN_ESTADO_ID_REPROGRAMADO
                                    ) {
                                        if ($tope > $importe) {
                                            $importe = $importe + $item->op_importe;
                                            $primerosKey[] = $item->op_id;
                                        } else {
                                            $utlimosKey[] = $item->op_id;
                                        }
                                    }
                                }
                                if (count($primerosKey) > 0) {
                                    if ($importe != $tope) {
                                        $ordenPago = $tblOrdenPago->getRow(['op_id' => $primerosKey[count($primerosKey) - 1]]);
                                        foreach ($primerosKey as $key => $item) {
                                            if ($key != (count($primerosKey) - 1)) {
                                                $ordenImp = $tblOrdenPago->getRow(['op_id' => $primerosKey[$key]]);
                                                $acumulado = $acumulado + $ordenImp['op_importe'];
                                            }
                                        }
                                        $valorN = $nuevoImporte - ($acumulado + $importePagado);

                                        R::update(TBL_DCN_DOCUMENTO_ORDEN_PAGO, ['op_importe' => $valorN], 'op_id', $primerosKey[count($primerosKey) - 1]);
                                        foreach ($rsdato as $item) {
                                            R::update(TBL_DCN_DOCUMENTO_ORDEN_PAGO, ['op_importe_total' => $nuevoImporte], 'op_id', $item->op_id);
                                        }
                                    }
                                }

                                if (count($utlimosKey) > 0) {
                                    foreach ($utlimosKey as $key => $item) {

                                        R::update(TBL_DCN_DOCUMENTO_ORDEN_PAGO, ['op_eliminado' => 1], 'op_id', $utlimosKey[$key]);
                                        foreach ($rsdato as $item) {
                                            R::update(TBL_DCN_DOCUMENTO_ORDEN_PAGO, ['op_importe_total' => $nuevoImporte], 'op_id', $item->op_id);
                                        }
                                    }
                                }
                            }
                        } elseif ($rsData['op_importe_total'] < $nuevoImporte) {
                            if (count($rsdato) == 1) {
                                $listaguardado = [
                                    'op_importe'           => $nuevoImporte,
                                    'op_importe_total'     => $nuevoImporte,
                                    'op_usu_id_creador'    => $_SESSION[FE_USER_SESSION]['usu_id'],
                                    'op_prs_id_creador'    => $_SESSION[FE_USER_SESSION]['usu_prs_id'],
                                ];
                                foreach ($rsdato as $item) {
                                    R::update(TBL_DCN_DOCUMENTO_ORDEN_PAGO, $listaguardado, 'op_id', $item->op_id);
                                }
                            } else {
                                $rsdatoFecha =  (new Select())->from(['dop' => TBL_DCN_DOCUMENTO_ORDEN_PAGO])
                                    ->where('dop.op_dcu_id = ' . $_POST['RD_iptIdDocumento'] . '')
                                    ->where('dop.op_estado != 5')
                                    ->order('dop.op_importe asc')
                                    ->fetchAll();

                                $sem_pdi_id = $rsdato[count($rsdatoFecha) - 1]->op_pdi_id + 1;

                                $rsSemana = (new Select())->from(['iso' => TBL_PERIODO_SEMANA_ISO])
                                    ->where('pdi_id = ' . $sem_pdi_id . '')
                                    ->fetchRow();


                                $periodoSemana = $rsSemana->pdi_id;

                                $listaguardado = [
                                    'op_dcu_id'            => $_POST['RD_iptIdDocumento'],
                                    'op_pdi_id'            => $periodoSemana,
                                    'op_fecha_venc'        => $rsSemana->pdi_fecha_fin,
                                    'op_importe'           => $nuevoImporte - $rsData['op_importe_total'],
                                    'op_estado'            => 0,
                                    'op_importe_total'     => $nuevoImporte,
                                    'op_usu_id_creador'    => $_SESSION[FE_USER_SESSION]['usu_id'],
                                    'op_prs_id_creador'    => $_SESSION[FE_USER_SESSION]['usu_prs_id'],
                                ];
                                foreach ($rsdato as $item) {
                                    R::update(TBL_DCN_DOCUMENTO_ORDEN_PAGO, ['op_importe_total' => $nuevoImporte], 'op_id', $item->op_id);
                                }
                                $tblOrdenPago->insert($listaguardado);
                            }
                        }
                    }
                }
                //Fin
                
                $rsDocumentoAnt  = $tblDcnDocumento->getRow(['dcu_id' => $_POST['RD_iptIdDocumento']]);

                $tblDcnDocumento->update($dataDocumentoUpdate, ['conditions' => 'dcu_id = ?', 'bind' => [$_POST['RD_iptIdDocumento']]]);

                // Registro sucesos
                global $scs;

                $scs->registrarSuceso(PROC_DOCUMENTO, $_POST['RD_iptIdDocumento'], HITO_DOCUMENTO_EDITADO, $_SESSION[FE_USER_SESSION]['__persona_empresa']['emp_id'], $_SESSION[FE_USER_SESSION]['__persona_empresa_area']['ema_id']);
                
                $tblDcnDocumentoAccion = new Documentos_Ds_DcnDocumentoOrdenPagoAccion();
                $fechaRegistro = new DateTime();
                
                $datosDocumentoAccion = [
                	'opa_op_id'             => $idOrdenDocumento['op_id'],
                	'opa_usu_id'            => $_SESSION[FE_USER_SESSION]['usu_id'],
                	'opa_fecha_registro'    => $fechaRegistro->format('Y-m-d'),
                	'opa_hora_registro'     => $fechaRegistro->format('H:i:s')
                ];
                
            	if($_POST['RD_iptBloqueo'])
				{
                	
                	$datosDocumentoAccion['opa_tipo'] = DCN_DOCUMENTO_ESTADO_ID_BLOQUEO;
                	
				}else{
					
					$datosDocumentoAccion['opa_tipo'] = DCN_DOCUMENTO_ESTADO_ID_DESBLOQUEO;
					
				}
				
				if($rsDocumentoAnt['dcu_bloqueo'] != $dataDocumentoUpdate['dcu_bloqueo']){
					
					$tblDcnDocumentoAccion->insert($datosDocumentoAccion);
					
				}

                if ($_POST['idFondoDetalle'] != '') {
                    $dataFondoDetalle = [
                        'fod_monto_estimado'    => $_POST['RD_iptImporte'],
                        'fod_monto_real'        => $_POST['RD_iptImporte'],
                    ];
                    (new R())->update(TBL_FONDO_DETALLE, $dataFondoDetalle, 'fod_id', $_POST['idFondoDetalle']);
                }

                $response = ['status' => 2];
                echo json_encode($response);
                exit();
            } elseif ($_POST['RD_iptTipoDocumento'] == ID_TIPO_DOC_NOTA_CREDITO_ELECTRONICA || $_POST['RD_iptTipoDocumento'] == ID_TIPO_DOC_NOTA_DEBITO_ELECTRONICA) {
                $dataDocumentoUpdate = [
                    'dcu_ema_id'        => $_POST['RD_iptEmpresaArea'],
                    'dcu_loc_id'        => $_POST['RD_iptLocalidad'],
                    'dcu_observacion'   => $_POST['RD_iptObservacion']
                ];
                
                if($_POST['RD_iptBloqueo'])
				{
					$dataDocumentoUpdate['dcu_bloqueo'] = 1;
				}else{
					$dataDocumentoUpdate['dcu_bloqueo'] = 0;
				}
				
				$rsDocumentoAnt  = $tblDcnDocumento->getRow(['dcu_id' => $_POST['RD_iptIdDocumento']]);

                $tblDcnDocumento->update($dataDocumentoUpdate, ['conditions' => 'dcu_id = ?', 'bind' => [$_POST['RD_iptIdDocumento']]]);

                // Registro sucesos
                global $scs;

                $scs->registrarSuceso(PROC_DOCUMENTO, $_POST['RD_iptIdDocumento'], HITO_DOCUMENTO_EDITADO, $_SESSION[FE_USER_SESSION]['__persona_empresa']['emp_id'], $_SESSION[FE_USER_SESSION]['__persona_empresa_area']['ema_id']);
                
                $tblDcnDocumentoAccion = new Documentos_Ds_DcnDocumentoOrdenPagoAccion();
                $fechaRegistro = new DateTime();
                
                $datosDocumentoAccion = [
                	'opa_op_id'             => $idOrdenDocumento['op_id'],
                	'opa_usu_id'            => $_SESSION[FE_USER_SESSION]['usu_id'],
                	'opa_fecha_registro'    => $fechaRegistro->format('Y-m-d'),
                	'opa_hora_registro'     => $fechaRegistro->format('H:i:s')
                ];
                
            	if($_POST['RD_iptBloqueo'])
				{
                	
                	$datosDocumentoAccion['opa_tipo'] = DCN_DOCUMENTO_ESTADO_ID_BLOQUEO;
                	
				}else{
					
					$datosDocumentoAccion['opa_tipo'] = DCN_DOCUMENTO_ESTADO_ID_DESBLOQUEO;
					
				}
				
				if($rsDocumentoAnt['dcu_bloqueo'] != $dataDocumentoUpdate['dcu_bloqueo']){
					
					$tblDcnDocumentoAccion->insert($datosDocumentoAccion);
					
				}

                $response = ['status' => 2];
                echo json_encode($response);
                exit();
            } elseif ($_POST['RD_iptTipoDocumento'] == ID_TIPO_DOC_PLANILLA || $_POST['RD_iptTipoDocumento'] == ID_TIPO_DOC_TRIBUTO) {
                $fechaEmision = DateTime::createFromFormat('d/m/Y', $_POST['RD_iptFechaEmision']);
                $fechaVencimiento = DateTime::createFromFormat('d/m/Y', $_POST['RD_iptFechaVencimiento']);

                $dataDocumentoUpdate = [
                    'dcu_ema_id'            => $_POST['RD_iptEmpresaArea'],
                    'dcu_loc_id'            => $_POST['RD_iptLocalidad'],
                    'dcu_dtm_id'            => $_POST['RD_iptTipoMotivo'],
                    'dcu_fecha_emision'     => $fechaEmision->format('Y-m-d'),
                    'dcu_hora_emision'      => $fechaEmision->format('H:i:s'),
                    'dcu_fecha_vencimiento' => $fechaVencimiento->format('Y-m-d'),
                    'dcu_referencia'        => $_POST['RD_iptReferencia'],
                    'dcu_tim_id'            => $_POST['RD_iptTipoMoneda'],
                    'dcu_importe'           => $_POST['RD_iptImporte'],
                    'dcu_importe_neto'      => $_POST['RD_iptImporte'],
                    'dcu_importe_aplicable' => $_POST['RD_iptImporte'],
                    'dcu_dtp_id'            => $_POST['RD_iptTipoPago'],
                    'dcu_dfp_id'            => $_POST['RD_iptFormaPago'],
                    //'dcu_pdi_id'          => $_POST['RD_iptPeriodoSemana'],
                    'dcu_observacion'       => $_POST['RD_iptObservacion']
                ];
                
                if($_POST['RD_iptBloqueo'])
				{
					$dataDocumentoUpdate['dcu_bloqueo'] = 1;
				}else{
					$dataDocumentoUpdate['dcu_bloqueo'] = 0;
				}

                //Agregado
                $rsDcnDocumento = $tblDcnDocumento->getRow(['dcu_id' => $_POST['RD_iptIdDocumento']]);

                if ($rsDcnDocumento['dcu_version'] == 2) {
                    $nuevoImporte = $_POST['RD_iptImporte'];
                    $cantidadOrden = 0;
                    $tblOrdenPago = new Documentos_Ds_DcnDocumentoOrdenPago();
                    $rsData = $tblOrdenPago->getRow(['op_dcu_id' => $_POST['RD_iptIdDocumento']]);
                    $rsdato =  (new Select())->from(['dop' => TBL_DCN_DOCUMENTO_ORDEN_PAGO])
                        ->where('dop.op_dcu_id = ' . $_POST['RD_iptIdDocumento'] . '')
                        ->order('dop.op_estado desc')
                        ->fetchAll();

                    foreach ($rsdato as $item) {
                        if ($item->op_estado != DCN_ORDEN_ESTADO_ID_ANULADO && $item->op_eliminado != 1) {
                            $cantidadOrden++;
                        }
                    }

                    if ($cantidadOrden == 1) {
                        foreach ($rsdato as $item) {
                            R::update(TBL_DCN_DOCUMENTO_ORDEN_PAGO, ['op_importe_total' => $nuevoImporte, 'op_importe' => $nuevoImporte], 'op_id', $item->op_id);
                        }
                    } else {
                        if ($rsData['op_importe_total'] > $nuevoImporte) {
                            foreach ($rsdato as $item) {
                                if (
                                    $item->op_estado != DCN_ORDEN_ESTADO_ID_ANULADO && $item->op_eliminado != 1 && $item->op_estado != DCN_ORDEN_ESTADO_ID_PAGADO
                                    && $item->op_estado != DCN_ORDEN_ESTADO_ID_PROGRAMADO && $item->op_estado != DCN_ORDEN_ESTADO_ID_REPROGRAMADO
                                ) {

                                    $importeNoPagado = $importeNoPagado + $item->op_importe;
                                } elseif (
                                    $item->op_estado == DCN_ORDEN_ESTADO_ID_PAGADO && $item->op_estado != DCN_ORDEN_ESTADO_ID_PROGRAMADO &&
                                    $item->op_estado != DCN_ORDEN_ESTADO_ID_REPROGRAMADO
                                ) {

                                    $importePagado = $importePagado + $item->op_importe;
                                }
                            }
                            if ($importePagado > $nuevoImporte) {
                                print('No se permite editar, Anular alguna letra');
                                exit();
                            } else {
                                $importe = 0;
                                $tope = $nuevoImporte - $importePagado;
                                foreach ($rsdato as $item) {
                                    if (
                                        $item->op_estado != DCN_ORDEN_ESTADO_ID_ANULADO && $item->op_eliminado != 1 && $item->op_estado != DCN_ORDEN_ESTADO_ID_PAGADO
                                        && $item->op_estado != DCN_ORDEN_ESTADO_ID_PROGRAMADO && $item->op_estado != DCN_ORDEN_ESTADO_ID_REPROGRAMADO
                                    ) {
                                        if ($tope > $importe) {
                                            $importe = $importe + $item->op_importe;
                                            $primerosKey[] = $item->op_id;
                                        } else {
                                            $utlimosKey[] = $item->op_id;
                                        }
                                    }
                                }
                                if (count($primerosKey) > 0) {
                                    if ($importe != $tope) {
                                        $ordenPago = $tblOrdenPago->getRow(['op_id' => $primerosKey[count($primerosKey) - 1]]);
                                        foreach ($primerosKey as $key => $item) {
                                            if ($key != (count($primerosKey) - 1)) {
                                                $ordenImp = $tblOrdenPago->getRow(['op_id' => $primerosKey[$key]]);
                                                $acumulado = $acumulado + $ordenImp['op_importe'];
                                            }
                                        }
                                        $valorN = $nuevoImporte - ($acumulado + $importePagado);

                                        R::update(TBL_DCN_DOCUMENTO_ORDEN_PAGO, ['op_importe' => $valorN], 'op_id', $primerosKey[count($primerosKey) - 1]);
                                        foreach ($rsdato as $item) {
                                            R::update(TBL_DCN_DOCUMENTO_ORDEN_PAGO, ['op_importe_total' => $nuevoImporte], 'op_id', $item->op_id);
                                        }
                                    }
                                }

                                if (count($utlimosKey) > 0) {
                                    foreach ($utlimosKey as $key => $item) {

                                        R::update(TBL_DCN_DOCUMENTO_ORDEN_PAGO, ['op_eliminado' => 1], 'op_id', $utlimosKey[$key]);
                                        foreach ($rsdato as $item) {
                                            R::update(TBL_DCN_DOCUMENTO_ORDEN_PAGO, ['op_importe_total' => $nuevoImporte], 'op_id', $item->op_id);
                                        }
                                    }
                                }
                            }
                        } elseif ($rsData['op_importe_total'] < $nuevoImporte) {
                            if (count($rsdato) == 1) {
                                $listaguardado = [
                                    'op_importe'           => $nuevoImporte,
                                    'op_importe_total'     => $nuevoImporte,
                                    'op_usu_id_creador'    => $_SESSION[FE_USER_SESSION]['usu_id'],
                                    'op_prs_id_creador'    => $_SESSION[FE_USER_SESSION]['usu_prs_id'],
                                ];
                                foreach ($rsdato as $item) {
                                    R::update(TBL_DCN_DOCUMENTO_ORDEN_PAGO, $listaguardado, 'op_id', $item->op_id);
                                }
                            } else {
                                $rsdatoFecha =  (new Select())->from(['dop' => TBL_DCN_DOCUMENTO_ORDEN_PAGO])
                                    ->where('dop.op_dcu_id = ' . $_POST['RD_iptIdDocumento'] . '')
                                    ->where('dop.op_estado != 5')
                                    ->order('dop.op_importe asc')
                                    ->fetchAll();

                                $sem_pdi_id = $rsdato[count($rsdatoFecha) - 1]->op_pdi_id + 1;

                                $rsSemana = (new Select())->from(['iso' => TBL_PERIODO_SEMANA_ISO])
                                    ->where('pdi_id = ' . $sem_pdi_id . '')
                                    ->fetchRow();


                                $periodoSemana = $rsSemana->pdi_id;

                                $listaguardado = [
                                    'op_dcu_id'            => $_POST['RD_iptIdDocumento'],
                                    'op_pdi_id'            => $periodoSemana,
                                    'op_fecha_venc'        => $rsSemana->pdi_fecha_fin,
                                    'op_importe'           => $nuevoImporte - $rsData['op_importe_total'],
                                    'op_estado'            => 0,
                                    'op_importe_total'     => $nuevoImporte,
                                    'op_usu_id_creador'    => $_SESSION[FE_USER_SESSION]['usu_id'],
                                    'op_prs_id_creador'    => $_SESSION[FE_USER_SESSION]['usu_prs_id'],
                                ];
                                foreach ($rsdato as $item) {
                                    R::update(TBL_DCN_DOCUMENTO_ORDEN_PAGO, ['op_importe_total' => $nuevoImporte], 'op_id', $item->op_id);
                                }
                                $tblOrdenPago->insert($listaguardado);
                            }
                        }
                    }
                }
                //Fin
                
                $rsDocumentoAnt  = $tblDcnDocumento->getRow(['dcu_id' => $_POST['RD_iptIdDocumento']]);

                $tblDcnDocumento->update($dataDocumentoUpdate, ['conditions' => 'dcu_id = ?', 'bind' => [$_POST['RD_iptIdDocumento']]]);

                // Registro sucesos
                global $scs;

                $scs->registrarSuceso(PROC_DOCUMENTO, $_POST['RD_iptIdDocumento'], HITO_DOCUMENTO_EDITADO, $_SESSION[FE_USER_SESSION]['__persona_empresa']['emp_id'], $_SESSION[FE_USER_SESSION]['__persona_empresa_area']['ema_id']);
                
                $tblDcnDocumentoAccion = new Documentos_Ds_DcnDocumentoOrdenPagoAccion();
                $fechaRegistro = new DateTime();
                
                $datosDocumentoAccion = [
                	'opa_op_id'             => $idOrdenDocumento['op_id'],
                	'opa_usu_id'            => $_SESSION[FE_USER_SESSION]['usu_id'],
                	'opa_fecha_registro'    => $fechaRegistro->format('Y-m-d'),
                	'opa_hora_registro'     => $fechaRegistro->format('H:i:s')
                ];
                
            	if($_POST['RD_iptBloqueo'])
				{
                	
                	$datosDocumentoAccion['opa_tipo'] = DCN_DOCUMENTO_ESTADO_ID_BLOQUEO;
                	
				}else{
					
					$datosDocumentoAccion['opa_tipo'] = DCN_DOCUMENTO_ESTADO_ID_DESBLOQUEO;
					
				}
				
				if($rsDocumentoAnt['dcu_bloqueo'] != $dataDocumentoUpdate['dcu_bloqueo']){
					
					$tblDcnDocumentoAccion->insert($datosDocumentoAccion);
					
				}

                if ($_POST['idFondoDetalle'] != '') {
                    $dataFondoDetalle = [
                        'fod_monto_estimado'    => $_POST['RD_iptImporte'],
                        'fod_monto_real'        => $_POST['RD_iptImporte'],
                    ];
                    (new R())->update(TBL_FONDO_DETALLE, $dataFondoDetalle, 'fod_id', $_POST['idFondoDetalle']);
                }

                $response = ['status' => 2];
                echo json_encode($response);
                exit();
            } elseif ($_POST['RD_iptTipoDocumento'] == ID_TIPO_DOC_COMPROBANTE_PAGO_BANCARIO) {
                $fechaEmision = DateTime::createFromFormat('d/m/Y', $_POST['RD_iptFechaEmision']);
                $fechaVencimiento = DateTime::createFromFormat('d/m/Y', $_POST['RD_iptFechaVencimiento']);

                $dataDocumentoUpdate = [
                    'dcu_ema_id'            => $_POST['RD_iptEmpresaArea'],
                    'dcu_loc_id'            => $_POST['RD_iptLocalidad'],
                    'dcu_numero_recibo'     => $_POST['RD_iptNumeroReciboDocumento'],
                    'dcu_codigo_cda'        => $_POST['RD_iptCodigoCdaDocumento'],
                    'dcu_numero_suce'       => $_POST['RD_ipNumeroSuceDocumento'],
                    'dcu_fecha_emision'     => $fechaEmision->format('Y-m-d'),
                    'dcu_hora_emision'      => $fechaEmision->format('H:i:s'),
                    'dcu_fecha_vencimiento' => $fechaVencimiento->format('Y-m-d'),
                    'dcu_referencia'        => $_POST['RD_iptReferencia'],
                    'dcu_tim_id'            => $_POST['RD_iptTipoMoneda'],
                    'dcu_importe'           => $_POST['RD_iptImporte'],
                    'dcu_importe_neto'      => $_POST['RD_iptImporte'],
                    'dcu_importe_aplicable' => $_POST['RD_iptImporte'],
                    //'dcu_pdi_id'          => $_POST['RD_iptPeriodoSemana'],
                    'dcu_observacion'       => $_POST['RD_iptObservacion']
                ];
                
                if($_POST['RD_iptBloqueo'])
				{
					$dataDocumentoUpdate['dcu_bloqueo'] = 1;
				}else{
					$dataDocumentoUpdate['dcu_bloqueo'] = 0;
				}
                //Agregado
                $rsDcnDocumento = $tblDcnDocumento->getRow(['dcu_id' => $_POST['RD_iptIdDocumento']]);

                if ($rsDcnDocumento['dcu_version'] == 2) {
                    $nuevoImporte = $_POST['RD_iptImporte'];
                    $cantidadOrden = 0;
                    $tblOrdenPago = new Documentos_Ds_DcnDocumentoOrdenPago();
                    $rsData = $tblOrdenPago->getRow(['op_dcu_id' => $_POST['RD_iptIdDocumento']]);
                    $rsdato =  (new Select())->from(['dop' => TBL_DCN_DOCUMENTO_ORDEN_PAGO])
                        ->where('dop.op_dcu_id = ' . $_POST['RD_iptIdDocumento'] . '')
                        ->order('dop.op_estado desc')
                        ->fetchAll();

                    foreach ($rsdato as $item) {
                        if ($item->op_estado != DCN_ORDEN_ESTADO_ID_ANULADO && $item->op_eliminado != 1) {
                            $cantidadOrden++;
                        }
                    }

                    if ($cantidadOrden == 1) {
                        foreach ($rsdato as $item) {
                            R::update(TBL_DCN_DOCUMENTO_ORDEN_PAGO, ['op_importe_total' => $nuevoImporte, 'op_importe' => $nuevoImporte], 'op_id', $item->op_id);
                        }
                    } else {
                        if ($rsData['op_importe_total'] > $nuevoImporte) {
                            foreach ($rsdato as $item) {
                                if (
                                    $item->op_estado != DCN_ORDEN_ESTADO_ID_ANULADO && $item->op_eliminado != 1 && $item->op_estado != DCN_ORDEN_ESTADO_ID_PAGADO
                                    && $item->op_estado != DCN_ORDEN_ESTADO_ID_PROGRAMADO && $item->op_estado != DCN_ORDEN_ESTADO_ID_REPROGRAMADO
                                ) {

                                    $importeNoPagado = $importeNoPagado + $item->op_importe;
                                } elseif (
                                    $item->op_estado == DCN_ORDEN_ESTADO_ID_PAGADO && $item->op_estado != DCN_ORDEN_ESTADO_ID_PROGRAMADO &&
                                    $item->op_estado != DCN_ORDEN_ESTADO_ID_REPROGRAMADO
                                ) {

                                    $importePagado = $importePagado + $item->op_importe;
                                }
                            }
                            if ($importePagado > $nuevoImporte) {
                                print('No se permite editar, Anular alguna letra');
                                exit();
                            } else {
                                $importe = 0;
                                $tope = $nuevoImporte - $importePagado;
                                foreach ($rsdato as $item) {
                                    if (
                                        $item->op_estado != DCN_ORDEN_ESTADO_ID_ANULADO && $item->op_eliminado != 1 && $item->op_estado != DCN_ORDEN_ESTADO_ID_PAGADO
                                        && $item->op_estado != DCN_ORDEN_ESTADO_ID_PROGRAMADO && $item->op_estado != DCN_ORDEN_ESTADO_ID_REPROGRAMADO
                                    ) {
                                        if ($tope > $importe) {
                                            $importe = $importe + $item->op_importe;
                                            $primerosKey[] = $item->op_id;
                                        } else {
                                            $utlimosKey[] = $item->op_id;
                                        }
                                    }
                                }
                                if (count($primerosKey) > 0) {
                                    if ($importe != $tope) {
                                        $ordenPago = $tblOrdenPago->getRow(['op_id' => $primerosKey[count($primerosKey) - 1]]);
                                        foreach ($primerosKey as $key => $item) {
                                            if ($key != (count($primerosKey) - 1)) {
                                                $ordenImp = $tblOrdenPago->getRow(['op_id' => $primerosKey[$key]]);
                                                $acumulado = $acumulado + $ordenImp['op_importe'];
                                            }
                                        }
                                        $valorN = $nuevoImporte - ($acumulado + $importePagado);

                                        R::update(TBL_DCN_DOCUMENTO_ORDEN_PAGO, ['op_importe' => $valorN], 'op_id', $primerosKey[count($primerosKey) - 1]);
                                        foreach ($rsdato as $item) {
                                            R::update(TBL_DCN_DOCUMENTO_ORDEN_PAGO, ['op_importe_total' => $nuevoImporte], 'op_id', $item->op_id);
                                        }
                                    }
                                }

                                if (count($utlimosKey) > 0) {
                                    foreach ($utlimosKey as $key => $item) {

                                        R::update(TBL_DCN_DOCUMENTO_ORDEN_PAGO, ['op_eliminado' => 1], 'op_id', $utlimosKey[$key]);
                                        foreach ($rsdato as $item) {
                                            R::update(TBL_DCN_DOCUMENTO_ORDEN_PAGO, ['op_importe_total' => $nuevoImporte], 'op_id', $item->op_id);
                                        }
                                    }
                                }
                            }
                        } elseif ($rsData['op_importe_total'] < $nuevoImporte) {
                            if (count($rsdato) == 1) {
                                $listaguardado = [
                                    'op_importe'           => $nuevoImporte,
                                    'op_importe_total'     => $nuevoImporte,
                                    'op_usu_id_creador'    => $_SESSION[FE_USER_SESSION]['usu_id'],
                                    'op_prs_id_creador'    => $_SESSION[FE_USER_SESSION]['usu_prs_id'],
                                ];
                                foreach ($rsdato as $item) {
                                    R::update(TBL_DCN_DOCUMENTO_ORDEN_PAGO, $listaguardado, 'op_id', $item->op_id);
                                }
                            } else {
                                $rsdatoFecha =  (new Select())->from(['dop' => TBL_DCN_DOCUMENTO_ORDEN_PAGO])
                                    ->where('dop.op_dcu_id = ' . $_POST['RD_iptIdDocumento'] . '')
                                    ->where('dop.op_estado != 5')
                                    ->order('dop.op_importe asc')
                                    ->fetchAll();

                                $sem_pdi_id = $rsdato[count($rsdatoFecha) - 1]->op_pdi_id + 1;

                                $rsSemana = (new Select())->from(['iso' => TBL_PERIODO_SEMANA_ISO])
                                    ->where('pdi_id = ' . $sem_pdi_id . '')
                                    ->fetchRow();


                                $periodoSemana = $rsSemana->pdi_id;

                                $listaguardado = [
                                    'op_dcu_id'            => $_POST['RD_iptIdDocumento'],
                                    'op_pdi_id'            => $periodoSemana,
                                    'op_fecha_venc'        => $rsSemana->pdi_fecha_fin,
                                    'op_importe'           => $nuevoImporte - $rsData['op_importe_total'],
                                    'op_estado'            => 0,
                                    'op_importe_total'     => $nuevoImporte,
                                    'op_usu_id_creador'    => $_SESSION[FE_USER_SESSION]['usu_id'],
                                    'op_prs_id_creador'    => $_SESSION[FE_USER_SESSION]['usu_prs_id'],
                                ];
                                foreach ($rsdato as $item) {
                                    R::update(TBL_DCN_DOCUMENTO_ORDEN_PAGO, ['op_importe_total' => $nuevoImporte], 'op_id', $item->op_id);
                                }
                                $tblOrdenPago->insert($listaguardado);
                            }
                        }
                    }
                }
                //Fin
                
                $rsDocumentoAnt  = $tblDcnDocumento->getRow(['dcu_id' => $_POST['RD_iptIdDocumento']]);

                $tblDcnDocumento->update($dataDocumentoUpdate, ['conditions' => 'dcu_id = ?', 'bind' => [$_POST['RD_iptIdDocumento']]]);

                // Registro sucesos
                global $scs;

                $scs->registrarSuceso(PROC_DOCUMENTO, $_POST['RD_iptIdDocumento'], HITO_DOCUMENTO_EDITADO, $_SESSION[FE_USER_SESSION]['__persona_empresa']['emp_id'], $_SESSION[FE_USER_SESSION]['__persona_empresa_area']['ema_id']);
                
                $tblDcnDocumentoAccion = new Documentos_Ds_DcnDocumentoOrdenPagoAccion();
                $fechaRegistro = new DateTime();
                
                $datosDocumentoAccion = [
                	'opa_op_id'             => $idOrdenDocumento['op_id'],
                	'opa_usu_id'            => $_SESSION[FE_USER_SESSION]['usu_id'],
                	'opa_fecha_registro'    => $fechaRegistro->format('Y-m-d'),
                	'opa_hora_registro'     => $fechaRegistro->format('H:i:s')
                ];
                
            	if($_POST['RD_iptBloqueo'])
				{
                	
                	$datosDocumentoAccion['opa_tipo'] = DCN_DOCUMENTO_ESTADO_ID_BLOQUEO;
                	
				}else{
					
					$datosDocumentoAccion['opa_tipo'] = DCN_DOCUMENTO_ESTADO_ID_DESBLOQUEO;
					
				}
				
				if($rsDocumentoAnt['dcu_bloqueo'] != $dataDocumentoUpdate['dcu_bloqueo']){
					
					$tblDcnDocumentoAccion->insert($datosDocumentoAccion);
					
				}

                $response = ['status' => 2];
                echo json_encode($response);
                exit();
            } elseif ($_POST['RD_iptTipoDocumento'] == ID_TIPO_DOC_PLANILLA_MOVILIDAD) {
                $fechaEmision = DateTime::createFromFormat('d/m/Y', $_POST['RD_iptFechaEmision']);
                $fechaVencimiento = DateTime::createFromFormat('d/m/Y', $_POST['RD_iptFechaVencimiento']);
                $dataDocumentoUpdate = [
                    'dcu_importe'       => $_POST['RD_iptImporte'],
                    'dcu_importe_neto'  => $_POST['RD_iptImporte']
                ];
                
                if($_POST['RD_iptBloqueo'])
				{
					$dataDocumentoUpdate['dcu_bloqueo'] = 1;
				}else{
					$dataDocumentoUpdate['dcu_bloqueo'] = 0;
				}

                //AGREGADO para la edicion de improte de un documento
                $rsDcnDocumento = $tblDcnDocumento->getRow(['dcu_id' => $_POST['RD_iptIdDocumento']]);

                if ($rsDcnDocumento['dcu_version'] == 2) {
                    $nuevoImporte = $_POST['RD_iptImporte'];
                    $cantidadOrden = 0;
                    $tblOrdenPago = new Documentos_Ds_DcnDocumentoOrdenPago();
                    $rsData = $tblOrdenPago->getRow(['op_dcu_id' => $_POST['RD_iptIdDocumento']]);
                    $rsdato =  (new Select())->from(['dop' => TBL_DCN_DOCUMENTO_ORDEN_PAGO])
                        ->where('dop.op_dcu_id = ' . $_POST['RD_iptIdDocumento'] . '')
                        ->order('dop.op_estado desc')
                        ->fetchAll();

                    foreach ($rsdato as $item) {
                        if ($item->op_estado != DCN_ORDEN_ESTADO_ID_ANULADO && $item->op_eliminado != 1) {
                            $cantidadOrden++;
                        }
                    }

                    if ($cantidadOrden == 1) {
                        foreach ($rsdato as $item) {
                            R::update(TBL_DCN_DOCUMENTO_ORDEN_PAGO, ['op_importe_total' => $nuevoImporte, 'op_importe' => $nuevoImporte], 'op_id', $item->op_id);
                        }
                    } else {
                        if ($rsData['op_importe_total'] > $nuevoImporte) {
                            foreach ($rsdato as $item) {
                                if ($item->op_estado != DCN_ORDEN_ESTADO_ID_ANULADO && $item->op_eliminado != 1 && $item->op_estado != DCN_ORDEN_ESTADO_ID_PAGADO && $item->op_estado != DCN_ORDEN_ESTADO_ID_PROGRAMADO && $item->op_estado != DCN_ORDEN_ESTADO_ID_REPROGRAMADO) {
                                    $importeNoPagado = $importeNoPagado + $item->op_importe;
                                } elseif ($item->op_estado == DCN_ORDEN_ESTADO_ID_PAGADO && $item->op_estado != DCN_ORDEN_ESTADO_ID_PROGRAMADO && $item->op_estado != DCN_ORDEN_ESTADO_ID_REPROGRAMADO) {
                                    $importePagado = $importePagado + $item->op_importe;
                                }
                            }
                            if ($importePagado > $nuevoImporte) {
                                print('No se permite editar, Anular alguna letra');
                                exit();
                            } else {
                                $importe = 0;
                                $tope = $nuevoImporte - $importePagado;
                                foreach ($rsdato as $item) {
                                    if ($item->op_estado != DCN_ORDEN_ESTADO_ID_ANULADO && $item->op_eliminado != 1 && $item->op_estado != DCN_ORDEN_ESTADO_ID_PAGADO && $item->op_estado != DCN_ORDEN_ESTADO_ID_PROGRAMADO && $item->op_estado != DCN_ORDEN_ESTADO_ID_REPROGRAMADO) {
                                        if ($tope > $importe) {
                                            $importe = $importe + $item->op_importe;
                                            $primerosKey[] = $item->op_id;
                                        } else {
                                            $utlimosKey[] = $item->op_id;
                                        }
                                    }
                                }
                                if (count($primerosKey) > 0) {
                                    if ($importe != $tope) {
                                        $ordenPago = $tblOrdenPago->getRow(['op_id' => $primerosKey[count($primerosKey) - 1]]);
                                        foreach ($primerosKey as $key => $item) {
                                            if ($key != (count($primerosKey) - 1)) {
                                                $ordenImp = $tblOrdenPago->getRow(['op_id' => $primerosKey[$key]]);
                                                $acumulado = $acumulado + $ordenImp['op_importe'];
                                            }
                                        }
                                        $valorN = $nuevoImporte - ($acumulado + $importePagado);

                                        R::update(TBL_DCN_DOCUMENTO_ORDEN_PAGO, ['op_importe' => $valorN], 'op_id', $primerosKey[count($primerosKey) - 1]);
                                        foreach ($rsdato as $item) {
                                            R::update(TBL_DCN_DOCUMENTO_ORDEN_PAGO, ['op_importe_total' => $nuevoImporte], 'op_id', $item->op_id);
                                        }
                                    }
                                }

                                if (count($utlimosKey) > 0) {
                                    foreach ($utlimosKey as $key => $item) {
                                        R::update(TBL_DCN_DOCUMENTO_ORDEN_PAGO, ['op_eliminado' => 1], 'op_id', $utlimosKey[$key]);
                                        foreach ($rsdato as $item) {
                                            R::update(TBL_DCN_DOCUMENTO_ORDEN_PAGO, ['op_importe_total' => $nuevoImporte], 'op_id', $item->op_id);
                                        }
                                    }
                                }
                            }
                        } elseif ($rsData['op_importe_total'] < $nuevoImporte) {
                            if (count($rsdato) == 1) {
                                $listaguardado = [
                                    'op_importe'           => $nuevoImporte,
                                    'op_importe_total'     => $nuevoImporte,
                                    'op_usu_id_creador'    => $_SESSION[FE_USER_SESSION]['usu_id'],
                                    'op_prs_id_creador'    => $_SESSION[FE_USER_SESSION]['usu_prs_id'],
                                ];
                                foreach ($rsdato as $item) {
                                    R::update(TBL_DCN_DOCUMENTO_ORDEN_PAGO, $listaguardado, 'op_id', $item->op_id);
                                }
                            } else {
                                $rsdatoFecha =  (new Select())->from(['dop' => TBL_DCN_DOCUMENTO_ORDEN_PAGO])
                                    ->where('dop.op_dcu_id = ' . $_POST['RD_iptIdDocumento'] . '')
                                    ->where('dop.op_estado != 5')
                                    ->order('dop.op_importe asc')
                                    ->fetchAll();

                                $sem_pdi_id = $rsdato[count($rsdatoFecha) - 1]->op_pdi_id + 1;

                                $rsSemana = (new Select())->from(['iso' => TBL_PERIODO_SEMANA_ISO])
                                    ->where('pdi_id = ' . $sem_pdi_id . '')
                                    ->fetchRow();


                                $periodoSemana = $rsSemana->pdi_id;

                                $listaguardado = [
                                    'op_dcu_id'            => $_POST['RD_iptIdDocumento'],
                                    'op_pdi_id'            => $periodoSemana,
                                    'op_fecha_venc'        => $rsSemana->pdi_fecha_fin,
                                    'op_importe'           => $nuevoImporte - $rsData['op_importe_total'],
                                    'op_estado'            => 0,
                                    'op_importe_total'     => $nuevoImporte,
                                    'op_usu_id_creador'    => $_SESSION[FE_USER_SESSION]['usu_id'],
                                    'op_prs_id_creador'    => $_SESSION[FE_USER_SESSION]['usu_prs_id'],
                                ];
                                foreach ($rsdato as $item) {
                                    R::update(TBL_DCN_DOCUMENTO_ORDEN_PAGO, ['op_importe_total' => $nuevoImporte], 'op_id', $item->op_id);
                                }
                                $tblOrdenPago->insert($listaguardado);
                            }
                        }
                    }
                }
                //FIN
                
                $rsDocumentoAnt  = $tblDcnDocumento->getRow(['dcu_id' => $_POST['RD_iptIdDocumento']]);

                $tblDcnDocumento->update($dataDocumentoUpdate, ['conditions' => 'dcu_id = ?', 'bind' => [$_POST['RD_iptIdDocumento']]]);

                // Registro sucesos
                global $scs;

                $scs->registrarSuceso(PROC_DOCUMENTO, $_POST['RD_iptIdDocumento'], HITO_DOCUMENTO_EDITADO, $_SESSION[FE_USER_SESSION]['__persona_empresa']['emp_id'], $_SESSION[FE_USER_SESSION]['__persona_empresa_area']['ema_id']);
                
                $tblDcnDocumentoAccion = new Documentos_Ds_DcnDocumentoOrdenPagoAccion();
                $fechaRegistro = new DateTime();
                
                $datosDocumentoAccion = [
                	'opa_op_id'             => $idOrdenDocumento['op_id'],
                	'opa_usu_id'            => $_SESSION[FE_USER_SESSION]['usu_id'],
                	'opa_fecha_registro'    => $fechaRegistro->format('Y-m-d'),
                	'opa_hora_registro'     => $fechaRegistro->format('H:i:s')
                ];
                
            	if($_POST['RD_iptBloqueo'])
				{
                	
                	$datosDocumentoAccion['opa_tipo'] = DCN_DOCUMENTO_ESTADO_ID_BLOQUEO;
                	
				}else{
					
					$datosDocumentoAccion['opa_tipo'] = DCN_DOCUMENTO_ESTADO_ID_DESBLOQUEO;
					
				}
				
				if($rsDocumentoAnt['dcu_bloqueo'] != $dataDocumentoUpdate['dcu_bloqueo']){
					
					$tblDcnDocumentoAccion->insert($datosDocumentoAccion);
					
				}

                if ($_POST['idFondoDetalle'] != '') {
                    $dataFondoDetalle = [
                        'fod_monto_estimado'    => $_POST['RD_iptImporte'],
                        'fod_monto_real'        => $_POST['RD_iptImporte'],
                    ];
                    (new R())->update(TBL_FONDO_DETALLE, $dataFondoDetalle, 'fod_id', $_POST['idFondoDetalle']);
                }

                $response = ['status' => 2];
                echo json_encode($response);
                exit();
            } else {
                print_r('Error en el tipo de documento');
                exit();
            }
        }
    }

    public function actualizarDocumento()
    {
        header('Content-Type: application/json');

        if ($_POST['RD_iptIdFondoDetalle'] != '') // VIA FONDOS
        {
            if ($_POST['RD_iptTipoDocumento'] == ID_TIPO_DOC_FACTURA_ELECTRONICA) {
                if ($_POST['RD_iptContiene'] == 0) {
                    $error['RD_iptContiene'] = 'Seleccione una opcion';
                }
            } elseif ($_POST['RD_iptTipoDocumento'] == ID_TIPO_DOC_FACTURA_MANUAL) {
                if ($_POST['RD_iptFechaVencimiento'] == '') {
                    $error['RD_iptFechaVencimiento'] = 'Ingrese fecha de vencimiento';
                }
                if ($_POST['RD_iptImporte'] == '') {
                    $error['RD_iptImporte'] = 'Ingrese un importe';
                }
                if ($_POST['RD_iptContiene'] == 0) {
                    $error['RD_iptContiene'] = 'Seleccione una opción';
                }
                if ($_POST['RD_iptEmpresa'] != 0 && $_POST['RD_iptNumeroIdentidadRemitente'] != '') {
                    $tblEmpresa = new Empresas_Ds_Empresa();
                    $rsEmpresa = $tblEmpresa->getEmpresaRuc($_POST['RD_iptNumeroIdentidadRemitente']);

                    if ($rsEmpresa) {
                        if ($rsEmpresa['emp_id'] == $_POST['RD_iptEmpresa']) {
                            $error['RD_iptNumeroIdentidadRemitente'] = 'No puede ser la misma empresa';
                        }
                    }
                }
            } elseif ($_POST['RD_iptTipoDocumento'] == ID_TIPO_DOC_FACTURA_POR_REGULARIZAR) {
                if ($_POST['RD_iptImporte'] == '') {
                    $error['RD_iptImporte'] = 'Ingrese el importe';
                }
            } elseif ($_POST['RD_iptTipoDocumento'] == ID_TIPO_DOC_PLANILLA_MOVILIDAD) {
                if ($_POST['RD_iptImporte'] == '') {
                    $error['RD_iptImporte'] = 'Ingrese el importe';
                }
            } elseif ($_POST['RD_iptTipoDocumento'] == ID_TIPO_DOC_RECIBO_HONORARIO_ELECTRONICO) {
                if ($_POST['RD_iptFechaVencimiento'] == '') {
                    $error['RD_iptFechaVencimiento'] = 'Ingrese la fecha de vencimiento';
                }
                if ($_POST['RD_iptReferencia'] == '') {
                    $error['RD_iptReferencia'] = 'Ingrese una referencia';
                }
            } elseif ($_POST['RD_iptTipoDocumento'] == ID_TIPO_DOC_FACTURA_NO_DOMICILIADA || $_POST['RD_iptTipoDocumento'] == ID_TIPO_DOC_OTRO_DOCUMENTO) {
                if ($_POST['RD_iptNombreRemitente'] == '') {
                    $error['RD_iptNombreRemitente'] = 'Ingrese el nombre del remitente';
                }
                if ($_POST['RD_iptNumeroDocumento'] == '') {
                    $error['RD_iptNumeroDocumento'] = 'Ingrese el número de documento';
                }
                if ($_POST['RD_iptFechaEmision'] == '') {
                    $error['RD_iptFechaEmision'] = 'Ingrese fecha de emision';
                }
                if ($_POST['RD_iptFechaVencimiento'] == '') {
                    $error['RD_iptFechaVencimiento'] = 'Ingrese fecha de vencimiento';
                }
                if ($_POST['RD_iptImporte'] == '') {
                    $error['RD_iptImporte'] = 'Ingrese un importe';
                }
                if ($_POST['RD_iptEmpresa'] != 0 && $_POST['RD_iptNumeroIdentidadRemitente'] != '') {
                    $tblEmpresa = new Empresas_Ds_Empresa();
                    $rsEmpresa = $tblEmpresa->getEmpresaRuc($_POST['RD_iptNumeroIdentidadRemitente']);

                    if ($rsEmpresa) {
                        if ($rsEmpresa['emp_id'] == $_POST['RD_iptEmpresa']) {
                            $error['RD_iptNumeroIdentidadRemitente'] = 'No puede ser la misma empresa';
                        }
                    }
                }
            } elseif ($_POST['RD_iptTipoDocumento'] == ID_TIPO_DOC_PLANILLA || $_POST['RD_iptTipoDocumento'] == ID_TIPO_DOC_TRIBUTO) {
                if ($_POST['RD_iptTipoMotivo'] == 0) {
                    $error['RD_iptTipoMotivo'] = 'Seleccione un motivo';
                }
                if ($_POST['RD_iptReferencia'] == '') {
                    $error['RD_iptReferencia'] = 'Ingrese la referencia';
                }
                if ($_POST['RD_iptFechaEmision'] == '') {
                    $error['RD_iptFechaEmision'] = 'Ingrese fecha de emision';
                }
                if ($_POST['RD_iptFechaVencimiento'] == '') {
                    $error['RD_iptFechaVencimiento'] = 'Ingrese fecha de vencimiento';
                }
                if ($_POST['RD_iptImporte'] == '') {
                    $error['RD_iptImporte'] = 'Ingrese un importe';
                }
            } elseif ($_POST['RD_iptTipoDocumento'] == ID_TIPO_DOC_COMPROBANTE_PAGO_BANCARIO) {
                if ($_POST['RD_iptCodigoCdaDocumento'] == '') {
                    $error['RD_iptCodigoCdaDocumento'] = 'Ingrese el numero de codigo CDA';
                }
                if ($_POST['RD_iptFechaEmision'] == '') {
                    $error['RD_iptFechaEmision'] = 'Ingrese fecha de emision';
                }
                if ($_POST['RD_iptFechaVencimiento'] == '') {
                    $error['RD_iptFechaVencimiento'] = 'Ingrese fecha de vencimiento';
                }
                if ($_POST['RD_iptReferencia'] == '') {
                    $error['RD_iptReferencia'] = 'Ingrese la referencia';
                }
                if ($_POST['RD_iptImporte'] == '') {
                    $error['RD_iptImporte'] = 'Ingrese un importe';
                }
            } else {
                print_r('Error en el tipo de documento');
                exit();
            }
        } else // VIA DOCUMENTOS
        {
            if ($_POST['RD_iptEmpresaArea'] == 0) {
                $error['RD_iptEmpresaArea'] = 'Seleccione un area';
            }
            if ($_POST['RD_iptLocalidad'] == 0) {
                $error['RD_iptLocalidad'] = 'Seleccione una localidad';
            }
            if ($_POST['RD_iptTipoDocumento'] == ID_TIPO_DOC_FACTURA_ELECTRONICA) {
                if ($_POST['RD_iptTipoPago'] == 0) {
                    $error['RD_iptTipoPago'] = 'Ingrese un tipo de pago';
                }
                if ($_POST['RD_iptFormaPago'] == 0) {
                    $error['RD_iptFormaPago'] = 'Ingrese una forma de pago';
                }
                if ($_POST['RD_iptContiene'] == 0) {
                    $error['RD_iptContiene'] = 'Ingrese el dato';
                }
            } elseif ($_POST['RD_iptTipoDocumento'] == ID_TIPO_DOC_FACTURA_MANUAL) {
                if ($_POST['RD_iptEmpresa'] == 0) {
                    $error['RD_iptEmpresa'] = 'Seleccione la empresa';
                }
                if ($_POST['RD_iptNumeroIdentidadRemitente'] == '') {
                    $error['RD_iptNumeroIdentidadRemitente'] = 'Ingrese el numero de indentidad del remitente';
                }
                if ($_POST['RD_iptSerieDocumento'] == '') {
                    $error['RD_iptSerieDocumento'] = 'Ingrese la serie del documento';
                }
                if ($_POST['RD_iptNumeroDocumento'] == '') {
                    $error['RD_iptNumeroDocumento'] = 'Ingrese el número de documento';
                }
                if ($_POST['RD_iptFechaEmision'] == '') {
                    $error['RD_iptFechaEmision'] = 'Ingrese fecha de emision';
                }
                if ($_POST['RD_iptFechaVencimiento'] == '') {
                    $error['RD_iptFechaVencimiento'] = 'Ingrese fecha de vencimiento';
                }
                if ($_POST['RD_iptTipoMoneda'] == 0) {
                    $error['RD_iptTipoMoneda'] = 'Seleccione una tipo de moneda';
                }
                if ($_POST['RD_iptImporte'] == '') {
                    $error['RD_iptImporte'] = 'Ingrese un importe';
                }
                if ($_POST['RD_iptTipoPago'] == 0) {
                    $error['RD_iptTipoPago'] = 'Seleccione un tipo de pago';
                }
                if ($_POST['RD_iptFormaPago'] == 0) {
                    $error['RD_iptFormaPago'] = 'Seleccione una forma de pago';
                }
                if ($_POST['RD_iptContiene'] == 0) {
                    $error['RD_iptContiene'] = 'Seleccione una opción';
                }
                if ($_POST['RD_iptEmpresa'] != 0 && $_POST['RD_iptNumeroIdentidadRemitente'] != '') {
                    $tblEmpresa = new Empresas_Ds_Empresa();

                    $rsEmpresa = $tblEmpresa->getEmpresaRuc($_POST['RD_iptNumeroIdentidadRemitente']);

                    if ($rsEmpresa) {
                        if ($rsEmpresa['emp_id'] == $_POST['RD_iptEmpresa']) {
                            $error['RD_iptNumeroIdentidadRemitente'] = 'No puede ser la misma empresa';
                        }
                    }
                }
            } elseif (
                $_POST['RD_iptTipoDocumento'] == ID_TIPO_DOC_RECIBO_INTERNET || $_POST['RD_iptTipoDocumento'] == ID_TIPO_DOC_RECIBO_LUZ ||
                $_POST['RD_iptTipoDocumento'] == ID_TIPO_DOC_RECIBO_AGUA || $_POST['RD_iptTipoDocumento'] == ID_TIPO_DOC_RECIBO_GAS ||
                $_POST['RD_iptTipoDocumento'] == ID_TIPO_DOC_RECIBO_TELEFONIA || $_POST['RD_iptTipoDocumento'] == ID_TIPO_DOC_OTRO_SERVICIO_PUBLICO
            ) {
                if ($_POST['RD_iptEmpresa'] == 0) {
                    $error['RD_iptEmpresa'] = 'Seleccione la empresa';
                }
                if ($_POST['RD_iptNumeroIdentidadRemitente'] == '') {
                    $error['RD_iptNumeroIdentidadRemitente'] = 'Ingrese el numero de indentidad del remitente';
                }
                if ($_POST['RD_iptNumeroSuministroDocumento'] == '') {
                    $error['RD_iptNumeroSuministroDocumento'] = 'Ingrese el numero de suministro';
                }
                if ($_POST['RD_iptNumeroReciboDocumento'] == '') {
                    $error['RD_iptNumeroReciboDocumento'] = 'Ingrese el numero de recibo';
                }
                if ($_POST['RD_iptFechaEmision'] == '') {
                    $error['RD_iptFechaEmision'] = 'Ingrese fecha de emision';
                }
                if ($_POST['RD_iptFechaVencimiento'] == '') {
                    $error['RD_iptFechaVencimiento'] = 'Ingrese fecha de vencimiento';
                }
                if ($_POST['RD_ipPeriodoFacturacionDocumento'] == '') {
                    $error['RD_ipPeriodoFacturacionDocumento'] = 'Ingrese el periodo de facturacion';
                }
                if ($_POST['RD_iptReferencia'] == '') {
                    $error['RD_iptReferencia'] = 'Ingrese una referencia';
                }
                if ($_POST['RD_iptTipoMoneda'] == 0) {
                    $error['RD_iptTipoMoneda'] = 'Seleccione una tipo de moneda';
                }
                if ($_POST['RD_iptImporte'] == '') {
                    $error['RD_iptImporte'] = 'Ingrese un importe';
                }
                if ($_POST['RD_iptTipoPago'] == 0) {
                    $error['RD_iptTipoPago'] = 'Seleccione un tipo de pago';
                }
                if ($_POST['RD_iptFormaPago'] == 0) {
                    $error['RD_iptFormaPago'] = 'Seleccione una forma de pago';
                }
                if ($_POST['RD_iptEmpresa'] != 0 && $_POST['RD_iptNumeroIdentidadRemitente'] != '') {
                    $tblEmpresa = new Empresas_Ds_Empresa();
                    $rsEmpresa = $tblEmpresa->getEmpresaRuc($_POST['RD_iptNumeroIdentidadRemitente']);

                    if ($rsEmpresa) {
                        if ($rsEmpresa['emp_id'] == $_POST['RD_iptEmpresa']) {
                            $error['RD_iptNumeroIdentidadRemitente'] = 'No puede ser la misma empresa';
                        }
                    }
                }
            } elseif ($_POST['RD_iptTipoDocumento'] == ID_TIPO_DOC_RECIBO_HONORARIO_ELECTRONICO) {
                if ($_POST['RD_iptTipoPago'] == 0) {
                    $error['RD_iptTipoPago'] = 'Seleccione un tipo de pago';
                }
                if ($_POST['RD_iptFormaPago'] == 0) {
                    $error['RD_iptFormaPago'] = 'Seleccione una forma de pago';
                }
            } elseif ($_POST['RD_iptTipoDocumento'] == ID_TIPO_DOC_FACTURA_NO_DOMICILIADA || $_POST['RD_iptTipoDocumento'] == ID_TIPO_DOC_OTRO_DOCUMENTO) {
                if ($_POST['RD_iptEmpresa'] == 0) {
                    $error['RD_iptEmpresa'] = 'Seleccione la empresa';
                }
                if ($_POST['RD_iptNombreRemitente'] == '') {
                    $error['RD_iptNombreRemitente'] = 'Ingrese el nombre del remitente';
                }
                if ($_POST['RD_iptNumeroDocumento'] == '') {
                    $error['RD_iptNumeroDocumento'] = 'Ingrese el número de documento';
                }
                if ($_POST['RD_iptFechaEmision'] == '') {
                    $error['RD_iptFechaEmision'] = 'Ingrese fecha de emision';
                }
                if ($_POST['RD_iptFechaVencimiento'] == '') {
                    $error['RD_iptFechaVencimiento'] = 'Ingrese fecha de vencimiento';
                }
                if ($_POST['RD_iptTipoMoneda'] == 0) {
                    $error['RD_iptTipoMoneda'] = 'Seleccione una tipo de moneda';
                }
                if ($_POST['RD_iptImporte'] == '') {
                    $error['RD_iptImporte'] = 'Ingrese un importe';
                }
                if ($_POST['RD_iptTipoPago'] == 0) {
                    $error['RD_iptTipoPago'] = 'Seleccione un tipo de pago';
                }
                if ($_POST['RD_iptFormaPago'] == 0) {
                    $error['RD_iptFormaPago'] = 'Seleccione una forma de pago';
                }
                if ($_POST['RD_iptEmpresa'] != 0 && $_POST['RD_iptNumeroIdentidadRemitente'] != '') {
                    $tblEmpresa = new Empresas_Ds_Empresa();
                    $rsEmpresa = $tblEmpresa->getEmpresaRuc($_POST['RD_iptNumeroIdentidadRemitente']);

                    if ($rsEmpresa) {
                        if ($rsEmpresa['emp_id'] == $_POST['RD_iptEmpresa']) {
                            $error['RD_iptNumeroIdentidadRemitente'] = 'No puede ser la misma empresa';
                        }
                    }
                }
            } elseif ($_POST['RD_iptTipoDocumento'] == ID_TIPO_DOC_PLANILLA || $_POST['RD_iptTipoDocumento'] == ID_TIPO_DOC_TRIBUTO) {
                if ($_POST['RD_iptEmpresa'] == 0) {
                    $error['RD_iptEmpresa'] = 'Seleccione la empresa';
                }
                if ($_POST['RD_iptTipoMotivo'] == 0) {
                    $error['RD_iptTipoMotivo'] = 'Seleccione un motivo';
                }
                if ($_POST['RD_iptReferencia'] == '') {
                    $error['RD_iptReferencia'] = 'Ingrese la referencia';
                }
                if ($_POST['RD_iptFechaEmision'] == '') {
                    $error['RD_iptFechaEmision'] = 'Ingrese fecha de emision';
                }
                if ($_POST['RD_iptFechaVencimiento'] == '') {
                    $error['RD_iptFechaVencimiento'] = 'Ingrese fecha de vencimiento';
                }
                if ($_POST['RD_iptTipoMoneda'] == 0) {
                    $error['RD_iptTipoMoneda'] = 'Seleccione una tipo de moneda';
                }
                if ($_POST['RD_iptImporte'] == '') {
                    $error['RD_iptImporte'] = 'Ingrese un importe';
                }
                if ($_POST['RD_iptTipoPago'] == 0) {
                    $error['RD_iptTipoPago'] = 'Seleccione un tipo de pago';
                }
                if ($_POST['RD_iptFormaPago'] == 0) {
                    $error['RD_iptFormaPago'] = 'Seleccione una forma de pago';
                }
                if ($_POST['RD_iptEmpresa'] != 0 && $_POST['RD_iptNumeroIdentidadRemitente'] != '') {
                    $tblEmpresa = new Empresas_Ds_Empresa();
                    $rsEmpresa = $tblEmpresa->getEmpresaRuc($_POST['RD_iptNumeroIdentidadRemitente']);

                    if ($rsEmpresa) {
                        if ($rsEmpresa['emp_id'] == $_POST['RD_iptEmpresa']) {
                            $error['RD_iptNumeroIdentidadRemitente'] = 'No puede ser la misma empresa';
                        }
                    }
                }
            }

            /** Validación de semana de programación **/
            if ($_POST['RD_iptIdFondoDetalle'] != '') // VIA FONDOS
            {
                $time = time();
                $rsDias = array("domingo", "lunes", "martes", "miércoles", "jueves", "viernes", "sábado");
                $dia = $rsDias[date("w")]; // Variable que almacena el día actual en el servidor
                $hora = date("H:i:s", $time); // Variable que almacena la hora actual en el servidor

                if ($dia == 'sábado') {
                    if ($hora >= '18:00:00') {
                        $error['error_semana_programacion'] = 'Solo se puede adjuntar documentos hasta antes del sabado a las 6:00 PM. Intente la otra semana.';
                    }
                } elseif ($dia == 'domingo') {
                    $error['error_semana_programacion'] = 'Solo se puede adjuntar documentos hasta antes del sabado a las 6:00 PM. Intente la otra semana.';
                }
            } else // VIA DOCUMENTOS
            {
                if ($_POST['RD_iptTipoDocumento'] != ID_TIPO_DOC_NOTA_CREDITO_ELECTRONICA && $_POST['RD_iptTipoDocumento'] != ID_TIPO_DOC_NOTA_DEBITO_ELECTRONICA) {
                    if ($_POST['RD_iptPeriodoSemana'] == 0) {
                        $error['RD_iptPeriodoSemana'] = 'Seleccione una semana de programacion';
                    } else {
                        $tblPeriodoSemanaIso = new Main_Ds_PeriodoSemanaIso();
                        $rsSiguienteSemana = $tblPeriodoSemanaIso->getPeriodoSemanaSiguiente($_POST['RD_iptPeriodoSemana']);

                        $time = time();
                        $rsDias = array("domingo", "lunes", "martes", "miércoles", "jueves", "viernes", "sábado");
                        $dia = $rsDias[date("w")]; // Variable que almacena el día actual en el servidor
                        $hora = date("H:i:s", $time); // Variable que almacena la hora actual en el servidor

                        if ($rsSiguienteSemana['siguiente_semana'] == $_POST['RD_iptPeriodoSemana']) {
                            if ($dia == 'viernes') {
                                if ($hora >= '18:00:00') {
                                    $error['error_semana_programacion'] = 'Solo se puede asignar la siguiente semana hasta antes del viernes a las 6:00 PM. Por favor, Seleccione otra semana.';
                                }
                            } elseif ($dia == 'sábado' || $dia == 'domingo') {
                                $error['error_semana_programacion'] = 'Solo se puede asignar la siguiente semana hasta antes del viernes a las 6:00 PM. Por favor, Seleccione otra semana.';
                            }
                        }
                    }
                }
            }
        }

        if (count($error) > 0) {
            echo json_encode(['status' => 1, 'error' => $error]);
            exit();
        }

        $tblDcnDocumento = new Documentos_Ds_DcnDocumento();

        if ($_POST['RD_iptIdFondoDetalle'] != '') // VIA FONDOS
        {
            //Verificar si pertenece a un fondo por reembolso y actualizar el monto del ítem
            $tblFondo = new Fondos_Ds_Fondo();
            $tblFondoDetalle = new Fondos_Ds_FondoDetalle();
            $rsDcnDocumento = $tblDcnDocumento->getRow(['dcu_id' => $_POST['RD_iptIdDocumento'], 'dcu_fondo_nuevo' => 1, 'dcu_version' => 1]);
            $rsFondo = $tblFondo->getRow(['fon_id' => $rsDcnDocumento['dcu_fod_id'], 'fon_nuevo' => 1]);
            if ($rsFondo === false || $rsFondo['fon_fot_id'] == 3) { //Reembolso
                $rsFondoDetalle = $tblFondoDetalle->getRow(['fod_id' => $rsDcnDocumento['dcu_fod_id']]);
                $rsFondo = $tblFondo->getRow(['fon_id' => $rsFondoDetalle['fod_fon_id'], 'fon_nuevo' => 1]);
                if ($rsFondo['fon_fot_id'] == 3) {
                    if ($_POST['RD_iptImporte'] != '') {
                        $tblFondoDetalle->update([
                            'fod_monto_estimado'    => $_POST['RD_iptImporte'],
                            'fod_monto_real'        => $_POST['RD_iptImporte'],
                        ], [
                            'conditions'    => 'fod_id = ?',
                            'bind'          => [$rsFondoDetalle['fod_id']],
                        ]);
                    }
                }
            }

            if ($_POST['RD_iptTipoDocumento'] == ID_TIPO_DOC_FACTURA_ELECTRONICA) {
                $fechaVencimiento = DateTime::createFromFormat('d/m/Y', $_POST['RD_iptFechaVencimiento']);

                $dataDocumentoUpdate =     [
                    'dcu_fecha_vencimiento'    => $fechaVencimiento->format('Y-m-d'),
                    'dcu_contiene'            => $_POST['RD_iptContiene'],
                    'dcu_observacion'         => $_POST['RD_iptObservacion']
                ];

                $tblDcnDocumento->update($dataDocumentoUpdate, ['conditions' => 'dcu_id = ?', 'bind' => [$_POST['RD_iptIdDocumento']]]);

                // Registro sucesos
                global $scs;

                $scs->registrarSuceso(PROC_DOCUMENTO, $_POST['RD_iptIdDocumento'], HITO_DOCUMENTO_EDITADO, $_SESSION[FE_USER_SESSION]['__persona_empresa']['emp_id'], $_SESSION[FE_USER_SESSION]['__persona_empresa_area']['ema_id']);

                if ($_POST['RD_iptCodigoEstadoDocumento'] != '') {
                    $dataDocumentoSunat =    [
                        'dcs_consulta_xml_code'    => $_POST['RD_iptCodigoEstadoDocumento'],
                        'dcs_consulta_xml_description'    => $_POST['RD_iptEstadoDocumento']
                    ];

                    $tblDcnDocumentoSunat = new Documentos_Ds_DcnDocumentoSunat();
                    $tblDcnDocumentoSunat->update($dataDocumentoSunat, ['conditions' => 'dcs_dcu_id = ?', 'bind' => [$_POST['RD_iptIdDocumento']]]);
                }

                $response = ['status' => 2];
                echo json_encode($response);
                exit();
            } elseif ($_POST['RD_iptTipoDocumento'] == ID_TIPO_DOC_FACTURA_MANUAL) {
                $fechaEmision = DateTime::createFromFormat('d/m/Y', $_POST['RD_iptFechaEmision']);
                $fechaVencimiento = DateTime::createFromFormat('d/m/Y', $_POST['RD_iptFechaVencimiento']);

                $dataDocumentoUpdate =     [
                    'dcu_rte_numero'        => $_POST['RD_iptNumeroIdentidadRemitente'],
                    'dcu_rte_nombre'        => $_POST['RD_iptNombreRemitente'],
                    'dcu_rte_direccion'     => $_POST['RD_iptDireccionRemitente'],
                    'dcu_rte_estado'        => $_POST['RD_iptEstadoRemitente'],
                    'dcu_rte_condicion'     => $_POST['RD_iptCondicionRemitente'],
                    'dcu_serie'             => $_POST['RD_iptSerieDocumento'],
                    'dcu_numero'            => $_POST['RD_iptNumeroDocumento'],
                    'dcu_serie_numero'      => $_POST['RD_iptSerieDocumento'] . '-' . $_POST['RD_iptNumeroDocumento'],
                    'dcu_fecha_emision'     => $fechaEmision->format('Y-m-d'),
                    'dcu_hora_emision'      => $fechaEmision->format('H:i:s'),
                    'dcu_fecha_vencimiento' => $fechaVencimiento->format('Y-m-d'),
                    'dcu_importe'           => $_POST['RD_iptImporte'],
                    'dcu_importe_neto'      => $_POST['RD_iptImporte'],
                    'dcu_importe_aplicable' => $_POST['RD_iptImporte'],
                    'dcu_contiene'          => $_POST['RD_iptContiene'],
                ];

                $tblDcnDocumento->update($dataDocumentoUpdate, ['conditions' => 'dcu_id = ?', 'bind' => [$_POST['RD_iptIdDocumento']]]);

                // Registro sucesos
                global $scs;

                $scs->registrarSuceso(PROC_DOCUMENTO, $_POST['RD_iptIdDocumento'], HITO_DOCUMENTO_EDITADO, $_SESSION[FE_USER_SESSION]['__persona_empresa']['emp_id'], $_SESSION[FE_USER_SESSION]['__persona_empresa_area']['ema_id']);

                $response = ['status' => 2];
                echo json_encode($response);
                exit();
            } elseif ($_POST['RD_iptTipoDocumento'] == ID_TIPO_DOC_FACTURA_POR_REGULARIZAR) {
                $dataDocumentoUpdate = [
                    'dcu_rte_numero'        => $_POST['RD_iptNumeroIdentidadRemitente'],
                    'dcu_rte_nombre'        => $_POST['RD_iptNombreRemitente'],
                    'dcu_rte_direccion'     => $_POST['RD_iptDireccionRemitente'],
                    'dcu_rte_estado'        => $_POST['RD_iptEstadoRemitente'],
                    'dcu_rte_condicion'     => $_POST['RD_iptCondicionRemitente'],
                    'dcu_importe'           => $_POST['RD_iptImporte'],
                    'dcu_importe_neto'      => $_POST['RD_iptImporte'],
                    'dcu_importe_aplicable' => $_POST['RD_iptImporte'],
                    'dcu_observacion'       => $_POST['RD_iptObservacion'],
                ];

                $tblDcnDocumento->update($dataDocumentoUpdate, ['conditions' => 'dcu_id = ?', 'bind' => [$_POST['RD_iptIdDocumento']]]);

                // Registro sucesos
                global $scs;

                $scs->registrarSuceso(PROC_DOCUMENTO, $_POST['RD_iptIdDocumento'], HITO_DOCUMENTO_EDITADO, $_SESSION[FE_USER_SESSION]['__persona_empresa']['emp_id'], $_SESSION[FE_USER_SESSION]['__persona_empresa_area']['ema_id']);

                $response = ['status' => 2];
                echo json_encode($response);
                exit();
            } elseif ($_POST['RD_iptTipoDocumento'] == ID_TIPO_DOC_FACTURA_NO_DOMICILIADA || $_POST['RD_iptTipoDocumento'] == ID_TIPO_DOC_OTRO_DOCUMENTO) {
                $fechaEmision = DateTime::createFromFormat('d/m/Y', $_POST['RD_iptFechaEmision']);
                $fechaVencimiento = DateTime::createFromFormat('d/m/Y', $_POST['RD_iptFechaVencimiento']);

                $dataDocumentoUpdate = [
                    'dcu_rte_numero'        => $_POST['RD_iptNumeroIdentidadRemitente'],
                    'dcu_rte_nombre'        => $_POST['RD_iptNombreRemitente'],
                    'dcu_numero'            => $_POST['RD_iptNumeroDocumento'],
                    'dcu_fecha_emision'     => $fechaEmision->format('Y-m-d'),
                    'dcu_hora_emision'      => $fechaEmision->format('H:i:s'),
                    'dcu_fecha_vencimiento' => $fechaVencimiento->format('Y-m-d'),
                    'dcu_referencia'        => $_POST['RD_iptReferencia'],
                    'dcu_importe'           => $_POST['RD_iptImporte'],
                    'dcu_importe_neto'      => $_POST['RD_iptImporte'],
                    'dcu_importe_aplicable' => $_POST['RD_iptImporte'],
                    'dcu_observacion'       => $_POST['RD_iptObservacion'],
                ];

                $tblDcnDocumento->update($dataDocumentoUpdate, ['conditions' => 'dcu_id = ?', 'bind' => [$_POST['RD_iptIdDocumento']]]);

                // Registro sucesos
                global $scs;

                $scs->registrarSuceso(PROC_DOCUMENTO, $_POST['RD_iptIdDocumento'], HITO_DOCUMENTO_EDITADO, $_SESSION[FE_USER_SESSION]['__persona_empresa']['emp_id'], $_SESSION[FE_USER_SESSION]['__persona_empresa_area']['ema_id']);

                $response = ['status' => 2];
                echo json_encode($response);
                exit();
            } elseif ($_POST['RD_iptTipoDocumento'] == ID_TIPO_DOC_PLANILLA || $_POST['RD_iptTipoDocumento'] == ID_TIPO_DOC_TRIBUTO) {
                $fechaEmision = DateTime::createFromFormat('d/m/Y', $_POST['RD_iptFechaEmision']);
                $fechaVencimiento = DateTime::createFromFormat('d/m/Y', $_POST['RD_iptFechaVencimiento']);

                $dataDocumentoUpdate = [
                    'dcu_dtm_id'            => $_POST['RD_iptTipoMotivo'],
                    'dcu_fecha_emision'     => $fechaEmision->format('Y-m-d'),
                    'dcu_hora_emision'      => $fechaEmision->format('H:i:s'),
                    'dcu_fecha_vencimiento' => $fechaVencimiento->format('Y-m-d'),
                    'dcu_referencia'        => $_POST['RD_iptReferencia'],
                    'dcu_importe'           => $_POST['RD_iptImporte'],
                    'dcu_importe_neto'      => $_POST['RD_iptImporte'],
                    'dcu_importe_aplicable' => $_POST['RD_iptImporte'],
                    'dcu_observacion'       => $_POST['RD_iptObservacion'],
                ];

                $tblDcnDocumento->update($dataDocumentoUpdate, ['conditions' => 'dcu_id = ?', 'bind' => [$_POST['RD_iptIdDocumento']]]);

                // Registro sucesos
                global $scs;

                $scs->registrarSuceso(PROC_DOCUMENTO, $_POST['RD_iptIdDocumento'], HITO_DOCUMENTO_EDITADO, $_SESSION[FE_USER_SESSION]['__persona_empresa']['emp_id'], $_SESSION[FE_USER_SESSION]['__persona_empresa_area']['ema_id']);

                $response = ['status' => 2];
                echo json_encode($response);
                exit();
            } else {
                print_r('Error en el tipo de documento');
                exit();
            }
        } else // VIA DOCUMENTOS
        {
            if ($_POST['RD_iptTipoDocumento'] == ID_TIPO_DOC_FACTURA_ELECTRONICA) {
                $fechaVencimiento = DateTime::createFromFormat('d/m/Y', $_POST['RD_iptFechaVencimiento']);

                $dataDocumentoUpdate =     [
                    'dcu_ema_id'            => $_POST['RD_iptEmpresaArea'],
                    'dcu_loc_id'            => $_POST['RD_iptLocalidad'],
                    'dcu_fecha_vencimiento'    => $fechaVencimiento->format('Y-m-d'),
                    'dcu_dtp_id'            => $_POST['RD_iptTipoPago'],
                    'dcu_dfp_id'            => $_POST['RD_iptFormaPago'],
                    'dcu_pdi_id'             => $_POST['RD_iptPeriodoSemana'],
                    'dcu_contiene'            => $_POST['RD_iptContiene'],
                    'dcu_observacion'         => $_POST['RD_iptObservacion']
                ];

                $tblDcnDocumento->update($dataDocumentoUpdate, ['conditions' => 'dcu_id = ?', 'bind' => [$_POST['RD_iptIdDocumento']]]);

                // nueva integracion temporal 

                $tblDcnDocumentoOrdenPago = new Documentos_Ds_DcnDocumentoOrdenPago();

                $dataOrdenPago_ = [
                    'op_pdi_id' =>  $_POST['RD_iptPeriodoSemana']
                ];

                $tblDcnDocumentoOrdenPago->update($dataOrdenPago_, ['conditions' => 'op_dcu_id = ?', 'bind' => [$_POST['RD_iptIdDocumento']]]);

                //-------------------------------------------------
                // Registro sucesos
                global $scs;

                $scs->registrarSuceso(PROC_DOCUMENTO, $_POST['RD_iptIdDocumento'], HITO_DOCUMENTO_EDITADO, $_SESSION[FE_USER_SESSION]['__persona_empresa']['emp_id'], $_SESSION[FE_USER_SESSION]['__persona_empresa_area']['ema_id']);

                if ($_POST['RD_iptCodigoEstadoDocumento'] != '') {
                    $dataDocumentoSunat =    [
                        'dcs_consulta_xml_code'    => $_POST['RD_iptCodigoEstadoDocumento'],
                        'dcs_consulta_xml_description'    => $_POST['RD_iptEstadoDocumento']
                    ];

                    $tblDcnDocumentoSunat = new Documentos_Ds_DcnDocumentoSunat();
                    $tblDcnDocumentoSunat->update($dataDocumentoSunat, ['conditions' => 'dcs_dcu_id = ?', 'bind' => [$_POST['RD_iptIdDocumento']]]);
                }

                $response = ['status' => 2];
                echo json_encode($response);
                exit();
            } elseif ($_POST['RD_iptTipoDocumento'] == ID_TIPO_DOC_FACTURA_MANUAL) {
                $fechaEmision = DateTime::createFromFormat('d/m/Y', $_POST['RD_iptFechaEmision']);
                $fechaVencimiento = DateTime::createFromFormat('d/m/Y', $_POST['RD_iptFechaVencimiento']);

                $dataDocumentoUpdate =     [
                    'dcu_ema_id'            => $_POST['RD_iptEmpresaArea'],
                    'dcu_loc_id'            => $_POST['RD_iptLocalidad'],
                    'dcu_serie'                => $_POST['RD_iptSerieDocumento'],
                    'dcu_numero'             => $_POST['RD_iptNumeroDocumento'],
                    'dcu_serie_numero'         => $_POST['RD_iptSerieDocumento'] . '-' . $_POST['RD_iptNumeroDocumento'],
                    'dcu_fecha_emision'     => $fechaEmision->format('Y-m-d'),
                    'dcu_hora_emision'        => $fechaEmision->format('H:i:s'),
                    'dcu_fecha_vencimiento'    => $fechaVencimiento->format('Y-m-d'),
                    'dcu_tim_id'            => $_POST['RD_iptTipoMoneda'],
                    'dcu_importe'            => $_POST['RD_iptImporte'],
                    'dcu_importe_neto'        => $_POST['RD_iptImporte'],
                    'dcu_importe_aplicable'    => $_POST['RD_iptImporte'],
                    'dcu_dtp_id'            => $_POST['RD_iptTipoPago'],
                    'dcu_dfp_id'            => $_POST['RD_iptFormaPago'],
                    'dcu_pdi_id'             => $_POST['RD_iptPeriodoSemana'],
                    'dcu_contiene'            => $_POST['RD_iptContiene'],
                    'dcu_observacion'         => $_POST['RD_iptObservacion']
                ];

                $tblDcnDocumento->update($dataDocumentoUpdate, ['conditions' => 'dcu_id = ?', 'bind' => [$_POST['RD_iptIdDocumento']]]);

                // Registro sucesos
                global $scs;

                $scs->registrarSuceso(PROC_DOCUMENTO, $_POST['RD_iptIdDocumento'], HITO_DOCUMENTO_EDITADO, $_SESSION[FE_USER_SESSION]['__persona_empresa']['emp_id'], $_SESSION[FE_USER_SESSION]['__persona_empresa_area']['ema_id']);

                $response = ['status' => 2];
                echo json_encode($response);
                exit();
            } elseif (
                $_POST['RD_iptTipoDocumento'] == ID_TIPO_DOC_RECIBO_INTERNET || $_POST['RD_iptTipoDocumento'] == ID_TIPO_DOC_RECIBO_LUZ ||
                $_POST['RD_iptTipoDocumento'] == ID_TIPO_DOC_RECIBO_AGUA || $_POST['RD_iptTipoDocumento'] == ID_TIPO_DOC_RECIBO_GAS ||
                $_POST['RD_iptTipoDocumento'] == ID_TIPO_DOC_RECIBO_TELEFONIA || $_POST['RD_iptTipoDocumento'] == ID_TIPO_DOC_OTRO_SERVICIO_PUBLICO
            ) {
                $fechaEmision = DateTime::createFromFormat('d/m/Y', $_POST['RD_iptFechaEmision']);
                $fechaVencimiento = DateTime::createFromFormat('d/m/Y', $_POST['RD_iptFechaVencimiento']);

                $dataDocumentoUpdate =     [
                    'dcu_ema_id'                => $_POST['RD_iptEmpresaArea'],
                    'dcu_loc_id'                => $_POST['RD_iptLocalidad'],
                    'dcu_numero_suministro'        => $_POST['RD_iptNumeroSuministroDocumento'],
                    'dcu_numero_recibo'         => $_POST['RD_iptNumeroReciboDocumento'],
                    'dcu_fecha_emision'         => $fechaEmision->format('Y-m-d'),
                    'dcu_hora_emision'            => $fechaEmision->format('H:i:s'),
                    'dcu_fecha_vencimiento'        => $fechaVencimiento->format('Y-m-d'),
                    'dcu_periodo_facturacion'    => $_POST['RD_ipPeriodoFacturacionDocumento'],
                    'dcu_referencia'             => $_POST['RD_iptReferencia'],
                    'dcu_tim_id'                => $_POST['RD_iptTipoMoneda'],
                    'dcu_importe'                => $_POST['RD_iptImporte'],
                    'dcu_importe_neto'            => $_POST['RD_iptImporte'],
                    'dcu_importe_aplicable'        => $_POST['RD_iptImporte'],
                    'dcu_dtp_id'                => $_POST['RD_iptTipoPago'],
                    'dcu_dfp_id'                => $_POST['RD_iptFormaPago'],
                    'dcu_pdi_id'                 => $_POST['RD_iptPeriodoSemana'],
                    'dcu_observacion'             => $_POST['RD_iptObservacion']
                ];

                $tblDcnDocumento->update($dataDocumentoUpdate, ['conditions' => 'dcu_id = ?', 'bind' => [$_POST['RD_iptIdDocumento']]]);

                // Registro sucesos
                global $scs;

                $scs->registrarSuceso(PROC_DOCUMENTO, $_POST['RD_iptIdDocumento'], HITO_DOCUMENTO_EDITADO, $_SESSION[FE_USER_SESSION]['__persona_empresa']['emp_id'], $_SESSION[FE_USER_SESSION]['__persona_empresa_area']['ema_id']);

                $response = ['status' => 2];
                echo json_encode($response);
                exit();
            } elseif ($_POST['RD_iptTipoDocumento'] == ID_TIPO_DOC_RECIBO_HONORARIO_ELECTRONICO) {
                $fechaVencimiento = DateTime::createFromFormat('d/m/Y', $_POST['RD_iptFechaVencimiento']);

                $dataDocumentoUpdate =     [
                    'dcu_ema_id'            => $_POST['RD_iptEmpresaArea'],
                    'dcu_loc_id'            => $_POST['RD_iptLocalidad'],
                    'dcu_fecha_vencimiento'    => $fechaVencimiento->format('Y-m-d'),
                    'dcu_dtp_id'            => $_POST['RD_iptTipoPago'],
                    'dcu_dfp_id'            => $_POST['RD_iptFormaPago'],
                    'dcu_pdi_id'             => $_POST['RD_iptPeriodoSemana'],
                    'dcu_observacion'         => $_POST['RD_iptObservacion']
                ];

                $tblDcnDocumento->update($dataDocumentoUpdate, ['conditions' => 'dcu_id = ?', 'bind' => [$_POST['RD_iptIdDocumento']]]);

                // Registro sucesos
                global $scs;

                $scs->registrarSuceso(PROC_DOCUMENTO, $_POST['RD_iptIdDocumento'], HITO_DOCUMENTO_EDITADO, $_SESSION[FE_USER_SESSION]['__persona_empresa']['emp_id'], $_SESSION[FE_USER_SESSION]['__persona_empresa_area']['ema_id']);

                if ($_POST['RD_iptCodigoEstadoDocumento'] != '') {
                    $dataDocumentoSunat =    [
                        'dcs_consulta_xml_code'    => $_POST['RD_iptCodigoEstadoDocumento'],
                        'dcs_consulta_xml_description'    => $_POST['RD_iptEstadoDocumento']
                    ];

                    $tblDcnDocumentoSunat = new Documentos_Ds_DcnDocumentoSunat();
                    $tblDcnDocumentoSunat->update($dataDocumentoSunat, ['conditions' => 'dcs_dcu_id = ?', 'bind' => [$_POST['RD_iptIdDocumento']]]);
                }

                $response = ['status' => 2];
                echo json_encode($response);
                exit();
            } elseif ($_POST['RD_iptTipoDocumento'] == ID_TIPO_DOC_FACTURA_NO_DOMICILIADA || $_POST['RD_iptTipoDocumento'] == ID_TIPO_DOC_OTRO_DOCUMENTO) {
                $fechaEmision = DateTime::createFromFormat('d/m/Y', $_POST['RD_iptFechaEmision']);
                $fechaVencimiento = DateTime::createFromFormat('d/m/Y', $_POST['RD_iptFechaVencimiento']);

                $dataDocumentoUpdate = [
                    'dcu_ema_id'                => $_POST['RD_iptEmpresaArea'],
                    'dcu_loc_id'                => $_POST['RD_iptLocalidad'],
                    'dcu_rte_nombre'            => $_POST['RD_iptNombreRemitente'],
                    'dcu_numero'                => $_POST['RD_iptNumeroDocumento'],
                    'dcu_fecha_emision'         => $fechaEmision->format('Y-m-d'),
                    'dcu_hora_emision'          => $fechaEmision->format('H:i:s'),
                    'dcu_fecha_vencimiento'     => $fechaVencimiento->format('Y-m-d'),
                    'dcu_referencia'            => $_POST['RD_iptReferencia'],
                    'dcu_tim_id'                => $_POST['RD_iptTipoMoneda'],
                    'dcu_importe'               => $_POST['RD_iptImporte'],
                    'dcu_importe_neto'          => $_POST['RD_iptImporte'],
                    'dcu_importe_aplicable'     => $_POST['RD_iptImporte'],
                    'dcu_porcentaje_igv'        => $_POST['RD_iptPorcentajeIgv'] != "" ? $_POST['RD_iptPorcentajeIgv'] : null,
                    'dcu_monto_porcentaje_igv'  => $_POST['RD_InfoMontoPorcentajeIgv'] != "" ? $_POST['RD_InfoMontoPorcentajeIgv'] : null,
                    'dcu_dtp_id'                => $_POST['RD_iptTipoPago'],
                    'dcu_dfp_id'                => $_POST['RD_iptFormaPago'],
                    'dcu_pdi_id'                => $_POST['RD_iptPeriodoSemana'],
                    'dcu_observacion'           => $_POST['RD_iptObservacion']
                ];

                $tblDcnDocumento->update($dataDocumentoUpdate, ['conditions' => 'dcu_id = ?', 'bind' => [$_POST['RD_iptIdDocumento']]]);

                // Registro sucesos
                global $scs;

                $scs->registrarSuceso(PROC_DOCUMENTO, $_POST['RD_iptIdDocumento'], HITO_DOCUMENTO_EDITADO, $_SESSION[FE_USER_SESSION]['__persona_empresa']['emp_id'], $_SESSION[FE_USER_SESSION]['__persona_empresa_area']['ema_id']);

                $response = ['status' => 2];
                echo json_encode($response);
                exit();
            } elseif ($_POST['RD_iptTipoDocumento'] == ID_TIPO_DOC_NOTA_CREDITO_ELECTRONICA || $_POST['RD_iptTipoDocumento'] == ID_TIPO_DOC_NOTA_DEBITO_ELECTRONICA) {
                $dataDocumentoUpdate =     [
                    'dcu_ema_id'                => $_POST['RD_iptEmpresaArea'],
                    'dcu_loc_id'                => $_POST['RD_iptLocalidad'],
                    'dcu_observacion'             => $_POST['RD_iptObservacion']
                ];

                $tblDcnDocumento->update($dataDocumentoUpdate, ['conditions' => 'dcu_id = ?', 'bind' => [$_POST['RD_iptIdDocumento']]]);

                // Registro sucesos
                global $scs;

                $scs->registrarSuceso(PROC_DOCUMENTO, $_POST['RD_iptIdDocumento'], HITO_DOCUMENTO_EDITADO, $_SESSION[FE_USER_SESSION]['__persona_empresa']['emp_id'], $_SESSION[FE_USER_SESSION]['__persona_empresa_area']['ema_id']);

                $response = ['status' => 2];
                echo json_encode($response);
                exit();
            } elseif ($_POST['RD_iptTipoDocumento'] == ID_TIPO_DOC_PLANILLA || $_POST['RD_iptTipoDocumento'] == ID_TIPO_DOC_TRIBUTO) {
                $fechaEmision = DateTime::createFromFormat('d/m/Y', $_POST['RD_iptFechaEmision']);
                $fechaVencimiento = DateTime::createFromFormat('d/m/Y', $_POST['RD_iptFechaVencimiento']);

                $dataDocumentoUpdate =     [
                    'dcu_ema_id'                => $_POST['RD_iptEmpresaArea'],
                    'dcu_loc_id'                => $_POST['RD_iptLocalidad'],
                    'dcu_dtm_id'                => $_POST['RD_iptTipoMotivo'],
                    'dcu_fecha_emision'         => $fechaEmision->format('Y-m-d'),
                    'dcu_hora_emision'            => $fechaEmision->format('H:i:s'),
                    'dcu_fecha_vencimiento'        => $fechaVencimiento->format('Y-m-d'),
                    'dcu_referencia'            => $_POST['RD_iptReferencia'],
                    'dcu_tim_id'                => $_POST['RD_iptTipoMoneda'],
                    'dcu_importe'                => $_POST['RD_iptImporte'],
                    'dcu_importe_neto'            => $_POST['RD_iptImporte'],
                    'dcu_importe_aplicable'        => $_POST['RD_iptImporte'],
                    'dcu_dtp_id'                => $_POST['RD_iptTipoPago'],
                    'dcu_dfp_id'                => $_POST['RD_iptFormaPago'],
                    'dcu_pdi_id'                 => $_POST['RD_iptPeriodoSemana'],
                    'dcu_observacion'             => $_POST['RD_iptObservacion']
                ];

                $tblDcnDocumento->update($dataDocumentoUpdate, ['conditions' => 'dcu_id = ?', 'bind' => [$_POST['RD_iptIdDocumento']]]);

                // Registro sucesos
                global $scs;

                $scs->registrarSuceso(PROC_DOCUMENTO, $_POST['RD_iptIdDocumento'], HITO_DOCUMENTO_EDITADO, $_SESSION[FE_USER_SESSION]['__persona_empresa']['emp_id'], $_SESSION[FE_USER_SESSION]['__persona_empresa_area']['ema_id']);

                $response = ['status' => 2];
                echo json_encode($response);
                exit();
            } elseif ($_POST['RD_iptTipoDocumento'] == ID_TIPO_DOC_COMPROBANTE_PAGO_BANCARIO) {
                $fechaEmision = DateTime::createFromFormat('d/m/Y', $_POST['RD_iptFechaEmision']);
                $fechaVencimiento = DateTime::createFromFormat('d/m/Y', $_POST['RD_iptFechaVencimiento']);

                $dataDocumentoUpdate =     [
                    'dcu_ema_id'                => $_POST['RD_iptEmpresaArea'],
                    'dcu_loc_id'                => $_POST['RD_iptLocalidad'],
                    'dcu_numero_recibo'            => $_POST['RD_iptNumeroReciboDocumento'],
                    'dcu_codigo_cda'            => $_POST['RD_iptCodigoCdaDocumento'],
                    'dcu_numero_suce'            => $_POST['RD_ipNumeroSuceDocumento'],
                    'dcu_fecha_emision'         => $fechaEmision->format('Y-m-d'),
                    'dcu_hora_emision'            => $fechaEmision->format('H:i:s'),
                    'dcu_fecha_vencimiento'        => $fechaVencimiento->format('Y-m-d'),
                    'dcu_referencia'            => $_POST['RD_iptReferencia'],
                    'dcu_tim_id'                => $_POST['RD_iptTipoMoneda'],
                    'dcu_importe'                => $_POST['RD_iptImporte'],
                    'dcu_importe_neto'            => $_POST['RD_iptImporte'],
                    'dcu_importe_aplicable'        => $_POST['RD_iptImporte'],
                    'dcu_pdi_id'                 => $_POST['RD_iptPeriodoSemana'],
                    'dcu_observacion'             => $_POST['RD_iptObservacion']
                ];

                $tblDcnDocumento->update($dataDocumentoUpdate, ['conditions' => 'dcu_id = ?', 'bind' => [$_POST['RD_iptIdDocumento']]]);

                // Registro sucesos
                global $scs;

                $scs->registrarSuceso(PROC_DOCUMENTO, $_POST['RD_iptIdDocumento'], HITO_DOCUMENTO_EDITADO, $_SESSION[FE_USER_SESSION]['__persona_empresa']['emp_id'], $_SESSION[FE_USER_SESSION]['__persona_empresa_area']['ema_id']);

                $response = ['status' => 2];
                echo json_encode($response);
                exit();
            } else {
                print_r('Error en el tipo de documento');
                exit();
            }
        }
    }

    public function regularizarDocumento()
    {
        header('Content-Type: application/json');

        $tblModulo = new Fw_Ds_Modulo();
        $rsModuloDocumento = $tblModulo->getRow(['mod_id' => MOD_DOCUMENTOS]);

        if ($_POST['RD_iptTipoDocumento'] == 0) {
            $error['RD_iptTipoDocumento'] = 'Seleccione un tipo de documento';
        } else {
            if ($_POST['RD_iptTipoDocumento'] == 1) // FACTURA ELECTRÓNICA
            {
                if ($_POST['RD_iptJsonDocumento'] == '') {
                    $error['RD_iptNombreDocumento'] = 'No existe el contenido del xml';
                } else {
                    $rsDocumento = json_decode($_POST['RD_iptJsonDocumento'], TRUE);

                    if (is_null($rsDocumento)) {
                        $error['RD_iptNombreDocumento'] = 'No existe el contenido del xml';
                    }

                    if ($rsDocumento['fecha_vencimiento'] == '') // XML SIN FECHA DE VENCIMIENTO
                    {
                        if ($_POST['RD_iptFechaVencimiento'] == '') {
                            $error['RD_iptFechaVencimiento'] = 'El XML no tiene fecha de vencimiento. Ingresela manualmente.';
                        }
                    }
                }

                if (!file_exists(DIR_DOCUMENTOS_FILES_TMP . DS . $_POST['RD_iptNombreDocumento'])) {
                    $error['RD_iptNombreDocumento'] = 'No existe el archivo con ese nombre';
                }

                if ($rsModuloDocumento['mod_validacion_sunat'] == 1) // VALIDACIÓN ACTIVA
                {
                    if (isset($_POST['RD_iptCodigoEstadoDocumento'])) // SI EXISTE MENSAJE DE LA SUNAT
                    {
                        if ($_POST['RD_iptCodigoEstadoDocumento'] != 1) // NO ESTÁ ACEPTADO
                        {
                            if ($_POST['RD_iptCodigoEstadoCdr'] == '') // CDR VACÍO
                            {
                                $error['RD_iptEstadoDocumento'] = 'Debe ingresar un CDR valido para completar el registro.';
                            } else {
                                if ($_POST['RD_iptCodigoEstadoCdr'] != 0) {
                                    $error['RD_iptEstadoCdr'] = 'El CDR es incorrecto.';
                                }
                            }
                        }
                    } else {
                        if ($_POST['RD_iptCodigoEstadoCdr'] == '') // CDR VACÍO
                        {
                            $error['RD_iptEstadoDocumento'] = 'Debe ingresar un CDR valido para completar el registro.';
                        } else {
                            if ($_POST['RD_iptCodigoEstadoCdr'] != 0) {
                                $error['RD_iptEstadoCdr'] = 'El CDR es incorrecto.';
                            }
                        }
                    }
                }
            } elseif ($_POST['RD_iptTipoDocumento'] == 2) // FACTURA MANUAL
            {
                if ($_POST['RD_iptSerieDocumento'] == '') {
                    $error['RD_iptSerieDocumento'] = 'Ingrese la serie del documento';
                }
                if ($_POST['RD_iptNumeroDocumento'] == '') {
                    $error['RD_iptNumeroDocumento'] = 'Ingrese el número de documento';
                }
                if ($_POST['RD_iptFechaEmision'] == '') {
                    $error['RD_iptFechaEmision'] = 'Ingrese fecha de emision';
                }
                if ($_POST['RD_iptFechaVencimiento'] == '') {
                    $error['RD_iptFechaVencimiento'] = 'Ingrese fecha de vencimiento';
                }
            } else {
                $error['error_tipo_documento'] = 'Seleccione un tipo de documento valido para regularizar.';
            }
        }

        if (count($error) > 0) {
            echo json_encode(['status' => 1, 'error' => $error]);
            exit();
        }

        $tblDcnDocumento = new Documentos_Ds_DcnDocumento();

        if ($_POST['RD_iptTipoDocumento'] == 1) // FACTURA ELECTRÓNICA
        {
            $fechaEmision = DateTime::createFromFormat('d/m/Y', $rsDocumento['fecha_emision']);

            if ($rsDocumento['fecha_vencimiento'] == '') {
                $fechaVencimiento = DateTime::createFromFormat('d/m/Y', $_POST['RD_iptFechaVencimiento']);
            } else {
                $fechaVencimiento = DateTime::createFromFormat('d/m/Y', $rsDocumento['fecha_vencimiento']);
            }

            $dataDocumentoUpdate =     [
                'dcu_tdo_id'             => $_POST['RD_iptTipoDocumento'],
                'dcu_serie'             => $rsDocumento['serie'],
                'dcu_numero'             => $rsDocumento['numero'],
                'dcu_serie_numero'         => $rsDocumento['serie'] . '-' . $rsDocumento['numero'],
                'dcu_fecha_emision'     => $fechaEmision->format('Y-m-d'),
                'dcu_hora_emision'        => $fechaEmision->format('H:i:s'),
                'dcu_fecha_vencimiento'    => $fechaVencimiento->format('Y-m-d'),
                'dcu_contiene'            => $_POST['RD_iptContiene'],
                'dcu_observacion'         => $_POST['RD_iptObservacion']
            ];

            $updateDocumento = $tblDcnDocumento->update($dataDocumentoUpdate, ['conditions' => 'dcu_id = ?', 'bind' => [$_POST['RD_iptIdDocumento']]]);

            if ($updateDocumento !== FALSE) {
                $fechaHoy = new DateTime();
                $tblDcnDocumentoSunat = new Documentos_Ds_DcnDocumentoSunat();

                if ($_POST['RD_iptNombreDocumento'] != '') {
                    $dataDocumentoSunat =    [
                        'dcs_emp_id'                     => $rsDocumento['cliente']['id'],
                        'dcs_dcu_id'                     => $_POST['RD_iptIdDocumento'],
                        'dcs_fecha_registro'             => $fechaHoy->format('Y-m-d'),
                        'dcs_hora_registro'                => $fechaHoy->format('H:i:s'),
                        'dcs_usu_id'                    => $_SESSION[FE_USER_SESSION]['usu_id'],
                        'dcs_nombre_archivo_xml'        => $_POST['RD_iptNombreDocumento'],
                        'dcs_dir_xml'                    => constant('DIR_DOCUMENTOS_EMP_FILES_' . $rsDocumento['cliente']['id']) . DS . 'dcn_' . $_POST['RD_iptIdDocumento'] . '_' . $_SESSION['_prepareDocumento']['archivo_xml']['file'],
                        'dcs_contenido_xml'                => file_get_contents(DIR_DOCUMENTOS_FILES_TMP . DS . $_SESSION['_prepareDocumento']['archivo_xml']['file']),
                        'dcs_consulta_xml_code'            => $_SESSION['_prepareDocumento']['respuesta_consulta_xml']['code'],
                        'dcs_consulta_xml_description'    => $_SESSION['_prepareDocumento']['respuesta_consulta_xml']['description']
                    ];

                    // Si contiene CDR
                    if ($_POST['RD_iptCodigoEstadoCdr'] != '') {
                        $dataDocumentoSunat['dcs_nombre_archivo_cdr'] = $_SESSION['_prepareDocumento']['archivo_cdr']['file'];
                        $dataDocumentoSunat['dcs_dir_cdr'] = constant('DIR_DOCUMENTOS_EMP_FILES_' . $rsDocumento['cliente']['id']) . DS . 'dcn_' . $_POST['RD_iptIdDocumento'] . '_' . $_SESSION['_prepareDocumento']['archivo_cdr']['file'];
                        $dataDocumentoSunat['dcs_contenido_cdr'] = file_get_contents(DIR_DOCUMENTOS_FILES_TMP . DS . $_SESSION['_prepareDocumento']['archivo_cdr']['file']);
                        $dataDocumentoSunat['dcs_contenido_cdr_code'] = $_SESSION['_prepareDocumento']['contenido_cdr']['code'];
                        $dataDocumentoSunat['dcs_contenido_cdr_description'] = $_SESSION['_prepareDocumento']['contenido_cdr']['description'];
                    }

                    $idDocumentoSunat = $tblDcnDocumentoSunat->insert($dataDocumentoSunat);

                    if ($idDocumentoSunat !== FALSE) {
                        if ($_POST['RD_iptNombreDocumento'] != '') {
                            if (file_exists(DIR_DOCUMENTOS_FILES_TMP . DS . $_POST['RD_iptNombreDocumento'])) {
                                @rename(DIR_DOCUMENTOS_FILES_TMP . DS . $_POST['RD_iptNombreDocumento'], constant('DIR_DOCUMENTOS_EMP_FILES_' . $rsDocumento['cliente']['id']) . DS . 'dcn_' . $_POST['RD_iptIdDocumento'] . '_' . $_POST['RD_iptNombreDocumento']);

                                // Si contiene CDR
                                if ($_POST['RD_iptCodigoEstadoCdr'] != '') {
                                    @rename(DIR_DOCUMENTOS_FILES_TMP . DS . $_SESSION['_prepareDocumento']['archivo_cdr']['file'], constant('DIR_DOCUMENTOS_EMP_FILES_' . $rsDocumento['cliente']['id']) . DS . 'dcn_' . $_POST['RD_iptIdDocumento'] . '_' . $_SESSION['_prepareDocumento']['archivo_cdr']['file']);
                                }
                            }
                        }
                    }
                }

                // Registro sucesos
                global $scs;

                $scs->registrarSuceso(PROC_DOCUMENTO, $_POST['RD_iptIdDocumento'], HITO_DOCUMENTO_EDITADO, $_SESSION[FE_USER_SESSION]['__persona_empresa']['emp_id'], $_SESSION[FE_USER_SESSION]['__persona_empresa_area']['ema_id'], $dataDocumentoUpdate);

                $response = ['status' => 2];
                echo json_encode($response);
                exit();

                unset($_SESSION['_prepareDocumento']);
            }
        } elseif ($_POST['RD_iptTipoDocumento'] == 2) // FACTURA MANUAL
        {
            $fechaEmision = DateTime::createFromFormat('d/m/Y', $_POST['RD_iptFechaEmision']);
            $fechaVencimiento = DateTime::createFromFormat('d/m/Y', $_POST['RD_iptFechaVencimiento']);

            $dataDocumentoUpdate =     [
                'dcu_tdo_id'             => $_POST['RD_iptTipoDocumento'],
                'dcu_serie'                => $_POST['RD_iptSerieDocumento'],
                'dcu_numero'             => $_POST['RD_iptNumeroDocumento'],
                'dcu_serie_numero'         => $_POST['RD_iptSerieDocumento'] . '-' . $_POST['RD_iptNumeroDocumento'],
                'dcu_fecha_emision'     => $fechaEmision->format('Y-m-d'),
                'dcu_hora_emision'        => $fechaEmision->format('H:i:s'),
                'dcu_fecha_vencimiento'    => $fechaVencimiento->format('Y-m-d'),
                'dcu_contiene'            => $_POST['RD_iptContiene'],
                'dcu_observacion'         => $_POST['RD_iptObservacion']
            ];

            $tblDcnDocumento->update($dataDocumentoUpdate, ['conditions' => 'dcu_id = ?', 'bind' => [$_POST['RD_iptIdDocumento']]]);

            // Registro sucesos
            global $scs;

            $scs->registrarSuceso(PROC_DOCUMENTO, $_POST['RD_iptIdDocumento'], HITO_DOCUMENTO_EDITADO, $_SESSION[FE_USER_SESSION]['__persona_empresa']['emp_id'], $_SESSION[FE_USER_SESSION]['__persona_empresa_area']['ema_id']);

            $response = ['status' => 2];
            echo json_encode($response);
            exit();
        }
    }

    public function agregarArchivo()
    {
        header('Content-Type: application/json');

        if ($_POST['idDocumento'] == '') {
            $error['idDocumento'] = 'No esta definido el item';
        }

        if ($_POST['RD_iptTipoArchivo'] == '0') {
            $error['RD_iptTipoArchivo'] = 'Seleccione el tipo de archivo';
        }

        if ($_POST['RD_iptCodigoArchivo'] == '') {
            $error['RD_iptCodigoArchivo'] = 'Ingrese el codigo del archivo';
        }
        
        if ($_POST['RD_iptArchivoTmp'] == '') {
			$error['error_falta_archivo'] = 'No subio el archivo';
		}
		
		if ($_POST['RD_iptArchivoNombreUpload'] == '') {
			$error['error_falta_archivo'] = 'No subio el archivo';
		}
		
		if ($_POST['RD_iptArchivoExtUpload'] == '') {
			$error['error_falta_archivo'] = 'No subio el archivo';
		}

        //if (count($_SESSION['_prepareDocumento']['archivo']) <= 0) {
          //  $error['error_falta_archivo'] = 'Seleccione un archivo';
        //}


        if (count($error) > 0) {
            echo json_encode(['status' => 1, 'error' => $error]);
            exit();
        }

        $tblDcnDocumento = new Documentos_Ds_DcnDocumento();
        $tblDcnDocumentoArchivo = new Documentos_Ds_DcnDocumentoArchivo();

        $rsDcnDocumento = $tblDcnDocumento->getRow(['dcu_id' => $_POST['idDocumento']]);

        $fechaRegistro = new DateTime();
        $dataArchivo = [
            "dca_dcu_id"            => $_POST['idDocumento'],
            "dca_tia_id"            => $_POST['RD_iptTipoArchivo'],
            "dca_codigo"            => $_POST['RD_iptCodigoArchivo'],
            "dca_observacion"       => $_POST['RD_iptComentarioArchivo'],
            'dca_nombre'			=> $_POST['RD_iptArchivoNombreUpload'],
			'dca_extension'			=> $_POST['RD_iptArchivoExtUpload'],
            //"dca_nombre"            => $_SESSION['_prepareDocumento']['archivo']['nombre'],
            //"dca_extension"         => $_SESSION['_prepareDocumento']['archivo']['extension'],
            "dca_fecha_registro"    =>  $fechaRegistro->format("Y-m-d H:i:s"),
        ];

        $editor = 0;
        $rsdato = (new Select())->from(['dop' => TBL_DCN_DOCUMENTO_ORDEN_PAGO])
            ->where('dop.op_dcu_id = ' . $_POST['idDocumento'] . '')
            ->fetchAll();

        foreach ($rsdato as $item) {
            if (
                $item->op_estado != DCN_DOCUMENTO_ESTADO_ID_REGISTRADO && $item->op_estado != DCN_DOCUMENTO_ESTADO_ID_INGRESADO
                //&& $item->op_estado != DCN_DOCUMENTO_ESTADO_ID_ANULADO)
                && $item->op_estado != DCN_DOCUMENTO_ESTADO_ID_DESAPROBADO && $item->op_estado != DCN_DOCUMENTO_ESTADO_ID_ANULADO
                && $item->op_estado != DCN_DOCUMENTO_ESTADO_ID_CANCELADO
            ) {
                if ($item->op_eliminado != 1) {
                    $editor++;
                }
            }
        }

        if ($editor != 0) {
            $dataArchivo["dca_cambio_xml"] = 1;
        }

        $idDocumentoArchivo = $tblDcnDocumentoArchivo->insert($dataArchivo);


        if ($idDocumentoArchivo !== FALSE) {
            @rename(DIR_DOCUMENTOS_FILES_TMP . DS . $_POST['RD_iptArchivoTmp'], constant('DIR_DOCUMENTOS_EMP_ADJUNTO_' . $rsDcnDocumento['dcu_emp_id']) . DS . 'archivo_' . $idDocumentoArchivo . '.' . $_POST['RD_iptArchivoExtUpload']);
            unset($_SESSION['_prepareDocumento']['archivo']);

            $response = ['status' => 2];
            echo json_encode($response);
            exit();
        }
    }

    public function borrarArchivo()
    {
        if ($_POST['idArchivo'] != '') {
            $tblDcnDocumento = new Documentos_Ds_DcnDocumento();
            $tblDcnDocumentoArchivo = new Documentos_Ds_DcnDocumentoArchivo();

            $rsDcnDocumento = $tblDcnDocumento->getRow(['dcu_id' => $idDocumento]);
            $rsDcnDocumentoArchivo = $tblDcnDocumentoArchivo->getRow(['dca_id' => $_POST['idArchivo']]);

            if ($rsDcnDocumentoArchivo !== FALSE) {
                @unlink(constant('DIR_DOCUMENTOS_EMP_FILES_' . $rsDcnDocumento['dcu_emp_id']) . DS . 'archivo_' . $rsDcnDocumentoArchivo['dca_id'] . '.' . $rsDcnDocumentoArchivo['dca_extension']);

                $tblDcnDocumentoArchivo->delete('dca_id = ' . $_POST['idArchivo']);
            }
        }
    }

    public function cargarListaArchivos()
    {
        if ($_POST['idDocumento'] != '') {
            $idDocumento = $_POST['idDocumento'];
        } else {
            $idDocumento = bmgPrm(4);
        }

        echo Documentos_Fe_Wgt_ListadoArchivosGuardados::render($idDocumento);
    }

    public function listaTipoDocumentos()
    {
        echo Documentos_Fe_Wgt_ListaTipoDocumentos::render();
    }

    public function listaFormaPagos()
    {
        echo Documentos_Fe_Wgt_ListaFormaPagos::render();
    }

    public function listaComplementos()
    {
        echo Documentos_Fe_Wgt_ListadoComplementosGuardados::render($_POST['RD_iptIdDocumento']);
    }

    // DETALLE
    public function listaDocumentoDetalle()
    {
        $callback = $_GET['callback'];
        $idDocumento = $_POST['idDocumento'];

        $tblDcnDocumentoDetalle = new Documentos_Ds_DcnDocumentoDetalle();

        $listaDocumentoDetalle = [];

        $contadorRegistros = 0;

        $rsDcnDocumentoDetalle = $tblDcnDocumentoDetalle->getDocumentoItems($idDocumento);

        foreach ($rsDcnDocumentoDetalle as $item) {
            $tool = '<a id="tool' . $item['ddd_id'] . '" class="mdl-button mdl-js-button mdl-button--icon">
						<i class="material-icons">more_vert</i>
					</a>
					<ul class="mdl-menu mdl-menu--bottom-left mdl-js-menu mdl-js-ripple-effect mdl-menu__main-top-_ext" for="tool' . $item['ddd_id'] . '">';

            // Estos botones aún no funcionan
            $tool .= '<li class="mdl-menu__item"><a class="MD_linkEditarItem" data-iditem="' . $item['ddd_id'] . '" href="#"><i class="material-icons">mode_edit</i> <span>Editar</span></a></li>';
            $tool .= '<li class="mdl-menu__item"><a class="MD_linkQuitarItem" data-iditem="' . $item['ddd_id'] . '" href="/documentos/wsg/procesos-modificar-documento/quitar-item-modificar-documento"><i class="material-icons">delete</i> <span>Eliminar</span></a></li>';

            $tool .= '</ul>';

            $movilidadFechaGasto = new DateTime($item['ddd_movilidad_fecha_gasto']);

            $listaDocumentoDetalle[] = [
                'iddocumentodetalle'        => $item['ddd_id'],
                'tool'                      => $tool,
                'fecha_gasto'               => $movilidadFechaGasto->format('Y-m-d'),
                'fecha_gasto_dia'           => $movilidadFechaGasto->format('d'),
                'fecha_gasto_mes'           => $movilidadFechaGasto->format('m'),
                'fecha_gasto_año'           => $movilidadFechaGasto->format('Y'),
                'motivo_desplazamiento'     => $item['ddd_movilidad_motivo_desplazamiento'],
                'destino_desplazamiento'    => $item['ddd_movilidad_destino'],
                'importe_gastado_viaje'     => $item['ddd_movilidad_importe_gastado'],
                'importe_gastado_dia'       => '---'
            ];

            $contadorRegistros++;
        }

        $response = array('data' => $listaDocumentoDetalle, 'count' => $contadorRegistros);

        echo $_GET['callback'] . '(' . json_encode($response) . ')';
    }

    public function contenidoEditarItemModificarDocumento()
    {
        Documentos_Fe_Wgt_ContenidoEditarItemModificarDocumento::render();
    }

    public function editarItemModificarDocumento()
    {
        header('Content-Type: application/json');

        if ($_POST['MD_iptIdItemEdit'] == '') {
            $error['MD_iptIdItemEdit'] = 'Item no definido';
        }

        if ($_POST['MD_iptMovilidadMotivoEdit'] == '') {
            $error['MD_iptMovilidadMotivoEdit'] = 'Ingrese el motivo de desplazamiento';
        }

        if ($_POST['MD_iptMovilidadDestinoEdit'] == '') {
            $error['MD_iptMovilidadDestinoEdit'] = 'Ingrese el destino';
        }

        if ($_POST['MD_iptMovilidadImporteEdit'] == '') {
            $error['MD_iptMovilidadImporteEdit'] = 'Ingrese el importe que se gastara';
        } else {
            if (!is_numeric($_POST['MD_iptMovilidadImporteEdit']) || (float)$_POST['MD_iptMovilidadImporteEdit'] < 0) {
                $error['MD_iptValidarEntero'] = 'Ingrese un valor decimal o numérico';
            }
        }

        if (count($error) > 0) {
            $response = ['status' => 1, 'error' => $error];
            echo json_encode($response);
            exit();
        }

        $tblDcnDocumento = new Documentos_Ds_DcnDocumento();
        $tblDcnDocumentoDetalle = new Documentos_Ds_DcnDocumentoDetalle();

        $datosEditDocumentoDetalle = [
            'ddd_movilidad_motivo_desplazamiento'   => $_POST['MD_iptMovilidadMotivoEdit'],
            'ddd_movilidad_destino'                 => $_POST['MD_iptMovilidadDestinoEdit'],
            'ddd_movilidad_importe_gastado'         => $_POST['MD_iptMovilidadImporteEdit']
        ];

        $response = $tblDcnDocumentoDetalle->update($datosEditDocumentoDetalle, ['conditions' => 'ddd_id = ?', 'bind' => [$_POST['MD_iptIdItemEdit']]]);

        if ($response == 1) {
            $rsDcnDocumentoDetalle = $tblDcnDocumentoDetalle->getRow(['ddd_id' => $_POST['MD_iptIdItemEdit']]);
            $importeTotalNew = $tblDcnDocumentoDetalle->getGastosMovilidadPorPlanilla($rsDcnDocumentoDetalle['ddd_dcu_id']);

            $datosEditDocumento = [
                'dcu_importe'       => $importeTotalNew['sumatoria'],
                'dcu_importe_neto'  => $importeTotalNew['sumatoria']
            ];

            $tblDcnDocumento->update($datosEditDocumento, ['conditions' => 'dcu_id = ?', 'bind' => [$rsDcnDocumentoDetalle['ddd_dcu_id']]]);

            // Registrar sucesos
            global $scs;

            $scs->registrarSuceso(PROC_DOCUMENTO_DETALLE, $_POST['MF_iptIdItemEdit'], HITO_DOCUMENTO_DETALLE_MODIFICADO, $_SESSION[FE_USER_SESSION]['__persona_empresa']['emp_id'], $_SESSION[FE_USER_SESSION]['__persona_empresa_area']['ema_id'], $datosEditDocumentoDetalle);
            //$scs->registrarSuceso(PROC_DOCUMENTO, $rsDcnDocumentoDetalle['ddd_dcu_id'], HITO_DOCUMENTO_MODIFICADO, $_SESSION[FE_USER_SESSION]['__persona_empresa']['emp_id'], $_SESSION[FE_USER_SESSION]['__persona_empresa_area']['ema_id'], $datosEditDocumento);

            $response = ['status' => 2, 'total_importe_gastado' => $importeTotalNew['sumatoria']];

            echo json_encode($response);

            exit();
        }
    }

    public function quitarItemModificarDocumento()
    {
        header('Content-Type: application/json');

        if ($_POST['idItem'] == '') {
            $error['idItem'] = 'Item no definido';
        }

        if (count($error) > 0) {
            $response = ['status' => 1, 'error' => $error];
            echo json_encode($response);
            exit();
        }

        $tblDcnDocumentoDetalle = new Documentos_Ds_DcnDocumentoDetalle();
        $rsDcnDocumentoDetalle = $tblDcnDocumentoDetalle->getRow(['ddd_id' => $_POST['idItem']]);
        $idDocumento = $rsDcnDocumentoDetalle['ddd_dcu_id'];
        $response = $tblDcnDocumentoDetalle->delete('ddd_id = ' . $_POST['idItem']);

        if ($response) {
            $importeTotalNew = $tblDcnDocumentoDetalle->getGastosMovilidadPorPlanilla($idDocumento);
            $datosEditDocumento = [
                'dcu_importe'       => $importeTotalNew['sumatoria'],
                'dcu_importe_neto'  => $importeTotalNew['sumatoria']
            ];
            (new R())->update(TBL_DCN_DOCUMENTO, $datosEditDocumento, 'dcu_id', $idDocumento);

            $response = [
                'status' => 2,
                'total_importe_gastado' => $importeTotalNew['sumatoria']
            ];

            echo json_encode($response);

            exit();
        }
    }
    
    public function levantarBloqueoDocumento()
    {
    	header('Content-Type: application/json');
    	
    	$tblDcnDocumentoOrdenPago = new Documentos_Ds_DcnDocumentoOrdenPago();
    	
    	$DocumentoOrdenPago = $tblDcnDocumentoOrdenPago->getRow(['op_id' => $_POST['idDocumento']]);
    	
    	$tblDcnDocumento = new Documentos_Ds_DcnDocumento();
    	
    	$updateDcnDocumento = ['dcu_bloqueo' => '0'];
    	
    	$tblDcnDocumento->update($updateDcnDocumento, ['conditions' => 'dcu_id = ?', 'bind' => [$DocumentoOrdenPago['op_dcu_id']]]);
    	
    	$tblDcnDocumentoAccion = new Documentos_Ds_DcnDocumentoOrdenPagoAccion();

		$fechaRegistro = new DateTime();

        $datosDocumentoAccion = [
            'opa_op_id'             => $_POST['idDocumento'],
            'opa_usu_id'            => $_SESSION[FE_USER_SESSION]['usu_id'],
            'opa_tipo'              => DCN_DOCUMENTO_ESTADO_ID_DESBLOQUEO,
            'opa_fecha_registro'    => $fechaRegistro->format('Y-m-d'),
            'opa_hora_registro'     => $fechaRegistro->format('H:i:s')
        ];

		if ($motivo != '') {
			$datosDocumentoAccion['opa_comentario'] = $motivo;
		} else {
			$datosDocumentoAccion['opa_comentario'] = '';
		}

		$tblDcnDocumentoAccion->insert($datosDocumentoAccion);
    	
    	
    	$response = [
                'status' => 2
        ];

        echo json_encode($response);

        exit();
    	
    }
    
     public function agregarBloqueoDocumento()
    {
    	header('Content-Type: application/json');
    	
    	$tblDcnDocumentoOrdenPago = new Documentos_Ds_DcnDocumentoOrdenPago();
    	
    	$DocumentoOrdenPago = $tblDcnDocumentoOrdenPago->getRow(['op_id' => $_POST['idDocumento']]);
    	
    	$updateDcnDocumento = ['dcu_bloqueo' => '1'];
    	
    	$tblDcnDocumento = new Documentos_Ds_DcnDocumento();
    	
    	$tblDcnDocumento->update($updateDcnDocumento, ['conditions' => 'dcu_id = ?', 'bind' => [$DocumentoOrdenPago['op_dcu_id']]]);
    	
    	$tblDcnDocumentoAccion = new Documentos_Ds_DcnDocumentoOrdenPagoAccion();

		$fechaRegistro = new DateTime();

        $datosDocumentoAccion = [
            'opa_op_id'             => $_POST['idDocumento'],
            'opa_usu_id'            => $_SESSION[FE_USER_SESSION]['usu_id'],
            'opa_tipo'              => DCN_DOCUMENTO_ESTADO_ID_BLOQUEO,
            'opa_fecha_registro'    => $fechaRegistro->format('Y-m-d'),
            'opa_hora_registro'     => $fechaRegistro->format('H:i:s')
        ];

		if ($motivo != '') {
			$datosDocumentoAccion['opa_comentario'] = $motivo;
		} else {
			$datosDocumentoAccion['opa_comentario'] = '';
		}

		$tblDcnDocumentoAccion->insert($datosDocumentoAccion);
    	
    	$response = [
                'status' => 2
        ];

        echo json_encode($response);

        exit();
    	
    }
}
