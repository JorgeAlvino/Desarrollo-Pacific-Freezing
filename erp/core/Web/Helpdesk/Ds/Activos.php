<?php

// Entidad de DB:Webapp Table: ws_componente_activo

class Helpdesk_Ds_Activos extends Fw_Ds_Ds
{
    private $tableName = TBL_COMPONENTE_ACTIVO;

    function __construct()
    {
        $this->table = $this->tableName;
    }
    
    
    public function listadoActivos($params = ''){
    	
    	/* $listaCampos =    [
            'idfondo'       => 'fo.fon_id',
            'periodo'       => 'fo.fon_prd_id',
            'semana'        => 'pi.pdi_numero',
            'codigo'        => 'fo.fon_codigo',
            'area'          => 'ea.ema_area',
            'tipo_pago'     => 'fo.fon_ptp_id',
            'forma_pago'    => 'fo.fon_pfp_id',
            'tipo_moneda'   => 'fo.fon_tim_id',
            'f_registro'    => 'fo.fon_fecha_registro',
            'h_registro'    => 'fo.fon_hora_registro',
            'estado'        => 'fo.fon_estado',
            'motivo_fondo'  => 'fo.fon_motivo',
            'tipo_fondo'    => 'fo.fon_fot_id',
        ]; */

        /* $listaOperadores =    [
            'eq'                => ['expr' => '%s = :%s', 'val' => '%s'],
            'neq'               => ['expr' => '%s != :%s', 'val' => '%s'],
            'isnull'            => ['expr' => '%s IS NULL', 'val' => '%s'],
            'isnotnull'         => ['expr' => '%s IS NOT NULL', 'val' => '%s'],
            'lt'                => ['expr' => '%s < :%s', 'val' => '%s'],
            'lte'               => ['expr' => '%s <= :%s', 'val' => '%s'],
            'gt'                => ['expr' => '%s > :%s', 'val' => '%s'],
            'gte'               => ['expr' => '%s >= :%s', 'val' => '%s'],
            'startswith'        => ['expr' => '%s LIKE :%s', 'val' => '%s%%'],
            'endswith'          => ['expr' => '%s LIKE :%s', 'val' => '%%%s'],
            'contains'          => ['expr' => '%s LIKE :%s', 'val' => '%%%s%%'],
            'doesnotcontain'    => ['expr' => '%s NOT LIKE :%s', 'val' => '%%%s%%'],
            'isempty'           => ['expr' => 'TRIM(%s) IS NULL', 'val' => ''],
            'isnotempty'        => ['expr' => 'TRIM(%s) IS NOT NULL', 'val' => '']
        ]; */


		$sql = new Fw_Ds_Select();

        $sql->select()
            ->from(array('cmptact' => $this->tableName))
            ->joinLeft(array('_cmpt' => TBL_COMPONENTE), '_cmpt.cmpt_id = cmptact.cmpt_act_cmpt_id', array('cmpt_id', 'cmpt_descripcion'))
            ->joinLeft(array('emp' => TBL_EMPRESA), 'emp.emp_id = cmptact.cmpt_act_emp_id', array('emp_nombre', 'emp_id','emp_abreviatura'))
			->joinLeft(array('loc' => TBL_LOCALIDAD), 'loc.loc_id = cmptact.cmpt_act_loc_id', array('loc_nombre', 'loc_id'))
			->joinLeft(array('ara' => TBL_EMPRESA_AREA), 'ara.ema_id = cmptact.cmpt_act_area_id', array('ema_area', 'ema_id'))
			->joinLeft(array('prs' => TBL_PERSONA), 'prs.prs_id = cmptact.cmpt_act_prs_id',array('prs_id','prs_nombres','prs_apellido_paterno','prs_apellido_materno'))
			->where('cmptact.cmpt_act_eliminado = :eliminado', ['eliminado' => 0], true);
            
        $order = 'cmptact.cmpt_act_fecha_created_ DESC';
        
        if ($params != '' && is_array($params)) // Para aplicación de filtros y ordenes segun envio del kendo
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

        if ($params != '' && is_array($params)) {
            if (is_object($params[0])) {
                $sql->limit($params[0]->skip, $params[0]->pageSize);
            }
        }

        $sql->prepare();

        return ['rs' => $sql->fetchAll(), 'total' => $TotalRegistros];

    }
    
}