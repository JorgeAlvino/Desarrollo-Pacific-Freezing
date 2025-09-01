<?php
	
	//Entidad de DB:Webapp Table:TBL_PERIODO

	class Main_Ds_Periodo extends Fw_Ds_Ds
	{
		private $tableName = TBL_PERIODO;

		function __construct()
		{
			$this->table = $this->tableName;
		}

		function getPeriodoActual()
		{
			$fechaActual = new DateTime();

			$anioActual = $fechaActual->format('Y');

			return $this->getRow(array('prd_periodo' => $anioActual));

			//return $this->getRow(array('prd_actual' => 1));
		}
	}