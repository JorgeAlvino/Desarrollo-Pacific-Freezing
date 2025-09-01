<?php
	
	//Entidad de DB:Webapp Table:ws_persona_estado_civil

	class Personas_Ds_PersonaEstadoCivil extends Fw_Ds_Ds
	{
		private $tableName = 'ws_persona_estado_civil';

		function __construct()
		{
			$this->table = $this->tableName;
		}

		public function getLista()
		{
			$rsLista = $this->getAll();

			$rsFormated = array();

			if($rsLista !== FALSE)
			{
				foreach($rsLista as $item)
				{
					$rsFormated[] = array('id' => $item['stc_id'], 'nombre' => ucwords(mb_strtolower($item['stc_nombre'])));
				}
			}

			return $rsFormated;
		}
	}