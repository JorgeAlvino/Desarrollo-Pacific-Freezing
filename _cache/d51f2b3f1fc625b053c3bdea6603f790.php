        <div class="mdl-layout-info-_ext">          
          <div class="mdl-list__item mdl-list__item--three-line mdl-layout-info--empresa-_ext">
            <span class="mdl-list__item-primary-content">
              <span><?= $personaEmpresaEntornoTrabajo['emp_nombre'] ?></span>
              <?php if ($personaEmpresaOrganizacionEntornoTrabajo['emo_id'] != '') { ?>
              <span class="mdl-list__item-text-body"><?= $personaEmpresaOrganizacionEntornoTrabajo['emo_organizacion'] ?></span>
              <?php } ?>
            </span>
            <span class="mdl-list__item-secondary-content">              
              <button class="mdl-button mdl-js-button mdl-button--icon" id="BP_btnDialogConfigEntornoTrabajo"><i class="material-icons">autorenew</i></button>
            </span>
          </div>
          <div class="mdl-list__item mdl-list__item--three-line mdl-layout-info--usuario-_ext">
            <span class="mdl-list__item-primary-content">
            <?php if ($persona['prs_foto_perfil'] == 1) { ?>              
              <i class="material-icons mdl-list__item-avatar" style="background: url(/svc/img/x40/fotoperfil_foto-<?= $persona['prs_id'] ?>.png) center center;"></i>
            <?php } else { ?> 
              <i class="material-icons mdl-list__item-avatar">person</i>
            <?php } ?>
              <span><?= $persona['prs_nombres'] ?></span>
              <span class="mdl-list__item-text-body"><?php if ($rsPersonaEmpresaArea['ema_id'] != '') { ?><?= $rsPersonaEmpresaArea['ema_area'] ?><br /><?php } ?><?= $rsPersonaEmpresaCargo['emc_cargo'] ?></span>
            </span>
          </div>
        </div>


        <ul id="mdlMenuPrincipal" class="mdl-main__menu-_ext">
          <li class="">
            <a class="mdl-main__menu-link-_ext" href="#" title="Dashboard"><i class="material-icons">home</i><strong><span class="menu-item-parent">DASHBOARD</span></strong></a>
          </li>
        <?php if ($rsModulos != '') { ?>
          <?php foreach ($rsModulos as $rsModulo) { ?>
          <li>
            <a class="mdl-main__menu-link-_ext" href="#" title="<?= $rsModulo['mod_nombre'] ?>"><i class="material-icons"><?= $rsModulo['mod_icon'] ?></i><strong><span class="menu-item-parent"><?= $rsModulo['mod_nombre'] ?></span></strong></a>
            <?php if ($rsModulo['submodulos'] != '') { ?>
            <ul>
            <?php foreach ($rsModulo['submodulos'] as $rsSubModulo) { ?>
              <li id="menuitem_<?= $rsSubModulo['mod_id'] ?>" class=""><a class="mdl-main__menu-link-sub-_ext" href="#<?= $rsModulo['mod_key'] ?>/<?= $rsSubModulo['mod_key'] ?>"><strong><?= $rsSubModulo['mod_nombre'] ?></strong></a></li>
            <?php } ?>
            </ul>
            <?php } ?>
          </li>
          <?php } ?>
        <?php } ?>

        </ul>

<script type="text/javascript" charset="utf-8">

  function startMainMenu(){

    $('#BP_btnDialogConfigEntornoTrabajo').click(function(e){
      e.preventDefault();        

      MainDialog({
        tipo: 'prompt',
        titulo: 'Definir entorno de trabajo',
        tipoContenido: 'ajax',
        idDialog: '#BP_DialogPromptMedium',
        contenido: {
          url: '/main/ws/config-entorno-trabajo',
          datos: {tipoOrganizacion: 1},
          frmAjx: {
            idFrm: '#BP_frmDefinirEntorno',
            success: function(data){
              if(data.status == 1)
              {
              	if(data.error.BP_iptEmpresaOrganizacion !== undefined && data.error.BP_iptEmpresaOrganizacion != '')
              	{
              		SetErrMDL('#BP_iptEmpresaOrganizacion', false);
              	}              	
              }
              if(data.status == 2)
              { //alert('aaa');
                //location.href = location.href;
                location.reload();
              }
            }
          },
          success: function(){
            UpdateMDL();
            $('#BP_iptEmpresa').change(function (){
              var _idEmpresa = $(this).val();
              $('#BP_iptEmpresaOrganizacion').load('/main/ws/get-lista-options-persona-empresa-organizaciones', {idEmpresa: _idEmpresa, tipoOrganizacion: 1}, function(response, status, xhr){
                if(status == 'success')
                {
                  SetValMDL('#BP_iptEmpresaOrganizacion', 0, false);
                }
              });
            });
          }
        },
        botones: {
          aceptar: {
            idAceptar: '#BP_btnDialogPromptMediumActualizar',
            visible: true,
            texto: 'Cambiar',
            click: function(data){
              console.log(data);                
            }
          },
          cancelar: {
            idCancelar: '#BP_btnDialogPromptMediumCancelar'              
          }
        }
      });
    });

  }

</script>