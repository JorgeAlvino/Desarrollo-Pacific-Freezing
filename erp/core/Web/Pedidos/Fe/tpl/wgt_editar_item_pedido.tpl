<form class="mdl-form-_ext" name="frm" id="OA_frmOrdenAtencionActualizarItem" action="/pedidos/wsg/procesos-orden-atencion/actualizar-item-pedido" method="post">    
    <input type="hidden" name="OA_iptIdProductoEdit" value="{{ itemProducto['idProducto'] }}">
    <input type="hidden" name="OA_iptIdColaboradorEdit" value="{{ idColaborador }}">
    <input type="hidden" name="OA_iptEsNuevoEdit" value="{{ itemProducto['esNuevo'] }}">
    <input type="hidden" name="OA_iptIdCentroCostoEdit" id="OA_iptIdCentroCostoEdit" value="{{ rsCentroCosto['id'] }}">
    <input type="hidden" name="OA_iptCostoEdit" id="OA_iptCostoEdit" value="{{ rsProducto['precio'] }}">

    <div class="mdl-cell mdl-cell--12-col mdl-cell--8-col-tablet mdl-cell--4-col-phone mdl-grid">
        
      {% if itemProducto['esNuevo'] == 1 %}      
        <div class="mdl-cell mdl-cell--12-col">
          <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
            <input class="mdl-textfield__input" name="OA_iptNombreProductoEdit" id="OA_iptNombreProductoEdit" type="text" value="{{ itemProducto['nombreProducto'] }}">
            <label class="mdl-textfield__label" for="OA_iptNombreProductoEdit">Artículo / Insumo / Producto</label>
            <span class="mdl-textfield__error">Seleccione el Articulo / Insumo / Producto</span>
          </div>
        </div>
      {% else %}
        <div class="mdl-cell mdl-cell--12-col">
          <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
            <input class="mdl-textfield__input" name="OA_iptNombreProductoEdit" id="OA_iptNombreProductoEdit" type="text" value="{{ rsProducto['codigo'] }} - {{ rsProducto['nombre'] }}" readonly="readonly" disabled>
            <label class="mdl-textfield__label" for="OA_iptNombreProductoEdit">Artículo / Insumo / Producto</label>
            <span class="mdl-textfield__error">Seleccione el Articulo / Insumo / Producto</span>
          </div>
        </div>
      {% endif %}

        <div class="mdl-cell mdl-cell--12-col">
          <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
            <input class="mdl-textfield__input" name="OA_iptCentroCostoEdit" id="OA_iptCentroCostoEdit" type="text" value="{% if rsCentroCosto['codigo'] != '' %}{{ rsCentroCosto['codigo'] }} - {{ rsCentroCosto['descripcion'] }}{% endif %}">
            <label class="mdl-textfield__label" for="OA_iptCentroCostoEdit">Centro de costo</label>
            <span class="mdl-textfield__error">Seleccione un centro de costo</span>
          </div>
        </div>

        <div class="mdl-cell mdl-cell--4-col">
          <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
            <input class="mdl-textfield__input" name="OA_iptUnidadMedidaEdit" id="OA_iptUnidadMedidaEdit" type="text" value="{{ rsProducto['medida'] }}" readonly="readonly" disabled>
            <label class="mdl-textfield__label" for="OA_iptUnidadMedidaEdit">Unidad Medida</label>
          </div>
        </div>
        <div class="mdl-cell mdl-cell--4-col">
          <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
            <input class="mdl-textfield__input" name="OA_iptPrecioEdit" id="OA_iptPrecioEdit" type="text" value="{{ rsProducto['precio'] }}" readonly="readonly" disabled>
            <label class="mdl-textfield__label" for="OA_iptPrecioEdit">Precio</label>
          </div>
        </div>
        <div class="mdl-cell mdl-cell--4-col">
          <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
            <input class="mdl-textfield__input" name="OA_iptDisponibleEdit" id="OA_iptDisponibleEdit" type="text" value="{{ rsProducto['disponible'] }}" readonly="readonly" disabled>
            <label class="mdl-textfield__label" for="OA_iptDisponibleEdit">Disponible</label>
          </div>
        </div>

        <div class="mdl-cell mdl-cell--4-col">
          <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
            <input class="mdl-textfield__input" name="OA_iptCantidadEdit" id="OA_iptCantidadEdit" type="text" value="{{ itemProducto['cantidad'] }}" >
            <label class="mdl-textfield__label" for="OA_iptCantidadEdit">Cantidad</label>
            <span class="mdl-textfield__error">Ingrese la cantidad</span>
          </div>
        </div>
        <div class="mdl-cell mdl-cell--4-col">
          <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label">
            <label class="mdl-checkbox mdl-js-checkbox mdl-js-ripple-effect" for="OA_iptDescontarEdit">
              <input type="checkbox" id="OA_iptDescontarEdit" name="OA_iptDescontarEdit" class="mdl-checkbox__input" {% if itemProducto['descontar'] == 1 %}checked{% endif %} value="1" {% if idColaborador== 0 %}disabled{% endif %}>
              <span class="mdl-checkbox__label">Descontar</span>
              <span class="mdl-textfield__error">Seleccione la opción</span>
            </label>
          </div>
        </div>
        <div class="mdl-cell mdl-cell--4-col">
          <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label">
            <select class="mdl-textfield__input" name="OA_iptNroCuotaEdit" id="OA_iptNroCuotaEdit"  {% if idColaborador== 0 %}disabled{% endif %}>
              {{ optionsNroCuotas }}
            </select>
            <label class="mdl-textfield__label" for="OA_iptNroCuotaEdit">Nro Cuota</label>
            <span class="mdl-textfield__error">Ingrese la cantidad</span>
          </div>
        </div>
        <div class="mdl-cell mdl-cell--8-col">
          <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">            
            <textarea class="mdl-textfield__input" type="text" rows= "3"  name="OA_iptComentario" id="OA_iptComentario" >{{ itemProducto['comentario'] }}</textarea>
            <label class="mdl-textfield__label" for="OA_iptComentario">Comentario adicional</label>
            <span class="mdl-textfield__error">Ingrese el comentario</span>
          </div>
        </div>
        <div class="mdl-cell mdl-cell--4-col mdl-cell--middle">
        	<div class="mdl-textfield mdl-textfield-_ext mdl-content__anchor-_ext">            
            	<label class="mdl-radio mdl-js-radio mdl-js-ripple-effect mdl-radio__inline-_ext" for="ItemConsumoEdit">
            		<input type="radio" id="ItemConsumoEdit" class="mdl-radio__button" name="OA_iptTipoItem" value="1" {% if itemProducto['itemTipo'] == 1 %} checked {% endif %}>
            		<span class="mdl-radio__label">Consumo</span>
            	</label>
            	<label class="mdl-radio mdl-js-radio mdl-js-ripple-effect mdl-radio__inline-_ext" for="ItemCompraEdit">
            		<input type="radio" id="ItemCompraEdit" class="mdl-radio__button" name="OA_iptTipoItem" value="2" {% if itemProducto['itemTipo'] == 2 %} checked {% endif %}>
            		<span class="mdl-radio__label">Compra</span>
            	</label>
            	<label class="mdl-textfield__label mdl-textfield__label-static-_ext" for="OA_iptTipoItem">Para:</label>
            	<span class="mdl-textfield__error">...</span>          
        	</div>
        </div>
      </div>
</form>
