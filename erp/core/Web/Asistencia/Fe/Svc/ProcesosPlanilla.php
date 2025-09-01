<?php

ini_set('memory_limit', '1024M');
ini_set('max_execution_time', '300');

class Asistencia_Fe_Svc_ProcesosPlanilla
{
    private $table;

    protected function selectTable($table, $datos){

        $listTable = [
           'PlanillaReporte' => new Asistencia_Ds_PlanillaReporte()
        ];

        if (array_key_exists($table, $listTable)) {
            $this->table = $listTable[$table];
        } else {
            http_response_code(400);
            echo json_encode(['status' => 1, 'error' => 'Table no reconocida: ' . $table]);
            exit();
        }

        if($table == 'PlanillaReporte'){

            if (isset($datos->pla_rpo_fecha_inicio)) {

                $datos->pla_rpo_fecha_inicio = DateTime::createFromFormat('d/m/Y', $datos->pla_rpo_fecha_inicio);

                if(DateTime::getLastErrors()['error_count'] > 0){

                    echo json_encode(['status' => 1, 'error' => 'Error de formato', 'field' => 'pla_rpo_fecha_inicio' ]);
					exit();
						
                }

                $datos->pla_rpo_fecha_inicio =  $datos->pla_rpo_fecha_inicio->format('Y-m-d');

            }

            if (isset($datos->pla_rpo_fecha_final)) {

                $datos->pla_rpo_fecha_final = DateTime::createFromFormat('d/m/Y', $datos->pla_rpo_fecha_final);

                if(DateTime::getLastErrors()['error_count'] > 0){

                    echo json_encode(['status' => 1, 'error' => 'Error de formato', 'field' => 'pla_rpo_fecha_final' ]);
					exit();
						
                }

                $datos->pla_rpo_fecha_final =  $datos->pla_rpo_fecha_final->format('Y-m-d');

            }

            if(isset($datos->pla_rpo_fecha_inicio) && isset($datos->pla_rpo_fecha_final)){

                if($datos->pla_rpo_fecha_inicio > $datos->pla_rpo_fecha_final){

                    echo json_encode(['status' => 1, 'error' => 'La fecha inicial es mayor al final', 'field' => 'pla_rpo_fecha_inicio' ]);
					exit();

                }

            }

            $datos->pla_rpo__usu_id = $_SESSION[FE_USER_SESSION]['usu_id'];

        }

        return $datos;

    }

    /*     Funciones generica registro de datos para cualquier tabla que se encuentra en la funcion selectTable()   */

    public function RegistroDatos(){

        header('Content-Type: application/json');

        $datos = json_decode($_POST['datos']);

        $datos = $this->selectTable($_POST['table'], $datos);

        $id = $this->table->getTable()['id'];

        try{

            if(!empty($datos->$id)){

                $this->ValidarActualizarDatos($datos);

				$update = $this->table->update((array)$datos, ['conditions' => $id.' = ?', 'bind' => [$datos->$id]]);

				if(!$update){
                    
                    echo json_encode(['status' => 1, 'error' => 'Hubo un error al actualizar los datos.']);
                    exit();

				}

                $response = $this->ProcesosDatosActualizados($datos->$id);

               echo json_encode(['status' => 2, 'success' => 'Actualización realizado'] + $response );
               exit();
			
			}

            $this->ValidarRegistroDatos($datos);

            unset($datos->$id);

			$register = $this->table->insert((array)$datos);

			if(!$register){

				echo json_encode(['status' => 1, 'error' => 'Hubo un error al registrar los datos.']);
				exit();

			}

            $response = $this->ProcesosDatosRegistrados($register);

            echo json_encode(['status' => 2, 'success' => 'Registro Realizado'] + $response );
            exit();


        } catch (\Exception $e) {
			
			$this->ManejoErrores($e);
			
		}

    }

    /*     Funciones generica listado de datos para cualquier tabla que se encuentra en la funcion selectTable()   */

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

    /*     Funciones generica seleccionar datos para cualquier tabla que se encuentra en la funcion selectTable()   */

    public function SeleccionarDatos(){

        header('Content-Type: application/json');

        $this->selectTable($_POST['table'], '');

        $rsDatos = $this->table->Listado($_POST);

        if(!$rsDatos){
            
            echo json_encode(['status' => 1, 'error' => 'No se encontro el registro.']);
            exit();
        }

        echo json_encode(['status' => 2, 'success' => 'Registro encontrado', 'datos' => $rsDatos['rs'][0]]);
		exit();

    }

    /*     Funciones generica eliminar datos para cualquier tabla que se encuentra en la funcion selectTable()   */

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

        $response = $this->ProcesosDatosEliminados($rsDatos);

		echo json_encode(['status' => 2, 'success' => 'Eliminación Exitosa'] + $response);

	}

    public function ValidarRegistroDatos($datos){

        switch($this->table->getTable()['name']){
            default:
                break;
        }

        return $datos;

    }

    public function ValidarActualizarDatos($datos){

        switch($this->table->getTable()['name']){
            default:
                break;
        }

        return $datos;
    }

    /*    Aqui se codifica los procesos por registro realizado en cada tabla   */

    public function ProcesosDatosRegistrados($id){

        switch($this->table->getTable()['name']){
            case TBL_PLANILLA_REPORTE:

                $reporte = (new Asistencia_Fe_Wgt_ExcelGeneracionReportePlanilla())->render($id);

                $response = ['id' => $id];

                break;
            default:
                $response = ['id', $id];
        }

        return $response;

    }

    /*    Aqui se codifica los procesos por actualizado realizado en cada tabla   */

    public function ProcesosDatosActualizados($id){

        switch($this->table->getTable()['name']){
            default:
                $response = ['id' => $id];
        }

        return $response;

    }

    /*    Aqui se codifica los procesos por eliminado realizado en cada tabla   */

    public function ProcesosDatosEliminados($datos) {
        switch($this->table->getTable()['name']) {
            default:
                $response = [];
                break;
        }

        return $response;
    }

    //--------------------------------- logica nueva de estados Globales(en prueba) -----------------------------------//

    public function ActualizarEstado(){

        header('Content-Type: application/json');

        $this->selectTable($_POST['table'], []);

        $id = $this->table->getTable()['id'];

        $this->ValidarActualizarEstado($_POST);

        $update = $this->table->update([$this->table->getTable()['estado'] => $_POST['estado']], ['conditions' => $id.' = ?', 'bind' => [$_POST['id']]]);

        if(!$update){

            http_response_code(400);
            echo json_encode(['status' => 1, 'error' => 'Hubo un error al actualizar el estado.']);
            exit();

        }

        $response = $this->ProcesosEstadoActualizado($_POST['id']);

        http_response_code(200);
        echo json_encode(['status' => 2, 'success' => 'Estado Actualizado'] + $response );
        exit();

    }

    public function ValidarActualizarEstado($datos){

    }

    public function ProcesosEstadoActualizado($id){

        $response = [];

        switch($this->table->getTable()['name']){
            default:
                
                break;
        }

        return $response;

    }

    //-------------------------------------------------------------------------------------------------------------------//

    /* Aqui es la función para mostrar los archivos generados guardados en (DATA_DIR . DS . ventas) */

    public function DescargarExcel(){

        $tblPlanillaReporte = new Asistencia_Ds_PlanillaReporte();
		
        $rsPlanillaReporte = $tblPlanillaReporte->Listado([
            'params' => $this->crearParamsKendo([
                [ 'field' => 'pla_rpo__edo_id', 'operator' => 'neq', 'value' => '7'],
                [ 'field' => 'pla_rpo_id', 'operator' => 'eq', 'value' => $_POST['id']]
            ])
        ])['rs'][0];

        if(!$rsPlanillaReporte){
            exit();
        }

        $file = DATA_DIR . DS . $rsPlanillaReporte['pla_rpo_directorio'];
			
        header('Content-Description: File Transfer');
        header('Content-Type: application/octet-stream');
        header('Content-Disposition: attachment; filename="'.$rsPlanillaReporte['pla_rpo_nombre'].'.xlsx"');
        header('Content-Transfer-Encoding: binary');
        header('Cache-Control: must-revalidate');
        header('Content-Length: '.filesize($file));
            
        try{
            $page = file_get_contents($file);
            echo $page;
            header('Set-Cookie: fileDownload=true; path=/');
        }catch(Exception $e){
            header('Set-Cookie: fileDownload=false; path=/');	
        }
        
    }

    /* Manejo de errores en cada ejecución a la BD */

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
