<?php
	/* Class que agrupa procesos */

	class Requerimientos_Fe_Svc_ProcesosRegistroRequerimientos
	{
		public function listadoRegistroRequerimiento()
		{
			$tblPedidosDetalle = new Pedidos_Ds_PedidoDetalle();

			$rsListadoRequerimientos = $tblPedidosDetalle->getListadoRequerimiento();
			
			$listaDatosRequerimientos = array();

			foreach($rsListadoRequerimientos as $item)
			{
				$tblEmpresa = new Empresas_Ds_Empresa();

				$rsEmpresa = $tblEmpresa->getRow(array('emp_id' => $item['det_emp_id_origen']));
				//var_dump($rsEmpresa);
				if($rsEmpresa !== FALSE)
				{
					//$nombreEmpresa = ucwords(mb_strtolower($rsEmpresa['emp_nombre']));
					$nombreEmpresa = $rsEmpresa['emp_nombre'];
				}
				else
				{
					$nombreEmpresa = '---';
				}

				if($item['det_persona_id'] == 0)
				{
					$tblEmpresaOrganizacion = new Empresas_Ds_EmpresaOrganizacion();

					$rsEmpresaOrganizacion = $tblEmpresaOrganizacion->getRow(array('emo_id' => $item['det_emo_id_origen']));

					if($rsEmpresaOrganizacion !== FALSE)
					{
						$nombreColaborador =ucwords(mb_strtolower($rsEmpresaOrganizacion['emo_organizacion']));
					}
				}
				else
				{					
					$tblColaborador = new Personas_Ds_Persona();

					$rsColaborador = $tblColaborador->getPersonaById($item['det_persona_id']);
					
					if($rsColaborador !== FALSE)
					{
						$nombreColaborador = $rsColaborador['prs_nombres'] . ' ' . $rsColaborador['prs_apellido_paterno'] . ' ' .  $rsColaborador['prs_apellido_materno'];
					}
				}

				if($item['det_es_nuevo'] == 1)
				{
					$codigo = '---';
					$nombre = $item['det_articulo_nombre'];
					$precio = '---';
					$medida = '---';
				}
				else
				{
					$codigo = $item['articulo_codigo'];
					$nombre = $item['articulo_nombre'];
					$precio = $item['articuli_precio'];
					$medida = $item['articulo_medida'];
				}

        $tool = '<a id="toold'.$item['det_id'].'" class="mdl-button mdl-js-button mdl-button--icon">
				            <i class="material-icons">more_vert</i>
				          </a>
				          <ul class="mdl-menu mdl-menu--bottom-left mdl-js-menu mdl-js-ripple-effect mdl-menu__main-top-_ext" for="toold'.$item['det_id'].'">
				          	<li class="mdl-menu__item"><a class="LP_lnkVerPedido" data-idpedido="'.$item['det_id_pedido'].'" href="/requerimientos/wsg/procesos-registro-requerimientos/ver-pedido"><i class="material-icons">assignment</i> <span>Ver Pedido</span></a></li>
				          </ul>';

				$listaDatosRequerimientos[] = array('id_producto' => $item['det_articulo_id'],
																						 'tool' => $tool,
																						 'id_detalle' => $item['det_id'],
																						 'codigo' => $codigo,
																						 'nombre' => $nombre,
																						 'cantidad' => $item['det_cantidad_requerimiento'],
																						 'precio' => $precio,
																						 'medida' => $medida,
																						 'descuento' => $tieneDescuento,
																						 'nro_cuota' => $item['det_nro_cuota'],
																						 'id_colaborador' => $item['det_persona_id'],
																						 'colaborador' => $nombreColaborador,
																						 'cc_codigo' => $item['det_cc_codigo'],
																						 'cc_descripcion' => $item['det_cc_descripcion'],
																						 'id_empresa' => $item['det_emp_id_origen'],
																						 'empresa' => $nombreEmpresa,
																						 'comentario' => $item['det_comentario']);
				
			}

			$response = array('data' => $listaDatosRequerimientos);

			echo $_GET['callback'] . '(' . json_encode($response) . ')';
		}

		public function verPedido()
		{
			Pedidos_Fe_Wgt_VerPedidoDetallado::render();
		}
	}