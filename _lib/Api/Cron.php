<?php

namespace Api;

class Cron{

	public function getProceso($proceso=""){

		if( !empty($proceso) ){

			global $db;

			$select = $db->select()
						 ->from( TBL_CRON )
						 ->where('cron_id=?',$proceso);

			$cronProceso = $db->fetchRow( $select );

			if( $cronProceso ){
				return $cronProceso;
			}else{
				return false;
			}

		}else{
			return false;
		}
	}

	public function getEstadoProceso($proceso=""){

		if( Cron::getProceso( $proceso ) ){

			global $db;

			$select = $db->select()
						 ->from( TBL_CRON )
						 ->where('cron_id=?',$proceso);

			$cronProceso = $db->fetchRow( $select );

			return $cronProceso->fw_cron_estado_cest_id;

		}else{
			return false;
		}
	}

	public function cambiarEstadoProceso($proceso="",$estado="",$apiKey="",$observacion=""){

		if( Cron::getProceso( $proceso ) && $estado!="" ){

				global $db;

				$where    = $db->quoteInto('cron_id=?',$proceso);

				$data     = array('fw_cron_estado_cest_id'=>$estado);
          		
          		if($apiKey!=""){
					$data['cron_api_key'] = $apiKey;
				}	

          		$affected = $db->update(TBL_CRON, $data, $where);

          		Cron::agregarProcesoToLog($proceso,$estado,$observacion);

		}else{

			return false;
		}
	}

	private function agregarProcesoToLog($proceso="",$estado="",$observacion=""){

		$dataProceso = Cron::getProceso( $proceso );

		if( $dataProceso ){

			global $db;
			global $date;

			$select = $db->select()
						 ->from( TBL_CRON_ESTADO )
						 ->where('cest_id=?',$estado );

			$estadoProceso = $db->fetchRow( $select );

			$now =  $date;
			$fecha = $now->get('yyyy-MM-dd');
			$hora  = $now->get('HH:mm:ss');

			if(is_array($observacion) && $observacion != ""){
				$principalObservacion = $observacion['clog_error_mensaje'];
			}else{
				$principalObservacion = $observacion;
			}

			$row   = array(
							'fw_cron_cron_id'		=>$dataProceso->cron_id,
							'clog_nombre_proceso'	=>$dataProceso->cron_nombre,
							'fw_cron_estado_cest_id'=>$estadoProceso->cest_id,
							'clog_estado'			=>$estadoProceso->cest_nombre,
							'clog_fecha_inicio'		=>$fecha,
							'clog_hora_inicio'		=>$hora,
							'clog_observacion'		=>$principalObservacion
					);

			$clog_id = $db->insert(TBL_CRON_LOG, $row);

			if($estadoProceso->cest_id == CREST_ERROR){

				if($clog_id > 0)
			    {
			        $observacion['fw_cron_log_clog_id'] = $db->lastInsertId();
			        $db->insert(TBL_CRON_LOG_ERROR, $observacion);
			    }

			}

			
		}else{
			return false;
		}
	}

	private function obtenerDataException($exception=""){

		if($exception!=""){

			if(is_object($exception)){

				$row = array(	
							'clog_error_mensaje'=>$exception->getMessage(),
							'clog_error_codigo'=>$exception->getCode(),
							'clog_error_archivo'=>$exception->getFile(),
							'clog_error_linea'=>$exception->getLine(),
							'clog_error_trace'=>$exception->getTrace(),
							'clog_error_traceString'=>$exception->getTraceAsString()

				);

			}else{
				$row = array(	
							'clog_error_mensaje'=>$exception,
							'clog_error_codigo'=>'----',
							'clog_error_archivo'=>'----',
							'clog_error_linea'=>'----',
							'clog_error_trace'=>'----',
							'clog_error_traceString'=>'----'

						);
			}

			

			return $row;
		}
	}

	private function obtenerDataTempProceso($proceso=""){
		if( Cron::getProceso( $proceso )){

			global $db;

			$select = $db->select()
					->from( TBL_CRON_TEMP_DATA )
					->where( 'fw_cron_cron_id=?',$proceso);
			$ctemp = $db->fetchRow( $select );

			if( $ctemp ){
				
				$data = $ctemp;
			}else{
				$data = false;
			}

			return $data;

		}else{

			return false;
		}
	}

	private function establecerNuevaDataTempProceso($proceso="",$temp=""){
		
		if( Cron::getProceso( $proceso )){

			global $db;

			$ctemp_id = $temp->ctemp_id;

			$row 	  = array('fw_cron_cron_id'=>$proceso,'ctemp_data'=>json_encode($temp->ctemp_data));

			$where    = $db->quoteInto('ctemp_id=?',$ctemp_id);

          	$affected = $db->update( TBL_CRON_TEMP_DATA , $row, $where);
				
		}else{

			return false;
		}
	}

	public function buscarProcesosPreparados(){

		global $db;

		# BUSQUEDA DE PROCESOS CON ESTADO "PARA INICIAR"
		$select = $db->select()
						 ->from( TBL_CRON )
						 ->where('fw_cron_estado_cest_id=?',CREST_PARA_INICIAR)
						 ->where('cron_parent=?',NO_PARENT);

		$cronProcesos = $db->fetchAll( $select );

		if($cronProcesos){

			foreach ($cronProcesos as $cp) {
				
				switch ($cp->fw_cron_tipo_ctipo_id) {
					case CTIPO_AUTOMATICO:

					break;
					
					case CTIPO_MANUAL:

						# VALIDACION
						# @validKey   : Si el apiKey en de la tabla es igual al codigo correcto(nombre del proceso + id del nodo )encryptado
						# @validEstado: Si el estado del proceso se encuentra en PARA INICIAR

						$apiKeyResult = Cron::encrypt($cp->cron_nombre.NOD_HABILITAR_ANIO);

						$validkey     = ( $cp->cron_api_key == $apiKeyResult );

						$validEstado  = ( $cp->fw_cron_estado_cest_id  == CREST_PARA_INICIAR );

						if( $validkey && $validEstado ){

							# PONER EN ESPERA A : EL PROCESO CENTRAL

							Cron::cambiarEstadoProceso( $cp->cron_id , CREST_EN_ESPERA );

							$select = $db->select()
											->from( TBL_CRON )
											->where('cron_parent=?',$cp->cron_id);

							$subProcesos = $db->fetchAll($select);

							# SE OBTIENE LOS SUBPROCESOS

							if($subProcesos){

								$exception 			= false;
								$spListo 			= 0;
								$dataSpAfterProcess = array();

								global $db;
								
								foreach ($subProcesos as $sp) {

									if (!$exception) {

										# ENCRYPTAMOS EL APIKEY REAL DEL SP
										$apiKeyResult = Cron::encrypt($sp->cron_nombre.NOD_HABILITAR_ANIO);

										# VALIDAMOS SI EL KEY GENERADO ES IGUAL AL KEY DEL SP
										$validkey     = ( $sp->cron_api_key == $apiKeyResult );

										# VERIFICAMOS SI EL PROCESO ESTA LISTO PARA INICIAR
										$validEstado  = ( $sp->fw_cron_estado_cest_id  == CREST_PARA_INICIAR );

										if( $validkey && $validEstado ){

											# PONER EN ESPERA AL : SUBPROCESO
											Cron::cambiarEstadoProceso( $sp->cron_id , CREST_EN_ESPERA );

											# SE ABRE UNA TRANSACCION
											$db->beginTransaction();

											# SE ELIGE LAS TAREAS DE LOS SUBPROCESOS EN FUNCION AL ID DEL PROCESO CENTRAL
											switch ($sp->cron_parent) {

												# PROCESOS CENTRALES
												case CRON_ANIO_ACADEMICO:

													switch ($sp->cron_id) {
														case CRON_ACTUALIZAR_ALUMNOS:
															$ret = Cron::actualizarAlumnosAntiguos();
														break;

														case CRON_CREAR_ANIO:
															$ret = Cron::crearAnio();
														break;

														case CRON_CREAR_NIVELES_TURNOS_FASES:
															$ret = Cron::crearInformacionDelAnio();
														break;

														case CRON_CREAR_GRADOS;
															$ret = Cron::crearGrados();
														break;
													}

												break;

											   #case NOMBRE_DE_PROCESO_CENTRAL:
											   #  si se desea agregar mas procesos centrales
											   #break;	
											}

											# CADA SUB PROCESO RETORNA UN ARRAY:
												# -> STATUS 2: LA TAREA SE HA REALIZADO CON EXITO,
												# -> OBSERVACION : CUALQUIER OBSERVACION QUE SE DESEA AGREGAR

												# -> STATUS 1: LA TAREA NO SE HA REALIZADO POR ALGUN ERROR,
												# -> OBSERVACION : SE RETORNA EL OBJETO EXCEPTION ENCONTRADO

											switch ($ret['status']) {
												case 2:
													# ESTADO = EXITO DEL SUBPROCESO
													$estadoSp = CREST_REALIZADO;
													# SE AUMENTA EN 1 AL LA CANTIDAD DE PROCESOS REALIZADOS
													$spListo+=1;
												break;
												
												case 1:
													# ESTADO = ERROR DEL SUBPROCESO
													$estadoSp  = CREST_ERROR;
													# SE ENCIENDE LA EXCEPCION
													$exception = true;
													# SE REALIZA UN ROLLBACK DESDE EL INICIO HASTA EL SUBPROCESO
													# DONDE SE ENCONTRO EL ERROR
													$db->rollBack();
												break;
											}

											$observacion = $ret['observacion'];

											# EN CADA ITERACION SE GUARDA EL ESTADO FINAL DEL SUBPROCESO
											# PARA INSERTARLOS AL FINAL DEL LOOP
											$row = array(	'cron_id'		=>$sp->cron_id,
															'observacion'	=>$observacion,
															'estadoSp'		=>$estadoSp
														);

											array_push($dataSpAfterProcess,$row);

										}

										if(count($dataSpAfterProcess)>0){
											foreach ($dataSpAfterProcess as $sp) {
												Cron::cambiarEstadoProceso( $sp['cron_id'] , $sp['estadoSp'] ,"",$sp['observacion']);
											}
										}

										# SI LA CANTIDAD DE PROCESOS REALIZADOS ES IGUAL A LA CANTIDAD DE PROCESOS OBTENIDOS
										# 1. REALIZAR LA TRANSACCION PARA LA BD
										# 2. PONER EN REALIZADO AL : PROCESO CENTRAL
										if($spListo == count($subProcesos)){
											$db->commit();
											Cron::cambiarEstadoProceso( $cp->cron_id , CREST_REALIZADO );
											
										}

									}

								}

							}else{

								# SI EL PROCESO NO POSEE SUBPROCESOS 
								# IMPLEMENTAR LA TAREA AQUI.
								//Cron::cambiarEstadoProceso( $cp->cron_id , CREST_REALIZADO );

							}

							$ret = 2;

						}else{

							$ret = 1;
						}

					break;
				}


			}
		}else{
			$ret = 1;
		}
	}

	
	# TAREAS DE SUBPROCESOS
	private function actualizarAlumnosAntiguos(){

		$alumnos = \Ds::getAll( TBL_ALUMNO );

		if($alumnos){

			try{

				foreach( $alumnos as $a ){

					if( !$exception ){

						$estados = array(EST_VIGENTE,EST_NO_MATRICULADO);

						foreach ($estados as $est) {
							
							$verificarTarea = Cron::alumnoAjustarEstado(  $a->alu_id , $est );

							if( $verificarTarea['status']==1){
								$exception = true;
								$ret = $verificarTarea;
								break;
							}

						}
						
					}else{
						break;
					}

				}

				if(!$exception){
					$ret=array('status'=>2,'observacion'=>""); 
				}

		        return $ret;
		     
		    }
		    catch (\Exception $e){ 
		    	
		    	$exception = Cron::obtenerDataException($e);

		        $ret=array('status'=>1,'observacion'=>$exception); 

		    }

		}else{

			$exception = Cron::obtenerDataException("No se encontro data de la tabla ".TBL_ALUMNOS);

			$ret=array('status'=>1,'observacion'=>$exception); 
		}


	    return $ret;  	
	}

	private function crearAnio(){

		$temp = Cron::obtenerDataTempProceso( CRON_ANIO_ACADEMICO );

		if ($temp) {

			try{

				global $db;

		       	$ctempData = json_decode($temp->ctemp_data);
				$infoAnio  = Cron::objectToArray($ctempData->anio->data);


				$db->insert(TBL_ANIO,$infoAnio);
				$anio_id = $db->lastInsertId();

				$ctempData->anio->data->anio_id = $anio_id;
				$temp->ctemp_data = $ctempData;

				Cron::establecerNuevaDataTempProceso( CRON_ANIO_ACADEMICO , $temp );

		        $ret=array('status'=>2,'observacion'=>""); 
		        return $ret;
		     
		    }
		    catch (\Exception $e){ 
		    	
		    	$exception = Cron::obtenerDataException($e);

		        $ret=array('status'=>1,'observacion'=>$exception); 

		    }
			
		}else{

			$exception = Cron::obtenerDataException("No se encontro data temporal de la tabla ".TBL_CRON_TEMP_DATA);

			$ret=array('status'=>1,'observacion'=>$exception); 
		}

		return $ret;
	}

	private function crearInformacionDelAnio(){

		$temp = Cron::obtenerDataTempProceso( CRON_ANIO_ACADEMICO );

		if ($temp) {

			try{

				global $db;

		       	$ctempData = json_decode($temp->ctemp_data);
				$infoAnio  = $ctempData->anio->data;
				$niveles   = $ctempData->anio->anio_niveles;
				$fases     = $ctempData->anio->anio_fases;

				$anio_id   = $infoAnio->anio_id;

				$anio_fases=array();
				$anio_niveles=array();

				
				//Crear los niveles seleccionados NIVEL_ACADEMICO

				foreach ($niveles as $n) {

					$n = Cron::objectToArray($n);

					$n['app_anio_anio_id']=$anio_id;

					$db->insert(TBL_NIVEL_ACADEMICO,$n);
					
					$nivel_id=$db->lastInsertId();

					$dataNivel = array( 'nivel_id'=>$nivel_id,
										'app_nivel_tipo_tnivel_id'=>$n['app_nivel_tipo_tnivel_id']
										);

					array_push($anio_niveles, $dataNivel);
				}

				//Crear Fases para cada Nivel

				foreach ($anio_niveles as $an) {

					$an = Cron::objectToArray($an);

					foreach ($fases as $af) {

						$af = Cron::objectToArray($af);

						if ($an['app_nivel_tipo_tnivel_id'] == NIVEL_INICIAL) {
							
							if($af['app_fase_tipo_fase_id'] != FASE_RECUPERACION){

								$row = $af;
								$row['app_nivel_academico_nivel_id']=$an['nivel_id'];

							}else{

								$row="";
							}

						}else{

							$row = $af;
							$row['app_nivel_academico_nivel_id']=$an['nivel_id'];
							
						}


						if ($row != "") {

							$db->insert(TBL_NIVEL_FASE,$row);

						}

					}
				}

		        $ret=array('status'=>2,'observacion'=>""); 
		        return $ret;
		     
		    }
		    catch (\Exception $e){ 
		    	
		    	$exception = Cron::obtenerDataException($e);

		        $ret=array('status'=>1,'observacion'=>$exception); 

		    }
			
		}else{

			$exception = Cron::obtenerDataException("No se encontro data temporal del PROCESO CENTRAL en la tabla ".TBL_CRON_TEMP_DATA);

			$ret=array('status'=>1,'observacion'=>$exception); 
		}


		return $ret;
	}

	private function crearGrados(){

		$temp = Cron::obtenerDataTempProceso( CRON_ANIO_ACADEMICO );

		if ($temp) {

			try{

				global $db;

		       	$ctempData = json_decode($temp->ctemp_data);
				$infoAnio  = $ctempData->anio->data;

				$grados    = $ctempData->anio->anio_niveles_grados;

				$anio_id   = $infoAnio->anio_id;

				foreach ($grados as $g) {

					$g = Cron::objectToArray($g);

					$g['app_anio_anio_id']=$anio_id;

					$db->insert(TBL_GRADO_ANIO,$g);
				}


		        $ret=array('status'=>2,'observacion'=>""); 
		        return $ret;
		     
		    }
		    catch (\Exception $e){ 
		    	
		    	$exception = Cron::obtenerDataException($e);

		        $ret=array('status'=>1,'observacion'=>$exception); 

		    }
			
		}else{

			$exception = Cron::obtenerDataException("No se encontro data temporal de la tabla ".TBL_CRON_TEMP_DATA);

			$ret=array('status'=>1,'observacion'=>$exception); 
		}


		return $ret;
	}


	# TAREAS RECURSIVAS
	private function alumnoAjustarEstado($idAlumno="",$idEstado=""){

        $estadoVerificado = \Ds::get(TBL_ESTADO,'est_id',$idEstado);

        //Verificar si existe estado
        if ($estadoVerificado) {
          
          // Obtener el estado del alumno
          $estadosAlumno = \Ds::getAll(TBL_ALUMNO_ESTADO,'app_alumno_alu_id',$idAlumno);

          if ($estadosAlumno) {

            $verficarTipos = false;

            foreach ($estadosAlumno as $e) {
            
              $tipoEstadoExiste = \Ds::get(TBL_ESTADO,'est_id',$e->app_estado_est_id);

              if($tipoEstadoExiste->app_estado_tipo_test_id == $estadoVerificado->app_estado_tipo_test_id){
                $verficarTipos = true;
                $estadoDisponible = $e;
                break;
              }

            }

          }else{
            $verficarTipos = false;
          }

          // Verificar si alguno de los estados pertenece al mismo tipo a cambiar, si existiera alguno, actualizar
          if($verficarTipos){

              $row = array('app_estado_est_id'=>$idEstado);

              \Ds::update(TBL_ALUMNO_ESTADO,$row,'aluest_id',$estadoDisponible->aluest_id);

            // Si no existiera ninguno, insertar el estado
          }else{

              $row = array( 'app_estado_est_id'=>$idEstado,
                            'app_alumno_alu_id'=>$idAlumno
                        );

              $estadoDisponible = \Ds::insert(TBL_ALUMNO_ESTADO,$row);

          }

          global $date;
          $fecha =  $date;

          if ( $verficarTipos ) {
            $estado_anterior = $estadoDisponible->app_estado_est_id;
          }else{
            $estado_anterior = 0;
          }

          $row=array( 
                      'app_alumno_alu_id'   =>$idAlumno,
                      'ale_fecha'           =>$fecha->get('yyyy-MM-dd'),
                      'ale_hora'            =>$fecha->get('hh:mm:ss a'),
                      'ale_estado_anterior' =>$estado_anterior,
                      'ale_estado_actual'   =>$idEstado,
                      'fw_admin_adm_id'     =>$_SESSION[FE_USER_SESSION]['adm_id']
                    );

          \Ds::insert( TBL_ALUMNO_LOG_ESTADO , $row);

          $ret=array('status'=>2); 

        }else{

        	$exception = Cron::obtenerDataException("El estado ingresado no corresponde a los estados registrados del alumno en ".TBL_ESTADOS);

			$ret=array('status'=>1,'observacion'=>$exception); 
        }

        return $ret;
    }


	# HERRAMIENTAS
	public function objectToArray($d){
		if (is_object($d)) {
				$d = get_object_vars($d);
		}
	 
		if (is_array($d)) {
			return array_map(__METHOD__, $d);
		}
		else {
			return $d;
		}
	}

	public function encrypt($encrypt=""){
		if(defined('ENCRYPT_KEY'))
	    {
	      $key=ENCRYPT_KEY;
	    }else{
	      $key='YHK4F94P91F270VH4ZQEX0XO50V5TWJC';
	    }

	    $iv = mcrypt_create_iv(mcrypt_get_iv_size(MCRYPT_RIJNDAEL_256, MCRYPT_MODE_ECB), MCRYPT_RAND);
	    $passcrypt = mcrypt_encrypt(MCRYPT_RIJNDAEL_256, $key, $encrypt, MCRYPT_MODE_ECB, $iv);
	    $encode = base64_encode($passcrypt);
	    return $encode;
	}

	
	
}
