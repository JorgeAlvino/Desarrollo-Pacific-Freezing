<?php

//Entidad de DB:Webapp Table:ws_persona_ws_persona_ws_modulo

class Personas_Ds_PersonaPersonaModulo extends Fw_Ds_Ds
{
	private $tableName = TBL_PERSONA_PERSONA_MODULO;

	function __construct()
	{
		$this->table = $this->tableName;
	}

	public function getModulosAsignados($idPersonaSupervisor = '', $idPersonaDependiente = '')
	{
		if ($idPersonaSupervisor != '' && $idPersonaDependiente != '') {
			$sql = new Fw_Ds_Select();

			$sql->select()
				->from(['pm' => $this->tableName], ['ppm_id', 'ppm_php_id'])
				->joinLeft(['md' => TBL_MODULO], 'pm.ppm_mod_id = md.mod_id', ['mod_id', 'mod_nombre'])
				->where('pm.ppm_php_prs_id_sup = ?', $idPersonaSupervisor)
				->where('pm.ppm_php_prs_id_dep = ?', $idPersonaDependiente);

			$sql->prepare();

			return $sql->fetchAll();
		}

		return FALSE;
	}


	public function getPersonasDependientesModulo($idPersonaSupervisor = '', $idModulo = '')
	{
		$listaIds = [];

		if ($idPersonaSupervisor != '' && $idModulo != '') {
			$rsPersonasPersonas = $this->getAll(['ppm_php_prs_id_sup' => $idPersonaSupervisor, 'ppm_mod_id' => $idModulo]);

			if (count($rsPersonasPersonas) > 0) {
				foreach ($rsPersonasPersonas as $item) {
					$listaIds[] = $item['ppm_php_prs_id_dep'];
				}
			}
		}


		return $listaIds;
	}

	public function verificarPersonaDependienteModulo($idPersonaSupervisor = '', $idPersonaDependiente = '', $idModulo = '')
	{
		if ($idPersonaSupervisor != '' && $idPersonaDependiente != '' && $idModulo != '') {
			$sql = new Fw_Ds_Select();

			$sql->select()
				->from(['pm' => $this->tableName], ['ppm_id', 'ppm_php_id'])
				->joinLeft(['md' => TBL_MODULO], 'pm.ppm_mod_id = md.mod_id', ['mod_id', 'mod_nombre'])
				->where('pm.ppm_php_prs_id_sup = ?', $idPersonaSupervisor)
				->where('pm.ppm_php_prs_id_dep = ?', $idPersonaDependiente)
				->where('pm.ppm_mod_id = ?', $idModulo);

			$sql->prepare();

			//echo $sql->query();

			if ($sql->fetchRow() !== FALSE) {
				return TRUE;
			}
		}

		return FALSE;
	}
}
