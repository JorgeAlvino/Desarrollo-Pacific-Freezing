<?php
	
	//Entidad de DB:Webapp Table:ws_localidad_acceso

	class Main_Ds_LocalidadAcceso extends Fw_Ds_Ds
	{
		private $tableName = 'ws_localidad_acceso';

		function __construct()
		{
			$this->table = $this->tableName;
		}

		public function validarIP()
		{
			$ipLocal = bmgIP();

			$rsLocalidadAcceso = $this->getRow(['loa_ip' => $ipLocal, 'loa_estado' => 1]);

			if($rsLocalidadAcceso !== FALSE)
			{
				$fechaActual = new DateTime();

				$dataEncode = base64_encode($rsLocalidadAcceso['loa_id'].'|'.$fechaActual->format('Ymd-His'));

				$_SESSION['_token_sesion'] = $dataEncode;

				return $dataEncode;
			}

			return FALSE;
		}

		public function validarIPAcceso()
		{
			$ipLocal = bmgIP();

			$rsLocalidadAcceso = $this->getRow(['loa_ip' => $ipLocal, 'loa_estado' => 1]);

			if($rsLocalidadAcceso !== FALSE)
			{
					return TRUE;
			}

			return FALSE;
		}
	}