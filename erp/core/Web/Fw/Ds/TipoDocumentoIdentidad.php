<?php
	
	//Entidad de DB:Webapp Table:ws_tipo_documento_itentidad

	class Fw_Ds_TipoDocumentoIdentidad extends Fw_Ds_Ds
	{
		private $tableName = 'ws_tipo_documento_identidad';

		function __construct()
		{
			$this->table = $this->tableName;
		}

		public function getToKeyValAll()
		{
			$rsTipoDocumentoIdentidad = $this->getAll();

			if($rsTipoDocumentoIdentidad !== FALSE)
			{
				foreach($rsTipoDocumentoIdentidad as $item)
				{
					$arrayKeyVal[$item['tdi']] = $item['tdi_nombre'];
				}

				return $arrayKeyVal;
			}

			return array();

		}

		public function getLista()
		{
			$rsLista = $this->getAll(['tdi_estado' => 1]);

			$rsFormated = array();

			if($rsLista !== FALSE)
			{
				foreach($rsLista as $item)
				{
					$rsFormated[] = array('id' => $item['tdi_id'], 'nombre' => ucwords(mb_strtolower($item['tdi_nombre'])));
				}
			}

			return $rsFormated;
		}
	}