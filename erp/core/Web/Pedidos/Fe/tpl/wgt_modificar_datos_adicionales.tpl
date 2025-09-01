<form class="mdl-grid" name="frm" id="MO_frmDatosAdicionales" action="/pedidos/wsg/procesos-modificar-orden-atencion/guardar-datos-adicionales" method="POST">
  <input type="hidden" name="idDetalle" value="{{idDetalle}}">
	<div class="mdl-cell mdl-cell--12-col">
    <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">            
      <textarea class="mdl-textfield__input" type="text" rows= "3"  name="MO_iptDatosEspecificos" id="MO_iptDatosEspecificos" >{{rsPedidoDetalle['pdd_especificacion']}}</textarea>
      <label class="mdl-textfield__label" for="MO_iptDatosEspecificos">Especificaciones</label>
  	  <span class="mdl-textfield__error">Ingrese los datos</span>
    </div>
  </div>
  <div class="mdl-cell mdl-cell--6-col" id="MO_cntImagenes">
  	<p>Adjuntar imagenes</p>
  	<input name="MO_iptImagen" id="MO_iptImagen" type="file" />
    <table class="mdl-data-table mdl-js-data-table" width="100%" id="cntTableListaImagenes">
      <tbody>
      {%for imagen in listaImagenes%}
        <tr>
          <td class="mdl-data-table__cell--non-numeric"><img src="/svc/img/60x30/pda_pda-{{imagen['pda_id']}}.{{imagen['pda_extension']}}" alt="{{imagen['pda_nombre_antiguo']}}.{{imagen['pda_extension']}}" /></td>
          <td>
            <a class="mdl-button mdl-js-button mdl-button--icon" href="/svc/img/full/pda_pda-{{imagen['pda_id']}}.{{imagen['pda_extension']}}" data-imagen="{{imagen['nombre_a']}}.{{imagen['pda_extension']}}" target="_blank">
              <i class="material-icons">zoom_in</i>
            </a>
            <a class="mdl-button mdl-js-button mdl-button--icon MO_btnBorrarImagen" data-iddatoadicional="{{imagen['pda_id']}}">
              <i class="material-icons">delete</i>
            </a>
          </td>
        </tr>
      {%endfor%}
      </tbody>
    </table>
  </div>
  <div class="mdl-cell mdl-cell--6-col" id="MO_cntArchivos">
  	<p>Adjuntar archivos</p>
  	<input name="MO_iptArchivo" id="MO_iptArchivo" type="file" />
    <table class="mdl-data-table mdl-js-data-table" width="100%" id="cntTableListaArchivos">
      <tbody>
      {%for archivo in listaArchivos%}
        <tr>
          <td class="mdl-data-table__cell--non-numeric"><small>{{archivo['pda_nombre_antiguo']}}.{{archivo['pda_extension']}}</small></td>
          <td>
            <a class="mdl-button mdl-js-button mdl-button--icon" href="/svc/get-file/file-pda-pda_{{archivo['pda_id']}}.{{archivo['pda_extension']}}/{{archivo['pda_nombre_antiguo']}}" target="_blank">
              <i class="material-icons">get_app</i>
            </a>
            <a class="mdl-button mdl-js-button mdl-button--icon MO_btnBorrarArchivo" data-iddatoadicional="{{archivo['pda_id']}}">
              <i class="material-icons">delete</i>
            </a>
          </td>
        </tr>
      {%endfor%}
      </tbody>
    </table>
  </div>
</form>