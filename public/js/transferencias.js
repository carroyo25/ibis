$(async function(){
    let accion = "u",
        flag=false;

    consultarDatos();

    // No recargues el script. Solo asegúrate de que esté inicializado:
    GRSelects.init();   // idempotente: si ya estaba, no hace nada

    //****funcion para pasar las tablas al presionar enter 
    $("#tablaDetalles").enterNavigation({ modo: 'fila' });
    /************************************************* */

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
                $("#guia").val(data.cabecera[0].cnumguia);

                $("#tablaDetalles tbody").empty();

                data.detalles.datos.forEach((item,index) => {
                    let indice = index+1;
                    const tr = `<tr class="pointer"
                                            data-grabado="1"
                                            data-itempedido="${item.iddetped}"
                                            data-idprod="${item.idcprod}" 
                                            data-codund="" 
                                            data-idx="${item.iditem}">
                                        <td class="textoCentro">${indice++}</td>
                                        <td></td>
                                        <td class="textoCentro">${item.ccodprod}</td>
                                        <td class="pl20px" title="${item.producto}"><span>${item.producto}</span></td>
                                        <td class="textoCentro">${item.cabrevia}</td>
                                        <td class="textoDerecha">${item.cant_atend}</td>
                                        <td class="textoDerecha"></td>
                                        <td class="textoDerecha">${item.ncanti}</td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td><span title="${item.cobserva}">${item.cobserva}</span></td>
                                        <td class="textoCentro">${item.pedido}</td>
                                    </tr>`;

                    $("#tablaDetalles tbody").append(tr);
                })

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

        //document.getElementById("guiaremision").reset();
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

        $("#saveRegister").prop("disabled", false);   // queda deshabilitado
        setBtnLoading($("#saveRegister"), false);
        
        accion = 'n';

        return false;
    });

    $("#closeProcess").click(function (e) { 
        e.preventDefault();

        $("form")[0].reset();
        $("form")[1].reset();

        //document.getElementById("guiaremision").reset();
        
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

    $("#saveRegister").click(function (e) {
        e.preventDefault();

        const $btn = $(this);

        setBtnLoading($btn, true);

        // 🔒 Evita doble envío
        if ($btn.data("enviando") === true) return false;
            $btn.data("enviando", true);
            $btn.prop("disabled", true);

        let result = {},
            pedido = $("#tablaDetalles tbody >tr").data("pedido");

        $.each($("#formProceso").serializeArray(), function () {
            result[this.name] = this.value;
        });

        try {
            if ($("#codigo_costos_origen").val() == "") throw new Error("ingrese el centro de costos origen");
            if ($("#codigo_costos_destino").val() == "") throw new Error("Ingrese el centro de costos destino");
            if ($("#tablaDetalles tbody tr").length == 0) throw new Error("Seleccione el pedido para transferir");

            const detalles = obtenerDetalles({ desdeInputs: true, validar: true });
            if (detalles.length === 0) {
                throw new Error("Hay filas con cantidades inválidas (marcadas en rojo). Corrígelas antes de grabar.");
            }

            if (accion == "n") {
                // 🌀 Spinner
                $("#esperar").css("opacity", "1").fadeIn();

                $.post(
                    RUTA + "transferencias/registro",
                    {
                        cabecera: result,
                        detalles: JSON.stringify(detalles),
                        idpedido: pedido,
                        atendidos: suma_atendidos(),
                        estado: accion,
                    },
                    function (data) {
                        if (data.estado) {
                            mostrarMensaje(data.mensaje, "mensaje_correcto");
                            $("#numero").val(data.documento);
                            $("#codigo_transferencia").val(data.indice);

                            $(".primeraBarra").css("background", "#819830");
                            $(".primeraBarra span").text("Datos Generales ... Grabado");

                            // ✅ Grabado con éxito: dejar el botón deshabilitado
                            //    para que no se pueda volver a enviar la misma transferencia
                            $btn.data("enviando", false);
                            $btn.prop("disabled", true);   // queda deshabilitado
                            setBtnLoading($btn, false);
                            // Si quieres que se reactive cuando cambien datos del form:
                            // $btn.data("grabado", true);
                            
                            agregarFila(data.indice,1);
                        } else {
                            mostrarMensaje(data.mensaje, "mensaje_error");
                            // ❌ Falló en backend: rehabilitar para reintentar
                            $btn.data("enviando", false);
                            $btn.prop("disabled", false);
                            setBtnLoading($btn, false);
                        }
                    },
                    "json"
                )
                .fail(function (xhr, status, err) {
                    // ❌ Falló la petición (red, 500, etc.): rehabilitar
                    mostrarMensaje("Error al grabar: " + (err || status), "mensaje_error");
                    $btn.data("enviando", false);
                    $btn.prop("disabled", false);

                    setBtnLoading($btn, false);
                })
                .always(function () {
                    $("#esperar").css("opacity", "0").fadeOut();
                });
            } else {
                // Si accion != "n" no se envía nada: rehabilitar
                $btn.data("enviando", false);
                $btn.prop("disabled", false);
            }
        } catch (error) {
            mostrarMensaje(error, "mensaje_error");
            // 🔓 Error de validación: rehabilitar
            $btn.data("enviando", false);
            $btn.prop("disabled", false);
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

            try {
                if ($("#numero").val().length == 0 ) throw "Grabe el documento";

                $.post(RUTA+"transferencias/variosPdfs", {id:$("#codigo_transferencia").val(),guia:$("#guia").val()},
                function (data, textStatus, jqXHR) {
                    $(".ventanaVistaPrevia iframe")
                    .attr("src","")
                    .attr("src",data);

                    $("#vistaTransferencia").fadeIn();
                    console.log(data);
                },
                "text"
            );

            } catch (error) {
                mostrarMensaje(error,'mensaje_error');
            }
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

    $("#grEmitirGuia").click(function (e) {
        e.preventDefault();

        const grNumber = ($("#grNumber").val() || "").trim();

        if (grNumber === "") {
            grEmitirGuia(accion);
        } else {
            mostrarMensaje("El documento ya fue registrado", "mensaje_advertencia");
        }

    });

    $("#anulRegister").click( async function(e){
        e.preventDefault();

        const indice = $("#codigo_transferencia").val();
        const permisos = await permisosUsuario();

        if (permisos[0]["elimina"] != null) {
            // Buscar la fila cuyo data-indice coincida con el código
            const fila = $('#tablaPrincipal tbody tr').filter(function () {
                return String($(this).data("indice")) === String(indice);
            });

            if (!fila.length) {
                mostrarMensaje("No se encontró la fila en la tabla", "mensaje_error");
                return;
            }

            const formData = new FormData();
            formData.append("indice",indice);

            fetch(RUTA+"transferencias/anulaRegistro/",{
                method:'POST',
                body:formData
            })
            .then(resp => resp.json())
            .then(data =>{
                fila.remove();
                $("#proceso").fadeOut();
                console.log(data);
            })
        } else {
            mostrarMensaje("No tiene acceso a esta opcion", "mensaje_correcto");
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
                                    <td class="textoCentro"><strong>${element.cnumguia || '-'}</strong></td>
                                    <td class="textoCentro">${element.pedidos || ''}</td>`;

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

    function agregarFila(indice){
        try {
            const formData = new FormData();
            formData.append('nota',indice);

            $("#esperar").fadeIn();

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
                                    <td class="textoCentro"><strong>${element.cnumguia || '-'}</strong></td>
                                    <td class="textoCentro">${element.pedidos || ''}</td>`;
                    
                    $("#tablaPrincipal tbody").prepend(tr);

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

    async function grEmitirGuia(sw) {
        // ============ 1. RECOLECTAR CABECERA ============
        const cabecera = {
            tipoGuia:        document.getElementById("grTipoGuia").value,
            fechaEmision:    document.getElementById("grFechaEmision").value,
            fechaTraslado:   document.getElementById("grFechaTraslado").value,

            rucDestinatario: document.getElementById("grRucDestinatario").value,
            razonSocialDest: document.getElementById("grRazonSocialDest").value,
            direccionDest:   document.getElementById("grDireccionDest").value,

            almacenOrigen:   document.getElementById("grAlmacenOrigen").value,
            direccionOrigen: document.getElementById("grDireccionOrigen").value,
            almacenDestino:  document.getElementById("grAlmacenDestino").value,
            direccionDestino:document.getElementById("grDireccionDestino").value,

            empresaTransporte: document.getElementById("grEmpresaTransporte").value,
            direccionEmpresa:  document.getElementById("grDireccionEmpresa").value,
            rucEmpresa:        document.getElementById("grRucEmpresa").value,

            modalidad:       document.getElementById("grModalidad").value,
            tipoEnvio:       document.getElementById("grTipoEnvio").value,
            transporte:      document.getElementById("grTransporte").value,
            autoriza:        document.getElementById("grAutoriza").value,
            destinatario:    document.getElementById("grDestinatario").value,
            observaciones:   document.getElementById("grObservaciones").value,

            conductor:       document.getElementById("grConductor").value,
            licencia:        document.getElementById("grLicencia").value,
            placa:           document.getElementById("grMarca").value,

            peso:   document.getElementById("grPeso")?.value   || 0,
            bultos: document.getElementById("grBultos")?.value || 0,

            proyecto: document.getElementById("corigen").value,

        };

        // ============ 2. ARMAR DETALLES ============
        const dets = (sw === 'n')
        ? obtenerDetalles({ desdeInputs: true,  validar: true })
        : obtenerDetalles({ desdeInputs: false, validar: false });

        if (!dets || dets.length === 0) {
            mostrarMensaje("No hay ítems válidos para emitir la guía.", "mensaje_error");
            return;
        }

        const payload = { ...cabecera, detalles: dets };

        // ============ 3. DESHABILITAR BOTÓN ============
        const btn = document.getElementById("grEmitirGuia");
        btn.disabled = true;
        btn.textContent = "⏳ Emitiendo...";

        try {
            const response = await fetch(RUTA + "transferencias/guiaRemision", {
                method: "POST",
                headers: { "Content-Type": "application/json" },
                body: JSON.stringify(payload),
            });

            const data = await response.json();

            if (data.success) {
                mostrarMensaje("✅ Guía emitida correctamente.", "mensaje_correcto");
                $("#grNumber").val(data.idGuia);

                const idGuia = String(data.idGuia).padStart(8, "0");
                const urlPDF = RUTA + "public/documentos/guias_remision/" + idGuia + ".pdf";

                const iframe = document.getElementById("grIframePDF");
                iframe.src = urlPDF;
                iframe.style.display = "block";
                document.getElementById("grPdfPlaceholder").style.display = "none";
                document.getElementById("grBtnDescargarPDF").href = urlPDF;

                // ===== ACTUALIZAR TRANSFERENCIA =====
                try {
                    const codTransferencia = $("#codigo_transferencia").val();

                    if (!codTransferencia) {
                        console.warn("⚠️ No hay código de transferencia para actualizar.");
                    } else {
                        const formData = new FormData();
                        formData.append("transferencia", codTransferencia);
                        formData.append("guia", data.idGuia); // usar el ID real, no el padded

                        const resp = await fetch(RUTA + "transferencias/actualizaTransferencia", {
                            method: "POST",
                            body: formData
                        });

                        const resAct = await resp.json();
                        //console.log("Actualiza transferencia:", resAct);
                    }
                } catch (errAct) {
                    console.error("Error al actualizar transferencia:", errAct);
                    // No relanzamos: la guía ya se emitió, solo avisamos
                }

            } else {
                alert("❌ Error: " + (data.error || "No se pudo emitir."));
            }
        } catch (error) {
            console.error(error);
            alert("Error de conexión al emitir la guía.");
        } finally {
            btn.disabled = false;
            btn.textContent = "✅ Emitir Guía";
        }
    }

    /*** Obtiene los detalles de la tabla.
     * @param {Object} opts
     * @param {boolean} opts.desdeInputs  - true: lee inputs (modo edición). false: lee texto (modo guía).
     * @param {boolean} opts.validar      - true: valida cantidad > 0 y <= aprobado.
     * @returns {Array} lista de items; [] si hubo error de validación.
     */
    function obtenerDetalles({ desdeInputs = false, validar = false } = {}) {
        const DETALLES = [];
        let hayError = false;

        const $filas = $("#tablaDetalles tbody > tr");
        const origen  = $("#codigo_almacen_origen").val();
        const destino = $("#codigo_almacen_destino").val();

        $("#tablaDetalles tbody > tr").removeClass("fila-error");

        // Helpers para leer celdas según el modo
        const leerTexto = ($td, idx) => $td.eq(idx).text().trim();
        const leerValor = ($td, idx) => $td.eq(idx).find("input, select, textarea").val(); // input dentro de la celda

        const leerCantidad = ($td) => {
            // En modo edición la cantidad vive en un input de la celda 7 (índice 7)
            // En modo guía la cantidad está como texto en la celda 5
            const raw = desdeInputs
                ? $td.eq(7).find("input").val()
                : $td.eq(5).text();
            return parseFloat(raw) || 0;
        };

        const leerFecha = ($td) => {
            // Modo edición: input[type=date] dentro de la celda 8
            // Modo guía: texto en la celda 8
            return desdeInputs
                ? $td.eq(8).find("input[type=date]").val()
                : $td.eq(8).text().trim();
        };

        const leerCondicion = ($td) => {
            return desdeInputs
                ? $td.eq(9).find("input[type=text]").val()
                : $td.eq(9).text().trim();
        };

        const leerObservaciones = ($td) => {
            return desdeInputs
                ? $td.eq(11).find("input, textarea").val()
                : $td.eq(11).text().trim();
        };

        $filas.each(function () {
            const $tr = $(this);
            const $td = $tr.find("td");

            // Checkbox (solo aplica en modo edición)
            if (desdeInputs && !$tr.find('input[name="swSave"]').is(":checked")) {
                return; // fila no marcada → se ignora
            }

            const ITEM        = leerTexto($td, 0);
            const IDPROD      = $tr.data("idprod");
            const COSTOS      = $tr.data("costos");
            const CODIGO      = leerTexto($td, 2);
            const DESCPROD    = leerTexto($td, 3);
            const UNIDAD      = leerTexto($td, 4);
            const CANTIDAD    = leerCantidad($td);
            const PEDIDO      = $tr.data("pedido");
            const IDITEM      = $tr.data("iditem");
            const APROBADO    = $tr.data("aprobado");
            const SEPARADO    = $tr.data("separado");
            const NROPEDIDO   = leerTexto($td, 12);
            const VENCE       = leerFecha($td);
            const CONDICION   = leerCondicion($td);
            const OBSERVACIONES = leerObservaciones($td);

            // Validaciones (solo en modo edición)
            if (validar) {
                const tope = parseFloat(APROBADO || 0);

                if (CANTIDAD > tope) {
                    hayError = true;
                    $tr.addClass("fila-error");
                    console.warn(`Item ${ITEM}: cantidad (${CANTIDAD}) supera aprobado (${tope})`);
                    return;
                }
                if (CANTIDAD <= 0) {
                    hayError = true;
                    $tr.addClass("fila-error");
                    console.warn(`Item ${ITEM}: cantidad debe ser mayor a 0`);
                    return;
                }
            }

            DETALLES.push({
                item:          ITEM,
                idprod:        IDPROD,
                origen,
                cantidad:      CANTIDAD,
                obser:         OBSERVACIONES,
                codigo:        CODIGO,
                descprod:      DESCPROD,
                unidad:        UNIDAD,
                destino,
                iditem:        IDITEM,
                pedido:        PEDIDO,
                aprobado:      APROBADO,
                comprado:      0,
                costos:        COSTOS,
                nropedido:     NROPEDIDO,
                separado:      SEPARADO,
                atendido:      null,
                vence:         VENCE,
                condicion:     CONDICION,
                observaciones: OBSERVACIONES,
            });
        });

        return hayError ? [] : DETALLES;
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


