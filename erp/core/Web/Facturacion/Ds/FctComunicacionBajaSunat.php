<?php
	
	//Entidad de DB:Webapp Table:ws_fct_comunicacion_baja_sunat

	class Facturacion_Ds_FctComunicacionBajaSunat extends Fw_Ds_Ds
	{
		private $tableName = TBL_FCT_COMUNICACION_BAJA_SUNAT;

		function __construct()
		{
			$this->table = $this->tableName;
		}

		public function getCorrelativo($idEmpresa = '', $fecha = '')
		{
			if($idEmpresa != '' && $fecha != '')
			{

				$sql = new Fw_Ds_Select();

				$sql->select()
						->from(['cb' => $this->tableName], ['actual' =>'MAX(cnb_correlativo)'])
						->where("cnb_correlativo IS NOT NULL OR cnb_correlativo != ''", [], FALSE)
						->where('cnb_emp_id = :emp_id', ['emp_id' => $idEmpresa], TRUE)
						->where('cnb_fecha_emision = :fecha', ['fecha' => $fecha], TRUE);

				$sql->prepare();
				//echo $sql->query();
				//var_dump($sql->debug());
				$rsRecord = $sql->fetchRow();

				if($rsRecord['actual'] !== NULL)
				{
					return $rsRecord['actual'];
				}
				else
				{
					return 0;
				}
			}

			return FALSE;
		}
	}