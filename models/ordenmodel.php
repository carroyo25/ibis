<?php
    class OrdenModel extends Model{

        public function __construct(){
            parent::__construct();
        }

        public function listarOrdenes($user){
           try {
                $salida = "";
                
                $sql = $this->db->connect()->prepare("SELECT
                                                        lg_ordencab.cnumero,
                                                        lg_ordencab.ffechadoc,
                                                        lg_ordencab.nNivAten,
                                                        lg_ordencab.nEstadoDoc,
                                                        lg_ordencab.ncodpago,
                                                        lg_ordencab.nplazo,
                                                        lg_ordencab.cdocPDF,
                                                        lg_ordencab.ntipdoc,
                                                        lg_ordencab.id_regmov,
                                                        FORMAT( lg_ordencab.ntotal, 2 ) AS ntotal,
                                                        UPPER( lg_ordencab.cObservacion ) AS concepto,
                                                        lg_ordencab.nfirmaLog,
                                                        lg_ordencab.nfirmaFin,
                                                        lg_ordencab.nfirmaOpe,
                                                        ( SELECT COUNT( lg_ordencomenta.id_regmov ) FROM lg_ordencomenta WHERE lg_ordencomenta.id_regmov = lg_ordencab.id_regmov ) AS comentario,
                                                        tb_proyectos.ccodproy,
                                                        UPPER( tb_pedidocab.detalle ) AS detalle,
                                                        UPPER(
                                                        CONCAT_WS( tb_area.ccodarea, tb_area.cdesarea )) AS area,
                                                        UPPER(
                                                        CONCAT_WS( tb_proyectos.ccodproy, tb_proyectos.cdesproy )) AS costos,
                                                        tb_parametros.cdescripcion AS atencion,
                                                        UPPER( cm_entidad.crazonsoc ) AS crazonsoc,
                                                        UPPER( tb_user.cnameuser ) AS cnameuser,
                                                        monedas.cabrevia 
                                                    FROM
                                                        lg_ordencab
                                                        LEFT JOIN tb_costusu ON tb_costusu.ncodproy = lg_ordencab.ncodpry
                                                        LEFT JOIN tb_pedidocab ON lg_ordencab.id_refpedi = tb_pedidocab.idreg
                                                        LEFT JOIN tb_area ON lg_ordencab.ncodarea = tb_area.ncodarea
                                                        LEFT JOIN tb_proyectos ON lg_ordencab.ncodpry = tb_proyectos.nidreg
                                                        LEFT JOIN tb_parametros ON lg_ordencab.nNivAten = tb_parametros.nidreg
                                                        LEFT JOIN cm_entidad ON lg_ordencab.id_centi = cm_entidad.id_centi
                                                        LEFT JOIN tb_user ON lg_ordencab.id_cuser = tb_user.iduser
                                                        LEFT JOIN tb_parametros AS monedas ON lg_ordencab.ncodmon = monedas.nidreg 
                                                    WHERE
                                                        lg_ordencab.nEstadoDoc BETWEEN 49 AND 59 
                                                        AND lg_ordencab.ntipdoc IS NULL 
                                                        AND tb_costusu.id_cuser = :user
                                                        AND tb_costusu.nflgactivo = 1 
                                                    ORDER BY
                                                        lg_ordencab.id_regmov DESC");

                $sql->execute(["user"=>$_SESSION['iduser']]);

                $rowCount = $sql->rowCount();

                if ($rowCount > 0){
                    while ($rs = $sql->fetch()) {

                        $log = is_null($rs['nfirmaLog']) ? '<i class="far fa-square"></i>' : '<i class="far fa-check-square"></i>';
                        $ope = is_null($rs['nfirmaOpe']) ? '<i class="far fa-square"></i>' : '<i class="far fa-check-square"></i>';
                        $fin = is_null($rs['nfirmaFin']) ? '<i class="far fa-square"></i>' : '<i class="far fa-check-square"></i>';

                        $flog = is_null($rs['nfirmaLog']) ? 0 : 1;
                        $fope = is_null($rs['nfirmaOpe']) ? 0 : 1;
                        $ffin = is_null($rs['nfirmaFin']) ? 0 : 1;

                        $resaltado = $rs['nEstadoDoc'] == 59 ? "resaltado_firma" :  "";
                        $observado = "";
                        $obs_alerta = "";
                        $alerta_logistica   = "";  //logistica
                        $alerta_finanzas    = "";  //Finanzas
                        $alerta_operaciones = "";  //operaciones

                        if ( $rs['comentario'] > 0 ) {
                            $observado = $rs['comentario'] != 0 ?  $rs['comentario'] :  "";
                            $obs_alerta = $rs['comentario'] % 2 > 0 ?  "semaforoNaranja" :  "semaforoVerde";

                            $alerta_logistica   = $this-> buscarUserComentario($rs['id_regmov'],'633ae7e588a52') > 0 && $flog == 0 ? "urgente":"";  //logistica
                            $alerta_finanzas    = $this-> buscarUserComentario($rs['id_regmov'],'6288328f58068') > 0 && $ffin == 0 ? "urgente":"";  //Finanzas
                            $alerta_operaciones = $this-> buscarUserComentario($rs['id_regmov'],'62883306d1cd3') > 0 && $fope == 0 ? "urgente":"";  //operaciones
                        }


                        $salida .='<tr class="pointer '.$resaltado.'" id="'.$rs['id_regmov'].'"
                                                        data-indice="'.$rs['id_regmov'].'" 
                                                        data-estado     ="'.$rs['nEstadoDoc'].'"
                                                        data-finanzas   ="'.$ffin.'"
                                                        data-logistica  ="'.$flog.'"
                                                        data-operaciones="'.$fope.'"
                                                        data-atencion   ="'.$rs['nNivAten'].'">
                                        <td class="textoCentro">'.str_pad($rs['cnumero'],6,0,STR_PAD_LEFT).'</td>
                                        <td class="textoCentro">'.date("d/m/Y", strtotime($rs['ffechadoc'])).'</td>
                                        <td class="pl20px">'.$rs['concepto'].'</td>
                                        <td class="pl20px">'.utf8_decode($rs['ccodproy']).'</td>
                                        <td class="pl20px">'.$rs['area'].'</td>
                                        <td class="pl20px">'.$rs['crazonsoc'].'</td>
                                        <td class="pl5px">'.$rs['cnameuser'].'</td>
                                        <td class="textoDerecha">'.$rs['cabrevia'].' '. $rs['ntotal'].'</td>
                                        <td class="textoCentro '.strtolower($rs['atencion']).'">'.$rs['atencion'].'</td>
                                        <td class="textoCentro '.$alerta_logistica.'">'.$log.'</td>
                                        <td class="textoCentro '.$alerta_finanzas.'">'.$fin.'</td>
                                        <td class="textoCentro '.$alerta_operaciones.'">'.$ope.'</td>
                                        <td class="textoCentro '.$obs_alerta.'" >'.$observado.'</td>
                                        <td class="textoCentro"><a href="'.$rs['id_regmov'].'" title="Descargar Orden" data-accion="descargar"><i class="fas fa-file-download"></i></a></td>
                                        <td class="textoCentro"><a href="'.$rs['id_regmov'].'" title="Enviar Aprobacion" data-accion="aprobar"><i class="fas fa-inbox"></i></i></a></td>
                                    </tr>';
                    }
                }

                return $salida;                    
           } catch (PDOException $th) {
               echo "Error: " . $th->getMessage();
               return false;
           }
        }

        public function importarPedidos(){
            try {
                $salida = "";
                $sql = $this->db->connect()->prepare("SELECT
                                                        tb_pedidodet.idpedido,
                                                        tb_pedidodet.iditem,
                                                        LPAD( tb_pedidocab.nrodoc, 6, 0 ) AS nrodoc,
                                                        REPLACE ( FORMAT( tb_pedidodet.cant_aprob, 2 ), ',', '' ) AS cantidad,
                                                        REPLACE ( FORMAT( tb_pedidodet.cant_resto, 2 ), ',', '' ) AS saldo,
                                                        REPLACE ( FORMAT( tb_pedidodet.cant_atend, 2 ), ',', '' ) AS atendida,
                                                        FORMAT( tb_pedidodet.precio, 2 ) AS precio,
                                                        REPLACE ( FORMAT( tb_pedidodet.cant_pedida, 2 ), ',', '' ) AS cantidad_pedida,
                                                        tb_pedidodet.cant_atend AS stock_almacen,
                                                        tb_pedidodet.igv,
                                                        tb_proyectos.ccodproy,
                                                        tb_pedidodet.cant_aprob,
                                                        FORMAT( tb_pedidodet.total, 2 ) AS total,
                                                        tb_pedidodet.estadoItem,
                                                        UPPER( cm_producto.cdesprod ) AS cdesprod,
                                                        UPPER( tb_pedidodet.observaciones ) AS detalle,
                                                        cm_producto.ccodprod,
                                                        cm_producto.id_cprod,
                                                        tb_unimed.ncodmed,
                                                        tb_unimed.cabrevia AS unidad,
                                                        UPPER( tb_proyectos.cdesproy ) AS costos,
                                                        tb_area.ncodarea,
                                                        UPPER( tb_area.cdesarea ) AS area,
                                                        tb_pedidodet.idcostos,
                                                        tb_pedidodet.nroparte,
                                                        tb_pedidodet.nregistro,
                                                        tb_pedidodet.idarea,
                                                        tb_pedidocab.idreg,
                                                        tb_pedidocab.emision,
                                                        UPPER( tb_pedidocab.concepto ) AS concepto,
                                                        tb_pedidodet.entidad,
                                                        tb_pedidodet.total AS total_numero,
                                                        tb_equipmtto.cregistro 
                                                    FROM
                                                        tb_pedidodet
                                                        INNER JOIN cm_producto ON tb_pedidodet.idprod = cm_producto.id_cprod
                                                        INNER JOIN tb_unimed ON tb_pedidodet.unid = tb_unimed.ncodmed
                                                        INNER JOIN tb_proyectos ON tb_pedidodet.idcostos = tb_proyectos.nidreg
                                                        INNER JOIN tb_area ON tb_pedidodet.idarea = tb_area.ncodarea
                                                        INNER JOIN tb_pedidocab ON tb_pedidodet.idpedido = tb_pedidocab.idreg
                                                        LEFT JOIN tb_equipmtto ON tb_pedidodet.nregistro = tb_equipmtto.idreg
                                                    WHERE
                                                        tb_pedidodet.nflgActivo = 1 
                                                        AND tb_pedidodet.idasigna = :user_asigna
                                                        AND tb_pedidodet.cant_aprob <> tb_pedidodet.cant_orden
                                                        AND tb_pedidodet.estadoItem = 54
                                                        AND tb_proyectos.nflgactivo = 1
                                                        AND tb_pedidodet.nflgOrden = 0
                                                    GROUP BY
                                                        tb_pedidodet.iditem
                                                    ORDER BY tb_pedidocab.emision DESC");
                
                //AND ISNULL(tb_pedidodet.idorden)
                //se cambia el 58 para llama los items directo con aprobacion
                
                $sql->execute(["user_asigna"=>$_SESSION['iduser']]);
                $rowCount = $sql->rowCount();

                if ($rowCount > 0) {
                    while ($rs = $sql->fetch()) {
                        
                        $cant   = floatval($rs['cantidad_pedida']) -  floatval($rs['stock_almacen']);
                        $aten   = $rs['stock_almacen'] == NULL ? 0 : $rs['stock_almacen'];

                        $compra = ( floatval($rs['cant_aprob']) /*- floatval($rs['cant_aprob'])*/) - floatval($rs['stock_almacen']);

                        //validar para las compras parciales
                       if ( $compra >= 0 ) {
                            $salida .='<tr id="'.$rs['iditem'].'"
                                            class="pointer" data-pedido="'.$rs['idpedido'].'"
                                            data-entidad="'.$rs['entidad'].'"
                                            data-unidad="'.$rs['unidad'].'"
                                            data-cantidad ="'.$rs['cantidad'].'"
                                            data-total="'.$rs['total_numero'].'"
                                            data-codprod="'.$rs['id_cprod'].'"
                                            data-iditem="'.$rs['iditem'].'"
                                            data-costos="'.$rs['idcostos'].'"
                                            data-compra="'.$cant.'"
                                            data-itord="-"
                                            data-nropedido=""
                                            data-nparte="'.$rs['nroparte'].'"
                                            data-estado="'.$rs['estadoItem'].'"
                                            data-atendida="'.$aten.'"
                                            data-detalle="'.htmlspecialchars($rs['detalle']).'">
                                            <td class="textoCentro">'.str_pad($rs['nrodoc'],6,0,STR_PAD_LEFT).'</td>
                                            <td class="textoCentro">'.date("d/m/Y", strtotime($rs['emision'])).'</td>
                                            <td class="pl5px">'.$rs['concepto'].'</td>
                                            <td class="pl5px">'.$rs['area'].'</td>
                                            <td class="textoCentro">'.$rs['ccodproy'].'</td>
                                            <td class="textoCentro" data-codigo="'.$rs['id_cprod'].'">'.$rs['ccodprod'].'</td>
                                            <td class="textoDerecha">'.$cant.'</td>
                                            <td class="textoDerecha">'.$aten.'</td>
                                            <td class="pl5px">'.$rs['cdesprod'].'</td>
                                            <td class="textoCentro"><a href="'.$rs['iditem'].'" data-accion="change"><i class="fas fa-wrench"></i></a></td>
                                            <td class="textoCentro"><a href="'.$rs['iditem'].'" data-accion="delete"><i class="far fa-trash-alt"></i></a></td>
                                        </tr>';
                       }
                        
                    }
                }

                return $salida;
            } catch (PDOException $th) {
                echo $th->getMessage();
                return false;
            }
        } 

        private function obtenerCantidades($pedido,$item){
            try {
                $sql = $this->db->connect()->prepare("SELECT SUM(lg_ordendet.ncanti) 
                                                        AS resto 
                                                        FROM lg_ordendet 
                                                        WHERE lg_ordendet.niddeta = :item 
                                                            AND lg_ordendet.nidPedi=:pedido
                                                            AND ISNULL(lg_ordendet.nflgactivo)");
                $sql->execute(["pedido"=>$pedido,"item"=>$item]);
                $result = $sql->fetchAll();

                return $result[0]['resto'];
            } catch (PDOException $th) {
                echo "Error: ".$th->getMessage();
                return false;
            } 
        }

        public function verDatosCabecera($pedido){
            $datosPedido = $this->datosPedido($pedido);
            
            /*$api = file_get_contents('https://api.apis.net.pe/v1/tipo-cambio-sunat');
            $cambio = json_decode($api);*/

            $txt = file_get_contents('https://www.sunat.gob.pe/a/txt/tipoCambio.txt');
            $txt_array = explode('|', $txt);
            $cambio = round($txt_array[2],2);

            $numero = $this->generarNumeroOrden();

            $salida = array("pedido"=>$datosPedido,
                            "orden"=>str_pad($numero,6,0,STR_PAD_LEFT),
                            "cambio"=>$cambio);

            return $salida;
        }

        public function insertarOrden($cabecera,$detalles,$comentarios,$adicionales,$adjuntos,$usuario){
            try {
                $salida = false;
                $respuesta = false;
                $mensaje = "Error en el registro";
                $clase = "mensaje_error";
                $cab = json_decode($cabecera);

                $sql = "SELECT COUNT(lg_ordencab.id_regmov) AS numero FROM lg_ordencab WHERE lg_ordencab.ncodcos = :cod";
                
                $orden = $this->generarNumeroOrden();
                
                $periodo = explode('-',$cab->emision);

                $dias_entrega = intval($cab->dias);

                $sql = $this->db->connect()->prepare("INSERT INTO lg_ordencab SET id_refpedi=:pedi,cper=:anio,cmes=:mes,ntipmov=:tipo,cnumero=:orden,
                                                                                ffechadoc=:fecha,ffechaent=:entrega,id_centi=:entidad,ncodmon=:moneda,ntcambio=:tcambio,
                                                                                nigv=:igv,ntotal=:total,ncodpry=:proyecto,ncodcos=:ccostos,ncodarea=:area,
                                                                                ctiptransp=:transporte,id_cuser=:elabora,ncodpago=:pago,nplazo=:pentrega,cnumcot=:cotizacion,
                                                                                cdocPDF=:adjunto,nEstadoDoc=:est,ncodalm=:almacen,nflgactivo=:flag,nNivAten=:atencion,
                                                                                cverificacion=:verif,cObservacion=:observacion,cReferencia=:referencia,
                                                                                nAdicional=:adicional,lentrega=:lugar,nCondicion=:condicion,cPuntoEntrega=:pactado,
                                                                                fCompromiso=:compromiso");

                $sql ->execute(["pedi"=>$cab->codigo_pedido,
                                "anio"       =>$periodo[0],
                                "mes"        =>$periodo[1],
                                "tipo"       =>$cab->codigo_tipo,
                                "orden"      =>$orden,
                                "fecha"      =>$cab->emision,
                                "entrega"    =>$cab->fentrega,
                                "entidad"    =>$cab->codigo_entidad,
                                "moneda"     =>$cab->codigo_moneda,
                                "tcambio"    =>$cab->tcambio,
                                "igv"        =>$cab->radioIgv,
                                "total"      =>$cab->total_numero,
                                "proyecto"   =>$cab->codigo_costos,
                                "ccostos"    =>$cab->codigo_costos,
                                "area"       =>$cab->codigo_area,
                                "transporte" =>$cab->codigo_transporte,
                                "elabora"    =>$usuario,
                                "pago"       =>$cab->codigo_pago,
                                "pentrega"   =>$dias_entrega,
                                "cotizacion" =>$cab->proforma,
                                "adjunto"    =>$cab->vista_previa,
                                "est"        =>49,
                                "almacen"    =>$cab->codigo_almacen,
                                "flag"       =>1,
                                "atencion"   =>47,
                                "verif"      =>$cab->codigo_verificacion,
                                "cotizacion" =>$cab->ncotiz,
                                "observacion"=>$cab->concepto,
                                "referencia" =>$cab->referencia,
                                "adicional"  =>$cab->total_adicional,
                                "lugar"      =>$cab->lentrega,
                                "condicion"  =>$cab->condicion_entrega,
                                "pactado"    =>$cab->puntoEntrega,
                                "compromiso" =>$cab->fecha_compromiso]);
                $rowCount = $sql->rowCount();

                if ($rowCount > 0){
                    $indice = $this->lastInsertOrder();
                    $this->grabarDetalles($indice,$detalles,$cab->codigo_costos,$orden);
                    $this->grabarComentarios($indice,$comentarios,$usuario);
                    $this->grabarAdicionales($indice,$adicionales);
                    $this->actualizarDetallesPedido(84,$detalles,$orden,$cab->codigo_entidad);
                    $this->actualizarCabeceraPedido(58,$cab->codigo_pedido,$orden);
                    $respuesta = true;
                    $mensaje = "Orden Grabada";
                    $clase = "mensaje_correcto";
                }

                $salida = array("respuesta"=>$respuesta,
                                "mensaje"=>$mensaje,
                                "clase"=>$clase,
                                "orden"=>$indice,
                                "usuario"=>$_SESSION['user']);

            
                return $salida;
            } catch (PDOException $th) {
                echo "Error: ".$th->getMessage();
                return false;
            }    
        }

        private function grabarAdicionales($indice,$adicionales){
            try {
                
                $datos = json_decode($adicionales);
                $nreg = count($datos);

                for ($i=0; $i < $nreg ; $i++) { 
                    $sql = $this->db->connect()->prepare("INSERT INTO lg_ordenadic SET idorden=:orden,
                                                                                        idcenti=:entidad,
                                                                                        cconcepto=:concepto,
                                                                                        nmonto=:total");
                    $sql->execute(["orden"=>$indice,
                                    "entidad"=>$datos[$i]->entidad,
                                    "concepto"=>$datos[$i]->descripcion,
                                    "total"=>$datos[$i]->valor]);
                }
            } catch (PDOException $th) {
                echo "Error: ".$th->getMessage();
                return false;
            }
        }

        private function grabarDetalles($indice,$detalles,$costos,$idx){
            try {
                $datos = json_decode($detalles);
                
                $nreg = count($datos);
                                                                                    
                for ($i=0; $i < $nreg; $i++) { 
                    $sql = $this->db->connect()->prepare("INSERT INTO lg_ordendet 
                                                            SET id_regmov=:id,niddeta=:nidp,id_cprod=:cprod,ncanti=:cant,
                                                                nunitario=:unit,nigv=:igv,ntotal=:total,
                                                                nestado=:est,cverifica=:verif,nidpedi=:pedido,
                                                                nmonref=:moneda,ncodcos=:costos,id_orden=:ordenidx,
                                                                nSaldo=:saldo,cobserva=:detalles,item=:itemord");

                    if(!$datos[$i]->grabado) {
                        $total = $datos[$i]->cantidad * $datos[$i]->precio;
                        
                        $sql->execute(["id"=>$indice,
                                        "nidp"=>$datos[$i]->itped,
                                        "pedido"=>$datos[$i]->refpedi,
                                        "cprod"=>$datos[$i]->codprod,
                                        "cant"=>$datos[$i]->cantidad,
                                        "unit"=>$datos[$i]->precio,
                                        "igv"=>$datos[$i]->igv,
                                        "total"=>$total,
                                        "est"=>1,
                                        "verif"=>"",
                                        "moneda"=>$datos[$i]->moneda,
                                        "costos"=>$costos,
                                        "ordenidx"=>$indice,
                                        "saldo"=>$datos[$i]->cantidad,
                                        "detalles"=>$datos[$i]->detalles,
                                        "itemord"=>$datos[$i]->item]);
                    }else{
                        $sql = $this->db->connect()->prepare("UPDATE lg_ordendet 
                                                            SET ncanti=:cant,nunitario=:unit,nigv=:igv,
                                                                ntotal=:total,cobserva=:detalles
                                                            WHERE lg_ordendet.nitemord =:idx");
                        $sql->execute(["cant"=>$datos[$i]->cantidad,
                                        "unit"=>$datos[$i]->precio,
                                        "igv"=>$datos[$i]->igv,
                                        "total"=>$datos[$i]->total,
                                        "detalles"=>$datos[$i]->detalles,
                                        "idx"=>$datos[$i]->indice]);
                    }
                    
                }
            } catch (PDOException $th) {
                echo "Error: ".$th->getMessage();
                return false;
            }
        }

        public function modificarOrden($cabecera,$detalles,$comentarios,$usuario){
            try {
                $entrega = $cabecera['dias'];

                $sql = $this->db->connect()->prepare("UPDATE lg_ordencab 
                                                        SET  ffechaent=:entrega,
                                                             ntotal=:total,
                                                             ctiptransp=:transp,
                                                             nplazo=:plazo,
                                                             ncodalm=:alm,
                                                             nigv =:igv,
                                                             id_centi=:enti,
                                                             ncodpago=:pago,
                                                             cnumcot=:cotizacion,
                                                             creferencia=:referencia,
                                                             lentrega=:lugar,
                                                             ncodmon=:moneda,
                                                             cObservacion=:observacion,
                                                             nCondicion=:condicion,
                                                             cPuntoEntrega=:pentrega,
                                                             fCompromiso=:compromiso
                                                        WHERE id_regmov = :id");
                $sql->execute(['entrega'=>$cabecera['fentrega'],
                                "total"=>$cabecera['total_numero'],
                                "transp"=>$cabecera['codigo_transporte'],
                                "plazo"=>$entrega,
                                "alm"=>$cabecera['codigo_almacen'],
                                "igv"=>$cabecera['radioIgv'],
                                "id"=>$cabecera['codigo_orden'],
                                "enti"=>$cabecera['codigo_entidad'],
                                "pago"=>$cabecera['codigo_pago'],
                                "cotizacion"=>$cabecera['ncotiz'],
                                "referencia"=>$cabecera['referencia'],
                                "lugar"=>$cabecera['lentrega'],
                                "moneda"=>$cabecera['codigo_moneda'],
                                "observacion"=>$cabecera['concepto'],
                                "condicion"  =>$cabecera['condicion_entrega'],
                                "pentrega"   =>$cabecera['puntoEntrega'],
                                "compromiso" =>$cabecera['fecha_compromiso']]);
                
                $this->grabarDetalles($cabecera['codigo_orden'],$detalles,$cabecera['codigo_costos'],$cabecera['codigo_orden']);
                $this->actualizarDetallesPedido(84,$detalles,$cabecera['codigo_orden'],$cabecera['codigo_entidad']);
                $this->grabarComentarios($cabecera['codigo_verificacion'],$comentarios,$usuario);

                $salida = array("respuesta"=>true,
                                "mensaje"=>"Registro modificado",
                                "clase"=>"mensaje_correcto");

                
                return $salida;

            } catch (PDOException $th) {
                echo "Error: ".$th->getMessage();
                return false;
            } 
        }

        private function actualizarDetallesPedido($estado,$detalles,$orden,$entidad){
            try {
                $datos = json_decode($detalles);
                $nreg = count($datos);

                $sql = $this->db->connect()->prepare("UPDATE tb_pedidodet 
                                                        SET estadoItem=:est,
                                                            idorden=:orden,
                                                            nflgOrden=:swOrden, 
                                                            cant_orden=:pendiente,
                                                            cant_pedida=:pedido,
                                                            cant_aprob=:aprobado 
                                                        WHERE iditem=:item");

                for ($i=0; $i <$nreg ; $i++) { 
                    $sql->execute(["item"       =>$datos[$i]->itped,
                                    "est"       =>84,
                                    "orden"     =>$orden,
                                    "swOrden"   =>1,
                                    "pendiente" =>$datos[$i]->cantidad,
                                    "pedido"    =>$datos[$i]->cantidad,
                                    "aprobado"  =>$datos[$i]->cantidad]);              
                }
                
            } catch (PDOException $th) {
                echo "Error: ".$th->getMessage();
                return false;
            }
        }

        private function actualizarDetallesPedidoCorreo($estado,$detalles){
            try {
                $datos = json_decode($detalles);
                $nreg = count($datos);

                for ($i=0; $i <$nreg ; $i++) { 
                    $sql = $this->db->connect()->prepare("UPDATE tb_pedidodet SET 
                                                        estadoItem=:est WHERE iditem=:item");
                    $sql->execute(["item"=>$datos[$i]->itped,
                                    "est"=>$estado]);
                }
                
            } catch (PDOException $th) {
                echo "Error: ".$th->getMessage();
                return false;
            }
        }

        private function registrarOrdenesItems($item,$orden,$entidad){
            try {
                $sql = $this->db->connect()->prepare("INSERT INTO tb_itemorden SET item=:item, orden=:orden, entidad=:entidad");
                $sql->execute(["item"=>$item, "orden"=>$orden, "entidad"=>$entidad]);
            } catch (PDOException $th) {
                echo "Error: ". $th->getMessage();
                return false;
            }
        }

        public function subirArchivosOrden($codigo,$adjuntos){
            $countfiles = count( $adjuntos);

            for( $i=0;$i<$countfiles;$i++ ){
                try {
                    $file = "file-".$i;
                    $ext = explode('.',$adjuntos[$file]['name']);
                    $filename = uniqid().".".end($ext);
                    // Upload file
                    if (move_uploaded_file($adjuntos[$file]['tmp_name'],'public/documentos/ordenes/adjuntos/'.$filename)){
                        $sql= $this->db->connect()->prepare("INSERT INTO lg_regdocumento 
                                                                    SET nidrefer=:cod,
                                                                        cmodulo=:mod,
                                                                        cdocumento=:doc,
                                                                        creferencia=:ref,
                                                                        nflgactivo=:est");
                        $sql->execute(["cod"=>$codigo,
                                        "mod"=>"ORD",
                                        "ref"=>$filename,
                                        "doc"=>$adjuntos[$file]['name'],
                                        "est"=>1]);
                    }
                } catch (PDOException $th) {
                    echo "Error: ".$th->getMessage();
                    return false;
                }
            }

            return array("adjuntos"=>$this->contarAdjuntos($codigo,'ORD'));
        }

        public function solicitarAprobacion($cabecera,$detalles){
            try {
                $this->actualizarCabeceraPedido(59,$cabecera['codigo_pedido'],$cabecera['codigo_orden']);
                $this->actualizarDetallesPedido(59,$detalles,$cabecera['codigo_orden'],$cabecera['codigo_entidad']);
                $this->actualizarCabeceraOrden(59,$cabecera['codigo_orden'],NULL);

                $clase = "mensaje_correcto";
                $mensaje = "Enviado para aprobación";
                $estadoEnvio = true;

                $salida= array("estado"=>$estadoEnvio,
                                "mensaje"=>$mensaje,
                                "clase"=>$clase );

                return $salida;

            } catch (PDOException $th) {
                echo "Error: ".$th->getMessage();
                return false;
            } 
        }

        public function enviarCorreoProveedor($cabecera,$detalles){
            try {
                require_once("public/PHPMailer/PHPMailerAutoload.php");

                $documento = $this->generarDocumento($cabecera,2,$detalles);

                $fechaActual = date('Y-m-d');

                $subject    = utf8_decode("Atención de Orden de Compra");
                $messaje    = utf8_decode("Su atencion en la orden de compra adjunta");

                $origen = $_SESSION['user']."@sepcon.net";
                $nombre_envio = $_SESSION['user'];
                
                $mail = new PHPMailer;
                $mail->isSMTP();
                $mail->SMTPDebug = 0;
                $mail->Debugoutput = 'html';
                $mail->Host = 'mail.sepcon.net';
                $mail->SMTPAuth = true;
                $mail->Username = 'sistema_ibis@sepcon.net';
                $mail->Password = $_SESSION['password'];
                $mail->Port = 465;
                $mail->SMTPSecure = "ssl";
                $mail->SMTPOptions = array(
                    'ssl' => array(
                        'verify_peer' => false,
                        'verify_peer_name' => false,
                        'allow_self_signed' => false
                    )
                );
                
                $mail->setFrom($origen,$nombre_envio);
                $mail->addAddress($_SESSION['correo'],$_SESSION['nombres']);
                
                $mail->Subject = $subject;
                    $mail->msgHTML(utf8_decode($messaje));

                    if (file_exists( 'public/documentos/ordenes/aprobadas/'.$documento)) {
                        $mail->AddAttachment('public/documentos/ordenes/aprobadas/'.$documento);
                    }

                    $firmas = intval($cabecera['procura'])+intval($cabecera['finanzas'])+intval($cabecera['operaciones']);
                    $cambio = 60;

                    if ( $cabecera['nivel_autorizacion'] == 46 && $firmas == 3 ){
                        $cambio = 60;
                    }else {
                        $cambio = 59;
                    }

                    if ( $cabecera['nivel_autorizacion'] == 47 && $firmas == 3 ){
                        $cambio = 60;
                    }
                    
                    if (!$mail->send()) {
                        return array("mensaje"=>"Hubo un error, en el envio",
                                    "clase"=>"mensaje_error");
                    }else {
                        $this->actualizarCabeceraPedido($cambio,$cabecera['codigo_pedido'],$cabecera['codigo_orden']);
                        $this->actualizarDetallesPedidoCorreo($cambio,$detalles);
                        $this->actualizarCabeceraOrden($cambio,$cabecera['codigo_orden'],$fechaActual);

                        return array("mensaje"=>"Correo enviado",
                                    "clase"=>"mensaje_correcto",
                                    "ordenes"=>$this->listarOrdenes($_SESSION['iduser']));
                    }
                        
                    $mail->clearAddresses();


            } catch (PDOException $th) {
                echo "Error: ".$th->getMessage();
                return false;
            }
        }

        private function datosPedido($pedido){
            try {
                $sql = $this->db->connect()->prepare("SELECT
                                                        ibis.tb_pedidocab.idreg,
                                                        ibis.tb_pedidocab.idcostos,
                                                        ibis.tb_pedidocab.idarea,
                                                        ibis.tb_pedidocab.idtrans,
                                                        ibis.tb_pedidocab.idsolicita,
                                                        ibis.tb_pedidocab.idtipomov,
                                                        ibis.tb_pedidocab.emision,
                                                        ibis.tb_pedidocab.vence,
                                                        ibis.tb_pedidocab.estadodoc,
                                                        ibis.tb_pedidocab.nrodoc,
                                                        ibis.tb_pedidocab.usuario,
                                                        UPPER(ibis.tb_pedidocab.concepto) AS concepto,
                                                        UPPER(ibis.tb_pedidocab.detalle) AS detalle,
                                                        ibis.tb_pedidocab.nivelAten,
                                                        ibis.tb_pedidocab.docPdfAprob,
                                                        ibis.tb_pedidocab.verificacion,
                                                        UPPER(
                                                        CONCAT( ibis.tb_proyectos.ccodproy, ' ', ibis.tb_proyectos.cdesproy )) AS proyecto,
                                                        UPPER(
                                                        CONCAT( ibis.tb_area.ccodarea, ' ', ibis.tb_area.cdesarea )) AS area,
                                                        UPPER(
                                                        CONCAT( ibis.tb_parametros.nidreg, ' ', ibis.tb_parametros.cdescripcion )) AS transporte,
                                                        estados.cdescripcion AS estado,
                                                        estados.cabrevia,
                                                        UPPER(
                                                        CONCAT_WS( ' ', tipos.nidreg, tipos.cdescripcion )) AS tipo,
                                                        ibis.tb_proyectos.veralm 
                                                    FROM
                                                        ibis.tb_pedidocab
                                                        INNER JOIN ibis.tb_proyectos ON ibis.tb_pedidocab.idcostos = ibis.tb_proyectos.nidreg
                                                        INNER JOIN ibis.tb_area ON ibis.tb_pedidocab.idarea = ibis.tb_area.ncodarea
                                                        INNER JOIN ibis.tb_parametros ON ibis.tb_pedidocab.idtrans = ibis.tb_parametros.nidreg
                                                        INNER JOIN ibis.tb_parametros AS transportes ON ibis.tb_pedidocab.idtrans = transportes.nidreg
                                                        INNER JOIN ibis.tb_parametros AS estados ON ibis.tb_pedidocab.estadodoc = estados.nidreg
                                                        INNER JOIN ibis.tb_parametros AS tipos ON ibis.tb_pedidocab.idtipomov = tipos.nidreg 
                                                    WHERE
                                                        tb_pedidocab.idreg = :pedido ");
                $sql->execute(["pedido"=>$pedido]);
                
                $rowCount = $sql->rowCount();
                
                if ($rowCount > 0) {
                    $docData = array();
                    while($row=$sql->fetch(PDO::FETCH_ASSOC)){
                        $docData[] = $row;
                    }
                }

                return $docData;

            } catch (PDOException $th) {
                echo "Error: " . $th->getMessage();
                return false;
            }
        }

        public function datosEntidad($entidad){
            try {
                $sql=$this->db->connect()->prepare("SELECT
                                                    cm_entidad.cnumdoc,
                                                    cm_entidad.crazonsoc,
                                                    UPPER(cm_entidadcon.cnombres) AS contacto,
                                                    cm_entidadcon.cemail AS correo_contacto,
                                                    cm_entidadcon.ctelefono1 AS telefono_contacto,
                                                    cm_entidad.id_centi,
                                                    cm_entidad.cemail AS correo_entidad,
                                                    cm_entidad.cviadireccion,
                                                    cm_entidad.ctelefono,
                                                    cm_entidad.nagenret
                                                FROM
                                                    cm_entidadcon
                                                INNER JOIN cm_entidad ON cm_entidadcon.id_centi = cm_entidad.id_centi
                                                WHERE
                                                    cm_entidad.cnumdoc = :entidad
                                                LIMIT 1");
                $sql->execute(["entidad"=>$entidad]);

                $rowCount = $sql->rowCount();
                
                if ($rowCount > 0) {
                    $docData = array();
                    while($row=$sql->fetch(PDO::FETCH_ASSOC)){
                        $docData[] = $row;
                    }
                }

                return $docData;
            } catch (PDOException $th) {
                echo "Error: " . $th->getMessage();
                return false;
            }
        }

        private function actualizarCabeceraPedido($estado,$pedido,$orden){
            try {
                $sql = $this->db->connect()->prepare("UPDATE tb_pedidocab SET estadodoc=:est,idorden=:orden WHERE idreg=:id");
                $sql->execute(["est"=>$estado,
                                "id"=>$pedido,
                                "orden"=>$orden]);
            } catch (PDOException $th) {
                echo $th->getMessage();
                return false;
            }
        }

        private function actualizarCabeceraOrden($estado,$orden,$fecha){
            try {
                $sql = $this->db->connect()->prepare("UPDATE lg_ordencab 
                                                        SET lg_ordencab.nEstadoDoc=:est,
                                                            lg_ordencab.ffechades=:descarga  
                                                        WHERE id_regmov=:id");
                $sql->execute(["est"=>$estado,
                                "id"=>$orden,
                                "descarga"=>$fecha]);
            } catch (PDOException $th) {
                echo $th->getMessage();
                return false;
            }
        }

        private function generarNumeroOrden(){
            try {
                $db = $this->db->connect();
                $db->beginTransaction();
                
                // Bloquear la tabla para evitar condiciones de carrera
                $sqlLock = $db->query("LOCK TABLES lg_ordencab WRITE");
                
                // Obtener el máximo número
                $sqlMax = $db->query("
                    SELECT MAX(CAST(cnumero AS UNSIGNED)) AS max_numero 
                    FROM lg_ordencab 
                    WHERE YEAR(fregsys) = YEAR(NOW())
                ");
                $sqlMax->execute();
                $resultMax = $sqlMax->fetchAll();
                
                $nuevoNumero = ($resultMax[0]['max_numero'] === null) ? 1 : $resultMax[0]['max_numero'] + 1;
                
                // Verificar si ese número ya existe (por si acaso)
                $sqlCheck = $db->prepare("
                    SELECT COUNT(*) AS existe 
                    FROM lg_ordencab 
                    WHERE cnumero = :numero 
                    AND YEAR(fregsys) = YEAR(NOW())
                ");
                $sqlCheck->execute([':numero' => $nuevoNumero]);
                $resultCheck = $sqlCheck->fetchAll();
                
                // Si existe, buscar el siguiente disponible
                while ($resultCheck[0]['existe'] > 0) {
                    $nuevoNumero++;
                    $sqlCheck->execute([':numero' => $nuevoNumero]);
                    $resultCheck = $sqlCheck->fetchAll();
                }
                
                // Desbloquear tabla
                $db->query("UNLOCK TABLES");
                
                $db->commit();
                
                return $nuevoNumero;
                
            } catch (PDOException $th) {
                if (isset($db)) {
                    $db->rollBack();
                    $db->query("UNLOCK TABLES");
                }
                error_log("Error en generarNumeroOrden: " . $th->getMessage());
                return false;
            }
        }

        public function ordenesFiltradas($parametros){
            try {
                $salida = "";
                $mes  = date("m");

                $tipo   = $parametros['tipoSearch'] == -1 ? "%" : "%".$parametros['tipoSearch']."%";
                $costos = $parametros['costosSearch'] == -1 ? "%" : $parametros['costosSearch'];
                $mes    = $parametros['mesSearch'] == -1 ? "%" :  $parametros['mesSearch'];
                $anio   = $parametros['anioSearch'];

                 $sql = $this->db->connect()->prepare("SELECT
                                                        tb_costusu.ncodcos,
                                                        tb_costusu.ncodproy,
                                                        tb_costusu.id_cuser,
                                                        lg_ordencab.id_regmov,
                                                        lg_ordencab.cnumero,
                                                        lg_ordencab.ffechadoc,
                                                        lg_ordencab.nNivAten,
                                                        lg_ordencab.nEstadoDoc,
                                                        lg_ordencab.ncodpago,
                                                        lg_ordencab.nplazo,
                                                        lg_ordencab.cdocPDF,
                                                        tb_proyectos.ccodproy,
                                                        UPPER(lg_ordencab.cObservacion ) AS concepto,
                                                        UPPER( tb_pedidocab.detalle ) AS detalle,
                                                        UPPER(
                                                        CONCAT_WS( tb_area.ccodarea, tb_area.cdesarea )) AS area,
                                                        UPPER(
                                                        CONCAT_WS( tb_proyectos.ccodproy, tb_proyectos.cdesproy )) AS costos,
                                                        lg_ordencab.nfirmaLog,
                                                        lg_ordencab.nfirmaFin,
                                                        lg_ordencab.nfirmaOpe,
                                                        tb_parametros.cdescripcion AS atencion,
                                                        cm_entidad.crazonsoc,
                                                        UPPER( tb_user.cnameuser ) AS cnameuser,
                                                        ( SELECT COUNT( lg_ordencomenta.id_regmov ) FROM lg_ordencomenta WHERE lg_ordencomenta.id_regmov = lg_ordencab.id_regmov ) AS comentario 
                                                    FROM
                                                        tb_costusu
                                                        INNER JOIN lg_ordencab ON tb_costusu.ncodproy = lg_ordencab.ncodpry
                                                        INNER JOIN tb_pedidocab ON lg_ordencab.id_refpedi = tb_pedidocab.idreg
                                                        INNER JOIN tb_area ON lg_ordencab.ncodarea = tb_area.ncodarea
                                                        INNER JOIN tb_proyectos ON lg_ordencab.ncodpry = tb_proyectos.nidreg
                                                        INNER JOIN tb_parametros ON lg_ordencab.nNivAten = tb_parametros.nidreg
                                                        INNER JOIN cm_entidad ON lg_ordencab.id_centi = cm_entidad.id_centi
                                                        INNER JOIN tb_user ON lg_ordencab.id_cuser = tb_user.iduser 
                                                    WHERE
                                                        tb_costusu.id_cuser = :user
                                                        AND tb_costusu.nflgactivo = 1 
                                                        AND lg_ordencab.nEstadoDoc BETWEEN 49 AND 59
                                                        AND lg_ordencab.ncodpry LIKE :costos 
                                                        AND lg_ordencab.ntipmov LIKE :tipomov 
                                                        AND MONTH ( lg_ordencab.ffechadoc ) LIKE :mes
                                                        AND YEAR ( lg_ordencab.ffechadoc ) = :anio
                                                    ORDER BY  lg_ordencab.id_regmov DESC");
                $sql->execute(["user"=>$_SESSION['iduser'],
                                "tipomov"=>$tipo,
                                "costos"=>$costos,
                                "mes"=>$mes,
                                "anio"=>$anio]);
                 $rowCount = $sql->rowCount();
 
                 if ($rowCount > 0){
                    while ($rs = $sql->fetch()) {

                        $log = is_null($rs['nfirmaLog']) ? '<i class="far fa-square"></i>' : '<i class="far fa-check-square"></i>';
                        $ope = is_null($rs['nfirmaOpe']) ? '<i class="far fa-square"></i>' : '<i class="far fa-check-square"></i>';
                        $fin = is_null($rs['nfirmaFin']) ? '<i class="far fa-square"></i>' : '<i class="far fa-check-square"></i>';

                        $flog = is_null($rs['nfirmaLog']) ? 0 : 1;
                        $fope = is_null($rs['nfirmaOpe']) ? 0 : 1;
                        $ffin = is_null($rs['nfirmaFin']) ? 0 : 1;

                        $resaltado = $rs['nEstadoDoc'] == 59 ? "resaltado_firma" :  "";
                        $observado = $rs['comentario'] != 0 ?  1 :  "";
                        $obs_alerta = $rs['comentario'] != 0 ?  "urgente" :  "";


                        $salida .='<tr class="pointer '.$resaltado.'" data-indice="'.$rs['id_regmov'].'" 
                                                        data-estado="'.$rs['nEstadoDoc'].'"
                                                        data-finanzas="'.$ffin.'"
                                                        data-logistica="'.$flog.'"
                                                        data-operaciones="'.$fope.'">
                                    <td class="textoCentro">'.str_pad($rs['cnumero'],6,0,STR_PAD_LEFT).'</td>
                                    <td class="textoCentro">'.date("d/m/Y", strtotime($rs['ffechadoc'])).'</td>
                                    <td class="pl20px">'.$rs['concepto'].'</td>
                                    <td class="pl20px">'.utf8_decode($rs['ccodproy']).'</td>
                                    <td class="pl20px">'.$rs['area'].'</td>
                                    <td class="pl20px">'.$rs['crazonsoc'].'</td>
                                    <td class="pl5px">'.$rs['cnameuser'].'</td>
                                    <td class="textoCentro '.strtolower($rs['atencion']).'">'.$rs['atencion'].'</td>
                                    <td class="textoCentro">'.$log.'</td>
                                    <td class="textoCentro">'.$fin.'</td>
                                    <td class="textoCentro">'.$ope.'</td>
                                    <td class="textoCentro '.$obs_alerta.'">'.$observado.'</td>
                                    </tr>';
                    }
                 }
 
                 return $salida;                    
            } catch (PDOException $th) {
                echo "Error: " . $th->getMessage();
                return false;
            }
        }

        public function importarPedidosCostos($costo){
            try {
                $salida = '';

                $cc = $costo == '-1' ? "%":$costo;

                $sql = $this->db->connect()->prepare("SELECT
                                                        tb_pedidodet.idpedido,
                                                        tb_pedidodet.iditem,
                                                        LPAD( tb_pedidocab.nrodoc, 6, 0 ) AS nrodoc,
                                                        REPLACE ( FORMAT( tb_pedidodet.cant_aprob, 2 ), ',', '' ) AS cantidad,
                                                        REPLACE ( FORMAT( tb_pedidodet.cant_resto, 2 ), ',', '' ) AS saldo,
                                                        REPLACE ( FORMAT( tb_pedidodet.cant_atend, 2 ), ',', '' ) AS atendida,
                                                        FORMAT( tb_pedidodet.precio, 2 ) AS precio,
                                                        REPLACE ( FORMAT( tb_pedidodet.cant_pedida, 2 ), ',', '' ) AS cantidad_pedida,
                                                        tb_pedidodet.cant_atend AS stock_almacen,
                                                        tb_pedidodet.igv,
                                                        tb_proyectos.ccodproy,
                                                        tb_pedidodet.cant_aprob,
                                                        FORMAT( tb_pedidodet.total, 2 ) AS total,
                                                        tb_pedidodet.estadoItem,
                                                        UPPER( cm_producto.cdesprod ) AS cdesprod,
                                                        UPPER( tb_pedidodet.observaciones ) AS detalle,
                                                        cm_producto.ccodprod,
                                                        cm_producto.id_cprod,
                                                        tb_unimed.ncodmed,
                                                        tb_unimed.cabrevia AS unidad,
                                                        UPPER( tb_proyectos.cdesproy ) AS costos,
                                                        tb_area.ncodarea,
                                                        UPPER( tb_area.cdesarea ) AS area,
                                                        tb_pedidodet.idcostos,
                                                        tb_pedidodet.nroparte,
                                                        tb_pedidodet.nregistro,
                                                        tb_pedidodet.idarea,
                                                        tb_pedidocab.idreg,
                                                        tb_pedidocab.emision,
                                                        UPPER( tb_pedidocab.concepto ) AS concepto,
                                                        tb_pedidodet.entidad,
                                                        tb_pedidodet.total AS total_numero,
                                                        tb_equipmtto.cregistro 
                                                    FROM
                                                        tb_pedidodet
                                                        INNER JOIN cm_producto ON tb_pedidodet.idprod = cm_producto.id_cprod
                                                        INNER JOIN tb_unimed ON tb_pedidodet.unid = tb_unimed.ncodmed
                                                        INNER JOIN tb_proyectos ON tb_pedidodet.idcostos = tb_proyectos.nidreg
                                                        INNER JOIN tb_area ON tb_pedidodet.idarea = tb_area.ncodarea
                                                        INNER JOIN tb_pedidocab ON tb_pedidodet.idpedido = tb_pedidocab.idreg
                                                        LEFT JOIN tb_equipmtto ON tb_pedidodet.nregistro = tb_equipmtto.idreg
                                                    WHERE
                                                        tb_pedidodet.nflgActivo = 1 
                                                        AND tb_pedidodet.idasigna = :user_asigna
                                                        AND tb_pedidodet.cant_aprob <> tb_pedidodet.cant_orden
                                                        AND (tb_pedidodet.estadoItem = 54 OR tb_pedidodet.estadoItem = 230)
                                                        AND tb_proyectos.nflgactivo = 1
                                                        AND tb_pedidodet.nflgOrden = 0
														AND tb_pedidodet.idcostos LIKE :cc
                                                    GROUP BY
                                                        tb_pedidodet.iditem
                                                    ORDER BY tb_pedidocab.emision DESC");
                
                
                $sql->execute(["user_asigna"=>$_SESSION['iduser'],"cc"=>$cc]);
                $rowCount = $sql->rowCount();

                if ($rowCount > 0) {
                    while ($rs = $sql->fetch()) {
                        
                        $cant   = floatval($rs['cantidad_pedida']) -  floatval($rs['stock_almacen']);
                        $aten   = $rs['stock_almacen'] == NULL ? 0 : $rs['stock_almacen'];

                        $compra = ( floatval($rs['cant_aprob']) /*- floatval($rs['cant_aprob'])*/) - floatval($rs['stock_almacen']);

                        //validar para las compras parciales
                       if ( $compra >= 0 ) {
                            $salida .='<tr id="'.$rs['iditem'].'"
                                            class="pointer" data-pedido="'.$rs['idpedido'].'"
                                            data-entidad="'.$rs['entidad'].'"
                                            data-unidad="'.$rs['unidad'].'"
                                            data-cantidad ="'.$rs['cantidad'].'"
                                            data-total="'.$rs['total_numero'].'"
                                            data-codprod="'.$rs['id_cprod'].'"
                                            data-iditem="'.$rs['iditem'].'"
                                            data-costos="'.$rs['idcostos'].'"
                                            data-compra="'.$cant.'"
                                            data-itord="-"
                                            data-nropedido=""
                                            data-nparte="'.$rs['nroparte'].'"
                                            data-estado="'.$rs['estadoItem'].'"
                                            data-atendida="'.$aten.'"
                                            data-detalle="'.htmlspecialchars($rs['detalle']).'">
                                            <td class="textoCentro">'.str_pad($rs['nrodoc'],6,0,STR_PAD_LEFT).'</td>
                                            <td class="textoCentro">'.date("d/m/Y", strtotime($rs['emision'])).'</td>
                                            <td class="pl5px">'.$rs['concepto'].'</td>
                                            <td class="pl5px">'.$rs['area'].'</td>
                                            <td class="textoCentro">'.$rs['ccodproy'].'</td>
                                            <td class="textoCentro" data-codigo="'.$rs['id_cprod'].'">'.$rs['ccodprod'].'</td>
                                            <td class="textoDerecha">'.$cant.'</td>
                                            <td class="textoDerecha">'.$aten.'</td>
                                            <td class="pl5px">'.$rs['cdesprod'].'</td>
                                            <td class="textoCentro"><a href="'.$rs['iditem'].'" data-accion="change"><i class="fas fa-wrench"></i></a></td>
                                            <td class="textoCentro"><a href="'.$rs['iditem'].'" data-accion="delete"><i class="far fa-trash-alt"></i></a></td>
                                        </tr>';
                       }
                        
                    }
                }else{
                    $salida = '<tr>
                              <td colspan="11" style="text-align:center; padding:30px; color:#5f6368; background:#fff">
                                <i class="fas fa-file" style="font-size:32px; margin-bottom:8px; color:#9aa0a6;"></i>
                                No se encontraron items para procesar
                              </td>
                            </tr>';
                }

                return $salida;
            } catch (PDOException $th) {
                echo $th->getMessage();
                return false;
            }
        }

        public function aprobacionRapida($id){
            try {
                $mensaje = "Se envia la orden para aprobacion";
                $rowCount = 0;
                
                $sql = $this->db->connect()->prepare("UPDATE lg_ordencab 
                                                    SET lg_ordencab.nEstadoDoc=:est 
                                                    WHERE lg_ordencab.id_regmov=:id");
                $sql->execute(['est'=>59,'id'=>$id]);
                $rowCount = $sql->rowcount();

                if( $rowCount > 0){
                    $mensaje = "Se envia la orden para aprobacion";
                }

                return array("mensaje"=>$mensaje,"registros"=>$rowCount);

            } catch (PDOException $th) {
                echo $th->getMessage();
                return false;
            }
        }

        public function anularItem($datos){
            try {
                $respuesta = false;

                $sql = $this->db->connect()->prepare("UPDATE tb_pedidodet 
                                                    SET tb_pedidodet.estadoItem = 105,
                                                        tb_pedidodet.idanula = :usuario
                                                    WHERE 
                                                        tb_pedidodet.iditem = :id
                                                    LIMIT 1");
                $sql->execute(['usuario'=>$datos['user'],'id'=>$datos['id']]);

                if ($sql->rowCount() > 0){
                    $respuesta = true;
                }

                return array("succes"=>$respuesta);
            } catch (PDOException $th) {
                echo $th->getMessage();
                return false;
            }
        }

        public function cambiarItem($datos){
            try {
                $respuesta = false;

                $producto = $this->buscarCodigoProducto($datos['codigo']);


                $sql = $this->db->connect()->prepare("UPDATE tb_pedidodet 
                                                    SET tb_pedidodet.idprod = :idprod,
                                                        tb_pedidodet.unid = :und,
                                                        tb_pedidodet.idmodifica = :usuario
                                                    WHERE 
                                                        tb_pedidodet.iditem = :id
                                                    LIMIT 1");
                                                    

                $sql->execute(['usuario'=>$datos['user'],'id'=>$datos['id'],'idprod'=>$producto['id_cprod'],'und'=> $producto['nund']]);


                if ($sql->rowCount() > 0){
                    $respuesta = true;
                }

                return array("succes"=>$respuesta,"codigo"=>$producto['ccodprod'],"unidad"=>$producto['cabrevia'],"idprod"=>$producto['id_cprod'],"descripcion"=>$producto['descripcion']);
            } catch (PDOException $th) {
                echo $th->getMessage();
                return false;
            }
        }

        private function buscarCodigoProducto($codigo){
            try {
                $docData = [];

                $sql = $this->db->connect()->prepare("SELECT
                                                        cm_producto.id_cprod,
                                                        cm_producto.ccodprod,
                                                        UPPER( cm_producto.cdesprod ) AS descripcion,
                                                        cm_producto.nund,
                                                        tb_unimed.cabrevia 
                                                    FROM
                                                        cm_producto
                                                        INNER JOIN tb_unimed ON cm_producto.nund = tb_unimed.ncodmed 
                                                    WHERE
                                                        cm_producto.ccodprod = :codigo
                                                        AND cm_producto.flgActivo = 1
                                                    LIMIT 1");

                $sql->execute(['codigo'=>$codigo]);

                $docData = $sql->fetch();

                return $docData;

            } catch (PDOException $th) {
                echo $th->getMessage();
                return false;
            }
        }

        public function listarValores(){
            try {
                $clase = $_POST['clase'];
                $docData = [];

                $sql = $this->db->connect()->prepare("SELECT nidreg,cdescripcion 
                                                        FROM tb_parametros
                                                        WHERE cclase=:clase
                                                            AND ccod != '00'
                                                            AND ( nactivo = 1 OR nactivo IS NULL)
                                                        ORDER BY cdescripcion");
                $sql->execute(["clase"=>$clase]);

                while ($row = $sql->fetch(PDO::FETCH_ASSOC)) {
                    $docData[] = $row;
                }

                return array("datos"=>$docData,'success' => true);
            } catch (PDOException $e) {
                return [
                    'success' => false,
                    'message' => $e->getMessage()
                ];
            }
        }
    }
?>