<?php
ini_set('memory_limit', '1024M');
//ini_set('mysql.connect_timeout', 300);
//Import PHPMailer classes into the global namespace
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\OAuth;
use League\OAuth2\Client\Provider\Google;
use phpDocumentor\Reflection\DocBlock\Tags\Var_;

require_once('/home/www/erp/core/mssql_pivot.php');
//require_once('/home/www/erp/core/mssql_lima.php');
//require_once('/home/www/erp/core/mssql_pivot_produccion.php');

class Sandbox_Fe_Main
{

    public function render()
    {
        //phpinfo();
        //set_time_limit(10800);
        //header('Content-Type: application/json');
        $this->exportarDocumentos();
        exit();
    }

    private function getTasaCambio()
    {
        $tasa = getMainSelectWhere('_MAIN_SELECT_WHERE', '044BDCONTABILIDAD', 'TIPO_CAMBIO', 'TIPOCAMB_FECHA', '2022-08-01');
        echo '<pre>';
        var_dump($tasa);
        echo '</pre>';
    }

    private function getDatosStarSoft()
    {
        $tblEmpresa = new Empresas_Ds_Empresa();

        $rsEmpresas = $tblEmpresa->getAll(['emp_estado' => 1]);

        foreach ($rsEmpresas as $key => $empresa) {
            $compras = (new Fw_Ds_MsSqlPivot())->mainGetAll('_MAIN_FETCH_ALL', $empresa . 'BDCONT2022', 'COMPRAS');

            $cuentasContables = [];

            foreach ($compras as $key => $item) {
                if ($item['CO_C_TPDOC'] == 'FT') {
                    if (!in_array($item['CO_C_CUENT'], $cuentasContables)) {
                        $cuentasContables[] = $item['CO_C_CUENT'];
                    }
                }
            }

            $cuentasContablesAll = (new Fw_Ds_MsSqlPivot())->mainGetAll('_MAIN_FETCH_ALL', $empresa . 'BDCONTABILIDAD', 'PLAN_CUENTA_NACIONAL');

            foreach ($cuentasContablesAll as $key => $item) {
                if (!in_array($item['PLANCTA_CODIGO'], $cuentasContables)) {
                    unset($cuentasContablesAll[$key]);
                }
            }

            foreach ($cuentasContablesAll as $key => $item) {
                echo $item['PLANCTA_CODIGO'] . ' - ' . $item['PLANCTA_DESCRIPCION'] . '<br>';
            }

            echo '<br><br>';
        }
    }

    private function verCuentasContable()
    {

        $empresas = [
            '023',
            '024',
            '035',
            '042',
            '043'
        ];
        foreach ($empresas as $key => $empresa) {
            echo $empresa . '<br>';
            $compras = (new Fw_Ds_MsSqlPivot())->mainGetAll('_MAIN_FETCH_ALL', $empresa . 'BDCONT2022', 'COMPRAS');

            $cuentasContables = [];

            foreach ($compras as $key => $item) {
                if ($item['CO_C_TPDOC'] == 'FT') {
                    if (!in_array($item['CO_C_CUENT'], $cuentasContables)) {
                        $cuentasContables[] = $item['CO_C_CUENT'];
                    }
                }
            }

            /* echo '<pre>';
        var_dump($cuentasContables);
        echo '</pre>';
        echo '<br>';
        foreach ($cuentasContables as $key => $item) {
            echo $item . ',';
        } */

            $cuentasContablesAll = (new Fw_Ds_MsSqlPivot())->mainGetAll('_MAIN_FETCH_ALL', $empresa . 'BDCONTABILIDAD', 'PLAN_CUENTA_NACIONAL');

            foreach ($cuentasContablesAll as $key => $item) {
                if (!in_array($item['PLANCTA_CODIGO'], $cuentasContables)) {
                    unset($cuentasContablesAll[$key]);
                }
            }

            foreach ($cuentasContablesAll as $key => $item) {
                echo $item['PLANCTA_CODIGO'] . ' - ' . $item['PLANCTA_DESCRIPCION'] . '<br>';
            }

            echo '<br><br>';
        }
    }

    private function exportarDocumentos()
    {
        $periodo = '10/2022';

        $fecha = explode("/", $periodo);
        $month = $fecha[0];
        $year = $fecha[1];

        $fechaInicio = $year . '-' . $month . '-01';
        $fechaFin = date('Y-m-t', strtotime($fechaInicio));

        $sql = new Fw_Ds_Select();

        $sql->select()
            ->from(array('do' => TBL_DCN_DOCUMENTO))
            ->joinInner(array('td' => TBL_DCN_TIPO_DOCUMENTO), 'do.dcu_tdo_id = td.tdo_id')
            //->joinInner(array('pe' => TBL_PERSONA), 'ph.phe_prs_id = pe.prs_id', array('prs_id'))
            //->joinInner(array('em' => TBL_EMPRESA), 'ph.phe_emp_id = em.emp_id', array('emp_id', 'emp_nombre'))
            ->where('do.dcu_fecha_emision >= :fechaInicio', array('fechaInicio' => $fechaInicio), true)
            ->where('do.dcu_fecha_emision <= :fechaFin', array('fechaFin' => $fechaFin), true)
            ->where('do.dcu_tdo_id in (' . ID_TIPO_DOC_FACTURA_ELECTRONICA . ')', array(), false)
            //->where('do.dcu_tdo_id in (' . ID_TIPO_DOC_FACTURA_ELECTRONICA . ', ' . ID_TIPO_DOC_RECIBO_HONORARIO_ELECTRONICO . ', ' . ID_TIPO_DOC_NOTA_CREDITO_ELECTRONICA . ', ' . ID_TIPO_DOC_NOTA_DEBITO_ELECTRONICA . ')', array(), false)
            ->where('do.dcu_emp_id = :empresa', array('empresa' => 20), true)
            ->where('do.dcu_version = :version', array('version' => 2), true);

        $sql->order('do.dcu_fecha_emision asc');

        $sql->prepare();

        $rsDocumentos = $sql->fetchAll();

        $xlsCreador = $_SESSION[FE_USER_SESSION]['__persona']['prs_nombres'] . ' ' . $_SESSION[FE_USER_SESSION]['__persona']['prs_apellido_paterno'];
        $xlsTitle = 'C_nombrearchivo';
        $xlsCategory = 'C_nombrearchivo';

        $objPHPExcel = new PHPExcel();

        $objPHPExcel->getProperties()
            ->setCreator($xlsCreador)
            ->setLastModifiedBy($xlsCreador)
            ->setTitle($xlsTitle)
            ->setSubject($xlsTitle)
            ->setDescription($xlsTitle)
            ->setKeywords($xlsCategory)
            ->setCategory($xlsCategory);

        $objWorkSheet = $objPHPExcel->createSheet(0);
        $objWorkSheet->setTitle('Hoja1')
            ->setCellValue('A1', 'CTA CONTABLE')
            ->setCellValue('B1', 'AÑO Y MES PROCESO')
            ->setCellValue('C1', 'SUBDIARIO')
            ->setCellValue('D1', 'COMPROBANTE')
            ->setCellValue('E1', 'FECHA DOCUMENTO')
            ->setCellValue('F1', 'TIPO ANEXO')
            ->setCellValue('G1', 'CODIGO PROVEEDOR')
            ->setCellValue('H1', 'TIPO DOCUMENTO')
            ->setCellValue('I1', 'NRO DOCUMENTO')
            ->setCellValue('J1', 'FECHA VENCIMIENTO')
            ->setCellValue('K1', 'IGV')
            ->setCellValue('L1', 'TASA IGV')
            ->setCellValue('M1', 'IMPORTE')
            ->setCellValue('N1', 'CONV')
            ->setCellValue('O1', 'FECHA REGISTRO')
            ->setCellValue('P1', 'TIPO CAMBIO')
            ->setCellValue('Q1', 'GLOSA')
            ->setCellValue('R1', 'DESTINO')
            ->setCellValue('S1', 'PORC OPE MIXTA')
            ->setCellValue('T1', 'VALOR CIF')
            ->setCellValue('U1', 'TIPO DOC REF')
            ->setCellValue('V1', 'NRO DOC REF')
            ->setCellValue('W1', 'CENTRO DE COSTOS')
            ->setCellValue('X1', 'DETRACCION')
            ->setCellValue('Y1', 'NRO DOC DETRACCION')
            ->setCellValue('Z1', 'FECHA DETRACCION')
            ->setCellValue('AA1', 'FECHA DOC REF')
            ->setCellValue('AB1', 'GLOSA MOVIMIENTO')
            ->setCellValue('AC1', 'DOCUMENTO ANULADO')
            ->setCellValue('AD1', 'IGV POR APLICAR')
            ->setCellValue('AE1', 'CODIGO DETRACCION')
            ->setCellValue('AF1', 'IMPORTACION')
            ->setCellValue('AG1', 'DEBE / HABER')
            ->setCellValue('AH1', 'TASA DETRACCION')
            ->setCellValue('AI1', 'IMPORTE DETRACCION')
            ->setCellValue('AJ1', 'NRO FILE')
            ->setCellValue('AK1', 'OTROS TRIBUTOS')
            ->setCellValue('AL1', 'IMP BOLSA');

        $objWorkSheet->getColumnDimension('A')->setAutoSize(true);
        $objWorkSheet->getColumnDimension('B')->setAutoSize(true);
        $objWorkSheet->getColumnDimension('C')->setAutoSize(true);
        $objWorkSheet->getColumnDimension('D')->setAutoSize(true);
        $objWorkSheet->getColumnDimension('E')->setAutoSize(true);
        $objWorkSheet->getColumnDimension('F')->setAutoSize(true);
        $objWorkSheet->getColumnDimension('G')->setAutoSize(true);
        $objWorkSheet->getColumnDimension('H')->setAutoSize(true);
        $objWorkSheet->getColumnDimension('I')->setAutoSize(true);
        $objWorkSheet->getColumnDimension('J')->setAutoSize(true);
        $objWorkSheet->getColumnDimension('K')->setAutoSize(true);
        $objWorkSheet->getColumnDimension('L')->setAutoSize(true);
        $objWorkSheet->getColumnDimension('M')->setAutoSize(true);
        $objWorkSheet->getColumnDimension('N')->setAutoSize(true);
        $objWorkSheet->getColumnDimension('O')->setAutoSize(true);
        $objWorkSheet->getColumnDimension('P')->setAutoSize(true);
        $objWorkSheet->getColumnDimension('Q')->setAutoSize(true);
        $objWorkSheet->getColumnDimension('R')->setAutoSize(true);
        $objWorkSheet->getColumnDimension('S')->setAutoSize(true);
        $objWorkSheet->getColumnDimension('T')->setAutoSize(true);
        $objWorkSheet->getColumnDimension('U')->setAutoSize(true);
        $objWorkSheet->getColumnDimension('V')->setAutoSize(true);
        $objWorkSheet->getColumnDimension('W')->setAutoSize(true);
        $objWorkSheet->getColumnDimension('X')->setAutoSize(true);
        $objWorkSheet->getColumnDimension('Y')->setAutoSize(true);
        $objWorkSheet->getColumnDimension('Z')->setAutoSize(true);
        $objWorkSheet->getColumnDimension('AA')->setAutoSize(true);
        $objWorkSheet->getColumnDimension('AB')->setAutoSize(true);
        $objWorkSheet->getColumnDimension('AC')->setAutoSize(true);
        $objWorkSheet->getColumnDimension('AD')->setAutoSize(true);
        $objWorkSheet->getColumnDimension('AE')->setAutoSize(true);
        $objWorkSheet->getColumnDimension('AF')->setAutoSize(true);
        $objWorkSheet->getColumnDimension('AG')->setAutoSize(true);
        $objWorkSheet->getColumnDimension('AH')->setAutoSize(true);
        $objWorkSheet->getColumnDimension('AI')->setAutoSize(true);
        $objWorkSheet->getColumnDimension('AJ')->setAutoSize(true);
        $objWorkSheet->getColumnDimension('AK')->setAutoSize(true);
        $objWorkSheet->getColumnDimension('AL')->setAutoSize(true);

        $rowsIni = 2;

        $i = 1; //0001

        //http://www.erp.snx:7777/adminer481.php?mssql=172.16.1.3&username=sa&db=024BDCONT2022&ns=dbo&select=COMPRAS
        foreach ($rsDocumentos as $key => $documento) {

            //Cuenta contable
            switch ($documento['dcu_emp_id']) {
                case ID_EMPRESA_MAI_SHI_GROUP:
                    if (in_array($documento['dcu_rte_numero'], [RUC_EMP_19, RUC_EMP_20, RUC_EMP_11])) {
                        if ($documento['dcu_tim_id'] == 1) {
                            $cuentaContable = 43126101; //Facturas boletas y otros doc por Pagar Emitt MN
                        } elseif ($documento['dcu_tim_id'] == 2) {
                            $cuentaContable = 43126201; //Facturas boletas y otros doc por Pagar Emiti Me
                        }
                    } else {
                        if ($documento['dcu_loc_id'] == ID_LOCALIDAD_LIMA) {
                            if ($documento['dcu_tim_id'] == 1) {
                                $cuentaContable = 42120101; //Facturas, Boletas y Otros Comp Emitidos Lima MN
                            } elseif ($documento['dcu_tim_id'] == 2) {
                                $cuentaContable = 42120201; //Facturas, Boletas y Otros Comp Emitidos Lima ME
                            }
                        } elseif ($documento['dcu_loc_id'] == ID_LOCALIDAD_SULLANA) {
                            if ($documento['dcu_tim_id'] == 1) {
                                $cuentaContable = 42120102; //Facturas, Boletas y Otros Comp Emitidos Sullana MN
                            } elseif ($documento['dcu_tim_id'] == 2) {
                                $cuentaContable = 42120202; //Facturas, Boletas y Otros Comp Emitidos Sullana ME
                            }
                        }
                    }
                    break;
                case ID_EMPRESA_PACIFIC_FREEZING_COMPANY:
                    if (in_array($documento['dcu_rte_numero'], [RUC_EMP_19, RUC_EMP_20, RUC_EMP_11])) {
                        if ($documento['dcu_loc_id'] == ID_LOCALIDAD_LIMA) {
                            if ($documento['dcu_tim_id'] == 1) {
                                $cuentaContable = 43126101; //Facturas Emitidas Relacionadas Lima MN
                            }
                        } elseif ($documento['dcu_loc_id'] == ID_LOCALIDAD_PAITA) {
                            if ($documento['dcu_tim_id'] == 1) {
                                $cuentaContable = 43126102; //Facturas Emitidas Relacionadas Paita MN
                            } elseif ($documento['dcu_tim_id'] == 2) {
                                $cuentaContable = 43126202; //Facturas Emitidas Relacionadas Paita ME
                            }
                        }
                    } else {
                        if ($documento['dcu_loc_id'] == ID_LOCALIDAD_LIMA) {
                            if ($documento['dcu_tim_id'] == 1) {
                                $cuentaContable = 42120101; //Facturas, Boletas y Otros Comp Emitidos Lima MN
                            } elseif ($documento['dcu_tim_id'] == 2) {
                                $cuentaContable = 42120201; //Facturas, Boletas y Otros Comp Emitidos Lima ME
                            }
                        } elseif ($documento['dcu_loc_id'] == ID_LOCALIDAD_PAITA) {
                            if ($documento['dcu_tim_id'] == 1) {
                                $cuentaContable = 42120102; //Facturas, Boletas y Otros Comp Emitidos Paita MN
                            } elseif ($documento['dcu_tim_id'] == 2) {
                                $cuentaContable = 42120202; //Facturas, Boletas y Otros Comp Emitidos Paita ME
                            }
                        }
                    }
                    break;
                case ID_EMPRESA_PROVEEDORA_SERVICIO_WAKA:
                    if ($documento['dcu_tim_id'] == 1) {
                        $cuentaContable = 42120001; //Facturas, Boletas y Otros Comp Emitidas MN
                    }
                    break;
                case ID_EMPRESA_MARCAMPO_2022:
                    if ($documento['dcu_tim_id'] == 1) {
                        $cuentaContable = 42121001; //Facturas, bol. y otros Emitidas MN
                    } elseif ($documento['dcu_tim_id'] == 2) {
                        $cuentaContable = 42121002; //Facturas, bol. y otros Emitidas ME
                    }
                    break;
                case ID_EMPRESA_PACIFIC_FARMS_2022:
                    if (in_array($documento['dcu_rte_numero'], [RUC_EMP_19, RUC_EMP_20, RUC_EMP_11])) {
                        if ($documento['dcu_loc_id'] == ID_LOCALIDAD_SULLANA) {
                            if ($documento['dcu_tim_id'] == 1) {
                                $cuentaContable = 43127101; //Facturas por Pagar Emitidas MN - Sullana
                            }
                        }
                    } else {
                        if ($documento['dcu_loc_id'] == ID_LOCALIDAD_LIMA) {
                            if ($documento['dcu_tim_id'] == 1) {
                                $cuentaContable = 42120101; //Facturas, Boletas y Otros Comp Emitidos Lima MN
                            } elseif ($documento['dcu_tim_id'] == 2) {
                                $cuentaContable = 42120201; //Facturas, Boletas y Otros Comp Emitidos Lima ME
                            }
                        } elseif ($documento['dcu_loc_id'] == ID_LOCALIDAD_CHALACALA) {
                            //Chalacalá ERP = Sullana Starsoft
                            if ($documento['dcu_tim_id'] == 1) {
                                $cuentaContable = 42120102; //Facturas, Boletas y Otros Comp Emitidos Sullana MN
                            } elseif ($documento['dcu_tim_id'] == 2) {
                                $cuentaContable = 42120202; //Facturas, Boletas y Otros Comp Emitidos Sullana ME
                            }
                        }
                    }
                    break;
                default:
                    $cuentaContable = 00000000;
                    break;
            }

            //Subdiario
            switch ($documento['dcu_emp_id']) {
                case ID_EMPRESA_MAI_SHI_GROUP:
                    if ($documento['dcu_loc_id'] == ID_LOCALIDAD_LIMA) {
                        $subdiario = '18';
                    } elseif ($documento['dcu_loc_id'] == ID_LOCALIDAD_SULLANA) {
                        $subdiario = '19';
                    }
                    break;
                case ID_EMPRESA_PACIFIC_FREEZING_COMPANY:
                    if ($documento['dcu_loc_id'] == ID_LOCALIDAD_LIMA) {
                        $subdiario = '18';
                    } elseif ($documento['dcu_loc_id'] == ID_LOCALIDAD_PAITA) {
                        $subdiario = '19';
                    }
                    break;
                case ID_EMPRESA_PROVEEDORA_SERVICIO_WAKA:
                    if ($documento['dcu_loc_id'] == ID_LOCALIDAD_PAITA) {
                        $subdiario = '04';
                    } elseif ($documento['dcu_loc_id'] == ID_LOCALIDAD_SULLANA) {
                        $subdiario = '05';
                    }
                    break;
                case ID_EMPRESA_MARCAMPO_2022:
                    if ($documento['dcu_loc_id'] == ID_LOCALIDAD_LIMA) {
                        $subdiario = '16';
                    } elseif ($documento['dcu_loc_id'] == ID_LOCALIDAD_PAITA) {
                        $subdiario = '17';
                    } elseif ($documento['dcu_loc_id'] == ID_LOCALIDAD_SULLANA) {
                        $subdiario = '18';
                    }
                    break;
                case ID_EMPRESA_PACIFIC_FARMS_2022:
                    if ($documento['dcu_loc_id'] == ID_LOCALIDAD_LIMA) {
                        $subdiario = '18';
                    } elseif ($documento['dcu_loc_id'] == ID_LOCALIDAD_CHALACALA) {
                        //Chalacalá ERP = Sullana Starsoft
                        $subdiario = '19';
                    }
                    break;
                default:
                    $subdiario = 'NN';
                    break;
            }

            //Tipo de anexo
            switch ($documento['dcu_emp_id']) {
                case ID_EMPRESA_PROVEEDORA_SERVICIO_WAKA:
                    $tipoAnexo = '03';
                    break;
                case ID_EMPRESA_MARCAMPO_2022:
                    $tipoAnexo = '03';
                    break;
                default:
                    $tipoAnexo = '04'; //PROVEEDORES
                    break;
            }

            //Tipo de documento
            /* switch ($documento['dcu_tdo_id']) {
                case ID_TIPO_DOC_FACTURA_ELECTRONICA:
                    $tipoDocumento = 'FT';
                    break;
                case ID_TIPO_DOC_RECIBO_HONORARIO_ELECTRONICO:
                    $tipoDocumento = 'HO';
                    break;
                case ID_TIPO_DOC_NOTA_CREDITO_ELECTRONICA:
                    $tipoDocumento = 'nota CRÉDITO falta encontrar el código';
                    break;
                case ID_TIPO_DOC_NOTA_DEBITO_ELECTRONICA:
                    $tipoDocumento = 'nota DÉBITO falta encontrar el código';
                    break;
                default:
                    $tipoDocumento = 'documento no encontrado';
                    break;
            } */

            $rsDcnDocumentoSunat = (new Documentos_Ds_DcnDocumentoSunat())->getRow(['dcs_dcu_id' => $documento['dcu_id']]);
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

                $archivoXML = (new Greenter\Xml\Parser\InvoiceParser())->parse($xml);
                $igv = number_format(round($archivoXML->getMtoIGV(), 2), 2, '.', '');
                $importeTotal = $archivoXML->getMtoImpVenta();
            } else {
                $igv = 'no se encontró el igv';
                $importeTotal = 'no se encontró el importe total';
            }

            $rsEmpresa = (new Empresas_Ds_Empresa)->getRow(['emp_id' => $documento['dcu_emp_id']]);
            $tipoCambio = getMainSelectWhere('_MAIN_SELECT_WHERE', $rsEmpresa['emp_codigo'] . 'BDCONTABILIDAD', 'TIPO_CAMBIO', 'TIPOCAMB_FECHA', (new DateTime($documento['dcu_fecha_emision']))->format('Y-m-d'));
            $tipoCambio = $tipoCambio[0]['TIPOCAMB_VENTA'];
            $tipoCambio = round($tipoCambio, 3);

            //Tipo destino compra - WAKA ya no opera para compras
            switch ($documento['dcu_emp_id']) {
                case ID_EMPRESA_MAI_SHI_GROUP:
                    $tipoDestinoCompra = '002';
                    break;
                case ID_EMPRESA_PACIFIC_FREEZING_COMPANY:
                    $tipoDestinoCompra = '002';
                    break;
                case ID_EMPRESA_MARCAMPO_2022:
                    $tipoDestinoCompra = '001';
                    break;
                case ID_EMPRESA_PACIFIC_FARMS_2022:
                    $tipoDestinoCompra = '001';
                    break;
                default:
                    $tipoDestinoCompra = '002';
                    break;
            }

            //Valor CIF
            $valorCIF = '';
            if ($tipoDestinoCompra == '005') {
                $valorCiF = 'SEGUN CONTABILIDAD EL DESTINO COMPRA EN COMPRAS NO DEBE SER 005';
            }

            $regimen = (new Documentos_Ds_DcnDocumentoRegimen())->getRow(['dcr_dcu_id' => $documento['dcu_id']]);
            $afectoDetraccion = ($regimen['dcr_tipo_regimen'] == ID_REGIMEN_DETRACCION) ? 1 : 0;

            $fechaDetraccion = '';
            $tasaDetraccion = '';
            $importeDetraccion = '';
            if ($afectoDetraccion == 1) {
                $fechaDetraccion = (new DateTime($documento['dcu_fecha_emision']))->format('d/m/Y');
                $tasaDetraccion = number_format(round($regimen['drc_pct'], 2), 2, '.', '');
                $importeDetraccion = number_format(round($regimen['drc_monto_pct'], 2), 2, '.', '');
            }

            $serie = $documento['dcu_serie'];
            $correlativo = $documento['dcu_numero'];

            //http://www.erp.snx:7777/adminer481.php?mssql=172.16.1.3&username=sa&db=024BDCONTABILIDAD&ns=dbo&select=PLAN_CUENTA_NACIONAL
            //http://www.erp.snx:7777/adminer481.php?mssql=172.16.1.3&username=sa&db=024BDCONTABILIDAD&ns=dbo&select=TIPO_MONEDA
            //CUENTA CONTABLE
            $objWorkSheet->setCellValue('A' . $rowsIni, $cuentaContable);

            //AÑO Y MES DE PROCESO
            $objWorkSheet->setCellValue('B' . $rowsIni, (new DateTime($documento['dcu_fecha_emision']))->format('Ym'));

            //http://www.erp.snx:7777/adminer481.php?mssql=172.16.1.3&username=sa&db=044BDCONTABILIDAD&ns=dbo&select=SUBDIARIOS
            //SUBDIARIO
            $objWorkSheet->setCellValue('C' . $rowsIni, $subdiario);

            //COMPROBANTE
            $objWorkSheet->setCellValueExplicit('D' . $rowsIni, str_pad($i, 4, '0', STR_PAD_LEFT), PHPExcel_Cell_DataType::TYPE_STRING);

            //FECHA DEL DOCUMENTO
            $objWorkSheet->setCellValue('E' . $rowsIni, (new DateTime($documento['dcu_fecha_emision']))->format('d/m/Y'));

            //http://www.erp.snx:7777/adminer481.php?mssql=172.16.1.3&username=sa&db=024BDCONTABILIDAD&ns=dbo&select=TIPO_ANEXO
            //TIPO DE ANEXO
            $objWorkSheet->setCellValueExplicit('F' . $rowsIni, $tipoAnexo, PHPExcel_Cell_DataType::TYPE_STRING);

            //CODIGO DEL PROVEEDOR
            $objWorkSheet->setCellValue('G' . $rowsIni, $documento['dcu_rte_numero']);

            //http://www.erp.snx:7777/adminer481.php?mssql=172.16.1.3&username=sa&db=024BDCONTABILIDAD&ns=dbo&select=TIPOS_DE_DOCUMENTOS
            //TIPO DE DOCUMENTO
            $objWorkSheet->setCellValue('H' . $rowsIni, 'FT');

            //SERIE Y NUMERO DEL DOCUMENTO
            $objWorkSheet->setCellValue('I' . $rowsIni, $serie . ' ' . $correlativo);

            //FECHA DE VENCIMIENTO DEL DOCUMENTO
            $objWorkSheet->setCellValue('J' . $rowsIni, (new DateTime($documento['dcu_fecha_vencimiento']))->format('d/m/Y'));

            //IGV
            $objWorkSheet->setCellValue('K' . $rowsIni, $igv);

            //TASA IGV
            $objWorkSheet->setCellValue('L' . $rowsIni, 18);

            //IMPORTE TOTAL DEL DOCUMENTO
            $objWorkSheet->setCellValue('M' . $rowsIni, $importeTotal);

            //http://www.erp.snx:7777/adminer481.php?mssql=172.16.1.3&username=sa&db=044BDCONTABILIDAD&ns=dbo&select=CONVERSION_MONEDA
            //Según reunión con contabilidad, siempre es VTA
            //TIPO DE CONVERSION DEL TIPO DE CAMBIO 
            $objWorkSheet->setCellValue('N' . $rowsIni, 'VTA');

            //FECHA DE REGISTRO
            $objWorkSheet->setCellValue('O' . $rowsIni, (new DateTime($documento['dcu_fecha_emision']))->format('d/m/Y'));

            //http://www.erp.snx:7777/adminer481.php?mssql=172.16.1.3&username=sa&db=044BDCONTABILIDAD&ns=dbo&select=TIPO_CAMBIO
            //Usar la fecha de emisión del documento para hallar el tipo de cambio y usar el valor de la columna TIPOCAMB_VENTA
            //TIPO DE CAMBIO
            $objWorkSheet->setCellValue('P' . $rowsIni, $tipoCambio);

            //GLOSA
            $objWorkSheet->setCellValue('Q' . $rowsIni, 'glosa');

            //TIPO DE DESTINO DE LA COMPRA
            $objWorkSheet->setCellValueExplicit('R' . $rowsIni, $tipoDestinoCompra, PHPExcel_Cell_DataType::TYPE_STRING);

            //ORCENTAJE PARA OPERACIONES MIXTAS
            $objWorkSheet->setCellValue('S' . $rowsIni, '');

            //VALOR CIF
            $objWorkSheet->setCellValue('T' . $rowsIni, $valorCIF);

            //TIPO DE DOCUMENTO DE REFERENCIA
            $objWorkSheet->setCellValue('U' . $rowsIni, '');

            //SERIE Y NUMERO DEL DOCUMENTO DE REFERENCIA
            $objWorkSheet->setCellValue('V' . $rowsIni, '');

            //CENTRO DE COSTO
            $objWorkSheet->setCellValue('W' . $rowsIni, '');

            //AFECTO A DETRACCION
            $objWorkSheet->setCellValue('X' . $rowsIni, $afectoDetraccion);

            //NUMERO DE DETRACCION
            $objWorkSheet->setCellValue('Y' . $rowsIni, '');

            //FECHA DE DETRACCION
            $objWorkSheet->setCellValue('Z' . $rowsIni, $fechaDetraccion);

            //FECHA DEL DOC. DE REFERENCIA
            $objWorkSheet->setCellValue('AA' . $rowsIni, '');

            //GLOSA DEL MOVIMIENTO
            $objWorkSheet->setCellValue('AB' . $rowsIni, '');

            //DOC. ANULADO
            $objWorkSheet->setCellValue('AC' . $rowsIni, 0);

            //IGV POR APLICAR
            $objWorkSheet->setCellValue('AD' . $rowsIni, 0);

            //CODIGO DE LA DETRACCION
            $objWorkSheet->setCellValue('AE' . $rowsIni, '');

            //IMPORTACION
            $objWorkSheet->setCellValue('AF' . $rowsIni, '');

            //DEBE O HABER
            //Según contabilidad compras debe ser Haber
            $objWorkSheet->setCellValue('AG' . $rowsIni, 'H');

            //TASA DE DETRACCION
            $objWorkSheet->setCellValue('AH' . $rowsIni, $tasaDetraccion);

            //IMPORTE DE DETRACCION 
            $objWorkSheet->setCellValue('AI' . $rowsIni, $importeDetraccion);

            //NRO. DE FILE
            $objWorkSheet->setCellValue('AJ' . $rowsIni, '');

            //OTROS TRIBUTOS 
            $objWorkSheet->setCellValue('AK' . $rowsIni, '');

            //IMP. A LA BOLSA DE PLASTICO
            $objWorkSheet->setCellValue('AL' . $rowsIni, '');

            //TIPO OPERACIÓN DE DETRACCION
            $objWorkSheet->setCellValue('AM' . $rowsIni, '');

            $rowsIni++;
            $i++;
        }

        $fechaGeneracion = new DateTime();
        $nombreXlsx = 'C_nombrearchivo' . $fechaGeneracion->format('U');
        $objPHPExcel->setActiveSheetIndex(0);
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment;filename="' . $nombreXlsx . '.xlsx"');
        header('Cache-Control: max-age=0');
        header('Cache-Control: max-age=1');
        header('Expires: Mon, 26 Jul 1997 05:00:00 GMT'); // Date in the past
        header('Last-Modified: ' . gmdate('D, d M Y H:i:s') . ' GMT'); // always modified
        header('Cache-Control: cache, must-revalidate'); // HTTP/1.1
        header('Pragma: public'); // HTTP/1.0
        $objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel2007');
        ob_end_clean();
        $objWriter->save('php://output');
        exit();
    }

    private function txtErpStarsoft()
    {
        $idDocumento = 36214;
        $idOrdenPago = 10920;
    }

    private function noticiaDetalle()
    {
        $tblNoticia = new Noticias_Ds_Noticia();

        $tblNoticiaDetalle = new Noticias_Ds_NoticiaDetalle();
        $rsNoticia = $tblNoticia->getRow(['not_estado' => 1, 'not_eliminado' => 0]);


        $rsNoticiaDetalle = $tblNoticiaDetalle->getNoticiasNoLeidas($rsNoticia['not_id'], $_SESSION[FE_USER_SESSION]['usu_id']);


        echo '<pre>';
        //var_dump($rsNoticiaDetalle);
        echo '</pre>';
    }

    private function dashboard()
    {
        header('Content-Type: application/json');

        $tblUsuarioModulo = new Usuarios_Ds_UsuarioModulo();
        $tblDcnDocumento = new Documentos_Ds_DcnDocumento();
        $tblFondo = new Fondos_Ds_Fondo();
        $tblPrpOrdenPago = new Programacion_Ds_PrpOrdenPago();
        $tblPrpProgramacion = new Programacion_Ds_PrpProgramacion();
        $tblNoticia = new Noticias_Ds_Noticia();
        $tblNoticiaDetalle = new Noticias_Ds_NoticiaDetalle();

        $rsModulos = $tblUsuarioModulo->getListaUsuarioModulosActivos($_SESSION[FE_USER_SESSION]['usu_id']);
        $documentosPendientes = $tblDcnDocumento->getDocumentosPendientes($_SESSION[FE_USER_SESSION]['usu_id']);
        $fondosPendientes = $tblFondo->getFondosPendientes($_SESSION[FE_USER_SESSION]['usu_id']);
        $ordenesPagoPendientes = $tblPrpOrdenPago->getOrdenesPagoPendientes($_SESSION[FE_USER_SESSION]['usu_id']);
        $programacionesPendientes = $tblPrpProgramacion->getProgramacionesPendientes($_SESSION[FE_USER_SESSION]['usu_id']);
        $rsNoticia = $tblNoticia->getRow(['not_estado' => 1, 'not_eliminado' => 0]);
        $rsNoticiaDetalle = $tblNoticiaDetalle->getAllInOrder(['nod_not_id' => $rsNoticia['not_id'], 'nod_estado' => ID_NOTICIA_DETALLE_ESTADO_ACTIVADO, 'nod_eliminado' => 0], 'nod_id desc');

        $volt = new Volt();

        $volt->rsModulos = $rsModulos;
        $volt->documentosPendientes = json_encode($documentosPendientes);
        $volt->fondosPendientes = json_encode($fondosPendientes);
        $volt->ordenesPagoPendientes = json_encode($ordenesPagoPendientes);
        $volt->programacionesPendientes = json_encode($programacionesPendientes);
        $volt->rsNoticia = $rsNoticia;
        $volt->rsNoticiaDetalle = $rsNoticiaDetalle;

        sendJson($volt->render(MAIN_FE_DIR . DS . 'tpl' . DS . 'dashboard.tpl'));
    }

    private function verfondo()
    {
        echo '<pre>';

        $idFondo = 7145;

        $tblFondo = new Fondos_Ds_Fondo();
        $tblFondoDetalle = new Fondos_Ds_FondoDetalle();

        $importeSumado = number_format(($tblFondo->getNumeroSumatoriaItemsFondo($idFondo))['importe_sumado'], 2, '.', ',');
        $numeroItems = ($tblFondo->getNumeroSumatoriaItemsFondo($idFondo))['numero_items'];
        var_dump('Monto solicitado: ' . $importeSumado);
        var_dump('Número de ítems: ' . $numeroItems);

        $rsFondoDetalle = $tblFondoDetalle->getFondoItems($idFondo);
        var_dump(count($rsFondoDetalle));

        $suma = 0;
        foreach ($rsFondoDetalle as $key => $value) {
            //var_dump($value['dcu_importe']);
            var_dump('Importe total: ' . $value['dcu_importe_sin_simbolo']);
            var_dump('Importe neto: ' . $value['dcu_importe_neto']);
            $suma += $value['dcu_importe_neto'];
        }
        var_dump($suma);

        echo '</pre>';
    }

    private function cuentasBancarias()
    {
        echo '<pre>';
        $tblDcnRemitenteCuenta = new Documentos_Ds_DcnRemitenteCuenta();
        $rsCuentasBancarias = $tblDcnRemitenteCuenta->getCuentasBancarias();

        if (count($rsCuentasBancarias['rs']) > 0) {
            foreach ($rsCuentasBancarias['rs'] as $item) {

                if ($item['drc_estado'] == 1) {
                    $estado = 'ACTIVO';
                }


                if ($item['drc_ws_ruc'] != '') {
                    var_dump($item['drc_ws_ruc']);

                    //$dataEmpresa = ruc($item['drc_ws_ruc']);
                    $dataEmpresa = (new Api_Ruc())->get($item['drc_ws_ruc']);

                    var_dump($dataEmpresa);
                    var_dump($dataEmpresa->razon_social);

                    $ruc = $item['drc_ws_ruc'];
                    $nombre = $dataEmpresa->data->razon_social;
                    $nombreCuenta = '- - -';
                } else {
                    $ruc = '- - -';
                    $nombre = '- - -';
                    $nombreCuenta = $item['drc_nombre_cuenta'];
                }




                if ($item['drc_codigo_cuenta_interbancaria'] != '') {
                    $cci = $item['drc_codigo_cuenta_interbancaria'];
                } else {
                    $cci = '- - -';
                }

                $listaCuentasBancarias[] =    [
                    'id_cuenta'             => $item['drc_id'],
                    'proveedor_ruc'            => $ruc,
                    'proveedor_nombre'        => $nombre,
                    'nombre_cuenta'            => $nombreCuenta,
                    'numero_cuenta'            => $item['drc_numero_cuenta'],
                    'cci'                     => $cci,
                    'moneda'                 => $item['tim_codigo'],
                    'tipo_cuenta'            => $item['tcu_nombre'],
                    'banco'                    => $item['efi_nombre_comercial'],
                ];

                var_dump($listaCuentasBancarias);
                echo '</pre>';
                exit();
            }
        }
    }

    private function generarTxtOrdenPago()
    {
        $idOrdenPago = 5386;

        if ($idOrdenPago != '') {
            $tblPrpOrdenPago = new Programacion_Ds_PrpOrdenPago();
            $tblPrpOrdenPagoDetalle = new Programacion_Ds_PrpOrdenPagoDetalle();
            $tblPrpOrdenPagoArchivo = new Programacion_Ds_PrpOrdenPagoArchivo();

            $rsPrpOrdenPago = $tblPrpOrdenPago->getOrdenPago($idOrdenPago);
            $rsPrpOrdenPagoDetalle = $tblPrpOrdenPagoDetalle->getOrdenPagoItems($idOrdenPago);
            $rsPrpOrdenPagoArchivo = $tblPrpOrdenPagoArchivo->getRow(['poa_pop_id' => $idOrdenPago, 'poa_tipo_archivo' => 1]); // Tipo archivo txt

            // Si la orden de pago tiene algún archivo txt generado, entonces se eliminará y se creará uno nuevo.
            if ($rsPrpOrdenPagoArchivo !== FALSE) {
                @unlink($rsPrpOrdenPagoArchivo['poa_dir_archivo']);

                $tblPrpOrdenPagoArchivo->delete('poa_id = ' . $rsPrpOrdenPagoArchivo['poa_id']);
            }

            if ($rsPrpOrdenPago['pop_efi_id'] == 2) // BCP
            {
                $nombreArchivo = $rsPrpOrdenPago['efi_abreviacion'] . '_' . $rsPrpOrdenPago['emp_abreviatura'] . '_SEMANA' . $rsPrpOrdenPago['pdi_numero'] . '_' . $rsPrpOrdenPago['tim_codigo'] . '_' . $rsPrpOrdenPago['pop_codigo'] . '.txt';

                $archivo = fopen(constant('DIR_PAGOS_ORDENES_PAGO_TXT_' . $rsPrpOrdenPago['pop_emp_id']) . DS . $nombreArchivo, 'a+');

                if ($archivo) {
                    // Cabecera
                    $cabecera = array();

                    $cabecera[] = '1'; // Tipo de registro, valor fijo: 1
                    $cabecera[] = str_pad((int)$rsPrpOrdenPago['numero_pagos'], 6, "0", STR_PAD_LEFT); // Cantidad de abonos de la planilla

                    // Fecha de proceso
                    if ($rsPrpOrdenPago['pop_tip_id'] == 3) // Tipo de proceso: Fecha 
                    {
                        $fechaProceso = explode('-', $rsPrpOrdenPago['pop_fecha_proceso']);


                        //$cabecera[] = $fechaProceso[0] . $fechaProceso[1] . $fechaProceso[2];
                        $cabecera[] = date("Y") . date('m') . date('d');
                    } else {
                        print_r('Error en la fecha de proceso');
                        exit();
                    }

                    echo '<pre>';
                    var_dump($cabecera);
                    echo '</pre>';

                    // Tipo de cuenta de cuenta débito
                    if ($rsPrpOrdenPago['ddc_tcu_id'] == 1) // Tipo de cuenta corriente
                    {
                        $cabecera[] = 'C';
                    } elseif ($rsPrpOrdenPago['ddc_tcu_id'] == 3) // Tipo de cuenta maestra
                    {
                        $cabecera[] = 'M';
                    } else {
                        print_r('Tipo de cuenta no válida');
                        exit();
                    }

                    // Tipo moneda de cuenta débito
                    if ($rsPrpOrdenPago['tim_id'] == 1) // Soles
                    {
                        $cabecera[] = '0001';
                    } else // Dólares
                    {
                        $cabecera[] = '1001';
                    }

                    // Cuenta de débito
                    if ($rsPrpOrdenPago['ddc_tcu_id'] == 1 || $rsPrpOrdenPago['ddc_tcu_id'] == 3) // Si es cuenta corriente o maestra
                    {
                        $cabecera[] = str_pad((int)$rsPrpOrdenPago['ddc_numero_cuenta'], 20, " ", STR_PAD_RIGHT);
                    } else {
                        print_r('Cuenta no válida');
                        exit();
                    }
                    // Monto total de la planilla
                    $importeSumado = explode('.', $rsPrpOrdenPago['importe_sumado']);
                    $cabecera[] = str_pad((int)$importeSumado[0] . '.' . $importeSumado[1], 17, "0", STR_PAD_LEFT);

                    // Referencia de la planilla
                    $cabecera[] = str_pad((string)$rsPrpOrdenPago['pop_codigo'], 40, " ", STR_PAD_RIGHT);

                    // Flag de exoneración de ITF(Impuesto a las transacciones financieras)
                    $cabecera[] = 'N';

                    // Total de control (checksum)
                    $cuentaCargo = substr($rsPrpOrdenPago['ddc_numero_cuenta'], 3, 10); // Número de cuenta (10 dígitos luego de los 3 primeros)

                    foreach ($rsPrpOrdenPagoDetalle as $itemDetalle) {
                        if ($itemDetalle['drc_tcu_id'] == 1 || $itemDetalle['drc_tcu_id'] == 3) // Si es cuenta corriente o maestra
                        {
                            $cuentaAbono = substr($itemDetalle['drc_numero_cuenta'], 3, 10); // Número de cuenta (10 dígitos luego de los 3 primeros)
                        } elseif ($itemDetalle['drc_tcu_id'] == 2) // Si es cuenta de ahorros
                        {
                            $cuentaAbono = substr($itemDetalle['drc_numero_cuenta'], 3, 11); // Número de cuenta (11 dígitos luego de los 3 primeros)
                        }

                        $arrayCuentasAbono[] = $cuentaAbono;
                    }

                    $arrayCuentasAbono[] = $cuentaCargo;

                    $cabecera[] = str_pad((int)array_sum($arrayCuentasAbono), 15, "0", STR_PAD_LEFT);

                    echo '<pre>';
                    var_dump($cabecera);
                    echo '</pre>';

                    $textoPlano =  implode('', $cabecera) . "\r\n";

                    echo '<pre>';
                    var_dump($textoPlano);
                    echo '</pre>';
                    exit();

                    fwrite($archivo, $textoPlano);

                    foreach ($rsPrpOrdenPagoDetalle as $itemDetalle) {
                        $detalle = array();

                        // Identificador(valor fijo)
                        $detalle[] = '2';

                        // Tipo de la cuenta de abono
                        if ($itemDetalle['pfp_id'] == 3) // Si es cheque
                        {
                            $detalle[] = ' '; // Para cheque de gerencia
                        } elseif ($itemDetalle['pfp_id'] == 2) // Si es transferencia
                        {
                            if ($itemDetalle['dre_tipo'] == 1) // Cuenta
                            {
                                if ($itemDetalle['drc_tcu_id'] == 1) // Si es cuenta corriente
                                {
                                    $detalle[] = 'C';
                                } elseif ($itemDetalle['drc_tcu_id'] == 2) // Si es cuenta de ahorros
                                {
                                    $detalle[] = 'A';
                                } elseif ($itemDetalle['drc_tcu_id'] == 3) // Si es cuenta maestra
                                {
                                    $detalle[] = 'M';
                                }
                            } else // Codigo de cuenta interbancaria (CCI)
                            {
                                $detalle[] = 'B';
                            }
                        }

                        // Número de cuenta de abono
                        if ($itemDetalle['pfp_id'] == 3) // Si es cheque
                        {
                            $detalle[] = '                    ';
                        } elseif ($itemDetalle['pfp_id'] == 2) // Si es transferencia
                        {
                            if ($itemDetalle['dre_tipo'] == 1) // Cuenta
                            {
                                $detalle[] = str_pad((int)$itemDetalle['drc_numero_cuenta'], 20, " ", STR_PAD_RIGHT);
                            } else // Codigo de cuenta interbancaria (CCI)
                            {
                                $detalle[] = str_pad((int)$itemDetalle['drc_codigo_cuenta_interbancaria'], 20, " ", STR_PAD_RIGHT);
                            }
                        }

                        // Modalidad de pago
                        if ($itemDetalle['pfp_id'] == 3) // Si es cheque
                        {
                            $detalle[] = 2;
                        } elseif ($itemDetalle['pfp_id'] == 2) // Si es transferencia
                        {
                            $detalle[] = 1;
                        }

                        // Tipo de documento del proveedor
                        $detalle[] = 6; // Tipo RUC

                        // Número de documento del proveedor
                        $detalle[] = str_pad((int)$itemDetalle['dcu_rte_numero'], 12, " ", STR_PAD_RIGHT);

                        // Correlativo de documento del proveedor
                        $detalle[] = '   ';

                        // Nombre del proveedor
                        if (strlen($itemDetalle['pgd_rte_nombre']) > 75) {
                            $numero = strlen($itemDetalle['pgd_rte_nombre']) - 75;
                            $detalle[] = substr($itemDetalle['pgd_rte_nombre'], 0, -$numero);
                        } else {
                            $detalle[] = str_pad((string)$itemDetalle['pgd_rte_nombre'], 75, " ", STR_PAD_RIGHT);
                        }

                        // Referencia para el beneficiario
                        $detalle[] = str_pad((string)$itemDetalle['dcu_serie_numero'], 40, " ", STR_PAD_RIGHT);

                        // Referencia para la empresa
                        $detalle[] = str_pad((string)$rsPrpOrdenPago['pop_codigo'], 20, " ", STR_PAD_RIGHT);

                        // Moneda del importe a abonar
                        if ($itemDetalle['tim_id'] == 1) // Soles
                        {
                            $detalle[] = '0001';
                        } else // Dólares
                        {
                            $detalle[] = '1001';
                        }

                        // Importe a abonar
                        $importeAbono = explode('.', $itemDetalle['pgd_monto_pago']);
                        $detalle[] = str_pad((int)$importeAbono[0] . '.' . $importeAbono[1], 17, "0", STR_PAD_LEFT);

                        // Flag validar IDC
                        $detalle[] = $rsPrpOrdenPago['pop_validacion'];

                        $textoPlano2 =  implode('', $detalle) . "\r\n";

                        fwrite($archivo, $textoPlano2);
                    }

                    fclose($archivo);

                    $zip = new \ZipArchive();
                    $zip->addFile(constant('DIR_PAGOS_ORDENES_PAGO_TXT_' . $rsPrpOrdenPago['pop_emp_id']) . DS . $nombreArchivo, $nombreArchivo);
                    $zip->close();

                    // Datos del Archivo txt
                    $datosOrdenPagoArchivo =    [
                        'poa_pop_id'             => $idOrdenPago,
                        'poa_tipo_archivo'         => 1, // Tipo archivo txt
                        'poa_nombre_archivo'    => $nombreArchivo,
                        'poa_extension'            => '.txt',
                        'poa_dir_archivo'        => constant('DIR_PAGOS_ORDENES_PAGO_TXT_' . $rsPrpOrdenPago['pop_emp_id']) . DS . $nombreArchivo
                    ];

                    $idOrdenPagoArchivo = $tblPrpOrdenPagoArchivo->insert($datosOrdenPagoArchivo);

                    if ($idOrdenPagoArchivo !== FALSE) {
                        $volt = new Volt();
                        $volt->test_the_if = true;

                        $volt->rsPrpOrdenPagoArchivoTxt = $tblPrpOrdenPagoArchivo->getRow(['poa_id' => $idOrdenPagoArchivo]);

                        $status = 2;
                        $data = $volt->render(PROGRAMACION_FE_DIR . DS . 'tpl' . DS . 'wgt_contenido_datos_archivo_txt.tpl');
                    }
                } else {
                    $status = 1;
                    $data = 'No se puede crear el archivo TXT del BCP';
                }

                $response = ['status' => $status, 'data' => $data];

                echo json_encode($response);

                exit();
            }
        }
    }

    private function nuevosPermisos()
    {
        $tblEmpresaOrganizacion = new Personas_Ds_PersonaEmpresaOrganizacion();
        $tblModulo = new Fw_Ds_Modulo();
        $tblUELMP = new Usuarios_Ds_UsuarioEmpresaLocalidadModuloPermiso();
        $tblUsuario = new Usuarios_Ds_Usuario();
        $tblUsuarioModulo = new Usuarios_Ds_UsuarioModulo();

        $rsUsuarios = $tblUsuario->getAll(['usu_estado' => 1, 'usu_eliminado' => 0]);

        foreach ($rsUsuarios as $usuario) {
            //if ($usuario['usu_id'] != 135) continue;
            $rsModulos = $tblUsuarioModulo->getAll(['uhm_usu_id' => $usuario['usu_id']]);

            $sql = new Fw_Ds_Select();
            $sql->select()
                ->from(array('ph' => TBL_PERSONA_EMPRESA), array('phe_id', 'phe_estado', 'phe_ema_id', 'phe_emc_id', 'phe_invisible', 'phe_principal'))
                ->joinInner(array('pe' => TBL_PERSONA), 'ph.phe_prs_id = pe.prs_id', array('prs_id'))
                ->joinInner(array('em' => TBL_EMPRESA), 'ph.phe_emp_id = em.emp_id', array('emp_id', 'emp_nombre'))
                ->where('phe_prs_id' . ' = ?', $usuario['usu_prs_id'])
                ->where('phe_estado' . ' = ?', 1);
            $sql->prepare();
            $rsEmpresas = $sql->fetchAll();

            foreach ($rsEmpresas as $empresa) {
                $rsEmpresaOrganizaciones = $tblEmpresaOrganizacion->getEmpresaOrganizacionesEntornoTrabajoPersona($empresa['emp_id'], $usuario['usu_prs_id'], 1);
                foreach ($rsEmpresaOrganizaciones as $localidad) {
                    foreach ($rsModulos as $modulo) {
                        $moduloPadre = $tblModulo->getRow(['mod_id' => $modulo['uhm_mod_id']]);
                        if ($moduloPadre['mod_padre_id'] != 0) {
                            $data = [
                                'uelmp_usu_id' => $usuario['usu_id'],
                                'uelmp_emp_id' => $empresa['emp_id'],
                                'uelmp_loc_id' => $localidad['emo_loc_id'],
                                'uelmp_mod_id' => $modulo['uhm_mod_id'],
                                'uelmp_permiso' => $modulo['uhm_tipo'],
                            ];

                            //try {
                            $tblUELMP->insert($data);
                            /* } catch (\Throwable $th) {
                                echo 'Usuario: ' . $usuario['usu_usuario'] . '(' . $usuario['usu_id'] . ')';
                                echo '<br>';
                                echo 'Data:';
                                echo '<pre>';
                                var_dump($data);
                                echo '</pre>';
                                echo $th;
                                echo '<br><br>';
                            } */
                        }
                    }
                }
            }

            echo $usuario['usu_id'];
            echo '<br>';
        }
    }

    private function setprogramacionfuerafecha()
    {
        $tblPrpProgramacion = new Programacion_Ds_PrpProgramacion();
        $tblPrpProgramacionDetalle = new Programacion_Ds_PrpProgramacionDetalle();
        $rsPrpProgramacionDetalleFueraFecha = $tblPrpProgramacionDetalle->getProgramacionPendienteFueraFecha();
        global $db;
        $db->begin();
        foreach ($rsPrpProgramacionDetalleFueraFecha as $key => $programacionFueraFecha) {
            $rsProgramacion = $tblPrpProgramacion->getRow(['prg_id' => $programacionFueraFecha['pgd_prg_id']]);

            $rsContenedorProgramacionFueraFecha = $tblPrpProgramacion->getContenedorProgramacionFueraFecha($rsProgramacion['prg_emp_id'], $rsProgramacion['prg_loc_id']);

            $tblPrpProgramacionDetalle->update([
                'pgd_prg_id' => $rsContenedorProgramacionFueraFecha['prg_id']
            ], ['conditions' => 'pgd_id = ?', 'bind' => [$programacionFueraFecha['pgd_id']]]);
            //(new R())->update(TBL_PRP_PROGRAMACION_DETALLE, ['pgd_prg_id' => $rsContenedorProgramacionFueraFecha['prg_id']], 'pgd_id', $programacionFueraFecha['pgd_id']);

            /* if (count($tblPrpProgramacionDetalle->getAll(['pgd_prg_id' => $rsProgramacion['prg_id'], 'pgd_eliminado' => 0])) == 0) {
                $tblPrpProgramacion->update([
                    'prg_eliminado' => 1
                ], ['conditions' => 'prg_id = ?', 'bind' => [$rsProgramacion['prg_id']]]);
            } */
        }
        $db->commit();
    }

    private function getProgramacionPendiente()
    {
        echo '<pre>';
        $tblPeriodoSemanaIso = new Main_Ds_PeriodoSemanaIso();
        $semanaActual = ($tblPeriodoSemanaIso->getPeriodoSemanaActual())['pdi_id'];

        $sql = new Fw_Ds_Select();

        $sql->select()
            ->from(array('pd' => 'ws_prp_programacion_detalle'))
            ->where('pd.pgd_pdi_id < :semanaActual', ['semanaActual' => $semanaActual], true)
            ->where('pd.pgd_eliminado = :eliminado', ['eliminado' => 0], true)
            ->where('pd.pgd_estado != :pagado', ['pagado' => DCN_DOCUMENTO_PROGRAMACION_ITEM_ID_PAGADO], true);
        $sql->prepare();
        $rsPrpProgramacionDetalleFueraFecha = $sql->fetchAll();
        var_dump($rsPrpProgramacionDetalleFueraFecha);
        echo '</pre>';
        exit();
        $tblPrpProgramacion = new Programacion_Ds_PrpProgramacion();
        $tblPrpProgramacionDetalle = new Programacion_Ds_PrpProgramacionDetalle();
        foreach ($rsPrpProgramacionDetalleFueraFecha as $key => $programacionFueraFecha) {
            $idProgramacion = $programacionFueraFecha['pgd_prg_id'];
            $rsProgramacion = $tblPrpProgramacion->getRow(['prg_id' => $idProgramacion]);

            $sql = new Fw_Ds_Select();
            $sql->select()
                ->from(array('pr' => 'ws_prp_programacion'))
                ->where('pr.prg_id < :cero', ['cero' => 0], true)
                ->where('pr.prg_emp_id = :empresa', ['empresa' => $rsProgramacion['prg_emp_id']], true)
                ->where('pr.prg_loc_id = :localidad', ['localidad' => $rsProgramacion['prg_loc_id']], true);
            $sql->prepare();
            $rsProgramacionFueraFecha = $sql->fetchRow();

            $tblPrpProgramacionDetalle->update(['pgd_prg_id' => $rsProgramacionFueraFecha['prg_id']], ['conditions' => 'pgd_id = ?', 'bind' => [$programacionFueraFecha['pgd_id']]]);
        }
    }

    private function testMerge()
    {
        $arr = array(
            'key1' => 'value1',
            'key2' => 'value2',
            'key3' => 'value3'
        );

        $lastvalue = end($arr);
        $lastkey = key($arr);

        $arr1 = array($lastkey => $lastvalue);

        array_pop($arr);

        $arr1 = array_merge($arr1, $arr);

        echo '<pre>';
        var_dump($arr);
        var_dump($arr1);
        echo '</pre>';
    }

    private function verDocumento()
    {
        $datas = '34509-9930';
        $data = explode("-", $datas);
        $idDocumento = $data[0];
        $idOrden = $data[1];

        $volt = new Volt();

        $tblDcnDocumento = new Documentos_Ds_DcnDocumento;
        $tblDcnDocumentoDetalle = new Documentos_Ds_DcnDocumentoDetalle;
        $tblDncDocumentoSunat = new Documentos_Ds_DcnDocumentoSunat();

        $verDocumento = $tblDcnDocumento->verificarVerDocumento($idDocumento);

        $volt->verDocumento = $verDocumento;

        if ($verDocumento) {
            $tblUsuario = new Usuarios_Ds_Usuario();
            $tblEmpresa = new Empresas_Ds_Empresa();
            $tblEmpresaArea = new Empresas_Ds_EmpresaArea();
            $tblLocalidad = new Main_Ds_Localidad();
            $tblPersonaPersona = new Personas_Ds_PersonaPersona();
            $tblPersona = new Personas_Ds_Persona();
            $tblDcnClaseDocumento = new Documentos_Ds_DcnClaseDocumento();
            $tblDcnTipoDocumento = new Documentos_Ds_DcnTipoDocumento();
            $tblDcnTipoMotivo = new Documentos_Ds_DcnTipoMotivo();
            $tblDcnTipoPago = new Documentos_Ds_DcnTipoPago();
            $tblDcnFormaPago = new Documentos_Ds_DcnFormaPago();
            $tblFctTipoMoneda = new Facturacion_Ds_FctTipoMoneda();
            $tblFctTipoMonedaCambio = new Facturacion_Ds_FctTipoMonedaCambio();
            $tblFctTipoNotaCredito = new Facturacion_Ds_FctTipoNotaCredito();
            $tblFctTipoNotaDebito = new Facturacion_Ds_FctTipoNotaDebito();
            $tblDcnDocumentoArchivo = new Documentos_Ds_DcnDocumentoArchivo();
            $tblDcnDocumentoDcnRemitenteCuenta = new Documentos_Ds_DcnDocumentoDcnRemitenteCuenta();
            $tblDcnDocumentoRegimen = new Documentos_Ds_DcnDocumentoRegimen();
            $tblDcnDocumentoAccion = new Documentos_Ds_DcnDocumentoAccion();
            $tblDcnDocumentoOrdenPagoAccion = new Documentos_Ds_DcnDocumentoOrdenPagoAccion();
            $tblPeriodoSemanaIso = new Main_Ds_PeriodoSemanaIso();
            $tblPeriodo = new Main_Ds_Periodo();
            $tblFondo = new Fondos_Ds_Fondo();
            $tblFondoDetalle = new Fondos_Ds_FondoDetalle();

            $rsDcnDocumento = $tblDcnDocumento->getRow(['dcu_id' => $idDocumento]);
            $fechaRegistro = new DateTime($rsDcnDocumento['dcu_fecha_registro'] . ' ' . $rsDcnDocumento['dcu_hora_registro']);

            $rsDcnDocumentoDetalle = $tblDcnDocumentoDetalle->getAll(['ddd_dcu_id' => $idDocumento]);

            if (count($rsDcnDocumentoDetalle) > 0) {
                foreach ($rsDcnDocumentoDetalle as $itemDocumento) {
                    $movilidadFechaGasto = new DateTime($itemDocumento['ddd_movilidad_fecha_gasto']);

                    $rsItemDocumento['ddd_movilidad_fecha_gasto_dia'] = $movilidadFechaGasto->format('d');
                    $rsItemDocumento['ddd_movilidad_fecha_gasto_mes'] = $movilidadFechaGasto->format('m');
                    $rsItemDocumento['ddd_movilidad_fecha_gasto_año'] = $movilidadFechaGasto->format('Y');
                    $rsItemDocumento['ddd_movilidad_motivo_desplazamiento'] = $itemDocumento['ddd_movilidad_motivo_desplazamiento'];
                    $rsItemDocumento['ddd_movilidad_destino'] = $itemDocumento['ddd_movilidad_destino'];
                    $rsItemDocumento['ddd_movilidad_importe_gastado'] = $itemDocumento['ddd_movilidad_importe_gastado'];

                    $gastosMovilidadPorDia = $tblDcnDocumentoDetalle->getGastosMovilidadPorDia($itemDocumento['ddd_movilidad_fecha_gasto']);

                    if ($gastosMovilidadPorDia['ddd_id_maximo'] == $itemDocumento['ddd_id']) {
                        $rsItemDocumento['ddd_movilidad_importe_gastado_dia'] = $gastosMovilidadPorDia['ddd_movilidad_importe_gastado_dia'];
                    } else {
                        $rsItemDocumento['ddd_movilidad_importe_gastado_dia'] = '- - -';
                    }

                    $listaDocumentoDetalle[] = $rsItemDocumento;
                }
            }

            $rsDcnDocumentoSunat = $tblDncDocumentoSunat->getRow(['dcs_dcu_id' => $idDocumento]);
            $rsEmpresa = $tblEmpresa->getRow(['emp_id' => $rsDcnDocumento['dcu_emp_id']]);
            $rsEmpresaArea = $tblEmpresaArea->getRow(['ema_id' => $rsDcnDocumento['dcu_ema_id']]);
            $rsLocalidad = $tblLocalidad->getRow(['loc_id' => $rsDcnDocumento['dcu_loc_id']]);

            $rsPersonaCreador = $tblUsuario->getUsuarioPersona($rsDcnDocumento['dcu_usu_id_creador']);
            $rsPersonaCreador['prs_nombres_format'] = ucwords(mb_strtolower($rsPersonaCreador['prs_nombres']));
            $rsPersonaCreador['prs_apellido_paterno_format'] = ucwords(mb_strtolower($rsPersonaCreador['prs_apellido_paterno']));
            $rsPersonaCreador['prs_apellido_materno_format'] = ucwords(mb_strtolower($rsPersonaCreador['prs_apellido_materno']));
            $rsPersonaCreador['prs_cargo_format'] = ucwords(mb_strtolower($rsPersonaCreador['emc_cargo']));
            $rsPersonaCreador['dca_tipo_registrado'] = 'REGISTRADO';
            $rsPersonaCreador['dcu_fecha_registro_format'] = $fechaRegistro->format('d/m/Y');
            $rsPersonaCreador['dcu_hora_registro_format'] = $fechaRegistro->format('H:i:s');

            $rsDcnClaseDocumento = $tblDcnClaseDocumento->getRow(['cdo_id' => $rsDcnDocumento['dcu_cdo_id']]);
            $rsDcnTipoDocumento = $tblDcnTipoDocumento->getRow(['tdo_id' => $rsDcnDocumento['dcu_tdo_id']]);
            $rsDcnTipoMotivo = $tblDcnTipoMotivo->getRow(['dtm_id' => $rsDcnDocumento['dcu_dtm_id']]);
            $rsDcnTipoPago = $tblDcnTipoPago->getRow(['dtp_id' => $rsDcnDocumento['dcu_dtp_id']]);
            $rsDcnFormaPago = $tblDcnFormaPago->getRow(['dfp_id' => $rsDcnDocumento['dcu_dfp_id']]);
            $rsTipoMoneda = $tblFctTipoMoneda->getRow(['tim_id' => $rsDcnDocumento['dcu_tim_id']]);
            $rsFctTipoNotaCredito = $tblFctTipoNotaCredito->getRow(['tnc_id' => $rsDcnDocumento['dcu_tnc_id']]);
            $rsFctTipoNotaDebito = $tblFctTipoNotaDebito->getRow(['tnd_id' => $rsDcnDocumento['dcu_tnd_id']]);
            $rsDocumentoArchivo = $tblDcnDocumentoArchivo->getArchivosByDocumento($idDocumento);
            foreach ($rsDocumentoArchivo as $key => $documentoArchivo) {
                if ($documentoArchivo["dca_fecha_registro"] != null) {
                    $fechaRegistro = new DateTime($documentoArchivo['dca_fecha_registro']);
                    $fechaRegistro = $fechaRegistro->format('d/m/Y');
                    $rsDocumentoArchivo[$key]["dca_fecha_registro"] = $fechaRegistro;
                }
            }
            //comentado provisional
            $rsDocumentoCuentas = $tblDcnDocumentoDcnRemitenteCuenta->getCuentasPorIdDocumento($idDocumento);
            $rsDcnDocumentoOrdenPagoAcciones = $tblDcnDocumentoOrdenPagoAccion->getAll(['opa_op_id' => $idOrden]);
            //fin
            $rsDcnDocumentoRegimen = $tblDcnDocumentoRegimen->getRow(['dcr_dcu_id' => $idDocumento]);
            $rsDcnDocumentoAcciones = $tblDcnDocumentoAccion->getAll(['dca_dcu_id' => $idDocumento]);

            $listaPersonaAcciones = [];
            $listaPersonaOrdenesAcciones = [];

            if (count($rsDcnDocumentoAcciones) > 0) {
                foreach ($rsDcnDocumentoAcciones as $itemAccion) {
                    $rsPersona = $tblUsuario->getUsuarioPersona($itemAccion['dca_usu_id']);

                    $rsPersona['prs_nombres_format'] = ucwords(mb_strtolower($rsPersona['prs_nombres']));
                    $rsPersona['prs_apellido_paterno_format'] = ucwords(mb_strtolower($rsPersona['prs_apellido_paterno']));
                    $rsPersona['prs_apellido_materno_format'] = ucwords(mb_strtolower($rsPersona['prs_apellido_materno']));
                    $rsPersona['prs_cargo_format'] = ucwords(mb_strtolower($rsPersona['emc_cargo']));

                    $fechaAccion = new DateTime($itemAccion['dca_fecha_registro'] . ' ' . $itemAccion['dca_hora_registro']);

                    $rsPersona['dca_fecha_registro_format'] = $fechaAccion->format('d/m/Y');
                    $rsPersona['dca_hora_registro_format'] = $fechaAccion->format('H:i:s');

                    if ($itemAccion['dca_tipo'] == DCN_DOCUMENTO_ESTADO_ID_FORMATEADO) {
                        $rsPersona['dca_tipo_format'] = DCN_DOCUMENTO_ESTADO_FORMAT_FORMATEADO;
                    } elseif ($itemAccion['dca_tipo'] == DCN_DOCUMENTO_ESTADO_ID_INGRESADO) {
                        $rsPersona['dca_tipo_format'] = DCN_DOCUMENTO_ESTADO_FORMAT_INGRESADO;
                    } elseif ($itemAccion['dca_tipo'] == DCN_DOCUMENTO_ESTADO_ID_APROBADO) {
                        $rsPersona['dca_tipo_format'] = DCN_DOCUMENTO_ESTADO_FORMAT_APROBADO;
                    } elseif ($itemAccion['dca_tipo'] == DCN_DOCUMENTO_ESTADO_ID_DESAPROBADO) {
                        $rsPersona['dca_tipo_format'] = DCN_DOCUMENTO_ESTADO_FORMAT_DESAPROBADO;
                    } elseif ($itemAccion['dca_tipo'] == DCN_DOCUMENTO_ESTADO_ID_VERIFICADO) {
                        $rsPersona['dca_tipo_format'] = DCN_DOCUMENTO_ESTADO_FORMAT_VERIFICADO;
                    } elseif ($itemAccion['dca_tipo'] == DCN_DOCUMENTO_ESTADO_ID_ANULADO) {
                        $rsPersona['dca_tipo_format'] = DCN_DOCUMENTO_ESTADO_FORMAT_ANULADO;
                    } elseif ($itemAccion['dca_tipo'] == DCN_DOCUMENTO_ESTADO_ID_PROGRAMADO) {
                        $rsPersona['dca_tipo_format'] = DCN_DOCUMENTO_ESTADO_FORMAT_PROGRAMADO;
                    } elseif ($itemAccion['dca_tipo'] == DCN_DOCUMENTO_ESTADO_ID_CANCELADO) {
                        $rsPersona['dca_tipo_format'] = DCN_DOCUMENTO_ESTADO_FORMAT_CANCELADO;
                    } elseif ($itemAccion['dca_tipo'] == DCN_DOCUMENTO_ESTADO_ID_EJECUTADO) {
                        $rsPersona['dca_tipo_format'] = DCN_DOCUMENTO_ESTADO_FORMAT_EJECUTADO;
                    } elseif ($itemAccion['dca_tipo'] == DCN_DOCUMENTO_ESTADO_ID_PAGADO) {
                        $rsPersona['dca_tipo_format'] = DCN_DOCUMENTO_ESTADO_FORMAT_PAGADO;
                    } elseif ($itemAccion['dca_tipo'] == DCN_DOCUMENTO_ESTADO_ID_EN_CUOTAS) {
                        $rsPersona['dca_tipo_format'] = DCN_DOCUMENTO_ESTADO_FORMAT_EN_CUOTAS;
                    } elseif ($itemAccion['dca_tipo'] == DCN_DOCUMENTO_ESTADO_ID_REPROGRAMADO) {
                        $rsPersona['dca_tipo_format'] = DCN_DOCUMENTO_ESTADO_FORMAT_REPROGRAMADO;
                    } elseif ($itemAccion['dca_tipo'] == DCN_DOCUMENTO_ESTADO_ID_APROBADO_ADM) {
                        $rsPersona['dca_tipo_format'] = DCN_DOCUMENTO_ESTADO_FORMAT_APROBADO_ADM;
                    } elseif ($itemAccion['dca_tipo'] == DCN_DOCUMENTO_ESTADO_ID_DESAPROBADO_ADM) {
                        $rsPersona['dca_tipo_format'] = DCN_DOCUMENTO_ESTADO_FORMAT_DESAPROBADO_ADM;
                    } elseif ($itemAccion['dca_tipo'] == DCN_DOCUMENTO_ESTADO_ID_ANULADO_NOTA_CREDITO) {
                        $rsPersona['dca_tipo_format'] = DCN_DOCUMENTO_ESTADO_FORMAT_ANULADO_NOTA_CREDITO;
                    } elseif ($itemAccion['dca_tipo'] == DCN_DOCUMENTO_ESTADO_ID_APLICADO) {
                        $rsPersona['dca_tipo_format'] = DCN_DOCUMENTO_ESTADO_FORMAT_APLICADO;
                    }

                    if ($itemAccion['dca_comentario'] != '') {
                        $rsPersona['dca_comentario'] = $itemAccion['dca_comentario'];
                    }

                    $listaPersonaAcciones[] = $rsPersona;
                }
            }

            $valorTipoCambio = $tblFctTipoMonedaCambio->getTipoCambioFecha($rsDcnDocumento['dcu_fecha_emision']);

            $fechaRecepcion = new DateTime($rsDcnDocumento['dcu_fecha_recepcion'] . ' ' . $rsDcnDocumento['dcu_hora_recepcion']);
            $rsDcnDocumento['dcu_fecha_recepcion_format'] = $fechaRecepcion->format('d/m/Y');
            $rsDcnDocumento['dcu_hora_recepcion_format'] = $fechaRecepcion->format('G:i A');

            $fechaEmision = new DateTime($rsDcnDocumento['dcu_fecha_emision'] . ' ' . $rsDcnDocumento['dcu_hora_emision']);
            $rsDcnDocumento['dcu_fecha_emision_format'] = $fechaEmision->format('d/m/Y');

            $fechaVencimiento = new DateTime($rsDcnDocumento['dcu_fecha_vencimiento']);
            $rsDcnDocumento['dcu_fecha_vencimiento_format'] = $fechaVencimiento->format('d/m/Y');
            $rsDcnDocumento['dcu_anio_vencimiento_format'] = $fechaVencimiento->format('Y');
            $rsDcnDocumento['dcu_semana_vencimiento_format'] = $fechaVencimiento->format('W') + 1;

            $rsPeriodo = $tblPeriodo->getRow(['prd_periodo' => $rsDcnDocumento['dcu_anio_vencimiento_format']]);

            $rsPeriodoSemanaIsoProgramacion = $tblPeriodoSemanaIso->getRow(['pdi_id' => $rsDcnDocumento['dcu_pdi_id']]);
            $rsPeriodoSemanaIsoSustento = $tblPeriodoSemanaIso->getRow(['pdi_id' => $rsDcnDocumento['dcu_pdi_id_sustento']]);

            $fechaInicioProgramacion = new DateTime($rsPeriodoSemanaIsoProgramacion['pdi_fecha_inicio']);
            $fechaFinProgramacion = new DateTime($rsPeriodoSemanaIsoProgramacion['pdi_fecha_fin']);
            $fechaInicioSustento = new DateTime($rsPeriodoSemanaIsoSustento['pdi_fecha_inicio']);
            $fechaFinSustento = new DateTime($rsPeriodoSemanaIsoSustento['pdi_fecha_fin']);
            $rsPeriodoSemanaIsoProgramacion['pdi_fecha_inicio_programacion_format'] = $fechaInicioProgramacion->format('d/m/Y');
            $rsPeriodoSemanaIsoProgramacion['pdi_fecha_fin_programacion_format'] = $fechaFinProgramacion->format('d/m/Y');
            $rsPeriodoSemanaIsoSustento['pdi_fecha_inicio_sustento_format'] = $fechaInicioSustento->format('d/m/Y');
            $rsPeriodoSemanaIsoSustento['pdi_fecha_fin_sustento_format'] = $fechaFinSustento->format('d/m/Y');

            $rsPeriodoSemanaIsoVencimiento = $tblPeriodoSemanaIso->getRow(['pdi_numero' => $rsDcnDocumento['dcu_semana_vencimiento_format'], 'pdi_prd_id' => $rsPeriodo['prd_id']]);
            echo '<pre>';
            var_dump(['pdi_numero' => $rsDcnDocumento['dcu_semana_vencimiento_format'], 'pdi_prd_id' => $rsPeriodo['prd_id']]);
            var_dump($rsDcnDocumento);
            //var_dump($rsPeriodoSemanaIsoVencimiento);
            echo '</pre>';
            exit();

            $fechaInicioVencimiento = new DateTime($rsPeriodoSemanaIsoVencimiento['pdi_fecha_inicio']);
            $fechaFinVencimiento = new DateTime($rsPeriodoSemanaIsoVencimiento['pdi_fecha_fin']);
            $rsPeriodoSemanaIsoVencimiento['pdi_fecha_inicio_vencimiento_format'] = $fechaInicioVencimiento->format('d/m/Y');
            $rsPeriodoSemanaIsoVencimiento['pdi_fecha_fin_vencimiento_format'] = $fechaFinVencimiento->format('d/m/Y');

            $rsFondoDetalle = $tblFondoDetalle->getRow(['fod_id' => $rsDcnDocumento['dcu_fod_id']]);
            $rsFondo = $tblFondo->getRow(['fon_id' => $rsFondoDetalle['fod_fon_id']]);

            if ($rsDcnDocumento['dcu_fondo_nuevo'] == 1) {
                $fondo = (array) (new R())->get(TBL_FONDO, 'fon_id', $rsDcnDocumento['dcu_fod_id']);
                $fondoDetalle = (array) (new R())->get(TBL_FONDO_DETALLE, 'fod_fon_id', $rsDcnDocumento['dcu_fod_id']);

                $rsFondoDetalle['fod_fon_id'] = $fondo['fon_id'];
                $rsFondoDetalle['fod_id'] = $fondoDetalle['fod_id'];
                $rsFondo['fon_codigo'] = $fondo['fon_codigo'];
            }

            $tblUsuarioModulo = new Usuarios_Ds_UsuarioModulo();
            $tipoUsuario = $tblUsuarioModulo->getTipoUsuario($_SESSION[FE_USER_SESSION]['usu_id'], MOD_SUB_DOCUMENTO);
            //$tipoUsuario = 4;

            $tblPersonaPersona = new Personas_Ds_PersonaPersona();
            $rsPersonaUsuario = $tblPersonaPersona->getListaPersonaUsuarioDependienteModulo($_SESSION[FE_USER_SESSION]['usu_prs_id'], MOD_DOCUMENTOS);

            if (count($rsPersonaUsuario) > 0) {
                foreach ($rsPersonaUsuario as $item) {
                    $listaPersonaUsuario[] = $item['usu_id'];
                }
            }

            if (in_array($rsDcnDocumento['dcu_usu_id_propietario'], $listaPersonaUsuario)) {
                $supervisorPropietario = 1;
            } else {
                $supervisorPropietario = 0;
            }

            if ($tipoUsuario == 3 || $tipoUsuario == 4) // Usuario Contador o Gerencial
            {
                if (in_array($_SESSION[FE_USER_SESSION]['usu_id'], $listaPersonaUsuario)) {
                    $supervisorContador = 1;
                } else {
                    $supervisorContador = 0;
                }
            }

            // Para botones de antes y después
            $previous = $tblDcnDocumento->showPreviousDocument($idDocumento, $rsDcnDocumento['dcu_cdo_id'], $tipoUsuario);
            $next = $tblDcnDocumento->showNextDocument($idDocumento, $rsDcnDocumento['dcu_cdo_id'], $tipoUsuario);

            // id del usuario en sesión
            $idUsuarioSesion = $_SESSION[FE_USER_SESSION]['usu_id'];

            // token
            $token = uniqid();

            $volt->rsDcnDocumento = $rsDcnDocumento;
            $volt->listaDocumentoDetalle = $listaDocumentoDetalle;
            $volt->rsDcnDocumentoSunat = $rsDcnDocumentoSunat;
            $volt->rsEmpresa = $rsEmpresa;
            $volt->rsEmpresaArea = $rsEmpresaArea;
            $volt->rsLocalidad = $rsLocalidad;
            $volt->rsPersonaCreador = $rsPersonaCreador;
            $volt->rsDcnClaseDocumento = $rsDcnClaseDocumento;
            $volt->rsDcnTipoDocumento = $rsDcnTipoDocumento;
            $volt->rsDcnTipoMotivo = $rsDcnTipoMotivo;
            $volt->rsDcnTipoPago = $rsDcnTipoPago;
            $volt->rsDcnFormaPago = $rsDcnFormaPago;
            $volt->rsTipoMoneda = $rsTipoMoneda;
            $volt->valorTipoCambio = $valorTipoCambio;
            $volt->rsFctTipoNotaCredito = $rsFctTipoNotaCredito;
            $volt->rsFctTipoNotaDebito = $rsFctTipoNotaDebito;
            $volt->rsFormaPago = $rsFormaPago;
            $volt->rsDocumentoArchivo = $rsDocumentoArchivo;
            $volt->rsDcnDocumentoRegimen = $rsDcnDocumentoRegimen;
            $volt->listaPersonaAcciones = $listaPersonaAcciones;
            $volt->rsPeriodoSemanaIsoProgramacion = $rsPeriodoSemanaIsoProgramacion;
            $volt->rsPeriodoSemanaIsoSustento = $rsPeriodoSemanaIsoSustento;
            $volt->rsPeriodoSemanaIsoVencimiento = $rsPeriodoSemanaIsoVencimiento;
            $volt->rsFondoDetalle = $rsFondoDetalle;
            $volt->rsFondo = $rsFondo;
            $volt->tipoUsuario = $tipoUsuario;
            $volt->supervisorPropietario = $supervisorPropietario;
            $volt->supervisorContador = $supervisorContador;
            $volt->previous = $previous['dcu_id'];
            $volt->next = $next['dcu_id'];
            $volt->token = $token;
            $volt->idUsuarioSesion = $idUsuarioSesion;

            //comentado provisonalmente
            if (count($rsDocumentoCuentas) > 0) {
                $volt->rsDocumentoCuentas = $rsDocumentoCuentas;
            }

            //Agregado
            if ($rsDcnDocumento['dcu_version'] == 2) {
                $tblOpago = new Documentos_Ds_DcnDocumentoOrdenPago();
                $rsOrdenPago = $tblOpago->getRow(['op_id' => $idOrden]);

                $fechaVencimiento = new DateTime($rsOrdenPago['op_fecha_venc']);
                $rsOrdenPago['op_fecha_venc_format'] = $fechaVencimiento->format('d/m/Y');

                $rsPeriodoSemanaIsoSustentoOrden = $tblPeriodoSemanaIso->getRow(['pdi_id' => $rsOrdenPago['op_pdi_id']]);

                $volt->rsOrdenPago = $rsOrdenPago;
                $volt->rsPeriodoSemanaIsoSustentoOrden = $rsPeriodoSemanaIsoSustentoOrden;
                $inicio = new DateTime($rsPeriodoSemanaIsoSustentoOrden['pdi_fecha_inicio']);
                $fin    = new DateTime($rsPeriodoSemanaIsoSustentoOrden['pdi_fecha_fin']);
                $volt->rsPeriodoSemanaIsoOrdenInicio = $inicio->format('d/m/Y');
                $volt->rsPeriodoSemanaIsoOrdenFin = $fin->format('d/m/Y');
                if (count($rsDcnDocumentoOrdenPagoAcciones) > 0) {
                    foreach ($rsDcnDocumentoOrdenPagoAcciones as $itemAccion) {
                        $rsPersona = $tblUsuario->getUsuarioPersona($itemAccion['opa_usu_id']);

                        $rsPersona['prs_nombres_format'] = ucwords(mb_strtolower($rsPersona['prs_nombres']));
                        $rsPersona['prs_apellido_paterno_format'] = ucwords(mb_strtolower($rsPersona['prs_apellido_paterno']));
                        $rsPersona['prs_apellido_materno_format'] = ucwords(mb_strtolower($rsPersona['prs_apellido_materno']));
                        $rsPersona['prs_cargo_format'] = ucwords(mb_strtolower($rsPersona['emc_cargo']));

                        $fechaAccion = new DateTime($itemAccion['opa_fecha_registro'] . ' ' . $itemAccion['opa_hora_registro']);

                        $rsPersona['opa_fecha_registro_format'] = $fechaAccion->format('d/m/Y');
                        $rsPersona['opa_hora_registro_format'] = $fechaAccion->format('H:i:s');

                        if ($itemAccion['opa_tipo'] == DCN_DOCUMENTO_ESTADO_ID_INGRESADO) {
                            $rsPersona['opa_tipo_format'] = DCN_DOCUMENTO_ESTADO_FORMAT_INGRESADO;
                        } elseif ($itemAccion['opa_tipo'] == DCN_DOCUMENTO_ESTADO_ID_APROBADO) {
                            $rsPersona['opa_tipo_format'] = DCN_DOCUMENTO_ESTADO_FORMAT_APROBADO;
                        } elseif ($itemAccion['opa_tipo'] == DCN_DOCUMENTO_ESTADO_ID_DESAPROBADO) {
                            $rsPersona['opa_tipo_format'] = DCN_DOCUMENTO_ESTADO_FORMAT_DESAPROBADO;
                        } elseif ($itemAccion['opa_tipo'] == DCN_DOCUMENTO_ESTADO_ID_VERIFICADO) {
                            $rsPersona['opa_tipo_format'] = DCN_DOCUMENTO_ESTADO_FORMAT_VERIFICADO;
                        } elseif ($itemAccion['opa_tipo'] == DCN_DOCUMENTO_ESTADO_ID_ANULADO) {
                            $rsPersona['opa_tipo_format'] = DCN_DOCUMENTO_ESTADO_FORMAT_ANULADO;
                        } elseif ($itemAccion['opa_tipo'] == DCN_DOCUMENTO_ESTADO_ID_PROGRAMADO) {
                            $rsPersona['opa_tipo_format'] = DCN_DOCUMENTO_ESTADO_FORMAT_PROGRAMADO;
                        } elseif ($itemAccion['opa_tipo'] == DCN_DOCUMENTO_ESTADO_ID_CANCELADO) {
                            $rsPersona['opa_tipo_format'] = DCN_DOCUMENTO_ESTADO_FORMAT_CANCELADO;
                        } elseif ($itemAccion['opa_tipo'] == DCN_DOCUMENTO_ESTADO_ID_EJECUTADO) {
                            $rsPersona['opa_tipo_format'] = DCN_DOCUMENTO_ESTADO_FORMAT_EJECUTADO;
                        } elseif ($itemAccion['opa_tipo'] == DCN_DOCUMENTO_ESTADO_ID_PAGADO) {
                            $rsPersona['opa_tipo_format'] = DCN_DOCUMENTO_ESTADO_FORMAT_PAGADO;
                        } elseif ($itemAccion['opa_tipo'] == DCN_DOCUMENTO_ESTADO_ID_EN_CUOTAS) {
                            $rsPersona['opa_tipo_format'] = DCN_DOCUMENTO_ESTADO_FORMAT_EN_CUOTAS;
                        } elseif ($itemAccion['opa_tipo'] == DCN_DOCUMENTO_ESTADO_ID_REPROGRAMADO) {
                            $rsPersona['opa_tipo_format'] = DCN_DOCUMENTO_ESTADO_FORMAT_REPROGRAMADO;
                        } elseif ($itemAccion['opa_tipo'] == DCN_DOCUMENTO_ESTADO_ID_APROBADO_ADM) {
                            $rsPersona['opa_tipo_format'] = DCN_DOCUMENTO_ESTADO_FORMAT_APROBADO_ADM;
                        } elseif ($itemAccion['opa_tipo'] == DCN_DOCUMENTO_ESTADO_ID_DESAPROBADO_ADM) {
                            $rsPersona['opa_tipo_format'] = DCN_DOCUMENTO_ESTADO_FORMAT_DESAPROBADO_ADM;
                        } elseif ($itemAccion['opa_tipo'] == DCN_DOCUMENTO_ESTADO_ID_ANULADO_NOTA_CREDITO) {
                            $rsPersona['opa_tipo_format'] = DCN_DOCUMENTO_ESTADO_FORMAT_ANULADO_NOTA_CREDITO;
                        } elseif ($itemAccion['opa_tipo'] == DCN_DOCUMENTO_ESTADO_ID_APLICADO) {
                            $rsPersona['opa_tipo_format'] = DCN_DOCUMENTO_ESTADO_FORMAT_APLICADO;
                        }

                        if ($itemAccion['opa_comentario'] != '') {
                            $rsPersona['opa_comentario'] = $itemAccion['opa_comentario'];
                        }

                        $listaPersonaOrdenesAcciones[] = $rsPersona;
                    }
                }

                $volt->listaPersonaOrdenesAcciones = $listaPersonaOrdenesAcciones;
            }
            //Fin

            $permisoFormatear = 0;
            $rsUsuario = $tblUsuario->getRow(array('usu_id' => $_SESSION[FE_USER_SESSION]['usu_id']));
            if ($rsUsuario['usu_permisos'] != '') {
                $permisoFormatear = (json_decode($rsUsuario['usu_permisos']))->formatear;
            }

            $permisoFormatear == 1 ? true : false;
            $volt->permisoFormatear = $permisoFormatear;

            if ($rsDcnDocumento['dcu_version'] == 1) {
                $formatear = true;
                if ($rsDcnDocumento['dcu_fondo_nuevo'] == 1) {
                    $fondo = $tblFondo->getRow(['fon_id' => $rsDcnDocumento['dcu_fod_id']]);
                    if ($fondo !== false) {
                        if ($fondo['fon_nuevo'] == 1) {
                            if ($fondo['fon_fot_id'] != 3) {
                                if (in_array($rsDcnDocumento['dcu_estado'], [DCN_DOCUMENTO_ESTADO_ID_REGISTRADO, DCN_DOCUMENTO_ESTADO_ID_PROGRAMADO, DCN_DOCUMENTO_ESTADO_ID_REPROGRAMADO, DCN_DOCUMENTO_ESTADO_ID_PAGADO])) {
                                    $formatear = false;
                                }
                            } else {
                                $formatear = false;
                            }
                        } else {
                            $formatear = false;
                        }
                    } else {
                        if (in_array($rsDcnDocumento['dcu_estado'], [DCN_DOCUMENTO_ESTADO_ID_REGISTRADO, DCN_DOCUMENTO_ESTADO_ID_PROGRAMADO, DCN_DOCUMENTO_ESTADO_ID_REPROGRAMADO, DCN_DOCUMENTO_ESTADO_ID_PAGADO])) {
                            $formatear = false;
                        }
                    }
                } else {
                    if (in_array($rsDcnDocumento['dcu_estado'], [DCN_DOCUMENTO_ESTADO_ID_REGISTRADO, DCN_DOCUMENTO_ESTADO_ID_PROGRAMADO, DCN_DOCUMENTO_ESTADO_ID_REPROGRAMADO, DCN_DOCUMENTO_ESTADO_ID_PAGADO])) {
                        $formatear = false;
                    }
                }
                $volt->formatear = $formatear;
            }
        }
    }

    private function testKeys()
    {
        $a = [
            '3416-5' => 3,
            '3000-127' => 8,
        ];
        var_dump($a['3416-5']);
    }

    private function testFiltroDocumentos()
    {
        $clasificacion = 1;

        if (!in_array($clasificacion, [
            ID_CLASIFICACION_FINANCIERO,
            ID_CLASIFICACION_INTERNO,
            ID_CLASIFICACION_SERVICIOS_PUBLICOS,
            ID_CLASIFICACION_OTROS,
            ID_CLASIFICACION_NOTAS
        ])) {
            echo json_encode(['status' => STATUS_FAIL, 'error' => 'Clasificación de documento no contemplada']);
            exit();
        }

        $clasificacionDocumento = [
            ID_CLASIFICACION_FINANCIERO            => 'financieros_nuevo',
            ID_CLASIFICACION_INTERNO            => 'internos_nuevo',
            ID_CLASIFICACION_SERVICIOS_PUBLICOS    => 'servicios_publicos_nuevo',
            ID_CLASIFICACION_OTROS                => 'otros_nuevo',
            ID_CLASIFICACION_NOTAS                => 'notas_nuevo',
        ];

        $params = json_decode('[{"take":100,"skip":0,"page":1,"pageSize":100}]');

        if ($_SESSION['_listadoDocumentoNuevo'][$clasificacionDocumento[$clasificacion]] === null) {
            if ($_SESSION['mod_documentos']['listado_documentos_' . $clasificacionDocumento[$clasificacion]]['filters'] !== null) {
                $params = json_decode($_SESSION['mod_documentos']['listado_documentos_' . $clasificacionDocumento[$clasificacion]]['filters']);
            }

            $tipoUsuario = (new Usuarios_Ds_UsuarioModulo())->getTipoUsuario($_SESSION[FE_USER_SESSION]['usu_id'], MOD_SUB_DOCUMENTO);

            switch ($clasificacion) {
                case ID_CLASIFICACION_FINANCIERO:
                    if (in_array($tipoUsuario, [ID_USUARIO_RECEPCIONISTA, ID_USUARIO_OPERADOR])) {
                        $rsDocumentos = (new Documentos_Ds_DcnDocumentoOrdenPago())->getDocumentosFinancierosPropietarioNuevo($params, true);
                    } elseif (in_array($tipoUsuario, [ID_USUARIO_CONTADOR, ID_USUARIO_GERENCIAL, ID_USUARIO_FINANCIERO, ID_USUARIO_ADMINISTRADOR_PLANTA, ID_USUARIO_ADMINISTRADOR])) {
                        $rsDocumentos = (new Documentos_Ds_DcnDocumentoOrdenPago())->getDocumentosFinancierosAdministradorNuevo($params, true);
                    } elseif (in_array($tipoUsuario, [ID_USUARIO_ALMACENERO])) {
                        $rsDocumentos = (new Documentos_Ds_DcnDocumentoOrdenPago())->getDocumentosFinancierosAlmaceneroNuevo($params, true);
                    }
                    break;
                default:
                    $rsDocumentos['rs'] = 0;
                    break;
            }

            echo '<pre>';
            var_dump($rsDocumentos);
            echo '</pre>';


            $idDocumentos = [];
            $next = 0;

            if (count($rsDocumentos['rs']) > 0) {
                foreach ($rsDocumentos['rs'] as $item) {
                    $idDocumentos[(string) $item['dcu_id'] . '-' . $item['op_id']]['next'] = $next;
                    $idDocumentos[(string) $item['dcu_id'] . '-' . $item['op_id']]['previous'] = 0;
                    $idDocumentos[$next]['previous'] = (string) $item['dcu_id'] . '-' . $item['op_id'];
                    $next = (string) $item['dcu_id'] . '-' . $item['op_id'];
                }
                unset($idDocumentos[0]);
            }

            $_SESSION['_listadoDocumentoNuevo'][$clasificacionDocumento[$clasificacion]] = $idDocumentos;
        }


        /* $response = ['status' => STATUS_OK, 'data' => $_SESSION['_listadoDocumentoNuevo'][$clasificacionDocumento[$clasificacion]][(string) $_POST['idDocumentoActual'] . '-' . $_POST['idOrdenPagoActual']][$_POST['direccion']]];

        echo json_encode($response); */

        $this->session();
    }

    private function planilla()
    {
        $empresas = [
            19 => 'PLMSG',
            20 => 'PLPFZ',
            31 => 'PLPSWAKA',
            42 => 'PLMARCAMPO',
            43 => 'PLPFM',
        ];
        $rsPersonal = (new Fw_Ds_MsSqlPivot())->mainGetAll('_MAIN_FETCH_ALL', 'PLPLANILLASINCRO', 'personal');
        foreach ($rsPersonal as $personal) {
            $activo = false;
            foreach ($empresas as $keyEmpresa => $empresa) {
                $trabajador = getMainSelectWhere('_MAIN_SELECT_WHERE', $empresa, 'TRABAJADORES', 'DOCIDEN', $personal['doi_numero']);
                if ($trabajador[0]['SITUACIÓN'] !== null) {
                    if ($trabajador[0]['SITUACIÓN'] == 0 || $trabajador[0]['SITUACIÓN'] == 1) {
                        $activo = true;
                        $idEmpresaActivo = $keyEmpresa;
                        $personaActivo = $trabajador[0];
                    } else {
                        $idEmpresaNoActivo = $keyEmpresa;
                        $personaNoActivo = $trabajador[0];
                    }
                }
            }
            if ($activo) {
                $keyEmpresa = $idEmpresaActivo;
                $trabajador = $personaActivo;
            } else {
                $keyEmpresa = $idEmpresaNoActivo;
                $trabajador = $personaNoActivo;
            }

            if ($activo) {
                $keyEmpresa = $idEmpresaActivo;
                $trabajador = $personaActivo;
                $tipoDocumento = (array) (new R())->get(TBL_TIPO_DOCUMENTO_IDENTIDAD, 'tdi_codigo', $trabajador['TIPDOC']);
                $rsPersona = $tblPersona->getRow([
                    'prs_doi_id'        => $tipoDocumento['tdi_id'],
                    'prs_doi_numero'    => $trabajador['DOCIDEN'],
                    'prs_invisible'     => 0,
                ]);
                $sexo = ($trabajador['SEXO'] == 0) ? 2 : 1;
                $estadoCivil = [
                    //Starsoft => ERP
                    0 => 1, //Soltero
                    1 => 2, //Casado
                    2 => 5, //Conviviente
                    3 => 4, //Divorciado
                    4 => 3, //Viudo
                ];

                if ($trabajador['SITUACIÓN'] == 0 || $trabajador['SITUACIÓN'] == 1) {
                    $estado = ID_PERSONA_ESTADO_ACTIVO;
                    $estadoUsuario = ID_USUARIO_ESTADO_ACTIVO;
                } elseif ($trabajador['SITUACIÓN'] == 2 || $trabajador['SITUACIÓN'] == 3) {
                    $estado = ID_PERSONA_ESTADO_DE_BAJA;
                    $estadoUsuario = ID_USUARIO_ESTADO_BLOQUEADO;
                } else {
                    $estado = ID_PERSONA_ESTADO_BLOQUEADO;
                    $estadoUsuario = ID_USUARIO_ESTADO_BLOQUEADO;
                }

                if ($rsPersona === false) {
                    $fechaRegistro = new DateTime();
                    $dataPersona = [
                        'prs_codigo_unico'      => $tblPersona->generarCodigoUnicoPersona(),
                        'prs_nombres'           => trim($trabajador['NOMBRE']),
                        'prs_apellido_paterno'  => trim($trabajador['APEPAT']),
                        'prs_apellido_materno'  => trim($trabajador['APEMAT']),
                        'prs_gro_id'            => $sexo,
                        'prs_doi_id'            => $tipoDocumento['tdi_id'],
                        'prs_doi_numero'        => $trabajador['DOCIDEN'],
                        'prs_fecha_nacimiento'  => $trabajador['FECHANAC'],
                        'prs_stc_id'            => $estadoCivil[$trabajador['ESTADOCIVIL']],
                        'prs_email_1'           => trim($trabajador['EMAIL']),
                        'prs_telefono_1'        => $trabajador['TELEFONO'],
                        'prs_fecha_registro'    => $fechaRegistro->format('Y-m-d'),
                        'prs_hora_registro'     => $fechaRegistro->format('H:i:s'),
                        'prs_estado'            => $estado,
                        'prs_situacion'         => $trabajador['SITUACIÓN'],
                    ];
                    $idPersona = $tblPersona->insert($dataPersona);
                } else {
                    $idPersona = $rsPersona['prs_id'];
                    $dataPersona = [
                        'prs_nombres'           => trim($trabajador['NOMBRE']),
                        'prs_apellido_paterno'  => trim($trabajador['APEPAT']),
                        'prs_apellido_materno'  => trim($trabajador['APEMAT']),
                        'prs_gro_id'            => $sexo,
                        'prs_fecha_nacimiento'  => $trabajador['FECHANAC'],
                        'prs_stc_id'            => $estadoCivil[$trabajador['ESTADOCIVIL']],
                        'prs_email_1'           => trim($trabajador['EMAIL']),
                        'prs_telefono_1'        => $trabajador['TELEFONO'],
                        'prs_estado'            => $estado,
                        'prs_situacion'         => $trabajador['SITUACIÓN'],
                    ];
                    $tblPersona->update($dataPersona, ['conditions' => 'prs_id = ?', 'bind' => [$idPersona]]);
                }

                $tblUsuario->update(['usu_estado' => $estadoUsuario], ['conditions' => 'usu_prs_id = ?', 'bind' => [$idPersona]]);

                $rsPersonaEmpresa = $tblPersonaEmpresa->getRow([
                    'phe_prs_id' => $idPersona,
                    'phe_emp_id' => $keyEmpresa,
                    'phe_estado' => 1,
                ]);
                $rsEmpresaArea = $tblEmpresaArea->getRow([
                    'ema_codigo' => $trabajador['AREA'],
                    'ema_emp_id' => $keyEmpresa,
                    'ema_estado' => 1,
                ]);
                $rsEmpresaCargo = $tblEmpresaCargo->getRow([
                    'emc_codigo' => $trabajador['COD_CARGO'],
                    'emc_emp_id' => $keyEmpresa,
                    'emc_estado' => 1,
                ]);
                $rsEmpresaTipoTrabajador = $tblEmpresaTipoTrabajador->getRow([
                    'etr_codigo' => $trabajador['TIPOTRAB'],
                    'etr_emp_id' => $keyEmpresa,
                    'etr_estado' => 1,
                ]);

                $tblPersonaEmpresa->update([
                    'phe_ema_id' => null,
                    'phe_emc_id' => null,
                    'phe_etr_id' => null,
                    'phe_principal' => 0,
                ], ['conditions' => 'phe_prs_id = ?', 'bind' => [$idPersona]]);

                if ($rsPersonaEmpresa === false) {
                    $tblPersonaEmpresa->insert([
                        'phe_prs_id'    => $idPersona,
                        'phe_emp_id'    => $keyEmpresa,
                        'phe_ema_id'    => $rsEmpresaArea['ema_id'],
                        'phe_emc_id'    => $rsEmpresaCargo['emc_id'],
                        'phe_etr_id'    => $rsEmpresaTipoTrabajador['etr_id'],
                        'phe_estado'    => 1,
                        'phe_principal' => 1,
                    ]);
                } else {
                    $tblPersonaEmpresa->update([
                        'phe_ema_id'    => $rsEmpresaArea['ema_id'],
                        'phe_emc_id'    => $rsEmpresaCargo['emc_id'],
                        'phe_etr_id'    => $rsEmpresaTipoTrabajador['etr_id'],
                        'phe_principal' => 1,
                        'phe_estado'    => 1,
                    ], ['conditions' => 'phe_id = ?', 'bind' => [$rsPersonaEmpresa['phe_id']]]);
                }

                if ($keyEmpresa == 42) { //MCP sí hay forma de identificar la localidad en TIPOCUENTATRAB
                    $localidad = ID_LOCALIDAD_LIMA;
                    if (trim($trabajador['TIPCTAX']) != '') {
                        if (in_array($trabajador['TIPCTAX'], [1])) {
                            $localidad = ID_LOCALIDAD_LIMA;
                        } elseif (in_array($trabajador['TIPCTAX'], [2, 3, 6])) {
                            $localidad = ID_LOCALIDAD_PAITA;
                        } elseif (in_array($trabajador['TIPCTAX'], [4, 5, 7])) {
                            $localidad = ID_LOCALIDAD_SULLANA;
                        } elseif (in_array($trabajador['TIPCTAX'], [8])){
                    	$localidad = ID_LOCALIDAD_CHALACALA;
                    	}
                    	
                        $rsPersonaLocalidad = $tblPersonaLocalidad->getRow([
                            'prl_prs_id'    => $idPersona,
                            'prl_estado'    => 1,
                            'prl_presente'  => 1,
                            'prl_loc_id'    => $localidad,
                        ]);
                    } else {
                        $rsPersonaLocalidad = $tblPersonaLocalidad->getRow([
                            'prl_prs_id'    => $idPersona,
                            'prl_estado'    => 1,
                            'prl_presente'  => 1,
                        ]);
                    }

                    $tblPersonaLocalidad->update([
                        'prl_estado'    => 2,
                        'prl_presente'  => 0,
                    ], ['conditions' => 'prl_prs_id = ?', 'bind' => [$idPersona]]);

                    if ($rsPersonaLocalidad !== false) {
                        $tblPersonaLocalidad->update([
                            'prl_estado'    => 1,
                            'prl_presente'  => 1,
                        ], ['conditions' => 'prl_id = ?', 'bind' => [$rsPersonaLocalidad['prl_id']]]);
                    } else {
                        $tblPersonaLocalidad->insert([
                            'prl_prs_id'    => $idPersona,
                            'prl_loc_id'    => $localidad,
                            'prl_estado'    => 1,
                            'prl_presente'  => 1,
                        ]);
                    }
                } else {
                    $rsPersonaLocalidad = $tblPersonaLocalidad->getRow([
                        'prl_prs_id'    => $idPersona,
                        'prl_estado'    => 1,
                        'prl_presente'  => 1,
                    ]);
                    if ($rsPersonaLocalidad === false) {
                        $rsPersonaLocalidad = $tblPersonaLocalidad->getRow([
                            'prl_prs_id' => $idPersona,
                            'prl_loc_id' => ID_LOCALIDAD_LIMA,
                        ]);
                        if ($rsPersonaLocalidad !== false) {
                            $tblPersonaLocalidad->update([
                                'prl_estado'    => 1,
                                'prl_presente'  => 1,
                            ], ['conditions' => 'prl_id = ?', 'bind' => [$rsPersonaLocalidad['prl_id']]]);
                        } else {
                            $tblPersonaLocalidad->insert([
                                'prl_prs_id'    => $idPersona,
                                'prl_loc_id'    => ID_LOCALIDAD_LIMA,
                                'prl_estado'    => 1,
                                'prl_presente'  => 1,
                            ]);
                        }
                    }
                }
            }
        }


        /* foreach ($rsPersonal as $personal) {
            foreach ($empresas as $keyEmpresa => $empresa) {
                $trabajador = getMainSelectWhere('_MAIN_SELECT_WHERE', $empresa, 'TRABAJADORES', 'DOCIDEN', $personal['doi_numero']);
                if ($trabajador[0]['SITUACIÓN'] !== null) {
                    if ($trabajador[0]['SITUACIÓN'] == 0 || $trabajador[0]['SITUACIÓN'] == 1) {
                        $activo = true;
                        $idEmpresaActivo = $keyEmpresa;
                        $personaActivo = $trabajador[0];
                    }
                }
            }
        } */
    }

    private function personalrepetido()
    {
        $empresas = [
            19 => 'PLMSG',
            20 => 'PLPFZ',
            31 => 'PLPSWAKA',
            42 => 'PLMARCAMPO',
            43 => 'PLPFM',
        ];
        $tblPersona = new Personas_Ds_Persona();
        $tblPersonaEmpresa = new Personas_Ds_PersonaEmpresa();
        $tblEmpresaArea = new Empresas_Ds_EmpresaArea();
        $tblEmpresaCargo = new Empresas_Ds_EmpresaCargo();
        $tblEmpresaTipoTrabajador = new Empresas_Ds_EmpresaTipoTrabajador();
        $tblPersonaLocalidad = new Personas_Ds_PersonaLocalidad();
        $tblUsuario = new Usuarios_Ds_Usuario();

        $personalContarRepeticiones = [];
        $personalRepetido = [];
        $trabajadorMultiempresa = [];
        foreach ($empresas as $keyEmpresa => $empresa) {
            $trabajadores = (new Fw_Ds_MsSqlPivot())->mainGetAll('_MAIN_FETCH_ALL', $empresa, 'TRABAJADORES');
            foreach ($trabajadores as $keyTrabajador => $trabajador) {
                if (trim($trabajador['DOCIDEN']) != '') {
                    if ($personalContarRepeticiones[$trabajador['DOCIDEN']] === null) {
                        $personalContarRepeticiones[$trabajador['DOCIDEN']] = 1;
                    } else {
                        $personalRepetido[] = $trabajador['DOCIDEN'];
                        var_dump('El DNI ' . $trabajador['DOCIDEN'] . ' se encuentra en 2 empresas distintas.');
                    }
                }
            }
        }
        foreach ($personalRepetido as $dni) {
            $activo = false;
            foreach ($empresas as $keyEmpresa => $empresa) {
                $trabajador = getMainSelectWhere('_MAIN_SELECT_WHERE', $empresa, 'TRABAJADORES', 'DOCIDEN', $dni);
                if ($trabajador[0]['SITUACIÓN'] !== null) {
                    var_dump($trabajador[0]['SITUACIÓN']);
                    if ($trabajador[0]['SITUACIÓN'] == 0 || $trabajador[0]['SITUACIÓN'] == 1) {
                        $activo = true;
                        $idEmpresaActivo = $keyEmpresa;
                        $personaActivo = $trabajador[0];
                    }
                }
            }
            var_dump($activo);
            if ($activo) {
                $keyEmpresa = $idEmpresaActivo;
                $trabajador = $personaActivo;
                var_dump('El DNI repetido(' . $trabajador['DOCIDEN'] . ') se encuentra activo en' . $empresas[$keyEmpresa]);
                /* $tipoDocumento = (array) (new R())->get(TBL_TIPO_DOCUMENTO_IDENTIDAD, 'tdi_codigo', $trabajador['TIPDOC']);
                $rsPersona = $tblPersona->getRow([
                    'prs_doi_id'        => $tipoDocumento['tdi_id'],
                    'prs_doi_numero'    => $trabajador['DOCIDEN'],
                    'prs_invisible'     => 0,
                ]);
                $sexo = ($trabajador['SEXO'] == 0) ? 2 : 1;
                $estadoCivil = [
                    //Starsoft => ERP
                    0 => 1, //Soltero
                    1 => 2, //Casado
                    2 => 5, //Conviviente
                    3 => 4, //Divorciado
                    4 => 3, //Viudo
                ];

                if ($trabajador['SITUACIÓN'] == 0 || $trabajador['SITUACIÓN'] == 1) {
                    $estado = ID_PERSONA_ESTADO_ACTIVO;
                    $estadoUsuario = ID_USUARIO_ESTADO_ACTIVO;
                } elseif ($trabajador['SITUACIÓN'] == 2 || $trabajador['SITUACIÓN'] == 3) {
                    $estado = ID_PERSONA_ESTADO_DE_BAJA;
                    $estadoUsuario = ID_USUARIO_ESTADO_BLOQUEADO;
                } else {
                    $estado = ID_PERSONA_ESTADO_BLOQUEADO;
                    $estadoUsuario = ID_USUARIO_ESTADO_BLOQUEADO;
                }

                if ($rsPersona === false) {
                    $fechaRegistro = new DateTime();
                    $dataPersona = [
                        'prs_codigo_unico'      => $tblPersona->generarCodigoUnicoPersona(),
                        'prs_nombres'           => trim($trabajador['NOMBRE']),
                        'prs_apellido_paterno'  => trim($trabajador['APEPAT']),
                        'prs_apellido_materno'  => trim($trabajador['APEMAT']),
                        'prs_gro_id'            => $sexo,
                        'prs_doi_id'            => $tipoDocumento['tdi_id'],
                        'prs_doi_numero'        => $trabajador['DOCIDEN'],
                        'prs_fecha_nacimiento'  => $trabajador['FECHANAC'],
                        'prs_stc_id'            => $estadoCivil[$trabajador['ESTADOCIVIL']],
                        'prs_email_1'           => trim($trabajador['EMAIL']),
                        'prs_telefono_1'        => $trabajador['TELEFONO'],
                        'prs_fecha_registro'    => $fechaRegistro->format('Y-m-d'),
                        'prs_hora_registro'     => $fechaRegistro->format('H:i:s'),
                        'prs_estado'            => $estado,
                        'prs_situacion'         => $trabajador['SITUACIÓN'],
                    ];
                    $idPersona = $tblPersona->insert($dataPersona);
                } else {
                    $idPersona = $rsPersona['prs_id'];
                    $dataPersona = [
                        'prs_nombres'           => trim($trabajador['NOMBRE']),
                        'prs_apellido_paterno'  => trim($trabajador['APEPAT']),
                        'prs_apellido_materno'  => trim($trabajador['APEMAT']),
                        'prs_gro_id'            => $sexo,
                        'prs_fecha_nacimiento'  => $trabajador['FECHANAC'],
                        'prs_stc_id'            => $estadoCivil[$trabajador['ESTADOCIVIL']],
                        'prs_email_1'           => trim($trabajador['EMAIL']),
                        'prs_telefono_1'        => $trabajador['TELEFONO'],
                        'prs_estado'            => $estado,
                        'prs_situacion'         => $trabajador['SITUACIÓN'],
                    ];
                    $tblPersona->update($dataPersona, ['conditions' => 'prs_id = ?', 'bind' => [$idPersona]]);
                }

                $tblUsuario->update(['usu_estado' => $estadoUsuario], ['conditions' => 'usu_prs_id = ?', 'bind' => [$idPersona]]);

                $rsPersonaEmpresa = $tblPersonaEmpresa->getRow([
                    'phe_prs_id' => $idPersona,
                    'phe_emp_id' => $keyEmpresa,
                    'phe_estado' => 1,
                ]);
                $rsEmpresaArea = $tblEmpresaArea->getRow([
                    'ema_codigo' => $trabajador['AREA'],
                    'ema_emp_id' => $keyEmpresa,
                    'ema_estado' => 1,
                ]);
                $rsEmpresaCargo = $tblEmpresaCargo->getRow([
                    'emc_codigo' => $trabajador['COD_CARGO'],
                    'emc_emp_id' => $keyEmpresa,
                    'emc_estado' => 1,
                ]);
                $rsEmpresaTipoTrabajador = $tblEmpresaTipoTrabajador->getRow([
                    'etr_codigo' => $trabajador['TIPOTRAB'],
                    'etr_emp_id' => $keyEmpresa,
                    'etr_estado' => 1,
                ]);

                $tblPersonaEmpresa->update([
                    'phe_ema_id' => null,
                    'phe_emc_id' => null,
                    'phe_etr_id' => null,
                    'phe_principal' => 0,
                ], ['conditions' => 'phe_prs_id = ?', 'bind' => [$idPersona]]);

                if ($rsPersonaEmpresa === false) {
                    $tblPersonaEmpresa->insert([
                        'phe_prs_id'    => $idPersona,
                        'phe_emp_id'    => $keyEmpresa,
                        'phe_ema_id'    => $rsEmpresaArea['ema_id'],
                        'phe_emc_id'    => $rsEmpresaCargo['emc_id'],
                        'phe_etr_id'    => $rsEmpresaTipoTrabajador['etr_id'],
                        'phe_estado'    => 1,
                        'phe_principal' => 1,
                    ]);
                } else {
                    $tblPersonaEmpresa->update([
                        'phe_ema_id'    => $rsEmpresaArea['ema_id'],
                        'phe_emc_id'    => $rsEmpresaCargo['emc_id'],
                        'phe_etr_id'    => $rsEmpresaTipoTrabajador['etr_id'],
                        'phe_principal' => 1,
                        'phe_estado'    => 1,
                    ], ['conditions' => 'phe_id = ?', 'bind' => [$rsPersonaEmpresa['phe_id']]]);
                }

                if ($keyEmpresa == 42) { //MCP sí hay forma de identificar la localidad en TIPOCUENTATRAB
                    $localidad = ID_LOCALIDAD_LIMA;
                    if (trim($trabajador['TIPCTAX']) != '') {
                        if (in_array($trabajador['TIPCTAX'], [1])) {
                            $localidad = ID_LOCALIDAD_LIMA;
                        } elseif (in_array($trabajador['TIPCTAX'], [2, 3, 6])) {
                            $localidad = ID_LOCALIDAD_PAITA;
                        } elseif (in_array($trabajador['TIPCTAX'], [4, 5, 7])) {
                            $localidad = ID_LOCALIDAD_SULLANA;
                        }
                        $rsPersonaLocalidad = $tblPersonaLocalidad->getRow([
                            'prl_prs_id'    => $idPersona,
                            'prl_estado'    => 1,
                            'prl_presente'  => 1,
                            'prl_loc_id'    => $localidad,
                        ]);
                    } else {
                        $rsPersonaLocalidad = $tblPersonaLocalidad->getRow([
                            'prl_prs_id'    => $idPersona,
                            'prl_estado'    => 1,
                            'prl_presente'  => 1,
                        ]);
                    }

                    $tblPersonaLocalidad->update([
                        'prl_estado'    => 2,
                        'prl_presente'  => 0,
                    ], ['conditions' => 'prl_prs_id = ?', 'bind' => [$idPersona]]);

                    if ($rsPersonaLocalidad !== false) {
                        $tblPersonaLocalidad->update([
                            'prl_estado'    => 1,
                            'prl_presente'  => 1,
                        ], ['conditions' => 'prl_id = ?', 'bind' => [$rsPersonaLocalidad['prl_id']]]);
                    } else {
                        $tblPersonaLocalidad->insert([
                            'prl_prs_id'    => $idPersona,
                            'prl_loc_id'    => $localidad,
                            'prl_estado'    => 1,
                            'prl_presente'  => 1,
                        ]);
                    }
                } else {
                    $rsPersonaLocalidad = $tblPersonaLocalidad->getRow([
                        'prl_prs_id'    => $idPersona,
                        'prl_estado'    => 1,
                        'prl_presente'  => 1,
                    ]);
                    if ($rsPersonaLocalidad === false) {
                        $rsPersonaLocalidad = $tblPersonaLocalidad->getRow([
                            'prl_prs_id' => $idPersona,
                            'prl_loc_id' => ID_LOCALIDAD_LIMA,
                        ]);
                        if ($rsPersonaLocalidad !== false) {
                            $tblPersonaLocalidad->update([
                                'prl_estado'    => 1,
                                'prl_presente'  => 1,
                            ], ['conditions' => 'prl_id = ?', 'bind' => [$rsPersonaLocalidad['prl_id']]]);
                        } else {
                            $tblPersonaLocalidad->insert([
                                'prl_prs_id'    => $idPersona,
                                'prl_loc_id'    => ID_LOCALIDAD_LIMA,
                                'prl_estado'    => 1,
                                'prl_presente'  => 1,
                            ]);
                        }
                    }
                }
                $trabajadorMultiempresa[] = $trabajador['DOCIDEN']; */
                var_dump('El DNI repetido(' . $trabajador['DOCIDEN'] . ') se encuentra activo en' . $empresas[$keyEmpresa]);
            }
        }
    }

    private function testarray()
    {
        $empresas = [
            19 => 'PLMSG',
            20 => 'PLPFZ',
            31 => 'PLPSWAKA',
            42 => 'PLMARCAMPO',
            43 => 'PLPFM',
        ];
        $personalRepetido = [];
        $trabajadorMultiempresa = [];
        foreach ($empresas as $keyEmpresa => $empresa) {
            $trabajadores = (new Fw_Ds_MsSqlPivot())->mainGetAll('_MAIN_FETCH_ALL', $empresa, 'TRABAJADORES');
            foreach ($trabajadores as $keyTrabajador => $trabajador) {
                if (trim($trabajador['DOCIDEN']) != '') {
                    if ($personalRepetido[$trabajador['DOCIDEN']] === null) {
                        $personalRepetido[$trabajador['DOCIDEN']] = 1;
                    } else {
                        $personalRepetido[$trabajador['DOCIDEN']]++;
                    }
                }
            }
        }
        foreach ($personalRepetido as $dni => $repetido) {
            if ($repetido > 1) {
                $activo = false;
                foreach ($empresas as $keyEmpresa => $empresa) {
                    $trabajadores = getMainSelectWhere('_MAIN_SELECT_WHERE', $empresa, 'TRABAJADORES', 'DOCIDEN', $dni);
                    foreach ($trabajadores as $trabajador) {
                        if ($trabajador['SITUACIÓN'] !== null) {
                            if ($trabajador['SITUACIÓN'] == 0 || $trabajador['SITUACIÓN'] == 1) {
                                $activo = true;
                                $activoEmpresa = $keyEmpresa;
                                $personaActivo = $trabajador;
                            }
                        }
                    }
                }
                if ($activo) {
                    $keyEmpresa = $activoEmpresa;
                    $trabajador = $personaActivo;
                    $tipoDocumento = (array) (new R())->get(TBL_TIPO_DOCUMENTO_IDENTIDAD, 'tdi_codigo', $trabajador['TIPDOC']);
                    $rsPersona = $tblPersona->getRow([
                        'prs_doi_id'        => $tipoDocumento['tdi_id'],
                        'prs_doi_numero'    => $trabajador['DOCIDEN'],
                        'prs_invisible'     => 0,
                    ]);
                    $sexo = ($trabajador['SEXO'] == 0) ? 2 : 1;
                    $estadoCivil = [
                        //Starsoft => ERP
                        0 => 1, //Soltero
                        1 => 2, //Casado
                        2 => 5, //Conviviente
                        3 => 4, //Divorciado
                        4 => 3, //Viudo
                    ];

                    if ($trabajador['SITUACIÓN'] == 0 || $trabajador['SITUACIÓN'] == 1) {
                        $estado = ID_PERSONA_ESTADO_ACTIVO;
                        $estadoUsuario = ID_USUARIO_ESTADO_ACTIVO;
                    } elseif ($trabajador['SITUACIÓN'] == 2 || $trabajador['SITUACIÓN'] == 3) {
                        $estado = ID_PERSONA_ESTADO_DE_BAJA;
                        $estadoUsuario = ID_USUARIO_ESTADO_BLOQUEADO;
                    } else {
                        $estado = ID_PERSONA_ESTADO_BLOQUEADO;
                        $estadoUsuario = ID_USUARIO_ESTADO_BLOQUEADO;
                    }

                    if ($rsPersona === false) {
                        $fechaRegistro = new DateTime();
                        $dataPersona = [
                            'prs_codigo_unico'      => $tblPersona->generarCodigoUnicoPersona(),
                            'prs_nombres'           => trim($trabajador['NOMBRE']),
                            'prs_apellido_paterno'  => trim($trabajador['APEPAT']),
                            'prs_apellido_materno'  => trim($trabajador['APEMAT']),
                            'prs_gro_id'            => $sexo,
                            'prs_doi_id'            => $tipoDocumento['tdi_id'],
                            'prs_doi_numero'        => $trabajador['DOCIDEN'],
                            'prs_fecha_nacimiento'  => $trabajador['FECHANAC'],
                            'prs_stc_id'            => $estadoCivil[$trabajador['ESTADOCIVIL']],
                            'prs_email_1'           => trim($trabajador['EMAIL']),
                            'prs_telefono_1'        => $trabajador['TELEFONO'],
                            'prs_fecha_registro'    => $fechaRegistro->format('Y-m-d'),
                            'prs_hora_registro'     => $fechaRegistro->format('H:i:s'),
                            'prs_estado'            => $estado,
                            'prs_situacion'         => $trabajador['SITUACIÓN'],
                        ];
                        $idPersona = $tblPersona->insert($dataPersona);
                    } else {
                        $idPersona = $rsPersona['prs_id'];
                        $dataPersona = [
                            'prs_nombres'           => trim($trabajador['NOMBRE']),
                            'prs_apellido_paterno'  => trim($trabajador['APEPAT']),
                            'prs_apellido_materno'  => trim($trabajador['APEMAT']),
                            'prs_gro_id'            => $sexo,
                            'prs_fecha_nacimiento'  => $trabajador['FECHANAC'],
                            'prs_stc_id'            => $estadoCivil[$trabajador['ESTADOCIVIL']],
                            'prs_email_1'           => trim($trabajador['EMAIL']),
                            'prs_telefono_1'        => $trabajador['TELEFONO'],
                            'prs_estado'            => $estado,
                            'prs_situacion'         => $trabajador['SITUACIÓN'],
                        ];
                        $tblPersona->update($dataPersona, ['conditions' => 'prs_id = ?', 'bind' => [$idPersona]]);
                    }

                    $tblUsuario->update(['usu_estado' => $estadoUsuario], ['conditions' => 'usu_prs_id = ?', 'bind' => [$idPersona]]);

                    $rsPersonaEmpresa = $tblPersonaEmpresa->getRow([
                        'phe_prs_id' => $idPersona,
                        'phe_emp_id' => $keyEmpresa,
                        'phe_estado' => 1,
                    ]);
                    $rsEmpresaArea = $tblEmpresaArea->getRow([
                        'ema_codigo' => $trabajador['AREA'],
                        'ema_emp_id' => $keyEmpresa,
                        'ema_estado' => 1,
                    ]);
                    $rsEmpresaCargo = $tblEmpresaCargo->getRow([
                        'emc_codigo' => $trabajador['COD_CARGO'],
                        'emc_emp_id' => $keyEmpresa,
                        'emc_estado' => 1,
                    ]);
                    $rsEmpresaTipoTrabajador = $tblEmpresaTipoTrabajador->getRow([
                        'etr_codigo' => $trabajador['TIPOTRAB'],
                        'etr_emp_id' => $keyEmpresa,
                        'etr_estado' => 1,
                    ]);

                    $tblPersonaEmpresa->update([
                        'phe_ema_id' => null,
                        'phe_emc_id' => null,
                        'phe_etr_id' => null,
                        'phe_principal' => 0,
                    ], ['conditions' => 'phe_prs_id = ?', 'bind' => [$idPersona]]);

                    if ($rsPersonaEmpresa === false) {
                        $tblPersonaEmpresa->insert([
                            'phe_prs_id'    => $idPersona,
                            'phe_emp_id'    => $keyEmpresa,
                            'phe_ema_id'    => $rsEmpresaArea['ema_id'],
                            'phe_emc_id'    => $rsEmpresaCargo['emc_id'],
                            'phe_etr_id'    => $rsEmpresaTipoTrabajador['etr_id'],
                            'phe_estado'    => 1,
                            'phe_principal' => 1,
                        ]);
                    } else {
                        $tblPersonaEmpresa->update([
                            'phe_ema_id'    => $rsEmpresaArea['ema_id'],
                            'phe_emc_id'    => $rsEmpresaCargo['emc_id'],
                            'phe_etr_id'    => $rsEmpresaTipoTrabajador['etr_id'],
                            'phe_principal' => 1,
                            'phe_estado'    => 1,
                        ], ['conditions' => 'phe_id = ?', 'bind' => [$rsPersonaEmpresa['phe_id']]]);
                    }

                    if ($keyEmpresa == 42) { //MCP sí hay forma de identificar la localidad en TIPOCUENTATRAB
                        $localidad = ID_LOCALIDAD_LIMA;
                        if (trim($trabajador['TIPCTAX']) != '') {
                            if (in_array($trabajador['TIPCTAX'], [1])) {
                                $localidad = ID_LOCALIDAD_LIMA;
                            } elseif (in_array($trabajador['TIPCTAX'], [2, 3, 6])) {
                                $localidad = ID_LOCALIDAD_PAITA;
                            } elseif (in_array($trabajador['TIPCTAX'], [4, 5, 7])) {
                                $localidad = ID_LOCALIDAD_SULLANA;
                            }
                            $rsPersonaLocalidad = $tblPersonaLocalidad->getRow([
                                'prl_prs_id'    => $idPersona,
                                'prl_estado'    => 1,
                                'prl_presente'  => 1,
                                'prl_loc_id'    => $localidad,
                            ]);
                        } else {
                            $rsPersonaLocalidad = $tblPersonaLocalidad->getRow([
                                'prl_prs_id'    => $idPersona,
                                'prl_estado'    => 1,
                                'prl_presente'  => 1,
                            ]);
                        }

                        $tblPersonaLocalidad->update([
                            'prl_estado'    => 2,
                            'prl_presente'  => 0,
                        ], ['conditions' => 'prl_prs_id = ?', 'bind' => [$idPersona]]);

                        if ($rsPersonaLocalidad !== false) {
                            $tblPersonaLocalidad->update([
                                'prl_estado'    => 1,
                                'prl_presente'  => 1,
                            ], ['conditions' => 'prl_id = ?', 'bind' => [$rsPersonaLocalidad['prl_id']]]);
                        } else {
                            $tblPersonaLocalidad->insert([
                                'prl_prs_id'    => $idPersona,
                                'prl_loc_id'    => $localidad,
                                'prl_estado'    => 1,
                                'prl_presente'  => 1,
                            ]);
                        }
                    } else {
                        $rsPersonaLocalidad = $tblPersonaLocalidad->getRow([
                            'prl_prs_id'    => $idPersona,
                            'prl_estado'    => 1,
                            'prl_presente'  => 1,
                        ]);
                        if ($rsPersonaLocalidad === false) {
                            $rsPersonaLocalidad = $tblPersonaLocalidad->getRow([
                                'prl_prs_id' => $idPersona,
                                'prl_loc_id' => ID_LOCALIDAD_LIMA,
                            ]);
                            if ($rsPersonaLocalidad !== false) {
                                $tblPersonaLocalidad->update([
                                    'prl_estado'    => 1,
                                    'prl_presente'  => 1,
                                ], ['conditions' => 'prl_id = ?', 'bind' => [$rsPersonaLocalidad['prl_id']]]);
                            } else {
                                $tblPersonaLocalidad->insert([
                                    'prl_prs_id'    => $idPersona,
                                    'prl_loc_id'    => ID_LOCALIDAD_LIMA,
                                    'prl_estado'    => 1,
                                    'prl_presente'  => 1,
                                ]);
                            }
                        }
                    }

                    $trabajadorMultiempresa[] = $trabajador['DOCIDEN'];
                }
            }
        }
    }

    private function testCaracterEspecial()
    {
        $trabajadores = (new Fw_Ds_MsSqlPivot())->mainGetAll('_MAIN_FETCH_ALL', 'PLPFZ', 'TRABAJADORES');
        foreach ($trabajadores as $trabajador) {
            if ($trabajador['DOCIDEN'] == '41634505') {
                var_dump($trabajador['APEPAT']);
                var_dump(trim($trabajador['APEPAT']));
                var_dump(trim(bmgIsoToUtf($trabajador['APEPAT'])));
            }
        }
    }

    private function syncPlanillaStarsoftDesarrollo()
    {
        unset($output);
        exec('php -f ' . DOC_ROOT . DS . 'syncproduccion' . DS . "syncPlanillaProduccion.php", $output, $status);
        exit();
    }

    private function setEmpresaAreaCargoTipoTrabajador()
    {
        unset($output);
        exec('php -f ' . DOC_ROOT . DS . 'sync' . DS . "syncEmpresaAreaCargoTipoTrabajador.php", $output, $status);
        exit();
    }

    private function sendEmail2()
    {
        $name = 'Carlos';
        $email = 'carlos@hostper.com';
        $subject = 'Test';
        $content = 'Probando el envío de correo';

        //require_once __DIR__ . '/Config.php';
        $recipientArray = explode(",", 'notificaciones.weberp@gmail.com');

        //require_once __DIR__ . '/../vendor/autoload.php';
        $mail = new PHPMailer(true);

        // Comment the following lines of code till $mail->Port to send
        // mail using phpmail instead of smtp.
        $mail->isSMTP();
        //Enable SMTP debugging
        //SMTP::DEBUG_OFF = off (for production use)
        //SMTP::DEBUG_CLIENT = client messages
        //SMTP::DEBUG_SERVER = client and server messages
        $mail->SMTPDebug = SMTP::DEBUG_OFF;

        //Set the hostname of the mail server
        $mail->Host = 'smtp.gmail.com';

        //Set the SMTP port number - 587 for authenticated TLS, a.k.a. RFC4409 SMTP submission
        $mail->Port = 587;

        //Set the encryption mechanism to use - STARTTLS or SMTPS
        $mail->SMTPSecure = 'tls';

        //Whether to use SMTP authentication
        $mail->SMTPAuth = true;

        //Set AuthType to use XOAUTH2
        $mail->AuthType = 'XOAUTH2';

        //Fill in authentication details here
        //Either the gmail account owner, or the user that gave consent
        $oauthUserEmail = 'notificaciones.weberp@gmail.com';
        $clientId = '859933202142-ipbrlanirnc3mt010htp7sg44el2fs7c.apps.googleusercontent.com';
        $clientSecret = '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';

        //Obtained by configuring and running get_oauth_token.php
        //after setting up an app in Google Developer Console.
        //$refreshToken = Config::REFRESH_TOKEN;
        $refreshToken = '';

        //Create a new OAuth2 provider instance
        $provider = new Google(
            [
                'clientId' => $clientId,
                'clientSecret' => $clientSecret,
            ]
        );

        //Pass the OAuth provider instance to PHPMailer
        $mail->setOAuth(
            new OAuth(
                [
                    'provider' => $provider,
                    'clientId' => $clientId,
                    'clientSecret' => $clientSecret,
                    'refreshToken' => $refreshToken,
                    'userName' => $oauthUserEmail,
                ]
            )
        );

        // Recipients
        $mail->setFrom('notificaciones.weberp@gmail.com', $name);
        $mail->addReplyTo($email, $name);

        $mail->addAddress('notificaciones.weberp@gmail.com', 'notificaciones.weberp@gmail.com');

        $mail->Subject = $subject;

        $mail->CharSet = PHPMailer::CHARSET_UTF8;
        $mail->msgHTML('test msgHTML');

        //Replace the plain text body with one created manually
        $mail->AltBody = 'This is a plain-text message body';


        if (!$mail->send()) {
            $output = json_encode(array('type' => 'error', 'text' => '<b>' . 'Carlos' . '</b> is invalid.'));
            $output = json_encode(array('type' => 'error', 'text' => 'Server error. Please mail vincy@phppot.com'));
        } else {
            $output = json_encode(array('type' => 'message', 'text' => 'Thank you, I will get back to you shortly.'));
        }
        var_dump($output);
    }

    private function sendEmail1()
    {
        $name = 'Carlos';
        $email = 'carlos@hostper.com';
        $subject = 'Test';
        $content = 'Probando el envío de correo';

        //require_once __DIR__ . '/Config.php';
        $recipientArray = explode(",", 'notificaciones.weberp@gmail.com');

        //require_once __DIR__ . '/../vendor/autoload.php';
        $mail = new PHPMailer(true);

        // Comment the following lines of code till $mail->Port to send
        // mail using phpmail instead of smtp.
        $mail->isSMTP();
        //Enable SMTP debugging
        //SMTP::DEBUG_OFF = off (for production use)
        //SMTP::DEBUG_CLIENT = client messages
        //SMTP::DEBUG_SERVER = client and server messages
        $mail->SMTPDebug = SMTP::DEBUG_OFF;

        //Set the hostname of the mail server
        $mail->Host = 'smtp.gmail.com';

        //Set the SMTP port number - 587 for authenticated TLS, a.k.a. RFC4409 SMTP submission
        $mail->Port = 587;

        //Set the encryption mechanism to use - STARTTLS or SMTPS
        $mail->SMTPSecure = 'tls';

        //Whether to use SMTP authentication
        $mail->SMTPAuth = true;

        //Set AuthType to use XOAUTH2
        $mail->AuthType = 'XOAUTH2';

        //Fill in authentication details here
        //Either the gmail account owner, or the user that gave consent
        $oauthUserEmail = 'notificaciones.weberp@gmail.com';
        $clientId = '859933202142-ipbrlanirnc3mt010htp7sg44el2fs7c.apps.googleusercontent.com';
        $clientSecret = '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';

        //Obtained by configuring and running get_oauth_token.php
        //after setting up an app in Google Developer Console.
        //$refreshToken = Config::REFRESH_TOKEN;
        $refreshToken = '';

        //Create a new OAuth2 provider instance
        $provider = new Google(
            [
                'clientId' => $clientId,
                'clientSecret' => $clientSecret,
            ]
        );

        //Pass the OAuth provider instance to PHPMailer
        $mail->setOAuth(
            new OAuth(
                [
                    'provider' => $provider,
                    'clientId' => $clientId,
                    'clientSecret' => $clientSecret,
                    'refreshToken' => $refreshToken,
                    'userName' => $oauthUserEmail,
                ]
            )
        );


        // Recipients
        $mail->setFrom('notificaciones.weberp@gmail.com', $name);
        $mail->addReplyTo($email, $name);

        $mail->addAddress('notificaciones.weberp@gmail.com', 'notificaciones.weberp@gmail.com');

        $mail->Subject = $subject;

        $mail->CharSet = PHPMailer::CHARSET_UTF8;
        $mail->msgHTML('test msgHTML');

        //Replace the plain text body with one created manually
        $mail->AltBody = 'This is a plain-text message body';


        if (!$mail->send()) {
            $output = json_encode(array('type' => 'error', 'text' => '<b>' . 'Carlos' . '</b> is invalid.'));
            $output = json_encode(array('type' => 'error', 'text' => 'Server error. Please mail vincy@phppot.com'));
        } else {
            $output = json_encode(array('type' => 'message', 'text' => 'Thank you, I will get back to you shortly.'));
        }
        var_dump($output);
    }

    private function corregirCorreos()
    {
        $sql = new Fw_Ds_Select();

        $sql->select()
            ->from(['peb' => 'ws_persona_bakcup'])
            ->where('peb.prs_email_3 is not :nulo', array('nulo' => null), true);

        $sql->prepare();

        $rs = $sql->fetchAll();

        foreach ($rs as $key => $persona) {
            $tblPersona = new Personas_Ds_Persona();
            $tblPersona->update(['prs_email_3' => $persona['prs_email_3']], ['conditions' => 'prs_doi_numero = ?', 'bind' => [$persona['prs_doi_numero']]]);
        }

        var_dump($rs);
    }

    private function testCorreo()
    {
        $mailer = new Fw_Fe_Svc_Mailer();

        $mailer->setAddress([[
            'email' => 'carlos@hostper.com',
            'alias' => 'Carlos Rivera Franco',
        ]]);

        $mailer->setSubject('Testeando notificaciones yahoo');
        $mailer->setBodyHtml('Testeando envío de correo');

        $mailer->sendMail();

        echo '<pre>';
        $mailer->getDebug();
        echo '</pre>';
        exit();
    }

    private function testsexo()
    {
        $empresas = [
            19 => 'PLMSG',
            20 => 'PLPFZ',
            31 => 'PLPSW',
            31 => 'PLPSWAKA',
            42 => 'PLMARCAMPO',
            43 => 'PLPFM',
        ];

        $tblPersona = new Personas_Ds_Persona();
        $tblPersonaEmpresa = new Personas_Ds_PersonaEmpresa();
        $tblEmpresaArea = new Empresas_Ds_EmpresaArea();
        $tblEmpresaCargo = new Empresas_Ds_EmpresaCargo();
        $tblEmpresaTipoTrabajador = new Empresas_Ds_EmpresaTipoTrabajador();
        $tblPersonaLocalidad = new Personas_Ds_PersonaLocalidad();

        echo '<pre>';
        foreach ($empresas as $keyEmpresa => $empresa) {
            $trabajadores = (new Fw_Ds_MsSqlPivot())->mainGetAll('_MAIN_FETCH_ALL', $empresa, 'TRABAJADORES');
            foreach ($trabajadores as $trabajador) {
                if ($trabajador['DOCIDEN'] == '45620849') {
                    //var_dump($trabajador);
                    $sexo = ($trabajador['SEXO'] == 0) ? 2 : 1;
                    echo "Sexo $sexo";
                }
            }
        }
        echo '</pre>';
    }

    private function syncProduccion()
    {
        $serverConfig = array(
            "host"     => "172.16.1.6",
            "username" => "remotecbr",
            "password" => "qB1}qV0*zX9#iR2!",
            "dbname"   => "erpproduccion",
            "options" => array(
                PDO::MYSQL_ATTR_INIT_COMMAND => 'SET NAMES utf8'
            )
        );
        $dbp = new \Phalcon\Db\Adapter\Pdo\Mysql($serverConfig);
        $GLOBALS["db"] = $dbp;

        $sql = new Fw_Ds_Select();

        $sql->select()
            ->from(['pe' => 'ws_persona'])
            ->where('pe.prs_id = 1', [], true);

        $sql->prepare();

        $rs = $sql->fetchAll();

        var_dump($rs);
    }

    private function tiempoConsultaStarsoft()
    {
        $empresas = [
            19 => 'PLMSG',
            20 => 'PLPFZ',
            //31 => 'PLPSW', //No hay info aquí
            31 => 'PLPSWAKA',
            42 => 'PLMARCAMPO',
            43 => 'PLPFM',
        ];
        $tblPersona = new Personas_Ds_Persona();


        /* $tblPersonaEmpresa = new Personas_Ds_PersonaEmpresa();
        $tblEmpresaArea = new Empresas_Ds_EmpresaArea();
        $tblEmpresaCargo = new Empresas_Ds_EmpresaCargo();
        $tblEmpresaTipoTrabajador = new Empresas_Ds_EmpresaTipoTrabajador();
        $tblPersonaLocalidad = new Personas_Ds_PersonaLocalidad(); */

        //$start_time = microtime(true);
        $time = [];
        $time[0] = microtime(true);
        foreach ($empresas as $keyEmpresa => $empresa) {
            $trabajadores = (new Fw_Ds_MsSqlPivot())->mainGetAll('_MAIN_FETCH_ALL', $empresa, 'TRABAJADORES');
            //echo $empresa . ': ' . count($trabajadores) . '<br>';
            foreach ($trabajadores as $key => $trabajador) {
                $tipoDocumento = (array) (new R())->get(TBL_TIPO_DOCUMENTO_IDENTIDAD, 'tdi_codigo', $trabajador['TIPDOC']);
                $rsPersona = $tblPersona->getRow([
                    'prs_doi_id'        => $tipoDocumento['tdi_id'],
                    'prs_doi_numero'    => $trabajador['DOCIDEN'],
                ]);
                $idPersona = $rsPersona['prs_id'];
                $sexo = ($trabajador['SEXO'] == 0) ? 2 : 1;
                $estadoCivil = [
                    //Starsoft => ERP
                    0 => 1, //Soltero
                    1 => 2, //Casado
                    2 => 5, //Conviviente
                    3 => 4, //Divorciado
                    4 => 3, //Viudo
                ];

                if ($trabajador['SITUACIÓN'] == 0 || $trabajador['SITUACIÓN'] == 1) {
                    $estado = ID_PERSONA_ESTADO_ACTIVO;
                } elseif ($trabajador['SITUACIÓN'] == 2 || $trabajador['SITUACIÓN'] == 3) {
                    $estado = ID_PERSONA_ESTADO_DE_BAJA;
                } else {
                    $estado = ID_PERSONA_ESTADO_BLOQUEADO;
                }

                if ($rsPersona === false) {
                    $fechaRegistro = new DateTime();
                    $dataPersona = [
                        'prs_codigo_unico'      => $tblPersona->generarCodigoUnicoPersona(),
                        'prs_nombres'           => trim(bmgIsoToUtf($trabajador['NOMBRE'])),
                        'prs_apellido_paterno'  => trim(bmgIsoToUtf($trabajador['APEPAT'])),
                        'prs_apellido_materno'  => trim(bmgIsoToUtf($trabajador['APEMAT'])),
                        'prs_gro_id'            => $sexo,
                        'prs_doi_id'            => $tipoDocumento['tdi_id'],
                        'prs_doi_numero'        => $trabajador['DOCIDEN'],
                        'prs_fecha_nacimiento'  => $trabajador['FECHANAC'],
                        'prs_stc_id'            => $estadoCivil[$trabajador['ESTADOCIVIL']],
                        'prs_email_1'           => trim(bmgIsoToUtf($trabajador['EMAIL'])),
                        'prs_telefono_1'        => $trabajador['TELEFONO'],
                        'prs_fecha_registro'    => $fechaRegistro->format('Y-m-d'),
                        'prs_hora_registro'     => $fechaRegistro->format('H:i:s'),
                        'prs_estado'            => $estado,
                        'prs_situacion'         => $trabajador['SITUACIÓN'],
                    ];
                    $idPersona = $tblPersona->insert($dataPersona);
                } else {
                    $dataPersona = [
                        'prs_nombres'           => trim(bmgIsoToUtf($trabajador['NOMBRE'])),
                        'prs_apellido_paterno'  => trim(bmgIsoToUtf($trabajador['APEPAT'])),
                        'prs_apellido_materno'  => trim(bmgIsoToUtf($trabajador['APEMAT'])),
                        'prs_gro_id'            => $sexo,
                        'prs_fecha_nacimiento'  => $trabajador['FECHANAC'],
                        'prs_stc_id'            => $estadoCivil[$trabajador['ESTADOCIVIL']],
                        'prs_email_1'           => trim(bmgIsoToUtf($trabajador['EMAIL'])),
                        'prs_telefono_1'        => $trabajador['TELEFONO'],
                        'prs_estado'            => $estado,
                        'prs_situacion'         => $trabajador['SITUACIÓN'],
                    ];

                    $tblPersona->update($dataPersona, ['conditions' => 'prs_id = ?', 'bind' => [$idPersona]]);
                }
            }

            //$time[$keyEmpresa] = microtime(true);
            $time[] = microtime(true);
        }

        $timeEmpresa = [];
        foreach ($time as $key => $value) {
            if ($key > 0) {
                //$time[$key] = (int) $value / 60 / 60;
                $timeEmpresa[$key] = $time[$key] - $time[$key - 1];
            }
        }

        foreach ($timeEmpresa as $key => $value) {

            /* $hours = (int) ($value / 60 / 60);
            $minutes = (int) ($value / 60) - $hours * 60;
            $seconds = (int) $value - $hours * 60 * 60 - $minutes * 60;
            echo "Tiempo empleado para cargar esta pagina: <strong>" . $hours . ' horas, ' . $minutes . ' minutos y ' . $seconds . ' segundos.</strong>'; */

            $timeEmpresa[$key] = date("H:i:s", $value);
        }

        $timeEmpresaNombre = [];
        $timeEmpresaNombre['PLMSG'] = $timeEmpresa[1];
        $timeEmpresaNombre['PLPFZ'] = $timeEmpresa[2];
        $timeEmpresaNombre['PLPSWAKA'] = $timeEmpresa[3];
        $timeEmpresaNombre['PLMARCAMPO'] = $timeEmpresa[4];
        $timeEmpresaNombre['PLPFM'] = $timeEmpresa[5];

        echo '<pre>';
        var_dump($time);
        var_dump($timeEmpresaNombre);
        echo '</pre>';
    }

    private function getCodigo()
    {
        header('Content-Type: application/json');

        $codigo = '1784625573';
        $idPersona = '15511';
        $tipoAsistencia = '1';
        $keyLocalidad = '20227dfb-0e24-4864-ada3-63759ff2216b';

        $tblUsuario = new Main_Ds_Usuario();
        $tblUsuario->autoLogin();

        $tblTarjetaAsistencia = new Main_Ds_TarjetaAsistencia();

        $rsTarjetaAsistencia = $tblTarjetaAsistencia->getTarjetaAsistencia($codigo);

        $status = 1;

        if ($rsTarjetaAsistencia) {
            if ($rsTarjetaAsistencia['taa_eliminado'] == 1) {
                $error = 'El código fue eliminado';
            } else {
                if ($rsTarjetaAsistencia['taa_estado'] == 1) {
                    if ($rsTarjetaAsistencia['taa_disponible'] == 0 && $tipoAsistencia == 1) //cuando no esta en uso
                    {
                        $tblPersonaTarjetaAsistencia = new Main_Ds_PersonaTarjetaAsistencia();

                        if (!$tblPersonaTarjetaAsistencia->verificarCodigo($rsTarjetaAsistencia['taa_codigo'])) //verificar que aun no este en uso en la tabla temporal
                        {
                            $tblPersona = new Main_Ds_Persona();

                            $rsPersona = $tblPersona->getPersonaIdToDni($idPersona, 2);

                            if ($rsPersona !== FALSE) // solo verifico que devuelva el array por que previamente ya se valido para llegar a este punto
                            {
                                $rsPersona['key_localidad'] = $keyLocalidad;

                                /** */
                                $tblLocalidad = new Main_Ds_Localidad();
                                $tblLocalidadAcceso = new Main_Ds_LocalidadAcceso();

                                $rsLocalidadAcceso = $tblLocalidadAcceso->getRow(['loa_key' => $keyLocalidad, 'loa_estado' => 1]);
                                $rsLocalidad = $tblLocalidad->getRow(['loc_id' => $rsLocalidadAcceso['loa_loc_id']]);

                                $rsPersona['localidad_id'] = $rsLocalidad['loc_id'];
                                /*****/

                                $tblPersonaAsistencia = new Main_Ds_PersonaAsistencia();

                                $idAsistencia = $tblPersonaAsistencia->registrarIngresoAsistencia($rsPersona, $rsTarjetaAsistencia);

                                if ($idAsistencia !== FALSE) {
                                    $status = 2;

                                    $rsPersonaAsistencia = $tblPersonaAsistencia->getRow(['pra_id' => $idAsistencia]);
                                } else {
                                    $error = 'No se ha podido registrar su acceso';
                                }
                            }
                        } else {
                            $error = 'El código aún esta en uso';
                        }
                    } else {
                        $error = 'El código esta en uso';
                    }
                } else {
                    $error = 'El código esta bloqueado o dado de baja';
                }
            }
        } else {
            $error = 'El codigo no existe';
        }

        $response = ['status' => $status, 'error' => $error];

        echo json_encode($response);

        exit();
    }

    private function getPersona()
    {
        header('Content-Type: application/json');

        $dniPersona = '47694836';
        $tipoAsistencia = '1';
        $contenidoComision = '';
        $keyLocalidad = '64470b90-1eb1-4e1d-83ae-c1920dcba78b';

        $tblUsuario = new Main_Ds_Usuario();

        $dsRegistry = new Fw_Ds_Registry();

        //$valorValidacion = $dsRegistry->getCampoValidacionAsistenciaEmpleado();
        $valorValidacion = 'CODIGO';

        $tblPersona = new Main_Ds_Persona();

        $rsPersonaTmp = $tblPersona->getPersonaIdToDni($dniPersona);

        $tblEmpresaTipoTrabajador = new Main_Ds_EmpresaTipoTrabajador();
        $idsTipoTrabajadorObrero = $tblEmpresaTipoTrabajador->getIdTipoTrabajadorObrero();

        if ($rsPersonaTmp !== false) {
            $rsPersonaTmp['persona_tipo_trabajador_id'] = 122;
            if (!in_array($rsPersonaTmp['persona_tipo_trabajador_id'], $idsTipoTrabajadorObrero)) {
                $rsPersona = $tblPersona->getPersonaIdToDni($dniPersona, 1, $valorValidacion);
            } else {
                $rsPersona = $rsPersonaTmp;
            }
        }

        $status = 1;

        if ($rsPersona !== false) {
            $rsPersona['key_localidad'] = '64470b90-1eb1-4e1d-83ae-c1920dcba78b';

            $tblLocalidad = new Main_Ds_Localidad();
            $tblLocalidadAcceso = new Main_Ds_LocalidadAcceso();

            $rsLocalidadAcceso = $tblLocalidadAcceso->getRow(['loa_key' => $keyLocalidad, 'loa_estado' => 1]);
            $rsLocalidadAcceso['loa_loc_id'] = 3;
            $rsLocalidad = $tblLocalidad->getRow(['loc_id' => $rsLocalidadAcceso['loa_loc_id']]);

            $rsPersona['localidad_id'] = $rsLocalidad['loc_id'] = 3;

            $rsPersona['persona_ficha_html'] = (new Main_Fe_Wgt_FichaPersona())->render($rsPersona);

            if ($rsPersona['persona_estado'] == 1) { //activo
                if ($tipoAsistencia == 3 || $tipoAsistencia == 4 || $tipoAsistencia == 5 || $tipoAsistencia == 6) {
                    if ($rsPersona['persona_ingreso'] == 1) { //el personal Si esta en planta y es ingreso
                        $tblPersonaTarjetaAsistencia = new Main_Ds_PersonaTarjetaAsistencia();

                        if ($valorValidacion == 'CODIGO') {
                            $campoNombre = 'pta_prs_codigo_unico';
                        } else {
                            $campoNombre = 'pta_prs_doi_numero';
                        }

                        $datosConsulta = [$campoNombre => $dniPersona];

                        $rsPersonaTarjetaAsistencia = $tblPersonaTarjetaAsistencia->getRow($datosConsulta);

                        if ($rsPersonaTarjetaAsistencia !== false) {
                            if ($rsPersonaTarjetaAsistencia['pta_taa_codigo'] == '') { //cuando esta vacio el codigo esta vacio o nulo
                                $fechaActual = new DateTime();

                                $tblPersonaAsistencia = new Main_Ds_PersonaAsistencia();

                                $rsPersonaAsistencia = $tblPersonaAsistencia->getRow(['pra_id' => $rsPersonaTarjetaAsistencia['pta_pra_id'], 'pra_fecha_registro' => $fechaActual->format('Y-m-d')]);

                                if ($rsPersonaAsistencia !== FALSE) {
                                    if ($tipoAsistencia == 3) { // cuando es Inicio de Almuerzo
                                        if ($rsPersonaAsistencia['pra_hora_refrigerio_inicio'] == '') { //no han registrado aun un inicio de almuerzo
                                            $tblPersonaAsistencia->registrarAlmuerzo($rsPersonaAsistencia['pra_id'], 1);

                                            $status = 2;
                                        } else {
                                            $error = 'No puede registar nuevamente su inicio de Almuerzo';
                                        }
                                    } elseif ($tipoAsistencia == 4) { //cuando es fin del Almuerzo
                                        if ($rsPersonaAsistencia['pra_hora_refrigerio_inicio'] != '') {
                                            if ($rsPersonaAsistencia['pra_hora_refrigerio_fin'] == '') {
                                                $tblPersonaAsistencia->registrarAlmuerzo($rsPersonaAsistencia['pra_id'], 2);

                                                $status = 2;
                                            } else {
                                                $error = 'No puedes registrar nuevamente el final del Almuerzo.';
                                            }
                                        } else {
                                            $error = 'No puedes registrar fin de Almuerzo sin antes iniciarlo.';
                                        }
                                    } elseif ($tipoAsistencia == 5) { //cuando es inicio de comisión
                                        if ($contenidoComision != '') {
                                            $tblPersonaAsistenciaComision = new Main_Ds_PersonaAsistenciaComision();

                                            if (!$tblPersonaAsistenciaComision->existeComisionDeInicio($rsPersonaAsistencia['pra_id'])) {
                                                $tblPersonaAsistenciaComision->registrarInicioDeComision($rsPersonaAsistencia['pra_id'], $rsPersonaAsistencia['pra_prs_id'], $contenidoComision);

                                                $status = 2;
                                            } else {
                                                $error = 'No puedes registrar nuevamente un inicio de salida de comisión sin antes cerrar el que esta activo';
                                            }
                                        } else {
                                            $error = 'No esta definido el motivo de la salida';
                                        }
                                    } elseif ($tipoAsistencia == 6) { //cuando es fin de comisión
                                        $tblPersonaAsistenciaComision = new Main_Ds_PersonaAsistenciaComision();

                                        if ($tblPersonaAsistenciaComision->existeComisionDeInicio($rsPersonaAsistencia['pra_id'])) {
                                            if ($tblPersonaAsistenciaComision->registrarFinDeComision($rsPersonaAsistencia['pra_id'])) {
                                                $status = 2;
                                            } else {
                                                $error = 'No se ha podido registrar el fin de su salida de comisión, intentalo nuevamente';
                                            }
                                        } else {
                                            $error = 'No puedes registrar el fin de una salida de comisión, por que no existe un inicio.';
                                        }
                                    } else {
                                        $error = 'Error interno de registro. Comunicar al administrador.';
                                    }
                                } else {
                                    $error = 'No hay registro de ingreso en la fecha actual.';
                                }
                            } else {
                                $error = 'Solo personal empleado puede registrar su hora de almuerzo.';
                            }
                        } else {
                            $error = 'No existe un registro de ingreso.';
                        }
                    } else {
                        $error = 'No tiene un registro de INGRESO';
                    }
                } else {
                    if ($rsPersona['persona_ingreso'] == 0 && $tipoAsistencia == 1) { //el personal NO esta en planta y es ingreso
                        $tblPersonaTarjetaAsistencia = new Main_Ds_PersonaTarjetaAsistencia();

                        if (in_array($rsPersona['persona_tipo_trabajador_id'], $idsTipoTrabajadorObrero)) { //cuando es personal obrero
                            if (!$tblPersonaTarjetaAsistencia->verificarDni($rsPersona['persona_dni'])) { //verificar que aun no este en uso en la tabla temporal
                                $status = 2;
                            } else {
                                $error = 'Aún figura el registro como INGRESO';
                            }
                        } else {
                            if ($valorValidacion == 'CODIGO') {
                                $valorVerificacion = $rsPersona['persona_codigo'];
                            } else {
                                $valorVerificacion = $rsPersona['persona_dni'];
                            }

                            if (!$tblPersonaTarjetaAsistencia->verificarDni($valorVerificacion)) { //verificar que aun no este en uso en la tabla temporal
                                $tblPersonaAsistencia = new Main_Ds_PersonaAsistencia();

                                if (!$tblPersonaAsistencia->existeRegistroHoy($rsPersona['persona_id'])) { // solo se regista un ingreso y una salida //Se da paso que las multiples marcaciones en día y noche
                                    $idAsistencia = $tblPersonaAsistencia->registrarIngresoAsistencia($rsPersona);

                                    if ($idAsistencia !== FALSE) {
                                        $status = 2;

                                        $rsPersonaAsistencia = $tblPersonaAsistencia->getRow(['pra_id' => $idAsistencia]);
                                    } else {
                                        $error = 'No se ha podido registrar su acceso';
                                    }
                                } else {
                                    $error = 'Ups! Ya tiene un registro de inicio y salida el día de hoy.';
                                }
                            } else {
                                $error = 'Aún figura el registro como INGRESO';
                            }
                        }
                    } else {
                        $error = 'YA tiene un registro de INGRESO';
                    }
                }
            } else {
                $error = 'La Persona no puede ingresar, Consultar con Recursos Humanos';
            }
        } else {
            $error = 'El DNI/CODIGO no existe';
        }

        $response = ['status' => $status, 'data' => $rsPersona, 'error' => $error];

        echo json_encode($response);
    }
    private function corregirasistencia()
    {
        $sql = new Fw_Ds_Select();

        $sql->select()
            ->from(['pe' => 'ws_persona'])
            ->joinInner(['pem' => 'ws_persona_ws_empresa'], 'prs_id=phe_prs_id')
            ->where('pe.prs_invisible = 0', [], true)
            ->where('pem.phe_emp_id = 42', [], true)
            ->where('pem.phe_principal = 1', [], true)
            ->where('pem.phe_estado = 1', [], true);

        $sql->prepare();

        $rs = $sql->fetchAll();
        $dni = '';
        $codigo = '';
        foreach ($rs as $key => $value) {
            if ($value['prs_ingreso'] == 0) { //no están en la empresa ahorita mismo
                $sql = new Fw_Ds_Select();

                $sql->select()
                    ->from(['pea' => 'ws_persona_asistencia'])
                    ->where('pea.pra_prs_doi_numero = :numero', ['numero' => $value['prs_doi_numero']], true)
                    ->order('pra_id desc')
                    ->limit(0, 1);

                $sql->prepare();

                $asistencia = $sql->fetchRow();

                if ($asistencia !== false) {
                    if ($asistencia['pra_tipo'] == 2) { //marcó salida
                        //echo 'ok';
                    } else {
                        $dni .= '\'' . $value['prs_doi_numero'] . '\',';
                        $codigo .= $value['prs_codigo_unico'] . ',';
                        echo 'Código: ' . $value['prs_codigo_unico'] . ', DNI: ' . $value['prs_doi_numero'] . ' Error: cambiar prs_ingreso a 1 y marcar salida para corregir<br>';
                    }
                } else {
                    //echo 'no tiene asistencia';
                }

                /* echo "<pre>";
                var_dump($asistencia);
                echo "</pre>";
                exit(); */
            } elseif ($value['prs_ingreso'] == 1) { //está en la empresa
                $sql = new Fw_Ds_Select();

                $sql->select()
                    ->from(['pea' => 'ws_persona_asistencia'])
                    ->where('pea.pra_prs_doi_numero = :numero', ['numero' => $value['prs_doi_numero']], true)
                    ->order('pra_id desc')
                    ->limit(0, 1);

                $sql->prepare();

                $asistencia = $sql->fetchRow();

                if ($asistencia !== false) {
                    if ($asistencia['pra_tipo'] == 2) { //tiene salida, y no marcó entrada
                        $dni .= '\'' . $value['prs_doi_numero'] . '\',';
                        $codigo .= $value['prs_codigo_unico'] . ',';
                        echo 'Código: ' . $value['prs_codigo_unico'] . ', DNI: ' . $value['prs_doi_numero'] . ' Error: cambiar prs_ingreso a 0.<br>';
                    } else {
                        /* echo 'ok'; */
                    }
                } else {
                    //echo 'no tiene asistencia';
                }
            }
        }

        /* $count = [];
        foreach ($rs as $key => $value) {
            $count[$value['prs_doi_numero']] = 0;
        }
        foreach ($rs as $key => $value) {
            $count[$value['prs_doi_numero']]++;
        } */
        echo $dni;
        echo '<br>';
        echo $codigo;
        echo "<pre>";
        //var_dump($sql->fetchAll());
        echo "</pre>";
    }

    private function syncPlanillaStarsoft()
    {
        $empresas = [
            19 => 'PLMSG',
            20 => 'PLPFZ',
            31 => 'PLPSWAKA',
            42 => 'PLMARCAMPO',
            43 => 'PLPFM',
        ];

        $tblPersona = new Personas_Ds_Persona();
        $tblPersonaEmpresa = new Personas_Ds_PersonaEmpresa();
        $tblEmpresaArea = new Empresas_Ds_EmpresaArea();
        $tblEmpresaCargo = new Empresas_Ds_EmpresaCargo();
        $tblEmpresaTipoTrabajador = new Empresas_Ds_EmpresaTipoTrabajador();
        $tblPersonaLocalidad = new Personas_Ds_PersonaLocalidad();

        foreach ($empresas as $keyEmpresa => $empresa) {
            $trabajadores = (new Fw_Ds_MsSqlPivot())->mainGetAll('_MAIN_FETCH_ALL', $empresa, 'TRABAJADORES');
            var_dump("Empresa: $empresa");
            foreach ($trabajadores as $keyTrabajador => $trabajador) {
                if (trim($trabajador['DOCIDEN']) != '') {
                    $tipoDocumento = (array) (new R())->get(TBL_TIPO_DOCUMENTO_IDENTIDAD, 'tdi_codigo', $trabajador['TIPDOC']);
                    $rsPersona = $tblPersona->getRow([
                        'prs_doi_id'        => $tipoDocumento['tdi_id'],
                        'prs_doi_numero'    => $trabajador['DOCIDEN'],
                        'prs_invisible'     => 0,
                    ]);
                    $sexo = ($trabajador['SEXO'] == 0) ? 2 : 1;
                    $estadoCivil = [
                        //Starsoft => ERP
                        0 => 1, //Soltero
                        1 => 2, //Casado
                        2 => 5, //Conviviente
                        3 => 4, //Divorciado
                        4 => 3, //Viudo
                    ];

                    if ($trabajador['SITUACIÓN'] == 0 || $trabajador['SITUACIÓN'] == 1) {
                        $estado = ID_PERSONA_ESTADO_ACTIVO;
                    } elseif ($trabajador['SITUACIÓN'] == 2 || $trabajador['SITUACIÓN'] == 3) {
                        $estado = ID_PERSONA_ESTADO_DE_BAJA;
                    } else {
                        $estado = ID_PERSONA_ESTADO_BLOQUEADO;
                    }

                    if ($rsPersona === false) {
                        $fechaRegistro = new DateTime();
                        $dataPersona = [
                            'prs_codigo_unico'      => $tblPersona->generarCodigoUnicoPersona(),
                            'prs_nombres'           => trim(bmgIsoToUtf($trabajador['NOMBRE'])),
                            'prs_apellido_paterno'  => trim(bmgIsoToUtf($trabajador['APEPAT'])),
                            'prs_apellido_materno'  => trim(bmgIsoToUtf($trabajador['APEMAT'])),
                            'prs_gro_id'            => $sexo,
                            'prs_doi_id'            => $tipoDocumento['tdi_id'],
                            'prs_doi_numero'        => $trabajador['DOCIDEN'],
                            'prs_fecha_nacimiento'  => $trabajador['FECHANAC'],
                            'prs_stc_id'            => $estadoCivil[$trabajador['ESTADOCIVIL']],
                            'prs_email_1'           => trim(bmgIsoToUtf($trabajador['EMAIL'])),
                            'prs_telefono_1'        => $trabajador['TELEFONO'],
                            'prs_fecha_registro'    => $fechaRegistro->format('Y-m-d'),
                            'prs_hora_registro'     => $fechaRegistro->format('H:i:s'),
                            'prs_estado'            => $estado,
                            'prs_situacion'         => $trabajador['SITUACIÓN'],
                        ];
                        $idPersona = $tblPersona->insert($dataPersona);
                    } else {
                        $idPersona = $rsPersona['prs_id'];
                        $dataPersona = [
                            'prs_nombres'           => trim(bmgIsoToUtf($trabajador['NOMBRE'])),
                            'prs_apellido_paterno'  => trim(bmgIsoToUtf($trabajador['APEPAT'])),
                            'prs_apellido_materno'  => trim(bmgIsoToUtf($trabajador['APEMAT'])),
                            'prs_gro_id'            => $sexo,
                            'prs_fecha_nacimiento'  => $trabajador['FECHANAC'],
                            'prs_stc_id'            => $estadoCivil[$trabajador['ESTADOCIVIL']],
                            'prs_email_1'           => trim(bmgIsoToUtf($trabajador['EMAIL'])),
                            'prs_telefono_1'        => $trabajador['TELEFONO'],
                            'prs_estado'            => $estado,
                            'prs_situacion'         => $trabajador['SITUACIÓN'],
                        ];
                        $tblPersona->update($dataPersona, ['conditions' => 'prs_id = ?', 'bind' => [$idPersona]]);
                    }

                    $rsPersonaEmpresa = $tblPersonaEmpresa->getRow([
                        'phe_prs_id' => $idPersona,
                        'phe_emp_id' => $keyEmpresa,
                        'phe_estado' => 1,
                    ]);
                    $rsEmpresaArea = $tblEmpresaArea->getRow([
                        'ema_codigo' => $trabajador['AREA'],
                        'ema_emp_id' => $keyEmpresa,
                        'ema_estado' => 1,
                    ]);
                    $rsEmpresaCargo = $tblEmpresaCargo->getRow([
                        'emc_codigo' => $trabajador['COD_CARGO'],
                        'emc_emp_id' => $keyEmpresa,
                        'emc_estado' => 1,
                    ]);
                    $rsEmpresaTipoTrabajador = $tblEmpresaTipoTrabajador->getRow([
                        'etr_codigo' => $trabajador['TIPOTRAB'],
                        'etr_emp_id' => $keyEmpresa,
                        'etr_estado' => 1,
                    ]);

                    $tblPersonaEmpresa->update([
                        'phe_ema_id' => null,
                        'phe_emc_id' => null,
                        'phe_etr_id' => null,
                        'phe_principal' => 0,
                    ], ['conditions' => 'phe_prs_id = ?', 'bind' => [$idPersona]]);

                    if ($rsPersonaEmpresa === false) {
                        $tblPersonaEmpresa->insert([
                            'phe_prs_id'    => $idPersona,
                            'phe_emp_id'    => $keyEmpresa,
                            'phe_ema_id'    => $rsEmpresaArea['ema_id'],
                            'phe_emc_id'    => $rsEmpresaCargo['emc_id'],
                            'phe_etr_id'    => $rsEmpresaTipoTrabajador['etr_id'],
                            'phe_estado'    => 1,
                            'phe_principal' => 1,
                        ]);
                    } else {
                        $tblPersonaEmpresa->update([
                            'phe_ema_id'    => $rsEmpresaArea['ema_id'],
                            'phe_emc_id'    => $rsEmpresaCargo['emc_id'],
                            'phe_etr_id'    => $rsEmpresaTipoTrabajador['etr_id'],
                            'phe_principal' => 1,
                            'phe_estado'    => 1,
                        ], ['conditions' => 'phe_id = ?', 'bind' => [$rsPersonaEmpresa['phe_id']]]);
                    }

                    if ($keyEmpresa == 42) { //MCP sí hay forma de identificar la localidad en TIPOCUENTATRAB
                        $localidad = ID_LOCALIDAD_LIMA;
                        if (trim($trabajador['TIPCTAX']) != '') {
                            if (in_array($trabajador['TIPCTAX'], [1])) {
                                $localidad = ID_LOCALIDAD_LIMA;
                            } elseif (in_array($trabajador['TIPCTAX'], [2, 3, 6])) {
                                $localidad = ID_LOCALIDAD_PAITA;
                            } elseif (in_array($trabajador['TIPCTAX'], [4, 5, 7])) {
                                $localidad = ID_LOCALIDAD_SULLANA;
                            }
                            $rsPersonaLocalidad = $tblPersonaLocalidad->getRow([
                                'prl_prs_id'    => $idPersona,
                                'prl_estado'    => 1,
                                'prl_presente'  => 1,
                                'prl_loc_id'    => $localidad,
                            ]);
                        } else {
                            $rsPersonaLocalidad = $tblPersonaLocalidad->getRow([
                                'prl_prs_id'    => $idPersona,
                                'prl_estado'    => 1,
                                'prl_presente'  => 1,
                            ]);
                        }

                        $tblPersonaLocalidad->update([
                            'prl_estado'    => 2,
                            'prl_presente'  => 0,
                        ], ['conditions' => 'prl_prs_id = ?', 'bind' => [$idPersona]]);

                        if ($rsPersonaLocalidad !== false) {
                            $tblPersonaLocalidad->update([
                                'prl_estado'    => 1,
                                'prl_presente'  => 1,
                            ], ['conditions' => 'prl_id = ?', 'bind' => [$rsPersonaLocalidad['prl_id']]]);
                        } else {
                            $tblPersonaLocalidad->insert([
                                'prl_prs_id'    => $idPersona,
                                'prl_loc_id'    => $localidad,
                                'prl_estado'    => 1,
                                'prl_presente'  => 1,
                            ]);
                        }
                    } else {
                        $rsPersonaLocalidad = $tblPersonaLocalidad->getRow([
                            'prl_prs_id'    => $idPersona,
                            'prl_estado'    => 1,
                            'prl_presente'  => 1,
                        ]);
                        if ($rsPersonaLocalidad === false) {
                            $rsPersonaLocalidad = $tblPersonaLocalidad->getRow([
                                'prl_prs_id' => $idPersona,
                                'prl_loc_id' => ID_LOCALIDAD_LIMA,
                            ]);
                            if ($rsPersonaLocalidad !== false) {
                                $tblPersonaLocalidad->update([
                                    'prl_estado'    => 1,
                                    'prl_presente'  => 1,
                                ], ['conditions' => 'prl_id = ?', 'bind' => [$rsPersonaLocalidad['prl_id']]]);
                            } else {
                                $tblPersonaLocalidad->insert([
                                    'prl_prs_id'    => $idPersona,
                                    'prl_loc_id'    => ID_LOCALIDAD_LIMA,
                                    'prl_estado'    => 1,
                                    'prl_presente'  => 1,
                                ]);
                            }
                        }
                    }

                    $tblPersona->update([
                        'prs_sync_starsoft' => 1,
                    ], ['conditions' => 'prs_id = ?', 'bind' => [$idPersona]]);
                } else {
                    var_dump('Error(Empresa: ' . $empresa . ', CODTRAB: ' . $trabajador['CODTRAB']);
                }
            }
            var_dump('N° trabajadores: ' . count($trabajadores));
        }

        $tblPersona->update([
            'prs_estado' => ID_PERSONA_ESTADO_BLOQUEADO,
        ], ['conditions' => 'prs_sync_starsoft != ?', 'bind' => [1]]);

        var_dump('Se bloquearon los usuarios que no figuran en el Starsoft');

        $tblPersona->update([
            'prs_sync_starsoft' => 0,
        ], ['conditions' => 'prs_id is not ?', 'bind' => [null]]);
    }

    //ws_empresa_tipo_trabajador
    private function testtrabajo()
    {
        $sql = new Fw_Ds_Select();

        $sql->select()
            ->from(['etp' => 'ws_empresa_tipo_trabajador'], ['ids' => 'group_concat(etp.etr_id)'])
            ->where('etp.etr_codigo = :codigo', ['codigo' => 20], true)
            ->where('etp.etr_descripcion like :descripcion', ['descripcion' => '%obrero%'], true)
            ->where('etp.etr_estado = :estado', ['estado' => 1], true);

        $sql->group('etr_codigo');

        $sql->prepare();

        $array1 = explode(',', $sql->fetchRow()['ids']);

        $sql = new Fw_Ds_Select();

        $sql->select()
            ->from(['etp' => 'ws_empresa_tipo_trabajador'], ['ids' => 'group_concat(etp.etr_id)'])
            ->where('etp.etr_codigo in (64, 76)', [], false)
            ->where('etp.etr_emp_id = :farms', ['farms' => 43], true)
            ->where('etp.etr_estado = :estado', ['estado' => 1], true);

        $sql->group('etr_emp_id');

        $sql->prepare();

        $array2 = explode(',', $sql->fetchRow()['ids']);

        var_dump(array_merge($array1, $array2));
    }

    private function testAsistencia()
    {


        //var_dump($_POST); exit();
        $dniPersona = '71247695';
        $tipoAsistencia = 1;
        $contenidoComision = '';
        $keyLocalidad = '64470b90-1eb1-4e1d-83ae-c1920dcba78b';

        //$tblUsuario = new Main_Ds_Usuario();

        $dsRegistry = new Fw_Ds_RegistrySandbox();

        $valorValidacion = $dsRegistry->getCampoValidacionAsistenciaEmpleado();

        $tblPersona = new Main_Ds_PersonaSandbox();

        $rsPersonaTmp = $tblPersona->getPersonaIdToDni($dniPersona);


        if ($rsPersonaTmp !== FALSE) {


            if (
                $rsPersonaTmp['persona_tipo_trabajador_id'] != 2 &&
                $rsPersonaTmp['persona_tipo_trabajador_id'] != 39 &&
                $rsPersonaTmp['persona_tipo_trabajador_id'] != 67 &&
                $rsPersonaTmp['persona_tipo_trabajador_id'] != 95 &&
                $rsPersonaTmp['persona_tipo_trabajador_id'] != 122 &&
                $rsPersonaTmp['persona_tipo_trabajador_id'] != 150
            ) {
                $rsPersona = $tblPersona->getPersonaIdToDni($dniPersona, 1, $valorValidacion);
                var_dump($rsPersona);
                echo "????";
                exit();
            } else {
                $rsPersona = $rsPersonaTmp;
            }
        }

        $status = 1;



        if ($rsPersona !== FALSE) {
            $rsPersona['key_localidad'] = $keyLocalidad;

            $tblLocalidad = new Main_Ds_Localidad();
            $tblLocalidadAcceso = new Main_Ds_LocalidadAcceso();


            $rsLocalidadAcceso = $tblLocalidadAcceso->getRow(['loa_key' => $keyLocalidad, 'loa_estado' => 1]);
            $rsLocalidad = $tblLocalidad->getRow(['loc_id' => $rsLocalidadAcceso['loa_loc_id']]);

            $rsPersona['localidad_id'] = $rsLocalidad['loc_id'];

            $rsPersona['persona_ficha_html'] = Main_Fe_Wgt_FichaPersona::render($rsPersona);

            if ($rsPersona['persona_estado'] == 1) //activo
            {

                if ($tipoAsistencia == 3 || $tipoAsistencia == 4 || $tipoAsistencia == 5 || $tipoAsistencia == 6) {
                    if ($rsPersona['persona_ingreso'] == 1) //el personal Si esta en planta y es ingreso
                    {
                        $tblPersonaTarjetaAsistencia = new Main_Ds_PersonaTarjetaAsistencia();

                        if ($valorValidacion == 'CODIGO') {
                            $campoNombre = 'pta_prs_codigo_unico';
                        } else {
                            $campoNombre = 'pta_prs_doi_numero';
                        }

                        //$datosConsulta = ['pta_prs_doi_numero' => $dniPersona];
                        $datosConsulta = [$campoNombre => $dniPersona];

                        $rsPersonaTarjetaAsistencia = $tblPersonaTarjetaAsistencia->getRow($datosConsulta);

                        if ($rsPersonaTarjetaAsistencia !== FALSE) {
                            if ($rsPersonaTarjetaAsistencia['pta_taa_codigo'] == '') //cuando esta vacio el codigo esta vacio o nulo
                            {
                                $fechaActual = new DateTime();

                                $tblPersonaAsistencia = new Main_Ds_PersonaAsistencia();

                                $rsPersonaAsistencia = $tblPersonaAsistencia->getRow(['pra_id' => $rsPersonaTarjetaAsistencia['pta_pra_id'], 'pra_fecha_registro' => $fechaActual->format('Y-m-d')]);

                                if ($rsPersonaAsistencia !== FALSE) {
                                    if ($tipoAsistencia == 3) // cuando es Inicio de Almuerzo
                                    {
                                        if ($rsPersonaAsistencia['pra_hora_refrigerio_inicio'] == '') //no han registrado aun un inicio de almuerzo
                                        {
                                            $tblPersonaAsistencia->registrarAlmuerzo($rsPersonaAsistencia['pra_id'], 1);

                                            $status = 2;
                                        } else {
                                            $error = 'No puede registar nuevamente su inicio de Almuerzo';
                                        }
                                    } elseif ($tipoAsistencia == 4) //cuando es fin del Almuerzo
                                    {
                                        if ($rsPersonaAsistencia['pra_hora_refrigerio_inicio'] != '') {
                                            if ($rsPersonaAsistencia['pra_hora_refrigerio_fin'] == '') {
                                                $tblPersonaAsistencia->registrarAlmuerzo($rsPersonaAsistencia['pra_id'], 2);

                                                $status = 2;
                                            } else {
                                                $error = 'No puedes registrar nuevamente el final del Almuerzo.';
                                            }
                                        } else {
                                            $error = 'No puedes registrar fin de Almuerzo sin antes iniciarlo.';
                                        }
                                    } elseif ($tipoAsistencia == 5) //cuando es inicio de comisión
                                    {
                                        if ($contenidoComision != '') {
                                            $tblPersonaAsistenciaComision = new Main_Ds_PersonaAsistenciaComision();

                                            if (!$tblPersonaAsistenciaComision->existeComisionDeInicio($rsPersonaAsistencia['pra_id'])) {
                                                $tblPersonaAsistenciaComision->registrarInicioDeComision($rsPersonaAsistencia['pra_id'], $rsPersonaAsistencia['pra_prs_id'], $contenidoComision);

                                                $status = 2;
                                            } else {
                                                $error = 'No puedes registrar nuevamente un inicio de salida de comisión sin antes cerrar el que esta activo';
                                            }
                                        } else {
                                            $error = 'No esta definido el motivo de la salida';
                                        }
                                    } elseif ($tipoAsistencia == 6) //cuando es fin de comisión
                                    {
                                        $tblPersonaAsistenciaComision = new Main_Ds_PersonaAsistenciaComision();

                                        if ($tblPersonaAsistenciaComision->existeComisionDeInicio($rsPersonaAsistencia['pra_id'])) {
                                            if ($tblPersonaAsistenciaComision->registrarFinDeComision($rsPersonaAsistencia['pra_id'])) {
                                                $status = 2;
                                            } else {
                                                $error = 'No se ha podido registrar el fin de su salida de comisión, intentalo nuevamente';
                                            }
                                        } else {
                                            $error = 'No puedes registrar el fin de una salida de comisión, por que no existe un inicio.';
                                        }
                                    } else {
                                        $error = 'Error interno de registro. Comunicar al administrador.';
                                    }
                                } else {
                                    $error = 'No hay registro de ingreso en la fecha actual.';
                                }
                            } else {
                                $error = 'Solo personal empleado puede registrar su hora de almuerzo.';
                            }
                        } else {
                            $error = 'No existe un registro de ingreso.';
                        }
                    } else {
                        $error = 'No tiene un registro de INGRESO';
                    }
                } else {
                    if ($rsPersona['persona_ingreso'] == 0 && $tipoAsistencia == 1) //el personal NO esta en planta y es ingreso
                    {
                        $tblPersonaTarjetaAsistencia = new Main_Ds_PersonaTarjetaAsistencia();

                        if ($rsPersona['persona_tipo_trabajador_id'] == 2) //cuando es personal obrero
                        {
                            if (!$tblPersonaTarjetaAsistencia->verificarDni($rsPersona['persona_dni'])) //verificar que aun no este en uso en la tabla temporal
                            {
                                $status = 2;
                            } else {
                                $error = 'Aún figura el registro como INGRESO';
                            }
                        } else {

                            if ($valorValidacion == 'CODIGO') {
                                $valorVerificacion = $rsPersona['persona_codigo'];
                            } else {
                                $valorVerificacion = $rsPersona['persona_dni'];
                            }

                            //if(!$tblPersonaTarjetaAsistencia->verificarDni($rsPersona['persona_dni'])) //verificar que aun no este en uso en la tabla temporal
                            if (!$tblPersonaTarjetaAsistencia->verificarDni($valorVerificacion)) //verificar que aun no este en uso en la tabla temporal
                            {
                                $tblPersonaAsistencia = new Main_Ds_PersonaAsistencia();


                                if (!$tblPersonaAsistencia->existeRegistroHoy($rsPersona['persona_id'])) /// solo se regista un ingreso y una salida //Se da paso que las multiples marcaciones en día y noche
                                {
                                    $idAsistencia = $tblPersonaAsistencia->registrarIngresoAsistencia($rsPersona);

                                    if ($idAsistencia !== FALSE) {
                                        $status = 2;

                                        $rsPersonaAsistencia = $tblPersonaAsistencia->getRow(['pra_id' => $idAsistencia]);
                                    } else {
                                        $error = 'No se ha podido registrar su acceso';
                                    }
                                } else {
                                    $error = 'Ups! Ya tiene un registro de inicio y salida el día de hoy.';
                                }
                            } else {
                                $error = 'Aún figura el registro como INGRESO';
                            }
                        }


                        /*if(!$tblPersonaTarjetaAsistencia->verificarDni($rsPersona['persona_dni'])) //verificar que aun no este en uso en la tabla temporal
							{
								if($rsPersona['persona_tipo_trabajador_id'] == 2) //cuando es personal obrero
								{
									$status = 2;
								}
								else
								{
									$tblPersonaAsistencia = new Main_Ds_PersonaAsistencia();

									if(!$tblPersonaAsistencia->existeRegistroHoy($rsPersona['persona_id'])) /// solo se regista un ingreso y una salida
									{
										$idAsistencia = $tblPersonaAsistencia->registrarIngresoAsistencia($rsPersona);

										if($idAsistencia !== FALSE)
										{
											$status = 2;

											$rsPersonaAsistencia = $tblPersonaAsistencia->getRow(['pra_id' => $idAsistencia]);
										}
										else
										{
											$error = 'No se ha podido registrar su acceso';
										}
									}
									else
									{
										$error = 'Ups! Ya tiene un registro de inicio y salida el día de hoy.';
									}
								}
							}
							else
							{
								$error = 'Aún figura el registro como INGRESO';
							}*/
                    } else {
                        //verificar si esta en el mismo lugar
                        $error = 'YA tiene un registro de INGRESO';
                    }
                }
            } else {
                $error = 'La Persona no puede ingresar, Consultar con Recursos Humanos';
            }
        } else {
            $error = 'El DNI/CODIGO no existe';
        }

        $response = ['status' => $status, 'data' => $rsPersona, 'error' => $error];

        echo json_encode($response);

        exit();
    }

    private function setAreas()
    {
        $empresas = [
            19 => 'PLMSG',
            20 => 'PLPFZ',
            31 => 'PLPSW',
            31 => 'PLPSWAKA',
            42 => 'PLMARCAMPO',
            43 => 'PLPFM',
        ];
        $tblEmpresaArea = new Empresas_Ds_EmpresaArea();
        foreach ($empresas as $keyEmpresa => $empresa) {
            $areas = (new Fw_Ds_MsSqlPivot())->mainGetAll('_MAIN_FETCH_ALL', $empresa, 'AREASTRAB');
            foreach ($areas as $area) {
                $rsEmpresaArea = $tblEmpresaArea->getRow([
                    'ema_codigo' => $area['CODCCOSTO'],
                    'ema_emp_id' => $keyEmpresa,
                ]);
                if ($rsEmpresaArea === false) {
                    $tblEmpresaArea->insert([
                        'ema_codigo' => $area['CODCCOSTO'],
                        'ema_area' => trim(bmgIsoToUtf($area['NOMBRE'])),
                        'ema_emp_id' => $keyEmpresa,
                        'ema_estado' => 1,
                    ]);
                } else {
                    $tblEmpresaArea->update([
                        'ema_area' => trim(bmgIsoToUtf($area['NOMBRE'])),
                        'ema_estado' => 1,
                    ], [
                        'conditions' => 'ema_id = ?',
                        'bind' => [$rsEmpresaArea['ema_id']]
                    ]);
                }
            }
        }
    }

    private function setCargos()
    {
        $empresas = [
            19 => 'PLMSG',
            20 => 'PLPFZ',
            31 => 'PLPSW',
            31 => 'PLPSWAKA',
            42 => 'PLMARCAMPO',
            43 => 'PLPFM',
        ];
        $tblEmpresaCargo = new Empresas_Ds_EmpresaCargo();
        foreach ($empresas as $keyEmpresa => $empresa) {
            $cargos = (new Fw_Ds_MsSqlPivot())->mainGetAll('_MAIN_FETCH_ALL', $empresa, 'CARGOS');
            foreach ($cargos as $cargo) {
                $rsEmpresaCargo = $tblEmpresaCargo->getRow([
                    'emc_codigo' => $cargo['CODIGO'],
                    'emc_emp_id' => $keyEmpresa,
                ]);
                if ($rsEmpresaCargo === false) {
                    $tblEmpresaCargo->insert([
                        'emc_codigo' => $cargo['CODIGO'],
                        'emc_cargo' => trim(bmgIsoToUtf($cargo['CARGO'])),
                        'emc_emp_id' => $keyEmpresa,
                        'emc_estado' => 1,
                    ]);
                } else {
                    $tblEmpresaCargo->update([
                        'emc_cargo' => trim(bmgIsoToUtf($cargo['CARGO'])),
                        'emc_estado' => 1,
                    ], [
                        'conditions' => 'emc_id = ?',
                        'bind' => [$rsEmpresaCargo['emc_id']]
                    ]);
                }
            }
        }
    }

    private function setTrabajos()
    {
        $empresas = [
            19 => 'PLMSG',
            20 => 'PLPFZ',
            31 => 'PLPSW',
            31 => 'PLPSWAKA',
            42 => 'PLMARCAMPO',
            43 => 'PLPFM',
        ];
        $tblEmpresaTipoTrabajador = new Empresas_Ds_EmpresaTipoTrabajador();
        foreach ($empresas as $keyEmpresa => $empresa) {
            $tipoTrabajadores = (new Fw_Ds_MsSqlPivot())->mainGetAll('_MAIN_FETCH_ALL', $empresa, 'TIPOSTRAB');
            foreach ($tipoTrabajadores as $tipoTrabajador) {
                $rsEmpresaTipoTrabajador = $tblEmpresaTipoTrabajador->getRow([
                    'etr_codigo' => $tipoTrabajador['TIPTRAB'],
                    'etr_emp_id' => $keyEmpresa,
                ]);
                if ($rsEmpresaTipoTrabajador === false) {
                    $tblEmpresaTipoTrabajador->insert([
                        'etr_codigo' => $tipoTrabajador['TIPTRAB'],
                        'etr_descripcion' => trim(bmgIsoToUtf($tipoTrabajador['DESCRIP'])),
                        'etr_emp_id' => $keyEmpresa,
                        'etr_estado' => 1,
                    ]);
                } else {
                    $tblEmpresaTipoTrabajador->update([
                        'etr_descripcion' => trim(bmgIsoToUtf($tipoTrabajador['DESCRIP'])),
                        'etr_estado' => 1,
                    ], [
                        'conditions' => 'etr_id = ?',
                        'bind' => [$rsEmpresaTipoTrabajador['etr_id']]
                    ]);
                }
            }
        }
    }


    private function test13052022()
    {
        $fechaInicio = new DateTime(FECHA_INICIAL);
        $fechaHoy = new DateTime('today');

        $diff = $fechaInicio->diff($fechaHoy);

        if ($diff->days % DIAS_CAMBIO_CLAVE == 0) {
            $tblUsuario = new Usuarios_Ds_Usuario();
            $rsUsuarios = $tblUsuario->getAll();

            foreach ($rsUsuarios as $key => $usuario) {
                if ($usuario['usu_verificado_en'] == null) {
                    if (
                        $tblUsuario->update([
                            'usu_estado' => ID_USUARIO_ESTADO_BLOQUEADO,
                        ], ['conditions' => 'usu_id = ?', 'bind' => [$usuario['usu_id']]]) === false
                    ) {
                        echo "error al actualizar el estado";
                    }
                }

                if (
                    $tblUsuario->update([
                        'usu_verificado_en' => null,
                    ], ['conditions' => 'usu_id = ?', 'bind' => [$usuario['usu_id']]]) === false
                ) {
                    echo "error al actualizar el verificado de usuario";
                }
            }
        }


        exit();
    }

    private function testdelete()
    {
        $tblUsuarioClaveHistorial = new Usuarios_Ds_UsuarioClaveHistorial();
        $tblUsuarioClaveHistorial->delete('uch_usu_id = 1 limit 1');
        exit();
    }

    private function testusuariodependiente()
    {
        $tblUsuario = new Usuarios_Ds_Usuario();
        $rsUsuariosDependientes = $tblUsuario->getUsuarioPersonaDependientes(16);
        echo "<pre>";
        var_dump($rsUsuariosDependientes);
        echo "</pre>";
        exit();
    }

    private function ticket3060()
    {
        $idFondo = 6797;

        $tblFondo = new Fondos_Ds_Fondo();
        $tblFondoDetalle = new Fondos_Ds_FondoDetalle();
        $rsFondo = $tblFondo->getRow(['fon_id' => $idFondo]);

        $fechaRegistro = new DateTime();
        // GENERA RENDICIÓN
        $tblPeriodo = new Main_Ds_Periodo();
        $tblPeriodoSemanaIso = new Main_Ds_PeriodoSemanaIso();
        $tblFondoRendicion = new Fondos_Ds_FondoRendicion();
        $tblFondoRendicionDetalle = new Fondos_Ds_FondoRendicionDetalle();

        $fondoRendicion = $tblFondoRendicion->getRow(['fre_fon_id' => $idFondo, 'fre_eliminado' => 0]);
        if ($fondoRendicion !== FALSE) {
        } else {
            $rsPeriodoSemanaIso = $tblPeriodoSemanaIso->getRow(['pdi_id' => $rsFondo['fon_pdi_id']]);
            $rsPeriodo = $tblPeriodo->getRow(['prd_id' => $rsPeriodoSemanaIso['pdi_prd_id']]);
            $correlativo = $tblFondoRendicion->getCorrelativo($rsFondo['fon_emp_id'], $rsFondo['fon_prd_id']);
            $codigoFondoRendicion = $rsPeriodo['prd_periodo'] . '-' . 'R' . str_pad((int)$correlativo + 1, 5, "0", STR_PAD_LEFT);

            $dataFondoRendicion = [
                'fre_fon_id'            => $idFondo,
                'fre_emp_id'            => $rsFondo['fon_emp_id'],
                'fre_loc_id'            => $rsFondo['fon_loc_id'],
                'fre_ema_id'            => $rsFondo['fon_ema_id'],
                'fre_prd_id'            => $rsFondo['fon_prd_id'],
                'fre_pdi_id'            => $rsFondo['fon_pdi_id'],
                'fre_correlativo'       => $correlativo + 1,
                'fre_codigo'            => $codigoFondoRendicion,
                'fre_fecha_registro'    => $fechaRegistro->format('Y-m-d'),
                'fre_hora_registro'     => $fechaRegistro->format('H:i:s'),
                'fre_usu_id_creador'    => $rsFondo['fon_usu_id_creador'],
                'fre_prs_id_creador'    => $rsFondo['fon_prs_id_creador'],
                'fre_estado'            => FONDO_RENDICION_ESTADO_ID_REGISTRADO
            ];

            $idFondoRendicion = $tblFondoRendicion->insert($dataFondoRendicion);

            if ($idFondoRendicion !== FALSE) {
                $rsFondoDetalle = $tblFondoDetalle->getAll(['fod_fon_id' => $idFondo, 'fod_eliminado' => 0]);

                foreach ($rsFondoDetalle as $itemFondo) {
                    $dataFondoRendicionDetalle = [
                        'frd_fre_id'                => $idFondoRendicion,
                        'frd_fod_id'                => $itemFondo['fod_id'],
                        'frd_monto_entregado'       => NULL,
                        'frd_comentario_entregado'  => NULL,
                        'frd_monto_devuelto'        => NULL,
                        'frd_comentario_devuelto'   => NULL,
                        'frd_fecha_registro'        => $fechaRegistro->format('Y-m-d'),
                        'frd_hora_registro'         => $fechaRegistro->format('H:i:s'),
                        'frd_usu_id_creador'        => $itemFondo['fod_usu_id_creador'],
                        'frd_prs_id_creador'        => $itemFondo['fod_prs_id_creador'],
                        'frd_estado'                => 0 // REGISTRADO
                    ];

                    $tblFondoRendicionDetalle->insert($dataFondoRendicionDetalle);
                }
            }

            if ($rsFondo['fon_nuevo'] == 1) {
                $tblFondoRendicion->update(['fre_nuevo_fondo' => 1], ['conditions' => 'fre_id = ?', 'bind' => [$idFondoRendicion]]);
            }
        }


        $tblFondo->actualizarEstado($idFondo, FONDO_ESTADO_ID_APROBADO);

        exit();
    }

    private function ticket3041()
    {
        if (!bmgLogged(FE_USER_SESSION)) {
            bmgRedirect('/main/login');
        }

        $idFondo = 6718;

        $volt = new Volt();

        $tblFondo = new Fondos_Ds_Fondo();
        $tblEmpresa = new Empresas_Ds_Empresa();
        $tblLocalidad = new Main_Ds_Localidad();
        $tblEmpresaArea = new Empresas_Ds_EmpresaArea();
        $tblFondoTipo = new Fondos_Ds_FondoTipo();
        $tblPrioridad = new Main_Ds_Prioridad();
        $tblPrpTipoPago = new Programacion_Ds_PrpTipoPago();
        $tblPrpFormaPago = new Programacion_Ds_PrpFormaPago();
        $tblFctTipoMoneda = new Facturacion_Ds_FctTipoMoneda();
        $tblPeriodoSemanaIso = new Main_Ds_PeriodoSemanaIso();
        $tblUsuario = new Usuarios_Ds_Usuario();
        $tblFondoAccion = new Fondos_Ds_FondoAccion();
        $tblUsuarioModulo = new Usuarios_Ds_UsuarioModulo();
        $tblPersonaPersona = new Personas_Ds_PersonaPersona();
        $tblFondoDetalle = new Fondos_Ds_FondoDetalle();

        //Fondos nuevo
        $tblFondoArchivo = new Fondos_Ds_FondoArchivo();
        $tblFondoRendicion = new Fondos_Ds_FondoRendicion();
        $tblFondoRendicionArchivo = new Fondos_Ds_FondoRendicionArchivo();
        $tblPersona = new Personas_Ds_Persona();

        //Datos del fondo
        $rsFondo = $tblFondo->getRow(['fon_id' => $idFondo]);

        if ($rsFondo !== FALSE) {

            $rsFondo['fon_estado_format'] = $estadoFondo;

            //Empresa
            $rsEmpresa = $tblEmpresa->getRow(array('emp_id' => $rsFondo['fon_emp_id']));

            //Localidad
            $rsLocalidad = $tblLocalidad->getRow(array('loc_id' => $rsFondo['fon_loc_id']));

            //Área
            $rsEmpresaArea = $tblEmpresaArea->getRow(array('ema_id' => $rsFondo['fon_ema_id']));

            //Tipo de solicitud
            $rsFondoTipo = $tblFondoTipo->getRow(['fot_id' => $rsFondo['fon_fot_id']]);

            //Prioridad
            $rsPrioridad = $tblPrioridad->getRow(['pri_id' => $rsFondo['fon_pri_id']]);

            //Tipo de pago
            $rsPrpTipoPago = $tblPrpTipoPago->getRow(['ptp_id' => $rsFondo['fon_ptp_id']]);

            //Forma de pago
            $rsPrpFormaPago = $tblPrpFormaPago->getRow(['pfp_id' => $rsFondo['fon_pfp_id']]);

            //Tipo de moneda
            $rsFctTipoMoneda = $tblFctTipoMoneda->getRow(['tim_id' => $rsFondo['fon_tim_id']]);

            //Semana del fondo
            $rsPeriodoSemanaIso = $tblPeriodoSemanaIso->getPeriodoSemanaActual($rsFondo['fon_pdi_id']);

            //Número de items en el fondo
            $rsFondo['numero_items'] = ($tblFondo->getNumeroSumatoriaItemsFondo($idFondo))['numero_items'];

            //Monto solicitado del fondo (suma de todos los items)
            $rsFondo['importe_sumado'] = number_format(($tblFondo->getNumeroSumatoriaItemsFondo($idFondo))['importe_sumado'], 2, '.', ',');

            //Creador del fondo
            $fechaRegistro = new DateTime($rsFondo['fon_fecha_registro'] . ' ' . $rsFondo['fon_hora_registro']);
            $rsPersonaCreador = $tblUsuario->getUsuarioPersona($rsFondo['fon_usu_id_creador']);
            $rsPersonaCreador['prs_nombres_format'] = ucwords(mb_strtolower($rsPersonaCreador['prs_nombres']));
            $rsPersonaCreador['prs_apellido_paterno_format'] = ucwords(mb_strtolower($rsPersonaCreador['prs_apellido_paterno']));
            $rsPersonaCreador['prs_apellido_materno_format'] = ucwords(mb_strtolower($rsPersonaCreador['prs_apellido_materno']));
            $rsPersonaCreador['prs_cargo_format'] = ucwords(mb_strtolower($rsPersonaCreador['emc_cargo']));
            $rsPersonaCreador['foa_tipo_registrado'] = 'REGISTRADO';
            $rsPersonaCreador['fon_fecha_registro_format'] = $fechaRegistro->format('d/m/Y');
            $rsPersonaCreador['fon_hora_registro_format'] = $fechaRegistro->format('H:i:s');

            //Acciones realizada sobre el fondo
            $rsFondoAcciones = $tblFondoAccion->getAllInOrder(['foa_fon_id' => $idFondo], 'foa_id');
            $listaPersonaAcciones = [];
            if (count($rsFondoAcciones) > 0) {
                foreach ($rsFondoAcciones as $itemAccion) {
                    $rsPersona = $tblUsuario->getUsuarioPersona($itemAccion['foa_usu_id_creador']);

                    $rsPersona['prs_nombres_format'] = ucwords(mb_strtolower($rsPersona['prs_nombres']));
                    $rsPersona['prs_apellido_paterno_format'] = ucwords(mb_strtolower($rsPersona['prs_apellido_paterno']));
                    $rsPersona['prs_apellido_materno_format'] = ucwords(mb_strtolower($rsPersona['prs_apellido_materno']));
                    $rsPersona['prs_cargo_format'] = ucwords(mb_strtolower($rsPersona['emc_cargo']));

                    $fechaAccion = new DateTime($itemAccion['foa_fecha_registro'] . ' ' . $itemAccion['foa_hora_registro']);
                    $rsPersona['foa_fecha_registro_format'] = $fechaAccion->format('d/m/Y');
                    $rsPersona['foa_hora_registro_format'] = $fechaAccion->format('H:i:s');

                    if ($itemAccion['foa_tipo'] == FONDO_ESTADO_ID_INGRESADO) {
                        $rsPersona['foa_tipo_format'] = FONDO_ESTADO_FORMAT_INGRESADO;
                    } elseif ($itemAccion['foa_tipo'] == FONDO_ESTADO_ID_APROBADO) {
                        $rsPersona['foa_tipo_format'] = FONDO_ESTADO_FORMAT_APROBADO;
                    } elseif ($itemAccion['foa_tipo'] == FONDO_ESTADO_ID_DESAPROBADO) {
                        $rsPersona['foa_tipo_format'] = FONDO_ESTADO_FORMAT_DESAPROBADO;
                    } elseif ($itemAccion['foa_tipo'] == FONDO_ESTADO_ID_EN_PROCESO) {
                        $rsPersona['foa_tipo_format'] = FONDO_ESTADO_FORMAT_EN_PROCESO;
                    } elseif ($itemAccion['foa_tipo'] == FONDO_ESTADO_ID_CANCELADO) {
                        $rsPersona['foa_tipo_format'] = FONDO_ESTADO_FORMAT_CANCELADO;
                    } elseif ($itemAccion['foa_tipo'] == FONDO_ESTADO_ID_COMPLETADO) {
                        $rsPersona['foa_tipo_format'] = FONDO_ESTADO_FORMAT_COMPLETADO;
                    }
                    if ($itemAccion['foa_observacion'] != '') {
                        $rsPersona['foa_observacion'] = $itemAccion['foa_observacion'];
                    }

                    $listaPersonaAcciones[] = $rsPersona;
                }
            }

            // Para botones de antes y después
            $tipoUsuario = $tblUsuarioModulo->getTipoUsuario($_SESSION[FE_USER_SESSION]['usu_id'], MOD_SUB_LISTADO_FONDOS);
            $previous = ($tblFondo->showPreviousFondo($idFondo, $tipoUsuario))['fon_id'];
            $next = ($tblFondo->showNextFondo($idFondo, $tipoUsuario))['fon_id'];

            //Ver si es el usuario creador del fondo
            $usuarioCreador = ($rsFondo['fon_usu_id_creador'] == $_SESSION[FE_USER_SESSION]['usu_id']) ? true : false;

            //Ver si es el supervisor de quien registró el fondo
            $rsPersonaUsuario = $tblPersonaPersona->getListaPersonaUsuarioDependienteModulo($_SESSION[FE_USER_SESSION]['usu_prs_id'], MOD_FONDOS);
            if (count($rsPersonaUsuario) > 0) {
                foreach ($rsPersonaUsuario as $item) {
                    $listaPersonaUsuario[] = $item['usu_id'];
                }
            }
            $supervisorOperador = (in_array($rsFondo['fon_usu_id_creador'], $listaPersonaUsuario)) ? true : false;

            //Para habilitar el botón de atender en ver_fondo
            $rsFondoRendicion = $tblFondoRendicion->getRow(['fre_fon_id' => $idFondo]);

            //Listado de ítems del fondo
            $rsFondoDetalle = $tblFondoDetalle->getFondoItems($rsFondo['fon_id']);
            foreach ($rsFondoDetalle as $key => $itemFondo) {
                $rsFondoDetalle[$key]['fod_monto_estimado'] = $rsFctTipoMoneda['tim_simbolo'] . " " . number_format($itemFondo['monto_estimado'], 2, '.', ',');
            }

            //Fondos nuevos
            $esFondoNuevo = ($rsFondo['fon_nuevo'] == 1) ? true : false;
            $esReembolso =  ($rsFondoTipo['fot_id'] == 3) ? true : false;

            //Finalizar el fondo nuevo
            $finalizarFondo = false;

            if ($esFondoNuevo) {
                //Archivos adjuntos
                $rsFondoArchivosAdjuntos = $tblFondoArchivo->getAll(['far_fon_id' => $rsFondo['fon_id'], 'far_estado' => 1]);
                foreach ($rsFondoArchivosAdjuntos as $key => $archivo) {
                    $rsFondoArchivosAdjuntos[$key]["far_fecha_registro"] = (new DateTime($archivo['far_fecha_registro']))->format('d/m/Y');
                }

                //Constancia de entrega de fondos
                $constanciaEntregaFondos['numero_items'] = ($tblFondoRendicionArchivo->getTotalArchivosAdjuntos($rsFondoRendicion['fre_id']))['numero_items'];
                $constanciaEntregaFondos['items'] = $tblFondoRendicionArchivo->getArchivosByRendicion($rsFondoRendicion['fre_id']);

                foreach ($constanciaEntregaFondos['items'] as $key => $constanciaPago) {
                    $constanciaEntregaFondos['items'][$key]['rar_fecha_registro'] = (new DateTime($constanciaPago['rar_fecha_registro']))->format('d/m/Y');
                    $usuario = (array) (new R())->get(TBL_USUARIO, 'usu_id', $constanciaPago['rar_usu_id_creador']);
                    $pagoPersonaCreador = $tblPersona->getDatosPersonaById($usuario['usu_prs_id']);
                    $constanciaEntregaFondos['items'][$key]['persona_creador'] = $pagoPersonaCreador['prs_nombres'] . ' ' . $pagoPersonaCreador['prs_apellido_paterno'] . ' ' . $pagoPersonaCreador['prs_apellido_materno'];
                }

                $totalIngresos = number_format(0, 2, '.', '');
                $totalEgresos = number_format(0, 2, '.', '');
                $entregarDinero = ($constanciaEntregaFondos['numero_items'] != 0) ? true : false;
                if ($constanciaEntregaFondos['numero_items'] != 0) {
                    $totalIngresos = ($tblFondoRendicionArchivo->getSumatoriaArchivosAdjuntos($rsFondoRendicion['fre_id']))['monto_total'];
                    $totalEgresos = $this->getSumatoriaDocumentosSustento($idFondo);
                    $beneficioPerdida = $totalEgresos - $totalIngresos;

                    if ($beneficioPerdida > 0) {
                        $beneficioPerdida = '
                            <p><small><strong>Reembolso:</strong></small></p>
                            <h6><span style="color: #2ECC71;">' . $rsFctTipoMoneda['tim_simbolo'] . " " . number_format((float) $beneficioPerdida, 2, '.', '') . '</span></h6>
                        ';
                    } elseif ($beneficioPerdida < 0) {
                        $beneficioPerdida = '
                            <p><small><strong>Monto por devolver:</strong></small></p>
                            <h6><span style="color: #E74C3C;">' . $rsFctTipoMoneda['tim_simbolo'] . " " . number_format((float) $beneficioPerdida, 2, '.', '') . '</span></h6>
                        ';
                    } else {
                        $entregarDinero = false;
                    }
                }

                $editarFondoNuevo = true;
                $aprobarFondoNuevo = true;

                if ($esReembolso) { //Reembolso
                    $rsFondoDetalleReembolso = $rsFondoDetalle;

                    $cantidadDocumentoAprobados = 0;
                    $sumaDocumentosFondoReembolso = ($tblFondoDetalle->getFondoTotalSustentos($idFondo))['monto_sustentos'];
                    echo "<pre>";
                    var_dump($rsFondoDetalleReembolso);
                    echo "</pre>";
                    exit();

                    foreach ($rsFondoDetalleReembolso as $key => $fondoDetalleReembolso) {

                        if ($fondoDetalleReembolso['dcu_estado'] == DCN_DOCUMENTO_ESTADO_ID_REGISTRADO) {
                            $rsFondoDetalleReembolso[$key]['dcu_estado_format'] = '<div class="mdl-status-box mdl-color-silver-box"><p class="mdl-text-status-box">' . DCN_DOCUMENTO_ESTADO_FORMAT_REGISTRADO . '</p></div> ';
                        } elseif ($fondoDetalleReembolso['dcu_estado'] == DCN_DOCUMENTO_ESTADO_ID_INGRESADO) {
                            $rsFondoDetalleReembolso[$key]['dcu_estado_format'] = '<div class="mdl-status-box mdl-color-lightblue-box"><p class="mdl-text-status-box">' . DCN_DOCUMENTO_ESTADO_FORMAT_INGRESADO . '</p></div> ';
                        } elseif ($fondoDetalleReembolso['dcu_estado'] == DCN_DOCUMENTO_ESTADO_ID_APROBADO) {
                            $rsFondoDetalleReembolso[$key]['dcu_estado_format'] = '<div class="mdl-status-box mdl-color-blue-box"><p class="mdl-text-status-box">' . DCN_DOCUMENTO_ESTADO_FORMAT_APROBADO . '</p></div> ';
                        } elseif ($fondoDetalleReembolso['dcu_estado'] == DCN_DOCUMENTO_ESTADO_ID_APROBADO_ADM) {
                            $rsFondoDetalleReembolso[$key]['dcu_estado_format'] = '<div class="mdl-status-box mdl-status-box mdl-color-bluel-box"><p class="mdl-text-status-box">' . DCN_DOCUMENTO_ESTADO_FORMAT_APROBADO_ADM . '</p></div> ';
                        } elseif ($fondoDetalleReembolso['dcu_estado'] == DCN_DOCUMENTO_ESTADO_ID_DESAPROBADO_ADM) {
                            $rsFondoDetalleReembolso[$key]['dcu_estado_format'] = '<div class="mdl-status-box mdl-color-red-box"><p class="mdl-text-status-box">' . DCN_DOCUMENTO_ESTADO_FORMAT_DESAPROBADO_ADM . '</p></div> ';
                        } elseif ($fondoDetalleReembolso['dcu_estado'] == DCN_DOCUMENTO_ESTADO_ID_DESAPROBADO) {
                            $rsFondoDetalleReembolso[$key]['dcu_estado_format'] = '<div class="mdl-status-box mdl-color-red-box"><p class="mdl-text-status-box">' . DCN_DOCUMENTO_ESTADO_FORMAT_DESAPROBADO . '</p></div> ';
                        } elseif ($fondoDetalleReembolso['dcu_estado'] == DCN_DOCUMENTO_ESTADO_ID_VERIFICADO) {
                            $rsFondoDetalleReembolso[$key]['dcu_estado_format'] = '<div class="mdl-status-box mdl-color-mustard-box"><p class="mdl-text-status-box">' . DCN_DOCUMENTO_ESTADO_FORMAT_VERIFICADO . '</p></div> ';
                        } elseif ($fondoDetalleReembolso['dcu_estado'] == DCN_DOCUMENTO_ESTADO_ID_PAGADO) {
                            $rsFondoDetalleReembolso[$key]['dcu_estado_format'] = '<div class="mdl-status-box mdl-color-green-box"><p class="mdl-text-status-box">' . DCN_DOCUMENTO_ESTADO_FORMAT_PAGADO . '</p></div> ';
                        } elseif ($fondoDetalleReembolso['dcu_estado'] == DCN_DOCUMENTO_ESTADO_ID_CANCELADO) {
                            $rsFondoDetalleReembolso[$key]['dcu_estado_format'] = '<div class="mdl-status-box mdl-color-red-box"><p class="mdl-text-status-box">' . DCN_DOCUMENTO_ESTADO_FORMAT_CANCELADO . '</p></div> ';
                        }

                        if ($fondoDetalleReembolso['dcu_loc_id'] == ID_LOCALIDAD_LIMA) {
                            echo "Lima\n";
                            if (in_array($fondoDetalleReembolso['dcu_estado'], [DCN_DOCUMENTO_ESTADO_ID_APROBADO, DCN_DOCUMENTO_ESTADO_ID_DESAPROBADO])) {
                                $cantidadDocumentoAprobados++;
                            }
                        } else {
                            echo "provincia\n";
                            if (in_array($fondoDetalleReembolso['dcu_estado'], [DCN_DOCUMENTO_ESTADO_ID_APROBADO_ADM, DCN_DOCUMENTO_ESTADO_ID_DESAPROBADO_ADM, DCN_DOCUMENTO_ESTADO_ID_DESAPROBADO])) {
                                $cantidadDocumentoAprobados++;
                            }
                        }
                    }

                    echo "documentos aprobados: " . $cantidadDocumentoAprobados;
                    exit();

                    //Verificar si todos los documentos del reembolso han sido aprobados o desaprobados (si es así, el fondo podrá ser aprobado)
                    $aprobarFondoNuevo = ($cantidadDocumentoAprobados == count($rsFondoDetalleReembolso)) ? true : false;
                    $editarFondoNuevo = !$aprobarFondoNuevo;

                    //Verificar si los documentos sustentados es igual al dinero entregado
                    $finalizarFondo = ($sumaDocumentosFondoReembolso == $totalIngresos) ? true : false;
                    $entregarDinero = false;
                }


                var_dump($aprobarFondoNuevo);
                exit();
            }

            $volt->rsFondo = $rsFondo;
            $volt->rsEmpresa = $rsEmpresa;
            $volt->rsLocalidad = $rsLocalidad;
            $volt->rsEmpresaArea = $rsEmpresaArea;
            $volt->rsFondoTipo = $rsFondoTipo;
            $volt->rsPrioridad = $rsPrioridad;
            $volt->rsPrpTipoPago = $rsPrpTipoPago;
            $volt->rsPrpFormaPago = $rsPrpFormaPago;
            $volt->rsFctTipoMoneda = $rsFctTipoMoneda;
            $volt->rsPeriodoSemanaIso = $rsPeriodoSemanaIso;
            $volt->rsPersonaCreador = $rsPersonaCreador;
            $volt->listaPersonaAcciones = $listaPersonaAcciones;
            $volt->tipoUsuario = $tipoUsuario;
            $volt->previous = $previous;
            $volt->next = $next;
            $volt->usuarioCreador = $usuarioCreador;
            $volt->supervisorOperador = $supervisorOperador;
            $volt->rsFondoRendicion = $rsFondoRendicion;
            $volt->rsFondoDetalle = $rsFondoDetalle;
            $volt->finalizarFondo = $finalizarFondo;

            //Fondos nuevos
            if ($esFondoNuevo) {
                $volt->esFondoNuevo = $esFondoNuevo;
                $volt->esReembolso = $esReembolso;
                $volt->rsFondoArchivosAdjuntos = $rsFondoArchivosAdjuntos;
                $volt->constanciaEntregaFondos = $constanciaEntregaFondos;
                $volt->totalIngresos = $totalIngresos;
                $volt->totalEgresos = $totalEgresos;
                $volt->beneficioPerdida = $beneficioPerdida;
                $volt->cantidadDocumentosSustentados = count($rsFondoDocumentosSustento);
                $volt->rsFondoDocumentosSustento = $rsFondoDocumentosSustento;
                $volt->editarFondoNuevo = $editarFondoNuevo;
                $volt->aprobarFondoNuevo = $aprobarFondoNuevo;
                $volt->entregarDinero = $entregarDinero;

                //Reembolso
                if ($esReembolso) {
                    $volt->rsFondoDetalleReembolso = $rsFondoDetalleReembolso;
                    $volt->liquidacionReembolso = $liquidacionReembolso;
                }
            }

            sendJson($volt->render(FONDOS_FE_DIR . DS . 'tpl' . DS . 'ver_fondo.tpl'));
        }
        exit();
    }

    private function testViewDB()
    {
        header('Content-Type: application/json');



        $sql->prepare();
        echo json_encode($sql->fetchAll());
        exit();
    }

    private function testLog()
    {
        try {
            throw new Exception('División por cero.');
        } catch (\Throwable $th) {
            $fd = fopen(DOC_ROOT . DS . 'tarea.log', "a");
            fwrite($fd, $th->getMessage() . "\n\n");
            fclose($fd);
        }
        exit();
    }

    private function getUsuarioPersonaTipoModulo()
    {
        $tblUsuarioModulo = new Usuarios_Ds_UsuarioModulo();
        $rsUsuariosContadores = $tblUsuarioModulo->getUsuarioPersonaTipoModulo(MOD_DOCUMENTOS, ID_USUARIO_CONTADOR);

        var_dump($rsUsuariosContadores);
        exit();
    }

    private function testValidarUsuario()
    {
        $tblUsuario = new Usuarios_Ds_Usuario();

        //1° generar el token
        $token = $this->generateRandomString();

        //2° guardar el token encriptado en TBL_USUARIO
        $tblUsuario->update(array('usu_token' => $token), array('conditions' => 'usu_id = ?', 'bind' => array(1)));

        //3° generar el usuario
        $user = ftnEncrypt('00000000', APP_ENCRYPT_KEY, true);

        //4° Enviar el correo
        $mailer = new Fw_Fe_Svc_Mailer();

        $mailer->setAddress([[
            'email' => 'carlos@hostper.com',
            'alias' => 'Carlos Rivera Franco',
        ]]);
        $mailer->setSubject('Validación de usuario ERP');
        $mailer->setBodyHtml('Como medidas de seguridad, estamos dando de baja los usuarios inactivos.
        <br>Para evitar que su usuario sea dado de baja necesita validarlo mediante el siguiente enlace de activación:
        <br>' . BASE_WEB_ROOT . '/verify?user=' . $user . '&token=' . ftnEncrypt($token, APP_ENCRYPT_KEY, true));

        $mailer->sendMail();
        exit();
    }

    private function generateRandomString($length = 10)
    {
        $keyspace  = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
        $keyspaceLength = strlen($keyspace);
        $randomString = '';
        for ($i = 0; $i < $length; $i++) {
            $randomString .= $keyspace[rand(0, $keyspaceLength - 1)];
        }
        return $randomString;
    }

    private function testurl()
    {
        var_dump($_GET);
        exit();
    }

    private function test18042022_2()
    {
        $idUsuario = 16;

        if ($idUsuario != '') {
            $sql = new Fw_Ds_Select;

            $tblUsuarioModulo = new Usuarios_Ds_UsuarioModulo();
            $tblEmpresa = new Empresas_Ds_Empresa();
            $tblPersonaEmpresa = new Personas_Ds_PersonaEmpresa();
            $tblLocalidad = new Main_Ds_Localidad();

            $empresasAsignadas = $tblPersonaEmpresa->getEmpresasEntornoTrabajoPersona();
            $tipoUsuario = $tblUsuarioModulo->getTipoUsuario($idUsuario, MOD_SUB_PROGRAMACION);


            if ($tipoUsuario == ID_USUARIO_FINANCIERO || $tipoUsuario == ID_USUARIO_GERENCIAL) {
                /* PENDIENTES POR COMPLETAR (ACCIÓN QUE DEBO HACER) */
                foreach ($empresasAsignadas as $empresa) {
                    $localidadesAsignadas = $tblLocalidad->getLocalidadesAsignadas($empresa['emp_id'], $_SESSION[FE_USER_SESSION]['__persona']['prs_id']);

                    foreach ($localidadesAsignadas as $localidad) {
                        $sql->select()
                            ->from(array('pr' => TBL_PRP_PROGRAMACION), array('items' => 'COUNT(pr.prg_id)'))
                            ->joinLeft(array('pd' => TBL_PRP_PROGRAMACION_DETALLE), 'pr.prg_id = pd.pgd_prg_id', array('pgd_id'))
                            ->where('pd.pgd_emp_id = :empresa', array('empresa' => $empresa['emp_id']), TRUE)
                            ->where('pd.pgd_loc_id = :localidad', array('localidad' => $localidad['loc_id']), TRUE)
                            ->where('pd.pgd_estado IN (:estado1, :estado2)', array('estado1' => DCN_DOCUMENTO_PROGRAMACION_ITEM_ID_PENDIENTE, 'estado2' => DCN_DOCUMENTO_PROGRAMACION_ITEM_ID_REPROGRAMADO), TRUE)
                            ->where('pd.pgd_eliminado = :eliminado', array('eliminado' => 0), TRUE);
                        //->group('pd.pgd_id');

                        $sql->prepare();
                        $items = $sql->fetchRow();

                        $total['PROGRAMACIONES_POR_COMPLETAR'][$empresa['emp_nombre']][$localidad['loc_nombre']] = $items['items'];
                    }
                }
            }

            echo json_encode($total);
        }
    }

    private function test18042022_1()
    {
        $tblUsuarioModulo = new Usuarios_Ds_UsuarioModulo();
        $rsModulos = $tblUsuarioModulo->getListaUsuarioModulosActivos($_SESSION[FE_USER_SESSION]['usu_id']);

        $moduloOrdenado = array();
        $auditoria = null;
        foreach ($rsModulos as $key => $modulo) {
            if ($modulo['mod_id'] == 52) { //Módulo auditoría
                $auditoria = $modulo;
            } else {
                array_push($moduloOrdenado, $modulo);
            }
        }

        if ($auditoria != null) {
            $rsModulos = array_merge(array_slice($moduloOrdenado, 0, 1), array($auditoria), array_slice($moduloOrdenado, 1));
        } else {
            $rsModulos = $moduloOrdenado;
        }

        echo var_dump($rsModulos);

        exit();
    }

    private function test17042022_1()
    {
        $tblDcnDocumento = new Documentos_Ds_DcnDocumento();
        $documentosPendientes = $tblDcnDocumento->getDocumentoPendientesGerencia();
        //var_dump($documentosPendientes);
        foreach ($documentosPendientes as $keyEstado => $estado) {
            foreach ($estado as $keyEmpresa => $empresa) {
                foreach ($empresa as $keyLocalidad => $localidad) {
                    foreach ($localidad as $keyClasificacion => $clasificacion) {
                        echo $keyEstado . "\t" . $keyEmpresa . "\t" . $keyLocalidad . "\t" . $keyClasificacion . "\t" . $clasificacion . "\n";
                    }
                }
            }
        }
        exit();
    }

    private function test31032022_1()
    {
        $params = json_decode($_SESSION['mod_documentos']['listado_documentos_financieros']['filters']);


        $tblUsuarioModulo = new Usuarios_Ds_UsuarioModulo();
        $tblPersonaPersona = new Personas_Ds_PersonaPersona();
        $tblDcnDocumento = new Documentos_Ds_DcnDocumento();
        $tblDcnDocumentoCargo = new Documentos_Ds_DcnDocumentoCargo();

        $tipoUsuario = $tblUsuarioModulo->getTipoUsuario($_SESSION[FE_USER_SESSION]['usu_id'], MOD_SUB_DOCUMENTO);

        if ($tipoUsuario == ID_USUARIO_RECEPCIONISTA || $tipoUsuario == ID_USUARIO_OPERADOR) {
            $rsDocumentosFinancieros = $tblDcnDocumento->getDocumentosFinancierosPropietario($params);
        } elseif ($tipoUsuario == ID_USUARIO_CONTADOR || $tipoUsuario == ID_USUARIO_GERENCIAL || $tipoUsuario == ID_USUARIO_FINANCIERO || $tipoUsuario == ID_USUARIO_ADMINISTRADOR_PLANTA || $tipoUsuario == ID_USUARIO_ADMINISTRADOR) {
            $rsDocumentosFinancieros = $tblDcnDocumento->getDocumentosFinancierosAdministrador($params);
        } elseif ($tipoUsuario == ID_USUARIO_ALMACENERO) {
            $rsDocumentosFinancieros = $tblDcnDocumento->getDocumentosFinancierosAlmacenero($params);
        }

        //echo json_encode($rsDocumentosFinancieros);
        $datos = $rsDocumentosFinancieros['rs'];
        //echo var_dump($rsDocumentosFinancieros['rs']);

        $volume  = array_column($datos, 'dcu_id');
        //$edition = array_column($data, 'edition');
        array_multisort($volume, SORT_DESC, $datos);
        //echo var_dump($volume);

        echo var_dump($datos);

        exit();
    }

    private function test30032022_1()
    {
        $hito = HITO_DOCUMENTO_REGISTRADO;
        $tiempos = (array) (new R())->get('ws_tarea_tiempo', 'tat_hito', $hito);

        $porciones = explode(":", $tiempos['tat_horas']);
        echo 'Hora: ' . $porciones[0];
        echo "\n";
        echo 'Minuto: ' . $porciones[1];
        echo "\n";
        echo 'Segundo: ' . $porciones[2];
        echo "\n";

        //var_dump($tiempos['tat_horas']);

        $mifecha = new DateTime();
        echo $mifecha->format('d-m-Y H:i:s');
        echo "\n";
        $mifecha->modify('+' . $porciones[0] . ' hours');
        $mifecha->modify('+' . $porciones[1] . ' minute');
        $mifecha->modify('+' . $porciones[2] . ' second');
        echo $mifecha->format('d-m-Y H:i:s');
    }

    private function session()
    {
        echo "<pre>";
        var_dump($_SESSION);
        echo "</pre>";
        exit();
    }

    private function test21032022_1()
    {
        $_POST['idDocumento'] = 26566;

        $contador = 0;
        $tblDcnDocumento = new Documentos_Ds_DcnDocumento();
        $rsDcnDocumento = $tblDcnDocumento->getRow(['dcu_id' => $_POST['idDocumento']]);

        $rsdato = (new Select())->from(['dop' => TBL_DCN_DOCUMENTO_ORDEN_PAGO])
            ->where('dop.op_dcu_id = ' . $_POST['idDocumento'] . '')
            ->fetchAll();

        $arrayEstado = [
            DCN_DOCUMENTO_ESTADO_ID_REGISTRADO => 0,
            DCN_DOCUMENTO_ESTADO_ID_INGRESADO => 0,
            DCN_DOCUMENTO_ESTADO_ID_APROBADO => 0,
            DCN_DOCUMENTO_ESTADO_ID_DESAPROBADO => 0,
            DCN_DOCUMENTO_ESTADO_ID_VERIFICADO => 0,
            DCN_DOCUMENTO_ESTADO_ID_ANULADO => 0,
            DCN_DOCUMENTO_ESTADO_ID_PROGRAMADO => 0,
            DCN_DOCUMENTO_ESTADO_ID_CANCELADO => 0,
            DCN_DOCUMENTO_ESTADO_ID_PAGADO => 0,
            DCN_DOCUMENTO_ESTADO_ID_REPROGRAMADO => 0,
            DCN_DOCUMENTO_ESTADO_ID_APROBADO_ADM => 0,
            DCN_DOCUMENTO_ESTADO_ID_DESAPROBADO_ADM => 0,
        ];

        foreach ($rsdato as $item) {
            if ($item->op_estado == DCN_DOCUMENTO_ESTADO_ID_PAGADO || $item->op_estado == DCN_DOCUMENTO_ESTADO_ID_PROGRAMADO || $item->op_estado == DCN_DOCUMENTO_ESTADO_ID_REPROGRAMADO) {
                if ($item->op_eliminado != 1) {
                    $contador++;
                }
            }

            if ($item->op_eliminado != 1) {
                $arrayEstado[$item->op_estado]++;
            }
        }


        if ($arrayEstado[DCN_DOCUMENTO_ESTADO_ID_PAGADO] != 0) {
            //El documento tiene divisiones pagadas
            echo "pagado";
        } elseif ($arrayEstado[DCN_DOCUMENTO_ESTADO_ID_REPROGRAMADO] != 0 || $arrayEstado[DCN_DOCUMENTO_ESTADO_ID_PROGRAMADO] != 0) {
            //El documento tiene divisiones programadas
            //Hay que revisar las condiciones para el formateo

            foreach ($rsdato as $item) {
                $tblPrpProgramacionDetalle = new Programacion_Ds_PrpProgramacionDetalle();
                $tblPrpOrdenPagoDetalle = new Programacion_Ds_PrpOrdenPagoDetalle();

                $rsPrpProgramacionDetalle = $tblPrpProgramacionDetalle->getRow(['pgd_op_id' => $item->op_id]);
                $rsPrpOrdenPagoDetalle = $tblPrpOrdenPagoDetalle->getRow(['ppd_pgd_id' => $rsPrpProgramacionDetalle['pgd_id']]);

                if ($rsPrpOrdenPagoDetalle !== false) {
                    $tblPrpOrdenPago = new Programacion_Ds_PrpOrdenPago();
                    $rsPrpOrdenPago = $tblPrpOrdenPago->getRow(['pop_id' => $rsPrpOrdenPagoDetalle['ppd_pop_id']]);
                    if (in_array($rsPrpOrdenPago['pop_estado'], [
                        PRP_ORDEN_PAGO_ESTADO_ID_REGISTRADO, PRP_ORDEN_PAGO_ESTADO_ID_INGRESADO, PRP_ORDEN_PAGO_ESTADO_ID_DESAPROBADO
                    ])) {
                        //Se puede formatear
                        $tblPrpProgramacionDetalle->update(['pgd_eliminado' => 1], ['conditions' => 'pgd_op_id = ?', 'bind' => [$item->op_id]]);
                        $rsPrpOrdenPagoDetalle->update(['ppd_eliminado' => 1], ['conditions' => 'ppd_pgd_id = ?', 'bind' => [$rsPrpProgramacionDetalle['pgd_id']]]);
                        exit();
                    } else {
                        //No se puede formatear
                        var_dump("No se puede formatear");
                        exit();
                    }
                } else { //Todavía no está en un Orden de Pago, se puede formatear
                    $tblPrpProgramacionDetalle->update(['pgd_eliminado' => 1], ['conditions' => 'pgd_op_id = ?', 'bind' => [$item->op_id]]);
                    var_dump("Todavía no está en un Orden de Pago, se puede formatear");
                    exit();
                }
            }
        }

        var_dump($arrayEstado[DCN_DOCUMENTO_ESTADO_ID_PAGADO]);

        exit();
    }

    private function test03032022_1()
    {


        if ($_POST['params'] != '') {
            $_SESSION['mod_asistencia']['listado_permisos']['filters'] = $_POST['params'];

            $params = json_decode($_POST['params']);
        }

        $tblUsuarioModulo = new Usuarios_Ds_UsuarioModulo();
        $tblPersonaPermiso = new Personas_Ds_PersonaPermiso();

        $tipoUsuarioModulo = $tblUsuarioModulo->getTipoUsuario($_SESSION[FE_USER_SESSION]['usu_id'], MOD_SUB_LISTADO_PERMISOS);

        if ($_SESSION[FE_USER_SESSION]['usu_id'] == 1) // Cuando es Administrador
        {
            echo "ga";
            $rsPersonaPermisos = $tblPersonaPermiso->getListadoPermisosAdministrador($params);
        } else {
            if ($tipoUsuarioModulo == 2) // Cuando es Supervisor 
            {
                $rsPersonaPermisos = $tblPersonaPermiso->getListadoPermisosSupervisor($params);
            } elseif ($tipoUsuarioModulo == 3) // Cuando es Supervisor/Administrador
            {
                $rsPersonaPermisos = $tblPersonaPermiso->getListadoPermisosSupervisorAdministrador($params);
                //$rsPersonaPermisos = $tblPersonaPermiso->getListadoPermisosAdministrador($params);
            }
        }


        echo json_encode($rsPersonaPermisos);


        exit();
    }

    private function test02032022_1()
    {
        $idUsuario = 54;
        if ($idUsuario != '') {
            $sql = new Fw_Ds_Select;

            $tblUsuarioModulo = new Usuarios_Ds_UsuarioModulo();
            $tblEmpresa = new Empresas_Ds_Empresa();
            $tblPersonaEmpresa = new Personas_Ds_PersonaEmpresa();
            $tblPersonaPersona = new Personas_Ds_PersonaPersona();
            $tblLocalidad = new Main_Ds_Localidad();
            $tblDcnClaseDocumento = new Documentos_Ds_DcnClaseDocumento();

            $empresasAsignadas = $tblPersonaEmpresa->getEmpresasEntornoTrabajoPersona();
            $clasificaciones = $tblDcnClaseDocumento->getAll(['cdo_estado' => 1]);
            $tipoUsuario = $tblUsuarioModulo->getTipoUsuario($idUsuario, MOD_SUB_DOCUMENTO);
            $rsPersonaUsuario = $tblPersonaPersona->getListaPersonaUsuarioDependienteModulo($_SESSION[FE_USER_SESSION]['usu_prs_id'], MOD_DOCUMENTOS);

            if (count($rsPersonaUsuario) > 0) {
                foreach ($rsPersonaUsuario as $item) {
                    $listaPersonaUsuario[] = $item['usu_id'];
                }
            }

            if ($tipoUsuario == ID_USUARIO_OPERADOR || $tipoUsuario == ID_USUARIO_ADMINISTRADOR_PLANTA || $tipoUsuario == ID_USUARIO_GERENCIAL) {
                /* PENDIENTES POR PROGRAMAR (ACCIÓN QUE EL CONTADOR-SUPERVISOR DEBE HACER) */
                foreach ($empresasAsignadas as $empresa) {
                    $localidadesAsignadas = $tblLocalidad->getLocalidadesAsignadas($empresa['emp_id'], $_SESSION[FE_USER_SESSION]['__persona']['prs_id']);

                    foreach ($localidadesAsignadas as $localidad) {
                        foreach ($clasificaciones as $clasificacion) {
                            $sql->select()
                                ->from(array('do' => $this->tableName), array('dcu_id', 'dcu_estado'))
                                ->joinLeft(array('op' => TBL_DCN_DOCUMENTO_ORDEN_PAGO), 'do.dcu_id = op.op_dcu_id', array('op_id', 'op_estado'))
                                ->where('do.dcu_emp_id = :empresa', array('empresa' => $empresa['emp_id']), TRUE)
                                ->where('do.dcu_loc_id = :localidad', array('localidad' => $localidad['loc_id']), TRUE)
                                ->where('do.dcu_cdo_id = :clasificacion', array('clasificacion' => $clasificacion['cdo_id']), TRUE)
                                ->where('do.dcu_usu_id_propietario = :usuario', array('usuario' => $idUsuario), TRUE)
                                ->where('do.dcu_eliminado = :eliminado', array('eliminado' => 0), TRUE);

                            $sql->prepare();
                            $items = $sql->fetchAll();

                            $count = 0;
                            foreach ($items as $key => $item) {
                                if ($item['op_estado'] != null) { //Es documento nuevo
                                    if ($item['op_estado'] == DCN_DOCUMENTO_ESTADO_ID_VERIFICADO) {
                                        $count++;
                                    }
                                } else { //Es documento antiguo
                                    if ($item['dcu_estado'] == DCN_DOCUMENTO_ESTADO_ID_VERIFICADO) {
                                        $count++;
                                    }
                                }
                            }

                            //$total['DOCUMENTOS_PENDIENTE_POR_PROGRAMAR'][$empresa['emp_nombre']][$localidad['loc_nombre']][$clasificacion['cdo_nombre']] = $count;
                            $total['DOCUMENTOS_PENDIENTE_POR_PROGRAMAR'][$empresa['emp_nombre']][$localidad['loc_nombre']][$clasificacion['cdo_nombre']] = $items;
                        }
                    }
                }
            }

            echo json_encode($total);
            exit();
        }

        echo "0";
        exit();
        $tblDcnDocumento = new Documentos_Ds_DcnDocumento();
        $documentosPendientes = $tblDcnDocumento->getDocumentosPendientes(54);
        echo json_encode($documentosPendientes);
        exit();
    }

    private function test27012022_2()
    {
        header('Content-Type: application/json');

        $_POST['params'] = '[{"take":100,"skip":0,"page":1,"pageSize":100,"filter":{"logic":"and","filters":[{"field":"documento_identidad","operator":"eq","value":"74297417"}]}}]';

        $params = json_decode($_POST['params']);
        //var_dump($params);
        $tblPersona = new Personas_Ds_Persona();

        $rsPersonas = $tblPersona->getListaPersonasPaginador($params);


        echo json_encode($rsPersonas);


        exit();
    }

    private function test27012022_1()
    {
        $tblUsuarioModulo = new Usuarios_Ds_UsuarioModulo();
        $tipoUsuario = $tblUsuarioModulo->getTipoUsuario(166, MOD_SUB_LISTADO_FONDOS);
        echo $tipoUsuario;
        exit();
    }

    private function test25012022_1()
    {



        $_POST['params'] = '[{"take":100,"skip":0,"page":1,"pageSize":100,"filter":{"logic":"and","filters":[{"field":"f_registro","operator":"gt","value":"2022-01-01T05:00:00.000Z"}]}}]';
        $params = json_decode($_POST['params']);


        $tblFondo = new Fondos_Ds_Fondo();

        $rsFondos = $tblFondo->getListadoFondosAdministrador($params);

        echo json_encode($rsFondos);

        exit();
    }

    private function test24012022_1()
    {
        echo DIR_RENDICIONES_FILES_TMP;
        //https://sistemaerp.pacificfreezing.pe/svc/get-file/rendiciones-tmp-x9c663.pdf
        //https://sistemaerp.pacificfreezing.pe/svc/get-file/rendiciones-tmp-wnwzci.pdf
        //https://sistemaerp.pacificfreezing.pe/svc/get-file/rendiciones-tmp-mu1clc.pdf
        //https://sistemaerp.pacificfreezing.pe/svc/get-file/rendiciones-tmp-lmczum.pdf
        //https://sistemaerp.pacificfreezing.pe/svc/get-file/rendiciones-tmp-ks42tg.pdf
        //https://sistemaerp.pacificfreezing.pe/svc/get-file/rendiciones-tmp-k6i5kd.pdf
        //https://sistemaerp.pacificfreezing.pe/svc/get-file/rendiciones-tmp-jeujwv.pdf
        //https://sistemaerp.pacificfreezing.pe/svc/get-file/rendiciones-tmp-gctwvx.pdf
        //https://sistemaerp.pacificfreezing.pe/svc/get-file/rendiciones-tmp-fyg94b.pdf
        //https://sistemaerp.pacificfreezing.pe/svc/get-file/rendiciones-tmp-f4ku3w.pdf
        //https://sistemaerp.pacificfreezing.pe/svc/get-file/rendiciones-tmp-atpg2g.pdf
        //https://sistemaerp.pacificfreezing.pe/svc/get-file/rendiciones-tmp-8kgflq.png
        //https://sistemaerp.pacificfreezing.pe/svc/get-file/rendiciones-tmp-6pm4l8.pdf
        //https://sistemaerp.pacificfreezing.pe/svc/get-file/rendiciones-tmp-4sspij.pdf
        //https://sistemaerp.pacificfreezing.pe/svc/get-file/rendiciones-tmp-4fmf1n.pdf
        //https://sistemaerp.pacificfreezing.pe/svc/get-file/rendiciones-tmp-3pei3s.pdf
        //https://sistemaerp.pacificfreezing.pe/svc/get-file/rendiciones-43-adjunto-archivo_860.pdf
        //https://sistemaerp.pacificfreezing.pe/svc/get-file/rendiciones-43-adjunto-rendicion_2242.pdf
        //https://sistemaerp.pacificfreezing.pe/svc/get-file/rendiciones-tmp-
        //https://sistemaerp.pacificfreezing.pe/svc/get-file/rendiciones-tmp-
        exit();
    }

    private function test19012022_1()
    {
        $rsSqlArticulos = (new Fw_Ds_MsSqlPivot())->mainGetAll('_MAIN_FETCH_ALL', '024' . 'BDCOMUN', 'MAEART');

        foreach ($rsSqlArticulos as $rsSqlArticulo) {
            if ($rsSqlArticulo['ACODIGO'] == '26180101000009') {
                echo json_encode($rsSqlArticulo);
            }
        }
        exit();
    }

    private function crudSincronizarArticulo()
    {
        /* $rsSqlArticulos = (new Fw_Ds_MsSqlPivot())->mainGetAll('_MAIN_FETCH_ALL', '042' . 'BDCOMUN', 'MAEART');
        foreach ($rsSqlArticulos as $rsSqlArticulo) {
            if ($rsSqlArticulo['ACODIGO'] == '26071201000004') {
                echo json_encode($rsSqlArticulo);
            }
        }

        exit(); */


        $codigoArticulo = '26071201000004';
        $idEmpresa = '43';
        $idAlmacen = '235';



        if ($codigoArticulo != '' && $idEmpresa != '' && $idAlmacen != '') {
            $tblEmpresa = new Empresas_Ds_Empresa();

            $rsEmpresa = $tblEmpresa->getRow(['emp_id' => $idEmpresa]);

            if ($rsEmpresa !== FALSE) {
                $data = [];
                $rsSqlArticulos = getMainSelectWhere('_MAIN_SELECT_WHERE', '042' . 'BDCOMUN', 'MAEART', 'ACODIGO', $codigoArticulo);
                $data[] = $rsSqlArticulos;
                $rsSqlArticulos = getMainSelectWhere('_MAIN_SELECT_WHERE', '043' . 'BDCOMUN', 'MAEART', 'ACODIGO', $codigoArticulo);
                $data[] = $rsSqlArticulos;
                echo json_encode($data);
                exit();
                if (count($rsSqlArticulos) > 0) {
                    //Creado por Carlos Rivera
                    //$tblArticulo $estadoArticulo y el if else
                    //foreach ya existía antes
                    //Verificar si el artículo se encuentra eliminado
                    $tblArticuloEstado = new Articulos_Ds_Articulo();
                    $estadoArticulo = $tblArticuloEstado->estadoArticulo($codigoArticulo);

                    if ($estadoArticulo == 1) {
                        foreach ($rsSqlArticulos as $rsSqlArticulo) {
                            $tblArticuloFamiliaEmpresa = new Articulos_Ds_ArticuloFamiliaEmpresa();
                            $listDatos = array('afe_emp_id' => $rsEmpresa['emp_id'], 'afa_codigo' => $rsSqlArticulo['AFAMILIA']);
                            $rsArticuloFamiliaEmpresa = $tblArticuloFamiliaEmpresa->getRow($listDatos);
                            if ($rsArticuloFamiliaEmpresa === FALSE) {
                                $rsArticuloFamiliaEmpresa['afa_id'] = 0;
                            }


                            $tblArticuloLineaEmpresa = new Articulos_Ds_ArticuloLineaEmpresa();
                            $listDatos = array('ale_emp_id' => $rsEmpresa['emp_id'], 'ali_codigo' => $rsSqlArticulo['AMODELO']);
                            $rsArticuloLineaEmpresa = $tblArticuloLineaEmpresa->getRow($listDatos);
                            if ($rsArticuloLineaEmpresa === FALSE) {
                                $rsArticuloLineaEmpresa['ali_id'] = 0;
                            }

                            $tblArticuloGrupoEmpresa = new Articulos_Ds_ArticuloGrupoEmpresa();
                            $listDatos = array('age_emp_id' => $rsEmpresa['emp_id'], 'agr_codigo' => $rsSqlArticulo['AGRUPO']);
                            $rsArticuloGrupoEmpresa = $tblArticuloGrupoEmpresa->getRow($listDatos);
                            if ($rsArticuloGrupoEmpresa === FALSE) {
                                $rsArticuloGrupoEmpresa['agr_id'] = 0;
                            }

                            $tblArticuloCategoriaEmpresa = new Articulos_Ds_ArticuloCategoriaEmpresa();
                            $listDatos = array('ace_emp_id' => $rsEmpresa['emp_id'], 'aca_codigo' => $rsSqlArticulo['AMARCA']);
                            $rsArticuloCategoriaEmpresa = $tblArticuloCategoriaEmpresa->getRow($listDatos);
                            if ($rsArticuloCategoriaEmpresa === FALSE) {
                                $rsArticuloCategoriaEmpresa['aca_id'] = 0;
                            }

                            $tblUnidadMedidaEmpresa = new Articulos_Ds_UnidadMedidaEmpresa();
                            $listDatos = array('une_emp_id' => $rsEmpresa['emp_id'], 'unm_codigo' => $rsSqlArticulo['AUNIDAD']);
                            $rsUnidadMedidaEmpresa = $tblUnidadMedidaEmpresa->getRow($listDatos);
                            if ($rsUnidadMedidaEmpresa === FALSE) {
                                $rsUnidadMedidaEmpresa['unm_id'] = 0;
                            }

                            $tblArticuloTipoEmpresa = new Articulos_Ds_ArticuloTipoEmpresa();
                            $listDatos = array('ate_emp_id' => $rsEmpresa['emp_id'], 'ati_codigo' => $rsSqlArticulo['ATIPO']);
                            $rsArticuloTipoEmpresa = $tblArticuloTipoEmpresa->getRow($listDatos);
                            if ($rsArticuloTipoEmpresa === FALSE) {
                                $rsArticuloTipoEmpresa['ati_id'] = 0;
                            }

                            $tblMoneda = new Main_Ds_Moneda();
                            $listDatos = array('mon_codigo' => $rsSqlArticulo['ACODMON']);
                            $rsMoneda = $tblMoneda->getRow($listDatos);

                            if ($rsArticuloFamiliaEmpresa !== FALSE && $rsArticuloLineaEmpresa !== FALSE && $rsArticuloGrupoEmpresa !== FALSE && $rsArticuloCategoriaEmpresa !== FALSE && $rsUnidadMedidaEmpresa !== FALSE && $rsArticuloTipoEmpresa !== FALSE) {
                                $tblArticulo = new Articulos_Ds_Articulo();

                                $tblArticuloEmpresa = new Articulos_Ds_ArticuloEmpresa();

                                $listDatos = array(
                                    'art_ati_id' => $rsArticuloTipoEmpresa['ati_id'],
                                    'art_afa_id' => $rsArticuloFamiliaEmpresa['afa_id'],
                                    'art_aca_id' => $rsArticuloCategoriaEmpresa['aca_id'],
                                    'art_ali_id' => $rsArticuloLineaEmpresa['ali_id'],
                                    'art_agr_id' => $rsArticuloGrupoEmpresa['agr_id'],
                                    'art_unm_id' => $rsUnidadMedidaEmpresa['unm_id'],
                                    'art_codigo' => $rsSqlArticulo['ACODIGO'],
                                    'art_estado' => 1,
                                );

                                $rsArticulo = $tblArticulo->getRow($listDatos);

                                /* echo json_encode($rsArticulo);
                                exit(); */

                                if ($rsArticulo !== FALSE) {
                                    $idArticulo = $rsArticulo['art_id'];

                                    $listDatos = array('are_emp_id' => $rsEmpresa['emp_id'], 'are_art_id' => $rsArticulo['art_id']);

                                    if (!$tblArticuloEmpresa->rowExists($listDatos)) {
                                        $aliasArticulo = '';

                                        if (trim(bmgIsoToUtf($rsSqlArticulo['ADESCRI'])) != trim($rsArticulo['art_nombre'])) {
                                            $aliasArticulo = trim(bmgIsoToUtf($rsSqlArticulo['ADESCRI']));
                                        }

                                        $datosArticuloEmpresa = array(
                                            'are_emp_id' => $rsEmpresa['emp_id'],
                                            'are_art_id' => $rsArticulo['art_id'],
                                            'are_alias' => $aliasArticulo
                                        );

                                        $tblArticuloEmpresa->insert($datosArticuloEmpresa);
                                    }
                                } else { //Si no existe el artículo o no cumple las condiciones de $tblArticulo->getRow($listDatos)/Psdt: se puede llegar a duplicar el articulo

                                    //Agregado por Carlos Rivera
                                    //Primero veremos si existen artículos con el mismo art_codigo
                                    $tblArticuloDuplicados = new Articulos_Ds_Articulo();

                                    $listDatos = array(
                                        'art_codigo' => $rsSqlArticulo['ACODIGO']
                                    );

                                    $rsArticulosDuplicados = $tblArticuloDuplicados->getAll($listDatos);

                                    //Si ya existen artículos con el mismo código, los deshabilitamos: art_estado = 0
                                    if (count($rsArticulosDuplicados) > 0) {
                                        R::update(TBL_ARTICULO, ['art_estado' => 0], 'art_codigo', $rsSqlArticulo['ACODIGO']);
                                    }

                                    //Una vez deshabilitados los artículos con código duplicado, procedemos a crear el artículo
                                    $fechaRegistro = new DateTime();

                                    $datosArticulo = array(/*'art_emp_id' => $rsEmpresa['emp_id'],*/
                                        'art_ati_id'            => $rsArticuloTipoEmpresa['ati_id'],
                                        'art_afa_id'            => $rsArticuloFamiliaEmpresa['afa_id'],
                                        'art_aca_id'            => $rsArticuloCategoriaEmpresa['aca_id'],
                                        'art_ali_id'            => $rsArticuloLineaEmpresa['ali_id'],
                                        'art_agr_id'            => $rsArticuloGrupoEmpresa['agr_id'],
                                        'art_unm_id'            => $rsUnidadMedidaEmpresa['unm_id'],
                                        'art_mon_id'            => $rsMoneda['mon_id'],
                                        'art_prv_id'            => $idProveedor,
                                        'art_codigo'            => $rsSqlArticulo['ACODIGO'],
                                        'art_nombre'            => trim(bmgIsoToUtf($rsSqlArticulo['ADESCRI'])),
                                        'art_precio'            => $rsSqlArticulo['APRECIO'],
                                        'art_descuento'            => $rsSqlArticulo['ADESCTO'],
                                        'art_precio_compra'        => $rsSqlArticulo['APRECOM'],
                                        'art_fecha_vencimiento'    => $fechaVencimientoFormat,
                                        'art_estado'            => 1,
                                        'art_fecha_registro'    => $fechaRegistro->format('Y-m-d'),
                                        'art_hora_registro'        => $fechaRegistro->format('H:i:s'),
                                    );
                                    //var_dump($rsSqlArticulo); exit();
                                    $idArticulo = $tblArticulo->insert($datosArticulo);

                                    if ($idArticulo !== FALSE) {
                                        $datosArticuloEmpresa = array(
                                            'are_emp_id' => $rsEmpresa['emp_id'],
                                            'are_art_id' => $idArticulo,
                                        );

                                        $tblArticuloEmpresa->insert($datosArticuloEmpresa);
                                    }
                                }

                                //actualizar o registrar el stock
                                if ($idArticulo != '') {
                                    $rsSqlStocks = getMainSelectWhere('_MAIN_SELECT_WHERE', $rsEmpresa['emp_codigo'] . 'BDCOMUN', 'STKART', 'STCODIGO', $codigoArticulo);

                                    $tblEmpresaOrganizacion = new Empresas_Ds_EmpresaOrganizacion();

                                    $tblArticuloStock = new Articulos_Ds_ArticuloStock();

                                    $tblArticuloEmpresa = new Articulos_Ds_ArticuloEmpresa();

                                    $forzarRegistro = TRUE;

                                    if (count($rsSqlStocks) > 0) {
                                        foreach ($rsSqlStocks as $rsSqlStock) {
                                            $listDatos = array('emo_emp_id' => $rsEmpresa['emp_id'], 'emo_codigo' => $rsSqlStock['STALMA']);

                                            $rsEmpresaOrganizancion = $tblEmpresaOrganizacion->getRow($listDatos);

                                            if ($rsEmpresaOrganizancion !== FALSE) {
                                                //$listDatos = array('art_codigo' => trim($rsSqlStock['STCODIGO']), 'are_emp_id' => $rsEmpresa['emp_id']);
                                                $listDatos = array('are_art_id' => $idArticulo, 'are_emp_id' => $rsEmpresa['emp_id']);

                                                $rsArticuloEmpresa = $tblArticuloEmpresa->getRow($listDatos);

                                                if ($rsArticuloEmpresa !== FALSE) {
                                                    if ($rsEmpresaOrganizancion['emo_id'] == $idAlmacen) {
                                                        $forzarRegistro = FALSE;
                                                    }

                                                    //$listDatos = array('ars_emp_id' => $rsEmpresa['emp_id'], 'ars_emo_id' => $rsEmpresaOrganizancion['emo_id'], 'ars_art_codigo' => $rsSqlStock['STCODIGO']);
                                                    $listDatos = array('ars_emp_id' => $rsEmpresa['emp_id'], 'ars_emo_id' => $rsEmpresaOrganizancion['emo_id'], 'ars_art_id' => $idArticulo);

                                                    $rsArticuloStock = $tblArticuloStock->getRow($listDatos);

                                                    if ($rsArticuloStock !== FALSE) {
                                                        $datosArticuloStock = array(
                                                            'ars_disponible' => $rsSqlStock['STSKDIS'],
                                                            'ars_precio' => $rsSqlStock['STKPREPRO'],
                                                            'ars_ultimo' => $rsSqlStock['STKPREULT']
                                                        );

                                                        $tblArticuloStock->update($datosArticuloStock, array('conditions' => 'ars_id = ?', 'bind' => array($rsArticuloStock['ars_id'])));
                                                    } else {
                                                        $datosArticuloStock = array(
                                                            'ars_emp_id' => $rsEmpresa['emp_id'],
                                                            'ars_art_id' => $idArticulo,
                                                            'ars_emo_id' => $rsEmpresaOrganizancion['emo_id'],
                                                            'ars_art_codigo' => trim($rsSqlStock['STCODIGO']),
                                                            'ars_disponible' => $rsSqlStock['STSKDIS'],
                                                            'ars_precio' => $rsSqlStock['STKPREPRO'],
                                                            'ars_ultimo' => $rsSqlStock['STKPREULT']
                                                        );

                                                        $idArticuloStock = $tblArticuloStock->insert($datosArticuloStock);
                                                    }
                                                }
                                            }
                                        }
                                    }

                                    //forzar el registro
                                    if ($forzarRegistro) {
                                        $listDatos = array('ars_emp_id' => $rsEmpresa['emp_id'], 'ars_emo_id' => $idAlmacen, 'ars_art_id' => $idArticulo);

                                        $rsArticuloStock = $tblArticuloStock->getRow($listDatos);

                                        if ($rsArticuloStock === FALSE) {
                                            $datosArticuloStock = array(
                                                'ars_emp_id' => $rsEmpresa['emp_id'],
                                                'ars_art_id' => $idArticulo,
                                                'ars_emo_id' => $idAlmacen,
                                                'ars_art_codigo' => $codigoArticulo,
                                                'ars_disponible' => 0,
                                                'ars_precio' => 0,
                                                'ars_ultimo' => 0
                                            );
                                            //var_dump($datosArticuloStock);
                                            $idArticuloStock = $tblArticuloStock->insert($datosArticuloStock);
                                        }
                                    }

                                    $response = ['status' => 2, 'articulo_id' => $idArticulo, 'msj' => 'Se ha completado exitosamente, el proceso de actualizacion'];

                                    echo json_encode($response);
                                }
                            } else {
                                $response = ['status' => 1, 'msj' => 'No esta bien definido los datos necesarios para el filtrado'];

                                echo json_encode($response);
                            }
                        }
                    } else {
                        $response = ['status' => 1, 'msj' => 'Código deshabilitado'];

                        echo json_encode($response);
                    }
                } else {
                    $response = ['status' => 1, 'msj' => 'No se encuentra el código en la empresa indicada'];

                    echo json_encode($response);
                }
            }
        } else {
            $response = ['status' => 1, 'msj' => 'No estan definido los datos necesarios'];

            echo json_encode($response);
        }
        exit();
    }

    private function syncCentroCosto()
    {
        $tblEmpresa = new Empresas_Ds_Empresa();
        $listDatos = array('emp_estado'     => 1);
        $rsEmpresas = $tblEmpresa->getAll($listDatos);

        $niveles = array('2' => 1, '4' => 2, '6' => 3, '8' => 4, '10' => 5, '12' => 6);

        if ($rsEmpresas !== FALSE) {
            $tblEmpresaCentroCosto = new Empresas_Ds_EmpresaCentroCosto();

            foreach ($rsEmpresas as $rsEmpresa) {
                $rsSqlCentroCostos = (new Fw_Ds_MsSqlPivot())->mainGetAll('_MAIN_FETCH_ALL', $rsEmpresa['emp_codigo'] . 'BDCONTABILIDAD', 'CENTRO_COSTOS');

                if (count($rsSqlCentroCostos) > 0) {
                    foreach ($rsSqlCentroCostos as $item) {
                        $rsEmpresaCentroCosto = $tblEmpresaCentroCosto->getRow(array('ecc_emp_id' => $rsEmpresa['emp_id'], 'ecc_codigo' => trim($item['CENCOST_CODIGO'])));

                        if ($rsEmpresaCentroCosto === FALSE) {
                            $datosCentroCosto = array(
                                'ecc_emp_id' => $rsEmpresa['emp_id'],
                                'ecc_codigo' => trim($item['CENCOST_CODIGO']),
                                'ecc_descripcion' => trim(bmgIsoToUtf($item['CENCOST_DESCRIPCION'])),
                                'ecc_transferencia' => $item['CENCOST_TRANSFERENCIA'],
                                'ecc_opcion' => $item['CENCOST_OPCION'],
                                'ecc_nivel' => $niveles[strlen($item['CENCOST_CODIGO'])],
                                'ecc_estado' => 1
                            );

                            $idCC = $tblEmpresaCentroCosto->insert($datosCentroCosto);

                            var_dump($idCC);
                        } else {
                            $datosCentroCosto = ['ecc_descripcion' => trim(bmgIsoToUtf($item['CENCOST_DESCRIPCION']))];

                            $tblEmpresaCentroCosto->update($datosCentroCosto, ['conditions' => 'ecc_id = ?', 'bind' => [$rsEmpresaCentroCosto['ecc_id']]]);

                            var_dump(trim(bmgIsoToUtf($item['CENCOST_DESCRIPCION'])));
                        }
                    }
                }
            }
        }
        exit();
    }

    private function syncArticuloTipo()
    {
        $tblEmpresa = new Empresas_Ds_Empresa();
        $listDatos = array('emp_estado' => 1);
        $rsEmpresas = $tblEmpresa->getAll($listDatos);

        if ($rsEmpresas) {
            foreach ($rsEmpresas as $rsEmpresa) {
                $rsSqlArticulosTipos = (new Fw_Ds_MsSqlPivot())->mainGetAll('_MAIN_FETCH_ALL', $rsEmpresa['emp_codigo'] . 'BDCOMUN', 'TIPO_ARTICULO');

                if (count($rsSqlArticulosTipos) > 0) {
                    foreach ($rsSqlArticulosTipos as $rsSqlArticuloTipo) {
                        $tblArticuloTipo = new Articulos_Ds_ArticuloTipo();

                        $tblArticuloTipoEmpresa = new Articulos_Ds_ArticuloTipoEmpresa();

                        $listDatos = array('ati_codigo' => $rsSqlArticuloTipo['COD_TIPO']);

                        $rsArticuloTipo = $tblArticuloTipo->getRow($listDatos);

                        if ($rsArticuloTipo !== FALSE) {
                            $listDatos = array('ate_emp_id' => $rsEmpresa['emp_id'], 'ate_ati_id' => $rsArticuloTipo['ati_id']);

                            if (!$tblArticuloTipoEmpresa->rowExists($listDatos)) {
                                $aliasTipo = '';

                                if (trim(bmgIsoToUtf($rsSqlArticuloTipo['DES_TIPO'])) != trim($rsArticuloTipo['ati_nombre'])) {
                                    $aliasTipo = trim(bmgIsoToUtf($rsSqlArticuloTipo['DES_TIPO']));
                                }

                                $datosArticuloTipoEmpresa = array(
                                    'ate_emp_id' => $rsEmpresa['emp_id'],
                                    'ate_ati_id' => $rsArticuloTipo['ati_id'],
                                    'ate_alias' => $aliasTipo
                                );

                                $tblArticuloTipoEmpresa->insert($datosArticuloTipoEmpresa);
                            }
                        } else {
                            $datosArticuloTipo = array(
                                'ati_codigo' => $rsSqlArticuloTipo['COD_TIPO'],
                                'ati_nombre' => trim(bmgIsoToUtf($rsSqlArticuloTipo['DES_TIPO'])),
                                'ati_estado' => 1
                            );

                            $idArticuloTipo = $tblArticuloTipo->insert($datosArticuloTipo);

                            if ($idArticuloTipo !== FALSE) {
                                $datosArticuloTipoEmpresa = array(
                                    'ate_emp_id' => $rsEmpresa['emp_id'],
                                    'ate_ati_id' => $idArticuloTipo,
                                );

                                $tblArticuloTipoEmpresa->insert($datosArticuloTipoEmpresa);
                            }

                            var_dump($idArticuloTipo);
                        }
                    }
                }
            }
        }
        exit();
    }

    private function syncarticulolinea()
    {
        $tblEmpresa = new Empresas_Ds_Empresa();
        $listDatos = array('emp_estado' => 1);
        $rsEmpresas = $tblEmpresa->getAll($listDatos);

        if ($rsEmpresas) {
            foreach ($rsEmpresas as $rsEmpresa) {
                $rsSqlArticulosLineas = (new Fw_Ds_MsSqlPivot())->mainGetAll('_MAIN_FETCH_ALL', $rsEmpresa['emp_codigo'] . 'BDCOMUN', 'LINEAS');

                if (count($rsSqlArticulosLineas) > 0) {
                    foreach ($rsSqlArticulosLineas as $rsSqlArticuloLinea) {
                        $tblArticuloFamiliaEmpresa = new Articulos_Ds_ArticuloFamiliaEmpresa();

                        $listDatos = array('afe_emp_id' => $rsEmpresa['emp_id'], 'afa_codigo' => $rsSqlArticuloLinea['FAM_CODIGO']);

                        $rsArticuloFamiliaEmpresa = $tblArticuloFamiliaEmpresa->getRow($listDatos);

                        if ($rsArticuloFamiliaEmpresa !== FALSE) {
                            $tblArticuloLinea  = new Articulos_Ds_ArticuloLinea();

                            $tblArticuloLineaEmpresa = new Articulos_Ds_ArticuloLineaEmpresa();

                            $listDatos = array('ali_afa_id' => $rsArticuloFamiliaEmpresa['afa_id'], 'ali_codigo' => $rsSqlArticuloLinea['LIN_CODIGO']);

                            $rsArticuloLinea = $tblArticuloLinea->getRow($listDatos);

                            if ($rsArticuloLinea !== FALSE) {
                                $listDatos = array('ale_emp_id' => $rsEmpresa['emp_id'], 'ale_ali_id' => $rsArticuloLinea['ali_id']);

                                if (!$tblArticuloLineaEmpresa->rowExists($listDatos)) {
                                    $aliasLinea = '';

                                    if (trim(bmgIsoToUtf($rsSqlArticuloLinea['LIN_NOMBRE'])) != trim($rsArticuloLinea['ali_nombre'])) {
                                        $aliasLinea = trim(bmgIsoToUtf($rsSqlArticuloLinea['LIN_NOMBRE']));
                                    }

                                    $datosArticuloLineaEmpresa = array(
                                        'ale_emp_id' => $rsEmpresa['emp_id'],
                                        'ale_ali_id' => $rsArticuloLinea['ali_id'],
                                        'ale_alias' => $aliasLinea
                                    );

                                    $idArticuloLineaEmpresa = $tblArticuloLineaEmpresa->insert($datosArticuloLineaEmpresa);
                                }
                            } else {
                                $datosArticuloLinea = array(
                                    'ali_afa_id' => $rsArticuloFamiliaEmpresa['afa_id'],
                                    'ali_codigo' => $rsSqlArticuloLinea['LIN_CODIGO'],
                                    'ali_nombre' => trim(bmgIsoToUtf($rsSqlArticuloLinea['LIN_NOMBRE'])),
                                );

                                $idArticuloLinea = $tblArticuloLinea->insert($datosArticuloLinea);

                                if ($idArticuloLinea !== FALSE) {
                                    $datosArticuloLineaEmpresa = array(
                                        'ale_emp_id' => $rsEmpresa['emp_id'],
                                        'ale_ali_id' => $idArticuloLinea
                                    );

                                    $idArticuloLineaEmpresa = $tblArticuloLineaEmpresa->insert($datosArticuloLineaEmpresa);
                                }

                                var_dump($idArticuloLinea);
                            }
                        }
                    }
                }
            }
        }
        exit();
    }

    private function syncArticuloGrupo()
    {
        $tblEmpresa = new Empresas_Ds_Empresa();
        $listDatos = array('emp_estado' => 1);
        $rsEmpresas = $tblEmpresa->getAll($listDatos);

        if ($rsEmpresas) {
            foreach ($rsEmpresas as $rsEmpresa) {
                $rsSqlArticulosGrupos = (new Fw_Ds_MsSqlPivot())->mainGetAll('_MAIN_FETCH_ALL', $rsEmpresa['emp_codigo'] . 'BDCOMUN', 'GRUPO');

                if (count($rsSqlArticulosGrupos) > 0) {
                    foreach ($rsSqlArticulosGrupos as $rsSqlArticuloGrupo) {
                        $tblArticuloFamiliaEmpresa = new Articulos_Ds_ArticuloFamiliaEmpresa();

                        $listDatos = array('afe_emp_id' => $rsEmpresa['emp_id'], 'afa_codigo' => $rsSqlArticuloGrupo['FAM_CODIGO']);

                        $rsArticuloFamiliaEmpresa = $tblArticuloFamiliaEmpresa->getRow($listDatos);

                        if ($rsArticuloFamiliaEmpresa !== FALSE) {
                            $tblArticuloLineaEmpresa = new Articulos_Ds_ArticuloLineaEmpresa();

                            $listDatos = array('ale_emp_id' => $rsEmpresa['emp_id'], 'ali_codigo' => $rsSqlArticuloGrupo['LIN_CODIGO']);

                            $rsArticuloLineaEmpresa = $tblArticuloLineaEmpresa->getRow($listDatos);

                            if ($rsArticuloLineaEmpresa !== FALSE) {
                                $tblArticuloGrupo = new Articulos_Ds_ArticuloGrupo();

                                $tblArticuloGrupoEmpresa = new Articulos_Ds_ArticuloGrupoEmpresa();

                                $listDatos = array('agr_afa_id' => $rsArticuloFamiliaEmpresa['afa_id'], 'agr_ali_id' => $rsArticuloLineaEmpresa['ali_id'], 'agr_codigo' => $rsSqlArticuloGrupo['GRU_CODIGO']);

                                $rsArticuloGrupo = $tblArticuloGrupo->getRow($listDatos);

                                if ($rsArticuloGrupo !== FALSE) {
                                    $listDatos = array('age_emp_id' => $rsEmpresa['emp_id'], 'age_agr_id' => $rsArticuloGrupo['agr_id']);

                                    if (!$tblArticuloGrupoEmpresa->rowExists($listDatos)) {
                                        $aliasGrupo = '';

                                        if (trim(bmgIsoToUtf($rsSqlArticuloGrupo['GRU_NOMBRE'])) != trim($rsArticuloGrupo['agr_nombre'])) {
                                            $aliasGrupo = trim(bmgIsoToUtf($rsSqlArticuloGrupo['GRU_NOMBRE']));
                                        }

                                        $datosArticuloGrupoEmpresa = array(
                                            'age_emp_id' => $rsEmpresa['emp_id'],
                                            'age_agr_id' => $rsArticuloGrupo['agr_id'],
                                            'age_alias' => $aliasGrupo
                                        );

                                        $idArticuloGrupoEmpresa = $tblArticuloGrupoEmpresa->insert($datosArticuloGrupoEmpresa);
                                    }
                                } else {
                                    $datosArticuloGrupo = array(
                                        'agr_afa_id' => $rsArticuloFamiliaEmpresa['afa_id'],
                                        'agr_ali_id' => $rsArticuloLineaEmpresa['ali_id'],
                                        'agr_codigo' => $rsSqlArticuloGrupo['GRU_CODIGO'],
                                        'agr_nombre' => trim(bmgIsoToUtf($rsSqlArticuloGrupo['GRU_NOMBRE'])),
                                    );

                                    $idArticuloGrupo = $tblArticuloGrupo->insert($datosArticuloGrupo);

                                    if ($idArticuloGrupo !== FALSE) {
                                        $datosArticuloGrupoEmpresa = array(
                                            'age_emp_id' => $rsEmpresa['emp_id'],
                                            'age_agr_id' => $idArticuloGrupo
                                        );

                                        $idArticuloGrupoEmpresa = $tblArticuloGrupoEmpresa->insert($datosArticuloGrupoEmpresa);
                                    }

                                    var_dump($idArticuloGrupo);
                                }
                            }
                        }
                    }
                }
            }
        }
        exit();
    }

    private function syncArticuloFamilia()
    {
        $tblEmpresa = new Empresas_Ds_Empresa();
        $listDatos = array('emp_estado' => 1);
        $rsEmpresas = $tblEmpresa->getAll($listDatos);

        if ($rsEmpresas) {
            foreach ($rsEmpresas as $rsEmpresa) {
                $rsSqlArticulosFamilias = (new Fw_Ds_MsSqlPivot())->mainGetAll('_MAIN_FETCH_ALL', $rsEmpresa['emp_codigo'] . 'BDCOMUN', 'FAMILIA');

                if (count($rsSqlArticulosFamilias) > 0) {
                    foreach ($rsSqlArticulosFamilias as $rsSqlArticuloFamilia) {
                        $tblArticuloFamilia = new Articulos_Ds_ArticuloFamilia();

                        $tblArticuloFamiliaEmpresa = new Articulos_Ds_ArticuloFamiliaEmpresa();

                        $listDatos = array('afa_codigo' => $rsSqlArticuloFamilia['FAM_CODIGO']);

                        $rsArticuloFamilia = $tblArticuloFamilia->getRow($listDatos);

                        if ($rsArticuloFamilia !== FALSE) {
                            $listDatos = array('afe_emp_id' => $rsEmpresa['emp_id'], 'afe_afa_id' => $rsArticuloFamilia['afa_id']);

                            if (!$tblArticuloFamiliaEmpresa->rowExists($listDatos)) {
                                $aliasFamilia = '';

                                if (trim(bmgIsoToUtf($rsSqlArticuloFamilia['FAM_NOMBRE'])) != trim($rsArticuloFamilia['afa_nombre'])) {
                                    $aliasFamilia = trim(bmgIsoToUtf($rsSqlArticuloFamilia['FAM_NOMBRE']));
                                }

                                $datosArticuloFamiliaEmpresa = array(
                                    'afe_emp_id' => $rsEmpresa['emp_id'],
                                    'afe_afa_id' => $rsArticuloFamilia['afa_id'],
                                    'afe_alias' => $aliasFamilia
                                );

                                $idArticuloFamiliaEmpresa = $tblArticuloFamiliaEmpresa->insert($datosArticuloFamiliaEmpresa);
                            }
                        } else {
                            $datosArticuloFamilia = array(
                                'afa_codigo' => $rsSqlArticuloFamilia['FAM_CODIGO'],
                                'afa_nombre' => trim(bmgIsoToUtf($rsSqlArticuloFamilia['FAM_NOMBRE'])),
                                'afa_estado' => 1
                            );

                            $idArticuloFamilia = $tblArticuloFamilia->insert($datosArticuloFamilia);

                            if ($idArticuloFamilia !== FALSE) {
                                $datosArticuloFamiliaEmpresa = array(
                                    'afe_emp_id' => $rsEmpresa['emp_id'],
                                    'afe_afa_id' => $idArticuloFamilia
                                );

                                $idArticuloFamiliaEmpresa = $tblArticuloFamiliaEmpresa->insert($datosArticuloFamiliaEmpresa);
                            }

                            var_dump($idArticuloFamilia);
                        }
                    }
                }
            }
        }

        exit();
    }

    private function syncAlmacen()
    {
        $tblEmpresa = new Empresas_Ds_Empresa();

        $rsEmpresas = $tblEmpresa->getAll();

        if ($rsEmpresas) {
            foreach ($rsEmpresas as $rsEmpresa) {
                $rsSqlAlmacenes = (new Fw_Ds_MsSqlPivot())->mainGetAll('_MAIN_FETCH_ALL', $rsEmpresa['emp_codigo'] . 'BDCOMUN', 'TABALM');

                if (count($rsSqlAlmacenes)) {
                    foreach ($rsSqlAlmacenes as $rsSqlAlmacen) {
                        $tipoEmpresa = '';

                        $tblAlmacen = new Empresas_Ds_EmpresaOrganizacion();
                        $listDatos = array('emo_emp_id' => $rsEmpresa['emp_id'], 'emo_codigo' => $rsSqlAlmacen['TAALMA']);

                        if (!$tblAlmacen->rowExists($listDatos)) {
                            if (trim($rsSqlAlmacen['ATIPO']) != '') {
                                $tblArticuloTipoEmpresa = new Articulos_Ds_ArticuloTipoEmpresa();

                                $listDatos = array('ate_emp_id' => $rsEmpresa['emp_id'], 'ati_codigo' => $rsSqlAlmacen['ATIPO']);

                                $rsArticuloTipoEmpresa = $tblArticuloTipoEmpresa->getRow($listDatos);

                                if ($rsArticuloTipoEmpresa !== FALSE) {
                                    $tipoAlmacen = $rsArticuloTipoEmpresa->ati_id;
                                }
                            }

                            $fechaRegistro = new DateTime();

                            $datosAlmacen = array(
                                'emo_emp_id'            => $rsEmpresa['emp_id'],
                                'emo_codigo'            => $rsSqlAlmacen['TAALMA'],
                                'emo_organizacion'      => trim(bmgIsoToUtf($rsSqlAlmacen['TADESCRI'])),
                                'emo_descripcion'       => trim(bmgIsoToUtf($rsSqlAlmacen['TADISTRI'])),
                                'emo_direccion'         => trim(bmgIsoToUtf($rsSqlAlmacen['TADIRECC'])),
                                'emo_telefono'          => trim($rsSqlAlmacen['TATELEFO']),
                                'emo_padre_id'          => 0,
                                'emo_principal_id'      => 0,
                                'emo_estado'            => 1,
                                'emo_ati_id'            => $tipoAlmacen != '' ? $tipoAlmacen : NULL,
                                'emo_tactlnum_'         => $rsSqlAlmacen['TACTLNUM'],
                                'emo_tipo_almacen_'     => $rsSqlAlmacen['TIPO_ALMACEN'],
                                'emo_fecha_registro'    => $fechaRegistro->format('Y-m-d'),
                                'emo_hora_registro'     => $fechaRegistro->format('H:i:s')
                            );

                            $idAlmacen = $tblAlmacen->insert($datosAlmacen);

                            var_dump($idAlmacen);
                        }
                    }
                }
            }
        }
        exit();
    }

    private function syncEmpresa()
    {
        $rsEmpresas = mainGetAll('_MAIN_FETCH_ALL', 'BDWENCO', 'EMPRESA');

        echo json_encode($rsEmpresas);

        exit();
        if (count($rsEmpresas) > 0) {
            $fechaRegistro = new DateTime();

            foreach ($rsEmpresas as $rsEmpresa) {
                $tblEmpresa = new Empresas_Ds_Empresa();

                $listDatos = array('emp_codigo' => $rsEmpresa['EMP_CODIGO']);

                if (!$tblEmpresa->rowExists($listDatos)) {
                    $datosEmpresa = array(
                        'emp_codigo'            => $rsEmpresa['EMP_CODIGO'],
                        'emp_tdi_id'            => 7,
                        'emp_tdi_codigo'        => $rsEmpresa['TIPODOC_CODIGO'],
                        'emp_nombre'            => bmgIsoToUtf($rsEmpresa['EMP_RAZON_NOMBRE']),
                        'emp_razon_social'      => bmgIsoToUtf($rsEmpresa['EMP_RAZON_NOMBRE']),
                        'emp_ruc'               => $rsEmpresa['EMP_RUC_DOCUMENTO'],
                        'emp_direccion'         => bmgIsoToUtf($rsEmpresa['EMP_DIRECCION']),
                        'emp_estado'            => 1,
                        'emp_fecha_registro'    => $fechaRegistro->format('Y-m-d'),
                        'emp_hora_registro'     => $fechaRegistro->format('H:i:s')
                    );

                    $idEmpresa = $tblEmpresa->insert($datosEmpresa);

                    echo $idEmpresa;
                }
            }
        }


        exit();
    }

    private function test18012022_1()
    {
        unset($output);
        exec('php -f ' . DOC_ROOT . DS . 'sync' . DS . "syncAlmacen.php", $output, $status);
        exit();
        $rsSqlAlmacenes = (new Fw_Ds_MsSqlPivot())->mainGetAll('_MAIN_FETCH_ALL', '042' . 'BDCOMUN', 'TABALM');
        echo count($rsSqlAlmacenes);
        echo "<pre>";
        var_dump($rsSqlAlmacenes);
        echo "</pre>";
        exit();
    }

    private function test17012022()
    {

        $idFondo = 6261;

        $volt = new Volt();
        $volt->test_the_if = true;

        $tblEmpresa = new Empresas_Ds_Empresa();
        $tblLocalidad = new Main_Ds_Localidad();
        $tblEmpresaArea = new Empresas_Ds_EmpresaArea();
        $tblPrpTipoPago = new Programacion_Ds_PrpTipoPago();
        $tblPrpFormaPago = new Programacion_Ds_PrpFormaPago();
        $tblFctTipoMoneda = new Facturacion_Ds_FctTipoMoneda();
        $tblUsuario = new Usuarios_Ds_Usuario();
        $tblPersona = new Personas_Ds_Persona();
        $tblPeriodo = new Main_Ds_Periodo();
        $tblPeriodoSemanaIso = new Main_Ds_PeriodoSemanaIso();
        $tblPrioridad = new Main_Ds_Prioridad();
        $tblUsuarioModulo = new Usuarios_Ds_UsuarioModulo();
        $tblPersonaPersona = new Personas_Ds_PersonaPersona();
        $tblFondoTipo = new Fondos_Ds_FondoTipo();
        $tblFondo = new Fondos_Ds_Fondo();
        $tblFondoDetalle = new Fondos_Ds_FondoDetalle();
        $tblFondoAccion = new Fondos_Ds_FondoAccion();

        $rsFondo = $tblFondo->getRow(['fon_id' => $idFondo]);

        $rsFondoTotal = $tblFondo->getNumeroSumatoriaItemsFondo($idFondo);

        $fechaRegistro = new DateTime($rsFondo['fon_fecha_registro'] . ' ' . $rsFondo['fon_hora_registro']);

        if ($rsFondo !== FALSE) {
            switch ($rsFondo['fon_estado']) {
                case FONDO_ESTADO_ID_REGISTRADA:
                    $estadoFondo = FONDO_ESTADO_FORMAT_REGISTRADO;
                    break;
                case FONDO_ESTADO_ID_INGRESADO:
                    $estadoFondo = FONDO_ESTADO_FORMAT_INGRESADO;
                    break;
                case FONDO_ESTADO_ID_APROBADO:
                    $estadoFondo = FONDO_ESTADO_FORMAT_APROBADO;
                    break;
                case FONDO_ESTADO_ID_DESAPROBADO:
                    $estadoFondo = FONDO_ESTADO_FORMAT_DESAPROBADO;
                    break;
                case FONDO_ESTADO_ID_EN_PROCESO:
                    $estadoFondo = FONDO_ESTADO_FORMAT_EN_PROCESO;
                    break;
                case FONDO_ESTADO_ID_CANCELADO:
                    $estadoFondo = FONDO_ESTADO_FORMAT_CANCELADO;
                    break;
                case FONDO_ESTADO_ID_COMPLETADO:
                    $estadoFondo = FONDO_ESTADO_FORMAT_COMPLETADO;
                    break;
                case 7:
                    $estadoFondo = FONDO_ESTADO_FORMAT_APROBADO;
                    break;
            }

            $rsFondo['fon_estado_format'] = $estadoFondo;

            $rsPersonaCreador = $tblUsuario->getUsuarioPersona($rsFondo['fon_usu_id_creador']);
            $rsPersonaCreador['prs_nombres_format'] = ucwords(mb_strtolower($rsPersonaCreador['prs_nombres']));
            $rsPersonaCreador['prs_apellido_paterno_format'] = ucwords(mb_strtolower($rsPersonaCreador['prs_apellido_paterno']));
            $rsPersonaCreador['prs_apellido_materno_format'] = ucwords(mb_strtolower($rsPersonaCreador['prs_apellido_materno']));
            $rsPersonaCreador['prs_cargo_format'] = ucwords(mb_strtolower($rsPersonaCreador['emc_cargo']));
            $rsPersonaCreador['foa_tipo_registrado'] = 'REGISTRADO';
            $rsPersonaCreador['fon_fecha_registro_format'] = $fechaRegistro->format('d/m/Y');
            $rsPersonaCreador['fon_hora_registro_format'] = $fechaRegistro->format('H:i:s');

            $rsEmpresa = $tblEmpresa->getRow(array('emp_id' => $rsFondo['fon_emp_id']));
            $rsLocalidad = $tblLocalidad->getRow(array('loc_id' => $rsFondo['fon_loc_id']));
            $rsEmpresaArea = $tblEmpresaArea->getRow(array('ema_id' => $rsFondo['fon_ema_id']));
            $rsPrpTipoPago = $tblPrpTipoPago->getRow(['ptp_id' => $rsFondo['fon_ptp_id']]);
            $rsPrpFormaPago = $tblPrpFormaPago->getRow(['pfp_id' => $rsFondo['fon_pfp_id']]);
            $rsFctTipoMoneda = $tblFctTipoMoneda->getRow(['tim_id' => $rsFondo['fon_tim_id']]);
            $rsPeriodo = $tblPeriodo->getRow(['prd_id' => $rsFondo['fon_prd_id']]);
            $rsPeriodoSemanaIso = $tblPeriodoSemanaIso->getPeriodoSemanaActual($rsFondo['fon_pdi_id']);

            $rsFondoDetalle = $tblFondoDetalle->getFondoItems($rsFondo['fon_id']);

            $rsFondoAcciones = $tblFondoAccion->getAllInOrder(['foa_fon_id' => $idFondo], 'foa_id');

            $listaPersonaAcciones = [];

            if (count($rsFondoAcciones) > 0) {
                foreach ($rsFondoAcciones as $itemAccion) {
                    $rsPersona = $tblUsuario->getUsuarioPersona($itemAccion['foa_usu_id_creador']);

                    $rsPersona['prs_nombres_format'] = ucwords(mb_strtolower($rsPersona['prs_nombres']));
                    $rsPersona['prs_apellido_paterno_format'] = ucwords(mb_strtolower($rsPersona['prs_apellido_paterno']));
                    $rsPersona['prs_apellido_materno_format'] = ucwords(mb_strtolower($rsPersona['prs_apellido_materno']));
                    $rsPersona['prs_cargo_format'] = ucwords(mb_strtolower($rsPersona['emc_cargo']));

                    $fechaAccion = new DateTime($itemAccion['foa_fecha_registro'] . ' ' . $itemAccion['foa_hora_registro']);
                    $rsPersona['foa_fecha_registro_format'] = $fechaAccion->format('d/m/Y');
                    $rsPersona['foa_hora_registro_format'] = $fechaAccion->format('H:i:s');

                    if ($itemAccion['foa_tipo'] == FONDO_ESTADO_ID_INGRESADO) {
                        $rsPersona['foa_tipo_format'] = FONDO_ESTADO_FORMAT_INGRESADO;
                    }
                    if ($itemAccion['foa_tipo'] == FONDO_ESTADO_ID_APROBADO) {
                        $rsPersona['foa_tipo_format'] = FONDO_ESTADO_FORMAT_APROBADO;
                    }
                    if ($itemAccion['foa_tipo'] == FONDO_ESTADO_ID_DESAPROBADO) {
                        $rsPersona['foa_tipo_format'] = FONDO_ESTADO_FORMAT_DESAPROBADO;
                    }
                    if ($itemAccion['foa_tipo'] == FONDO_ESTADO_ID_EN_PROCESO) {
                        $rsPersona['foa_tipo_format'] = FONDO_ESTADO_FORMAT_EN_PROCESO;
                    }
                    if ($itemAccion['foa_tipo'] == FONDO_ESTADO_ID_CANCELADO) {
                        $rsPersona['foa_tipo_format'] = FONDO_ESTADO_FORMAT_CANCELADO;
                    }
                    if ($itemAccion['foa_tipo'] == FONDO_ESTADO_ID_COMPLETADO) {
                        $rsPersona['foa_tipo_format'] = FONDO_ESTADO_FORMAT_COMPLETADO;
                    }
                    if ($itemAccion['foa_observacion'] != '') {
                        $rsPersona['foa_observacion'] = $itemAccion['foa_observacion'];
                    }

                    $listaPersonaAcciones[] = $rsPersona;
                }
            }

            $rsPrioridad = $tblPrioridad->getRow(['pri_id' => $rsFondo['fon_pri_id']]);
            $rsFondoTipo = $tblFondoTipo->getRow(['fot_id' => $rsFondo['fon_fot_id']]);
            $montoEstimadoFondo = 0;
            $finalizarFondo = false;
            if ($rsFondoTipo['fot_id'] == 3) {
                $cantDocumentos = count($rsFondoDetalle);
                $cantAprobados = 0;

                $sumaFondoDetalle = 0;
                foreach ($rsFondoDetalle as $key => $fondoDetalle) {
                    $sumaFondoDetalle += $fondoDetalle['monto_estimado'];
                    $montoEstimadoFondo += $fondoDetalle['monto_estimado'];
                    $ordenPago = (new R())->get(TBL_DCN_DOCUMENTO, 'dcu_id', $fondoDetalle['dcu_id']);
                    if ($ordenPago->dcu_estado == DCN_DOCUMENTO_ESTADO_ID_REGISTRADO) {
                        $rsFondoDetalle[$key]['estado_orden_pago'] = DCN_DOCUMENTO_ESTADO_ID_REGISTRADO;
                        $rsFondoDetalle[$key]['estado_formato_orden_pago'] = '<div class="mdl-status-box mdl-color-silver-box"><p class="mdl-text-status-box">' . DCN_DOCUMENTO_ESTADO_FORMAT_REGISTRADO . '</p></div> ';
                    } elseif ($ordenPago->dcu_estado == DCN_DOCUMENTO_ESTADO_ID_INGRESADO) {
                        $rsFondoDetalle[$key]['estado_orden_pago'] = DCN_DOCUMENTO_ESTADO_ID_INGRESADO;
                        $rsFondoDetalle[$key]['estado_formato_orden_pago'] = '<div class="mdl-status-box mdl-color-lightblue-box"><p class="mdl-text-status-box">' . DCN_DOCUMENTO_ESTADO_FORMAT_INGRESADO . '</p></div> ';
                    } elseif ($ordenPago->dcu_estado == DCN_DOCUMENTO_ESTADO_ID_APROBADO) {
                        $rsFondoDetalle[$key]['estado_orden_pago'] = DCN_DOCUMENTO_ESTADO_ID_APROBADO;
                        $rsFondoDetalle[$key]['estado_formato_orden_pago'] = '<div class="mdl-status-box mdl-color-blue-box"><p class="mdl-text-status-box">' . DCN_DOCUMENTO_ESTADO_FORMAT_APROBADO . '</p></div> ';
                        $cantAprobados++;
                    } elseif ($ordenPago->dcu_estado == DCN_DOCUMENTO_ESTADO_ID_DESAPROBADO) {
                        $rsFondoDetalle[$key]['estado_orden_pago'] = DCN_DOCUMENTO_ESTADO_ID_DESAPROBADO;
                        $rsFondoDetalle[$key]['estado_formato_orden_pago'] = '<div class="mdl-status-box mdl-color-red-box"><p class="mdl-text-status-box">' . DCN_DOCUMENTO_ESTADO_FORMAT_DESAPROBADO . '</p></div> ';
                    } elseif ($ordenPago->dcu_estado == DCN_DOCUMENTO_ESTADO_ID_VERIFICADO) {
                        $rsFondoDetalle[$key]['estado_orden_pago'] = DCN_DOCUMENTO_ESTADO_ID_VERIFICADO;
                        $rsFondoDetalle[$key]['estado_formato_orden_pago'] = '<div class="mdl-status-box mdl-color-mustard-box"><p class="mdl-text-status-box">' . DCN_DOCUMENTO_ESTADO_FORMAT_VERIFICADO . '</p></div> ';
                    } elseif ($ordenPago->dcu_estado == DCN_DOCUMENTO_ESTADO_ID_PAGADO) {
                        $rsFondoDetalle[$key]['estado_orden_pago'] = DCN_DOCUMENTO_ESTADO_ID_PAGADO;
                        $rsFondoDetalle[$key]['estado_formato_orden_pago'] = '<div class="mdl-status-box mdl-color-green-box"><p class="mdl-text-status-box">' . DCN_DOCUMENTO_ESTADO_FORMAT_PAGADO . '</p></div> ';
                    } elseif ($ordenPago->dcu_estado == DCN_DOCUMENTO_ESTADO_ID_CANCELADO) {
                        $rsFondoDetalle[$key]['estado_orden_pago'] = DCN_DOCUMENTO_ESTADO_ID_CANCELADO;
                        $rsFondoDetalle[$key]['estado_formato_orden_pago'] = '<div class="mdl-status-box mdl-color-red-box"><p class="mdl-text-status-box">' . DCN_DOCUMENTO_ESTADO_FORMAT_CANCELADO . '</p></div> ';
                    }
                }
                $esReposicion = true;
                if ($cantAprobados == $cantDocumentos) {
                    $todosAprobados = true;
                    $editarFondoReposicion = false;
                } else {
                    $todosAprobados = false;
                    $editarFondoReposicion = true;
                }

                $tblFondoRendicion = new Fondos_Ds_FondoRendicion();
                $tblFondoRendicionArchivo = new Fondos_Ds_FondoRendicionArchivo();

                $rsFondoRendicion = $tblFondoRendicion->getRow(['fre_fon_id' => $idFondo]);

                echo "<pre>";
                var_dump($rsFondoRendicion);
                echo "</pre>";
                exit();

                $rsFondoRendicionArchivo = $tblFondoRendicionArchivo->getAll(['rar_fre_id' => $rsFondoRendicion['fre_id']]);

                $sumaFondoRendicionArchivo = 0;
                foreach ($rsFondoRendicionArchivo as $key => $item) {
                    $sumaFondoRendicionArchivo += $item['rar_importe_entregado'];
                }
                if ($sumaFondoDetalle == $sumaFondoRendicionArchivo) {
                    $finalizarFondo = true;
                } else {
                    $finalizarFondo = false;
                }
            } else {
                echo "gaaaaaaaa";
                foreach ($rsFondoDetalle as $key => $fondoDetalle) {
                    $montoEstimadoFondo += $fondoDetalle['monto_estimado'];
                    if ($fondoDetalle['dcu_estado'] == null) {
                        $rsFondoDetalle[$key]['estado_orden_pago'] = -1; //No hay documento
                        $rsFondoDetalle[$key]['estado_formato_orden_pago'] = '<div class="mdl-status-box mdl-color-silver-box"><p class="mdl-text-status-box">SIN DOCUMENTO</p></div> ';
                    } elseif ($fondoDetalle['dcu_estado'] == DCN_DOCUMENTO_ESTADO_ID_REGISTRADO) {
                        $rsFondoDetalle[$key]['estado_orden_pago'] = DCN_DOCUMENTO_ESTADO_ID_REGISTRADO;
                        $rsFondoDetalle[$key]['estado_formato_orden_pago'] = '<div class="mdl-status-box mdl-color-silver-box"><p class="mdl-text-status-box">' . DCN_DOCUMENTO_ESTADO_FORMAT_REGISTRADO . '</p></div> ';
                    } elseif ($fondoDetalle['dcu_estado'] == DCN_DOCUMENTO_ESTADO_ID_INGRESADO) {
                        $rsFondoDetalle[$key]['estado_orden_pago'] = DCN_DOCUMENTO_ESTADO_ID_INGRESADO;
                        $rsFondoDetalle[$key]['estado_formato_orden_pago'] = '<div class="mdl-status-box mdl-color-lightblue-box"><p class="mdl-text-status-box">' . DCN_DOCUMENTO_ESTADO_FORMAT_INGRESADO . '</p></div> ';
                    } elseif ($fondoDetalle['dcu_estado'] == DCN_DOCUMENTO_ESTADO_ID_APROBADO) {
                        $rsFondoDetalle[$key]['estado_orden_pago'] = DCN_DOCUMENTO_ESTADO_ID_APROBADO;
                        $rsFondoDetalle[$key]['estado_formato_orden_pago'] = '<div class="mdl-status-box mdl-color-blue-box"><p class="mdl-text-status-box">' . DCN_DOCUMENTO_ESTADO_FORMAT_APROBADO . '</p></div> ';
                    } elseif ($fondoDetalle['dcu_estado'] == DCN_DOCUMENTO_ESTADO_ID_APROBADO_ADM) {
                        $rsFondoDetalle[$key]['estado_orden_pago'] = DCN_DOCUMENTO_ESTADO_ID_APROBADO_ADM;
                        $rsFondoDetalle[$key]['estado_formato_orden_pago'] = '<div class="mdl-status-box mdl-color-bluel-box"><p class="mdl-text-status-box">' . DCN_DOCUMENTO_ESTADO_FORMAT_APROBADO_ADM . '</p></div> ';
                    } elseif ($fondoDetalle['dcu_estado'] == DCN_DOCUMENTO_ESTADO_ID_DESAPROBADO) {
                        $rsFondoDetalle[$key]['estado_orden_pago'] = DCN_DOCUMENTO_ESTADO_ID_DESAPROBADO;
                        $rsFondoDetalle[$key]['estado_formato_orden_pago'] = '<div class="mdl-status-box mdl-color-red-box"><p class="mdl-text-status-box">' . DCN_DOCUMENTO_ESTADO_FORMAT_DESAPROBADO . '</p></div> ';
                    } elseif ($fondoDetalle['dcu_estado'] == DCN_DOCUMENTO_ESTADO_ID_VERIFICADO) {
                        $rsFondoDetalle[$key]['estado_orden_pago'] = DCN_DOCUMENTO_ESTADO_ID_VERIFICADO;
                        $rsFondoDetalle[$key]['estado_formato_orden_pago'] = '<div class="mdl-status-box mdl-color-mustard-box"><p class="mdl-text-status-box">' . DCN_DOCUMENTO_ESTADO_FORMAT_VERIFICADO . '</p></div> ';
                    } elseif ($fondoDetalle['dcu_estado'] == DCN_DOCUMENTO_ESTADO_ID_ANULADO) {
                        $rsFondoDetalle[$key]['estado_orden_pago'] = DCN_DOCUMENTO_ESTADO_ID_ANULADO;
                        $rsFondoDetalle[$key]['estado_formato_orden_pago'] = '<div class="mdl-status-box mdl-color-red-box"><p class="mdl-text-status-box">' . DCN_DOCUMENTO_ESTADO_FORMAT_ANULADO . '</p></div> ';
                    } elseif ($fondoDetalle['dcu_estado'] == DCN_DOCUMENTO_ESTADO_ID_CANCELADO) {
                        $rsFondoDetalle[$key]['estado_orden_pago'] = DCN_DOCUMENTO_ESTADO_ID_CANCELADO;
                        $rsFondoDetalle[$key]['estado_formato_orden_pago'] = '<div class="mdl-status-box mdl-color-red-box"><p class="mdl-text-status-box">' . DCN_DOCUMENTO_ESTADO_FORMAT_CANCELADO . '</p></div> ';
                    } elseif ($fondoDetalle['dcu_estado'] == DCN_DOCUMENTO_ESTADO_ID_PAGADO) {
                        $rsFondoDetalle[$key]['estado_orden_pago'] = DCN_DOCUMENTO_ESTADO_ID_PAGADO;
                        $rsFondoDetalle[$key]['estado_formato_orden_pago'] = '<div class="mdl-status-box mdl-color-green-box"><p class="mdl-text-status-box">' . DCN_DOCUMENTO_ESTADO_FORMAT_PAGADO . '</p></div> ';
                    }
                }

                $esReposicion = false;
                $todosAprobados = true;
                $editarFondoReposicion = true;
            }

            $tipoUsuario = $tblUsuarioModulo->getTipoUsuario($_SESSION[FE_USER_SESSION]['usu_id'], MOD_SUB_LISTADO_FONDOS);
            $rsPersonaUsuario = $tblPersonaPersona->getListaPersonaUsuarioDependienteModulo($_SESSION[FE_USER_SESSION]['usu_prs_id'], MOD_FONDOS);

            if (count($rsPersonaUsuario) > 0) {
                foreach ($rsPersonaUsuario as $item) {
                    $listaPersonaUsuario[] = $item['usu_id'];
                }
            }

            if (in_array($rsFondo['fon_usu_id_creador'], $listaPersonaUsuario)) {
                $supervisorOperador = 1;
            } else {
                $supervisorOperador = 0;
            }

            if ($rsFondo['fon_usu_id_creador'] == $_SESSION[FE_USER_SESSION]['usu_id']) {
                $usuarioCreador = 1;
            } else {
                $usuarioCreador = 0;
            }

            // Para botones de antes y después
            $previous = $tblFondo->showPreviousFondo($idFondo, $tipoUsuario);
            $next = $tblFondo->showNextFondo($idFondo, $tipoUsuario);
            $rsFondoSustento = [];
            $totalMontoDocumentos = 0;
            if ($rsFondoTipo['fot_id'] != 3) {
                $tblFondo = new Fondos_Ds_Fondo();
                $rsFondoSustento = $tblFondo->getFondoSustento($idFondo);
                $documentosPagados = 0;
                //$entregarDinero = false;
                foreach ($rsFondoSustento as $key => $documento) {
                    $totalMontoDocumentos += $documento['importe'];
                    $rsFondoSustento[$key]['dcu_estado_format'] == 'ERROR';
                    if ($documento['dcu_estado'] == DCN_DOCUMENTO_ESTADO_ID_REGISTRADO) {
                        $rsFondoSustento[$key]['dcu_estado_format'] = '<div class="mdl-status-box mdl-color-silver-box"><p class="mdl-text-status-box">' . DCN_DOCUMENTO_ESTADO_FORMAT_REGISTRADO . '</p></div> ';
                    } elseif ($documento['dcu_estado'] == DCN_DOCUMENTO_ESTADO_ID_INGRESADO) {
                        $rsFondoSustento[$key]['dcu_estado_format'] = '<div class="mdl-status-box mdl-color-lightblue-box"><p class="mdl-text-status-box">' . DCN_DOCUMENTO_ESTADO_FORMAT_INGRESADO . '</p></div> ';
                    } elseif ($documento['dcu_estado'] == DCN_DOCUMENTO_ESTADO_ID_APROBADO) {
                        $rsFondoSustento[$key]['dcu_estado_format'] = '<div class="mdl-status-box mdl-color-blue-box"><p class="mdl-text-status-box">' . DCN_DOCUMENTO_ESTADO_FORMAT_APROBADO . '</p></div> ';
                    } elseif ($documento['dcu_estado'] == DCN_DOCUMENTO_ESTADO_ID_APROBADO_ADM) {
                        $rsFondoSustento[$key]['dcu_estado_format'] = '<div class="mdl-status-box mdl-color-bluel-box"><p class="mdl-text-status-box">' . DCN_DOCUMENTO_ESTADO_FORMAT_APROBADO_ADM . '</p></div> ';
                    } elseif ($documento['dcu_estado'] == DCN_DOCUMENTO_ESTADO_ID_DESAPROBADO) {
                        $rsFondoSustento[$key]['dcu_estado_format'] = '<div class="mdl-status-box mdl-color-red-box"><p class="mdl-text-status-box">' . DCN_DOCUMENTO_ESTADO_FORMAT_DESAPROBADO . '</p></div> ';
                        $documentosPagados++;
                        $totalMontoDocumentos -= $documento['importe'];
                    } elseif ($documento['dcu_estado'] == DCN_DOCUMENTO_ESTADO_ID_VERIFICADO) {
                        $rsFondoSustento[$key]['dcu_estado_format'] = '<div class="mdl-status-box mdl-color-mustard-box"><p class="mdl-text-status-box">' . DCN_DOCUMENTO_ESTADO_FORMAT_VERIFICADO . '</p></div> ';
                    } elseif ($documento['dcu_estado'] == DCN_DOCUMENTO_ESTADO_ID_PAGADO) {
                        $rsFondoSustento[$key]['dcu_estado_format'] = '<div class="mdl-status-box mdl-color-green-box"><p class="mdl-text-status-box">' . DCN_DOCUMENTO_ESTADO_FORMAT_PAGADO . '</p></div> ';
                        $documentosPagados++;
                    } elseif ($documento['dcu_estado'] == DCN_DOCUMENTO_ESTADO_ID_CANCELADO) {
                        $rsFondoSustento[$key]['dcu_estado_format'] = '<div class="mdl-status-box mdl-color-red-box"><p class="mdl-text-status-box">' . DCN_DOCUMENTO_ESTADO_FORMAT_CANCELADO . '</p></div> ';
                        $totalMontoDocumentos -= $documento['importe'];
                    } elseif ($documento['dcu_estado'] == DCN_DOCUMENTO_ESTADO_ID_ANULADO) {
                        $rsFondoSustento[$key]['dcu_estado_format'] = '<div class="mdl-status-box mdl-color-red-box"><p class="mdl-text-status-box">' . DCN_DOCUMENTO_ESTADO_FORMAT_ANULADO . '</p></div> ';
                        $totalMontoDocumentos -= $documento['importe'];
                        $documentosPagados++;
                    }
                }
                if ($documentosPagados == count($rsFondoSustento)) {
                    $finalizarFondo = true;
                    //$entregarDinero = true;
                }
            }

            $rsFondoArchivo = [];

            if ($rsFondo['fon_nuevo'] == 1) {
                $tblFondoArchivo = new Fondos_Ds_FondoArchivo();
                $rsFondoArchivo = $tblFondoArchivo->getAll(['far_fon_id' => $rsFondo['fon_id'], 'far_estado' => 1]);
                //$rsFondoArchivo = (new R())->getAll(TBL_FONDO_ARCHIVO, 'far_fon_id', $rsFondo['fon_id']);
                foreach ($rsFondoArchivo as $key => $archivo) {
                    $rsFondoArchivo[$key] = $archivo = (array) $archivo;
                    $fechaRegistro = new DateTime($archivo['far_fecha_registro']);
                    $fechaRegistro = $fechaRegistro->format('d/m/Y');
                    $rsFondoArchivo[$key]["far_fecha_registro"] = $fechaRegistro;
                }
                $saldoAFavor = $totalMontoDocumentos - $montoEstimadoFondo;
                $entregarDinero = true;
                if (count($rsFondoSustento) > 0) {
                    if ($saldoAFavor > 0) {
                        $saldoAFavor = '<p><small><strong>Reembolso:</strong></small>
                                        <h6><span style="color: #2ECC71;">' . number_format((float) $saldoAFavor, 2, '.', '') . '</span></h6>';
                    } elseif ($saldoAFavor < 0) {
                        $saldoAFavor = '<p><small><strong>Monto por devolver:</strong></small>
                                        <h6><span style="color: #E74C3C;">' . number_format((float) $saldoAFavor, 2, '.', '') . '</span></h6>';
                    } else {
                        $saldoAFavor = '';
                        $entregarDinero = false;
                    }
                } else {
                    $saldoAFavor = '';
                    $entregarDinero = false;
                }
            }

            $tblFondoRendicion = new Fondos_Ds_FondoRendicion();
            $rsFondoRendicion = $tblFondoRendicion->getRow(['fre_fon_id' => $idFondo]);
            $volt->rsFondoRendicion = $rsFondoRendicion;

            if ($rsFondo['fon_nuevo'] == 1) {
                $tblFondoRendicion = new Fondos_Ds_FondoRendicion();
                $tblFondoRendicionArchivo = new Fondos_Ds_FondoRendicionArchivo();

                $rsFondoRendicion = $tblFondoRendicion->getRow(['fre_nuevo_fondo' => 1, 'fre_fon_id' => $idFondo]);
                $countFondoRendicionArchivo = $tblFondoRendicionArchivo->getTotalArchivosAdjuntos($rsFondoRendicion['fre_id']);
                if ($countFondoRendicionArchivo != 0) {
                    $montoEntregado = $tblFondoRendicionArchivo->getSumatoriaArchivosAdjuntos($rsFondoRendicion['fre_id']);
                    $montoEntregado = $montoEntregado['monto_total'];
                    $saldoAFavor = $totalMontoDocumentos - $montoEntregado;

                    if ($saldoAFavor > 0) {
                        $saldoAFavor = '<p><small><strong>Reembolso:</strong></small>
                                        <h6><span style="color: #2ECC71;">' . number_format((float) $saldoAFavor, 2, '.', '') . '</span></h6>';
                    } elseif ($saldoAFavor < 0) {
                        $saldoAFavor = '<p><small><strong>Monto por devolver:</strong></small>
                                        <h6><span style="color: #E74C3C;">' . number_format((float) $saldoAFavor, 2, '.', '') . '</span></h6>';
                    }

                    $volt->montoEntregado = $montoEntregado;
                }

                $volt->rsFondoRendicion = $rsFondoRendicion;
                $volt->countFondoRendicionArchivo = $countFondoRendicionArchivo;
            }
        }

        $volt->rsEmpresa = $rsEmpresa;
        $volt->rsLocalidad = $rsLocalidad;
        $volt->rsEmpresaArea = $rsEmpresaArea;
        $volt->rsPrpTipoPago = $rsPrpTipoPago;
        $volt->rsPrpFormaPago = $rsPrpFormaPago;
        $volt->rsFctTipoMoneda = $rsFctTipoMoneda;
        $volt->rsPeriodo = $rsPeriodo;
        $volt->rsPeriodoSemanaIso = $rsPeriodoSemanaIso;
        //$volt->rsUsuarioPersona = $rsUsuarioPersona;
        $volt->rsFondo = $rsFondo;
        $volt->rsFondoTotal = $rsFondoTotal;
        $volt->rsFondoDetalle = $rsFondoDetalle;
        $volt->listaPersonaAcciones = $listaPersonaAcciones;
        $volt->rsPersonaCreador = $rsPersonaCreador;
        $volt->rsPrioridad = $rsPrioridad;
        $volt->rsFondoTipo = $rsFondoTipo;
        $volt->tipoUsuario = $tipoUsuario;
        $volt->supervisorOperador = $supervisorOperador;
        $volt->usuarioCreador = $usuarioCreador;
        $volt->previous = $previous['fon_id'];
        $volt->next = $next['fon_id'];
        $volt->esReposicion = $esReposicion;
        $volt->todosAprobados = $todosAprobados;
        $volt->editarFondoReposicion = $editarFondoReposicion;
        $volt->rsFondoSustento = $rsFondoSustento;
        $volt->rsFondoSustentoCantidad = count($rsFondoSustento);
        $volt->rsFondoSustentoTotal = $totalMontoDocumentos;
        $volt->saldoAFavor = $saldoAFavor;
        $volt->finalizarFondo = $finalizarFondo;
        $volt->rsFondoArchivo = $rsFondoArchivo;
        $volt->entregarDinero = $entregarDinero;

        echo "<pre>";
        var_dump($volt);
        echo "</pre>";
        exit();

        sendJson($volt->render(FONDOS_FE_DIR . DS . 'tpl' . DS . 'ver_fondo.tpl'));
        exit();
    }

    private function test16012022()
    {
        header('Content-Type: application/json');
        $idFondo = 3166;
        $fondo = (array) (new R())->get(TBL_FONDO, 'fon_id', $idFondo);
        if ($fondo['fon_fot_id'] == 3) {
            $tblFondoDetalle = new Fondos_Ds_FondoDetalle();
            $rsFondoDetalle = $tblFondoDetalle->getFondoItems($idFondo);
            foreach ($rsFondoDetalle as $itemFondo) {
                /* $ordenPago = R::get('ws_orden_pago', 'op_dcu_id', $itemFondo['dcu_id']);
                $idOrden = $ordenPago->op_id;
                if ($idOrden != '') {
                    $tblOrden = new Documentos_Ds_DcnDocumentoOrdenPago();
                    $tblOrden->actualizarEstadoNuevo($idOrden, DCN_DOCUMENTO_ESTADO_ID_INGRESADO);
                } */
                $tblDcnDocumento = new Documentos_Ds_DcnDocumento();
                $tblDcnDocumento->actualizarEstado($itemFondo['dcu_id'], DCN_DOCUMENTO_ESTADO_ID_INGRESADO);
            }
        }

        exit();
    }

    public function getArchivoTxt()
    {
        $nombreArchivoTxt = 'BBVA_MCP_SEMANA2_USD_2022-00000001.txt';
        $rutaArchivoTxt = '/home/www/erp/data/pagos/42/txt/BBVA_MCP_SEMANA2_USD_2022-00000001.txt';

        if ($nombreArchivoTxt != '' && $rutaArchivoTxt != '') {
            if (file_exists($rutaArchivoTxt)) {
                header('Content-Description: File Transfer');
                header('Content-Type: application/octet-stream');
                header('Content-Disposition: attachment; filename="' . $nombreArchivoTxt . '"');
                header('Content-Transfer-Encoding: binary');
                header('Cache-Control: must-revalidate');
                header('Content-Length: ' . filesize($rutaArchivoTxt));

                try {
                    $page = file_get_contents($rutaArchivoTxt);
                    echo $page;
                    header('Set-Cookie: fileDownload=true; path=/');
                } catch (Exception $e) {
                    header('Set-Cookie: fileDownload=false; path=/');
                }
                exit();
            } else {
                echo 'here';
            }
        }
    }

    private function quitar_tildes($cadena)
    {
        $no_permitidas = array("á", "é", "í", "ó", "ú", "Á", "É", "Í", "Ó", "Ú", "ñ", "À", "Ã", "Ì", "Ò", "Ù", "Ã™", "Ã ", "Ã¨", "Ã¬", "Ã²", "Ã¹", "ç", "Ç", "Ã¢", "ê", "Ã®", "Ã´", "Ã»", "Ã‚", "ÃŠ", "ÃŽ", "Ã”", "Ã›", "ü", "Ã¶", "Ã–", "Ã¯", "Ã¤", "«", "Ò", "Ã", "Ã„", "Ã‹");
        $permitidas = array("a", "e", "i", "o", "u", "A", "E", "I", "O", "U", "n", "N", "A", "E", "I", "O", "U", "a", "e", "i", "o", "u", "c", "C", "a", "e", "i", "o", "u", "A", "E", "I", "O", "U", "u", "o", "O", "i", "a", "e", "U", "I", "A", "E");
        $texto = str_replace($no_permitidas, $permitidas, $cadena);
        return $texto;
    }

    private function getDniCodigo()
    {
        header('Content-Type: application/json');

        $dniCodigo = 'K1KQPNZKG1FQVLAVVHSU';
        $tipoAsistencia = 2;

        $tblUsuario = new Main_Ds_Usuario();
        $tblUsuario->autoLogin();

        $status = 1;

        if ($dniCodigo != '' && $tipoAsistencia != '') {
            $tblPersonaTarjetaAsistencia = new Main_Ds_PersonaTarjetaAsistencia();

            if (strlen($dniCodigo) == LONGITUD_CODIGO_OBRERO || strlen($dniCodigo) == LONGITUD_CODIGO_OBRERO_ANT) // cuando es codigo es Obrero
            {
                $datosConsulta = ['pta_taa_codigo' => $dniCodigo];
            } else {
                $dsRegistry = new Fw_Ds_Registry();

                $valorValidacion = $dsRegistry->getCampoValidacionAsistenciaEmpleado();

                if ($valorValidacion == 'CODIGO') {
                    $campoNombre = 'pta_prs_codigo_unico';
                } else {
                    $campoNombre = 'pta_prs_doi_numero';
                }

                $datosConsulta = [$campoNombre => $dniCodigo];
            }

            $rsPersonaTarjetaAsistencia = $tblPersonaTarjetaAsistencia->getRow($datosConsulta);

            if ($rsPersonaTarjetaAsistencia !== FALSE) {
                $tblPersona = new Main_Ds_Persona();

                $rsPersona = $tblPersona->getPersonaIdToDni($rsPersonaTarjetaAsistencia['pta_prs_doi_numero']);

                if ($rsPersona !== FALSE) {
                    $rsPersona['persona_ficha_html'] = Main_Fe_Wgt_FichaPersona::render($rsPersona);

                    if ($rsPersona['persona_estado'] == 1) //activo
                    {
                        if ($rsPersona['persona_ingreso'] == 1 && $tipoAsistencia == 2) //el personal SI esta en planta y es ingreso
                        {
                            if ($rsPersonaTarjetaAsistencia['pta_taa_codigo'] != '') // cuando es personal obrero
                            {
                                $tblTarjetaAsistencia = new Main_Ds_TarjetaAsistencia();

                                $rsTarjetaAsistencia = $tblTarjetaAsistencia->getTarjetaAsistencia($rsPersonaTarjetaAsistencia['pta_taa_codigo']);

                                if ($rsTarjetaAsistencia !== FALSE) {
                                    if ($rsTarjetaAsistencia['taa_eliminado'] == 1) {
                                        $error = 'El código ingresado esta eliminado';
                                    } else {
                                        if ($rsTarjetaAsistencia['taa_estado'] == 1) //activo
                                        {
                                            if ($rsTarjetaAsistencia['taa_disponible'] == 1) //cuando si esta en uso
                                            {
                                                $tblPersonaAsistencia = new Main_Ds_PersonaAsistencia();

                                                $idAsistencia = $tblPersonaAsistencia->registrarSalidaAsistencia($rsPersona, $rsPersonaTarjetaAsistencia, $rsTarjetaAsistencia);

                                                if ($idAsistencia !== FALSE) {
                                                    $status = 2;
                                                } else {
                                                    $error = 'Ha ocurrido un error de registro, intentelo nuevamente';
                                                }
                                            } else {
                                                $error = 'El código no ha sido usado para el ingreso';
                                            }
                                        } else {
                                            $error = 'El código ingresado esta bloqueado o dado de baja';
                                        }
                                    }
                                } else {
                                    $error = 'El código no existe.';
                                }
                            } else {
                                $tblPersonaAsistencia = new Main_Ds_PersonaAsistencia();

                                $idAsistencia = $tblPersonaAsistencia->registrarSalidaAsistencia($rsPersona, $rsPersonaTarjetaAsistencia);

                                if ($idAsistencia !== FALSE) {
                                    $status = 2;
                                } else {
                                    $error = 'Ha ocurrido un error de registro, intentelo nuevamente';
                                }
                            }
                        } else {
                            //verificar si esta en el mismo lugar
                            $error = 'No tiene un registro de INGRESO';
                        }
                    } else {
                        $error = 'La Persona no puede ingresar, Consultar con Recursos Humanos';
                    }
                } else {
                    $error = 'No existe la persona';
                }
            } else {
                $error = 'No existe un registro de ingreso.';
            }
        } else {
            $error = 'No estan definidos los datos necesarios.';
        }

        $response = ['status' => $status, 'data' => $rsPersona, 'error' => $error];

        echo json_encode($response);
    }

    private function listadoComisiones()
    {
        $sql = new Fw_Ds_Select();

        $sql->select()
            ->from(['ac' => TBL_PERSONA_ASISTENCIA_COMISION])
            ->joinLeft(['ps' => TBL_PERSONA], 'ac.pac_prs_id = ps.prs_id', ['prs_id', 'prs_nombres', 'prs_apellido_paterno', 'prs_apellido_materno', 'prs_doi_numero'])
            ->joinLeft(['pl' => TBL_PERSONA_LOCALIDAD], 'ps.prs_id = pl.prl_prs_id')
            ->joinLeft(['lc' => TBL_LOCALIDAD], 'pl.prl_loc_id = lc.loc_id')
            ->where('ac.pac_eliminado = :eliminado', ['eliminado' => 0], TRUE)
            ->where('ps.prs_invisible = :invisible', ['invisible' => 0], TRUE)
            ->where('pl.prl_presente = :presente', ['presente' => 1], TRUE);


        $tblPersonaPersona = new Personas_Ds_PersonaPersona();
        $rsPersonaPersona = $tblPersonaPersona->getListaPersonaUsuarioDependienteModulo(15259, MOD_ASISTENCIA);
        $sqlWhereIdCreador = '';

        if ($rsPersonaPersona !== FALSE) {
            foreach ($rsPersonaPersona as $item) {
                $listaItems[] = $item['prs_id'];
            }
            var_dump(implode(', ', $listaItems));
            exit();
            //$listaItems[] = $_SESSION[FE_USER_SESSION]['usu_prs_id'];				
            $sql->where('pac_prs_id IN (' . implode(', ', $listaItems) . ')', array(), FALSE);
        } else {
            echo "2";
            $sql->where('pac_prs_id IN (' . '15259' . ')', array(), FALSE);
        }

        $order = 'ac.pac_id DESC';
        $sql->order($order);
        $sql->prepare();
        $sql = $sql->fetchAll();
        echo "<pre>";
        var_dump($sql);
        echo "</pre>";
        exit();
        return ['rs' => $sql->fetchAll(), 'total' => $TotalRegistros];
    }

    private function generarFotocheckHtml()
    {
        $_POST['idEmpresa'] = 43;
        $_POST['idLocalidad'] = 0;
        $_POST['idsPersonas'] = 11465;

        $tblPersona = new Personas_Ds_Persona();

        $tblPersonaEmpresa = new Personas_Ds_PersonaEmpresa();

        $rsPersonas = $tblPersonaEmpresa->getPersonasEmpresaPrincipalEmpleado($_POST['idEmpresa'], $_POST['idLocalidad'], $_POST['idsPersonas']);

        var_dump($rsPersonas);
        exit();
    }

    private function agregarArchivoTest()
    {
        header('Content-Type: application/json');
        $_POST['idDocumento'] = 26873;
        $_POST['RD_iptTipoArchivo'] = 1;
        $_POST['RD_iptCodigoArchivo'] = 'test';
        $_POST['RD_iptComentarioArchivo'] = 'test';

        $tblDcnDocumento = new Documentos_Ds_DcnDocumento();
        $tblDcnDocumentoArchivo = new Documentos_Ds_DcnDocumentoArchivo();

        $rsDcnDocumento = $tblDcnDocumento->getRow(['dcu_id' => $_POST['idDocumento']]);

        $fechaRegistro = new DateTime();
        $dataArchivo = [
            "dca_dcu_id"            => $_POST['idDocumento'],
            "dca_tia_id"            => $_POST['RD_iptTipoArchivo'],
            "dca_codigo"            => $_POST['RD_iptCodigoArchivo'],
            "dca_observacion"       => $_POST['RD_iptComentarioArchivo'],
            "dca_nombre"            => $_SESSION['_prepareDocumento']['archivo']['nombre'],
            "dca_extension"         => $_SESSION['_prepareDocumento']['archivo']['extension'],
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

        //$idDocumentoArchivo = $tblDcnDocumentoArchivo->insert($dataArchivo);
        $idDocumentoArchivo = 55660;

        if ($idDocumentoArchivo !== FALSE) {
            echo DIR_DOCUMENTOS_FILES_TMP . DS . $_SESSION['_prepareDocumento']['archivo']['file'];
            echo "\n";
            echo constant('DIR_DOCUMENTOS_EMP_ADJUNTO_' . $rsDcnDocumento['dcu_emp_id']) . DS . 'archivo_' . $idDocumentoArchivo . '.' . $_SESSION['_prepareDocumento']['archivo']['extension'];

            @rename(DIR_DOCUMENTOS_FILES_TMP . DS . $_SESSION['_prepareDocumento']['archivo']['file'], constant('DIR_DOCUMENTOS_EMP_ADJUNTO_' . $rsDcnDocumento['dcu_emp_id']) . DS . 'archivo_' . $idDocumentoArchivo . '.' . $_SESSION['_prepareDocumento']['archivo']['extension']);
            exit();
            //unset($_SESSION['_prepareDocumento']['archivo']);

            $response = ['status' => 2];
            echo json_encode($response);
            exit();
        }
    }

    private function actualizarEmpresaPersonas($idEmpresa, $idLocalidad, $newEmpresa)
    {
        $sql = new Fw_Ds_Select();
        $sql->select()
            ->from(array('p' => TBL_PERSONA))
            ->joinLeft(['pe' => TBL_PERSONA_EMPRESA], 'p.prs_id = pe.phe_prs_id')
            ->joinLeft(['em' => TBL_EMPRESA], 'pe.phe_emp_id = em.emp_id')
            ->joinLeft(['pl' => TBL_PERSONA_LOCALIDAD], 'p.prs_id = pl.prl_prs_id')
            ->joinLeft(['lo' => TBL_LOCALIDAD], 'lo.loc_id = pl.prl_loc_id')
            ->joinLeft(['er' => TBL_EMPRESA_TIPO_TRABAJADOR], 'pe.phe_etr_id = er.etr_id')
            ->joinLeft(['ca' => TBL_EMPRESA_CARGO], 'pe.phe_emc_id = ca.emc_id')
            ->where('p.prs_invisible = :invisible', array('invisible' => 0), TRUE)
            ->where('pe.phe_principal = :principal', ['principal' => 1], TRUE)
            ->where("pl.prl_estado = :estado", ["estado" => 1], TRUE);

        $sql->where('pe.phe_emp_id = :empresa', array('empresa' => $idEmpresa), TRUE);
        $sql->where('lo.loc_id = :localidad', array('localidad' => $idLocalidad), TRUE);
        $sql->prepare();
        $personas = $sql->fetchAll();

        foreach ($personas as $key => $persona) {
            (new R())->update(TBL_PERSONA_EMPRESA, ['phe_emp_id' => $newEmpresa], 'phe_id', $persona['phe_id']);
        }

        //echo count($personas);
    }

    private function connectionStarSoft()
    {
        $serverConfigMsSql = array(
            'server'    => '172.16.1.3',
            'port'      => 1433,
            'username'  => 'SOPORTE',
            'password'  => 'SOPORTE',
            'dbname'    => '039BDCOMUN'
        );

        $dbMsSql = new MinMssql($serverConfigMsSql);
        //var_dump($dbMsSql);
        //$sql = "EXEC dbo." . '_MAIN_FETCH_ALL' . " @DB = '" . '042BDCOMUN' . "', @TBL = '" . 'MAEMARCA' . "'";
        //var_dump($sql);
        $sql = 'select * from dbo.MAEMARCA';
        $sql = 'select * from dbo.LINEAS where LIN_CODIGO like \'3333%\'';
        $sql = 'select * from dbo.MAEART where ACODIGO=\'25220101000039\'';
        //$sql = 'select * from dbo.STKART where STCODIGO=\'26020801000011\'';
        //$sql = 'select * from dbo.STKART where STCODIGO=\'26130101000001\'';
        //$sql = 'select * from dbo.STKART where STCODIGO like \'26130101%\'';
        //$sql = 'select * from dbo.STKART';
        //$value = '25010801000014';
        //$sql = "EXEC dbo." . '_MAIN_SELECT_WHERE' . " @DB = '" . '042.BDCOMUN' . "', @TBL = '" . 'STKART' . "', @COLUMN = '" . 'STCODIGO' . "', @VALUE = '" . $value . "'";
        //$rsSqlStocks = getMainSelectWhere('_MAIN_SELECT_WHERE', '042BDCOMUN', 'STKART', 'STCODIGO', $value);
        //$rsSqlStocks = getMainSelectWhere('_MAIN_SELECT_WHERE', '043' . 'BDCOMUN', 'STKART', 'STCODIGO', '26130101000002');
        $rs = $dbMsSql->query($sql);
        echo "<pre>";
        echo var_dump($rs);
        echo "</pre>";
        exit();
    }

    private function test11012022_1()
    {
        exit();
    }

    private function syncArticulo($idEmpresa)
    {
        regCronLog('Inició', 'syncArticulo');

        //sincronizar los datos de la tabla *BDCOMUN.MAEART del MSSQL

        $tblEmpresa = new Empresas_Ds_Empresa();
        $listDatos = array('emp_estado' => 1);
        $rsEmpresas = $tblEmpresa->getAll($listDatos);

        if ($rsEmpresas) {
            foreach ($rsEmpresas as $rsEmpresa) {
                if ($rsEmpresa['emp_id'] == $idEmpresa) {
                    $rsSqlArticulos = (new Fw_Ds_MsSqlPivot())->mainGetAll('_MAIN_FETCH_ALL', $rsEmpresa['emp_codigo'] . 'BDCOMUN', 'MAEART');
                    if (count($rsSqlArticulos) > 0) {
                        foreach ($rsSqlArticulos as $rsSqlArticulo) {
                            $tblArticuloFamiliaEmpresa = new Articulos_Ds_ArticuloFamiliaEmpresa();
                            $listDatos = array('afe_emp_id' => $rsEmpresa['emp_id'], 'afa_codigo' => $rsSqlArticulo['AFAMILIA']);
                            $rsArticuloFamiliaEmpresa = $tblArticuloFamiliaEmpresa->getRow($listDatos);
                            if ($rsArticuloFamiliaEmpresa === FALSE) {
                                $rsArticuloFamiliaEmpresa['afa_id'] = 0;
                            }

                            $tblArticuloLineaEmpresa = new Articulos_Ds_ArticuloLineaEmpresa();
                            $listDatos = array('ale_emp_id' => $rsEmpresa['emp_id'], 'ali_codigo' => $rsSqlArticulo['AMODELO']);
                            $rsArticuloLineaEmpresa = $tblArticuloLineaEmpresa->getRow($listDatos);
                            if ($rsArticuloLineaEmpresa === FALSE) {
                                $rsArticuloLineaEmpresa['ali_id'] = 0;
                            }

                            $tblArticuloGrupoEmpresa = new Articulos_Ds_ArticuloGrupoEmpresa();
                            $listDatos = array('age_emp_id' => $rsEmpresa['emp_id'], 'agr_codigo' => $rsSqlArticulo['AGRUPO']);
                            $rsArticuloGrupoEmpresa = $tblArticuloGrupoEmpresa->getRow($listDatos);
                            if ($rsArticuloGrupoEmpresa === FALSE) {
                                $rsArticuloGrupoEmpresa['agr_id'] = 0;
                            }

                            $tblArticuloCategoriaEmpresa = new Articulos_Ds_ArticuloCategoriaEmpresa();
                            $listDatos = array('ace_emp_id' => $rsEmpresa['emp_id'], 'aca_codigo' => $rsSqlArticulo['AMARCA']);
                            $rsArticuloCategoriaEmpresa = $tblArticuloCategoriaEmpresa->getRow($listDatos);
                            if ($rsArticuloCategoriaEmpresa === FALSE) {
                                $rsArticuloCategoriaEmpresa['aca_id'] = 0;
                            }

                            $tblUnidadMedidaEmpresa = new Articulos_Ds_UnidadMedidaEmpresa();
                            $listDatos = array('une_emp_id' => $rsEmpresa['emp_id'], 'unm_codigo' => $rsSqlArticulo['AUNIDAD']);
                            $rsUnidadMedidaEmpresa = $tblUnidadMedidaEmpresa->getRow($listDatos);
                            if ($rsUnidadMedidaEmpresa === FALSE) {
                                $rsUnidadMedidaEmpresa['unm_id'] = 0;
                            }

                            $tblArticuloTipoEmpresa = new Articulos_Ds_ArticuloTipoEmpresa();
                            $listDatos = array('ate_emp_id' => $rsEmpresa['emp_id'], 'ati_codigo' => $rsSqlArticulo['ATIPO']);
                            $rsArticuloTipoEmpresa = $tblArticuloTipoEmpresa->getRow($listDatos);
                            if ($rsArticuloTipoEmpresa === FALSE) {
                                $rsArticuloTipoEmpresa['ati_id'] = 0;
                            }

                            $tblMoneda = new Main_Ds_Moneda();
                            $listDatos = array('mon_codigo' => $rsSqlArticulo['ACODMON']);
                            $rsMoneda = $tblMoneda->getRow($listDatos);

                            /*var_dump($rsArticuloFamiliaEmpresa);
							var_dump($rsArticuloLineaEmpresa);
							var_dump($rsArticuloGrupoEmpresa);
							var_dump($rsArticuloCategoriaEmpresa);
							var_dump($rsUnidadMedidaEmpresa);
							var_dump($rsArticuloTipoEmpresa);
							exit();*/

                            if ($rsArticuloFamiliaEmpresa !== FALSE && $rsArticuloLineaEmpresa !== FALSE && $rsArticuloGrupoEmpresa !== FALSE && $rsArticuloCategoriaEmpresa !== FALSE && $rsUnidadMedidaEmpresa !== FALSE && $rsArticuloTipoEmpresa !== FALSE) {
                                if ($rsSqlArticulo['AFECVEN'] != '') {
                                    $fechaVencimiento = new DateTime($rsSqlArticulo['AFECVEN']);

                                    $fechaVencimientoFormat = $fechaVencimiento->format('Y-m-d');
                                } else {
                                    $fechaVencimientoFormat = NULL;
                                }

                                if ($rsSqlArticulo['ACODPRO'] != '') {
                                    $tblProveedor = new Main_Ds_Proveedor();

                                    $listDatos = array('prv_codigo');

                                    $rsProveedor = $tblProveedor->getRow($listDatos);

                                    $idProveedor = $rsProveedor['prv_id'];
                                } else {
                                    $idProveedor = NULL;
                                }

                                $tblArticulo = new Articulos_Ds_Articulo();

                                $tblArticuloEmpresa = new Articulos_Ds_ArticuloEmpresa();

                                $listDatos = array(
                                    /*'art_emp_id'  => $rsEmpresa['emp_id'],*/
                                    'art_ati_id'    => $rsArticuloTipoEmpresa['ati_id'],
                                    'art_afa_id'    => $rsArticuloFamiliaEmpresa['afa_id'],
                                    'art_aca_id'    => $rsArticuloCategoriaEmpresa['aca_id'],
                                    'art_ali_id'    => $rsArticuloLineaEmpresa['ali_id'],
                                    'art_agr_id'    => $rsArticuloGrupoEmpresa['agr_id'],
                                    'art_unm_id'    => $rsUnidadMedidaEmpresa['unm_id'],
                                    'art_codigo'    => $rsSqlArticulo['ACODIGO']
                                );

                                $rsArticulo = $tblArticulo->getRow($listDatos);

                                if ($rsArticulo !== FALSE) {
                                    $listDatos = array('are_emp_id' => $rsEmpresa['emp_id'], 'are_art_id' => $rsArticulo['art_id']);

                                    if (!$tblArticuloEmpresa->rowExists($listDatos)) {
                                        $aliasArticulo = '';

                                        if (trim(bmgIsoToUtf($rsSqlArticulo['ADESCRI'])) != trim($rsArticulo['art_nombre'])) {
                                            $aliasArticulo = trim(bmgIsoToUtf($rsSqlArticulo['ADESCRI']));
                                        }

                                        $datosArticuloEmpresa = array(
                                            'are_emp_id'    => $rsEmpresa['emp_id'],
                                            'are_art_id'    => $rsArticulo['art_id'],
                                            'are_alias'     => $aliasArticulo
                                        );

                                        $tblArticuloEmpresa->insert($datosArticuloEmpresa);
                                    }
                                } else {
                                    $fechaRegistro = new DateTime();

                                    $datosArticulo = array(/*'art_emp_id' => $rsEmpresa['emp_id'],*/
                                        'art_ati_id'            => $rsArticuloTipoEmpresa['ati_id'],
                                        'art_afa_id'            => $rsArticuloFamiliaEmpresa['afa_id'],
                                        'art_aca_id'            => $rsArticuloCategoriaEmpresa['aca_id'],
                                        'art_ali_id'            => $rsArticuloLineaEmpresa['ali_id'],
                                        'art_agr_id'            => $rsArticuloGrupoEmpresa['agr_id'],
                                        'art_unm_id'            => $rsUnidadMedidaEmpresa['unm_id'],
                                        'art_mon_id'            => $rsMoneda['mon_id'],
                                        'art_prv_id'            => $idProveedor,
                                        'art_codigo'            => $rsSqlArticulo['ACODIGO'],
                                        'art_nombre'            => trim(bmgIsoToUtf($rsSqlArticulo['ADESCRI'])),
                                        'art_precio'            => $rsSqlArticulo['APRECIO'],
                                        'art_descuento'         => $rsSqlArticulo['ADESCTO'],
                                        'art_precio_compra'     => $rsSqlArticulo['APRECOM'],
                                        'art_fecha_vencimiento' => $fechaVencimientoFormat,
                                        'art_estado'            => 1,
                                        'art_fecha_registro'    => $fechaRegistro->format('Y-m-d'),
                                        'art_hora_registro'     => $fechaRegistro->format('H:i:s'),
                                    );

                                    $idArticulo = $tblArticulo->insert($datosArticulo);

                                    if ($idArticulo !== FALSE) {
                                        $datosArticuloEmpresa = array(
                                            'are_emp_id'    => $rsEmpresa['emp_id'],
                                            'are_art_id'    => $idArticulo,
                                        );

                                        $tblArticuloEmpresa->insert($datosArticuloEmpresa);
                                    }

                                    echo $idArticulo;
                                    echo "<br>";
                                }
                            }
                        }
                    }
                } //aqui
            }
        }

        regCronLog('Finalizó', 'syncArticulo');
    }

    private function syncArticuloStockManual($idEmpresa)
    {
        $sql = new Fw_Ds_Select();
        $sql->select()
            ->from(array('eo' => 'ws_empresa_organizacion'))
            ->where('emo_emp_id = ?', $idEmpresa)
            ->where('emo_estado = ?', 1);
        $sql->prepare();
        $localidades = $sql->fetchAll();

        $sql = new Fw_Ds_Select();

        $sql->select()
            ->from(array('ae' => 'ws_articulo_ws_empresa'))
            ->joinInner(array('ar' => 'ws_articulo'), 'ae.are_art_id=ar.art_id')
            ->where('are_emp_id = ?', $idEmpresa);

        $sql->prepare();

        $rsPedidoDetalle = $sql->fetchAll();

        foreach ($rsPedidoDetalle as $articulo) {
            foreach ($localidades as $localidad) {
                unset($output);
                exec('php -f ' . DOC_ROOT . DS . 'crud' . DS . "crudSincronizarArticulo.php " . $articulo['art_codigo'] . " " . $idEmpresa . " " . $localidad['emo_id'], $output, $status);
            }
        }
    }

    private function syncArticuloStock($idEmpresa)
    {
        regCronLog('Inició', 'syncArticuloStock');

        //Sincronizar los datos ded la tabla *BDCOMUN.STKART del MSSQL

        $tblEmpresa = new Empresas_Ds_Empresa();
        $listDatos = array('emp_estado' => 1);
        $rsEmpresas = $tblEmpresa->getAll($listDatos);

        if ($rsEmpresas) {
            foreach ($rsEmpresas as $rsEmpresa) {
                if ($rsEmpresa['emp_id'] == $idEmpresa) {
                    $rsSqlStocks = Fw_Ds_MsSqlPivot::mainGetAll('_MAIN_FETCH_ALL', $rsEmpresa['emp_codigo'] . 'BDCOMUN', 'STKART');
                    echo count($rsSqlStocks);
                    exit();
                    if (count($rsSqlStocks)) {
                        foreach ($rsSqlStocks as $rsSqlStock) {
                            $tblEmpresaOrganizacion = new Empresas_Ds_EmpresaOrganizacion();

                            $tblArticuloStock = new Articulos_Ds_ArticuloStock();

                            $tblArticuloEmpresa = new Articulos_Ds_ArticuloEmpresa();

                            $listDatos = array('emo_emp_id' => $rsEmpresa['emp_id'], 'emo_codigo' => $rsSqlStock['STALMA']);

                            $rsEmpresaOrganizancion = $tblEmpresaOrganizacion->getRow($listDatos);

                            if ($rsEmpresaOrganizancion !== FALSE) {
                                $listDatos = array('art_codigo' => trim($rsSqlStock['STCODIGO']), 'are_emp_id' => $rsEmpresa['emp_id']);

                                $rsArticuloEmpresa = $tblArticuloEmpresa->getRow($listDatos);

                                if ($rsArticuloEmpresa !== FALSE) {
                                    $listDatos = array('ars_emp_id' => $rsEmpresa['emp_id'], 'ars_emo_id' => $rsEmpresaOrganizancion['emo_id'], 'ars_art_codigo' => $rsSqlStock['STCODIGO']);

                                    $rsArticuloStock = $tblArticuloStock->getRow($listDatos);

                                    if ($rsArticuloStock !== FALSE) {
                                        // verificar los stocks de cada item
                                        $datosArticuloStock = array(
                                            'ars_disponible' => $rsSqlStock['STSKDIS'],
                                            'ars_precio' => $rsSqlStock['STKPREPRO'] == '' ? NULL : $rsSqlStock['STKPREPRO'],
                                            'ars_ultimo' => $rsSqlStock['STKPREULT']
                                        );

                                        $respuesta = $tblArticuloStock->update($datosArticuloStock, array('conditions' => 'ars_id = ?', 'bind' => array($rsArticuloStock['ars_id'])));

                                        if ($respuesta) {
                                            var_dump($rsArticuloStock['ars_id']);
                                            var_dump($rsSqlStock['STKPREPRO']);
                                        }
                                    } else {
                                        $datosArticuloStock = array(
                                            'ars_emp_id' => $rsEmpresa['emp_id'],
                                            'ars_art_id' => $rsArticuloEmpresa['art_id'],
                                            'ars_emo_id' => $rsEmpresaOrganizancion['emo_id'],
                                            'ars_art_codigo' => trim($rsSqlStock['STCODIGO']),
                                            'ars_disponible' => $rsSqlStock['STSKDIS'],
                                            'ars_precio' => $rsSqlStock['STKPREPRO'] == '' ? NULL : $rsSqlStock['STKPREPRO'],
                                            'ars_ultimo' => $rsSqlStock['STKPREULT']
                                        );

                                        $idArticuloStock = $tblArticuloStock->insert($datosArticuloStock);

                                        var_dump($idArticuloStock);
                                    }
                                }
                            }
                        }
                    }
                } //aqui
            }
        }

        regCronLog('Finalizó', 'syncArticuloStock');
        exit();
    }

    private function syncArticuloTipoEmpresa()
    {
        regCronLog('Inició', 'syncArticuloTipo');

        //sincronizar los datos de la tabla *BDCOMUN.TIPO_ARTICULO del MSSQL

        $tblEmpresa = new Empresas_Ds_Empresa();
        $listDatos = array('emp_estado' => 1);
        $rsEmpresas = $tblEmpresa->getAll($listDatos);

        if ($rsEmpresas) {
            foreach ($rsEmpresas as $rsEmpresa) {
                if ($rsEmpresa['emp_id'] == 42) {
                    $rsSqlArticulosTipos = Fw_Ds_MsSqlPivot::mainGetAll('_MAIN_FETCH_ALL', $rsEmpresa['emp_codigo'] . 'BDCOMUN', 'TIPO_ARTICULO');

                    if (count($rsSqlArticulosTipos) > 0) {
                        foreach ($rsSqlArticulosTipos as $rsSqlArticuloTipo) {
                            $tblArticuloTipo = new Articulos_Ds_ArticuloTipo();

                            $tblArticuloTipoEmpresa = new Articulos_Ds_ArticuloTipoEmpresa();

                            $listDatos = array('ati_codigo' => $rsSqlArticuloTipo['COD_TIPO']);

                            $rsArticuloTipo = $tblArticuloTipo->getRow($listDatos);

                            if ($rsArticuloTipo !== FALSE) {
                                $listDatos = array('ate_emp_id' => $rsEmpresa['emp_id'], 'ate_ati_id' => $rsArticuloTipo['ati_id']);

                                if (!$tblArticuloTipoEmpresa->rowExists($listDatos)) {
                                    $aliasTipo = '';

                                    if (trim(bmgIsoToUtf($rsSqlArticuloTipo['DES_TIPO'])) != trim($rsArticuloTipo['ati_nombre'])) {
                                        $aliasTipo = trim(bmgIsoToUtf($rsSqlArticuloTipo['DES_TIPO']));
                                    }

                                    $datosArticuloTipoEmpresa = array(
                                        'ate_emp_id' => $rsEmpresa['emp_id'],
                                        'ate_ati_id' => $rsArticuloTipo['ati_id'],
                                        'ate_alias' => $aliasTipo
                                    );

                                    $tblArticuloTipoEmpresa->insert($datosArticuloTipoEmpresa);
                                }
                            } else {
                                $datosArticuloTipo = array(
                                    'ati_codigo' => $rsSqlArticuloTipo['COD_TIPO'],
                                    'ati_nombre' => trim(bmgIsoToUtf($rsSqlArticuloTipo['DES_TIPO'])),
                                    'ati_estado' => 1
                                );

                                $idArticuloTipo = $tblArticuloTipo->insert($datosArticuloTipo);

                                if ($idArticuloTipo !== FALSE) {
                                    $datosArticuloTipoEmpresa = array(
                                        'ate_emp_id' => $rsEmpresa['emp_id'],
                                        'ate_ati_id' => $idArticuloTipo,
                                    );

                                    $tblArticuloTipoEmpresa->insert($datosArticuloTipoEmpresa);
                                }

                                var_dump($idArticuloTipo);
                            }
                        }
                    }
                } //aqui
            }
        }

        regCronLog('Finalizó', 'syncArticuloTipo');

        exit();
    }

    private function syncArticuloCategoria()
    {
        $tblEmpresa = new Empresas_Ds_Empresa();
        $listDatos = array('emp_estado' => 1);
        $rsEmpresas = $tblEmpresa->getAll($listDatos);

        if ($rsEmpresas) {
            foreach ($rsEmpresas as $rsEmpresa) {
                $rsSqlArticulosCategorias = (new Fw_Ds_MsSqlPivot())->mainGetAll('_MAIN_FETCH_ALL', $rsEmpresa['emp_codigo'] . 'BDCOMUN', 'MAEMARCA');

                if (count($rsSqlArticulosCategorias) > 0) {
                    foreach ($rsSqlArticulosCategorias as $rsSqlArticuloCategoria) {
                        $tblArticuloCategoria = new Articulos_Ds_ArticuloCategoria();

                        $tblArticuloCategoriaEmpresa = new Articulos_Ds_ArticuloCategoriaEmpresa();

                        $listDatos = array('aca_codigo' => $rsSqlArticuloCategoria['COD_MARCA']);

                        $rsArticuloCategoria = $tblArticuloCategoria->getRow($listDatos);

                        if ($rsArticuloCategoria !== FALSE) {
                            $listDatos = array('ace_emp_id' => $rsEmpresa['emp_id'], 'ace_aca_id' => $rsArticuloCategoria['aca_id']);

                            if (!$tblArticuloCategoriaEmpresa->rowExists($listDatos)) {
                                $aliasCategoria = '';

                                if (trim(bmgIsoToUtf($rsSqlArticuloCategoria['DESCRI_MARCA'])) != trim($rsArticuloCategoria['aca_nombre'])) {
                                    $aliasCategoria = trim($rsSqlArticuloCategoria['DESCRI_MARCA']);
                                }

                                $datosArticuloCategoriaEmpresa = array(
                                    'ace_emp_id' => $rsEmpresa['emp_id'],
                                    'ace_aca_id' => $rsArticuloCategoria['aca_id'],
                                    'ace_alias' => bmgIsoToUtf($aliasCategoria)
                                );

                                $idArticuloCategoriaEmpresa = $tblArticuloCategoriaEmpresa->insert($datosArticuloCategoriaEmpresa);
                            }
                        } else {
                            $datosArticuloCategoria = array(
                                'aca_codigo' => $rsSqlArticuloCategoria['COD_MARCA'],
                                'aca_nombre' => trim(bmgIsoToUtf($rsSqlArticuloCategoria['DESCRI_MARCA'])),
                                'aca_estado' => 1
                            );

                            $idArticuloCategoria = $tblArticuloCategoria->insert($datosArticuloCategoria);

                            if ($idArticuloCategoria !== FALSE) {
                                $datosArticuloCategoriaEmpresa = array(
                                    'ace_emp_id' => $rsEmpresa['emp_id'],
                                    'ace_aca_id' => $idArticuloCategoria
                                );

                                $idArticuloCategoriaEmpresa = $tblArticuloCategoriaEmpresa->insert($datosArticuloCategoriaEmpresa);
                            }

                            var_dump($idArticuloCategoria);
                        }
                    }
                }
            }
        }
        exit();
    }

    private function test09012022()
    {
        $rsSqlAlmacenes = Fw_Ds_MsSqlPivot::mainGetAll('_MAIN_FETCH_ALL', '043' . 'BDCOMUN', 'TABALM');
        var_dump($rsSqlAlmacenes);
        exit();
    }

    private function test10012022_1()
    {
        regCronLog('Inició', 'syncArticulo');

        //sincronizar los datos de la tabla *BDCOMUN.MAEART del MSSQL

        $tblEmpresa = new Empresas_Ds_Empresa();
        $listDatos = array('emp_estado' => 1);
        $listDatos = array('emp_id' => 43);
        $rsEmpresas = $tblEmpresa->getAll($listDatos);

        if ($rsEmpresas) {
            foreach ($rsEmpresas as $rsEmpresa) {
                //if($rsEmpresa['emp_id'] == 18)
                //{
                $rsSqlArticulos = Fw_Ds_MsSqlPivot::mainGetAll('_MAIN_FETCH_ALL', $rsEmpresa['emp_codigo'] . 'BDCOMUN', 'MAEART');

                if (count($rsSqlArticulos) > 0) {
                    foreach ($rsSqlArticulos as $rsSqlArticulo) {
                        $tblArticuloFamiliaEmpresa = new Articulos_Ds_ArticuloFamiliaEmpresa();
                        $listDatos = array('afe_emp_id' => $rsEmpresa['emp_id'], 'afa_codigo' => $rsSqlArticulo['AFAMILIA']);
                        $rsArticuloFamiliaEmpresa = $tblArticuloFamiliaEmpresa->getRow($listDatos);
                        if ($rsArticuloFamiliaEmpresa === FALSE) {
                            $rsArticuloFamiliaEmpresa['afa_id'] = 0;
                        }

                        $tblArticuloLineaEmpresa = new Articulos_Ds_ArticuloLineaEmpresa();
                        $listDatos = array('ale_emp_id' => $rsEmpresa['emp_id'], 'ali_codigo' => $rsSqlArticulo['AMODELO']);
                        $rsArticuloLineaEmpresa = $tblArticuloLineaEmpresa->getRow($listDatos);
                        if ($rsArticuloLineaEmpresa === FALSE) {
                            $rsArticuloLineaEmpresa['ali_id'] = 0;
                        }

                        $tblArticuloGrupoEmpresa = new Articulos_Ds_ArticuloGrupoEmpresa();
                        $listDatos = array('age_emp_id' => $rsEmpresa['emp_id'], 'agr_codigo' => $rsSqlArticulo['AGRUPO']);
                        $rsArticuloGrupoEmpresa = $tblArticuloGrupoEmpresa->getRow($listDatos);
                        if ($rsArticuloGrupoEmpresa === FALSE) {
                            $rsArticuloGrupoEmpresa['agr_id'] = 0;
                        }

                        $tblArticuloCategoriaEmpresa = new Articulos_Ds_ArticuloCategoriaEmpresa();
                        $listDatos = array('ace_emp_id' => $rsEmpresa['emp_id'], 'aca_codigo' => $rsSqlArticulo['AMARCA']);
                        $rsArticuloCategoriaEmpresa = $tblArticuloCategoriaEmpresa->getRow($listDatos);
                        if ($rsArticuloCategoriaEmpresa === FALSE) {
                            $rsArticuloCategoriaEmpresa['aca_id'] = 0;
                        }

                        $tblUnidadMedidaEmpresa = new Articulos_Ds_UnidadMedidaEmpresa();
                        $listDatos = array('une_emp_id' => $rsEmpresa['emp_id'], 'unm_codigo' => $rsSqlArticulo['AUNIDAD']);
                        $rsUnidadMedidaEmpresa = $tblUnidadMedidaEmpresa->getRow($listDatos);
                        if ($rsUnidadMedidaEmpresa === FALSE) {
                            $rsUnidadMedidaEmpresa['unm_id'] = 0;
                        }

                        $tblArticuloTipoEmpresa = new Articulos_Ds_ArticuloTipoEmpresa();
                        $listDatos = array('ate_emp_id' => $rsEmpresa['emp_id'], 'ati_codigo' => $rsSqlArticulo['ATIPO']);
                        $rsArticuloTipoEmpresa = $tblArticuloTipoEmpresa->getRow($listDatos);
                        if ($rsArticuloTipoEmpresa === FALSE) {
                            $rsArticuloTipoEmpresa['ati_id'] = 0;
                        }

                        $tblMoneda = new Main_Ds_Moneda();
                        $listDatos = array('mon_codigo' => $rsSqlArticulo['ACODMON']);
                        $rsMoneda = $tblMoneda->getRow($listDatos);

                        /*var_dump($rsArticuloFamiliaEmpresa);
				var_dump($rsArticuloLineaEmpresa);
				var_dump($rsArticuloGrupoEmpresa);
				var_dump($rsArticuloCategoriaEmpresa);
				var_dump($rsUnidadMedidaEmpresa);
				var_dump($rsArticuloTipoEmpresa);
				exit();*/

                        if ($rsArticuloFamiliaEmpresa !== FALSE && $rsArticuloLineaEmpresa !== FALSE && $rsArticuloGrupoEmpresa !== FALSE && $rsArticuloCategoriaEmpresa !== FALSE && $rsUnidadMedidaEmpresa !== FALSE && $rsArticuloTipoEmpresa !== FALSE) {
                            if ($rsSqlArticulo['AFECVEN'] != '') {
                                $fechaVencimiento = new DateTime($rsSqlArticulo['AFECVEN']);

                                $fechaVencimientoFormat = $fechaVencimiento->format('Y-m-d');
                            } else {
                                $fechaVencimientoFormat = NULL;
                            }

                            if ($rsSqlArticulo['ACODPRO'] != '') {
                                $tblProveedor = new Main_Ds_Proveedor();

                                $listDatos = array('prv_codigo');

                                $rsProveedor = $tblProveedor->getRow($listDatos);

                                $idProveedor = $rsProveedor['prv_id'];
                            } else {
                                $idProveedor = NULL;
                            }

                            $tblArticulo = new Articulos_Ds_Articulo();

                            $tblArticuloEmpresa = new Articulos_Ds_ArticuloEmpresa();

                            $listDatos = array(/*'art_emp_id' => $rsEmpresa['emp_id'],*/
                                'art_ati_id' => $rsArticuloTipoEmpresa['ati_id'],
                                'art_afa_id' => $rsArticuloFamiliaEmpresa['afa_id'],
                                'art_aca_id' => $rsArticuloCategoriaEmpresa['aca_id'],
                                'art_ali_id' => $rsArticuloLineaEmpresa['ali_id'],
                                'art_agr_id' => $rsArticuloGrupoEmpresa['agr_id'],
                                'art_unm_id' => $rsUnidadMedidaEmpresa['unm_id'],
                                'art_codigo' => $rsSqlArticulo['ACODIGO']
                            );

                            $rsArticulo = $tblArticulo->getRow($listDatos);

                            if ($rsArticulo !== FALSE) {
                                $listDatos = array('are_emp_id' => $rsEmpresa['emp_id'], 'are_art_id' => $rsArticulo['art_id']);

                                if (!$tblArticuloEmpresa->rowExists($listDatos)) {
                                    $aliasArticulo = '';

                                    if (trim(bmgIsoToUtf($rsSqlArticulo['ADESCRI'])) != trim($rsArticulo['art_nombre'])) {
                                        $aliasArticulo = trim(bmgIsoToUtf($rsSqlArticulo['ADESCRI']));
                                    }

                                    $datosArticuloEmpresa = array(
                                        'are_emp_id' => $rsEmpresa['emp_id'],
                                        'are_art_id' => $rsArticulo['art_id'],
                                        'are_alias' => $aliasArticulo
                                    );

                                    $tblArticuloEmpresa->insert($datosArticuloEmpresa);
                                }
                            } else {
                                $fechaRegistro = new DateTime();

                                $datosArticulo = array(/*'art_emp_id' => $rsEmpresa['emp_id'],*/
                                    'art_ati_id' => $rsArticuloTipoEmpresa['ati_id'],
                                    'art_afa_id' => $rsArticuloFamiliaEmpresa['afa_id'],
                                    'art_aca_id' => $rsArticuloCategoriaEmpresa['aca_id'],
                                    'art_ali_id' => $rsArticuloLineaEmpresa['ali_id'],
                                    'art_agr_id' => $rsArticuloGrupoEmpresa['agr_id'],
                                    'art_unm_id' => $rsUnidadMedidaEmpresa['unm_id'],
                                    'art_mon_id' => $rsMoneda['mon_id'],
                                    'art_prv_id' => $idProveedor,
                                    'art_codigo' => $rsSqlArticulo['ACODIGO'],
                                    'art_nombre' => trim(bmgIsoToUtf($rsSqlArticulo['ADESCRI'])),
                                    'art_precio' => $rsSqlArticulo['APRECIO'],
                                    'art_descuento' => $rsSqlArticulo['ADESCTO'],
                                    'art_precio_compra' => $rsSqlArticulo['APRECOM'],
                                    'art_fecha_vencimiento' => $fechaVencimientoFormat,
                                    'art_estado' => 1,
                                    'art_fecha_registro' => $fechaRegistro->format('Y-m-d'),
                                    'art_hora_registro' => $fechaRegistro->format('H:i:s'),
                                );

                                $idArticulo = $tblArticulo->insert($datosArticulo);

                                if ($idArticulo !== FALSE) {
                                    $datosArticuloEmpresa = array(
                                        'are_emp_id' => $rsEmpresa['emp_id'],
                                        'are_art_id' => $idArticulo,
                                    );

                                    $tblArticuloEmpresa->insert($datosArticuloEmpresa);
                                }

                                var_dump($idArticulo);
                            }
                        }
                    }
                }
                //} //aqui
            }
        }

        regCronLog('Finalizó', 'syncArticulo');
    }

    private function test10012022_2()
    {

        regCronLog('Inició', 'syncArticuloStock');

        //Sincronizar los datos ded la tabla *BDCOMUN.STKART del MSSQL

        $tblEmpresa = new Empresas_Ds_Empresa();
        $listDatos = array('emp_estado' => 1);
        $listDatos = array('emp_id' => 43);
        $rsEmpresas = $tblEmpresa->getAll($listDatos);

        if ($rsEmpresas) {
            foreach ($rsEmpresas as $rsEmpresa) {
                //if($rsEmpresa['emp_id'] == 11)
                //{
                $rsSqlStocks = Fw_Ds_MsSqlPivot::mainGetAll('_MAIN_FETCH_ALL', $rsEmpresa['emp_codigo'] . 'BDCOMUN', 'STKART');

                if (count($rsSqlStocks)) {
                    foreach ($rsSqlStocks as $rsSqlStock) {
                        $tblEmpresaOrganizacion = new Empresas_Ds_EmpresaOrganizacion();

                        $tblArticuloStock = new Articulos_Ds_ArticuloStock();

                        $tblArticuloEmpresa = new Articulos_Ds_ArticuloEmpresa();

                        $listDatos = array('emo_emp_id' => $rsEmpresa['emp_id'], 'emo_codigo' => $rsSqlStock['STALMA']);

                        $rsEmpresaOrganizancion = $tblEmpresaOrganizacion->getRow($listDatos);

                        if ($rsEmpresaOrganizancion !== FALSE) {
                            $listDatos = array('art_codigo' => trim($rsSqlStock['STCODIGO']), 'are_emp_id' => $rsEmpresa['emp_id']);

                            $rsArticuloEmpresa = $tblArticuloEmpresa->getRow($listDatos);

                            if ($rsArticuloEmpresa !== FALSE) {
                                $listDatos = array('ars_emp_id' => $rsEmpresa['emp_id'], 'ars_emo_id' => $rsEmpresaOrganizancion['emo_id'], 'ars_art_codigo' => $rsSqlStock['STCODIGO']);

                                $rsArticuloStock = $tblArticuloStock->getRow($listDatos);

                                if ($rsArticuloStock !== FALSE) {
                                    // verificar los stocks de cada item
                                    $datosArticuloStock = array(
                                        'ars_disponible' => $rsSqlStock['STSKDIS'],
                                        'ars_precio' => $rsSqlStock['STKPREPRO'] == '' ? NULL : $rsSqlStock['STKPREPRO'],
                                        'ars_ultimo' => $rsSqlStock['STKPREULT']
                                    );

                                    $respuesta = $tblArticuloStock->update($datosArticuloStock, array('conditions' => 'ars_id = ?', 'bind' => array($rsArticuloStock['ars_id'])));

                                    if ($respuesta) {
                                        var_dump($rsArticuloStock['ars_id']);
                                        var_dump($rsSqlStock['STKPREPRO']);
                                    }
                                } else {
                                    $datosArticuloStock = array(
                                        'ars_emp_id' => $rsEmpresa['emp_id'],
                                        'ars_art_id' => $rsArticuloEmpresa['art_id'],
                                        'ars_emo_id' => $rsEmpresaOrganizancion['emo_id'],
                                        'ars_art_codigo' => trim($rsSqlStock['STCODIGO']),
                                        'ars_disponible' => $rsSqlStock['STSKDIS'],
                                        'ars_precio' => $rsSqlStock['STKPREPRO'] == '' ? NULL : $rsSqlStock['STKPREPRO'],
                                        'ars_ultimo' => $rsSqlStock['STKPREULT']
                                    );

                                    $idArticuloStock = $tblArticuloStock->insert($datosArticuloStock);

                                    var_dump($idArticuloStock);
                                }
                            }
                        }
                    }
                }
                //} //aqui
            }
        }

        regCronLog('Finalizó', 'syncArticuloStock');
        exit();
    }


    private function other()
    {
        header('Content-Type: application/json');
        $rsEmpresas = mainGetAll('_MAIN_FETCH_ALL', 'BDWENCO', 'EMPRESA');
        return var_dump($rsEmpresas);
        exit();

        echo "<pre>";
        var_dump($_SESSION);
        echo "</pre>";
        exit();
        $sql = new Fw_Ds_Select;
        $sql->select()
            ->from(array('do' => TBL_DCN_DOCUMENTO), array('dcu_id', 'dcu_estado'))
            ->joinLeft(array('op' => TBL_DCN_DOCUMENTO_ORDEN_PAGO), 'do.dcu_id = op.op_dcu_id', array('op_id', 'op_estado'))
            ->where('do.dcu_emp_id = :empresa', array('empresa' => 20), TRUE)
            ->where('do.dcu_loc_id = :localidad', array('localidad' => 1), TRUE)
            ->where('do.dcu_cdo_id = :clasificacion', array('clasificacion' => 1), TRUE)
            ->where('do.dcu_usu_id_propietario = :usuario', array('usuario' => 112), TRUE)
            ->where('do.dcu_eliminado = :eliminado', array('eliminado' => 0), TRUE);

        $sql->prepare();
        $items = $sql->fetchAll();
        $count = 0;
        foreach ($items as $key => $item) {
            if ($item['op_estado'] != null) { //Es documento nuevo
                if ($item['op_estado'] == DCN_DOCUMENTO_ESTADO_ID_REGISTRADO) {
                    $count++;
                }
            } else { //Es documento antiguo
                if ($item['dcu_estado'] == DCN_DOCUMENTO_ESTADO_ID_REGISTRADO) {
                    $count++;
                }
            }
        }

        echo "<pre>";
        //echo var_dump($items);
        echo "</pre>";
        echo $count;
        exit();

        $tblDcnDocumento = new Documentos_Ds_DcnDocumento();
        $documentosPendientes = $tblDcnDocumento->getDocumentosPendientes($_SESSION[FE_USER_SESSION]['usu_id']);
        echo "<pre>";
        var_dump($documentosPendientes);
        echo "</pre>";
        exit();
        $tblPersona = new Personas_Ds_Persona();
        $rsPersonaTmp = $tblPersona->getPersonaIdToDni("44781227");
        echo "<pre>";
        var_dump($rsPersonaTmp);
        echo "</pre>";
        exit();

        echo 1.1;
        exit();
        $generator = new Picqer\Barcode\BarcodeGeneratorSVG();

        $barcode = $generator->getBarcode('3UQDLNG5GWUAGSU6LPYW', $generator::TYPE_CODE_128, 0.76, 45);
        echo $barcode;
        exit();
        $file = "/home/www/erp/data/documentos/tmp/20600866932-01-F002-00000527.xml";
        $página_inicio = file_get_contents($file);
        echo $página_inicio;
        exit();
        //$img = "/home/www/erp/public/fotocheck/empresas/11.png"; //farms
        //$img = "/home/www/erp/public/fotocheck/empresas/archivo_45332.png"; //new farms
        //$img = "/home/www/erp/public/fotocheck/empresas/19.png"; //mai shi
        //$img = "/home/www/erp/public/fotocheck/empresas/archivo_45333.png"; //new mai shi
        //$img = "/home/www/erp/public/fotocheck/empresas/20.png"; //pfz
        $img = "/home/www/erp/public/fotocheck/empresas/archivo_45334.png"; //new pfz
        $dat = base64_encode(file_get_contents($img));
        $src = 'data:' . mime_content_type($img) . ';base64,' . $dat;
        echo "<img src=\"$src\">";
        exit();
        exit();
        //$ids = array(6782,6781,6780,6514,6513,6512,6496,6403,6360,4575,4461,4460,4345,4344);
        //$ids = array(6859,6856,6667,6544,6520,6500,6432,6431,5453,4751,4667,4666,4664,2737,2736,2735,2734);
        //$ids = array(773,1931,4666,4667,6500,6545,6569,6856,6859);
        $ids = array(3597, 5121, 5343, 5344, 5345, 5395, 5550, 5551, 5552, 2892, 3823, 4318, 4391, 4392, 4394, 4395, 4396, 4397, 4398, 4399, 4400, 4455, 4456, 4457, 5419, 5443, 5548, 5549, 3905, 3919, 3920, 3922, 3925, 3934, 4276, 4277, 4278, 4279, 4519, 4520, 4521, 4522, 4523, 4524, 4525, 4526, 4527, 4528, 4529, 4530, 4531, 4532, 4533, 4534, 4535, 4536, 4537, 4538, 4539, 4540, 4541, 4542, 4543, 4544, 4545, 4546, 4547, 4548, 4549, 4550, 4551, 4552, 4553, 4554, 4555, 4556, 4557, 4558, 4559);

        foreach ($ids as $id) {

            $sql = new Fw_Ds_Select();

            $sql->select()
                ->from(["fd" => TBL_FCT_DOCUMENTO])
                ->joinInner(["em" => TBL_EMPRESA], "em.emp_id = fd.doc_emp_id")
                ->joinInner(["ftd" => TBL_FCT_TIPO_DOCUMENTO], "ftd.tdd_id = fd.doc_tdd_id")
                ->joinInner(["mo" => TBL_FCT_TIPO_MONEDA], "mo.tim_id = fd.doc_tim_id")
                ->where("fd.doc_id = :id", ["id" => $id], TRUE);

            $sql->prepare();

            $documentoBaja = $sql->fetchRow();

            $ruc = (string) $documentoBaja["emp_ruc"];
            $tipoDoc = (string) $documentoBaja["tdd_codigo"];
            $serie = (string) $documentoBaja["doc_dos_serie"];
            $correlativo = (string) $documentoBaja["doc_codigo"];
            $fechaEmision = DateTime::createFromFormat('Y-m-d', $documentoBaja["doc_fecha_emision"]);
            $fechaEmision = $fechaEmision->format("d/m/Y");
            $importe = (string) $documentoBaja["doc_total"];
            $tipoMoneda = (string) $documentoBaja["tim_codigo"];
            switch ($documentoBaja["doc_estado"]) {
                case 0:
                    $estado = "Registrado";
                    break;
                case 1:
                    $estado = "Ingresado";
                    break;
                case 2:
                    $estado = "En aprobación";
                    break;
                case 3:
                    $estado = "Aprobado";
                    break;
                default:
                    $estado = "";
                    break;
            }
            switch ($documentoBaja["doc_estado_sunat"]) {
                case 0:
                    $estadoSunat = "No enviado";
                    break;
                case 1:
                    $estadoSunat = "Con excepciones";
                    break;
                case 2:
                    $estadoSunat = "Con errores";
                    break;
                case 3:
                    $estadoSunat = "Con observaciones";
                    break;
                case 4:
                    $estadoSunat = "Enviado";
                    break;
                default:
                    $estadoSunat = "";
                    break;
            }
            //echo $documentoBaja["doc_id"] . "\t" . $ruc . "\t" . $tipoDoc . "\t" . $serie . "\t" . $correlativo . "\t" . $fechaEmision . "\t" . $importe . "\t";

            try {
                $responseSunat = Api_Cpe::consultaValidezCpe($ruc, $tipoDoc, $serie, $correlativo, $fechaEmision, $importe);

                if ($responseSunat != false) {
                    $code = $responseSunat->cpe;
                    $description = $responseSunat->str->cpe;
                    echo $id . " / " . $documentoBaja["emp_abreviatura"] . " / " . $documentoBaja["tdd_nombre"] . " / " . $documentoBaja["doc_serie_codigo"] . " / Estado SUNAT: " . $description;
                    echo "<br>";
                } else {
                    $response = ['status' => 3, 'error' => "No hubo respuesta de Sunat"];
                    echo json_encode($response);
                }
            } catch (Exception $e) {
                $response = ['status' => 3, 'error' => "La consulta a SUNAT ha fallado, escriba ACEPTADO o RECHAZADO según resultado SUNAT"];
                echo json_encode($response);
            }
        }

        exit();

        //Script para generar el excel con las facturas a dar de baja

        $sql = new Fw_Ds_Select();

        $sql->select()
            ->from(["fd" => TBL_FCT_DOCUMENTO])
            ->joinInner(["em" => TBL_EMPRESA], "em.emp_id = fd.doc_emp_id")
            ->joinInner(["ftd" => TBL_FCT_TIPO_DOCUMENTO], "ftd.tdd_id = fd.doc_tdd_id")
            ->joinInner(["mo" => TBL_FCT_TIPO_MONEDA], "mo.tim_id = fd.doc_tim_id")
            ->where("fd.doc_debaja = :baja", ["baja" => 1], TRUE);

        $sql->prepare();

        $rsFctDocumentoBaja = $sql->fetchAll();

        $objPHPExcel = new PHPExcel();
        $objPHPExcel->getProperties()->setCreator("Soporte sistema ERP")
            ->setLastModifiedBy("Soporte sistema ERP")
            ->setTitle("Documentos con solicitud de baja")
            ->setSubject("Documentos con solicitud de baja")
            ->setDescription("Documentos con solicitud de baja")
            ->setKeywords("Documentos con solicitud de baja")
            ->setCategory("Documentos con solicitud de baja");

        $objPHPExcel->getDefaultStyle()->getFont()->setName('Arial')->setSize(9);

        $objPHPExcel->setActiveSheetIndex(0)
            ->setCellValue('A1', 'N°')
            ->setCellValue('B1', 'Emisor')
            ->setCellValue('C1', 'Comprobante')
            ->setCellValue('D1', 'Estado')
            ->setCellValue('E1', 'Estado SUNAT')
            ->setCellValue('F1', 'Estado REAL SUNAT')
            ->setCellValue('G1', 'Serie')
            ->setCellValue('H1', 'Numero')
            ->setCellValue('I1', 'Fecha emisión')
            ->setCellValue('J1', 'Moneda')
            ->setCellValue('K1', 'Importe')
            ->setCellValue('L1', 'Fecha solicitud baja')
            ->setCellValue('M1', 'Motivo baja');

        $objPHPExcel->getActiveSheet()->getStyle('A1:M1')->getFont()->setBold(true);
        $objPHPExcel->getActiveSheet()->getStyle('A1:M1')->getFont()->setName('Arial')->setSize(11);
        $objPHPExcel->getActiveSheet()->getStyle('A1:M1')->applyFromArray(['fill' => ['type' => PHPExcel_Style_Fill::FILL_SOLID, 'color' => ['rgb' => 'CACFD2']]]);

        $objPHPExcel->getActiveSheet()->getColumnDimension('A')->setAutoSize(true);
        $objPHPExcel->getActiveSheet()->getColumnDimension('B')->setAutoSize(true);
        $objPHPExcel->getActiveSheet()->getColumnDimension('C')->setAutoSize(true);
        $objPHPExcel->getActiveSheet()->getColumnDimension('D')->setAutoSize(true);
        $objPHPExcel->getActiveSheet()->getColumnDimension('E')->setAutoSize(true);
        $objPHPExcel->getActiveSheet()->getColumnDimension('F')->setAutoSize(true);
        $objPHPExcel->getActiveSheet()->getColumnDimension('G')->setAutoSize(true);
        $objPHPExcel->getActiveSheet()->getColumnDimension('H')->setAutoSize(true);
        $objPHPExcel->getActiveSheet()->getColumnDimension('I')->setAutoSize(true);
        $objPHPExcel->getActiveSheet()->getColumnDimension('J')->setAutoSize(true);
        $objPHPExcel->getActiveSheet()->getColumnDimension('K')->setAutoSize(true);
        $objPHPExcel->getActiveSheet()->getColumnDimension('L')->setAutoSize(true);
        $objPHPExcel->getActiveSheet()->getColumnDimension('M')->setAutoSize(true);

        $rowsIni = 2;

        foreach ($rsFctDocumentoBaja as $documentoBaja) {
            $ruc = (string) $documentoBaja["emp_ruc"];
            $tipoDoc = (string) $documentoBaja["tdd_codigo"];
            $serie = (string) $documentoBaja["doc_dos_serie"];
            $correlativo = (string) $documentoBaja["doc_codigo"];
            $fechaEmision = DateTime::createFromFormat('Y-m-d', $documentoBaja["doc_fecha_emision"]);
            $fechaEmision = $fechaEmision->format("d/m/Y");
            $importe = (string) $documentoBaja["doc_total"];
            $tipoMoneda = (string) $documentoBaja["tim_codigo"];
            switch ($documentoBaja["doc_estado"]) {
                case 0:
                    $estado = "Registrado";
                    break;
                case 1:
                    $estado = "Ingresado";
                    break;
                case 2:
                    $estado = "En aprobación";
                    break;
                case 3:
                    $estado = "Aprobado";
                    break;
                default:
                    $estado = "";
                    break;
            }
            switch ($documentoBaja["doc_estado_sunat"]) {
                case 0:
                    $estadoSunat = "No enviado";
                    break;
                case 1:
                    $estadoSunat = "Con excepciones";
                    break;
                case 2:
                    $estadoSunat = "Con errores";
                    break;
                case 3:
                    $estadoSunat = "Con observaciones";
                    break;
                case 4:
                    $estadoSunat = "Enviado";
                    break;
                default:
                    $estadoSunat = "";
                    break;
            }
            //echo $documentoBaja["doc_id"] . "\t" . $ruc . "\t" . $tipoDoc . "\t" . $serie . "\t" . $correlativo . "\t" . $fechaEmision . "\t" . $importe . "\t";

            try {
                $responseSunat = Api_Cpe::consultaValidezCpe($ruc, $tipoDoc, $serie, $correlativo, $fechaEmision, $importe);

                if ($responseSunat != false) {
                    $code = $responseSunat->cpe;
                    $description = $responseSunat->str->cpe;

                    $objPHPExcel->setActiveSheetIndex(0)
                        ->setCellValueExplicit('A' . $rowsIni, $documentoBaja["doc_id"])
                        ->setCellValue('B' . $rowsIni, $documentoBaja["emp_nombre"])
                        ->setCellValue('C' . $rowsIni, $documentoBaja["tdd_nombre"])
                        ->setCellValue('D' . $rowsIni, $estado)
                        ->setCellValue('E' . $rowsIni, $estadoSunat)
                        ->setCellValue('F' . $rowsIni, $description)
                        ->setCellValue('G' . $rowsIni, $serie)
                        ->setCellValue('H' . $rowsIni, $correlativo)
                        ->setCellValue('I' . $rowsIni, $fechaEmision)
                        ->setCellValue('J' . $rowsIni, $tipoMoneda)
                        ->setCellValue('K' . $rowsIni, $importe)
                        ->setCellValue('L' . $rowsIni, $documentoBaja['doc_debaja_fecha'])
                        ->setCellValue('M' . $rowsIni, $documentoBaja['doc_debaja_motivo']);

                    $objPHPExcel->getActiveSheet()->getStyle('A' . $rowsIni . ':M' . $rowsIni)->getFont()->setName('Arial')->setSize(11);

                    $objPHPExcel->getActiveSheet()->getColumnDimension('A')->setAutoSize(true);

                    $rowsIni++;
                } else {
                    $response = ['status' => 3, 'error' => "No hubo respuesta de Sunat"];
                    echo json_encode($response);
                }
            } catch (Exception $e) {
                $response = ['status' => 3, 'error' => "La consulta a SUNAT ha fallado, escriba ACEPTADO o RECHAZADO según resultado SUNAT"];
                echo json_encode($response);
            }
        }

        //nombre xlsx
        $fechaGeneracion = new DateTime();

        $nombreXlsx = 'listado-de-documentos-dados-de-baja' . $fechaGeneracion->format('U');

        // Rename worksheet
        //$objPHPExcel->getActiveSheet()->setTitle('Dsctos');
        // Set active sheet index to the first sheet, so Excel opens this as the first sheet
        $objPHPExcel->setActiveSheetIndex(0);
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
    }
}

class Fw_Ds_RegistrySandbox extends Fw_Ds_Ds
{
    private $tableName = 'ws_registry';

    function __construct()
    {
        $this->table = $this->tableName;
    }

    public function getRegistry($clave = '')
    {
        if ($clave != '') {
            $rsRegistry = $this->getRow(array('reg_clave' => $clave));

            if ($rsRegistry !== FALSE) {
                return $rsRegistry['reg_predeterminado'];
            }
        }

        return FALSE;
    }

    public function getCampoValidacionAsistenciaEmpleado()
    {
        $rsRegistry = $this->getRow(['reg_clave' => 'ASISTENCIA_EMPLEADO_CODIGO_VALIDACION']);

        if ($rsRegistry !== FALSE) {
            return $rsRegistry['reg_predeterminado'];
        }

        return 'CODIGO';
    }
}

class Main_Ds_PersonaSandbox extends Fw_Ds_Ds
{
    private $tableName = 'ws_persona';

    function __construct()
    {
        $this->table = $this->tableName;
    }

    public function getPersona()
    {
        $sql = new Fw_Ds_Select();

        $sql->select()
            ->from($this->tableName)
            ->where('prs_id = ?', $_SESSION[FE_USER_SESSION]['usu_prs_id']);

        $sql->prepare();

        return $sql->fetchRow();
    }

    public function setConfigPersona()
    {
        $sql = new Fw_Ds_Select();

        $sql->select()
            ->from($this->tableName)
            ->where('prs_id = ?', $_SESSION[FE_USER_SESSION]['usu_prs_id']);

        $sql->prepare();

        $rsPersona = $sql->fetchRow();

        if ($rsPersona !== FALSE) {
            $_SESSION[FE_USER_SESSION]['__persona'] = $rsPersona;
        }
    }

    public function getDatosPersonaById($idPersona = '')
    {
        if ($idPersona != '') {
            $rsPersona = $this->getRow(array('prs_id' => $idPersona));

            return $rsPersona;
        }

        return false;
    }

    public function getPersonaById($idPersona = '', $idLocalidad = '')
    {
        if ($idPersona != '') {

            $sql = new Fw_Ds_Select();

            $sql->select()
                ->from(array('ps' => TBL_PERSONA))
                ->joinLeft(array('pl' => TBL_PERSONA_LOCALIDAD), 'ps.prs_id = pl.prl_prs_id')
                ->where('ps.prs_id = ?', $idPersona);

            /*if($_SESSION[FE_USER_SESSION]['__persona_empresa_organizacion_entorno_trabajo']['emo_loc_id'] != '')
				{
					$sql->where('pl.prl_loc_id = ?', $_SESSION[FE_USER_SESSION]['__persona_empresa_organizacion_entorno_trabajo']['emo_loc_id']);
				}*/

            if ($idLocalidad != '') {
                $sql->where('pl.prl_loc_id = ?', $idLocalidad);
            }

            $sql->prepare();

            $rsPersona = $this->getRow(array('prs_id' => $idPersona));
            //$rsPersona = $sql->fetchRow();

            $rsPersonaFormated = false;

            if ($rsPersona) {
                if ($idLocalidad != '') {
                    $rsPersonaFormated = array(
                        'prs_nombres' => ucwords(mb_strtolower($rsPersona['prs_nombres'])),
                        'prs_apellido_paterno' => ucwords(mb_strtolower($rsPersona['prs_apellido_paterno'])),
                        'prs_apellido_materno' => ucwords(mb_strtolower($rsPersona['prs_apellido_materno'])),
                        'prs_doi_numero' => $rsPersona['prs_doi_numero'],
                        'prs_estado' => $rsPersona['prl_estado'],
                        'prs_situacion' => $rsPersona['prl_situacion']
                    );
                } else {
                    $rsPersonaFormated = array(
                        'prs_nombres' => ucwords(mb_strtolower($rsPersona['prs_nombres'])),
                        'prs_apellido_paterno' => ucwords(mb_strtolower($rsPersona['prs_apellido_paterno'])),
                        'prs_apellido_materno' => ucwords(mb_strtolower($rsPersona['prs_apellido_materno'])),
                        'prs_doi_numero' => $rsPersona['prs_doi_numero'],
                        'prs_estado' => $rsPersona['prs_estado'],
                        'prs_situacion' => $rsPersona['prs_situacion']
                    );
                }
            }

            return $rsPersonaFormated;
        }

        return false;
    }

    public function getPersonaDatosGeneral($datoValor = [])
    {
        $rsFormated = array();

        if (is_array($datoValor)) {
            $sql = new Fw_Ds_Select();

            $nuevoDatoValor = array();

            $sql->select()
                ->from(array('p' => $this->tableName))
                ->joinLeft(array('ps' => TBL_PERSONA_ESTADO_CIVIL), 'p.prs_stc_id = ps.stc_id', array('stc_nombre'))
                ->joinLeft(array('pg' => TBL_PERSONA_GENERO), 'p.prs_gro_id = pg.gro_id', array('gro_nombre'))
                ->joinLeft(array('td' => TBL_TIPO_DOCUMENTO_IDENTIDAD), 'p.prs_doi_id = td.tdi_id', array('tdi_nombre'));

            if (key($datoValor) == 'id') {
                //$nuevoDatoValor = array('prs_id' => $datoValor[key($datoValor)]);
                $sql->where('prs_id = ?', $datoValor[key($datoValor)]);
            }
            //echo $sql->query();
            $sql->prepare();

            $rsPersona = $sql->fetchRow();

            if ($rsPersona) {
                $fechaNacimiento = new DateTime($rsPersona['prs_fecha_nacimiento']);

                $rsFormated = array(
                    'id' => $rsPersona['prs_id'],
                    'codigo' => $rsPersona['prs_codigo'],
                    'nombres' => ucwords(mb_strtolower($rsPersona['prs_nombres'])),
                    'apellido_paterno' => ucwords(mb_strtolower($rsPersona['prs_apellido_paterno'])),
                    'apellido_materno' => ucwords(mb_strtolower($rsPersona['prs_apellido_materno'])),
                    'genero' => ucwords(mb_strtolower($rsPersona['gro_nombre'])),
                    'tipo_di' => ucwords(mb_strtolower($rsPersona['tdi_nombre'])),
                    'nro_di' => $rsPersona['prs_doi_numero'],
                    'estado_civil' => ucwords(mb_strtolower($rsPersona['stc_nombre'])),
                    'fecha_nacimiento' => $fechaNacimiento->format('d/m/Y'),
                    'foto_perfil' => $rsPersona['prs_foto_perfil']
                );
            }
        }

        return $rsFormated;
    }

    public function existeDni($dni = '')
    {
        if ($dni != '') {
            return $this->rowExists(array('prs_doi_numero' => $dni));
        }

        return FALSE;
    }

    public function getPersonaOrganizacionAreaCargo($idPersona = '')
    {
        if ($idPersona != '') {
            $sql = new Fw_Ds_Select();

            $sql->select()
                ->from(array('pe' => TBL_PERSONA), array('prs_id', 'prs_nombres', 'prs_apellido_paterno', 'prs_apellido_materno', 'prs_doi_numero'))
                ->joinLeft(array('us' => TBL_USUARIO), 'pe.prs_id = us.usu_prs_id', array('usu_id'))
                ->where('prs_id = ?', $idPersona);

            $sql->prepare();

            $rsPersona = $sql->fetchRow();

            if ($rsPersona !== FALSE) {

                $sql->select()
                    ->from(array('pe' => TBL_PERSONA_EMPRESA), array('phe_emc_id'))
                    ->joinLeft(array('ea' => TBL_EMPRESA_AREA), 'pe.phe_ema_id = ea.ema_id', array('ema_area'))
                    ->joinLeft(array('ec' => TBL_EMPRESA_CARGO), 'pe.phe_emc_id = ec.emc_id', array('emc_cargo'))
                    ->where('phe_prs_id = ?', $rsPersona['prs_id'])
                    ->where('phe_principal = ?', 1);

                $sql->prepare();

                $rsCargo = $sql->fetchRow();

                if ($rsCargo === FALSE) {
                    $rsCargo = array();
                }
            }

            return array_merge($rsPersona, $rsCargo);
        }
    }

    public function getPersonaOrganizacionCargo($idPersona = '')
    {
        if ($idPersona != '') {
            $sql = new Fw_Ds_Select();

            $sql->select()
                ->from(array('pe' => TBL_PERSONA), array('prs_id', 'prs_nombres', 'prs_apellido_paterno', 'prs_apellido_materno'))
                ->where('prs_id = ?', $idPersona);

            $sql->prepare();

            $rsPersona = $sql->fetchRow();

            if ($rsPersona !== FALSE) {
                $sql->select()
                    ->from(array('po' => TBL_PERSONA_EMPRESA_ORGANIZACION), array('peo_id'))
                    ->joinLeft(array('eo' => TBL_EMPRESA_ORGANIZACION), 'po.peo_emo_id = eo.emo_id', array('emo_organizacion'))
                    ->where('po.peo_prs_id = ?', $rsPersona['prs_id'])
                    ->where('po.peo_principal = ?', 1);

                $sql->prepare();

                $rsOrganizacion = $sql->fetchRow();

                if ($rsOrganizacion === FALSE) {
                    $rsOrganizacion = array();
                }

                $sql->select()
                    ->from(array('pe' => TBL_PERSONA_EMPRESA), array('phe_emc_id'))
                    ->joinLeft(array('ec' => TBL_EMPRESA_CARGO), 'pe.phe_emc_id = ec.emc_id', array('emc_cargo'))
                    ->where('phe_prs_id = ?', $rsPersona['prs_id'])
                    ->where('phe_principal = ?', 1);

                $sql->prepare();

                $rsCargo = $sql->fetchRow();

                if ($rsCargo === FALSE) {
                    $rsCargo = array();
                }
            }

            return array_merge($rsPersona, $rsOrganizacion, $rsCargo);
        }
    }

    //funciones para Asistencia

    public function getPersonaIdToDni($valor = '', $tipo = 1, $valorValidacion = '') // $tipo = 1: DNI y 2: ID 
    {
        if ($valor != '') {
            if ($tipo == 1) {

                if ($valorValidacion != '') {
                    if ($valorValidacion == 'CODIGO') {
                        $campoNombre = 'prs_codigo_unico';
                    } else {
                        $campoNombre = 'prs_doi_numero';
                    }
                } else {
                    if (strlen($valor) == 20) {
                        $campoNombre = 'prs_codigo_unico';
                    } else {
                        $campoNombre = 'prs_doi_numero';
                    }
                }
            } else {
                $campoNombre = 'prs_id';
            }

            $sql = new Fw_Ds_Select();

            $sql->select()
                ->from(['pe' => TBL_PERSONA])
                ->where('prs_invisible = ?', 0)
                ->where($campoNombre . ' = ?', $valor);

            $sql->prepare();

            $rsPersona = $sql->fetchRow();


            if ($rsPersona !== false) {
                if ($rsPersona['prs_estado'] == 1) {
                    $estado = 'Activo';
                    $estadoClass = 'mdl-bg-color-activo-_ext';
                } elseif ($rsPersona['prs_estado'] == 2) {
                    $estado = 'Bloqueado';
                    $estadoClass = 'mdl-bg-color-baja-_ext';
                } else {
                    $estado = 'Inactivo';
                    $estadoClass = 'mdl-bg-color-inactivo-_ext';
                }

                if ($rsPersona['prs_foto_perfil'] == 1) {
                    $htmlImgFotoPerfil = '<img src="' . PRINCIPAL_WEB_ROOT . '/svc/img/x260/fotoperfil_foto-' . $rsPersona['prs_id'] . '.png" alt="" style="width: 100%; height: auto;" />';
                } else {
                    $htmlImgFotoPerfil = 'person';
                }

                $datosPersona = [
                    'persona_id' => $rsPersona['prs_id'],
                    'persona_codigo' => $rsPersona['prs_codigo_unico'],
                    'persona_nombre' => $rsPersona['prs_nombres'],
                    'persona_apellido_paterno' => $rsPersona['prs_apellido_paterno'],
                    'persona_apellido_materno' => $rsPersona['prs_apellido_materno'],
                    'persona_dni' => $rsPersona['prs_doi_numero'],
                    'persona_estado' => $rsPersona['prs_estado'],
                    'persona_estado_texto' => $estado,
                    'persona_estado_class' => $estadoClass,
                    'persona_foto' => $rsPersona['prs_foto_perfil'],
                    'persona_ingreso' => $rsPersona['prs_ingreso'],
                    'persona_html_img_foto_perfil' => $htmlImgFotoPerfil
                ];

                $sql = new Fw_Ds_Select();

                $sql->select()
                    ->from(array('pe' => TBL_PERSONA_EMPRESA), array('phe_emc_id'))
                    ->joinLeft(array('ec' => TBL_EMPRESA_CARGO), 'pe.phe_emc_id = ec.emc_id', array('emc_cargo'))
                    ->joinLeft(array('et' => TBL_EMPRESA_TIPO_TRABAJADOR), 'pe.phe_etr_id = et.etr_id', array('etr_id', 'etr_codigo', 'etr_descripcion'))
                    ->joinLeft(array('pl' => TBL_PERSONA_LOCALIDAD), 'pe.phe_prs_id = pl.prl_prs_id', array('prl_estado', 'prl_situacion', 'prl_presente', 'prl_loc_id', 'prl_db_origen'))
                    ->where('phe_prs_id = ?', $rsPersona['prs_id'])
                    ->where('phe_principal = ?', 1);

                $sql->prepare();

                $rsCargoTipoTrabajador = $sql->fetchRow();

                if ($rsCargoTipoTrabajador !== false) {
                    $datosPersona['persona_cargo'] = $rsCargoTipoTrabajador['emc_cargo'];
                    $datosPersona['persona_tipo_trabajador_id'] = $rsCargoTipoTrabajador['etr_id'];
                    $datosPersona['persona_tipo_trabajador'] = $rsCargoTipoTrabajador['etr_descripcion'];
                }
                //var_dump($datosPersona);
                //return 1;
                return $datosPersona;
                exit();
            }
        }
        /* return 2;
        return false; */
        return $datosPersona;
    }

    public function asignarIngresado($idPersona = '')
    {
        if ($idPersona != '') {
            $datosPersona = ['prs_ingreso' => 1];

            return $this->update($datosPersona, ['conditions' => 'prs_id = ?', 'bind' => [$idPersona]]);
        }
    }

    public function asignarSalida($idPersona = '')
    {
        if ($idPersona != '') {
            $datosPersona = ['prs_ingreso' => 0];

            return $this->update($datosPersona, ['conditions' => 'prs_id = ?', 'bind' => [$idPersona]]);
        }
    }
}
