<?php
	
	//Entidad de DB:Webapp Table:ws_dcn_tipo_documento

	class Documentos_Ds_DcnTipoDocumento extends Fw_Ds_Ds
	{
		private $tableName = TBL_DCN_TIPO_DOCUMENTO;

		function __construct()
		{
			$this->table = $this->tableName;
		}
		
		public function getAllExcept($idClaseDocumento, $idExcepcion, $orderby)
		{
			if($idClaseDocumento != '' && $idExcepcion != '' && $orderby != '')
			{
				$sql = new Fw_Ds_Select;

				$sql->select()
						->from(array('td' => TBL_DCN_TIPO_DOCUMENTO), array('tdo_id', 'tdo_nombre', 'tdo_estado'))
						->where('td.tdo_cdo_id = :idclasedocumento', array('idclasedocumento' => $idClaseDocumento), TRUE)
						->where('td.tdo_id <> :idtipodocumento', array('idtipodocumento' => $idExcepcion), TRUE)
						->where('td.tdo_estado = :estado', array('estado' => 1), TRUE); // Activo
						
				$sql->order($orderby);

				$sql->prepare();

				$recorSet = $sql->fetchAll();

				return $recorSet;
			}

			return 0;
		}

		public function getAllMatching($idClaseDocumento, $coincidencia, $orderby)
		{
			if($idClaseDocumento != '' && $coincidencia != '' && $orderby != '')
			{
				$sql = new Fw_Ds_Select;

				$sql->select()
						->from(array('td' => TBL_DCN_TIPO_DOCUMENTO), array('tdo_id', 'tdo_nombre', 'tdo_estado'))
						->where('td.tdo_cdo_id = :idclasedocumento', array('idclasedocumento' => $idClaseDocumento), TRUE)
						->where('td.tdo_nombre LIKE :coincidencia', array('coincidencia' => '%'.$coincidencia.'%'), TRUE)
						->where('td.tdo_estado = :estado', array('estado' => 1), TRUE); // Activo
						
				$sql->order($orderby);

				$sql->prepare();

				$recorSet = $sql->fetchAll();

				return $recorSet;
			}

			return 0;
		}
	}