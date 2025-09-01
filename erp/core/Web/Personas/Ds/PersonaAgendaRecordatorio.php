<?php
	
	//Entidad de DB:Webapp Table:ws_persona_agenda_recordatorio

	class Personas_Ds_PersonaAgendaRecordatorio extends Fw_Ds_Ds
	{
		private $tableName = 'ws_persona_agenda_recordatorio';

		function __construct()
		{
			$this->table = $this->tableName;
		}

		public function generarRegistroFrecuencia($idAgenda = 0)
		{
			if($idAgenda != '')
			{
				$tblPersonaAgenda = new Personas_Ds_PersonaAgenda();

				$rsPersonaAgenda = $tblPersonaAgenda->getRow(['pgn_id' => $idAgenda]);

				if($rsPersonaAgenda !== FALSE)
				{
					if($rsPersonaAgenda['pgn_recordatorio'] == 1 && $rsPersonaAgenda['pgn_fecha_inicio_recordatorio'] != '' && $rsPersonaAgenda['pgn_hora_recordatorio'] != '')
					{
						$fechaInicioRecordatorio = new DateTime($rsPersonaAgenda['pgn_fecha_inicio_recordatorio']);
						$fechaEvento = new DateTime($rsPersonaAgenda['pgn_fecha_inicio']);

						$fechaDiferencia = $fechaEvento->diff($fechaInicioRecordatorio);
						// this will output 4 days                           
						//echo $fechaDiferencia->days .' days ';

						//var_dump($fechaDiferencia);

						//$rsPersonaAgenda['pgn_frecuencia_recordatorio'] = 4;

						if($rsPersonaAgenda['pgn_frecuencia_recordatorio'] == 1) //cuando es a diario
						{
							$dateInterval = 'P1D';
						}
						elseif($rsPersonaAgenda['pgn_frecuencia_recordatorio'] == 2) // cuando es inter-diario
						{
							$dateInterval = 'P2D';
						}
						elseif($rsPersonaAgenda['pgn_frecuencia_recordatorio'] == 3) // cuando es semanal
						{
							$dateInterval = 'P1W';
						}
						elseif($rsPersonaAgenda['pgn_frecuencia_recordatorio'] == 4) // cuando es mensual
						{
							$dateInterval = 'P1M';
						}

						while ($fechaInicioRecordatorio < $fechaEvento)
						{
							$datoRecordatorio = ['pgr_pgn_id' => $rsPersonaAgenda['pgn_id'],
																	 'pgr_fecha_notificacion' => $fechaInicioRecordatorio->format('Y-m-d'),
																	 'pgr_hora_notificacion' => $rsPersonaAgenda['pgn_hora_recordatorio'],
																	 'pgr_tipo' => $rsPersonaAgenda['pgn_frecuencia_recordatorio'],
																	 'pgr_estado' => 0];

							$this->insert($datoRecordatorio);

							//echo $fechaInicioRecordatorio->format('d-m-Y') . "\n\r";

							$fechaInicioRecordatorio->add(new DateInterval($dateInterval));
						}


						/*if($rsPersonaAgenda['pgn_frecuencia_recordatorio'] == 1) //cuando es a diario
						{							
							while ($fechaInicioRecordatorio < $fechaEvento)
							{
								echo $fechaInicioRecordatorio->format('d-m-Y') . "\n\r";

								$fechaInicioRecordatorio->add(new DateInterval('P1D'));
							}
						}
						elseif($rsPersonaAgenda['pgn_frecuencia_recordatorio'] == 2) //cuando es interdiario
						{
							while ($fechaInicioRecordatorio < $fechaEvento)
							{
								echo $fechaInicioRecordatorio->format('d-m-Y') . "\n\r";

								$fechaInicioRecordatorio->add(new DateInterval('P2D'));
							}
						}
						elseif($rsPersonaAgenda['pgn_frecuencia_recordatorio'] == 3) //cuando semanal
						{
							while ($fechaInicioRecordatorio < $fechaEvento)
							{
								echo $fechaInicioRecordatorio->format('d-m-Y') . "\n\r";

								$fechaInicioRecordatorio->add(new DateInterval('P1W'));
							}
						}
						elseif($rsPersonaAgenda['pgn_frecuencia_recordatorio'] == 4) //cuando mensual
						{
							while ($fechaInicioRecordatorio < $fechaEvento)
							{
								echo $fechaInicioRecordatorio->format('d-m-Y') . "\n\r";

								$fechaInicioRecordatorio->add(new DateInterval('P1M'));
							}

						}*/
					}
				}
			}
		}

		public function limpiarRegistroFrecuencia($idAgenda = 0)
		{
			if($idAgenda != '')
			{
				$this->delete('pgr_pgn_id = ' . $idAgenda);
			}
		}


		/// function para el uso del swoole_timer

		public function getTimerRegistros()
		{
			$fechaActual = new DateTime();

			$sql = new Fw_Ds_Select();

			$sql->select()
					->from(['pr' => $this->tableName])
					->where('pr.pgr_estado = :estado', ['estado' => 0], TRUE)
					->where('pr.pgr_fecha_notificacion = :fecha_notificacion', ['fecha_notificacion' => $fechaActual->format('Y-m-d')], TRUE)
					->where('pr.pgr_hora_notificacion = :hora_notificacion', ['hora_notificacion' => $fechaActual->format('H:i:00')], TRUE);					

			$sql->prepare();

			$rsRecordatorios = $sql->fetchAll();

			if(count($rsRecordatorios) > 0)
			{
				return $rsRecordatorios;
			}

			return FALSE;
		}

		public function setTimerRegistroEnUso($id = '')
		{
			if($id != '')
			{
				$this->update(['pgr_estado' => 1], ['conditions' => 'pgr_id = ?', 'bind' => [$id]]);
			}
		}

		public function setTimerRegistroUsado($id = '')
		{
			if($id != '')
			{
				$this->update(['pgr_estado' => 2], ['conditions' => 'pgr_id = ?', 'bind' => [$id]]);
			}
		}
	}