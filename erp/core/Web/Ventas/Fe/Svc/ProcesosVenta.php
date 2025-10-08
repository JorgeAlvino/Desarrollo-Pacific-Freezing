<?php

use Rain\Tpl;

ini_set('memory_limit', '1024M');
ini_set('max_execution_time', '300');

class Ventas_Fe_Svc_ProcesosVenta
{
    private $table;

    protected function selectTable($table, $datos){

        $listTable = [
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

        if($table === 'EmpresaFirma'){

            if(!isset($_FILES['file'])){

                return;
                
            }

            $archivo = new Upload($_FILES['file']);

            if (!$archivo->uploaded) {

                echo json_encode(['status' => 1, 'error' => 'Error al subir el archivo.']);
                exit();

            }

            $name = (explode('/',$archivo->file_src_pathname))[2].'_'.(new Datetime())->format('YmdHis');
            $directorio = 'ventas' . DS . 'empresa' . DS . 'firma';

            $archivo->file_new_name_body = $name;
            $archivo->file_new_name_ext = $archivo->file_src_name_ext;
            $archivo->process(DATA_DIR . DS . $directorio);

            if (!$archivo->processed) {

                echo json_encode(['status' => 1, 'error' => 'Error al procesar el archivo.']);
                exit();

            }

            $datos->ven_emp_firm_img_nombre = $archivo->file_src_name;
            $datos->ven_emp_firm_img_extension = $archivo->file_src_name_ext;
            $datos->ven_emp_firm_img_tipo = $archivo->file_src_mime;
            $datos->ven_emp_firm_img_tamaño = $archivo->file_src_size;
            $datos->ven_emp_firm_img_temp = $archivo->file_src_pathname;
            $datos->ven_emp_firm_img_directorio = str_replace('/', '-', $directorio).'-'.$name;

        }

        if($table === 'EmpresaSello'){

            if(!isset($_FILES['file'])){

                return;
                
            }

            $archivo = new Upload($_FILES['file']);

            if (!$archivo->uploaded) {

                echo json_encode(['status' => 1, 'error' => 'Error al subir el archivo.']);
                exit();

            }

            $name = (explode('/',$archivo->file_src_pathname))[2].'_'.(new Datetime())->format('YmdHis');
            $directorio = 'ventas' . DS . 'empresa' . DS . 'sello';

            $archivo->file_new_name_body = $name;
            $archivo->file_new_name_ext = $archivo->file_src_name_ext;
            $archivo->process(DATA_DIR . DS . $directorio);

            if (!$archivo->processed) {

                echo json_encode(['status' => 1, 'error' => 'Error al procesar el archivo.']);
                exit();

            }

            $datos->ven_emp_sell_img_nombre = $archivo->file_src_name;
            $datos->ven_emp_sell_img_extension = $archivo->file_src_name_ext;
            $datos->ven_emp_sell_img_tipo = $archivo->file_src_mime;
            $datos->ven_emp_sell_img_tamaño = $archivo->file_src_size;
            $datos->ven_emp_sell_img_temp = $archivo->file_src_pathname;
            $datos->ven_emp_sell_img_directorio = str_replace('/', '-', $directorio).'-'.$name;

        }
        
        if($table == 'Producto'){

            if (isset($datos->ven_prod_descripcion_op)) {
                $datos->ven_prod_descripcion_op = preg_replace('/<[^\/>][^>]*>\s*<\/[^>]+>/', '', html_entity_decode($datos->ven_prod_descripcion_op ));
            }

        }

        if ($table === 'Archivo') {
            

            if (isset($datos->ven_arc_fecha_archivo)) {

                $datos->ven_arc_fecha_archivo = DateTime::createFromFormat('d/m/Y', $datos->ven_arc_fecha_archivo);

                if(DateTime::getLastErrors()['error_count'] > 0){

                    echo json_encode(['status' => 1, 'error' => 'Error de formato', 'field' => 'ven_arc_fecha_archivo' ]);
					exit();
						
                }

                $datos->ven_arc_fecha_archivo =  $datos->ven_arc_fecha_archivo->format('Y-m-d');

            }

            if (isset($datos->ven_arc_inicial_vendedor)) {
                $datos->ven_arc_inicial_vendedor = (bool) $datos->ven_arc_inicial_vendedor;
            }

            if (isset($datos->ven_arc_fecha_envio)) {

                $datos->ven_arc_fecha_envio = DateTime::createFromFormat('d/m/Y', $datos->ven_arc_fecha_envio);

                if(DateTime::getLastErrors()['error_count'] > 0){

                    echo json_encode(['status' => 1, 'error' => 'Error de formato', 'field' => 'ven_arc_fecha_envio' ]);
					exit();
						
                }

                $datos->ven_arc_fecha_envio =  $datos->ven_arc_fecha_envio->format('Y-m-d');

            }

            if(isset($datos->ven_arc_tipo) && $datos->ven_arc_tipo == 'Contrato'){

                $datos->ven_arc_titulo_ignore = true;
                $datos->ven_arc_direccion_recojo_ignore = true;
                $datos->ven_arc_empaque_ignore = true;
                $datos->ven_arc_calidad_peso_ignore = true;
                $datos->ven_arc_documento_observacion_ignore = true;
                $datos->ven_arc_pago_observacion_ignore = true;

            }

            if(isset($datos->ven_arc_tipo) && $datos->ven_arc_tipo == 'Proforma'){

                $datos->ven_arc_titulo_ignore = true;
                $datos->ven_arc_vendedor_ignore = true;
                $datos->ven_arc_direccion_recojo_ignore = true;
                $datos->ven_arc_empaque_ignore = true;
                $datos->ven_arc_calidad_peso_ignore = true;
                $datos->ven_arc_documento_observacion_ignore = true;
                $datos->ven_arc_inspeccion_ignore = true;
                $datos->ven_arc_condicion_especial_ignore = true;
                $datos->ven_arc_pago_observacion_ignore = true;

            }

            if(isset($datos->ven_arc_tipo) && $datos->ven_arc_tipo == 'Harina'){

                $datos->ven_arc_inspeccion_ignore = true;
                $datos->ven_arc_condicion_especial_ignore = true;

            }

            $datos->ven_arc__emp_id = $_SESSION[FE_USER_SESSION]['__persona_empresa_entorno_trabajo']['emp_id'];
            $datos->ven_arc__loc_id = $_SESSION[FE_USER_SESSION]['__persona_empresa_organizacion_entorno_trabajo']['emo_loc_id'];
            $datos->ven_arc__usu_id = $_SESSION[FE_USER_SESSION]['usu_id'];

        }

        if ($table === 'ArchivoProducto') {

            if (isset($datos->ven_arc_prod_descripcion)) {
                $datos->ven_arc_prod_descripcion = preg_replace('/<[^\/>][^>]*>\s*<\/[^>]+>/', '', html_entity_decode($datos->ven_arc_prod_descripcion ));
            }

            if (isset($datos->ven_arc_prod_precio)) {
                $datos->ven_arc_prod_precio =  (!empty($datos->ven_arc_prod_precio)) ? $datos->ven_arc_prod_precio : 0;
            }

            if (isset($datos->ven_arc_prod_cantidad)) {
                $datos->ven_arc_prod_cantidad = (!empty($datos->ven_arc_prod_cantidad)) ? $datos->ven_arc_prod_cantidad : 0;
            }

            if (isset($datos->ven_arc_prod_monto)) {
                $datos->ven_arc_prod_monto = (!empty($datos->ven_arc_prod_monto)) ? $datos->ven_arc_prod_monto : 0;
            }

        }

        if ($table === 'OrdenProduccion') {


            if (isset($datos->ven_ord_prod_fecha)) {

                $datos->ven_ord_prod_fecha = DateTime::createFromFormat('d/m/Y', $datos->ven_ord_prod_fecha);

                if(DateTime::getLastErrors()['error_count'] > 0){

                    $datos->ven_ord_prod_fecha = NULL;
						
                }else{

                    $datos->ven_ord_prod_fecha =  $datos->ven_ord_prod_fecha->format('Y-m-d');

                }

            }

            if (isset($datos->ven_ord_prod_destino__ven_prt_id)) {

                $datos->ven_ord_prod_destino__ven_prt_id = empty($datos->ven_ord_prod_destino__ven_prt_id) ? NULL : $datos->ven_ord_prod_destino__ven_prt_id ;

            }

            if (isset($datos->ven_ord_prod_embarque_ven_prt_id)) {

                $datos->ven_ord_prod_embarque_ven_prt_id = empty($datos->ven_ord_prod_embarque_ven_prt_id) ? NULL : $datos->ven_ord_prod_embarque_ven_prt_id;

            }

            if (isset($datos->ven_ord_prod_fecha_embarque)) {

                $datos->ven_ord_prod_fecha_embarque = DateTime::createFromFormat('d/m/Y', $datos->ven_ord_prod_fecha_embarque);

                if(DateTime::getLastErrors()['error_count'] > 0){

                    $datos->ven_ord_prod_fecha_embarque = NULL;
						
                }else{

                    $datos->ven_ord_prod_fecha_embarque =  $datos->ven_ord_prod_fecha_embarque->format('Y-m-d');

                }

            }

            $datos->ven_ord_prod__emp_id = $_SESSION[FE_USER_SESSION]['__persona_empresa_entorno_trabajo']['emp_id'];
            $datos->ven_ord_prod__loc_id = $_SESSION[FE_USER_SESSION]['__persona_empresa_organizacion_entorno_trabajo']['emo_loc_id'];
            $datos->ven_ord_prod__usu_id = $_SESSION[FE_USER_SESSION]['usu_id'];

        }

        if ($table === 'OrdenProduccionProducto') {

            if (isset($datos->ven_ord_prod_prodc_descripcion)) {
                $datos->ven_ord_prod_prodc_descripcion = preg_replace('/<[^\/>][^>]*>\s*<\/[^>]+>/', '', html_entity_decode($datos->ven_ord_prod_prodc_descripcion ));
            }

            if (isset($datos->ven_ord_prod_prodc_cantidad)) {
                $datos->ven_ord_prod_prodc_cantidad = (!empty($datos->ven_ord_prod_prodc_cantidad)) ? $datos->ven_ord_prod_prodc_cantidad : 0;
            }

        }

        if ($table === 'Indicacion') {

            if (isset($datos->ven_ind_descripcion)) {
                $datos->ven_ind_descripcion = preg_replace('/<[^\/>][^>]*>\s*<\/[^>]+>/', '', html_entity_decode($datos->ven_ind_descripcion ));
            }

        }

        if ($table === 'Comentario') {

            if (isset($datos->ven_com_descripcion)) {
                $datos->ven_com_descripcion = preg_replace('/<[^\/>][^>]*>\s*<\/[^>]+>/', '', html_entity_decode($datos->ven_com_descripcion ));
            }

        }

        if ($table === 'OrdenProduccionIndicacion') {

            if (isset($datos->ven_ord_prod_ind_descripcion)) {
                $datos->ven_ord_prod_ind_descripcion = preg_replace('/<[^\/>][^>]*>\s*<\/[^>]+>/', '', html_entity_decode($datos->ven_ord_prod_ind_descripcion ));
            }

        }

        if ($table === 'OrdenProduccionComentario') {

            if (isset($datos->ven_ord_prod_com_descripcion)) {
                $datos->ven_ord_prod_com_descripcion = preg_replace('/<[^\/>][^>]*>\s*<\/[^>]+>/', '', html_entity_decode($datos->ven_ord_prod_com_descripcion ));
            }

        }

        if ($table === 'Programacion') {

            if (isset($datos->ven_prog_fecha)) {

                $datos->ven_prog_fecha = DateTime::createFromFormat('d/m/Y', $datos->ven_prog_fecha);

                if(DateTime::getLastErrors()['error_count'] > 0){

                    echo json_encode(['status' => 1, 'error' => 'Error de formato', 'field' => 'ven_prog_fecha' ]);
					exit();
						
                }

                $datos->ven_prog_fecha =  $datos->ven_prog_fecha->format('Y-m-d');

            }

            if(isset($datos->ven_prog_semana)){ 

                // Proceso para conseguir la fecha inicial y final (Explicación)
                $fechaObjeto = new DateTime($datos->ven_prog_fecha);
                $año = $fechaObjeto->format("Y");

                // Encontrar el primer miércoles del año
                $primerDiaAño = new DateTime("$año-01-01");
                $diaSemana = $primerDiaAño->format("N"); // 1 = Lunes, 7 = Domingo

                // Calcular cuántos días hasta el primer miércoles
                $diasHastaMiercoles = ($diaSemana <= 3) ? (3 - $diaSemana) : (10 - $diaSemana);
                $primerMiercoles = (clone $primerDiaAño)->modify("+$diasHastaMiercoles days");

                // Calcular la diferencia de días entre la fecha dada y el primer miércoles
                $diferenciaDias = $primerMiercoles->diff($fechaObjeto)->days;

                // Calcular la semana (sumamos 1 porque la primera semana es la 1, no la 0)
                $semana = intval($diferenciaDias / 7) + 1;

                // Calcular el primer y último día de la semana
                $inicioSemana = (clone $primerMiercoles)->modify("+" . (($semana - 1) * 7) . " days");
                $finSemana = (clone $inicioSemana)->modify("+7 days"); // Martes siguiente

                // Guardar la información en el objeto
                $datos->ven_prog_semana = $semana + 1;
                $datos->ven_prog_semana_inicio = $inicioSemana->format("Y-m-d");
                $datos->ven_prog_semana_final = $finSemana->format("Y-m-d");

            }

            $datos->ven_prog__emp_id = $_SESSION[FE_USER_SESSION]['__persona_empresa_entorno_trabajo']['emp_id'];
            $datos->ven_prog__loc_id = $_SESSION[FE_USER_SESSION]['__persona_empresa_organizacion_entorno_trabajo']['emo_loc_id'];
            $datos->ven_prog__usu_id = $_SESSION[FE_USER_SESSION]['usu_id'];

        }

        if($table === 'ProgramacionOrdenProduccion'){

            if (!isset($datos->ven_prog_ord_prod_llenado__loc_id) && empty($datos->ven_prog_ord_prod_llenado__loc_id)) {

                $datos->ven_prog_ord_prod_llenado__loc_id = $_SESSION[FE_USER_SESSION]['__persona_empresa_organizacion_entorno_trabajo']['emo_loc_id'];

                if($_SESSION[FE_USER_SESSION]['__persona_empresa_entorno_trabajo']['emp_id'] == 20){

                    $datos->ven_prog_ord_prod_llenado__loc_id = 2;

                }

                if($_SESSION[FE_USER_SESSION]['__persona_empresa_entorno_trabajo']['emp_id'] == 19){

                    $datos->ven_prog_ord_prod_llenado__loc_id = 3;
                    
                }

            }

            if (isset($datos->ven_prog_ord_prod_observacion_venta)) {
                $datos->ven_prog_ord_prod_observacion_venta = preg_replace('/<[^\/>][^>]*>\s*<\/[^>]+>/', '', html_entity_decode($datos->ven_prog_ord_prod_observacion_venta ));
            }
            
            $datos->ven_prog_ord_prod__emp_id = $_SESSION[FE_USER_SESSION]['__persona_empresa_entorno_trabajo']['emp_id'];
            $datos->ven_prog_ord_prod__loc_id = $_SESSION[FE_USER_SESSION]['__persona_empresa_organizacion_entorno_trabajo']['emo_loc_id'];
            $datos->ven_prog_ord_prod__usu_id = $_SESSION[FE_USER_SESSION]['usu_id'];

        }

        if($table == 'ProgramacionAccion'){

            $datos->ven_prog_acc__prs_id = $_SESSION[FE_USER_SESSION]['__persona']['prs_id'];
            $datos->ven_prog_acc__usu_id = $_SESSION[FE_USER_SESSION]['usu_id'];
            $datos->ven_prog_acc__emp_id = $_SESSION[FE_USER_SESSION]['__persona_empresa_entorno_trabajo']['emp_id'];
            $datos->ven_prog_acc__loc_id = $_SESSION[FE_USER_SESSION]['__persona_empresa_organizacion_entorno_trabajo']['emo_loc_id'];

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
            case TBL_VENTA_PROGRAMACION_ORDEN_PRODUCCION:

                $tblVentaOrdenProduccion = new Ventas_Ds_VentaOrdenProduccion();

                $rsVentaOrdenProduccion = $tblVentaOrdenProduccion->Listado(['id' => $datos->ven_prog_ord_prod__ven_ord_prod_id, 'joins' => [ 'archivo' => true]])['rs'][0];

                if(!$rsVentaOrdenProduccion){

                    echo json_encode(['status' => 1, 'error' => 'Hubo un error con la Órden de Producción seleccionada']);
                    exit();
                    
                }

                $rsProgramacionOrdenProduccion = $this->table->getAllNuevo(['ven_prog_ord_prod__ven_ord_prod_id =' => $datos->ven_prog_ord_prod__ven_ord_prod_id, 'ven_prog_ord_prod__edo_id !=' => ESTADO_ELIMINADO],['ContenedoresProgramados' => 'IFNULL(SUM(ven_prog_ord_prod_contenedor), 0)'])[0];

                if($rsProgramacionOrdenProduccion['ContenedoresProgramados'] >= $rsVentaOrdenProduccion['ven_arc_contenedor']){

                    echo json_encode(['status' => 1, 'error' => 'No es posible programar más contenedores. La cantidad total permitida ya ha sido alcanzada.']);
                    exit();

                }

                $result = $rsVentaOrdenProduccion['ven_arc_contenedor'] - $rsProgramacionOrdenProduccion['ContenedoresProgramados'];

                $datos->ven_prog_ord_prod_contenedor = $result;

                break;
            default:
                break;
        }

        return $datos;

    }

    public function ValidarActualizarDatos($datos){

        switch($this->table->getTable()['name']){
            case TBL_VENTA_PROGRAMACION_ORDEN_PRODUCCION:

                $rsVentaProgramacionOrdenProduccion = $this->table->Listado(['id' => $datos->ven_prog_ord_prod_id])['rs'][0];

                if(!$rsVentaProgramacionOrdenProduccion){

                    echo json_encode(['status' => 1, 'error' => 'Hubo un error con el registro']);
                    exit();
                    
                }

                $tblVentaOrdenProduccion = new Ventas_Ds_VentaOrdenProduccion();

                $rsVentaOrdenProduccion = $tblVentaOrdenProduccion->Listado(['id' => $rsVentaProgramacionOrdenProduccion['ven_prog_ord_prod__ven_ord_prod_id'], 'joins' => [ 'archivo' => true]])['rs'][0]; // total contenedor

                if(!$rsVentaOrdenProduccion){

                    echo json_encode(['status' => 1, 'error' => 'Hubo un error con la Órden de Producción seleccionada']);
                    exit();
                    
                }

                $rsContenedoresProgramacionOrdenProduccion = $this->table->getAllNuevo(['ven_prog_ord_prod__ven_ord_prod_id =' => $rsVentaProgramacionOrdenProduccion['ven_prog_ord_prod__ven_ord_prod_id'], 'ven_prog_ord_prod_id != ' => $datos->ven_prog_ord_prod_id, 'ven_prog_ord_prod__edo_id !=' => ESTADO_ELIMINADO],['ContenedoresProgramados' => 'IFNULL(SUM(ven_prog_ord_prod_contenedor), 0)'])[0];

                // suma programados excepto la programacion a editar

                if($rsContenedoresProgramacionOrdenProduccion['ContenedoresProgramados'] >= $rsVentaOrdenProduccion['ven_arc_contenedor'] ){ // validar si la suma es mayor o igual al total

                    echo json_encode(['status' => 1, 'error' => 'Error de Registro', 'details' => 'No es posible programar más contenedores. La cantidad total permitida ya ha sido alcanzada.']);
                    exit();

                }

                $Disponible = $rsVentaOrdenProduccion['ven_arc_contenedor'] - $rsVentaProgramacionOrdenProduccion['ContenedoresProgramados'];

                if($datos->ven_prog_ord_prod_contenedor > $Disponible){ // validar si el contenedor ingresado esta dentro del limite disponible

                    echo json_encode(['status' => 1, 'error' => 'Error de Registro', 'details' => 'No es posible programar. Cantidad disponible para programar es: ' . $Disponible, 'field' => 'ven_prog_ord_prod_contenedor']);
                    exit();

                }

                break;
            // case TBL_VENTA_PROGRAMACION_ORDEN_PRODUCCION_PRODUCTO:

            //     $tblVentaOrdenProduccionProducto = new Ventas_Ds_VentaOrdenProduccionProducto();

            //     $rsVentaOrdenProduccionProducto = $tblVentaOrdenProduccionProducto->Listado(['id' => $datos->ven_prog_ord_prod_prodc__ven_ord_prod_prodc_id], [])['rs'][0]; // total cantidad producto

            //     $rsVentaProgramacionOrdenProduccionProducto =  $this->table->getAllNuevo(
            //         [ // Condiciones
            //             'ven_prog_ord_prod_prodc_id !=' => $datos->ven_prog_ord_prod_prodc_id,
            //             'ven_prog_ord_prod_prodc__ven_ord_prod_prodc_id =' => $datos->ven_prog_ord_prod_prodc__ven_ord_prod_prodc_id,  // Que tenga el id del producto
            //             'ven_prog_ord_prod_prodc_excel =' => 1, // que este considerado en el excel de la programacion
            //             'ven_prog_ord_prod_prodc_estado !=' => 'Eliminado' // Que no este eliminado
            //         ],
            //         [ // seleccion
            //             'CantidadProgramada' => 'IFNULL(SUM(ven_prog_ord_prod_prodc_cantidad), 0)'
            //         ])[0];
                
                
            //     if($rsVentaProgramacionOrdenProduccionProducto['CantidadProgramada'] >= $rsVentaOrdenProduccionProducto['ven_ord_prod_prodc_cantidad']){ // validar si la suma programada es igual o superior a la cantidad total del producto

            //         echo json_encode(['status' => 1, 'error' => 'Error de Registro', 'details' => 'No es posible programar. La cantidad total permitida del producto ya ha sido alcanzada.']);
            //         exit();

            //     }

            //     //se resta la cantidad programada a la cantidad total del producto, para obtener la cantidad disponible
            //     $Disponible = floatval($rsVentaOrdenProduccionProducto['ven_ord_prod_prodc_cantidad']) - floatval($rsVentaProgramacionOrdenProduccionProducto['CantidadProgramada']);

            //     if($datos->ven_prog_ord_prod_prodc_cantidad > $Disponible){ // validar si el contenedor ingresado esta dentro del limite disponible

            //         echo json_encode(['status' => 1, 'error' => 'Error de Registro', 'details' => 'No es posible programar. Cantidad disponible para programar es: ' . $Disponible]);
            //         exit();

            //     }


            //     break;
            default:
                break;
        }

        return $datos;
    }

    /*    Aqui se codifica los procesos por registro realizado en cada tabla   */

    public function ProcesosDatosRegistrados($id){

        switch($this->table->getTable()['name']){
            case TBL_VENTA_EMPRESA_FIRMA_IMAGEN:

                // $rsEmpresaFirma = $this->table->getRow([$this->table->getTable()['id'] => $id]);

                // if(file_exists(DATA_DIR . DS . 'tmp'. DS . $rsEmpresaFirma['ven_emp_firm_img_temp'].'.'.$rsEmpresaFirma['ven_emp_firm_img_extension'])){

                //     $now = new DateTime();

                //     $newDirectorio ='ventas' . DS . 'empresa' . DS . 'firma' . DS . 'firma_emp_' . $rsEmpresaFirma['ven_emp_firm_img__ven_emp_id'].'_img_'. $rsEmpresaFirma['ven_emp_firm_img_id']. '__'. $now->format('YmdHis') . '.' . $rsEmpresaFirma['ven_emp_firm_img_extension'];

                //     @rename(DATA_DIR . DS . 'tmp' . DS . $rsEmpresaFirma['ven_emp_firm_img_temp'].'.'.$rsEmpresaFirma['ven_emp_firm_img_extension'], DATA_DIR . DS . $newDirectorio);

                //     $this->table->update(['ven_emp_firm_img_temp' => str_replace('/', '-', $newDirectorio)], ['conditions' => $this->table->getTable()['id'].' = ?', 'bind' => [$id]]);

                // }

                $response = [];

                break;

            case TBL_VENTA_EMPRESA_SELLO_IMAGEN:

                //$rsEmpresaSello = $this->table->getRow([$this->table->getTable()['id'] => $id]);

                // if(file_exists(DATA_DIR.DS.'tmp'.DS. $rsEmpresaSello['ven_emp_sell_img_temp'].'.'.$rsEmpresaSello['ven_emp_sell_img_extension'])){

                //     $now = new DateTime();

                //     $newDirectorio = 'ventas' . DS . 'empresa' . DS . 'sello' . DS . 'sello_emp_' . $rsEmpresaSello['ven_emp_sell_img__ven_emp_id'].'_img_'. $rsEmpresaSello['ven_emp_sell_img_id']. '__'. $now->format('YmdHis') . '.' . $rsEmpresaSello['ven_emp_sell_img_extension'];

                //     @rename(DATA_DIR . DS . 'tmp' . DS . $rsEmpresaSello['ven_emp_sell_img_temp'].'.'.$rsEmpresaSello['ven_emp_sell_img_extension'], DATA_DIR . DS . $newDirectorio);

                //     $this->table->update(['ven_emp_sell_img_temp' => str_replace('/', '-', $newDirectorio)], ['conditions' => $this->table->getTable()['id'].' = ?', 'bind' => [$id]]);

                // }

                $response = [];

                break;
            case TBL_VENTA_ARCHIVO:

                $rsArchivo = $this->table->getRow([$this->table->getTable()['id'] => $id]);

                if(!$rsArchivo['ven_arc_correlativo']){

                    $newCorrelativo = ($this->table->UltimoCorrelativo($rsArchivo['ven_arc__emp_id'], $rsArchivo['ven_arc_id'])['ven_arc_correlativo'] ?? 0) + 1;

                    $now = new DateTime($rsArchivo['ven_arc_fecha_created_']);

                    $inicial = [ 19 => 'M'];

                    $newNumero = $now->format('ym').$inicial[$rsArchivo['ven_arc__emp_id']].str_pad($newCorrelativo, 4, '0', STR_PAD_LEFT);

                    $this->table->update(['ven_arc_numero' => $newNumero, 'ven_arc_correlativo' => $newCorrelativo], ['conditions' => $this->table->getTable()['id'].' = ?', 'bind' => [$id]]);

                }   

                $archivo = (new Ventas_Fe_Wgt_PdfGeneracionArchivo())->render($id);

                $response = ['id' => $id, 'numero' => $newNumero];

                break;
            case TBL_VENTA_ARCHIVO_PRODUCTO:

                $rsArchivoProducto = $this->table->Listado([
                    'params' => $this->crearParamsKendo([
                        [ 'field' => 'ven_arc_prod_id', 'operator' => 'eq', 'value' => $id]
                    ]),
                    'joins' => [
                        'archivo' => true,
                        'orden_produccion' => true
                    ]
                ])['rs'][0];

                $archivo = (new Ventas_Fe_Wgt_PdfGeneracionArchivo())->render($rsArchivoProducto['ven_arc_prod__ven_arc_id']);

                if($rsArchivoProducto['ven_ord_prod_id'] && $rsArchivoProducto['ven_ord_prod__edo_id'] == ESTADO_REGISTRADO){

                    $tblVentaOrdenProduccionProducto = new Ventas_Ds_VentaOrdenProduccionProducto();

                    $insert = $tblVentaOrdenProduccionProducto->insert([
                        'ven_ord_prod_prodc__ven_ord_prod_id'	=> $rsArchivoProducto['ven_ord_prod_id'],
                        'ven_ord_prod_prodc__ven_arc_prod_id'   => $rsArchivoProducto['ven_arc_prod_id'],
                        'ven_ord_prod_prodc__ven_prod_id'		=> $rsArchivoProducto['ven_arc_prod__ven_prod_id']
                    ]);

                    $ordenProduccion = (new Ventas_Fe_Wgt_PdfGeneracionOrdenProduccion())->render($rsArchivoProducto['ven_ord_prod_id']);

                    $tblVentaProgramacion = new Ventas_Ds_VentaProgramacion();

                    $rsVentaProgramacion = $tblVentaProgramacion->Listado([
                        'params' => $this->crearParamsKendo([
                            [ 'field' => 'ven_prog_ord_prod__ven_ord_prod_id', 'operator' => 'eq', 'value' => $rsArchivoProducto['ven_ord_prod_id']],
                            [ 'field' => 'ven_prog_ord_prod__edo_id', 'operator' => 'neq', 'value' => ESTADO_ELIMINADO ],
                            [ 'field' => 'ven_prog__edo_id', 'operator' => 'eq', 'value' => ESTADO_REGISTRADO ]
                        ]),
                        'joins' => [
                            'programacion_orden_produccion' => true
                        ]
                    ]);

                    if($rsVentaProgramacion['total'] > 0){

                        $tblVentaProgramacionOrdenProduccionProducto = new Ventas_Ds_VentaProgramacionOrdenProduccionProducto();

                        foreach($rsVentaProgramacion['rs'] as $programacion){

                            $dataProgramacionOrdenProduccionProducto = [];

                            $dataProgramacionOrdenProduccionProducto['ven_prog_ord_prod_prodc__ven_prog_ord_prod_id'] = $programacion['ven_prog_ord_prod_id'];
                            $dataProgramacionOrdenProduccionProducto['ven_prog_ord_prod_prodc__ven_ord_prod_prodc_id'] = $insert;
                            $dataProgramacionOrdenProduccionProducto['ven_prog_ord_prod_prodc__ven_prod_id'] = $rsArchivoProducto['ven_arc_prod__ven_prod_id'];
                            $dataProgramacionOrdenProduccionProducto['ven_prog_ord_prod_prodc_cantidad'] = $rsArchivoProducto['ven_arc_prod_cantidad'] ?? 0;

                            $tblVentaProgramacionOrdenProduccionProducto->insert($dataProgramacionOrdenProduccionProducto);

                            $programacion = (new Ventas_Fe_Wgt_ExcelGeneracionProgramacion())->render($programacion['ven_prog_id']);

                        }                        

                    }

                }

                $response = ['id' => $id, 'archivo' => $rsArchivoProducto['ven_arc_prod__ven_arc_id']];

                break;
            case TBL_VENTA_ARCHIVO_DOCUMENTO:

                $rsArchivoDocumento = $this->table->getRow([$this->table->getTable()['id'] => $id]);

                $archivo = (new Ventas_Fe_Wgt_PdfGeneracionArchivo())->render($rsArchivoDocumento['ven_arc_doc__ven_arc_id']);

                $response = ['id' => $id, 'archivo' => $rsArchivoDocumento['ven_arc_doc__ven_arc_id']];

                break;
            case TBL_VENTA_ARCHIVO_CONDICION_ADICIONAL:

                $rsArchivoCondicionAdicional = $this->table->getRow([$this->table->getTable()['id'] => $id]);

                $archivo = (new Ventas_Fe_Wgt_PdfGeneracionArchivo())->render($rsArchivoCondicionAdicional['ven_arc_cond_adc__ven_arc_id']);

                $response = ['id' => $id, 'archivo' => $rsArchivoCondicionAdicional['ven_arc_cond_adc__ven_arc_id']];

                break;
            case TBL_VENTA_ARCHIVO_CONDICION_ESPECIAL:

                $rsArchivoCondicionEspecial = $this->table->getRow([$this->table->getTable()['id'] => $id]);

                $archivo = (new Ventas_Fe_Wgt_PdfGeneracionArchivo())->render($rsArchivoCondicionEspecial['ven_arc_cond_esp__ven_arc_id']);

                $response = ['id' => $id, 'archivo' => $rsArchivoCondicionEspecial['ven_arc_cond_esp__ven_arc_id']];
                
                break;
            case TBL_VENTA_ORDEN_PRODUCCION:

                $rsVentaOrdenProduccion = $this->table->getRow([$this->table->getTable()['id'] => $id]);

                $tblVentaArchivoProducto = new Ventas_Ds_VentaArchivoProducto();

                $rsVentaArchivoProducto = $tblVentaArchivoProducto->Listado([
                    'joins' => [
                        'producto' => true
                    ],
                    'params' => $this->crearParamsKendo([
                        [ 'field' => 'ven_arc_prod__edo_id', 'operator' => 'neq', 'value' => '7'],
                        [ 'field' => 'ven_arc_prod__ven_arc_id', 'operator' => 'eq', 'value' => $rsVentaOrdenProduccion['ven_ord_prod__ven_arc_id']]
                    ])
                ]);

                if($rsVentaArchivoProducto['total'] > 0){
                    
                    $tblVentaOrdenProduccionProducto = new Ventas_Ds_VentaOrdenProduccionProducto();

                    foreach($rsVentaArchivoProducto['rs'] as $producto){

                        $tblVentaOrdenProduccionProducto->insert([
                            'ven_ord_prod_prodc__ven_ord_prod_id'	=> $rsVentaOrdenProduccion['ven_ord_prod_id'],
                            'ven_ord_prod_prodc__ven_arc_prod_id'   => $producto['ven_arc_prod_id'],
                            'ven_ord_prod_prodc__ven_prod_id'		=> $producto['ven_arc_prod__ven_prod_id'],
                            'ven_ord_prod_prodc_unir'               => $producto['ven_arc_prod_unir']
                        ]);

                    }
                }

                $ordenProduccion = (new Ventas_Fe_Wgt_PdfGeneracionOrdenProduccion())->render($rsVentaOrdenProduccion['ven_ord_prod_id']);

                $response = ['id' => $rsVentaOrdenProduccion['ven_ord_prod_id'], 'archivo' => $rsVentaOrdenProduccion['ven_ord_prod__ven_arc_id']];

                break;
            case TBL_VENTA_ORDEN_PRODUCCION_RESPONSABLE:

                $rsVentaOrdenProduccionResponsable = $this->table->getRow([$this->table->getTable()['id'] => $id]);

                $ordenProduccion = (new Ventas_Fe_Wgt_PdfGeneracionOrdenProduccion())->render($rsVentaOrdenProduccionResponsable['ven_ord_prod_resp__ven_ord_prod_id']);

                $response = ['id' => $id, 'ordenProduccion' => $rsVentaOrdenProduccionResponsable['ven_ord_prod_resp__ven_ord_prod_id']];

                break;
            case TBL_VENTA_ORDEN_PRODUCCION_PRODUCTO:

                $rsVentaOrdenProduccionProducto = $this->table->Listado([
                    'params' => $this->crearParamsKendo([
                        [ 'field' => 'ven_ord_prod_prodc_id', 'operator' => 'eq', 'value' => $id]
                    ]),
                    'joins' => [
                        'orden_produccion' => true,
                        'archivo_producto' => true
                    ]
                ])['rs'][0];

                $ordenProduccion = (new Ventas_Fe_Wgt_PdfGeneracionOrdenProduccion())->render($rsVentaOrdenProduccionProducto['ven_ord_prod_prodc__ven_ord_prod_id']);

                $tblVentaProgramacion = new Ventas_Ds_VentaProgramacion();

                $rsVentaProgramacion = $tblVentaProgramacion->Listado([
                    'params' => $this->crearParamsKendo([
                        [ 'field' => 'ven_prog_ord_prod__ven_ord_prod_id', 'operator' => 'eq', 'value' => $rsVentaOrdenProduccionProducto['ven_ord_prod_id']],
                        [ 'field' => 'ven_prog_ord_prod__edo_id', 'operator' => 'neq', 'value' => ESTADO_ELIMINADO ],
                        [ 'field' => 'ven_prog__edo_id', 'operator' => 'eq', 'value' => ESTADO_REGISTRADO ]
                    ]),
                    'joins' => [
                        'programacion_orden_produccion' => true
                    ]
                ]);

                if($rsVentaProgramacion['total'] > 0){

                    $tblVentaProgramacionOrdenProduccionProducto = new Ventas_Ds_VentaProgramacionOrdenProduccionProducto();

                    foreach($rsVentaProgramacion['rs'] as $programacion){

                        $dataProgramacionOrdenProduccionProducto = [];

                        $dataProgramacionOrdenProduccionProducto['ven_prog_ord_prod_prodc__ven_prog_ord_prod_id'] = $programacion['ven_prog_ord_prod_id'];
                        $dataProgramacionOrdenProduccionProducto['ven_prog_ord_prod_prodc__ven_ord_prod_prodc_id'] = $rsVentaOrdenProduccionProducto['ven_ord_prod_prodc_id'];
                        $dataProgramacionOrdenProduccionProducto['ven_prog_ord_prod_prodc__ven_prod_id'] = $rsVentaOrdenProduccionProducto['ven_arc_prod__ven_prod_id'];
                        $dataProgramacionOrdenProduccionProducto['ven_prog_ord_prod_prodc_cantidad'] = $rsArchivoProducto['ven_arc_prod_cantidad'] ?? 0;

                        $tblVentaProgramacionOrdenProduccionProducto->insert($dataProgramacionOrdenProduccionProducto);

                        $programacion = (new Ventas_Fe_Wgt_ExcelGeneracionProgramacion())->render($programacion['ven_prog_id']);

                    }                        

                }

                $response = ['id' => $rsVentaOrdenProduccionProducto['ven_ord_prod_prodc__ven_ord_prod_id'], 'ordenProduccion' => $ordenProduccion];

                break;
            case TBL_VENTA_ORDEN_PRODUCCION_INDICACION:

                $rsVentaOrdenProduccionIndicacion = $this->table->getRow([$this->table->getTable()['id'] => $id]);

                $ordenProduccion = (new Ventas_Fe_Wgt_PdfGeneracionOrdenProduccion())->render($rsVentaOrdenProduccionIndicacion['ven_ord_prod_ind__ven_ord_prod_id']);

                $response = ['id' => $id, 'ordenProduccion' => $rsVentaOrdenProduccionIndicacion['ven_ord_prod_ind__ven_ord_prod_id']];

                break;
            case TBL_VENTA_ORDEN_PRODUCCION_COMENTARIO:

                $rsVentaOrdenProduccionComentario = $this->table->getRow([$this->table->getTable()['id'] => $id]);

                $ordenProduccion = (new Ventas_Fe_Wgt_PdfGeneracionOrdenProduccion())->render($rsVentaOrdenProduccionComentario['ven_ord_prod_com__ven_ord_prod_id']);

                $response = ['id' => $id, 'ordenProduccion' => $rsVentaOrdenProduccionComentario['ven_ord_prod_com__ven_ord_prod_id']];

                break;
            case TBL_VENTA_PROGRAMACION:

                $rsVentaProgramacion = $this->table->getRow([$this->table->getTable()['id'] => $id]);

                $accion = new stdClass();

                $this->selectTable('ProgramacionAccion', $accion);
                
                $accion->ven_prog_acc__ven_prog_id = $id;
                $accion->ven_prog_acc__edo_id = ESTADO_REGISTRADO;
                $accion->ven_prog_acc_json_data = json_encode([
                    'Fecha' => $rsVentaProgramacion['ven_prog_fecha'],
                    'Semana' => $rsVentaProgramacion['ven_prog_semana'],
                    'Fecha Inicio' => $rsVentaProgramacion['ven_prog_semana_inicio'],
                    'Fecha Final' => $rsVentaProgramacion['ven_prog_semana_final']
                ]);

                $this->table->insert((array)$accion);

                $programacion = (new Ventas_Fe_Wgt_ExcelGeneracionProgramacion())->render($id);

                $response = ['id' => $id, 'semana' => $rsVentaProgramacion['ven_prog_semana']];
              
                break;
            case TBL_VENTA_PROGRAMACION_ORDEN_PRODUCCION:

                $rsVentaProgramacionOrdenProduccion = $this->table->getRow([$this->table->getTable()['id'] => $id]);

                $accion = new stdClass();

                $this->selectTable('ProgramacionAccion', $accion);
                
                $accion->ven_prog_acc__ven_prog_id = $rsVentaProgramacionOrdenProduccion['ven_prog_ord_prod__ven_prog_id'];
                $accion->ven_prog_acc__ven_prog_ord_prod_id = $id;
                $accion->ven_prog_acc__edo_id = ESTADO_REGISTRADO;
                $accion->ven_prog_acc_json_data = json_encode([
                    'Contenedor' => $rsVentaProgramacionOrdenProduccion['ven_prog_ord_prod_contenedor'],
                    'Localidad Llenado' => $rsVentaProgramacionOrdenProduccion['ven_prog_ord_prod_llenado__loc_id']
                ]);

                $this->table->insert((array)$accion);

                $tblVentaOrdenProduccionProducto = new Ventas_Ds_VentaOrdenProduccionProducto();

                $rsVentaOrdenProduccionProducto = $tblVentaOrdenProduccionProducto->Listado([
                    'params' => $this->crearParamsKendo([
                        [ 'field' => 'ven_ord_prod_prodc__edo_id', 'operator' => 'neq', 'value' => ESTADO_ELIMINADO],
                        [ 'field' => 'ven_ord_prod_prodc__ven_ord_prod_id', 'operator' => 'eq', 'value' => $rsVentaProgramacionOrdenProduccion['ven_prog_ord_prod__ven_ord_prod_id']]
                    ]),
                    'joins' => [
                        'archivo_producto' => true,
                    ]
                ]);

                if($rsVentaOrdenProduccionProducto['total'] > 0){

                    $tblVentaProgramacionOrdenProduccionProducto = new Ventas_Ds_VentaProgramacionOrdenProduccionProducto();

                    foreach($rsVentaOrdenProduccionProducto['rs'] as $producto){

                        $dataProgramacionOrdenProduccionProducto = [];

                        $dataProgramacionOrdenProduccionProducto['ven_prog_ord_prod_prodc__ven_prog_ord_prod_id'] = $rsVentaProgramacionOrdenProduccion['ven_prog_ord_prod_id'];
                        $dataProgramacionOrdenProduccionProducto['ven_prog_ord_prod_prodc__ven_ord_prod_prodc_id'] = $producto['ven_ord_prod_prodc_id'];
                        $dataProgramacionOrdenProduccionProducto['ven_prog_ord_prod_prodc__ven_prod_id'] = $producto['ven_ord_prod_prodc__ven_prod_id'];
                        $dataProgramacionOrdenProduccionProducto['ven_prog_ord_prod_prodc_cantidad'] = $producto['ven_ord_prod_prodc_cantidad'] ?? $producto['ven_arc_prod_cantidad'] ?? 0;

                        $insert = $tblVentaProgramacionOrdenProduccionProducto->insert($dataProgramacionOrdenProduccionProducto);

                        if($insert){

                            $accion->ven_prog_acc__ven_prog_ord_prod_prodc_id = $insert;
                            $accion->ven_prog_acc_json_data = json_encode([
                                'Cantidad' => $dataProgramacionOrdenProduccionProducto['ven_prog_ord_prod_prodc_cantidad'],
                                'Divider' => '',
                                'Bulto' => ''
                            ]);

                            $this->table->insert((array)$accion);

                            
                        }

                    }
                }

                $programacion = (new Ventas_Fe_Wgt_ExcelGeneracionProgramacion())->render($rsVentaProgramacionOrdenProduccion['ven_prog_ord_prod__ven_prog_id']);

                $response = ['id' => $id, 'programacion' => $rsVentaProgramacionOrdenProduccion['ven_prog_ord_prod__ven_prog_id']];

                break;
            case TBL_VENTA_PROGRAMACION_ORDEN_PRODUCCION_PRODUCTO:

                $rsVentaProgramacionOrdenProduccionProducto = $this->table->Listado([
                    'id' => $id,
                    'joins' => [
                        'programacion_orden_produccion' => true
                    ]
                ])['rs'][0];
        
                $accion = new stdClass();

                $this->selectTable('ProgramacionAccion', $accion);
                
                $accion->ven_prog_acc__ven_prog_id = $rsVentaProgramacionOrdenProduccionProducto['ven_prog_ord_prod__ven_prog_id'];
                $accion->ven_prog_acc__ven_prog_ord_prod_id = $rsVentaProgramacionOrdenProduccionProducto['ven_prog_ord_prod_prodc__ven_prog_ord_prod_id'];
                $accion->ven_prog_acc__ven_prog_ord_prod_prodc_id = $id;
                $accion->ven_prog_acc__edo_id = ESTADO_REGISTRADO;
                $accion->ven_prog_acc_json_data = json_encode([
                    'Cantidad' => $rsVentaProgramacionOrdenProduccionProducto['ven_prog_ord_prod_prodc_cantidad'],
                    'Divider' => $rsVentaProgramacionOrdenProduccionProducto['ven_prog_ord_prod_prodc_divider'],
                    'Bulto' => $rsVentaProgramacionOrdenProduccionProducto['ven_prog_ord_prod_prodc_bulto']
                ]);

                $this->table->insert((array)$accion);

                $programacion = (new Ventas_Fe_Wgt_ExcelGeneracionProgramacion())->render($rsVentaProgramacionOrdenProduccionProducto['ven_prog_ord_prod__ven_prog_id']);

                $response =  ['id' => $id, 'programacionOrdenProduccion' => $rsVentaProgramacionOrdenProduccionProducto['ven_prog_ord_prod_prodc__ven_prog_ord_prod_id'], 'programacion' => $rsVentaProgramacionOrdenProduccionProducto['ven_prog_ord_prod__ven_prog_id']];

                break;
            default:
                $response = ['id', $id];
        }

        return $response;

    }

    /*    Aqui se codifica los procesos por actualizado realizado en cada tabla   */

    public function ProcesosDatosActualizados($id){

        switch($this->table->getTable()['name']){
            case TBL_VENTA_EMPRESA_FIRMA_IMAGEN:

                // $rsEmpresaFirma = $this->table->getRow([$this->table->getTable()['id'] => $id]);

                // $this->table->update([ 'ven_emp_firm_img_principal' => 0 ], ['conditions' => 'ven_emp_firm_img__ven_emp_id = ? and ven_emp_firm_img_id != ?', 'bind' => [$rsEmpresaFirma['ven_emp_firm_img__ven_emp_id'], $id]]);

                $response = [];

                break;
            case TBL_VENTA_EMPRESA_SELLO_IMAGEN:

                // $rsEmpresaSello = $this->table->getRow([$this->table->getTable()['id'] => $id]);

                // $this->table->update([ 'ven_emp_sell_img_principal' => 0 ], ['conditions' => 'ven_emp_sell_img__ven_emp_id = ? and ven_emp_sell_img_id != ?', 'bind' => [$rsEmpresaSello['ven_emp_sell_img__ven_emp_id'], $id]]);

                $response = [];

                break;
            case TBL_VENTA_ARCHIVO:

                $rsArchivo = $this->table->Listado([
                    'params' => $this->crearParamsKendo([
                        [ 'field' => 'ven_arc_id', 'operator' => 'eq', 'value' => $id]
                    ]),
                    'joins' => [
                        'orden_produccion' => true
                    ]
                ])['rs'][0];

                $archivo = (new Ventas_Fe_Wgt_PdfGeneracionArchivo())->render($rsArchivo['ven_arc_id']);

                if($rsArchivo['ven_ord_prod_id'] && $rsArchivo['ven_ord_prod__edo_id'] == ESTADO_REGISTRADO){

                    $ordenProduccion = (new Ventas_Fe_Wgt_PdfGeneracionOrdenProduccion())->render($rsArchivo['ven_ord_prod_id']);

                    $tblVentaProgramacion = new Ventas_Ds_VentaProgramacion();

                    $rsVentaProgramacion = $tblVentaProgramacion->Listado([
                        'params' => $this->crearParamsKendo([
                            [ 'field' => 'ven_prog_ord_prod__ven_ord_prod_id', 'operator' => 'eq', 'value' => $rsArchivo['ven_ord_prod_id']],
                            [ 'field' => 'ven_prog_ord_prod__edo_id', 'operator' => 'neq', 'value' => ESTADO_ELIMINADO ],
                            [ 'field' => 'ven_prog__edo_id', 'operator' => 'eq', 'value' => ESTADO_REGISTRADO ]
                        ]),
                        'joins' => [
                            'programacion_orden_produccion' => true
                        ]
                    ]);

                    if($rsVentaProgramacion['total'] > 0){

                        foreach($rsVentaProgramacion['rs'] as $programacion){

                            $programacion = (new Ventas_Fe_Wgt_ExcelGeneracionProgramacion())->render($programacion['ven_prog_id']);

                        }                        

                    }

                }

                $response = ['id' => $rsArchivo['ven_arc_id'], 'numero' => $rsArchivo['ven_arc_numero']];

                break;
            case TBL_VENTA_ARCHIVO_PRODUCTO:

                $rsArchivoProducto = $this->table->Listado([
                    'params' => $this->crearParamsKendo([
                        [ 'field' => 'ven_arc_prod_id', 'operator' => 'eq', 'value' => $id]
                    ]),
                    'joins' => [
                        'archivo' => true,
                        'orden_produccion' => true
                    ]
                ])['rs'][0];

                if($rsArchivoProducto['ven_ord_prod_id'] && $rsArchivoProducto['ven_ord_prod__edo_id'] == ESTADO_REGISTRADO){

                    $ordenProduccion = (new Ventas_Fe_Wgt_PdfGeneracionOrdenProduccion())->render($rsArchivoProducto['ven_ord_prod_id']);

                    $tblVentaProgramacion = new Ventas_Ds_VentaProgramacion();

                    $rsVentaProgramacion = $tblVentaProgramacion->Listado([
                        'params' => $this->crearParamsKendo([
                            [ 'field' => 'ven_prog_ord_prod__ven_ord_prod_id', 'operator' => 'eq', 'value' => $rsArchivoProducto['ven_ord_prod_id']],
                            [ 'field' => 'ven_prog_ord_prod__edo_id', 'operator' => 'neq', 'value' => ESTADO_ELIMINADO ],
                            [ 'field' => 'ven_prog__edo_id', 'operator' => 'eq', 'value' => ESTADO_REGISTRADO ]
                        ]),
                        'joins' => [
                            'programacion_orden_produccion' => true
                        ]
                    ]);

                    if($rsVentaProgramacion['total'] > 0){

                        $tblVentaProgramacionOrdenProduccionProducto = new Ventas_Ds_VentaProgramacionOrdenProduccionProducto();

                        foreach($rsVentaProgramacion['rs'] as $programacion){

                            $programacion = (new Ventas_Fe_Wgt_ExcelGeneracionProgramacion())->render($programacion['ven_prog_id']);

                        }                        

                    }

                }

                $archivo = (new Ventas_Fe_Wgt_PdfGeneracionArchivo())->render($rsArchivoProducto['ven_arc_prod__ven_arc_id']);

                $response = ['id' => $id, 'archivo' => $rsArchivoProducto['ven_arc_prod__ven_arc_id']];

                break;
            case TBL_VENTA_ARCHIVO_DOCUMENTO:
                
                $rsArchivoDocumento = $this->table->getRow([$this->table->getTable()['id'] => $id]);

                $archivo = (new Ventas_Fe_Wgt_PdfGeneracionArchivo())->render($rsArchivoDocumento['ven_arc_doc__ven_arc_id']);

                $response = ['id' => $id, 'archivo' => $rsArchivoDocumento['ven_arc_doc__ven_arc_id']];
                
                break;
            case TBL_VENTA_ARCHIVO_CONDICION_ADICIONAL:
                
                $rsArchivoCondicionAdicional = $this->table->getRow([$this->table->getTable()['id'] => $id]);

                $archivo = (new Ventas_Fe_Wgt_PdfGeneracionArchivo())->render($rsArchivoCondicionAdicional['ven_arc_cond_adc__ven_arc_id']);

                $response = ['id' => $id, 'archivo' => $rsArchivoCondicionAdicional['ven_arc_cond_adc__ven_arc_id']];

                break;
            case TBL_VENTA_ARCHIVO_CONDICION_ESPECIAL:

                $rsArchivoCondicionEspecial = $this->table->getRow([$this->table->getTable()['id'] => $id]);

                $archivo = (new Ventas_Fe_Wgt_PdfGeneracionArchivo())->render($rsArchivoCondicionEspecial['ven_arc_cond_esp__ven_arc_id']);

                $response = ['id' => $id, 'archivo' => $rsArchivoCondicionEspecial['ven_arc_cond_esp__ven_arc_id']];
                
                break;
            case TBL_VENTA_ORDEN_PRODUCCION:

                $rsVentaOrdenProduccion = $this->table->getRow([$this->table->getTable()['id'] => $id]);

                $ordenProduccion = (new Ventas_Fe_Wgt_PdfGeneracionOrdenProduccion())->render($rsVentaOrdenProduccion['ven_ord_prod_id']);

                $response = ['id' => $rsVentaOrdenProduccion['ven_ord_prod_id']];

                break;
            case TBL_VENTA_ORDEN_PRODUCCION_PRODUCTO:

                $rsVentaOrdenProduccionProducto = $this->table->Listado([
                    'params' => $this->crearParamsKendo([
                        [ 'field' => 'ven_ord_prod_prodc_id', 'operator' => 'eq', 'value' => $id]
                    ]),
                    'joins' => [
                        'orden_produccion' => true
                    ]
                ])['rs'][0];

                $ordenProduccion = (new Ventas_Fe_Wgt_PdfGeneracionOrdenProduccion())->render($rsVentaOrdenProduccionProducto['ven_ord_prod_id']);

                $tblVentaProgramacion = new Ventas_Ds_VentaProgramacion();

                $rsVentaProgramacion = $tblVentaProgramacion->Listado([
                    'params' => $this->crearParamsKendo([
                        [ 'field' => 'ven_prog_ord_prod__ven_ord_prod_id', 'operator' => 'eq', 'value' => $rsVentaOrdenProduccionProducto['ven_ord_prod_id']],
                        [ 'field' => 'ven_prog_ord_prod__edo_id', 'operator' => 'neq', 'value' => ESTADO_ELIMINADO ],
                        [ 'field' => 'ven_prog__edo_id', 'operator' => 'eq', 'value' => ESTADO_REGISTRADO ]
                    ]),
                    'joins' => [
                        'programacion_orden_produccion' => true
                    ]
                ]);

                if($rsVentaProgramacion['total'] > 0){

                    $tblVentaProgramacionOrdenProduccionProducto = new Ventas_Ds_VentaProgramacionOrdenProduccionProducto();

                    foreach($rsVentaProgramacion['rs'] as $programacion){

                        $programacion = (new Ventas_Fe_Wgt_ExcelGeneracionProgramacion())->render($programacion['ven_prog_id']);

                    }                        

                }

                $response = ['id' => $rsVentaOrdenProduccionProducto['ven_ord_prod_prodc__ven_ord_prod_id'], 'ordenProduccion' => $ordenProduccion];

                break;
            case TBL_VENTA_ORDEN_PRODUCCION_RESPONSABLE:
            case TBL_VENTA_ORDEN_PRODUCCION_INDICACION:
            case TBL_VENTA_ORDEN_PRODUCCION_COMENTARIO:

                $response = $this->ProcesosDatosRegistrados($id);

                break;
            case TBL_VENTA_PROGRAMACION:

                $rsVentaProgramacion = $this->table->getRow([$this->table->getTable()['id'] => $id]);

                $accion = new stdClass();

                $this->selectTable('ProgramacionAccion', $accion);

                $rsProgramacionAccion = $this->table->Listado([
                    'params' => $this->crearParamsKendo([
                        [ 'field' => 'ven_prog_acc__edo_id', 'operator' => 'neq', 'value' => ESTADO_ELIMINADO],
                        [ 'field' => 'ven_prog_acc__ven_prog_id', 'operator' => 'eq', 'value' => $id]
                    ])
                ]);

                $accion->ven_prog_acc__ven_prog_id = $id;
                $accion->ven_prog_acc__edo_id = ESTADO_ACTUALIZADO;
                $accion->ven_prog_acc__ven_prog_acc_id = $rsProgramacionAccion['rs'][0]['ven_prog_acc_id'];
                $accion->ven_prog_acc_json_data = json_encode([
                    'Fecha' => $rsVentaProgramacion['ven_prog_fecha'],
                    'Semana' => $rsVentaProgramacion['ven_prog_semana'],
                    'Fecha Inicio' => $rsVentaProgramacion['ven_prog_semana_inicio'],
                    'Fecha Final' => $rsVentaProgramacion['ven_prog_semana_final']
                ]);


                $this->table->insert((array)$accion);

                $programacion = (new Ventas_Fe_Wgt_ExcelGeneracionProgramacion())->render($id);

                $response = ['id' => $id, 'semana' => $rsVentaProgramacion['ven_prog_semana']];

                break;
            case TBL_VENTA_PROGRAMACION_ORDEN_PRODUCCION:

                $rsVentaProgramacionOrdenProduccion = $this->table->Listado([
                    'params' => $this->crearParamsKendo([
                        [ 'field' => 'ven_prog_ord_prod__edo_id', 'operator' => 'neq', 'value' => ESTADO_ELIMINADO],
                        [ 'field' => 'ven_prog_ord_prod_id', 'operator' => 'eq', 'value' => $id]
                    ])
                ])['rs'][0];

                $accion = new stdClass();

                $this->selectTable('ProgramacionAccion', $accion);
                
                $accion->ven_prog_acc__ven_prog_id = $rsVentaProgramacionOrdenProduccion['ven_prog_ord_prod__ven_prog_id'];
                $accion->ven_prog_acc__ven_prog_ord_prod_id = $id;
                $accion->ven_prog_acc__edo_id = ESTADO_ACTUALIZADO;
                $accion->ven_prog_acc_json_data = json_encode([
                    'Contenedor' => $rsVentaProgramacionOrdenProduccion['ven_prog_ord_prod_contenedor'],
                    'Localidad Llenado' => $rsVentaProgramacionOrdenProduccion['ven_prog_ord_prod_llenado__loc_id'],
                    'Peso Bruto' => $rsVentaProgramacionOrdenProduccion['ven_prog_ord_prod_peso_bruto'],
                    'Observacion Venta' => $rsVentaProgramacionOrdenProduccion['ven_prog_ord_prod_observacion_venta']
                ]);

                $this->table->insert((array)$accion);

                $programacion = (new Ventas_Fe_Wgt_ExcelGeneracionProgramacion())->render($rsVentaProgramacionOrdenProduccion['ven_prog_ord_prod__ven_prog_id']);

                $response =  ['id' => $id, 'programacion' => $rsVentaProgramacionOrdenProduccion['ven_prog_ord_prod__ven_prog_id']];

                break;
            case TBL_VENTA_PROGRAMACION_ORDEN_PRODUCCION_PRODUCTO:

                $rsVentaProgramacionOrdenProduccionProducto = $this->table->Listado([
                    'id' => $id,
                    'joins' => [
                        'programacion_orden_produccion' => true
                    ]
                ])['rs'][0];

                $accion = new stdClass();

                $this->selectTable('ProgramacionAccion', $accion);

                $accion->ven_prog_acc__ven_prog_id = $rsVentaProgramacionOrdenProduccionProducto['ven_prog_ord_prod__ven_prog_id'];
                $accion->ven_prog_acc__ven_prog_ord_prod_id = $rsVentaProgramacionOrdenProduccionProducto['ven_prog_ord_prod_prodc__ven_prog_ord_prod_id'];
                $accion->ven_prog_acc__ven_prog_ord_prod_prodc_id = $id;
                $accion->ven_prog_acc__edo_id = ESTADO_ACTUALIZADO;
                $accion->ven_prog_acc_json_data = json_encode([
                    'Cantidad' => $rsVentaProgramacionOrdenProduccionProducto['ven_prog_ord_prod_prodc_cantidad'],
                    'Divider' => $rsVentaProgramacionOrdenProduccionProducto['ven_prog_ord_prod_prodc_divider'],
                    'Bulto' => $rsVentaProgramacionOrdenProduccionProducto['ven_prog_ord_prod_prodc_bulto']
                ]);

                $this->table->insert((array)$accion);

                $programacion = (new Ventas_Fe_Wgt_ExcelGeneracionProgramacion())->render($rsVentaProgramacionOrdenProduccionProducto['ven_prog_ord_prod__ven_prog_id']);

                $response =  ['id' => $id, 'programacionOrdenProduccion' => $rsVentaProgramacionOrdenProduccionProducto['ven_prog_ord_prod_prodc__ven_prog_ord_prod_id'],  'programacion' => $rsVentaProgramacionOrdenProduccionProducto['ven_prog_ord_prod__ven_prog_id']];

                break;
            default:
                $response = ['id' => $id];
        }

        return $response;

    }

    /*    Aqui se codifica los procesos por eliminado realizado en cada tabla   */

    public function ProcesosDatosEliminados($datos) {
        switch($this->table->getTable()['name']) {
            case TBL_VENTA_ARCHIVO:

                $this->table->update(['ven_arc_numero' => NULL], ['conditions' => $this->table->getTable()['id'].' = ?', 'bind' => [$datos['ven_arc_id']]]);

                $tblVentaOrdenProduccion = new Ventas_Ds_VentaOrdenProduccion();

                $tblVentaOrdenProduccion->update(['ven_ord_prod_estado' => 'Eliminado', 'ven_ord_prod_numero' => NULL], ['conditions' => 'ven_ord_prod_numero'.' = ?', 'bind' => [$datos['ven_arc_numero']]]);

                $response = [];

                break;
            case TBL_VENTA_ARCHIVO_PRODUCTO:

                $archivo = (new Ventas_Fe_Wgt_PdfGeneracionArchivo())->render($datos['ven_arc_prod__ven_arc_id']);


                $response = ['archivo' => $archivo];

                break;
            case TBL_VENTA_ARCHIVO_DOCUMENTO:

                $archivo = (new Ventas_Fe_Wgt_PdfGeneracionArchivo())->render($datos['ven_arc_doc__ven_arc_id']);

                $response = ['archivo' => $archivo];

                break;
            case TBL_VENTA_ARCHIVO_CONDICION_ADICIONAL:

                $archivo = (new Ventas_Fe_Wgt_PdfGeneracionArchivo())->render($datos['ven_arc_cond_adc__ven_arc_id']);

                $response = ['archivo' => $archivo];
                break;
            case TBL_VENTA_ARCHIVO_CONDICION_ESPECIAL:

                $archivo = (new Ventas_Fe_Wgt_PdfGeneracionArchivo())->render($datos['ven_arc_cond_esp__ven_arc_id']);

                $response = ['archivo' => $archivo];
                break;
            case TBL_VENTA_ORDEN_PRODUCCION:

                $this->table->update(['ven_ord_prod_numero' => NULL], ['conditions' => $this->table->getTable()['id'].' = ?', 'bind' => [$datos['ven_ord_prod_id']]]);

                $response = [];

                break;
            case TBL_VENTA_ORDEN_PRODUCCION_RESPONSABLE:

                $ordenProduccion = (new Ventas_Fe_Wgt_PdfGeneracionOrdenProduccion())->render($datos['ven_ord_prod_resp__ven_ord_prod_id']);

                $response = ['ordenProduccion' => $ordenProduccion];

                break;
            case TBL_VENTA_ORDEN_PRODUCCION_PRODUCTO:

                $ordenProduccion = (new Ventas_Fe_Wgt_PdfGeneracionOrdenProduccion())->render($datos['ven_ord_prod_prodc__ven_ord_prod_id']);

                $response = ['ordenProduccion' => $ordenProduccion];

                break;
            case TBL_VENTA_ORDEN_PRODUCCION_INDICACION:

                $ordenProduccion = (new Ventas_Fe_Wgt_PdfGeneracionOrdenProduccion())->render($datos['ven_ord_prod_ind__ven_ord_prod_id']);

                $response = ['ordenProduccion' => $ordenProduccion];

                break;
            case TBL_VENTA_ORDEN_PRODUCCION_COMENTARIO:

                $ordenProduccion = (new Ventas_Fe_Wgt_PdfGeneracionOrdenProduccion())->render($datos['ven_ord_prod_com__ven_ord_prod_id']);

                $response = ['ordenProduccion' => $ordenProduccion];

                break;
            case TBL_VENTA_PROGRAMACION;

                $rsVentaProgramacion = $this->table->getRow([$this->table->getTable()['id'] => $datos['ven_prog_id']]);

                $tblVentaProgramacionAccion = new Ventas_Ds_VentaProgramacionAccion();

                $rsVentaProgramacionAccion = $tblVentaProgramacionAccion->Listado(['programacion' => $datos['ven_prog_id'], 'params' => $this->crearParamsKendo([ ['field' => 'ven_prog_acc__ven_prog_ord_prod_id', 'operator' => 'isempty'], ['field' => 'ven_prog_acc__ven_prog_ord_prod_prodc_id', 'operator' => 'isempty'] ]) ], []);

                $dataAccion = [
                    'ven_prog_acc__ven_prog_id' => $datos['ven_prog_id'],
                    'ven_prog_acc__prs_id' => $_SESSION[FE_USER_SESSION]['__persona']['prs_id'],
                    'ven_prog_acc__usu_id' => $_SESSION[FE_USER_SESSION]['usu_id'],
                    'ven_prog_acc__emp_id' => $_SESSION[FE_USER_SESSION]['__persona_empresa_entorno_trabajo']['emp_id'],
                    'ven_prog_acc__loc_id' => $_SESSION[FE_USER_SESSION]['__persona_empresa_organizacion_entorno_trabajo']['emo_loc_id'],
                    'ven_prog_acc__edo_id' => ESTADO_ELIMINADO,
                    'ven_prog_acc_json_data' => json_encode($rsVentaProgramacion)
                ];

                if($rsVentaProgramacionAccion['total'] > 0){

                    $dataAccion['ven_prog_acc__ven_prog_acc_id'] = $rsVentaProgramacionAccion['rs'][0]['ven_prog_acc_id'];

                }

                $tblVentaProgramacionAccion->insert($dataAccion);

                $tblVentaProgramacionOrdenProduccion = new Ventas_Ds_VentaProgramacionOrdenProduccion();

                $rsVentaProgramacionOrdenProduccion = $tblVentaProgramacionOrdenProduccion->getAllNuevo(['ven_prog_ord_prod__ven_prog_id =' => $datos['ven_prog_id'], 'ven_prog_ord_prod_estado !=' => 'Eliminado']);

                $tblVentaProgramacionOrdenProduccion->update(['ven_prog_ord_prod_estado' => 'Eliminado'], ['conditions' => 'ven_prog_ord_prod__ven_prog_id = ?', 'bind' => [$datos['ven_prog_id']]]);

                if(count($rsVentaProgramacionOrdenProduccion) > 0){

                    foreach($rsVentaProgramacionOrdenProduccion as $ordenProduccion){

                        $ordenProduccion['ven_prog_ord_prod_estado'] = 'Eliminado';

                        $rsVentaProgramacionOrdenProduccionAccion = $tblVentaProgramacionAccion->Listado(['programacion' => $datos['ven_prog_id'], 'programacionOrdenProduccion' => $ordenProduccion['ven_prog_ord_prod_id'] , 'params' => $this->crearParamsKendo([ ['field' => 'ven_prog_acc__ven_prog_ord_prod_prodc_id', 'operator' => 'isempty'] ]) ], []);

                        
                        $dataAccion = [
                            'ven_prog_acc__ven_prog_id' => $datos['ven_prog_id'],
                            'ven_prog_acc__ven_prog_ord_prod_id' => $ordenProduccion['ven_prog_ord_prod_id'],
                            'ven_prog_acc__prs_id' => $_SESSION[FE_USER_SESSION]['__persona']['prs_id'],
                            'ven_prog_acc__usu_id' => $_SESSION[FE_USER_SESSION]['usu_id'],
                            'ven_prog_acc__emp_id' => $_SESSION[FE_USER_SESSION]['__persona_empresa_entorno_trabajo']['emp_id'],
                            'ven_prog_acc__loc_id' => $_SESSION[FE_USER_SESSION]['__persona_empresa_organizacion_entorno_trabajo']['emo_loc_id'],
                            'ven_prog_acc__edo_id' => ESTADO_ELIMINADO,
                            'ven_prog_acc_json_data' => json_encode($ordenProduccion)
                        ];

                        if($rsVentaProgramacionOrdenProduccionAccion['total'] > 0){

                            $dataAccion['ven_prog_acc__ven_prog_acc_id'] = $rsVentaProgramacionOrdenProduccionAccion['rs'][0]['ven_prog_acc_id'];
        
                        }

                        $tblVentaProgramacionAccion->insert($dataAccion);

                        $tblVentaProgramacionOrdenProduccionProducto = new Ventas_Ds_VentaProgramacionOrdenProduccionProducto();

                        $rsVentaProgramacionOrdenProduccionProducto = $tblVentaProgramacionOrdenProduccionProducto->getAllNuevo(['ven_prog_ord_prod_prodc__ven_prog_ord_prod_id =' => $ordenProduccion['ven_prog_ord_prod_id'], 'ven_prog_ord_prod_prodc_estado !=' => 'Eliminado']);

                        $tblVentaProgramacionOrdenProduccionProducto->update(['ven_prog_ord_prod_prodc_estado' => 'Eliminado'], ['conditions' => 'ven_prog_ord_prod_prodc__ven_prog_ord_prod_id = ?', 'bind' => [$ordenProduccion['ven_prog_ord_prod_id']]]);

                        if(count($rsVentaProgramacionOrdenProduccionProducto) > 0){

                            foreach($rsVentaProgramacionOrdenProduccionProducto as $ordenProduccionProducto){

                                $ordenProduccionProducto['ven_prog_ord_prod_prodc_estado'] =  'Eliminado';

                                $rsVentaProgramacionOrdenProduccionProductoAccion = $tblVentaProgramacionAccion->Listado(['programacion' => $datos['ven_prog_id'], 'programacionOrdenProduccion' => $ordenProduccion['ven_prog_ord_prod_id'], 'programacionOrdenProduccionProducto' =>  $ordenProduccionProducto['ven_prog_ord_prod_prodc_id']], []);

                                $dataAccion = [
                                    'ven_prog_acc__ven_prog_id' => $datos['ven_prog_id'],
                                    'ven_prog_acc__ven_prog_ord_prod_id' => $ordenProduccion['ven_prog_ord_prod_id'],
                                    'ven_prog_acc__ven_prog_ord_prod_prodc_id' => $ordenProduccionProducto['ven_prog_ord_prod_prodc_id'],
                                    'ven_prog_acc__prs_id' => $_SESSION[FE_USER_SESSION]['__persona']['prs_id'],
                                    'ven_prog_acc__usu_id' => $_SESSION[FE_USER_SESSION]['usu_id'],
                                    'ven_prog_acc__emp_id' => $_SESSION[FE_USER_SESSION]['__persona_empresa_entorno_trabajo']['emp_id'],
                                    'ven_prog_acc__loc_id' => $_SESSION[FE_USER_SESSION]['__persona_empresa_organizacion_entorno_trabajo']['emo_loc_id'],
                                    'ven_prog_acc__edo_id' => ESTADO_ELIMINADO,
                                    'ven_prog_acc_json_data' => json_encode($ordenProduccionProducto)
                                ];

                                if($rsVentaProgramacionOrdenProduccionProductoAccion['total'] > 0){

                                    $dataAccion['ven_prog_acc__ven_prog_acc_id'] = $rsVentaProgramacionOrdenProduccionProductoAccion['rs'][0]['ven_prog_acc_id'];
                
                                }

                                $tblVentaProgramacionAccion->insert($dataAccion);

                            }

                        }
                    }

                }

                $response = [];
                
                break;
            case TBL_VENTA_PROGRAMACION_ORDEN_PRODUCCION:

                $rsVentaProgramacionOrdenProduccion = $this->table->getRow([$this->table->getTable()['id'] => $datos['ven_prog_ord_prod_id']]);

                $tblVentaProgramacionAccion = new Ventas_Ds_VentaProgramacionAccion();

                $rsVentaProgramacionAccion = $tblVentaProgramacionAccion->Listado(['programacion' => $datos['ven_prog_ord_prod__ven_prog_id'], 'programacionOrdenProduccion' => $datos['ven_prog_ord_prod_id'] , 'params' => $this->crearParamsKendo([ ['field' => 'ven_prog_acc__ven_prog_ord_prod_prodc_id', 'operator' => 'isempty'] ]) ], []);

                $dataAccion = [
                    'ven_prog_acc__ven_prog_id' => $datos['ven_prog_ord_prod__ven_prog_id'],
                    'ven_prog_acc__ven_prog_ord_prod_id' => $datos['ven_prog_ord_prod_id'],
                    'ven_prog_acc__prs_id' => $_SESSION[FE_USER_SESSION]['__persona']['prs_id'],
                    'ven_prog_acc__usu_id' => $_SESSION[FE_USER_SESSION]['usu_id'],
                    'ven_prog_acc__emp_id' => $_SESSION[FE_USER_SESSION]['__persona_empresa_entorno_trabajo']['emp_id'],
                    'ven_prog_acc__loc_id' => $_SESSION[FE_USER_SESSION]['__persona_empresa_organizacion_entorno_trabajo']['emo_loc_id'],
                    'ven_prog_acc__edo_id' => ESTADO_ELIMINADO,
                    'ven_prog_acc_json_data' => json_encode($rsVentaProgramacionOrdenProduccion)
                ];

                if($rsVentaProgramacionAccion['total'] > 0){

                    $dataAccion['ven_prog_acc__ven_prog_acc_id'] = $rsVentaProgramacionAccion['rs'][0]['ven_prog_acc_id'];

                }

                $tblVentaProgramacionAccion->insert($dataAccion);

                $tblVentaProgramacionOrdenProduccionProducto = new Ventas_Ds_VentaProgramacionOrdenProduccionProducto();

                $rsVentaProgramacionOrdenProduccionProducto = $tblVentaProgramacionOrdenProduccionProducto->getAllNuevo(['ven_prog_ord_prod_prodc__ven_prog_ord_prod_id =' => $datos['ven_prog_ord_prod_id'], 'ven_prog_ord_prod_prodc_estado !=' => 'Eliminado']);

                $tblVentaProgramacionOrdenProduccionProducto->update(['ven_prog_ord_prod_prodc_estado' => 'Eliminado'], ['conditions' => 'ven_prog_ord_prod_prodc__ven_prog_ord_prod_id = ?', 'bind' => [$datos['ven_prog_ord_prod_id']]]);

                if(count($rsVentaProgramacionOrdenProduccionProducto) > 0){

                    foreach($rsVentaProgramacionOrdenProduccionProducto as $ordenProduccionProducto){

                        $ordenProduccionProducto['ven_prog_ord_prod_prodc_estado'] = 'Eliminado';

                        $rsVentaProgramacionOrdenProduccionProductoAccion = $tblVentaProgramacionAccion->Listado(['programacion' => $datos['ven_prog_ord_prod__ven_prog_id'], 'programacionOrdenProduccion' => $datos['ven_prog_ord_prod_id'], 'programacionOrdenProduccionProducto' => $ordenProduccionProducto['ven_prog_ord_prod_prodc_id']], []);

                        $dataAccion = [
                            'ven_prog_acc__ven_prog_id' => $datos['ven_prog_ord_prod__ven_prog_id'],
                            'ven_prog_acc__ven_prog_ord_prod_id' => $datos['ven_prog_ord_prod_id'],
                            'ven_prog_acc__ven_prog_ord_prod_prodc_id' => $ordenProduccionProducto['ven_prog_ord_prod_prodc_id'],
                            'ven_prog_acc__prs_id' => $_SESSION[FE_USER_SESSION]['__persona']['prs_id'],
                            'ven_prog_acc__usu_id' => $_SESSION[FE_USER_SESSION]['usu_id'],
                            'ven_prog_acc__emp_id' => $_SESSION[FE_USER_SESSION]['__persona_empresa_entorno_trabajo']['emp_id'],
                            'ven_prog_acc__loc_id' => $_SESSION[FE_USER_SESSION]['__persona_empresa_organizacion_entorno_trabajo']['emo_loc_id'],
                            'ven_prog_acc__edo_id' => ESTADO_ELIMINADO,
                            'ven_prog_acc_json_data' => json_encode($ordenProduccionProducto)
                        ];

                        if($rsVentaProgramacionOrdenProduccionProductoAccion['total'] > 0){

                            $dataAccion['ven_prog_acc__ven_prog_acc_id'] = $rsVentaProgramacionOrdenProduccionProductoAccion['rs'][0]['ven_prog_acc_id'];
        
                        }

                        $tblVentaProgramacionAccion->insert($dataAccion);

                    }

                }

                $programacion = (new Ventas_Fe_Wgt_ExcelGeneracionProgramacion())->render($datos['ven_prog_ord_prod__ven_prog_id']);

                $response = ['programacion' => $datos['ven_prog_ord_prod__ven_prog_id']];

                break;
            default:
                $response = [];
                break;
        }

        return $response;
    }

    public function SincronizarArticuloStarsoft(){

        header('Content-Type: application/json');

        $idEmpresa = $_SESSION[FE_USER_SESSION]['__persona_empresa_entorno_trabajo']['emp_id'];
		$idAlmacen = $_SESSION[FE_USER_SESSION]['__persona_empresa_organizacion_entorno_trabajo']['emo_id'];

        unset($output);
		exec('php -f ' . DOC_ROOT . DS . 'crud' . DS . "crudSincronizarArticulo.php " . $_POST['codigo'] . " " . $idEmpresa . " " . $idAlmacen, $output, $status);

        $response = json_decode($output[1]);

        if($response->status == 1){
            
            echo json_encode(['status' => 1, 'error' => 'No se encontró el código.']);
            exit();
        }

        echo json_encode(['status' => 2, 'success' => 'Sincronización Completa.', 'codigo' => $_POST['codigo']]);
        exit();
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
            case TBL_VENTA_ARCHIVO:

                $rsArchivo = $this->table->Listado([
                    'params' => $this->crearParamsKendo([
                        [ 'field' => 'ven_arc_id', 'operator' => 'eq', 'value' => $id]
                    ]),
                    'joins' => [
                        'orden_produccion' => true
                    ]
                ])['rs'][0];

                switch($rsArchivo['ven_arc__edo_id']){
                    case ESTADO_REGISTRADO:

                        $archivo = (new Ventas_Fe_Wgt_PdfGeneracionArchivo())->render($rsArchivo['ven_arc_id']);

                        break;
                    case ESTADO_INGRESADO:
                        $tblArchivoVersion = new Ventas_Ds_VentaArchivoVersion();

                        $tblArchivoVersion->update(['ven_arc_v__edo_id' => $rsArchivo['ven_arc__edo_id']], ['conditions' => 'ven_arc_v__ven_arc_id = ? ORDER BY ven_arc_v_id DESC LIMIT 1', 'bind' => [$rsArchivo['ven_arc_id']]]);

                        break;
                    case ESTADO_ANULADO:
                    case ESTADO_FINALIZADO:
                        $tblArchivoVersion = new Ventas_Ds_VentaArchivoVersion();

                        $tblArchivoVersion->update(['ven_arc_v__edo_id' => $rsArchivo['ven_arc__edo_id']], ['conditions' => 'ven_arc_v__ven_arc_id = ? ORDER BY ven_arc_v_id DESC LIMIT 1', 'bind' => [$rsArchivo['ven_arc_id']]]);

                        if($rsArchivo['ven_ord_prod_id']){

                            $tblVentaOrdenProduccion = new Ventas_Ds_VentaOrdenProduccion();

                            $tblVentaOrdenProduccion->update(['ven_ord_prod__edo_id' => $rsArchivo['ven_arc__edo_id']], ['conditions' => 'ven_ord_prod_id = ?', 'bind' => [$rsArchivo['ven_ord_prod_id']]]);

                            $tblOrdenProduccionVersion = new Ventas_Ds_VentaOrdenProduccionVersion();

                            $tblOrdenProduccionVersion->update(['ven_ord_prod_v__edo_id' => $rsArchivo['ven_arc__edo_id']], ['conditions' => 'ven_ord_prod_v__ven_ord_prod_id = ? ORDER BY ven_ord_prod_v_id DESC LIMIT 1', 'bind' => [$rsArchivo['ven_ord_prod_id']]]);
        
                        }

                        break;
                }

                $tblArchivoProducto = new Ventas_Ds_VentaArchivoProducto();

                $tblArchivoProducto->update(['ven_arc_prod__edo_id' => $rsArchivo['ven_arc__edo_id']], ['conditions' => 'ven_arc_prod__ven_arc_id = ? AND ven_arc_prod__edo_id != ?', 'bind' => [$rsArchivo['ven_arc_id'], ESTADO_ELIMINADO]]);

                $tblArchivoDocumento = new Ventas_Ds_VentaArchivoDocumento();

                $tblArchivoDocumento->update(['ven_arc_doc__edo_id' => $rsArchivo['ven_arc__edo_id']], ['conditions' => 'ven_arc_doc__ven_arc_id = ? AND ven_arc_doc__edo_id != ?', 'bind' => [$rsArchivo['ven_arc_id'], ESTADO_ELIMINADO]]);

                $tblArchivoCondicionAdicional = new Ventas_Ds_VentaArchivoCondicionAdicional();

                $tblArchivoCondicionAdicional->update(['ven_arc_cond_adc__edo_id' => $rsArchivo['ven_arc__edo_id']], ['conditions' => 'ven_arc_cond_adc__ven_arc_id = ? AND ven_arc_cond_adc__edo_id != ?', 'bind' => [$rsArchivo['ven_arc_id'], ESTADO_ELIMINADO]]);

                $tblArchivoCondicionEspecial = new Ventas_Ds_VentaArchivoCondicionEspecial();

                $tblArchivoCondicionEspecial->update(['ven_arc_cond_esp__edo_id' => $rsArchivo['ven_arc__edo_id']], ['conditions' => 'ven_arc_cond_esp__ven_arc_id = ? AND ven_arc_cond_esp__edo_id != ?', 'bind' => [$rsArchivo['ven_arc_id'], ESTADO_ELIMINADO]]);

                break;
            case TBL_VENTA_ARCHIVO_PRODUCTO:

                $rsArchivoProducto = $this->table->Listado([
                    'params' => $this->crearParamsKendo([
                        [ 'field' => 'ven_arc_prod_id', 'operator' => 'eq', 'value' => $id]
                    ]),
                    'joins' => [
                        'archivo' => true,
                        'orden_produccion' => true
                    ]
                ])['rs'][0];

                switch($rsArchivoProducto['ven_arc_prod__edo_id']){
                    case ESTADO_ELIMINADO:

                        if($rsArchivoProducto['ven_ord_prod_id'] && $rsArchivoProducto['ven_ord_prod__edo_id'] == ESTADO_REGISTRADO){

                            $tblVentaOrdenProduccionProducto = new Ventas_Ds_VentaOrdenProduccionProducto();

                            $tblVentaOrdenProduccionProducto->update(['ven_ord_prod_prodc__edo_id' => ESTADO_ELIMINADO], ['conditions' => 'ven_ord_prod_prodc__ven_arc_prod_id = ?', 'bind' => [$rsArchivoProducto['ven_arc_prod_id']]]);

                            $ordenProduccion = (new Ventas_Fe_Wgt_PdfGeneracionOrdenProduccion())->render($rsArchivoProducto['ven_ord_prod_id']);
        
                        }

                        $archivo = (new Ventas_Fe_Wgt_PdfGeneracionArchivo())->render($rsArchivoProducto['ven_arc_id']);

                        break;
                }

                break;
            case TBL_VENTA_ARCHIVO_DOCUMENTO:

                $rsArchivoDocumento = $this->table->Listado([
                    'params' => $this->crearParamsKendo([
                        [ 'field' => 'ven_arc_doc_id', 'operator' => 'eq', 'value' => $id]
                    ])
                ])['rs'][0];

                switch($rsArchivoDocumento['ven_arc_doc__edo_id']){
                    case ESTADO_ELIMINADO:

                        $archivo = (new Ventas_Fe_Wgt_PdfGeneracionArchivo())->render($rsArchivoDocumento['ven_arc_doc__ven_arc_id']);

                        break;
                }

                break;
            case TBL_VENTA_ARCHIVO_CONDICION_ADICIONAL:

                $rsArchivoCondicionAdicional = $this->table->Listado([
                    'params' => $this->crearParamsKendo([
                        [ 'field' => 'ven_arc_cond_adc_id', 'operator' => 'eq', 'value' => $id]
                    ])
                ])['rs'][0];

                switch($rsArchivoCondicionAdicional['ven_arc_cond_adc__edo_id']){
                    case ESTADO_ELIMINADO:

                        $archivo = (new Ventas_Fe_Wgt_PdfGeneracionArchivo())->render($rsArchivoCondicionAdicional['ven_arc_cond_adc__ven_arc_id']);

                        break;
                }

                break;
            case TBL_VENTA_ARCHIVO_CONDICION_ESPECIAL:

                $rsArchivoCondicionEspecial = $this->table->Listado([
                    'params' => $this->crearParamsKendo([
                        [ 'field' => 'ven_arc_cond_esp_id', 'operator' => 'eq', 'value' => $id]
                    ])
                ])['rs'][0];

                switch($rsArchivoCondicionEspecial['ven_arc_cond_esp__edo_id']){
                    case ESTADO_ELIMINADO:

                        $archivo = (new Ventas_Fe_Wgt_PdfGeneracionArchivo())->render($rsArchivoCondicionEspecial['ven_arc_cond_esp__ven_arc_id']);

                        break;
                }

                break;
            case TBL_VENTA_ORDEN_PRODUCCION:
                $rsOrdenProduccion = $this->table->getRow([$this->table->getTable()['id'] => $id]);

                switch($rsOrdenProduccion['ven_ord_prod__edo_id']){
                    case ESTADO_REGISTRADO:

                        $ordenProduccion = (new Ventas_Fe_Wgt_PdfGeneracionOrdenProduccion())->render($rsOrdenProduccion['ven_ord_prod_id']);

                        break;
                    case ESTADO_INGRESADO:
                    case ESTADO_ANULADO:
                    case ESTADO_FINALIZADO:
                        $tblOrdenProduccionVersion = new Ventas_Ds_VentaOrdenProduccionVersion();

                        $tblOrdenProduccionVersion->update(['ven_ord_prod_v__edo_id' => $rsOrdenProduccion['ven_ord_prod__edo_id']], ['conditions' => 'ven_ord_prod_v__ven_ord_prod_id = ? ORDER BY ven_ord_prod_v_id DESC LIMIT 1', 'bind' => [$rsOrdenProduccion['ven_ord_prod_id']]]);

                        break;
                }

                $tblOrdenProduccionResponsable = new Ventas_Ds_VentaOrdenProduccionResponsable();

                $tblOrdenProduccionResponsable->update(['ven_ord_prod_resp__edo_id' => $rsOrdenProduccion['ven_ord_prod__edo_id']], ['conditions' => 'ven_ord_prod_resp__ven_ord_prod_id = ? AND ven_ord_prod_resp__edo_id != ?', 'bind' => [$rsOrdenProduccion['ven_ord_prod_id'], ESTADO_ELIMINADO]]);

                $tblOrdenProduccionProducto = new Ventas_Ds_VentaOrdenProduccionProducto();

                $tblOrdenProduccionProducto->update(['ven_ord_prod_prodc__edo_id' => $rsOrdenProduccion['ven_ord_prod__edo_id']], ['conditions' => 'ven_ord_prod_prodc__ven_ord_prod_id = ? AND ven_ord_prod_prodc__edo_id != ?', 'bind' => [$rsOrdenProduccion['ven_ord_prod_id'], ESTADO_ELIMINADO]]);

                $tblOrdenProduccionIndicacion = new Ventas_Ds_VentaOrdenProduccionIndicacion();

                $tblOrdenProduccionIndicacion->update(['ven_ord_prod_ind__edo_id' => $rsOrdenProduccion['ven_ord_prod__edo_id']], ['conditions' => 'ven_ord_prod_ind__ven_ord_prod_id = ? AND ven_ord_prod_ind__edo_id != ?', 'bind' => [$rsOrdenProduccion['ven_ord_prod_id'], ESTADO_ELIMINADO]]);

                $tblOrdenProduccionComentario = new Ventas_Ds_VentaOrdenProduccionComentario();

                $tblOrdenProduccionComentario->update(['ven_ord_prod_com__edo_id' => $rsOrdenProduccion['ven_ord_prod__edo_id']], ['conditions' => 'ven_ord_prod_com__ven_ord_prod_id = ? AND ven_ord_prod_com__edo_id != ?', 'bind' => [$rsOrdenProduccion['ven_ord_prod_id'], ESTADO_ELIMINADO]]);

                break;
            case TBL_VENTA_ORDEN_PRODUCCION_RESPONSABLE:
                
                $rsOrdenProduccionResponsable = $this->table->getRow([$this->table->getTable()['id'] => $id]);

                switch($rsOrdenProduccionResponsable['ven_ord_prod_resp__edo_id']){
                    case ESTADO_ELIMINADO:

                        $ordenProduccion = (new Ventas_Fe_Wgt_PdfGeneracionOrdenProduccion())->render($rsOrdenProduccionResponsable['ven_ord_prod_resp__ven_ord_prod_id']);

                        break;
                }

                break;
            case TBL_VENTA_ORDEN_PRODUCCION_PRODUCTO:

                $rsOrdenProduccionProducto = $this->table->getRow([$this->table->getTable()['id'] => $id]);

                switch($rsOrdenProduccionProducto['ven_ord_prod_prodc__edo_id']){
                    case ESTADO_ELIMINADO:

                        $ordenProduccion = (new Ventas_Fe_Wgt_PdfGeneracionOrdenProduccion())->render($rsOrdenProduccionProducto['ven_ord_prod_prodc__ven_ord_prod_id']);

                        break;
                }

                break;
            case TBL_VENTA_ORDEN_PRODUCCION_INDICACION:
            
                $rsOrdenProduccionIndicacion = $this->table->getRow([$this->table->getTable()['id'] => $id]);

                switch($rsOrdenProduccionIndicacion['ven_ord_prod_ind__edo_id']){
                    case ESTADO_ELIMINADO:

                        $ordenProduccion = (new Ventas_Fe_Wgt_PdfGeneracionOrdenProduccion())->render($rsOrdenProduccionIndicacion['ven_ord_prod_ind__ven_ord_prod_id']);

                        break;
                }

                break;
            case TBL_VENTA_ORDEN_PRODUCCION_COMENTARIO:
        
                $rsOrdenProduccionComentario = $this->table->getRow([$this->table->getTable()['id'] => $id]);

                switch($rsOrdenProduccionComentario['ven_ord_prod_com__edo_id']){
                    case ESTADO_ELIMINADO:

                        $ordenProduccion = (new Ventas_Fe_Wgt_PdfGeneracionOrdenProduccion())->render($rsOrdenProduccionComentario['ven_ord_prod_com__ven_ord_prod_id']);

                        break;
                }

                break;
            case TBL_VENTA_PROGRAMACION:

                $rsVentaProgramacion = $this->table->Listado([
                    'params' => $this->crearParamsKendo([
                        [ 'field' => 'ven_prog_id', 'operator' => 'eq', 'value' => $id]
                    ])
                ])['rs'][0];

                $accion = new stdClass();

                $this->selectTable('ProgramacionAccion', $accion);

                $accion->ven_prog_acc__ven_prog_id = $rsVentaProgramacion['ven_prog_id'];

                switch($rsVentaProgramacion['ven_prog__edo_id']){
                    case ESTADO_INGRESADO:
                    case ESTADO_ANULADO:
                    case ESTADO_FINALIZADO:
                    case ESTADO_ELIMINADO:
                        
                        $accion->ven_prog_acc__edo_id = $rsVentaProgramacion['ven_prog__edo_id'];
                        $accion->ven_prog_acc_json_data = json_encode([
                            'Estado' => $rsVentaProgramacion['edo_nombre'],
                        ]);

                        $this->table->insert((array)$accion);

                        $tblVentaProgramacionVersion = new Ventas_Ds_VentaProgramacionVersion();

                        $update = $tblVentaProgramacionVersion->update(['ven_prog_v__edo_id' => ESTADO_FINALIZADO], ['conditions' => 'ven_prog_v__ven_prog_id = ? and ven_prog_v__edo_id = ?', 'bind' => [$rsVentaProgramacion['ven_prog_id'], ESTADO_REGISTRADO]]);

                        break;
                }

                $tblVentaProgramacionOrdenProduccion = new Ventas_Ds_VentaProgramacionOrdenProduccion();

                $rsVentaProgramacionOrdenProduccion = $tblVentaProgramacionOrdenProduccion->getAllNuevo(['ven_prog_ord_prod__ven_prog_id =' => $rsVentaProgramacion['ven_prog_id'], 'ven_prog_ord_prod__edo_id !=' => ESTADO_ELIMINADO]);

                $tblVentaProgramacionOrdenProduccion->update(['ven_prog_ord_prod__edo_id' => $rsVentaProgramacion['ven_prog__edo_id']], ['conditions' => 'ven_prog_ord_prod__ven_prog_id = ? AND ven_prog_ord_prod__edo_id != ?', 'bind' => [$rsVentaProgramacion['ven_prog_id'], ESTADO_ELIMINADO]]);

                $tblVentaProgramacionOrdenProduccionProducto = new Ventas_Ds_VentaProgramacionOrdenProduccionProducto();

                foreach($rsVentaProgramacionOrdenProduccion as $ordenProduccion){

                    $tblVentaProgramacionOrdenProduccionProducto->update(['ven_prog_ord_prod_prodc__edo_id' => $rsVentaProgramacion['ven_prog__edo_id']], ['conditions' => 'ven_prog_ord_prod_prodc__ven_prog_ord_prod_id = ? AND ven_prog_ord_prod_prodc__edo_id != ?', 'bind' => [$ordenProduccion['ven_prog_ord_prod_id'], ESTADO_ELIMINADO]]);

                }

                break;
            case TBL_VENTA_PROGRAMACION_ORDEN_PRODUCCION:

                $rsVentaProgramacionOrdenProduccion = $this->table->Listado([
                    'params' => $this->crearParamsKendo([
                        [ 'field' => 'ven_prog_ord_prod_id', 'operator' => 'eq', 'value' => $id]
                    ])
                ])['rs'][0];

                $accion = new stdClass();

                $this->selectTable('ProgramacionAccion', $accion);
                
                $accion->ven_prog_acc__ven_prog_id = $rsVentaProgramacionOrdenProduccion['ven_prog_ord_prod__ven_prog_id'];
                $accion->ven_prog_acc__ven_prog_ord_prod_id = $id;

                switch($rsVentaProgramacionOrdenProduccion['ven_prog_ord_prod__edo_id']){
                    case ESTADO_ELIMINADO:
                        
                        $accion->ven_prog_acc__edo_id = $rsVentaProgramacionOrdenProduccion['ven_prog_ord_prod__edo_id'];
                        $accion->ven_prog_acc_json_data = json_encode([
                            'Estado' => $rsVentaProgramacionOrdenProduccion['edo_nombre'],
                        ]);

                        $this->table->insert((array)$accion);

                        break;
                }

                $tblVentaProgramacionOrdenProduccionProducto = new Ventas_Ds_VentaProgramacionOrdenProduccionProducto();

                $tblVentaProgramacionOrdenProduccionProducto->update(['ven_prog_ord_prod_prodc__edo_id' => $rsVentaProgramacionOrdenProduccion['ven_prog_ord_prod__edo_id']], ['conditions' => 'ven_prog_ord_prod_prodc__ven_prog_ord_prod_id = ? AND ven_prog_ord_prod_prodc__edo_id != ?', 'bind' => [$rsVentaProgramacionOrdenProduccion['ven_prog_ord_prod_id'], ESTADO_ELIMINADO]]);

                $programacion = (new Ventas_Fe_Wgt_ExcelGeneracionProgramacion())->render($rsVentaProgramacionOrdenProduccion['ven_prog_ord_prod__ven_prog_id']);

                $response =  ['id' => $id, 'programacion' => $rsVentaProgramacionOrdenProduccion['ven_prog_ord_prod__ven_prog_id']];

                break;
            case TBL_VENTA_PROGRAMACION_ORDEN_PRODUCCION_PRODUCTO:

                $rsVentaProgramacionOrdenProduccionProducto = $this->table->Listado([
                    'id' => $id,
                    'joins' => [
                        'programacion_orden_produccion' => true
                    ]
                ])['rs'][0];

                $accion = new stdClass();

                $this->selectTable('ProgramacionAccion', $accion);

                $accion->ven_prog_acc__ven_prog_id = $rsVentaProgramacionOrdenProduccionProducto['ven_prog_ord_prod__ven_prog_id'];
                $accion->ven_prog_acc__ven_prog_ord_prod_id = $rsVentaProgramacionOrdenProduccionProducto['ven_prog_ord_prod_id'];
                $accion->ven_prog_acc__ven_prog_ord_prod_prodc_id = $id;

                switch($rsVentaProgramacionOrdenProduccionProducto['ven_prog_ord_prod_prodc__edo_id']){
                    case ESTADO_ELIMINADO:
                        
                        $accion->ven_prog_acc__edo_id = $rsVentaProgramacionOrdenProduccionProducto['ven_prog_ord_prod_prodc__edo_id'];
                        $accion->ven_prog_acc_json_data = json_encode([
                            'Estado' => $rsVentaProgramacionOrdenProduccionProducto['edo_nombre'],
                        ]);

                        $this->table->insert((array)$accion);

                        break;
                }

                $programacion = (new Ventas_Fe_Wgt_ExcelGeneracionProgramacion())->render($rsVentaProgramacionOrdenProduccionProducto['ven_prog_ord_prod__ven_prog_id']);

                $response = ['programacion' => $rsVentaProgramacionOrdenProduccionProducto['ven_prog_ord_prod__ven_prog_id']];

                break;
            default:
                
                break;
        }

        return $response;

    }

    //-------------------------------------------------------------------------------------------------------------------//

    public function IngresarProgramacion(){
        header('Content-Type: application/json');

        $this->selectTable('Programacion', []);

        $id = $this->table->getTable()['id'];

        $update = $this->table->update(['ven_prog_estado' => 'Ingresado'], ['conditions' => $id.' = ?', 'bind' => [$_POST['id']]]);

        if(!$update){

            echo json_encode(['status' => 1, 'error' => 'Hubo un error al ingresar el archivo.']);
            exit();

        }

        $rsVentaProgramacion = $this->table->getRow([$this->table->getTable()['id'] => $_POST['id']]);

        $tblVentaProgramacionAccion = new Ventas_Ds_VentaProgramacionAccion();
        $rsVentaProgramacionAccion = $tblVentaProgramacionAccion->Listado(['programacion' => $_POST['id'], 'params' => $this->crearParamsKendo([ ['field' => 'ven_prog_acc__ven_prog_ord_prod_id', 'operator' => 'isempty'], ['field' => 'ven_prog_acc__ven_prog_ord_prod_prodc_id', 'operator' => 'isempty'] ]) ], []);

        $dataAccion = [
            'ven_prog_acc__ven_prog_id' => $_POST['id'],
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

        $tblVentaProgramacionVersion = new Ventas_Ds_VentaProgramacionVersion();

        $tblVentaProgramacionVersion->update(['ven_prog_v_estado' => 'Finalizado'], ['conditions' => 'ven_prog_v__ven_prog_id = ? and ven_prog_v_estado = ?', 'bind' => [$_POST['id'], 'Registrado']]);

        echo json_encode(['status' => 2, 'success' => 'Ingreso Realizado']);
        exit();
    }

    public function revisarProgramacion(){
        header('Content-Type: application/json');

        $this->selectTable('Programacion', []);

        $id = $this->table->getTable()['id'];

        $update = $this->table->update(['ven_prog_estado' => 'Revisado'], ['conditions' => $id.' = ?', 'bind' => [$_POST['id']]]);

        if(!$update){

            echo json_encode(['status' => 1, 'error' => 'Hubo un error al ingresar el archivo.']);
            exit();

        }

        $rsVentaProgramacion = $this->table->getRow([$this->table->getTable()['id'] => $_POST['id']]);

        $tblVentaProgramacionAccion = new Ventas_Ds_VentaProgramacionAccion();
        $rsVentaProgramacionAccion = $tblVentaProgramacionAccion->Listado(['programacion' => $_POST['id'], 'params' => $this->crearParamsKendo([ ['field' => 'ven_prog_acc__ven_prog_ord_prod_id', 'operator' => 'isempty'], ['field' => 'ven_prog_acc__ven_prog_ord_prod_prodc_id', 'operator' => 'isempty'] ]) ], []);

        $dataAccion = [
            'ven_prog_acc__ven_prog_id' => $_POST['id'],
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

        $programacion = (new Ventas_Fe_Wgt_ExcelGeneracionProgramacion())->render($_POST['id']);

        echo json_encode(['status' => 2, 'success' => 'Nueva Versión Generada', 'programacion' => $programacion]);
        exit();
    }

    public function anularProgramacion(){
        header('Content-Type: application/json');

        $this->selectTable('Programacion', []);

        $id = $this->table->getTable()['id'];

        $update = $this->table->update(['ven_prog_estado' => 'Anulado'], ['conditions' => $id.' = ?', 'bind' => [$_POST['id']]]);

        if(!$update){

            echo json_encode(['status' => 1, 'error' => 'Hubo un error al ingresar el archivo.']);
            exit();

        }

        $rsVentaProgramacion = $this->table->getRow([$this->table->getTable()['id'] => $_POST['id']]);

        $tblVentaProgramacionAccion = new Ventas_Ds_VentaProgramacionAccion();
        $rsVentaProgramacionAccion = $tblVentaProgramacionAccion->Listado(['programacion' => $_POST['id'], 'params' => $this->crearParamsKendo([ ['field' => 'ven_prog_acc__ven_prog_ord_prod_id', 'operator' => 'isempty'], ['field' => 'ven_prog_acc__ven_prog_ord_prod_prodc_id', 'operator' => 'isempty'] ]) ], []);

        $dataAccion = [
            'ven_prog_acc__ven_prog_id' => $_POST['id'],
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

        echo json_encode(['status' => 2, 'success' => 'Programación Anulada']);
        exit();
    }

    public function finalizarProgramacion(){
        header('Content-Type: application/json');

        $this->selectTable('Programacion', []);

        $id = $this->table->getTable()['id'];

        $update = $this->table->update(['ven_prog_estado' => 'Finalizado'], ['conditions' => $id.' = ?', 'bind' => [$_POST['id']]]);

        if(!$update){

            echo json_encode(['status' => 1, 'error' => 'Hubo un error al ingresar el archivo.']);
            exit();

        }

        $rsVentaProgramacion = $this->table->getRow([$this->table->getTable()['id'] => $_POST['id']]);

        $tblVentaProgramacionAccion = new Ventas_Ds_VentaProgramacionAccion();
        $rsVentaProgramacionAccion = $tblVentaProgramacionAccion->Listado(['programacion' => $_POST['id'], 'params' => $this->crearParamsKendo([ ['field' => 'ven_prog_acc__ven_prog_ord_prod_id', 'operator' => 'isempty'], ['field' => 'ven_prog_acc__ven_prog_ord_prod_prodc_id', 'operator' => 'isempty'] ]) ], []);

        $dataAccion = [
            'ven_prog_acc__ven_prog_id' => $_POST['id'],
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

        echo json_encode(['status' => 2, 'success' => 'Programación Finalizada']);
        exit();
    }

    public function IngresarRegistro(){
        header('Content-Type: application/json');

        $this->selectTable($_POST['table'], []);

        $id = $this->table->getTable()['id'];

        $update = $this->table->update([$this->table->getTable()['estado'] => 'Ingresado'], ['conditions' => $id.' = ?', 'bind' => [$_POST['id']]]);

        if(!$update){

            echo json_encode(['status' => 1, 'error' => 'Hubo un error al ingresar el registro.']);
            exit();

        }

        echo json_encode(['status' => 2, 'success' => 'Registro Ingresado']);
        exit();
    }

    public function anularRegistro(){
        header('Content-Type: application/json');

        $this->selectTable($_POST['table'], []);

        $id = $this->table->getTable()['id'];

        $update = $this->table->update([$this->table->getTable()['estado'] => 'Anulado'], ['conditions' => $id.' = ?', 'bind' => [$_POST['id']]]);

        if(!$update){

            echo json_encode(['status' => 1, 'error' => 'Hubo un error al anular el registro.']);
            exit();

        }

        echo json_encode(['status' => 2, 'success' => 'Registro Anulado']);
        exit();
    }

    public function finalizarRegistro(){
        header('Content-Type: application/json');

        $this->selectTable($_POST['table'], []);

        $id = $this->table->getTable()['id'];

        $update = $this->table->update([$this->table->getTable()['estado'] => 'Finalizado'], ['conditions' => $id.' = ?', 'bind' => [$_POST['id']]]);

        if(!$update){

            echo json_encode(['status' => 1, 'error' => 'Hubo un error al finalizar el registro.']);
            exit();

        }

        echo json_encode(['status' => 2, 'success' => 'Registro Finalizado']);
        exit();
    }  

    /* Aqui es la función para mostrar los archivos generados guardados en (DATA_DIR . DS . ventas) */

    public function PointPdfViewer(){

        $listaPlantillas = [
            'Contrato' => [
                'Español' => 'contrato_español.pdf',
                'Ingles'  => 'contrato_ingles.pdf'
            ],
            'Proforma' => [
                'Español' => 'proforma_español.pdf',
                'Ingles'  => 'proforma_ingles.pdf'
            ],
            'OrdenProduccion' => [
                'Español' => 'orden_produccion_español.pdf',
                'Ingles'  => 'orden_produccion_ingles.pdf'
            ],
            'Harina'    => [
                'Español' => 'harina_español.pdf',
                'Ingles'  => 'harina_ingles.pdf'
            ]
        ];

        $file_path = null;

        if (isset($_GET['tipo'], $_GET['idioma']) && isset($listaPlantillas[$_GET['tipo']][$_GET['idioma']])) {
            $file_name = $listaPlantillas[$_GET['tipo']][$_GET['idioma']];
            $file_path = DATA_DIR . DS . 'ventas' . DS . 'default' . DS . $file_name;
        }

        if (isset($_GET['directorio'])) {
            $file_path = DATA_DIR . DS . $_GET['directorio'];
        }

        if (isset($_GET['Archivo'])) {
            $tblArchivoVersion = new Ventas_Ds_VentaArchivoVersion();

            $rsArchivoVersion = $tblArchivoVersion->Listado(['archivo' => $_GET['Archivo']], [])['rs'][0];

            if ($rsArchivoVersion) {
                $file_path = DATA_DIR . DS . $rsArchivoVersion['ven_arc_v_directorio'];
            }
        }

        if (isset($_GET['ArchivoVersion'])) {
            $tblArchivoVersion = new Ventas_Ds_VentaArchivoVersion();
            $rsArchivoVersion = $tblArchivoVersion->getRowNuevo(['ven_arc_v_id =' => $_GET['ArchivoVersion']]);

            if ($rsArchivoVersion) {
                $file_path = DATA_DIR . DS . $rsArchivoVersion['ven_arc_v_directorio'];
            }
        }

        if (isset($_GET['OrdenProduccion'])) {
            $tblVentaOrdenProduccionVersion = new Ventas_Ds_VentaOrdenProduccionVersion();

            $rsVentaOrdenProduccionVersion = $tblVentaOrdenProduccionVersion->Listado(['ordenProduccion' => $_GET['OrdenProduccion']], [])['rs'][0];

            if ($rsVentaOrdenProduccionVersion) {
                $file_path = DATA_DIR . DS . $rsVentaOrdenProduccionVersion['ven_ord_prod_v_directorio'];
            }
        }

        if (isset($_GET['OrdenProduccionVersion'])) {
            $tblVentaOrdenProduccionVersion = new Ventas_Ds_VentaOrdenProduccionVersion();

            $rsVentaOrdenProduccionVersion = $tblVentaOrdenProduccionVersion->getRowNuevo(['ven_ord_prod_v_id =' => $_GET['OrdenProduccionVersion']]);

            if ($rsVentaOrdenProduccionVersion) {
                $file_path = DATA_DIR . DS . $rsVentaOrdenProduccionVersion['ven_ord_prod_v_directorio'];
            }
        }

        if ($file_path && file_exists($file_path)) {
            header('Content-Type: application/pdf');
            header('Content-Disposition: inline; filename="' . basename($file_path) . '"');
            header('Content-Length: ' . filesize($file_path));
            readfile($file_path);
            exit();
        } else {
            http_response_code(404);
            echo "Archivo no encontrado.";
        }
    }

    public function PointExcelViewer(){

        $file_path = null;

        if (isset($_GET['Programacion'])) {
            $tblVentaProgramacionVersion = new Ventas_Ds_VentaProgramacionVersion();

            $rsVentaProgramacionVersion = $tblVentaProgramacionVersion->Listado(['programacion' => $_GET['Programacion']])['rs'][0];

            if ($rsVentaProgramacionVersion) {
                $file_path = DATA_DIR . DS . $rsVentaProgramacionVersion['ven_prog_v_directorio'];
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

    public function DescargarPdf(){

        if($_POST['idFile'] && $_POST['idFile'] == ''){

            exit();

        }

        $this->selectTable($_POST['table'], []); // Archivo | OrdenProduccion | ArchivoVersion | OrdenProduccionVersion
 
        if($this->table->getTable()['name'] == TBL_VENTA_ARCHIVO){ 

            $tblVentaArchivoVersion = new Ventas_Ds_VentaArchivoVersion();
            $rsDatos = $tblVentaArchivoVersion->Listado(['archivo' => $_POST['idFile']], [])['rs'][0];

            $file = DATA_DIR . DS . $rsDatos['ven_arc_v_directorio'];

        }

        if($this->table->getTable()['name'] == TBL_VENTA_ARCHIVO_VERSION){ 

            $rsDatos = $this->table->Listado(['id' => $_POST['idFile']], [])['rs'][0];

            $file = DATA_DIR . DS . $rsDatos['ven_arc_v_directorio'];
        }

        if($this->table->getTable()['name'] == TBL_VENTA_ORDEN_PRODUCCION){ 

            $tblVentaOrdenProduccionVersion = new Ventas_Ds_VentaOrdenProduccionVersion();
            $rsDatos = $tblVentaOrdenProduccionVersion->Listado(['ordenProduccion' => $_POST['idFile']], [])['rs'][0];

            $file = DATA_DIR . DS . $rsDatos['ven_ord_prod_v_directorio'];

        }

        if($this->table->getTable()['name'] == TBL_VENTA_ORDEN_PRODUCCION_VERSION){ 

            $rsDatos = $this->table->Listado(['id' => $_POST['idFile']], [])['rs'][0];

            $file = DATA_DIR . DS . $rsDatos['ven_ord_prod_v_directorio'];
        }

        header('Content-Description: File Transfer');
        header('Content-Type: application/octet-stream');
        header('Content-Disposition: attachment; filename="'.$_POST['nameFile'].'"');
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
            
        exit();
        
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