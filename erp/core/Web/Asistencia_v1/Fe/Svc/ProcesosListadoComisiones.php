<?php
/* Class que agrupa procesos */

class Asistencia_Fe_Svc_ProcesosListadoComisiones
{
    public function listadoComision()
    {
        header('Content-Type: application/json');

        $callback = $_GET['callback'];

        if ($_POST['params'] != '') {
            $_SESSION['mod_asistencia']['listado_comision']['filters'] = $_POST['params'];
            $params = json_decode($_POST['params']);
        }

        $tblComision = new Asistencia_Ds_PersonaAsistenciaComision();

        $tblUsuario = new Usuarios_Ds_Usuario();
        $rsUsuario = $tblUsuario->getRow(['usu_id' => $_SESSION[FE_USER_SESSION]['usu_id']]);
        if ($rsUsuario['usu_nuevo_permiso'] == 0) {
            $tipoUsuarioModulo = (new Usuarios_Ds_UsuarioModulo())->getTipoUsuario($_SESSION[FE_USER_SESSION]['usu_id'], MOD_SUB_LISTADO_COMISIONES);
        } elseif ($rsUsuario['usu_nuevo_permiso'] == 1) {
            $tipoUsuarioModulo = (new Usuarios_Ds_UsuarioEmpresaLocalidadModuloPermiso())->getTipoUsuario($_SESSION[FE_USER_SESSION]['usu_id'], $_SESSION[FE_USER_SESSION]['__persona_empresa_entorno_trabajo']['emp_id'], $_SESSION[FE_USER_SESSION]['__persona_empresa_organizacion_entorno_trabajo']['emo_loc_id'], MOD_SUB_LISTADO_COMISIONES);
        }

        if ($_SESSION[FE_USER_SESSION]['usu_id'] == 1) {
            $rsComisiones = $tblComision->getListadoComisionesAdministrador($params);
        } else {
        	if($tipoUsuarioModulo == 1){
        		 $rsComisiones = $tblComision->getListadoComisionesUsuarioBasico($params);
        	}elseif ($tipoUsuarioModulo == 2) {
                $rsComisiones = $tblComision->getListadoComisionesSupervisor($params);
            } elseif ($tipoUsuarioModulo == 3) {
                $rsComisiones = $tblComision->getListadoComisionesAdministrador($params);
            }
        }

        $listadoComisiones = [];

        if (count($rsComisiones['rs']) > 0) {
            foreach ($rsComisiones['rs'] as $item) {

                $estado = '';

                $tool = '<a id="tool' . $item['pac_id'] . '" class="mdl-button mdl-js-button mdl-button--icon">
            				<i class="material-icons">more_vert</i>
          				</a>
          				<ul class="mdl-menu mdl-menu--bottom-left mdl-js-menu mdl-js-ripple-effect mdl-menu__main-top-_ext" for="tool' . $item['pac_id'] . '">';

                $tool .= '<li class="mdl-menu__item"><a class="AC_lnkVerComision" data-idcomision="' . $item['pac_id'] . '" href="#"><i class="material-icons">assignment</i> <span>Ver</span></a></li>';

                if ($item['pac_estado'] == 0) //ingresado
                {
                    $estado = 'Ingresado';
                    //$tool.= '<li class="mdl-menu__item mdl-menu__item--full-bleed-divider"><a class="AC_lnkAprobarComision" data-idcomision="'.$item['pac_id'].'" href="#"><i class="material-icons">assignment_turned_in</i> <span>Aprobar</span></a></li>';
                    $tool .= '<li disabled class="mdl-menu__item mdl-menu__item--full-bleed-divider"><p><i class="material-icons">assignment_turned_in</i> <span>Ingresado</span></p></li>';
                    $tool .= '<li class="mdl-menu__item"><a class="PC_lnkRechazarComision" data-idcomision="' . $item['pac_id'] . '" href="#"><i class="material-icons">remove_circle</i> <span>Rechazar</span></a></li>';
                } elseif ($item['pac_estado'] == 1) // Aprobado
                {
                    $estado = 'Aprobado';
                    $tool .= '<li disabled class="mdl-menu__item mdl-menu__item--full-bleed-divider"><p><i class="material-icons">assignment_turned_in</i> <span>Aprobado</span></p></li>';
                    $tool .= '<li disabled class="mdl-menu__item"><p><i class="material-icons">remove_circle</i> <span>Rechazar</span></p></li>';
                } elseif ($item['pac_estado'] == 2) // finalizado
                {
                    $estado = 'Finalizado';
                    $tool .= '<li disabled class="mdl-menu__item mdl-menu__item--full-bleed-divider"><p><i class="material-icons">assignment_turned_in</i> <span>Finalizado</span></p></li>';
                    $tool .= '<li disabled class="mdl-menu__item"><p><i class="material-icons">remove_circle</i> <span>Rechazado</span></p></li>';
                } elseif ($item['pac_estado'] == 3) // Rechazado
                {
                    $estado = 'Rechazado';
                    $tool .= '<li disabled class="mdl-menu__item mdl-menu__item--full-bleed-divider"><p><i class="material-icons">assignment_turned_in</i> <span>Ingresado</span></p></li>';
                    $tool .= '<li disabled class="mdl-menu__item"><p><i class="material-icons">remove_circle</i> <span>Rechazado</span></p></li>';
                }

                $tool .= '</ul>';

                $listadoComisiones[] = array(
                    'tool' => $tool,
                    'comision_id' => $item['pac_id'],
                    'persona_id' => $item['prs_id'],
                    'documento_identidad' => $item['prs_doi_numero'],
                    'apellido_paterno' => ucwords(mb_strtolower($item['prs_apellido_paterno'])),
                    'apellido_materno' => ucwords(mb_strtolower($item['prs_apellido_materno'])),
                    'nombres' => ucwords(mb_strtolower($item['prs_nombres'])),
                    'motivo' => bmgRecortar($item['pac_motivo'], 80),
                    'f_registro' => $item['pac_fecha_registro'],
                    'h_inicio' => $item['pac_hora_inicio'],
                    'h_fin' => $item['pac_hora_fin'],
                    'estado' => $estado,
                    'localidad' => $item['loc_nombre']
                );
            }
        }

        $response = array('data' => $listadoComisiones, 'count' => $rsComisiones['total']);

        echo $callback . '(' . json_encode($response) . ')';
    }


    public function descargarExcelComisiones()
    {
        $params = $_SESSION['mod_asistencia']['listado_comision']['filters'];

        if ($params != '') {
            $params = json_decode($params);
        }

        $tblUsuario = new Usuarios_Ds_Usuario();
        $rsUsuario = $tblUsuario->getRow(['usu_id' => $_SESSION[FE_USER_SESSION]['usu_id']]);
        if ($rsUsuario['usu_nuevo_permiso'] == 0) {
            $tipoUsuarioModulo = (new Usuarios_Ds_UsuarioModulo())->getTipoUsuario($_SESSION[FE_USER_SESSION]['usu_id'], MOD_SUB_LISTADO_COMISIONES);
        } elseif ($rsUsuario['usu_nuevo_permiso'] == 1) {
            $tipoUsuarioModulo = (new Usuarios_Ds_UsuarioEmpresaLocalidadModuloPermiso())->getTipoUsuario($_SESSION[FE_USER_SESSION]['usu_id'], $_SESSION[FE_USER_SESSION]['__persona_empresa_entorno_trabajo']['emp_id'], $_SESSION[FE_USER_SESSION]['__persona_empresa_organizacion_entorno_trabajo']['emo_loc_id'], MOD_SUB_LISTADO_COMISIONES);
        }

        $tblComision = new Asistencia_Ds_PersonaAsistenciaComision();

        if ($_SESSION[FE_USER_SESSION]['usu_id'] == 1) {
            $rsComisiones = $tblComision->getListadoComisionesAdministrador($params, true);
        } else {
            if ($tipoUsuarioModulo == 2) {
                $rsComisiones = $tblComision->getListadoComisionesSupervisor($params, true);
            } elseif ($tipoUsuarioModulo == 3) {
                $rsComisiones = $tblComision->getListadoComisionesAdministrador($params, true);
                //$rsComisiones = $tblComision->getListadoComisionesSupervisorAdministrador($params);
            }
        }

        $xlsCreador = $_SESSION[FE_USER_SESSION]['__persona']['prs_nombres'] . ' ' . $_SESSION[FE_USER_SESSION]['__persona']['prs_apellido_paterno'];
        $xlsTitle = 'Listado de comisiones según los filtros realizados.';
        $xlsCategory = 'Listado de comisiones.';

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

        // Add titutlo
        $objPHPExcel->setActiveSheetIndex(0)
            ->setCellValue('A1', 'Nro')
            ->setCellValue('B1', 'DNI')
            ->setCellValue('C1', 'Apellido Paterno')
            ->setCellValue('D1', 'Apellido Materno')
            ->setCellValue('E1', 'Nombre')
            ->setCellValue('F1', 'Fecha registro')
            ->setCellValue('G1', 'Hora salida')
            ->setCellValue('H1', 'Hora regreso')
            ->setCellValue('I1', 'Estado')
            ->setCellValue('J1', 'Localidad')
            ->setCellValue('K1', 'motivo');

        $objPHPExcel->getActiveSheet()->getStyle('A1:K1')->getFont()->setBold(true);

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

        if (count($rsComisiones['rs']) > 0) {
            $rowsIni = 2;

            foreach ($rsComisiones['rs'] as $item) {

                if ($item['pac_fecha_registro'] != '' && $item['pac_hora_inicio'] != '') {
                    $fechaRegistro = new DateTime($item['pac_fecha_registro'] . ' ' . $item['pac_hora_inicio']);

                    $fechaRegistroFormat = $fechaRegistro->format('d/m/Y');
                    $horaInicioFormat = $fechaRegistro->format('g:i:s a');
                } else {
                    $fechaRegistroFormat = '';
                    $horaInicioFormat = '';
                }

                if ($item['pac_hora_fin'] != '') {
                    $fechaFin = new DateTime($item['pac_fecha_registro'] . ' ' . $item['pac_hora_fin']);

                    $fechaFinFormat = $fechaFin->format('d/m/Y');
                    $horaFinFormat = $fechaFin->format('g:i:s a');
                } else {
                    $fechaFinFormat = '';
                    $horaFinFormat = '';
                }

                if ($item['pac_estado'] == 0) //ingresado
                {
                    $estado = 'Ingresado';
                } elseif ($item['pac_estado'] == 1) // Aprobado
                {
                    $estado = 'Aprobado';
                } elseif ($item['pac_estado'] == 2) // finalizado
                {
                    $estado = 'Finalizado';
                } elseif ($item['pac_estado'] == 3) // Rechazado
                {
                    $estado = 'Rechazado';
                }

                $objPHPExcel->setActiveSheetIndex(0)
                    ->setCellValue('A' . $rowsIni, $item['pac_id'])
                    ->setCellValueExplicit('B' . $rowsIni, $item['prs_doi_numero'], PHPExcel_Cell_DataType::TYPE_STRING)
                    ->setCellValue('C' . $rowsIni, ucwords(mb_strtolower($item['prs_apellido_paterno'])))
                    ->setCellValue('D' . $rowsIni, ucwords(mb_strtolower($item['prs_apellido_materno'])))
                    ->setCellValue('E' . $rowsIni, ucwords(mb_strtolower($item['prs_nombres'])))
                    ->setCellValue('F' . $rowsIni, $fechaRegistroFormat)
                    ->setCellValue('G' . $rowsIni, $horaInicioFormat)
                    ->setCellValue('H' . $rowsIni, $horaFinFormat)
                    ->setCellValue('I' . $rowsIni, $estado)
                    ->setCellValue('J' . $rowsIni, $item['loc_nombre'])
                    ->setCellValueExplicit('K' . $rowsIni, $item['pac_motivo'], PHPExcel_Cell_DataType::TYPE_STRING);

                $rowsIni++;
            }
        }

        //nombre xlsx
        $fechaGeneracion = new DateTime();

        $nombreXlsx = 'listado-de-comisiones-' . $fechaGeneracion->format('U');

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

    public function contenidoVerComision()
    {
        echo Asistencia_Fe_Wgt_ContenidoVerComision::render();
    }

    public function  aprobarComision()
    {
        if ($_POST['idComision'] != '') {
            $tblComision = new Asistencia_Ds_PersonaAsistenciaComision();

            $tblComision->update(['pac_estado' => 1], ['conditions' => 'pac_id = ?', 'bind' => [$_POST['idComision']]]);

            //registro sucesos
            global $scs;

            //registro notificacion
            global $ntf;

            /*registrar suceso*/ //ojo con los datos de empresa y almacen
            $idSuceso = $scs->registrarSuceso(PROC_ASISTENCIA_COMISION, $_POST['idComision'], HITO_ASISTENCIA_COMISION_APROBADO, $_SESSION[FE_USER_SESSION]['__persona_empresa']['emp_id'], $_SESSION[FE_USER_SESSION]['__persona_empresa_area']['ema_id']);

            if ($idSuceso !== FALSE) {
                $ntf->notificarAprobacionComision($idSuceso, $_POST['idComision']);
            }
        }
    }

    public function  rechazarComision()
    {
        if ($_POST['idComision'] != '') {
            $tblComision = new Asistencia_Ds_PersonaAsistenciaComision();

            $tblComision->update(['pac_estado' => 3], ['conditions' => 'pac_id = ?', 'bind' => [$_POST['idComision']]]);

            //registro sucesos
            global $scs;

            //registro notificacion
            global $ntf;

            /*registrar suceso*/ //ojo con los datos de empresa y almacen
            $idSuceso = $scs->registrarSuceso(PROC_ASISTENCIA_COMISION, $_POST['idComision'], HITO_ASISTENCIA_COMISION_RECHAZADO, $_SESSION[FE_USER_SESSION]['__persona_empresa']['emp_id'], $_SESSION[FE_USER_SESSION]['__persona_empresa_area']['ema_id']);

            if ($idSuceso !== FALSE) {
                $ntf->notificarRechazoComision($idSuceso, $_POST['idComision']);
            }
        }
    }
}
