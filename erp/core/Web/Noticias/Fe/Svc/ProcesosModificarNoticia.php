<?php

class Noticias_Fe_Svc_ProcesosModificarNoticia
{

    public function contenidoEditarNoticiaDetalle()
    {
        (new Noticias_Fe_Wgt_ContenidoEditarNoticiaDetalle())->render();
    }

    public function modificarNoticia()
    {
        if ($_POST['RN_iptIdNoticia'] == '') {
            $error['RN_iptIdNoticia'] = 'Noticia no encontrada.';
        }

        if ($_POST['RN_iptTituloCabecera'] == '') {
            $error['RN_iptTituloCabecera'] = 'Ingrese un titulo.';
        }

        if ($_POST['RN_iptDescripcionCabecera'] == '') {
            $error['RN_iptDescripcionCabecera'] = 'Ingrese una descripción.';
        }

        if (count($error) > 0) {
            $response = ['status' => STATUS_FAIL, 'error' => $error];
            echo json_encode($response);
            exit();
        }

        $tblNoticia = new Noticias_Ds_Noticia();

        $dataNoticiaUpdate = [
            'not_titulo' => $_POST['RN_iptTituloCabecera'],
            'not_descripcion' => $_POST['RN_iptDescripcionCabecera'],
        ];

        $tblNoticia->update($dataNoticiaUpdate, ['conditions' => 'not_id = ?', 'bind' => [$_POST['RN_iptIdNoticia']]]);

        $response = ['status' => STATUS_OK];
        echo json_encode($response);
    }

    public function editarNoticiaDetalle()
    {
        header('Content-Type: application/json');

        if ($_POST['RN_iptIdNoticiaDetalle'] == '') {
            $error['RN_iptIdNoticiaDetalle'] = 'Item no encontrado.';
        }

        if ($_POST['RN_iptTipoNoticia'] == '') {
            $error['RN_iptTipoNoticia'] = 'Seleccione la prioridad.';
        }

        if ($_POST['LN_iptTituloNoticia'] == '') {
            $error['LN_iptTituloNoticia'] = 'Ingrese un titulo.';
        }

        if ($_POST['LN_iptDescripcionNoticia'] == '') {
            $error['LN_iptDescripcionNoticia'] = 'Ingrese una descripción.';
        }

        if (count($error) > 0) {
            $response = ['status' => STATUS_FAIL, 'error' => $error];
            echo json_encode($response);
            exit();
        }

        $tblNoticiaDetalle = new Noticias_Ds_NoticiaDetalle();

        $dataNoticiaDetalleUpdate = [
            'nod_tipo' => $_POST['RN_iptTipoNoticia'],
            'nod_titulo' => $_POST['LN_iptTituloNoticia'],
            'nod_descripcion' => $_POST['LN_iptDescripcionNoticia'],
        ];

        $tblNoticiaDetalle->update($dataNoticiaDetalleUpdate, ['conditions' => 'nod_id = ?', 'bind' => [$_POST['RN_iptIdNoticiaDetalle']]]);
        
        if ($_POST['NI_fileArchivoNombreUpload'] != '' && $_POST['NI_fileArchivoExtUpload'] != '' && $_POST['NI_fileArchivoTmp'] != '') {
        	
        	$tblNoticiaDetalleAdjunto = new Noticias_Ds_NoticiaDetalleAdjunto();

            $tblNoticiaDetalleAdjunto->update(['nda_eliminado' => 1], ['conditions' => 'nda_nod_id = ?', 'bind' => $_POST['RN_iptIdNoticiaDetalle']]);

            $fechaRegistro = new DateTime();

             $dataNoticiaDetalleAdjunto = [
                    'nda_nod_id'            => $_POST['RN_iptIdNoticiaDetalle'],
                    'nda_nombre'            => $_POST['NI_fileArchivoNombreUpload'],
                    'nda_extencion'         => $_POST['NI_fileArchivoExtUpload'],
                    'nda_fecha_registro'    => $fechaRegistro->format('Y-m-d'),
                    'nda_hora_registro'     => $fechaRegistro->format('H:i:s')
                ];

			$idNoticiaDetalleAdjunto = $tblNoticiaDetalleAdjunto->insert($dataNoticiaDetalleAdjunto);

            if ($idNoticiaDetalleAdjunto) {
                @rename(DATA_DIR . DS . 'file' . DS . 'tmp' . DS . $_POST['NI_fileArchivoTmp'], DATA_DIR . DS . 'file' . DS . 'noticia_detalle_adjunto' . DS . 'nda_' . $idNoticiaDetalleAdjunto . '.' . $_POST['NI_fileArchivoExtUpload']);
            }
        }

        $response = ['status' => STATUS_OK];
        echo json_encode($response);
    }
}
