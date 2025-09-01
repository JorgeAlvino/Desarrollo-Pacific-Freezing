<?php

class Personas_Fe_ModificarPersona
{
    public function render()
    {
        if (!bmgLogged(FE_USER_SESSION)) {
            bmgRedirect('/main/login');
        }

        $idPersona = bmgPrm(2);

        $tblPersona = new Personas_Ds_Persona();
        $rsPersona = $tblPersona->getDatosPersonaById($idPersona);

        $tblPersonaEmpresa = new Personas_Ds_PersonaEmpresa();
        $rsPersonaEmpresa = $tblPersonaEmpresa->getDatosPersonaEmpresaPrincipal($idPersona);

        $tblPersonaEmpresaOrganizacion = new Personas_Ds_PersonaEmpresaOrganizacion();
        $rsPersonaEmpresaOrganizacion = $tblPersonaEmpresaOrganizacion->getDatosPersonaEmpresaOrganizacionPrincipal($idPersona);

        $tblTipoDocumentoIdentidad = new Fw_Ds_TipoDocumentoIdentidad();
        $rsTipoDocumentoIdentidad = $tblTipoDocumentoIdentidad->getLista();

        if ($rsTipoDocumentoIdentidad !== false) {
            foreach ($rsTipoDocumentoIdentidad as $tKey => $tVal) {
                if ($tVal['id'] == $rsPersona['prs_doi_id']) {
                    $rsTipoDocumentoIdentidad[$tKey]['selected'] = 1;
                }
            }
        }

        $tblPersonaEstadoCivil = new Personas_Ds_PersonaEstadoCivil();
        $rsEstadoCivil = $tblPersonaEstadoCivil->getLista();

        if ($rsEstadoCivil !== false) {
            foreach ($rsEstadoCivil as $eKey => $eVal) {
                if ($eVal['id'] == $rsPersona['prs_stc_id']) {
                    $rsEstadoCivil[$eKey]['selected'] = 1;
                }
            }
        }

        $tblEmpresa = new Empresas_Ds_Empresa();
        $rsEmpresas = $tblEmpresa->getLista();

        if ($rsEmpresas !== false) {
            foreach ($rsEmpresas as $mKey => $mVal) {
                if ($mVal['id'] == $rsPersonaEmpresa['phe_emp_id']) {
                    $rsEmpresas[$mKey]['selected'] = 1;
                }
            }
        }

        $tblEmpresaArea = new Empresas_Ds_EmpresaArea();
        $rsEmpresaAreas = $tblEmpresaArea->getLista();

        if ($rsEmpresaAreas !== false) {
            foreach ($rsEmpresaAreas as $aKey => $aVal) {
                if ($aVal['id'] == $rsPersonaEmpresa['phe_ema_id']) {
                    $rsEmpresaAreas[$aKey]['selected'] = 1;
                }
            }
        }

        $tblTipoTrabajador = new Empresas_Ds_EmpresaTipoTrabajador();
        $rsTipoTrabajador = $tblTipoTrabajador->getListaFormat();

        if (count($rsTipoTrabajador) > 0) {
            foreach ($rsTipoTrabajador as $tKey => $tValue) {
                if ($tValue['id'] == $rsPersonaEmpresa['phe_etr_id']) {
                    $rsTipoTrabajador[$tKey]['selected'] = 1;
                }
            }
        }

        $tblEmpresaCargo = new Empresas_Ds_EmpresaCargo();
        $rsEmpresaCargos = $tblEmpresaCargo->getLista();

        if ($rsEmpresaCargos !== false) {
            foreach ($rsEmpresaCargos as $cKey => $cVal) {
                if ($cVal['id'] == $rsPersonaEmpresa['phe_emc_id']) {
                    $rsEmpresaCargos[$cKey]['selected'] = 1;
                }
            }
        }

        $tblPersonaLocalidad = new Personas_Ds_PersonaLocalidad();
        $rsPersonaLocalidad = $tblPersonaLocalidad->getPersonaLocalidad($idPersona);

        $tblLocalidad = new Main_Ds_Localidad();
        $rsLocalidad = $tblLocalidad->getLista();

        if ($rsLocalidad !== false) {
            foreach ($rsLocalidad as $lKey => $lVal) {
                if ($rsPersonaLocalidad !== false) {
                    if ($rsPersonaLocalidad['prl_loc_id'] == $lVal['id']) {
                        $rsLocalidad[$lKey]['selected'] = 1;
                    }
                }
            }
        }

        $volt = new Volt();

        $volt->rsPersona = $rsPersona;
        $volt->rsTipoDocumentoIdentidad = $rsTipoDocumentoIdentidad;
        $volt->rsEstadoCivil = $rsEstadoCivil;
        $volt->rsEmpresas = $rsEmpresas;
        $volt->rsPersonaEmpresa = $rsPersonaEmpresa;
        $volt->rsPersonaEmpresaOrganizacion = $rsPersonaEmpresaOrganizacion;
        $volt->rsEmpresaAreas = $rsEmpresaAreas;
        $volt->rsEmpresaCargos = $rsEmpresaCargos;
        $volt->rsTipoTrabajador = $rsTipoTrabajador;
        $volt->rsLocalidad = $rsLocalidad;

        sendJson($volt->render(PERSONAS_FE_DIR . DS . 'tpl' . DS . 'modificar_persona.tpl'));
    }
}
