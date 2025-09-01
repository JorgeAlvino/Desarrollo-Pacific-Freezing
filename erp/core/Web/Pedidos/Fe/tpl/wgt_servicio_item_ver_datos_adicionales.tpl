<div class="mdl-grid">
  <div class="mdl-cell mdl-cell--12-col">
    <h6>Imagenes / fotos</h6>
  </div>
  <div class="mdl-cell mdl-cell--12-col">
    {%for imagen in rsServicioDetalleAdicional%}
      <a href="/svc/img/full/sda_sda-{{imagen['sda_id']}}.{{imagen['sda_extension']}}" target="_blank">
        <img src="/svc/img/100x70/sda_sda-{{imagen['sda_id']}}.{{imagen['sda_extension']}}" alt="{{imagen['sda_nombre_antiguo']}}.{{imagen['sda_extension']}}" />
      </a>
    {%endfor%}
  </div>  
</div>