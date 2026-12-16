$(function(){
    let accion = "u",
        flag=false;

    consultarDatos();

    $("#tablaDetalles").enterNavigation({ modo: 'fila' });

    $("#tablaPrincipal tbody").on('click','tr', function(e) {
        e.preventDefault();

        $.post(RUTA+"transferencias/consultID",{id:$(this).data('indice'),guia:$(this).data('guia')},
            function (data, text, requestXHR) {

                let numero = $.strPad(data.cabecera[0].idreg,6);

                $("#codigo_costos_origen").val(data.cabecera[0].codigo_origen);
                $("#codigo_costos_destino").val(data.cabecera[0].codigo_destino);
                $("#motivo_transferencia").val(data.cabecera[0].movalma);
                $("#usuario_genera").val(data.cabecera[0].cusuario);
                $("#numero").val(numero);
                $("#movimiento").val(data.cabecera[0].movimiento);
                $("#corigen").val(data.cabecera[0].costo_origen);
                $("#cdestino").val(data.cabecera[0].costo_destino);
                $("#aprueba").val(data.cabecera[0].cnombres);
                $("#almacen_origen_despacho").val(data.cabecera[0].origen);
                $("#almacen_destino_despacho").val(data.cabecera[0].destino);
                $("#tipo").val(data.cabecera[0].tipo);
                $("#codigo_transferencia").val(data.cabecera[0].idreg);

                $("#tablaDetalles tbody")
                    .empty()
                    .append(data.detalles);

                if (data.guias.length == 1) {
                    $("#id_guia").val(data.guias[0].idreg);
                    $("#numero_guia").val(data.guias[0].cnumguia);
                    $("#fgemision").val(data.guias[0].fguia);
                    $("#ftraslado").val(data.guias[0].ftraslado);
                    $("#almacen_origen").val(data.guias[0].corigen);
                    $("#almacen_origen_direccion").val(data.guias[0].cdirorigen);
                    $("#almacen_destino").val(data.guias[0].cdestino);
                    $("#almacen_destino_direccion").val(data.guias[0].cdirdest);
                    $("#empresa_transporte_razon").val(data.guias[0].centi);
                    $("#direccion_proveedor").val(data.guias[0].centidir);
                    $("#ruc_proveedor").val(data.guias[0].centiruc);
                    $("#modalidad_traslado").val(data.guias[0].ctraslado);
                    $("#tipo_envio").val(data.guias[0].cenvio);
                    $("#autoriza").val(data.guias[0].cautoriza);
                    $("#destinatario").val(data.guias[0].cdestinatario);
                    $("#observaciones").val(data.guias[0].cobserva);
                    $("#nombre_conductor").val(data.guias[0].cnombre);
                    $("#licencia_conducir").val(data.guias[0].clicencia);
                    $("#marca").val(data.guias[0].cmarca);
                    $("#placa").val(data.guias[0].cplaca);

                    $(".primeraBarra").css("background","#0078D4");
                    $(".primeraBarra span").text('Datos Generales');

                    accion = "u";
                }
            },
            "json"
        );

        $("#proceso").fadeIn();

        return false;
    });

    $("#nuevoRegistro").click(function (e) { 
        e.preventDefault();

        document.getElementById("guiaremision").reset();
        document.getElementById("formProceso").reset();

        $("#estado")
            .removeClass()
            .addClass("textoCentro estado w100por procesando");
        $("#tablaDetalles tbody").empty();
        $("#proceso").fadeIn();

        $("#tipo").val("SALIDA X OC");
        $("#codigo_movimiento").val(144);

        $('#barra_notifica').removeClass('primerabarra');

        $(".primeraBarra").css("background","#0078D4");
        $(".primeraBarra span").text('Datos Generales');
        
        accion = 'n';

        return false;
    });

    $("#closeProcess").click(function (e) { 
        e.preventDefault();

        $("form")[0].reset();
        $("form")[1].reset();

        document.getElementById("guiaremision").reset();
        
        $("#proceso").fadeOut();
        return false;
    });

    $(".mostrarLista").focus(function (e) { 
        e.preventDefault();

        if (accion !="n") {
            return false;
        }
        
        $(this).next().slideDown();

        return false;
    });

    $(".cerrarLista").focus(function (e) { 
        e.preventDefault();
        
        $(".lista").fadeOut();

        return false;
    });

    $(".lista").on("click",'a', function (e) {
        e.preventDefault();

        let control = $(this).parent().parent().parent();
        let destino = $(this).parent().parent().parent().prev();
        let contenedor_padre = $(this).parent().parent().parent().attr("id");
        let id = "";
        let codigo = $(this).attr("href");
        let almacen = $(this).data("almacen");
        
        control.slideUp()
        destino.val($(this).text());
        id = destino.attr("id");

        if (contenedor_padre == "listaCostosOrigen"){
            $("#codigo_costos_origen").val(codigo);
            $("#codigo_almacen_origen").val(almacen);
        }else if(contenedor_padre == "listaCostosDestino"){
            $("#codigo_costos_destino").val(codigo);
            $("#codigo_almacen_destino").val(almacen);
        }else if(contenedor_padre == "listaAprueba"){
            $("#codigo_aprueba").val(codigo);
        }else if(contenedor_padre == "listaAprueba"){
            $("#codigo_aprueba").val(codigo);
        }else if(contenedor_padre == "listaOrigen"){
            $("#codigo_almacen_origen").val(codigo);
        }else if(contenedor_padre == "listaDestino"){
            $("#codigo_almacen_destino").val(codigo);
        }else if(contenedor_padre == "listaMovimiento"){
            $("#codigo_movimiento").val(codigo);
        }else if(contenedor_padre == "listaCriterio"){
            $("#motivo_transferencia").val(codigo);
        }

        return false;
    });

    $(".tituloVentana").on("click","a", function (e) {
        e.preventDefault();

        $(this).parent().parent().parent().parent().fadeOut();

        return false;
    });

    $("#guiaRemision").click(function (e) { 
        e.preventDefault();
        
        try {
            if ($("#numero").val().length == 0 ) throw "Grabe el documento";

            $("#vistadocumento").fadeIn();

        } catch (error) {
            mostrarMensaje(error,'mensaje_error');
        }

        return false;
    });

    $("#tablaDetalles tbody").on('click','a', function (e) {
        e.preventDefault();

        return false;
    });

    $(".tituloDocumento").on("click","#closeDocument", function (e) {
        e.preventDefault();

        $(this).parent().parent().parent().parent().parent().fadeOut();

        return false;
    });

    $("#saveRegister").click(function(e){
        e.preventDefault();

        let result = {},
            pedido = $("#tablaDetalles tbody >tr").data("pedido");

        $.each($("#formProceso").serializeArray(),function(){
            result[this.name] = this.value;
        });

        try {
            
            if ( $("#codigo_costos_origen").val() == "" ) throw new Error("ingrese el centro de costos origen");
            if ( $("#codigo_costos_destino").val() == "" ) throw new Error("Ingrese el centro de costos destino");
            if ( $("#tablaDetalles tbody tr").length == 0) throw new Error("Seleccione el pedido para transferir");
            if (verificarCantidadesInput()) throw  new Error("Verifique las cantidades ingresadas");

            if ( accion == "n" ) {
                console.log(result,detalles(false));

                return false;
                
                $("#esperar").css("opacity","1").fadeIn();

                $.post(RUTA+"transferencias/registro",{cabecera:result,
                                                    detalles:JSON.stringify(detalles(false)),
                                                    idpedido:pedido,
                                                    atendidos:suma_atendidos(),
                                                    estado:accion},
                    function (data, textStatus, jqXHR) {
                        if(data.estado){
                            mostrarMensaje(data.mensaje,"mensaje_correcto");
                            $("#numero").val(data.documento);
                            $("#codigo_transferencia").val(data.indice);

                            $(".primeraBarra").css("background","#819830");
                            $(".primeraBarra span").text('Datos Generales ... Grabado');
                            accion == "u"
                        }else{
                            mostrarMensaje(data.mensaje,"mensaje_error");
                        }

                        $("#esperar").css("opacity","0").fadeOut();
                    },
                    "json"
                );
            }

        } catch (error) {
            mostrarMensaje(error,'mensaje_error');
        }

        return false;
    });

    $(".cerrarLista").focus(function (e) { 
        e.preventDefault();
        
        $(".lista").fadeOut();

        return false;
    });
    
    $(".btnCallMenu").click(function (e) { 
        e.preventDefault();
        
        $(this).next().fadeIn();

        return false
    });

    $(".lista").on("click",'a', function (e) {
        e.preventDefault();

        let control = $(this).parent().parent().parent();
        let destino = $(this).parent().parent().parent().prev();
        let contenedor_padre = $(this).parent().parent().parent().attr("id");
        let id = "";
        let codigo = $(this).attr("href");
        
        control.slideUp()

        destino.val($(this).text());
        id = destino.attr("id");

        if(contenedor_padre == "listaMovimiento"){
            $("#codigo_movimiento").val(codigo);
        }else if(contenedor_padre == "listaAprueba"){
            $("#codigo_aprueba").val(codigo);
            $("#autoriza").val($(this).text());
        }else if(contenedor_padre == "listaOrigen"){
            $("#codigo_almacen_origen").val(codigo);
            $("#codigo_origen").val(codigo);
            $("#almacen_origen").val($(this).text());
            $("#almacen_origen_direccion").val($(this).data('direccion'));
        }else if(contenedor_padre == "listaDestino"){
            $("#codigo_almacen_destino").val(codigo);
            $("#almacen_destino").val($(this).text());
            $("#almacen_destino_direccion").val($(this).data('direccion'));
        }else if(contenedor_padre == "listaAutoriza"){
            $("#autoriza").val($(this).text());
            $("#codigo_autoriza").val(codigo);
        }else if(contenedor_padre == "listaDespacha"){
            $("#codigo_despacha").val(codigo);
        }else if(contenedor_padre == "listaDestinatario"){
            $("#destinatario").val($(this).text());
            $("#codigo_destinatario").val(codigo);
        }else if(contenedor_padre == "listaModalidad"){
            $("#modalidad_traslado").val($(this).text());
            $("#codigo_modalidad").val(codigo);
        }else if(contenedor_padre == "listaEnvio"){
            $("#tipo_envio").val($(this).text());
            $("#codigo_tipo").val(codigo);
        }else if(contenedor_padre == "listaEntidad"){
            $("#codigo_entidad_transporte").val(codigo);
            $("#empresa_transporte_razon").val($(this).text());
            $("#ruc_proveedor").val($(this).data("ruc"));
            $("#direccion_proveedor").val($(this).data("direccion"));
        }

        return false;
    });

    $("#importRequest").click(function (e) { 
        e.preventDefault();

        try {
            if ($("#codigo_aprueba").val() == 0) throw "Elija la persona que aprueba";
            if ($("#codigo_costos_origen").val() == 0) throw "Indique el centro de costos"; 

            $("#esperar").fadeIn();

            $.post(RUTA+"transferencias/pedidos", {cc:$("#codigo_costos_destino").val(),pedido:""},
                function (data, textStatus, jqXHR) {
                    $("#tablaPedidos tbody").empty().append(data);

                        $("#pedidos").fadeIn();
                        $("#esperar").fadeOut();
                },
                "text"
            );
        } catch (error) {
            mostrarMensaje(error,"mensaje_error");
        }
        
        return false
    });

    $("#tablaPedidos tbody").on("click", "tr", function () {
        const indice = $(this).data('indice');
        const origen = $("#codigo_costos_origen").val();

        $(this).remove();

        $.post(RUTA + "transferencias/items",
            { indice: indice, origen: origen },
            function (data) {
                if (!data.success || !data.datos || !data.datos.length) {
                    mostrarMensaje("Sin items para este pedido","mensaje_error");
                    return;
                }

                data.datos.forEach(item => {

                    const nroItem = $("#tablaDetalles tbody tr").length + 1;

                    const tr = `<tr data-iditem="${item.iditem}"
                            data-aprobado="${item.cant_aprob ?? 0}"
                            data-pedido="${item.idpedido}"
                            data-idprod="${item.idprod}"
                            data-costos="${item.idcostos}"
                            data-orden="${item.cant_orden ?? 0}"
                            data-almacen=""
                            data-grabado="0"
                            data-separado="0">
                            <td class="textoCentro"></td>
                            <td class="textoCentro"><input type="checkbox" name="swSave" checked></td>
                            <td>${item.ccodprod}</td>
                            <td class="pl20px"><span title="${item.cdesprod}">${item.cdesprod}</span></td>
                            <td class="textoCentro">${item.cabrevia}</td>
                            <td class="textoCentro"><strong>${Number(item.cant_pedida ?? 0).toFixed(2)}</strong></td>
                            <td class="textoDerecha">${Number(item.cant_atend ?? 0).toFixed(2)}</td>
                            <td>
                                <input type="number" step="any" placeholder="0.00"
                                    onchange="(function(el){el.value=parseFloat(el.value||0).toFixed(2);})(this)"
                                    onclick="this.select()">
                            </td>
                            <td><input type="date"></td>
                            <td><input type="text"></td>
                            <td class="textoDerecha">${Number(item.total_atendido ?? 0).toFixed(2)}</td>
                            <td><input type="text"></td>
                            <td class="textoCentro">${item.nrodoc}</td>
                        </tr>`;

                    $("#tablaDetalles tbody").append(tr);
                });

                renumerarItems();

                // Aquí podrías llenar el contador de items
                // $("#totalItems").text(data.total_items);
            },
            "json"
        ).fail(function (xhr) {
            console.error("Error al cargar items:", xhr.responseText);
        });
    });
    
    $("#tablaDetalles tbody").on('dblclick','tr', function(e) {
        e.preventDefault();

        $(this).toggleClass('semaforoNaranja');

        if ($(this).hasClass('semaforoNaranja')){
            $(this).attr('data-separado',1);
        }else {
            $(this).attr('data-separado',0);
        }

        return false;
    });

    $("#txtBuscarPedido").keyup(function (e) { 
        if(e.which == 13) {
            $("#esperar").fadeIn();
            
            $.post(RUTA+"transferencias/pedidos", {cc:$("#codigo_costos_destino").val(),pedido:$(this).val()},
                function (data, textStatus, jqXHR) {
                    $("#tablaPedidos tbody")
                        .empty()
                        .append(data);
                    $("#esperar").fadeOut();
                },
                "text"
            );
        }
    });

    $("#saveDocument").click(function(e){
        e.preventDefault();

        let result = {};

        if ($("#numero_guia").val() == "") {
            accion = "n";
        }

        $.each($("#guiaremision").serializeArray(),function(){
            result[this.name] = this.value;
        });

        $.post(RUTA+"transferencias/GrabaGuia", {cabecera:result,
                                                nota: $("#codigo_transferencia").val(),
                                                operacion:accion},
            function (data, textStatus, jqXHR) {
                mostrarMensaje(data.mensaje,"mensaje_correcto");
                $("#guia,#numero_guia").val(data.guia);

                accion = "u";
            },
            "json"
        );

        return false;
    });

    $("#previewDocument").click(function (e) { 
        e.preventDefault();
        
        try {
            let result = {};

            $.each($("#guiaremision").serializeArray(),function(){
                result[this.name] = this.value;
            });

            if (result['numero_guia'] == "") throw "Ingrese el Nro. de Guia";
            if (result['codigo_entidad'] == "") throw "Seleccione la empresa de transportes";
            if (result['codigo_traslado'] == "") throw "Seleccione la modalidad de traslado";
            
            
            $.post(RUTA+"transferencias/vistaPreviaGuiaRemisioNotas", {cabecera:result,
                                                            detalles:JSON.stringify(detalles(false)),
                                                            proyecto: $("#corigen").val()},
                function (data, textStatus, jqXHR) {
                        
                       if (data.archivo !== ""){
                            $(".ventanaVistaPrevia iframe")
                            .attr("src","")
                            .attr("src",data.archivo);
        
                            $("#vistaprevia").fadeIn();
                       }
                    },
                    "json"
            );
        } catch (error) {
            mostrarMensaje(error,'mensaje_error');
        }
        
        return false
    });

    $("#closePreview").click(function (e) { 
        e.preventDefault();

        $(".ventanaVistaPrevia iframe").attr("src","");
        $("#vistaprevia").fadeOut();

        return false;
    })

    $("#printDocument").click(function (e) { 
        e.preventDefault();

        try {
            let result = {};

            $.each($("#guiaremision").serializeArray(),function(){
                result[this.name] = this.value;
            });

            if (result['numero_guia'] == "") throw "Ingrese el Nro. de Guia";
            if (result['codigo_entidad'] == "") throw "Seleccione la empresa de transportes";
            if (result['codigo_traslado'] == "") throw "Seleccione la modalidad de traslado";
            
            $.post(RUTA+"transferencias/preImpresoGuiasTransf", {cabecera:result,
                                              detalles:JSON.stringify(detalles(false)),
                                              proyecto: $("#corigen").val(),
                                              nota: $("#codigo_transferencia").val(),
                                              operacion:accion},
                function (data, textStatus, jqXHR) {
                        
                       if (data.archivo !== ""){
                            $("#imprimir iframe")
                            .attr("src","")
                            .attr("src",data.archivo);

                            $("#imprimir").fadeIn(function(){
                                $("#imprimir").fadeOut();
                                document.getElementById("iFramePdf").contentWindow.print();
                            })
                       }
                    },
                    "json"
            );
        } catch (error) {
            mostrarMensaje(error,'mensaje_error');
        }

        return false;
    });

    $("#closePreviewPrinter").click(function (e) { 
        e.preventDefault();
        
        $("#imprimir").fadeOut();

        return false;
    });

    $("#tablaPrincipalPedidos").on('click','tr', function(e) {
        e.preventDefault();

        $.post(RUTA+"transferencias/consultaId", {id:$(this).data("indice")},
            function (data, textStatus, jqXHR) {
                
                
                $("#numero_pedido").val($.strPad(data.cabecera[0].nrodoc,6));
                $("#vista_previa").val(data.cabecera[0].docfPdfPrev);
                $("#emision").val(data.cabecera[0].emision);
                $("#costos").val(data.cabecera[0].proyecto);
                $("#area").val(data.cabecera[0].area);
                $("#transporte").val(data.cabecera[0].transporte);
                $("#concepto").val(data.cabecera[0].concepto);
                $("#solicitante").val(data.cabecera[0].nombres);
                $("#tipo_pedido").val(data.cabecera[0].tipo);
                //$("#vence").val(data.cabecera[0].vence);
                $("#estado").val(data.cabecera[0].estado);
                $("#espec_items").val(data.cabecera[0].detalle);
                $("#partida").val(data.cabecera[0].cdescripcion);
               
               

                $("#tablaDetallesPedido tbody")
                    .empty()
                    .append(data.detalles);
                
                $("#vistaPedido").fadeIn();
            },
            "json"
        );

        return false;
    });

    $("#closeProcessRequest").click(function (e) { 
        e.preventDefault();

        $("#vistaPedido").fadeOut();
        
        return false;
    });

    $("#preview").click(function(e){
        e.preventDefault();

        try {
            let result = {};

            $.each($("#formProceso").serializeArray(),function(){
                result[this.name] = this.value;
            });

            //if ( tipoVista == null ) throw "Por favor grabar el documento";

            $.post(RUTA+"transferencias/variosPdfs", {cabecera:result,
                                                detalles:JSON.stringify(detalles(1))},
                function (data, textStatus, jqXHR) {
                    $(".ventanaVistaPrevia iframe")
                    .attr("src","")
                    .attr("src",data);

                    $("#vistaTransferencia").fadeIn();
                },
                "text"
            );

        } catch (error) {
            mostrarMensaje(error,'mensaje_error');
        }
    
        return false;
    });

    $(".buscaGuia").on("keyup", function() {
        var value = $(this).val().toLowerCase();
        
        if ($(this).val() == "") {
            $(".datosEntidad").val("");
            $(".lista").fadeOut();
        }else {
            //asignar a una variable el contenido
            let l = "#"+ $(this).next().next().attr("id")+ " li a"

            $(l).filter(function() {
                $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1)
            });
        }
    });

    $("#closePreviewNota").click(function(e){
        e.preventDefault();

        $("#vistaTransferencia").fadeOut();

        return false;
    });

    $("#btnConsulta").click(function(e){
        e.preventDefault();

        consultarDatos();

        return false;
    });

    $("#tablaDetalles tbody").on("input", "input[type=number]", function () {
        const $fila = $(this).closest("tr");
        const cantidad = parseFloat($(this).val() || 0);
        const aprobado = parseFloat($fila.data("aprobado") || 0);

        if (cantidad > 0 && cantidad <= aprobado) {
            $fila.removeClass('fila-error');
        }
    });

    function consultarDatos(){
        try {
            const formData = new FormData();
            formData.append('guia',$("#guiaSearch").val());
            formData.append('costos',$("#costosSearch").val());
            formData.append('mes',$("#mesSearch").val());
            formData.append('anio',$("#anioSearch").val());
            formData.append('nota',$("#notaSearch").val());
            formData.append('usr',$("#id_user").val());

            $("#tablaPrincipal tbody").empty();

            $("#esperar").fadeIn();

            let indice = 1;

            fetch(RUTA+"transferencias/listaTransferencias",{
                method:'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                data.datos.forEach(element => {
                    const tr = document.createElement('tr');
                    tr.classList.add('pointer');
                    tr.dataset.indice = element.idreg;
                    tr.dataset.guia = element.cnumguia;
                    tr.innerHTML = `<td class="textoCentro"><strong>${element.idreg}</strong></td>
                                    <td class="pl20px">${element.ftraslado}</td>
                                    <td class="pl20px"><span title="${element.origen_cc}">${element.origen_cc}</span></td>
                                    <td class="pl20px"><span title="${element.destino_cc}">${element.destino_cc}</span></td>
                                    <td class="textoCentro"><strong>${element.cnumguia || ''}</strong></td>
                                    <td class="textoCentro">${element.nrodoc || ''}</td>`;

                    $("#tablaPrincipal tbody").append(tr);
                });

                $("#esperar").fadeOut().promise().done(function(e){
                    iniciarPaginador();
                });
            })
        } catch (error) {
            mostrarMensaje(error.message,'mensaje_error')
        }
    }

    function renumerarItems() {
        $("#tablaDetalles tbody tr").each(function (i) {
            $(this).find("td:first").text(i + 1);
        });
    }
})

suma_atendidos = () => {
    let TABLA = $("#tablaDetalles tbody >tr"),
        suma = 0;

    TABLA.each(function(){
        cantidad = $(this).find('td').eq(8).children().val();

        if (cantidad != '')
            suma = parseFloat(cantidad) + suma;
    });

    return suma;
}

/*detalles = (flag) =>{
    DETALLES = [];

    let TABLA = $("#tablaDetalles tbody >tr");
    
    TABLA.each(function(){
        let ITEM            = $(this).find('td').eq(0).text(),
            IDPROD          = $(this).data("idprod"),
            GRABADO         = $(this).data("grabado"),
            COSTOS          = $(this).data("costos"),
            ORIGEN          = $("#codigo_almacen_origen").val(),
            CANTIDAD        = $(this).find('td').eq(6).children().val(),// cantidad
            OBSER           = $(this).find('td').eq(10).children().val(),
            CODIGO          = $(this).find('td').eq(1).text(),//codigo
            UNIDAD          = $(this).find('td').eq(3).text(),//unidad
            DESTINO         = $("#codigo_almacen_destino").val(),
            DESCRIPCION     = $(this).find('td').eq(2).text(),//unidad
            PEDIDO          = $(this).data("pedido"),
            IDITEM          = $(this).data("iditem"),
            APROBADO        = $(this).data("aprobado"),
            COMPRADO        = 0,
            OBSERVACIONES   = $(this).find('td').eq(10).children().val(),
            NROPEDIDO       = $(this).find('td').eq(11).text(),
            SEPARADO        = $(this).data("separado"),
            VENCE           = $(this).find('td').eq(7).val(),
            CONDICION       = $(this).find('td').eq(8).val(),
            ATENDIDO        = null;

    
        item = {};

        //if (!GRABADO) {
            item['item']         = ITEM;
            item['idprod']       = IDPROD;
            item['origen']       = ORIGEN;
            item['cantidad']     = CANTIDAD;
            item['obser']        = OBSER;
            item['codigo']       = CODIGO;
            item['descripcion']  = DESCRIPCION;
            item['unidad']       = UNIDAD;
            item['destino']      = DESTINO;
            item['iditem']       = IDITEM;
            item['pedido']       = PEDIDO;
            item['aprobado']     = APROBADO;
            item['comprado']     = COMPRADO;
            item['costos']       = COSTOS;
            item['nropedido']    = NROPEDIDO;
            item['separado']     = SEPARADO;
            item['atendido']     = ATENDIDO;
            item['vence']        = VENCE;
            item['condicion']    = CONDICION;
            item['observaciones']= OBSERVACIONES;
                
            DETALLES.push(item);
        //}     
    })

    return DETALLES; 
}*/

detalles = (flag) => {
    DETALLES = [];

    let TABLA = $("#tablaDetalles tbody > tr");
    let hayError = false;

    TABLA.each(function () {
        // 1) ¿Checkbox marcado?
        let checked = $(this).find('input[name="swSave"]').is(':checked');

        if (!checked) {
            return; // no se guarda, pero tampoco es error
        }

        // Datos
        let ITEM        = $(this).find('td').eq(0).text(),
            IDPROD      = $(this).data("idprod"),
            GRABADO     = $(this).data("grabado"),
            COSTOS      = $(this).data("costos"),
            ORIGEN      = $("#codigo_almacen_origen").val(),
            CANTIDAD    = parseFloat($(this).find('td').eq(7).children().val() || 0),
            OBSER       = $(this).find('td').eq(11).children().val(),
            CODIGO      = $(this).find('td').eq(2).text(),
            UNIDAD      = $(this).find('td').eq(4).text(),
            DESTINO     = $("#codigo_almacen_destino").val(),
            DESCRIPCION = $(this).find('td').eq(3).text(),
            PEDIDO      = $(this).data("pedido"),
            IDITEM      = $(this).data("iditem"),
            APROBADO    = $(this).data("aprobado"),
            COMPRADO    = 0,
            OBSERVACIONES = $(this).find('td').eq(11).children().val(),
            NROPEDIDO   = $(this).find('td').eq(12).text(),
            SEPARADO    = $(this).data("separado"),
            VENCE       = $(this).find('td').eq(8).find('input[type=date]').val(),
            CONDICION   = $(this).find('td').eq(9).find('input[type=text]').val(),
            ATENDIDO    = null;

        // 2) Validar cantidad <= aprobado
        let tope = parseFloat(APROBADO || 0);

        if (CANTIDAD > tope) {
            hayError = true;
            // Opcional: marcar la fila para que el usuario vea cuál falló
            $(this).addClass('fila-error');

            // Puedes mostrar mensaje por fila o acumular y mostrar al final
            mostrarMensaje(
                `Item ${ITEM}: la cantidad (${CANTIDAD}) supera lo aprobado (${tope})`,
                "mensaje_error"
            );
            return; // no guardar este ítem
        }

        if (CANTIDAD <= 0) {
            hayError = true;
            $(this).addClass('fila-error');
            mostrarMensaje(`Item ${ITEM}: cantidad debe ser mayor a 0`, "mensaje_error");
            return;
        }

        // 3) Armar el objeto
        let item = {};
        item['item']          = ITEM;
        item['idprod']        = IDPROD;
        item['origen']        = ORIGEN;
        item['cantidad']      = CANTIDAD;
        item['obser']         = OBSER;
        item['codigo']        = CODIGO;
        item['descripcion']   = DESCRIPCION;
        item['unidad']        = UNIDAD;
        item['destino']       = DESTINO;
        item['iditem']        = IDITEM;
        item['pedido']        = PEDIDO;
        item['aprobado']      = APROBADO;
        item['comprado']      = COMPRADO;
        item['costos']        = COSTOS;
        item['nropedido']     = NROPEDIDO;
        item['separado']      = SEPARADO;
        item['atendido']      = ATENDIDO;
        item['vence']         = VENCE;
        item['condicion']     = CONDICION;
        item['observaciones'] = OBSERVACIONES;

        DETALLES.push(item);
    });

    // Si hubo error, retornar array vacío o null (según cómo uses la función)
    if (hayError) {
        return []; // o return null;  → el que llama debe saber que falló
    }

    return DETALLES;
};

verificarCantidadesInput = () =>{
    let TABLA = $("#tablaDetalles tbody >tr"),
        errorCantidad = false;

    TABLA.each(function(){
        let cantidad    = parseInt($(this).find("td").eq(4).text()),// cantidad
            cantdesp    = parseInt($(this).find('td').eq(6).children().val());

        if( cantidad < cantdesp) {
            errorCantidad = true
        }       
    })

    return errorCantidad;
}

