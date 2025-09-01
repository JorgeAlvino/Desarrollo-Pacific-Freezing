<?php

//Entidad de DB:Webapp Table:ws_dcn_remitente_cuenta

class Documentos_Ds_DcnRemitenteCuenta extends Fw_Ds_Ds
{
	private $tableName = TBL_DCN_REMITENTE_CUENTA;

	function __construct()
	{
		$this->table = $this->tableName;
	}

	public function getCuentasPorRuc($ruc = '')
	{
		if ($ruc != '') {
			$sql = new Fw_Ds_Select();

			$sql->select()
				->from(array('rc' => $this->tableName))
				->joinLeft(array('ef' => TBL_ENTIDAD_FINANCIERA), 'rc.drc_efi_id = ef.efi_id')
				->joinLeft(array('ti' => TBL_FCT_TIPO_MONEDA), 'rc.drc_tim_id = ti.tim_id')
				->joinLeft(array('cu' => TBL_TIPO_CUENTA), 'rc.drc_tcu_id = cu.tcu_id')
				->where('rc.drc_ws_ruc = :ruc', array('ruc' => $ruc), TRUE)
				->where('rc.drc_eliminado = :eliminado', ['eliminado' => 0], TRUE);

			$sql->prepare();
			$rsCuentas = $sql->fetchAll();

			return $rsCuentas;
		}

		return FALSE;
	}

	public function getCuentasPorMoneda($tipoMoneda = '')
	{
		if ($tipoMoneda != '') {
			$sql = new Fw_Ds_Select();

			$sql->select()
				->from(array('rc' => $this->tableName))
				->joinLeft(array('ef' => TBL_ENTIDAD_FINANCIERA), 'rc.drc_efi_id = ef.efi_id')
				->joinLeft(array('ti' => TBL_FCT_TIPO_MONEDA), 'rc.drc_tim_id = ti.tim_id')
				->joinLeft(array('cu' => TBL_TIPO_CUENTA), 'rc.drc_tcu_id = cu.tcu_id')
				->where('rc.drc_ws_ruc = :ruc', array('ruc' => ' '), TRUE)
				->where('rc.drc_tim_id = :tipomoneda', array('tipomoneda' => $tipoMoneda), TRUE)
				->where('rc.drc_eliminado = :eliminado', ['eliminado' => 0], TRUE);

			$sql->prepare();
			$rsCuentas = $sql->fetchAll();

			return $rsCuentas;
		}

		return FALSE;
	}

	public function getCuentaDefectoSolesPorRuc($ruc = '')
	{
		if ($ruc != '') {
			$sql = new Fw_Ds_Select();

			$sql->select()
				->from(array('rc' => $this->tableName), array('cuentas' => 'COUNT(rc.drc_id)', 'drc_id'))
				->where('rc.drc_por_defecto = :pordefecto', array('pordefecto' => 1), TRUE)
				->where('rc.drc_tim_id = :moneda', array('moneda' => 1), TRUE)
				->where('rc.drc_ws_ruc = :ruc', array('ruc' => $ruc), TRUE)
				->where('rc.drc_eliminado = :eliminado', ['eliminado' => 0], TRUE);

			$sql->prepare();
			$recorSet = $sql->fetchRow();

			return $recorSet;
		}

		return FALSE;
	}

	public function getCuentaDefectoDolaresPorRuc($ruc = '')
	{
		if ($ruc != '') {
			$sql = new Fw_Ds_Select();

			$sql->select()
				->from(array('rc' => $this->tableName), array('cuentas' => 'COUNT(rc.drc_id)', 'drc_id'))
				->where('rc.drc_por_defecto = :pordefecto', array('pordefecto' => 1), TRUE)
				->where('rc.drc_tim_id = :moneda', array('moneda' => 2), TRUE)
				->where('rc.drc_ws_ruc = :ruc', array('ruc' => $ruc), TRUE)
				->where('rc.drc_eliminado = :eliminado', ['eliminado' => 0], TRUE);

			$sql->prepare();
			$recorSet = $sql->fetchRow();

			return $recorSet;
		}

		return FALSE;
	}

	public function getCuentasBancarias($params = '', $esReporte = false)
	{
		$listaCampos =	[
			'id_cuenta'			=> 'rc.drc_id',
			'proveedor_ruc'		=> 'rc.drc_ws_ruc',
			'numero_cuenta'		=> 'rc.drc_numero_cuenta',
			'cci'				=> 'rc.drc_codigo_cuenta_interbancaria',
			'moneda'			=> 'rc.drc_tim_id',
			'tipo_cuenta'		=> 'rc.drc_tcu_id',
			'banco'				=> 'rc.drc_efi_id'
		];

		$listaOperadores = [
			'eq'				=> ['expr' => '%s = :%s', 				'val' => '%s'],
			'neq'				=> ['expr' => '%s != :%s',				'val' => '%s'],
			'isnull' 			=> ['expr' =>	'%s IS NULL', 			'val' => '%s'],
			'isnotnull' 		=> ['expr' =>	'%s IS NOT NULL', 		'val' => '%s'],
			'lt' 				=> ['expr' =>	'%s < :%s', 			'val' => '%s'],
			'lte' 				=> ['expr' =>	'%s <= :%s', 			'val' => '%s'],
			'gt' 				=> ['expr' =>	'%s > :%s', 			'val' => '%s'],
			'gte' 				=> ['expr' =>	'%s >= :%s', 			'val' => '%s'],
			'startswith' 		=> ['expr' =>	'%s LIKE :%s', 			'val' => '%s%%'],
			'endswith' 			=> ['expr' =>	'%s LIKE :%s', 			'val' => '%%%s'],
			'contains' 			=> ['expr' =>	'%s LIKE :%s', 			'val' => '%%%s%%'],
			'doesnotcontain'	=> ['expr' =>	'%s NOT LIKE :%s', 		'val' => '%%%s%%'],
			'isempty' 			=> ['expr' =>	'TRIM(%s) IS NULL', 	'val' => ''],
			'isnotempty' 		=> ['expr' =>	'TRIM(%s) IS NOT NULL', 'val' => '']
		];

		$sql = new Fw_Ds_Select();

		$sql->select()
			->from(array('rc' => $this->tableName))
			->joinLeft(array('cu' => TBL_TIPO_CUENTA), 'rc.drc_tcu_id = cu.tcu_id')
			->joinLeft(array('ef' => TBL_ENTIDAD_FINANCIERA), 'rc.drc_efi_id = ef.efi_id')
			->joinLeft(array('tm' => TBL_FCT_TIPO_MONEDA), 'rc.drc_tim_id = tm.tim_id')
			->where('rc.drc_eliminado = :eliminado', array('eliminado' => 0), TRUE);

		$order = 'rc.drc_id DESC';

		if ($params != '' && is_array($params)) // Para aplicación de filtros y órdenes según envío del kendo
		{
			if (is_object($params[0]->filter)) {
				if (count($params[0]->filter->filters) <= 2) {
					$where = [];
					$valWhere = [];

					foreach ($params[0]->filter->filters as $key => $filter) {
						if (count($filter->filters) == 2) {
							$iWhere = [];
							$iValWhere = [];

							foreach ($filter->filters as $iKey => $iFilter) {
								if ($iFilter->field == 'f_registro') // Excepción para campo del tipo fecha
								{
									if ($iFilter->value != '') {
										$fechaFiltro = new DateTime($iFilter->value);
										$iValFilter = $fechaFiltro->format('Y-m-d');
									} else {
										$iValFilter = $iFilter->value;
									}
								} else {
									$iValFilter = $iFilter->value;
								}

								$iWhere[] = sprintf($listaOperadores[$iFilter->operator]['expr'], $listaCampos[$iFilter->field], $iFilter->field . $iKey);
								$iValWhere[$iFilter->field . $iKey] = sprintf($listaOperadores[$iFilter->operator]['val'], $iValFilter);
							}

							$iExpWhere = implode(' ' . $filter->logic . ' ', $iWhere);

							$sql->where($iExpWhere, $iValWhere, TRUE);
						} else {
							if ($filter->field == 'f_registro') // Excepción para campo del tipo fecha
							{
								if ($filter->value != '') {
									$fechaFiltro = new DateTime($filter->value);
									$valFilter = $fechaFiltro->format('Y-m-d');
								} else {
									$valFilter = $filter->value;
								}
							} else {
								$valFilter = $filter->value;
							}

							$where[] = sprintf($listaOperadores[$filter->operator]['expr'], $listaCampos[$filter->field], $filter->field . $key);
							$valWhere[$filter->field . $key] = sprintf($listaOperadores[$filter->operator]['val'], $valFilter);
						}
					}

					$expWhere = implode(' ' . $params[0]->filter->logic . ' ', $where);
					$sql->where($expWhere, $valWhere, TRUE);
				} else {
					$where = [];
					$valWhere = [];

					foreach ($params[0]->filter->filters as $key => $filter) {
						if (count($filter->filters) == 2) {
							$iWhere = [];
							$iValWhere = [];

							foreach ($filter->filters as $iKey => $iFilter) {
								if ($iFilter->field == 'f_registro') // Excepción para campo del tipo fecha
								{
									if ($iFilter->value != '') {
										$fechaFiltro = new DateTime($iFilter->value);
										$iValFilter = $fechaFiltro->format('Y-m-d');
									} else {
										$iValFilter = $iFilter->value;
									}
								} else {
									$iValFilter = $iFilter->value;
								}

								$iWhere[] = sprintf($listaOperadores[$iFilter->operator]['expr'], $listaCampos[$iFilter->field], $iFilter->field . $iKey);
								$iValWhere[$iFilter->field . $iKey] = sprintf($listaOperadores[$iFilter->operator]['val'], $iValFilter);
							}
							$iExpWhere = implode(' ' . $filter->logic . ' ', $iWhere);
							$sql->where($iExpWhere, $iValWhere, TRUE);
						} else {
							if ($filter->field == 'f_registro') // Excepción para campo del tipo fecha
							{
								if ($filter->value != '') {
									$fechaFiltro = new DateTime($filter->value);
									$valFilter = $fechaFiltro->format('Y-m-d');
								} else {
									$valFilter = $filter->value;
								}
							} else {
								$valFilter = $filter->value;
							}

							$where[] = sprintf($listaOperadores[$filter->operator]['expr'], $listaCampos[$filter->field], $filter->field . $key);
							$valWhere[$filter->field . $key] = sprintf($listaOperadores[$filter->operator]['val'], $valFilter);
						}
					}

					$expWhere = implode(' ' . $params[0]->filter->logic . ' ', $where);

					$sql->where($expWhere, $valWhere, TRUE);
				}
			}

			if (is_array($params[0]->sort)) {
				$orders = [];

				foreach ($params[0]->sort as $sort) {
					$orders[] = $listaCampos[$sort->field] . ' ' . $sort->dir;
				}

				if (count($orders) > 0) {
					$sql->order(implode(', ', $orders));
				} else {
					$sql->order($order);
				}
			} else {
				$sql->order($order);
			}
		} else {
			$sql->order($order);
		}

		$sql->prepare();

		$TotalRegistros = count($sql->fetchAll());

		if (!$esReporte) {
			if ($params != '' && is_array($params)) {
				if (is_object($params[0])) {
					$sql->limit($params[0]->skip, $params[0]->pageSize);
				}
			}
		}

		$sql->prepare();

		return ['rs' => $sql->fetchAll(), 'total' => $TotalRegistros];
	}
	/*
	public function getCuentaDefectoPorRucMoneda($ruc = '', $moneda = '')
	{
		if($ruc != '' && $moneda != '')
		{
			$sql = new Fw_Ds_Select();

			$sql->select()
					->from(array('rc' => $this->tableName), array('cuentas' => 'COUNT(rc.drc_id)'))
					->where('rc.drc_por_defecto = :pordefecto', array('pordefecto' => 1), TRUE)
					->where('rc.drc_tim_id = :moneda', array('moneda' => $moneda), TRUE)
					->where('rc.drc_ws_ruc = :ruc', array('ruc' => $ruc), TRUE)
					->where('rc.drc_eliminado = :eliminado',['eliminado' => 0], TRUE);

			$sql->prepare();
			$recorSet = $sql->fetchRow();

			return $recorSet;
		}

		return FALSE;
	}
	*/
}
