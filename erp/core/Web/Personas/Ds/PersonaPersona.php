<?php
	
	//Entidad de DB:Webapp Table:ws_persona_ws_persona

	class Personas_Ds_PersonaPersona extends Fw_Ds_Ds
	{
		private $tableName = TBL_PERSONA_PERSONA;

		function __construct()
		{
			$this->table = $this->tableName;
		}

		public function getListaPersonaPersonas($idPersona = '')
		{
			$rsFormated = array();

			if($idPersona != '')
			{
				$rsPersonaPersonas = $this->getAll(array('php_prs_id_sup' => $idPersona));

				if($rsPersonaPersonas !== FALSE)
				{
					foreach ($rsPersonaPersonas as $item)
					{
						$rsFormated[] = array('id' => $item['php_id'],
																	'id_persona' => $item['php_prs_id_dep']);
					}
				}
			}

			return $rsFormated;
		}

		public function existeDependencia($idPersona = '', $idPersonaDependiente = '', $idModulo = '')
		{
			if($idPersona != '' && $idPersonaDependiente != '' && $idModulo != '')
			{
				$rsPersonaPersona = $this->getRow(['php_prs_id_sup' => $idPersona, 'php_prs_id_dep' => $idPersonaDependiente]);

				if($rsPersonaPersona !== FALSE)
				{
					$tblPersonaPersonaModulo = new Personas_Ds_PersonaPersonaModulo();

					$rsPersonaPersonaModulo = $tblPersonaPersonaModulo->getRow(['ppm_php_id' => $rsPersonaPersona['php_id'], 'ppm_php_prs_id_sup' => $idPersona, 'ppm_php_prs_id_dep' => $idPersonaDependiente, 'ppm_mod_id' => $idModulo]);

					if($rsPersonaPersonaModulo !== FALSE)
					{
						return TRUE;
					}
				}
			}

			return FALSE;
		}

		public function insertarDependencia($datos = [])
		{
			if(is_array($datos) && count($datos) > 0)
			{

				$rsPersonaPersona = $this->getRow(['php_prs_id_sup' => $datos['id_sup'], 'php_prs_id_dep' => $datos['id_dep']]);

				if($rsPersonaPersona === FALSE)
				{
					$datosPersonaPersona = array('php_prs_id_sup' => $datos['id_sup'],
														 					 'php_prs_id_dep' => $datos['id_dep']);
				
					$idPersonaPersona = $this->insert($datosPersonaPersona);
				}
				else
				{
					$idPersonaPersona = $rsPersonaPersona['php_id'];
				}

				$tblPersonaPersonaModulo = new Personas_Ds_PersonaPersonaModulo();

				$datosPersonaPersonaModulo = array('ppm_php_id' => $idPersonaPersona,
														 							 'ppm_php_prs_id_sup' => $datos['id_sup'],
														 							 'ppm_php_prs_id_dep' => $datos['id_dep'],
														 							 'ppm_mod_id' => $datos['id_mod']);
				
				return $tblPersonaPersonaModulo->insert($datosPersonaPersonaModulo);
				
			}

			return FALSE;
		}

		public function eliminarPersonaPersona($idDependecia = '')
		{
			if($idDependecia != '')
			{
				$tblPersonaPersonaModulo = new Personas_Ds_PersonaPersonaModulo();

				$tblPersonaPersonaModulo->delete('ppm_php_id = ' . $idDependecia);

				return $this->delete('php_id = '. $idDependecia);
			}

			return FALSE;
		}

		public function getListaPersonaUsuario($idPersona = '')
		{
			if($idPersona != '')
			{
				$sql = new Fw_Ds_Select();

				$sql->select()
						->from(array('pp' => TBL_PERSONA_PERSONA), array('php_id'))
						->joinLeft(array('pe' => TBL_PERSONA), 'pp.php_prs_id_dep = pe.prs_id', array('prs_id'))
						->joinLeft(array('us' => TBL_USUARIO), 'pe.prs_id = us.usu_prs_id', array('usu_id'))
						//->where('php_estado = ?', 1) // Activo
						->where('php_prs_id_sup = ?', $idPersona);

				$sql->prepare();
				
				$rsUsuarios = $sql->fetchAll();

				if($rsUsuarios !== FALSE)
				{
					return $rsUsuarios;
				}
			}
			
			return FALSE;
		}

		public function getIdsPersonaSup($idPersona = '')
		{
			if($idPersona)
			{
				$rsPersonasSup = $this->getAll(array('php_prs_id_dep' => $idPersona));

				if($rsPersonasSup !== FALSE)
				{
					foreach($rsPersonasSup as $item)
					{
						$listIds[] = $item['php_prs_id_sup'];
					}

					return $listIds;
				}
			}

			return FALSE;
		}

		public function getSupervisor($idPersona = '', $idModulo = '')
		{
			if($idPersona != '' && $idModulo != '')
			{
				$sql = new Fw_Ds_Select();

				/*$sql->select()
						->from(array('pp'=> $this->tableName),array('php_id'))
						->joinLeft(array('pe' => TBL_PERSONA), 'pp.php_prs_id_sup = pe.prs_id', array('prs_id'))
						->joinLeft(array('us' => TBL_USUARIO), 'us.usu_prs_id = pe.prs_id', array('usu_id'))
						->where('pp.php_prs_id_dep = ?', $idPersona);*/

				$sql->select()
						->from(['pm' => TBL_PERSONA_PERSONA_MODULO], ['ppm_id'])
						->joinInner(['pp' => $this->tableName], 'pm.ppm_php_id = pp.php_id', ['php_id'])
						->joinLeft(['pe' => TBL_PERSONA], 'pp.php_prs_id_sup = pe.prs_id', ['prs_id'])
						->joinLeft(['us' => TBL_USUARIO], 'us.usu_prs_id = pe.prs_id', ['usu_id'])
						->where('pm.ppm_php_prs_id_dep = ?', $idPersona)
						->where('ppm_mod_id = ?', $idModulo);

				$sql->prepare();

				$rsPersonaUsuario = $sql->fetchRow();

				return $rsPersonaUsuario;
			}

			return FALSE;
		}

		public function getSupervisores($idPersona = '', $idModulo = '')
		{
			if($idPersona != '' && $idModulo != '')
			{
				$sql = new Fw_Ds_Select();

				/*$sql->select()
						->from(array('pp'=> $this->tableName),array('php_id'))
						->joinLeft(array('pe' => TBL_PERSONA), 'pp.php_prs_id_sup = pe.prs_id', array('prs_id'))
						->joinLeft(array('us' => TBL_USUARIO), 'us.usu_prs_id = pe.prs_id', array('usu_id'))
						->where('pp.php_prs_id_dep = ?', $idPersona);*/

				$sql->select()
						->from(['pm' => TBL_PERSONA_PERSONA_MODULO], ['ppm_id'])
						->joinInner(['pp' => $this->tableName], 'pm.ppm_php_id = pp.php_id', ['php_id'])
						->joinLeft(['pe' => TBL_PERSONA], 'pp.php_prs_id_sup = pe.prs_id', ['prs_id'])
						->joinLeft(['us' => TBL_USUARIO], 'us.usu_prs_id = pe.prs_id', ['usu_id'])
						->where('pm.ppm_php_prs_id_dep = ?', $idPersona)
						->where('ppm_mod_id = ?', $idModulo);

				$sql->prepare();

				$rsPersonasUsuario = $sql->fetchAll();

				return $rsPersonasUsuario;
			}

			return FALSE;
		}

		public function getListaPersonaDependienteModulo($idPersona = '', $idModulo = '')
		{
			if($idPersona != '' && $idModulo != '')
			{
				$sql = new Fw_Ds_Select();

				$sql->select()
						->from(['pm' => TBL_PERSONA_PERSONA_MODULO])
						->joinLeft(['pe' => TBL_PERSONA], 'pm.ppm_php_prs_id_dep = pe.prs_id', ['prs_id', 'prs_nombres', 'prs_apellido_paterno', 'prs_apellido_materno', 'prs_doi_numero'])				
						->joinLeft(['ph' => TBL_PERSONA_EMPRESA], 'pe.prs_id = ph.phe_prs_id', ['phe_id','phe_estado', 'phe_invisible'])
						->joinLeft(array('em' => TBL_EMPRESA), 'ph.phe_emp_id = em.emp_id', ['emp_id', 'emp_nombre'])
						->joinLeft(array('ea' => TBL_EMPRESA_AREA), 'ph.phe_ema_id = ea.ema_id', ['ema_id', 'ema_area'])
						->joinLeft(array('ec' => TBL_EMPRESA_CARGO), 'ph.phe_emc_id = ec.emc_id', ['emc_id', 'emc_cargo'])
						->where('ph.phe_principal = ?', 1)
						->where('ph.phe_estado = ?', 1)
						->where('pm.ppm_php_prs_id_sup = ?', $idPersona)
						->where('pm.ppm_mod_id = ?', $idModulo);

				$sql->prepare();

				$rsPersonas = $sql->fetchAll();

				return $rsPersonas;
			}

			return FALSE;
		}

		public function getListaPersonaUsuarioDependienteModulo($idPersona = '', $idModulo = '')
		{
			if($idPersona != '' && $idModulo != '')
			{
				$sql = new Fw_Ds_Select();

				$sql->select()
						->from(['pm' => TBL_PERSONA_PERSONA_MODULO])
						->joinLeft(['pe' => TBL_PERSONA], 'pm.ppm_php_prs_id_dep = pe.prs_id', ['prs_id'])
						->joinLeft(['us' => TBL_USUARIO], 'pe.prs_id = us.usu_prs_id', ['usu_id'])
						->where('pm.ppm_php_prs_id_sup = ?', $idPersona)
						->where('pm.ppm_mod_id = ?', $idModulo);

				$sql->prepare();

				return $sql->fetchAll();
			}

			return [];
		}
	}