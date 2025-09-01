<?php
	
	//Entidad de DB:Webapp Table:ws_usuario_ws_modulo

	class Main_Ds_UsuarioModulo extends Fw_Ds_Ds
	{
		private $tableName = TBL_USUARIO_MODULO;

		function __construct()
		{
			$this->table = $this->tableName;
		}

		public function persimoModulo()
		{
			$keyModulo = bmgPrm(0);

			if($keyModulo != '')
			{
				if($keyModulo == 'main')
				{
					return TRUE;
				}
				else
				{

					$tblModulo = new Fw_Ds_Modulo();

					$rsModulo = $tblModulo->getRow(['mod_key' => $keyModulo]);

					if($rsModulo !== FALSE)
					{
						$rsUsuarioModulo = $this->getRow(['uhm_usu_id' => $_SESSION[FE_USER_SESSION]['usu_id'], 'uhm_mod_id' => $rsModulo['mod_id']]);

						if($rsUsuarioModulo !== FALSE)
						{
							return TRUE;
						}
						else
						{
							return FALSE;
						}
					}
					else
					{
						return FALSE;
					}
				}
			}
			else
			{
				return TRUE;
			}
		}

		public function getListaUsuarioModulo($idUsuario = '')
		{
			if($idUsuario != '')
			{
				return $this->getAll(array('uhm_usu_id' => $idUsuario));
			}

			return FALSE;
		}

		public function eliminarUsuarioModuloPorIdUsuario($idUsuario = '')
		{
			if($idUsuario != '')
			{
				return $this->delete('uhm_usu_id = ' . $idUsuario);
			}

			return FALSE;
		}

		public function nuevoUsuarioModulo($datos = [])
		{
			if(is_array($datos) && count($datos) > 0)
			{
				$arrayDatos = array('uhm_mod_id' => $datos['modulo'],
														'uhm_usu_id' => $datos['usuario'],
														'uhm_estado' => 1);

				return $this->insert($arrayDatos);
			}

			return FALSE;
		}

		public function getListaUsuarioModulosActivos($idUsuario = 0, $idPadre = 0)
		{
			$sql = new Fw_Ds_Select();

			$sql->select()
					->from(array('mo' => TBL_MODULO))
					->joinInner(array('um' => TBL_USUARIO_MODULO), 'mo.mod_id = um.uhm_mod_id')
					->where('mo.mod_padre_id = :mod_padre', array('mod_padre' => $idPadre), TRUE)
					->where('mo.mod_estado = :estado', array('estado' => 1), TRUE)
					->where('um.uhm_usu_id = :usuario', array('usuario' => $idUsuario), TRUE);
			
			$sql->prepare();

			$rsModulos = $sql->fetchAll();

			if($rsModulos !== FALSE)
			{
				foreach ($rsModulos as $mKey => $mVal)
				{
					$rsModulos[$mKey]['submodulos'] = $this->getListaUsuarioModulosActivos($idUsuario, $mVal['mod_id']);
				}
			}

			return $rsModulos;
		}
	}