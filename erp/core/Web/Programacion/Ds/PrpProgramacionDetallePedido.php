<?php
	
	//Entidad de DB:Webapp Table:ws_prp_programacion_detalle_ws_pedido

	class Programacion_Ds_PrpProgramacionDetallePedido extends Fw_Ds_Ds
	{
		private $tableName = 'ws_prp_programacion_detalle_ws_pedido';

		function __construct()
		{
			$this->table = $this->tableName;
		}
	}