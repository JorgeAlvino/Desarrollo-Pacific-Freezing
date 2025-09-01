<div class="mdl-grid mdl-grid--no-margin_ext">
	{% if rsPrpOrdenPagoArchivo['poa_extension'] == 'pdf' or rsPrpOrdenPagoArchivo['poa_extension'] == 'PDF' %}
	<div id="holder" style="border: 1px solid black; direction: ltr; width: 100%"></div>
	{% else %}
	<img class="img-space" src="/svc/get-file/pagos-{{ rsPrpOrdenPago['pop_emp_id'] }}-comprobantes-{{ rsPrpOrdenPagoArchivo['poa_nombre_archivo'] }}" alt="" style="margin: 0px 10px; width: 100%;">
	{% endif %}
</div>

<style>
	#holder{
	  background: #eee;
	  padding: 32px 0 16px 0;
	}
	.canvas-wrapper{
	  margin-bottom: 16px;
	}
	canvas{
	  margin: 0 auto;
	  display: block;
	}
</style>

<script type="text/javascript" charset="utf-8">

	var _tipoArchivo = "{{ rsPrpOrdenPagoArchivo['poa_extension'] }}";

	if(_tipoArchivo == 'pdf')
	{
		$(document).ready(function(){

			$.ajaxSetup({
				cache: true
			});
	
			var url = "/svc/get-file/pagos-{{ rsPrpOrdenPago['pop_emp_id'] }}-comprobantes-{{rsPrpOrdenPagoArchivo['poa_nombre_archivo']}}";
			console.log(url);

			function renderPDF(url, canvasContainer, options) {

				options = options || { scale: 1.5 };
        
				function renderPage(page) {
					var viewport = page.getViewport(options.scale);
					var wrapper = document.createElement("div");
					wrapper.className = "canvas-wrapper";
					 canvas = document.createElement('canvas');
					var ctx = canvas.getContext('2d');
					var renderContext = {
						canvasContext: ctx,
						viewport: viewport
					};

					canvas.height = viewport.height;
					canvas.width = viewport.width;
					wrapper.appendChild(canvas)
					canvasContainer.appendChild(wrapper);
        
					page.render(renderContext);
				}

				function renderPages(pdfDoc) {
					for(var num = 1; num <= pdfDoc.numPages; num++)
					pdfDoc.getPage(num).then(renderPage);
				}

				PDFJS.disableWorker = true;
				PDFJS.getDocument(url).then(renderPages);
			}   

			renderPDF(url, document.getElementById('holder'));
		});
	}
</script>