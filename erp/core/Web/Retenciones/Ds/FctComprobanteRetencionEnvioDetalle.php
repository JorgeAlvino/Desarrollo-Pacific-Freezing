<?php
	
	//Entidad de DB:Webapp Table:ws_fct_comprobante_retencion_envio_detalle

	class Retenciones_Ds_FctComprobanteRetencionEnvioDetalle extends Fw_Ds_Ds
	{
		private $tableName = TBL_FCT_COMPROBANTE_RETENCION_ENVIO_DETALLE;

		function __construct()
		{
			$this->table = $this->tableName;
		}

		public function getListaDetalle($idRetencionEnvio = '')
		{
			if($idRetencionEnvio != '')
			{
				$sql = new Fw_Ds_Select();

				$sql->from(['ev' => TBL_FCT_COMPROBANTE_RETENCION_ENVIO_DETALLE])
						->joinLeft(['cr' => TBL_FCT_COMPROBANTE_RETENCION], 'ev.cnd_cre_id = cr.cre_id')
						->joinLeft(['cd' => TBL_FCT_COMPROBANTE_RETENCION_DETALLE], 'ev.cnd_crd_id = cd.crd_id')
						->where('ev.cnd_eliminado = ?', 0)
						->where('cr.cre_eliminado = ?', 0)
						->where('cd.crd_eliminado = ?', 0)
						->where('ev.cnd_crn_id = ?', $idRetencionEnvio);

				$sql->prepare();
				//echo $sql->query();
				return $sql->fetchAll();
			}

			return FALSE;
		}
	}