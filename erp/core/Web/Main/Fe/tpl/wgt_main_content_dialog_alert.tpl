<header class="aui-dialog2-header">
  <h4 class="aui-dialog2-header-main">{% if titulo != '' %}{{ titulo }}{% else %}Alerta!{% endif %}</h4>
</header>

<div class="aui-dialog2-content" id="">
  <p>{{ mensaje }}</p>
</div>

<footer class="aui-dialog2-footer">
  <div class="aui-dialog2-footer-actions">    
    <button type="button" id="WP_btnAceptarVentana" class="mdl-button mdl-js-button mdl-js-ripple-effect">Aceptar</button>
  </div>
</footer>

<script type="text/javascript">
	$(document).ready(function(){
UpdateMDL();

                $('#WP_btnAceptarVentana').click(function(e){
                  e.preventDefault();
                  AJS.dialog2("#global-dialog-alert").hide();
                  $(this).detach();
                });
                
	});
  </script>