<?php

ini_set('memory_limit', '1024M');
ini_set('max_execution_time', '600');

class Documentos_Fe_Svc_ProcesosPadronesSunat
{

    private $table;

	protected function selectTable($table, $datos){

        $listTable = [
          'Contribuyente' => new Documentos_Ds_PadronSunatContribuyente(),
          'Retenedor' => new Documentos_Ds_PadronSunatRetenedor(),
          'PercepcionVentaInterna' => new Documentos_Ds_PadronSunatPercepcionVentaInterna(),
          'Percepcion' => new Documentos_Ds_PadronSunatPercepcion(),
          'SSCO' => new Documentos_Ds_PadronSunatSSCO(),
          'File' => new Documentos_Ds_PadronSunatFile(),
        ];

        if (array_key_exists($table, $listTable)) {
            $this->table = $listTable[$table];
        } else {
            http_response_code(400);
            echo json_encode(['status' => 1, 'error' => 'Table no reconocida: ' . $table]);
            exit();
        }

        if(!$datos){

            return;

        }

        if($table == 'File'){

            if($_FILES['uploadFileArchivo']){

                if ($_FILES['uploadFileArchivo']['type'] != 'text/plain') {

                    http_response_code(400);
                    echo json_encode(['status' => 1, 'error' => 'El archivo debe ser un formato de texto (.txt)']);
                    exit();

                }

                $upload = new Upload($_FILES['uploadFileArchivo']);

                if (!$upload->uploaded) {

                    http_response_code(400);
                    echo json_encode(['status' => 1, 'error' => 'Error al subir el pdf']);
                    exit();
    
                }

                $name = (explode('/',$upload->file_src_pathname))[2].'_'.(new Datetime())->format('YmdHis');
                $directorio = 'padrones' . DS . strtolower($datos->pad_sunt_file_type);
    
                $upload->file_new_name_body = $name;
                $upload->file_new_name_ext = $upload->file_src_name_ext;
                $upload->process(DATA_DIR . DS . $directorio);

                if (!$upload->processed) {

                    http_response_code(400);
                    echo json_encode(['status' => 1, 'error' => 'Error al procesar el archivo.']);
                    exit();
    
                }

                $datos->pad_sunt_file_nombre = $upload->file_src_name;
                $datos->pad_sunt_file_extencion = $upload->file_src_name_ext;
                $datos->pad_sunt_file_tipo = $upload->file_src_mime;
                $datos->pad_sunt_file_tamaño = $upload->file_src_size;
                $datos->pad_sunt_file_directory = $directorio.'/'.$name;
                $datos->pad_sunt_file_usu = $_SESSION[FE_USER_SESSION]['usu_id'];
                $datos->pad_sunt_file_ip = $_SESSION[FE_USER_SESSION]['__ip_local'];

                $gestor = fopen(DATA_DIR . DS . $directorio . DS . $name . '.txt', "r");

                if ($gestor == FALSE) {

                    http_response_code(400);
                    echo json_encode(['status' => 1, 'error' => 'Error al procesar el contenido del archivo.']);
                    exit();

                }

                if($datos->pad_sunt_file_type == 'Contribuyente'){

                    $datosContent = [];

                    while (($columnas = fgetcsv($gestor, 0, "|")) !== FALSE) {

                        if (end($columnas) === "") {
                            array_pop($columnas);
                        }

                        $filas = array_chunk($columnas, 4);
                        
                        array_shift($filas);

                        $datosContent = $filas;

                    }
                    fclose($gestor);

                    if(count($datosContent) <= 0){

                        unlink(DATA_DIR . DS . $directorio . DS . $name . '.txt');

                        http_response_code(400);
                        echo json_encode(['status' => 1, 'error' => 'No se encontraron datos en el archivo.']);
                        exit();

                    }

                    $tblPadronSunatContribuyente = new Documentos_Ds_PadronSunatContribuyente();

                    $tblPadronSunatContribuyente->delete('pad_sunt_cont_id >= 1');

                    foreach($datosContent as $dato){

                        $data = [ 
                            'pad_sunt_cont_ruc' => trim($dato[0]),
                            'pad_sunt_cont_nombre' => utf8_encode(trim($dato[1])),
                            'pad_sunt_cont_fecha_inicio' => DateTime::createFromFormat('d/m/Y', trim($dato[2]))->format('Y-m-d'),
                            'pad_sunt_cont_resolucion' => trim($dato[3]),
                            'pad_sunt_cont_usu' =>  $_SESSION[FE_USER_SESSION]['usu_id'],
                            'pad_sunt_cont_ip' => $_SESSION[FE_USER_SESSION]['__ip_local']
                        ];

                        $insert = $tblPadronSunatContribuyente->insert($data);

                    }

                }

                if($datos->pad_sunt_file_type == 'Retenedor'){

                    $datosContent = [];

                    while (($columnas = fgetcsv($gestor, 0, "|")) !== FALSE) {

                        if (end($columnas) === "") {
                            array_pop($columnas);
                        }

                        $filas = array_chunk($columnas, 4);
                        
                        array_shift($filas);

                        $datosContent = $filas;

                    }
                    fclose($gestor);

                    if(count($datosContent) <= 0){

                        unlink(DATA_DIR . DS . $directorio . DS . $name . '.txt');

                        http_response_code(400);
                        echo json_encode(['status' => 1, 'error' => 'No se encontraron datos en el archivo.']);
                        exit();

                    }

                    $tblPadronSunatRetenedor = new Documentos_Ds_PadronSunatRetenedor();

                    $tblPadronSunatRetenedor->delete('pad_sunt_ret_id >= 1');

                    foreach($datosContent as $dato){

                        $data = [ 
                            'pad_sunt_ret_ruc' => trim($dato[0]),
                            'pad_sunt_ret_nombre' => utf8_encode(trim($dato[1])),
                            'pad_sunt_ret_fecha_inicio' => DateTime::createFromFormat('d/m/Y', trim($dato[2]))->format('Y-m-d'),
                            'pad_sunt_ret_resolucion' => trim($dato[3]),
                            'pad_sunt_ret_usu' =>  $_SESSION[FE_USER_SESSION]['usu_id'],
                            'pad_sunt_ret_ip' => $_SESSION[FE_USER_SESSION]['__ip_local']
                        ];

                        $insert = $tblPadronSunatRetenedor->insert($data);

                    }

                }

                if($datos->pad_sunt_file_type == 'PercepcionVentaInterna'){

                    $datosContent = [];

                    while (($columnas = fgetcsv($gestor, 0, "|")) !== FALSE) {

                        if (end($columnas) === "") {
                            array_pop($columnas);
                        }

                        $filas = array_chunk($columnas, 4);
                        
                        array_shift($filas);

                        $datosContent = $filas;

                    }
                    fclose($gestor);

                    if(count($datosContent) <= 0){

                        unlink(DATA_DIR . DS . $directorio . DS . $name . '.txt');

                        http_response_code(400);
                        echo json_encode(['status' => 1, 'error' => 'No se encontraron datos en el archivo.']);
                        exit();

                    }

                    $tblPadronSunatPercepcionVentaInterna = new Documentos_Ds_PadronSunatPercepcionVentaInterna();

                    $tblPadronSunatPercepcionVentaInterna->delete('pad_sunt_pvi_id >= 1');

                    foreach($datosContent as $dato){

                        $data = [ 
                            'pad_sunt_pvi_ruc' => trim($dato[0]),
                            'pad_sunt_pvi_nombre' => utf8_encode(trim($dato[1])),
                            'pad_sunt_pvi_fecha_inicio' => DateTime::createFromFormat('d/m/Y', trim($dato[2]))->format('Y-m-d'),
                            'pad_sunt_pvi_resolucion' => trim($dato[3]),
                            'pad_sunt_pvi_usu' =>  $_SESSION[FE_USER_SESSION]['usu_id'],
                            'pad_sunt_pvi_ip' => $_SESSION[FE_USER_SESSION]['__ip_local']
                        ];

                        $insert = $tblPadronSunatPercepcionVentaInterna->insert($data);

                    }

                }

                if($datos->pad_sunt_file_type == 'Percepcion'){

                    $datosContent = [];

                    while (($columnas = fgetcsv($gestor, 0, "|")) !== FALSE) {

                        if (end($columnas) === "") {
                            array_pop($columnas);
                        }

                        $filas = array_chunk($columnas, 4);

                        array_shift($filas);

                        $datosContent = $filas;

                    }

                    fclose($gestor);

                    if(count($datosContent) <= 0){

                        unlink(DATA_DIR . DS . $directorio . DS . $name . '.txt');

                        http_response_code(400);
                        echo json_encode(['status' => 1, 'error' => 'No se encontraron datos en el archivo.']);
                        exit();

                    }

                    $tblPadronSunatPercepcion = new Documentos_Ds_PadronSunatPercepcion();

                    $tblPadronSunatPercepcion->delete('pad_sunt_per_id >= 1');

                    foreach($datosContent as $dato){

                        $data = [ 
                            'pad_sunt_per_ruc' => trim($dato[0]),
                            'pad_sunt_per_nombre' => utf8_encode(trim($dato[1])),
                            'pad_sunt_per_fecha_inicio' => DateTime::createFromFormat('d/m/Y', trim($dato[2]))->format('Y-m-d'),
                            'pad_sunt_per_resolucion' => trim($dato[3]),
                            'pad_sunt_per_usu' =>  $_SESSION[FE_USER_SESSION]['usu_id'],
                            'pad_sunt_per_ip' => $_SESSION[FE_USER_SESSION]['__ip_local']
                        ];

                        $insert = $tblPadronSunatPercepcion->insert($data);

                    }

                }

                if($datos->pad_sunt_file_type == 'SSCO'){

                    $datosContent = [];

                    stream_filter_append($gestor, 'convert.iconv.UTF-16LE/UTF-8');

                    fgets($gestor);
                    fgets($gestor);
                    
                    while (($columnas = fgetcsv($gestor, 0, "\t")) !== FALSE) {

                        $datosContent[] = $columnas;
                       
                    }
                    fclose($gestor);

                    if(count($datosContent) <= 0){

                        unlink(DATA_DIR . DS . $directorio . DS . $name . '.txt');

                        http_response_code(400);
                        echo json_encode(['status' => 1, 'error' => 'No se encontraron datos en el archivo.']);
                        exit();

                    }

                    $tblPadronSunatSSCO = new Documentos_Ds_PadronSunatSSCO();

                    $tblPadronSunatSSCO->delete('pad_sunt_ssco_id >= 1');

                    foreach($datosContent as $dato){

                        $data = [ 
                            'pad_sunt_ssco_ruc' => trim($dato[0]),
                            'pad_sunt_ssco_razon_social' => trim($dato[1]),
                            'pad_sunt_ssco_domicilio_fiscal' => trim($dato[2]),
                            'pad_sunt_ssco_resolucion_SSCO' => trim($dato[3]),
                            'pad_sunt_ssco_fecha_emision' => DateTime::createFromFormat('d/m/Y', trim($dato[4]))->format('Y-m-d'),
                            'pad_sunt_ssco_fecha_firme' => DateTime::createFromFormat('d/m/Y', trim($dato[5]))->format('Y-m-d'),
                            'pad_sunt_ssco_identidad_representante' => trim($dato[6]),
                            'pad_sunt_ssco_nombres_representante' => trim($dato[7]),
                            'pad_sunt_ssco_fecha_publicacion' => DateTime::createFromFormat('d/m/Y', trim($dato[8]))->format('Y-m-d')
                        ];

                        $tblPadronSunatSSCO = new Documentos_Ds_PadronSunatSSCO();

                        $insert = $tblPadronSunatSSCO->insert($data);

                    }

                }

            }

        }


        return $datos;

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

        try{

            if($datos->$id != ""){

                // $this->ValidarActualizarDatos($datos);

				$update = $this->table->update((array)$datos, ['conditions' => $id.' = ?', 'bind' => [$datos->$id]]);

				if(!$update){
                    
                    echo json_encode(['status' => 1, 'error' => 'Hubo un error al actualizar los datos.']);
                    exit();

				}

                // $response = $this->ProcesosDatosActualizados($datos->$id);

               echo json_encode(['status' => 2, 'success' => 'Actualización realizado'] );
               exit();
			
			}

            // $this->ValidarRegistroDatos($datos);

            unset($datos->$id);

			$register = $this->table->insert((array)$datos);

			if(!$register){

				echo json_encode(['status' => 1, 'error' => 'Hubo un error al registrar los datos.']);
				exit();

			}

            // $response = $this->ProcesosDatosRegistrados($register);

            //http_response_code(200);
            echo json_encode(['status' => 2, 'success' => 'Registro Realizado'] );
            exit();


        } catch (\Exception $e) {
			
			$this->ManejoErrores($e);
			
		}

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

    /* crear logica de filtros similar a kendo ui */

    function crearParamsKendo(array $filtros, string $logic = 'and', ?int $skip = null, ?int $take = null): string {

        $operadoresSinValor = ['isnull', 'isnotnull', 'isempty', 'isnotempty'];
    
        $obj = [
            'filter' => [
                'logic' => $logic,
                'filters' => array_map(function ($filtro) use ($operadoresSinValor) {
                    return [
                        'field'    => $filtro['field'],
                        'operator' => $filtro['operator'],
                        'value'    => in_array($filtro['operator'], $operadoresSinValor)
                                        ? ''
                                        : ($filtro['value'] ?? '')
                    ];
                }, $filtros),
            ]
        ];
    
        // Solo se agregan si fueron especificados
        if ($skip !== null) {
            $obj['skip'] = $skip;
        }
        if ($take !== null) {
            $obj['take'] = $take;
            $obj['pageSize'] = $take;
        }
    
        return json_encode([$obj]);
    }
    
}