<?php
	
	//Entidad de DB:Webapp Table:ws_persona_reserva_comedor

	class Main_Ds_PersonaReservaComedor extends Fw_Ds_Ds
	{
		private $tableName = TBL_PERSONA_RESERVA_COMEDOR;

		function __construct()
		{
			$this->table = $this->tableName;
		}

	}