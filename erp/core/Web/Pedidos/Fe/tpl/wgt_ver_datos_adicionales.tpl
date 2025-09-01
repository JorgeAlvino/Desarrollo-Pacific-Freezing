<div class="mdl-grid">
  <div class="mdl-cell mdl-cell--12-col">
    <h6>Especificaciones</h6>
    <p>{{rsPedidoDetalle['pdd_especificacion']}}</p>
  </div>
  <div class="mdl-cell mdl-cell--6-col">
    <h6>Imagenes / fotos</h6>
    <div class="mdl-cell mdl-cell--12-col">
    {%for imagen in listaImagenes%}
      <a href="/svc/img/full/pda_pda-{{imagen['pda_id']}}.{{imagen['pda_extension']}}" target="_blank">
        <img src="/svc/img/60x30/pda_pda-{{imagen['pda_id']}}.{{imagen['pda_extension']}}" alt="{{imagen['pda_nombre_antiguo']}}.{{imagen['pda_extension']}}" />
      </a>
    {%endfor%}
    </div>
  </div>
  <div class="mdl-cell mdl-cell--6-col">
    <h6>Archivos varios</h6>
    {%for archivo in listaArchivos%}
    <div class="mdl-cell mdl-cell--12-col">
      {{archivo['pda_nombre_antiguo']}}.{{archivo['pda_extension']}} 
      <a class="mdl-button mdl-js-button mdl-button--icon" href="/svc/get-file/file-pda-pda_{{archivo['pda_id']}}.{{archivo['pda_extension']}}/{{archivo['pda_nombre_antiguo']}}" target="_blank">
        <i class="material-icons">get_app</i>
      </a>
    </div>
    {%endfor%}
  </div>
</div>