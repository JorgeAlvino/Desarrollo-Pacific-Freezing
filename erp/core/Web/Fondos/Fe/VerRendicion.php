<?php

use Greenter\Xml\Parser\InvoiceParser;

class Fondos_Fe_VerRendicion
{
    public function render()
    {
        if (!bmgLogged(FE_USER_SESSION)) {
            bmgRedirect('/main/login');
        }

        $idFondoRendicion = bmgPrm(2);

        $tblFondo = new Fondos_Ds_Fondo();
        $tblFondoDetalle = new Fondos_Ds_FondoDetalle();
        $tblFondoRendicion = new Fondos_Ds_FondoRendicion();
        $tblFondoRendicionArchivo = new Fondos_Ds_FondoRendicionArchivo();
        $tblFondoRendicionDetalle = new Fondos_Ds_FondoRendicionDetalle();
        $tblPeriodo = new Main_Ds_Periodo();
        $tblPeriodoSemanaIso = new Main_Ds_PeriodoSemanaIso();
        $tblEmpresa = new Empresas_Ds_Empresa();
        $tblLocalidad = new Main_Ds_Localidad();
        $tblEmpresaArea = new Empresas_Ds_EmpresaArea();
        $tblPrpTipoPago = new Programacion_Ds_PrpTipoPago();
        $tblPrpFormaPago = new Programacion_Ds_PrpFormaPago();
        $tblFctTipoMoneda = new Facturacion_Ds_FctTipoMoneda();
        $tblPersona = new Personas_Ds_Persona();

        $rsFondoRendicion = $tblFondoRendicion->getRow(['fre_id' => $idFondoRendicion]);

        if ($rsFondoRendicion !== FALSE) {
            $fechaRegistro = new DateTime($rsFondoRendicion['fre_fecha_registro'] . ' ' . $rsFondoRendicion['fre_hora_registro']);
            $rsPeriodoSemanaIso['pdi_fecha_inicio_format'] = $fechaRegistro->format('d/m/Y');
            //$rsPeriodoSemanaIso['pdi_fecha_fin_format'] = $semanaFechaFin->format('d/m/Y');
        }

        $rsFondo = $tblFondo->getRow(['fon_id' => $rsFondoRendicion['fre_fon_id']]);
        $fechaRegistroFondo = new DateTime($rsFondo['fon_fecha_registro'] . ' ' . $rsFondo['fon_hora_registro']);
        $rsFondo['fon_fecha_registro_format'] = $fechaRegistroFondo->format('d/m/Y');
        $totalEntregado = $tblFondoRendicion->getRendicionCantidadItems($idFondoRendicion);
        $totalSustentos = $tblFondoDetalle->getFondoTotalSustentos($rsFondo['fon_id']);
        $totalPorDevolver = bmgToDecimal($totalEntregado['monto_items'] - $totalSustentos['monto_sustentos']);

        $rsFondoRendicionDetalle = $tblFondoRendicionDetalle->getRendicionItems($idFondoRendicion);

        foreach ($rsFondoRendicionDetalle as $item) {
            $rsFondoDetalleHijos = $tblFondoDetalle->getSubItemsFondoDetalle($item['fod_id']);

            if (count($rsFondoDetalleHijos) > 0) {
                $item['es_padre'] = 1;

                foreach ($rsFondoDetalleHijos as $item2) {
                    $item['sub_items'][] = $item2;
                }
            }

            $listadoRendicionDetalle[] = $item;
        }

        if ($rsFondoRendicion['fre_nuevo_fondo'] == 1) {
            $listadoRendicionDetalle = $tblFondoRendicionDetalle->getRendicionItemsNuevo($idFondoRendicion);
            $totalSustentos = $tblFondoDetalle->getFondoTotalSustentosNuevo($rsFondo['fon_id']);

            if ($rsFondo['fon_fot_id'] == 3) {
                $listadoRendicionDetalle = $tblFondoRendicionDetalle->getRendicionItems($idFondoRendicion);
                $totalSustentos = $tblFondoDetalle->getFondoTotalSustentos($rsFondo['fon_id']);
            }

            foreach ($listadoRendicionDetalle as $key => $rendicionDetalle) {
                if ($rsFondo['fon_fot_id'] != 3) {
                    if ($rendicionDetalle['dcu_importe'] != "") {
                        $listadoRendicionDetalle[$key]['dcu_importe'] = $rendicionDetalle['tim_simbolo'] . " " . $rendicionDetalle['dcu_importe'];
                    } else {
                        $listadoRendicionDetalle[$key]['dcu_importe'] = $rendicionDetalle['tim_simbolo'] . " 00.00";
                    }
                }

                $listadoRendicionDetalle[$key]['dcu_fecha_recepcion'] = (new DateTime($rendicionDetalle['dcu_fecha_recepcion']))->format('d/m/Y');

                //Para obtener el detalle de los comprobantes electrónicos
                if ($rendicionDetalle['dcu_tdo_id'] == 1) { // FACTURA ELECTRÓNICA
                    $tblDcnDocumentoSunat = new Documentos_Ds_DcnDocumentoSunat();

                    $rsDcnDocumentoSunat = $tblDcnDocumentoSunat->getRow(['dcs_dcu_id' => $rendicionDetalle['dcu_id']]);

                    if (file_exists($rsDcnDocumentoSunat['dcs_dir_xml'])) {
                        $xml = file_get_contents($rsDcnDocumentoSunat['dcs_dir_xml']);
                        $xml = preg_replace(
                            '/[\x00-\x08\x10\x0B\x0C\x0E-\x19\x7F]' .
                                '|[\x00-\x7F][\x80-\xBF]+' .
                                '|([\xC0\xC1]|[\xF0-\xFF])[\x80-\xBF]*' .
                                '|\xC2-\xDF' .
                                '|\x1A' .
                                '|[\xE0-\xEF]((\x80-\xBF)|(?![\x80-\xBF]{2})|[\x80-\xBF]{3,})/S',
                            '?',
                            $xml
                        );
                        $xml = preg_replace('/\xE0[\x80-\x9F][\x80-\xBF]' . '|\xED[\xA0-\xBF][\x80-\xBF]/S', '?', $xml);

                        $invoiceParser = new InvoiceParser();

                        $rsDocumento = $invoiceParser->parse($xml);
                        $detalles = $rsDocumento->getDetails();
                        if (count($detalles) > 0) {
                            $tblUnidadMedida = new Facturacion_Ds_FctTipoUnidadMedidaComercial();

                            foreach ($detalles as $item) {
                                $rsUnidadMedida = $tblUnidadMedida->getRow(['tun_codigo' => $item->getUnidad()]);

                                $row = [
                                    'unidad_medida'     => $rsUnidadMedida['tun_descripcion'],
                                    'cantidad'          => $item->getCantidad(),
                                    'codigo_producto'   => $item->getCodProducto(),
                                    'descripcion'       => $item->getDescripcion(),
                                    'valor_unitario'    => ftnFormatDecimal($item->getMtoValorUnitario()),
                                    'igv_unitario'      => ftnFormatDecimal($item->getIgv()),
                                    'total_item'        => ftnFormatDecimal(($item->getMtoValorUnitario() * $item->getCantidad()) + $item->getIgv())
                                ];

                                $listadoRendicionDetalle[$key]['items'][] = $row;
                            }
                        } else {
                            $listadoRendicionDetalle[$key]['items'] = null;
                        }
                    } else {
                        $listadoRendicionDetalle[$key]['items'] = null;
                    }
                } else {
                    $listadoRendicionDetalle[$key]['items'] = null;
                }
            }
        }

        $rsPeriodoSemanaIso = $tblPeriodoSemanaIso->getRow(['pdi_id' => $rsFondoRendicion['fre_pdi_id']]);
        if ($rsPeriodoSemanaIso !== FALSE) {
            $semanaFechaInicio = new DateTime($rsPeriodoSemanaIso['pdi_fecha_inicio']);
            $semanaFechaFin = new DateTime($rsPeriodoSemanaIso['pdi_fecha_fin']);
            $rsPeriodoSemanaIso['pdi_fecha_inicio_format'] = $semanaFechaInicio->format('d/m/Y');
            $rsPeriodoSemanaIso['pdi_fecha_fin_format'] = $semanaFechaFin->format('d/m/Y');
        }

        $rsEmpresa = $tblEmpresa->getRow(['emp_id' => $rsFondoRendicion['fre_emp_id']]);
        $rsLocalidad = $tblLocalidad->getRow(['loc_id' => $rsFondoRendicion['fre_loc_id']]);
        $rsEmpresaArea = $tblEmpresaArea->getRow(['ema_id' => $rsFondoRendicion['fre_ema_id']]);
        $rsFctTipoMoneda = $tblFctTipoMoneda->getRow(['tim_id' => $rsFondo['fon_tim_id']]);
        $rsPersona = $tblPersona->getDatosPersonaById($rsFondo['fon_prs_id_creador']);
        $nombrePersonaFormat = $rsPersona['prs_nombres'] . ' ' . $rsPersona['prs_apellido_paterno'] . ' ' . $rsPersona['prs_apellido_materno'];
        $totalArchivosAdjuntos = $tblFondoRendicionArchivo->getTotalArchivosAdjuntos($idFondoRendicion);

        $volt = new Volt();
        $volt->test_the_if = true;

        $volt->rsFondoRendicion = $rsFondoRendicion;
        $volt->totalEntregado = $totalEntregado['monto_items'];
        $volt->totalSustentos = $totalSustentos['monto_sustentos'];
        $volt->totalPorDevolver = $totalPorDevolver;
        $volt->rsFondo = $rsFondo;
        $volt->rsFondoDetalle = $listadoRendicionDetalle;
        $volt->listadoSubItemsFondoDetalle = $listadoSubItemsFondoDetalle;
        $volt->rsPeriodoSemanaIso = $rsPeriodoSemanaIso;
        $volt->rsEmpresa = $rsEmpresa;
        $volt->rsLocalidad = $rsLocalidad;
        $volt->rsEmpresaArea = $rsEmpresaArea;
        $volt->rsFctTipoMoneda = $rsFctTipoMoneda;
        $volt->nombrePersonaFormat = $nombrePersonaFormat;
        $volt->totalArchivosAdjuntos = $totalArchivosAdjuntos['numero_items'];

        if ($rsFondoRendicion['fre_nuevo_fondo'] == 1) {
            $rsFondoRendicionArchivo = $tblFondoRendicionArchivo->getArchivosByRendicion($idFondoRendicion);
            $totalEntregado['monto_items'] = 0;
            foreach ($rsFondoRendicionArchivo as $key => $pago) {
                $rsFondoRendicionArchivo[$key]['fecha_registro_format'] = (new DateTime($pago['rar_fecha_registro']))->format('d/m/Y');
                $totalEntregado['monto_items'] += $pago['rar_importe_entregado'];
                $usuario = (array) (new R())->get(TBL_USUARIO, 'usu_id', $pago['rar_usu_id_creador']);
                $pagoPersonaCreador = $tblPersona->getDatosPersonaById($usuario['usu_prs_id']);
                $rsFondoRendicionArchivo[$key]['persona_creador'] = $pagoPersonaCreador['prs_nombres'] . ' ' . $pagoPersonaCreador['prs_apellido_paterno'] . ' ' . $pagoPersonaCreador['prs_apellido_materno'];
            }
            $volt->rsFondoRendicionArchivo = $rsFondoRendicionArchivo;
            $volt->totalEntregado = $totalEntregado['monto_items'];
        }

        sendJson($volt->render(FONDOS_FE_DIR . DS . 'tpl' . DS . 'ver_rendicion.tpl'));
    }
}
