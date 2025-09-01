<?php
/* Class que agrupa procesos */

class Asistencia_Fe_Svc_ProcesosListadoPermisos
{
    public function listadoPermiso()
    {
        $callback = $_GET['callback'];

        if ($_POST['params'] != '') {
           // $_SESSION['mod_asistencia']['listado_permisos']['filters'] = $_POST['params'];

            //$params = json_decode($_POST['params']);
        }

        $tblPersonaPermiso = new Personas_Ds_PersonaPermiso();

        //$tipoUsuarioModulo = (new Usuarios_Ds_UsuarioEmpresaLocalidadModuloPermiso())->getTipoUsuario($_SESSION[FE_USER_SESSION]['usu_id'], $_SESSION[FE_USER_SESSION]['__persona_empresa_entorno_trabajo']['emp_id'], $_SESSION[FE_USER_SESSION]['__persona_empresa_organizacion_entorno_trabajo']['emo_loc_id'], MOD_SUB_LISTADO_PERMISOS);
        
        $rsPersonaPermisos = $tblPersonaPermiso->getListadoPermisosNuevo($_POST);

        $listadoPermisos = [];
        
        if (count($rsPersonaPermisos['rs']) > 0) {
        	foreach ($rsPersonaPermisos['rs'] as $item) {
        		$estado = '';
        		$tool = '<a id="tool' . $item['pep_id'] . '" class="mdl-button mdl-js-button mdl-button--icon">
        					<i class="material-icons">more_vert</i>
        				</a>
        				<ul class="mdl-menu mdl-menu--bottom-left mdl-js-menu mdl-js-ripple-effect mdl-menu__main-top-_ext" for="tool' . $item['pep_id'] . '">';
        		
        		$tool .= '<li class="mdl-menu__item"><a class="PP_lnkVerItem" data-idpermiso="' . $item['pep_id'] . '" href="#"><i class="material-icons">assignment</i> <span>Ver</span></a></li>';
        		
        		if ($item['pep_estado'] == 1) { // Ingresado
        			$estado = 'Pendiente';
        			
        			if ($item['pep_tpe_id'] == ID_VIAJE_COMISION) {
        				if ($tipoUsuarioModulo == 3) {
        					$tool .= '<li class="mdl-menu__item mdl-menu__item--full-bleed-divider"><a class="PP_lnkAccionesItem" data-idpermiso="' . $item['pep_id'] . '" href="#"><i class="material-icons">settings_applications</i> <span>Acciones</span></a></li>';
        					$tool .= '<li class="mdl-menu__item"><a class="PP_lnkAnularItem" data-idpermiso="' . $item['pep_id'] . '" href="#"><i class="material-icons">remove_circle</i> <span>Anular</span></a></li>';
        				
        				} else {
        					$tool .= '<li class="mdl-menu__item mdl-menu__item--full-bleed-divider" disabled><p><i class="material-icons">settings_applications</i> <span>Acciones</span></p></li>';
        					$tool .= '<li class="mdl-menu__item" disabled><p><i class="material-icons">remove_circle</i> <span>Anular</span></p></li>';
			                        }
			                    } else {
			                        $tool .= '<li class="mdl-menu__item mdl-menu__item--full-bleed-divider"><a class="PP_lnkAccionesItem" data-idpermiso="' . $item['pep_id'] . '" href="#"><i class="material-icons">settings_applications</i> <span>Acciones</span></a></li>';
			                        $tool .= '<li class="mdl-menu__item"><a class="PP_lnkAnularItem" data-idpermiso="' . $item['pep_id'] . '" href="#"><i class="material-icons">remove_circle</i> <span>Anular</span></a></li>';
			                    }
			                } elseif ($item['pep_estado'] == 2) { // Aprobado
			                    $estado = 'Aprobado';
			                    $tool .= '<li class="mdl-menu__item mdl-menu__item--full-bleed-divider" disabled><p><i class="material-icons">settings_applications</i> <span>Acciones</span></p></li>';
			
			                    if ($item['pep_tpe_id'] == ID_VIAJE_COMISION) {
			                        if ($tipoUsuarioModulo == 3) {
			                            $tool .= '<li class="mdl-menu__item"><a class="PP_lnkAnularItem" data-idpermiso="' . $item['pep_id'] . '" href="#"><i class="material-icons">remove_circle</i> <span>Anular</span></a></li>';
			                        } else {
			                            $tool .= '<li class="mdl-menu__item"><p><i class="material-icons">remove_circle</i> <span>Anular</span></p></li>';
			                        }
			                    } else {
			                        $tool .= '<li class="mdl-menu__item"><a class="PP_lnkAnularItem" data-idpermiso="' . $item['pep_id'] . '" href="#"><i class="material-icons">remove_circle</i> <span>Anular</span></a></li>';
			                    }
			                } elseif ($item['pep_estado'] == 3) { // Rechazado
			                    $estado = 'Rechazado';
			                    $tool .= '<li class="mdl-menu__item mdl-menu__item--full-bleed-divider" disabled><p><i class="material-icons">settings_applications</i> <span>Acciones</span></p></li>';
			                    $tool .= '<li disabled class="mdl-menu__item"><p><i class="material-icons">remove_circle</i> <span>Anular</span></p></li>';
			                } elseif ($item['pep_estado'] == 4) { // Anulado
			                    $estado = 'Anulado';
			                    $tool .= '<li class="mdl-menu__item mdl-menu__item--full-bleed-divider" disabled><p><i class="material-icons">settings_applications</i> <span>Acciones</span></p></li>';
			                    $tool .= '<li disabled class="mdl-menu__item"><p><i class="material-icons">remove_circle</i> <span>Anulado</span></p></li>';
			                }
			
			                $tool .= '</ul>';
			
			                $listadoPermisos[] = [
			                    'tool'              => $tool,
			                    'nombre'            => ucwords(mb_strtolower($item['prs_nombres'])),
			                    'apellido_paterno'  => ucwords(mb_strtolower($item['prs_apellido_paterno'])),
			                    'apellido_materno'  => ucwords(mb_strtolower($item['prs_apellido_materno'])),
			                    'dni'               => $item['prs_doi_numero'],
			                    'permiso_id'        => $item['pep_id'],
			                    'permiso_tipo'      => $item['tpe_nombre'],
			                    'fecha_inicio'      => $item['pep_fecha_inicio'],
			                    'hora_inicio'       => $item['pep_hora_inicio'],
			                    'fecha_fin'         => $item['pep_fecha_fin'],
			                    'hora_fin'          => $item['pep_hora_fin'],
			                    'permiso_estado'    => $estado,
			                    'localidad'         => $item['loc_nombre']
			                ];
	            	
	               
	            }
	        }

        $response = ['data' => $listadoPermisos, 'count' => $rsPersonaPermisos['total']];

        echo $callback . '(' . json_encode($response) . ')';
    }


    public function descargarExcelPermisos()
    {
        $params = $_SESSION['mod_asistencia']['listado_permisos']['filters'];

        if ($params != '') {
            $params = json_decode($params);
        }
        
        foreach ($params as $indice => $valor) {
			if (isset($valor->take)) {
				unset($params[$indice]->take);
				
			}
			if (isset($valor->pageSize)) {
				unset($params[$indice]->pageSize);
				
			}
			
		}
		
        
        $tipoUsuarioModulo = (new Usuarios_Ds_UsuarioEmpresaLocalidadModuloPermiso())->getTipoUsuario($_SESSION[FE_USER_SESSION]['usu_id'], $_SESSION[FE_USER_SESSION]['__persona_empresa_entorno_trabajo']['emp_id'], $_SESSION[FE_USER_SESSION]['__persona_empresa_organizacion_entorno_trabajo']['emo_loc_id'], MOD_SUB_LISTADO_PERMISOS);

        $tblPersonaPermiso = new Personas_Ds_PersonaPermiso();
        
        $rsPersonaPermisos = $tblPersonaPermiso->getListadoPermisos($params, $tipoUsuarioModulo);

        $xlsCreador = $_SESSION[FE_USER_SESSION]['__persona']['prs_nombres'] . ' ' . $_SESSION[FE_USER_SESSION]['__persona']['prs_apellido_paterno'];
        $xlsTitle = 'Listado de permisos según los filtros realizados.';
        $xlsCategory = 'Listado de permisos.';

        // Create new PHPExcel object
        $objPHPExcel = new PHPExcel();

        // Set document properties
        $objPHPExcel->getProperties()->setCreator($xlsCreador)
            ->setLastModifiedBy($xlsCreador)
            ->setTitle($xlsTitle)
            ->setSubject($xlsTitle)
            ->setDescription($xlsTitle)
            ->setKeywords($xlsCategory)
            ->setCategory($xlsCategory);

        $objPHPExcel->getDefaultStyle()->getFont()->setName('Arial')->setSize(9);

        //add info principal
        /*$objPHPExcel->setActiveSheetIndex(0)
									->setCellValue('A1', 'Empresa:')
									->setCellValue('B1', $_SESSION[FE_USER_SESSION]['__persona_empresa_entorno_trabajo']['emp_nombre'])
									->setCellValue('A2', 'Nro Semana:')
									->setCellValue('B2', $rsPeriodoSemana['pds_numero'].' - '.$fechaSemanaInicio->format('d/m/Y').' al '.$fechaSemanaFin->format('d/m/Y'));
			*/
        // Add titutlo
        $objPHPExcel->setActiveSheetIndex(0)
            ->setCellValue('A1', 'DNI')
            ->setCellValue('B1', 'Apellido Paterno')
            ->setCellValue('C1', 'Apellido Materno')
            ->setCellValue('D1', 'Nombres')
            ->setCellValue('E1', 'Tipo permiso')
            ->setCellValue('F1', 'Fecha Inicio')
            ->setCellValue('G1', 'Hora Inicio')
            ->setCellValue('H1', 'Fecha Fin')
            ->setCellValue('I1', 'Hora Fin')
            ->setCellValue('J1', 'Estado')
            ->setCellValue('K1', 'Localidad')
            ->setCellValue('L1', 'Motivo');

        $objPHPExcel->getActiveSheet()->getStyle('A1:L1')->getFont()->setBold(true);

        $objPHPExcel->getActiveSheet()->getColumnDimension('A')->setAutoSize(true);
        $objPHPExcel->getActiveSheet()->getColumnDimension('B')->setAutoSize(true);
        $objPHPExcel->getActiveSheet()->getColumnDimension('C')->setAutoSize(true);
        $objPHPExcel->getActiveSheet()->getColumnDimension('D')->setAutoSize(true);
        $objPHPExcel->getActiveSheet()->getColumnDimension('E')->setAutoSize(true);
        $objPHPExcel->getActiveSheet()->getColumnDimension('F')->setAutoSize(true);
        $objPHPExcel->getActiveSheet()->getColumnDimension('G')->setAutoSize(true);
        $objPHPExcel->getActiveSheet()->getColumnDimension('H')->setAutoSize(true);
        $objPHPExcel->getActiveSheet()->getColumnDimension('I')->setAutoSize(true);
        $objPHPExcel->getActiveSheet()->getColumnDimension('J')->setAutoSize(true);
        $objPHPExcel->getActiveSheet()->getColumnDimension('K')->setAutoSize(true);
        $objPHPExcel->getActiveSheet()->getColumnDimension('L')->setAutoSize(true);


        if (count($rsPersonaPermisos['rs']) > 0) {
            $rowsIni = 2;

            foreach ($rsPersonaPermisos['rs'] as $item) {
                if ($item['pep_estado'] == 1) //ingresado
                {
                    $estado = 'Ingresado';
                } elseif ($item['pep_estado'] == 2) // Aprobado
                {
                    $estado = 'Aprobado';
                } elseif ($item['pep_estado'] == 3) //rechazado
                {
                    $estado = 'rechazado';
                } elseif ($item['pep_estado'] == 4) //Anulado
                {
                    $estado = 'Anulado';
                }

                //if ($item['pep_fecha_inicio'] != '' && $item['pep_hora_inicio'] != '') {
                if ($item['pep_fecha_inicio'] != '') {
                    $fechaInicio = new DateTime($item['pep_fecha_inicio'] . ' ' . $item['pep_hora_inicio']);

                    $fechaInicioFormat = $fechaInicio->format('d/m/Y');
                    $horaInicioFormat = $fechaInicio->format('g:i:s a');
                } else {
                    $fechaInicioFormat = '';
                    $horaInicioFormat = '';
                }

                //if ($item['pep_fecha_fin'] != '' && $item['pep_hora_fin'] != '') {
                if ($item['pep_fecha_fin'] != '') {
                    $fechaFin = new DateTime($item['pep_fecha_fin'] . ' ' . $item['pep_hora_fin']);

                    $fechaFinFormat = $fechaFin->format('d/m/Y');
                    $horaFinFormat = $fechaFin->format('g:i:s a');
                } else {
                    $fechaFinFormat = '';
                    $horaFinFormat = '';
                }

                $objPHPExcel->setActiveSheetIndex(0)
                    ->setCellValueExplicit('A' . $rowsIni, $item['prs_doi_numero'], PHPExcel_Cell_DataType::TYPE_STRING)
                    ->setCellValue('B' . $rowsIni, ucwords(mb_strtolower($item['prs_apellido_paterno'])))
                    ->setCellValue('C' . $rowsIni, ucwords(mb_strtolower($item['prs_apellido_materno'])))
                    ->setCellValue('D' . $rowsIni, ucwords(mb_strtolower($item['prs_nombres'])))
                    ->setCellValue('E' . $rowsIni, ucwords(mb_strtolower($item['tpe_nombre'])))
                    ->setCellValue('F' . $rowsIni, $fechaInicioFormat)
                    ->setCellValue('G' . $rowsIni, $horaInicioFormat)
                    ->setCellValue('H' . $rowsIni, $fechaFinFormat)
                    ->setCellValue('I' . $rowsIni, $horaFinFormat)
                    ->setCellValue('J' . $rowsIni, ucwords(mb_strtolower($estado)))
                    ->setCellValue('K' . $rowsIni, ucwords(mb_strtolower($item['loc_nombre'])))
                    ->setCellValue('L' . $rowsIni, ucwords($item['pep_motivo']));

                $rowsIni++;
            }
        }

        //nombre xlsx
        $fechaGeneracion = new DateTime();

        $nombreXlsx = 'listado-de-permisos-' . $fechaGeneracion->format('U');

        // Rename worksheet
        //$objPHPExcel->getActiveSheet()->setTitle('Dsctos');
        // Set active sheet index to the first sheet, so Excel opens this as the first sheet
        $objPHPExcel->setActiveSheetIndex(0);
        // Redirect output to a client’s web browser (Excel2007)
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment;filename="' . $nombreXlsx . '.xlsx"');
        header('Cache-Control: max-age=0');
        // If you're serving to IE 9, then the following may be needed
        header('Cache-Control: max-age=1');
        // If you're serving to IE over SSL, then the following may be needed
        header('Expires: Mon, 26 Jul 1997 05:00:00 GMT'); // Date in the past
        header('Last-Modified: ' . gmdate('D, d M Y H:i:s') . ' GMT'); // always modified
        header('Cache-Control: cache, must-revalidate'); // HTTP/1.1
        header('Pragma: public'); // HTTP/1.0
        $objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel2007');
        ob_end_clean();
        $objWriter->save('php://output');
        exit;
    }

    public function contenidoVerPermiso()
    {
        echo Asistencia_Fe_Wgt_ContenidoVerPermiso::render();
    }

    public function contenidoAccionesPermiso()
    {
        echo Asistencia_Fe_Wgt_ContenidoAccionesPermiso::render();
    }

    public function procesarPermiso()
    {
        header('Content-Type: application/json');

        if ($_POST['RP_iptAccion'] == '') {
            $error['RP_iptAccion'] = 'Seleccione un opción';
        }

        if ($_POST['RP_iptIdPermiso'] == '') {
            $error['RP_iptIdPermiso'] = 'No esta defindo el permiso';
        }

        if (count($error) > 0) {
            $response = ['status' => 1, 'error' => $error];
            echo json_encode($response);
            exit();
        }

        $tblPersonaPermiso = new Personas_Ds_PersonaPermiso();

        $fechaAccion = new DateTime();

        $dataPermiso = [
            'pep_estado' => $_POST['RP_iptAccion'],
            'pep_fecha_accion' => $fechaAccion->format('Y-m-d'),
            'pep_hora_accion' => $fechaAccion->format('H:i:s'),
            'pep_comentario'    => $_POST['RP_iptMotivoEdit']
        ];

        $tblPersonaPermiso->update($dataPermiso, ['conditions' => 'pep_id = ?', 'bind' => [$_POST['RP_iptIdPermiso']]]);

        if ($_POST['RP_iptAccion'] == 2) {
            $estado = HITO_ASISTENCIA_PERMISO_APROBADO;
        } elseif ($_POST['RP_iptAccion'] == 3) {
            $estado = HITO_ASISTENCIA_PERMISO_RECHAZADO;
        }

        //registro sucesos
        global $scs;

        //registro notificacion
        global $ntf;

        /*registrar suceso*/ //ojo con los datos de empresa y almacen
        $idSuceso = $scs->registrarSuceso(PROC_ASISTENCIA_PERMISO, $_POST['RP_iptIdPermiso'], $estado, $_SESSION[FE_USER_SESSION]['__persona_empresa']['emp_id'], $_SESSION[FE_USER_SESSION]['__persona_empresa_area']['ema_id']);

        if ($idSuceso !== FALSE) {
            $rsPersonaPermiso = $tblPersonaPermiso->getRow(['pep_id' => $_POST['RP_iptIdPermiso']]);

            if ($rsPersonaPermiso !== FALSE) {
                //if($rsPersonaPermiso['pep_tpe_id'] == 5 || $rsPersonaPermiso['pep_tpe_id'] == 6)
                if ($rsPersonaPermiso['pep_tpe_id'] == 6) {
                    //enviar los correos respectivos					
                    exec('php -f ' . DOC_ROOT . DS . 'crud' . DS . "crudSendMailPermisosVacacionesViajeComisionAsistente.php " . $_POST['RP_iptIdPermiso'] . " >/dev/null 2>&1 &");
                }
            }

            $ntf->notificarAccionPermiso($idSuceso, $_POST['RP_iptIdPermiso'], $estado);
        }


        $response = ['status' => 2];
        echo json_encode($response);
        exit();
    }

    public function anularPermiso()
    {
        header('Content-Type: application/json');

        if ($_POST['idPermiso'] != '') {
            $tblPersonaPermiso = new Personas_Ds_PersonaPermiso();

            $fechaHoy = new DateTime();

            $dataUpdate = [
                'pep_estado' => 4,
                'pep_fecha_accion' => $fechaHoy->format('Y-m-d'),
                'pep_hora_accion' => $fechaHoy->format('H:i:s')
            ];

            $tblPersonaPermiso->update($dataUpdate, ['conditions' => 'pep_id = ?', 'bind' => [$_POST['idPermiso']]]);

            //registro sucesos
            global $scs;
            global $ntf;

            /*registrar suceso*/ //ojo con los datos de empresa y almacen
            $idSuceso = $scs->registrarSuceso(PROC_ASISTENCIA_PERMISO, $_POST['idPermiso'], HITO_ASISTENCIA_PERMISO_ANULADO, $_SESSION[FE_USER_SESSION]['__persona_empresa']['emp_id'], $_SESSION[FE_USER_SESSION]['__persona_empresa_area']['ema_id']);

            if ($idSuceso !== FALSE) {
                $ntf->notificarAlunacionPermiso($idSuceso, $_POST['idPermiso']);
            }
        }

        $response = ['status' => 2];
        echo json_encode($response);
        exit();
    }
}
