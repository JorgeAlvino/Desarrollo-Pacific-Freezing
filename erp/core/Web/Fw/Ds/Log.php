<?php
	
	//Entidad de DB:Webapp Table:ws_log

	class Fw_Ds_Log extends Fw_Ds_Ds
	{
		private $tableName = 'ws_log';

		function __construct()
		{
			$this->table = $this->tableName;
		}

		public function setLog($modulo = '', $accion = '', $data = [])
		{
			if($modulo != '' && $accion != '' && $data != '')
			{
				$fechaRegistro = new DateTime();

				$datosRegistro = ['log_modulo' => $modulo,
													'log_accion' => $accion,
													'log_data' => json_encode($data),
													'log_fecha_registro' => $fechaRegistro->format('Y-m-d'),
													'log_hora_registro' => $fechaRegistro->format('H:i:s')
													];

				$this->insert($datosRegistro);

				return TRUE;
			}

			return FALSE;
		}
	}