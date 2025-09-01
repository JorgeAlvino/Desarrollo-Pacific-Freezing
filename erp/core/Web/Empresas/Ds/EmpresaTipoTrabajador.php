<?php

//Entidad de DB:Webapp Table:ws_empresa_tipo_trabajador

class Empresas_Ds_EmpresaTipoTrabajador extends Fw_Ds_Ds
{
	private $tableName = TBL_EMPRESA_TIPO_TRABAJADOR;

	function __construct()
	{
		$this->table = $this->tableName;
	}

	public function getListaFormat()
	{
		$rsListaTipoTrabajadores = $this->getAll();

		$rsListaFormat = array();

		if ($rsListaTipoTrabajadores !== FALSE) {
			foreach ($rsListaTipoTrabajadores as $itemTipoTrabajador) {
				$rsListaFormat[] = array(
					'id' => $itemTipoTrabajador['etr_id'],
					'nombre' => ucwords(mb_strtolower($itemTipoTrabajador['etr_descripcion']))
				);
			}
		}

		return $rsListaFormat;
	}
	
	public function getIdTipoTrabajadorObrero()
	{
		$sql = new Fw_Ds_Select();

		$sql->select()
			->from(['etp' => $this->tableName], ['ids' => 'group_concat(etp.etr_id)'])
			//->where('etp.etr_codigo = :codigo', ['codigo' => 20], true)
			->where('etp.etr_descripcion like :descripcion', ['descripcion' => '%obrero%'], true)
			//->where('etp.etr_estado = :estado', ['estado' => 1], true);
		;

		$sql->group('etr_codigo');

		$sql->prepare();

		$array1 = explode(',', $sql->fetchRow()['ids']);

		$sql = new Fw_Ds_Select();

		$sql->select()
			->from(['etp' => $this->tableName], ['ids' => 'group_concat(etp.etr_id)'])
			->where('etp.etr_codigo in (64, 76)', [], false)
			//->where('etp.etr_emp_id = :farms', ['farms' => 43], true)
			//->where('etp.etr_estado = :estado', ['estado' => 1], true);
		;

		$sql->group('etr_emp_id');

		$sql->prepare();

		$array2 = explode(',', $sql->fetchRow()['ids']);

		return [2, 19, 39, 57, 67, 85, 95, 113, 122, 140, 150, /*151, 168,*/ 177, 179];


		//return array_merge($array1, $array2);
	}
}
