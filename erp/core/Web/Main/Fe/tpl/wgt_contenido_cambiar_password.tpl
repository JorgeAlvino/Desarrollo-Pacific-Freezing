<form class="mdl-grid" name="C_frmCambiarPassword" id="C_frmCambiarPassword" method="POST"
    action="/main/wsg/procesos-configuraciones/cambiar-password">

    <div class="mdl-cell mdl-cell--12-col">
        <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
            <input class="mdl-textfield__input" name="password_old" id="password_old" type="password">
            <label class="mdl-textfield__label" for="password_old">Contraseña actual</label>
            <span class="mdl-textfield__error password_old"></span>
        </div>
    </div>

    <div class="mdl-cell mdl-cell--12-col">
        <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
            <input class="mdl-textfield__input" name="password_new" id="password_new" type="password">
            <label class="mdl-textfield__label" for="password_new">Contraseña nueva</label>
            <span class="mdl-textfield__error password_new"></span>
        </div>
    </div>

    <div class="mdl-cell mdl-cell--12-col">
        <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
            <input class="mdl-textfield__input" name="password_confirm" id="password_confirm" type="password">
            <label class="mdl-textfield__label" for="password_confirm">Repetir contraseña nueva</label>
            <span class="mdl-textfield__error password_confirm"></span>
        </div>
    </div>
</form>