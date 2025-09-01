<?php

ini_set('memory_limit', '1024M');
ini_set('max_execution_time', '600');

class Documentos_Fe_Svc_ProcesosDocumentoStarsoft
{
    
    private $table;

    protected function selectTable($table, $datos){

        $listTable = [
            'Starsoft' => new Documentos_Ds_DcnDocumentoStarsoft(),
            'CentroCosto' => new Empresas_Ds_EmpresaCentroCosto(),
            'Cuenta' => new Documentos_Ds_DcnCuenta(),
            'Documento' => new Documentos_Ds_DcnDocumento(),
            'DocumentoEstado' => new Documentos_Ds_DcnDocumentoEstado(),
            'DocumentoClase' => new Documentos_Ds_DcnClaseDocumento()
        ];

        if (array_key_exists($table, $listTable)) {
            $this->table = $listTable[$table];
        } else {
            echo json_encode(['status' => 1, 'error' => 'Table no reconocida: ' . $table]);
            exit();
        }

        if ($table === 'Starsoft') {

            if (isset($datos->doc_star_fecha_inicio)) {
                $datos->doc_star_fecha_inicio = ((new DateTime(preg_replace('/ \(.*\)$/', '', $datos->doc_star_fecha_inicio)))->setTimezone(new DateTimeZone('America/Lima')))->format('Y-m-d');
            }

            if (isset($datos->doc_star_fecha_final)) {
                $datos->doc_star_fecha_final = ((new DateTime(preg_replace('/ \(.*\)$/', '', $datos->doc_star_fecha_final)))->setTimezone(new DateTimeZone('America/Lima')))->format('Y-m-t');
            }

            $datos->doc_star__emp_id = $_SESSION[FE_USER_SESSION]['__persona_empresa_entorno_trabajo']['emp_id'];
            $datos->doc_star__loc_id = $_SESSION[FE_USER_SESSION]['__persona_empresa_organizacion_entorno_trabajo']['emo_loc_id'];
            $datos->doc_star__prs_id = $_SESSION[FE_USER_SESSION]['__persona']['prs_id'];

            $datos->doc_star_cuentas = implode(',', $datos->doc_star_cuentas);
            $datos->doc_star_estados = implode(',', $datos->doc_star_estados);
            $datos->doc_star_clases = implode(',', $datos->doc_star_clases);

        }

    }

    public function ListadoDatos(){
		
		header('Content-Type: application/json');
			
		$callback = $_GET['callback'];

        if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_POST)) {
           $datos = $_POST;
        } elseif ($_SERVER['REQUEST_METHOD'] === 'GET' && !empty($_GET)) {
           $datos = $_GET;
        } else {
            echo json_encode(['status' => 1, 'error' => 'No se recibieron datos o el método no es POST/GET.']);
            exit();
        }

        $this->selectTable(($_POST['table']) ? $_POST['table'] : $_GET['table'], '');
		
		$rsListado = $this->table->Listado($datos, $_GET['q']);

		if($_GET['q']){

			echo json_encode(['data' => $rsListado['rs'], 'count' => $rsListado['total'] ]);
			exit();

		}
			
		echo $callback . '(' . json_encode(['data' => $rsListado['rs'], 'count' => $rsListado['total'] ]) . ')';
		
	}

    public function RegistroDatos(){

        header('Content-Type: application/json');

        $datos = json_decode($_POST['datos']);

        $this->selectTable($_POST['table'], $datos);

        $id = $this->table->getTable()['id'];

        if ($_POST['table'] === 'Starsoft') {

            $datos = $this->GenerarExcelStarsoft($datos);
            
        }

        try{

            if($datos->$id != ""){

				$update = $this->table->update((array)$datos, ['conditions' => $id.' = ?', 'bind' => [$datos->$id]]);

				if(!$update){
                    
                    echo json_encode(['status' => 1, 'error' => 'Hubo un error al actualizar los datos.']);
                    exit();

                }

               echo json_encode(['status' => 2, 'success' => 'Actualización realizado']);
               exit();
			
			}

            unset($datos->$id);
			
			$register = $this->table->insert((array)$datos);

			if(!$register){

				echo json_encode(['status' => 1, 'error' => 'Hubo un error al registrar los datos.']);
				exit();

			}

            echo json_encode(['status' => 2, 'success' => 'Registro Realizado']);
            exit();


        } catch (\Exception $e) {
			
			$this->ManejoErrores($e);
			
		}

    }

    public function SeleccionarDatos(){
		
		header('Content-Type: application/json');

        $this->selectTable($_POST['table'], '');
		
		$rsDatos = $this->table->getRow([$this->table->getTable()['id'] => $_POST['id']]);

		echo json_encode(['status' => 2, 'success' => 'Registro encontrado', 'datos'.$_POST['table'] => $rsDatos]);
		exit();
		
	}

    public function EliminarDatos(){

		header('Content-Type: application/json');

        $this->selectTable($_POST['table'], '');

        $id = $this->table->getTable()['id'];
        $estado = $this->table->getTable()['estado'];

		$rsDatos = $this->table->getRow([$id => $_POST['id']]);

		if(!$rsDatos){

			echo json_encode(['status' => 1, 'error' => 'No se encontro el registro.']);
			exit();
		}
		
		$delete = $this->table->update([$estado => 'Eliminado'], ['conditions' => $id.' = ?', 'bind' => [$rsDatos[$id]]]);

		if(!$delete){

			echo json_encode(['status' => 1, 'error' => 'Hubo un error al eliminar el registro']);
			exit();
		}

		echo json_encode(['status' => 2, 'success' => 'Eliminación Exitosa']);

	}

    public function GenerarExcelStarsoft($datos){

        $sql = new Fw_Ds_Select();

        $sql->from(['_dcu' => TBL_DCN_DOCUMENTO])
            ->joinLeft(['_dca' => TBL_DCN_DOCUMENTO_ACCION], '_dca.dca_dcu_id = _dcu.dcu_id', ['dca_fecha_registro'])
            ->joinLeft(['_cnt' => TBL_CUENTA], '_cnt.cnt_id = _dcu.dcu_cnt_id', ['cnt_id', 'cnt_codigo', 'cnt_tipo_anexo'])
            ->joinLeft(['_ecc' => TBL_EMPRESA_CENTRO_COSTO], '_ecc.ecc_id = _dcu.dcu_ecc_id', ['ecc_id','ecc_codigo', 'ecc_descripcion'])
            ->joinLeft(['_op' => TBL_DCN_DOCUMENTO_ORDEN_PAGO], '_op.op_dcu_id = _dcu.dcu_id')
            ->joinLeft(['_opa' => TBL_DCN_DOCUMENTO_ORDEN_PAGO_ACCION], '_opa.opa_op_id = _op.op_id')
            //->where('DATE(_dca.dca_fecha_registro) BETWEEN :f_inicio AND :f_final', ['f_inicio' => $datos->doc_star_fecha_inicio, 'f_final' => $datos->doc_star_fecha_final], true)
            ->where('DATE(_opa.opa_fecha_registro) BETWEEN :f_inicio AND :f_final', ['f_inicio' => $datos->doc_star_fecha_inicio, 'f_final' => $datos->doc_star_fecha_final], true)
            //->where('_dca.dca_tipo = :accion', ['accion' => 6], true) //6 -> Documento Programado
            ->where('_opa.opa_tipo = :accion', ['accion' => 6], true) //6 -> Documento Programado
            ->where('_dcu.dcu_type = :tipo', ['tipo' => $datos->doc_star_tipo], true);

            if($datos->doc_star_clases){
                $sql->where('_dcu.dcu_cdo_id in ('.$datos->doc_star_clases.')', [], false);
            }

            if($datos->doc_star_estados){
                $sql->where('_dcu.dcu_estado in ('.$datos->doc_star_estados.')', [], false);
            }

            if($datos->doc_star_cuentas){
                $sql->where('_dcu.dcu_cnt_id in ('.$datos->doc_star_cuentas.')', [], false);
            }

        $sql->prepare();

        $rsDocumentos = $sql->fetchAll();

        if(count($rsDocumentos) <= 0){

            echo json_encode(['status' => 1, 'error' => 'No se encontro registros.']);
            exit();
        }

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

        $objWorkSheet = $objPHPExcel->getActiveSheet();

        $headerArray = ['CTA CONTABLE', 'AÑO Y MES PROCESO', 'SUBDIARIO', 'COMPROBANTE', 'FECHA DOCUMENTO', 'TIPO ANEXO', 'CODIGO PROVEEDOR', 'TIPO DOCUMENTO', 'NRO DOCUMENTO', 'FECHA VENCIMIENTO', 'IGV', 'TASA IGV',  'IMPORTE', 'CONV', 'FECHA REGISTRO', 'TIPO CAMBIO', 
                        'GLOSA', 'DESTINO', 'PORC OPE MIXTA', 'VALOR CIF', 'TIPO DOC REF', 'NRO DOC REF', 'CENTRO DE COSTOS', 'DETRACCION', 'NRO DOC DETRACCION', 'FECHA DETRACCION', 'FECHA DOC REF', 'GLOSA MOVIMIENTO', 'DOCUMENTO ANULADO', 'IGV POR APLICAR', 'CODIGO DETRACCION',
                        'IMPORTACION', 'DEBE / HABER', 'TASA DETRACCION', 'IMPORTE DETRACCION', 'NRO FILE', 'OTROS TRIBUTOS', 'IMP BOLSA'];
        
        $objWorkSheet->fromArray( $headerArray, NULL, 'A1' );

        foreach($headerArray as $key => $item){
					
            $objWorkSheet->getColumnDimensionByColumn($key)->setAutoSize(true);
            
        }

        $rowsIni = 2;
        $subdiario = '04';
        $tipoAnexo = '03';
        $i = 1; //0001

        foreach($rsDocumentos as $documento){

            $objWorkSheet->setCellValue('A' . $rowsIni, $documento['cnt_codigo']);
            $objWorkSheet->setCellValue('B' . $rowsIni, (new DateTime($documento['dcu_fecha_emision']))->format('Ym'));
            $objWorkSheet->setCellValue('C' . $rowsIni, $subdiario);
            $objWorkSheet->setCellValue('D' . $rowsIni, str_pad($i, 4, '0', STR_PAD_LEFT));
            $objWorkSheet->setCellValue('E' . $rowsIni, (new DateTime($documento['dcu_fecha_emision']))->format('d/m/y')); 
            $objWorkSheet->setCellValue('F' . $rowsIni, ($documento['cnt_tipo_anexo']) ? $documento['cnt_tipo_anexo']: 03);
            $objWorkSheet->setCellValue('G' . $rowsIni, $documento['dcu_rte_numero']);
            $objWorkSheet->setCellValue('H' . $rowsIni, ($documento['dcu_type'] == 1) ? 'Bienes' : 'Servicios');
            $objWorkSheet->setCellValue('I' . $rowsIni, $documento['dcu_serie_numero']);
            $objWorkSheet->setCellValue('J' . $rowsIni, (new DateTime($documento['dcu_fecha_vencimiento']))->format('d/m/y'));
            $objWorkSheet->setCellValue('K' . $rowsIni, '');
            $objWorkSheet->setCellValue('L' . $rowsIni, '');
            $objWorkSheet->setCellValue('M' . $rowsIni, $documento['dcu_monto_porcentaje_igv']);
            $objWorkSheet->setCellValue('N' . $rowsIni, '');
            $objWorkSheet->setCellValue('O' . $rowsIni, (new DateTime($documento['dcu_fecha_emision']))->format('Ym'));
            $objWorkSheet->setCellValue('P' . $rowsIni, $documento['dcu_tipo_cambio']);
            $objWorkSheet->setCellValue('Q' . $rowsIni, '');
            $objWorkSheet->setCellValue('R' . $rowsIni, $documento['dcu_destino']);
            $objWorkSheet->setCellValue('S' . $rowsIni, '');
            $objWorkSheet->setCellValue('T' . $rowsIni, '');
            $objWorkSheet->setCellValue('U' . $rowsIni, '');
            $objWorkSheet->setCellValue('V' . $rowsIni, '');
            $objWorkSheet->setCellValue('W' . $rowsIni, $documento['ecc_codigo']);

            $rowsIni++;


            $objWorkSheet->setCellValue('A' . $rowsIni, $documento['cnt_codigo']);
            $objWorkSheet->setCellValue('B' . $rowsIni, (new DateTime($documento['dcu_fecha_emision']))->format('Ym'));
            $objWorkSheet->setCellValue('C' . $rowsIni, $subdiario);
            $objWorkSheet->setCellValue('D' . $rowsIni, str_pad($i, 4, '0', STR_PAD_LEFT));
            $objWorkSheet->setCellValue('E' . $rowsIni, (new DateTime($documento['dcu_fecha_emision']))->format('d/m/y')); 
            $objWorkSheet->setCellValue('F' . $rowsIni, ($documento['cnt_tipo_anexo']) ? $documento['cnt_tipo_anexo']: 03);
            $objWorkSheet->setCellValue('G' . $rowsIni, $documento['dcu_rte_numero']);
            $objWorkSheet->setCellValue('H' . $rowsIni, ($documento['dcu_type'] == 1) ? 'Bienes' : 'Servicios');
            $objWorkSheet->setCellValue('I' . $rowsIni, $documento['dcu_serie_numero']);
            $objWorkSheet->setCellValue('J' . $rowsIni, (new DateTime($documento['dcu_fecha_vencimiento']))->format('d/m/y'));
            $objWorkSheet->setCellValue('K' . $rowsIni, $documento['dcu_monto_porcentaje_igv']);
            $objWorkSheet->setCellValue('L' . $rowsIni, $documento['dcu_porcentaje_igv']);
            $objWorkSheet->setCellValue('M' . $rowsIni, $documento['dcu_importe_neto']);
            $objWorkSheet->setCellValue('N' . $rowsIni, '');
            $objWorkSheet->setCellValue('O' . $rowsIni, (new DateTime($documento['dcu_fecha_emision']))->format('Ym'));
            $objWorkSheet->setCellValue('P' . $rowsIni, $documento['dcu_tipo_cambio']);
            $objWorkSheet->setCellValue('Q' . $rowsIni, '');
            $objWorkSheet->setCellValue('R' . $rowsIni, $documento['dcu_destino']);
            $objWorkSheet->setCellValue('S' . $rowsIni, '');
            $objWorkSheet->setCellValue('T' . $rowsIni, '');
            $objWorkSheet->setCellValue('U' . $rowsIni, '');
            $objWorkSheet->setCellValue('V' . $rowsIni, '');
            $objWorkSheet->setCellValue('W' . $rowsIni, $documento['ecc_codigo']);

            $rowsIni++;

            $objWorkSheet->setCellValue('A' . $rowsIni, $documento['cnt_codigo']);
            $objWorkSheet->setCellValue('B' . $rowsIni, (new DateTime($documento['dcu_fecha_emision']))->format('Ym'));
            $objWorkSheet->setCellValue('C' . $rowsIni, $subdiario);
            $objWorkSheet->setCellValue('D' . $rowsIni, str_pad($i, 4, '0', STR_PAD_LEFT));
            $objWorkSheet->setCellValue('E' . $rowsIni, (new DateTime($documento['dcu_fecha_emision']))->format('d/m/y')); 
            $objWorkSheet->setCellValue('F' . $rowsIni, ($documento['cnt_tipo_anexo']) ? $documento['cnt_tipo_anexo']: 03);
            $objWorkSheet->setCellValue('G' . $rowsIni, $documento['dcu_rte_numero']);
            $objWorkSheet->setCellValue('H' . $rowsIni, ($documento['dcu_type'] == 1) ? 'Bienes' : 'Servicios');
            $objWorkSheet->setCellValue('I' . $rowsIni, $documento['dcu_serie_numero']);
            $objWorkSheet->setCellValue('J' . $rowsIni, (new DateTime($documento['dcu_fecha_vencimiento']))->format('d/m/y'));
            $objWorkSheet->setCellValue('K' . $rowsIni, '');
            $objWorkSheet->setCellValue('L' . $rowsIni, '');
            $objWorkSheet->setCellValue('M' . $rowsIni, $documento['dcu_importe_neto']);
            $objWorkSheet->setCellValue('N' . $rowsIni, '');
            $objWorkSheet->setCellValue('O' . $rowsIni, (new DateTime($documento['dcu_fecha_emision']))->format('Ym'));
            $objWorkSheet->setCellValue('P' . $rowsIni, $documento['dcu_tipo_cambio']);
            $objWorkSheet->setCellValue('Q' . $rowsIni, '');
            $objWorkSheet->setCellValue('R' . $rowsIni, $documento['dcu_destino']);
            $objWorkSheet->setCellValue('S' . $rowsIni, '');
            $objWorkSheet->setCellValue('T' . $rowsIni, '');
            $objWorkSheet->setCellValue('U' . $rowsIni, '');
            $objWorkSheet->setCellValue('V' . $rowsIni, '');
            $objWorkSheet->setCellValue('W' . $rowsIni, $documento['ecc_codigo']);

            $rowsIni++;

        }

        $now = new DateTime();

        $url = DATA_DIR . DS . 'documentos' . DS . 'starsoft' . DS . 'reporte_starsoft_'.$now->format('dmY_His') . '.xlsx';

        $objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel2007');
        //$objWriter->save('php://output');
        $objWriter->save($url);

        $datos->doc_star_directorio = $url;
        $datos->doc_star_nombre = 'Reporte_Starsoft';
        $datos->doc_star_extension = '.xls';
        $datos->doc_star_clases = implode(',', $datos->doc_star_clases);
        $datos->doc_star_estados = implode(',', $datos->doc_star_estados);
        $datos->doc_star_cuentas = implode(',', $datos->doc_star_cuentas);

        return $datos;

    }

    public function DescargarExcelGenerado(){

        $this->selectTable($_POST['table'], []);

        $rsExcel = $this->table->getRow([$this->table->getTable()['id'] => $_POST['id']]);

        if($rsExcel){

            header('Content-Description: File Transfer');
            header('Content-Type: application/octet-stream');
            header('Content-Disposition: attachment; filename="'.$rsExcel['doc_star_nombre'].'.xlsx"');
            header('Content-Transfer-Encoding: binary');
            header('Cache-Control: must-revalidate');
            header('Content-Length: '.filesize($rsExcel['doc_star_directorio']));

            try{

                $page = file_get_contents($rsExcel['doc_star_directorio']);
                echo $page;
                header('Set-Cookie: fileDownload=true; path=/');

            }catch(Exception $e){

                header('Set-Cookie: fileDownload=false; path=/');	

            }

            exit();
            
        }

    }

    public function SeleccionarDatosStarsoft(){

        header('Content-Type: application/json');

        $sql = new Fw_Ds_Select();

        $sql->from(['_dcu' => TBL_DCN_DOCUMENTO], ['dcu_id', 'dcu_type', 'dcu_cnt_id', 'dcu_destino', 'dcu_ecc_id'])
            ->joinLeft(['_cnt' => TBL_CUENTA], '_cnt.cnt_id = _dcu.dcu_cnt_id', ['cnt_id', 'cnt_descripcion', 'cnt_codigo'])
            ->joinLeft(['_ecc' => TBL_EMPRESA_CENTRO_COSTO], '_ecc.ecc_id = _dcu.dcu_ecc_id', ['ecc_id','ecc_codigo', 'ecc_descripcion'])
            ->where('_dcu.dcu_id = :id', ['id' => $_POST['id']], true);

        $sql->prepare();

        $rsDatos = $sql->fetchRow();

        echo json_encode(['status' => 2, 'success' => 'Registro encontrado', 'datos'.$_POST['table'] => $rsDatos]);
		exit();

        
    }


    private function ManejoErrores($e){
		
		if ($e->getCode() == 23000) { // error de duplicidad
		
			if (strpos($e->errorInfo[2], 'Duplicate entry') !== false) { // Extraer la columna del mensaje de error
			
				preg_match("/for key '([^']+)'/", $e->errorInfo[2], $matches);
				
				if (isset($matches[1])) {
					
					echo json_encode(['status' => 1, 'error' => 'Error de Duplicidad', 'field' => $matches[1] ]);
					exit();
						
				}
			}
			
		} else {
				
			json_encode(['status' => 1, 'error' => 'Error Desconocido: '.$e->errorInfo[2]]);
			exit();
				
		}
		
	}
}