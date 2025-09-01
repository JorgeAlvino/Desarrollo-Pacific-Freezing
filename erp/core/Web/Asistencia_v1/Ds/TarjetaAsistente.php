<?php
	
	//Entidad de DB:Webapp Table:ws_tarjeta_asistencia

	class Asistencia_Ds_TarjetaAsistente extends Fw_Ds_Ds
	{
		private $tableName = 'ws_tarjeta_asistencia';

		function __construct()
		{
			$this->table = $this->tableName;
		}
	}