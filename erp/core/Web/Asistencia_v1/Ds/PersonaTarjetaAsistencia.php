<?php
	
	//Entidad de DB:Webapp Table:ws_persona_ws_tarjeta_asistencia

	class Asistencia_Ds_PersonaTarjetaAsistencia extends Fw_Ds_Ds
	{
		private $tableName = 'ws_persona_ws_tarjeta_asistencia';

		function __construct()
		{
			$this->table = $this->tableName;
		}
	}