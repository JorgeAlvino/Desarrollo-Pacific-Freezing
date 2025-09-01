<?php

require_once(dirname(dirname(__FILE__)) . '/core/mysql_webapp.php');

//var_dump($argv);
$idPermiso = $argv[1];

if ($idPermiso != '') {
    //enviar correos a los asociados al módulo Helpdesk
    //$tblUsuarioModulo = new Usuarios_Ds_UsuarioModulo();

    //$rsPersonas = $tblUsuarioModulo->getUsuarioPersonaModulo(27);

    //$rsPersonas[] = [ 'prs_email_3' => 'carlos@hostper.com', 'prs_nombres' => 'root test correo'];
    
    $tblPersonaPermiso = new Personas_Ds_PersonaPermiso();
    
    $rsPermiso = $tblPersonaPermiso->ListadoPermisos(['pep_id' => $idPermiso]);
    
    $mailer = new Fw_Fe_Svc_Mailer();
    $mailer->setAddress([['email' => 'carlozzxx12345@hotmail.com', 'alias' => 'Alias']]);
    $mailer->setSubject(bmgUtfToIso('Notificación: Permisos - Sistema ' . APP_TITLE_HEADER));
    
    $volt = new Volt();
    $volt->rsPermiso = $rsPermiso['rs']['prs_persona'];
    $volt->titulo = 'Permisos: Nuevo Permiso Ingresado';
    $volt->para = 'ROOT ROOT ROOT';
    $volt->link = BASE_WEB_ROOT . '/#main/comisiones-permisos/';
    $htmlMail = $volt->render(CRUD_ROOT . DS . 'tpl' . DS . 'mail_contenido_permiso_ingresado.tpl');
    $mailer->setBodyHtml($htmlMail);
    $mailer->sendMail();
    

    /*if (count($rsPersonas) > 0) {
        foreach ($rsPersonas as $itemPersona) {
            if ($itemPersona['prs_email_3'] != '') {

                $mailer = new Fw_Fe_Svc_Mailer();

                $mailer->setAddress([['email' => $itemPersona['prs_email_3'], 'alias' => $itemPersona['prs_nombres']]]);
                $mailer->setSubject(bmgUtfToIso('Notificación: Helpdesk - Sistema ' . APP_TITLE_HEADER));

                $tblIncidencia = new Helpdesk_Ds_Incidencia();
                $volt = new Volt();
                $volt->test_the_if = true;
                $volt->rsIncidencia = $tblIncidencia->getIncidenciaGeneralAdministrador(3691);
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
    }*/
}
