<?php
	
	//Entidad de DB:Webapp Table:ws_tarjeta_asistencia

	class Asistencia_Ds_PersonaReservaComedorHistorial extends Fw_Ds_Ds
	{
		private $tableName = TBL_PERSONA_RESERVA_COMEDOR_HISTORIAL;

		function __construct()
		{
			$this->table = $this->tableName;
		}
		
	}