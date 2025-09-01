<?php
	
	//Entidad de DB:Webapp Table:ws_servicio_detalle

	class Pedidos_Ds_ServicioDetalle extends Fw_Ds_Ds
	{
		private $tableName = 'ws_servicio_detalle';

		function __construct()
		{
			$this->table = $this->tableName;
		}
		/*
		public function getServicioItems($idServicio = '')
		{
			if($idServicio != '')
			{
				$sql = new Fw_Ds_Select();

				$sql->select()
						->from(['sd' => $this->tableName])
						->joinLeft(['cc' => TBL_EMPRESA_CENTRO_COSTO], 'sd.sed_ecc_id = cc.ecc_id', ['ecc_id', 'ecc_codigo', 'ecc_descripcion'])
						->joinLeft(['tm' => TBL_FCT_TIPO_MONEDA], 'sd.sed_tim_id = tm.tim_id', ['tim_id', 'tim_descripcion'])
						->where('sed_ser_id = :servicio', ['servicio' => $idServicio], true)
						->where('sed_eliminado = :eliminado', ['eliminado' => 0], true);

				$sql->prepare();

				return $sql->fetchAll();
			}

			return [];
		}
		*/
		public function getServicioItems($idServicio = '')
		{
			if($idServicio != '')
			{
				$sql = new Fw_Ds_Select();

				$sql->select()
						->from(array('sd' => $this->tableName), array('sed_id', 'sed_itm_nombre', 'sed_itm_precio' => 'IFNULL(sed_itm_precio, "---")', 'sed_comentario'))
						->joinLeft(array('ts' => TBL_SERVICIO_TIPO), 'sd.sed_set_id = ts.set_id', array('set_nombre'))
						->joinLeft(array('cc' => TBL_EMPRESA_CENTRO_COSTO), 'sd.sed_ecc_id = cc.ecc_id', array('ecc_id', 'ecc_codigo', 'ecc_descripcion', 'centrocosto' => 'CONCAT(ecc_codigo," - ",ecc_descripcion)'))
						->joinLeft(array('tm' => TBL_FCT_TIPO_MONEDA), 'sd.sed_tim_id = tm.tim_id', array('tim_id', 'tim_descripcion' => 'IFNULL(tim_descripcion, "---")'))
						->where('sed_ser_id = :servicio', ['servicio' => $idServicio], true)
						->where('sed_eliminado = :eliminado', ['eliminado' => 0], true);

				$sql->prepare();

				return $sql->fetchAll();
			}

			return [];
		}
	}