<?php
	
	//Entidad de DB:Webapp Table:ws_servicio_accion

	class Pedidos_Ds_ServicioAccion extends Fw_Ds_Ds
	{
		private $tableName = 'ws_servicio_accion';

		function __construct()
		{
			$this->table = $this->tableName;
		}
	}