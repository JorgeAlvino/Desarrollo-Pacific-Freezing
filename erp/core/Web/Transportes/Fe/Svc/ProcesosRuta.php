<?php

class Transportes_Fe_Svc_ProcesosRuta
{
	
	public function buscarRuta(){
		
		header('Content-Type: application/json');
		
		if($_POST['cod'] == ''){
			exit();
		}
		
		$tblTarjetaTransporte = new Transportes_Ds_TarjetaTransporte();
		
		$rsTarjetaTransporte = $tblTarjetaTransporte->getRow(['tar_tan_codigo' => $_POST['cod']]);
		
		if(!$rsTarjetaTransporte){
			
			echo json_encode(['status' => 1, 'error' => 'El codigo de la tarjeta no existe.']);
			exit();
			
		}
		
		if($rsTarjetaTransporte['tar_tan_uso'] != 1){
			
			echo json_encode(['status' => 1, 'error' => 'La tarjeta no esta aliada a ninguna ruta.']);
			exit();
		}
		
		
		$tblTransporteGestion = new Transportes_Ds_TransporteGestion();
		
		$params = '[{"take":100,"skip":0,"page":1,"pageSize":100,"filter":{"logic":"and","filters":[{"logic":"or","filters":[{"field":"tran_gest_estado","operator":"eq","value":2},{"field":"tran_gest_estado","operator":"eq","value":3}]},{"field":"tran_gest__tar_tan_codigo","operator":"eq","value":'.$_POST['cod'].'}]}}]';
		
		$rsTransporteGestion = $tblTransporteGestion->getListadoGestiones(json_decode($params));
		
		if(count($rsTransporteGestion['rs']) == 0){
			
			echo json_encode(['status' => 1, 'error' => 'No se encontro los datos de la ruta.']);
			exit();
		}
		
		
		
		$tblTransporteAsistencia = new Transportes_Ds_TransporteAsistencia();
		
		$rsTransporteAsistencia = $tblTransporteAsistencia->getRow(['tran_asis__tran_gest_id' => $rsTransporteGestion['rs'][0]['tran_gest_id'], 'tran_asis_estado' => 1]);
		
		if($rsTransporteAsistencia){
			
			$tblTransporteRuta = new Transportes_Ds_TransporteRuta();
			$rsTransporteRuta = $tblTransporteRuta->getAll();
			
			$rsTransporteAsistencia['tran_asis__tran_rut_id__origen'] = $rsTransporteRuta[array_search($rsTransporteAsistencia['tran_asis__tran_rut_id__origen'], array_column($rsTransporteRuta, 'tran_rut_id'))]['tran_rut_name'];
			$rsTransporteAsistencia['tran_asis__tran_rut_id__destino'] = $rsTransporteRuta[array_search($rsTransporteAsistencia['tran_asis__tran_rut_id__destino'], array_column($rsTransporteRuta, 'tran_rut_id'))]['tran_rut_name'];
			
		}
		
		echo json_encode(['status' => 2, 'success' => 'Registro encontrado.', 'gestion' => $rsTransporteGestion['rs'][0], 'asistencia' => $rsTransporteAsistencia]);
		exit();
		
	}
	
	public function completarRuta(){
		
		header('Content-Type: application/json');
		
		$datos = json_decode($_POST['datos']);
		
		$tblTransporteAsistencia = new Transportes_Ds_TransporteAsistencia();
		
		$fecha = new DateTime('now');
		
		$id = $datos->tran_asis_id;
		unset($datos->tran_asis_id);
		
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
	
	public function iniciarRuta(){
		
		header('Content-Type: application/json');
		
		$tblTransporteAsistencia = new Transportes_Ds_TransporteAsistencia();
		
		$rsTransporteAsistencia = $tblTransporteAsistencia->getRow(['tran_asis__tran_gest_id' => $_POST['id'], 'tran_asis_estado' => 0]);
		
		$fecha = new DateTime('now');
		
		$update = $tblTransporteAsistencia->update(['tran_asis_estado' => 1, 'tran_asis_localizacion_inicial' => $_POST['ubi'], 'tran_asis_fecha_inicial' => $fecha->format('Y-m-d H:i:s')], ['conditions' => 'tran_asis_id = ?', 'bind' => [$rsTransporteAsistencia['tran_asis_id']]]);
		
		if(!$update){
			
			echo json_encode(['status' => 1, 'error' => 'Hubo un error al empezar la ruta.']);
			exit();
		}
		
		$tblTransporteSeguimientoLocalizacion = new Transportes_Ds_TransporteSeguimientoLocalizacion();
		
		$tblTransporteSeguimientoLocalizacion->insert(['tran_seg_loc__tran_asis_id' => $rsTransporteAsistencia['tran_asis_id'], 'tran_seg_loc_coords' => $_POST['ubi']]);
		
		$tblTransporteGestion = new Transportes_Ds_TransporteGestion();
		
		$tblTransporteGestion->update(['tran_gest_estado' => 3], ['conditions' => 'tran_gest_id = ?', 'bind' => [$rsTransporteAsistencia['tran_asis__tran_gest_id']]]);
		
		echo json_encode(['status' => 2, 'success' => 'Iniciando Ruta...', 'codigo' => $rsTransporteAsistencia['tran_asis__tar_tan_codigo']]);
		exit();
		
	}
	
	public function registrarSeguimiento(){
		
		header('Content-Type: application/json');
		
		$tblTransporteSeguimientoLocalizacion = new Transportes_Ds_TransporteSeguimientoLocalizacion();
		
		$tblTransporteSeguimientoLocalizacion->insert(['tran_seg_loc__tran_asis_id' => $_POST['id'], 'tran_seg_loc_coords' => $_POST['ubi']]);
		
	}
	
}