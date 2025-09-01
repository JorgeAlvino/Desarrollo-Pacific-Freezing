<?php
	
	//Entidad de DB:Webapp Table:ws_pedido_solicitud

	class Pedidos_Ds_PedidoSolicitud extends Fw_Ds_Ds
	{
		private $tableName = TBL_PEDIDO_SOLICITUD;

		function __construct()
		{
			$this->table = $this->tableName;
		}

		public function getCorrelativo($idEmpresa)
		{
			if($idEmpresa != '')
			{
				$sql = new Fw_Ds_Select();

				$tblPeriodo = new Main_Ds_Periodo();

				$rsPeriodo = $tblPeriodo->getPeriodoActual();

				$sql->select()
						->from(array('ps' => TBL_PEDIDO_SOLICITUD), array('actual'=>'MAX(pes_correlativo)'))					
						->where('pes_periodo = ?', $rsPeriodo['prd_periodo'])
						->where('pes_emp_id_destino = ?', $idEmpresa);
						
				$sql->prepare();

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

		public function getPedidoSolicitud($idPedidoSolicitud)
		{
			if($idPedidoSolicitud != '')
			{
				$sql = new Fw_Ds_Select();

				$sql->select()
						->from(array('ps' => TBL_PEDIDO_SOLICITUD))
						->joinInner(array('p' => TBL_PEDIDO), 'ps.pes_ped_id = p.ped_id')
						->where('ps.pes_id = ?', $idPedidoSolicitud);

				$sql->prepare();

				return $sql->fetchRow();
			}

			return FALSE;
		}
	}