<?php
	
	//Entidad de DB:Webapp Table: ws_dcn_tipo_motivo

	class Documentos_Ds_DcnCuenta extends Fw_Ds_Ds
	{
		private $tableName = 'ws_cuenta';

		function __construct()
		{
			$this->table = $this->tableName;
		}

		public function Listado($datos, $q){

			$listaCampos = [
				'cnt_descripcion' => 'CONCAT(_dc.cnt_descripcion, "", _dc.cnt_codigo)'
			];
			
			$sql = new Fw_Ds_Select();
			
			$sql->select()
				->from(['_dc' => $this->tableName], ['cnt_id', 'cnt_emp_id', 'cnt_codigo', 'cnt_descripcion' => 'CONCAT_WS(" - ", _dc.cnt_codigo, _dc.cnt_descripcion)'])
				->where('_dc.cnt_emp_id = :empresa', ['empresa' => $_SESSION[FE_USER_SESSION]['__persona_empresa_entorno_trabajo']['emp_id']], true);
			
			return $this->params('_dc.cnt_id asc', $sql , json_decode($datos['params']) , $listaCampos);

		}
	}