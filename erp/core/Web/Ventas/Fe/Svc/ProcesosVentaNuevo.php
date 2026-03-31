<?php

use Rain\Tpl;

ini_set('memory_limit', '1024M');
ini_set('max_execution_time', '300');

class Ventas_Fe_Svc_ProcesosVentaNuevo
{
    private $table;
    private $old_bitacora;
    private $new_bitacora;

    protected function selectTable($table, $datos){

        $listTable = [
            'Bitacora' => new Bitacora_Ds_Bitacora(),
            'Archivo' => new Ventas_Ds_VentaArchivo(),
            'ArchivoProducto' => new Ventas_Ds_VentaArchivoProducto(),
            'ArchivoDocumento' => new Ventas_Ds_VentaArchivoDocumento(),
            'ArchivoCondicionAdicional' => new Ventas_Ds_VentaArchivoCondicionAdicional(),
            'ArchivoCondicionEspecial' => new Ventas_Ds_VentaArchivoCondicionEspecial(),
            'ArchivoVersion' => new Ventas_Ds_VentaArchivoVersion(),
            'ArchivoAccion' => new Ventas_Ds_VentaArchivoAccion(),
            'Cuenta' => new Ventas_Ds_VentaCuenta(),
            'Puerto' => new Ventas_Ds_VentaPuerto(),
            'Unidad' => new Ventas_Ds_VentaUnidad(),
            'Identificacion' => new Ventas_Ds_VentaIdentificacion(),
            'Producto' => new Ventas_Ds_VentaProducto(),
            'Empresa' => new Ventas_Ds_VentaEmpresa(),
            'EmpresaFirma' => new Ventas_Ds_VentaEmpresaFirmaImagen(),
            'EmpresaSello' => new Ventas_Ds_VentaEmpresaSelloImagen(),
            'Incotermino' => new Ventas_Ds_VentaIncotermino(),
            'CondicionAdicional' => new Ventas_Ds_VentaCondicionAdicional(),
            'CondicionEspecial' => new Ventas_Ds_VentaCondicionEspecial(),
            'Direccion' => new Ventas_Ds_VentaDireccion(),
            'Empaque' => new Ventas_Ds_VentaEmpaque(),
            'Documento' => new Ventas_Ds_VentaDocumento(),
            'Responsable' => new Ventas_Ds_VentaResponsable(),
            'Detalle' => new Ventas_Ds_VentaDetalle(),
            'Indicacion' => new Ventas_Ds_VentaIndicacion(),
            'Comentario' => new Ventas_Ds_VentaComentario(),
            'Persona' => new Personas_Ds_Persona(),
            'OrdenProduccion' => new Ventas_Ds_VentaOrdenProduccion(),
            'OrdenProduccionProducto' => new Ventas_Ds_VentaOrdenProduccionProducto(),
            'OrdenProduccionComentario' => new Ventas_Ds_VentaOrdenProduccionComentario(),
            'OrdenProduccionIndicacion' => new Ventas_Ds_VentaOrdenProduccionIndicacion(),
            'OrdenProduccionResponsable' => new Ventas_Ds_VentaOrdenProduccionResponsable(),
            'OrdenProduccionVersion' => new Ventas_Ds_VentaOrdenProduccionVersion(),
            'ArticuloEmpresa' => new Articulos_Ds_ArticuloEmpresa(),
            'Programacion' => new Ventas_Ds_VentaProgramacion(),
            'ProgramacionOrdenProduccion' => new Ventas_Ds_VentaProgramacionOrdenProduccion(),
            'ProgramacionOrdenProduccionProducto' => new Ventas_Ds_VentaProgramacionOrdenProduccionProducto(),
            'ProgramacionVersion' => new Ventas_Ds_VentaProgramacionVersion(),
            'ProgramacionAccion' => new Ventas_Ds_VentaProgramacionAccion(),
            'Localidad' => new Main_Ds_Localidad(),
            'Accion' => new Main_Ds_Accion(),
            'FlujoAccion' => new Main_Ds_FlujoAccion(),
            'Estado' => new Main_Ds_Estado(),
            'EstadoModulo' => new Main_Ds_EstadoModulo(),
            'EmpresaArea' => new Empresas_Ds_EmpresaArea(),
        ];

        if (array_key_exists($table, $listTable)) {
            $this->table = $listTable[$table];
        } else {
            http_response_code(400);
            echo json_encode(['status' => 1, 'error' => 'Table no reconocida: ' . $table]);
            exit();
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
		
		$rsListado = $this->table->ListadoNuevo($datos);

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

                $this->new_bitacora = $datos;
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

        $estado = $this->table->getTable()['estado'];
        $id = $this->table->getTable()['id'];

        switch($this->table->getTable()['name']){
            default:

                $rsDatos = $this->table->Listado([
                    'params' => $this->crearParamsKendo([
                        [ 'field' => $id, 'operator' => 'eq', 'value' => $datos['id']]
                    ])
                ])['rs'][0];

                $this->old_bitacora = [ $estado => $rsDatos['edo_nombre'] ];

                break;

        }

        return $datos;

    }

    public function ProcesosEstadoActualizado($id){

        $estado = $this->table->getTable()['estado'];
        $name = $this->table->getTable()['name'];

        $response = [];

        switch($this->table->getTable()['name']){
            default:
                
                break;
        }

        return $response;

    }

    //-------------------------------------------------------------------------------------------------------------------//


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
  
        // Esta función interna permite procesar niveles infinitos
        $procesarNivel = function($data, $logicSugerida) use (&$procesarNivel, $operadoresSinValor) {
            // Si el elemento ya define su propia lógica (como tu bloque OR), la respetamos
            $resultado = [
                'logic' => $data['logic'] ?? $logicSugerida,
                'filters' => []
            ];
  
            // Determinamos si estamos ante un array de filtros o un objeto con la propiedad 'filters'
            $items = $data['filters'] ?? $data;
  
            foreach ($items as $f) {
                if (isset($f['filters'])) {
                    // Si el item tiene hijos, bajamos un nivel (Recursividad)
                    $resultado['filters'][] = $procesarNivel($f, $f['logic'] ?? 'and');
                } else {
                    // Si es un filtro simple, lo formateamos
                    $resultado['filters'][] = [
                        'field'    => $f['field'],
                        'operator' => $f['operator'],
                        'value'    => in_array($f['operator'], $operadoresSinValor)
                                        ? ''
                                        : ($f['value'] ?? '')
                    ];
                }
            }
            return $resultado;
        };
  
        $obj = [
            'filter' => $procesarNivel($filtros, $logic)
        ];
  
        if ($skip !== null) $obj['skip'] = $skip;
        if ($take !== null) {
            $obj['take'] = $take;
            $obj['pageSize'] = $take;
        }
  
        return json_encode([$obj]);
    }
}