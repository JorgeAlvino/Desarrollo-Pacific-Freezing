<?php

use Cpe\Tools\XmlParser;
use Greenter\Model\Response\CdrResponse;
use Greenter\Ws\Reader\DomCdrReader;
use Greenter\Ws\Reader\XmlReader;
use Greenter\Xml\Parser\InvoiceParser;
use Greenter\Xml\Parser\ReceiptParser;
use Greenter\Xml\Parser\NoteParser;
use Greenter\Ubl\UblValidator;

class Documentos_Fe_Wgt_VistaPreviaDocumentoGuardado
{
    public function render()
    {
        $tlbRegistry = new Fw_Ds_Registry();

        $volt = new Volt();
        $volt->test_the_if = true;

        $textError = '';

        $idDocumento = $_POST['idDocumento'];

        $tblDcnDocumento = new Documentos_Ds_DcnDocumento();
        $tblDcnDocumentoSunat = new Documentos_Ds_DcnDocumentoSunat();

        $rsDcnDocumento = $tblDcnDocumento->getRow(['dcu_id' => $idDocumento]);
        $rsDcnDocumentoSunat = $tblDcnDocumentoSunat->getRow(['dcs_dcu_id' => $idDocumento]);

        if (file_exists($rsDcnDocumentoSunat['dcs_dir_xml'])) {
            $porcentajeIGV = $tlbRegistry->getRegistry('PORCENTAJE_IGV');

            if ($porcentajeIGV === FALSE) {
                $porcentajeIGV = 18;
            }

            //lo comente por que estaba fallando
            //$xmlDocumentoParser = new XmlParser();

            $xml = file_get_contents($rsDcnDocumentoSunat['dcs_dir_xml']);

            // Código para lidiar con caracteres mal codificados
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

            if ($rsDcnDocumento['dcu_tdo_id'] == 1) // FACTURA ELECTRÓNICA
            {
                $invoiceParser = new InvoiceParser();

                $rsDocumento = $invoiceParser->parse($xml);

                //lo comente por que estaba fallando
                //$error = $xmlDocumentoParser->getError();

                if (count($error) > 0) {
                    foreach ($error as $key => $value) {
                        $textError .= $value . '<br />';
                    }
                }

                $frmDocumento['cliente'] = ['ruc' => $rsDocumento->getClient()->getNumDoc(), 'nombre_empresa' => $rsDocumento->getClient()->getRznSocial()];

                $frmDocumento['tipo_documento'] = $rsDocumento->getTipoDoc();

                $frmDocumento['serie_numero'] = $rsDocumento->getSerie() . '-' . $rsDocumento->getCorrelativo();

                $fechaEmision = $rsDocumento->getFechaEmision();

                $frmDocumento['fecha_emision'] = $fechaEmision->format('d/m/Y');

                if ($rsDocumento->getFormaPago() != null) {
                    $frmDocumento['forma_pago'] = $rsDocumento->getFormaPago()->getTipo();

                    foreach ($rsDocumento->getCuotas() as $key => $cuota) {
                        $frmDocumento['cuotas'][] = [
                            'numero_cuota'  => 'Cuota' . str_pad(($key + 1), 3, "0", STR_PAD_LEFT),
                            'fecha_pago'    => $cuota->getFechaPago()->format('d/m/Y'),
                            'moneda'        => $cuota->getMoneda(),
                            'monto'         => $cuota->getMonto(),
                        ];
                    }
                }

                $tblFctTipoMoneda = new Facturacion_Ds_FctTipoMoneda();

                $rsFctTipoMoneda = $tblFctTipoMoneda->getRow(['tim_codigo' => $rsDocumento->getTipoMoneda()]);

                if ($rsFctTipoMoneda !== FALSE) {
                    $frmDocumento['tipo_moneda'] = $rsFctTipoMoneda['tim_codigo'];
                    $frmDocumento['simbolo_moneda'] = $rsFctTipoMoneda['tim_simbolo'];
                }

                $frmDocumento['igv_total'] = ftnFormatDecimal(round(($porcentajeIGV / 100) * $rsDocumento->getMtoOperGravadas(), 2));
                $frmDocumento['importe_total'] = ftnFormatDecimal($rsDocumento->getMtoImpVenta());

                if ($rsDocumento->getFecVencimiento() != '') {
                    $fechaVencimiento = $rsDocumento->getFecVencimiento();
                    $frmDocumento['fecha_vencimiento'] = $fechaVencimiento->format('d/m/Y');
                }

                $rsEmpresa = ruc($rsDocumento->getCompany()->getRuc());

                if ($rsEmpresa !== FALSE) {
                    $frmDocumento['emisor'] = (array)$rsEmpresa->data;
                }

                // Detalles
                $detalles = $rsDocumento->getDetails();

                if (count($detalles) > 0) {
                    $tblUnidadMedida = new Facturacion_Ds_FctTipoUnidadMedidaComercial();

                    foreach ($detalles as $item) {
                        $rsUnidadMedida = $tblUnidadMedida->getRow(['tun_codigo' => $item->getUnidad()]);

                        $row = [
                            'unidad_medida'     => $rsUnidadMedida['tun_descripcion'],
                            'cantidad'             => $item->getCantidad(),
                            'codigo_producto'     => $item->getCodProducto(),
                            'descripcion'         => $item->getDescripcion(),
                            'valor_unitario'     => ftnFormatDecimal($item->getMtoValorUnitario()),
                            'igv_unitario'        => ftnFormatDecimal($item->getIgv()),
                            'total_item'         => ftnFormatDecimal(($item->getMtoValorUnitario() * $item->getCantidad()) + $item->getIgv())
                        ];

                        $frmDocumento['items'][] = $row;
                    }
                }

                // Leyendas
                $leyendas = $rsDocumento->getLegends();

                if (count($leyendas) > 0) {
                    foreach ($leyendas as $leyenda) {
                        $codigoLeyenda = $leyenda->getCode();

                        if ($codigoLeyenda == '1000') {
                            $frmDocumento['monto_letras'] = strtoupper($leyenda->getValue());
                        }
                        if ($codigoLeyenda == '2006') {
                            $frmDocumento['detraccion_letras'] = 1;
                        }
                    }
                }

                // Detracción
                $detraccion = $rsDocumento->getDetraccion();

                if ($detraccion != '') {
                    $frmDocumento['detraccion_codigo_bien'] = $detraccion->getCodBienDetraccion();

                    $detraccionCuentaBanco = $detraccion->getCtaBanco();
                    $frmDocumento['detraccion_cuenta_banco'] = str_replace(' ', '-', $detraccionCuentaBanco);

                    $frmDocumento['detraccion_porcentaje'] = $detraccion->getPercent();
                    $frmDocumento['detraccion_monto_total'] = $detraccion->getMount();

                    $detraccionMedioPago = $detraccion->getCodMedioPago();

                    if ($detraccionMedioPago = '001') {
                        $frmDocumento['detraccion_medio_pago'] = 'Depósito en cuenta';
                    } elseif ($detraccionMedioPago = '002') {
                        $frmDocumento['detraccion_medio_pago'] = 'Giro';
                    } elseif ($detraccionMedioPago = '003') {
                        $frmDocumento['detraccion_medio_pago'] = 'Transferencia de fondos';
                    } elseif ($detraccionMedioPago = '004') {
                        $frmDocumento['detraccion_medio_pago'] = 'Orden de pago';
                    } elseif ($detraccionMedioPago = '005') {
                        $frmDocumento['detraccion_medio_pago'] = 'Tarjeta de debito';
                    } elseif ($detraccionMedioPago = '006') {
                        $frmDocumento['detraccion_medio_pago'] = 'Tarjeta de crédito emitida en el país por una Empresa del Sistema Financiero';
                    } elseif ($detraccionMedioPago = '007') {
                        $frmDocumento['detraccion_medio_pago'] = 'Cheques con la cláusula de "no negociables", "intransferibles", "no a la orden" u otra equivalente, a que se refiere el inciso g) del artículo 5° de la Ley.';
                    } elseif ($detraccionMedioPago = '008') {
                        $frmDocumento['detraccion_medio_pago'] = 'Efectivo, por operaciones en las que no existe obligación de utilizar Medios de Pago.';
                    } elseif ($detraccionMedioPago = '009') {
                        $frmDocumento['detraccion_medio_pago'] = 'Efectivo, en los demás casos.';
                    } elseif ($detraccionMedioPago = '010') {
                        $frmDocumento['detraccion_medio_pago'] = 'Medios de Pago usados en comercio exterior';
                    } elseif ($detraccionMedioPago = '011') {
                        $frmDocumento['detraccion_medio_pago'] = 'Documentos emitidos por la EDPYMES y las Cooperativas de Ahorro y Crédito no autorizadas a captar depósitos del público.';
                    } elseif ($detraccionMedioPago = '012') {
                        $frmDocumento['detraccion_medio_pago'] = 'Tarjetas de crédito emitida en el país o en el exterior por una empresa no perteneciente al Sistema Financiero, cuyo objeto principal sea la emisión y administración de tarjetas de crédito.';
                    } elseif ($detraccionMedioPago = '013') {
                        $frmDocumento['detraccion_medio_pago'] = 'Tarjetas de crédito emitidas en el exterior por empresas bancarias o financieras no domiciliadas.';
                    } elseif ($detraccionMedioPago = '099') {
                        $frmDocumento['detraccion_medio_pago'] = 'Otros medios de pago';
                    }
                }

                // Operaciones
                $operacionesGravadas = $rsDocumento->getMtoOperGravadas();

                if ($operacionesGravadas != '') {
                    $frmDocumento['operaciones_gravadas'] = number_format((float)$operacionesGravadas, 2, '.', '');
                }

                $operacionesExoneradas = $rsDocumento->getMtoOperExoneradas();

                if ($operacionesExoneradas != '') {
                    $frmDocumento['operaciones_exoneradas'] = number_format((float)$operacionesExoneradas, 2, '.', '');
                } else {
                    $frmDocumento['operaciones_exoneradas'] = '0.00';
                }

                $operacionesGratuitas = $rsDocumento->getMtoOperGratuitas();

                if ($operacionesGratuitas != '') {
                    $frmDocumento['operaciones_gratuitas'] = number_format((float)$operacionesGratuitas, 2, '.', '');
                }

                $operacionesInafectas = $rsDocumento->getMtoOperInafectas();

                if ($operacionesInafectas != '') {
                    $frmDocumento['operaciones_inafectas'] = number_format((float)$operacionesInafectas, 2, '.', '');
                } else {
                    $frmDocumento['operaciones_inafectas'] = '0.00';
                }

                $otrosCargos = $rsDocumento->getSumOtrosCargos();

                if ($otrosCargos != '') {
                    $frmDocumento['otros_cargos'] = number_format((float)$otrosCargos, 2, '.', '');
                } else {
                    $frmDocumento['otros_cargos'] = '0.00';
                }
            } elseif ($rsDcnDocumento['dcu_tdo_id'] == 11) // RECIBO POR HONORARIO ELECTRÓNICO
            {
                $receiptParser = new ReceiptParser();
                $rsDocumento = $receiptParser->parse($xml);

                $frmDocumento['tipo_documento'] = SUNAT_COD_RECIBO_X_HONORARIO;

                $tblEmpresa = new Empresas_Ds_Empresa();

                $rsEmpresa = $tblEmpresa->getEmpresaRuc($rsDocumento->getReceptor()->getNumDoc());

                $frmDocumento['cliente'] = ['id' => $rsEmpresa['emp_id'], 'ruc' => $rsDocumento->getReceptor()->getNumDoc(), 'nombre_empresa' => $rsDocumento->getReceptor()->getRznSocial()];

                $rsEmpresa = ruc($rsDocumento->getPerson()->getRuc());

                if ($rsEmpresa !== FALSE) {
                    $frmDocumento['emisor'] = (array)$rsEmpresa->data;
                    $frmDocumento['emisor_direccion'] = $rsDocumento->getPerson()->getAddress()->getDireccion();
                }

                $frmDocumento['clasificacion'] = 2; //financiero

                $frmDocumento['serie'] = $rsDocumento->getSerie();

                $frmDocumento['numero'] = $rsDocumento->getCorrelativo();

                $frmDocumento['serie_numero'] = $rsDocumento->getSerie() . '-' . $rsDocumento->getCorrelativo();

                $fechaEmision = $rsDocumento->getFechaEmision();

                $frmDocumento['fecha_emision'] = $fechaEmision->format('d/m/Y');

                $frmDocumento['concepto'] = $rsDocumento->getConcepto();

                $frmDocumento['monto_letras'] = $rsDocumento->getMontoLetras();

                if ($rsDocumento->getFormaPago() != null) {
                    $frmDocumento['forma_pago'] = $rsDocumento->getFormaPago()->getTipo();

                    foreach ($rsDocumento->getCuotas() as $key => $cuota) {
                        $frmDocumento['cuotas'][] = [
                            'numero_cuota'  => 'Cuota' . str_pad(($key + 1), 3, "0", STR_PAD_LEFT),
                            'fecha_pago'    => $cuota->getFechaPago()->format('d/m/Y'),
                            'moneda'        => $cuota->getMoneda(),
                            'monto'         => $cuota->getMonto(),
                        ];
                    }
                }

                $tblFctTipoMoneda = new Facturacion_Ds_FctTipoMoneda();
                $rsFctTipoMoneda = $tblFctTipoMoneda->getRow(['tim_codigo' => $rsDocumento->getMoneda()]);

                if ($rsFctTipoMoneda !== FALSE) {
                    $frmDocumento['moneda_codigo'] = $rsFctTipoMoneda['tim_codigo'];
                    $frmDocumento['moneda_simbolo'] = $rsFctTipoMoneda['tim_simbolo'];
                }

                $frmDocumento['sub_total'] = $rsDocumento->getSubTotal();

                $frmDocumento['retencion_porcentaje'] = $rsDocumento->getPorcentaje();

                $frmDocumento['retencion_monto'] = $rsDocumento->getRetencion();

                $frmDocumento['total'] = $rsDocumento->getTotal();
            } elseif ($rsDcnDocumento['dcu_tdo_id'] == 15) // NOTA DE CRÉDITO ELECTRÓNICA
            {
                $noteParser = new NoteParser();

                $rsDocumento = $noteParser->parse($xml);

                $frmDocumento['tipo_documento'] = $rsDocumento->getTipoDoc();

                $rsEmpresa = ruc($rsDocumento->getCompany()->getRuc());

                if ($rsEmpresa !== FALSE) {
                    $frmDocumento['emisor'] = (array)$rsEmpresa->data;
                }

                $frmDocumento['cliente'] = ['ruc' => $rsDocumento->getClient()->getNumDoc(), 'nombre_empresa' => $rsDocumento->getClient()->getRznSocial()];

                $frmDocumento['serie_numero'] = $rsDocumento->getSerie() . '-' . $rsDocumento->getCorrelativo();

                $frmDocumento['doc_afectado'] = $rsDocumento->getNumDocAfectado();

                $fechaEmision = $rsDocumento->getFechaEmision();

                $frmDocumento['fecha_emision'] = $fechaEmision->format('d/m/Y');

                $frmDocumento['monto_letras'] = $rsDocumento->getMontoLetras();

                $tblFctTipoMoneda = new Facturacion_Ds_FctTipoMoneda();
                $rsFctTipoMoneda = $tblFctTipoMoneda->getRow(['tim_codigo' => $rsDocumento->getTipoMoneda()]);

                if ($rsFctTipoMoneda !== FALSE) {
                    $frmDocumento['tipo_moneda'] = $rsFctTipoMoneda['tim_codigo'];
                    $frmDocumento['simbolo_moneda'] = $rsFctTipoMoneda['tim_simbolo'];
                }

                $tblFctTipoNotaCredito = new Facturacion_Ds_FctTipoNotaCredito();
                $rsFctTipoNotaCredito = $tblFctTipoNotaCredito->getRow(['tnc_codigo' => $rsDocumento->getCodMotivo()]);

                if ($rsFctTipoNotaCredito !== FALSE) {
                    $frmDocumento['tipo_nota_credito_id'] = $rsFctTipoNotaCredito['tnc_id'];
                    $frmDocumento['tipo_nota_credito_descripcion'] = $rsFctTipoNotaCredito['tnc_descripcion'];
                }

                $frmDocumento['importe_total'] = ftnFormatDecimal($rsDocumento->getMtoImpVenta());

                // Detalles
                $detalles = $rsDocumento->getDetails();

                if (count($detalles) > 0) {
                    $tblUnidadMedida = new Facturacion_Ds_FctTipoUnidadMedidaComercial();

                    foreach ($detalles as $item) {
                        $rsUnidadMedida = $tblUnidadMedida->getRow(['tun_codigo' => $item->getUnidad()]);

                        $row =    [
                            'unidad_medida'     => $rsUnidadMedida['tun_descripcion'],
                            'cantidad'             => $item->getCantidad(),
                            'codigo_producto'     => $item->getCodProducto(),
                            'descripcion'         => $item->getDescripcion(),
                            'valor_unitario'     => ftnFormatDecimal($item->getMtoValorVenta()),
                            'igv_unitario'        => ftnFormatDecimal($item->getIgv()),
                            'total_item'         => ftnFormatDecimal(($item->getMtoValorVenta() * $item->getCantidad()) + $item->getIgv())
                        ];

                        $frmDocumento['items'][] = $row;
                    }
                }
            } elseif ($rsDcnDocumento['dcu_tdo_id'] == 17) // NOTA DE DÉBITO ELECTRÓNICA
            {
                $noteParser = new NoteParser();

                $rsDocumento = $noteParser->parse($xml);

                $frmDocumento['tipo_documento'] = $rsDocumento->getTipoDoc();

                $rsEmpresa = ruc($rsDocumento->getCompany()->getRuc());

                if ($rsEmpresa !== FALSE) {
                    $frmDocumento['emisor'] = (array)$rsEmpresa->data;
                }

                $frmDocumento['cliente'] = ['ruc' => $rsDocumento->getClient()->getNumDoc(), 'nombre_empresa' => $rsDocumento->getClient()->getRznSocial()];

                $frmDocumento['serie_numero'] = $rsDocumento->getSerie() . '-' . $rsDocumento->getCorrelativo();

                $frmDocumento['doc_afectado'] = $rsDocumento->getNumDocAfectado();

                $fechaEmision = $rsDocumento->getFechaEmision();

                $frmDocumento['fecha_emision'] = $fechaEmision->format('d/m/Y');

                $frmDocumento['monto_letras'] = $rsDocumento->getMontoLetras();

                $tblFctTipoMoneda = new Facturacion_Ds_FctTipoMoneda();
                $rsFctTipoMoneda = $tblFctTipoMoneda->getRow(['tim_codigo' => $rsDocumento->getTipoMoneda()]);

                if ($rsFctTipoMoneda !== FALSE) {
                    $frmDocumento['tipo_moneda'] = $rsFctTipoMoneda['tim_codigo'];
                    $frmDocumento['simbolo_moneda'] = $rsFctTipoMoneda['tim_simbolo'];
                }

                $tblFctTipoNotaDebito = new Facturacion_Ds_FctTipoNotaDebito();
                $rsFctTipoNotaDebito = $tblFctTipoNotaDebito->getRow(['tnd_codigo' => $rsDocumento->getCodMotivo()]);

                if ($rsFctTipoNotaDebito !== FALSE) {
                    $frmDocumento['tipo_nota_debito_id'] = $rsFctTipoNotaDebito['tnd_id'];
                    $frmDocumento['tipo_nota_debito_descripcion'] = $rsFctTipoNotaDebito['tnd_descripcion'];
                }

                $frmDocumento['importe_total'] = ftnFormatDecimal($rsDocumento->getMtoImpVenta());

                // Detalles
                $detalles = $rsDocumento->getDetails();

                if (count($detalles) > 0) {
                    $tblUnidadMedida = new Facturacion_Ds_FctTipoUnidadMedidaComercial();

                    foreach ($detalles as $item) {
                        $rsUnidadMedida = $tblUnidadMedida->getRow(['tun_codigo' => $item->getUnidad()]);

                        $row =    [
                            'unidad_medida'     => $rsUnidadMedida['tun_descripcion'],
                            'cantidad'             => $item->getCantidad(),
                            'codigo_producto'     => $item->getCodProducto(),
                            'descripcion'         => $item->getDescripcion(),
                            'valor_unitario'     => ftnFormatDecimal($item->getMtoValorUnitario()),
                            'igv_unitario'        => ftnFormatDecimal($item->getIgv()),
                            'total_item'         => ftnFormatDecimal(($item->getMtoValorUnitario() * $item->getCantidad()) + $item->getIgv())
                        ];

                        $frmDocumento['items'][] = $row;
                    }
                }
            }
        } else {
            $textError = 'El archivo en mensión no existe';
        }

        $volt->textError = $textError;
        $volt->rsDocumento = $frmDocumento;
        $volt->porcentajeIGV = $porcentajeIGV;

        return $volt->render(DOCUMENTOS_FE_DIR . DS . 'tpl' . DS . 'wgt_vista_previa_documento_cargado.tpl');
    }
}
