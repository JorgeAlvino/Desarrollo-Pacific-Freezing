<?php

require_once(dirname(dirname(__FILE__)) . '/core/mysql_webapp.php');

//var_dump($argv);
$idPersonaPermiso = $argv[1];

if ($idPersonaPermiso != '') {
    $tblRegistry = new Fw_Ds_Registry();
    $tblPersona = new Personas_Ds_Persona();
    $tblPersonaPermiso = new Personas_Ds_PersonaPermiso();

    $idPersonas = $tblRegistry->getRegistry('ID_PERSONA_ADMINISTRADOR_VIAJE_COMISION');

    $listaIdPersonas = explode(',', $idPersonas);

    foreach ($listaIdPersonas as $key => $value) {
        $itemPersona = $tblPersona->getRow(['prs_id' => $value]);

        if ($itemPersona !== FALSE) {
            if ($itemPersona['prs_email_3'] != '') {
                $mailer = new Fw_Fe_Svc_Mailer();

                $mailer->setAddress([['email' => $itemPersona['prs_email_3'], 'alias' => $itemPersona['prs_nombres']]]);
                $mailer->setSubject(bmgUtfToIso('Notificación: Comisiones y permisos - Sistema ' . APP_TITLE_HEADER));

                $rsPermiso = $tblPersonaPermiso->getInformacionGeneralAdministrador($idPersonaPermiso);

                $rsPermiso['prs_nombres'] = htmlentities($rsPermiso['prs_nombres']);
                $rsPermiso['prs_apellido_paterno'] = htmlentities($rsPermiso['prs_apellido_paterno']);
                $rsPermiso['prs_apellido_materno'] = htmlentities($rsPermiso['prs_apellido_materno']);
                $rsPermiso['tpe_nombre'] = htmlentities($rsPermiso['tpe_nombre']);
                $rsPermiso['pep_motivo'] = htmlentities($rsPermiso['pep_motivo']);

                $volt = new Volt();
                $volt->test_the_if = true;
                $volt->rsPermiso = $rsPermiso;
                $volt->color = '#9575cd';
                $volt->titulo = 'Comisiones y permisos: Nueva solicitud';
                $volt->para = $itemPersona['prs_nombres'];
                $volt->prologo = 'Te notificamos sobre el registro de una nueva solicitud de  en el <strong>Sistema ' . APP_TITLE_HEADER . '</strong>. A continuaci&oacute;n te detallamos los datos de la solicitud.';
                $volt->link = BASE_WEB_ROOT . '/#asistencia/listado-permisos/accion-permiso/' . $idPersonaPermiso;

                $htmlMail = $volt->render(CRUD_ROOT . DS . 'tpl' . DS . 'mail_contenido_permisos_vacaciones_viaje_comision.tpl');
                //var_dump($htmlMail); exit();

                $mailer->setBodyHtml($htmlMail);

                $mailer->sendMail();
            }
        }
    }

    //enviar correos a los asociados al módulo Helpdesk
    /*$tblUsuarioModulo = new Usuarios_Ds_UsuarioModulo();

	$rsPersonas = $tblUsuarioModulo->getUsuarioPersonaTipoModulo(25, 3); //MOD_SUB_LISTADO_PERMISOS : 25

	if(count($rsPersonas) > 0)
	{
		foreach ($rsPersonas as $itemPersona)
		{
		}
	}*/
}
