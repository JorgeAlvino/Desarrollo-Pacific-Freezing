<?php

use Greenter\Xml\Parser\InvoiceParser;

class Fondos_Fe_Svc_ProcesosListadoRendiciones
{
    public function contenidoPdfRendicion()
    {
        (new Fondos_Fe_Wgt_ContenidoPdfRendicion())->render();
    }

    public function contenidoVerArchivosAdjuntos()
    {
        echo (new Fondos_Fe_Wgt_ContenidoVerArchivosAdjuntos())->render();
    }

    public function contenidoVerArchivo()
    {
        echo (new Fondos_Fe_Wgt_ContenidoVerArchivo())->render();
    }

    public function listadoRendiciones()
    {
        $callback = $_GET['callback'];

        if ($_POST['params'] != '') {
            $_SESSION['mod_fondos']['listado_rendiciones']['filters'] = $_POST['params'];
            $params = json_decode($_POST['params']);
        }

        $tblFondoRendicion = new Fondos_Ds_FondoRendicion();

        // Obtengo el tipo de usuario
        $tblUsuario = new Usuarios_Ds_Usuario();
        $rsUsuario = $tblUsuario->getRow(['usu_id' => $_SESSION[FE_USER_SESSION]['usu_id']]);
        if ($rsUsuario['usu_nuevo_permiso'] == 0) {
            $tipoUsuario = (new Usuarios_Ds_UsuarioModulo())->getTipoUsuario($_SESSION[FE_USER_SESSION]['usu_id'], MOD_SUB_LISTADO_RENDICIONES);
        } elseif ($rsUsuario['usu_nuevo_permiso'] == 1) {
            $tipoUsuario = (new Usuarios_Ds_UsuarioEmpresaLocalidadModuloPermiso())->getTipoUsuario($_SESSION[FE_USER_SESSION]['usu_id'], $_SESSION[FE_USER_SESSION]['__persona_empresa_entorno_trabajo']['emp_id'], $_SESSION[FE_USER_SESSION]['__persona_empresa_organizacion_entorno_trabajo']['emo_loc_id'], MOD_SUB_LISTADO_RENDICIONES);
        }

        if ($tipoUsuario == ID_USUARIO_OPERADOR) {
            $rsFondoRendicion = $tblFondoRendicion->getListadoFondoRendicionOperador($params);
        } elseif ($tipoUsuario == ID_USUARIO_CONTADOR || $tipoUsuario == ID_USUARIO_GERENCIAL || $tipoUsuario == ID_USUARIO_FINANCIERO || $tipoUsuario == ID_USUARIO_ADMINISTRADOR) {
            $rsFondoRendicion = $tblFondoRendicion->getListadoFondoRendicionAdministrador($params);
        }

        $listaFondoRendiciones = [];

        if (count($rsFondoRendicion['rs']) > 0) {
            foreach ($rsFondoRendicion['rs'] as $item) {
                $tool = '<a id="tool' . $item['fre_id'] . '" class="mdl-button mdl-js-button mdl-button--icon">
							<i class="material-icons">more_vert</i>
						</a>
						<ul class="mdl-menu mdl-menu--bottom-left mdl-js-menu mdl-js-ripple-effect mdl-menu__main-top-_ext" for="tool' . $item['fre_id'] . '">';

                $tool .= '<li class="mdl-menu__item"><a class="" data-idrendicion="' . $item['fre_id'] . '" href="#fondos/ver-rendicion/' . $item['fre_id'] . '"><i class="material-icons">assignment</i> <span>Ver rendicion</span></a></li>';

                if ($item['fre_estado'] == FONDO_RENDICION_ESTADO_ID_REGISTRADO) {
                    $estado = FONDO_RENDICION_ESTADO_FORMAT_REGISTRADO;
                    $tplEstado = '<div class="mdl-status-box mdl-color-silver-box"><p class="mdl-text-status-box">' . $estado . '</p></div> ';
                } elseif ($item['fre_estado'] == FONDO_RENDICION_ESTADO_ID_EN_PROCESO) {
                    $estado = FONDO_RENDICION_ESTADO_FORMAT_EN_PROCESO;
                    $tplEstado = '<div class="mdl-status-box mdl-color-mustard-box"><p class="mdl-text-status-box">' . $estado . '</p></div> ';
                } elseif ($item['fre_estado'] == FONDO_RENDICION_ESTADO_ID_COMPLETADO) {
                    $estado = FONDO_RENDICION_ESTADO_FORMAT_COMPLETADO;
                    $tplEstado = '<div class="mdl-status-box mdl-color-turquoise-box"><p class="mdl-text-status-box">' . $estado . '</p></div> ';
                } elseif ($item['fre_estado'] == FONDO_RENDICION_ESTADO_ID_CANCELADO) {
                    $estado = FONDO_RENDICION_ESTADO_FORMAT_CANCELADO;
                    $tplEstado = '<div class="mdl-status-box mdl-color-red-box"><p class="mdl-text-status-box">' . $estado . '</p></div> ';
                }

                $tool .= '</ul>';

                if ($item['fon_nuevo'] == 1) {
                    $tblFondoRendicionArchivo = new Fondos_Ds_FondoRendicionArchivo();
                    $rsFondoRendicionArchivo = $tblFondoRendicionArchivo->getAll(['rar_fre_id' => $item['fre_id'], 'rar_eliminado' => 0]);
                    $item['total_entregado'] = 0;
                    foreach ($rsFondoRendicionArchivo as $key => $fondoRendicionArchivo) {
                        $item['total_entregado'] += $fondoRendicionArchivo['rar_importe_entregado'];
                    }
                    $item['total_restante'] = $item['total_entregado'];
                    $item['total_entregado'] = $item['tim_simbolo'] . " " . number_format($item['total_entregado'], 2, '.', ',');

                    if ($item['fon_fot_id'] == 3) {
                        $item['total_restante'] = $item['tim_simbolo'] . " " .  number_format(0, 2, '.', ',');
                    } else {
                        $tblFondo = new Fondos_Ds_Fondo();
                        $rsFondoSustento = $tblFondo->getFondoSustento($item['fon_id']);
                        $totalEgresos = 0;
                        foreach ($rsFondoSustento as $key => $documento) {
                            $totalEgresos += $documento['importe'];
                            if (in_array($documento['dcu_estado'], [DCN_DOCUMENTO_ESTADO_ID_DESAPROBADO, DCN_DOCUMENTO_ESTADO_ID_CANCELADO, DCN_DOCUMENTO_ESTADO_ID_ANULADO])) {
                                $totalEgresos -= $documento['importe'];
                            }
                        }
                        $item['total_rendido'] = $item['tim_simbolo'] . " " . number_format((float) $totalEgresos, 2, '.', ',');
                        $item['total_restante'] = $item['total_restante'] - $totalEgresos;
                        $item['total_restante'] = $item['tim_simbolo'] . " " .  number_format((float) $item['total_restante'], 2, '.', ',');
                    }
                }

                $listaFondoRendiciones[] =    [
                    'tool'              => $tool,
                    'estado'            => $estado,
                    'tpl_estado'        => $tplEstado,
                    'idrendicion'       => $item['sre_sef_id'],
                    'codigo_rendicion'  => $item['fre_codigo'],
                    'codigo_fondo'      => $item['fon_codigo'],
                    'semana'            => $item['pdi_numero'],
                    'total_items'       => $item['total_items'],
                    'total_entregado'   => $item['total_entregado'],
                    'total_restante'    => $item['total_restante'],
                    'total_rendido'     => $item['total_rendido'],
                    'total_devuelto'    => $item['total_devuelto'],
                    'f_registro'        => $item['fre_fecha_registro'],
                    'h_registro'        => $item['fre_hora_registro']
                ];
            }
        }

        $response = array('data' => $listaFondoRendiciones, 'count' => $rsFondoRendicion['total']);

        echo $callback . '(' . json_encode($response) . ')';
    }

    public function generarPdfRendicion()
    {
        header('Content-Type: application/json');

        if ($_POST['idRendicion'] != '') {
            $tblFondoRendicion = new Fondos_Ds_FondoRendicion();
            $rsFondoRendicion = $tblFondoRendicion->getRow(['fre_id' => $_POST['idRendicion']]);

            $tblFondoRendicionArchivo = new Fondos_Ds_FondoRendicionArchivo();

            // Crear PDF de la rendicion
            (new Fondos_Fe_Wgt_ContenidoPdfRendicion())->render($_POST['idRendicion']);

            $rsFondoRendicionArchivo = $tblFondoRendicionArchivo->getRow(['rar_fre_id' => $_POST['idRendicion'], 'rar_tia_id' => 32, 'rar_eliminado' => 0]);

            if ($rsFondoRendicionArchivo !== FALSE) {
                $linkPdfRendicion = '/svc/get-file/rendiciones-' . $rsFondoRendicion['fre_emp_id'] . '-adjunto-' . 'rendicion_' . $_POST['idRendicion'] . '.pdf';

                echo json_encode(['status' => 2, 'link_pdf' => $linkPdfRendicion]);
            }
        } else {
            echo json_encode(['status' => 1, 'error' => 'Error general']);
        }
    }

    public function generarExcelRendicion()
    {
        header('Content-Type: application/json');

        if ($_POST['idRendicion'] != '') {
            $tblFondoDetalle = new Fondos_Ds_FondoDetalle();
            $tblFondoRendicion = new Fondos_Ds_FondoRendicion();
            $tblFondoRendicionArchivo = new Fondos_Ds_FondoRendicionArchivo();
            $tblFondoRendicionDetalle = new Fondos_Ds_FondoRendicionDetalle();

            //Datos generales del fondo y la rendición
            $rsFondoRendicion = $tblFondoRendicion->getRendicionDatosCrearExcel($_POST['idRendicion']);

            //Suma total de los documentos sustentados
            $totalEgresos = ($tblFondoDetalle->getFondoTotalSustentosNuevo($rsFondoRendicion['fon_id']))['monto_sustentos'];

            //Suma total de los egresos/Constancia de entrega de fondos
            $rsFondoRendicionArchivo = $tblFondoRendicionArchivo->getArchivosByRendicion($_POST['idRendicion']);
            $totalIngresos = 0;
            foreach ($rsFondoRendicionArchivo as $key => $pago) {
                $totalIngresos += $pago['rar_importe_entregado'];
            }

            //Listado de los documentos sustentados
            $rsFondoDetalle = $tblFondoRendicionDetalle->getRendicionItemsNuevo($_POST['idRendicion']);

            $xlsCreador = $_SESSION[FE_USER_SESSION]['__persona']['prs_nombres'] . ' ' . $_SESSION[FE_USER_SESSION]['__persona']['prs_apellido_paterno'];
            $xlsTitle = $_POST['idRendicion'] . '. Rendición ' . $rsFondoRendicion['fre_codigo'];
            $xlsCategory = 'Información de la rendición.';

            // Crear nuevo objeto de PHPExcel
            $objPHPExcel = new PHPExcel();

            $objPHPExcel->getProperties()->setCreator($xlsCreador)
                ->setLastModifiedBy($xlsCreador)
                ->setTitle($xlsTitle)
                ->setSubject($xlsTitle)
                ->setDescription($xlsTitle)
                ->setKeywords($xlsCategory)
                ->setCategory($xlsCategory);

            //Hoja 1 con la información general del fondo
            $objWorkSheet = $objPHPExcel->createSheet(0);
            $objWorkSheet
                ->setTitle("Información general")
                ->setCellValue('A1', 'Rendicion N°: ' . $rsFondoRendicion['fre_codigo'])
                ->setCellValue('A2', 'Fondo N°: ' . $rsFondoRendicion['fon_codigo'])
                ->setCellValue('A4', 'Empresa: ' . $rsFondoRendicion['emp_nombre'])
                ->setCellValue('A5', 'Localidad: ' . $rsFondoRendicion['loc_nombre'])
                ->setCellValue('A6', 'Área: ' . $rsFondoRendicion['ema_area'])
                ->setCellValue('A7', 'Usuario: ' . $rsFondoRendicion['prs_nombres'] . " " . $rsFondoRendicion['prs_apellido_paterno'] . " " . $rsFondoRendicion['prs_apellido_materno'])
                ->setCellValue('A8', 'Semana: ' . $rsFondoRendicion['pdi_numero'] . " (" . (new DateTime($rsFondoRendicion['pdi_fecha_inicio']))->format('d/m/Y') . " - " . (new DateTime($rsFondoRendicion['pdi_fecha_fin']))->format('d/m/Y') . ")")
                ->setCellValue('A9', 'Tipo moneda: ' . $rsFondoRendicion['tim_terminacion'])
                ->setCellValue('A11', 'Total ingresos: ' . $rsFondoRendicion['tim_simbolo'] . " " . number_format($totalIngresos, 2, '.', ''))
                ->setCellValue('A12', 'Total egresos: ' . $rsFondoRendicion['tim_simbolo'] . " " . $totalEgresos);

            if ($totalIngresos == $totalEgresos) {
            } elseif ($totalIngresos > $totalEgresos) {
                $objWorkSheet->setCellValue('A13', 'Devolver: ' . $rsFondoRendicion['tim_simbolo'] . " " . number_format($totalIngresos - $totalEgresos, 2, '.', ''));
            } elseif ($totalIngresos < $totalEgresos) {
                $objWorkSheet->setCellValue('A13', 'Reembolso: ' . $rsFondoRendicion['tim_simbolo'] . " " . number_format($totalEgresos - $totalIngresos, 2, '.', ''));
            }

            //Constancia de entrega de fondos
            $objWorkSheet = $objPHPExcel->createSheet(1);
            $objWorkSheet
                ->setTitle("Entrega de fondos")
                ->setCellValue('A1', 'Fecha')
                ->setCellValue('B1', 'Hora')
                ->setCellValue('C1', 'Usuario')
                ->setCellValue('D1', 'Archivo')
                ->setCellValue('E1', 'Código')
                ->setCellValue('F1', 'Comentario')
                ->setCellValue('G1', 'Monto');
            $row = 2;
            foreach ($rsFondoRendicionArchivo as $key => $constanciaEntregaFondo) {
                $tblPersona = new Personas_Ds_Persona();
                $usuario = (array) (new R())->get(TBL_USUARIO, 'usu_id', $constanciaEntregaFondo['rar_usu_id_creador']);
                $pagoPersonaCreador = $tblPersona->getDatosPersonaById($usuario['usu_prs_id']);
                $objWorkSheet
                    ->setCellValue('A' . $row, (new DateTime($constanciaEntregaFondo['rar_fecha_registro']))->format('d/m/Y'))
                    ->setCellValue('B' . $row, (new DateTime($constanciaEntregaFondo['rar_fecha_registro']))->format('H:i:s'))
                    ->setCellValue('C' . $row, $pagoPersonaCreador['prs_nombres'] . ' ' . $pagoPersonaCreador['prs_apellido_paterno'] . ' ' . $pagoPersonaCreador['prs_apellido_materno'])
                    ->setCellValue('D' . $row, $constanciaEntregaFondo['tia_nombre'])
                    ->setCellValue('E' . $row, $constanciaEntregaFondo['rar_codigo'])
                    ->setCellValue('F' . $row, $constanciaEntregaFondo['rar_comentario'])
                    ->setCellValue('G' . $row, $rsFondoRendicion['tim_simbolo'] . " " . $constanciaEntregaFondo['rar_importe_entregado']);
                $row++;
            }
            $objWorkSheet->getColumnDimension('A')->setAutoSize(true);
            $objWorkSheet->getColumnDimension('B')->setAutoSize(true);
            $objWorkSheet->getColumnDimension('C')->setAutoSize(true);
            $objWorkSheet->getColumnDimension('D')->setAutoSize(true);
            $objWorkSheet->getColumnDimension('E')->setAutoSize(true);
            $objWorkSheet->getColumnDimension('G')->setAutoSize(true);
            $objWorkSheet
                ->mergeCells('A' . $row . ':F' . $row)
                ->setCellValue('A' . $row, 'Total ingresos: ')
                ->setCellValue('G' . $row, $rsFondoRendicion['tim_simbolo'] . " " . $totalIngresos);
            $objWorkSheet->getStyle('A' . $row)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);

            //Sustentos
            $objWorkSheet = $objPHPExcel->createSheet(2);
            $objWorkSheet
                ->setTitle("Sustentos")
                ->setCellValue('A1', 'N°')
                ->setCellValue('B1', 'Fecha')
                ->setCellValue('C1', 'Tipo documento')
                ->setCellValue('D1', 'Número documento')
                ->setCellValue('E1', 'Nombre del emisor')
                ->setCellValue('F1', 'Monto total');
            $row = 2;
            foreach ($rsFondoDetalle as $key => $documentoSustento) {
                $objWorkSheet
                    ->setCellValue('A' . $row, $documentoSustento['dcu_id'])
                    ->setCellValue('B' . $row, (new DateTime($documentoSustento['dcu_fecha_recepcion']))->format('d/m/Y'))
                    ->setCellValue('C' . $row, $documentoSustento['tdo_nombre'])
                    ->setCellValue('D' . $row, $documentoSustento['dcu_serie_numero'])
                    ->setCellValue('E' . $row, $documentoSustento['dcu_rte_nombre'])
                    ->setCellValue('F' . $row, $rsFondoRendicion['tim_simbolo'] . " " . number_format($documentoSustento['dcu_importe'], 2, '.', ''));
                $row++;
            }
            $objWorkSheet->getColumnDimension('A')->setAutoSize(true);
            $objWorkSheet->getColumnDimension('B')->setAutoSize(true);
            $objWorkSheet->getColumnDimension('C')->setAutoSize(true);
            $objWorkSheet->getColumnDimension('D')->setAutoSize(true);
            $objWorkSheet->getColumnDimension('E')->setAutoSize(true);
            $objWorkSheet->getColumnDimension('F')->setAutoSize(true);
            $objWorkSheet
                ->mergeCells('A' . $row . ':E' . $row)
                ->setCellValue('A' . $row, 'Total egresos: ')
                ->setCellValue('F' . $row, $rsFondoRendicion['tim_simbolo'] . " " . $totalEgresos);
            $objWorkSheet->getStyle('A' . $row)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);

            //Para obtener el detalle de los comprobantes electrónicos
            $objWorkSheet = $objPHPExcel->createSheet(3);
            $objWorkSheet
                ->setTitle("Detalle de los CPE")
                ->setCellValue('A1', 'N° documento')
                ->setCellValue('B1', 'Descripción')
                ->setCellValue('C1', 'Unidad Medida')
                ->setCellValue('D1', 'Cantidad')
                ->setCellValue('E1', 'Precio Unitario')
                ->setCellValue('F1', 'IGV Unitario')
                ->setCellValue('G1', 'Total Ítem');
            $row = 2;
            foreach ($rsFondoDetalle as $key => $documentoSustento) {
                if ($documentoSustento['dcu_tdo_id'] == ID_TIPO_DOC_FACTURA_ELECTRONICA) {
                    $tblDcnDocumentoSunat = new Documentos_Ds_DcnDocumentoSunat();
                    $rsDcnDocumentoSunat = $tblDcnDocumentoSunat->getRow(['dcs_dcu_id' => $documentoSustento['dcu_id']]);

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
                                $objWorkSheet
                                    ->setCellValue('A' . $row, $documentoSustento['dcu_id'])
                                    ->setCellValue('B' . $row, $item->getDescripcion())
                                    ->setCellValue('C' . $row, $rsUnidadMedida['tun_descripcion'])
                                    ->setCellValue('D' . $row, $item->getCantidad())
                                    ->setCellValue('E' . $row, ftnFormatDecimal($item->getMtoValorUnitario()))
                                    ->setCellValue('F' . $row, ftnFormatDecimal($item->getIgv()))
                                    ->setCellValue('G' . $row, ftnFormatDecimal(($item->getMtoValorUnitario() * $item->getCantidad()) + $item->getIgv()));
                                $row++;
                            }
                        } else {
                            $objWorkSheet
                                ->setCellValue('A' . $row, $documentoSustento['dcu_id'])
                                ->setCellValue('B' . $row, 'No hay ítems');
                            $row++;
                        }
                    } else {
                        $objWorkSheet
                            ->setCellValue('A' . $row, $documentoSustento['dcu_id'])
                            ->setCellValue('B' . $row, 'Archivo XML no encontrado');
                        $row++;
                    }
                }
            }

            //nombre xlsx
            $fechaGeneracion = new DateTime();
            $nombreXlsx =  $xlsTitle . " " . $fechaGeneracion->format('d-m-Y H_i_s');

            // Set active sheet index to the first sheet, so Excel opens this as the first sheet
            $objPHPExcel->setActiveSheetIndex(2);
            // Redirect output to a client’s web browser (Excel2007)
            header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
            header('Content-Disposition: attachment;filename="' . $nombreXlsx . '.xlsx"');
            header('Cache-Control: max-age=0');
            // If you're serving to IE 9, then the following may be needed
            header('Cache-Control: max-age=1');
            // If you're serving to IE over SSL, then the following may be needed
            header('Expires: Mon, 26 Jul 1997 05:00:00 GMT'); // Date in the past
            header('Last-Modified: ' . gmdate('D, d M Y H:i:s') . ' GMT'); // always modified
            header('Cache-Control: cache, must-revalidate'); // HTTP/1.1
            header('Pragma: public'); // HTTP/1.0
            $objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel2007');
            ob_end_clean();
            $objWriter->save('php://output');
            exit();
        } else {
            echo json_encode(['status' => 1, 'error' => 'Error general']);
        }
    }
}
