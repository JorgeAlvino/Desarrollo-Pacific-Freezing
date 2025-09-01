<form class="mdl-grid" name="frm" id="OA_frmDatosAdicionales" action="/pedidos/wsg/procesos-orden-atencion/guardar-datos-adicionales" method="POST">
  <input type="hidden" name="idProducto" value="{{idProducto}}">
  <input type="hidden" name="idColaborador" value="{{idColaborador}}">
	<div class="mdl-cell mdl-cell--12-col">
    <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">            
      <textarea class="mdl-textfield__input" type="text" rows= "3"  name="OA_iptDatosEspecificos" id="OA_iptDatosEspecificos" >{{datosProducto['especificaciones']}}</textarea>
      <label class="mdl-textfield__label" for="OA_iptDatosEspecificos">Especificaciones</label>
  	  <span class="mdl-textfield__error">Ingrese los datos</span>
    </div>
  </div>
  <div class="mdl-cell mdl-cell--6-col" id="OA_cntImagenes">
  	<p>Adjuntar imagenes</p>
  	<input name="OA_iptImagen" id="OA_iptImagen" type="file" />
    <table class="mdl-data-table mdl-js-data-table" width="100%" id="cntTableListaImagenes">
      <tbody>
      {%for imagen in datosProducto['imagenes']%}
        <tr>
          <td class="mdl-data-table__cell--non-numeric"><img src="/svc/img/60x30/tmp_{{imagen['nombre_n']}}.{{imagen['extension']}}" alt="" /></td>
          <td>
            <a class="mdl-button mdl-js-button mdl-button--icon" href="/svc/img/full/tmp_{{imagen['nombre_n']}}.{{imagen['extension']}}" data-imagen="{{imagen['nombre_n']}}.{{imagen['extension']}}" target="_blank">
              <i class="material-icons">zoom_in</i>
            </a>
            <a class="mdl-button mdl-js-button mdl-button--icon OA_btnBorrarImagen" data-nombreimagen="{{imagen['nombre_a']}}.{{imagen['extension']}}" data-idproducto="{{imagen['idProducto']}}" data-idcolaborador="{{imagen['idColaborador']}}">
              <i class="material-icons">delete</i>
            </a>
          </td>
        </tr>
      {%endfor%}
      </tbody>
    </table>
  </div>
  <div class="mdl-cell mdl-cell--6-col" id="OA_cntArchivos">
  	<p>Adjuntar archivos</p>
  	<input name="OA_iptArchivo" id="OA_iptArchivo" type="file" />
    <table class="mdl-data-table mdl-js-data-table" width="100%" id="cntTableListaArchivos">
      <tbody>
      {%for archivo in datosProducto['archivos']%}
        <tr>
          <td class="mdl-data-table__cell--non-numeric"><small>{{archivo['nombre_a']}}.{{archivo['extension']}}</small></td>
          <td>
            <a class="mdl-button mdl-js-button mdl-button--icon" href="/svc/get-file/file-tmp-{{archivo['nombre_n']}}.{{archivo['extension']}}/{{archivo['nombre_a']}}.{{archivo['extension']}}" data-nombrearchivo="{{archivo['nombre_n']}}.{{archivo['extension']}}" target="_blank">
              <i class="material-icons">get_app</i>
            </a>
            <a class="mdl-button mdl-js-button mdl-button--icon OA_btnBorrarArchivo" data-nombrearchivo="{{archivo['nombre_n']}}.{{archivo['extension']}}" data-idproducto="{{archivo['idProducto']}}" data-idcolaborador="{{archivo['idColaborador']}}">
              <i class="material-icons">delete</i>
            </a>
          </td>
        </tr>
      {%endfor%}
      </tbody>
    </table>
  </div>
</form>