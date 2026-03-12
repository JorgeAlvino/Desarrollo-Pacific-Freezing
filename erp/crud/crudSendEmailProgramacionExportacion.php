<?php

require_once(dirname(dirname(__FILE__)) . '/core/mysql_webapp.php');

//var_dump($argv);
$idPersona = $argv[1];

// if(!is_numeric($idPersona) || $idPersona <= 0){
//     exit;
// }

// $tblPersona = new Personas_Ds_Persona();

// $rsPersona = $tblPersona->getRowNuevo(['prs_id =' => $idPersona]);

// if(!$rsPersona){
//     exit;
// }

// if($rsPersona['prs_email_3'] == ''){
//     exit;
// }

$mailer = new Fw_Fe_Svc_Mailer();


$mailer->setAddress([['email' => 'carlozzxx12345@hotmail.com', 'alias' => 'Alias Prueba']]);
$mailer->setSubject(bmgUtfToIso('Notificación: Sistema de Ventas - ' . APP_TITLE_HEADER));

$volt = new Volt();
$volt->empresa = $_SESSION[FE_USER_SESSION]['__persona_empresa_entorno_trabajo']['emp_id'];
$volt->localidad = $_SESSION[FE_USER_SESSION]['__persona_empresa_organizacion_entorno_trabajo']['emo_loc_id'];
$volt->test_the_if = true;

$htmlMail = $volt->render(CRUD_ROOT . DS . 'tpl' . DS . 'mail_contenido_programacion_exportaciones.tpl');
$mailer->setBodyHtml($htmlMail);
$mailer->sendMail();



// if ($idPersonaPermiso != '') {
//     $tblPersonaPermiso = new Personas_Ds_PersonaPermiso();

//     $rsPermiso = $tblPersonaPermiso->getInformacionGeneralAdministrador($idPersonaPermiso); // retorna los datos del permiso y del usuario creador del permiso.  19

//     $tblPersonaLocalidad = new Personas_Ds_PersonaLocalidad();

//     $rsPersonaLocalidad = $tblPersonaLocalidad->getPersonaLocalidad($rsPermiso['pep_prs_id']); // retorna la localidad a la que pertenece el creador del permiso. 3

//     if ($rsPermiso !== FALSE && $rsPersonaLocalidad !== FALSE) {
//         //enviar correos a los asociados al módulo permisos
//         $tblUsuarioModulo = new Usuarios_Ds_UsuarioModulo();

//         $rsPersonas = $tblUsuarioModulo->getUsuariosPersonaModuloLocalidad(25, $rsPersonaLocalidad['prl_loc_id']); //MOD_SUB_LISTADO_PERMISOS : 25

//         if (count($rsPersonas) > 0) {
//             foreach ($rsPersonas as $itemPersona) {
//                 if ($itemPersona['uhm_comportamiento'] != '') {
//                     $comportamiento = json_decode($itemPersona['uhm_comportamiento'], TRUE);

//                     if (is_array($comportamiento) && in_array($rsPersonaLocalidad['prl_loc_id'], $comportamiento['envio_mail']['allow'])) {
//                         if ($itemPersona['prs_email_3'] != '') {
//                             $mailer = new Fw_Fe_Svc_Mailer();

//                             $mailer->setAddress([['email' => $itemPersona['prs_email_3'], 'alias' => $itemPersona['prs_nombres']]]);
//                             $mailer->setSubject(bmgUtfToIso('Notificación: Comisiones y permisos - Sistema ' . APP_TITLE_HEADER));

//                             $rsPermiso['prs_nombres'] = htmlentities($rsPermiso['prs_nombres']);
//                             $rsPermiso['prs_apellido_paterno'] = htmlentities($rsPermiso['prs_apellido_paterno']);
//                             $rsPermiso['prs_apellido_materno'] = htmlentities($rsPermiso['prs_apellido_materno']);
//                             $rsPermiso['tpe_nombre'] = htmlentities($rsPermiso['tpe_nombre']);
//                             $rsPermiso['pep_motivo'] = htmlentities($rsPermiso['pep_motivo']);

//                             $volt = new Volt();
//                             $volt->test_the_if = true;
//                             $volt->rsPermiso = $rsPermiso;
//                             $volt->color = '#9575cd';
//                             $volt->titulo = 'Comisiones y permisos: Nueva solicitud';
//                             $volt->para = $itemPersona['prs_nombres'];
//                             $volt->prologo = 'Te notificamos sobre el registro de una nueva solicitud de  en el <strong>Sistema ' . APP_TITLE_HEADER . '</strong>. A continuaci&oacute;n te detallamos los datos de la solicitud.';
//                             $volt->link = BASE_WEB_ROOT . '/#asistencia/listado-permisos/accion-permiso/' . $idPersonaPermiso;

//                             $htmlMail = $volt->render(CRUD_ROOT . DS . 'tpl' . DS . 'mail_contenido_permisos.tpl');

//                             $mailer->setBodyHtml($htmlMail);

//                             $mailer->sendMail();
//                         }
//                     }
//                 }
//             }
//         }
        
//     }
// }
