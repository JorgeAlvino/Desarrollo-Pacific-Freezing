<?php

class Verify_Fe_Main
{
    public function render()
    {
        $volt = new Volt();

        $fecha = new DateTime();
        $volt->fechaHora = $fecha->format('d/m/Y H:i:s');
        $volt->response = 1;

        if (count($_GET) != 2) {
            $volt->message = 'URL no válida.';
            echo ($volt->render(VERIFY_FE_DIR . DS . 'tpl' . DS . 'response.tpl'));
            exit();
        }

        if (!isset($_GET['user']) || !isset($_GET['token'])) {
            $volt->message = 'Parámetros incorrectos.';
            echo ($volt->render(VERIFY_FE_DIR . DS . 'tpl' . DS . 'response.tpl'));
            exit();
        }

        try {
            $sql = new Fw_Ds_Select();
            $sql->select()
                ->from(array('us' => TBL_USUARIO), array('usu_id', 'usu_usuario', 'usu_verificado_en'))
                ->joinInner(array('ps' => TBL_PERSONA), 'us.usu_prs_id = ps.prs_id', array('prs_id', 'prs_doi_numero'))
                ->where('prs_doi_numero = ?', ftnDecrypt($_GET['user'], APP_ENCRYPT_KEY, true))
                ->where('usu_token = ?', ftnDecrypt($_GET['token'], APP_ENCRYPT_KEY, true));

            $sql->prepare();

            $user = $sql->fetchRow();
        } catch (\Throwable $th) {
            $volt->message = 'Error al verificar los datos. Intentar nuevamente o comunicarse con soporte.';
            echo ($volt->render(VERIFY_FE_DIR . DS . 'tpl' . DS . 'response.tpl'));
            exit();
        }

        if ($user === false) {
            $volt->message = 'Datos incorrectos.';
            echo ($volt->render(VERIFY_FE_DIR . DS . 'tpl' . DS . 'response.tpl'));
            exit();
        }

        if ($user['usu_verificado_en'] != null) {
            $volt->message = 'El enlace de activación ha sido usado anteriormente o el usuario ya ha sido validado.';
            echo ($volt->render(VERIFY_FE_DIR . DS . 'tpl' . DS . 'response.tpl'));
            exit();
        }

        try {
            $userUpdate = (new R())->update(TBL_USUARIO, ['usu_verificado_en' => (new DateTime())->format('Y-m-d H:i:s')], 'usu_id', $user['usu_id']);

            if ($userUpdate == false) {
                $volt->message = 'Error al actualizar los datos.';
                echo ($volt->render(VERIFY_FE_DIR . DS . 'tpl' . DS . 'response.tpl'));
                exit();
            }

            $volt->response = 2;
            $volt->message = 'Validación realizada con éxito.';
            echo ($volt->render(VERIFY_FE_DIR . DS . 'tpl' . DS . 'response.tpl'));
            exit();
        } catch (\Throwable $th) {
            $volt->message = 'Error al validar el usuario. Intentar nuevamente o comunicarse con soporte.';
            echo ($volt->render(VERIFY_FE_DIR . DS . 'tpl' . DS . 'response.tpl'));
            exit();
        }
    }
}
