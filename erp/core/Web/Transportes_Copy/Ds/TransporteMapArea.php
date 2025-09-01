<?php

	class Transportes_Ds_TransporteMapArea extends Fw_Ds_Ds
	{
		private $tableName = TBL_TRANSPORTE_MAP_AREA;
		
		function __construct()
		{
			$this->table = $this->tableName;
		}
		
	}