<?php
	
	//Entidad de DB:Webapp Table:ws_pedido_detalle_adicional

	class Pedidos_Ds_PedidoDetalleAdicional extends Fw_Ds_Ds
	{
		private $tableName = 'ws_pedido_detalle_adicional';

		function __construct()
		{
			$this->table = $this->tableName;
		}

		public function existeAdicional($idPedidoDetalle)
		{
			if($idPedidoDetalle != '')
			{
				$sql = new Fw_Ds_Select();

				$sql->select()
						->from(array('dd' => TBL_PEDIDO_DETALLE_ADICIONAL), array('total' => 'COUNT(pda_id)'))
						->where('pda_pdd_id = ?', $idPedidoDetalle)
						->group('pda_pdd_id');

				$sql->prepare();

				$rsTotal = $sql->fetchRow();

				return $rsTotal;
			}
		}
	}