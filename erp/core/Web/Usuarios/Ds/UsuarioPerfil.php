<?php
	
	//Entidad de DB:Webapp Table:ws_usuario_ws_perfil

	class Usuarios_Ds_UsuarioPerfil extends Fw_Ds_Ds
	{
		private $tableName = TBL_USUARIO_PERFIL;

		function __construct()
		{
			$this->table = $this->tableName;
		}

		//para el login
		public function verificarPerfil($idUsuario = '')
		{
			if($idUsuario != '')
			{
				$sql = new Fw_Ds_Select();

				$sql->select()
						->from(array('up' => $this->tableName))
						->joinLeft(array('pr' => TBL_PERFIL), 'up.uhp_prf_id = pr.prf_id')
						->where('up.uhp_usu_id = ?', $idUsuario);

				$sql->prepare();

				$rsUsuarioPerfil = $sql->fetchRow();

				if($rsUsuarioPerfil['prf_estado'] == 1)
				{
					return TRUE;
				}
			}

			return FALSE;
		}

		public function setUsuarioPerfil()
		{
			$rsUsuarioPerfil = $this->getRow(array('uhp_usu_id' => $_SESSION[FE_USER_SESSION]['usu_id']));

			if($rsUsuarioPerfil !== FALSE)
			{
				$tblPerfil = new Usuarios_Ds_Perfil();

				$rsPerfil = $tblPerfil->getRow(array('prf_id' => $rsUsuarioPerfil['uhp_prf_id']));

				if($rsPerfil !== FALSE)
				{
					$_SESSION[FE_USER_SESSION]['__perfil'] = $rsPerfil;
				}
			}
		}

		public function insertar($datos = [])
		{
			if(is_array($datos) && count($datos) > 0)
			{
				$datosInsertar = array('uhp_usu_id' => $datos['idUsuario'],
															 'uhp_prf_id' => $datos['idPerfil'],
															 'uhp_estado' => 1);

				$this->insert($datosInsertar);
			}
		}

		public function getUsuarioPerfil($idUsuario = '')
		{
			if($idUsuario != '')
			{
				$rsUsuarioPerfil =  $this->getRow(array('uhp_usu_id' => $idUsuario, 'uhp_estado' => 1));

				if($rsUsuarioPerfil !== FALSE)
				{
					$rsFormat = array('idUsuario' => $rsUsuarioPerfil['uhp_usu_id'],
														'idPerfil' => $rsUsuarioPerfil['uhp_prf_id']);

					return $rsFormat;
				}
			}

			return FALSE;
		}

		public function actualizar($datos = [])
		{
			if(is_array($datos) && count($datos) > 0)
			{
				$rsUsuarioPerfil = $this->getRow(array('uhp_usu_id' => $datos['idUsuario']));

				if($rsUsuarioPerfil !== FALSE)
				{
					$this->update(array('uhp_prf_id' => $datos['idPerfil']), array('conditions' => 'uhp_id = ?', 'bind' => array($rsUsuarioPerfil['uhp_id'])));
				}
				else
				{
					$this->insert(array('uhp_usu_id' => $datos['idUsuario'], 'uhp_prf_id' => $datos['idPerfil'], 'uhp_estado' => 1));
				}
			}
		}
	}