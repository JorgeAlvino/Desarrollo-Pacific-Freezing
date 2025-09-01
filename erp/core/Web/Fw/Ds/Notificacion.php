<?php

class Fw_Ds_Notificacion extends Fw_Ds_Ds
{
	private $tableName = 'ws_notificacion';

	function __construct()
	{
		$this->table = $this->tableName;
	}

	public function enviarNotificacion($response = [])
	{
		if (count($response) > 0) {
			//enviar Notificaciones
			$tblUsuario = new Usuarios_Ds_Usuario();

			$tipo = (int)$response['tipo'];
			$accion = (int)$response['accion'];
			$token = $tblUsuario->getToken($response['usuario']);

			//exec('php -f '. DOC_ROOT . DS . 'dmns' . DS . "clientEnviarNotificacion.php ".$tipo." ".$accion." ".$token." >/dev/null 2>&1 &");

			Api_Core::sendNotificacion($tipo, $accion);
		}
	}

	public function enviarNotificacionRoot($response = [])
	{
		if (count($response) > 0) {
			$tblUsuario = new Usuarios_Ds_Usuario();

			$tipo = (int)$response['tipo'];
			$accion = (int)$response['accion'];
			$token = $tblUsuario->getTokenRoot($response['usuario']);

			//exec('php -f '. DOC_ROOT . DS . 'dmns' . DS . "clientEnviarNotificacion.php ".$tipo." ".$accion." ".$token." >/dev/null 2>&1 &");

			Api_Core::sendNotificacion($tipo, $accion);
		}
	}

	public function getNotificacionesPendientes($idUsuario = '',  $grupo = 1)
	{
		if ($idUsuario != '' && $grupo != '') {
			$sql = new Fw_Ds_Select();

			$sql->select()
				->from(array('nt' => $this->tableName))
				->where('ntf_usu_id_para = ?', $idUsuario)
				->where('ntf_estado = ?', 0)
				->where('ntf_grupo = ?', $grupo)
				->order('ntf_id DESC');

			$sql->prepare();

			return $sql->fetchAll();
		}

		return FALSE;
	}

	public function actualizarNotificacion($idNotificacion = '')
	{
		if ($idNotificacion != '') {
			//vefiricar si es la notifiacion de usuario en sesión

			$rsNotificacion = $this->getRow(array('ntf_id' => $idNotificacion, 'ntf_usu_id_para' => $_SESSION[FE_USER_SESSION]['usu_id']));

			if ($rsNotificacion !== FALSE) { //var_dump($rsNotificacion);
				$this->update(array('ntf_estado' => 1), array('conditions' => 'ntf_id = ?', 'bind' => array($idNotificacion)));
			}
		}else{
			
			$rsNotificaciones = $this->getAll(array('ntf_usu_id_para' => $_SESSION[FE_USER_SESSION]['usu_id']));
			
			foreach($rsNotificaciones as $notificacion){
				
				$this->update(array('ntf_estado' => 1), array('conditions' => 'ntf_id = ?', 'bind' => array($notificacion['ntf_id'])));
			}
			
		}
	}

	public function verificarActualizarNotificacion($idNotificacion = '')
	{
		if ($idNotificacion != '') {
			//vefiricar si es la notifiacion de usuario en sesión

			$rsNotificacion = $this->getRow(array('ntf_id' => $idNotificacion, 'ntf_usu_id_para' => $_SESSION[FE_USER_SESSION]['usu_id']));

			if ($rsNotificacion !== FALSE) {
				if ($rsNotificacion['ntf_proceso_clave'] == PROC_PEDIDO) {
					$tblPedidoAprobacion = new Pedidos_Ds_PedidoAprobacion();

					$rsPedidoAprobacion = $tblPedidoAprobacion->getAll(array('peb_ped_id' => $rsNotificacion['ntf_proceso_valor']));

					if ($rsPedidoAprobacion !== FALSE and count($rsPedidoAprobacion) > 0) {
						$this->update(array('ntf_estado' => 1), array('conditions' => 'ntf_id = ?', 'bind' => array($idNotificacion)));
					}
				}
			}
		}
	}

	//Notificaciones de MODULO PEDIDOS

	public function notificarIngresoPedido($idSuceso = '', $idPedido = '')
	{
		if ($idSuceso != '' && $idPedido != '') {
			$tblPersonaPersona = new Personas_Ds_PersonaPersona();

			$rsSupervisoresUsuario = $tblPersonaPersona->getSupervisores($_SESSION[FE_USER_SESSION]['__persona']['prs_id'], MOD_PEDIDOS);

			if ($rsSupervisoresUsuario !== FALSE) {
				foreach ($rsSupervisoresUsuario as $itemSupervisor) {
					$fechaRegistro = new DateTime();

					$datosNotificacion = array(
						'ntf_usu_id_de' => $_SESSION[FE_USER_SESSION]['usu_id'],
						'ntf_usu_id_para' => $itemSupervisor['usu_id'],
						'ntf_suc_id' => $idSuceso,
						'ntf_mod_id' => MOD_PEDIDOS,
						'ntf_proceso_clave' => PROC_PEDIDO,
						'ntf_proceso_valor' => $idPedido,
						'ntf_hito' => HITO_PEDIDO_INGRESADO,
						'ntf_estado' => 0,
						'ntf_tipo' => 2, // tipo por que informa y puede generar acción
						'ntf_fecha_registro' => $fechaRegistro->format('Y-m-d'),
						'ntf_hora_registro' => $fechaRegistro->format('H:i:s')
					);

					//ingresar la notificacion
					$this->insert($datosNotificacion);

					$response = [
						'tipo' => 1000,
						'accion' => 1001,
						'usuario' => $itemSupervisor['usu_id']
					];

					$this->enviarNotificacion($response);
				}
			}
		}
	}

	public function notificarAprobacionPedidoCreador($idSuceso = '', $idPedido = '')
	{
		if ($idSuceso != '' && $idPedido != '') {
			$tblPedido = new Pedidos_Ds_Pedido();

			$rsPedido = $tblPedido->getRow(array('ped_id' => $idPedido));

			if ($rsPedido !== FALSE) {
				$fechaRegistro = new DateTime();

				$datosNotificacion = array(
					'ntf_usu_id_de' => $_SESSION[FE_USER_SESSION]['usu_id'],
					'ntf_usu_id_para' => $rsPedido['ped_usu_id_creador'],
					'ntf_suc_id' => $idSuceso,
					'ntf_mod_id' => MOD_PEDIDOS,
					'ntf_proceso_clave' => PROC_PEDIDO,
					'ntf_proceso_valor' => $idPedido,
					'ntf_hito' => HITO_PEDIDO_APROBADO,
					'ntf_estado' => 0,
					'ntf_tipo' => 1,
					'ntf_fecha_registro' => $fechaRegistro->format('Y-m-d'),
					'ntf_hora_registro' => $fechaRegistro->format('H:i:s')
				);

				//ingresar la notificacion
				$this->insert($datosNotificacion);

				$response = [
					'tipo' => 1000,
					'accion' => 1001,
					'usuario' => $rsPedido['ped_usu_id_creador']
				];

				//Cerrar notificación anterior
				$this->update(array('ntf_estado' => 1), array('conditions' => 'ntf_usu_id_de = ? AND ntf_proceso_clave = ? AND ntf_proceso_valor = ? AND ntf_hito = ?', 'bind' => array($rsPedido['ped_usu_id_creador'], PROC_PEDIDO, $idPedido, HITO_PEDIDO_INGRESADO)));

				$this->enviarNotificacion($response);
			}
		}
	}

	public function notificarAprobacionPedidoAlmacen($idSuceso = '', $idPedido = '')
	{
		if ($idSuceso != '' && $idPedido != '') {
			$tblPedido = new Pedidos_Ds_Pedido();

			$rsPedido = $tblPedido->getRow(array('ped_id' => $idPedido));

			if ($rsPedido !== FALSE) {
				$tblPersonaEmpresaOrganizacion = new Personas_Ds_PersonaEmpresaOrganizacion();

				$rsUsuariosAlmaceneros = $tblPersonaEmpresaOrganizacion->getUsuariosAlmaceneros($rsPedido['ped_emo_id_destino']);

				if ($rsUsuariosAlmaceneros !== FALSE) {
					foreach ($rsUsuariosAlmaceneros as $almacenero) {
						$fechaRegistro = new DateTime();

						$datosNotificacion = array(
							'ntf_usu_id_de' => $_SESSION[FE_USER_SESSION]['usu_id'],
							'ntf_usu_id_para' => $almacenero['usu_id'],
							'ntf_suc_id' => $idSuceso,
							'ntf_mod_id' => MOD_PEDIDOS,
							'ntf_proceso_clave' => PROC_PEDIDO,
							'ntf_proceso_valor' => $idPedido,
							'ntf_hito' => HITO_PEDIDO_APROBADO,
							'ntf_estado' => 0,
							'ntf_tipo' => 0,
							'ntf_fecha_registro' => $fechaRegistro->format('Y-m-d'),
							'ntf_hora_registro' => $fechaRegistro->format('H:i:s')
						);

						//ingresar la notificacion
						$this->insert($datosNotificacion);

						$response = [
							'tipo' => 1000,
							'accion' => 1001,
							'usuario' => $almacenero['usu_id']
						];
					}

					//Cerrar notificación anterior
					$this->update(array('ntf_estado' => 1), array('conditions' => 'ntf_usu_id_para = ? AND ntf_proceso_clave = ? AND ntf_proceso_valor = ? AND ntf_hito = ?', 'bind' => array($_SESSION[FE_USER_SESSION]['usu_id'], PROC_PEDIDO, $idPedido, HITO_PEDIDO_INGRESADO)));

					$this->enviarNotificacion($response);
				}
			}
		}
	}

	public function notificarAtencionPedido($idSuceso = '', $idPedido = '')
	{
		if ($idSuceso != '' && $idPedido != '') {
			$tblPedido = new Pedidos_Ds_Pedido();

			$rsPedido = $tblPedido->getRow(array('ped_id' => $idPedido));

			if ($rsPedido !== FALSE) {
				$fechaRegistro = new DateTime();

				$datosNotificacion = array(
					'ntf_usu_id_de' => $_SESSION[FE_USER_SESSION]['usu_id'],
					'ntf_usu_id_para' => $rsPedido['ped_usu_id_creador'],
					'ntf_suc_id' => $idSuceso,
					'ntf_mod_id' => MOD_PEDIDOS,
					'ntf_proceso_clave' => PROC_PEDIDO,
					'ntf_proceso_valor' => $idPedido,
					'ntf_hito' => HITO_PEDIDO_ATENDIDO,
					'ntf_estado' => 0,
					'ntf_tipo' => 1,
					'ntf_fecha_registro' => $fechaRegistro->format('Y-m-d'),
					'ntf_hora_registro' => $fechaRegistro->format('H:i:s')
				);

				//ingresar la notificacion
				$this->insert($datosNotificacion);

				$response = [
					'tipo' => 1000,
					'accion' => 1001,
					'usuario' => $rsPedido['ped_usu_id_creador']
				];
			}

			//Cerrar notificación anterior
			$this->update(array('ntf_estado' => 1), array('conditions' => 'ntf_usu_id_para = ? AND ntf_proceso_clave = ? AND ntf_proceso_valor = ? AND ntf_hito = ?', 'bind' => array($_SESSION[FE_USER_SESSION]['usu_id'], PROC_PEDIDO, $idPedido, HITO_PEDIDO_APROBADO)));

			$this->enviarNotificacion($response);
		}
	}

	public function actualizarNotificacionPorIdPedido($idPedido = '')
	{
		if ($idPedido != '') {
			$this->update(array('ntf_estado' => 1), array('conditions' => 'ntf_proceso_clave = ? AND ntf_proceso_valor = ?', 'bind' => array(PROC_PEDIDO, $idPedido)));
		}
	}

	//notificaciones de SERVICIOS

	public function notificarIngresoServicio($idSuceso = '', $idServicio = '')
	{
		if ($idSuceso != '' && $idServicio != '') {
			$tblPersonaPersona = new Personas_Ds_PersonaPersona();

			$rsSupervisoresUsuario = $tblPersonaPersona->getSupervisores($_SESSION[FE_USER_SESSION]['__persona']['prs_id'], MOD_PEDIDOS);

			if ($rsSupervisoresUsuario !== FALSE) {
				foreach ($rsSupervisoresUsuario as $itemSupervisor) {
					$fechaRegistro = new DateTime();

					$datosNotificacion = array(
						'ntf_usu_id_de' => $_SESSION[FE_USER_SESSION]['usu_id'],
						'ntf_usu_id_para' => $itemSupervisor['usu_id'],
						'ntf_suc_id' => $idSuceso,
						'ntf_mod_id' => MOD_PEDIDOS,
						'ntf_proceso_clave' => PROC_SERVICIO,
						'ntf_proceso_valor' => $idServicio,
						'ntf_hito' => HITO_SERVICIO_INGRESADO,
						'ntf_estado' => 0,
						'ntf_tipo' => 1, // solo informar
						'ntf_fecha_registro' => $fechaRegistro->format('Y-m-d'),
						'ntf_hora_registro' => $fechaRegistro->format('H:i:s')
					);

					//ingresar la notificacion
					$this->insert($datosNotificacion);

					$response = [
						'tipo' => 1000,
						'accion' => 1001,
						'usuario' => $itemSupervisor['usu_id']
					];

					$this->enviarNotificacion($response);
				}
			}
		}
	}

	public function notificarIngresoServicioEncargado($idSuceso = '', $idServicio = '')
	{
		if ($idSuceso != '' && $idServicio != '') {
			$tblServicio = new Pedidos_Ds_Servicio();

			$rsServicio = $tblServicio->getRow(['ser_id' => $idServicio]);

			if ($rsServicio !== FALSE) {
				$tblUsuarioModulo = new Usuarios_Ds_UsuarioModulo();

				$rsUsuariosEncargados = $tblUsuarioModulo->getUsuariosModuloTipoLocalidad(MOD_SUB_SERVICIOS, 3, $rsServicio['ser_loc_id']);

				if ($rsUsuariosEncargados !== FALSE) {
					foreach ($rsUsuariosEncargados as $encargado) {
						$fechaRegistro = new DateTime();

						$datosNotificacion = array(
							'ntf_usu_id_de' => $_SESSION[FE_USER_SESSION]['usu_id'],
							'ntf_usu_id_para' => $encargado['usu_id'],
							'ntf_suc_id' => $idSuceso,
							'ntf_mod_id' => MOD_PEDIDOS,
							'ntf_proceso_clave' => PROC_SERVICIO,
							'ntf_proceso_valor' => $idServicio,
							'ntf_hito' => HITO_SERVICIO_INGRESADO,
							'ntf_estado' => 0,
							'ntf_tipo' => 0,
							'ntf_fecha_registro' => $fechaRegistro->format('Y-m-d'),
							'ntf_hora_registro' => $fechaRegistro->format('H:i:s')
						);

						// Ingresar la notificacion
						$this->insert($datosNotificacion);

						$response = [
							'tipo' => 1000,
							'accion' => 1001,
							'usuario' => $encargado['usu_id']
						];

						$this->enviarNotificacion($response);
					}
				}
			}
		}
	}

	public function notificarAprobacionServicioCreador($idSuceso = '', $idServicio = '')
	{
		if ($idSuceso != '' && $idServicio != '') {

			$tblServicio = new Pedidos_Ds_Servicio();

			$rsServicio = $tblServicio->getRow(['ser_id' => $idServicio]);

			if ($rsServicio !== FALSE) {
				$fechaRegistro = new DateTime();

				$datosNotificacion = array(
					'ntf_usu_id_de' => $_SESSION[FE_USER_SESSION]['usu_id'],
					'ntf_usu_id_para' => $rsServicio['ser_usu_id_creador'],
					'ntf_suc_id' => $idSuceso,
					'ntf_mod_id' => MOD_PEDIDOS,
					'ntf_proceso_clave' => PROC_SERVICIO,
					'ntf_proceso_valor' => $idServicio,
					'ntf_hito' => HITO_SERVICIO_APROBADO,
					'ntf_estado' => 0,
					'ntf_tipo' => 1,
					'ntf_fecha_registro' => $fechaRegistro->format('Y-m-d'),
					'ntf_hora_registro' => $fechaRegistro->format('H:i:s')
				);

				//ingresar la notificacion
				$this->insert($datosNotificacion);

				$response = [
					'tipo' => 1000,
					'accion' => 1001,
					'usuario' => $rsServicio['ser_usu_id_creador']
				];

				//Cerrar notificación anterior
				$this->update(array('ntf_estado' => 1), array('conditions' => 'ntf_usu_id_de = ? AND ntf_proceso_clave = ? AND ntf_proceso_valor = ? AND ntf_hito = ?', 'bind' => array($rsPedido['ped_usu_id_creador'], PROC_SERVICIO, $idServicio, HITO_SERVICIO_INGRESADO)));

				$this->enviarNotificacion($response);
			}
		}
	}

	public function notificarProcesamientoServicio($idSuceso = '', $idServicio = '')
	{
		if ($idSuceso != '' && $idServicio != '') {
			$tblServicio = new Pedidos_Ds_Servicio();

			$rsServicio = $tblServicio->getRow(['ser_id' => $idServicio]);

			if ($rsServicio !== FALSE) {
				$fechaRegistro = new DateTime();

				$datosNotificacion = array(
					'ntf_usu_id_de' => $_SESSION[FE_USER_SESSION]['usu_id'],
					'ntf_usu_id_para' => $rsServicio['ser_usu_id_creador'],
					'ntf_suc_id' => $idSuceso,
					'ntf_mod_id' => MOD_PEDIDOS,
					'ntf_proceso_clave' => PROC_SERVICIO,
					'ntf_proceso_valor' => $idServicio,
					'ntf_hito' => HITO_SERVICIO_PROCESADO,
					'ntf_estado' => 0,
					'ntf_tipo' => 1,
					'ntf_fecha_registro' => $fechaRegistro->format('Y-m-d'),
					'ntf_hora_registro' => $fechaRegistro->format('H:i:s')
				);

				// Ingresar la notificacion
				$this->insert($datosNotificacion);

				$response = [
					'tipo' => 1000,
					'accion' => 1001,
					'usuario' => $rsServicio['ser_usu_id_creador']
				];

				$this->enviarNotificacion($response);
			}
		}
	}

	public function notificarConformidadServicioSupervisor($idSuceso = '', $idServicio = '')
	{
		if ($idSuceso != '' && $idServicio != '') {
			$tblPersonaPersona = new Personas_Ds_PersonaPersona();

			$rsSupervisoresUsuario = $tblPersonaPersona->getSupervisores($_SESSION[FE_USER_SESSION]['__persona']['prs_id'], MOD_PEDIDOS);

			if ($rsSupervisoresUsuario !== FALSE) {
				foreach ($rsSupervisoresUsuario as $itemSupervisor) {
					$fechaRegistro = new DateTime();

					$datosNotificacion = array(
						'ntf_usu_id_de' => $_SESSION[FE_USER_SESSION]['usu_id'],
						'ntf_usu_id_para' => $itemSupervisor['usu_id'],
						'ntf_suc_id' => $idSuceso,
						'ntf_mod_id' => MOD_PEDIDOS,
						'ntf_proceso_clave' => PROC_SERVICIO,
						'ntf_proceso_valor' => $idServicio,
						'ntf_hito' => HITO_SERVICIO_CONFORME,
						'ntf_estado' => 0,
						'ntf_tipo' => 1, // Tipo por que informa y puede generar acción
						'ntf_fecha_registro' => $fechaRegistro->format('Y-m-d'),
						'ntf_hora_registro' => $fechaRegistro->format('H:i:s')
					);

					//ingresar la notificacion
					$this->insert($datosNotificacion);

					$response = [
						'tipo' => 1000,
						'accion' => 1001,
						'usuario' => $itemSupervisor['usu_id']
					];

					$this->enviarNotificacion($response);
				}
			}
		}
	}

	// Notificaciones para el módulo de SOLICITUDES DE FONDO

	public function notificarIngresoFondoSupervisor($idSuceso = '', $idFondo = '')
	{
		if ($idSuceso != '' && $idFondo != '') {
			$tblPersonaPersona = new Personas_Ds_PersonaPersona();

			$rsSupervisoresUsuario = $tblPersonaPersona->getSupervisores($_SESSION[FE_USER_SESSION]['__persona']['prs_id'], MOD_FONDOS);

			if ($rsSupervisoresUsuario !== FALSE) {
				foreach ($rsSupervisoresUsuario as $itemSupervisor) {
					$fechaRegistro = new DateTime();

					$datosNotificacion = array(
						'ntf_usu_id_de' => $_SESSION[FE_USER_SESSION]['usu_id'],
						'ntf_usu_id_para' => $itemSupervisor['usu_id'],
						'ntf_suc_id' => $idSuceso,
						'ntf_mod_id' => MOD_FONDOS,
						'ntf_proceso_clave' => PROC_FONDO,
						'ntf_proceso_valor' => $idFondo,
						'ntf_hito' => HITO_FONDO_INGRESADO,
						'ntf_estado' => 0,
						'ntf_tipo' => 2, // Informar y generar acción
						'ntf_fecha_registro' => $fechaRegistro->format('Y-m-d'),
						'ntf_hora_registro' => $fechaRegistro->format('H:i:s')
					);

					// Registra la notificación
					$this->insert($datosNotificacion);

					$response = ['tipo' => 1000, 'accion' => 1001, 'usuario' => $itemSupervisor['usu_id']];

					// Envía la notificación
					$this->enviarNotificacion($response);
				}
			}
		}
	}

	public function notificarAprobacionFondoSolicitante($idSuceso = '', $idFondo = '')
	{
		if ($idSuceso != '' && $idFondo != '') {
			$tblFondo = new Fondos_Ds_Fondo();

			$rsFondo = $tblFondo->getRow(['fon_id' => $idFondo]);

			if ($rsFondo !== FALSE) {
				$fechaRegistro = new DateTime();

				$datosNotificacion = array(
					'ntf_usu_id_de' => $_SESSION[FE_USER_SESSION]['usu_id'],
					'ntf_usu_id_para' => $rsFondo['fon_usu_id_creador'],
					'ntf_suc_id' => $idSuceso,
					'ntf_mod_id' => MOD_FONDOS,
					'ntf_proceso_clave' => PROC_FONDO,
					'ntf_proceso_valor' => $idFondo,
					'ntf_hito' => HITO_FONDO_APROBADO,
					'ntf_estado' => 0,
					'ntf_tipo' => 1, // Informar
					'ntf_fecha_registro' => $fechaRegistro->format('Y-m-d'),
					'ntf_hora_registro' => $fechaRegistro->format('H:i:s')
				);

				//ingresar la notificacion
				$this->insert($datosNotificacion);


				$response = [
					'tipo' => 1000,
					'accion' => 1001,
					'usuario' => $rsSolicitudEfectivo['sef_usu_id_creador']
				];

				$this->enviarNotificacion($response);
			}
		}
	}

	public function notificarDesaprobacionFondoSolicitante($idSuceso = '', $idFondo = '')
	{
		if ($idSuceso != '' && $idFondo != '') {
			$tblFondo = new Fondos_Ds_Fondo();

			$rsFondo = $tblFondo->getRow(['fon_id' => $idFondo]);

			if ($rsFondo !== FALSE) {
				$fechaRegistro = new DateTime();

				$datosNotificacion = array(
					'ntf_usu_id_de' => $_SESSION[FE_USER_SESSION]['usu_id'],
					'ntf_usu_id_para' => $rsFondo['fon_usu_id_creador'],
					'ntf_suc_id' => $idSuceso,
					'ntf_mod_id' => MOD_FONDOS,
					'ntf_proceso_clave' => PROC_FONDO,
					'ntf_proceso_valor' => $idFondo,
					'ntf_hito' => HITO_FONDO_DESAPROBADO,
					'ntf_estado' => 0,
					'ntf_tipo' => 1, // Informar
					'ntf_fecha_registro' => $fechaRegistro->format('Y-m-d'),
					'ntf_hora_registro' => $fechaRegistro->format('H:i:s')
				);

				//ingresar la notificacion
				$this->insert($datosNotificacion);


				$response = [
					'tipo' => 1000,
					'accion' => 1001,
					'usuario' => $rsSolicitudEfectivo['sef_usu_id_creador']
				];

				$this->enviarNotificacion($response);
			}
		}
	}

	// Notificaciones De MODULO FACTURACION

	public function notificarIngresoFctDocumento($idSuceso = '', $idDocumento = '')
	{
		if ($idSuceso != '' && $idDocumento != '') {
			$tblPersonaPersona = new Personas_Ds_PersonaPersona();

			$rsSupervisoresUsuario = $tblPersonaPersona->getSupervisores($_SESSION[FE_USER_SESSION]['__persona']['prs_id'], MOD_FACTURACION);

			if ($rsSupervisoresUsuario !== FALSE) {
				foreach ($rsSupervisoresUsuario as $itemSupervisor) {
					$fechaRegistro = new DateTime();

					$datosNotificacion = array(
						'ntf_usu_id_de' => $_SESSION[FE_USER_SESSION]['usu_id'],
						'ntf_usu_id_para' => $itemSupervisor['usu_id'],
						'ntf_suc_id' => $idSuceso,
						'ntf_mod_id' => MOD_FACTURACION,
						'ntf_proceso_clave' => PROC_FCT_DOCUMENTO,
						'ntf_proceso_valor' => $idDocumento,
						'ntf_hito' => HITO_FCT_DOCUMENTO_INGRESADO,
						'ntf_estado' => 0,
						'ntf_tipo' => 2, // Tipo por que informa y puede generar acción
						'ntf_fecha_registro' => $fechaRegistro->format('Y-m-d'),
						'ntf_hora_registro' => $fechaRegistro->format('H:i:s')
					);

					//ingresar la notificacion
					$this->insert($datosNotificacion);

					$response = [
						'tipo' => 1000,
						'accion' => 1001,
						'usuario' => $itemSupervisor['usu_id']
					];

					$this->enviarNotificacion($response);
				}
			}
		}
	}

	public function notificarAprobacionParcialFctDocumento($idSuceso = '', $idDocumento = '')
	{
		if ($idSuceso != '' && $idDocumento != '') {

			$tblPersonaPersona = new Personas_Ds_PersonaPersona();

			$rsSupervisoresUsuario = $tblPersonaPersona->getSupervisores($_SESSION[FE_USER_SESSION]['__persona']['prs_id'], MOD_FACTURACION);

			if ($rsSupervisoresUsuario !== FALSE) {
				foreach ($rsSupervisoresUsuario as $itemSupervisor) {
					$fechaRegistro = new DateTime();

					$datosNotificacion = array(
						'ntf_usu_id_de' => $_SESSION[FE_USER_SESSION]['usu_id'],
						'ntf_usu_id_para' => $itemSupervisor['usu_id'],
						'ntf_suc_id' => $idSuceso,
						'ntf_mod_id' => MOD_FACTURACION,
						'ntf_proceso_clave' => PROC_FCT_DOCUMENTO,
						'ntf_proceso_valor' => $idDocumento,
						'ntf_hito' => HITO_FCT_DOCUMENTO_APROBADO_PARCIAL,
						'ntf_estado' => 0,
						'ntf_tipo' => 2, // tipo por que informa y puede generar acción
						'ntf_fecha_registro' => $fechaRegistro->format('Y-m-d'),
						'ntf_hora_registro' => $fechaRegistro->format('H:i:s')
					);

					//ingresar la notificacion
					$this->insert($datosNotificacion);

					$response = [
						'tipo' => 1000,
						'accion' => 1001,
						'usuario' => $itemSupervisor['usu_id']
					];

					$this->enviarNotificacion($response);
				}
			}
		}
	}

	public function notificarAprobacionParcialFctDocumentoCreador($idSuceso = '', $idDocumento = '')
	{
		if ($idSuceso != '' && $idDocumento != '') {
			//include_once(LIB_ROOT . DS .'xmpp' . DS . 'vendor' .DS . 'autoload.php');

			$tblFctDocumento = new Facturacion_Ds_FctDocumento();

			$rsDocumento = $tblFctDocumento->getRow(array('doc_id' => $idDocumento));

			if ($rsDocumento !== FALSE) {
				$fechaRegistro = new DateTime();

				$datosNotificacion = array(
					'ntf_usu_id_de' => $_SESSION[FE_USER_SESSION]['usu_id'],
					'ntf_usu_id_para' => $rsDocumento['doc_usu_id_creador'],
					'ntf_suc_id' => $idSuceso,
					'ntf_mod_id' => MOD_FACTURACION,
					'ntf_proceso_clave' => PROC_FCT_DOCUMENTO,
					'ntf_proceso_valor' => $idDocumento,
					'ntf_hito' => HITO_FCT_DOCUMENTO_APROBADO_PARCIAL,
					'ntf_estado' => 0,
					'ntf_tipo' => 1,
					'ntf_fecha_registro' => $fechaRegistro->format('Y-m-d'),
					'ntf_hora_registro' => $fechaRegistro->format('H:i:s')
				);

				//ingresar la notificacion
				$this->insert($datosNotificacion);

				$response = [
					'tipo' => 1000,
					'accion' => 1001,
					'usuario' => $rsDocumento['doc_usu_id_creador']
				];

				//Cerrar notificación anterior
				$this->update(array('ntf_estado' => 1), array('conditions' => 'ntf_usu_id_de = ? AND ntf_proceso_clave = ? AND ntf_proceso_valor = ? AND ntf_hito = ?', 'bind' => array($rsDocumento['doc_usu_id_creador'], PROC_FCT_DOCUMENTO, $idDocumento, PROC_FCT_DOCUMENTO_APROBADO_PARCIAL)));

				$this->enviarNotificacion($response);
			}
		}
	}

	public function notificarAprobacionFctDocumento($idSuceso = '', $idDocumento = '')
	{
		if ($idSuceso != '' && $idDocumento != '') {

			$tblPersonaPersona = new Personas_Ds_PersonaPersona();

			$rsSupervisoresUsuario = $tblPersonaPersona->getSupervisores($_SESSION[FE_USER_SESSION]['__persona']['prs_id'], MOD_FACTURACION);

			if ($rsSupervisoresUsuario !== FALSE) {
				foreach ($rsSupervisoresUsuario as $itemSupervisor) {
					$fechaRegistro = new DateTime();

					$datosNotificacion = array(
						'ntf_usu_id_de' => $_SESSION[FE_USER_SESSION]['usu_id'],
						'ntf_usu_id_para' => $itemSupervisor['usu_id'],
						'ntf_suc_id' => $idSuceso,
						'ntf_mod_id' => MOD_FACTURACION,
						'ntf_proceso_clave' => PROC_FCT_DOCUMENTO,
						'ntf_proceso_valor' => $idDocumento,
						'ntf_hito' => HITO_FCT_DOCUMENTO_APROBADO,
						'ntf_estado' => 0,
						'ntf_tipo' => 2, // tipo por que informa y puede generar acción
						'ntf_fecha_registro' => $fechaRegistro->format('Y-m-d'),
						'ntf_hora_registro' => $fechaRegistro->format('H:i:s')
					);

					//ingresar la notificacion
					$this->insert($datosNotificacion);

					$response = [
						'tipo' => 1000,
						'accion' => 1001,
						'usuario' => $itemSupervisor['usu_id']
					];

					$this->enviarNotificacion($response);
				}
			}
		}
	}

	public function notificarAprobacionFctDocumentoCreador($idSuceso = '', $idDocumento = '')
	{
		if ($idSuceso != '' && $idDocumento != '') {
			//include_once(LIB_ROOT . DS .'xmpp' . DS . 'vendor' .DS . 'autoload.php');

			$tblFctDocumento = new Facturacion_Ds_FctDocumento();

			$rsDocumento = $tblFctDocumento->getRow(array('doc_id' => $idDocumento));

			if ($rsDocumento !== FALSE) {
				$fechaRegistro = new DateTime();

				$datosNotificacion = array(
					'ntf_usu_id_de' => $_SESSION[FE_USER_SESSION]['usu_id'],
					'ntf_usu_id_para' => $rsDocumento['doc_usu_id_creador'],
					'ntf_suc_id' => $idSuceso,
					'ntf_mod_id' => MOD_FACTURACION,
					'ntf_proceso_clave' => PROC_FCT_DOCUMENTO,
					'ntf_proceso_valor' => $idDocumento,
					'ntf_hito' => HITO_FCT_DOCUMENTO_APROBADO,
					'ntf_estado' => 0,
					'ntf_tipo' => 1,
					'ntf_fecha_registro' => $fechaRegistro->format('Y-m-d'),
					'ntf_hora_registro' => $fechaRegistro->format('H:i:s')
				);

				//ingresar la notificacion
				$this->insert($datosNotificacion);

				$response = [
					'tipo' => 1000,
					'accion' => 1001,
					'usuario' => $rsDocumento['doc_usu_id_creador']
				];

				//Cerrar notificación anterior
				$this->update(array('ntf_estado' => 1), array('conditions' => 'ntf_usu_id_de = ? AND ntf_proceso_clave = ? AND ntf_proceso_valor = ? AND ntf_hito = ?', 'bind' => array($rsDocumento['doc_usu_id_creador'], PROC_FCT_DOCUMENTO, $idDocumento, HITO_FCT_DOCUMENTO_INGRESADO)));

				$this->enviarNotificacion($response);
			}
		}
	}

	//Notificaciones De MODULO RETENCIONES

	public function notificarIngresoRetencion($idSuceso = '', $idRetencion = '')
	{
		if ($idSuceso != '' && $idRetencion != '') {
			//include_once(LIB_ROOT . DS .'xmpp' . DS . 'vendor' .DS . 'autoload.php');

			$tblPersonaPersona = new Personas_Ds_PersonaPersona();

			$rsSupervisoresUsuario = $tblPersonaPersona->getSupervisores($_SESSION[FE_USER_SESSION]['__persona']['prs_id'], MOD_RETENCIONES);

			if ($rsSupervisoresUsuario !== FALSE) {
				foreach ($rsSupervisoresUsuario as $itemSupervisor) {
					$fechaRegistro = new DateTime();

					$datosNotificacion = array(
						'ntf_usu_id_de' => $_SESSION[FE_USER_SESSION]['usu_id'],
						'ntf_usu_id_para' => $itemSupervisor['usu_id'],
						'ntf_suc_id' => $idSuceso,
						'ntf_mod_id' => MOD_RETENCIONES,
						'ntf_proceso_clave' => PROC_FCT_RETENCION,
						'ntf_proceso_valor' => $idRetencion,
						'ntf_hito' => HITO_FCT_RETENCION_INGRESADO,
						'ntf_estado' => 0,
						'ntf_tipo' => 1, // Solo informa
						'ntf_fecha_registro' => $fechaRegistro->format('Y-m-d'),
						'ntf_hora_registro' => $fechaRegistro->format('H:i:s')
					);

					//ingresar la notificacion
					$this->insert($datosNotificacion);

					/*$response = array('status' => 2,
															'type' => 1,
															'user' => md5($itemSupervisor['usu_id']));*/

					$response = [
						'tipo' => 1000,
						'accion' => 1001,
						'usuario' => $itemSupervisor['usu_id']
					];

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

	//Notificaciones De MODULO ASISTENCIA

	public function notificarIngresoPermiso($idSuceso = '', $idPersonaPermiso = '')
	{
		if ($idSuceso != '' && $idPersonaPermiso != '') {
			//include_once(LIB_ROOT . DS .'xmpp' . DS . 'vendor' .DS . 'autoload.php');

			$tblPersonaPersona = new Personas_Ds_PersonaPersona();

			$rsSupervisoresUsuario = $tblPersonaPersona->getSupervisores($_SESSION[FE_USER_SESSION]['__persona']['prs_id'], MOD_ASISTENCIA);

			if ($rsSupervisoresUsuario !== FALSE) {
				foreach ($rsSupervisoresUsuario as $itemSupervisor) {
					$fechaRegistro = new DateTime();

					$datosNotificacion = array(
						'ntf_usu_id_de' => $_SESSION[FE_USER_SESSION]['usu_id'],
						'ntf_usu_id_para' => $itemSupervisor['usu_id'],
						'ntf_suc_id' => $idSuceso,
						'ntf_mod_id' => MOD_ASISTENCIA,
						'ntf_proceso_clave' => PROC_ASISTENCIA_PERMISO,
						'ntf_proceso_valor' => $idPersonaPermiso,
						'ntf_hito' => HITO_ASISTENCIA_PERMISO_INGRESADO,
						'ntf_estado' => 0,
						'ntf_tipo' => 2, // Solo informa
						'ntf_fecha_registro' => $fechaRegistro->format('Y-m-d'),
						'ntf_hora_registro' => $fechaRegistro->format('H:i:s')
					);

					//ingresar la notificacion
					$this->insert($datosNotificacion);

					/*$response = array('status' => 2,
															'type' => 1,
															'user' => md5($itemSupervisor['usu_id']));*/

					$response = [
						'tipo' => 1000,
						'accion' => 1001,
						'usuario' => $itemSupervisor['usu_id']
					];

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

	public function notificarIngresoPermisoAdministrador($idSuceso = '', $idPersonaPermiso = '')
	{
		if ($idSuceso != '' && $idPersonaPermiso != '') {
			$tblUsuarioModulo = new Usuarios_Ds_UsuarioModulo();

			$rsUsuarios = $tblUsuarioModulo->getUsuarioPersonaTipoModulo(MOD_SUB_LISTADO_PERMISOS, 3); //cuando es administrador del módulo o sub-modulo

			if ($rsUsuarios !== FALSE) {
				foreach ($rsUsuarios as $itemUsuario) {
					$fechaRegistro = new DateTime();

					$datosNotificacion = array(
						'ntf_usu_id_de' => $_SESSION[FE_USER_SESSION]['usu_id'],
						'ntf_usu_id_para' => $itemUsuario['usu_id'],
						'ntf_suc_id' => $idSuceso,
						'ntf_mod_id' => MOD_ASISTENCIA,
						'ntf_proceso_clave' => PROC_ASISTENCIA_PERMISO,
						'ntf_proceso_valor' => $idPersonaPermiso,
						'ntf_hito' => HITO_ASISTENCIA_PERMISO_INGRESADO,
						'ntf_estado' => 0,
						'ntf_tipo' => 2, // Solo informa
						'ntf_fecha_registro' => $fechaRegistro->format('Y-m-d'),
						'ntf_hora_registro' => $fechaRegistro->format('H:i:s')
					);

					//ingresar la notificacion
					$this->insert($datosNotificacion);

					/*$response = array('status' => 2,
															'type' => 1,
															'user' => md5($itemUsuario['usu_id']));*/

					$response = [
						'tipo' => 1000,
						'accion' => 1001,
						'usuario' => $itemUsuario['usu_id']
					];

					$this->enviarNotificacion($response);
				}
			}
		}
	}

	public function notificarAccionPermiso($idSuceso = '', $idPersonaPermiso = '', $hito = '')
	{
		if ($idSuceso != '' && $idPersonaPermiso != '' && $hito != '') {

			$tblPersonaPermiso = new Personas_Ds_PersonaPermiso();

			$rsPersonaPermiso = $tblPersonaPermiso->getRow(['pep_id' => $idPersonaPermiso]);

			if ($rsPersonaPermiso !== FALSE) {
				$fechaRegistro = new DateTime();

				$datosNotificacion = array(
					'ntf_usu_id_de' => $_SESSION[FE_USER_SESSION]['usu_id'],
					'ntf_usu_id_para' => $rsPersonaPermiso['pep_usu_id'],
					'ntf_suc_id' => $idSuceso,
					'ntf_mod_id' => MOD_ASISTENCIA,
					'ntf_proceso_clave' => PROC_ASISTENCIA_PERMISO,
					'ntf_proceso_valor' => $idPersonaPermiso,
					'ntf_hito' => $hito,
					'ntf_estado' => 0,
					'ntf_tipo' => 1, // tipo por que informa y puede generar acción
					'ntf_fecha_registro' => $fechaRegistro->format('Y-m-d'),
					'ntf_hora_registro' => $fechaRegistro->format('H:i:s')
				);

				//ingresar la notificacion
				$this->insert($datosNotificacion);

				/*$response = array('status' => 2,
														'type' => 1,
														'user' => md5($rsPersonaPermiso['pep_usu_id']));*/

				$response = [
					'tipo' => 1000,
					'accion' => 1001,
					'usuario' => $rsPersonaPermiso['pep_usu_id']
				];

				//Cerrar notificación anterior
				$this->update(['ntf_estado' => 1], ['conditions' => 'ntf_usu_id_de = ? AND ntf_proceso_clave = ? AND ntf_proceso_valor = ? AND ntf_hito = ?', 'bind' => [$rsPersonaPermiso['pep_usu_id'], PROC_ASISTENCIA_PERMISO, $idPersonaPermiso, HITO_ASISTENCIA_PERMISO_INGRESADO]]);

				$this->enviarNotificacion($response);
			}
		}
	}

	public function notificarAlunacionPermiso($idSuceso = '', $idPersonaPermiso = '')
	{
		if ($idSuceso != '' && $idPersonaPermiso != '') {

			$tblPersonaPermiso = new Personas_Ds_PersonaPermiso();

			$rsPersonaPermiso = $tblPersonaPermiso->getRow(['pep_id' => $idPersonaPermiso]);

			if ($rsPersonaPermiso !== FALSE) {
				$fechaRegistro = new DateTime();

				$datosNotificacion = array(
					'ntf_usu_id_de' => $_SESSION[FE_USER_SESSION]['usu_id'],
					'ntf_usu_id_para' => $rsPersonaPermiso['pep_usu_id'],
					'ntf_suc_id' => $idSuceso,
					'ntf_mod_id' => MOD_ASISTENCIA,
					'ntf_proceso_clave' => PROC_ASISTENCIA_PERMISO,
					'ntf_proceso_valor' => $idPersonaPermiso,
					'ntf_hito' => HITO_ASISTENCIA_PERMISO_ANULADO,
					'ntf_estado' => 0,
					'ntf_tipo' => 1, // tipo por que informa
					'ntf_fecha_registro' => $fechaRegistro->format('Y-m-d'),
					'ntf_hora_registro' => $fechaRegistro->format('H:i:s')
				);

				//ingresar la notificacion
				$this->insert($datosNotificacion);

				/*$response = array('status' => 2,
														'type' => 1,
														'user' => md5($rsPersonaPermiso['pep_usu_id']));*/

				$response = [
					'tipo' => 1000,
					'accion' => 1001,
					'usuario' => $rsPersonaPermiso['pep_usu_id']
				];

				$this->enviarNotificacion($response);

				//Cerrar notificación anterior
				//$this->update(['ntf_estado' => 1], ['conditions' => 'ntf_usu_id_de = ? AND ntf_proceso_clave = ? AND ntf_proceso_valor = ? AND ntf_hito = ?', 'bind' => [$rsPersonaPermiso['pep_usu_id'], PROC_ASISTENCIA_PERMISO, $idPersonaPermiso, HITO_ASISTENCIA_PERMISO_INGRESADO]]);
			}
		}
	}

	public function actualizarNotificacionPorIdPermiso($idPermiso = '')
	{
		if ($idPermiso != '') {
			$this->update(['ntf_estado' => 1], ['conditions' => 'ntf_proceso_clave = ? AND ntf_proceso_valor = ?', 'bind' => [PROC_ASISTENCIA_PERMISO, $idPermiso]]);
		}
	}

	// comisiones
	public function notificarIngresoComision($idSuceso = '', $idAsistenciaComision = '')
	{
		if ($idSuceso != '' && $idAsistenciaComision != '') {
			$tblPersonaPersona = new Personas_Ds_PersonaPersona();

			$rsSupervisoresUsuario = $tblPersonaPersona->getSupervisores($_SESSION[FE_USER_SESSION]['__persona']['prs_id'], MOD_ASISTENCIA);

			if ($rsSupervisoresUsuario !== FALSE) {
				foreach ($rsSupervisoresUsuario as $itemSupervisor) {
					$fechaRegistro = new DateTime();

					$datosNotificacion = array(
						'ntf_usu_id_de' => $_SESSION[FE_USER_SESSION]['usu_id'],
						'ntf_usu_id_para' => $itemSupervisor['usu_id'],
						'ntf_suc_id' => $idSuceso,
						'ntf_mod_id' => MOD_ASISTENCIA,
						'ntf_proceso_clave' => PROC_ASISTENCIA_COMISION,
						'ntf_proceso_valor' => $idAsistenciaComision,
						'ntf_hito' => HITO_ASISTENCIA_COMISION_INGRESADO,
						'ntf_estado' => 0,
						//'ntf_tipo' => 2, // tipo por que informa y puede generar acción
						'ntf_tipo' => 1, // tipo por que informa y puede generar acción
						'ntf_fecha_registro' => $fechaRegistro->format('Y-m-d'),
						'ntf_hora_registro' => $fechaRegistro->format('H:i:s')
					);

					//ingresar la notificacion
					$this->insert($datosNotificacion);

					/*$response = array('status' => 2,
															'type' => 1,
															'user' => md5($itemSupervisor['usu_id']));*/

					$response = [
						'tipo' => 1000,
						'accion' => 1001,
						'usuario' => $itemSupervisor['usu_id']
					];

					$this->enviarNotificacion($response);
				}
			}
		}
	}

	public function notificarAprobacionComision($idSuceso = '', $idAsistenciaComision = '')
	{
		if ($idSuceso != '' && $idAsistenciaComision != '') {
			$tblAsistenciaComision = new Asistencia_Ds_PersonaAsistenciaComision();

			$rsComision = $tblAsistenciaComision->getRow(['pac_id' => $idAsistenciaComision]);

			if ($rsComision !== FALSE) {
				$tblUsuario = new Usuarios_Ds_Usuario();

				$rsUsuario = $tblUsuario->getRow(['usu_prs_id' => $rsComision['pac_prs_id'], 'usu_eliminado' => 0]);

				if ($rsUsuario !== FALSE) {
					$fechaRegistro = new DateTime();

					$datosNotificacion = array(
						'ntf_usu_id_de' => $_SESSION[FE_USER_SESSION]['usu_id'],
						'ntf_usu_id_para' => $rsUsuario['usu_id'],
						'ntf_suc_id' => $idSuceso,
						'ntf_mod_id' => MOD_ASISTENCIA,
						'ntf_proceso_clave' => PROC_ASISTENCIA_COMISION,
						'ntf_proceso_valor' => $idAsistenciaComision,
						'ntf_hito' => HITO_ASISTENCIA_COMISION_APROBADO,
						'ntf_estado' => 0,
						'ntf_tipo' => 1, // solo informa
						'ntf_fecha_registro' => $fechaRegistro->format('Y-m-d'),
						'ntf_hora_registro' => $fechaRegistro->format('H:i:s')
					);

					//ingresar la notificacion
					$this->insert($datosNotificacion);

					/*$response = array('status' => 2,
																	'type' => 1,
																	'user' => md5($rsUsuario['usu_id']));*/

					$response = [
						'tipo' => 1000,
						'accion' => 1001,
						'usuario' => $rsUsuario['usu_id']
					];

					//Cerrar notificación anterior
					$this->update(['ntf_estado' => 1], ['conditions' => 'ntf_usu_id_de = ? AND ntf_proceso_clave = ? AND ntf_proceso_valor = ? AND ntf_hito = ?', 'bind' => [$rsUsuario['usu_id'], PROC_ASISTENCIA_COMISION, $idAsistenciaComision, HITO_ASISTENCIA_COMISION_INGRESADO]]);

					$this->enviarNotificacion($response);
				}
			}
		}
	}

	public function notificarRechazoComision($idSuceso = '', $idAsistenciaComision = '')
	{
		if ($idSuceso != '' && $idAsistenciaComision != '') {
			$tblAsistenciaComision = new Asistencia_Ds_PersonaAsistenciaComision();

			$rsComision = $tblAsistenciaComision->getRow(['pac_id' => $idAsistenciaComision]);

			if ($rsComision !== FALSE) {
				$tblUsuario = new Usuarios_Ds_Usuario();

				$rsUsuario = $tblUsuario->getRow(['usu_prs_id' => $rsComision['pac_prs_id'], 'usu_eliminado' => 0]);

				if ($rsUsuario !== FALSE) {
					$fechaRegistro = new DateTime();

					$datosNotificacion = array(
						'ntf_usu_id_de' => $_SESSION[FE_USER_SESSION]['usu_id'],
						'ntf_usu_id_para' => $rsUsuario['usu_id'],
						'ntf_suc_id' => $idSuceso,
						'ntf_mod_id' => MOD_ASISTENCIA,
						'ntf_proceso_clave' => PROC_ASISTENCIA_COMISION,
						'ntf_proceso_valor' => $idAsistenciaComision,
						'ntf_hito' => HITO_ASISTENCIA_COMISION_RECHAZADO,
						'ntf_estado' => 0,
						'ntf_tipo' => 1, // solo informa
						'ntf_fecha_registro' => $fechaRegistro->format('Y-m-d'),
						'ntf_hora_registro' => $fechaRegistro->format('H:i:s')
					);

					//ingresar la notificacion
					$this->insert($datosNotificacion);

					/*$response = array('status' => 2,
																	'type' => 1,
																	'user' => md5($rsUsuario['usu_id']));*/

					$response = [
						'tipo' => 1000,
						'accion' => 1001,
						'usuario' => $rsUsuario['usu_id']
					];

					//Cerrar notificación anterior
					$this->update(['ntf_estado' => 1], ['conditions' => 'ntf_usu_id_de = ? AND ntf_proceso_clave = ? AND ntf_proceso_valor = ? AND ntf_hito = ?', 'bind' => [$rsUsuario['usu_id'], PROC_ASISTENCIA_COMISION, $idAsistenciaComision, HITO_ASISTENCIA_COMISION_INGRESADO]]);

					$this->enviarNotificacion($response);
				}
			}
		}
	}

	//Notificaciones de MODULO HELPDESK
	public function notificarEnvioIncidencia($idSuceso = '', $idIncidencia = '')
	{
		if ($idSuceso != '' && $idIncidencia != '') {
			$tblUsuarioModulo = new Usuarios_Ds_UsuarioModulo();

			$rsPersonas = $tblUsuarioModulo->getUsuarioPersonaModulo(MOD_HELPDESK);

			if ($rsPersonas !== FALSE) {
				foreach ($rsPersonas as $itemPersona) {
					$fechaRegistro = new DateTime();

					$datosNotificacion = array(
						'ntf_usu_id_de' => $_SESSION[FE_USER_SESSION]['usu_id'],
						'ntf_usu_id_para' => $itemPersona['usu_id'],
						'ntf_suc_id' => $idSuceso,
						'ntf_mod_id' => MOD_HELPDESK,
						'ntf_proceso_clave' => PROC_HELPDESK,
						'ntf_proceso_valor' => $idIncidencia,
						'ntf_hito' => HITO_HELPDESK_ENVIADO,
						'ntf_estado' => 0,
						'ntf_tipo' => 2, // tipo por que informa y puede generar acción
						'ntf_fecha_registro' => $fechaRegistro->format('Y-m-d'),
						'ntf_hora_registro' => $fechaRegistro->format('H:i:s')
					);

					//ingresar la notificacion
					$this->insert($datosNotificacion);

					/*$response = array('status' => 2,
															'type' => 1,
															'user' => md5($itemPersona['usu_id']));*/

					$response = [
						'tipo' => 1000,
						'accion' => 1001,
						'usuario' => $itemPersona['usu_id']
					];

					$this->enviarNotificacion($response);
				}
			}
		}
	}

	public function notificarAccionIncidencia($idSuceso = '', $idIncidencia = '', $hito = '')
	{
		if ($idSuceso != '' && $idIncidencia != '' && $hito != '') {

			$tblHelpdeskIncidencia = new Helpdesk_Ds_Incidencia();

			$rsIncidencia = $tblHelpdeskIncidencia->getRow(['hin_id' => $idIncidencia]);

			if ($rsIncidencia !== FALSE) {
				$fechaRegistro = new DateTime();

				$datosNotificacion = array(
					'ntf_usu_id_de' => $_SESSION[FE_USER_SESSION]['usu_id'],
					'ntf_usu_id_para' => $rsIncidencia['hin_usu_id_creador'],
					'ntf_suc_id' => $idSuceso,
					'ntf_mod_id' => MOD_HELPDESK,
					'ntf_proceso_clave' => PROC_HELPDESK,
					'ntf_proceso_valor' => $idIncidencia,
					'ntf_hito' => $hito,
					'ntf_estado' => 0,
					'ntf_tipo' => 1, // tipo por que informa y puede generar acción
					'ntf_fecha_registro' => $fechaRegistro->format('Y-m-d'),
					'ntf_hora_registro' => $fechaRegistro->format('H:i:s')
				);

				//ingresar la notificacion
				$this->insert($datosNotificacion);

				/*$response = array('status' => 2,
														'type' => 1,
														'user' => md5($rsIncidencia['hin_usu_id_creador']));*/

				$response = [
					'tipo' => 1000,
					'accion' => 1001,
					'usuario' => $rsIncidencia['hin_usu_id_creador']
				];


				//Cerrar notificación anterior -> cuando enviaron
				$this->update(['ntf_estado' => 1], ['conditions' => 'ntf_usu_id_de = ? AND ntf_proceso_clave = ? AND ntf_proceso_valor = ? AND ntf_hito = ?', 'bind' => [$rsIncidencia['hin_usu_id_creador'], PROC_HELPDESK, $idIncidencia, HITO_HELPDESK_ENVIADO]]);

				//Cerrar notificación anterior -> cuando le asignan
				if ($rsIncidencia['hin_usu_id_asignado'] != '') {
					$this->update(['ntf_estado' => 1], ['conditions' => 'ntf_usu_id_de <> ? AND ntf_proceso_clave = ? AND ntf_proceso_valor = ? AND ntf_hito = ?', 'bind' => [$rsIncidencia['hin_usu_id_creador'], PROC_HELPDESK, $idIncidencia, HITO_HELPDESK_ASIGNADO]]);
				}

				$this->enviarNotificacion($response);
			}
		}
	}

	public function notificarAsignacionIncidencia($idSuceso = '', $idIncidencia = '')
	{
		if ($idSuceso != '' && $idIncidencia != '') {

			$tblHelpdeskIncidencia = new Helpdesk_Ds_Incidencia();

			$rsIncidencia = $tblHelpdeskIncidencia->getRow(['hin_id' => $idIncidencia]);

			if ($rsIncidencia !== FALSE) {
				$fechaRegistro = new DateTime();

				$datosNotificacion = array(
					'ntf_usu_id_de' => $_SESSION[FE_USER_SESSION]['usu_id'],
					'ntf_usu_id_para' => $rsIncidencia['hin_usu_id_creador'],
					'ntf_suc_id' => $idSuceso,
					'ntf_mod_id' => MOD_HELPDESK,
					'ntf_proceso_clave' => PROC_HELPDESK,
					'ntf_proceso_valor' => $idIncidencia,
					'ntf_hito' => HITO_HELPDESK_ASIGNADO,
					'ntf_estado' => 0,
					'ntf_tipo' => 1, // tipo por que informa y puede generar acción
					'ntf_fecha_registro' => $fechaRegistro->format('Y-m-d'),
					'ntf_hora_registro' => $fechaRegistro->format('H:i:s')
				);

				//ingresar la notificacion
				$this->insert($datosNotificacion);

				/*$response = array('status' => 2,
														'type' => 1,
														'user' => md5($rsIncidencia['hin_usu_id_creador']));*/

				$response = [
					'tipo' => 1000,
					'accion' => 1001,
					'usuario' => $rsIncidencia['hin_usu_id_creador']
				];

				$this->enviarNotificacion($response);
			}
		}
	}

	public function notificarAsignadoIncidencia($idSuceso = '', $idIncidencia = '')
	{
		if ($idSuceso != '' && $idIncidencia != '') {

			$tblHelpdeskIncidencia = new Helpdesk_Ds_Incidencia();

			$rsIncidencia = $tblHelpdeskIncidencia->getRow(['hin_id' => $idIncidencia]);

			if ($rsIncidencia !== FALSE) {
				$fechaRegistro = new DateTime();

				$datosNotificacion = array(
					'ntf_usu_id_de' => $_SESSION[FE_USER_SESSION]['usu_id'],
					'ntf_usu_id_para' => $rsIncidencia['hin_usu_id_asignado'],
					'ntf_suc_id' => $idSuceso,
					'ntf_mod_id' => MOD_HELPDESK,
					'ntf_proceso_clave' => PROC_HELPDESK,
					'ntf_proceso_valor' => $idIncidencia,
					'ntf_hito' => HITO_HELPDESK_ASIGNADO,
					'ntf_estado' => 0,
					'ntf_tipo' => 0,
					'ntf_fecha_registro' => $fechaRegistro->format('Y-m-d'),
					'ntf_hora_registro' => $fechaRegistro->format('H:i:s')
				);

				//ingresar la notificacion
				$this->insert($datosNotificacion);

				$response = array(
					'status' => 2,
					'type' => 1,
					'user' => md5($rsIncidencia['hin_usu_id_asignado'])
				);

				$response = [
					'tipo' => 1000,
					'accion' => 1001,
					'usuario' => $rsIncidencia['hin_usu_id_asignado']
				];

				$this->enviarNotificacion($response);
			}
		}
	}

	//notificaciones de MODULO AGENDA
	public function notificarAgendaEvento($idSuceso = '', $idEventoAgenda = '')
	{
		if ($idSuceso != '' && $idEventoAgenda != '') {
			$tblPersonaAgenda = new Personas_Ds_PersonaAgenda();

			$rsEventoAgenda = $tblPersonaAgenda->getAgenda($idEventoAgenda);

			if ($rsEventoAgenda !== FALSE) {
				$listaUsuarios = [];

				if ($rsEventoAgenda['pgn_invitados_todos'] == 1) {
					$tblUsuario = new Usuarios_Ds_Usuario();

					$rsUsuarios = $tblUsuario->getListaUsuariosPersonasActivas($rsEventoAgenda['pgn_usu_id']);

					if (count($rsUsuarios['rs']) > 0) {
						foreach ($rsUsuarios as $item) {
							$listaUsuarios[] = $item['usu_id'];
						}
					}
				} else {
					if (count($rsEventoAgenda['invitados']) > 0) {
						foreach ($rsEventoAgenda['invitados'] as $item) {
							$listaUsuarios[] = $item['pgi_usu_id'];
						}
					}
				}

				foreach ($listaUsuarios as $item) {
					$fechaRegistro = new DateTime();

					$datosNotificacion = array(
						'ntf_usu_id_de' => $rsEventoAgenda['pgn_usu_id'],
						'ntf_usu_id_para' => $item,
						'ntf_suc_id' => $idSuceso,
						'ntf_mod_id' => MOD_AGENDA,
						'ntf_proceso_clave' => PROC_AGENDA,
						'ntf_proceso_valor' => $idEventoAgenda,
						'ntf_hito' => HITO_AGENDA_REGISTRADO,
						'ntf_estado' => 0,
						'ntf_tipo' => 1, // tipo por que informa y puede generar acción
						'ntf_fecha_registro' => $fechaRegistro->format('Y-m-d'),
						'ntf_hora_registro' => $fechaRegistro->format('H:i:s'),
						'ntf_grupo' => 2
					);

					//ingresar la notificacion
					$this->insert($datosNotificacion);

					/*$response = array('status' => 2,
															'type' => 1,
															'user' => md5($itemPersona['usu_id']));*/

					$response = [
						'tipo' => 2000,
						'accion' => 2001,
						'usuario' => $item
					];

					$this->enviarNotificacion($response);
				}
			}
		}
	}

	public function notificarAgendaEventoModificado($idSuceso = '', $idEventoAgenda = '')
	{
		if ($idSuceso != '' && $idEventoAgenda != '') {
			$tblPersonaAgenda = new Personas_Ds_PersonaAgenda();

			$rsEventoAgenda = $tblPersonaAgenda->getAgenda($idEventoAgenda);

			if ($rsEventoAgenda !== FALSE) {
				$listaUsuarios = [];

				if ($rsEventoAgenda['pgn_invitados_todos'] == 1) {
					$tblUsuario = new Usuarios_Ds_Usuario();

					$rsUsuarios = $tblUsuario->getListaUsuariosPersonasActivas($rsEventoAgenda['pgn_usu_id']);

					if (count($rsUsuarios['rs']) > 0) {
						foreach ($rsUsuarios as $item) {
							$listaUsuarios[] = $item['usu_id'];
						}
					}
				} else {
					if (count($rsEventoAgenda['invitados']) > 0) {
						foreach ($rsEventoAgenda['invitados'] as $item) {
							$listaUsuarios[] = $item['pgi_usu_id'];
						}
					}
				}

				foreach ($listaUsuarios as $item) {
					$fechaRegistro = new DateTime();

					$datosNotificacion = array(
						'ntf_usu_id_de' => $rsEventoAgenda['pgn_usu_id'],
						'ntf_usu_id_para' => $item,
						'ntf_suc_id' => $idSuceso,
						'ntf_mod_id' => MOD_AGENDA,
						'ntf_proceso_clave' => PROC_AGENDA,
						'ntf_proceso_valor' => $idEventoAgenda,
						'ntf_hito' => HITO_AGENDA_MODIFICADO,
						'ntf_estado' => 0,
						'ntf_tipo' => 1, // tipo por que informa y puede generar acción
						'ntf_fecha_registro' => $fechaRegistro->format('Y-m-d'),
						'ntf_hora_registro' => $fechaRegistro->format('H:i:s'),
						'ntf_grupo' => 2
					);

					//ingresar la notificacion
					$this->insert($datosNotificacion);

					/*$response = array('status' => 2,
															'type' => 1,
															'user' => md5($itemPersona['usu_id']));*/

					$response = [
						'tipo' => 2000,
						'accion' => 2001,
						'usuario' => $item
					];

					$this->enviarNotificacion($response);
				}
			}
		}
	}

	public function notificarAgendaEventoRecordatorio($idSuceso = '', $idEventoAgenda = '')
	{
		if ($idSuceso != '' && $idEventoAgenda != '') {
			$tblPersonaAgenda = new Personas_Ds_PersonaAgenda();

			$rsEventoAgenda = $tblPersonaAgenda->getAgenda($idEventoAgenda);

			if ($rsEventoAgenda !== FALSE) {
				//$listaUsuarios = [];

				$listaUsuarios[] = $rsEventoAgenda['pgn_usu_id'];

				if ($rsEventoAgenda['pgn_invitados_todos'] == 1) {
					$tblUsuario = new Usuarios_Ds_Usuario();

					$rsUsuarios = $tblUsuario->getListaUsuariosPersonasActivas($rsEventoAgenda['pgn_usu_id']);

					if (count($rsUsuarios['rs']) > 0) {
						foreach ($rsUsuarios as $item) {
							$listaUsuarios[] = $item['usu_id'];
						}
					}
				} else {
					if (count($rsEventoAgenda['invitados']) > 0) {
						foreach ($rsEventoAgenda['invitados'] as $item) {
							$listaUsuarios[] = $item['pgi_usu_id'];
						}
					}
				}

				foreach ($listaUsuarios as $item) {
					$fechaRegistro = new DateTime();

					$datosNotificacion = array(
						'ntf_usu_id_de' => $rsEventoAgenda['pgn_usu_id'],
						'ntf_usu_id_para' => $item,
						'ntf_suc_id' => $idSuceso,
						'ntf_mod_id' => MOD_AGENDA,
						'ntf_proceso_clave' => PROC_AGENDA,
						'ntf_proceso_valor' => $idEventoAgenda,
						'ntf_hito' => HITO_AGENDA_RECORDATORIO,
						'ntf_estado' => 0,
						'ntf_tipo' => 1, // tipo por que informa y puede generar acción
						'ntf_fecha_registro' => $fechaRegistro->format('Y-m-d'),
						'ntf_hora_registro' => $fechaRegistro->format('H:i:s'),
						'ntf_grupo' => 2
					);

					//ingresar la notificacion
					$this->insert($datosNotificacion);

					/*$response = array('status' => 2,
															'type' => 1,
															'user' => md5($itemPersona['usu_id']));*/

					$response = [
						'tipo' => 2000,
						'accion' => 2001,
						'usuario' => $item
					];

					$this->enviarNotificacionRoot($response);
				}
			}
		}
	}

	public function notificarAgendaEventoTareasCulminadas($idSuceso = '', $idEventoAgenda = '', $idUsuario = '')
	{
		// $idUsuario es del usuario que ha culminado las tareas
		if ($idSuceso != '' && $idEventoAgenda != '' && $idUsuario != '') {
			$tblPersonaAgenda = new Personas_Ds_PersonaAgenda();

			$rsEventoAgenda = $tblPersonaAgenda->getAgenda($idEventoAgenda);

			if ($rsEventoAgenda !== FALSE) {
				$listaUsuarios = [];

				if ($rsEventoAgenda['pgn_invitados_todos'] == 1) {
					$tblUsuario = new Usuarios_Ds_Usuario();

					$rsUsuarios = $tblUsuario->getListaUsuariosPersonasActivas($rsEventoAgenda['pgn_usu_id']);

					if (count($rsUsuarios['rs']) > 0) {
						foreach ($rsUsuarios as $item) {
							$listaUsuarios[] = $item['usu_id'];
						}
					}
				} else {
					if (count($rsEventoAgenda['invitados']) > 0) {
						foreach ($rsEventoAgenda['invitados'] as $item) {
							$listaUsuarios[] = $item['pgi_usu_id'];
						}
					}
				}

				foreach ($listaUsuarios as $item) {
					$fechaRegistro = new DateTime();

					$datosNotificacion = array(
						'ntf_usu_id_de' => $rsEventoAgenda['pgn_usu_id'],
						'ntf_usu_id_para' => $item,
						'ntf_suc_id' => $idSuceso,
						'ntf_mod_id' => MOD_AGENDA,
						'ntf_proceso_clave' => PROC_AGENDA,
						'ntf_proceso_valor' => $idEventoAgenda,
						'ntf_hito' => HITO_AGENDA_TAREAS_CULMINADAS,
						'ntf_estado' => 0,
						'ntf_tipo' => 1, // tipo por que informa y puede generar acción
						'ntf_fecha_registro' => $fechaRegistro->format('Y-m-d'),
						'ntf_hora_registro' => $fechaRegistro->format('H:i:s'),
						'ntf_grupo' => 2
					);

					//ingresar la notificacion
					$this->insert($datosNotificacion);

					/*$response = array('status' => 2,
															'type' => 1,
															'user' => md5($itemPersona['usu_id']));*/

					$response = [
						'tipo' => 2000,
						'accion' => 2001,
						'usuario' => $item
					];

					$this->enviarNotificacion($response);
				}

				$fechaRegistro = new DateTime();

				$datosNotificacion = array(
					'ntf_usu_id_de' => $idUsuario,
					'ntf_usu_id_para' => $rsEventoAgenda['pgn_usu_id'],
					'ntf_suc_id' => $idSuceso,
					'ntf_mod_id' => MOD_AGENDA,
					'ntf_proceso_clave' => PROC_AGENDA,
					'ntf_proceso_valor' => $idEventoAgenda,
					'ntf_hito' => HITO_AGENDA_TAREAS_CULMINADAS,
					'ntf_estado' => 0,
					'ntf_tipo' => 1, // tipo por que informa y puede generar acción
					'ntf_fecha_registro' => $fechaRegistro->format('Y-m-d'),
					'ntf_hora_registro' => $fechaRegistro->format('H:i:s'),
					'ntf_grupo' => 2
				);

				//ingresar la notificacion
				$this->insert($datosNotificacion);

				/*$response = array('status' => 2,
															'type' => 1,
															'user' => md5($itemPersona['usu_id']));*/

				$response = [
					'tipo' => 2000,
					'accion' => 2001,
					'usuario' => $item
				];

				$this->enviarNotificacion($response);
			}
		}
	}

	//notificaciones  de MÓDULO ACTIVIDADES
	public function notificarActividadAsignado($idSuceso = '', $idActividad = '')
	{
		if ($idSuceso != '' && $idActividad != '') {
			$tblPersonaActividad = new Personas_Ds_PersonaActividad();

			$rsActividad = $tblPersonaActividad->getActividad($idActividad);

			if ($rsActividad !== FALSE) {
				$listaUsuarios = [];

				if (count($rsActividad['asignados']) > 0) {
					foreach ($rsActividad['asignados'] as $item) {
						$listaUsuarios[] = $item['pca_usu_id'];
					}
				}

				foreach ($listaUsuarios as $item) {
					$fechaRegistro = new DateTime();

					$datosNotificacion = array(
						'ntf_usu_id_de' => $rsActividad['pac_usu_id'],
						'ntf_usu_id_para' => $item,
						'ntf_suc_id' => $idSuceso,
						'ntf_mod_id' => MOD_ACTIVIDAD,
						'ntf_proceso_clave' => PROC_ACTIVIDAD,
						'ntf_proceso_valor' => $idActividad,
						'ntf_hito' => HITO_ACTIVIDAD_REGISTRADO,
						'ntf_estado' => 0,
						'ntf_tipo' => 1, // tipo por que informa y puede generar acción
						'ntf_fecha_registro' => $fechaRegistro->format('Y-m-d'),
						'ntf_hora_registro' => $fechaRegistro->format('H:i:s'),
						'ntf_grupo' => 2
					);

					//ingresar la notificacion
					$this->insert($datosNotificacion);

					/*$response = array('status' => 2,
															'type' => 1,
															'user' => md5($itemPersona['usu_id']));*/

					$response = [
						'tipo' => 2000,
						'accion' => 2001,
						'usuario' => $item
					];

					$this->enviarNotificacion($response);
				}
			}
		}
	}

	public function notificarActividadModificado($idSuceso = '', $idActividad = '')
	{
		if ($idSuceso != '' && $idActividad != '') {
			$tblPersonaActividad = new Personas_Ds_PersonaActividad();

			$rsActividad = $tblPersonaActividad->getActividad($idActividad);

			if ($rsActividad !== FALSE) {
				$listaUsuarios = [];

				if (count($rsActividad['asignados']) > 0) {
					foreach ($rsActividad['asignados'] as $item) {
						$listaUsuarios[] = $item['pca_usu_id'];
					}
				}

				foreach ($listaUsuarios as $item) {
					$fechaRegistro = new DateTime();

					$datosNotificacion = array(
						'ntf_usu_id_de' => $rsActividad['pac_usu_id'],
						'ntf_usu_id_para' => $item,
						'ntf_suc_id' => $idSuceso,
						'ntf_mod_id' => MOD_ACTIVIDAD,
						'ntf_proceso_clave' => PROC_ACTIVIDAD,
						'ntf_proceso_valor' => $idActividad,
						'ntf_hito' => HITO_ACTIVIDAD_MODIFICADO,
						'ntf_estado' => 0,
						'ntf_tipo' => 1, // tipo por que informa y puede generar acción
						'ntf_fecha_registro' => $fechaRegistro->format('Y-m-d'),
						'ntf_hora_registro' => $fechaRegistro->format('H:i:s'),
						'ntf_grupo' => 2
					);

					//ingresar la notificacion
					$this->insert($datosNotificacion);

					/*$response = array('status' => 2,
															'type' => 1,
															'user' => md5($itemPersona['usu_id']));*/

					$response = [
						'tipo' => 2000,
						'accion' => 2001,
						'usuario' => $item
					];

					$this->enviarNotificacion($response);
				}
			}
		}
	}

	// Notificaciones de MODULO DOCUMENTOS

	public function notificarEnviarDocumentoCargo($idSuceso = '', $idDocumentoCargo = '')
	{
		if ($idSuceso != '' && $idDocumentoCargo != '') {
			$tblDcnDocumentoCargo = new Documentos_Ds_DcnDocumentoCargo();

			$rsDcnDocumentoCargo = $tblDcnDocumentoCargo->getRow(['dcc_id' => $idDocumentoCargo]);

			if ($rsDcnDocumentoCargo !== FALSE) {
				$fechaRegistro = new DateTime();

				$datosNotificacion = array(
					'ntf_usu_id_de' => $rsDcnDocumentoCargo['dcc_usu_id_de'],
					'ntf_usu_id_para' => $rsDcnDocumentoCargo['dcc_usu_id_para'],
					'ntf_suc_id' => $idSuceso,
					'ntf_mod_id' => MOD_DOCUMENTOS,
					'ntf_proceso_clave' => PROC_DOCUMENTO_CARGO,
					'ntf_proceso_valor' => $idDocumentoCargo,
					'ntf_hito' => HITO_DOCUMENTO_CARGO_ENVIADO,
					'ntf_estado' => 0,
					'ntf_tipo' => 0, // realizar una acción
					'ntf_fecha_registro' => $fechaRegistro->format('Y-m-d'),
					'ntf_hora_registro' => $fechaRegistro->format('H:i:s')
				);

				//ingresar la notificacion
				$this->insert($datosNotificacion);

				$response = [
					'tipo' => 1000,
					'accion' => 1001,
					'usuario' => $rsDcnDocumentoCargo['dcc_usu_id_para']
				];

				$this->enviarNotificacion($response);
			}
		}
	}

	public function notificarRecepcionDocumentoCargo($idSuceso = '', $idDocumentoCargo = '')
	{
		if ($idSuceso != '' && $idDocumentoCargo != '') {
			$tblDcnDocumentoCargo = new Documentos_Ds_DcnDocumentoCargo();

			$rsDcnDocumentoCargo = $tblDcnDocumentoCargo->getRow(['dcc_id' => $idDocumentoCargo]);

			if ($rsDcnDocumentoCargo !== FALSE) {
				$fechaRegistro = new DateTime();

				$datosNotificacion = array(
					'ntf_usu_id_de' => $rsDcnDocumentoCargo['dcc_usu_id_para'],
					'ntf_usu_id_para' => $rsDcnDocumentoCargo['dcc_usu_id_de'],
					'ntf_suc_id' => $idSuceso,
					'ntf_mod_id' => MOD_DOCUMENTOS,
					'ntf_proceso_clave' => PROC_DOCUMENTO_CARGO,
					'ntf_proceso_valor' => $idDocumentoCargo,
					'ntf_hito' => HITO_DOCUMENTO_CARGO_RECEPCIONADO,
					'ntf_estado' => 0,
					'ntf_tipo' => 1, // solo informar
					'ntf_fecha_registro' => $fechaRegistro->format('Y-m-d'),
					'ntf_hora_registro' => $fechaRegistro->format('H:i:s')
				);

				//ingresar la notificacion
				$this->insert($datosNotificacion);

				$response = [
					'tipo' => 1000,
					'accion' => 1001,
					'usuario' => $rsDcnDocumentoCargo['dcc_usu_id_de']
				];

				//Cerrar notificación anterior
				$this->update(['ntf_estado' => 1], ['conditions' => 'ntf_usu_id_de = ? AND ntf_proceso_clave = ? AND ntf_proceso_valor = ? AND ntf_hito = ?', 'bind' => [$rsDcnDocumentoCargo['dcc_usu_id_de'], PROC_DOCUMENTO_CARGO, $idDocumentoCargo, HITO_DOCUMENTO_CARGO_ENVIADO]]);


				$this->enviarNotificacion($response);
			}
		}
	}

	public function notificarRechazoDocumentoCargo($idSuceso = '', $idDocumentoCargo = '')
	{
		if ($idSuceso != '' && $idDocumentoCargo != '') {
			$tblDcnDocumentoCargo = new Documentos_Ds_DcnDocumentoCargo();

			$rsDcnDocumentoCargo = $tblDcnDocumentoCargo->getRow(['dcc_id' => $idDocumentoCargo]);

			if ($rsDcnDocumentoCargo !== FALSE) {
				$fechaRegistro = new DateTime();

				$datosNotificacion = array(
					'ntf_usu_id_de' => $rsDcnDocumentoCargo['dcc_usu_id_para'],
					'ntf_usu_id_para' => $rsDcnDocumentoCargo['dcc_usu_id_de'],
					'ntf_suc_id' => $idSuceso,
					'ntf_mod_id' => MOD_DOCUMENTOS,
					'ntf_proceso_clave' => PROC_DOCUMENTO_CARGO,
					'ntf_proceso_valor' => $idDocumentoCargo,
					'ntf_hito' => HITO_DOCUMENTO_CARGO_RECHAZADO,
					'ntf_estado' => 0,
					'ntf_tipo' => 1, // solo informar
					'ntf_fecha_registro' => $fechaRegistro->format('Y-m-d'),
					'ntf_hora_registro' => $fechaRegistro->format('H:i:s')
				);

				//ingresar la notificacion
				$this->insert($datosNotificacion);

				$response = [
					'tipo' => 1000,
					'accion' => 1001,
					'usuario' => $rsDcnDocumentoCargo['dcc_usu_id_de']
				];

				//Cerrar notificación anterior
				$this->update(['ntf_estado' => 1], ['conditions' => 'ntf_usu_id_de = ? AND ntf_proceso_clave = ? AND ntf_proceso_valor = ? AND ntf_hito = ?', 'bind' => [$rsDcnDocumentoCargo['dcc_usu_id_de'], PROC_DOCUMENTO_CARGO, $idDocumentoCargo, HITO_DOCUMENTO_CARGO_ENVIADO]]);

				$this->enviarNotificacion($response);
			}
		}
	}

	public function notificarIngresoDocumentoSupervisor($idSuceso = '', $idDocumento = '')
	{
		if ($idSuceso != '' && $idDocumento != '') {
			$tblPersonaPersona = new Personas_Ds_PersonaPersona();
			$tblDcnDocumento = new Documentos_Ds_DcnDocumento();

			$rsDcnDocumento = $tblDcnDocumento->getRow(['dcu_id' => $idDocumento]);

			$rsSupervisoresUsuario = $tblPersonaPersona->getSupervisores($rsDcnDocumento['dcu_prs_id_propietario'], MOD_DOCUMENTOS);

			if ($rsSupervisoresUsuario !== FALSE) {
				foreach ($rsSupervisoresUsuario as $itemSupervisor) {
					$fechaRegistro = new DateTime();

					$datosNotificacion = array(
						'ntf_usu_id_de' => $_SESSION[FE_USER_SESSION]['usu_id'],
						'ntf_usu_id_para' => $itemSupervisor['usu_id'],
						'ntf_suc_id' => $idSuceso,
						'ntf_mod_id' => MOD_DOCUMENTOS,
						'ntf_proceso_clave' => PROC_DOCUMENTO,
						'ntf_proceso_valor' => $idDocumento,
						'ntf_hito' => HITO_DOCUMENTO_INGRESADO,
						'ntf_estado' => 0,
						'ntf_tipo' => 2, // tipo por que informa y puede generar acción
						'ntf_fecha_registro' => $fechaRegistro->format('Y-m-d'),
						'ntf_hora_registro' => $fechaRegistro->format('H:i:s')
					);

					// Ingresar la notificacion
					$this->insert($datosNotificacion);

					$response = [
						'tipo' => 1000,
						'accion' => 1001,
						'usuario' => $itemSupervisor['usu_id']
					];

					$this->enviarNotificacion($response);
				}
			}
		}
	}

	public function notificarAprobacionDocumentoContador($idSuceso = '', $idDocumento = '')
	{
		if ($idSuceso != '' && $idDocumento != '') {
			$tblDcnDocumento = new Documentos_Ds_DcnDocumento();

			$rsDcnDocumento = $tblDcnDocumento->getRow(['dcu_id' => $idDocumento]);

			if ($rsDcnDocumento !== FALSE) {
				$tblUsuarioModulo = new Usuarios_Ds_UsuarioModulo();

				$rsUsuariosContadores = $tblUsuarioModulo->getAll(['uhm_mod_id' => MOD_SUB_DOCUMENTO, 'uhm_tipo' => 3]);

				if ($rsUsuariosContadores !== FALSE) {
					foreach ($rsUsuariosContadores as $contador) {
						$fechaRegistro = new DateTime();

						$datosNotificacion = array(
							'ntf_usu_id_de' => $_SESSION[FE_USER_SESSION]['usu_id'],
							'ntf_usu_id_para' => $contador['uhm_usu_id'],
							'ntf_suc_id' => $idSuceso,
							'ntf_mod_id' => MOD_DOCUMENTOS,
							'ntf_proceso_clave' => PROC_DOCUMENTO,
							'ntf_proceso_valor' => $idDocumento,
							'ntf_hito' => HITO_DOCUMENTO_APROBADO,
							'ntf_estado' => 0,
							'ntf_tipo' => 2, // Informa y puede generar acción
							'ntf_fecha_registro' => $fechaRegistro->format('Y-m-d'),
							'ntf_hora_registro' => $fechaRegistro->format('H:i:s')
						);

						// Ingresar la notificacion
						$this->insert($datosNotificacion);

						$response = [
							'tipo' => 1000,
							'accion' => 1001,
							'usuario' => $contador['uhm_usu_id']
						];

						$this->enviarNotificacion($response);
					}
				}
			}
		}
	}

	public function notificarAprobacionDocumentoPropietario($idSuceso = '', $idDocumento = '')
	{
		if ($idSuceso != '' && $idDocumento != '') {
			$tblDcnDocumento = new Documentos_Ds_DcnDocumento();

			$rsDcnDocumento = $tblDcnDocumento->getRow(['dcu_id' => $idDocumento]);

			if ($rsDcnDocumento !== FALSE) {
				$fechaRegistro = new DateTime();

				$datosNotificacion = array(
					'ntf_usu_id_de' => $_SESSION[FE_USER_SESSION]['usu_id'],
					'ntf_usu_id_para' => $rsDcnDocumento['dcu_usu_id_propietario'],
					'ntf_suc_id' => $idSuceso,
					'ntf_mod_id' => MOD_DOCUMENTOS,
					'ntf_proceso_clave' => PROC_DOCUMENTO,
					'ntf_proceso_valor' => $idDocumento,
					'ntf_hito' => HITO_DOCUMENTO_APROBADO,
					'ntf_estado' => 0,
					'ntf_tipo' => 1, // Solo informa
					'ntf_fecha_registro' => $fechaRegistro->format('Y-m-d'),
					'ntf_hora_registro' => $fechaRegistro->format('H:i:s')
				);

				//ingresar la notificacion
				$this->insert($datosNotificacion);

				$response = [
					'tipo' => 1000,
					'accion' => 1001,
					'usuario' => $rsDcnDocumento['dcu_usu_id_propietario']
				];

				//Cerrar notificación anterior
				$this->update(array('ntf_estado' => 1), array('conditions' => 'ntf_usu_id_de = ? AND ntf_proceso_clave = ? AND ntf_proceso_valor = ? AND ntf_hito = ?', 'bind' => array($rsDcnDocumento['dcu_usu_id_propietario'], PROC_DOCUMENTO, $idDocumento, HITO_DOCUMENTO_APROBADO)));

				$this->enviarNotificacion($response);
			}
		}
	}

	public function notificarDesaprobacionDocumentoPropietario($idSuceso = '', $idDocumento = '')
	{
		if ($idSuceso != '' && $idDocumento != '') {
			$tblDcnDocumento = new Documentos_Ds_DcnDocumento();

			$rsDcnDocumento = $tblDcnDocumento->getRow(['dcu_id' => $idDocumento]);

			if ($rsDcnDocumento !== FALSE) {
				$fechaRegistro = new DateTime();

				$datosNotificacion = array(
					'ntf_usu_id_de' => $_SESSION[FE_USER_SESSION]['usu_id'],
					'ntf_usu_id_para' => $rsDcnDocumento['dcu_usu_id_propietario'],
					'ntf_suc_id' => $idSuceso,
					'ntf_mod_id' => MOD_DOCUMENTOS,
					'ntf_proceso_clave' => PROC_DOCUMENTO,
					'ntf_proceso_valor' => $idDocumento,
					'ntf_hito' => HITO_DOCUMENTO_DESAPROBADO,
					'ntf_estado' => 0,
					'ntf_tipo' => 1, // Solo informa
					'ntf_fecha_registro' => $fechaRegistro->format('Y-m-d'),
					'ntf_hora_registro' => $fechaRegistro->format('H:i:s')
				);

				//ingresar la notificacion
				$this->insert($datosNotificacion);

				$response = [
					'tipo' => 1000,
					'accion' => 1001,
					'usuario' => $rsDcnDocumento['dcu_usu_id_propietario']
				];

				$this->enviarNotificacion($response);
			}
		}
	}

	public function notificarVerificacionDocumentoContador($idSuceso = '', $idDocumento = '')
	{
		if ($idSuceso != '' && $idDocumento != '') {
			$tblPersonaPersona = new Personas_Ds_PersonaPersona();

			$rsSupervisoresUsuario = $tblPersonaPersona->getSupervisores($_SESSION[FE_USER_SESSION]['__persona']['prs_id'], MOD_DOCUMENTOS);

			if ($rsSupervisoresUsuario !== FALSE) {
				foreach ($rsSupervisoresUsuario as $itemSupervisor) {
					$fechaRegistro = new DateTime();

					$datosNotificacion = array(
						'ntf_usu_id_de' => $_SESSION[FE_USER_SESSION]['usu_id'],
						'ntf_usu_id_para' => $itemSupervisor['usu_id'],
						'ntf_suc_id' => $idSuceso,
						'ntf_mod_id' => MOD_DOCUMENTOS,
						'ntf_proceso_clave' => PROC_DOCUMENTO,
						'ntf_proceso_valor' => $idDocumento,
						'ntf_hito' => HITO_DOCUMENTO_VERIFICADO,
						'ntf_estado' => 0,
						'ntf_tipo' => 2, // tipo por que informa y puede generar acción
						'ntf_fecha_registro' => $fechaRegistro->format('Y-m-d'),
						'ntf_hora_registro' => $fechaRegistro->format('H:i:s')
					);

					// Ingresar la notificacion
					$this->insert($datosNotificacion);

					$response = [
						'tipo' => 1000,
						'accion' => 1001,
						'usuario' => $itemSupervisor['usu_id']
					];

					$this->enviarNotificacion($response);
				}
			}
		}
	}

	public function notificarVerificacionDocumentoPropietario($idSuceso = '', $idDocumento = '')
	{
		if ($idSuceso != '' && $idDocumento != '') {
			$tblDcnDocumento = new Documentos_Ds_DcnDocumento();

			$rsDcnDocumento = $tblDcnDocumento->getRow(['dcu_id' => $idDocumento]);

			if ($rsDcnDocumento !== FALSE) {
				$fechaRegistro = new DateTime();

				$datosNotificacion = array(
					'ntf_usu_id_de' => $_SESSION[FE_USER_SESSION]['usu_id'],
					'ntf_usu_id_para' => $rsDcnDocumento['dcu_usu_id_propietario'],
					'ntf_suc_id' => $idSuceso,
					'ntf_mod_id' => MOD_DOCUMENTOS,
					'ntf_proceso_clave' => PROC_DOCUMENTO,
					'ntf_proceso_valor' => $idDocumento,
					'ntf_hito' => HITO_DOCUMENTO_VERIFICADO,
					'ntf_estado' => 0,
					'ntf_tipo' => 1, // Solo informa
					'ntf_fecha_registro' => $fechaRegistro->format('Y-m-d'),
					'ntf_hora_registro' => $fechaRegistro->format('H:i:s')
				);

				//ingresar la notificacion
				$this->insert($datosNotificacion);

				$response = [
					'tipo' => 1000,
					'accion' => 1001,
					'usuario' => $rsDcnDocumento['dcu_usu_id_propietario']
				];

				//Cerrar notificación anterior
				$this->update(array('ntf_estado' => 1), array('conditions' => 'ntf_usu_id_de = ? AND ntf_proceso_clave = ? AND ntf_proceso_valor = ? AND ntf_hito = ?', 'bind' => array($rsDcnDocumento['dcu_usu_id_propietario'], PROC_DOCUMENTO, $idDocumento, HITO_DOCUMENTO_VERIFICADO)));

				$this->enviarNotificacion($response);
			}
		}
	}

	public function notificarAnulacionDocumentoPropietario($idSuceso = '', $idDocumento = '')
	{
		if ($idSuceso != '' && $idDocumento != '') {
			$tblDcnDocumento = new Documentos_Ds_DcnDocumento();

			$rsDcnDocumento = $tblDcnDocumento->getRow(['dcu_id' => $idDocumento]);

			if ($rsDcnDocumento !== FALSE) {
				$fechaRegistro = new DateTime();

				$datosNotificacion = array(
					'ntf_usu_id_de' => $_SESSION[FE_USER_SESSION]['usu_id'],
					'ntf_usu_id_para' => $rsDcnDocumento['dcu_usu_id_propietario'],
					'ntf_suc_id' => $idSuceso,
					'ntf_mod_id' => MOD_DOCUMENTOS,
					'ntf_proceso_clave' => PROC_DOCUMENTO,
					'ntf_proceso_valor' => $idDocumento,
					'ntf_hito' => HITO_DOCUMENTO_ANULADO,
					'ntf_estado' => 0,
					'ntf_tipo' => 1, // Solo informa
					'ntf_fecha_registro' => $fechaRegistro->format('Y-m-d'),
					'ntf_hora_registro' => $fechaRegistro->format('H:i:s')
				);

				//ingresar la notificacion
				$this->insert($datosNotificacion);

				$response = [
					'tipo' => 1000,
					'accion' => 1001,
					'usuario' => $rsDcnDocumento['dcu_usu_id_propietario']
				];

				//Cerrar notificación anterior
				$this->update(array('ntf_estado' => 1), array('conditions' => 'ntf_usu_id_de = ? AND ntf_proceso_clave = ? AND ntf_proceso_valor = ? AND ntf_hito = ?', 'bind' => array($rsDcnDocumento['dcu_usu_id_propietario'], PROC_DOCUMENTO, $idDocumento, HITO_DOCUMENTO_ANULADO)));

				$this->enviarNotificacion($response);
			}
		}
	}

	public function notificarAnulacionDocumentoSupervisor($idSuceso = '', $idDocumento = '')
	{
		if ($idSuceso != '' && $idDocumento != '') {
			$tblDcnDocumento = new Documentos_Ds_DcnDocumento();

			$rsDcnDocumento = $tblDcnDocumento->getRow(['dcu_id' => $idDocumento]);

			$tblPersonaPersona = new Personas_Ds_PersonaPersona();

			$rsSupervisoresPropietario = $tblPersonaPersona->getSupervisores($rsDcnDocumento['dcu_prs_id_propietario'], MOD_DOCUMENTOS);

			if ($rsSupervisoresPropietario !== FALSE) {
				foreach ($rsSupervisoresPropietario as $itemSupervisor) {
					$fechaRegistro = new DateTime();

					$datosNotificacion = array(
						'ntf_usu_id_de' => $_SESSION[FE_USER_SESSION]['usu_id'],
						'ntf_usu_id_para' => $itemSupervisor['usu_id'],
						'ntf_suc_id' => $idSuceso,
						'ntf_mod_id' => MOD_DOCUMENTOS,
						'ntf_proceso_clave' => PROC_DOCUMENTO,
						'ntf_proceso_valor' => $idDocumento,
						'ntf_hito' => HITO_DOCUMENTO_ANULADO,
						'ntf_estado' => 0,
						'ntf_tipo' => 2, // Informa y puede generar acción
						'ntf_fecha_registro' => $fechaRegistro->format('Y-m-d'),
						'ntf_hora_registro' => $fechaRegistro->format('H:i:s')
					);

					// Ingresar la notificacion
					$this->insert($datosNotificacion);

					$response = [
						'tipo' => 1000,
						'accion' => 1001,
						'usuario' => $itemSupervisor['usu_id']
					];

					$this->enviarNotificacion($response);
				}
			}
		}
	}

	public function notificarProgramacionDocumentoPropietario($idSuceso = '', $idDocumento = '')
	{
		if ($idSuceso != '' && $idDocumento != '') {
			$tblDcnDocumento = new Documentos_Ds_DcnDocumento();

			$rsDcnDocumento = $tblDcnDocumento->getRow(['dcu_id' => $idDocumento]);

			if ($rsDcnDocumento !== FALSE) {
				$fechaRegistro = new DateTime();

				$datosNotificacion = array(
					'ntf_usu_id_de' => $_SESSION[FE_USER_SESSION]['usu_id'],
					'ntf_usu_id_para' => $rsDcnDocumento['dcu_usu_id_propietario'],
					'ntf_suc_id' => $idSuceso,
					'ntf_mod_id' => MOD_DOCUMENTOS,
					'ntf_proceso_clave' => PROC_DOCUMENTO,
					'ntf_proceso_valor' => $idDocumento,
					'ntf_hito' => HITO_DOCUMENTO_PROGRAMADO,
					'ntf_estado' => 0,
					'ntf_tipo' => 1, // Solo informa
					'ntf_fecha_registro' => $fechaRegistro->format('Y-m-d'),
					'ntf_hora_registro' => $fechaRegistro->format('H:i:s')
				);

				//ingresar la notificacion
				$this->insert($datosNotificacion);

				$response = [
					'tipo' => 1000,
					'accion' => 1001,
					'usuario' => $rsDcnDocumento['dcu_usu_id_propietario']
				];

				$this->enviarNotificacion($response);
			}
		}
	}

	public function notificarCancelacionDocumentoPropietario($idSuceso = '', $idDocumento = '')
	{
		if ($idSuceso != '' && $idDocumento != '') {
			$tblDcnDocumento = new Documentos_Ds_DcnDocumento();

			$rsDcnDocumento = $tblDcnDocumento->getRow(['dcu_id' => $idDocumento]);

			if ($rsDcnDocumento !== FALSE) {
				$fechaRegistro = new DateTime();

				$datosNotificacion = array(
					'ntf_usu_id_de' => $_SESSION[FE_USER_SESSION]['usu_id'],
					'ntf_usu_id_para' => $rsDcnDocumento['dcu_usu_id_propietario'],
					'ntf_suc_id' => $idSuceso,
					'ntf_mod_id' => MOD_DOCUMENTOS,
					'ntf_proceso_clave' => PROC_DOCUMENTO,
					'ntf_proceso_valor' => $idDocumento,
					'ntf_hito' => HITO_DOCUMENTO_CANCELADO,
					'ntf_estado' => 0,
					'ntf_tipo' => 1, // Solo informa
					'ntf_fecha_registro' => $fechaRegistro->format('Y-m-d'),
					'ntf_hora_registro' => $fechaRegistro->format('H:i:s')
				);

				//ingresar la notificacion
				$this->insert($datosNotificacion);

				$response = [
					'tipo' => 1000,
					'accion' => 1001,
					'usuario' => $rsDcnDocumento['dcu_usu_id_propietario']
				];

				$this->enviarNotificacion($response);
			}
		}
	}

	public function notificarCancelacionDocumentoContador($idSuceso = '', $idDocumento = '')
	{
		if ($idSuceso != '' && $idDocumento != '') {
			$tblDcnDocumentoAccion = new Documentos_Ds_DcnDocumentoAccion();

			$rsDcnDocumentoAccion = $tblDcnDocumentoAccion->getLastRecord($idDocumento, 4);

			if ($rsDcnDocumentoAccion !== FALSE) {
				$fechaRegistro = new DateTime();

				$datosNotificacion = array(
					'ntf_usu_id_de' => $_SESSION[FE_USER_SESSION]['usu_id'],
					'ntf_usu_id_para' => $rsDcnDocumentoAccion['dca_usu_id'],
					'ntf_suc_id' => $idSuceso,
					'ntf_mod_id' => MOD_DOCUMENTOS,
					'ntf_proceso_clave' => PROC_DOCUMENTO,
					'ntf_proceso_valor' => $idDocumento,
					'ntf_hito' => HITO_DOCUMENTO_CANCELADO,
					'ntf_estado' => 0,
					'ntf_tipo' => 2, // Informa y puede generar acción
					'ntf_fecha_registro' => $fechaRegistro->format('Y-m-d'),
					'ntf_hora_registro' => $fechaRegistro->format('H:i:s')
				);

				// Ingresar la notificacion
				$this->insert($datosNotificacion);

				$response = [
					'tipo' => 1000,
					'accion' => 1001,
					'usuario' => $rsDcnDocumentoAccion['dca_usu_id']
				];

				//Cerrar notificación anterior
				$this->update(array('ntf_estado' => 1), array('conditions' => 'ntf_usu_id_de = ? AND ntf_proceso_clave = ? AND ntf_proceso_valor = ? AND ntf_hito = ?', 'bind' => array($rsDcnDocumentoAccion['dca_usu_id'], PROC_DOCUMENTO, $idDocumento, HITO_DOCUMENTO_CANCELADO)));

				$this->enviarNotificacion($response);
			}
		}
	}

	public function notificarEjecucionDocumentoPropietario($idSuceso = '', $idDocumento = '')
	{
		if ($idSuceso != '' && $idDocumento != '') {
			$tblDcnDocumento = new Documentos_Ds_DcnDocumento();

			$rsDcnDocumento = $tblDcnDocumento->getRow(['dcu_id' => $idDocumento]);

			if ($rsDcnDocumento !== FALSE) {
				$fechaRegistro = new DateTime();

				$datosNotificacion = array(
					'ntf_usu_id_de' => $_SESSION[FE_USER_SESSION]['usu_id'],
					'ntf_usu_id_para' => $rsDcnDocumento['dcu_usu_id_propietario'],
					'ntf_suc_id' => $idSuceso,
					'ntf_mod_id' => MOD_DOCUMENTOS,
					'ntf_proceso_clave' => PROC_DOCUMENTO,
					'ntf_proceso_valor' => $idDocumento,
					'ntf_hito' => HITO_DOCUMENTO_EJECUTADO,
					'ntf_estado' => 0,
					'ntf_tipo' => 1, // Solo informa
					'ntf_fecha_registro' => $fechaRegistro->format('Y-m-d'),
					'ntf_hora_registro' => $fechaRegistro->format('H:i:s')
				);

				//ingresar la notificacion
				$this->insert($datosNotificacion);

				$response = [
					'tipo' => 1000,
					'accion' => 1001,
					'usuario' => $rsDcnDocumento['dcu_usu_id_propietario']
				];

				$this->enviarNotificacion($response);
			}
		}
	}

	public function notificarPagoDocumentoPropietario($idSuceso = '', $idDocumento = '')
	{
		if ($idSuceso != '' && $idDocumento != '') {
			$tblDcnDocumento = new Documentos_Ds_DcnDocumento();

			$rsDcnDocumento = $tblDcnDocumento->getRow(['dcu_id' => $idDocumento]);

			if ($rsDcnDocumento !== FALSE) {
				$fechaRegistro = new DateTime();

				$datosNotificacion = array(
					'ntf_usu_id_de' => $_SESSION[FE_USER_SESSION]['usu_id'],
					'ntf_usu_id_para' => $rsDcnDocumento['dcu_usu_id_propietario'],
					'ntf_suc_id' => $idSuceso,
					'ntf_mod_id' => MOD_DOCUMENTOS,
					'ntf_proceso_clave' => PROC_DOCUMENTO,
					'ntf_proceso_valor' => $idDocumento,
					'ntf_hito' => HITO_DOCUMENTO_PAGADO,
					'ntf_estado' => 0,
					'ntf_tipo' => 1, // Solo informa
					'ntf_fecha_registro' => $fechaRegistro->format('Y-m-d'),
					'ntf_hora_registro' => $fechaRegistro->format('H:i:s')
				);

				//ingresar la notificacion
				$this->insert($datosNotificacion);

				$response = [
					'tipo' => 1000,
					'accion' => 1001,
					'usuario' => $rsDcnDocumento['dcu_usu_id_propietario']
				];

				$this->enviarNotificacion($response);
			}
		}
	}
}
