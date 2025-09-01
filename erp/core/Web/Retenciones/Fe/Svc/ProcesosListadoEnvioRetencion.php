	<?php
	
	class Retenciones_Fe_Svc_ProcesosListadoEnvioRetencion
	{
		public function listadoEnvioRetencion()
		{
			$callback = $_GET['callback'];

			if($_POST['params'] != '')
      {
        $_SESSION['mod_retenciones']['listado_envio_retencion']['filters'] = $_POST['params'];
        
        $params = json_decode($_POST['params']);
        //var_dump($params);
      }

      $tblFctRetencionEnvio = new Retenciones_Ds_FctComprobanteRetencionEnvio();

      if($_SESSION[FE_USER_SESSION]['usu_id'] == 1)
      {
      	$rsFctRetencionEnvio = $tblFctRetencionEnvio->getRetencionesEnvioAdministrador($params);
      }
      else
      {
      	$rsFctRetencionEnvio = $tblFctRetencionEnvio->getRetencionesEnvioOrigen($params);	
      }


      $listaRentecionesEnvio = array();
			
			if(count($rsFctRetencionEnvio['rs']) > 0)
			{
				foreach($rsFctRetencionEnvio['rs'] as $item)
				{
					$estado = '';

					$tool = '<a data-iditem="'.$item['crn_id'].'" class="mdl-button mdl-js-button mdl-button--icon ER_btnVerEnvio">
            				<i class="material-icons">find_in_page</i>
          				</a>';

					if($item['crn_estado'] == 0)
					{
						$estado = 'Registrado';
					}

					$listaRentecionesEnvio[] = ['envio_id'=> $item['crn_id'],
																			'tool' => $tool,
																			'empresa' => $item['emp_razon_social'],
																			'fecha_envio' => $item['crn_fecha_envio'],
																			'nombre_envio' => $item['crn_nombre_formato'],
																			'estado' => $estado,
																			'fecha_registro' => $item['crn_fecha_registro'],	
																			'hora_registro' => $item['crn_hora_registro']
																			];
				}
			}

			$response = ['data' => $listaRentecionesEnvio, 'count' => $rsFctRetencionEnvio['total']];

			echo $callback . '(' . json_encode($response) . ')';
		}

		public function listadoRetencion()
		{
			$idEmpresa = bmgPrm(4);

			$callback = $_GET['callback'];

			if($idEmpresa == '0' || $idEmpresa == '')
			{
				$response = ['data' => [], 'count' => 0];

				echo $callback . '(' . json_encode($response) . ')';

				exit();
			}

      if($_POST['params'] != '')
      {
        $params = json_decode($_POST['params']);
        //var_dump($params);
      }

			$idsTipoDocumento = [1, 3, 4, 6];

			$tblFctRetencion = new Retenciones_Ds_FctComprobanteRetencion();
	    $tblFctTipoDocumento = new Facturacion_Ds_FctTipoDocumento();
    	$tblFctTipoMoneda = new Facturacion_Ds_FctTipoMoneda();

			$rsFctRetencion = $tblFctRetencion->getRetenciones($params);
			$rsFctTipoDocumento = $tblFctTipoDocumento->getAll();
			$rsFctTipoMoneda = $tblFctTipoMoneda->getAll();

			$listaRenteciones = array();
			
			if(count($rsFctRetencion['rs']) > 0)
			{
				foreach($rsFctRetencion['rs'] as $item)
				{
					$tipoMoneda ='';

          foreach ($rsFctTipoMoneda as $itemMoneda)
          {
          	if($item['cre_tim_id_cambio'] == $itemMoneda['tim_id'])
          	{
          		$tipoMoneda = $itemMoneda['tim_codigo'];
          	}
          }

					$listaRenteciones[] = ['retencion_id'=> $item['cre_id'],
																 'tool' => $tool,
																 'serie' => $item['cre_serie'],
																 'numero' => $item['cre_codigo'],	
																 'fecha_emision' => $item['cre_fecha_emision'],
																 'ruc' => $item['cre_cli_nro_documento'],
																 'razon_social' => $item['cre_cli_nombre'],	
																 'tasa_retencion' => $item['cre_tasa_retencion'],	
																 'regimen' => $item['cre_regimen'],	
																 'importe_total_retenido' => $item['cre_importe_total_retenido'],	
																 'importe_total_pagado' => $item['cre_importe_total_pagado'],	
																 'tipo_moneda' => $tipoMoneda,
																 'retencion_estado' => $item['cre_estado'],
																 'fecha_registro' => $item['cre_fecha_registro'],
																 'hora_registro' => $item['cre_hora_registro']
																];
				}
			}

			$response = ['data' => $listaRenteciones, 'count' => $rsFctRetencion['total']];

			echo $callback . '(' . json_encode($response) . ')';
		}

		public function registrarEnvioRetencion()
		{
			header('Content-Type: application/json');

			$status = 1;

			if($_POST['idEmpresa'] != '' && $_POST['fechaEnvio'] != '')
			{
				$tblFctRetencion = new Retenciones_Ds_FctComprobanteRetencion();
				$tblFctRetencionDetalle = new Retenciones_Ds_FctComprobanteRetencionDetalle();
				$tblFctRetencionEnvio = new Retenciones_Ds_FctComprobanteRetencionEnvio();
				$tblFctRetencionEnvioDetalle = new Retenciones_Ds_FctComprobanteRetencionEnvioDetalle();

				$fechaEmision = DateTime::createFromFormat('d/m/Y', $_POST['fechaEnvio']);

				$rsFctRetenciones = $tblFctRetencion->getAll(['cre_eliminado' => 0, 'cre_estado' => 1, 'cre_emp_id' => $_POST['idEmpresa'], 'cre_fecha_emision' => $fechaEmision->format('Y-m-d')]);

				if(count($rsFctRetenciones) > 0)
				{
					$rsFctRetencionEnvio = $tblFctRetencionEnvio->getRow(['crn_estado' => 0, 'crn_emp_id' => $_POST['idEmpresa'], 'crn_fecha_envio' => $fechaEmision->format('Y-m-d')]);

					$fechaRegistro = new DateTime();
					
					if($rsFctRetencionEnvio !== FALSE)
					{
						$idRetencionEnvio = $rsFctRetencionEnvio['crn_id'];

						foreach($rsFctRetenciones as $item)
						{
							$rsFctRetencionesDetalle = $tblFctRetencionDetalle->getAll(['crd_cre_id' => $item['cre_id']]);

							if(count($rsFctRetencionesDetalle) > 0)
							{
								foreach ($rsFctRetencionesDetalle as $itemDetalle)
								{
									$rsFctRetencionEnvioDetalle = $tblFctRetencionEnvioDetalle->getRow(['cnd_eliminado' => 0, 'cnd_emp_id' => $_POST['idEmpresa'],'cnd_crn_id' => $rsFctRetencionEnvio['crn_id'], 'cnd_cre_id' => $item['cre_id'], 'cnd_crd_id' => $itemDetalle['crd_id']]);

									if($rsFctRetencionEnvioDetalle === FALSE)
									{
										$datosRegistroEnvioDetalle = ['cnd_crn_id' => $idRetencionEnvio,
																									'cnd_emp_id' => $_POST['idEmpresa'],
																									'cnd_cre_id' => $item['cre_id'],
																									'cnd_crd_id' => $itemDetalle['crd_id'],
																									'cnd_fecha_envio' => $fechaEmision->format('Y-m-d'),
																									'cnd_fecha_registro' => $fechaRegistro->format('Y-m-d'),
																									'cnd_hora_registro' => $fechaRegistro->format('H:i:s'),
																									'cnd_usu_id_creador' => $_SESSION[FE_USER_SESSION]['usu_id']];

										$tblFctRetencionEnvioDetalle->insert($datosRegistroEnvioDetalle);
									}
								}
							}
						}
					}
					else
					{
						//$fechaRegistro = new DateTime();

						$datosRegistroEnvio = ['crn_emp_id' => $_POST['idEmpresa'],
																	 'crn_fecha_envio' => $fechaEmision->format('Y-m-d'),
																	 //'crn_nombre_formato' => '',
																	 'crn_fecha_registro' => $fechaRegistro->format('Y-m-d'),
																	 'crn_hora_registro' => $fechaRegistro->format('H:i:s'),
																	 'crn_usu_id_creador' => $_SESSION[FE_USER_SESSION]['usu_id']];
						
						$idRetencionEnvio = $tblFctRetencionEnvio->insert($datosRegistroEnvio);

						if($idRetencionEnvio)
						{
							foreach($rsFctRetenciones as $item)
							{
								$rsFctRetencionesDetalle = $tblFctRetencionDetalle->getAll(['crd_cre_id' => $item['cre_id']]);

								if(count($rsFctRetencionesDetalle) > 0)
								{
									foreach ($rsFctRetencionesDetalle as $itemDetalle)
									{
										/*$datosRegistroEnvioDetalle = ['crd_crn_id' => $idRetencionEnvio,
																									'crd_emp_id' => $_POST['idEmpresa'],
																									'crd_cre_id' => $item['cre_id'],
																									'crd_fecha_envio' => $fechaEmision->format('Y-m-d'),
																									'crd_fecha_registro' => $fechaRegistro->format('Y-m-d'),
																									'crd_hora_registro' => $fechaRegistro->format('H:i:s')];*/

										$datosRegistroEnvioDetalle = ['cnd_crn_id' => $idRetencionEnvio,
																									'cnd_emp_id' => $_POST['idEmpresa'],
																									'cnd_cre_id' => $item['cre_id'],
																									'cnd_crd_id' => $itemDetalle['crd_id'],
																									'cnd_fecha_envio' => $fechaEmision->format('Y-m-d'),
																									'cnd_fecha_registro' => $fechaRegistro->format('Y-m-d'),
																									'cnd_hora_registro' => $fechaRegistro->format('H:i:s')];

										$tblFctRetencionEnvioDetalle->insert($datosRegistroEnvioDetalle);
									}
								}
							}
						}
					}

					//generar los archivos

					$tblFctTipoDocumento = new Facturacion_Ds_FctTipoDocumento();
    			$tblFctTipoMoneda = new Facturacion_Ds_FctTipoMoneda();

					$rsFctRetencionEnvio = $tblFctRetencionEnvio->getRow(['crn_id' => $idRetencionEnvio]);
					
					if($rsFctRetencionEnvio !== FALSE)
					{
						$tblEmpresa = new Empresas_Ds_Empresa();

						$rsEmpresa = $tblEmpresa->getRow(['emp_id' => $rsFctRetencionEnvio['crn_emp_id']]);

						$rsFctRetencionEnvioDetalle = $tblFctRetencionEnvioDetalle->getListaDetalle($idRetencionEnvio);

						$nombreArhivo = $rsEmpresa['emp_ruc'].'-20-'.$fechaEmision->format('Ymd'). '-1';

						if(count($rsFctRetencionEnvioDetalle) > 0)
						{
							@unlink(DIR_FACTURACION_RETENCIONES.DS.$nombreArhivo.'.txt');
							@unlink(DIR_FACTURACION_RETENCIONES.DS.$nombreArhivo.'.zip');

							$archivo = fopen(DIR_FACTURACION_RETENCIONES.DS.$nombreArhivo.'.txt', 'a+');
							//var_dump($rsFctRetencionEnvioDetalle);
							if($archivo)
							{								
								foreach($rsFctRetencionEnvioDetalle as $itemDetalle)
								{//var_dump($itemDetalle);
									$listaDatos = [];
									
									$listaDatos[] = '6';
									$listaDatos[] = $itemDetalle['cre_serie'];
									$listaDatos[] = $itemDetalle['cre_codigo'];

									$fechaEmision = DateTime::createFromFormat('Y-m-d', $itemDetalle['cre_fecha_emision']);

									$listaDatos[] = $fechaEmision->format('d/m/Y');
									$listaDatos[] = $itemDetalle['cre_cli_nro_documento'];
									$listaDatos[] = $itemDetalle['cre_cli_tdc_id'];
									$listaDatos[] = $itemDetalle['cre_cli_nombre'];
									$listaDatos[] = $itemDetalle['cre_regimen'];
									$listaDatos[] = $itemDetalle['cre_tasa_retencion'];
									$listaDatos[]	= $itemDetalle['cre_importe_total_retenido'];
									$listaDatos[]	= $itemDetalle['cre_importe_total_pagado'];

									$rsFctTipoDocumento = $tblFctTipoDocumento->getRow(['tdd_id' => $itemDetalle['crd_tdd_id']]);

									$listaDatos[]	= $rsFctTipoDocumento['tdd_codigo'];
									$listaDatos[]	= $itemDetalle['crd_serie'];
									$listaDatos[]	= $itemDetalle['crd_codigo'];

									$fechaEmisionRelacionado = DateTime::createFromFormat('Y-m-d', $itemDetalle['crd_fecha_emision']);

									$listaDatos[]	= $fechaEmisionRelacionado->format('d/m/Y');
									$listaDatos[]	= $itemDetalle['crd_importe_total'];

									$rsTipoMoneda = $tblFctTipoMoneda->getRow(['tim_id' => $itemDetalle['crd_tim_id']]);

									$listaDatos[]	= $rsTipoMoneda['tim_codigo'];

									$fechaPago = DateTime::createFromFormat('Y-m-d', $itemDetalle['crd_fecha_pago']);

									$listaDatos[]	= $fechaPago->format('d/m/Y');
									$listaDatos[]	= $itemDetalle['crd_numero_pago'];
									$listaDatos[]	= $itemDetalle['crd_importe_pago'];
									$listaDatos[]	= $rsTipoMoneda['tim_codigo'];
									$listaDatos[]	= $itemDetalle['crd_importe_soles'];

									$fechaRetencion = DateTime::createFromFormat('Y-m-d', $itemDetalle['crd_fecha_retencion']);
											
									$listaDatos[]	= $fechaRetencion->format('d/m/Y');
									$listaDatos[]	= $itemDetalle['crd_importe_total_soles'];

									if($itemDetalle['crd_tim_id'] != 1) //diferente a la moneda nacional
									{
										$rsTipoMonedaCambio = $tblFctTipoMoneda->getRow(['tim_id' => $itemDetalle['cre_tim_id_cambio']]);

										$listaDatos[] = $rsTipoMonedaCambio['tim_codigo'];
										$listaDatos[] = $itemDetalle['cre_monto_cambio'];
										$listaDatos[]	= $fechaPago->format('d/m/Y');
									}

									$textoPlano =  implode('|', $listaDatos) . "\r\n";
										
									fwrite($archivo, $textoPlano);
								}

								fclose($archivo);

								$zip = new \ZipArchive();
					      $zip->open(DIR_FACTURACION_RETENCIONES.DS.$nombreArhivo.'.zip', \ZipArchive::CREATE);      
					      $zip->addFile(DIR_FACTURACION_RETENCIONES.DS.$nombreArhivo.'.txt', $nombreArhivo.'.txt');      
					      $zip->close();

					      $tblFctRetencionEnvio->update(['crn_nombre_formato' => $nombreArhivo], ['conditions' => 'crn_id = ?', 'bind' => [$idRetencionEnvio]]);					      

								$status = 2;

								$data = Retenciones_Fe_Wgt_ContenidoRetencionEnvio::render($idRetencionEnvio);
							}
							else
							{
								$error = 'No se puede crear el archivo TXT';
							}
						}
						else
						{
							$error = 'No hay item para generar el archivo';
						}
					}
					else
					{
						$error = 'Error interno al generar archivos';
					}

				}
				else
				{
					$error = 'No hay items para generar el archivo';
				}
			}

			$response = ['status' => $status, 'data' => $data, 'error' => $error];
			echo json_encode($response);
			exit();
		}

		public function jsonEmpresas()
    {
      header('Content-Type: application/json');

      $tblEmpresa = new Personas_Ds_PersonaEmpresa();      

      $rsEmpresas = $tblEmpresa->getEmpresasEntornoTrabajoPersona();

      $jsonEmpresas = [];

      if(count($rsEmpresas) > 0)
      {
        foreach ($rsEmpresas as $empresa)
        {
          $jsonEmpresas[] = ['id' => $empresa['emp_id'], 'name' => $empresa['emp_nombre']];
        }
      }

      echo json_encode($jsonEmpresas);
    }

    public function verDatosEnvio()
    {
    	echo Retenciones_Fe_Wgt_ContenidoDatosEnvioRetencion::render();
    }
	}