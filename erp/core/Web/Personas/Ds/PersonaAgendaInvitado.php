<?php
	
	//Entidad de DB:Webapp Table:ws_persona_agenda_invitado

	class Personas_Ds_PersonaAgendaInvitado extends Fw_Ds_Ds
	{
		private $tableName = 'ws_persona_agenda_invitado';

		function __construct()
		{
			$this->table = $this->tableName;
		}
	}