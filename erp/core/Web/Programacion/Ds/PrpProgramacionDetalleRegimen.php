<?php
	
	//Entidad de DB:Webapp Table:ws_prp_programacion_detalle_regimen

	class Programacion_Ds_PrpProgramacionDetalleRegimen extends Fw_Ds_Ds
	{
		private $tableName = TBL_PRP_PROGRAMACION_DETALLE_REGIMEN;

		function __construct()
		{
			$this->table = $this->tableName;
		}

		public function mantenimientoRegimen($datosArray = [], $idProgramacionItem = '')
		{
			if(is_array($datosArray) && $idProgramacionItem != '')
			{
				$rsPrpProgramacionItemRegimen = $this->getRow(['pdr_pgd_id' => $idProgramacionItem]);

				if($rsPrpProgramacionItemRegimen !== FALSE)
				{
					$this->update($datosArray, ['conditions' => 'pdr_id = ?', 'bind' => [$rsPrpProgramacionItemRegimen['pdr_id']]]);
				}
				else
				{
					$this->insert($datosArray);
				}

				return TRUE;
			}

			return FALSE;
		}
	}