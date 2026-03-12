<?php

ini_set('memory_limit', '1024M');
ini_set('max_execution_time', '300');

class Exportaciones_Fe_Svc_ProcesosExportaciones
{
    private $table;

    protected function selectTable($table, $datos){

        $listTable = [
            'ExportacionesNave' => new Exportaciones_Ds_ExportacionesNave(),
            'ExportacionesAgente' => new Exportaciones_Ds_ExportacionesAgente(),
            'ExportacionesCNTR' => new Exportaciones_Ds_ExportacionesCNTR(),
            'ExportacionesST' => new Exportaciones_Ds_ExportacionesST(),
            'ExportacionesPaquete' => new Exportaciones_Ds_ExportacionesPaquete(),
            'ExportacionesProgramacionOrdenProduccionVersion' => new Exportaciones_Ds_ExportacionesProgramacionOrdenProduccionVersion(),
            'ExportacionesProgramacionOrdenProduccionAccion' => new Exportaciones_Ds_ExportacionesProgramacionOrdenProduccionAccion(),
            'ExportacionesProgramacionOrdenProduccionMain' => new Exportaciones_Ds_ExportacionesProgramacionOrdenProduccionMain(),
            'ExportacionesProgramacionOrdenProduccionMainProducto' => new Exportaciones_Ds_ExportacionesProgramacionOrdenProduccionMainProducto(),
            'Programacion' => new Ventas_Ds_VentaProgramacion(),
            'ProgramacionOrdenProduccion' => new Ventas_Ds_VentaProgramacionOrdenProduccion(),
            'ProgramacionAccion' => new Ventas_Ds_VentaProgramacionAccion(),
        ];

        if (array_key_exists($table, $listTable)) {
            $this->table = $listTable[$table];
        } else {
            echo json_encode(['status' => 1, 'error' => 'Table no reconocida: ' . $table]);
            exit();
        }

        if($table == 'ExportacionesProgramacionOrdenProduccionMain'){

            if (isset($datos->exp_prog_ord_prod_m_date_shipment)) {

                $formato = $this->normalizarFecha($datos->exp_prog_ord_prod_m_date_shipment);

                if(!$formato){

                    echo json_encode(['status' => 1, 'error' => 'Error de formato', 'field' => 'exp_prog_ord_prod_m_date_shipment' ]);
					exit();
						
                }

                $datos->exp_prog_ord_prod_m_date_shipment =  $formato;

            }

            if (isset($datos->exp_prog_ord_prod_m_eta_destino)) {

                $formato = $this->normalizarFecha($datos->exp_prog_ord_prod_m_eta_destino);

                if(DateTime::getLastErrors()['error_count'] > 0){

                    echo json_encode(['status' => 1, 'error' => 'Error de formato', 'field' => 'exp_prog_ord_prod_m_eta_destino' ]);
					exit();
						
                }

                $datos->exp_prog_ord_prod_m_eta_destino =  $formato;

            }

            if (isset($datos->exp_prog_ord_prod_m_date_invoice)) {

                $formato = $this->normalizarFecha($datos->exp_prog_ord_prod_m_date_invoice);

                if(DateTime::getLastErrors()['error_count'] > 0){

                    echo json_encode(['status' => 1, 'error' => 'Error de formato', 'field' => 'exp_prog_ord_prod_m_date_invoice' ]);
					exit();
						
                }

                $datos->exp_prog_ord_prod_m_date_invoice = $formato;

            }
            
        }

        if($table == 'ProgramacionOrdenProduccion'){

            if (isset($datos->ven_prog_ord_prod_plazo_cancelacion) && !empty($datos->ven_prog_ord_prod_plazo_cancelacion)) {

                $datos->ven_prog_ord_prod_plazo_cancelacion = DateTime::createFromFormat('d/m/Y', $datos->ven_prog_ord_prod_plazo_cancelacion);

                if(DateTime::getLastErrors()['error_count'] > 0){

                    echo json_encode(['status' => 1, 'error' => 'Error de formato dd/MM/yyyy', 'field' => 'ven_prog_ord_prod_plazo_cancelacion' ]);
					exit();
						
                }

                $datos->ven_prog_ord_prod_plazo_cancelacion =  $datos->ven_prog_ord_prod_plazo_cancelacion->format('Y-m-d');

            }else{

                unset($datos->ven_prog_ord_prod_plazo_cancelacion);

            }

            if (isset($datos->ven_prog_ord_prod_cargar_desde) && !empty($datos->ven_prog_ord_prod_cargar_desde)) {

                $datos->ven_prog_ord_prod_cargar_desde = DateTime::createFromFormat('d/m/Y', $datos->ven_prog_ord_prod_cargar_desde);

                if(DateTime::getLastErrors()['error_count'] > 0){

                    echo json_encode(['status' => 1, 'error' => 'Error de formato dd/MM/yyyy', 'field' => 'ven_prog_ord_prod_cargar_desde' ]);
					exit();
						
                }

                $datos->ven_prog_ord_prod_cargar_desde =  $datos->ven_prog_ord_prod_cargar_desde->format('Y-m-d');

            }else{
                unset($datos->ven_prog_ord_prod_cargar_desde);
            }

            if (isset($datos->ven_prog_ord_prod_cargar_hasta) && !empty($datos->ven_prog_ord_prod_cargar_hasta)) {

                $datos->ven_prog_ord_prod_cargar_hasta = DateTime::createFromFormat('d/m/Y', $datos->ven_prog_ord_prod_cargar_hasta);

                if(DateTime::getLastErrors()['error_count'] > 0){

                    echo json_encode(['status' => 1, 'error' => 'Error de formato dd/MM/yyyy', 'field' => 'ven_prog_ord_prod_cargar_hasta' ]);
					exit();
						
                }

                $datos->ven_prog_ord_prod_cargar_hasta =  $datos->ven_prog_ord_prod_cargar_hasta->format('Y-m-d');

            }else{
                unset($datos->ven_prog_ord_prod_cargar_hasta);
            }

            if (isset($datos->ven_prog_ord_prod_eta_paita) && !empty($datos->ven_prog_ord_prod_eta_paita)) {

                $datos->ven_prog_ord_prod_eta_paita = DateTime::createFromFormat('d/m/Y', $datos->ven_prog_ord_prod_eta_paita);

                if(DateTime::getLastErrors()['error_count'] > 0){

                    echo json_encode(['status' => 1, 'error' => 'Error de formato dd/MM/yyyy', 'field' => 'ven_prog_ord_prod_eta_paita' ]);
					exit();
						
                }

                $datos->ven_prog_ord_prod_eta_paita =  $datos->ven_prog_ord_prod_eta_paita->format('Y-m-d');

            }else{
                unset($datos->ven_prog_ord_prod_eta_paita);
            }

            if (isset($datos->ven_prog_ord_prod_eta_destino) && !empty($datos->ven_prog_ord_prod_eta_destino)) {

                $datos->ven_prog_ord_prod_eta_destino = DateTime::createFromFormat('d/m/Y', $datos->ven_prog_ord_prod_eta_destino);

                if(DateTime::getLastErrors()['error_count'] > 0){

                    echo json_encode(['status' => 1, 'error' => 'Error de formato dd/MM/yyyy', 'field' => 'ven_prog_ord_prod_eta_destino' ]);
					exit();
						
                }

                $datos->ven_prog_ord_prod_eta_destino =  $datos->ven_prog_ord_prod_eta_destino->format('Y-m-d');

            }else{
                unset($datos->ven_prog_ord_prod_eta_destino );
            }

            if (isset($datos->ven_prog_ord_prod_observacion_exportacion)) {
                $datos->ven_prog_ord_prod_observacion_exportacion = preg_replace('/<[^\/>][^>]*>\s*<\/[^>]+>/', '', html_entity_decode($datos->ven_prog_ord_prod_observacion_exportacion ));
            }

        }

        if($table == 'ProgramacionAccion'){

            $datos->ven_prog_acc__prs_id = $_SESSION[FE_USER_SESSION]['__persona']['prs_id'];
            $datos->ven_prog_acc__usu_id = $_SESSION[FE_USER_SESSION]['usu_id'];
            $datos->ven_prog_acc__emp_id = $_SESSION[FE_USER_SESSION]['__persona_empresa_entorno_trabajo']['emp_id'];
            $datos->ven_prog_acc__loc_id = $_SESSION[FE_USER_SESSION]['__persona_empresa_organizacion_entorno_trabajo']['emo_loc_id'];

        }

        if($table == 'ExportacionesProgramacionOrdenProduccionAccion'){

            $datos->exp_prog_ord_prod_acc__prs_id = $_SESSION[FE_USER_SESSION]['__persona']['prs_id'];
            $datos->exp_prog_ord_prod_acc__usu_id = $_SESSION[FE_USER_SESSION]['usu_id'];
            $datos->exp_prog_ord_prod_acc__emp_id = $_SESSION[FE_USER_SESSION]['__persona_empresa_entorno_trabajo']['emp_id'];
            $datos->exp_prog_ord_prod_acc__loc_id = $_SESSION[FE_USER_SESSION]['__persona_empresa_organizacion_entorno_trabajo']['emo_loc_id'];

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
            default:
                $response = ['id', $id];
        }

        return $response;

    }

    /*    Aqui se codifica los procesos por actualizado realizado en cada tabla   */

    public function ProcesosDatosActualizados($id){

        switch($this->table->getTable()['name']){
            case TBL_VENTA_PROGRAMACION_ORDEN_PRODUCCION:

                $rsVentaProgramacionOrdenProduccion = $this->table->Listado([
                    'params' => $this->crearParamsKendo([
                        [ 'field' => 'ven_prog_ord_prod__edo_id', 'operator' => 'neq', 'value' => ESTADO_ELIMINADO],
                        [ 'field' => 'ven_prog_ord_prod_id', 'operator' => 'eq', 'value' => $id]
                    ]),
                    'joins' => [
                        'orden_produccion' => true,
                        'archivo' => true,
                        'exportaciones_nave' => true,
                        'exportaciones_st' => true,
                        'exportaciones_agente' => true,
                        'exportaciones_cntr_r' => true,
                        'exportaciones_cntr_i' => true,
                        'exportaciones_paquete' => true,
                        'exportaciones_main' => true
                    ]
                ])['rs'][0];

                $accion = new stdClass();

                $this->selectTable('ProgramacionAccion', $accion);
                
                $accion->ven_prog_acc__ven_prog_id = $rsVentaProgramacionOrdenProduccion['ven_prog_ord_prod__ven_prog_id'];
                $accion->ven_prog_acc__ven_prog_ord_prod_id = $id;
                $accion->ven_prog_acc__edo_id = ESTADO_ACTUALIZADO;
                $accion->ven_prog_acc_json_data = json_encode([
                    'Nave' => $rsVentaProgramacionOrdenProduccion['exp_nav_empresa']. ' / ' .$rsVentaProgramacionOrdenProduccion['exp_nav_barco']. ' '. $rsVentaProgramacionOrdenProduccion['exp_nav_numero'],
                    'Booking' => $rsVentaProgramacionOrdenProduccion['ven_prog_ord_prod_booking'],
                    'Numero Viaje' => $rsVentaProgramacionOrdenProduccion['ven_prog_ord_prod_numero_viaje'],
                    'ST' => $rsVentaProgramacionOrdenProduccion['exp_st_descripcion'],
                    'Plazo Cancelacion' => $rsVentaProgramacionOrdenProduccion['ven_prog_ord_prod_plazo_cancelacion'],
                    'Cargar Desde' => $rsVentaProgramacionOrdenProduccion['ven_prog_ord_prod_cargar_desde'],
                    'Cargar Hasta' => $rsVentaProgramacionOrdenProduccion['ven_prog_ord_prod_cargar_hasta'],
                    'ETA Paita' => $rsVentaProgramacionOrdenProduccion['ven_prog_ord_prod_eta_paita'],
                    'ETA Destino' => $rsVentaProgramacionOrdenProduccion['ven_prog_ord_prod_eta_destino'],
                    'Agente' => $rsVentaProgramacionOrdenProduccion['exp_agn_descripcion'],
                    'Retiro CNTR' => $rsVentaProgramacionOrdenProduccion['exp_cntr_descripcion_r'],
                    'Ingreso CNTR' => $rsVentaProgramacionOrdenProduccion['exp_cntr_descripcion_i'],
                    'Paquete' => $rsVentaProgramacionOrdenProduccion['exp_pqt_descripcion'],
                    'Observacion Exportacion' => $rsVentaProgramacionOrdenProduccion['ven_prog_ord_prod_observacion_exportacion'],
                    'Instrucción Embarque' => 'Modificado => '. $rsVentaProgramacionOrdenProduccion['ven_arc_numero']. '-'. $rsVentaProgramacionOrdenProduccion['ven_arc_contenedor'],
                    'Descripción' => $rsVentaProgramacionOrdenProduccion['ven_prog_ord_prod_informacion'],
                    'Peso Neto' => $rsVentaProgramacionOrdenProduccion['ven_prog_ord_prod_peso_neto'],
                    'Congelado' => $rsVentaProgramacionOrdenProduccion['ven_prog_ord_prod_congelado'],
                    'Consumo Humano' => $rsVentaProgramacionOrdenProduccion['ven_prog_ord_prod_consumo_humano'],
                ]);

                $this->table->insert((array)$accion);

                $programacion = (new Ventas_Fe_Wgt_ExcelGeneracionProgramacion())->render($rsVentaProgramacionOrdenProduccion['ven_prog_ord_prod__ven_prog_id']);
                $programacionOrdenProduccion = (new Exportaciones_Fe_Wgt_ExcelGeneracionInstruccionEmbarque())->render($rsVentaProgramacionOrdenProduccion['ven_prog_ord_prod_id']);

                if($rsVentaProgramacionOrdenProduccion['exp_prog_ord_prod_m_id']){

                    $programacionOrdenProduccionMain = (new Exportaciones_Fe_Wgt_ExcelGeneracionMain())->render($rsVentaProgramacionOrdenProduccion['ven_prog_ord_prod_id']);

                }

                $response =  ['id' => $id, 'programacion' => $rsVentaProgramacionOrdenProduccion['ven_prog_ord_prod__ven_prog_id']];

                break;
            case TBL_EXPORTACIONES_PROGRAMACION_ORDEN_PRODUCCION_MAIN:

                $rsExportacionesProgramacionOrdenProduccionMain = $this->table->Listado([
                    'params' => $this->crearParamsKendo([
                        [ 'field' => 'exp_prog_ord_prod_m__edo_id', 'operator' => 'neq', 'value' => ESTADO_ELIMINADO],
                        [ 'field' => 'exp_prog_ord_prod_m_id', 'operator' => 'eq', 'value' => $id]
                    ])
                ])['rs'][0];

                $programacionOrdenProduccionMain = (new Exportaciones_Fe_Wgt_ExcelGeneracionMain())->render($rsExportacionesProgramacionOrdenProduccionMain['exp_prog_ord_prod_m_id']);

                $response =  ['id' => $id];

                break;
            case TBL_EXPORTACIONES_PROGRAMACION_ORDEN_PRODUCCION_MAIN_PRODUCTO:

                $rsExportacionesProgramacionOrdenProduccionMainProducto = $this->table->Listado([
                    'params' => $this->crearParamsKendo([
                        [ 'field' => 'exp_prog_ord_prod_m_prodc__edo_id', 'operator' => 'neq', 'value' => ESTADO_ELIMINADO],
                        [ 'field' => 'exp_prog_ord_prod_m_prodc_id', 'operator' => 'eq', 'value' => $id]
                    ])
                ])['rs'][0];

                $programacionOrdenProduccionMain = (new Exportaciones_Fe_Wgt_ExcelGeneracionMain())->render($rsExportacionesProgramacionOrdenProduccionMainProducto['exp_prog_ord_prod_m_prodc__exp_prog_ord_prod_m_id']);

                $response =  ['id' => $id, 'exportacionesProgramacionOrdenProduccionMain' => $rsExportacionesProgramacionOrdenProduccionMainProducto['exp_prog_ord_prod_m_prodc__exp_prog_ord_prod_m_id']];

                break;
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
            case TBL_VENTA_PROGRAMACION:
                $rsVentaProgramacion = $this->table->getRow([$this->table->getTable()['id'] => $id]);

                $tblVentaProgramacionAccion = new Ventas_Ds_VentaProgramacionAccion();
                $rsVentaProgramacionAccion = $tblVentaProgramacionAccion->Listado(['programacion' => $id, 'params' => $this->crearParamsKendo([ ['field' => 'ven_prog_acc__ven_prog_ord_prod_id', 'operator' => 'isempty'], ['field' => 'ven_prog_acc__ven_prog_ord_prod_prodc_id', 'operator' => 'isempty'] ]) ], []);

                $dataAccion = [
                    'ven_prog_acc__ven_prog_id' => $id,
                    'ven_prog_acc__prs_id' => $_SESSION[FE_USER_SESSION]['__persona']['prs_id'],
                    'ven_prog_acc__usu_id' => $_SESSION[FE_USER_SESSION]['usu_id'],
                    'ven_prog_acc__emp_id' => $_SESSION[FE_USER_SESSION]['__persona_empresa_entorno_trabajo']['emp_id'],
                    'ven_prog_acc__loc_id' => $_SESSION[FE_USER_SESSION]['__persona_empresa_organizacion_entorno_trabajo']['emo_loc_id'],
                    'ven_prog_acc__edo_id' => ESTADO_ACTUALIZADO,
                    'ven_prog_acc_json_data' => json_encode($rsVentaProgramacion)
                ];
                if($rsVentaProgramacionAccion['total'] > 0){

                    $dataAccion['ven_prog_acc__ven_prog_acc_id'] = $rsVentaProgramacionAccion['rs'][0]['ven_prog_acc_id'];

                }
                $tblVentaProgramacionAccion->insert($dataAccion);
                break;
            case TBL_EXPORTACIONES_PROGRAMACION_ORDEN_PRODUCCION_MAIN:

                $rsExportacionesProgramacionOrdenProduccionMain = $this->table->Listado([
                    'params' => $this->crearParamsKendo([
                        [ 'field' => 'exp_prog_ord_prod_m_id', 'operator' => 'eq', 'value' => $id]
                    ])
                ])['rs'][0];

                switch($rsExportacionesProgramacionOrdenProduccionMain['exp_prog_ord_prod_m__edo_id']){
                    case ESTADO_REGISTRADO:

                        $programacionOrdenProduccionMain = (new Exportaciones_Fe_Wgt_ExcelGeneracionMain())->render($rsExportacionesProgramacionOrdenProduccionMain['exp_prog_ord_prod_m_id']);
                        
                        break;
                    case ESTADO_FINALIZADO:

                        $tblExportacionesProgramacionOrdenProduccionMainVersion = new Exportaciones_Ds_ExportacionesProgramacionOrdenProduccionMainVersion();

                        $tblExportacionesProgramacionOrdenProduccionMainVersion->update(['exp_prog_ord_prod_m_v__edo_id' => $rsExportacionesProgramacionOrdenProduccionMain['exp_prog_ord_prod_m__edo_id']], ['conditions' => 'exp_prog_ord_prod_m_v__exp_prog_ord_prod_m_id = ? ORDER BY exp_prog_ord_prod_m_v_id DESC LIMIT 1', 'bind' => [$rsExportacionesProgramacionOrdenProduccionMain['exp_prog_ord_prod_m_id']]]);

                        break;
                }

                $tblExportacionesProgramacionOrdenProduccionMainProducto = new Exportaciones_Ds_ExportacionesProgramacionOrdenProduccionMainProducto();

                $tblExportacionesProgramacionOrdenProduccionMainProducto->update(['exp_prog_ord_prod_m_prodc__edo_id' => $rsExportacionesProgramacionOrdenProduccionMain['exp_prog_ord_prod_m__edo_id']], ['conditions' => 'exp_prog_ord_prod_m_prodc__exp_prog_ord_prod_m_id = ? AND exp_prog_ord_prod_m_prodc__edo_id != ?', 'bind' => [$rsExportacionesProgramacionOrdenProduccionMain['exp_prog_ord_prod_m_id'], ESTADO_ELIMINADO]]);

                $tblVentaProgramacionOrdenProduccion = new Ventas_Ds_VentaProgramacionOrdenProduccion();

                $tblVentaProgramacionOrdenProduccion->update(['ven_prog_ord_prod__edo_id' => $rsExportacionesProgramacionOrdenProduccionMain['exp_prog_ord_prod_m__edo_id']], ['conditions' => 'ven_prog_ord_prod_id = ? AND ven_prog_ord_prod__edo_id != ?', 'bind' => [$rsExportacionesProgramacionOrdenProduccionMain['exp_prog_ord_prod_m__ven_prog_ord_prod_id'], ESTADO_ELIMINADO]]);


                break;
            default:
                
                break;
        }

        return $response;

    }

    //-------------------------------------------------------------------------------------------------------------------//

    /* Aqui es la función para mostrar los archivos generados guardados en (DATA_DIR . DS . ventas) */

    public function PointExcelViewer(){

        $file_path = null;

        if (isset($_GET['Programacion'])) {
            $tblVentaProgramacionVersion = new Ventas_Ds_VentaProgramacionVersion();

            $rsVentaProgramacionVersion = $tblVentaProgramacionVersion->Listado(['programacion' => $_GET['Programacion']])['rs'][0];

            if ($rsVentaProgramacionVersion) {
                $file_path = DATA_DIR . DS . $rsVentaProgramacionVersion['ven_prog_v_directorio'];
            }
        }

        if (isset($_GET['ProgramacionOrdenProduccion'])) {
            $tblExportacionesProgramacionOrdenProduccionVersion = new Exportaciones_Ds_ExportacionesProgramacionOrdenProduccionVersion();

            $rsExportacionesProgramacionOrdenProduccionVersion = $tblExportacionesProgramacionOrdenProduccionVersion->Listado(['programacionOrdenProduccion' => $_GET['ProgramacionOrdenProduccion']])['rs'][0];

            if ($rsExportacionesProgramacionOrdenProduccionVersion) {
                $file_path = DATA_DIR . DS . $rsExportacionesProgramacionOrdenProduccionVersion['exp_prog_ord_prod_v_directorio'];
            }
        }

        if (isset($_GET['ProgramacionOrdenProduccionMain'])) {
            $tblExportacionesProgramacionOrdenProduccionMainVersion = new Exportaciones_Ds_ExportacionesProgramacionOrdenProduccionMainVersion();

            $rsExportacionesProgramacionOrdenProduccionMainVersion = $tblExportacionesProgramacionOrdenProduccionMainVersion->Listado([
                'params' => $this->crearParamsKendo([
                    [ 'field' => 'exp_prog_ord_prod_m_v__edo_id', 'operator' => 'neq', 'value' => ESTADO_ELIMINADO],
                    [ 'field' => 'exp_prog_ord_prod_m_v__exp_prog_ord_prod_m_id', 'operator' => 'eq', 'value' => $_GET['ProgramacionOrdenProduccionMain']]
                ])
            ])['rs'][0];

            if ($rsExportacionesProgramacionOrdenProduccionMainVersion) {
                $file_path = DATA_DIR . DS . $rsExportacionesProgramacionOrdenProduccionMainVersion['exp_prog_ord_prod_m_v_directorio'];
            }
        }

        if ($file_path && file_exists($file_path)) {
            header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
            header('Content-Disposition: attachment; filename="' . basename($file_path) . '"');
            header('Content-Length: ' . filesize($file_path));
            readfile($file_path);
            exit();
        } else {
            http_response_code(404);
            echo "Archivo no encontrado.";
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

    function normalizarFecha($fechaRaw, $formatoSalida = 'Y-m-d') {
        if (empty($fechaRaw)) {
            return false;
        }
    
        $fechaObj = null;
    
        // Lista de formatos aceptados
        $formatos = [
            'd/m/Y',               // Ej: 03/10/2025
            'Y-m-d',               // Ej: 2025-10-03
            'Y-m-d H:i:s',         // Ej: 2025-10-03 15:30:00
            'Y-m-d\TH:i:s.u\Z',    // Ej: 2025-06-01T05:00:00.000Z
            DateTime::ATOM,        // ISO8601 flexible (2025-06-01T05:00:00+00:00)
        ];
    
        foreach ($formatos as $formato) {
            $fechaObj = DateTime::createFromFormat($formato, $fechaRaw);
    
            if ($fechaObj !== false) {
                $errores = DateTime::getLastErrors();
                if ($errores['error_count'] === 0 && $errores['warning_count'] === 0) {
                    return $fechaObj->format($formatoSalida);
                }
            }
        }
    
        // Si no coincide con ningún formato
        return false;
    }

    public function responsePrueba(){
        header('Content-Type: application/json');
			
		$callback = $_GET['callback'];

        $data = [];

        $obj1 = new stdClass();
        $obj1->id = 1;
        $obj1->text = "Producto 1";
        $obj1->HasEmployees = true;
        $obj1->precio = 10.50;

        $obj3 = new stdClass();
        $obj3->id = 3;
        $obj3->text = "Producto 3";
        $obj3->precio = 10.50;

        $obj2 = new stdClass();
        $obj2->id = 2;
        $obj2->text = "Producto 2";
        $obj2->precio = 20.00;
        $obj1->HasEmployees = true;
        $obj2->items[] = $obj1;
        $obj2->items[] = $obj3;

        $data[] = $obj1;
        $data[] = $obj2;


        echo $callback . '(' . json_encode(['data' => $data, 'count' => 2 ]) . ')';

    }

}