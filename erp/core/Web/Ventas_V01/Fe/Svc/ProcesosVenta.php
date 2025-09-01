<?php

use Illuminate\Support\Facades\Date;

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
            'ProgramacionAccion' => new Ventas_Ds_VentaProgramacionAccion()
        ];

        if (array_key_exists($table, $listTable)) {
            $this->table = $listTable[$table];
        } else {
            echo json_encode(['status' => 1, 'error' => 'Table no reconocida: ' . $table]);
            exit();
        }

        if ($table === 'Archivo') {

            if (isset($datos->ven_arc_fecha_archivo)) {
                $datos->ven_arc_fecha_archivo = ((new DateTime(preg_replace('/ \(.*\)$/', '', $datos->ven_arc_fecha_archivo)))->setTimezone(new DateTimeZone('America/Lima')))->format('Y-m-d');
            }

            if (isset($datos->ven_arc_fecha_envio)) {
                $datos->ven_arc_fecha_envio = ((new DateTime(preg_replace('/ \(.*\)$/', '', $datos->ven_arc_fecha_envio)))->setTimezone(new DateTimeZone('America/Lima')))->format('Y-m-d');
            }

            if (isset($datos->ven_arc_inicial_vendedor)) {
                $datos->ven_arc_inicial_vendedor = (bool) $datos->ven_arc_inicial_vendedor;
            }

            if (isset($datos->ven_arc__ven_dir_id) && $datos->ven_arc__ven_dir_id == '') {
                $datos->ven_arc__ven_dir_id = null;
            }

            if (isset($datos->ven_arc__ven_epq_id) && $datos->ven_arc__ven_epq_id == '') {
                $datos->ven_arc__ven_epq_id = null;
            }

            $datos->ven_arc__emp_id = $_SESSION[FE_USER_SESSION]['__persona_empresa_entorno_trabajo']['emp_id'];
            $datos->ven_arc__loc_id = $_SESSION[FE_USER_SESSION]['__persona_empresa_organizacion_entorno_trabajo']['emo_loc_id'];
            $datos->ven_arc__usu_id = $_SESSION[FE_USER_SESSION]['usu_id'];

        }

        if ($table === 'ArchivoProducto') {

            if (isset($datos->ven_arc_prod_descripcion)) {
                $datos->ven_arc_prod_descripcion = preg_replace('/<[^\/>][^>]*>\s*<\/[^>]+>/', '', html_entity_decode($datos->ven_arc_prod_descripcion ));
            }

            if (isset($datos->ven_arc_prod_unir)) {
                $datos->ven_arc_prod_unir = (bool) $datos->ven_arc_prod_unir;
            }

        }

        if ($table === 'OrdenProduccion') {

            if (isset($datos->ven_ord_prod_fecha)) {
                $datos->ven_ord_prod_fecha = ((new DateTime(preg_replace('/ \(.*\)$/', '', $datos->ven_ord_prod_fecha)))->setTimezone(new DateTimeZone('America/Lima')))->format('Y-m-d');
            }

            if (isset($datos->ven_ord_prod_fecha_embarque)) {
                $datos->ven_ord_prod_fecha_embarque = ((new DateTime(preg_replace('/ \(.*\)$/', '', $datos->ven_ord_prod_fecha_embarque)))->setTimezone(new DateTimeZone('America/Lima')))->format('Y-m-d');
            }

            $datos->ven_ord_prod__emp_id = $_SESSION[FE_USER_SESSION]['__persona_empresa_entorno_trabajo']['emp_id'];
            $datos->ven_ord_prod__loc_id = $_SESSION[FE_USER_SESSION]['__persona_empresa_organizacion_entorno_trabajo']['emo_loc_id'];
            $datos->ven_ord_prod__usu_id = $_SESSION[FE_USER_SESSION]['usu_id'];

        }

        if ($table === 'OrdenProduccionProducto') {

            if (isset($datos->ven_ord_prod_prodc_descripcion)) {
                $datos->ven_ord_prod_prodc_descripcion = preg_replace('/<[^\/>][^>]*>\s*<\/[^>]+>/', '', html_entity_decode($datos->ven_ord_prod_prodc_descripcion ));
            }

            if (isset($datos->ven_ord_prod_prodc_unir)) {
                $datos->ven_ord_prod_prodc_unir = (bool) $datos->ven_ord_prod_prodc_unir;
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
                $datos->ven_prog_fecha = ((new DateTime(preg_replace('/ \(.*\)$/', '', $datos->ven_prog_fecha)))->setTimezone(new DateTimeZone('America/Lima')))->format('Y-m-d');
            }

            $datos->ven_prog__emp_id = $_SESSION[FE_USER_SESSION]['__persona_empresa_entorno_trabajo']['emp_id'];
            $datos->ven_prog__loc_id = $_SESSION[FE_USER_SESSION]['__persona_empresa_organizacion_entorno_trabajo']['emo_loc_id'];
            $datos->ven_prog__usu_id = $_SESSION[FE_USER_SESSION]['usu_id'];

            if(isset($datos->ven_prog_semana)){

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
                $semana = intval($diferenciaDias / 7) + 2;

                // Calcular el primer y último día de la semana
                $inicioSemana = (clone $primerMiercoles)->modify("+" . (($semana - 1) * 7) . " days");
                $finSemana = (clone $inicioSemana)->modify("+6 days"); // Martes siguiente

                // Guardar la información en el objeto
                $datos->ven_prog_semana = $semana;
                $datos->ven_prog_semana_inicio = $inicioSemana->format("Y-m-d");
                $datos->ven_prog_semana_final = $finSemana->format("Y-m-d");

            }

        }

        if($table === 'ProgramacionOrdenProduccion'){

        
            // $datos->ven_prog_ord_prod__emp_id = $_SESSION[FE_USER_SESSION]['__persona_empresa_entorno_trabajo']['emp_id'];
            // $datos->ven_prog_ord_prod__loc_id = $_SESSION[FE_USER_SESSION]['__persona_empresa_organizacion_entorno_trabajo']['emo_loc_id'];
            // $datos->ven_prog_ord_prod__usu_id = $_SESSION[FE_USER_SESSION]['usu_id'];

        }

        // if($table === 'ProgramacionOrdenProduccionProducto'){

        //     $datos->ven_prog_ord_prod_prodc_excel = intval($datos->ven_prog_ord_prod_prodc_excel);
        // }

    }

    /*     Funciones generica registro de datos para cualquier tabla que se encuentra en la funcion selectTable()   */

    public function RegistroDatos(){

        header('Content-Type: application/json');

        $datos = json_decode($_POST['datos']);

        $this->selectTable($_POST['table'], $datos);

        $id = $this->table->getTable()['id'];

        try{

            if($datos->$id != ""){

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

        $rsDatos = $this->table->Listado($_POST, '');

        if(!$rsDatos){
            
            echo json_encode(['status' => 1, 'error' => 'No se encontro el registro.']);
            exit();
        }

        echo json_encode(['status' => 2, 'success' => 'Registro encontrado', 'datos'.$_POST['table'] => $rsDatos['rs'][0]]);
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

                $rsProgramacionOrdenProduccion = $this->table->getAllNuevo(['ven_prog_ord_prod__ven_ord_prod_id =' => $datos->ven_prog_ord_prod__ven_ord_prod_id, 'ven_prog_ord_prod_estado !=' => 'Eliminado'],['ContenedoresProgramados' => 'IFNULL(SUM(ven_prog_ord_prod_contenedor), 0)'])[0];

                if($rsProgramacionOrdenProduccion['ContenedoresProgramados'] >= $datos->ven_prog_ord_prod_contenedor){

                    echo json_encode(['status' => 1, 'error' => 'No es posible programar más contenedores. La cantidad total permitida ya ha sido alcanzada.']);
                    exit();

                }

                $result = $datos->ven_prog_ord_prod_contenedor - $rsProgramacionOrdenProduccion['ContenedoresProgramados'];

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

                $tblVentaOrdenProduccion = new Ventas_Ds_VentaOrdenProduccion();

                $rsVentaOrdenProduccion = $tblVentaOrdenProduccion->Listado(['id' => $datos->ven_prog_ord_prod__ven_ord_prod_id], [])['rs'][0]; // total contenedor

                $rsVentaProgramacionOrdenProduccion = $this->table->getAllNuevo(['ven_prog_ord_prod__ven_ord_prod_id =' => $datos->ven_prog_ord_prod__ven_ord_prod_id, 'ven_prog_ord_prod_id != ' => $datos->ven_prog_ord_prod_id,  'ven_prog_ord_prod_estado !=' => 'Eliminado'],['ContenedoresProgramados' => 'IFNULL(SUM(ven_prog_ord_prod_contenedor), 0)'])[0];

                // suma programados excepto la programacion a editar

                if($rsVentaProgramacionOrdenProduccion['ContenedoresProgramados'] >= $rsVentaOrdenProduccion['ven_arc_contenedor'] ){ // validar si la suma es mayor o igual al total

                    echo json_encode(['status' => 1, 'error' => 'Error de Registro', 'details' => 'No es posible programar más contenedores. La cantidad total permitida ya ha sido alcanzada.']);
                    exit();

                }

                $Disponible = $rsVentaOrdenProduccion['ven_arc_contenedor'] - $rsVentaProgramacionOrdenProduccion['ContenedoresProgramados'];

                if($datos->ven_prog_ord_prod_contenedor > $Disponible){ // validar si el contenedor ingresado esta dentro del limite disponible

                    echo json_encode(['status' => 1, 'error' => 'Error de Registro', 'details' => 'No es posible programar. Cantidad disponible para programar es: ' . $Disponible]);
                    exit();

                }

                break;
            case TBL_VENTA_PROGRAMACION_ORDEN_PRODUCCION_PRODUCTO:

                $tblVentaOrdenProduccionProducto = new Ventas_Ds_VentaOrdenProduccionProducto();

                $rsVentaOrdenProduccionProducto = $tblVentaOrdenProduccionProducto->Listado(['id' => $datos->ven_prog_ord_prod_prodc__ven_ord_prod_prodc_id], [])['rs'][0]; // total cantidad producto

                $rsVentaProgramacionOrdenProduccionProducto =  $this->table->getAllNuevo(
                    [ // Condiciones
                        'ven_prog_ord_prod_prodc_id !=' => $datos->ven_prog_ord_prod_prodc_id,
                        'ven_prog_ord_prod_prodc__ven_ord_prod_prodc_id =' => $datos->ven_prog_ord_prod_prodc__ven_ord_prod_prodc_id,  // Que tenga el id del producto
                        'ven_prog_ord_prod_prodc_excel =' => 1, // que este considerado en el excel de la programacion
                        'ven_prog_ord_prod_prodc_estado !=' => 'Eliminado' // Que no este eliminado
                    ],
                    [ // seleccion
                        'CantidadProgramada' => 'IFNULL(SUM(ven_prog_ord_prod_prodc_cantidad), 0)'
                    ])[0];
                
                
                if($rsVentaProgramacionOrdenProduccionProducto['CantidadProgramada'] >= $rsVentaOrdenProduccionProducto['ven_ord_prod_prodc_cantidad']){ // validar si la suma programada es igual o superior a la cantidad total del producto

                    echo json_encode(['status' => 1, 'error' => 'Error de Registro', 'details' => 'No es posible programar. La cantidad total permitida del producto ya ha sido alcanzada.']);
                    exit();

                }

                //se resta la cantidad programada a la cantidad total del producto, para obtener la cantidad disponible
                $Disponible = floatval($rsVentaOrdenProduccionProducto['ven_ord_prod_prodc_cantidad']) - floatval($rsVentaProgramacionOrdenProduccionProducto['CantidadProgramada']);

                if($datos->ven_prog_ord_prod_prodc_cantidad > $Disponible){ // validar si el contenedor ingresado esta dentro del limite disponible

                    echo json_encode(['status' => 1, 'error' => 'Error de Registro', 'details' => 'No es posible programar. Cantidad disponible para programar es: ' . $Disponible]);
                    exit();

                }


                break;
            default:
                break;
        }

        return $datos;
    }

    /*    Aqui se codifica los procesos por registro realizado en cada tabla   */

    public function ProcesosDatosRegistrados($id){

        switch($this->table->getTable()['name']){
            case TBL_VENTA_EMPRESA_FIRMA_IMAGEN:

                $rsEmpresaFirma = $this->table->getRow([$this->table->getTable()['id'] => $id]);

                if(file_exists(DATA_DIR . DS . 'tmp'. DS . $rsEmpresaFirma['ven_emp_firm_img_temp'].'.'.$rsEmpresaFirma['ven_emp_firm_img_extension'])){

                    $now = new DateTime();

                    $newDirectorio ='ventas' . DS . 'empresa' . DS . 'firma' . DS . 'firma_emp_' . $rsEmpresaFirma['ven_emp_firm_img__ven_emp_id'].'_img_'. $rsEmpresaFirma['ven_emp_firm_img_id']. '__'. $now->format('YmdHis') . '.' . $rsEmpresaFirma['ven_emp_firm_img_extension'];

                    @rename(DATA_DIR . DS . 'tmp' . DS . $rsEmpresaFirma['ven_emp_firm_img_temp'].'.'.$rsEmpresaFirma['ven_emp_firm_img_extension'], DATA_DIR . DS . $newDirectorio);

                    $this->table->update(['ven_emp_firm_img_temp' => str_replace('/', '-', $newDirectorio)], ['conditions' => $this->table->getTable()['id'].' = ?', 'bind' => [$id]]);

                }

                $response = ['empresa' => $rsEmpresaFirma['ven_emp_firm_img__ven_emp_id']];

                break;

            case TBL_VENTA_EMPRESA_SELLO_IMAGEN:

                $rsEmpresaSello = $this->table->getRow([$this->table->getTable()['id'] => $id]);

                if(file_exists(DATA_DIR.DS.'tmp'.DS. $rsEmpresaSello['ven_emp_sell_img_temp'].'.'.$rsEmpresaSello['ven_emp_sell_img_extension'])){

                    $now = new DateTime();

                    $newDirectorio = 'ventas' . DS . 'empresa' . DS . 'sello' . DS . 'sello_emp_' . $rsEmpresaSello['ven_emp_sell_img__ven_emp_id'].'_img_'. $rsEmpresaSello['ven_emp_sell_img_id']. '__'. $now->format('YmdHis') . '.' . $rsEmpresaSello['ven_emp_sell_img_extension'];

                    @rename(DATA_DIR . DS . 'tmp' . DS . $rsEmpresaSello['ven_emp_sell_img_temp'].'.'.$rsEmpresaSello['ven_emp_sell_img_extension'], DATA_DIR . DS . $newDirectorio);

                    $this->table->update(['ven_emp_sell_img_temp' => str_replace('/', '-', $newDirectorio)], ['conditions' => $this->table->getTable()['id'].' = ?', 'bind' => [$id]]);

                }

                $response = ['empresa' => $rsEmpresaSello['ven_emp_sell_img__ven_emp_id']];

                break;
            case TBL_VENTA_ARCHIVO:

                $rsArchivo = $this->table->getRow([$this->table->getTable()['id'] => $id]);

                if(!$rsArchivo['ven_arc_correlativo']){

                    $rsArchivo['ven_arc_correlativo'] = ($this->table->UltimoCorrelativo($rsArchivo['ven_arc__emp_id'], $rsArchivo['ven_arc_id'])['ven_arc_correlativo'] ?? 0) + 1;

                }   
                
                $now = new DateTime($rsArchivo['ven_arc_fecha_created_']);

                $rsArchivo['ven_arc_numero'] = $now->format('ym').(($rsArchivo['ven_arc_inicial_vendedor']) ? mb_substr(trim($rsArchivo['ven_arc_vendedor_nombre']), 0, 1, 'UTF-8') : '').str_pad($rsArchivo['ven_arc_correlativo'], 4, '0', STR_PAD_LEFT).'-'.$rsArchivo['ven_arc_contenedor'];

                $this->table->update(['ven_arc_numero' => $rsArchivo['ven_arc_numero'], 'ven_arc_correlativo' => $rsArchivo['ven_arc_correlativo']], ['conditions' => $this->table->getTable()['id'].' = ?', 'bind' => [$id]]);

                $archivo = (new Ventas_Fe_Wgt_PdfGeneracionArchivo())->render($id);

                $response = ['id' => $id, 'numero' => $rsArchivo['ven_arc_numero'], 'archivo' => $archivo, 'fileName' => $rsArchivo['ven_arc_numero'].'-'.$rsArchivo['ven_arc_comprador_nombre']];

                break;
            case TBL_VENTA_ARCHIVO_PRODUCTO:

                $rsArchivoProducto = $this->table->getRow([$this->table->getTable()['id'] => $id]);

                $archivo = (new Ventas_Fe_Wgt_PdfGeneracionArchivo())->render($rsArchivoProducto['ven_arc_prod__ven_arc_id']);

                $response = ['id' => $rsArchivoProducto['ven_arc_prod__ven_arc_id'], 'archivo' => $archivo];

                break;
            case TBL_VENTA_ARCHIVO_DOCUMENTO:

                $rsArchivoDocumento = $this->table->getRow([$this->table->getTable()['id'] => $id]);

                $archivo = (new Ventas_Fe_Wgt_PdfGeneracionArchivo())->render($rsArchivoDocumento['ven_arc_doc__ven_arc_id']);

                $response = ['id' => $rsArchivoDocumento['ven_arc_doc__ven_arc_id'], 'archivo' => $archivo];

                break;
            case TBL_VENTA_ARCHIVO_CONDICION_ADICIONAL:

                $rsArchivoCondicionAdicional = $this->table->getRow([$this->table->getTable()['id'] => $id]);

                $archivo = (new Ventas_Fe_Wgt_PdfGeneracionArchivo())->render($rsArchivoCondicionAdicional['ven_arc_cond_adc__ven_arc_id']);

                $response = ['id' => $rsArchivoCondicionAdicional['ven_arc_cond_adc__ven_arc_id'], 'archivo' => $archivo];

                break;
            case TBL_VENTA_ARCHIVO_CONDICION_ESPECIAL:

                $rsArchivoCondicionEspecial = $this->table->getRow([$this->table->getTable()['id'] => $id]);

                $archivo = (new Ventas_Fe_Wgt_PdfGeneracionArchivo())->render($rsArchivoCondicionEspecial['ven_arc_cond_esp__ven_arc_id']);

                $response = ['id' => $rsArchivoCondicionEspecial['ven_arc_cond_esp__ven_arc_id'], 'archivo' => $archivo];
                
                break;
            case TBL_VENTA_ORDEN_PRODUCCION:

                $rsVentaOrdenProduccion = $this->table->getRow([$this->table->getTable()['id'] => $id]);

                $tblVentaArchivoProducto = new Ventas_Ds_VentaArchivoProducto();
                $rsVentaArchivoProducto = $tblVentaArchivoProducto->Listado(['archivo' => $rsVentaOrdenProduccion['ven_ord_prod__ven_arc_id']], []);

                if($rsVentaArchivoProducto['total'] > 0){
                    
                    $tblVentaOrdenProduccionProducto = new Ventas_Ds_VentaOrdenProduccionProducto();

                    foreach($rsVentaArchivoProducto['rs'] as $producto){

                        $tblVentaOrdenProduccionProducto->insert([
                            'ven_ord_prod_prodc__ven_ord_prod_id'	=> $rsVentaOrdenProduccion['ven_ord_prod_id'],
                            'ven_ord_prod_prodc__ven_arc_prod_id'   => $producto['ven_arc_prod_id'],
                            'ven_ord_prod_prodc__ven_prod_id'		=> $producto['ven_arc_prod__ven_prod_id'],
                            'ven_ord_prod_prodc_titulo'				=> $producto['ven_prod_titulo_op'],
                            'ven_ord_prod_prodc_codigo'             => $producto['art_codigo'],
                            'ven_ord_prod_prodc_unidad'				=> $producto['ven_prod_codigo_op'],
                            'ven_ord_prod_prodc_cantidad'			=> $producto['ven_arc_prod_cantidad'],
                            'ven_ord_prod_prodc_unidad_cantidad'	=> $producto['ven_arc_prod_unidad_cantidad'],
                            'ven_ord_prod_prodc_detalle_cantidad'	=> $producto['ven_arc_prod_detalle_cantidad'],
                            'ven_ord_prod_prodc_descripcion'		=> $producto['ven_prod_descripcion_op'].(($producto['ven_arc_prod_ruma']) ? '<br><br><strong>Ruma:</strong>'.$producto['ven_arc_prod_ruma'] : ''),
                            'ven_ord_prod_prodc_unir'               => $producto['ven_arc_prod_unir'],
                        ]);

                    }
                }

                $ordenProduccion = (new Ventas_Fe_Wgt_PdfGeneracionOrdenProduccion())->render($id);

                $response = ['id' => $rsVentaOrdenProduccion['ven_ord_prod_id'], 'archivo' => $rsVentaOrdenProduccion['ven_ord_prod__ven_arc_id'], 'ordenProduccion' => $ordenProduccion];

                break;
            case TBL_VENTA_ORDEN_PRODUCCION_RESPONSABLE:

                $rsVentaOrdenProduccionResponsable = $this->table->getRow([$this->table->getTable()['id'] => $id]);

                $ordenProduccion = (new Ventas_Fe_Wgt_PdfGeneracionOrdenProduccion())->render($rsVentaOrdenProduccionResponsable['ven_ord_prod_resp__ven_ord_prod_id']);

                $response = ['id' => $rsVentaOrdenProduccionResponsable['ven_ord_prod_resp__ven_ord_prod_id'], 'ordenProduccion' => $ordenProduccion];

                break;
            case TBL_VENTA_ORDEN_PRODUCCION_PRODUCTO:

                $rsVentaOrdenProduccionProducto = $this->table->getRow([$this->table->getTable()['id'] => $id]);

                $ordenProduccion = (new Ventas_Fe_Wgt_PdfGeneracionOrdenProduccion())->render($rsVentaOrdenProduccionProducto['ven_ord_prod_prodc__ven_ord_prod_id']);

                $response = ['id' => $rsVentaOrdenProduccionProducto['ven_ord_prod_prodc__ven_ord_prod_id'], 'ordenProduccion' => $ordenProduccion];

                break;
            case TBL_VENTA_ORDEN_PRODUCCION_INDICACION:

                $rsVentaOrdenProduccionIndicacion = $this->table->getRow([$this->table->getTable()['id'] => $id]);

                $ordenProduccion = (new Ventas_Fe_Wgt_PdfGeneracionOrdenProduccion())->render($rsVentaOrdenProduccionIndicacion['ven_ord_prod_ind__ven_ord_prod_id']);

                $response = ['id' => $rsVentaOrdenProduccionIndicacion['ven_ord_prod_ind__ven_ord_prod_id'], 'ordenProduccion' => $ordenProduccion];

                break;
            case TBL_VENTA_ORDEN_PRODUCCION_COMENTARIO:

                $rsVentaOrdenProduccionComentario = $this->table->getRow([$this->table->getTable()['id'] => $id]);

                $ordenProduccion = (new Ventas_Fe_Wgt_PdfGeneracionOrdenProduccion())->render($rsVentaOrdenProduccionComentario['ven_ord_prod_com__ven_ord_prod_id']);

                $response = ['id' => $rsVentaOrdenProduccionComentario['ven_ord_prod_com__ven_ord_prod_id'], 'ordenProduccion' => $ordenProduccion];

                break;
            case TBL_VENTA_PROGRAMACION:

                $rsVentaProgramacion = $this->table->getRow([$this->table->getTable()['id'] => $id]);

                // $tblVentaOrdenProduccion = new Ventas_Ds_VentaOrdenProduccion();
                // $rsVentaOrdenProduccion = $tblVentaOrdenProduccion->getRow(['ven_ord_prod_numero' => $rsVentaProgramacion['ven_prog_numero']]);

                // $tblVentaOrdenProduccionProducto = new Ventas_Ds_VentaOrdenProduccionProducto();

                // $rsVentaOrdenProduccionProducto = $tblVentaOrdenProduccionProducto->getAllNuevo(['ven_ord_prod_prodc__ven_ord_prod_id = ' => $rsVentaOrdenProduccion['ven_ord_prod_id']]);

                // if(count($rsVentaOrdenProduccionProducto) > 0){

				// 	$tblVentaProgramacionProducto = new Ventas_Ds_VentaProgramacionProducto();

				// 	foreach($rsVentaOrdenProduccionProducto as $producto){

				// 		$tblVentaProgramacionProducto->insert([
				// 			'ven_prog_prod__ven_prog_id'    => $id,
				// 			'ven_prog_prod_nombre'			=> $producto['ven_ord_prod_prodc_titulo'],
                //             'ven_prog_prod_codigo'          => $producto['ven_ord_prod_prodc_codigo'],
				// 			'ven_prog_prod_peso_neto'       => $producto['ven_ord_prod_prodc_cantidad']
				// 		]);

				// 	}

				// }

                $programacion = (new Ventas_Fe_Wgt_ExcelGeneracionProgramacion())->render($id);
                

                $response = ['id' => $id, 'programacion' => $programacion, 'semana' => $rsVentaProgramacion['ven_prog_semana']];

                break;
            case TBL_VENTA_PROGRAMACION_ORDEN_PRODUCCION:

                $rsVentaProgramacionOrdenProduccion = $this->table->getRow([$this->table->getTable()['id'] => $id]);

                $tblVentaOrdenProduccionProducto = new Ventas_Ds_VentaOrdenProduccionProducto();

                $rsVentaOrdenProduccionProducto = $tblVentaOrdenProduccionProducto->Listado(['ordenProduccion' => $rsVentaProgramacionOrdenProduccion['ven_prog_ord_prod__ven_ord_prod_id']], []);

                if($rsVentaOrdenProduccionProducto['total'] > 0){

                    $tblVentaProgramacionOrdenProduccionProducto = new Ventas_Ds_VentaProgramacionOrdenProduccionProducto();

                    foreach($rsVentaOrdenProduccionProducto['rs'] as $producto){

                        $dataProgramacionOrdenProduccionProducto = [];

                        $rsVentaProgramacionOrdenProduccionProducto = $tblVentaProgramacionOrdenProduccionProducto->getAllNuevo(
                            [ // Condiciones
                                'ven_prog_ord_prod_prodc__ven_ord_prod_prodc_id =' => $producto['ven_ord_prod_prodc_id'],  // Que tenga el id del producto
                                'ven_prog_ord_prod_prodc_excel =' => 1, // que este considerado en el excel de la programacion
                                'ven_prog_ord_prod_prodc_estado !=' => 'Eliminado' // Que no este eliminado
                            ],
                            [ // seleccion
                                'CantidadProgramada' => 'IFNULL(SUM(ven_prog_ord_prod_prodc_cantidad), 0)'
                            ])[0];

                        if($rsVentaProgramacionOrdenProduccionProducto['CantidadProgramada'] >= $producto['ven_ord_prod_prodc_cantidad']){ // validar si la suma programada es igual o superior a la cantidad total del producto

                            // se agrega el excel a 0 para que no se considere en la programacion;
                            //$dataProgramacionOrdenProduccionProducto['ven_prog_ord_prod_prodc_excel'] = 0;
                            $dataProgramacionOrdenProduccionProducto['ven_prog_ord_prod_prodc_cantidad'] = 0;
        
                        }else{

                            //se resta la cantidad programada a la cantidad total del producto, para obtener la cantidad disponible
                            $dataProgramacionOrdenProduccionProducto['ven_prog_ord_prod_prodc_cantidad'] = floatval($producto['ven_ord_prod_prodc_cantidad']) - floatval($rsVentaProgramacionOrdenProduccionProducto['CantidadProgramada']);

                        }

                        $dataProgramacionOrdenProduccionProducto['ven_prog_ord_prod_prodc__ven_prog_ord_prod_id'] = $rsVentaProgramacionOrdenProduccion['ven_prog_ord_prod_id'];
                        $dataProgramacionOrdenProduccionProducto['ven_prog_ord_prod_prodc__ven_ord_prod_prodc_id'] = $producto['ven_ord_prod_prodc_id'];

                        $tblVentaProgramacionOrdenProduccionProducto->insert($dataProgramacionOrdenProduccionProducto);

                    }
                }

                $programacion = (new Ventas_Fe_Wgt_ExcelGeneracionProgramacion())->render($rsVentaProgramacionOrdenProduccion['ven_prog_ord_prod__ven_prog_id']);

                $response = ['id' => $id, 'contenedor' => $rsVentaProgramacionOrdenProduccion['ven_prog_ord_prod_contenedor'], 'programacion' => $programacion];

                break;
            case TBL_VENTA_PROGRAMACION_ORDEN_PRODUCCION_PRODUCTO:

                //$rsVentaProgramacionOrdenProgramacionProducto = $this->table->getRow([$this->table->getTable()['id'] => $id]);

                //$programacion = (new Ventas_Fe_Wgt_ExcelGeneracionProgramacion())->render($rsVentaProgramacionOrdenProgramacionProducto['ven_prog_prod__ven_prog_id']);

                //$response = ['programacion' => $rsVentaProgramacionOrdenProgramacionProducto['ven_prog_prod__ven_prog_id']];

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

                $rsEmpresaFirma = $this->table->getRow([$this->table->getTable()['id'] => $id]);

                $this->table->update([ 'ven_emp_firm_img_principal' => 0 ], ['conditions' => 'ven_emp_firm_img__ven_emp_id = ? and ven_emp_firm_img_id != ?', 'bind' => [$rsEmpresaFirma['ven_emp_firm_img__ven_emp_id'], $id]]);

                $response = [];

                break;
            case TBL_VENTA_EMPRESA_SELLO_IMAGEN:

                $rsEmpresaSello = $this->table->getRow([$this->table->getTable()['id'] => $id]);

                $this->table->update([ 'ven_emp_sell_img_principal' => 0 ], ['conditions' => 'ven_emp_sell_img__ven_emp_id = ? and ven_emp_sell_img_id != ?', 'bind' => [$rsEmpresaSello['ven_emp_sell_img__ven_emp_id'], $id]]);

                $response = [];

                break;
            case TBL_VENTA_ARCHIVO:

                $rsArchivo = $this->table->getRow([$this->table->getTable()['id'] => $id]);

                if($rsArchivo['ven_arc_numero']){

                    $response = $this->ProcesosDatosRegistrados($id);

                }else{

                    $archivo = (new Ventas_Fe_Wgt_PdfGeneracionArchivo())->render($id);

                    $response = ['id' => $id, 'archivo' => $archivo, 'fileName' => $rsArchivo['ven_arc_numero'].'-'.$rsArchivo['ven_arc_comprador_nombre']];

                }

                break;
            case TBL_VENTA_ARCHIVO_PRODUCTO:

                $rsArchivoProducto = $this->table->getRow([$this->table->getTable()['id'] => $id]);

                $response = $this->ProcesosDatosRegistrados($id);

                break;
            case TBL_VENTA_ARCHIVO_DOCUMENTO:
            case TBL_VENTA_ARCHIVO_CONDICION_ADICIONAL:
            case TBL_VENTA_ARCHIVO_CONDICION_ESPECIAL:
            case TBL_VENTA_ORDEN_PRODUCCION_RESPONSABLE:
            case TBL_VENTA_ORDEN_PRODUCCION_PRODUCTO:
            case TBL_VENTA_ORDEN_PRODUCCION_INDICACION:
            case TBL_VENTA_ORDEN_PRODUCCION_COMENTARIO:

                $response = $this->ProcesosDatosRegistrados($id);

                break;
            case TBL_VENTA_ORDEN_PRODUCCION:

                $ordenProduccion = (new Ventas_Fe_Wgt_PdfGeneracionOrdenProduccion())->render($id);

                $response = ['id' => $id, 'ordenProduccion' => $ordenProduccion];

                break;
            case TBL_VENTA_PROGRAMACION:

                $rsVentaProgramacion = $this->table->getRow([$this->table->getTable()['id'] => $id]);

                $programacion = (new Ventas_Fe_Wgt_ExcelGeneracionProgramacion())->render($id);

                $response = ['id' => $id, 'programacion' => $programacion, 'semana' => $rsVentaProgramacion['ven_prog_semana']];

                break;
            case TBL_VENTA_PROGRAMACION_ORDEN_PRODUCCION:

                $rsVentaProgramacionOrdenProduccion= $this->table->Listado(['id' => $id],[])['rs'][0];

                $programacion = (new Ventas_Fe_Wgt_ExcelGeneracionProgramacion())->render($rsVentaProgramacionOrdenProduccion['ven_prog_ord_prod__ven_prog_id']);

                $response =  ['id' => $id, 'programacion' => $rsVentaProgramacionOrdenProduccion['ven_prog_ord_prod__ven_prog_id'], 'ordenProduccion' => $rsVentaProgramacionOrdenProduccion['ven_prog_ord_prod__ven_ord_prod_id'], 'contenedor' => $rsVentaProgramacionOrdenProduccion['ven_prog_ord_prod_contenedor']];

                break;
            case TBL_VENTA_PROGRAMACION_ORDEN_PRODUCCION_PRODUCTO:

                $rsVentaProgramacionOrdenProduccionProducto = $this->table->Listado(['id' => $id],[])['rs'][0];

                $tblVentaProgramacionOrdenProduccion = new Ventas_Ds_VentaProgramacionOrdenProduccion();

                $rsVentaProgramacionOrdenProduccion = $tblVentaProgramacionOrdenProduccion->getRow(['ven_prog_ord_prod_id' => $rsVentaProgramacionOrdenProduccionProducto['ven_prog_ord_prod_prodc__ven_prog_ord_prod_id'] ]);

                $programacion = (new Ventas_Fe_Wgt_ExcelGeneracionProgramacion())->render($rsVentaProgramacionOrdenProduccion['ven_prog_ord_prod__ven_prog_id']);

                $response =  ['id' => $id,  'programacion' => $rsVentaProgramacionOrdenProduccion['ven_prog_ord_prod__ven_prog_id']];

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

                $tblVentaProgramacionOrdenProduccion = new Ventas_Ds_VentaProgramacionOrdenProduccion();

                $rsVentaProgramacionOrdenProduccion = $tblVentaProgramacionOrdenProduccion->getAll(['ven_prog_ord_prod__ven_prog_id' => $datos['ven_prog_id']]);

                $tblVentaProgramacionOrdenProduccion->update(['ven_prog_ord_prod_estado' => 'Eliminado'], ['conditions' => 'ven_prog_ord_prod__ven_prog_id = ?', 'bind' => [$datos['ven_prog_id']]]);

                if(count($rsVentaProgramacionOrdenProduccion) > 0){

                    foreach($rsVentaProgramacionOrdenProduccion as $programacion){

                        $tblVentaProgramacionOrdenProduccionProducto = new Ventas_Ds_VentaProgramacionOrdenProduccionProducto();

                        $tblVentaProgramacionOrdenProduccionProducto->update(['ven_prog_ord_prod_prodc_estado' => 'Eliminado'], ['conditions' => 'ven_prog_ord_prod_prodc__ven_prog_ord_prod_id = ?', 'bind' => [$programacion['ven_prog_ord_prod_id']]]);

                    }

                }

                $response = [];
                
                break;
            case TBL_VENTA_PROGRAMACION_ORDEN_PRODUCCION:

                $tblVentaProgramacionOrdenProduccionProducto = new Ventas_Ds_VentaProgramacionOrdenProduccionProducto();

                $tblVentaProgramacionOrdenProduccionProducto->update(['ven_prog_ord_prod_prodc_estado' => 'Eliminado'], ['conditions' => 'ven_prog_ord_prod_prodc__ven_prog_ord_prod_id = ?', 'bind' => [$datos['ven_prog_ord_prod_id']]]);

                $programacion = (new Ventas_Fe_Wgt_ExcelGeneracionProgramacion())->render($datos['ven_prog_ord_prod__ven_prog_id']);

                $response = ['programacion' => $datos['ven_prog_ord_prod__ven_prog_id']];

                break;
            default:
                $response = [];
                break;
        }

        return $response;
    }

    public function ReordenarVentaArchivoProducto(){

		header('Content-Type: application/json');

		$datos = json_decode($_POST['datos']);

		$tblVentaArchivoProducto = new Ventas_Ds_VentaArchivoProducto();

		foreach($datos as $key => $dato){

			$tblVentaArchivoProducto->update(['ven_arc_prod_orden' => $key], ['conditions' => 'ven_arc_prod_id = ?', 'bind' => [$dato->ven_arc_prod_id]]);

		}

        $archivo = (new Ventas_Fe_Wgt_PdfGeneracionArchivo())->render($datos[0]->ven_arc_prod__ven_arc_id);

		echo json_encode(['status' => 2, 'success' => 'Reordenar, Completado.', 'archivo' => $archivo]);

	}

    public function ReordenarVentaOrdenProduccionResponsable(){

		header('Content-Type: application/json');

		$datos = json_decode($_POST['datos']);

        $tblVentaOrdenProduccionResponsable = new Ventas_Ds_VentaOrdenProduccionResponsable();

		foreach($datos as $key => $dato){

			$tblVentaOrdenProduccionResponsable->update(['ven_ord_prod_resp_orden' => $key], ['conditions' => 'ven_ord_prod_resp_id = ?', 'bind' => [$dato->ven_ord_prod_resp_id]]);

		}

		$ordenProduccion = (new Ventas_Fe_Wgt_PdfGeneracionOrdenProduccion())->render($datos[0]->ven_ord_prod_resp__ven_ord_prod_id);

		echo json_encode(['status' => 2, 'success' => 'Reordenar, Completado.', 'ordenProduccion' => $ordenProduccion]);

	}

    public function ReordenarVentaOrdenProduccionComentario(){

		header('Content-Type: application/json');

		$datos = json_decode($_POST['datos']);

		$tblVentaOrdenProduccionComentario = new Ventas_Ds_VentaOrdenProduccionComentario();

		foreach($datos as $key => $dato){

			$tblVentaOrdenProduccionComentario->update(['ven_ord_prod_com_orden' => $key], ['conditions' => 'ven_ord_prod_com_id = ?', 'bind' => [$dato->ven_ord_prod_com_id]]);

		}

		$ordenProduccion = (new Ventas_Fe_Wgt_PdfGeneracionOrdenProduccion())->render($datos[0]->ven_ord_prod_com__ven_ord_prod_id);

		echo json_encode(['status' => 2, 'success' => 'Reordenar, Completado.', 'ordenProduccion' => $ordenProduccion]);

	}

    public function ReordenarVentaOrdenProduccionIndicacion(){

		header('Content-Type: application/json');

		$datos = json_decode($_POST['datos']);

		$tblVentaOrdenProduccionIndicacion = new Ventas_Ds_VentaOrdenProduccionIndicacion();

		foreach($datos as $key => $dato){

			$tblVentaOrdenProduccionIndicacion->update(['ven_ord_prod_ind_orden' => $key], ['conditions' => 'ven_ord_prod_ind_id = ?', 'bind' => [$dato->ven_ord_prod_ind_id]]);

		}

		$ordenProduccion = (new Ventas_Fe_Wgt_PdfGeneracionOrdenProduccion())->render($datos[0]->ven_ord_prod_ind__ven_ord_prod_id);

		echo json_encode(['status' => 2, 'success' => 'Reordenar, Completado.', 'ordenProduccion' => $ordenProduccion]);

	}

    public function ReordenarVentaOrdenProduccionProducto(){

		header('Content-Type: application/json');

		$datos = json_decode($_POST['datos']);

		$tblVentaOrdenProduccionProducto = new Ventas_Ds_VentaOrdenProduccionProducto();

		foreach($datos as $key => $dato){

			$tblVentaOrdenProduccionProducto->update(['ven_ord_prod_prodc_orden' => $key], ['conditions' => 'ven_ord_prod_prodc_id = ?', 'bind' => [$dato->ven_ord_prod_prodc_id]]);

		}

		$ordenProduccion = (new Ventas_Fe_Wgt_PdfGeneracionOrdenProduccion())->render($datos[0]->ven_ord_prod_prodc__ven_ord_prod_id);

		echo json_encode(['status' => 2, 'success' => 'Reordenar, Completado.', 'ordenProduccion' => $ordenProduccion]);

	}

    public function IngresarArchivo(){

        header('Content-Type: application/json');

        $this->selectTable('Archivo', []);

        $id = $this->table->getTable()['id'];

        $update = $this->table->update(['ven_arc_estado' => 'Ingresado'], ['conditions' => $id.' = ?', 'bind' => [$_POST['id']]]);

        if(!$update){

            echo json_encode(['status' => 1, 'error' => 'Hubo un error al ingresar el archivo.']);
            exit();

        }

        $tblArchivoVersion = new Ventas_Ds_VentaArchivoVersion();

        $tblArchivoVersion->update(['ven_arc_v_estado' => 'Finalizado'], ['conditions' => 'ven_arc_v__ven_arc_id = ? and ven_arc_v_estado = ?', 'bind' => [$_POST['id'], 'Registrado']]);

        echo json_encode(['status' => 2, 'success' => 'Ingreso Realizado']);
        exit();

    }

    public function RevisarArchivo(){

        header('Content-Type: application/json');

        $this->selectTable('Archivo', []);

        $id = $this->table->getTable()['id'];

        $update = $this->table->update(['ven_arc_estado' => 'Revisado'], ['conditions' => $id.' = ?', 'bind' => [$_POST['id']]]);

        if(!$update){

            echo json_encode(['status' => 1, 'error' => 'Hubo un error al ingresar el archivo.']);
            exit();

        }

        $archivo = (new Ventas_Fe_Wgt_PdfGeneracionArchivo())->render($_POST['id']);

        echo json_encode(['status' => 2, 'success' => 'Nueva Versión Generada', 'archivo' => $archivo]);
        exit();

    }

    public function IngresarOrdenProduccion(){

        header('Content-Type: application/json');

        $this->selectTable('OrdenProduccion', []);

        $id = $this->table->getTable()['id'];

        $update = $this->table->update(['ven_ord_prod_estado' => 'Ingresado'], ['conditions' => $id.' = ?', 'bind' => [$_POST['id']]]);

        if(!$update){

            echo json_encode(['status' => 1, 'error' => 'Hubo un error al ingresar el archivo.']);
            exit();

        }

        $tblOrdenProduccionVersion = new Ventas_Ds_VentaOrdenProduccionVersion();

        $tblOrdenProduccionVersion->update(['ven_ord_prod_v_estado' => 'Finalizado'], ['conditions' => 'ven_ord_prod_v__ven_ord_prod_id = ? and ven_ord_prod_v_estado = ?', 'bind' => [$_POST['id'], 'Registrado']]);

        echo json_encode(['status' => 2, 'success' => 'Ingreso Realizado']);
        exit();

    }

    public function RevisarOrdenProduccion(){

        header('Content-Type: application/json');

        $this->selectTable('OrdenProduccion', []);

        $id = $this->table->getTable()['id'];

        $update = $this->table->update(['ven_ord_prod_estado' => 'Revisado'], ['conditions' => $id.' = ?', 'bind' => [$_POST['id']]]);

        if(!$update){

            echo json_encode(['status' => 1, 'error' => 'Hubo un error al ingresar el archivo.']);
            exit();

        }

        $ordenProduccion = (new Ventas_Fe_Wgt_PdfGeneracionOrdenProduccion())->render($_POST['id']);

        echo json_encode(['status' => 2, 'success' => 'Nueva Versión Generada', 'ordenProduccion' => $ordenProduccion]);
        exit();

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

    //-------//

    public function IngresarProgramacion(){
        header('Content-Type: application/json');

        $this->selectTable('Programacion', []);

        $id = $this->table->getTable()['id'];

        $update = $this->table->update(['ven_prog_estado' => 'Ingresado'], ['conditions' => $id.' = ?', 'bind' => [$_POST['id']]]);

        if(!$update){

            echo json_encode(['status' => 1, 'error' => 'Hubo un error al ingresar el archivo.']);
            exit();

        }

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

        echo json_encode(['status' => 2, 'success' => 'Programación Finalizada']);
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

        if (isset($_GET['programacion'])) {
            $tblVentaProgramacionVersion = new Ventas_Ds_VentaProgramacionVersion();

            $rsVentaProgramacionVersion = $tblVentaProgramacionVersion->getRowNuevo(['ven_prog_v__ven_prog_id =' => $_GET['programacion'], 'ven_prog_v_estado =' => 'Registrado']);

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

    public function kendo(){

        Ventas_Fe_Wgt_Kendo::render();
    }


    public function kendo2()
		{

            header('Content-Type: application/json');
			
            $callback = $_GET['callback'];

            $list[] = ['label' => 'tab1', 'content' => file_get_contents(VENTAS_FE_DIR . DS . 'tpl' . DS . 'gestion_ventas_programacion.tpl')];
            $list[] = ['label' => 'tab2', 'content' => 'contenido2'];
            $list[] = ['label' => 'tab3', 'content' => 'contenido3'];

            echo $callback . '(' . json_encode(['data' => $list, 'count' => count($list) ]) . ')';

            //echo $callback . '(' . json_encode(['label' => 'prueba', 'content' => 'titulo' ]) . ')';

			
		}

}