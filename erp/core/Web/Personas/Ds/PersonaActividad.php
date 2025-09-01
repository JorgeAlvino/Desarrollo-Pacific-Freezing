<?php
	
	//Entidad de DB:Webapp Table:ws_persona_actividad

	class Personas_Ds_PersonaActividad extends Fw_Ds_Ds
	{
		private $tableName = 'ws_persona_actividad';

		function __construct()
		{
			$this->table = $this->tableName;
		}

		public function getNroOrden($idPadre = 0)
		{
			$nroOrden = 0;

			$sql = new Fw_Ds_Select();

			$sql->select()
					->from(['pa' => $this->tableName])
					->where('pa.pac_usu_id = :usu_id', ['usu_id' => $_SESSION[FE_USER_SESSION]['usu_id']], TRUE)
					->where('pa.pac_estado = :estado', ['estado' => 0], TRUE)
					->order('pa.pac_orden DESC');

			if($idPadre != '')
			{
				$sql->where('pa.pac_padre = :id_padre', ['id_padre' => $idPadre], TRUE);
			}

			$sql->prepare();
				
			$rsActividad = $sql->fetchRow();

			if($rsActividad !== FALSE)
			{
				$nroOrden = $rsActividad['pac_orden'];

				$nroOrden = $nroOrden + 1;
			}

			return $nroOrden + 1; 
		}

		public function getRangoActividadCreador($fechaInicio = '', $fechaFin = '')
		{
			if(is_object($fechaInicio) && is_object($fechaFin))
			{
				$sql = new Fw_Ds_Select();

				$sql->select()
						->from(['pa' => $this->tableName])
						->where('pa.pac_prs_id = :prs_id', ['prs_id' => $_SESSION[FE_USER_SESSION]['__persona']['prs_id']], TRUE)
						//->where('pa.pac_fecha_inicio >= :fecha_inicio', ['fecha_inicio' => $fechaInicio->format('Y-m-d')], TRUE)
						//->where('pa.pac_fecha_fin <= :fecha_fin', ['fecha_fin' => $fechaFin->format('Y-m-d')], TRUE)
						->where('pa.pac_eliminado = :eliminado', ['eliminado' => 0], TRUE);

				$sql->prepare();

				return $sql->fetchAll();
			}

			return [];
		}

		public function getRangoActividadAsignado($fechaInicio = '', $fechaFin = '')
		{
			if(is_object($fechaInicio) && is_object($fechaFin))
			{
				$sql = new Fw_Ds_Select();

				$sql->select()
						->from(['pa' => $this->tableName])
						->joinLeft(['ai' => TBL_PERSONA_ACTIVIDAD_ASIGNADO], 'pa.pac_id = ai.pca_pac_id')
						->where('pa.pac_eliminado = :eliminado', ['eliminado' => 0], TRUE)
						->where('ai.pca_prs_id = :asignado', ['asignado' => $_SESSION[FE_USER_SESSION]['__persona']['prs_id']], TRUE);
						//->where('')

				$sql->prepare();

				return $sql->fetchAll();
			}

			return [];
		}

		public function getActividad($idActividad = '')
		{
			if($idActividad != '')
			{
				$sql = new Fw_Ds_Select();

				$sql->select()
						->from(['pa' => $this->tableName])
						//->where('pa.pac_prs_id = :prs_id', ['prs_id' => $_SESSION[FE_USER_SESSION]['__persona']['prs_id']], TRUE)
						->where('pa.pac_eliminado = :eliminado', ['eliminado' => 0], TRUE)
						->where('pa.pac_id = :pac_id', ['pac_id' => $idActividad], TRUE);

				$sql->prepare();

				$rsActividad = $sql->fetchRow();

				if($rsActividad !== FALSE)
				{
					$sql->select()
							->from(['ps' => TBL_PERSONA_ACTIVIDAD_ASIGNADO])
							->joinLeft(['pr' => TBL_PERSONA], 'ps.pca_prs_id = pr.prs_id', ['prs_id', 'prs_nombres', 'prs_apellido_paterno', 'prs_apellido_materno', 'prs_foto_perfil', 'prs_email_3'])
							->where('ps.pca_pac_id = :pac_id', ['pac_id' => $idActividad], TRUE);

					$sql->prepare();

					$rsAsignados = $sql->fetchAll();

					if(count($rsAsignados) > 0)
					{
						$rsActividad['asignados'] = $rsAsignados;
					}

					return $rsActividad;
				}
			}

			return [];
		}

		public function esActividadPadre($idActividad = '')
		{
			if($idActividad != '')
			{
				$sql = new Fw_Ds_Select();

				$sql->select()
						->from(['pa' => $this->tableName])
						->where('pa.pac_eliminado = :eliminado', ['eliminado' => 0], TRUE)
						->where('pa.pac_padre = :id_padre', ['id_padre' => $idActividad], TRUE);

				$sql->prepare();

				if(count($sql->fetchAll()) > 0)
				{
					return TRUE;
				}
			}

			return FALSE;
		}

		public function getTotalActividad()
		{
			$sql = new Fw_Ds_Select();

			$sql->select()
					->from(['pa' => $this->tableName], ['total' => 'COUNT(pac_id)'])
					->where('1');

			$sql->prepare();

			$rsTotal = $sql->fetchRow();

			if($rsTotal !== FALSE)
			{
				return $rsTotal['total'];
			}

			return 0;
		}

		public function esActividadValido($idActividad = '')
		{
			if($idActividad != '')
			{
				$sql = new Fw_Ds_Select();

				$sql->select()
						->from(['pc' => $this->tableName])
						->where('pac_id = :pac_id', ['pac_id' => $idActividad], TRUE)
						->where('pac_eliminado = :eliminado', ['eliminado' => 0], TRUE);

				$sql->prepare();

				$rsActividad = $sql->fetchRow();

				if($rsActividad !== FALSE)
				{
					return TRUE;
				}
			}

			return FALSE;
		}


		public function getActividadAsignado($idActividad = '', $idPersona = '')
		{
			if($idActividad != '' && $idPersona != '')
			{
				$sql = new Fw_Ds_Select();

				$sql->select()
						->from(['pa' => $this->tableName])
						->joinLeft(['pc' => TBL_PERSONA_ACTIVIDAD_ASIGNADO], 'pa.pac_id = pc.pca_pac_id')
						->where('pa.pac_eliminado = :eliminado', ['eliminado' => 0], TRUE)
						->where('pa.pac_id = :pac_id', ['pac_id' => $idActividad], TRUE)
						->where('pc.pca_prs_id = :prs_id', ['prs_id' => $idPersona], TRUE);

				$sql->prepare();

				$rsActividad = $sql->fetchRow();

				if($rsActividad !== FALSE)
				{					
					return $rsActividad;
				}
			}

			return [];
		}
	}