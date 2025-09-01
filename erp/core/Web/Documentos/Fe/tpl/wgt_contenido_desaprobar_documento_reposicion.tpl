<form class="mdl-grid" name="LF_frmDesaprobarDocumentoReposicion" id="LF_frmDesaprobarDocumentoReposicion"
    action="/documentos/wsg/procesos-listado-documento/desaprobar-documento-reposicion" method="POST">
    <div class="mdl-cell mdl-cell--12-col mdl-cell--4-col-tablet mdl-cell--2-col-phone">
        <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
            <input type="hidden" name="VF_idDocumento" id="VF_idDocumento" value="{{idDocumento}}" />
            <textarea class="mdl-textfield__input" type="text" rows="3" name="VF_motivo" id="VF_motivo"></textarea>
            <label class="mdl-textfield__label" for="VF_motivo">Motivo</label>
            <span class="mdl-textfield__error">Ingrese el motivo</span>
        </div>
    </div>
</form>