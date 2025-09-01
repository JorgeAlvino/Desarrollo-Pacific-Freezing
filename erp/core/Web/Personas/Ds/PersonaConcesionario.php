<?php
	
	//Entidad de DB:Webapp Table:ws_persona_concesionario

	class Personas_Ds_PersonaConcesionario extends Fw_Ds_Ds
	{
		private $tableName = TBL_PERSONA_CONCESIONARIO;

		function __construct()
		{
			$this->table = $this->tableName;
		}
		
		public function getListadoConcesionario($datos = ''){
			
			$listaCampos = [
					'prscn_nombre' => '_prscn.prscn_nombre',
					'prscn_dni' => '_prscn.prscn_dni',
					'prscn_cuenta' => '_prscn.prscn_cuenta',
					'loc_nombre' => '_prscn.prscn_id_localidad'
				];
			
			$sql = new Fw_Ds_Select();
			
			$sql->select()
				->from(['_prscn' => $this->tableName])
				->joinLeft(['_loc' => TBL_LOCALIDAD], '_loc.loc_id = _prscn.prscn_id_localidad', ['loc_id', 'loc_nombre']);
				
			if($datos['prscn_id'] != ''){
				
				$sql->where('_prscn.prscn_id = :id', ['id' => $datos['prscn_id']], true);
			}
				
			return $this->params('_prscn.prscn_id DESC', $sql , json_decode($datos['params']), $listaCampos);
		}
	}