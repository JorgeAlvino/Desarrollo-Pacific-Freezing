<?php

require_once(dirname(dirname(__FILE__)) . '/core/mysql_webapp.php');

//var_dump($argv);
$idIncidencia = $argv[1];

if ($idIncidencia != '') {
    //enviar correos a los asociados al módulo Helpdesk
    $tblUsuarioModulo = new Usuarios_Ds_UsuarioModulo();

    $rsPersonas = $tblUsuarioModulo->getUsuarioPersonaModulo(27);

    $rsPersonas[] = [
        'prs_email_3' => 'carlos@hostper.com',
        'prs_nombres' => 'root test correo',
    ];

    if (count($rsPersonas) > 0) {
        foreach ($rsPersonas as $itemPersona) {
            if ($itemPersona['prs_email_3'] != '') {
                $rsIncidencia['hes_nombre'] = htmlentities($rsIncidencia['hes_nombre']);
                $rsIncidencia['prs_nombres'] = htmlentities($rsIncidencia['prs_nombres']);
                $rsIncidencia['prs_apellido_paterno'] = htmlentities($rsIncidencia['prs_apellido_paterno']);
                $rsIncidencia['prs_apellido_materno'] = htmlentities($rsIncidencia['prs_apellido_materno']);
                $rsIncidencia['hca_nombre'] = htmlentities($rsIncidencia['hca_nombre']);
                $rsIncidencia['hin_descripcion'] = htmlentities($rsIncidencia['hin_descripcion']);

                $mailer = new Fw_Fe_Svc_Mailer();

                $mailer->setAddress([['email' => $itemPersona['prs_email_3'], 'alias' => $itemPersona['prs_nombres']]]);
                $mailer->setSubject(bmgUtfToIso('Notificación: Helpdesk - Sistema ' . APP_TITLE_HEADER));

                $tblIncidencia = new Helpdesk_Ds_Incidencia();
                $volt = new Volt();
                $volt->test_the_if = true;
                $volt->rsIncidencia = $tblIncidencia->getIncidenciaGeneralAdministrador($idIncidencia);
                $volt->color = '#4184F3';
                $volt->titulo = 'Helpdesk: Nueva incidencia';
                $volt->para = $itemPersona['prs_nombres'];
                $volt->prologo = 'Te notificamos sobre el registro de una nueva incidencia en el <strong>Sistema ' . APP_TITLE_HEADER . '</strong>. A continuaci&oacute;n te detallamos los datos de la incidencia.';
                $volt->link = BASE_WEB_ROOT . '/#helpdesk/ver-incidencia/' . $idIncidencia;

                $htmlMail = $volt->render(CRUD_ROOT . DS . 'tpl' . DS . 'mail_contenido_helpdesk_enviado.tpl');
                //var_dump($htmlMail); exit();

                $mailer->setBodyHtml($htmlMail);

                $mailer->sendMail();
            }
        }
    }
}
