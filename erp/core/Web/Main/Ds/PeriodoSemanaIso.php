<?php
	
	//Entidad de DB:Webapp Table:TBL_PERIODO_SEMANA_ISO

	class Main_Ds_PeriodoSemanaIso extends Fw_Ds_Ds
	{
		private $tableName = TBL_PERIODO_SEMANA_ISO;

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
					->where('pdi_id = ?', $idPeriodo);
			}
			else
			{
				$sql->select()
					->from(array('ps' => $this->tableName))
					->where('pdi_fecha_inicio <= ?', $fechaActual->format('Y-m-d'))
					->where('pdi_fecha_fin >= ?', $fechaActual->format('Y-m-d'));
			}			
			
			$sql->prepare();

			$rsSemanaActual = $sql->fetchRow();

			if($rsSemanaActual !== FALSE)
			{
				$fechaSemanaInicio = new DateTime($rsSemanaActual['pdi_fecha_inicio']);
				$fechaSemanaFin = new DateTime($rsSemanaActual['pdi_fecha_fin']);

				$rsSemanaActual['pdi_fecha_inicio_format'] = $fechaSemanaInicio->format('d/m/Y');
				$rsSemanaActual['pdi_fecha_fin_format'] = $fechaSemanaFin->format('d/m/Y');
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
					if($value['pdi_id'] == $selected)
					{
						$rsItems[$key]['selected'] = 'selected';
					}

					$fechaSemanaInicio = new DateTime($value['pdi_fecha_inicio']);
					$fechaSemanaFin = new DateTime($value['pdi_fecha_fin']);

					$rsItems[$key]['pdi_fecha_inicio_format'] = $fechaSemanaInicio->format('d/m/Y');
					$rsItems[$key]['pdi_fecha_fin_format'] = $fechaSemanaFin->format('d/m/Y');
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
						->from(array('ps' => TBL_PERIODO_SEMANA_ISO))
						->where('pdi_id > ?', $semanaActual['pdi_id']);

				$sql->prepare();

				$rsSemanasRestantes = $sql->fetchAll();

				if($rsSemanasRestantes !== FALSE)
				{
					foreach($rsSemanasRestantes as $key => $item)
					{
						$fechaSemanaInicio = new DateTime($item['pdi_fecha_inicio']);
						$fechaSemanaFin = new DateTime($item['pdi_fecha_fin']);

						$rsSemanasRestantes[$key]['pdi_fecha_inicio_format'] = $fechaSemanaInicio->format('d/m/Y');
						$rsSemanasRestantes[$key]['pdi_fecha_fin_format'] = $fechaSemanaFin->format('d/m/Y');
					}

					return $rsSemanasRestantes;
				}
			}

			return FALSE;
		}

		public function getPeriodoSemanaActualyPosteriores()
		{
			$semanaActual = $this->getPeriodoSemanaActual();

			if($semanaActual !== FALSE)
			{
				$sql = new Fw_Ds_Select();

				$sql->select()
						->from(array('ps' => TBL_PERIODO_SEMANA_ISO))
						->where('pdi_id >= ?', $semanaActual['pdi_id']);

				$sql->prepare();

				$rsSemanasRestantes = $sql->fetchAll();

				if($rsSemanasRestantes !== FALSE)
				{
					foreach($rsSemanasRestantes as $key => $item)
					{
						$fechaSemanaInicio = new DateTime($item['pdi_fecha_inicio']);
						$fechaSemanaFin = new DateTime($item['pdi_fecha_fin']);

						$rsSemanasRestantes[$key]['pdi_fecha_inicio_format'] = $fechaSemanaInicio->format('d/m/Y');
						$rsSemanasRestantes[$key]['pdi_fecha_fin_format'] = $fechaSemanaFin->format('d/m/Y');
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
						->from(array('ps' => TBL_PERIODO_SEMANA_ISO), array('siguiente_semana' => 'MIN(ps.pdi_id)'))
						->where('pdi_id > ?', $semanaActual['pdi_id']);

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