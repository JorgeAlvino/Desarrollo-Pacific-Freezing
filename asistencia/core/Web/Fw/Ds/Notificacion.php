<?php

include_once(LIB_ROOT . DS .'xmpp' . DS . 'vendor' .DS . 'autoload.php');
	
	//Entidad de DB:Webapp Table:ws_notificacion

	//realizar la notificacion
					/*$to = 'user01@200.37.39.122';
					$from = 'dvl@200.37.39.122';
					$asunto = 'Notificacion';
					$mensaje = '1';

					$command = "sudo /usr/sbin/ejabberdctl send_message chat ".$to." ".$from." '".$asunto."' '".$mensaje."'";

					exec($command);*/

	class Fw_Ds_Notificacion extends Fw_Ds_Ds
	{
		private $tableName = 'ws_notificacion';

		function __construct()
		{
			$this->table = $this->tableName;
		}

		public function enviarNotificacion($response = [])
		{
			if(count($response) > 0)
			{
				$options = new Fabiang\Xmpp\Options(SERVER_TCP);
		    $options->setUsername(JBBRD_USER_FROM)->setPassword(bmgDecrypt(JBBRD_USER_FROM_PSS));

		    $client = new Fabiang\Xmpp\Client($options);         
		    $client->connect();   
		        
		    $message = new Fabiang\Xmpp\Protocol\Message;
				$message->setMessage(json_encode($response))
					   		->setTo(JBBRD_USER_TO . '@' . SERVER_JBBRD); // ojo aqui
				
				$client->send($message);
								
				$client->disconnect();
			}
		}

		public function getNotificacionesPendientes($idUsuario = '')
		{
			if($idUsuario |= '')
			{
				$sql = new Fw_Ds_Select();

				$sql->select()
						->from(array('nt' => $this->tableName))
						->where('ntf_usu_id_para = ?', $idUsuario)
						->where('ntf_estado = ?', 0)
						->order('ntf_id DESC');
				
				$sql->prepare();

				return $sql->fetchAll();
			}

			return FALSE;
		}

		public function actualizarNotificacion($idNotificacion = '')
		{
			if($idNotificacion != '')
			{
				//vefiricar si es la notifiacion de usuario en sesión

				$rsNotificacion = $this->getRow(array('ntf_id' => $idNotificacion, 'ntf_usu_id_para' => $_SESSION[FE_USER_SESSION]['usu_id']));

				if($rsNotificacion !== FALSE)
				{//var_dump($rsNotificacion);
					$this->update(array('ntf_estado' => 1), array('conditions' => 'ntf_id = ?', 'bind' => array($idNotificacion)));
				}
			}
		}

		public function verificarActualizarNotificacion($idNotificacion = '')
		{
			if($idNotificacion != '')
			{
				//vefiricar si es la notifiacion de usuario en sesión

				$rsNotificacion = $this->getRow(array('ntf_id' => $idNotificacion, 'ntf_usu_id_para' => $_SESSION[FE_USER_SESSION]['usu_id']));

				if($rsNotificacion !== FALSE)
				{
					if($rsNotificacion['ntf_proceso_clave'] == PROC_PEDIDO)
					{
						$tblPedidoAprobacion = new Pedidos_Ds_PedidoAprobacion();

						$rsPedidoAprobacion = $tblPedidoAprobacion->getAll(array('peb_ped_id' => $rsNotificacion['ntf_proceso_valor']));

						if($rsPedidoAprobacion !== FALSE AND count($rsPedidoAprobacion) > 0)
						{
							//var_dump($rsPedidoAprobacion);
							$this->update(array('ntf_estado' => 1), array('conditions' => 'ntf_id = ?', 'bind' => array($idNotificacion)));
						}
					}
				}
			}
		}

		//Notificaciones de MODULO PEDIDOS
		
		public function notificarIngresoPedido($idSuceso = '', $idPedido = '')
		{
			if($idSuceso != '' && $idPedido != '')
			{
				//include_once(LIB_ROOT . DS .'xmpp' . DS . 'vendor' .DS . 'autoload.php');

				$tblPersonaPersona = new Personas_Ds_PersonaPersona();

				$rsSupervisoresUsuario = $tblPersonaPersona->getSupervisores($_SESSION[FE_USER_SESSION]['__persona']['prs_id'], MOD_PEDIDOS);

				if($rsSupervisoresUsuario !== FALSE)
				{
					foreach($rsSupervisoresUsuario as $itemSupervisor)
					{
						$fechaRegistro = new DateTime();

						$datosNotificacion = array('ntf_usu_id_de' => $_SESSION[FE_USER_SESSION]['usu_id'],
																			 'ntf_usu_id_para' => $itemSupervisor['usu_id'],
																			 'ntf_suc_id' => $idSuceso,
																			 'ntf_mod_id' => MOD_PEDIDOS,
																			 'ntf_proceso_clave' => PROC_PEDIDO,
																			 'ntf_proceso_valor' => $idPedido,
																			 'ntf_hito' => HITO_PEDIDO_INGRESADO,
																			 'ntf_estado' => 0,
																			 'ntf_tipo' => 2, // tipo por que informa y puede generar acción
																			 'ntf_fecha_registro' => $fechaRegistro->format('Y-m-d'),
																			 'ntf_hora_registro' => $fechaRegistro->format('H:i:s'));
					
						//ingresar la notificacion
						$this->insert($datosNotificacion);

						$response = array('status' => 2,
															'type' => 1,
															'user' => md5($itemSupervisor['usu_id']));
						
						$this->enviarNotificacion($response);

						/*$options = new Fabiang\Xmpp\Options(SERVER_TCP);
		        $options->setUsername(JBBRD_USER_FROM)->setPassword(bmgDecrypt(JBBRD_USER_FROM_PSS));

		        $client = new Fabiang\Xmpp\Client($options);         
		        $client->connect();   
		        
		        $message = new Fabiang\Xmpp\Protocol\Message;
						$message->setMessage(json_encode($response))
						    		->setTo(JBBRD_USER_TO . '@' . SERVER_JBBRD); // ojo aqui
						$client->send($message);
						
						
						$client->disconnect();*/

					}
				}
			}
		}

		public function notificarAprobacionPedidoCreador($idSuceso = '', $idPedido = '')
		{
			if($idSuceso != '' && $idPedido != '')
			{
				//include_once(LIB_ROOT . DS .'xmpp' . DS . 'vendor' .DS . 'autoload.php');

				$tblPedido = new Pedidos_Ds_Pedido();

				$rsPedido = $tblPedido->getRow(array('ped_id' => $idPedido));

				if($rsPedido !== FALSE)
				{
					$fechaRegistro = new DateTime();

					$datosNotificacion = array('ntf_usu_id_de' => $_SESSION[FE_USER_SESSION]['usu_id'],
																		 'ntf_usu_id_para' => $rsPedido['ped_usu_id_creador'],
																		 'ntf_suc_id' => $idSuceso,
																		 'ntf_mod_id' => MOD_PEDIDOS,
																		 'ntf_proceso_clave' => PROC_PEDIDO,
																		 'ntf_proceso_valor' => $idPedido,
																		 'ntf_hito' => HITO_PEDIDO_APROBADO,
																		 'ntf_estado' => 0,
																		 'ntf_tipo' => 1,
																		 'ntf_fecha_registro' => $fechaRegistro->format('Y-m-d'),
																		 'ntf_hora_registro' => $fechaRegistro->format('H:i:s'));
				
					//ingresar la notificacion
					$this->insert($datosNotificacion);

					$response = array('status' => 2,
														'type' => 1,
														'user' => md5($rsPedido['ped_usu_id_creador']));

					$this->enviarNotificacion($response);
					/*$options = new Fabiang\Xmpp\Options(SERVER_TCP);
			    $options->setUsername(JBBRD_USER_FROM)->setPassword(bmgDecrypt(JBBRD_USER_FROM_PSS));

			    $client = new Fabiang\Xmpp\Client($options);         
			    $client->connect();   
			        
			    $message = new Fabiang\Xmpp\Protocol\Message;
					$message->setMessage(json_encode($response))
					    		->setTo(JBBRD_USER_TO . '@' . SERVER_JBBRD); // ojo aqui
					$client->send($message);							
							
					$client->disconnect();*/

					//Cerrar notificación anterior
					$this->update(array('ntf_estado' => 1), array('conditions' => 'ntf_usu_id_de = ? AND ntf_proceso_clave = ? AND ntf_proceso_valor = ? AND ntf_hito = ?', 'bind' => array($rsPedido['ped_usu_id_creador'], PROC_PEDIDO, $idPedido, HITO_PEDIDO_INGRESADO)));
				}
			}
		}

		public function notificarAprobacionPedidoAlmacen($idSuceso = '', $idPedido = '')
		{
			if($idSuceso != '' && $idPedido != '')
			{
				//include_once(LIB_ROOT . DS .'xmpp' . DS . 'vendor' .DS . 'autoload.php');

				$tblPedido = new Pedidos_Ds_Pedido();

				$rsPedido = $tblPedido->getRow(array('ped_id' => $idPedido));

				if($rsPedido !== FALSE)
				{
					$tblPersonaEmpresaOrganizacion = new Personas_Ds_PersonaEmpresaOrganizacion();

					$rsUsuariosAlmaceneros = $tblPersonaEmpresaOrganizacion->getUsuariosAlmaceneros($rsPedido['ped_emo_id_destino']);

					if($rsUsuariosAlmaceneros !== FALSE)
					{
						foreach($rsUsuariosAlmaceneros as $almacenero)
						{
							$fechaRegistro = new DateTime();

							$datosNotificacion = array('ntf_usu_id_de' => $_SESSION[FE_USER_SESSION]['usu_id'],
																				 'ntf_usu_id_para' => $almacenero['usu_id'],
																				 'ntf_suc_id' => $idSuceso,
																				 'ntf_mod_id' => MOD_PEDIDOS,
																				 'ntf_proceso_clave' => PROC_PEDIDO,
																				 'ntf_proceso_valor' => $idPedido,
																				 'ntf_hito' => HITO_PEDIDO_APROBADO,
																				 'ntf_estado' => 0,
																				 'ntf_tipo' => 0,
																				 'ntf_fecha_registro' => $fechaRegistro->format('Y-m-d'),
																				 'ntf_hora_registro' => $fechaRegistro->format('H:i:s'));
						
							//ingresar la notificacion
							$this->insert($datosNotificacion);

							$response = array('status' => 2,
															  'type' => 1,
															  'user' => md5($almacenero['usu_id']));

							$this->enviarNotificacion($response);

							/*$options = new Fabiang\Xmpp\Options(SERVER_TCP);
			        $options->setUsername(JBBRD_USER_FROM)->setPassword(bmgDecrypt(JBBRD_USER_FROM_PSS));

			        $client = new Fabiang\Xmpp\Client($options);         
			        $client->connect();   
			        
			        $message = new Fabiang\Xmpp\Protocol\Message;
							$message->setMessage(json_encode($response))
					    				->setTo(JBBRD_USER_TO . '@' . SERVER_JBBRD); // ojo aqui
							$client->send($message);							
							
							$client->disconnect();*/
						}

						//Cerrar notificación anterior
						$this->update(array('ntf_estado' => 1), array('conditions' => 'ntf_usu_id_para = ? AND ntf_proceso_clave = ? AND ntf_proceso_valor = ? AND ntf_hito = ?', 'bind' => array($_SESSION[FE_USER_SESSION]['usu_id'], PROC_PEDIDO, $idPedido, HITO_PEDIDO_INGRESADO)));
					}
				}

			}
		}

		public function notificarAtencionPedido($idSuceso = '', $idPedido = '')
		{
			if($idSuceso != '' && $idPedido != '')
			{
				//include_once(LIB_ROOT . DS .'xmpp' . DS . 'vendor' .DS . 'autoload.php');

				$tblPedido = new Pedidos_Ds_Pedido();

				$rsPedido = $tblPedido->getRow(array('ped_id' => $idPedido));

				if($rsPedido !== FALSE)
				{
					$fechaRegistro = new DateTime();

					$datosNotificacion = array('ntf_usu_id_de' => $_SESSION[FE_USER_SESSION]['usu_id'],
																		 'ntf_usu_id_para' => $rsPedido['ped_usu_id_creador'],
																		 'ntf_suc_id' => $idSuceso,
																		 'ntf_mod_id' => MOD_PEDIDOS,
																		 'ntf_proceso_clave' => PROC_PEDIDO,
																		 'ntf_proceso_valor' => $idPedido,
																		 'ntf_hito' => HITO_PEDIDO_ATENDIDO,
																		 'ntf_estado' => 0,
																		 'ntf_tipo' => 1,
																		 'ntf_fecha_registro' => $fechaRegistro->format('Y-m-d'),
																		 'ntf_hora_registro' => $fechaRegistro->format('H:i:s'));
					
					//ingresar la notificacion
					$this->insert($datosNotificacion);

					$response = array('status' => 2,
														'type' => 1,
														'user' => md5($rsPedido['ped_usu_id_creador']));

					$this->enviarNotificacion($response);

					/*$options = new Fabiang\Xmpp\Options(SERVER_TCP);
			    $options->setUsername(JBBRD_USER_FROM)->setPassword(bmgDecrypt(JBBRD_USER_FROM_PSS));

			    $client = new Fabiang\Xmpp\Client($options);         
			    $client->connect();   
			        
			    $message = new Fabiang\Xmpp\Protocol\Message;
					$message->setMessage(json_encode($response))
					    		->setTo(JBBRD_USER_TO . '@' . SERVER_JBBRD); // ojo aqui
					$client->send($message);							
							
					$client->disconnect();*/
				}

				//Cerrar notificación anterior 
				$this->update(array('ntf_estado' => 1), array('conditions' => 'ntf_usu_id_para = ? AND ntf_proceso_clave = ? AND ntf_proceso_valor = ? AND ntf_hito = ?', 'bind' => array($_SESSION[FE_USER_SESSION]['usu_id'], PROC_PEDIDO, $idPedido, HITO_PEDIDO_APROBADO)));
					
			}
		}

		public function actualiarNotificacionPorIdPedido($idPedido = '')
		{
			if($idPedido != '')
			{
				$this->update(array('ntf_estado' => 1), array('conditions' => 'ntf_proceso_clave = ? AND ntf_proceso_valor = ?', 'bind' => array(PROC_PEDIDO, $idPedido)));
			}
		}

		//Notificaciones De MODULO FACTURACION

		public function notificarIngresoFctDocumento($idSuceso = '', $idDocumento = '')
		{
			if($idSuceso != '' && $idDocumento != '')
			{				

				$tblPersonaPersona = new Personas_Ds_PersonaPersona();

				$rsSupervisoresUsuario = $tblPersonaPersona->getSupervisores($_SESSION[FE_USER_SESSION]['__persona']['prs_id'], MOD_FACTURACION);

				if($rsSupervisoresUsuario !== FALSE)
				{
					foreach($rsSupervisoresUsuario as $itemSupervisor)
					{
						$fechaRegistro = new DateTime();

						$datosNotificacion = array('ntf_usu_id_de' => $_SESSION[FE_USER_SESSION]['usu_id'],
																			 'ntf_usu_id_para' => $itemSupervisor['usu_id'],
																			 'ntf_suc_id' => $idSuceso,
																			 'ntf_mod_id' => MOD_FACTURACION,
																			 'ntf_proceso_clave' => PROC_FCT_DOCUMENTO,
																			 'ntf_proceso_valor' => $idDocumento,
																			 'ntf_hito' => PROC_FCT_DOCUMENTO_INGRESADO,
																			 'ntf_estado' => 0,
																			 'ntf_tipo' => 2, // tipo por que informa y puede generar acción
																			 'ntf_fecha_registro' => $fechaRegistro->format('Y-m-d'),
																			 'ntf_hora_registro' => $fechaRegistro->format('H:i:s'));
					
						//ingresar la notificacion
						$this->insert($datosNotificacion);

						$response = array('status' => 2,
															'type' => 1,
															'user' => md5($itemSupervisor['usu_id']));
						
						$this->enviarNotificacion($response);

						/*$options = new Fabiang\Xmpp\Options(SERVER_TCP);
		        $options->setUsername(JBBRD_USER_FROM)->setPassword(bmgDecrypt(JBBRD_USER_FROM_PSS));

		        $client = new Fabiang\Xmpp\Client($options);         
		        $client->connect();   
		        
		        $message = new Fabiang\Xmpp\Protocol\Message;
						$message->setMessage(json_encode($response))
						    		->setTo(JBBRD_USER_TO . '@' . SERVER_JBBRD); // ojo aqui
						$client->send($message);
						
						
						$client->disconnect();*/

					}
				}
			}
		}

		public function notificarAprobacionParcialFctDocumento($idSuceso = '', $idDocumento = '')
		{
			if($idSuceso != '' && $idDocumento != '')
			{				

				$tblPersonaPersona = new Personas_Ds_PersonaPersona();

				$rsSupervisoresUsuario = $tblPersonaPersona->getSupervisores($_SESSION[FE_USER_SESSION]['__persona']['prs_id'], MOD_FACTURACION);

				if($rsSupervisoresUsuario !== FALSE)
				{
					foreach($rsSupervisoresUsuario as $itemSupervisor)
					{
						$fechaRegistro = new DateTime();

						$datosNotificacion = array('ntf_usu_id_de' => $_SESSION[FE_USER_SESSION]['usu_id'],
																			 'ntf_usu_id_para' => $itemSupervisor['usu_id'],
																			 'ntf_suc_id' => $idSuceso,
																			 'ntf_mod_id' => MOD_FACTURACION,
																			 'ntf_proceso_clave' => PROC_FCT_DOCUMENTO,
																			 'ntf_proceso_valor' => $idPedido,
																			 'ntf_hito' => PROC_FCT_DOCUMENTO_APROBADO_PARCIAL,
																			 'ntf_estado' => 0,
																			 'ntf_tipo' => 2, // tipo por que informa y puede generar acción
																			 'ntf_fecha_registro' => $fechaRegistro->format('Y-m-d'),
																			 'ntf_hora_registro' => $fechaRegistro->format('H:i:s'));
					
						//ingresar la notificacion
						$this->insert($datosNotificacion);

						$response = array('status' => 2,
															'type' => 1,
															'user' => md5($itemSupervisor['usu_id']));
						
						$this->enviarNotificacion($response);

						/*$options = new Fabiang\Xmpp\Options(SERVER_TCP);
		        $options->setUsername(JBBRD_USER_FROM)->setPassword(bmgDecrypt(JBBRD_USER_FROM_PSS));

		        $client = new Fabiang\Xmpp\Client($options);         
		        $client->connect();   
		        
		        $message = new Fabiang\Xmpp\Protocol\Message;
						$message->setMessage(json_encode($response))
						    		->setTo(JBBRD_USER_TO . '@' . SERVER_JBBRD); // ojo aqui
						$client->send($message);
						
						
						$client->disconnect();*/

					}
				}
			}
		}		

		public function notificarAprobacionParcialFctDocumentoCreador($idSuceso = '', $idDocument = '')
		{
			if($idSuceso != '' && $idDocumento != '')
			{
				//include_once(LIB_ROOT . DS .'xmpp' . DS . 'vendor' .DS . 'autoload.php');

				$tblFctDocumento = new Facturacion_Ds_FctDocumento();

				$rsDocumento = $tblFctDocumento->getRow(array('doc_id' => $idDocumento));

				if($rsDocumento !== FALSE)
				{
					$fechaRegistro = new DateTime();

					$datosNotificacion = array('ntf_usu_id_de' => $_SESSION[FE_USER_SESSION]['usu_id'],
																		 'ntf_usu_id_para' => $rsDocumento['doc_usu_id_creador'],
																		 'ntf_suc_id' => $idSuceso,
																		 'ntf_mod_id' => MOD_FACTURACION,
																		 'ntf_proceso_clave' => PROC_FCT_DOCUMENTO,
																		 'ntf_proceso_valor' => $idDocumento,
																		 'ntf_hito' => PROC_FCT_DOCUMENTO_APROBADO_PARCIAL,
																		 'ntf_estado' => 0,
																		 'ntf_tipo' => 1,
																		 'ntf_fecha_registro' => $fechaRegistro->format('Y-m-d'),
																		 'ntf_hora_registro' => $fechaRegistro->format('H:i:s'));
				
					//ingresar la notificacion
					$this->insert($datosNotificacion);

					$response = array('status' => 2,
														'type' => 1,
														'user' => md5($rsDocumento['doc_usu_id_creador']));

					$this->enviarNotificacion($response);
					/*$options = new Fabiang\Xmpp\Options(SERVER_TCP);
			    $options->setUsername(JBBRD_USER_FROM)->setPassword(bmgDecrypt(JBBRD_USER_FROM_PSS));

			    $client = new Fabiang\Xmpp\Client($options);         
			    $client->connect();   
			        
			    $message = new Fabiang\Xmpp\Protocol\Message;
					$message->setMessage(json_encode($response))
					    		->setTo(JBBRD_USER_TO . '@' . SERVER_JBBRD); // ojo aqui
					$client->send($message);							
							
					$client->disconnect();*/

					//Cerrar notificación anterior
					$this->update(array('ntf_estado' => 1), array('conditions' => 'ntf_usu_id_de = ? AND ntf_proceso_clave = ? AND ntf_proceso_valor = ? AND ntf_hito = ?', 'bind' => array($rsDocumento['doc_usu_id_creador'], PROC_FCT_DOCUMENTO, $idDocumento, PROC_FCT_DOCUMENTO_APROBADO_PARCIAL)));
				}
			}
		}

		public function notificarAprobacionFctDocumento($idSuceso = '', $idDocumento = '')
		{
			if($idSuceso != '' && $idDocumento != '')
			{				

				$tblPersonaPersona = new Personas_Ds_PersonaPersona();

				$rsSupervisoresUsuario = $tblPersonaPersona->getSupervisores($_SESSION[FE_USER_SESSION]['__persona']['prs_id'], MOD_FACTURACION);

				if($rsSupervisoresUsuario !== FALSE)
				{
					foreach($rsSupervisoresUsuario as $itemSupervisor)
					{
						$fechaRegistro = new DateTime();

						$datosNotificacion = array('ntf_usu_id_de' => $_SESSION[FE_USER_SESSION]['usu_id'],
																			 'ntf_usu_id_para' => $itemSupervisor['usu_id'],
																			 'ntf_suc_id' => $idSuceso,
																			 'ntf_mod_id' => MOD_FACTURACION,
																			 'ntf_proceso_clave' => PROC_FCT_DOCUMENTO,
																			 'ntf_proceso_valor' => $idPedido,
																			 'ntf_hito' => PROC_FCT_DOCUMENTO_APROBADO,
																			 'ntf_estado' => 0,
																			 'ntf_tipo' => 2, // tipo por que informa y puede generar acción
																			 'ntf_fecha_registro' => $fechaRegistro->format('Y-m-d'),
																			 'ntf_hora_registro' => $fechaRegistro->format('H:i:s'));
					
						//ingresar la notificacion
						$this->insert($datosNotificacion);

						$response = array('status' => 2,
															'type' => 1,
															'user' => md5($itemSupervisor['usu_id']));
						
						$this->enviarNotificacion($response);

						/*$options = new Fabiang\Xmpp\Options(SERVER_TCP);
		        $options->setUsername(JBBRD_USER_FROM)->setPassword(bmgDecrypt(JBBRD_USER_FROM_PSS));

		        $client = new Fabiang\Xmpp\Client($options);         
		        $client->connect();   
		        
		        $message = new Fabiang\Xmpp\Protocol\Message;
						$message->setMessage(json_encode($response))
						    		->setTo(JBBRD_USER_TO . '@' . SERVER_JBBRD); // ojo aqui
						$client->send($message);
						
						
						$client->disconnect();*/

					}
				}
			}
		}		

		public function notificarAprobacionFctDocumentoCreador($idSuceso = '', $idDocumento = '')
		{
			if($idSuceso != '' && $idDocumento != '')
			{
				//include_once(LIB_ROOT . DS .'xmpp' . DS . 'vendor' .DS . 'autoload.php');

				$tblFctDocumento = new Facturacion_Ds_FctDocumento();

				$rsDocumento = $tblFctDocumento->getRow(array('doc_id' => $idDocumento));

				if($rsDocumento !== FALSE)
				{
					$fechaRegistro = new DateTime();

					$datosNotificacion = array('ntf_usu_id_de' => $_SESSION[FE_USER_SESSION]['usu_id'],
																		 'ntf_usu_id_para' => $rsDocumento['doc_usu_id_creador'],
																		 'ntf_suc_id' => $idSuceso,
																		 'ntf_mod_id' => MOD_FACTURACION,
																		 'ntf_proceso_clave' => PROC_FCT_DOCUMENTO,
																		 'ntf_proceso_valor' => $idDocumento,
																		 'ntf_hito' => PROC_FCT_DOCUMENTO_APROBADO,
																		 'ntf_estado' => 0,
																		 'ntf_tipo' => 1,
																		 'ntf_fecha_registro' => $fechaRegistro->format('Y-m-d'),
																		 'ntf_hora_registro' => $fechaRegistro->format('H:i:s'));
				
					//ingresar la notificacion
					$this->insert($datosNotificacion);

					$response = array('status' => 2,
														'type' => 1,
														'user' => md5($rsDocumento['doc_usu_id_creador']));

					$this->enviarNotificacion($response);
					/*$options = new Fabiang\Xmpp\Options(SERVER_TCP);
			    $options->setUsername(JBBRD_USER_FROM)->setPassword(bmgDecrypt(JBBRD_USER_FROM_PSS));

			    $client = new Fabiang\Xmpp\Client($options);         
			    $client->connect();   
			        
			    $message = new Fabiang\Xmpp\Protocol\Message;
					$message->setMessage(json_encode($response))
					    		->setTo(JBBRD_USER_TO . '@' . SERVER_JBBRD); // ojo aqui
					$client->send($message);							
							
					$client->disconnect();*/

					//Cerrar notificación anterior
					$this->update(array('ntf_estado' => 1), array('conditions' => 'ntf_usu_id_de = ? AND ntf_proceso_clave = ? AND ntf_proceso_valor = ? AND ntf_hito = ?', 'bind' => array($rsDocumento['doc_usu_id_creador'], PROC_FCT_DOCUMENTO, $idDocumento, PROC_FCT_DOCUMENTO_APROBADO)));
				}
			}
		}


	}