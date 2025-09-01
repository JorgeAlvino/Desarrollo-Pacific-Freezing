    <div class="mdl-layout mdl-layout--fixed-header mdl-js-layout mdl-color--secondary-webapp-800">
      <main class="mdl-layout__content"  id="content">
        {{ maincontent }}
      </main>
    </div>
    
    <div id="BP_MainSnackBar" class="mdl-js-snackbar mdl-snackbar">
      <div class="mdl-snackbar__text"></div>
      <button class="mdl-snackbar__action" type="button"></button>
    </div>

    <section role="dialog" id="BP_DialogMain" class="aui-layer aui-dialog2 aui-dialog2-medium" data-aui-modal="true" aria-hidden="true"></section>
    <section role="dialog" id="BP_DialogMainLarge" class="aui-layer aui-dialog2 aui-dialog2-large" data-aui-modal="true" aria-hidden="true"></section>
    <section role="dialog" id="BP_DialogMainXlarge" class="aui-layer aui-dialog2 aui-dialog2-xlarge" data-aui-modal="true" aria-hidden="true"></section>
    
    <section role="dialog" id="BP_DialogAlert" class="aui-layer aui-dialog2 aui-dialog2-small" data-aui-modal="true" aria-hidden="true">
      <header class="aui-dialog2-header">
        <h4 class="aui-dialog2-header-main"></h4>
      </header>
      <div class="aui-dialog2-content">
        <p></p>
      </div>
      <footer class="aui-dialog2-footer">
        <div class="aui-dialog2-footer-actions">    
          <button type="button" id="BP_btnDialogAceptar" class="mdl-button mdl-js-button mdl-js-ripple-effect">Aceptar</button>
        </div>
      </footer>
    </section>

    <section role="dialog" id="BP_DialogConfirm" class="aui-layer aui-dialog2 aui-dialog2-small" data-aui-modal="true" aria-hidden="true">
      <header class="aui-dialog2-header">
        <h4 class="aui-dialog2-header-main"></h4>
      </header>
      <div class="aui-dialog2-content">
        <p></p>
      </div>
      <footer class="aui-dialog2-footer">
        <div class="aui-dialog2-footer-actions">    
          <button type="button" id="BP_btnDialogConfirmar" class="mdl-button mdl-js-button mdl-js-ripple-effect mdl-button--colored">Aceptar</button>    
          <button type="button" id="BP_btnDialogCancelar" class="mdl-button mdl-js-button mdl-js-ripple-effect">Cancelar</button>
        </div>
      </footer>
    </section>

    <section role="dialog" id="BP_DialogPromptSmall" class="aui-layer aui-dialog2 aui-dialog2-small" data-aui-modal="true" aria-hidden="true">
      <header class="aui-dialog2-header">
        <h4 class="aui-dialog2-header-main"></h4>
      </header>
      <div class="aui-dialog2-content">
      </div>
      <footer class="aui-dialog2-footer">
        <div class="aui-dialog2-footer-actions">    
          <button type="button" id="BP_btnDialogPromptSmallActualizar" class="mdl-button mdl-js-button mdl-js-ripple-effect mdl-button--colored">Actualizar</button>    
          <button type="button" id="BP_btnDialogPromptSmallCancelar" class="mdl-button mdl-js-button mdl-js-ripple-effect">Cancelar</button>
        </div>
      </footer>
    </section>

    <section role="dialog" id="BP_DialogPromptMedium" class="aui-layer aui-dialog2 aui-dialog2-medium" data-aui-modal="true" aria-hidden="true">
      <header class="aui-dialog2-header">
        <h4 class="aui-dialog2-header-main"></h4>
      </header>
      <div class="aui-dialog2-content">
      </div>
      <footer class="aui-dialog2-footer">
        <div class="aui-dialog2-footer-actions">    
          <button type="button" id="BP_btnDialogPromptMediumActualizar" class="mdl-button mdl-js-button mdl-js-ripple-effect mdl-button--colored">Actualizar</button>    
          <button type="button" id="BP_btnDialogPromptMediumCancelar" class="mdl-button mdl-js-button mdl-js-ripple-effect">Cancelar</button>
        </div>
      </footer>
    </section>
    
    <section role="dialog" id="BP_DialogPromptXlarge" class="aui-layer aui-dialog2 aui-dialog2-xlarge" data-aui-modal="true" aria-hidden="true">
      <header class="aui-dialog2-header">
        <h4 class="aui-dialog2-header-main"></h4>
      </header>
      <div class="aui-dialog2-content">
      </div>
      <footer class="aui-dialog2-footer">
        <div class="aui-dialog2-footer-actions">    
          <button type="button" id="BP_btnDialogPromptXlargeActualizar" class="mdl-button mdl-js-button mdl-js-ripple-effect mdl-button--colored">Actualizar</button>    
          <button type="button" id="BP_btnDialogPromptXlargeCancelar" class="mdl-button mdl-js-button mdl-js-ripple-effect">Cancelar</button>
        </div>
      </footer>
    </section>