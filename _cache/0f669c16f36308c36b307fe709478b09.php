
<div id="tabstrip" style="height: 100%;">
   
</div>




<script>

var startPage = function() {

    //  $("#tabstrip").kendoTabStrip({
    //     dataTextField: "label",
    //     dataContentField: "content",
    //     dataSource: new kendo.data.DataSource({
	// 			transport: {
	// 				read: {
	// 					url: "/ventas/wsg/procesos-venta/kendo",
	// 					dataType: "jsonp",
	// 					type:'post'
						
	// 				},
	// 			},
	// 			schema: {
	// 				data: 'data',
	// 				total: 'count'
	// 			},
	// 		}),
    //      contentLoad: onContentLoad
    // });

    if ($("#tabstrip").data("kendoDropDownList")) {
			console.log('Ya existe el tabStript '+ $("#tabstrip").attr('id'));
			return false;
		}


    // attach select event handler during initialization
    $("#tabstrip").kendoTabStrip({
        height: 500,
        value: "Tab1",
        dataTextField: "Name",
        dataContentUrlField: "ContentUrl",
        dataSource: [
          { Name: "Tab1", ContentUrl: "/ventas/wsg/procesos-venta/kendo" },
          { Name: "Tab2", ContentUrl: "/ventas/wsg/procesos-venta/kendo-venta" }
        ],
        contentLoad: function(e) {
              startPage();
        }
    }).data("kendoTabStrip");


};


 
</script>

