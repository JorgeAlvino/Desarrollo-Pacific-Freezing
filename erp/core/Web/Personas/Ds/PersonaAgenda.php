<?php
	
	//Entidad de DB:Webapp Table:ws_persona_agenda

	class Personas_Ds_PersonaAgenda extends Fw_Ds_Ds
	{
		private $tableName = 'ws_persona_agenda';

		function __construct()
		{
			$this->table = $this->tableName;
		}

		public function getRangoAgendaCreador($fechaInicio = '', $fechaFin = '')
		{
			if(is_object($fechaInicio) && is_object($fechaFin))
			{
				$sql = new Fw_Ds_Select();
				
				$sql->select()
						->from(['pg' => $this->tableName])
						->where('pg.pgn_prs_id = :prs_id', ['prs_id' => $_SESSION[FE_USER_SESSION]['__persona']['prs_id']], TRUE)
						->where('pg.pgn_eliminado = :eliminado', ['eliminado' => 0], TRUE)
						->where('(pg.pgn_fecha_inicio >= :fecha_inicio AND pg.pgn_fecha_inicio <= :fecha_fin) OR (pg.pgn_fecha_fin >= :fecha_inicio AND pg.pgn_fecha_fin <= :fecha_fin)', ['fecha_inicio' => $fechaInicio->format('Y-m-d'), 'fecha_fin' => $fechaFin->format('Y-m-d')], TRUE);

				$sql->prepare();
				//echo $sql->query();
				//var_dump($sql->debug());

				return $sql->fetchAll();
			}

			return [];
		}

		public function getRangoAgendaInvitado($fechaInicio = '', $fechaFin = '')
		{
			if(is_object($fechaInicio) && is_object($fechaFin))
			{
				$sql = new Fw_Ds_Select();

				$sql->select()
						->from(['pg' => $this->tableName])
						->joinInner(['pi' => TBL_PERSONA_AGENDA_INVITADO], 'pg.pgn_id = pi.pgi_pgn_id')
						->where('pg.pgn_prs_id <> :prs_id', ['prs_id' => $_SESSION[FE_USER_SESSION]['__persona']['prs_id']], TRUE)
						->where('pi.pgi_prs_id = :invitado', ['invitado' => $_SESSION[FE_USER_SESSION]['__persona']['prs_id']], TRUE)
						->where('pg.pgn_eliminado = :eliminado', ['eliminado' => 0], TRUE)
						->where('(pg.pgn_fecha_inicio >= :fecha_inicio AND pg.pgn_fecha_inicio <= :fecha_fin) OR (pg.pgn_fecha_fin >= :fecha_inicio AND pg.pgn_fecha_fin <= :fecha_fin)', ['fecha_inicio' => $fechaInicio->format('Y-m-d'), 'fecha_fin' => $fechaFin->format('Y-m-d')], TRUE);
				
				$sql->prepare();

				return $sql->fetchAll();
			}

			return [];
		}

		public function getRangoAgendaPublico($fechaInicio = '', $fechaFin = '')
		{
			if(is_object($fechaInicio) && is_object($fechaFin))
			{
				$sql = new Fw_Ds_Select();

				$sql->select()
						->from(['pg' => $this->tableName])
						->where('pg.pgn_prs_id <> :prs_id', ['prs_id' => $_SESSION[FE_USER_SESSION]['__persona']['prs_id']], TRUE)
						->where('pg.pgn_invitados_todos = :todos', ['todos' => 1], TRUE)
						->where('pg.pgn_eliminado = :eliminado', ['eliminado' => 0], TRUE)
						->where('(pg.pgn_fecha_inicio >= :fecha_inicio AND pg.pgn_fecha_inicio <= :fecha_fin) OR (pg.pgn_fecha_fin >= :fecha_inicio AND pg.pgn_fecha_fin <= :fecha_fin)', ['fecha_inicio' => $fechaInicio->format('Y-m-d'), 'fecha_fin' => $fechaFin->format('Y-m-d')], TRUE);
				
				$sql->prepare();

				/*echo $sql->query();

				var_dump($sql->debug());*/

				return $sql->fetchAll();
			}

			return [];
		}

		public function esCreadorEvento($idEvento = '')
		{
			if($idEvento != '')
			{
				$sql = new Fw_Ds_Select();

				$sql->select()
						->from(['pg' => $this->tableName])
						->where('pg.pgn_prs_id = :prs_id', ['prs_id' => $_SESSION[FE_USER_SESSION]['__persona']['prs_id']], TRUE)
						->where('pg.pgn_id = :pgn_id', ['pgn_id' => $idEvento], TRUE);

				$sql->prepare();

				if($sql->fetchRow() !== FALSE)
				{
					return TRUE;
				}
			}

			return FALSE;
		}

		public function getAgenda($idEvento = '')
		{
			if($idEvento != '')
			{
				$sql = new Fw_Ds_Select();

				$sql->select()
						->from(['pg' => $this->tableName])
						->where('pg.pgn_id = :pgn_id', ['pgn_id' => $idEvento], TRUE);

				$sql->prepare();

				$rsEvento = $sql->fetchRow();

				if($rsEvento !== FALSE)
				{
					$sql->select()
							->from(['pi' => TBL_PERSONA_AGENDA_INVITADO])
							->joinLeft(['pr' => TBL_PERSONA], 'pi.pgi_prs_id = pr.prs_id', ['prs_id', 'prs_nombres', 'prs_apellido_paterno', 'prs_apellido_materno', 'prs_foto_perfil', 'prs_email_3'])
							->where('pi.pgi_pgn_id = :pgn_id', ['pgn_id' => $idEvento], TRUE);

					$sql->prepare();

					$rsInvitados = $sql->fetchAll();

					if(count($rsInvitados) > 0)
					{
						$rsEvento['invitados'] = $rsInvitados;
					}

					$sql->select()
							->from(['pt' => TBL_PERSONA_AGENDA_TAREA])
							->where('pt.pgt_pgn_id = :pgn_id', ['pgn_id' => $idEvento], TRUE);

					$sql->prepare();

					$rsTareas = $sql->fetchAll();

					if(count($rsTareas) > 0)
					{
						$rsEvento['tareas'] = $rsTareas;
					}

					return $rsEvento;
				}
			}

			return [];
		}

		public function esEventoAgendaValido($idEvento = '')
		{
			if($idEvento != '')
			{
				$sql = new Fw_Ds_Select();

				$sql->select()
						->from(['pg' => $this->tableName])
						->where('pgn_id = :pgn_id', ['pgn_id' => $idEvento], TRUE)
						->where('pgn_eliminado = :eliminado', ['eliminado' => 0], TRUE);

				$sql->prepare();

				$rsEvento = $sql->fetchRow();

				if($rsEvento !== FALSE)
				{
					return TRUE;
				}
			}

			return FALSE;
		}
	}