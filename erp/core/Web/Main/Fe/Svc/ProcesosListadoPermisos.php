<?php
class Main_Fe_Svc_ProcesosListadoPermisos
{
	
	function __construct()
	{
		
		$this->meses = ['Enero' => 'January', 'Febrero' => 'February', 'Marzo' => 'March', 'Abril' => 'April', 'Mayo' => 'May', 'Junio' => 'June',
						'Julio' => 'July', 'Agosto' => 'August', 'Septiembre' => 'September', 'Octubre' => 'October', 'Noviembre' => 'November','Diciembre' => 'December'];
	}
	
	public function listadoPermiso()
	{
		$callback = $_GET['callback'];
		
		if ($_POST['params'] != '') {

			$params = json_decode($_POST['params']);

		}
		
		$tblPersonaPermiso = new Personas_Ds_PersonaPermiso();
		
		$rsPersonaPermiso = $tblPersonaPermiso->ListadoPermisos($_POST);
		
		//$tipoUsuarioModulo = (new Usuarios_Ds_UsuarioEmpresaLocalidadModuloPermiso())->getTipoUsuario($_SESSION[FE_USER_SESSION]['usu_id'], $_SESSION[FE_USER_SESSION]['__persona_empresa_entorno_trabajo']['emp_id'], $_SESSION[FE_USER_SESSION]['__persona_empresa_organizacion_entorno_trabajo']['emo_loc_id'], MOD_SUB_LISTADO_PERMISOS);
		
		if (count($rsPersonaPermiso['rs']) > 0) {
			foreach ($rsPersonaPermiso['rs'] as $key => $item) {
				
				$tool = '';
				
				//$tool .= '<a class="ui green basic label icon" data-content="Ver el Permiso" data-variation="green small" data-position="left center" onclick="VerPermiso('.$item['pep_id'].',1)"><i class="eye icon"></i></a>';	
				
				if($item['pep_estado'] <= 1){
					
					$tool .= '<a class="ui teal basic label icon" data-content="Editar el permiso" data-variation="teal small" data-position="left center" onclick="EditarPermiso('.$item['pep_id'].')"><i class="edit icon"></i></a>';
					$tool .= '<a class="ui red basic label icon" data-content="Eliminar el Permiso" data-variation="red small" data-position="left center" onclick="EliminarPermiso('.$item['pep_id'].')"><i class="trash icon"></i></a>';
				}
				
				if($item['pep_estado'] == 0){
					
					$tool .= '<a class="ui violet basic label icon" data-content="Ingresar Permiso" data-variation="violet small" data-position="left center" onclick="IngresarPermiso('.$item['pep_id'].')" ><i class="sign out alternate icon"></i></a>';
					
				}
				
				$rsPersonaPermiso['rs'][$key]['tool'] = $tool;
				
			}
		}
		
		$response = ['data' => $rsPersonaPermiso['rs'], 'count' => $rsPersonaPermiso['total']];

		echo $callback . '(' . json_encode($response) . ')';
	}

	public function contenidoNuevoPermiso()
	{
		echo Main_Fe_Wgt_ContenidoNuevoPermiso::render();
	}

	public function contenidoEditarPermiso()
	{
		echo Main_Fe_Wgt_ContenidoEditarPermiso::render();
	}

	public function contenidoVerPermiso()
	{
		echo Main_Fe_Wgt_ContenidoVerPermiso::render();
	}
	
	public function EliminarPermiso(){
		
		header('Content-Type: application/json');
		
		$tblPersonaPermiso = new Personas_Ds_PersonaPermiso();
		
		$rsPersonaPermiso = $tblPersonaPermiso->update(['pep_eliminado' => 1,'pep_estado' => 4], ['conditions' => 'pep_id = ?', 'bind' => [$_POST['_id']]]);
		
		if(!$rsPersonaPermiso){
			
			echo json_encode(['status' => 1, 'error' => 'Hubo un error al eliminar el permiso.']);
			exit();
			
		}
		
		echo json_encode(['status' => 2, 'success' => 'Eliminar permiso... Completo.']);
		exit();
		
	}
	
	public function IngresarPermiso(){
		
		header('Content-Type: application/json');
		
		/*$tblPersonaPermiso = new Personas_Ds_PersonaPermiso();
    
    	$rsPermiso = $tblPersonaPermiso->ListadoPermisos(['pep_id' => $_POST['_id']])['rs'][0];
    	
    	$rsPermiso['tpe_nombre'] = htmlentities($rsPermiso['tpe_nombre'], ENT_QUOTES | ENT_HTML5, 'UTF-8');
    	$rsPermiso['pep_motivo'] = htmlentities($rsPermiso['pep_motivo'], ENT_QUOTES | ENT_HTML5, 'UTF-8');
    	
    	setlocale(LC_TIME, 'es_ES.UTF-8');
    	$fecha = new Datetime($rsPermiso['pep_fecha_updated_']);
    	$rsPermiso['pep_fecha_updated_'] = htmlentities(strftime("%A %d de %B %Y a las ", $fecha->getTimestamp()), ENT_QUOTES | ENT_HTML5, 'UTF-8'). $fecha->format('h:m A'); 
    
		$mailer = new Fw_Fe_Svc_Mailer();
		$mailer->CharSet = 'UTF-8';
	    $mailer->setAddress([['email' => 'carlozzxx12345@hotmail.com', 'alias' => 'Alias']]);
	    $mailer->setSubject(bmgUtfToIso('Notificación: Permisos - Sistema ' . APP_TITLE_HEADER));
	    
	    
	    $volt = new Volt();
	    $volt->rsPermiso = $rsPermiso;
	    $volt->titulo = 'Permisos: Nuevo Permiso Ingresado';
	    $volt->para = 'ROOT ROOT ROOT';
	    $volt->link = BASE_WEB_ROOT . '/#main/comisiones-permisos?id='.$_POST['_id'];
	    $htmlMail = $volt->render(CRUD_ROOT . DS . 'tpl' . DS . 'mail_contenido_permiso_ingresado.tpl');
	    //var_dump($htmlMail); exit();
	    $mailer->setBodyHtml($htmlMail);
	    $mailer->sendMail();*/
		
		$tblPersonaPermiso = new Personas_Ds_PersonaPermiso();
		
		$rsPersonaPermiso = $tblPersonaPermiso->update(['pep_estado' => 1], ['conditions' => 'pep_id = ?', 'bind' => [$_POST['_id']]]);
		
		if(!$rsPersonaPermiso){
			
			echo json_encode(['status' => 1, 'error' => 'Hubo un error al ingresar el permiso.']);
			exit();
			
		}
		
		echo json_encode(['status' => 2, 'success' => 'Ingresar permiso... Completo.']);
		exit();
		
	}
	
	public function AprobarPermiso(){
		
		header('Content-Type: application/json');
		
		$tblPersonaPermiso = new Personas_Ds_PersonaPermiso();
		$fecha = new DateTime('now');
		
		$rsPersonaPermiso = $tblPersonaPermiso->update([
			'pep_estado' => 2, 
			'pep_fecha_accion' => $fecha->format('Y-m-d'), 
			'pep_hora_accion' => $fecha->format('H:i:s'), 
			'pep_prs_id_accion' => $_SESSION[FE_USER_SESSION]['__persona']['prs_id']
		], ['conditions' => 'pep_id = ?', 'bind' => [$_POST['_id']]]);
		
		if(!$rsPersonaPermiso){
			
			echo json_encode(['status' => 1, 'error' => 'Hubo un error al aprobar el permiso.']);
			exit();
			
		}
		
		echo json_encode(['status' => 2, 'success' => 'Aprobar permiso... Completo.']);
		exit();
		
	}
	
	public function RechazarPermiso(){
		
		header('Content-Type: application/json');
		
		$tblPersonaPermiso = new Personas_Ds_PersonaPermiso();
		$fecha = new DateTime('now');
		
		$rsPersonaPermiso = $tblPersonaPermiso->update([
			'pep_estado' => 3,
			'pep_fecha_accion' => $fecha->format('Y-m-d'), 
			'pep_hora_accion' => $fecha->format('H:i:s'), 
			'pep_prs_id_accion' => $_SESSION[FE_USER_SESSION]['__persona']['prs_id']
		], ['conditions' => 'pep_id = ?', 'bind' => [$_POST['_id']]]);
		
		if(!$rsPersonaPermiso){
			
			echo json_encode(['status' => 1, 'error' => 'Hubo un error al rechazar el permiso.']);
			exit();
			
		}
		
		echo json_encode(['status' => 2, 'success' => 'Rechazar permiso... Completo.']);
		exit();
		
	}
	
	public function CambiarTipoPermiso(){
		
		header('Content-Type: application/json');
		
		$tblPersonaPermiso = new Personas_Ds_PersonaPermiso();
		
		$rsPersonaPermiso = $tblPersonaPermiso->update(['pep_tpe_id' => $_POST['_tipo']], ['conditions' => 'pep_id = ?', 'bind' => [$_POST['_id']]]);
		
		if(!$rsPersonaPermiso){
			
			echo json_encode(['status' => 1, 'error' => 'Hubo un error al cambiar el tipo de permiso']);
			exit();
			
		}
		
		$tblTipoPermiso = new Main_Ds_TipoPermiso();
		$rsTipoPermiso = $tblTipoPermiso->getRow(['tpe_id' => $_POST['_tipo']]);
			
		echo json_encode(['status' => 2, 'success' => 'Se cambio el tipo de permiso con exito.', 'tipoPermiso' => $rsTipoPermiso]);
		exit();
		
	}
	
	public function verPermiso(){
		
		header('Content-Type: application/json');
		
		$tblPersonaPermiso = new Personas_Ds_PersonaPermiso();
		
		$rsPersonaPermiso = $tblPersonaPermiso->getRow(['pep_id' => $_POST['_id']]);
		
		if(!$rsPersonaPermiso){
			
			echo json_encode(['status' => 1, 'error' => 'No se encontro el permiso']);
			exit();
		}
		
		if($rsPersonaPermiso['pep_tpe_id'] != null){
			
			$tblTipoPermiso = new Main_Ds_TipoPermiso();
			
			$rsTipoPermiso = $tblTipoPermiso->getRow(['tpe_id' => $rsPersonaPermiso['pep_tpe_id']]);
			
			$rsPersonaPermiso['tpe_nombre'] = $rsTipoPermiso['tpe_nombre'];
			
		}
		
		if($rsPersonaPermiso['pep_ubg_id_origen'] != null){
			
			$tblUbigeo = new Main_Ds_Ubigeo();
			
			$rsUbigeo = $tblUbigeo->getRow(['ubg_id' => $rsPersonaPermiso['pep_ubg_id_origen']]);
			
			$rsPersonaPermiso['pep_ubg_id_origen_name'] = $rsUbigeo['ubg_nombre'];
			
		}
		
		if($rsPersonaPermiso['pep_ubg_id_destino'] != null){
			
			$tblUbigeo = new Main_Ds_Ubigeo();
			
			$rsUbigeo = $tblUbigeo->getRow(['ubg_id' => $rsPersonaPermiso['pep_ubg_id_destino']]);
			
			$rsPersonaPermiso['pep_ubg_id_destino_name'] = $rsUbigeo['ubg_nombre'];
			
		}
		
		$tblPersonaPermisoFileAdjunto = new Personas_Ds_PersonaPermisoFileAdjunto();
		
		$rsPersonaPermisoFileAdjunto = $tblPersonaPermisoFileAdjunto->getAll(['pep_file__pep_id' => $rsPersonaPermiso['pep_id']]);
		
		
		echo json_encode(['status' => 2, 'success' => 'Permiso encontrado.', 'permiso' => $rsPersonaPermiso, 'files' => $rsPersonaPermisoFileAdjunto]);
		exit();
		
	}
	
	public function registroPermiso(){
		
		header('Content-Type: application/json');
		
		$datos = json_decode($_POST['datos']);
		
		if($datos->pep_fecha_inicio){
			
			$datos->pep_fecha_inicio_texto = $datos->pep_fecha_inicio;
			
			$explode = explode(' ', str_replace(',', '', $datos->pep_fecha_inicio));
			
			$datos->pep_fecha_inicio = DateTime::createFromFormat('d F Y', $explode[1].$this->meses[$explode[3]].$explode[4]);
			
		}
		
		if($datos->pep_fecha_fin){
			
			$datos->pep_fecha_fin_texto = $datos->pep_fecha_fin;
			
			$explode = explode(' ', str_replace(',', '', $datos->pep_fecha_fin));
			
			$datos->pep_fecha_fin = DateTime::createFromFormat('d F Y', $explode[1].$this->meses[$explode[3]].$explode[4]);
			
		}else{
			$datos->pep_fecha_fin = $datos->pep_fecha_inicio;
			$datos->pep_fecha_fin_texto = $datos->pep_fecha_inicio_texto;
		}
		
		if($datos->pep_hora_inicio){
			
			$datos->pep_hora_inicio_texto = $datos->pep_hora_inicio;
			
			$datos->pep_hora_inicio = DateTime::createFromFormat('g:i A', $datos->pep_hora_inicio);
		}else{
			$datos->pep_hora_inicio_texto = '';
		}
		
		if($datos->pep_hora_fin){
			
			$datos->pep_hora_fin_texto = $datos->pep_hora_fin;
			
			$datos->pep_hora_fin = DateTime::createFromFormat('g:i A', $datos->pep_hora_fin);
		}else{
			$datos->pep_hora_fin_texto = '';
		}
		
		if($datos->pep_fecha_fin && $datos->pep_fecha_inicio > $datos->pep_fecha_fin){
			
			echo json_encode(['status' => 1, 'error' => '<b>La fecha final no puede ser menor a la fecha inicial.</b>']);
			exit();
			
		}
		
		if($datos->pep_tpe_id == 6){
			
			if($datos->pep_ubg_id_origen == $datos->pep_ubg_id_destino){
				
				echo json_encode(['status' => 1, 'error' => '<b>No pueden ser el mismo lugar.</b>']);
				exit();
				
			}
		}
		
		if($datos->pep_tpe_id == 4 || $datos->pep_tpe_id == 7){
			
			if($datos->pep_hora_inicio >= $datos->pep_hora_fin){
				
				echo json_encode(['status' => 1, 'error' => '<b>La hora final no puede ser menor o igual a la hora inicio.</b>']);
				exit();
			}
			
			$diferenciaHora = $datos->pep_hora_inicio->diff($datos->pep_hora_fin);
			
			if(($diferenciaHora->h > 4 || ($diferenciaHora->h == 4 && $diferenciaHora->i > 0 )) && $datos->pep_tpe_id == 4){
				
				echo json_encode(['status' => 1, 'error' => '<b>Puedes registrar como maximo 4 horas por permiso.</b>']);
				exit();
			}
			
			if($diferenciaHora->h > 0){
				
				$datos->pep_hora_diferencia .= ($diferenciaHora->h == 1) ? $diferenciaHora->h.' Hora ' : $diferenciaHora->h. ' Horas ';
			}
			
			if($diferenciaHora->i > 0){
				
				$datos->pep_hora_diferencia .= ($diferenciaHora->i == 1) ? $diferenciaHora->i.' Minuto ' : $diferenciaHora->i. ' Minutos ';
			}
			
			if($diferenciaHora->s > 0){
				
				$datos->pep_hora_diferencia .= ($diferenciaHora->s == 1) ? $diferenciaHora->s.' Segundo ' : $diferenciaHora->s. ' Segundos ';
			}
			
		}
		
		$diferenciaFecha = $datos->pep_fecha_inicio->diff($datos->pep_fecha_fin);
		$diferenciaFecha->d = $diferenciaFecha->d + 1;
		
		if($diferenciaFecha->y > 0){
			
			$datos->pep_fecha_diferencia .= ($diferenciaFecha->y == 1) ? $diferenciaFecha->y.' Año ' : $diferenciaFecha->y.' Años ';
		}
		
		if($diferenciaFecha->m > 0){
			
			$datos->pep_fecha_diferencia .= ($diferenciaFecha->m == 1) ? $diferenciaFecha->m.' Mes ' : $diferenciaFecha->m.' Meses ';
		}
		
		if($diferenciaFecha->d > 0){
			
			$datos->pep_fecha_diferencia .= ($diferenciaFecha->d == 1) ? $diferenciaFecha->d.' Dia ' : $diferenciaFecha->d.' Dias ';
		}
		
		if($datos->pep_fecha_inicio){
			$datos->pep_fecha_inicio = $datos->pep_fecha_inicio->format('Y-m-d');
		}
		
		if($datos->pep_fecha_fin){
			$datos->pep_fecha_fin = $datos->pep_fecha_fin->format('Y-m-d');
		}
		
		if($datos->pep_hora_inicio){
			$datos->pep_hora_inicio = $datos->pep_hora_inicio->format('H:i:s');
		}
		
		if($datos->pep_hora_fin){
			$datos->pep_hora_fin = $datos->pep_hora_fin->format('H:i:s');
		}

		$filesAdjuntos = [
			'pep_file_nombre' => $datos->pep_file_nombre,
			'pep_file_extencion' => $datos->pep_file_extencion,
			'pep_file_temp' => $datos->pep_file_temp
		];
		
		unset($datos->pep_file_nombre);
		unset($datos->pep_file_extencion);
		unset($datos->pep_file_temp);
		unset($datos->NI_fileAdjunto);
		
		$tblPersonaPermiso = new Personas_Ds_PersonaPermiso();
		
		$sql = new Fw_Ds_Select();
		
		$sql->select()
			->from(['_pep' => TBL_PERSONA_PERMISO])
			->where('pep_estado in (1,2)', [], false)
			->where('pep_prs_id = :persona', ['persona' => $_SESSION[FE_USER_SESSION]['__persona']['prs_id']], true);
			
			if($datos->pep_id){
				$sql->where('pep_id != :id', ['id' => $datos->pep_id], true);
			}
			
			if($datos->pep_fecha_inicio){
				
				$sql->where('pep_fecha_inicio <= :inicio AND pep_fecha_fin >= :inicio', ['inicio' => $datos->pep_fecha_inicio], true);
				
			}
			
			if($datos->pep_hora_final){
				
				$sql->where('pep_fecha_inicio <= :final AND pep_fecha_fin >= :final', ['final' => $datos->pep_fecha_inicio], true);
				
			}
			
		$sql->prepare();
		
		$validPermiso = $sql->fetchRow();
		
		if($validPermiso){
			
			echo json_encode(['status' => 1, 'error' => '<b>Las fechas del permiso, se cruzan con otro permiso registrado.</b> <a class="ui tag teal label" onClick="VerPermiso('.$validPermiso['pep_id'].', 1);">Ver Permiso</a>']);
			exit();
		}
		
		
		$fecha = new DateTime('now');
		
		$datos->pep_prs_id = $_SESSION[FE_USER_SESSION]['__persona']['prs_id'];
		$datos->pep_usu_id = $_SESSION[FE_USER_SESSION]['usu_id'];
		$datos->pep_fecha_registro = $fecha->format('Y-m-d');
		$datos->pep_hora_registro = $fecha->format('H:i:s');
		
		if($datos->pep_id){
			
			$idPersonaPermiso = $datos->pep_id;
			unset($datos->pep_id);
			
			$rsPersonaPermiso = $tblPersonaPermiso->update((array)$datos, ['conditions' => 'pep_id = ?', 'bind' => [$idPersonaPermiso]]);
			
			if(!$rsPersonaPermiso){
				
				echo json_encode(['status' => 1, 'error' => 'Hubo un error al actualizar el permiso, intentelo de nuevo.']);
				exit();
			}
		}else{
			$idPersonaPermiso = $tblPersonaPermiso->insert((array)$datos);	
		}

		if(!$idPersonaPermiso){
			
			echo json_encode(['status' => 1, 'error' => 'Hubo un error al registrar el permiso, intentelo de nuevo.']);
			exit();
		}
		
		if($filesAdjuntos['pep_file_temp'] != ''){
			
			$tblPersonaPermisoFileAdjunto = new Personas_Ds_PersonaPermisoFileAdjunto();
			
			$explode_file_temp = explode(',', $filesAdjuntos['pep_file_temp']);
			$explode_file_name = explode(',', $filesAdjuntos['pep_file_nombre']);
			$explode_file_ext = explode(',', $filesAdjuntos['pep_file_extencion']);
			
			foreach($explode_file_temp as $key => $file){
				
				$data = [
					'pep_file__pep_id' => $idPersonaPermiso,
					'pep_file_temp' => $explode_file_temp[$key],
					'pep_file_nombre' => $explode_file_name[$key],
					'pep_file_extencion' => $explode_file_ext[$key]
				];
				
				$rsPersonaPermisoFileAdjunto = $tblPersonaPermisoFileAdjunto->insert($data);
				
				if($rsPersonaPermisoFileAdjunto){
					
					@rename(DATA_DIR . DS . 'tmp' . DS . $explode_file_temp[$key].'.'.$explode_file_ext[$key], DATA_DIR . DS . 'file' . DS . 'incidencia_adjunto' . DS . 'pep_file_' . $rsPersonaPermisoFileAdjunto . '.' . $explode_file_ext[$key]);
					
				}
			}
		}
		
		echo json_encode(['status' => 2, 'success' => 'Se registro con exito']);
		exit();
	}

	public function guardarPermiso()
	{
		header('Content-Type: application/json');

		$tblPersonaPermiso = new Personas_Ds_PersonaPermiso();

		if ($_POST['RP_iptTipoPermiso'] == '') {
			$error['RP_iptTipoPermiso'] = 'Seleccion el tipo de permiso';
		} else {
			if ($_POST['RP_iptTipoPermiso'] == 6) //viajes por comision
			{
				if ($_POST['RP_iptLugarOrigen'] == 0) {
					$error['RP_iptLugarOrigen'] = 'Selecccione una opción';
				}

				if ($_POST['RP_iptLugarDestino'] == 0) {
					$error['RP_iptLugarDestino'] = 'Selecccione una opción';
				}

				if (($_POST['RP_iptLugarOrigen'] != 0 && $_POST['RP_iptLugarDestino'] != 0) && ($_POST['RP_iptLugarOrigen'] == $_POST['RP_iptLugarDestino'])) {
					$error['RP_iptLugarOrigen'] = 'No pueden ser el origen y el destino';
					$error['RP_iptLugarDestino'] = 'No pueden ser el origen y el destino';
				}
			} elseif ($_POST['RP_iptTipoPermiso'] == 4) {
				if ($_POST['RP_iptHoraInicio'] != '' || $_POST['RP_iptHoraFin'] != '') {
					$horaInicio = strtotime($_POST['RP_iptHoraInicio']);
					$horaFin = strtotime($_POST['RP_iptHoraFin']);

					if ($horaInicio >= $horaFin) {
						$error['RP_iptHoraInicio'] = 'La hora no puede ser mayor';
						$error['RP_iptHoraFin'] = 'La hora no puede ser menor';
					}
				} else {
					$error['RP_iptHoraInicio'] = 'Seleccione un horario';
					$error['RP_iptHoraFin'] = 'Seleccione un horario';
				}
			}
		}

		if ($_POST['RP_iptFechaInicio'] == '') {
			$error['RP_iptFechaInicio'] = 'Selecccione la fecha de inicio';
		}

		if ($_POST['RP_iptFechaFin'] == '') {
			$error['RP_iptFechaFin'] = 'Seleccione la fecha final';
		}

		if ($_POST['RP_iptMotivo'] == '') {
			$error['RP_iptMotivo'] = 'Ingrese el motivo';
		}

		if ($_POST['RP_iptFechaInicio'] != '' && $_POST['RP_iptFechaFin'] != '') {

			if ($_POST['RP_iptTipoPermiso'] == 4) {
				$fechaInicioCompose = $_POST['RP_iptFechaInicio'] . ' ' . $_POST['RP_iptHoraInicio'];
				$fechaFinCompose = $_POST['RP_iptFechaInicio'] . ' ' . $_POST['RP_iptHoraFin'];
			} else {
				$fechaInicioCompose = $_POST['RP_iptFechaInicio'] . ' 00:00';
				$fechaFinCompose = $_POST['RP_iptFechaFin'] . ' 23:59';
			}

			//if($tblPersonaPermiso->validarCruceFechasPermiso($_POST['RP_iptFechaInicio'], $_POST['RP_iptFechaFin']))
			if ($tblPersonaPermiso->validarCruceFechasPermiso($fechaInicioCompose, $fechaFinCompose)) {
				$error['RP_iptFechaInicio'] = 'El rango de fecha no es valido';
				$error['RP_iptFechaFin'] = 'El rango de fecha no es valido';
			}
		}

		if (count($error) > 0) {
			$response = ['status' => 1, 'error' => $error];
			echo json_encode($response);
			exit();
		}

		//$fechaInicio = DateTime::createFromFormat('d/m/Y H:i', $_POST['RP_iptFechaInicio']);
		//$fechaFin = DateTime::createFromFormat('d/m/Y H:i', $_POST['RP_iptFechaFin']);

		$fechaInicio = DateTime::createFromFormat('d/m/Y H:i', $fechaInicioCompose);
		$fechaFin = DateTime::createFromFormat('d/m/Y H:i', $fechaFinCompose);
		$fechaHoy = new DateTime();

		if ($fechaFin < $fechaInicio) {
			$error['RP_iptFechaFin'] = 'La fecha final no puede ser menor que la fecha de inicio';
		}

		if (count($error) > 0) {
			$response = ['status' => 1, 'error' => $error];
			echo json_encode($response);
			exit();
		}

		$tblPersonaPermiso = new Personas_Ds_PersonaPermiso();

		$dataPermiso = [
			'pep_prs_id' => $_SESSION[FE_USER_SESSION]['__persona']['prs_id'],
			'pep_usu_id' => $_SESSION[FE_USER_SESSION]['usu_id'],
			'pep_tpe_id' => $_POST['RP_iptTipoPermiso'],
			'pep_fecha_inicio' => $fechaInicio->format('Y-m-d'),
			'pep_hora_inicio' => $fechaInicio->format('H:i:s'),
			'pep_fecha_fin' => $fechaFin->format('Y-m-d'),
			'pep_hora_fin' => $fechaFin->format('H:i:s'),
			'pep_fecha_registro' => $fechaHoy->format('Y-m-d'),
			'pep_hora_registro' => $fechaHoy->format('H:i:s'),
			'pep_motivo'	=> $_POST['RP_iptMotivo']
		];

		if ($_POST['RP_iptLugarOrigen'] > 0 && $_POST['RP_iptLugarDestino'] > 0) {
			$dataPermiso['pep_ubg_id_origen'] = $_POST['RP_iptLugarOrigen'];
			$dataPermiso['pep_ubg_id_destino'] = $_POST['RP_iptLugarDestino'];
		}

		$idPersonaPermiso = $tblPersonaPermiso->insert($dataPermiso);

		//registro sucesos
		global $scs;

		//registro notificacion
		global $ntf;

		/*registrar suceso*/ //ojo con los datos de empresa y almacen
		$idSuceso = $scs->registrarSuceso(PROC_ASISTENCIA_PERMISO, $idPersonaPermiso, HITO_ASISTENCIA_PERMISO_INGRESADO, $_SESSION[FE_USER_SESSION]['__persona_empresa']['emp_id'], $_SESSION[FE_USER_SESSION]['__persona_empresa_area']['ema_id']);

		if ($idSuceso !== FALSE) {
			$ntf->notificarIngresoPermiso($idSuceso, $idPersonaPermiso);

			//notificar via correo
			exec('php -f ' . DOC_ROOT . DS . 'crud' . DS . "crudSendMailPermisos.php " . $idPersonaPermiso . " >/dev/null 2>&1 &");

			//notificar a los  usuarios administradores
			if ($_POST['RP_iptTipoPermiso'] == 5 or $_POST['RP_iptTipoPermiso'] == 6) // cuando son permisos por vacaciones o por viaje por comisión
			{
				//enviar los correos respectivos					
				exec('php -f ' . DOC_ROOT . DS . 'crud' . DS . "crudSendMailPermisosVacacionesViajeComision.php " . $idPersonaPermiso . " >/dev/null 2>&1 &");

				$ntf->notificarIngresoPermisoAdministrador($idSuceso, $idPersonaPermiso);
			}
		}

		$response = ['status' => 2];
		echo json_encode($response);
		exit();
	}

	public function actualizarPermiso()
	{
		header('Content-Type: application/json');

		if ($_POST['RP_iptTipoPermisoEdit'] == '') {
			$error['RP_iptTipoPermisoEdit'] = 'Seleccion el tipo de permiso';
		} else {
			if ($_POST['RP_iptTipoPermisoEdit'] == 6) //viajes por comision
			{
				if ($_POST['RP_iptLugarOrigenEdit'] == 0) {
					$error['RP_iptLugarOrigenEdit'] = 'Selecccione una opción';
				}

				if ($_POST['RP_iptLugarDestinoEdit'] == 0) {
					$error['RP_iptLugarDestinoEdit'] = 'Selecccione una opción';
				}

				if (($_POST['RP_iptLugarOrigenEdit'] != 0 && $_POST['RP_iptLugarDestinoEdit'] != 0) && ($_POST['RP_iptLugarOrigenEdit'] == $_POST['RP_iptLugarDestinoEdit'])) {
					$error['RP_iptLugarOrigenEdit'] = 'No pueden ser el origen y el destino';
					$error['RP_iptLugarDestinoEdit'] = 'No pueden ser el origen y el destino';
				}
			} elseif ($_POST['RP_iptTipoPermisoEdit'] == 4) {
				if ($_POST['RP_iptHoraInicioEdit'] != '' || $_POST['RP_iptHoraFinEdit'] != '') {
					$horaInicio = strtotime($_POST['RP_iptHoraInicioEdit']);
					$horaFin = strtotime($_POST['RP_iptHoraFinEdit']);

					if ($horaInicio >= $horaFin) {
						$error['RP_iptHoraInicioEdit'] = 'La hora no puede ser mayor';
						$error['RP_iptHoraFinEdit'] = 'La hora no puede ser menor';
					}
				} else {
					$error['RP_iptHoraInicioEdit'] = 'Seleccione un horario';
					$error['RP_iptHoraFinEdit'] = 'Seleccione un horario';
				}
			}
		}

		if ($_POST['RP_iptFechaInicioEdit'] == '') {
			$error['RP_iptFechaInicioEdit'] = 'Selecccione la fecha de inicio';
		}

		if ($_POST['RP_iptFechaFinEdit'] == '') {
			$error['RP_iptFechaFinEdit'] = 'Seleccione la fecha final';
		}

		if ($_POST['RP_iptMotivoEdit'] == '') {
			$error['RP_iptMotivoEdit'] = 'Ingrese el motivo';
		}

		if (count($error) > 0) {
			$response = ['status' => 1, 'error' => $error];
			echo json_encode($response);
			exit();
		}

		if ($_POST['RP_iptTipoPermisoEdit'] == 4) {
			$fechaInicioCompose = $_POST['RP_iptFechaInicioEdit'] . ' ' . $_POST['RP_iptHoraInicioEdit'];
			$fechaFinCompose = $_POST['RP_iptFechaInicioEdit'] . ' ' . $_POST['RP_iptHoraFinEdit'];
		} else {
			$fechaInicioCompose = $_POST['RP_iptFechaInicioEdit'] . ' 00:00';
			$fechaFinCompose = $_POST['RP_iptFechaFinEdit'] . ' 23:59';
		}

		//$fechaInicio = DateTime::createFromFormat('d/m/Y H:i', $_POST['RP_iptFechaInicioEdit']);
		//$fechaFin = DateTime::createFromFormat('d/m/Y H:i', $_POST['RP_iptFechaFinEdit']);			

		$fechaInicio = DateTime::createFromFormat('d/m/Y H:i', $fechaInicioCompose);
		$fechaFin = DateTime::createFromFormat('d/m/Y H:i', $fechaFinCompose);

		if ($fechaFin < $fechaInicio) {
			$error['RP_iptFechaFinEdit'] = 'La fecha final no puede ser menor que la fecha de inicio';
		}

		if (count($error) > 0) {
			$response = ['status' => 1, 'error' => $error];
			echo json_encode($response);
			exit();
		}

		$tblPersonaPermiso = new Personas_Ds_PersonaPermiso();

		$dataPermiso = [
			'pep_tpe_id' => $_POST['RP_iptTipoPermisoEdit'],
			'pep_fecha_inicio' => $fechaInicio->format('Y-m-d'),
			'pep_hora_inicio' => $fechaInicio->format('H:i:s'),
			'pep_fecha_fin' => $fechaFin->format('Y-m-d'),
			'pep_hora_fin' => $fechaFin->format('H:i:s'),
			'pep_motivo'	=> $_POST['RP_iptMotivoEdit']
		];

		if ($_POST['RP_iptLugarOrigenEdit'] > 0 && $_POST['RP_iptLugarDestinoEdit'] > 0) {
			$dataPermiso['pep_ubg_id_origen'] = $_POST['RP_iptLugarOrigenEdit'];
			$dataPermiso['pep_ubg_id_destino'] = $_POST['RP_iptLugarDestinoEdit'];
		}

		$tblPersonaPermiso->update($dataPermiso, ['conditions' => 'pep_id = ?', 'bind' => [$_POST['RP_iptIdPermisoEdit']]]);

		$response = ['status' => 2];
		echo json_encode($response);
		exit();
	}

	public function anularPermiso()
	{
		header('Content-Type: application/json');

		if ($_POST['idPermiso'] != '') {
			$tblPersonaPermiso = new Personas_Ds_PersonaPermiso();

			$fechaHoy = new DateTime();

			$dataUpdate = [
				'pep_estado' => 4,
				'pep_fecha_accion' => $fechaHoy->format('Y-m-d'),
				'pep_hora_accion' => $fechaHoy->format('H:i:s')
			];

			$tblPersonaPermiso->update($dataUpdate, ['conditions' => 'pep_id = ?', 'bind' => [$_POST['idPermiso']]]);
		}

		//registro sucesos
		global $scs;
		global $ntf;

		/*registrar suceso*/ //ojo con los datos de empresa y almacen
		$idSuceso = $scs->registrarSuceso(PROC_ASISTENCIA_PERMISO, $_POST['idPermiso'], HITO_ASISTENCIA_PERMISO_ANULADO, $_SESSION[FE_USER_SESSION]['__persona_empresa']['emp_id'], $_SESSION[FE_USER_SESSION]['__persona_empresa_area']['ema_id']);
		$ntf->actualizarNotificacionPorIdPermiso($_POST['idPermiso']);

		$response = ['status' => 2];
		echo json_encode($response);
		exit();
	}

	public function jsonEstados()
	{
		header('Content-Type: application/json');
		
		$jsonEstado[] = ['id' => '0', 'name' => 'Registrado'];
		$jsonEstado[] = ['id' => '1', 'name' => 'Pendiente'];
		$jsonEstado[] = ['id' => '2', 'name' => 'Aprobado'];
		$jsonEstado[] = ['id' => '3', 'name' => 'Rechazado'];
		$jsonEstado[] = ['id' => '4', 'name' => 'Anulado'];

		echo json_encode($jsonEstado);
	}

	public function jsonTipos()
	{
		header('Content-Type: application/json');

		$tblTiposPermisos = new Main_Ds_TipoPermiso();

		$rsTiposPermisos = $tblTiposPermisos->getAll();

		$jsnTipos = [];

		if (count($rsTiposPermisos) > 0) {
			foreach ($rsTiposPermisos as $tipo) {
				$jsnTipos[] = ['id' => $tipo['tpe_id'], 'name' => $tipo['tpe_nombre']];
			}
		}

		echo json_encode($jsnTipos);
	}
	
	public function jsonUbigeo()
	{
		header('Content-Type: application/json');
		
		$callback = $_GET['callback'];
		
		$tblUbigeo = new Main_Ds_Ubigeo();
		
		$rsUbigeo = $tblUbigeo->getListaNivel(1);
		
		echo $callback . '(' . json_encode($rsUbigeo) . ')';
	}
	
	public function listTipos(){
		
		header('Content-Type: application/json');
		
		$callback = $_GET['callback'];

		$tblTiposPermisos = new Main_Ds_TipoPermiso();

		$rsTiposPermisos = $tblTiposPermisos->getAll();

		echo $callback . '(' . json_encode($rsTiposPermisos) . ')';
		
	}
}
