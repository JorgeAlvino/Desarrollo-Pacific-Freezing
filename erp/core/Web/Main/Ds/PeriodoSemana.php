<?php
	
	//Entidad de DB:Webapp Table:TBL_PERIODO_SEMANA

	class Main_Ds_PeriodoSemana extends Fw_Ds_Ds
	{
		private $tableName = TBL_PERIODO_SEMANA;

		function __construct()
		{
			$this->table = $this->tableName;
		}

		public function getPeriodoSemanaActual($idPeriodo = '')
		{
			$fechaActual = new DateTime();

			$sql = new Fw_Ds_Select();

			if($idPeriodo != '')
			{
				$sql->select()
					->from(array('ps' => $this->tableName))
					->where('pds_id = ?', $idPeriodo);
			}
			else
			{
				$sql->select()
					->from(array('ps' => $this->tableName))
					->where('pds_fecha_inicio <= ?', $fechaActual->format('Y-m-d'))
					->where('pds_fecha_fin >= ?', $fechaActual->format('Y-m-d'));
			}			
			
			$sql->prepare();

			$rsSemanaActual = $sql->fetchRow();

			if($rsSemanaActual !== FALSE)
			{
				$fechaSemanaInicio = new DateTime($rsSemanaActual['pds_fecha_inicio']);
				$fechaSemanaFin = new DateTime($rsSemanaActual['pds_fecha_fin']);

				$rsSemanaActual['pds_fecha_inicio_format'] = $fechaSemanaInicio->format('d/m/Y');
				$rsSemanaActual['pds_fecha_fin_format'] = $fechaSemanaFin->format('d/m/Y');
			}

			return $rsSemanaActual;
		}

		public function getPeriodoSemanaActualRequerimiento() // para crear automaticamente el requerimiento
		{
			$fechaActual = new DateTime();
			
			//$fechaActual->add(new DateInterval('P7D')); //se suma 7 días para obtener la semana siguiente
			//$fechaActual->sub(new DateInterval('P9D')); //se suma 7 días para obtener la semana siguiente

			$sql = new Fw_Ds_Select();

			$sql->select()
					->from(array('ps' => $this->tableName))
					->where('pds_fecha_inicio <= ?', $fechaActual->format('Y-m-d'))
					->where('pds_fecha_fin >= ?', $fechaActual->format('Y-m-d'));			
			
			$sql->prepare();

			$rsSemanaActual = $sql->fetchRow();

			if($rsSemanaActual !== FALSE)
			{
				$fechaSemanaInicio = new DateTime($rsSemanaActual['pds_fecha_inicio']);
				$fechaSemanaFin = new DateTime($rsSemanaActual['pds_fecha_fin']);

				$rsSemanaActual['pds_fecha_inicio_format'] = $fechaSemanaInicio->format('d/m/Y');
				$rsSemanaActual['pds_fecha_fin_format'] = $fechaSemanaFin->format('d/m/Y');
			}

			return $rsSemanaActual;
		}

		public function getPeriodoSemanaSiguienteRequerimiento() //para sacar la semana en el cual se trabajara el requerimiento
		{
			$fechaActual = new DateTime();
			
			$fechaActual->add(new DateInterval('P7D')); //se suma 7 días para obtener la semana siguiente
			//$fechaActual->sub(new DateInterval('P9D')); //se suma 7 días para obtener la semana siguiente

			$sql = new Fw_Ds_Select();

			$sql->select()
					->from(array('ps' => $this->tableName))
					->where('pds_fecha_inicio <= ?', $fechaActual->format('Y-m-d'))
					->where('pds_fecha_fin >= ?', $fechaActual->format('Y-m-d'));			
			
			$sql->prepare();

			$rsSemanaActual = $sql->fetchRow();

			if($rsSemanaActual !== FALSE)
			{
				$fechaSemanaInicio = new DateTime($rsSemanaActual['pds_fecha_inicio']);
				$fechaSemanaFin = new DateTime($rsSemanaActual['pds_fecha_fin']);

				$rsSemanaActual['pds_fecha_inicio_format'] = $fechaSemanaInicio->format('d/m/Y');
				$rsSemanaActual['pds_fecha_fin_format'] = $fechaSemanaFin->format('d/m/Y');
			}

			return $rsSemanaActual;
		}

		public function getPeriodoSemanaPasadaRequerimiento() // para hallar la semana que ya se creo el requerimiento
		{
			$fechaActual = new DateTime();
			
			//$fechaActual->add(new DateInterval('P7D')); //se suma 7 días para obtener la semana siguiente
			$fechaActual->sub(new DateInterval('P7D')); //se suma 7 días para obtener la semana siguiente

			$sql = new Fw_Ds_Select();

			$sql->select()
					->from(array('ps' => $this->tableName))
					->where('pds_fecha_inicio <= ?', $fechaActual->format('Y-m-d'))
					->where('pds_fecha_fin >= ?', $fechaActual->format('Y-m-d'));			
			
			$sql->prepare();

			$rsSemanaActual = $sql->fetchRow();

			if($rsSemanaActual !== FALSE)
			{
				$fechaSemanaInicio = new DateTime($rsSemanaActual['pds_fecha_inicio']);
				$fechaSemanaFin = new DateTime($rsSemanaActual['pds_fecha_fin']);

				$rsSemanaActual['pds_fecha_inicio_format'] = $fechaSemanaInicio->format('d/m/Y');
				$rsSemanaActual['pds_fecha_fin_format'] = $fechaSemanaFin->format('d/m/Y');
			}

			return $rsSemanaActual;
		}

		public function getPeriodoSemanaPostergar()
		{
			$fechaActual = new DateTime();
			
			$diaSemana = $fechaActual->format('N');
			$horaActual = $fechaActual->format('G');
			$minutoActual = $fechaActual->format('i');

			//CUANDO ES EL DIA DE SEMANA MIERCOLES PASADO EL MEDIO DIA SE CUENTA COMO NUEVA SEMANA
			if($diaSemana == 3)
			{
				//if($horaActual >= 12 AND intval($minutoActual) > 2)
				if($horaActual <= 15)
				{
					$fechaActual->add(new DateInterval('P1D'));
				}				
			}

			$sql = new Fw_Ds_Select();

			$sql->select()
					->from(array('ps' => $this->tableName))
					->where('pds_fecha_inicio <= ?', $fechaActual->format('Y-m-d'))
					->where('pds_fecha_fin >= ?', $fechaActual->format('Y-m-d'));			
			
			$sql->prepare();

			$rsSemanaActual = $sql->fetchRow();

			if($rsSemanaActual !== FALSE)
			{
				$fechaSemanaInicio = new DateTime($rsSemanaActual['pds_fecha_inicio']);
				$fechaSemanaFin = new DateTime($rsSemanaActual['pds_fecha_fin']);

				$rsSemanaActual['pds_fecha_inicio_format'] = $fechaSemanaInicio->format('d/m/Y');
				$rsSemanaActual['pds_fecha_fin_format'] = $fechaSemanaFin->format('d/m/Y');
			}

			return $rsSemanaActual;			
		}

		public function getPeriodoSemanaPriorizar()
		{
			$fechaActual = new DateTime();
			
			$diaSemana = $fechaActual->format('N');
			$horaActual = $fechaActual->format('G');
			$minutoActual = $fechaActual->format('i');

			//CUANDO PASA LA HORA 12 DEL DÍA MIERCOLES SE SUMA 1 DIA PARA OBTENER LA FECHA DE LA SEMANA
			/*if($diaSemana == 3)
			{
				//if($horaActual <= 12 AND intval($minutoActual) < 2)
				if($horaActual <= 15)
				{
					$fechaActual->sub(new DateInterval('P7D'));
				}
			}
			else
			{
				$fechaActual->sub(new DateInterval('P7D'));
			}*/
			
			$fechaActual->sub(new DateInterval('P7D'));
			
			$sql = new Fw_Ds_Select();

			$sql->select()
					->from(array('ps' => $this->tableName))
					->where('pds_fecha_inicio <= ?', $fechaActual->format('Y-m-d'))
					->where('pds_fecha_fin >= ?', $fechaActual->format('Y-m-d'));			
			
			$sql->prepare();

			$rsSemanaActual = $sql->fetchRow();

			if($rsSemanaActual !== FALSE)
			{
				$fechaSemanaInicio = new DateTime($rsSemanaActual['pds_fecha_inicio']);
				$fechaSemanaFin = new DateTime($rsSemanaActual['pds_fecha_fin']);

				$rsSemanaActual['pds_fecha_inicio_format'] = $fechaSemanaInicio->format('d/m/Y');
				$rsSemanaActual['pds_fecha_fin_format'] = $fechaSemanaFin->format('d/m/Y');
			}

			return $rsSemanaActual;
		}

		public function getListOptions($selected = '')
		{
			$rsItems = $this->getAll();

			if($rsItems !== FALSE)
			{
				foreach($rsItems as $key => $value)
				{
					if($value['pds_id'] == $selected)
					{
						$rsItems[$key]['selected'] = 'selected';
					}

					$fechaSemanaInicio = new DateTime($value['pds_fecha_inicio']);
					$fechaSemanaFin = new DateTime($value['pds_fecha_fin']);

					$rsItems[$key]['pds_fecha_inicio_format'] = $fechaSemanaInicio->format('d/m/Y');
					$rsItems[$key]['pds_fecha_fin_format'] = $fechaSemanaFin->format('d/m/Y');
				}
			}

			return $rsItems;
		}

		public function getPeriodoSemanaPosteriores()
		{
			$semanaActual = $this->getPeriodoSemanaActual();

			if($semanaActual !== FALSE)
			{
				$sql = new Fw_Ds_Select();

				$sql->select()
						->from(array('ps' => TBL_PERIODO_SEMANA))
						->where('pds_estado = ?', 1)
						->where('pds_id > ?', $semanaActual['pds_id']);

				$sql->prepare();

				$rsSemanasRestantes = $sql->fetchAll();

				if($rsSemanasRestantes !== FALSE)
				{
					foreach($rsSemanasRestantes as $key => $item)
					{
						$fechaSemanaInicio = new DateTime($item['pds_fecha_inicio']);
						$fechaSemanaFin = new DateTime($item['pds_fecha_fin']);

						$rsSemanasRestantes[$key]['pds_fecha_inicio_format'] = $fechaSemanaInicio->format('d/m/Y');
						$rsSemanasRestantes[$key]['pds_fecha_fin_format'] = $fechaSemanaFin->format('d/m/Y');
					}

					return $rsSemanasRestantes;
				}
			}

			return FALSE;
		}

		public function getPeriodoSemanaSiguiente()
		{
			$semanaActual = $this->getPeriodoSemanaActual();

			if($semanaActual !== FALSE)
			{
				$sql = new Fw_Ds_Select();

				$sql->select()
						->from(array('pd' => TBL_PERIODO_SEMANA), array('siguiente_semana' => 'MIN(pd.pds_id)'))
						->where('pds_estado = ?', 1)
						->where('pds_id > ?', $semanaActual['pds_id']);

				$sql->prepare();

				$rsSiguienteSemana = $sql->fetchRow();

				if($rsSiguienteSemana !== FALSE)
				{
					return $rsSiguienteSemana;
				}
			}

			return FALSE;
		}
	}