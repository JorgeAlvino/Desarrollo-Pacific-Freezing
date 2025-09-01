<?php

//Entidad de DB:Webapp Table:ws_helpdesk_incidencia

class Helpdesk_Ds_Incidencia extends Fw_Ds_Ds
{
	private $tableName = 'ws_helpdesk_incidencia';

	function __construct()
	{
		$this->table = $this->tableName;
	}



	public function getListadoIncidenciaOrigen($params = '')
	{
		$listaCampos = [
			'permiso_tipo' => 'pp.pep_tpe_id',
			'incidencia_id' => 'hi.hin_id',
			'fecha_inicio' => 'pp.pep_fecha_inicio',
			'hora_inicio' => 'pp.pep_hora_inicio',
			'fecha_fin' => 'pp.pep_fecha_fin',
			'hora_fin' => 'pp.hora_fin',
			'permiso_estado' => 'pp.pep_estado',
			'f_registro' => 'pp.pep_fecha_registro'
		];

		$listaOperadores = [
			'eq' 							=> ['expr' => '%s = :%s', 						'val' => '%s'],
			'neq' 						=> ['expr' => '%s != :%s',						'val' => '%s'],
			'isnull' 					=> ['expr' =>	'%s IS NULL', 					'val' => '%s'],
			'isnotnull' 			=> ['expr' =>	'%s IS NOT NULL', 			'val' => '%s'],
			'lt' 							=> ['expr' =>	'%s < :%s', 						'val' => '%s'],
			'lte' 						=> ['expr' =>	'%s <= :%s', 						'val' => '%s'],
			'gt' 							=> ['expr' =>	'%s > :%s', 						'val' => '%s'],
			'gte' 						=> ['expr' =>	'%s >= :%s', 						'val' => '%s'],
			'startswith' 			=> ['expr' =>	'%s LIKE :%s', 					'val' => '%s%%'],
			'endswith' 				=> ['expr' =>	'%s LIKE :%s', 					'val' => '%%%s'],
			'contains' 				=> ['expr' =>	'%s LIKE :%s', 						'val' => '%%%s%%'],
			'doesnotcontain'  => ['expr' =>	'%s NOT LIKE :%s', 			'val' => '%%%s%%'],
			'isempty' 				=> ['expr' =>	'TRIM(%s) IS NULL', 		'val' => ''],
			'isnotempty' 			=> ['expr' =>	'TRIM(%s) IS NOT NULL', 'val' => '']
		];

		$sql = new Fw_Ds_Select();

		$sql->select()
			->from(['hi' => $this->tableName])
			->joinLeft(['hc' => TBL_HELPDESK_CATEGORIA], 'hi.hin_hca_id = hc.hca_id')
			->joinLeft(['ht' => TBL_HELPDESK_TIPO_ATENCION], 'hi.hin_hta_id = ht.hta_id')
			->joinLeft(['he' => TBL_HELPDESK_ESTADO], 'hi.hin_estado = he.hes_id')
			//->joinLeft(['lo' => TBL_LOCALIDAD], 'hi.hin_loc_id = lo.loc_id')
			->where('hi.hin_eliminado = :eliminado', ['eliminado' => 0], TRUE)
			->where('hi.hin_usu_id_creador = :idusuario', ['idusuario' => $_SESSION[FE_USER_SESSION]['usu_id']], TRUE);

		$order = 'hi.hin_id DESC';

		if ($params != '' && is_array($params)) //para aplicacion de filtros y ordenes segun envio del kendo
		{
			if (is_object($params[0]->filter)) { //echo count($params[0]->filter->filters);

				if (count($params[0]->filter->filters) <= 2) {
					$where = [];
					$valWhere = [];

					foreach ($params[0]->filter->filters as $key => $filter) {
						if (count($filter->filters) == 2) {
							$iWhere = [];
							$iValWhere = [];

							foreach ($filter->filters as $iKey => $iFilter) {
								if ($iFilter->field == 'f_registro' || $iFilter->field == 'fecha_inicio' || $iFilter->field == 'fecha_fin') // excepcion para campo del tipo fecha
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
							if ($filter->field == 'f_registro' || $filter->field == 'fecha_inicio' || $filter->field == 'fecha_fin') // excepcion para campo del tipo fecha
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
								if ($iFilter->field == 'f_registro' || $iFilter->field == 'fecha_inicio' || $iFilter->field == 'fecha_fin') // excepcion para campo del tipo fecha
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
							//var_dump($iValWhere);
							$sql->where($iExpWhere, $iValWhere, TRUE);
						} else {
							if ($filter->field == 'f_registro' || $filter->field == 'fecha_inicio' || $filter->field == 'fecha_fin') // excepcion para campo del tipo fecha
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

		if ($params != '' && is_array($params)) {
			if (is_object($params[0])) {
				$sql->limit($params[0]->skip, $params[0]->pageSize);
			}
		}

		$sql->prepare();

		return ['rs' => $sql->fetchAll(), 'total' => $TotalRegistros];
	}


	public function getListadoIncidenciaAdministrador($params = '', $esReporte = false)
	{
		$listaCampos = [
			'categoria'		=> 'hi.hin_hca_id',
			'incidencia_id'	=> 'hi.hin_id',
			'tipo'			=> 'hi.hin_hta_id',
			'localidad'		=> 'hi.hin_loc_id',
			'ip'			=> 'hi.hin_ip',
			'descripcion'	=> 'hi.hin_descripcion',
			'estado_format'	=> 'hi.hin_estado',
			'colaborador'	=> "CONCAT_WS(' ', pr.prs_nombres, pr.prs_apellido_paterno, pr.prs_apellido_materno)",
			'f_registro'	=> 'hi.hin_fecha_registro'
		];

		$listaOperadores = [
			'eq'				=> ['expr' => '%s = :%s', 'val' => '%s'],
			'neq'				=> ['expr' => '%s != :%s', 'val' => '%s'],
			'isnull'			=> ['expr' => '%s IS NULL', 'val' => '%s'],
			'isnotnull'			=> ['expr' => '%s IS NOT NULL', 'val' => '%s'],
			'lt'				=> ['expr' => '%s < :%s', 'val' => '%s'],
			'lte'				=> ['expr' => '%s <= :%s', 'val' => '%s'],
			'gt'				=> ['expr' => '%s > :%s', 'val' => '%s'],
			'gte'				=> ['expr' => '%s >= :%s', 'val' => '%s'],
			'startswith'		=> ['expr' => '%s LIKE :%s', 'val' => '%s%%'],
			'endswith'			=> ['expr' => '%s LIKE :%s', 'val' => '%%%s'],
			'contains'			=> ['expr' => '%s LIKE :%s', 'val' => '%%%s%%'],
			'doesnotcontain'	=> ['expr' => '%s NOT LIKE :%s', 'val' => '%%%s%%'],
			'isempty'			=> ['expr' => 'TRIM(%s) IS NULL', 'val' => ''],
			'isnotempty'		=> ['expr' => 'TRIM(%s) IS NOT NULL', 'val' => '']
		];

		$sql = new Fw_Ds_Select();

		$sql->select()
			->from(['hi' => $this->tableName])
			->joinLeft(array('hc' => TBL_HELPDESK_CATEGORIA), 'hi.hin_hca_id = hc.hca_id')
			->joinLeft(array('ht' => TBL_HELPDESK_TIPO_ATENCION), 'hi.hin_hta_id = ht.hta_id')
			->joinLeft(array('he' => TBL_HELPDESK_ESTADO), 'hi.hin_estado = he.hes_id')
			->joinLeft(array('lo' => TBL_LOCALIDAD), 'hi.hin_loc_id = lo.loc_id')
			->joinLeft(array('pr' => TBL_PERSONA), 'hi.hin_prs_id_creador = pr.prs_id', array('prs_id', 'prs_apellido_paterno', 'prs_apellido_materno', 'prs_nombres'))
			->joinLeft(array('pe' => TBL_PERSONA), 'hi.hin_prs_id_asignado = pe.prs_id', array('persona_asignada' => 'CONCAT(pe.prs_nombres," ",pe.prs_apellido_paterno," ",pe.prs_apellido_materno)'))
			->where('hi.hin_eliminado = :eliminado', array('eliminado' => 0), TRUE);

		$order = 'hi.hin_id DESC';

		if ($params != '' && is_array($params)) // Para aplicacion de filtros y ordenes segun envio del kendo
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
							//var_dump($iValWhere);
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

	public function getIncidenciaGeneralCreador($idIncidencia = '')
	{
		if ($idIncidencia != '') {
			//$estados = [1 => 'Enviado', 2 => 'Revisado', 3 => 'Programado', 4 => 'En atención', 5 => 'Solucionado', 5 => 'Cerrado'];

			$sql = new Fw_Ds_Select();

			$sql->select()
				->from(['hi' => $this->tableName])
				->joinLeft(['hc' => TBL_HELPDESK_CATEGORIA], 'hi.hin_hca_id = hc.hca_id')
				->joinLeft(['ht' => TBL_HELPDESK_TIPO_ATENCION], 'hi.hin_hta_id = ht.hta_id')
				->joinLeft(['he' => TBL_HELPDESK_ESTADO], 'hi.hin_estado = he.hes_id')
				->where('hi.hin_eliminado = :eliminado', ['eliminado' => 0], TRUE)
				->where('hi.hin_usu_id_creador = :creador', ['creador' => $_SESSION[FE_USER_SESSION]['usu_id']], TRUE)
				->where('hi.hin_id = :hin_id', ['hin_id' => $idIncidencia], TRUE);

			$sql->prepare();

			$rsIncidencia = $sql->fetchRow();

			if ($rsIncidencia !== FALSE) {
				$fechRegistro = new DateTime($rsIncidencia['hin_fecha_registro'] . ' ' . $rsIncidencia['hin_hora_registro']);

				$rsIncidencia['hin_fecha_registro_format'] = $fechRegistro->format('d/m/Y');
				$rsIncidencia['hin_hora_registro_format'] = $fechRegistro->format('H:i:s');

				$tblIncidenciaAdjunto = new Helpdesk_Ds_IncidenciaAdjunto();

				$rsIncidenciaAdjunto = $tblIncidenciaAdjunto->getRow(['hia_hin_id' => $idIncidencia, 'hia_eliminado' => 0]);

				if ($rsIncidenciaAdjunto !== FALSE) {
					$rsIncidencia['adjunto'] = $rsIncidenciaAdjunto;
				}

				$sql->select()
					->from(['ha' => TBL_HELPDESK_INCIDENCIA_ACCION])
					->joinLeft(['he' => TBL_HELPDESK_ESTADO], 'ha.hia_hes_id = he.hes_id')
					->joinLeft(['ps' => TBL_PERSONA], 'ha.hia_prs_id_creador = ps.prs_id', ['prs_id', 'prs_nombres', 'prs_apellido_paterno', 'prs_apellido_materno', 'prs_doi_numero'])
					->where('ha.hia_hin_id = ?', $idIncidencia)
					->order('ha.hia_fecha_hora DESC');

				$sql->prepare();

				$rsAcciones = $sql->fetchAll();

				if (count($rsAcciones) > 0) {
					foreach ($rsAcciones as $keyAccion => $valueAccion) {
						$fechaAccion = new DateTime($valueAccion['hia_fecha_hora']);

						$rsAcciones[$keyAccion]['hia_fecha_hora_format'] = $fechaAccion->format('d/m/Y H:i:s');

						if ($valueAccion['hia_hes_id'] == 0 && $valueAccion['hia_prs_id_asignado'] != '') {
							$sql->select()
								->from(['us' => TBL_USUARIO], ['usu_id'])
								->joinLeft(['pe' => TBL_PERSONA], 'us.usu_prs_id = pe.prs_id', ['prs_id', 'prs_nombres', 'prs_apellido_paterno', 'prs_apellido_materno', 'prs_doi_numero'])
								->where('us.usu_id = ?', $valueAccion['hia_usu_id_asignado'])
								->where('us.usu_prs_id = ?', $valueAccion['hia_prs_id_asignado']);

							$sql->prepare();

							$rsPersonaAsginado = $sql->fetchRow();

							if ($rsPersonaAsginado !== FALSE) {
								$rsAcciones[$keyAccion]['asignado'] = $rsPersonaAsginado;
							}
						}
					}

					$rsIncidencia['acciones'] = $rsAcciones;
				}
			}

			return $rsIncidencia;
		}

		return FALSE;
	}

	public function getIncidenciaGeneralAdministrador($idIncidencia = '')
	{
		if ($idIncidencia != '') {
			//$estados = [1 => 'Enviado', 2 => 'Revisado', 3 => 'Programado', 4 => 'En atención', 5 => 'Solucionado', 5 => 'Cerrado'];

			$sql = new Fw_Ds_Select();

			$sql->select()
				->from(['hi' => $this->tableName])
				->joinLeft(['hc' => TBL_HELPDESK_CATEGORIA], 'hi.hin_hca_id = hc.hca_id')
				->joinLeft(['ht' => TBL_HELPDESK_TIPO_ATENCION], 'hi.hin_hta_id = ht.hta_id')
				->joinLeft(['he' => TBL_HELPDESK_ESTADO], 'hi.hin_estado = he.hes_id')
				->joinLeft(['lo' => TBL_LOCALIDAD], 'hi.hin_loc_id = loc_id')
				->joinLeft(['ps' => TBL_PERSONA], 'hi.hin_prs_id_creador = ps.prs_id', ['prs_id', 'prs_nombres', 'prs_apellido_materno', 'prs_apellido_paterno', 'prs_doi_numero', 'prs_email_3'])
				->where('hi.hin_eliminado = :eliminado', ['eliminado' => 0], TRUE)
				->where('hi.hin_id = :hin_id', ['hin_id' => $idIncidencia], TRUE);

			$sql->prepare();

			$rsIncidencia = $sql->fetchRow();

			if ($rsIncidencia !== FALSE) {
				$fechRegistro = new DateTime($rsIncidencia['hin_fecha_registro'] . ' ' . $rsIncidencia['hin_hora_registro']);

				$rsIncidencia['hin_fecha_registro_format'] = $fechRegistro->format('d/m/Y');
				$rsIncidencia['hin_hora_registro_format'] = $fechRegistro->format('H:i:s');

				$rsIncidencia['hin_estado_format'] = $rsIncidencia['hes_nombre'];

				$tblIncidenciaAdjunto = new Helpdesk_Ds_IncidenciaAdjunto();

				$rsIncidenciaAdjunto = $tblIncidenciaAdjunto->getRow(['hia_hin_id' => $idIncidencia, 'hia_eliminado' => 0]);

				if ($rsIncidenciaAdjunto !== FALSE) {
					$rsIncidencia['adjunto'] = $rsIncidenciaAdjunto;
				}

				if ($rsIncidencia['hin_fecha_accion'] != '' && $rsIncidencia['hin_hora_accion'] != '') {
					$fechaAccion = new DateTime($rsIncidencia['hin_fecha_accion'] . ' ' . $rsIncidencia['hin_hora_accion']);

					$rsIncidencia['hin_fecha_accion_format'] = $fechaAccion->format('d/m/Y');
					$rsIncidencia['hin_hora_accion_format'] = $fechaAccion->format('H:i:s');
				}

				if ($rsIncidencia['hin_prs_id_asignado'] != '' && $rsIncidencia['hin_usu_id_asignado'] != '') {
					$sql->select()
						->from(['us' => TBL_USUARIO], ['usu_id'])
						->joinLeft(['pe' => TBL_PERSONA], 'us.usu_prs_id = pe.prs_id', ['prs_id', 'prs_nombres', 'prs_apellido_paterno', 'prs_apellido_materno', 'prs_doi_numero', 'prs_email_3', 'prs_foto_perfil'])
						->where('us.usu_id = ?', $rsIncidencia['hin_usu_id_asignado'])
						->where('us.usu_prs_id = ?', $rsIncidencia['hin_prs_id_asignado']);

					$sql->prepare();

					$rsPersonaAsginado = $sql->fetchRow();

					if ($rsPersonaAsginado !== FALSE) {
						$rsIncidencia['asignado'] = $rsPersonaAsginado;
					}
				}
			}

			return $rsIncidencia;
		}

		return FALSE;
	}
}
