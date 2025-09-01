<?php
	
	//Entidad de DB:Webapp Table:ws_persona_agenda_tarea

	class Personas_Ds_PersonaAgendaTarea extends Fw_Ds_Ds
	{
		private $tableName = 'ws_persona_agenda_tarea';

		function __construct()
		{
			$this->table = $this->tableName;
		}
	}