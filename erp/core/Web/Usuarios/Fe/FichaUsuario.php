<?php

class Usuarios_Fe_FichaUsuario
{
    public function render()
    {
        if (!bmgLogged(FE_USER_SESSION)) {
            bmgRedirect('/main/login');
        }

        $idUsuario = bmgPrm(2);

        $tblUsuario = new Usuarios_Ds_Usuario();

        $rsUsuario = $tblUsuario->getRow(array('usu_id' => $idUsuario));

        $rsUsuario['usu_clave_'] = ftnDecrypt($rsUsuario['usu_clave_']);

        $tblPersona = new Personas_Ds_Persona();
        $rsPersona = $tblPersona->getPersonaDatosGeneral(array('id' => $rsUsuario['usu_prs_id']));

        $tblPersonaEmpresa = new Personas_Ds_PersonaEmpresa();
        $rsEmpresaPrincipal = $tblPersonaEmpresa->getEmpresaPrincipal($rsUsuario['usu_prs_id']);
        $rsPersonaEmpresas = $tblPersonaEmpresa->getPersonaEmpresas($rsUsuario['usu_prs_id']);

        $tblPersonaEmpresaOrganizacion = new Personas_Ds_PersonaEmpresaOrganizacion();
        $rsOrganizacionPrincipal = $tblPersonaEmpresaOrganizacion->getOrganizacionPrincipal($rsUsuario['usu_prs_id'], $rsEmpresaPrincipal['id']);
        $rsPersonaOrganizaciones = $tblPersonaEmpresaOrganizacion->getPersonaOrganizaciones($rsUsuario['usu_prs_id']);

        $tblUsuarioPerfil = new Usuarios_Ds_UsuarioPerfil();
        $rsUsuarioPerfil = $tblUsuarioPerfil->getUsuarioPerfil($idUsuario);

        $tblEmpresa = new Empresas_Ds_Empresa();
        $rsEmpresasOrganizaciones = $tblEmpresa->getEmpresasOrganizaciones();


        if ($rsEmpresasOrganizaciones !== FALSE) {
            foreach ($rsEmpresasOrganizaciones as $oKey => $oVal) {
                if ($rsPersonaEmpresas !== FALSE) {
                    foreach ($rsPersonaEmpresas as $pKey => $pVal) {
                        if ($oVal['id'] == $pVal['id_empresa']) {
                            $rsEmpresasOrganizaciones[$oKey]['checked'] = 1;
                        }
                    }
                }

                if (is_array($oVal['almacenes'])) {
                    foreach ($oVal['almacenes'] as $aKey => $aVal) {
                        if ($rsPersonaOrganizaciones !== FALSE) {
                            foreach ($rsPersonaOrganizaciones as $lKey => $lVal) {
                                if ($aVal['id'] == $lVal['id_organizacion']) {
                                    $rsEmpresasOrganizaciones[$oKey]['almacenes'][$aKey]['checked'] = 1;
                                }
                            }
                        }
                    }
                }
            }
        }

        $volt = new Volt();

        $volt->rsPersona = $rsPersona;
        $volt->rsUsuario = $rsUsuario;

        $volt->rsEmpresaPrincipal = $rsEmpresaPrincipal;
        $volt->rsOrganizacionPrincipal = $rsOrganizacionPrincipal;
        $volt->rsEmpresasOrganizaciones = $rsEmpresasOrganizaciones;
        $volt->rsUsuarioPerfil = $rsUsuarioPerfil;

        sendJson($volt->render(USUARIOS_FE_DIR . DS . 'tpl' . DS . 'ficha_usuario.tpl'));
    }
}
