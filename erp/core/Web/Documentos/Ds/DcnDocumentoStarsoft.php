<?php

	class Documentos_Ds_DcnDocumentoStarsoft extends Fw_Ds_Ds
	{
		private $tableName = TBL_DCN_DOCUMENTO_STARSOFT;
        private $tableId = 'doc_star_id';
		private $tableEstado = 'doc_star_estado';

        public function getTable() {
			return ['name' => $this->tableName, 'id' => $this->tableId, 'estado' => $this->tableEstado];
		}

		function __construct()
		{
			$this->table = $this->tableName;
		}

        public function Listado($datos, $q){

			$listaCampos = [];
			
			$sql = new Fw_Ds_Select();
			
			$sql->select()
				->from(['_ds' => $this->tableName])
				->joinLeft(['_prs' => TBL_PERSONA], '_prs.prs_id = _ds.doc_star__prs_id', ['prs_nombres', 'prs_apellido_paterno'])
				->joinLeft(['_emp' => TBL_EMPRESA], '_emp.emp_id = _ds.doc_star__emp_id', ['emp_nombre'])
				->joinLeft(['_loc' => TBL_LOCALIDAD], '_loc.loc_id = _ds.doc_star__loc_id', ['loc_nombre'])
				->where('_ds.doc_star_estado != :eliminado', ['eliminado' => 'Eliminado'], true)
				->where('_ds.doc_star__prs_id = :prs_id', ['prs_id' => $_SESSION[FE_USER_SESSION]['__persona']['prs_id']], true)
				->where('_ds.doc_star__emp_id = :emp_id', ['emp_id' => $_SESSION[FE_USER_SESSION]['__persona_empresa_entorno_trabajo']['emp_id']], true)
				->where('_ds.doc_star__loc_id = :loc_id', ['loc_id' => $_SESSION[FE_USER_SESSION]['__persona_empresa_organizacion_entorno_trabajo']['emo_loc_id']], true);

			if($q){

				$sql->where('_ds.doc_star_nombre like "%'. $q .'%"', [], false);

			}
			
			return $this->params('_ds.doc_star_id desc', $sql , json_decode($datos['params']) , $listaCampos);

		}

	}