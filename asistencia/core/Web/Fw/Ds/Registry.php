<?php
	
	//Entidad de DB:Webapp Table:ws_registry

	class Fw_Ds_Registry extends Fw_Ds_Ds
	{
		private $tableName = 'ws_registry';

		function __construct()
		{
			$this->table = $this->tableName;
		}

		public function getRegistry($clave = '')
		{
			if($clave != '')
			{
				$rsRegistry = $this->getRow(array('reg_clave' => $clave));

				if($rsRegistry !== FALSE)
				{
					return $rsRegistry['reg_predeterminado'];
				}
			}

			return FALSE;
		}

		public function getCampoValidacionAsistenciaEmpleado()
		{
			$rsRegistry = $this->getRow(['reg_clave' => 'ASISTENCIA_EMPLEADO_CODIGO_VALIDACION']);

			if($rsRegistry !== FALSE)
			{
				return $rsRegistry['reg_predeterminado'];
			}

			return 'CODIGO';
		}
	}