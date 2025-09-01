<form class="mdl-grid" name="frm" id="RA_frmRegistroAsistencia" action="/main/wsg/procesos-registro-asistencia/registrar-asistencia" method="post">
	<input type="hidden" id="RA_iptTipoAsistencia" name="RA_iptTipoAsistencia" value="" />

	<div class="mdl-cell mdl-cell--12-col mdl-clock-_ext mdl-typography--text-center">
	  <div class="mdl-clock--date-_ext" id="Date"></div>
	  <div class="mdl-clock--hour-_ext" id="hours">00</div>
	  <div class="mdl-clock--point-_ext" id="point">:</div>
	  <div class="mdl-clock--hour-_ext" id="min">00</div>
	  <div class="mdl-clock--point-_ext" id="point">:</div>
	  <div class="mdl-clock--hour-_ext" id="sec">00</div>
	</div>
	<div class="mdl-cell mdl-cell--5-col mdl-clock-_ext mdl-typography--text-center mdl-cell--middle">
		<button class="mdl-button mdl-js-button mdl-button--raised" id="btnSelectIngreso">
		  <i class="material-icons">arrow_forward</i> Ingreso
		</button>
		<hr />
		<button class="mdl-button mdl-js-button mdl-button--raised" id="btnSelectSalida">
		  <i class="material-icons">arrow_back</i> Salida &nbsp;&nbsp;&nbsp;
		</button>
	</div>
	<div class="mdl-cell mdl-cell--7-col mdl-typography--text-center">		
		<div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
      <textarea class="mdl-textfield__input" type="text" rows= "4"  name="RA_iptJustificacion" id="RA_iptJustificacion" ></textarea>
      <label class="mdl-textfield__label" for="RA_iptJustificacion">Justificación</label>
      <span class="mdl-textfield__error">Ingrese su justificación</span>
    </div>
	</div>
	<div class="mdl-cell mdl-cell--12-col">
		<p id="RA_errorGeneral" class="mdl-color-emergencia-_ext"></p>
	</div>
</form>

<script type="text/javascript">
	$('#btnSelectIngreso').unbind('click');
  $('#btnSelectIngreso').click(function(e){
    e.preventDefault();
    $('#btnSelectIngreso').addClass('mdl-button--colored');
    $('#btnSelectSalida').removeClass('mdl-button--colored');
    //$('#titSelectAccion').html('Registro de ingreso');
    $('#RA_iptTipoAsistencia').val(1);
    console.log('des');
  });
	$('#btnSelectSalida').unbind('click');
  $('#btnSelectSalida').click(function(e){
    e.preventDefault();
    $('#btnSelectSalida').addClass('mdl-button--colored');
    $('#btnSelectIngreso').removeClass('mdl-button--colored');
    //$('#titSelectAccion').html('Registro de salida');
    $('#RA_iptTipoAsistencia').val(2);
    console.log('des');
  });

	/*$('#btnRegistrar').unbind('click');
  $('#btnRegistrar').click(function(e){
    e.preventDefault();
    $.ajax({
      method: 'POST',
      url: '/facturacion/wsg/procesos-registro-documento/agregar-guia',
      data: {RD_iptNroGuia: $('#RD_iptNroGuia').val(), RD_iptTipoGuia: $('#RD_iptTipoGuia').val()}
    })
    .done(function(jsn){
      if(jsn.status == 1)
      {
        if(jsn.error.RD_iptNroGuia !== undefined && jsn.error.RD_iptNroGuia != '')
        {
          SetErrMDL('#RD_iptNroGuia', false);
        }
      }
      else if(jsn.status == 2)
      {
        RtrMDL('#RD_iptNroGuia', false);
        loadContentGuias();
      }
    });
  });*/
</script>