<?php
	
	//Entidad de DB:Webapp Table:ws_persona_ws_tarjeta_asistencia

	class Personas_Ds_PersonaPermisoFileAdjunto extends Fw_Ds_Ds
	{
		private $tableName = 'ws_persona_permiso_file_adjunto';

		function __construct()
		{
			$this->table = $this->tableName;
		}

	}