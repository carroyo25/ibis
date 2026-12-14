$(function(){
    let accion = "";
    let tipoMovimiento = 0;  //guia remision  = 1, transferencias = 2
    let ultimo_indice;

    let str = $("#formConsulta").serialize();

    const $tbody = $("#despachos tbody");

    consultarRegistros();

    $("#nuevoRegistro").click(function (e) { 
        e.preventDefault();

        $("#estado")
            .removeClass()
            .addClass("textoCentro w35por estado procesando");

        $("#proceso").fadeIn();
        $("form")[1].reset();

        $("#atach_counter").text(0);

        $("#tablaDetalles tbody").empty();

        $(".primeraBarra").css("background","#0078D4");
        $(".primeraBarra span").text("Datos Generales");

        $("#updateDocument").prop('disabled', false).css("cursor","pointer");

        $("#formProceso input[type='hidden']").each(function(){
            $(this).val("");
        });

        $("#codigo_recepcion").val($("#id_user").val());
        $(".lista").fadeOut();

        accion = 'n';

        return false;
    });

    $("#tablaPrincipal tbody").on("click","tr", function (e) {
        e.preventDefault();

        $(".lista").fadeOut();

        $.post(RUTA+"registros/registroID",{id:$(this).data("indice")},
            function (data, textStatus, jqXHR) {

                $("#fecha").val(data.cabecera[0].ffechadoc);
                $("#costos").val(data.cabecera[0].costos);
                $("#codigo_costos").val(data.idcostos);
                $("#codigo_almacen_origen").val(data.cabecera[0].ncodalm1);
                $("#codigo_almacen_destino").val(data.cabecera[0].ncodalm2);
                $("#codigo_autoriza").val(data.cabecera[0].idautoriza);
                $("#codigo_recepcion").val(data.cabecera[0].idrecepciona);
                $("#codigo_ingreso").val(data.cabecera[0].idreg);
                $("#guia").val(data.cabecera[0].numguia);
                $("#referido").val(data.cabecera[0].nreferido);
                $("#almacen_origen_ingreso").val(data.cabecera[0].origen);
                $("#almacen_destino_ingreso").val(data.cabecera[0].destino);
                $("#autoriza").val(data.cabecera[0].cnombres);
                $("#numero").val(data.cabecera[0].numero);
                
                
                $("#tablaDetalles tbody")
                    .empty()
                    .append(data.detalles);

                $("#atach_counter").text(data.total_adjuntos);

                $(".primeraBarra").css("background","#0078D4");
                $(".primeraBarra span").text("Datos Generales");

                accion = "u";
                grabado = true;
                $("#proceso").fadeIn();
                $("#updateDocument").prop('disabled', true).css("cursor","not-allowed");

            },
            "json"
        );

        return false;
    });

    $("#closeProcess").click(function (e) { 
        e.preventDefault();

        $(".lista").fadeOut();
        $("#proceso").fadeOut();
        
        return false;
    });

    $(".mostrarLista").focus(function (e) { 
        e.preventDefault();

        if (accion == "n")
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
        
        control.slideUp()

        destino.val($(this).text());
        id = destino.attr("id");

        if(contenedor_padre == "listaRecepciona"){
            $("#codigo_autoriza").val(codigo);
        }else if (contenedor_padre == "listaCostos"){
            $("#codigo_costos").val(codigo);
        }

        return false;
    });

    $("#updateDocument").click(function(e){
        e.preventDefault();

        $("#pregunta").fadeIn();
    
        return false;
    });

    $("#itemsImport").click(function (e) { 
        e.preventDefault();

        tipoMovimiento = 1;

        // 1. Guardamos el HTML original del botón para restaurarlo luego
        let $btn = $(this);
        let htmlOriginal = $btn.html();

        try {
            $("#txtBuscar").val('');

            // 2. Cambiamos el botón a estado de carga y lo bloqueamos
            $btn.prop('disabled', true).html('<i class="fa-solid fa-spinner fa-spin"></i> Cargando...');

            $.post(RUTA + "registros/despachos", { guia: $("#txtBuscar").val() },
                function (data, textStatus, jqXHR) {

                    $("#tablaDetalles tbody").empty().append(`<tr><td colspan="17" class="textoCentro">
                                                                    <i class="fa-solid fa-spinner fa-spin" style="height: 30px;font-size: 0.7rem;"></i></td>
                                                            </tr>`);
                    
                    $tbody.empty();

                    data.datos.forEach((element, index) => {
                        let resto = element.despachos - element.ingresos;

                        if (resto != 0) {
                            let tr = `<tr data-indice="${element.id_regalm}" 
                                        class="pointer" 
                                        data-guia="${element.id_regalm ?? ''}" 
                                        data-salida="${element.id_regalm ?? ''}" 
                                        data-madre="null">
                                        <td class="textoCentro">${element.id_regalm ?? ''}</td>
                                        <td class="pl20px">${element.emision ?? ''}</td>
                                        <td class="pl20px">${element.origen ?? ''}</td>
                                        <td class="pl20px">${element.destino ?? ''}</td>
                                        <td class="pl20px">${element.costos ?? ''}</td>
                                        <td class="textoCentro">${element.anio}</td>
                                        <td class="textoCentro"><strong>${element.cnumguia ?? ''}</strong></td>
                                        <td class="textoCentro">${element.nReferido ?? ''}</td>
                                        <td></td>
                                    </tr>`;

                            $tbody.append(tr);
                        }
                    });

                    $("#busqueda").fadeIn();

                    // 3. Restauramos el botón al terminar con éxito
                    $btn.prop('disabled', false).html(htmlOriginal);

                },
                "json"
            ).fail(function (jqXHR, textStatus, errorThrown) {
                console.error("Error en la petición:", textStatus, errorThrown);
                
                // 3. Restauramos el botón también en caso de error
                $btn.prop('disabled', false).html(htmlOriginal);
            });

        } catch (error) {
            console.log(error);
            // Restauramos el botón si hay un error en el bloque try
            $btn.prop('disabled', false).html(htmlOriginal);
        }

        return false;
    });

    $("#closeSearch").click(function (e) { 
        e.preventDefault();
        
        $("#busqueda").fadeOut();

        return false;
    });

    $("#despachos tbody").on("click","tr", function (e) {
        e.preventDefault();

        try {

            let tipo_guia = $(this).data("salida") != null ? "S" : "M";

            $("#esperar").css({"display":"block","opacity":"1"});

            $.post(RUTA+"registros/consultaID", { indice:$(this).data("indice"), tipo:tipo_guia },
                function (data, textStatus, jqXHR) {

                    $("#numero").val(data.numero);
                    $("#costos").val(data.cabecera[0].costos);
                    $("#almacen_destino_ingreso").val(data.cabecera[0].destino);
                    $("#almacen_origen_ingreso").val(data.cabecera[0].origen);
                    $("#guia").val(data.cabecera[0].cnumguia);
                    $("#referido").val(data.cabecera[0].nReferido);
                    $("#codigo_almacen_origen").val(data.cabecera[0].ncodalm1);
                    $("#codigo_almacen_destino").val(data.cabecera[0].ncodalm2);
                    $("#codigo_costos").val(data.cabecera[0].ncodpry);
                    $("#codigo_despacho").val(data.cabecera[0].id_regalm);
                    
                    $("#tablaDetalles tbody").empty();
                    
                    data.detalles.datos.forEach((item,index) =>{
                        let tr = `<tr class="pointer" data-idpet="${item.niddetaPed}"
                                                      data-area="${item.ncodarea}"
                                                      data-almacen  = "${item.ncodalm2}"
                                                      data-codprod  = "${item.id_cprod}"
                                                      data-costos   = "${item.idcostos}">
                                        <td class="textoCentro">${index++}</td>
                                        <td class="textoCentro">${item.ccodprod}</td>
                                        <td class="pl20px" title="${item.descripcion}">${item.descripcion}</td>
                                        <td class="textoCentro">${item.cabrevia}</td>
                                        <td class="textoDerecha pr5px">${item.ndespacho}</td>
                                        <td class="textoDerecha"><input type="number" min="1" value="${item.ndespacho}"></td>
                                        <td><input type="text"></td>
                                        <td class="pl20px">${item.cdesarea}</td>
                                        <td><input type="date"></td>
                                        <td><input type="text"></td>
                                        <td><input type="text"></td>
                                        <td class="textoCentro">${item.pedido}</td>
                                        <td class="textoCentro">${item.orden}</td>
                                        <td class="textoCentro">${item.cnumguia}</td>
                                        <td class="textoCentro"><input type="text"></td>
                                        <td class="textoCentro"><input type="date"></td>
                                        <td class="textoCentro"><input type="text"></td>
                                    </tr>`;

                        $("#tablaDetalles tbody").append(tr);
                    })
                    
                    $("#esperar").css({"display":"none","opacity":"0"});

                    $("#busqueda").fadeOut();
                },
                "json"
            );

        } catch (error) {
            mostrarMensaje(error.message,'mensaje_error');
        }

        return false
    });

    $("#txtBuscar").keyup(function(){
        let keycode = (event.keyCode ? event.keyCode : event.which);
        if(keycode == '13'){
            try {
                buscarGuia($("#txtBuscar").val());                
            } catch (error) {
                mostrarMensaje(error.message,',mensaje error');
            }
        }
    });

    $("#txtBuscarTrans").keyup(function(){
        let _this = this;

        $.each($("#transferencias tbody > tr"), function() {
            if($(this).text().toLowerCase().indexOf($(_this).val().toLowerCase()) === -1)
                $(this).hide();
            else
                $(this).show();
        });

    });

    $("#btnConsulta").click(function(e){
        e.preventDefault();

        consultarRegistros();

        return false;
    });

    $("#itemsTransfer").click(function (e) { 
        e.preventDefault();

        tipoMovimiento = 2;

        // 1. Guardamos el HTML original del botón para restaurarlo luego
        let $btn = $(this);
        let htmlOriginal = $btn.html();

        // 2. Cambiamos el botón a estado de carga y lo bloqueamos
        $btn.prop('disabled', true).html('<i class="fa-solid fa-spinner fa-spin"></i> Cargando...');

        $.post(RUTA+"registros/transferencias",{nt:$("#txtBuscarTrans").val()},
            function (data, textStatus, jqXHR) {
                $("#transferencias tbody").empty();

                data.datos.forEach(item=>{
                    let tr = `<tr class="pointer" data-indice="${item.idreg}">
                                    <td class="textoCentro"><strong>${item.nro_nota}</strong></td>
                                    <td class="textoCentro">${item.cnumguia || ''}</td>
                                    <td class="textoCentro">${item.ftraslado}</td>
                                    <td class="pl20px">${item.almacen_origen}</td>
                                    <td class="pl20px">${item.almacen_destino}</td>
                                    <td class="pl20px">${item.cc_origen || ''}</td>
                                    <td class="textoCentro">${item.anio}</td>
                                </tr>`;

                    $("#transferencias tbody").append(tr);
                });

                $("#transferencias").fadeIn();

                // 3. Restauramos el botón al terminar con éxito
                 $btn.prop('disabled', false).html(htmlOriginal);
            },
            "json"
        );

        return false;  
    });

    $("#closeSearchTrans").click(function (e) { 
        e.preventDefault();
        
        $("#transferencias").fadeOut();

        return false;
    });

    $("#transferencias tbody").on("click","tr", function (e) {
        e.preventDefault();

        $.post(RUTA+"registros/transferenciasId",{id:$(this).data("indice")},
            function (data, textStatus, jqXHR) {
                $("#numero").val(data.numero);
                $("#almacen_destino_ingreso").val(data.cabecera[0].descripcion_destino);
                $("#almacen_origen_ingreso").val(data.cabecera[0].descripcion_origen);
                $("#codigo_almacen_origen").val(data.cabecera[0].codigo_almacen_origen);
                $("#codigo_almacen_destino").val(data.cabecera[0].codigo_almacen_destino);
                $("#guia").val(data.cabecera[0].cnumguia);

                $("#costos").val(data.cabecera[0].proyecto);
                $("#codigo_costos").val(data.cabecera[0].idcc);

                $("#tablaDetalles tbody")
                    .empty()
                    .append(data.detalles);

                $("#transferencias").fadeOut();
            },
            "json"
        );
        return false;
    });

    $("#cancelDocument").click(function(e){
        e.preventDefault();

        try {
            if ($("#rol_user").val() != 2) throw new Error("No esta autorizado para esta accion");

            let formData = new FormData();
            formData.append("id",$("#codigo_ingreso").val());

            fetch(RUTA+"registros/anula",{
                method: "POST",
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                mostrarMensaje(data.respuesta,"mensaje_correcto");
            })
            
            
        } catch (error) {
            mostrarMensaje(error.message,"mensaje_error");
        }

        return false;
    });

    $("#btnAceptarPregunta").click(function(e){
        e.preventDefault();

        $("#esperar").css({"display":"block"});

        let result = {};

        $.each($("#formProceso").serializeArray(),function(){
            result[this.name] = this.value;
        });

        try {
            if (result['codigo_autoriza'] == '') throw "Elija el responsable de la recepcion";
            if (result['cnumguia'] == '') throw "Seleccione un numero de guia";
            if (result['codigo_costos'] == "") throw "Seleccione el centro de costos";
            if ( accion != "n" ) throw "No se puede grabar";
        
            $.post(RUTA+"registros/nuevoRegistro", {cabecera:result,detalles:JSON.stringify(detalles()),tipo:tipoMovimiento},
                function (data, textStatus, jqXHR) {
                    if (data.estado){
                        mostrarMensaje("Ingreso correcto","mensaje_correcto");

                        $("#esperar,#pregunta,#proceso").css({"display":"none"});
                        $("#updateDocument").prop('disabled', true).css("cursor",":not-allowed");

                        ultimo_indice = data.indice;

                        if (accion == 'n'){
                            const formData = new FormData();
                            formData.append("indice",ultimo_indice);

                            fetch(RUTA+'registros/agregaFila',{
                                method:'POST',
                                body:formData
                            })
                            .then(resp => resp.json())
                            .then(data=>{
                                const element = data.datos[0];

                                let row = `<tr class="pointer" data-indice="${element.idreg}">
                                            <td class="textoCentro"><strong>${element.idreg}</strong></td>
                                            <td class="textoCentro">${element.ffechadoc}</td>
                                            <td class="pl20px">${element.origen}</td>
                                            <td class="pl20px">${element.destino}</td>
                                            <td class="pl20px">${element.costos}</td>
                                            <td class="textoCentro"><strong>${element.numguia || ''}</strong></td>
                                            <td class="textoCentro">${element.nreferido || ''}</td>
                                        </tr>`;

                                $("#tablaPrincipal tbody").prepend(row);
                            }) 
                        }

                    }else {
                        mostrarMensaje("Hubo un problema con el registro","mensaje_error");
                    }
                },
                "json"
            );
        } catch (error) {
            mostrarMensaje(error,'mensaje_error');
        }

        return false;
    });

    $("#btnCancelarPregunta").click(function(e){
        e.preventDefault();

        $("#pregunta").fadeOut();

        return false;
    });

    //esto tiene que ir en los modulos 
    $("#uploadDocs").click(function (e) {
        e.preventDefault();

        verAdjuntos($("#codigo_ingreso").val(),'GA',"public/documentos/almacen/adjuntos/");

        return false;
    });

    $('#cerrarModal, #cancelarModal').on('click', cerrarModal);

    function cerrarModal() {
        $("#archivos").fadeOut();
    }

    // ============ DRAG & DROP ============
    const dropZone = document.getElementById('dropZone');
    const fileInput = document.getElementById('fileInput');

    dropZone.addEventListener('dragover', function (e) {
        e.preventDefault();
        this.classList.add('dragover');
    });

    dropZone.addEventListener('dragleave', function (e) {
        e.preventDefault();
        this.classList.remove('dragover');
    });

    dropZone.addEventListener('drop', function (e) {
        e.preventDefault();
        this.classList.remove('dragover');
        procesarArchivos(e.dataTransfer.files);
    });

    fileInput.addEventListener('change', function () {
        procesarArchivos(this.files);
        this.value = '';
    });

    // ============ SUBIR ARCHIVOS ( este si debe ir en todos los modulos )============
    $('#subirArchivos').on('click', function () {
        // Buscar archivos con clase 'completado'
        const archivosItems = document.querySelectorAll('#listaArchivos .archivo-item.completado');

        // Ver cada item
        archivosItems.forEach((item, i) => {
            const idx = parseInt(item.dataset.index);
            console.log(`  archivosSeleccionados[${idx}]:`, archivosSeleccionados[idx]);
        });

        if (archivosItems.length === 0) {
            alert('No hay archivos listos para subir');
            return;
        }

        // Crear FormData
        const formData = new FormData();

        // Agregar los archivos al FormData
        let agregados = 0;
        archivosItems.forEach((item) => {
            const fileIndex = parseInt(item.dataset.index);
            const file = archivosSeleccionados[fileIndex];
            if (file) {
                formData.append('file[]', file);
                agregados++;
                console.log('✅ Archivo agregado al FormData:', file.name);
            } else {
                console.log('❌ No se encontró archivo para índice:', fileIndex);
                console.log('   archivosSeleccionados en ese índice:', archivosSeleccionados[fileIndex]);
            }
        });

        if (agregados === 0) {
            mostrarMensaje('No se pudo agregar ningún archivo al FormData', 'mensaje_error');
            btn.html('<i class="fas fa-upload"></i> Subir Archivos');
            btn.prop('disabled', false);
            return;
        }

        // Agregar el código de la orden
        formData.append('codigo', $('#codigo_ingreso').val());
        formData.append('modulo','GA');
        formData.append('ruta','public/documentos/almacen/adjuntos/');

        // Verificar FormData
        for (let pair of formData.entries()) {
            if (pair[1] instanceof File) {
                console.log('File:', pair[0], pair[1].name, pair[1].size);
            } else {
                console.log('Otro:', pair[0], pair[1]);
            }
        }

        const btn = $(this);
        btn.html('<i class="fas fa-spinner fa-spin"></i> Subiendo...');
        btn.prop('disabled', true);

        // ============ ENVÍO AL SERVIDOR ============
        fetch(RUTA + 'registros/subeArchivos', {
            method: 'POST',
            body: formData
        })
            .then(response => response.json())
            .then(data => {
                if (data && data.subidos > 0) {
                    mostrarMensaje(data.mensaje || 'Archivos subidos correctamente', 'mensaje_correcto');

                    if (data.adjuntos !== undefined) {
                        $('#contadorAdjuntos').text(data.adjuntos);
                    }

                    setTimeout(() => {
                        document.getElementById('listaArchivos').innerHTML = '';
                        archivosSeleccionados = [];
                        totalArchivos = 0;
                        actualizarContador();
                        cerrarModal();
                    }, 1500);

                } else {
                    mostrarMensaje(data.mensaje || 'Error al subir archivos', 'mensaje_error');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                mostrarMensaje('Error de conexión: ' + error.message, 'mensaje_error');
            })
            .finally(() => {
                btn.html('<i class="fas fa-upload"></i> Subir Archivos');
                btn.prop('disabled', false);
            });
    });

    function consultarRegistros(){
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

            fetch(RUTA+"registros/actualizarRegistros",{
                method:'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                data.datos.forEach(element => {
                    const tr = document.createElement('tr');
                    tr.classList.add('pointer');
                    tr.dataset.indice = element.idreg
                    tr.innerHTML = `<td class="textoCentro"><strong>${element.idreg}</strong></td>
                                    <td class="textoCentro">${element.ffechadoc}</td>
                                    <td class="pl20px">${element.origen}</td>
                                    <td class="pl20px">${element.destino}</td>
                                    <td class="pl20px">${element.costos}</td>
                                    <td class="textoCentro"><strong>${element.numguia || ''}</strong></td>
                                    <td class="textoCentro">${element.nreferido || ''}</td>`;

                    $("#tablaPrincipal tbody").append(tr);
                });

                $("#esperar").fadeOut().promise().done(function(e){
                    iniciarPaginador();
                });
            })
        } catch (error) {
            console.log(error.message);
        }
    }
})

detalles = () =>{
    DETALLES = [];

    let TABLA = $("#tablaDetalles tbody tr");

    TABLA.each(function(){
        let IDDEPET     = $(this).data("idpet"),
            CODPROD     = $(this).data("codprod"),
            AREA        = $(this).data("area"),
            ALMACEN     = $(this).data("almacen"),
            COSTOS      = $(this).data("costos"),
            CANTENV     = $(this).find('td').eq(4).text(),
            CANTRECEP   = $(this).find('td').eq(5).children().val(),
            OBSERVAC    = $(this).find('td').eq(6).children().val(),
            VENCE       = $(this).find('td').eq(8).children().val(),
            CONDIC      = $(this).find('td').eq(9).children().val(),
            UBICA       = $(this).find('td').eq(10).children().val(),
            PEDIDO      = $(this).find('td').eq(11).text(),
            ORDEN       = $(this).find('td').eq(12).text(),
            SERIE       = $(this).find('td').eq(14).children().val(),
            FECCAL      = $(this).find('td').eq(15).children().val(),
            CERCAL      = $(this).find('td').eq(16).children().val();

        item = {};

        if ( CANTRECEP > 0 ) {

            item['iddepet']     = IDDEPET;
            item['codprod']     = CODPROD;
            item['area']        = AREA;
            item['cantrecep']   = CANTRECEP;
            item['observac']    = OBSERVAC;
            item['vence']       = VENCE;
            item['condic']      = CONDIC;
            item['ubica']       = UBICA;
            item['pedido']      = PEDIDO;
            item['orden']       = ORDEN;
            item['almacen']     = ALMACEN;
            item['costos']      = COSTOS;
            item['cantenv']     = CANTENV;
            item['serie']       = SERIE;
            item['feccal']      = FECCAL;
            item['cercal']      = CERCAL;

            
            DETALLES.push(item);
        }
    })

    return DETALLES
}

buscarGuia = (guia) => {

    let formData = new FormData(),
        existe = true;
    formData.append("guia", guia);

    fetch(RUTA+'registros/buscaGuiaIngresada',{
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        llamarDatosGuia(guia);
    });
}

llamarDatosGuia = (guia) => {
    let formData = new FormData();
        formData.append("guia",guia); 

    fetch(RUTA+"registros/buscaGuia",{
        method: "POST",
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        
        let row = `<tr class="pointer" 
                        data-indice ="${data.cabecera[0].iddespacho}"  
                        data-guia   ="${data.cabecera[0].cnumguia}"
                        data-salida ="${data.cabecera[0].salida}"
                        data-madre  ="${data.cabecera[0].madre}">
                        <td class="textoCentro">${data.cabecera[0].iddespacho}</td>
                        <td class="textoCentro">${data.cabecera[0].fecha}</td>
                        <td class="pl20px">${data.cabecera[0].corigen}</td>
                        <td class="pl20px">${data.cabecera[0].cdestino}</td>
                        <td class="pl20px">${data.cabecera[0].proyectoGuias}</td>
                        <td class="textoCentro">${data.cabecera[0].anio}</td>
                        <td class="textoCentro">${data.cabecera[0].cnumguia}</td>
                        <td class="textoCentro">${data.cabecera[0].referido}</td>
                        <td></td>
                    </tr>`
        $("#despachos tbody")
            .empty()
            .append(row);
    })
}
