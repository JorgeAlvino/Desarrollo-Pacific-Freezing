<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="description" content="ERP">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, minimum-scale=1.0">
    <title>{{ constant("APP_TITLE") }}</title>

    <!-- Add to homescreen for Chrome on Android -->
    <meta name="mobile-web-app-capable" content="yes">
    <link rel="icon" sizes="192x192" href="images/android-desktop.png">

    <!-- Add to homescreen for Safari on iOS -->
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="black">
    <meta name="apple-mobile-web-app-title" content="Material Design Lite">
    <link rel="apple-touch-icon-precomposed" href="images/ios-desktop.png">

    <!-- Tile icon for Win8 (144x144 + tile color) -->
    <meta name="msapplication-TileImage" content="images/touch/ms-touch-icon-144x144-precomposed.png">
    <meta name="msapplication-TileColor" content="#3372DF">

    <link rel="shortcut icon" href="images/favicon.png">

    <!-- SEO: If your mobile URL is different from the desktop URL, add a canonical link to the desktop page https://developers.google.com/webmasters/smartphone-sites/feature-phones -->
    <!--
    <link rel="canonical" href="http://www.example.com/">
    -->

    <link href="/be/aui/css/aui.css" rel="stylesheet" type="text/css" />
    <link href="/be/aui/css/aui-experimental.css" rel="stylesheet" type="text/css" />
    
    
    <link href="https://cdn.hostper.com/fomantic/semantic.min.css" rel="stylesheet" type="text/css" />
<!--
    <link rel="stylesheet" href="/be/fonts/source_sans_pro.css">
    <link rel="stylesheet" href="/be/fonts/material_icons.css">
    
    <link rel="stylesheet" href="/assets/default/css/asistencia-mdl-1.2.css">
    <link rel="stylesheet" href="/assets/default/css/extended-mdl.css?{{ keyStringRand }}">
    
    <link rel="stylesheet" href="/be/perfect-scrollbar/css/perfect-scrollbar.min.css">-->

    <script type="text/javascript">
      var BASE_WEB_ROOT="{{ BASE_WEB_ROOT }}";
      var BEUI_ROOT="{{ BEUI_STATIC }}";
      var STATUS_OK=2;
      var STATUS_FAIL=1;
      var ISLOGOUT=9;
      var ROOTPAGE='';
      var USER_ID = '{{ USER_ID }}';

      //datos de conexión
      var server = '{{ constant("SERVER_JBBRD") }}';
      var BOSH_SERVICE = '{{ constant("BOSH_SERVICE") }}';
      var JBBRD_CERT = '{{ JBBRD_CERT }}';
    </script>
 
  </head>
  <body>
    <div class="mdl-layout mdl-layout--fixed-header mdl-js-layout mdl-color--primary-webapp-600">
      <main class="mdl-layout__content"  id="content">        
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
    <!--<script src='https://cdnjs.cloudflare.com/ajax/libs/dialog-polyfill/0.4.2/dialog-polyfill.min.js'></script>
    <script src="https://code.getmdl.io/1.1.3/material.min.js"></script>
    <script type="text/javascript" src="/be/js/mdlComponentHandler.js"></script>-->

    <script type="text/javascript" src="/be/js/LAB.min.js"></script>

    <script type="text/javascript">
      var BP_DialogEditMediumSuccess = false;

      $LAB
        //.script("https://cdnjs.cloudflare.com/ajax/libs/dialog-polyfill/0.4.2/dialog-polyfill.min.js")
        .script("/be/mdl/1.1.3/material.min.js")
        
        //.script("/be/js/jquery-2.1.4.min.js")
        .script("/be/js/jquery-3.3.1.min.js")
        //.script("https://ajax.googleapis.com/ajax/libs/jqueryui/1.11.4/jquery-ui.min.js")
        .script("/be/js/underscore-min.js").wait()
        .script("/be/js/backbone-min.js").wait()
        //.script("/be/kendoui/js/kendo.all.min.js").wait()
        .script("/be/kendoui/js/kendo.web.min.js").wait()
        .script("/be/kendoui/js/kendo.timezones.min.js").wait()
        .script("/be/kendoui/js/cultures/kendo.culture.es-PE.min.js").wait()
        .script("/be/messenger/js/messenger.js")
        //.script("/be/sweetalert/sweetalert2.min.js")
        .script("/be/perfect-scrollbar/js/perfect-scrollbar.jquery.min.js")
        .script("/be/js/jquery.fileDownload.js")
       
        .script("/be/chartjs/Chart.bundle.min.js")
        
        .script("/be/js/app.js?{{ keyStringRand }}").wait(function(){
          init();
          //kendo.culture("es-PE");
        })
        //.script("/be/js/app_calculos.js")
        .script("/be/js/jquery.form.min.js")
        //.script("/be/js/require.js").wait()
        .script("/be/aui/js/aui.js")
        .script("/be/aui/js/aui-experimental.js")
        //.script("/be/js/jquery.hotkeys.js")
        .script("/be/js/shortcut.js")
        ;


        
    </script>
    
    
    <!--<script type="text/javascript" src="https://pacificfreezing.atlassian.net/s/ff805240f39540d3db8bb19ecf3da70f-T/-umvvca/100005/b6b48b2829824b869586ac216d119363/1000.0.4/_/download/batch/com.atlassian.jira.collector.plugin.jira-issue-collector-plugin:issuecollector/com.atlassian.jira.collector.plugin.jira-issue-collector-plugin:issuecollector.js?locale=es-ES&collectorId=d1ed0772"></script>-->

    <script type="text/javascript">
      /*window.ATL_JQ_PAGE_PROPS = {
        "triggerFunction": function(showCollectorDialog) {
          jQuery("#myCustomTrigger").click(function(e) {
            e.preventDefault();
            showCollectorDialog();
          });

        }
      };*/

      
    </script>
    <style type="text/css">
      #atlwdg-trigger{
        z-index: 9999;
      }
    </style>
  </body>
</html>