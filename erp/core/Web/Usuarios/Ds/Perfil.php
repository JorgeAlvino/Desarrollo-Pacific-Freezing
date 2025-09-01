<?php
	
	//Entidad de DB:Webapp Table:ws_perfil

	class Usuarios_Ds_Perfil extends Fw_Ds_Ds
	{
		private $tableName = TBL_PERFIL;

		function __construct()
		{
			$this->table = $this->tableName;
		}

		public function getPerfil($idPerfil = '')
		{
			if($idPerfil != '')
			{
				return $this->getRow(array('prf_id' => $idPerfil));
			}

			return FALSE;
		}

		public function getListaPerfiles()
		{
			return $this->getAll(array('prf_invisible' => 0));
		}

		public function getPerfilesActivos()
		{
			$rsPerfiles = $this->getAll(array('prf_invisible' => 0, 'prf_estado' => 1));

			$rsFormated = array();

			if($rsPerfiles !== FALSE)
			{
				foreach ($rsPerfiles as $item)
				{
					$rsFormated[] = array('id' => $item['prf_id'],
															'nombre' => $item['prf_nombre']);
				}
			}

			return $rsFormated;
		}

		public function nuevoPerfil($datos = [])
		{
			if(is_array($datos) && count($datos) > 0)
			{
				$fechaRegistro = new DateTime();

				$arrayDatos = array('prf_nombre' => $datos['nombre'],
														'prf_descripcion' => $datos['descripcion'],
														'prf_estado' => 0,
														'prf_fecha_registro' => $fechaRegistro->format('Y-m-d'),
														'prf_hora_registro' => $fechaRegistro->format('H:i:s'));

				return $this->insert($arrayDatos);
			}

			return FALSE;
		}

		public function actualizarPerfil($idPerfil = '', $datos = [])
		{
			if(is_array($datos) && count($datos) > 0 && $idPerfil != '')
			{
				$arrayDatos = array('prf_nombre' => $datos['nombre'],
														'prf_descripcion' => $datos['descripcion']);

				return $this->update($arrayDatos, array('conditions' => 'prf_id = ?', 'bind' => array($idPerfil)));
			}

			return FALSE;
		}

		public function actualizarEstado($idPerfil = '', $estado = [])
		{
			if($idPerfil != '' && $estado != '')
			{
				$this->update(array('prf_estado' => $estado), array('conditions' => 'prf_id = ?', 'bind' => array($idPerfil)));
			}
		}
	}