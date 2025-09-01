<?php
	
	Class Pedidos_Fe_Wgt_ConfiguracionListadoColaborador
	{
		public function render()
		{
			$tipo = $_POST['tipo']; // COLABORADOR, SUPERVISOR, SUPERVISOR_COLABORADOR
			$origen = $_POST['origen']; // SA_ : Solicitud Atencion
			
			$tblEmpresaTipoTrabajador = new Empresas_Ds_EmpresaTipoTrabajador();
			$tblUsuarioRegistry = new Fw_Ds_UsuarioRegistry();

			$rsEmpresaTipoTrabajadores = $tblEmpresaTipoTrabajador->getListaFormat();

			if($origen == 'SA_')
			{
				$valFiltroTipoTrabajador = $tblUsuarioRegistry->getRegistry('CL_'.$tipo.'_FILTRO_TIPO_TRABAJADOR');
				$valFiltroIncluirEmpresas = $tblUsuarioRegistry->getRegistry('CL_'.$tipo.'_FILTRO_INCLUIR_EMPRESAS');
			}
			else
			{
				$valFiltroEstado = $tblUsuarioRegistry->getRegistry('CL_'.$tipo.'_FILTRO_ESTADO');
				$valFiltroSituacion = $tblUsuarioRegistry->getRegistry('CL_'.$tipo.'_FILTRO_SITUACION');
				$valFiltroTipoTrabajador = $tblUsuarioRegistry->getRegistry('CL_'.$tipo.'_FILTRO_TIPO_TRABAJADOR');
				$valFiltroIncluirEmpresas = $tblUsuarioRegistry->getRegistry('CL_'.$tipo.'_FILTRO_INCLUIR_EMPRESAS');
			}

			if($valFiltroEstado === FALSE)
			{
				$valFiltroEstado = 0;
			}

			if($valFiltroSituacion === FALSE)
			{
				$valFiltroSituacion = 0;
			}

			$arrayValFistroTipotrabajador = array();

			if($valFiltroTipoTrabajador !== FALSE)
			{
				$arrayValFistroTipotrabajador = explode(',', $valFiltroTipoTrabajador);
			}

			if(count($rsEmpresaTipoTrabajadores) > 0)
			{
				foreach ($rsEmpresaTipoTrabajadores as $key => $item)
				{
					if(in_array($item['id'], $arrayValFistroTipotrabajador))
					{
						$rsEmpresaTipoTrabajadores[$key]['selected'] = 'selected';
					}
				}
			}

			$volt= new Volt();
		  $volt->test_the_if = true;

		  $volt->rsEmpresaTipoTrabajadores = $rsEmpresaTipoTrabajadores;
		  $volt->tipo = $tipo;
		  $volt->origen = $origen;
		  $volt->valFiltroEstado = $valFiltroEstado;
		  $volt->valFiltroSituacion = $valFiltroSituacion;
		  $volt->valFiltroIncluirEmpresas = $valFiltroIncluirEmpresas;

		  echo $volt->render(PEDIDOS_FE_DIR . DS . 'tpl' . DS . 'wgt_configuracion_listado_colaborador.tpl');
		}
	}