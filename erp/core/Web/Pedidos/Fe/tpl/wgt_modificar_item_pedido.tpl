<form class="mdl-form-_ext" name="frm" id="LP_frmModificarItemPedido" action="/pedidos/wsg/procesos-listado-pedido/actualizar-item-pedido" method="post">    
    <input type="hidden" name="LP_iptIdDetalle" value="{{ idPedidoDetalle }}">
    <input type="hidden" name="LP_iptIdCentroCostoEdit" id="LP_iptIdCentroCostoEdit" value="{{ rsCentroCosto['id'] }}">

    <div class="mdl-cell mdl-cell--12-col mdl-cell--8-col-tablet mdl-cell--4-col-phone mdl-grid">
        
      {% if rsProducto['esNuevo'] == 1 %}      
        <div class="mdl-cell mdl-cell--12-col">
          <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
            <input class="mdl-textfield__input" name="LP_iptNombreProductoEdit" id="LP_iptNombreProductoEdit" type="text" value="{{ rsProducto['nombreProducto'] }}">
            <label class="mdl-textfield__label" for="LP_iptNombreProductoEdit">Artículo / Insumo / Producto</label>
            <span class="mdl-textfield__error">Seleccione el Articulo / Insumo / Producto</span>
          </div>
        </div>
      {% else %}
        <div class="mdl-cell mdl-cell--12-col">
          <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
            <input class="mdl-textfield__input" name="LP_iptNombreProductoEdit" id="LP_iptNombreProductoEdit" type="text" value="{{ rsProducto['codigo'] }} - {{ rsProducto['nombre'] }}" readonly="readonly" disabled>
            <label class="mdl-textfield__label" for="LP_iptNombreProductoEdit">Artículo / Insumo / Producto</label>
            <span class="mdl-textfield__error">Seleccione el Articulo / Insumo / Producto</span>
          </div>
        </div>
      {% endif %}

        <div class="mdl-cell mdl-cell--12-col">
          <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
            <input class="mdl-textfield__input" name="LP_iptCentroCostoEdit" id="LP_iptCentroCostoEdit" type="text" value="{% if rsCentroCosto['codigo'] != '' %}{{ rsCentroCosto['codigo'] }} - {{ rsCentroCosto['descripcion'] }}{% endif %}">
            <label class="mdl-textfield__label" for="LP_iptCentroCostoEdit">Centro de costo</label>
            <span class="mdl-textfield__error">Seleccione un centro de costo</span>
          </div>
        </div>

        <div class="mdl-cell mdl-cell--4-col">
          <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
            <input class="mdl-textfield__input" name="LP_iptUnidadMedidaEdit" id="LP_iptUnidadMedidaEdit" type="text" value="{{ rsProducto['medida'] }}" readonly="readonly" disabled>
            <label class="mdl-textfield__label" for="LP_iptUnidadMedidaEdit">Unidad Medida</label>
          </div>
        </div>
        <div class="mdl-cell mdl-cell--4-col">
          <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
            <input class="mdl-textfield__input" name="LP_iptCostoEdit" id="LP_iptCostoEdit" type="text" value="{{ rsProducto['precio'] }}" readonly="readonly" disabled>
            <label class="mdl-textfield__label" for="LP_iptCostoEdit">Precio</label>
          </div>
        </div>
        <div class="mdl-cell mdl-cell--4-col">
          <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
            <input class="mdl-textfield__input" name="LP_iptDisponibleEdit" id="LP_iptDisponibleEdit" type="text" value="{{ rsProducto['disponible'] }}" readonly="readonly" disabled>
            <label class="mdl-textfield__label" for="LP_iptDisponibleEdit">Disponible</label>
          </div>
        </div>
        <div class="mdl-cell mdl-cell--4-col">
          <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
            <input class="mdl-textfield__input" name="LP_iptCantidadEdit" id="LP_iptCantidadEdit" type="text" value="{{ rsProducto['cantidad'] }}" >
            <label class="mdl-textfield__label" for="LP_iptCantidadEdit">Cantidad</label>
            <span class="mdl-textfield__error">Ingrese la cantidad</span>
          </div>
        </div>

      {% if rsProducto['pdd_prs_id'] == 0 %}
        <div class="mdl-cell mdl-cell--4-col">
          <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label">
            <label class="mdl-checkbox mdl-js-checkbox mdl-js-ripple-effect" for="LP_iptDescontarEdit">
              <input type="checkbox" id="LP_iptDescontarEdit" name="LP_iptDescontarEdit" class="mdl-checkbox__input" value="1" disabled>
              <span class="mdl-checkbox__label">Descontar</span>
              <span class="mdl-textfield__error">Seleccione la opción</span>
            </label>
          </div>
        </div>
        <div class="mdl-cell mdl-cell--4-col">
          <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label">
            <select class="mdl-textfield__input" name="LP_iptNroCuotaEdit" id="LP_iptNroCuotaEdit" disabled>
              {{ optionsNroCuotas }}
            </select>
            <label class="mdl-textfield__label" for="LP_iptNroCuotaEdit">Nro Cuota</label>
            <span class="mdl-textfield__error">Ingrese la cantidad</span>
          </div>
        </div>
      {% else %}
        <div class="mdl-cell mdl-cell--4-col">
          <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label">
            <label class="mdl-checkbox mdl-js-checkbox mdl-js-ripple-effect" for="LP_iptDescontarEdit">
              <input type="checkbox" id="LP_iptDescontarEdit" name="LP_iptDescontarEdit" class="mdl-checkbox__input" value="1" {% if rsProducto['pdd_descontar'] == 1 %}checked{% endif %}>
              <span class="mdl-checkbox__label">Descontar</span>
              <span class="mdl-textfield__error">Seleccione la opción</span>
            </label>
          </div>
        </div>
        <div class="mdl-cell mdl-cell--4-col">
          <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label">
            <select class="mdl-textfield__input" name="LP_iptNroCuotaEdit" id="LP_iptNroCuotaEdit">
              {{ optionsNroCuotas }}
            </select>
            <label class="mdl-textfield__label" for="LP_iptNroCuotaEdit">Nro Cuota</label>
            <span class="mdl-textfield__error">Ingrese la cantidad</span>
          </div>
        </div>
      {% endif %}

        <div class="mdl-cell mdl-cell--12-col">
          <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">            
            <textarea class="mdl-textfield__input" type="text" rows= "3"  name="LP_iptComentarioEdit" id="LP_iptComentarioEdit" >{{ rsProducto['comentario'] }}</textarea>
            <label class="mdl-textfield__label" for="LP_iptComentarioEdit">Comentario adicional</label>
            <span class="mdl-textfield__error">Ingrese el comentario</span>
          </div>
        </div>
      </div>
</form>
