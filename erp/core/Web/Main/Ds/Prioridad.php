<?php
	
	class Main_Ds_Prioridad extends Fw_Ds_Ds
	{
		private $tableName = TBL_PRIORIDAD;

		function __construct()
		{
			$this->table = $this->tableName;
		}
	}