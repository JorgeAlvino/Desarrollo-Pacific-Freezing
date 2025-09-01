<?php
	
	//Entidad de DB:Webapp Table:ws_pedido_aprobacion

	class Pedidos_Ds_PedidoAprobacion extends Fw_Ds_Ds
	{
		private $tableName = 'ws_pedido_aprobacion';

		function __construct()
		{
			$this->table = $this->tableName;
		}
	}