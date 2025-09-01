<?php
	
	//Entidad de DB:Webapp Table:ws_persona_ws_tarjeta_asistencia

	class Personas_Ds_PersonaTarjetaAsistencia extends Fw_Ds_Ds
	{
		private $tableName = 'ws_persona_ws_tarjeta_asistencia';

		function __construct()
		{
			$this->table = $this->tableName;
		}

		public function verificarDni($nroDni = '')
		{
			if($nroDni != '')
			{
				$dsRegistry = new Fw_Ds_Registry();

				$valorValidacion = $dsRegistry->getCampoValidacionAsistenciaEmpleado();

				if($valorValidacion == 'CODIGO')
				{
					$campoValidacion = 'pta_prs_codigo_unico';
				}
				else
				{
					$campoValidacion = 'pta_prs_doi_numero';
				}

				$rsRegistro = $this->getRow([$campoValidacion => $nroDni]);

				if($rsRegistro)
				{
					return TRUE;
				}
			}

			return FALSE;
		}

		public function verificarCodigo($nroCodigo = '')
		{
			if($nroCodigo != '')
			{
				$rsRegistro = $this->getRow(['pta_taa_codigo' => $nroCodigo]);

				if($rsRegistro)
				{
					return TRUE;
				}
			}

			return FALSE;
		}
	}