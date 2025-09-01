<?php
	
	Class Pedidos_Fe_Wgt_ConfiguracionListaDescuentos
	{
		public function render()
		{
			$tblPeriodoSemana = new Main_Ds_PeriodoSemana();
			$tblEmpresa = new Empresas_Ds_Empresa();
			$tblEmpresaArea = new Empresas_Ds_EmpresaArea();
			$tblPedidoDetallePersonaDescuentos = new Pedidos_Ds_PedidoDetallePersonaDescuento();

			$rsPeriodoSemana = $tblPeriodoSemana->getPeriodoSemanaActual($_POST['idPeriodo']);
			
			$rsListaDescuentos = $tblPedidoDetallePersonaDescuentos->getDescuentosPedidoDetallePersona($_POST['idPedido'], $_POST['idPedidoDetalle'], $_POST['idPersona']);
			
			if($rsListaDescuentos !== FALSE)
			{
				foreach ($rsListaDescuentos as $item)
				{
					$datosPedido = $item;
					break;
				}
			}

			$rsEmpresaOrigen = $tblEmpresa->getRow(array('emp_id' =>$datosPedido['ped_emp_id_origen']));
      $rsEmpresaAreaOrigen = $tblEmpresaArea->getRow(array('ema_id' => $datosPedido['ped_ema_id_origen']));

			$volt= new Volt();
		  $volt->test_the_if = true;

		  $volt->rsPeriodoSemana = $rsPeriodoSemana;
		  $volt->datosPedido = $datosPedido;
		  $volt->rsEmpresaOrigen = $rsEmpresaOrigen;
		  $volt->rsEmpresaAreaOrigen = $rsEmpresaAreaOrigen;
		  $volt->rsListaDescuentos = $rsListaDescuentos;

		  echo $volt->render(PEDIDOS_FE_DIR . DS . 'tpl' . DS . 'wgt_configuracion_lista_descuentos.tpl');
		}
	}