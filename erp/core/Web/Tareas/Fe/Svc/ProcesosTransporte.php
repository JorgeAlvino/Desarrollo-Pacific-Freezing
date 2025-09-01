<?php

class Tareas_Fe_Svc_ProcesosTransporte
{

     public function RegistrarDatos(){
     	
     	header('Content-Type: application/json');
     	
     	switch($_POST['type']){
     		case 'unidad':
     			$table = new Transportes_Ds_TransporteUnidad();
     			$id = 'tran_uni_id';
     			$unico = 'tran_uni_placa';
     			break;
     		case 'marca':
     			$table = new Transportes_Ds_TransporteMarca();
     			$id = 'tran_marc_id';
     			$unico = 'tran_marc_name';
     			break;
     		case 'tipo':
     			$table = new Transportes_Ds_TransporteTipo();
     			$id = 'tran_tip_id';
     			$unico = 'tran_tip_name';
     			break;
     		case 'conductor':
     			$table = new Transportes_Ds_TransporteConductor();
     			$id = 'tran_con_id';
     			$unico = 'tran_con_dni,tran_con_num_licencia';
     			break;
     		case 'actividad':
     			$table = new Transportes_Ds_TransporteActividad();
     			$id = 'tran_act_id';
     			$unico = 'tran_act_name';
     			break;
     		case 'ruta':
     			$table = new Transportes_Ds_TransporteRuta();
     			$id = 'tran_rut_id';
     			$unico = 'tran_rut_name';
     			break;
     		case 'gestion':
     			$table = new Transportes_Ds_TransporteGestion();
     			$id = 'tran_gest_id';
     			$unico = '';
     			break;
     	}
     	
     	$datos = json_decode($_POST['datos']);
     	
     	foreach($datos as $key => $dato){
     		
     		$explode = explode('_', $key);
     		
     		if(end($explode) == 'temp' || end($explode) == 'nombre' || end($explode) == 'extencion' ){
     			
     			($dato != '') ? $files[$key] = $dato: '';
     			unset($datos->$key);
     		}
     		
     	}
     	
     	
     	$campos = explode(',', $unico);

     	if($campos[0] != ''){
     		
     		foreach($campos as $campo){
     			
     			$valid = $table->getRow([$campo => trim($datos->$campo)]);
     			
     			if($valid && $valid[$id] != $_POST['id']){
		     		
		     		echo json_encode(['status' => 1, 'error' => 'Error, el dato ingresdo ya existe en nuestros registros.', 'campo' => $campo]);
		     		exit();
		     		
		     	}
     			
     		}
     		
     	}
     	
     	if($_POST['id']){
     		
     		$update = $table->update((array)$datos, ['conditions' => $id.' = ?', 'bind' => [$_POST['id']]]);
     		
     		if(!$update){
     			
     			echo json_encode(['status' => 1, 'error' => 'Hubo un error al actualizar.']);
     			exit();
     			
     		}
     		
     		$newRegistro = $_POST['id'];
     		
     	}else{
     		$newRegistro = $table->insert((array)$datos);	
     	}
     	
     	if(!$newRegistro){
     		
     		echo json_encode(['status' => 1, 'error' => 'Hubo un error al registrar.']);
     		exit();
     	}
     	
     	if($datos->tran_con_temp_foto_perfil != ''){
     		
     		@rename(DATA_DIR . DS . 'tmp' . DS . $datos->tran_con_temp_foto_perfil.'.'.$datos->tran_con_extencion_foto_perfil, DATA_DIR . DS . 'transportes' . DS . $_POST['type'] . DS . $_POST['type'].'_perfil_'. $newRegistro . '.' . $datos->tran_con_extencion_foto_perfil);
     		
     	}
     	
     	if($files){
     		
     		switch($_POST['type']){
     			case 'unidad':
     				$tableFile = new Transportes_Ds_TransporteUnidadFileAdjunto();
     				$id = 'tran_uni_file__tran_uni_id';
     				$name = 'tran_uni_file_nombre';
     				$temp = 'tran_uni_file_temp';
     				$ext = 'tran_uni_file_extencion';
     				$explode_file_temp = explode(',', $files['tran_uni_file_temp']);
     				$explode_file_name = explode(',', $files['tran_uni_file_nombre']);
     				$explode_file_ext = explode(',', $files['tran_uni_file_extencion']);
     				break;
     			case 'conductor':
     				$tableFile = new Transportes_Ds_TransporteConductorFileAdjunto();
     				$id = 'tran_con_file__tran_con_id';
     				$name = 'tran_con_file_nombre';
     				$temp = 'tran_con_file_temp';
     				$ext = 'tran_con_file_extencion';
     				$explode_file_temp = explode(',', $files['tran_con_file_temp']);
     				$explode_file_name = explode(',', $files['tran_con_file_nombre']);
     				$explode_file_ext = explode(',', $files['tran_con_file_extencion']);
     				break;
     		}    
     		
     		foreach($explode_file_temp as $key => $file){
     			
     			$new = [
     				$id => $newRegistro,
     				$name => $explode_file_name[$key],
     				$temp => $explode_file_temp[$key],
     				$ext =>  $explode_file_ext[$key]
     			];
     			
     			$newRegistroFile = $tableFile->insert($new);
     			
     			if($newRegistroFile){
     				
     				@rename(DATA_DIR . DS . 'tmp' . DS . $explode_file_temp[$key].'.'.$explode_file_ext[$key], DATA_DIR . DS . 'transportes' . DS . $_POST['type'] . DS . $_POST['type'].'_'. $newRegistroFile . '.' . $explode_file_ext[$key]);
     				
     			}
     		}
     		
     	}
     	
     	echo json_encode(['status' => 2, 'success' => 'Registro Completo']);
     	exit();
     }
     
     public function EditarRegistro(){
     	header('Content-Type: application/json');
     	
     	switch($_POST['table']){
     		case 'unidades':
     			$table = new Transportes_Ds_TransporteUnidad();
     			$id = 'tran_uni_id';
     			$table_file = new Transportes_Ds_TransporteUnidadFileAdjunto();
     			$id_table = 'tran_uni_file__tran_uni_id';
     			$id_table_file = 'tran_uni_file_id';
     			$eliminado = 'tran_uni_file_eliminado';
     			break;
     		case 'marcas':
     			$table = new Transportes_Ds_TransporteMarca();
     			$id = 'tran_marc_id';
     			break;
     		case 'tipos':
     			$table = new Transportes_Ds_TransporteTipo();
     			$id = 'tran_tip_id';
     			break;
     		case 'conductores':
     			$table = new Transportes_Ds_TransporteConductor();
     			$id = 'tran_con_id';
     			$table_file = new Transportes_Ds_TransporteConductorFileAdjunto();
     			$id_table = 'tran_con_file__tran_con_id';
     			$id_table_file = 'tran_con_file_id';
     			$eliminado = 'tran_con_file_eliminado';
     			break;
     		case 'actividades':
     			$table = new Transportes_Ds_TransporteActividad();
     			$id = 'tran_act_id';
     			break;
     		case 'rutas':
     			$table = new Transportes_Ds_TransporteRuta();
     			$id = 'tran_rut_id';
     			break;
     		case 'gestion':
     			$table = new Transportes_Ds_TransporteGestion();
     			$id = 'tran_gest_id';
     			$unico = '';
     			break;
     	}
     	
     	$rsDatos = $table->getRow([$id => $_POST['id']]);
     	
     	if(!$rsDatos){
     		
     		echo json_encode(['status' => 1, 'error' => 'No se encontro el Registro.']);
     		exit();
     	}
     	
     	if($table_file){
     		
     		$rsFiles = $table_file->getAll([$id_table => $_POST['id'], $eliminado => 0]);
     		
     		foreach($rsFiles as $key => $files){
     			
     			$rsFiles[$key]['id'] = $files[$id_table_file];
     		}
     	}
     	
     	echo json_encode(['status' => 2, 'success' => 'Registro Encontrado.', 'datos' => $rsDatos, 'files' => $rsFiles]);
     	exit();
     }
     
     public function EliminarRegistro(){
     	header('Content-Type: application/json');
     	
     	switch($_POST['_table']){
     		case 'unidades':
     			$table = new Transportes_Ds_TransporteUnidad();
     			$id = 'tran_uni_id';
     			break;
     		case 'marcas':
     			$table = new Transportes_Ds_TransporteMarca();
     			$id = 'tran_marc_id';
     			break;
     		case 'tipos':
     			$table = new Transportes_Ds_TransporteTipo();
     			$id = 'tran_tip_id';
     			break;
     		case 'conductores':
     			$table = new Transportes_Ds_TransporteConductor();
     			$id = 'tran_con_id';
     			break;
     		case 'actividades':
     			$table = new Transportes_Ds_TransporteActividad();
     			$id = 'tran_act_id';
     			break;
     		case 'rutas':
     			$table = new Transportes_Ds_TransporteRuta();
     			$id = 'tran_rut_id';
     			break;
     		case 'gestion':
     			$table = new Transportes_Ds_TransporteGestion();
     			$id = 'tran_gest_id';
     			$unico = '';
     			break;
     	}
     	
     	$explode = explode('_',$id);
		
		$deleteRegistro = $table->update([$explode[0].'_'.$explode[1].'_eliminado' => 1], ['conditions' => $id.' = ?', 'bind' => [$_POST['_id']]]);
		
		if(!$deleteRegistro){
			
			echo json_encode(['status' => 1, 'error' => 'Hubo un error al eliminar el permiso.']);
			exit();
			
		}
     	
     	echo json_encode(['status' => 2, 'success' => 'Eliminar Registro, Completo.']);
     	exit();
     }
     
     public function CambiarEstado(){
     	header('Content-Type: application/json');
     	
     	switch($_POST['table']){
     		case 'unidades':
     			$table = new Transportes_Ds_TransporteUnidad();
     			$id = 'tran_uni_id';
     			break;
     		case 'marcas':
     			$table = new Transportes_Ds_TransporteMarca();
     			$id = 'tran_marc_id';
     			break;
     		case 'tipos':
     			$table = new Transportes_Ds_TransporteTipo();
     			$id = 'tran_tip_id';
     			break;
     		case 'conductores':
     			$table = new Transportes_Ds_TransporteConductor();
     			$id = 'tran_con_id';
     			break;
     		case 'actividades':
     			$table = new Transportes_Ds_TransporteActividad();
     			$id = 'tran_act_id';
     			break;
     		case 'rutas':
     			$table = new Transportes_Ds_TransporteRuta();
     			$id = 'tran_rut_id';
     			break;
     		case 'gestion':
     			$table = new Transportes_Ds_TransporteGestion();
     			$id = 'tran_gest_id';
     			$unico = '';
     			break;
     	}
     	
     	$explode = explode('_',$id);
		
		$updateRegistro = $table->update([$explode[0].'_'.$explode[1].'_estado' => $_POST['estado']], ['conditions' => $id.' = ?', 'bind' => [$_POST['id']]]);
		
		if(!$updateRegistro){
			
			echo json_encode(['status' => 1, 'error' => 'Hubo un error al eliminar el permiso.']);
			exit();
			
		}
     	
     	echo json_encode(['status' => 2, 'success' => 'Cambio de estado, Completo.']);
     	exit();
     	
     }
     
    public function listTipos(){
		
		header('Content-Type: application/json');
		
		$callback = $_GET['callback'];
		$tblTransporteTipo = new Transportes_Ds_TransporteTipo();
		$rsTransporteTipo = $tblTransporteTipo->getAll(['tran_tip_eliminado' => 0]);
		
		echo $callback . '(' . json_encode($rsTransporteTipo) . ')';
		
	}
	
	public function listMarcas(){
		
		header('Content-Type: application/json');
		
		$callback = $_GET['callback'];
		$tblTransporteMarca = new Transportes_Ds_TransporteMarca();
		$rsTransporteMarca = $tblTransporteMarca->getAll(['tran_marc_eliminado' => 0]);
		
		echo $callback . '(' . json_encode($rsTransporteMarca) . ')';
		
	}
	
	public function listConductores(){
		
		header('Content-Type: application/json');
		
		$callback = $_GET['callback'];
		$tblTransporteConductor = new Transportes_Ds_TransporteConductor();
		$rsTransporteConductor = $tblTransporteConductor->getAll(['tran_con_eliminado' => 0]);
		
		echo $callback . '(' . json_encode($rsTransporteConductor) . ')';
		
	}
	
	public function listActividades(){
		
		header('Content-Type: application/json');
		
		$callback = $_GET['callback'];
		$tblTransporteActividad = new Transportes_Ds_TransporteActividad();
		$rsTransporteActividad = $tblTransporteActividad->getAll(['tran_act_eliminado' => 0]);
		
		echo $callback . '(' . json_encode($rsTransporteActividad) . ')';
		
	}
	
	public function listRutas(){
		
		header('Content-Type: application/json');
		
		$callback = $_GET['callback'];
		$tblTransporteRuta = new Transportes_Ds_TransporteRuta();
		$rsTransporteRuta = $tblTransporteRuta->getAll(['tran_rut_eliminado' => 0]);
		
		echo $callback . '(' . json_encode($rsTransporteRuta) . ')';
		
	}
	
	public function listUnidades(){
		
		header('Content-Type: application/json');
		
		$callback = $_GET['callback'];
		$tblTransporteUnidad = new Transportes_Ds_TransporteUnidad();
		$rsTransporteUnidad = $tblTransporteUnidad->getAll(['tran_uni_eliminado' => 0]);
		
		foreach($rsTransporteUnidad as $key => $unidad){
			
			$tblTransporteMarca = new Transportes_Ds_TransporteMarca();
			$rsTransporteMarca = $tblTransporteMarca->getRow(['tran_marc_id' => $unidad['tran_uni_marca_id']]);
			
			$tblTransporteTipo = new Transportes_Ds_TransporteTipo();
			$rsTransporteTipo = $tblTransporteTipo->getRow(['tran_tip_id' => $unidad['tran_uni_tipo_id']]);
			
			$rsTransporteUnidad[$key]['tran_uni_marca_id'] = $rsTransporteMarca['tran_marc_name'];
			$rsTransporteUnidad[$key]['tran_uni_tipo_id'] = $rsTransporteTipo['tran_tip_name'];
			
		}
		
		echo $callback . '(' . json_encode($rsTransporteUnidad) . ')';
		
	}
	
	public function listGestiones(){
		
		header('Content-Type: application/json');
		
		$callback = $_GET['callback'];
		$tblTransporteGestion = new Transportes_Ds_TransporteGestion();
		$rsTransporteGestion = $tblTransporteGestion->getListadoGestion();
		
		echo $callback . '(' . json_encode($rsTransporteGestion['rs']) . ')';
		
	}
	
	public function listTarjetas(){
		
		header('Content-Type: application/json');
		
		$callback = $_GET['callback'];
		$tblTarjetaTransporte = new Transportes_Ds_TarjetaTransporte();
		$rsTarjetaTransporte = $tblTarjetaTransporte->getAll(['tar_tan_eliminado' => 0]);
		
		echo $callback . '(' . json_encode($rsTarjetaTransporte) . ')';
		
	}
	
	public function removerFile(){
		
		header('Content-Type: application/json');
		
		switch($_POST['type']){
			case 'unidades':
				$tableFile = new Transportes_Ds_TransporteUnidadFileAdjunto();
				$id_table_file = 'tran_uni_file_id';
				$campo = 'tran_uni_file_eliminado';
				break;
			case 'conductores':
				$tableFile = new Transportes_Ds_TransporteConductorFileAdjunto();
				$id_table_file = 'tran_con_file_id';
				$campo = 'tran_con_file_eliminado';
				break;
     		} 
     		
     	$deleteUpdate = $tableFile->update([$campo => 1], ['conditions' => $id_table_file.' = ?', 'bind' => [$_POST['id']]]);
     	
     	if(!$deleteUpdate){
     		
     		echo json_encode(['status' => 1, 'error' => 'Hubo un error al eliminar']);
     		exit();
     	}
     	
     	echo json_encode(['status' => 2, 'success' => 'Eliminar Imagen, Completa.']);
     	exit();
		
	}
	
	public function descargarFile()
	{
		
		switch($_POST['table']){
			case 'unidades':
				$dir = 'unidad';
				break;
			case 'conductores':
				$dir = 'conductor';
				break;
     		} 
		
		if(file_exists(DATA_DIR.DS.'transportes'. DS . $dir .DS. $dir.'_'.$_POST['id'].'.'.$_POST['ext']))
		{
			header('Content-Description: File Transfer');
			header('Content-Type: application/octet-stream');
			header('Content-Disposition: attachment; filename="'.$_POST['name'].'"');
			header('Content-Transfer-Encoding: binary');
			header('Cache-Control: must-revalidate');
			header('Content-Length: '.filesize(DATA_DIR.DS.'transportes'. DS . $dir . DS . $dir.'_'.$_POST['id'].'.'.$_POST['ext']));
			
			try{
				$page = file_get_contents(DATA_DIR.DS.'transportes'. DS . $dir . DS . $dir.'_'.$_POST['id'].'.'.$_POST['ext']);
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
		
		switch($_POST['table']){
     		case 'unidades':
     			$table = new Transportes_Ds_TransporteUnidad();
     			$id = 'tran_uni_id';
     			break;
     		case 'marcas':
     			$table = new Transportes_Ds_TransporteMarca();
     			$id = 'tran_marc_id';
     			break;
     		case 'tipos':
     			$table = new Transportes_Ds_TransporteTipo();
     			$id = 'tran_tip_id';
     			break;
     		case 'conductores':
     			$table = new Transportes_Ds_TransporteConductor();
     			$id = 'tran_con_id';
     			break;
     		case 'actividades':
     			$table = new Transportes_Ds_TransporteActividad();
     			$id = 'tran_act_id';
     			break;
     		case 'rutas':
     			$table = new Transportes_Ds_TransporteRuta();
     			$id = 'tran_rut_id';
     			break;
     	}
     		
     	$deleteUpdate = $table->update(['tran_con_name_foto_perfil' => null, 'tran_con_extencion_foto_perfil' => null, 'tran_con_temp_foto_perfil' => null], ['conditions' => $id.' = ?', 'bind' => [$_POST['id']]]);
     	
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
    	
    	$htmlContenido = $volt->render(TAREAS_FE_DIR . DS . 'tpl' . DS . 'wgt_html_tarjetas.tpl');
   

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
   
}
