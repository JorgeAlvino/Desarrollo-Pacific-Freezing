<?php
	
	//Entidad de DB:Webapp Table:ws_pedido_devolucion_detalle_archivo

	class Pedidos_Ds_PedidoDevolucionArchivo extends Fw_Ds_Ds
	{
		private $tableName = 'ws_pedido_devolucion_archivo';

		function __construct()
		{
			$this->table = $this->tableName;
		}

	}