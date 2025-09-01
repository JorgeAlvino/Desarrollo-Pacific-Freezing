<?php
	
	//Entidad de DB:Webapp Table:ws_sol_solicitud_efectivo_detalle

	class Solicitudes_Ds_SolSolicitudEfectivoDetalle extends Fw_Ds_Ds
	{
		private $tableName = 'ws_sol_solicitud_efectivo_detalle';

		function __construct()
		{
			$this->table = $this->tableName;
		}

		public function getSolicitudEfectivoItems($idSolicitudEfectivo = '')
		{
			if($idSolicitudEfectivo != '')
			{
				$sql = new Fw_Ds_Select();

				$sql->select()
						->from(array('sd' => $this->tableName), array('sod_id', 'sod_motivo', 'sod_item_precio' => 'IFNULL(sod_item_precio, "---")', 'sod_comentario'))
						->joinLeft(array('cc' => TBL_EMPRESA_CENTRO_COSTO), 'sd.sod_ecc_id = cc.ecc_id', array('ecc_id', 'ecc_codigo', 'ecc_descripcion', 'centro_costo' => 'CONCAT(ecc_codigo," - ",ecc_descripcion)'))
						->joinLeft(array('tm' => TBL_FCT_TIPO_MONEDA), 'sd.sod_tim_id = tm.tim_id', array('tim_id', 'tim_descripcion' => 'IFNULL(tim_descripcion, "---")'))
						->where('sod_sef_id = :solicitud', ['solicitud' => $idSolicitudEfectivo], true)
						->where('sod_eliminado = :eliminado', ['eliminado' => 0], true);

				$sql->prepare();

				return $sql->fetchAll();
			}

			return [];
		}
	}