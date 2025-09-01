<?php

function generateRandomString($length = 10)
{
    $keyspace  = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
    $keyspaceLength = strlen($keyspace);
    $randomString = '';
    for ($i = 0; $i < $length; $i++) {
        $randomString .= $keyspace[rand(0, $keyspaceLength - 1)];
    }
    return $randomString;
}

$tblUsuario = new Usuarios_Ds_Usuario();

$rsUsuarios = $tblUsuario->getUsuariosPersonas();

foreach ($rsUsuarios as $key => $usuario) {
    if (in_array($usuario['usu_estado'], [0, 1])) {
        if ($usuario['prs_email_3'] != '') { //Tiene correo
            //1° generar el token
            $token = generateRandomString();

            //2° guardar el token encriptado en TBL_USUARIO
            $tblUsuario->update(array('usu_token' => $token), array('conditions' => 'usu_id = ?', 'bind' => array($usuario['usu_id'])));

            //3° generar el usuario
            $user = ftnEncrypt($usuario['prs_doi_numero'], APP_ENCRYPT_KEY, true);

            //4° Enviar el correo
            $mailer = new Fw_Fe_Svc_Mailer();

            $mailer->setAddress([[
                'email' => $usuario['prs_email_3'],
                'alias' => $usuario['prs_nombres'] . ' ' . $usuario['prs_apellido_paterno'] . ' ' . $usuario['prs_apellido_paterno'],
            ]]);
            $mailer->setSubject('Validación de usuario ERP');
            $mailer->setBodyHtml('Como medidas de seguridad, estamos dando de baja los usuarios inactivos.
                <br>Para evitar que su usuario sea dado de baja necesita validarlo mediante el siguiente enlace de activación:
                <br>' . BASE_WEB_ROOT . '/verify?user=' . $user . '&token=' . ftnEncrypt($token, APP_ENCRYPT_KEY, true));

            $mailer->sendMail();
        } else { //No tiene correo, entonces no podrán validar su usuario
        }
    }
    break;
}
