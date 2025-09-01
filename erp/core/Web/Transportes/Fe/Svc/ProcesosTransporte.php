<?php

class Transportes_Fe_Svc_ProcesosTransporte
{
	
	public function __construct()
    {
        // Definir la función anónima que recibe una tabla y devuelve las variables correspondientes
        $this->table = function($table, $datos) {
            $result = [];
            switch ($table) {
                case 'Unidades':
                    $result['table'] = new Transportes_Ds_TransporteUnidad();
                    $result['id'] = 'tran_uni_id';
                    $result['unico'] = 'tran_uni_placa';
                    $result['tableFile']['table'] =  new Transportes_Ds_TransporteUnidadFileAdjunto();
                    $result['tableFile']['id'] = 'tran_uni_file_id';
                    $result['tableFile']['key'] = 'tran_uni_file__tran_uni_id';
                    $result['tableFile']['eliminado'] = 'tran_uni_file_eliminado';
                    
                    $datos->tran_uni_emp_id = $_SESSION[FE_USER_SESSION]['__persona_empresa_entorno_trabajo']['emp_id'];
     				$datos->tran_uni_loc_id = $_SESSION[FE_USER_SESSION]['__persona_empresa_organizacion_entorno_trabajo']['emo_loc_id'];
                    break;
                case 'Marcas':
                    $result['table'] = new Transportes_Ds_TransporteMarca();
                    $result['id'] = 'tran_marc_id';
                    $result['unico'] = 'tran_marc_name';
                    break;
                case 'Tipos':
                    $result['table'] = new Transportes_Ds_TransporteTipo();
                    $result['id'] = 'tran_tip_id';
                    $result['unico'] = 'tran_tip_name';
                    break;
                case 'Conductores':
                    $result['table'] = new Transportes_Ds_TransporteConductor();
                    $result['id'] = 'tran_con_id';
                    $result['unico'] = 'tran_con_dni,tran_con_num_licencia';
                    $result['tableFile']['table'] =  new Transportes_Ds_TransporteConductorFileAdjunto();
                    $result['tableFile']['id'] = 'tran_con_file_id';
                    $result['tableFile']['key'] = 'tran_con_file__tran_con_id';
                    $result['tableFile']['eliminado'] = 'tran_con_file_eliminado';
                    break;
                case 'Actividades':
                    $result['table'] = new Transportes_Ds_TransporteActividad();
                    $result['id'] = 'tran_act_id';
                    $result['unico'] = 'tran_act_name';
                    break;
                case 'Rutas':
                    $result['table'] = new Transportes_Ds_TransporteRuta();
                    $result['id'] = 'tran_rut_id';
                    $result['unico'] = 'tran_rut_name';
                    break;
                case 'Gestiones':
                    $result['table'] = new Transportes_Ds_TransporteGestion();
                    $result['id'] = 'tran_gest_id';
                    break;
                case 'Abastecimientos':
                    $result['table'] = new Transportes_Ds_TransporteAbastecimiento();
                    $result['id'] = 'tran_abas_id';
                    break;
                case 'Grupos':
                    $result['table'] = new Transportes_Ds_TransporteGrupoRuta();
                    $result['id'] = 'tran_grup_id';
                    break;
                case 'Tarjetas':
                    $result['table'] = new Transportes_Ds_TarjetaTransporte();
                    $result['id'] = 'tar_tan_id';
                    break;
                case 'UnidadesFiles':
                    $result['table'] = new Transportes_Ds_TransporteUnidadFileAdjunto();
                    $result['id'] = 'tran_uni_file_id';
                    break;
                case 'ConductoresFiles':
                    $result['table'] = new Transportes_Ds_TransporteConductorFileAdjunto();
                    $result['id'] = 'tran_con_file_id';
                    break;
                default:
                    throw new InvalidArgumentException("Tabla no reconocida: " . $table);
            }
            
            return $result;
        	
        };
    	
    }
    
    public function RegistrarDatos(){
    	
    	header('Content-Type: application/json');
     	
     	$datos = json_decode($_POST['datos']);
     	
     	$dataTable = ($this->table)($_POST['type'], $datos);
     	
     	foreach($datos as $key => $dato){
     		
     		$explode = explode('_', $key);
     		
     		if(end($explode) == 'temp' || end($explode) == 'nombre' || end($explode) == 'extencion'){
     			
     			($dato != '') ? $files[$key] = $dato: '';
     			unset($datos->$key);
     		}
     		
     		if(end($explode) == 'kilometraje' || end($explode) == 'tiempo'){
     			unset($datos->$key);
     		}
     		
     	}
 
     	
     	$campos = explode(',', $dataTable['unico']);

     	if($campos[0] != ''){
     		
     		foreach($campos as $campo){
     			
     			$valid = $dataTable['table']->getRow([$campo => trim($datos->$campo)]);
     			
     			if($valid && $valid[$dataTable['id']] != $_POST['id']){
		     		
		     		echo json_encode(['status' => 1, 'error' => 'Error, el dato ingresado ya existe en nuestros registros.', 'campo' => $campo]);
		     		exit();
		     		
		     	}
     			
     		}
     		
     	}
     	
     	if($datos->tran_gest__tar_tan_codigo){
     		
     		$rsTarjetaTransporte = $this->ValidarTarjeta($datos->tran_gest__tar_tan_codigo);
     		$datos->tran_gest__tar_tan_id = $rsTarjetaTransporte['tar_tan_id'];
     		
     		$rsGestion = $dataTable['table']->getRow(['tran_gest_id' => $_POST['id']]);	
     		
     		$tblTransporteUnidad = new Transportes_Ds_TransporteUnidad();
     		
     		$rsTransporteUnidad = $tblTransporteUnidad->getRow(['tran_uni_id' => $rsGestion['tran_gest__tran_uni_id']]);
     		
     		if($datos->tran_gest_kilometraje_inicial < $rsTransporteUnidad['tran_uni_kilometraje']){
     			
     			echo json_encode(['status' => 1, 'error' => 'Kilometraje ingresado es menor al del sistema', 'input' => 'tran_gest_kilometraje_inicial']);
     			exit();
     		}
     		
     	}
     	
     	if($_POST['type'] == 'Grupos'){
     		
     		$decode = json_decode($datos->tran_grup__ruta)[0];
     		
     		foreach($decode as $item){
     			
     			$explode = explode(' ', $item->tiempo);
     			
     			$time = new DateTime($explode[0].':'.$explode[3].':0');
     			
     			$interval = $time->diff(new DateTime('00:00:00'));
     			
     			$datos->tran_grup_tiempo_total += ($interval->h * 3600) + ($interval->i * 60) + $interval->s;
     			
     			$datos->tran_grup_km_total += $item->kilometraje;
     			
     		}
     		
     		$datos->tran_grup_tiempo_total = sprintf('%02d:%02d:%02d', floor($datos->tran_grup_tiempo_total / 3600), floor(($datos->tran_grup_tiempo_total % 3600) / 60), $datos->tran_grup_tiempo_total % 60);
     		
     	}
     	
     	if($_POST['id']){
     		
     		$update = $dataTable['table']->update((array)$datos, ['conditions' => $dataTable['id'].' = ?', 'bind' => [$_POST['id']]]);
     		
     		if(!$update){
     			
     			echo json_encode(['status' => 1, 'error' => 'Hubo un error al actualizar.']);
     			exit();
     			
     		}
     		
     		$newRegistro = $_POST['id'];
     		
     	}else{
     		$newRegistro = $dataTable['table']->insert((array)$datos);	
     		
     		if($_POST['type'] == 'Gestiones'){
     			
     			$this->CambiarRegistroEspecifico('Conductores', $datos->tran_gest__tran_con_id, 'estado', 2);
     			
     			$this->CambiarRegistroEspecifico('Unidades', $datos->tran_gest__tran_uni_id, 'estado', 2);
     			
     			$tblTransporteGestionHistorial = new Transportes_Ds_TransporteGestionHistorial();
				
				$insert = $tblTransporteGestionHistorial->insert([
					'tran_gest_hist__prs_id' => $_SESSION[FE_USER_SESSION]['__persona']['prs_id'],
					'tran_gest_hist__tran_gest_id' => $newRegistro,
					'tran_gest_hist_observacion' => 'Registro de gestión'
					]);
     			
     		}
     		
     		
     	}
     	
     	if(!$newRegistro){
     		
     		echo json_encode(['status' => 1, 'error' => 'Hubo un error al registrar.']);
     		exit();
     	}
     	
     	if($datos->tran_con_temp_foto_perfil != ''){
     		
     		@rename(DATA_DIR . DS . 'tmp' . DS . $datos->tran_con_temp_foto_perfil.'.'.$datos->tran_con_extencion_foto_perfil, DATA_DIR . DS . 'transportes' . DS . strtolower($_POST['type']) . DS . strtolower($_POST['type']).'_perfil_'. $newRegistro . '.' . $datos->tran_con_extencion_foto_perfil);
     		
     	}
     	
     	if($files){
     	    
     	    $explodeFile = explode('_', $dataTable['tableFile']['id']);
     	    
     	    end($explodeFile);
     	    
     	    $explodeFile[key($explodeFile)] = 'temp';
     	    $temp = implode('_', $explodeFile);
     	    
     	    $explodeFile[key($explodeFile)] = 'nombre';
     	    $name = implode('_', $explodeFile);
     	    
     	    $explodeFile[key($explodeFile)] = 'extencion';
     	    $ext = implode('_', $explodeFile);
     	    
     	 
     	    foreach(explode(',', $files[$temp]) as $key => $file){
     	        
     	        $new = [
     	            $dataTable['tableFile']['key'] => $newRegistro,
     	            $temp => explode(',', $files[$temp])[$key],
     	            $name => explode(',', $files[$name])[$key],
     	            $ext => explode(',', $files[$ext])[$key]
     	            ];
     	            
     	      $newRegistroFile = $dataTable['tableFile']['table']->insert($new);
     	      
     	      if($newRegistroFile){
     				
     				@rename(DATA_DIR . DS . 'tmp' . DS . $new[$temp].'.'.$new[$ext], DATA_DIR . DS . 'transportes' . DS . strtolower($_POST['type']) . DS . strtolower($_POST['type']).'_'. $newRegistroFile . '.' . $new[$ext]);
     				
     			}
     	        
     	    }
     		
     	}
     	
     	/*if($datos->tran_gest__tar_tan_codigo){
     		
     		$rsTransporteGestion = $table->getRow([$id => $newRegistro]);
     		
     		$tblTransporteGrupoRutas = new Transportes_Ds_TransporteGrupoRuta();
     		
     		$rsTransporteGrupoRuta = $tblTransporteGrupoRutas->getRow(['tran_grup_id' => $rsTransporteGestion['tran_gest__tran_grup_id']]);
     		
     		$tblTransporteAsistencia = new Transportes_Ds_TransporteAsistencia();
     		
     		$json_ruta = json_decode($rsTransporteGrupoRuta['tran_grup__ruta']);
     		
     		$datosRegistro = [
     			'tran_asis__tran_gest_id' => $newRegistro, 
     				'tran_asis__tran_rut_id__origen' =>  $json_ruta->_waypoints_name[0]->id,
     				'tran_asis_localizacion_inicial' => json_encode($json_ruta->_origin),
     				'tran_asis__tar_tan_id' => $rsTarjetaTransporte['tar_tan_id'],
     				'tran_asis__tar_tan_codigo'	=> $rsTarjetaTransporte['tar_tan_codigo'],
     				'tran_asis_kilometraje_inicial' => $rsTransporteGestion['tran_gest_kilometraje_inicial']
     				];
     		
     				
     		foreach($json_ruta->_waypoints as $key => $item){
     			
     			$datosRegistro['tran_asis__tran_rut_id__destino'] = $json_ruta->_waypoints_name[$key + 1]->id;
     			$datosRegistro['tran_asis_localizacion_final'] = json_encode($item->location);
     			
     			$tblTransporteAsistencia->insert($datosRegistro);
     			
     			unset($datosRegistro['tran_asis_kilometraje_inicial']);
     			$datosRegistro['tran_asis__tran_rut_id__origen'] = $json_ruta->_waypoints_name[$key + 1]->id;
     			$datosRegistro['tran_asis_localizacion_inicial'] = json_encode($item->location);
     			
     		}
     		
     		$datosRegistro['tran_asis__tran_rut_id__destino'] = end($json_ruta->_waypoints_name)->id;
     		$datosRegistro['tran_asis_localizacion_final'] = json_encode($json_ruta->_destination);

     		$tblTransporteAsistencia->insert($datosRegistro);
     		
     		$this->CambiarRegistroEspecifico($_POST['type'], $newRegistro, 'estado', 2);
     		$this->CambiarRegistroEspecifico('tarjetas', $rsTarjetaTransporte['tar_tan_id'], 'uso', 1);
     		
     	}*/
     	
     	if($datos->tran_gest__tar_tan_codigo){
     		
     	
     		
     		$rsTransporteGestion = $dataTable['table']->getRow([$dataTable['id'] => $newRegistro]);
     		
     		$tblTransporteGrupoRutas = new Transportes_Ds_TransporteGrupoRuta();
     		
     		$rsTransporteGrupoRuta = $tblTransporteGrupoRutas->getRow(['tran_grup_id' => $rsTransporteGestion['tran_gest__tran_grup_id']]);
     		
     		$tblTransporteAsistencia = new Transportes_Ds_TransporteAsistencia();
     		
     		$json_ruta = array_keys((array)json_decode($rsTransporteGrupoRuta['tran_grup__ruta'])[0]);
     		
     		$fecha = new DateTime('now');
     		
     		foreach($json_ruta as $key => $item){
     			
				($key == 0) ? 
				
				$tblTransporteAsistencia->insert([
					'tran_asis__tran_gest_id' => $newRegistro, 
					'tran_asis__tran_rut_id__origen' => $rsTransporteGrupoRuta['tran_grup__rut_id_origen'],
					'tran_asis__tran_rut_id__destino' => explode('_', $item)[3],
					'tran_asis__tar_tan_codigo'	=> $datos->tran_gest__tar_tan_codigo,
					'tran_asis__tar_tan_id'	=> $rsTarjetaTransporte['tar_tan_id'],
					'tran_asis_kilometraje_inicial' => $datos->tran_gest_kilometraje_inicial,
					'tran_asis_estado'	=> 0,
					'tran_asis_fecha_inicial'	=> $fecha->format('Y-m-d H:i:s')
				]) 
				
				:
					
				$tblTransporteAsistencia->insert([
					'tran_asis__tran_gest_id' => $newRegistro, 
					'tran_asis__tran_rut_id__origen' => explode('_', $json_ruta[$key - 1])[3],
					'tran_asis__tran_rut_id__destino' => explode('_', $json_ruta[$key])[3],
					'tran_asis__tar_tan_id'	=> $rsTarjetaTransporte['tar_tan_id'],
					'tran_asis__tar_tan_codigo'	=> $datos->tran_gest__tar_tan_codigo
				]);
				
			}
			
			$this->CambiarRegistroEspecifico($_POST['type'], $newRegistro, 'estado', 3);
			$this->CambiarRegistroEspecifico($_POST['type'], $newRegistro, 'fecha_origen', $fecha->format('Y-m-d H:i:s'));
     		$this->CambiarRegistroEspecifico('Tarjetas', $rsTarjetaTransporte['tar_tan_id'], 'uso', 1);
     		
     		$this->CambiarRegistroEspecifico('Unidades', $rsTransporteGestion['tran_gest__tran_uni_id'] , 'kilometraje', $datos->tran_gest_kilometraje_inicial);
     		
     		$tblTransporteGestionHistorial = new Transportes_Ds_TransporteGestionHistorial();
				
			$insert = $tblTransporteGestionHistorial->insert([
					'tran_gest_hist__prs_id' => $_SESSION[FE_USER_SESSION]['__persona']['prs_id'],
					'tran_gest_hist__tran_gest_id' => $newRegistro,
					'tran_gest_hist_observacion' => 'Verificación de Gestion'
					]);
     		
     	}
     	
     	echo json_encode(['status' => 2, 'success' => 'Registro Completo']);
     	exit();
     }
     
     public function EditarRegistro(){
     	header('Content-Type: application/json');
     	
     	$dataTable = ($this->table)($_POST['table'], []);
     	
     	$rsDatos = $dataTable['table']->getRow([$dataTable['id'] => $_POST['id']]);
     	
     	if(!$rsDatos){
     		
     		echo json_encode(['status' => 1, 'error' => 'No se encontro el Registro.']);
     		exit();
     	}
     	
     	if($dataTable['tableFile']){
     		
     		$rsFiles = $dataTable['tableFile']['table']->getAll([$dataTable['tableFile']['key'] => $_POST['id'], $dataTable['tableFile']['eliminado'] => 0]);
     		
     		foreach($rsFiles as $key => $files){
     			
     			$rsFiles[$key]['id'] = $files[$dataTable['tableFile']['id']];
     		}
     	}
     	
     	echo json_encode(['status' => 2, 'success' => 'Registro Encontrado.', 'datos' => $rsDatos, 'files' => $rsFiles]);
     	exit();
     }
     
     public function EliminarGestion(){
     	
     	header('Content-Type: application/json');
     	
     	$tblTransporteGestion = new Transportes_Ds_TransporteGestion();
     	
     	$rsTransporteGestion = $tblTransporteGestion->getRow(['tran_gest_id' => $_POST['id']]);
     	
     	$this->CambiarRegistroEspecifico('Conductores', $rsTransporteGestion['tran_gest__tran_con_id'], 'estado', 1);
     	$this->CambiarRegistroEspecifico('Unidades', $rsTransporteGestion['tran_gest__tran_uni_id'], 'estado', 1);
     	
     	
     	$this->CambiarRegistroEspecifico('Gestiones', $_POST['id'], 'eliminado', 1);
     	
     	echo json_encode(['status' => 2, 'success' => 'Registro Eliminado.']);
     	exit();
     }
     
     public function CambiarRegistroEspecifico($table_ = '', $id_ = '', $column_ = '', $value_ = ''){
     	
     	header('Content-Type: application/json');
     	
     	$table = ($table_ != '') ? $table_ : $_POST['table'];
     	$id = ($id_ != '') ? $id_ : $_POST['id'];
     	$column = ($column_ != '') ? $column_ : $_POST['column'];
     	$value = ($value_ != '') ? $value_ : $_POST['value'];
     	
     	$explode = explode('_',($this->table)($table, [])['id']);
     	
     	end($explode);
     	
     	$explode[key($explode)] = $column;
		
		$updateRegistro = ($this->table)($table, $datos)['table']->update([implode('_', $explode) => $value], ['conditions' => ($this->table)($table, $datos)['id'].' = ?', 'bind' => [$id]]);
		
		if(!$updateRegistro){
			
			echo json_encode(['status' => 1, 'error' => 'Hubo un error al Actualizar el registro.']);
			exit();
			
		}
		
		if($table_ == ''){
		    
		    echo json_encode(['status' => 2, 'success' => 'Cambio Realizado.']);
		    exit();
		    
		}
     	
     }
     
     //-------------------------------------------------- Listados kendo --------------------------------------------------//
     
     public function listConductores(){
		
		header('Content-Type: application/json');
		
		$callback = $_GET['callback'];
		
		$tblTransporteConductor = new Transportes_Ds_TransporteConductor();
		$rsTransporteConductor = $tblTransporteConductor->getListadoConductores($_POST);
		
		echo $callback . '(' . json_encode(['data' => $rsTransporteConductor['rs'], 'count' => $rsTransporteConductor['total']]) . ')';
		
	}
	
	public function listUnidades(){
		
		header('Content-Type: application/json');
		
		$callback = $_GET['callback'];
		
		$tblTransporteUnidad = new Transportes_Ds_TransporteUnidad();
		
		$rsTransporteUnidad = $tblTransporteUnidad->getListadoUnidades($_POST);
		
		echo $callback . '(' . json_encode(['data' => $rsTransporteUnidad['rs'], 'count' => $rsTransporteUnidad['total']]) . ')';
		
	}
	
	public function listMarcas(){
		
		header('Content-Type: application/json');
		
		$callback = $_GET['callback'];
		
		if ($_POST['params'] != '') {
			
			$params = json_decode($_POST['params']);
			
		}
		
		$tblTransporteMarca = new Transportes_Ds_TransporteMarca();
		
		$rsTransporteMarca = $tblTransporteMarca->getListadoMarcas($params);
		
		echo $callback . '(' . json_encode(['data' => $rsTransporteMarca['rs'], 'count' => $rsTransporteMarca['total']]) . ')';
		
	}
	
	public function listRutas(){
		
		header('Content-Type: application/json');
		
		$callback = $_GET['callback'];
		
		if ($_POST['params'] != '') {
			
			$params = json_decode($_POST['params']);
			
		}
		
		$tblTransporteRuta = new Transportes_Ds_TransporteRuta();
		
		$rsTransporteRuta = $tblTransporteRuta->getListadoRutas($params);

		echo $callback . '(' . json_encode(['data' => $rsTransporteRuta['rs'], 'count' => $rsTransporteRuta['total']]) . ')';
		
	}
	
	public function listActividades(){
		
		header('Content-Type: application/json');
		
		$callback = $_GET['callback'];
		
		if ($_POST['params'] != '') {
			
			$params = json_decode($_POST['params']);
			
		}
		
		$tblTransporteActividad = new Transportes_Ds_TransporteActividad();
		
		$rsTransporteActividad = $tblTransporteActividad->getListadoActividades($params);
		
		echo $callback . '(' . json_encode(['data' => $rsTransporteActividad['rs'], 'count' => $rsTransporteActividad['total']]) . ')';
		
	}
     
    public function listTipos(){
		
		header('Content-Type: application/json');
		
		$callback = $_GET['callback'];
		
		if ($_POST['params'] != '') {
			
			$params = json_decode($_POST['params']);
			
		}
		
		$tblTransporteTipo = new Transportes_Ds_TransporteTipo();
		
		$rsTransporteTipo = $tblTransporteTipo->getListadoTipos($params);
		
		echo $callback . '(' . json_encode(['data' => $rsTransporteTipo['rs'], 'count' => $rsTransporteTipo['total']]) . ')';
		
	}
	
	public function listGrupos(){
		
		header('Content-Type: application/json');
		
		$callback = $_GET['callback'];
		
		if ($_POST['params'] != '') {
			
			$params = json_decode($_POST['params']);
			
		}
		
		$tblTransporteGrupoRuta = new Transportes_Ds_TransporteGrupoRuta();
		
		$rsTransporteGrupoRuta = $tblTransporteGrupoRuta->getListadoGrupoRutas($params);
		
		echo $callback . '(' . json_encode(['data' => $rsTransporteGrupoRuta['rs'], 'count' => $rsTransporteGrupoRuta['total']]) . ')';
	}
	
	public function listGestiones(){
		
		header('Content-Type: application/json');
		
		$callback = $_GET['callback'];
		
		if ($_POST['params'] != '') {
			
			$params = json_decode($_POST['params']);
			
		}
		
		$tblTransporteGestion = new Transportes_Ds_TransporteGestion();
		
		$rsTransporteGestion = $tblTransporteGestion->getListadoGestiones($params);
		
		echo $callback . '(' . json_encode(['data' => $rsTransporteGestion['rs'], 'count' => $rsTransporteGestion['total']]) . ')';
		
	}
	
	public function listAsistencias(){
		
		header('Content-Type: application/json');
		
		$callback = $_GET['callback'];
		
		if ($_POST['params'] != '') {
			
			$params = json_decode($_POST['params']);
			
		}
		
		$tblTransporteAsistencia = new Transportes_Ds_TransporteAsistencia();
		
		$rsTransporteAsistencia = $tblTransporteAsistencia->getListadoAsistencias($params);
		
		echo $callback . '(' . json_encode(['data' => $rsTransporteAsistencia['rs'], 'count' => $rsTransporteAsistencia['total']]) . ')';
		
	}
	
	public function listSeguimientoLocalizacion(){
		
		header('Content-Type: application/json');
		
		$callback = $_GET['callback'];
		
		if ($_POST['params'] != '') {
			
			$params = json_decode($_POST['params']);
			
		}
		
		$tblTransporteSeguimientoLocalizacion = new Transportes_Ds_TransporteSeguimientoLocalizacion();
		
		$rsTransporteSeguimientoLocalizacion = $tblTransporteSeguimientoLocalizacion->getAll(['tran_seg_loc__tran_asis_id' => $params[0]->tran_seg_loc__tran_asis_id]);
		
		echo $callback . '(' . json_encode(['data' => $rsTransporteSeguimientoLocalizacion]) . ')';
	}
	
	public function listAbastecimiento(){
		
		header('Content-Type: application/json');
		
		$callback = $_GET['callback'];
		
		if ($_POST['params'] != '') {
			
			$params = json_decode($_POST['params']);
			
		}
		
		$tblTransporteAbastecimiento = new Transportes_Ds_TransporteAbastecimiento();
		
		$rsTransporteAbastecimiento = $tblTransporteAbastecimiento->getListadoAbastecimientos($params);
		
		echo $callback . '(' . json_encode(['data' => $rsTransporteAbastecimiento['rs'], 'count' => $rsTransporteAbastecimiento['total']]) . ')';
		
	}
	
	public function listTarjetas(){
		
		header('Content-Type: application/json');
		
		$callback = $_GET['callback'];
		
		if ($_POST['params'] != '') {
			
			$params = json_decode($_POST['params']);
			
		}
		
		$tblTarjetaTransporte = new Transportes_Ds_TarjetaTransporte();
		
		$rsTarjetaTransporte = $tblTarjetaTransporte->getListadoTarjetas($params);
		
		echo $callback . '(' . json_encode(['data' => $rsTarjetaTransporte['rs'], 'count' => $rsTarjetaTransporte['total']]) . ')';
		
	}
	
	public function listRequerimientos(){
		
		header('Content-Type: application/json');
		
		$callback = $_GET['callback'];
	
		$tblTransporteRequerimiento = new Transportes_Ds_TransporteRequerimiento();
		
		$rsTransporteRequerimiento = $tblTransporteRequerimiento->getListadoRequerimientos($_POST);
		
		echo $callback . '(' . json_encode(['data' => $rsTransporteRequerimiento['rs'], 'count' => $rsTransporteRequerimiento['total']]) . ')';
		
	}
	
	public function descargarFile()
	{
	    
	    $dataTable = ($this->table)($_POST['table'], []);
	    
	    $explodeFile = explode('_', $dataTable['tableFile']['id']);
	    end($explodeFile);
	    
	    $explodeFile[key($explodeFile)] = 'nombre';
	    $name = implode('_', $explodeFile);
	    
	    $explodeFile[key($explodeFile)] = 'extencion';
	    $ext = implode('_', $explodeFile);
	    
	    $rsFile = $dataTable['tableFile']['table']->getRow([$dataTable['tableFile']['id'] => $_POST['id']]);
		
		if(file_exists(DATA_DIR.DS.'transportes'. DS . strtolower($_POST['table']) .DS. strtolower($_POST['table']).'_'.$_POST['id'].'.'.$rsFile[$ext]))
		{
			header('Content-Description: File Transfer');
			header('Content-Type: application/octet-stream');
			header('Content-Disposition: attachment; filename="'.$rsFile[$name].'"');
			header('Content-Transfer-Encoding: binary');
			header('Cache-Control: must-revalidate');
			header('Content-Length: '.filesize(DATA_DIR.DS.'transportes'. DS . strtolower($_POST['table']) . DS . strtolower($_POST['table']).'_'.$_POST['id'].'.'.$rsFile[$ext]));
			
			try{
				$page = file_get_contents(DATA_DIR.DS.'transportes'. DS . strtolower($_POST['table']) . DS . strtolower($_POST['table']).'_'.$_POST['id'].'.'.$rsFile[$ext]);
				echo $page;
				header('Set-Cookie: fileDownload=true; path=/');
			}catch(Exception $e){
				header('Set-Cookie: fileDownload=false; path=/');	
			}
			exit();
		}
				
	}
	
	public function removerFilePerfil(){
		header('Content-Type: application/json');
		
     	$dataTable = ($this->table)($_POST['table'], []);
     	
     	$deleteUpdate = $dataTable['table']->update(['tran_con_name_foto_perfil' => null, 'tran_con_extencion_foto_perfil' => null, 'tran_con_temp_foto_perfil' => null], ['conditions' => $dataTable['id'].' = ?', 'bind' => [$_POST['id']]]);
     	
     	if(!$deleteUpdate){
     		
     		echo json_encode(['status' => 1, 'error' => 'Hubo un error al eliminar']);
     		exit();
     	}
     	
     	echo json_encode(['status' => 2, 'success' => 'Eliminar Imagen, Completa.']);
     	exit();
		
	}
	
	public function obtenerDatosTarjetas(){
    	
    	header('Content-Type: application/json');
    	
    	$tblTarjetaTransporte = new Transportes_Ds_TarjetaTransporte();
    	
    	$rsTarjetaTransporte = $tblTarjetaTransporte->getAll();
    	
    	$TotalLima = 0;
    	$TotalLimaEliminados = 0;
    	$TotalLimaActivos = 0;
    	$TotalLimaEnUso = 0;
    	$TotalLimaDisponibles = 0;
    	
    	$TotalPaita = 0;
    	$TotalPaitaEliminados = 0;
    	$TotalPaitaActivos = 0;
    	$TotalPaitaEnUso = 0;
    	$TotalPaitaDisponibles = 0;
    	
    	$TotalSullana = 0;
    	$TotalSullanaEliminados = 0;
    	$TotalSullanaActivos = 0;
    	$TotalSullanaEnUso = 0;
    	$TotalSullanaDisponibles = 0;
    	
    	$TotalChalacala = 0;
    	$TotalChalacalaEliminados = 0;
    	$TotalChalacalaActivos = 0;
    	$TotalChalacalaEnUso = 0;
    	$TotalChalacalaDisponibles = 0;
    	
    	foreach($rsTarjetaTransporte as $TarjetaTransporte){
    		
    		if($TarjetaTransporte['tar_tan__loc_id'] == 1){
    			$TotalLima++;
    			
    			($TarjetaTransporte['tar_tan_eliminado'] != 0) ? $TotalLimaEliminados++ : $TotalLimaActivos++;
    			($TarjetaTransporte['tar_tan_uso'] == 1 && $TarjetaTransporte['tar_tan_eliminado'] == 0) ? $TotalLimaEnUso++ : '';
    			($TarjetaTransporte['tar_tan_uso'] == 0 && $TarjetaTransporte['tar_tan_eliminado'] == 0) ? $TotalLimaDisponibles++ : '';
    			
    		}
    		
    		if($TarjetaTransporte['tar_tan__loc_id'] == 2){
    			$TotalPaita++;
    			
    			($TarjetaTransporte['tar_tan_eliminado'] != 0) ? $TotalPaitaEliminados++ : $TotalPaitaActivos++;
    			($TarjetaTransporte['tar_tan_uso'] == 1 && $TarjetaTransporte['tar_tan_eliminado'] == 0) ? $TotalPaitaEnUso++ : '';
    			($TarjetaTransporte['tar_tan_uso'] == 0 && $TarjetaTransporte['tar_tan_eliminado'] == 0) ? $TotalPaitaDisponibles++ : '';
    			
    		}
    		
    		if($TarjetaTransporte['tar_tan__loc_id'] == 3){
    			$TotalSullana++;
    			
    			($TarjetaTransporte['tar_tan_eliminado'] != 0) ? $TotalSullanaEliminados++ : $TotalSullanaActivos++;
    			($TarjetaTransporte['tar_tan_uso'] == 1 && $TarjetaTransporte['tar_tan_eliminado'] == 0) ? $TotalSullanaEnUso++ : '';
    			($TarjetaTransporte['tar_tan_uso'] == 0 && $TarjetaTransporte['tar_tan_eliminado'] == 0) ? $TotalSullanaDisponibles++ : '';
    			
    		}
    		
    		if($TarjetaTransporte['tar_tan__loc_id'] == 4){
    			$TotalChalacala++;
    			
    			($TarjetaTransporte['tar_tan_eliminado'] != 0) ? $TotalChalacalaEliminados++ : $TotalChalacalaActivos++;
    			($TarjetaTransporte['tar_tan_uso'] == 1 && $TarjetaTransporte['tar_tan_eliminado'] == 0) ? $TotalChalacalaEnUso++ : '';
    			($TarjetaTransporte['tar_tan_uso'] == 0 && $TarjetaTransporte['tar_tan_eliminado'] == 0) ? $TotalChalacalaDisponibles++ : '';
    			
    		}
    		
    	}

    	$response = [
    		'TotalLima' => $TotalLima,
    		'TotalLimaEliminados' => $TotalLimaEliminados,
    		'TotalLimaActivos' => $TotalLimaActivos,
    		'TotalLimaEnUso' => $TotalLimaEnUso,
    		'TotalLimaDisponibles' => $TotalLimaDisponibles,
    		'TotalPaita' => $TotalPaita,
    		'TotalPaitaEliminados' => $TotalPaitaEliminados,
    		'TotalPaitaActivos' => $TotalPaitaActivos,
    		'TotalPaitaEnUso' => $TotalPaitaEnUso,
    		'TotalPaitaDisponibles' => $TotalPaitaDisponibles,
    		'TotalSullana' => $TotalSullana,
    		'TotalSullanaEliminados' => $TotalSullanaEliminados,
    		'TotalSullanaActivos' => $TotalSullanaActivos,
    		'TotalSullanaEnUso' => $TotalSullanaEnUso,
    		'TotalSullanaDisponibles' => $TotalSullanaDisponibles,
    		'TotalChalacala' => $TotalChalacala,
    		'TotalChalacalaEliminados' => $TotalChalacalaEliminados,
    		'TotalChalacalaActivos' => $TotalChalacalaActivos,
    		'TotalChalacalaEnUso' => $TotalChalacalaEnUso,
    		'TotalChalacalaDisponibles' => $TotalChalacalaDisponibles,
    		];
    	
    	echo json_encode($response);
    	
    }
	
	public function generarNuevasTarjetas(){
    	
    	header('Content-Type: application/json');
    	
    	$tblTarjetaTransporte = new Transportes_Ds_TarjetaTransporte();
    	
    	$rsTarjetaTransporte = $tblTarjetaTransporte->getAll(['tar_tan__loc_id' => $_POST['_loc']]);
    	
    	if(count($rsTarjetaTransporte) > 0){
    		
    		echo json_encode(['status' => 1, 'error' => 'Ya existen tarjetas generadas en esta localidad.']);
    		exit();
    		
    	}
    	
    	$date = new DateTime('now');
    	
    	$Codigos = [];
    	
    	for($i = 0; $i < 100;$i++){
    		
    		$rand = rand(100000001, 999999999);
    			
    		if(in_array($rand, $Codigos)){
    			
    			$i--;
    			
    		}else{
    			
    			$Codigos[$i] = $rand ;	
    			
    			$tblTarjetaTransporte->insert([ 'tar_tan_codigo' => $rand, 'tar_tan__loc_id' => $_POST['_loc']]);
    		}
    		
    	}
    	
    	echo json_encode(['status' => 2, 'success' => 'Generación Completa.']);
    	
    }
    
     public function eliminarTarjetas(){
    	
    	header('Content-Type: application/json');
    	
    	$tblTarjetaTransporte = new Transportes_Ds_TarjetaTransporte();
    	
    	$rsTarjetaTransporte = $tblTarjetaTransporte->getAll(['tar_tan__loc_id' => $_POST['_loc'], 'tar_tan_uso' => 1]);
    	
    	if(count($rsTarjetaTransporte) > 0){
    		
    		echo json_encode(['status' => 1, 'error' => 'Se encuentran tarjetas en uso. Se necesita Liberar Tarjetas']);
    		exit();
    		
    	}
    	
    	$rsTarjetaTransporte = $tblTarjetaTransporte->getAll(['tar_tan__loc_id' => $_POST['_loc']]);
    	
    	foreach($rsTarjetaTransporte as $TarjetaTransporte){
    		
    		//$tblTarjetaAsistencia->update(['taa_eliminado' => 1], ['conditions' => 'taa_id = ?', 'bind' => [$tarjetaAsistencia['taa_id']]]);
    		
    		$tblTarjetaTransporte->delete('tar_tan_id ='.$TarjetaTransporte['tar_tan_id']);
    		
    	}
    	
    	echo json_encode(['status' => 2, 'success' => 'Eliminación de Tarjetas,  Completo.']);
    	
    }
    
    
    
    /* ------------------------------------------------------------------------------------------------------------------------ */
    
    public function HtmlTarjetas()
    {
    	
    	$tblTarjetaTransporte = new Transportes_Ds_TarjetaTransporte();
    	
    	$rsTarjetaTransporte = $tblTarjetaTransporte->getAll(['tar_tan__loc_id' => $_POST['_loc']]);
    	
    	if(count($rsTarjetaTransporte) == 0){
    		
    		json_encode(['status' => 1, 'error' => 'No se encontraron tarjetas en esta localidad']);
    		exit();
    	}
    	
    	$tblLocalidad = new Main_Ds_Localidad();
    	
    	$rsLocalidad = $tblLocalidad->getRow(['loc_id' => $_POST['_loc']]);
    	
    	foreach ($rsTarjetaTransporte as $key => $TarjetaTransporte){
    		
    		$generator = new Picqer\Barcode\BarcodeGeneratorSVG();
    		
    		$barcode = $generator->getBarcode($TarjetaTransporte['tar_tan_codigo'], $generator::TYPE_CODE_128, 1.8, 40);
    		
    		$rsTarjetaTransporte[$key]['barcode'] = $barcode;
    		
    	}
    	
    	$volt= new Volt();
    	
    	$volt->rsTarjetaTransporte = $rsTarjetaTransporte;
    	$volt->rsLocalidad = $rsLocalidad; 
    	
    	$htmlContenido = $volt->render(TRANSPORTES_FE_DIR . DS . 'tpl' . DS . 'wgt_html_tarjetas.tpl');

    	$fecha = new DateTime('now');
    	
    	$name = 'Tarjetas_Transporte_'.$rsLocalidad['loc_nombre'] .'_'. $fecha->format('Y-m-d'). '.html';
    	
    	file_put_contents(DATA_DIR . DS . 'transportes' . DS . 'tarjeta' . DS . $name , $htmlContenido);
    	
    	if(file_exists(DATA_DIR . DS . 'transportes' . DS . 'tarjeta' . DS . $name))
		{
    	
	    	header('Content-Description: File Transfer');
			header('Content-Type: application/octet-stream');
			header('Content-Disposition: attachment; filename="'.$name.'"');
			header('Content-Transfer-Encoding: binary');
			header('Cache-Control: must-revalidate');
			header('Content-Length: '.filesize(DATA_DIR . DS . 'transportes' . DS . 'tarjeta' . DS . $name));
			
			try{
				$page = file_get_contents(DATA_DIR . DS . 'transportes' . DS . 'tarjeta' . DS . $name);
				echo $page;
				header('Set-Cookie: fileDownload=true; path=/');
				
			}catch(Exception $e){
				header('Set-Cookie: fileDownload=false; path=/');	
				
			}
			
		}
		
		unlink(DATA_DIR . DS . 'transportes' . DS . 'tarjeta' . DS . $name);
		
		exit();
			
	}
	
/*	public function EstatusConductor($id = ''){
		
		header('Content-Type: application/json');
		
		$tblTransporteConductor = new Transportes_Ds_TransporteConductor();
		
		if($id != ''){
			$rsTransporteConductor = $tblTransporteConductor->getRow(['tran_con_id' => $id]);	
		}else{
			$rsTransporteConductor = $tblTransporteConductor->getRow(['tran_con_id' => $_POST['id']]);
		}
		
		if(!$rsTransporteConductor){
			
			echo json_encode(['status' => 1, 'error' => 'No se encontro al conductor']);
			exit();
			
		}
		
		$fechaActual = new DateTime('now');
		$fechaLicencia = new DateTime($rsTransporteConductor['tran_con_revalidacion_licencia']);
		
		$rsTransporteConductor['tran_con_revalidacion_licencia'] = $fechaLicencia->format('d/m/Y');
		
		if($fechaLicencia < $fechaActual){
			
			echo json_encode(['status' => 1, 'error' => 'La licencia del conductor esta vencido.', 'conductor' => $rsTransporteConductor]);
			exit();
			
		}
		
		if($id == ''){
			
			echo json_encode(['status' => 2, 'success' => 'La licencia del conductor sigue operativo.', 'conductor' => $rsTransporteConductor]);	
			
		}
		
	}
	
	public function EstatusUnidad($id = ''){
		
		header('Content-Type: application/json');
		
		$tblTransporteUnidad = new Transportes_Ds_TransporteUnidad();
		
		if($id != ''){
			
			$rsTransporteUnidad = $tblTransporteUnidad->getRow(['tran_uni_id' => $id]);	
			
		}else{
			
			$rsTransporteUnidad = $tblTransporteUnidad->getRow(['tran_uni_id' => $_POST['id']]);
		}
		
		
		
		if(!$rsTransporteUnidad){
			
			echo json_encode(['status' => 1, 'error' => 'No se encontro al conductor']);
			exit();
			
		}
		
		$fechaActual = new DateTime('now');
		
		$fechaSeguroVehicular = new DateTime($rsTransporteUnidad['tran_uni_vto_seguro_vehicular']);
		
		if($fechaSeguroVehicular < $fechaActual){
			
			echo json_encode(['status' => 1, 'error' => 'Seguro Vehicular se encuentra vencida.', 'title' => 'Seguro Vehicular Vencido', 'descripcion' => 'Fecha Vencimiento: '.$fechaSeguroVehicular->format('d/m/Y')]);
			exit();
		}
		
		$fechaSoat = new DateTime($rsTransporteUnidad['tran_uni_vto_soat']);
		
		if($fechaSoat < $fechaActual){
			
			echo json_encode(['status' => 1, 'error' => 'Soat del Vehiculo se encuentra vencida', 'title' => 'Soat Vehicular Vencido', 'descripcion' => 'Fecha Vencimiento: '.$fechaSoat->format('d/m/Y')]);
			exit();
		}
		
		$fechaRevisionTecnica = new DateTime($rsTransporteUnidad['tran_uni_vto_revision_tecnica']);
		
		if($fechaRevisionTecnica < $fechaActual){
			
			echo json_encode(['status' => 1, 'error' => 'Revisión Tecnica se encuentra vencida', 'title' => 'Revisión Tecnica Vehicular Vencido', 'descripcion' => 'Fecha Vencimiento: '.$fechaRevisionTecnica->format('d/m/Y')]);
			exit();
		}
		
		if($id == ''){
			
			$tblTransporteTipo = new Transportes_Ds_TransporteTipo();
			
			$rsTransporteTipo = $tblTransporteTipo->getRow(['tran_tip_id' => $rsTransporteUnidad['tran_uni_tipo_id']]);
			
			if(!$rsTransporteTipo){
				
				echo json_encode(['status' => 1, 'error' => 'Hubo un error con el tipo de la unidad.']);
				exit();
			}
			
			$tblTransporteMapImage = new Transportes_Ds_TransporteMapImage();
			
			$rsTransporteMapImage = $tblTransporteMapImage->getRow(['tran_map_img_id' => $rsTransporteTipo['tran_tip__map_img_id']]);
				
			if(!$rsTransporteMapImage){
				
				echo json_encode(['status' => 1, 'error' => 'No tiene asignado una imagen para el Mapeo']);
				exit();
			}
			
			$tblTransporteMapArea = new Transportes_Ds_TransporteMapArea();
			
			$rsTransporteMapArea = $tblTransporteMapArea->getAll(['tran_map_area__map_img_id' => $rsTransporteMapImage['tran_map_img_id'], 'tran_map_area_eliminado' => 0]);
			
			
			echo json_encode(['status' => 2, 'success' => 'El Vehiculo sigue operativo.', 'title' => 'Vehiculo Operativo', 'descripcion' => 'Revisión Completo.', 'tipo' => $rsTransporteTipo['tran_tip_id'], 'image' => $rsTransporteMapImage['tran_map_img_url'], 'areas' => $rsTransporteMapArea]);	
			
		}
		
	}
	
	public function SeleccionarUnidad(){
		
		header('Content-Type: application/json');
		
		
		$tblTransporteUnidad = new Transportes_Ds_TransporteUnidad();
		
		$rsTransporteUnidad = $tblTransporteUnidad->getRow(['tran_uni_id' => $_POST['id']]);
		
		if(!$rsTransporteUnidad){
			
			echo json_encode(['status' => 1, 'error' => 'No se encontro la unidad']);
			exit();
		}
		
		echo json_encode(['status' => 2, 'success' => 'unidad encontrado', 'unidad' => $rsTransporteUnidad]);
		
	}
	*/
	public function ValidarTarjeta($codigo){
		
		$tblTarjetaTransporte = new Transportes_Ds_TarjetaTransporte();
		
		$rsTarjetaTransporte = $tblTarjetaTransporte->getRow(['tar_tan_codigo' => $codigo]);
		
		if(!$rsTarjetaTransporte){
			
			echo json_encode(['status' => 1, 'error' => 'No se encontro la Tarjeta Ingresada.']);
			exit();
		}
		
		if($rsTarjetaTransporte['tar_tan__loc_id'] != $_SESSION[FE_USER_SESSION]['__persona_empresa_organizacion_entorno_trabajo']['emo_loc_id']){
			
			echo json_encode(['status' => 1, 'error' => 'La Tarjeta no pertenece a esta Localidad.']);
			exit();
		}
		
		if($rsTarjetaTransporte['tar_tan_uso'] == 1){
			
			echo json_encode(['status' => 1, 'error' => 'La Tarjeta se encuentra en uso.']);
			exit();
		}
		
		if($rsTarjetaTransporte['tar_tan_eliminado'] == 1){
			
			echo json_encode(['status' => 1, 'error' => 'La Tarjeta se encuentra en estado eliminado.']);
			exit();
		}
		
		return $rsTarjetaTransporte;
		
	}
	
	
	public function RegistrarGestion(){
		
		header('Content-Type: application/json');
		
		$datos = json_decode($_POST['datos']);
		
		$this->EstatusConductor($datos->tran_gest__tran_con_id);
		
		$this->EstatusUnidad($datos->tran_gest__tran_uni_id);
		
		if($datos->tran_gest_id != ''){
			$this->EditarGestion($datos);	
		}else{
			
			unset($datos->tran_gest_id);
		}
		
		//$datos->tran_gest__tran_rut_id__destino = implode(',', $datos->tran_gest__tran_rut_id__destino);
		
		$fecha = new DateTime('now');
		
		$datos->tran_gest_fecha_origen = $fecha->format('Y-m-d H:i:s');
		
		$rsTarjetaTransporte = $this->ValidarTarjeta($datos->tran_gest__tar_tan_codigo);
		
		$datos->tran_gest__tar_tan_id = $rsTarjetaTransporte['tar_tan_id'];
		
		$tblTransporteGestion = new Transportes_Ds_TransporteGestion();
		
		$newRegistro = $tblTransporteGestion->insert((array)$datos);
		
		if(!$newRegistro){
			
			echo json_encode(['status' =>1, 'error' => 'Hubo un error al registrar.']);
			exit();
		}
		
		$tblTransporteRutas = new Transportes_Ds_TransporteRuta();
		$rsTransporteRutas = $tblTransporteRutas->getAll();
		
		$tblTransporteUnidad = new Transportes_Ds_TransporteUnidad();
		$rsTransporteUnidad = $tblTransporteUnidad->getRow(['tran_uni_id' => $datos->tran_gest__tran_uni_id]);
		
		if($rsTransporteUnidad['tran_uni_tipo_id'] == 3){
			
			$tblTransporteGrupoRuta = new Transportes_Ds_TransporteGrupoRuta();
			$rsTransporteGrupoRuta = $tblTransporteGrupoRuta->getRow(['tran_grup_id' => $datos->tran_gest__tran_rut_id__destino]);
			
			$explode = explode(',', $rsTransporteGrupoRuta['tran_grup__rut_id_destino']);
			
		}else{
			
			$explode = explode(',', $datos->tran_gest__tran_rut_id__destino);
			
		}
		
		$tblTransporteAsistencia = new Transportes_Ds_TransporteAsistencia();
		
		$fecha = new DateTime('now');
		
		foreach($explode as $key => $item){
			
			($key == 0) ? 
			
			$tblTransporteAsistencia->insert([
				'tran_asis__tran_gest_id' => $newRegistro, 
				'tran_asis__tran_rut_id__origen' => $datos->tran_gest__tran_rut_id__origen,
				'tran_asis__tran_rut_id__destino' => $explode[$key],
				'tran_asis__tar_tan_codigo'	=> $datos->tran_gest__tar_tan_codigo,
				'tran_asis__tar_tan_id'	=> $rsTarjetaTransporte['tar_tan_id'],
				'tran_asis_kilometraje_inicial' => $datos->tran_gest_kilometraje_inicial,
				'tran_asis_estado' => 1,
				'tran_asis_fecha_inicial' => $fecha->format('Y-m-d H:i:s')
			]) 
			
			:
				
			$tblTransporteAsistencia->insert([
				'tran_asis__tran_gest_id' => $newRegistro, 
				'tran_asis__tran_rut_id__origen' => $explode[$key - 1],
				'tran_asis__tran_rut_id__destino' => $explode[$key],
				'tran_asis__tar_tan_id'	=> $rsTarjetaTransporte['tar_tan_id'],
				'tran_asis__tar_tan_codigo'	=> $datos->tran_gest__tar_tan_codigo
			]);
			
		}
		
		$tblTarjetaTransporte = new Transportes_Ds_TarjetaTransporte();
		
		$tblTarjetaTransporte->update(['tar_tan_uso' => 1], ['conditions' => 'tar_tan_id = ?', 'bind' => [$rsTarjetaTransporte['tar_tan_id']]]);
		
		echo json_encode(['status' => 2, 'success' => 'Proceso Registro, Completo.']);
		exit();
		
		
	}
	
	public function SeleccionarGestion(){
		
		header('Content-Type: application/json');
		
		$tblTransporteGestion = new Transportes_Ds_TransporteGestion();
		
		$rsTransporteGestion = $tblTransporteGestion->getRow(['tran_gest_id' => $_POST['id']]);
		
		if(!$rsTransporteGestion){
			
			echo json_encode(['status' => 1, 'error' => 'No se encontro la gestión']);
			exit();
		}
		
		$tblTransporteUnidad = new Transportes_Ds_TransporteUnidad();
		
		$rsTransporteUnidad = $tblTransporteUnidad->getRow(['tran_uni_id' => $rsTransporteGestion['tran_gest__tran_uni_id']]);
		
		echo json_encode(['status' => 2, 'success' => 'Registro encontrado.', 'gestion' => $rsTransporteGestion, 'tipo' => $rsTransporteUnidad['tran_uni_tipo_id']]);
		exit();
	}
	
	public function EditarGestion($datos = ''){
		
		header('Content-Type: application/json');
		
		$tblTransporteGestion = new Transportes_Ds_TransporteGestion();
		
		$rsTransporteGestion = $tblTransporteGestion->getRow(['tran_gest_id' => $datos->tran_gest_id]);
		
		if(!$rsTransporteGestion){
			
			echo json_encode(['status' => 1, 'error' => 'No se encuentro el registro a actualizar']);
			exit();
		}
		
		if($rsTransporteGestion['tran_gest__tar_tan_codigo'] != $datos->tran_gest__tar_tan_codigo){
			
			$rsTarjetaTransporte = $this->ValidarTarjeta($datos->tran_gest__tar_tan_codigo);
			
			$tblTarjetaTransporte = new Transportes_Ds_TarjetaTransporte();
		
			$tblTarjetaTransporte->update(['tar_tan_uso' => 1], ['conditions' => 'tar_tan_id = ?', 'bind' => [$rsTarjetaTransporte['tar_tan_id']]]);
			
			$datos->tran_gest__tar_tan_id = $rsTarjetaTransporte['tar_tan_id'];
			
			$tblTarjetaTransporte->update(['tar_tan_uso' => 0], ['conditions' => 'tar_tan_id = ?', 'bind' => [$rsTransporteGestion['tran_gest__tar_tan_id']]]);
			
		}
		
		$update = $tblTransporteGestion->update((array)$datos, ['conditions' => 'tran_gest_id = ?', 'bind' => [$datos->tran_gest_id]]);
		
		if(!$update){
			
			echo json_encode(['status' => 1, 'error' => 'Hubo un error al actualizar los datos.']);
			exit();
		}
		
		$tblTransporteAsistencia = new Transportes_Ds_TransporteAsistencia();
		
		$deleteTransporteAsistencia = $tblTransporteAsistencia->delete('tran_asis__tran_gest_id = '.$datos->tran_gest_id);
		
		
		$tblTransporteRutas = new Transportes_Ds_TransporteRuta();
		$rsTransporteRutas = $tblTransporteRutas->getAll();
		
		$tblTransporteUnidad = new Transportes_Ds_TransporteUnidad();
		$rsTransporteUnidad = $tblTransporteUnidad->getRow(['tran_uni_id' => $datos->tran_gest__tran_uni_id]);
		
		if($rsTransporteUnidad['tran_uni_tipo_id'] == 3){
			
			$tblTransporteGrupoRuta = new Transportes_Ds_TransporteGrupoRuta();
			$rsTransporteGrupoRuta = $tblTransporteGrupoRuta->getRow(['tran_grup_id' => $datos->tran_gest__tran_rut_id__destino]);
			
			$explode = explode(',', $rsTransporteGrupoRuta['tran_grup__rut_id_destino']);
			
		}else{
			
			$explode = explode(',', $datos->tran_gest__tran_rut_id__destino);
			
		}
		
		$tblTransporteAsistencia = new Transportes_Ds_TransporteAsistencia();
		
		$fecha = new DateTime('now');
		
		foreach($explode as $key => $item){
			
			($key == 0) ? 
			
			$tblTransporteAsistencia->insert([
				'tran_asis__tran_gest_id' => $datos->tran_gest_id, 
				'tran_asis__tran_rut_id__origen' => $datos->tran_gest__tran_rut_id__origen,
				'tran_asis__tran_rut_id__destino' => $explode[$key],
				'tran_asis__tar_tan_codigo'	=> $datos->tran_gest__tar_tan_codigo,
				'tran_asis__tar_tan_id'	=> $rsTarjetaTransporte['tar_tan_id'],
				'tran_asis_kilometraje_inicial' => $datos->tran_gest_kilometraje_inicial,
				'tran_asis_estado' => 1,
				'tran_asis_fecha_inicial' => $fecha->format('Y-m-d H:i:s')
			]) 
			
			:
				
			$tblTransporteAsistencia->insert([
				'tran_asis__tran_gest_id' => $datos->tran_gest_id, 
				'tran_asis__tran_rut_id__origen' => $explode[$key - 1],
				'tran_asis__tran_rut_id__destino' => $explode[$key],
				'tran_asis__tar_tan_id'	=> $rsTarjetaTransporte['tar_tan_id'],
				'tran_asis__tar_tan_codigo'	=> $datos->tran_gest__tar_tan_codigo
			]);
			
		}
		
		
		echo json_encode(['status' => 2, 'success' => 'Proceso Registro, Completo.']);
		exit();
		
	}
	
	public function ListadoDetalleTransporte(){
		
		header('Content-Type: application/json');
		
		$callback = $_GET['callback'];
		
		$tblTransporteAsistencia = new Transportes_Ds_TransporteAsistencia();
		$rsTransporteAsistencia = $tblTransporteAsistencia->getAll(['tran_asis__tran_gest_id' => $_POST['id']]);
		sort($rsTransporteAsistencia);
		
		$tblTransporteRutas = new Transportes_Ds_TransporteRuta();
		$rsTransporteRutas = $tblTransporteRutas->getAll();
		
		
		foreach($rsTransporteAsistencia as $key => $item){
			
			$rsTransporteAsistencia[$key]['tran_asis__tran_rut_id__origen'] = $rsTransporteRutas[array_search($item['tran_asis__tran_rut_id__origen'], array_column($rsTransporteRutas, 'tran_rut_id'))]['tran_rut_name'];
			$rsTransporteAsistencia[$key]['tran_asis__tran_rut_id__destino'] = $rsTransporteRutas[array_search($item['tran_asis__tran_rut_id__destino'], array_column($rsTransporteRutas, 'tran_rut_id'))]['tran_rut_name'];
			
			if($item['tran_asis_fecha_inicial']){
				
				$fechaInicio = new DateTime($item['tran_asis_fecha_inicial']);
				
				($item['tran_asis_fecha_final']) ? $fechaFinal = new DateTime($item['tran_asis_fecha_final']) : $fechaFinal = new DateTime('now');
				
				$diferencia = $fechaInicio->diff($fechaFinal);
				
				($diferencia->s != '0') ? ($diferencia->s == '1') ? $fecha_completo = $diferencia->s.' segundo ': $fecha_completo = $diferencia->s.' segundos' : '' ;
				($diferencia->i != '0') ? ($diferencia->i == '1') ? $fecha_completo = $diferencia->i.' minuto ': $fecha_completo = $diferencia->i.' minutos' : '' ;
				($diferencia->h != '0') ? ($diferencia->h == '1') ? $fecha_completo = $diferencia->h.' hora ': $fecha_completo = $diferencia->h.' horas' : '' ;
				($diferencia->d != '0') ? ($diferencia->d == '1') ? $fecha_completo = $diferencia->d.' dia ': $fecha_completo = $diferencia->d.' dias' : '' ;
				($diferencia->m != '0') ? ($diferencia->m == '1') ? $fecha_completo = $diferencia->m.' mes ': $fecha_completo = $diferencia->m.' meses' : '' ;
				($diferencia->y != '0') ? ($diferencia->y == '1') ? $fecha_completo = $diferencia->y.' año ': $fecha_completo = $diferencia->y.' años' : '' ;
				
				$rsTransporteAsistencia[$key]['tran_asis_diferencia'] = $fecha_completo;
				
			}
			
		}
		
		echo $callback . '(' . json_encode($rsTransporteAsistencia) . ')';
		
	}
	
	public function VerRutas(){
		
		header('Content-Type: application/json');
		
		$tblTransporteGestion = new Transportes_Ds_TransporteGestion();
		$rsTransporteGestion = $tblTransporteGestion->getRow(['tran_gest_id' => $_POST['id']]);
		
		if(!$rsTransporteGestion){
			
			echo json_encode(['status' => 1, 'error' => 'No se encontro los datos.']);
			exit();
		}
		
		$tblTransporteRutas = new Transportes_Ds_TransporteRuta();
		$rsTransporteRutas = $tblTransporteRutas->getAll();
		
		$ruta = [];
		
		$ruta[] = $rsTransporteRutas[array_search($rsTransporteGestion['tran_gest__tran_rut_id__origen'], array_column($rsTransporteRutas, 'tran_rut_id'))];
		
		$explode = explode(',', $rsTransporteGestion['tran_gest__tran_rut_id__destino']);
		
		foreach($explode as $key => $item){
			
			$ruta[] = $rsTransporteRutas[array_search($explode[$key], array_column($rsTransporteRutas, 'tran_rut_id'))];
		}
		
		
		echo json_encode(['status' => 2, 'success' => 'Datos encontrados', 'rutas' => $ruta]);
		
	}
	
	
	public function VerGuiaRuta(){
		
		header('Content-Type: application/json');
		
		$tblTransporteGrupoRuta = new Transportes_Ds_TransporteGrupoRuta();
		
		$rsTransporteGrupoRuta = $tblTransporteGrupoRuta->getRow(['tran_grup_id' => $_POST['id']]);
		
		if(!$rsTransporteGrupoRuta){
			
			echo json_encode(['status' => 1 , 'error' => 'No se encontro los datos']);
			exit();
		}
		
		$tblTransporteRutas = new Transportes_Ds_TransporteRuta();
		$rsTransporteRutas = $tblTransporteRutas->getAll();
		
		$ruta = [];
		
		$ruta[] = $rsTransporteRutas[array_search($rsTransporteGrupoRuta['tran_grup__rut_id_origen'], array_column($rsTransporteRutas, 'tran_rut_id'))];
		
		$explode = explode(',', $rsTransporteGrupoRuta['tran_grup__rut_id_destino']);
		
		foreach($explode as $key => $item){
			
			$ruta[] = $rsTransporteRutas[array_search($explode[$key], array_column($rsTransporteRutas, 'tran_rut_id'))];
		}
		
		echo json_encode(['status' => 2, 'success' => 'Datos encontrados', 'rutas' => $ruta]);
		
	}
	
	
	public function verificacionGestion(){
		
		header('Content-Type: application/json');
		
		$tblTransporteGestion = new Transportes_Ds_TransporteGestion();
		
		$rsTransporteGestion = $tblTransporteGestion->getRow(['tran_gest_id' => $_POST['id']]);
		
		if(!$rsTransporteGestion){
			
			echo json_encode(['status' => 1, 'error' => 'Hubo un error al buscar los datos.']);
			exit();
			
		}
		
		echo json_encode(['status' => 2, 'success' => 'Registro encontrado', 'gestion' => $rsTransporteGestion]);
		exit();
		
	}
	
	public function ExcelProcesado(){
		
		header('Content-Type: application/json');
		
		$dataTable = ($this->table)($_GET['table'], []);
		
		$params[]->filter = json_decode($_GET['params'])[0];
		
		$dataTable['table']->getExcel($params);
		
	}
	
	public function CompletarRuta(){
		
		header('Content-Type: application/json');
		
		//$datos = json_decode($_POST['datos']);
		
		$tblTransporteAsistencia = new Transportes_Ds_TransporteAsistencia();
		
		$val = $tblTransporteAsistencia->getRow(['tran_asis_id' => $_POST['id']]);
		
		$fecha = new DateTime('now');
		
		$id = $_POST['id'];
		//unset($datos->tran_asis_id);
		
		$datos->tran_asis_kilometraje_final = $val['tran_asis_kilometraje_inicial'];
		$datos->tran_asis_estado = 2;
		$datos->tran_asis_fecha_final = $fecha->format('Y-m-d H:i:s');
		
		$update = $tblTransporteAsistencia->update((array)$datos, ['conditions' => 'tran_asis_id = ?', 'bind' => [$id]]);
		
		if(!$update){
			
			echo json_encode(['status' => 1, 'error' => 'Hubo un problema al completar el registro.']);
			exit();
		}
		
		$rsTransporteAsistencia = $tblTransporteAsistencia->getRow(['tran_asis_id' => $id]);
		
		$rsTransporteAsistenciaNext = $tblTransporteAsistencia->getRow(['tran_asis__tran_gest_id' => $rsTransporteAsistencia['tran_asis__tran_gest_id'], 'tran_asis_estado' => 0]);
		
		if(!$rsTransporteAsistenciaNext){
			
			$tblTransporteGestion = new Transportes_Ds_TransporteGestion();
			
			$rsTransporteGestion = $tblTransporteGestion->getRow(['tran_gest_id' => $rsTransporteAsistencia['tran_asis__tran_gest_id']]);
		
			$tblTransporteGestion->update(['tran_gest_estado' => 4], ['conditions' => 'tran_gest_id = ?', 'bind' => [$rsTransporteGestion['tran_gest_id']]]);
			
			$tblTarjetaTransporte = new Transportes_Ds_TarjetaTransporte();
			
			$tblTarjetaTransporte->update(['tar_tan_uso' => 0], ['conditions' => 'tar_tan_id = ?', 'bind' => [$rsTransporteGestion['tran_gest__tar_tan_id']]]);
			
			echo json_encode(['status' => 2, 'complete' => true]);
			exit();
		}
		
		$next = $tblTransporteAsistencia->update(['tran_asis_kilometraje_inicial' => $datos->tran_asis_kilometraje_final, 'tran_asis_fecha_inicial' => $fecha->format('Y-m-d H:i:s'), 'tran_asis_localizacion_inicial' => $datos->tran_asis_localizacion_final, 'tran_asis_estado' => 1], ['conditions' => 'tran_asis_id = ?', 'bind' => [$rsTransporteAsistenciaNext['tran_asis_id']]]);
		
		if(!$next){
			
			echo json_encode(['status' => 1, 'error' => 'Hubo un error al pasar la siguiente ruta']);
			exit();
		}
			
		echo json_encode(['status' => 2, 'success' => 'Registro completo', 'codigo' => $rsTransporteAsistencia['tran_asis__tar_tan_codigo']]);
		exit();
	
		
	}
	
	public function ListadoHistorialGestion(){
		
		header('Content-Type: application/json');
		
		$tblTransporteGestionHistorial = new Transportes_Ds_TransporteGestionHistorial();
		
		$rsTransporteGestionHistorial = $tblTransporteGestionHistorial->getListadoGestionesHistorial(['gest' => $_POST['gest']]);
		
		echo json_encode(['status' => 2, 'success' => 'Registro Encontrado', 'historial' => $rsTransporteGestionHistorial]);
		exit();
		
	}
	
	public function RegistroListadoHistorial(){
		
		header('Content-Type: application/json');
		
		$tblTransporteGestionHistorial = new Transportes_Ds_TransporteGestionHistorial();
		
		$insert = $tblTransporteGestionHistorial->insert([
					'tran_gest_hist__prs_id' => $_SESSION[FE_USER_SESSION]['__persona']['prs_id'],
					'tran_gest_hist__tran_gest_id' => $_POST['gest'],
					'tran_gest_hist_observacion' => $_POST['contenido']
					]);
		
		if(!$insert){
			
			echo json_encode(['status' => 1, 'error' => 'Hubo un error']);
			exit();
		}
		
		echo json_encode(['status' => 2, 'success' => 'Registro Exitoso']);
		exit();
		
	}
   
}
