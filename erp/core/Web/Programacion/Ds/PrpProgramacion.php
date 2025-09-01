<?php

class Programacion_Ds_PrpProgramacion extends Fw_Ds_Ds
{
	private $tableName = TBL_PRP_PROGRAMACION;

	function __construct()
	{
		$this->table = $this->tableName;
	}

	public function getListadoProgramacionesPendientes($idUsuario)
	{
		if ($idUsuario != '') {
			$sql = new Fw_Ds_Select;

			$tblUsuario = new Usuarios_Ds_Usuario();
			$rsUsuario = $tblUsuario->getRow(['usu_id' => $_SESSION[FE_USER_SESSION]['usu_id']]);
			if ($rsUsuario['usu_nuevo_permiso'] == 0) {
				$tipoUsuario = (new Usuarios_Ds_UsuarioModulo())->getTipoUsuario($_SESSION[FE_USER_SESSION]['usu_id'], MOD_SUB_PROGRAMACION);
			} elseif ($rsUsuario['usu_nuevo_permiso'] == 1) {
				$tipoUsuario = (new Usuarios_Ds_UsuarioEmpresaLocalidadModuloPermiso())->getTipoUsuario($_SESSION[FE_USER_SESSION]['usu_id'], $_SESSION[FE_USER_SESSION]['__persona_empresa_entorno_trabajo']['emp_id'], $_SESSION[FE_USER_SESSION]['__persona_empresa_organizacion_entorno_trabajo']['emo_loc_id'], MOD_SUB_PROGRAMACION);
			}

			if ($tipoUsuario == ID_USUARIO_FINANCIERO || $tipoUsuario == ID_USUARIO_GERENCIAL) {
				/* POR COMPLETAR (ACCIÓN QUE DEBO HACER) */
				$sql->select()
					->from(array('pr' => $this->tableName), array('prg_id'))
					->joinLeft(array('pd' => TBL_PRP_PROGRAMACION_DETALLE), 'pr.prg_id = pd.pgd_prg_id', array('pgd_id'))
					->where('pd.pgd_estado IN (:estado1, :estado2)', array('estado1' => DCN_DOCUMENTO_PROGRAMACION_ITEM_ID_PENDIENTE, 'estado2' => DCN_DOCUMENTO_PROGRAMACION_ITEM_ID_REPROGRAMADO), TRUE)
					->where('pd.pgd_eliminado = :eliminado', array('eliminado' => 0), TRUE)
					->group('pd.pgd_id');

				$sql->prepare();
				$itemsPorCompletar = $sql->fetchAll();

				foreach ($itemsPorCompletar as $item) {
					$total['PROGRAMACIONES_POR_COMPLETAR'][] = $item['prg_id'];
				}
			}

			return $total;
		}

		return 0;
	}

	public function getProgramacionesPendientes($idUsuario)
	{
		if ($idUsuario != '') {
			$sql = new Fw_Ds_Select;

			$tblPersonaEmpresa = new Personas_Ds_PersonaEmpresa();
			$tblLocalidad = new Main_Ds_Localidad();

			$empresasAsignadas = $tblPersonaEmpresa->getEmpresasEntornoTrabajoPersona();

			$tblUsuario = new Usuarios_Ds_Usuario();
			$rsUsuario = $tblUsuario->getRow(['usu_id' => $_SESSION[FE_USER_SESSION]['usu_id']]);
			if ($rsUsuario['usu_nuevo_permiso'] == 0) {
				$tipoUsuario = (new Usuarios_Ds_UsuarioModulo())->getTipoUsuario($_SESSION[FE_USER_SESSION]['usu_id'], MOD_SUB_PROGRAMACION);
			} elseif ($rsUsuario['usu_nuevo_permiso'] == 1) {
				$tipoUsuario = (new Usuarios_Ds_UsuarioEmpresaLocalidadModuloPermiso())->getTipoUsuario($_SESSION[FE_USER_SESSION]['usu_id'], $_SESSION[FE_USER_SESSION]['__persona_empresa_entorno_trabajo']['emp_id'], $_SESSION[FE_USER_SESSION]['__persona_empresa_organizacion_entorno_trabajo']['emo_loc_id'], MOD_SUB_PROGRAMACION);
			}

			/* PENDIENTES POR COMPLETAR (ACCIÓN QUE EL GERENTE O FINANZAS DEBE HACER) */
			foreach ($empresasAsignadas as $empresa) {
				$localidadesAsignadas = $tblLocalidad->getLocalidadesAsignadas($empresa['emp_id'], $_SESSION[FE_USER_SESSION]['__persona']['prs_id']);

				foreach ($localidadesAsignadas as $localidad) {
					$sql->select()
						->from(array('pr' => $this->tableName), array('items' => 'COUNT(pr.prg_id)'))
						->joinLeft(array('pd' => TBL_PRP_PROGRAMACION_DETALLE), 'pr.prg_id = pd.pgd_prg_id', array('pgd_id'))
						->where('pr.prg_emp_id = :empresa', array('empresa' => $empresa['emp_id']), TRUE)
						->where('pr.prg_loc_id = :localidad', array('localidad' => $localidad['loc_id']), TRUE)
						->where('pr.prg_usu_id_creador = :usuario', array('usuario' => $idUsuario), TRUE)
						->where('pd.pgd_estado IN (:estado1, :estado2)', array('estado1' => DCN_DOCUMENTO_PROGRAMACION_ITEM_ID_PENDIENTE, 'estado2' => DCN_DOCUMENTO_PROGRAMACION_ITEM_ID_REPROGRAMADO), TRUE)
						->where('pd.pgd_eliminado = :eliminado', array('eliminado' => 1), TRUE) // para que no salga nada
						->group('pd.pgd_id');

					$sql->prepare();
					$items = $sql->fetchRow();

					$total['PROGRAMACIONES_PENDIENTES_POR_COMPLETAR'][$empresa['emp_nombre']][$localidad['loc_nombre']] = $items['items'];
				}
			}

			if ($tipoUsuario == ID_USUARIO_FINANCIERO || $tipoUsuario == ID_USUARIO_GERENCIAL) {
				/* PENDIENTES POR COMPLETAR (ACCIÓN QUE DEBO HACER) */
				foreach ($empresasAsignadas as $empresa) {
					$localidadesAsignadas = $tblLocalidad->getLocalidadesAsignadas($empresa['emp_id'], $_SESSION[FE_USER_SESSION]['__persona']['prs_id']);

					foreach ($localidadesAsignadas as $localidad) {
						$sql->select()
							->from(array('pr' => $this->tableName), array('items' => 'COUNT(pr.prg_id)'))
							->joinLeft(array('pd' => TBL_PRP_PROGRAMACION_DETALLE), 'pr.prg_id = pd.pgd_prg_id', array('pgd_id'))
							->where('pd.pgd_emp_id = :empresa', array('empresa' => $empresa['emp_id']), TRUE)
							->where('pd.pgd_loc_id = :localidad', array('localidad' => $localidad['loc_id']), TRUE)
							->where('pd.pgd_estado IN (:estado1, :estado2)', array('estado1' => DCN_DOCUMENTO_PROGRAMACION_ITEM_ID_PENDIENTE, 'estado2' => DCN_DOCUMENTO_PROGRAMACION_ITEM_ID_REPROGRAMADO), TRUE)
							->where('pd.pgd_eliminado = :eliminado', array('eliminado' => 0), TRUE);
						//->group('pd.pgd_id');

						$sql->prepare();
						$items = $sql->fetchRow();

						$total['PROGRAMACIONES_POR_COMPLETAR'][$empresa['emp_nombre']][$localidad['loc_nombre']] = $items['items'];
					}
				}
			}

			return $total;
		}

		return 0;
	}

	public function getProgramacionesPendientesGerencia()
	{
		$sql = new Fw_Ds_Select;

		$tblEmpresa = new Empresas_Ds_Empresa();
		$tblLocalidad = new Main_Ds_Localidad();

		$empresas = $tblEmpresa->getAll(['emp_estado' => 1]);
		$localidades = $tblLocalidad->getAll(['loc_estado' => 1]);

		foreach ($empresas as $empresa) {
			foreach ($localidades as $localidad) {
				$sql->select()
					->from(array('pr' => $this->tableName), array('items' => 'COUNT(pr.prg_id)'))
					->joinLeft(array('pd' => TBL_PRP_PROGRAMACION_DETALLE), 'pr.prg_id = pd.pgd_prg_id', array('pgd_id'))
					->where('pd.pgd_emp_id = :empresa', array('empresa' => $empresa['emp_id']), TRUE)
					->where('pd.pgd_loc_id = :localidad', array('localidad' => $localidad['loc_id']), TRUE)
					->where('pd.pgd_estado IN (:estado1, :estado2)', array('estado1' => DCN_DOCUMENTO_PROGRAMACION_ITEM_ID_PENDIENTE, 'estado2' => DCN_DOCUMENTO_PROGRAMACION_ITEM_ID_REPROGRAMADO), TRUE)
					->where('pd.pgd_eliminado = :eliminado', array('eliminado' => 0), TRUE);

				$sql->prepare();
				$items = $sql->fetchRow();

				$total[$empresa['emp_nombre']][$localidad['loc_nombre']] = $items['items'];
			}
		}

		return $total;
	}

	public function getProgramacion($params = '')
	{
		$listaCampos = [
			'periodo'  		=> 'pr.prg_prd_id',
			'semana'     	=> 'pr.prg_semana',
			'empresa'		=> 'pr.prg_emp_id',
			'estado'    	=> 'pr.prg_estado',
			'f_registro'	=> 'pr.prg_fecha_registro',
			'h_registro'	=> 'pr.prg_hora_registro',
		];

		$listaOperadores = [
			'eq'				=> ['expr' => '%s = :%s', 'val' => '%s'],
			'neq'				=> ['expr' => '%s != :%s', 'val' => '%s'],
			'isnull' 			=> ['expr' => '%s IS NULL', 'val' => '%s'],
			'isnotnull' 		=> ['expr' => '%s IS NOT NULL', 'val' => '%s'],
			'lt' 				=> ['expr' => '%s < :%s', 'val' => '%s'],
			'lte' 				=> ['expr' => '%s <= :%s', 'val' => '%s'],
			'gt' 				=> ['expr' => '%s > :%s', 'val' => '%s'],
			'gte' 				=> ['expr' => '%s >= :%s', 'val' => '%s'],
			'startswith' 		=> ['expr' => '%s LIKE :%s', 'val' => '%s%%'],
			'endswith' 			=> ['expr' => '%s LIKE :%s', 'val' => '%%%s'],
			'contains' 			=> ['expr' => '%s LIKE :%s', 'val' => '%%%s%%'],
			'doesnotcontain'	=> ['expr' => '%s NOT LIKE :%s', 'val' => '%%%s%%'],
			'isempty' 			=> ['expr' => 'TRIM(%s) IS NULL', 'val' => ''],
			'isnotempty' 		=> ['expr' => 'TRIM(%s) IS NOT NULL', 'val' => '']
		];

		$sql = new Fw_Ds_Select();

		$sql->select()
			->from(array('pr' => $this->tableName), array('prg_id', 'prg_periodo', 'prg_semana', 'prg_estado', 'prg_fecha_registro', 'prg_hora_registro'))
			->joinLeft(array('dt' => '(SELECT COUNT(pd.pgd_id) AS numero_total, pd.pgd_prg_id FROM ws_prp_programacion_detalle AS pd WHERE 1 and pd.pgd_eliminado = 0 GROUP BY pd.pgd_prg_id)'), 'pr.prg_id = dt.pgd_prg_id', array('numero_total' => 'CONCAT(LPAD(numero_total,2,"0")," ","pagos")'))
			->joinLeft(array('ds' => '(SELECT COUNT(pd.pgd_id) AS cantidad_soles, SUM(pd.pgd_monto_pago) AS sumatoria_soles, pd.pgd_prg_id FROM ws_prp_programacion_detalle AS pd WHERE pd.pgd_eliminado = 0 and pd.pgd_tim_id = 1 GROUP BY pd.pgd_prg_id)'), 'pr.prg_id = ds.pgd_prg_id', array('numero_soles' => 'IFNULL(CONCAT(LPAD(cantidad_soles,2,"0")," - ",sumatoria_soles),"00 - 0.00")'))
			->joinLeft(array('dsp' => '(SELECT COUNT(pd.pgd_id) AS cantidad_soles_pendientes, SUM(pd.pgd_monto_pago) AS sumatoria_soles_pendientes, pd.pgd_prg_id FROM ws_prp_programacion_detalle AS pd WHERE pd.pgd_eliminado = 0 and pd.pgd_tim_id = 1 and pd.pgd_estado in (0,3) GROUP BY pd.pgd_prg_id)'), 'pr.prg_id = dsp.pgd_prg_id', array('numero_soles_pendientes' => 'IFNULL(CONCAT(LPAD(cantidad_soles_pendientes,2,"0")," - ",sumatoria_soles_pendientes),"00 - 0.00")'))
			->joinLeft(array('dsa' => '(SELECT COUNT(pd.pgd_id) AS cantidad_soles_pagados, SUM(pd.pgd_monto_pago) AS sumatoria_soles_pagados, pd.pgd_prg_id FROM ws_prp_programacion_detalle AS pd WHERE pd.pgd_eliminado = 0 and pd.pgd_tim_id = 1 and pd.pgd_estado = 2 GROUP BY pd.pgd_prg_id)'), 'pr.prg_id = dsa.pgd_prg_id', array('numero_soles_pagados' => 'IFNULL(CONCAT(LPAD(cantidad_soles_pagados,2,"0")," - ",sumatoria_soles_pagados),"00 - 0.00")'))
			->joinLeft(array('dd' => '(SELECT COUNT(pd.pgd_id) AS cantidad_dolares, SUM(pd.pgd_monto_pago) AS sumatoria_dolares, pd.pgd_prg_id FROM ws_prp_programacion_detalle AS pd WHERE pd.pgd_eliminado = 0 and pd.pgd_tim_id = 2 GROUP BY pd.pgd_prg_id)'), 'pr.prg_id = dd.pgd_prg_id', array('numero_dolares' => 'IFNULL(CONCAT(LPAD(cantidad_dolares,2,"0")," - ",sumatoria_dolares),"00 - 0.00")'))
			->joinLeft(array('ddp' => '(SELECT COUNT(pd.pgd_id) AS cantidad_dolares_pendientes, SUM(pd.pgd_monto_pago) AS sumatoria_dolares_pendientes, pd.pgd_prg_id FROM ws_prp_programacion_detalle AS pd WHERE pd.pgd_eliminado = 0 and pd.pgd_tim_id = 2 and pd.pgd_estado in (0,3) GROUP BY pd.pgd_prg_id)'), 'pr.prg_id = ddp.pgd_prg_id', array('numero_dolares_pendientes' => 'IFNULL(CONCAT(LPAD(cantidad_dolares_pendientes,2,"0")," - ",sumatoria_dolares_pendientes),"00 - 0.00")'))
			->joinLeft(array('dda' => '(SELECT COUNT(pd.pgd_id) AS cantidad_dolares_pagados, SUM(pd.pgd_monto_pago) AS sumatoria_dolares_pagados, pd.pgd_prg_id FROM ws_prp_programacion_detalle AS pd WHERE pd.pgd_eliminado = 0 and pd.pgd_tim_id = 2 and pd.pgd_estado = 2 GROUP BY pd.pgd_prg_id)'), 'pr.prg_id = dda.pgd_prg_id', array('numero_dolares_pagados' => 'IFNULL(CONCAT(LPAD(cantidad_dolares_pagados,2,"0")," - ",sumatoria_dolares_pagados),"00 - 0.00")'))
			->joinLeft(array('pe' => TBL_PERIODO), 'pr.prg_prd_id = pe.prd_id')
			->joinLeft(array('em' => TBL_EMPRESA), 'pr.prg_emp_id = em.emp_id')
			->where('pr.prg_eliminado = :eliminado', array('eliminado' => 0), true)
			->where('pr.prg_id > :cero', array('cero' => 0), true)
			->group('pr.prg_id');

		$idEmpresa = $_SESSION[FE_USER_SESSION]['__persona_empresa_entorno_trabajo']['emp_id'];
		$idLocalidad = $_SESSION[FE_USER_SESSION]['__persona_empresa_organizacion_entorno_trabajo']['emo_loc_id'];

		$sql->where('pr.prg_emp_id = :empresa', array('empresa' => $idEmpresa), true);
		$sql->where('pr.prg_loc_id = :localidad', array('localidad' => $idLocalidad), true);

		$order = 'pr.prg_prd_id DESC, pr.prg_pdi_id DESC';

		if ($params != '' && is_array($params)) //para aplicacion de filtros y ordenes segun envio del kendo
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
								if ($iFilter->field == 'f_registro') // excepcion para campo del tipo fecha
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
							if ($filter->field == 'f_registro') // excepcion para campo del tipo fecha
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
								if ($iFilter->field == 'f_registro') // excepcion para campo del tipo fecha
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
							if ($filter->field == 'f_registro') // excepcion para campo del tipo fecha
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

	public function getProgramacionFueraFecha()
	{
		$sql = new Fw_Ds_Select();

		$sql->select()
			->from(array('pr' => $this->tableName), array('prg_id', 'prg_periodo', 'prg_semana', 'prg_estado', 'prg_fecha_registro', 'prg_hora_registro'))
			->joinLeft(array('dt' => '(SELECT COUNT(pd.pgd_id) AS numero_total, pd.pgd_prg_id FROM ws_prp_programacion_detalle AS pd WHERE 1 and pd.pgd_eliminado = 0 GROUP BY pd.pgd_prg_id)'), 'pr.prg_id = dt.pgd_prg_id', array('numero_total' => 'CONCAT(LPAD(numero_total,2,"0")," ","pagos")'))
			->joinLeft(array('ds' => '(SELECT COUNT(pd.pgd_id) AS cantidad_soles, SUM(pd.pgd_monto_pago) AS sumatoria_soles, pd.pgd_prg_id FROM ws_prp_programacion_detalle AS pd WHERE pd.pgd_eliminado = 0 and pd.pgd_tim_id = 1 GROUP BY pd.pgd_prg_id)'), 'pr.prg_id = ds.pgd_prg_id', array('numero_soles' => 'IFNULL(CONCAT(LPAD(cantidad_soles,2,"0")," - ",sumatoria_soles),"00 - 0.00")'))
			->joinLeft(array('dsp' => '(SELECT COUNT(pd.pgd_id) AS cantidad_soles_pendientes, SUM(pd.pgd_monto_pago) AS sumatoria_soles_pendientes, pd.pgd_prg_id FROM ws_prp_programacion_detalle AS pd WHERE pd.pgd_eliminado = 0 and pd.pgd_tim_id = 1 and pd.pgd_estado in (0,3) GROUP BY pd.pgd_prg_id)'), 'pr.prg_id = dsp.pgd_prg_id', array('numero_soles_pendientes' => 'IFNULL(CONCAT(LPAD(cantidad_soles_pendientes,2,"0")," - ",sumatoria_soles_pendientes),"00 - 0.00")'))
			->joinLeft(array('dsa' => '(SELECT COUNT(pd.pgd_id) AS cantidad_soles_pagados, SUM(pd.pgd_monto_pago) AS sumatoria_soles_pagados, pd.pgd_prg_id FROM ws_prp_programacion_detalle AS pd WHERE pd.pgd_eliminado = 0 and pd.pgd_tim_id = 1 and pd.pgd_estado = 2 GROUP BY pd.pgd_prg_id)'), 'pr.prg_id = dsa.pgd_prg_id', array('numero_soles_pagados' => 'IFNULL(CONCAT(LPAD(cantidad_soles_pagados,2,"0")," - ",sumatoria_soles_pagados),"00 - 0.00")'))
			->joinLeft(array('dd' => '(SELECT COUNT(pd.pgd_id) AS cantidad_dolares, SUM(pd.pgd_monto_pago) AS sumatoria_dolares, pd.pgd_prg_id FROM ws_prp_programacion_detalle AS pd WHERE pd.pgd_eliminado = 0 and pd.pgd_tim_id = 2 GROUP BY pd.pgd_prg_id)'), 'pr.prg_id = dd.pgd_prg_id', array('numero_dolares' => 'IFNULL(CONCAT(LPAD(cantidad_dolares,2,"0")," - ",sumatoria_dolares),"00 - 0.00")'))
			->joinLeft(array('ddp' => '(SELECT COUNT(pd.pgd_id) AS cantidad_dolares_pendientes, SUM(pd.pgd_monto_pago) AS sumatoria_dolares_pendientes, pd.pgd_prg_id FROM ws_prp_programacion_detalle AS pd WHERE pd.pgd_eliminado = 0 and pd.pgd_tim_id = 2 and pd.pgd_estado in (0,3) GROUP BY pd.pgd_prg_id)'), 'pr.prg_id = ddp.pgd_prg_id', array('numero_dolares_pendientes' => 'IFNULL(CONCAT(LPAD(cantidad_dolares_pendientes,2,"0")," - ",sumatoria_dolares_pendientes),"00 - 0.00")'))
			->joinLeft(array('dda' => '(SELECT COUNT(pd.pgd_id) AS cantidad_dolares_pagados, SUM(pd.pgd_monto_pago) AS sumatoria_dolares_pagados, pd.pgd_prg_id FROM ws_prp_programacion_detalle AS pd WHERE pd.pgd_eliminado = 0 and pd.pgd_tim_id = 2 and pd.pgd_estado = 2 GROUP BY pd.pgd_prg_id)'), 'pr.prg_id = dda.pgd_prg_id', array('numero_dolares_pagados' => 'IFNULL(CONCAT(LPAD(cantidad_dolares_pagados,2,"0")," - ",sumatoria_dolares_pagados),"00 - 0.00")'))
			->joinLeft(array('pe' => TBL_PERIODO), 'pr.prg_prd_id = pe.prd_id')
			->joinLeft(array('em' => TBL_EMPRESA), 'pr.prg_emp_id = em.emp_id')
			->where('pr.prg_eliminado = :eliminado', array('eliminado' => 0), true)
			->where('pr.prg_id < :cero', array('cero' => 0), true)
			->group('pr.prg_id');

		$idEmpresa = $_SESSION[FE_USER_SESSION]['__persona_empresa_entorno_trabajo']['emp_id'];
		$idLocalidad = $_SESSION[FE_USER_SESSION]['__persona_empresa_organizacion_entorno_trabajo']['emo_loc_id'];

		$sql->where('pr.prg_emp_id = :empresa', array('empresa' => $idEmpresa), true);
		$sql->where('pr.prg_loc_id = :localidad', array('localidad' => $idLocalidad), true);

		$sql->prepare();

		return $sql->fetchRow();
	}

	public function getDatosGenerales($idProgramacion = '')
	{
		if ($idProgramacion != '') {
			$sql = new Fw_Ds_Select();

			$sql->select()
				->from(['pr' => $this->tableName])
				->joinLeft(['em' => TBL_EMPRESA], 'pr.prg_emp_id = em.emp_id')
				->joinLeft(['pe' => TBL_PERIODO], 'pr.prg_prd_id = pe.prd_id')
				->where('pr.prg_eliminado = :eliminado', ['eliminado' => 0], TRUE)
				->where('pr.prg_id = :idProgramacion', ['idProgramacion' => $idProgramacion], TRUE);

			$sql->prepare();

			$rsPrpProgramacion = $sql->fetchRow();

			if ($rsPrpProgramacion !== false) {
				$fechaRegistro = new DateTime($rsPrpProgramacion['prg_fecha_registro'] . ' ' . $rsPrpProgramacion['prg_hora_registro']);

				$rsPrpProgramacion['prg_fecha_registro_format'] = $fechaRegistro->format('d/m/Y');
				$rsPrpProgramacion['prg_hora_registro_format'] = $fechaRegistro->format('H:i:s');

				$fechaInicioSemana = new DateTime($rsPrpProgramacion['prg_fecha_inicio_semana']);
				$rsPrpProgramacion['prg_fecha_inicio_semana_format'] = $fechaInicioSemana->format('d/m/Y');

				$fechaFinSemana = new DateTime($rsPrpProgramacion['prg_fecha_fin_semana']);
				$rsPrpProgramacion['prg_fecha_fin_semana_format'] = $fechaFinSemana->format('d/m/Y');

				return $rsPrpProgramacion;
			}
		}

		return false;
	}

	public function asignarDocumentoProgramacion($idDocumento = '')
	{
		if ($idDocumento != '') {
			$tblDcnDocumento = new Documentos_Ds_DcnDocumento();
			$rsDcnDocumento = $tblDcnDocumento->getRow(['dcu_id' => $idDocumento]);

			if ($rsDcnDocumento !== FALSE) {
				$tblPeriodoSemanaIso = new Main_Ds_PeriodoSemanaIso();
				$tblPeriodo = new Main_Ds_Periodo();

				// Verificar si ya hay una programación disponible segun la fecha de vencimiento
				$fechaVencimiento = DateTime::createFromFormat('Y-m-d', $rsDcnDocumento['dcu_fecha_vencimiento']);

				if ($fechaVencimiento->format('w') == 1) {
					$fechaVencimiento->sub(new DateInterval('P2D'));
				}

				$rsPeriodo = $tblPeriodo->getRow(['prd_periodo' => $fechaVencimiento->format('Y')]);

				if ($rsPeriodo !== false) {
					$nroSemana = $fechaVencimiento->format('W');

					$rsPeriodoSemanaIso = $tblPeriodoSemanaIso->getRow(['pdi_prd_id' => $rsPeriodo['prd_id'], 'pdi_numero' => $nroSemana]);

					if ($rsPeriodoSemanaIso !== false) {
						$idProgramacion = $this->getProgramacionEmpresaPeriodoSemana($rsDcnDocumento['dcu_emp_id'], $rsPeriodo['prd_id'], $rsPeriodoSemanaIso['pdi_id']);

						if ($idProgramacion === false) {
							$idProgramacion = $this->registrarProgramacionEmpresaPeriodoSemana($rsDcnDocumento['dcu_emp_id'], $rsPeriodo['prd_id'], $rsPeriodoSemanaIso['pdi_id'], $rsDcnDocumento['dcu_fecha_vencimiento']);
						}

						if ($idProgramacion !== false) {
							$tblPrpProgramacionDetalle = new Programacion_Ds_PrpProgramacionDetalle();

							$fechaRegistro = new DateTime();

							$DatosProgramacionDetalle =	[
								'pgd_dpr_id'			=> $idProgramacion,
								'pgd_dcu_id'			=> $idDocumento,
								'pgd_prd_id'			=> $rsPeriodo['prd_id'],
								'pgd_pdi_id'			=> $rsPeriodoSemanaIso['pdi_id'],
								'pgd_semana'			=> $rsPeriodoSemanaIso['pdi_numero'],
								'pgd_emp_id'			=> $rsDcnDocumento['dcu_emp_id'],
								'pgd_fecha_registro'	=> $fechaRegistro->format('Y-m-d'),
								'pgd_hora_registro'		=> $fechaRegistro->format('H:i:s'),
								'pgd_usu_id_creador'	=> $_SESSION[FE_USER_SESSION]['usu_id'],
								'pgd_prs_id_creador'	=> $_SESSION[FE_USER_SESSION]['usu_prs_id']
							];

							$tblPrpProgramacionDetalle->insert($DatosProgramacionDetalle);

							return true;
						}
					}
				}
			}
		}

		return false;
	}

	public function getProgramacionEmpresaPeriodoSemana($idEmpresa = '', $idLocalidad = '', $idPeriodo = '', $idPeriodoSemana = '')
	{
		if ($idEmpresa != '' && $idPeriodo != '' && $idPeriodoSemana != '') {
			$rsPrpProgramacion = $this->getRow(['prg_prd_id' => $idPeriodo, 'prg_loc_id' => $idLocalidad, 'prg_pdi_id' => $idPeriodoSemana, 'prg_emp_id' => $idEmpresa]);

			if ($rsPrpProgramacion !== false) {
				return $rsPrpProgramacion['prg_id'];
			}
		}

		return false;
	}

	public function registrarProgramacionEmpresaPeriodoSemana($idEmpresa = '', $idLocalidad = '', $idPeriodo = '', $idPeriodoSemana = '', $strFechaRelativa = '')
	{
		if ($idEmpresa != '' && $idLocalidad != '' && $idPeriodo != '' && $idPeriodoSemana != '') {
			$tblPeriodo = new Main_Ds_Periodo();
			$tblPeriodoSemanaIso = new Main_Ds_PeriodoSemanaIso();

			$rsPeriodo = $tblPeriodo->getRow(['prd_id' => $idPeriodo]);

			$rsPeriodoSemanaIso = $tblPeriodoSemanaIso->getRow(['pdi_id' => $idPeriodoSemana]);

			if ($rsPeriodoSemanaIso !== false) {
				$fechaRegistro = new DateTime();

				$datosProgramacion =	[
					'prg_prd_id'				=> $rsPeriodo['prd_id'],
					'prg_periodo'				=> $rsPeriodo['prd_periodo'],
					'prg_emp_id'				=> $idEmpresa,
					'prg_loc_id'				=> $idLocalidad,
					'prg_pdi_id'				=> $rsPeriodoSemanaIso['pdi_id'],
					'prg_semana'				=> $rsPeriodoSemanaIso['pdi_numero'],
					'prg_fecha_inicio_semana'	=> $rsPeriodoSemanaIso['pdi_fecha_inicio'],
					'prg_fecha_fin_semana'		=> $rsPeriodoSemanaIso['pdi_fecha_fin'],
					'prg_fecha_registro'		=> $fechaRegistro->format('Y-m-d'),
					'prg_hora_registro' 		=> $fechaRegistro->format('H:i:s'),
					'prg_usu_id_creador'		=> $_SESSION[FE_USER_SESSION]['usu_id'],
					'prg_prs_id_creador'		=> $_SESSION[FE_USER_SESSION]['usu_prs_id']
				];

				return $this->insert($datosProgramacion);
			}
		}

		return false;
	}

	public function getsetProgramacionEmpresaPeriodoSemana($idEmpresa = '', $idLocalidad = '', $idPeriodo = '', $idPeriodoSemana = '')
	{
		if ($idEmpresa != '' && $idLocalidad != '' && $idPeriodo != '' && $idPeriodoSemana != '') {
			
			//$rsPrpProgramacion = $this->getRow(['prg_emp_id' => $idEmpresa, 'prg_loc_id' => $idLocalidad, 'prg_prd_id' => $idPeriodo, 'prg_pdi_id' => $idPeriodoSemana]);
			$rsPrpProgramacion = $this->getRow(['prg_emp_id' => $idEmpresa, 'prg_loc_id' => $idLocalidad, 'prg_prd_id' => $idPeriodo, 'prg_pdi_id' => $idPeriodoSemana, 'prg_eliminado' => 0]);
			
			if ($rsPrpProgramacion !== false) {
				return $rsPrpProgramacion;
			} else {
				$idProgramacion = $this->registrarProgramacionEmpresaPeriodoSemana($idEmpresa, $idLocalidad, $idPeriodo, $idPeriodoSemana);

				if ($idProgramacion !== false) {
					$rsPrpProgramacion = $this->getRow(['prg_id' => $idProgramacion]);

					if ($rsPrpProgramacion !== false) {
						return $rsPrpProgramacion;
					}
				}
			}
		}

		return false;
	}

	public function getContenedorProgramacionFueraFecha($empresa, $localidad)
	{
		$sql = new Fw_Ds_Select();

		$sql->select()
			->from(array('pr' => 'ws_prp_programacion'))
			->where('pr.prg_id < :cero', ['cero' => 0], true)
			->where('pr.prg_emp_id = :empresa', ['empresa' => $empresa], true)
			->where('pr.prg_loc_id = :localidad', ['localidad' => $localidad], true);

		$sql->prepare();

		return $sql->fetchRow();
	}
}
