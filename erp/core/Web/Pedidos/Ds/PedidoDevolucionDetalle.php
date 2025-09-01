<?php
	
	//Entidad de DB:Webapp Table:ws_pedido_devolucion_detalle

	class Pedidos_Ds_PedidoDevolucionDetalle extends Fw_Ds_Ds
	{
		private $tableName = 'ws_pedido_devolucion_detalle';

		function __construct()
		{
			$this->table = $this->tableName;
		}
		
		 public function getPedidoDevolucionDetalles($id = '', $params = '',$post = '')
    	{
    		
         $listaCampos =    [
            'idtarea'       => 'ta.tar_id',
            'empresa'		=> 'ta.tar_emp_id',
            'localidad'		=> 'ta.tar_loc_id',
            'f_creacion'    => 'ta.tar_fecha_registro',
            'f_vencido'     => 'ta.tar_fecha_limite',
            'f_completo'    => 'ta.tar_fecha_completado',
            'idTarea'   	=> 'ta.tar_id',
            'idTareaItem'   => 'ta.tar_item_id',
            'idTareaSubItem'=> 'ta.tar_sub_item_id'
        ]; 

         $listaOperadores =    [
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
        ];

        
        
        
        $sql = new Fw_Ds_Select();

         $sql->select()
            ->from(array('pded' => $this->tableName))
            ->joinLeft(array('pde' => TBL_PEDIDO_DETALLE), 'pde.pdd_id = pded.pdded_pdd_id')
            ->joinLeft(array('at' => TBL_ARTICULO), 'at.art_id = pde.pdd_art_id')
            ->joinLeft(array('pr' => TBL_PERSONA), 'pr.prs_id = pded.pdded_prs_id')
            ->where('pded.pdded_pdde_id = '.$id, array(), false);

        $order = 'pded.pdded_id ASC';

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
        						if ($iFilter->field == 'f_creacion') // Excepción para campo del tipo fecha
        						{
        							if ($iFilter->value != '') {
        								$fechaFiltro = new DateTime($iFilter->value);
        								$fechaFiltro->sub(new DateInterval('PT5H'));
        								$iValFilter = $fechaFiltro->format('Y-m-d H:i:s');
        							} else {
        								$iValFilter = $iFilter->value;
        							}
        						} elseif ($iFilter->field == 'f_vencido') {
        							if ($iFilter->value != '') {
        								$fechaFiltro = new DateTime($iFilter->value);
        								$fechaFiltro->sub(new DateInterval('PT5H'));
        								$valFilter = $fechaFiltro->format('Y-m-d H:i:s');
        							} else {
        								$iValFilter = $iFilter->value;
        							}
        						}elseif ($iFilter->field == 'f_completo') {
        							if ($iFilter->value != '') {
        								$fechaFiltro = new DateTime($iFilter->value);
        								$fechaFiltro->sub(new DateInterval('PT5H'));
        								$valFilter = $fechaFiltro->format('Y-m-d H:i:s');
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
        					if ($filter->field == 'f_creacion') // Excepción para campo del tipo fecha
        					{
        						if ($filter->value != '') {
        							$fechaFiltro = new DateTime($filter->value);
        							$fechaFiltro->sub(new DateInterval('PT5H'));
        							$valFilter = $fechaFiltro->format('Y-m-d H:i:s');
        						} else {
        							$valFilter = $filter->value;
        						}
        					} elseif ($filter->field == 'f_vencido') // Excepción para campo del tipo fecha
        					{
        						if ($filter->value != '') {
        							$fechaFiltro = new DateTime($filter->value);
        							$fechaFiltro->sub(new DateInterval('PT5H'));
        							$valFilter = $fechaFiltro->format('Y-m-d H:i:s');
        						} else {
        							$valFilter = $filter->value;
        						}
        					} elseif ($filter->field == 'f_completo') {
        							if ($filter->value != '') {
        								$fechaFiltro = new DateTime($filter->value);
        								$fechaFiltro->sub(new DateInterval('PT5H'));
        								$valFilter = $fechaFiltro->format('Y-m-d H:i:s');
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
        						if ($iFilter->field == 'f_creacion') // Excepción para campo del tipo fecha
        						{
        							if ($iFilter->value != '') {
        								$fechaFiltro = new DateTime($iFilter->value);
        								$fechaFiltro->sub(new DateInterval('PT5H'));
        								$iValFilter = $fechaFiltro->format('Y-m-d H:i:s');
        							} else {
        								$iValFilter = $iFilter->value;
        							}
        						} elseif ($iFilter->field == 'f_vencido') {
        							if ($iFilter->value != '') {
        								$fechaFiltro = new DateTime($iFilter->value);
        								$fechaFiltro->sub(new DateInterval('PT5H'));
        								$valFilter = $fechaFiltro->format('Y-m-d H:i:s');
        							} else {
        								$iValFilter = $iFilter->value;
        							}
        						}elseif ($iFilter->field == 'f_completo') {
        							if ($iFilter->value != '') {
        								$fechaFiltro = new DateTime($iFilter->value);
        								$fechaFiltro->sub(new DateInterval('PT5H'));
        								$valFilter = $fechaFiltro->format('Y-m-d H:i:s');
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
        					if ($filter->field == 'f_creacion') // Excepción para campo del tipo fecha
        					{
        						if ($filter->value != '') {
        							$fechaFiltro = new DateTime($filter->value);
        							$fechaFiltro->sub(new DateInterval('PT5H'));
        							$valFilter = $fechaFiltro->format('Y-m-d H:i:s');
        						} else {
        							$valFilter = $filter->value;
        						}
        					} elseif ($filter->field == 'f_vencido') {
        						if ($filter->value != '') {
        							$fechaFiltro = new DateTime($filter->value);
        							$fechaFiltro->sub(new DateInterval('PT5H'));
        							$valFilter = $fechaFiltro->format('Y-m-d H:i:s');
        						} else {
        							$valFilter = $filter->value;
        						}
        					}elseif ($filter->field == 'f_completo') {
        							if ($filter->value != '') {
        								$fechaFiltro = new DateTime($filter->value);
        								$fechaFiltro->sub(new DateInterval('PT5H'));
        								$valFilter = $fechaFiltro->format('Y-m-d H:i:s');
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