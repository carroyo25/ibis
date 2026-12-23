<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="<?php echo constant('URL'); ?>public/css/cargoplan.css">
    <link rel="stylesheet" href="<?php echo constant('URL'); ?>public/css/bienes.css">
    <link rel="stylesheet" href="<?php echo constant('URL'); ?>public/css/forms.css">
    <link rel="stylesheet" href="<?php echo constant('URL'); ?>public/css/dialogos.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <title>Document</title>
</head>
<body>
    <div class="mensaje">
        <p></p>
    </div>
    <div class="modal" id="pregunta">
        <div class="ventanaPregunta">
            <h3>Desea eliminar el registro?</h3>
            <div>
                <button type="button" id="btnAceptarPregunta">Aceptar</button>
                <button type="button" id="btnCancelarPregunta">Cancelar</button>
            </div>
        </div>
    </div>
    <div class="modal" id="proceso">
        <div class="ventanaProceso">
            <div class="cabezaProceso">
                <form action="#" id="formProceso" autocomplete="off">
                    <input type="hidden" name="codigo_costos_origen" id="codigo_costos_origen">
                    <input type="hidden" name="codigo_costos_destino" id="codigo_costos_destino">  
                    <input type="hidden" name="codigo_area" id="codigo_area">
                    <input type="hidden" name="codigo_movimiento" id="codigo_movimiento">
                    <input type="hidden" name="codigo_aprueba" id="codigo_aprueba">
                    <input type="hidden" name="codigo_almacen_origen" id="codigo_almacen_origen">
                    <input type="hidden" name="codigo_almacen_destino" id="codigo_almacen_destino">
                    <input type="hidden" name="codigo_pedido" id="codigo_pedido">
                    <input type="hidden" name="codigo_orden" id="codigo_orden">
                    <input type="hidden" name="codigo_estado" id="codigo_estado">
                    <input type="hidden" name="codigo_ingreso" id="codigo_ingreso">
                    <input type="hidden" name="codigo_salida" id="codigo_salida">
                    <input type="hidden" name="codigo_transferencia" id="codigo_transferencia">
                    <input type="hidden" name="id_centi" id="id_centi">
                    <input type="hidden" name="guia" id="guia">
                    <input type="hidden" name="total_items" id="total_items">
                    <input type="hidden" name="items_atendidos" id="items_atendidos">
                    <input type="hidden" name="motivo_transferencia" id="motivo_transferencia">
                    <input type="hidden" name="usuario_genera" id="usuario_genera">
                    <input type="hidden" name="numero_pedido" id="numero_pedido">
                    

                    <div class="barraOpciones primeraBarra" id="barra_notifica">
                        <span>Datos Generales</span>
                        <div>
                            <button type="button" id="importRequest" title="Importar Pedido" class="btn-moderno btn-primary">
                                <i class="fab fa-wpexplorer"></i> Importar Pedido
                            </button>
                            <button type="button" id="preview" title="Vista Previa" class="btn-moderno btn-primary">
                                <i class="far fa-file-pdf"></i> Vista Previa
                            </button>
                            <button type="button" id="saveRegister" title="Grabar Registro" class="btn-moderno btn-primary">
                                <i class="fas fa-save"></i> Grabar Registro
                            </button>
                            <button type="button" id="anulRegister" title="Anular Registro" class="btn-moderno btn-danger">
                                <i class="fas fa-save"></i> Anular Registro
                            </button>
                            <button type="button" id="closeProcess" title="Cerrar" class="btn-cerrar">
                                <i class="fas fa-window-close"></i>
                            </button>
                        </div>
                    </div>
                    <div class="dataProceso_2">
                        <div class="seccion_izquierda">
                            <div class="col-doble">
                                <div class="col">
                                    <label for="Fecha Emite">Fecha :</label>
                                    <input type="date" name="fecha" id="fecha" class="cerrarLista" value="<?php echo date("Y-m-d");?>" readonly>
                                </div>
                                <div class="col">
                                    <label for="numero">Numero :</label>
                                    <input type="text" name="numero" id="numero" class="cerrarLista textoDerecha pr20px" readonly>
                                </div>
                            </div>
                            
                            <div class="col">
                                <label for="aprueba">Aprueba:</label>
                                <input type="text" name="aprueba" id="aprueba" class="mostrarLista busqueda" placeholder="Elija opción"
                                        readonly>
                                <div class="lista" id="listaAprueba">
                                    <ul>
                                        <?php echo $this->listaAprueba?>
                                    </ul> 
                                </div>
                            </div>
                        </div>
                        
                        <div class="seccion_medio">
                            <div class="col">
                                <label for="corigen">Origen:</label>
                                <input type="text" name="corigen" id="corigen" class="mostrarLista busqueda" placeholder="Elija una opcion">
                                <div class="lista" id="listaCostosOrigen">
                                   <ul>
                                       <?php echo $this->listaCostos?>
                                   </ul> 
                                </div>
                            </div>
                            <div class="col">
                                <label for="cdestino">Destino:</label>
                                <input type="text" name="cdestino" id="cdestino" class="mostrarLista busqueda" placeholder="Elija una opcion">
                                <div class="lista" id="listaCostosDestino">
                                   <ul>
                                       <?php echo $this->listaCostos?>
                                   </ul> 
                                </div>
                            </div>
                        </div>
                        <div class="seccion_derecha">
                            <div class="col">
                                <label for="tipo">Tipo Mov.:</label>
                                <input type="text" name="tipo" id="tipo" class="mostrarLista busqueda" placeholder="Elija opción" readonly>
                                <div class="lista" id="listaMovimiento">
                                   <ul>
                                       <?php echo $this->listaMovimiento?>
                                   </ul> 
                                </div>
                            </div>
                            <div class="col-doble">
                                <div class="col">
                                    <label for="movimiento">Mov Almacen:</label>
                                    <input type="text" name="movimiento" id="movimiento" class="mostrarLista busqueda" placeholder="Elija opción"  readonly>
                                    <div class="lista" id="listaCriterio">
                                        <ul>
                                            <?php echo $this->listaCriteriosAlmacen?>
                                        </ul> 
                                    </div>
                                </div>
                                <div class="col">
                                    <label for="estado">Estado:</label>
                                    <input type="text" name="estado" id="estado" class="textoCentro estado w100por procesando" readonly value="EN PROCESO">
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="barraOpciones">
                        <span>Detalles</span>
                        <div>
                            <button type="button" id="guiaRemision" title="Guia de Remision" class="cerrarLista btn-moderno btn-primary">
                                <i class="fas fa-upload"></i> Guia de Remision
                            </button>
                        </div>
                    </div>
                    <div class="tablaInterna mininoTablaInterna">
                        <table class="tablaNewDesing" id="tablaDetalles">
                            <thead>
                                <tr class="stickytop">
                                    <th width="50ch">Item</th>
                                    <th width="50ch">...</th>
                                    <th width="110ch">Codigo</th>
                                    <th width="350ch">Descripcion</th>
                                    <th width="50ch">UND.</th>
                                    <th width="100ch">Cant. Solicitada</th>
                                    <th width="100ch">Cant. Marcada</th>
                                    <th width="100ch">Cant. Transferida</th>
                                    <th width="100ch">Fecha Vencimiento</th>
                                    <th width="100ch">Condicion</th>
                                    <th width="100ch">Stock</th>
                                    <th width="450ch">Observaciones</th>
                                    <th width="100ch">Pedido</th>
                                </tr>
                            </thead>
                            <tbody>

                            </tbody>
                        </table>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <div class="modal" id="vistaPedido">
        <div class="ventanaProceso">
            <div class="cabezaProceso">
                <form action="#" id="formProceso" autocomplete="off">
                    <input type="hidden" name="codigo_costos" id="codigo_costos"> 
                    <input type="hidden" name="codigo_area" id="codigo_area">
                    <input type="hidden" name="codigo_transporte" id="codigo_transporte" value="39">
                    <input type="hidden" name="codigo_solicitante" id="codigo_solicitante">
                    <input type="hidden" name="codigo_tipo" id="codigo_tipo">
                    <input type="hidden" name="codigo_partida" id="codigo_partida">
                    <input type="hidden" name="codigo_pedido" id="codigo_pedido">
                    <input type="hidden" name="codigo_estado" id="codigo_estado" value="49">
                    <input type="hidden" name="codigo_verificacion" id="codigo_verificacion">
                    <input type="hidden" name="dias_atencion" id="dias_atencion" value="10">
                    <input type="hidden" name="codigo_atencion" id="codigo_atencion" value="47">
                    <input type="hidden" name="vista_previa" id="vista_previa">
                    <input type="hidden" name="emitido" id="emitido">
                    <input type="hidden" name="codigo_usuario" id="codigo_usuario">

                    <div class="barraOpciones primeraBarra">
                        <span>Datos Generales</span>
                        <div>
                            <button type="button" id="closeProcessRequest" title="Cerrar" class="boton3">
                                <i class="fas fa-window-close"></i>
                            </button>
                        </div>
                    </div>
                    <div class="dataProceso_2">
                        <div class="seccion_izquierda">
                            <div class="column4_55">
                                <div class="column2_3457">
                                    <label for="numero">Número:</label>
                                    <input type="text" name="numero_pedido" id="numero_pedido" class="cerrarLista" readonly>
                                </div>
                                <div class="column2_46">
                                    <label for="emision">Emisión:</label>
                                    <input type="date" name="emision" id="emision" class="cerrarLista" value="<?php echo date("Y-m-d");?>">
                                </div>
                            </div>
                            <div class="column2">
                                <label for="costos">CCostos:</label>
                                <input type="text" name="costos" id="costos" class="mostrarLista busqueda" placeholder="Elija una opcion">
                            </div>
                            <div class="column2">
                                <label for="area">Partida:</label>
                                <input type="text" name="partida" id="partida" class="mostrarLista busqueda" placeholder="Elija una opcion">
                            </div>
                        </div>
                        <div class="seccion_medio">
                            <div class="column2">
                                <label for="area">Area:</label>
                                <input type="text" name="area" id="area" class="mostrarLista busqueda" placeholder="Elija una opcion">
                            </div>
                            <div class="column2">
                                <label for="concepto">Concepto:</label>
                                <input type="text" name="concepto" id="concepto" class="cerrarLista mayusculas">
                            </div>
                            <div class="column2">
                                <label for="solicitante">Solicitante:</label>
                                <input type="text" name="solicitante" id="solicitante" class="mostrarLista busqueda" placeholder="Elija una opcion">
                            </div>
                        </div>
                        <div class="seccion_derecha">
                            <div class="column4_55">
                                <div class="column2_3957">
                                    <label for="tipo">Tipo :</label>
                                    <input type="text" name="tipo_pedido" id="tipo_pedido" class="mostrarLista" placeholder="Elija una opcion">
                                </div>
                                <div class="column2_46">
                                    <label for="vence">Vence :</label>
                                    <input type="date" name="vence" id="vence" class="cerrarLista" value="<?php echo date("Y-m-d");?>">
                                </div>
                            </div>
                            <div class="column4_55">
                                <div class="column2_3957">
                                    <label for="pedidommto">Ped. MMTO:</label>
                                    <input type="text" name="pedidommto" id="pedidommto">
                                </div>
                                <div class="column2_46">
                                    <label for="transporte">Transporte:</label>
                                    <input type="text" name="transporte" id="transporte" class="mostrarLista" placeholder="Elija una opcion">
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="textAreaEnter oculto">
                        <textarea name="espec_items" id="espec_items" rows="2" class="w100p" readonly></textarea>
                    </div>
                    <div class="barraOpciones">
                        <span>Detalles</span>
                    </div>
                    <div class="tablaInterna mininoTablaInterna">
                        <table class="tabla" id="tablaDetallesPedido">
                            <thead class="stickytop">
                                <tr>
                                    <th width="3%">...</th>
                                    <th width="5%">Item</th>
                                    <th width="8%">Codigo</th>
                                    <th>Descripcion</th>
                                    <th width="5%">Und.</th>
                                    <th width="6%">Cant.</th>
                                    <th width="30%">Especificaciones</th>
                                    <th>Nro. Parte</th>
                                    <th>Bien/Activo</th>
                                </tr>
                            </thead>
                            <tbody>

                            </tbody>
                        </table>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <div class="modal transferencias" id="pedidos">
        <div class="ventanaBusqueda w50por">
            <div class="tituloVentana">
                <span id="tituloBusqueda">Pedidos</span>
                <div>
                    <a href="#"><i class="fas fa-window-close"></i></a>
                </div>
            </div>
            <div class="textoBusqueda">
                <input type="text" name="txtBuscarPedido" id="txtBuscarPedido" placeholder="Buscar Pedido">
            </div>
            <div class="tablaBusqueda">
                <table class="tabla " id="tablaPedidos">
                    <thead >
                        <tr class="stickytop">
                            <th width="10%">Pedido</th>
                            <th width="10%">Fecha</th>
                            <th>Descripcion</th>
                            <th>CC. Destino</th>
                            <th>Solicitante</th>
                        </tr>
                    </thead>
                    <tbody>
                        
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="modal" id="vistadocumento">
        <!-- ============================================================
        MODAL PRINCIPAL
        ============================================================ -->
        <div class="modalWrap">
            <div class="gr-modal-box">
                <!-- HEADER -->
                <div class="gr-modal-header">
                    <h2>📋 Guía de Remisión y Despacho</h2>
                    <div class="gr-doc-number">
                        <span>N°</span>
                        <input type="text" value="T001" readonly>
                        <span>-</span>
                        <input type="text" id="grNumber" readonly>
                    </div>
                    <div class="gr-header-actions">
                        <button title="Cerrar" id="grCerrarModal">✖️</button>
                    </div>
                </div>

                <!-- FECHAS -->
                <div class="gr-fecha-bar">
                    <div class="gr-field">
                        <label>Fecha Emisión:</label>
                        <input type="date" id="grFechaEmision" value="<?php echo date("Y-m-d");?>">
                    </div>
                    <div class="gr-field">
                        <label>Fecha Traslado:</label>
                        <input type="date" id="grFechaTraslado" value="<?php echo date("Y-m-d");?>">
                    </div>
                    <div class="gr-field">
                        <label>Tipo Guía:</label>
                        <select id="grTipoGuia">
                            <option>DESTINATARIO</option>
                            <option>REMITENTE</option>
                        </select>
                    </div>
                </div>

                <!-- CUERPO -->
                <div class="gr-modal-body">

                    <!-- COLUMNA IZQUIERDA -->
                    <div class="gr-col-form">

                        <!-- DATOS DEL DESTINATARIO -->
                        <div class="gr-section">
                            <div class="gr-section-title">Datos del Destinatario</div>
                            <div class="gr-field-row">
                                <label>R.U.C.:</label>
                                <input type="text" id="grRucDestinatario" value="20504898173" readonly>
                            </div>
                            <div class="gr-field-row">
                                <label>Razón Social:</label>
                                <input type="text" id="grRazonSocialDest" value="SERVICIOS PETROLEROS Y CONSTRUCCIONES SEPCON S.A.C" readonly>
                            </div>
                            <div class="gr-field-row">
                                <label>Dirección:</label>
                                <input type="text" id="grDireccionDest" value="AV. SAN BORJA NORTE N° 445 - SAN BORJA-LIMA-PERU." readonly>
                            </div>
                        </div>

                        <!-- DOMICILIO DE PARTIDA -->
                        <div class="gr-section">
                            <div class="gr-section-title">Domicilio de Partida</div>
                            <div class="gr-field-row">
                                <label>Almacén Origen:</label>
                                <input type="text" id="grAlmacenOrigen" readonly>
                                <button class="gr-btn-search" data-panel="grPanelAlmacenOrigen" data-target="grAlmacenOrigen" data-tipo="almacen" title="Buscar">+</button>
                            </div>
                            <div class="gr-field-row">
                                <label>Dirección:</label>
                                <input type="text" id="grDireccionOrigen" readonly>
                            </div>
                        </div>

                        <!-- DOMICILIO DE LLEGADA -->
                        <div class="gr-section">
                            <div class="gr-section-title">Domicilio de Llegada</div>
                            <div class="gr-field-row">
                                <label>Almacén Destino:</label>
                                <input type="text" id="grAlmacenDestino" readonly>
                                <button class="gr-btn-search" data-panel="grPanelAlmacenDestino" data-target="grAlmacenDestino" data-tipo="almacen" title="Buscar">+</button>
                            </div>
                            <div class="gr-field-row">
                                <label>Dirección:</label>
                                <input type="text" id="grDireccionDestino" readonly>
                            </div>
                        </div>

                        <!-- EMPRESA DE TRANSPORTE -->
                        <div class="gr-section">
                            <div class="gr-section-title">Empresa de Transporte</div>
                            <div class="gr-field-row">
                                <label>Razón Social:</label>
                                <input type="text" id="grEmpresaTransporte" readonly>
                                <button class="gr-btn-search" data-panel="grPanelEmpresa" data-target="grEmpresaTransporte" data-tipo="empresa" title="Buscar">+</button>
                            </div>
                            <div class="gr-field-row">
                                <label>Dirección:</label>
                                <input type="text" id="grDireccionEmpresa">
                            </div>
                            <div class="gr-field-row">
                                <label>R.U.C.:</label>
                                <input type="text" id="grRucEmpresa">
                            </div>
                        </div>

                        <!-- MOTIVO -->
                        <div class="gr-section">
                            <div class="gr-section-title">Motivo</div>
                            <div class="gr-field-row">
                                <label>Modalidad:</label>
                                <input type="text" id="grModalidad" readonly>
                                <button class="gr-btn-search" data-panel="grPanelModalidad" data-target="grModalidad" data-tipo="modalidad" title="Buscar">+</button>
                            </div>
                            <div class="gr-field-row">
                                <label>Tipo Transporte:</label>
                                <input type="text" id="grTransporte" readonly>
                                <button class="gr-btn-search" data-panel="grPanelTransporte" data-target="grTransporte" data-tipo="transporte" title="Buscar">+</button>
                            </div>
                            <div class="gr-field-row">
                                <label>Tipo Envío:</label>
                                <input type="text" id="grTipoEnvio" readonly>
                                <button class="gr-btn-search" data-panel="grPanelTipoEnvio" data-target="grTipoEnvio" data-tipo="tipoEnvio" title="Buscar">+</button>
                            </div>
                            <div class="gr-field-row">
                                <label>Autoriza:</label>
                                <input type="text" id="grAutoriza">
                                <button class="gr-btn-search" data-panel="grPanelAutoriza" data-target="grAutoriza" data-tipo="persona" title="Buscar">+</button>
                            </div>
                            <div class="gr-field-row">
                                <label>Destinatario:</label>
                                <input type="text" id="grDestinatario">
                                <button class="gr-btn-search" data-panel="grPanelDestinatario" data-target="grDestinatario" data-tipo="persona" title="Buscar">+</button>
                            </div>
                            <div class="gr-field-row">
                                <label>Observaciones:</label>
                                <textarea id="grObservaciones"></textarea>
                            </div>
                        </div>

                        <!-- DATOS DEL CONDUCTOR -->
                        <div class="gr-section">
                            <div class="gr-section-title">Datos del Conductor</div>
                            <div class="gr-field-row">
                                <label>Nombre:</label>
                                <input type="text" id="grConductor" readonly>
                                <button class="gr-btn-search" data-panel="grPanelConductor" data-target="grConductor" data-tipo="conductor" title="Buscar">+</button>
                            </div>
                            <div class="gr-field-row">
                                <label>N° Licencia:</label>
                                <input type="text" id="grLicencia" readonly>
                            </div>
                        </div>

                        <!-- DATOS DEL VEHÍCULO -->
                        <div class="gr-section">
                            <div class="gr-section-title">Datos del Vehículo</div>
                            <div class="gr-field-row">
                                <label>Nro. Placa:</label>
                                <input type="text" id="grMarca" readonly>
                                <button class="gr-btn-search" data-panel="grPanelVehiculo" data-target="grMarca" data-tipo="vehiculo" title="Buscar">+</button>
                            </div>
                        </div>

                        <!-- DATOS ADICIONALES -->
                        <div class="gr-section">
                            <div class="gr-section-title">Datos Adicionales</div>
                            <div class="gr-field-row">
                                <label>Peso:</label>
                                <input type="number" step="0.01" placeholder="0.00" id="grPeso">
                            </div>
                            <div class="gr-field-row">
                                <label>Nro. Bultos:</label>
                                <input type="number" placeholder="0" id="grBultos">
                            </div>
                        </div>

                    </div>

                    <!-- COLUMNA DERECHA — PDF -->
                    <div class="gr-col-pdf">
                        <div class="gr-col-pdf-header">
                            <span class="gr-titulo">📄 Vista Previa del PDF</span>
                            <a href="#" id="grBtnDescargarPDF" class="gr-btn-download" download>
                                ⬇️ Descargar
                            </a>
                        </div>
                        <div class="gr-col-pdf-body">
                            <div class="gr-pdf-placeholder" id="grPdfPlaceholder">
                                <div class="gr-icono">📄</div>
                                <div class="gr-mensaje">
                                    Complete el formulario y presione<br>
                                    <strong>"👁️ Vista Previa"</strong><br>
                                    para ver el PDF aquí
                                </div>
                            </div>
                            <iframe id="grIframePDF" style="display:none;"></iframe>
                        </div>
                    </div>

                </div>

                <!-- FOOTER -->
                <div class="gr-modal-footer">
                    <button class="gr-btn gr-btn-success" id="grEmitirGuia">
                        ✅ Emitir Guía
                    </button>
                    <button class="gr-btn gr-btn-secondary" id="grBtnCerrarModal">
                        ✖️ Cancelar
                    </button>
                </div>

            </div>
        </div>
    </div>
    <div class="modal" id="vistaTransferencia">
        <div class="ventanaVistaPrevia">
            <div class="tituloVista">
                <h3>Vista Previa</h3>
                <a href="#" id="closePreviewNota" title="Cerrar Ventana"><i class="fas fa-window-close"></i></a>
            </div>
            <iframe src="" id="pdfPreview"></iframe>
        </div>
    </div>
    <div class="modal" id="vistaprevia">
        <div class="wrap_modal">
            <div class="adj-modal-container">
                <!-- HEADER -->
                <div class="adj-modal-header">
                    <h3>
                        <i class="fas fa-paperclip"></i> Guia de Remision
                        <span class="adj-badge-cantidad" id="adjContador">1</span>
                    </h3>
                    <button class="adj-modal-close" id="adjCerrar">&times;</button>
                </div>
                <!-- BODY -->
                <div class="adj-modal-body">
                    <!-- ===== VISOR ===== -->
                    <div class="adj-visor-container" id="adjVisor">
                        <!-- Visor PDF -->
                        <iframe id="adjIframe" src=""></iframe>
                        <!-- Visor Imagen -->
                    </div>
                </div>

                <!-- FOOTER -->
                <div class="adj-modal-footer">
                    <button class="adj-btn adj-btn-secondary" id="adjCerrarBtn">Cerrar</button>
                </div>

            </div>
        </div>
    </div>
    <div class="modal" id="imprimir">
        <div class="ventanaVistaPrevia">
            <div class="tituloVista">
                <h3>Vista Previa</h3>
                <a href="#" id="closePreviewPrinter" title="Cerrar Ventana"><i class="fas fa-window-close"></i></a>
            </div>
            <iframe src="" id="iFramePdf"></iframe>
        </div>
    </div>
    <div class="cabezaModulo">
        <h1>Nota de Transferencia</h1>
        <div>
            <a href="#" id="nuevoRegistro"><i class="far fa-file"></i><p>Nuevo</p></a>
            <a href="#" id="verPedidos"><i class="fas fa-business-time"></i><p>Pedidos</p></a>
            <a href="#" id="irInicio"><i class="fas fa-home"></i><p>Inicio</p></a>
        </div>
    </div>
    <div class="barraTrabajo">
        <form action="#" id="formConsulta">
            <div class="filtros-container">
                <div class="filtro-grupo">
                    <label for="tipo">Nota N°. </label>
                    <input type="text" id="notaSearch" name="notaSearch" class="form-control">
                </div>
                <div class="filtro-grupo">
                    <label for="tipo">Guia N°. </label>
                    <input type="text" id="guiaSearch" name="guiaSearch" class="form-control">
                </div>
                <div class="filtro-grupo">
                    <label for="costosSearch">Centro de Costos: </label>
                    <select name="costosSearch" id="costosSearch" class="form-control">
                        <?php echo $this->listaCostosSelect ?>
                    </select>
                </div>
                <div class="filtro-grupo">
                    <label for="mes">Mes</label>
                    <select name="mesSearch" id="mesSearch" class="form-control">
                        <option value="-1">Mes</option>
                        <option value="1">Enero</option>
                        <option value="2">Febrero</option>
                        <option value="3">Marzo</option>
                        <option value="4">Abril</option>
                        <option value="5">Mayo</option>
                        <option value="6">Junio</option>
                        <option value="7">Julio</option>
                        <option value="8">Agosto</option>
                        <option value="9">Setiembre</option>
                        <option value="10">Octubre</option>
                        <option value="11">Noviembre</option>
                        <option value="12">Diciembre</option>
                    </select>
                </div>
                <div class="filtro-grupo">
                    <label for="anio">Año :</label>
                    <input type="number" name="anioSearch" id="anioSearch" value="<?php echo date("Y")?>" class="form-control">
                </div>
                <div class="filtro-accion">
                    <button type="button" class="btn-consultar" id="btnConsulta">Consultar</button>
                </div> 
            </div>
        </form>
    </div>
    <div>
        <div class="itemsTabla">
            <div>
                <table id="tablaPrincipal">
                    <thead class="stickytop">
                        <tr>
                            <th data-idcol="0">Nro. Nota</th>
                            <th>F.Emisión</th>
                            <th data-idcol="4">Centro de Costos Origen</th>
                            <th data-idcol="4">Centro de Costos Destino</th>
                            <th data-idcol="5">Nro. Guia</th>
                            <th data-idcol="5">Nro. Pedido</th>
                        </tr>
                    </thead>
                    <tbody>
                        
                    </tbody>
                </table>
            </div>
        </div>
        <div class="paginador_cp">
            <div class="pagination">
            
            </div>
        </div>
    </div>
    <script src="<?php echo constant('URL');?>public/js/jquery.js"></script>
    <script src="<?php echo constant('URL');?>public/js/funciones.js?<?php echo constant('VERSION')?>"></script>
    <script src="<?php echo constant('URL');?>public/js/transferencias.js?<?php echo constant('VERSION')?>"></script>
    <script src="<?php echo constant('URL');?>public/js/guiasform.js?<?php echo constant('VERSION')?>"></script>
</body>
</html>