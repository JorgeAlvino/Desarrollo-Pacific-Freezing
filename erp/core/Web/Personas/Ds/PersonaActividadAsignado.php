<?php
	
	//Entidad de DB:Webapp Table:ws_persona_actividad_asignado

	class Personas_Ds_PersonaActividadAsignado extends Fw_Ds_Ds
	{
		private $tableName = 'ws_persona_actividad_asignado';

		function __construct()
		{
			$this->table = $this->tableName;
		}
	}