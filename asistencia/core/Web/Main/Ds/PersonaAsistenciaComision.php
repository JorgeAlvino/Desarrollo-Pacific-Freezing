<?php
	
	//Entidad de DB:Webapp Table:ws_persona_asistencia_comision

	class Main_Ds_PersonaAsistenciaComision extends Fw_Ds_Ds
	{
		private $tableName = 'ws_persona_asistencia_comision';

		function __construct()
		{
			$this->table = $this->tableName;
		}

		/*public function noExisteComisionDeInicio($idPersonaAsistencia = '0')
		{
			if($idPersonaAsistencia != '')
			{
				$fechaHoy = new DateTime();


				$sql = new Fw_Ds_Select();

				$sql->select()
						->from(['ac' => $this->tableName])
						->where('pac_pra_id = :pra_id', ['pra_id' => $idPersonaAsistencia], TRUE)
						->where('pac_fecha_registro = :fecha_registro', ['fecha_registro' => $fechaHoy->format('Y-m-d')], TRUE)
						->where('pac_hora_fin is null', [], FALSE);

				$sql->prepare();

				$rsComision = $sql->fetchRow();

				if($rsComision)
				{
					return FALSE;
				}
			}

			return TRUE;
		}*/

		public function existeComisionDeInicio($idPersonaAsistencia = '')
		{
			if($idPersonaAsistencia != '')
			{
				$fechaHoy = new DateTime();

				$sql = new Fw_Ds_Select();

				$sql->select()
						->from(['ac' => $this->tableName])
						->where('pac_pra_id = :pra_id', ['pra_id' => $idPersonaAsistencia], TRUE)
						->where('pac_fecha_registro = :fecha_registro', ['fecha_registro' => $fechaHoy->format('Y-m-d')], TRUE)
						->where('pac_hora_fin is null', [], FALSE);

				$sql->prepare();

				$rsComision = $sql->fetchRow();

				if($rsComision)
				{
					return TRUE;
				}
			}

			return FALSE;
		}

		public function registrarInicioDeComision($idPersonaAsistencia = '', $idPersona = '', $contenidoComision = '')
		{
			if($idPersonaAsistencia != '' && $contenidoComision != '')
			{
				$fechaHoy = new DateTime();

				$datosComision = ['pac_pra_id' => $idPersonaAsistencia,
													'pac_fecha_registro' => $fechaHoy->format('Y-m-d'),
													'pac_hora_inicio' => $fechaHoy->format('H:i:s'),
													'pac_motivo' => $contenidoComision];

				return $this->insert($datosComision);
			}
		}

		public function registrarFinDeComision($idPersonaAsistencia = '')
		{
			if($idPersonaAsistencia != '')
			{
				$fechaHoy = new DateTime();

				$sql = new Fw_Ds_Select();

				$sql->select()
						->from(['ac' => $this->tableName])
						->where('pac_pra_id = :pra_id', ['pra_id' => $idPersonaAsistencia], TRUE)
						->where('pac_fecha_registro = :fecha_registro', ['fecha_registro' => $fechaHoy->format('Y-m-d')], TRUE)
						->where('pac_hora_fin is null', [], FALSE);

				$sql->prepare();

				$rsComision = $sql->fetchRow();

				if($rsComision)
				{
					$this->update(['pac_hora_fin' => $fechaHoy->format('H:i:s')], ['conditions' => 'pac_id = ?', 'bind' => [$rsComision['pac_id']]]);

					return TRUE;
				}
			}

			return FALSE;
		}

		public function getComisionPorAsistencia($idAsistencia = '')		
		{
			if($idAsistencia != '')
			{
				$sql = new Fw_Ds_Select();

				$sql->select()
						->from(['ac' => $this->tableName])
						->where('pac_pra_id = ?', $idAsistencia)
						->order('pac_fecha_registro DESC, pac_hora_inicio DESC');

				$sql->prepare();

				//$tblPersonaAsistenciaComision = new Main_Ds_PersonaAsistenciaComision();
				//$rsPersonaAsistenciaComision = $tblPersonaAsistenciaComision->getAll(['pac_pra_id' => $idAsistencia]);


				$rsPersonaAsistenciaComision = $sql->fetchAll();

				if(count($rsPersonaAsistenciaComision) > 0)
				{
					return $rsPersonaAsistenciaComision;
				}
			}

			return [];
		}

		public function asignarIdAsistenciaComision($idPersona = '', $idPersonaAsistencia = '')
		{
			if($idPersona != '' && $idPersonaAsistencia != '')
			{
				$fechaIngreso = new DateTime();

				$rsComisiones = $this->getAll(['pac_prs_id' => $idPersona, 'pac_fecha_registro' => $fechaIngreso->format('Y-m-d'), 'pac_pra_id' => '0']);

				if(count($rsComisiones) > 0)
				{
					foreach ($rsComisiones as $itemComision)
					{
						$this->update(['pac_pra_id' => $idPersonaAsistencia], ['conditions' => 'pac_id = ?', 'bind' => [$itemComision['pac_id']]]);
					}
				}
			}
		}
	}