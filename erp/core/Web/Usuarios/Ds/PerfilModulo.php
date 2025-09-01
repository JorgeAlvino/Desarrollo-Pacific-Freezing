<?php
	
	//Entidad de DB:Webapp Table:ws_perfil_ws_modulo

	class Usuarios_Ds_PerfilModulo extends Fw_Ds_Ds
	{
		private $tableName = TBL_PERFIL_MODULO;

		function __construct()
		{
			$this->table = $this->tableName;
		}

		public function getListaPerfilModulo($idPerfil = '')
		{
			if($idPerfil != '')
			{
				return $this->getAll(array('pmo_prf_id' => $idPerfil));
			}

			return FALSE;
		}

		public function nuevoPerfilModulo($datos = [])
		{
			if(is_array($datos) && count($datos) > 0)
			{
				$fechaRegistro = new DateTime();

				$arrayDatos = array('pmo_mod_id' => $datos['modulo'],
														'pmo_prf_id' => $datos['perfil'],
														'pmo_estado' => 1);

				return $this->insert($arrayDatos);
			}

			return FALSE;
		}

		public function eliminarPerfilModuloPorIdPerfil($idPerfil = '')
		{
			if($idPerfil != '')
			{
				return $this->delete('pmo_prf_id = ' . $idPerfil);
			}

			return FALSE;
		}

		public function getListaPerfilModulosActivos($idPerfil = 0, $idPadre = 0)
		{
			$sql = new Fw_Ds_Select();

			$sql->select()
					->from(array('mo' => TBL_MODULO))
					->joinInner(array('pm' => TBL_PERFIL_MODULO), 'mo.mod_id = pm.pmo_mod_id')
					->where('mo.mod_padre_id = :mod_padre', array('mod_padre' => $idPadre), TRUE)
					->where('mo.mod_estado = :estado', array('estado' => 1), TRUE)
					->where('pm.pmo_prf_id = :perfil', array('perfil' => $idPerfil), TRUE);
			
			$sql->prepare();

			$rsModulos = $sql->fetchAll();

			if($rsModulos !== FALSE)
			{
				foreach ($rsModulos as $mKey => $mVal)
				{
					$rsModulos[$mKey]['submodulos'] = $this->getListaPerfilModulosActivos($idPerfil, $mVal['mod_id']);
				}
			}

			return $rsModulos;
		}
	}