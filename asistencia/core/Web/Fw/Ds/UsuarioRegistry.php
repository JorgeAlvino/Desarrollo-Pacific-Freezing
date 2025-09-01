<?php
	
	//Entidad de DB:Webapp Table:ws_usuario_ws_registry

	class Fw_Ds_UsuarioRegistry extends Fw_Ds_Ds
	{
		private $tableName = 'ws_usuario_ws_registry';

		function __construct()
		{
			$this->table = $this->tableName;
		}

		public function setRegistry($clave = '', $valor = '', $idUsuario = '')
		{
			if($clave != '')
			{
				if($idUsuario == '')
				{
					$nIdUsuario = $_SESSION[FE_USER_SESSION]['usu_id'];
				}
				else
				{
					$nIdUsuario = $idUsuario;
				}

				$tblRegistry = new Fw_Ds_Registry();

				$rsRegistry = $tblRegistry->getRow(array('reg_clave' => $clave));

				if($rsRegistry !== FALSE)
				{
					$rsUsuarioRegistry = $this->getRow(array('ure_clave' => $rsRegistry['reg_clave'], 'ure_usu_id' => $nIdUsuario));

					if($rsUsuarioRegistry !== FALSE)
					{
						return $this->update(array('ure_valor' => $valor), array('conditions' => 'ure_id = ?', 'bind' => array($rsUsuarioRegistry['ure_id'])));
					}
					else
					{
						$datos = array('ure_usu_id' => $nIdUsuario,
													 'ure_reg_id' => $rsRegistry['reg_id'],
													 'ure_clave' => $clave,
													 'ure_valor' => $valor);

						return $this->insert($datos);
					}
				}
			}

			return false;
		}

		public function getRegistry($clave = '')
		{
			if($clave != '')
			{
				$tblRegistry = new Fw_Ds_Registry();

				$rsRegistry = $tblRegistry->getRow(array('reg_clave' => $clave));

				if($rsRegistry !== FALSE)
				{
					$rsUsuarioRegistry = $this->getRow(array('ure_clave' => $rsRegistry['reg_clave'], 'ure_usu_id' => $_SESSION[FE_USER_SESSION]['usu_id']));

					if($rsUsuarioRegistry !== FALSE)
					{
						return $rsUsuarioRegistry['ure_valor'];
					}
				}
			}

			return FALSE;
		}
	}