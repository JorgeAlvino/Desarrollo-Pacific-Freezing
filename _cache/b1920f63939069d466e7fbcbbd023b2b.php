<form class="mdl-grid" id="BP_frmUsuarioInactivo" name="BP_frmUsuarioInactivo" action="/main/ws/do-re-login"
    method="post" autocomplete="off">
    <div class="mdl-grid">
        <div class="mdl-cell mdl-cell--12-col">
            <span>Su sesión se ha bloqueado por inactividad. Para continuar ingrese su contraseña</span>
            <br>
            <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
                <input class="mdl-textfield__input" type="password" id="BP_iptPassword" name="BP_iptPassword">
                <label class="mdl-textfield__label" for="BP_iptPassword">Contraseña</label>
                <span class="mdl-textfield__error">Contraseña incorrecta</span>
            </div>

            <script>
                document.getElementById("BP_iptPassword").addEventListener("keydown", function(e) {
                    if (e.keyCode === 13) {
                        document.getElementById("BP_btnDialogPromptUsuarioInactivoActualizar").click();
                        e.preventDefault();
                    }
                });
            </script>

        </div>
    </div>
</form>