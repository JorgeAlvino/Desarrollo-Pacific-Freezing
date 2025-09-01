<?php
	
	//Entidad de DB:Webapp Table:ws_servicio_tipo

	class Pedidos_Ds_ServicioTipo extends Fw_Ds_Ds
	{
		private $tableName = 'ws_servicio_tipo';

		function __construct()
		{
			$this->table = $this->tableName;
		}
	}