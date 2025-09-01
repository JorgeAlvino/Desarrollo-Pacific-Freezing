<?php

class Personas_Ds_PersonaLocalidad extends Fw_Ds_Ds
{
	private $tableName = TBL_PERSONA_LOCALIDAD;

	function __construct()
	{
		$this->table = $this->tableName;
	}

	public function getPersonaLocalidad($idPersona = '')
	{
		if ($idPersona != '') {
			$rsPersonaLocalidad = $this->getRow(['prl_prs_id' => $idPersona, 'prl_presente' => 1]);

			if ($rsPersonaLocalidad !== false) {
				return $rsPersonaLocalidad;
			}
		}

		return false;
	}

	public function actualizarPersonaLocalidad($idPersona = '', $idLocalidad = '')
	{
		if ($idPersona != '' && $idLocalidad != '') {
			$this->update(['prl_presente' => 0], ['conditions' => 'prl_prs_id = ?', 'bind' => [$idPersona]]);

			$rsPersonaLocalidad = $this->getRow(['prl_prs_id' => $idPersona, 'prl_loc_id' => $idLocalidad]);

			$this->update(['prl_estado' => 0], ['conditions' => 'prl_prs_id = ?', 'bind' => [$idPersona]]);

			if ($rsPersonaLocalidad !== false) {
				$this->update(['prl_presente' => 1, 'prl_estado' => 1], ['conditions' => 'prl_id = ?', 'bind' => [$rsPersonaLocalidad['prl_id']]]);
			} else {
				$this->insert([
					'prl_prs_id'	=> $idPersona,
					'prl_loc_id'	=> $idLocalidad,
					'prl_estado'	=> 1,
					'prl_situacion'	=> 0,
					'prl_presente'	=> 1,
					'prl_db_origen'	=> 0
				]);
			}
		}
	}
}
