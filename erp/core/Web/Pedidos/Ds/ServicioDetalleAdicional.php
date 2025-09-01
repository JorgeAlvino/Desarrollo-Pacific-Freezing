<?php
	
	//Entidad de DB:Webapp Table:ws_servicio_detalle_adicional

	class Pedidos_Ds_ServicioDetalleAdicional extends Fw_Ds_Ds
	{
		private $tableName = 'ws_servicio_detalle_adicional';

		function __construct()
		{
			$this->table = $this->tableName;
		}

		public function existeAdicional($idServicioDetalle = '')
		{
			if($idServicioDetalle != '')
			{
				$sql = new Fw_Ds_Select();

				$sql->select()
						->from(array('dd' => TBL_SERVICIO_DETALLE_ADICIONAL), array('total' => 'COUNT(sda_id)'))
						->where('sda_sed_id = ?', $idServicioDetalle)
						->group('sda_sed_id');

				$sql->prepare();

				$rsTotal = $sql->fetchRow();

				return $rsTotal;
			}
		}
	}