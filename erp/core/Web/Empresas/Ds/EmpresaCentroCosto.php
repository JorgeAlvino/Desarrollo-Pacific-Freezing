<?php
	
	//Entidad de DB:Webapp Table:ws_empresa_area

	class Empresas_Ds_EmpresaCentroCosto extends Fw_Ds_Ds
	{
		private $tableName = TBL_EMPRESA_CENTRO_COSTO;
		private $tableId = 'ecc_id';
		private $tableEstado = 'ecc_estado';

        public function getTable() {
			return ['name' => $this->tableName, 'id' => $this->tableId, 'estado' => $this->tableEstado];
		}

		function __construct()
		{
			$this->table = $this->tableName;
		}

		public function Listado($datos, $q){

			$listaCampos = [
				'ecc_descripcion' => 'CONCAT(_ecc.ecc_descripcion, "", _ecc.ecc_codigo)'
			];
			
			$sql = new Fw_Ds_Select();
			
			$sql->select()
				->from(['_ecc' => $this->tableName], ['ecc_codigo', 'ecc_descripcion' => 'CONCAT_WS(" - ", _ecc.ecc_codigo, _ecc.ecc_descripcion)', 'ecc_id'])
				->where('_ecc.ecc_emp_id = :emp_id', ['emp_id' => $_SESSION[FE_USER_SESSION]['__persona_empresa_entorno_trabajo']['emp_id']], true)
				->where('_ecc.ecc_estado = :activo', ['activo' => 1], true)
				->where('_ecc.ecc_nivel = :nivel', ['nivel' => 3], true);
			
			return $this->params('_ecc.ecc_id desc', $sql , json_decode($datos['params']) , $listaCampos);

		}

		public function getListaCentroCostos($valor = '', $idEmpresa = '', $idEmpresaOrganizacion = '')
		{
			$sql = new Fw_Ds_Select();

			$sql->select()
				  ->from(array('cc' => $this->tableName),array('ecc_id', 'ecc_codigo', 'ecc_descripcion'))
				  ->where('ecc_nivel = :nivel', array('nivel' => 3), TRUE);

			if($valor != '')
			{
				$sql->where("CONCAT_WS(' ', ecc_codigo,ecc_descripcion) LIKE :valor", array('valor' => '%'.$valor.'%'), TRUE);
			}

			if($idEmpresa == '')
			{
				$idEmpresa = $_SESSION[FE_USER_SESSION]['__persona_empresa_entorno_trabajo']['emp_id'];
			}

			if($idEmpresa != '')
			{
				$sql->where('ecc_emp_id = :emp_id', array('emp_id' => (int)$idEmpresa), TRUE);
				
				//echo $sql->query();
				$sql->prepare();
				
				$rsCentroCostos = $sql->fetchAll();

				$rsFormated = array();
				
				if($rsCentroCostos !== FALSE)
				{
					foreach($rsCentroCostos as $item)
					{
						$rsFormated[] = array('id' => $item['ecc_id'],
																	'codigo' => $item['ecc_codigo'],
																	'codigo_nombre' => $item['ecc_codigo'].' - '.ucwords(mb_strtolower($item['ecc_descripcion'])),
																	'nombre' => ucwords(mb_strtolower($item['ecc_descripcion']))
																	);
					}

					return $rsFormated;
				}
			}

			return array();
		}

		public function getCentroCostoId($idCentroCosto = '', $idEmpresa = '')
		{
			$rsFormated = FALSE;

			if($idCentroCosto != '')
			{
				$rsCentroCosto = $this->getRow(array('ecc_id' => $idCentroCosto));

				if($rsCentroCosto !== FALSE)
				{
					$rsFormated = array('id' => $rsCentroCosto['ecc_id'],
															'codigo' => $rsCentroCosto['ecc_codigo'],
															'descripcion' => ucwords(mb_strtolower($rsCentroCosto['ecc_descripcion'])));
				}
			}

			return $rsFormated;
		}

	}