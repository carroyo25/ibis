<?php
    use \setasign\Fpdi\Fpdi;

    class TransferenciasModel extends Model{
        
        public function __construct()
        {
            parent::__construct();
        }

        public function listarTransferencias($parametros){
            try {
                $guia = $parametros['guia'] == ""  ? "%" : "%".$parametros['guia']."%";
                $cc   = $parametros['costos'] == -1 ? "%" : "%".$parametros['costos']."%";
                $nota = $parametros['nota'] == ""  ? "%" : "%".$parametros['nota']."%";

                $anio = $parametros['anio'] == ''  ? (int) date("Y") : (int)$parametros['anio'];
                $mes  = $parametros['mes']  == -1  ? (int) date("m") : (int)$parametros['mes'];

                $sql = $this->db->connect()->prepare("SELECT
                    tb_costusu.id_cuser,
                    alm_transfercab.almorigen,
                    alm_transfercab.almdestino,
                    alm_transfercab.idreg,
                    DATE_FORMAT(alm_transfercab.ftraslado,'%d/%m/%Y') AS ftraslado,
                    alm_transfercab.cnumguia,
                    UPPER(c_origen.cdesproy)  AS origen_cc,
                    UPPER(c_destino.cdesproy) AS destino_cc,

                    -- 🔹 Todos los pedidos relacionados, como cadena
                    (
                        SELECT GROUP_CONCAT(DISTINCT LPAD(pc.nrodoc, 6, '0')
                                            ORDER BY pc.nrodoc SEPARATOR ', ')
                        FROM alm_transferdet det
                        INNER JOIN tb_pedidodet pd ON det.iddetped = pd.iditem
                        INNER JOIN tb_pedidocab pc ON pd.idpedido = pc.idreg
                        WHERE det.idtransfer = alm_transfercab.idreg
                    ) AS pedidos

                FROM tb_costusu
                INNER JOIN alm_transfercab ON tb_costusu.ncodproy = alm_transfercab.idcc
                LEFT JOIN tb_almacen   AS origen    ON alm_transfercab.almorigen  = origen.ncodalm
                LEFT JOIN tb_almacen   AS destino   ON alm_transfercab.almdestino = destino.ncodalm
                LEFT JOIN tb_proyectos AS c_origen  ON alm_transfercab.idcc = c_origen.nidreg
                LEFT JOIN tb_proyectos AS c_destino ON alm_transfercab.idcd = c_destino.nidreg
                WHERE tb_costusu.nflgactivo = 1
                AND alm_transfercab.nflgactivo = 1
                AND alm_transfercab.idcc  LIKE :costos
                AND IFNULL(alm_transfercab.cnumguia, '') LIKE :guia
                AND alm_transfercab.idreg LIKE :nota
                AND YEAR(alm_transfercab.ftraslado)  = :anio
                AND MONTH(alm_transfercab.ftraslado) = :mes
                AND tb_costusu.id_cuser = :user
                ORDER BY alm_transfercab.idreg DESC");

                $sql->execute([
                    "user"   => $_SESSION['iduser'],
                    "costos" => $cc,
                    "guia"   => $guia,
                    "anio"   => $anio,
                    "mes"    => $mes,
                    "nota"   => $nota
                ]);

                $result = $sql->fetchAll(PDO::FETCH_ASSOC);

                return [
                    'success' => true,
                    'datos'   => $result
                ];

            } catch (PDOException $th) {
                return [
                    'success' => false,
                    'message' => 'Error en el listado: ' . $th->getMessage()
                ];
            }
        }

        public function consultarTransferencia($id,$guia) {
            try {
                $cabecera = "";
                $result = [];

                $sql = $this->db->connect()->prepare("SELECT
                                                        alm_transfercab.idreg,
                                                        alm_transfercab.idcc,
                                                        alm_transfercab.idaprueba,
                                                        alm_transfercab.almorigen,
                                                        alm_transfercab.almdestino,
                                                        alm_transfercab.ftraslado,
                                                        alm_transfercab.cnumguia,
                                                        alm_transfercab.movalma,
                                                        tb_user.cnombres,
                                                        UPPER( almacenOrigen.cdesalm ) AS origen,
                                                        UPPER( almacenDestino.cdesalm ) AS destino,
                                                        tipos.cdescripcion AS tipo,
                                                        alm_transfercab.ntipmov,
                                                        UPPER( costos_origen.cdesproy ) AS costo_origen,
                                                        costos_origen.nidreg AS codigo_origen,
                                                        UPPER( costos_destino.cdesproy ) AS costo_destino,
                                                        costos_destino.nidreg AS codigo_destino,
                                                        alm_transfercab.cusuario,
                                                        movimientos.cdescripcion AS movimiento,
                                                        movimientos.cdescripcion AS ccod  
                                                    FROM
                                                        alm_transfercab
                                                        INNER JOIN tb_user ON alm_transfercab.idaprueba = tb_user.iduser COLLATE utf8_unicode_ci
                                                        INNER JOIN tb_almacen AS almacenOrigen ON alm_transfercab.almorigen = almacenOrigen.ncodalm
                                                        INNER JOIN tb_almacen AS almacenDestino ON alm_transfercab.almdestino = almacenDestino.ncodalm
                                                        INNER JOIN tb_proyectos AS costos_origen ON alm_transfercab.idcc = costos_origen.nidreg
                                                        INNER JOIN tb_parametros AS tipos ON alm_transfercab.ntipmov = tipos.nidreg
                                                        LEFT JOIN tb_proyectos AS costos_destino ON alm_transfercab.idcd = costos_destino.nidreg
                                                        LEFT JOIN tb_parametros AS movimientos ON alm_transfercab.movalma = movimientos.nidreg 
                                                    WHERE
                                                        alm_transfercab.idreg = :id 
                                                        AND alm_transfercab.nflgactivo = 1");
                
                $sql->execute(["id"=>$id]);
                $rowCount = $sql->rowCount();

                if ($rowCount > 0) {
                    $docData = array();
                    while($row=$sql->fetch(PDO::FETCH_ASSOC)){
                        $docData[] = $row;
                    }
                }

                return array("cabecera"=>$docData,
                            "detalles"=>$this->detalles($id),
                            "guias"=>$this->consultarDatosGuiaTrans($id,$guia));


            } catch (PDOException $th) {
                echo $th->getMessage();
                return false;
            }
        }

        private function detalles($id){
            try {
                $salida = "";

                $sql = $this->db->connect()->prepare("SELECT
                                                    alm_transferdet.iditem,
                                                    alm_transferdet.idtransfer,
                                                    alm_transferdet.iddetped,
                                                    alm_transferdet.idcprod,
                                                    alm_transferdet.ncanti,
                                                    alm_transferdet.cobserva,
                                                    alm_transferdet.idPedido,
                                                    cm_producto.ccodprod,
                                                    UPPER(CONCAT_WS(' ',cm_producto.cdesprod,tb_pedidodet.observaciones)) AS producto,
                                                    tb_pedidodet.cant_aprob,
                                                    tb_pedidodet.cant_orden,
                                                    FORMAT(tb_pedidodet.cant_atend,2) AS cant_atend,
                                                    alm_transferdet.nflgactivo,
                                                    tb_unimed.cabrevia,
                                                    LPAD(tb_pedidocab.nrodoc,6,0) AS pedido  
                                                FROM
                                                    alm_transferdet
                                                    INNER JOIN cm_producto ON alm_transferdet.idcprod = cm_producto.id_cprod
                                                    INNER JOIN tb_pedidodet ON alm_transferdet.iddetped = tb_pedidodet.iditem
                                                    INNER JOIN tb_unimed ON cm_producto.nund = tb_unimed.ncodmed
                                                    INNER JOIN tb_pedidocab ON tb_pedidodet.idpedido = tb_pedidocab.idreg  
                                                WHERE
                                                    alm_transferdet.idtransfer = :id 
                                                    AND alm_transferdet.nflgactivo = 1
                                                    AND alm_transferdet.ncanti > 0");
                $sql->execute(["id"=>$id]);
                $result = $sql->fetchAll(PDO::FETCH_ASSOC);

                return [
                    'datos'   => $result
                ];

                return $salida;
            } catch (PDOException $th) {
                echo $th->getMessage();
                return false;
            }
        }

        private function consultarDatosGuiaTrans($transferencia,$guia){
            try {
                $guiaData="";
                $sql=$this->db->connect()->prepare("SELECT
                                                        lg_guias.idreg,
                                                        lg_guias.id_regalm,
                                                        lg_guias.cnumguia,
                                                        lg_guias.corigen,
                                                        lg_guias.cdirorigen,
                                                        lg_guias.cdestino,
                                                        lg_guias.cdirdest,
                                                        lg_guias.centi,
                                                        lg_guias.centidir,
                                                        lg_guias.centiruc,
                                                        lg_guias.ctraslado,
                                                        lg_guias.cenvio,
                                                        lg_guias.cautoriza,
                                                        lg_guias.cmarca,
                                                        lg_guias.cplaca,
                                                        lg_guias.cnombre,
                                                        lg_guias.clicencia,
                                                        lg_guias.ftraslado,
                                                        lg_guias.fguia,
                                                        lg_guias.cobserva,
                                                        lg_guias.cdestinatario,
                                                        lg_guias.cmotivo 
                                                FROM
                                                    lg_guias 
                                                WHERE
                                                    lg_guias.id_regalm =:transferencia
                                                AND lg_guias.cnumguia =:guia");
                $sql->execute(["transferencia"=>$transferencia,"guia"=>$guia]);

                $rowCount = $sql->rowCount();
                
                if ($rowCount > 0) {
                    $guiaData = array();
                    while($row=$sql->fetch(PDO::FETCH_ASSOC)){
                        $guiaData[] = $row;
                    }
                }

                return $guiaData;

            } catch (PDOException $th) {
                echo "Error: " . $th->getMessage();
                return false;
            }
        }

        public function consultarStocks($cc,$cod,$desc){
            try {
                $codigo      = $cod == "" ? '%': '%'.$cod.'%';
                $descripcion = $desc == "" ? '%': '%'.$desc.'%' ;

                $salida = '';

                $sql = $this->db->connect()->prepare("SELECT
                                                        cm_producto.id_cprod,
                                                        cm_producto.ccodprod,
                                                        cm_producto.ntipo,
                                                        UPPER( cm_producto.cdesprod ) AS descripcion,
                                                        SUM( alm_inventariodet.cant_ingr ) AS ingreso_inventario,
                                                        SUM( alm_existencia.cant_ingr ) AS ingreso_guias,
                                                        alm_inventariocab.idcostos AS cc_inventario,
                                                        alm_cabexist.idcostos AS cc_guias,
                                                        tb_unimed.cabrevia,
                                                        tb_unimed.ncodmed,
                                                    IF
                                                        ( ISNULL( alm_cabexist.idcostos ), alm_inventariocab.idcostos, alm_cabexist.idcostos ) AS costos 
                                                    FROM
                                                        cm_producto
                                                        LEFT JOIN alm_inventariodet ON cm_producto.id_cprod = alm_inventariodet.codprod
                                                        LEFT JOIN alm_existencia ON cm_producto.id_cprod = alm_existencia.codprod
                                                        LEFT JOIN alm_inventariocab ON alm_inventariodet.idregistro = alm_inventariocab.idreg
                                                        LEFT JOIN alm_cabexist ON alm_existencia.idregistro = alm_cabexist.idreg
                                                        INNER JOIN tb_unimed ON cm_producto.nund = tb_unimed.ncodmed 
                                                    WHERE
                                                        cm_producto.ntipo = 37 
                                                        AND ( alm_inventariocab.idcostos > 0 OR alm_existencia.cant_ingr > 0 )
                                                        AND cm_producto.ccodprod LIKE :codigo
                                                        AND cm_producto.cdesprod LIKE :descripcion
                                                    GROUP BY
                                                        cm_producto.id_cprod
                                                    ORDER BY cm_producto.cdesprod ASC");
                $sql->execute(["codigo"=>$codigo,"descripcion"=>$descripcion]);
                $rowCount = $sql->rowCount();
                $item = 1;
                if ($rowCount > 0) {
                    while ($rs = $sql->fetch()){
                        $saldo = $rs['ingreso_guias']+$rs['ingreso_inventario'];
                        $estado = $saldo > 0 ? "semaforoVerde":"semaforoRojo";

                        if ( $rs['costos'] == $cc ){
                            $salida.='<tr class="pointer" data-idprod="'.$rs['id_cprod'].'" 
                                                          data-costos="'.$rs['costos'].'"
                                                          data-ncomed="'.$rs['ncodmed'].'">
                                            <td class="textoCentro">'.str_pad($item++,4,0,STR_PAD_LEFT).'</td>
                                            <td class="textoCentro">'.$rs['ccodprod'].'</td>
                                            <td class="pl20px">'.$rs['descripcion'].'</td>
                                            <td class="textoCentro">'.$rs['cabrevia'].'</td>
                                            <td class="textoDerecha '.$estado.'"><div>'.number_format($saldo,2).'</div></td>
                                    </tr>';
                        }
                    }
                }else {
                    $salida = '<tr colspan="8">No hay registros</tr>';
                }

                return $salida;

            } catch (PDOException $th) {
                echo $th->getMessage();
                return false;
            }
        }

        public function listarPedidosAtencion($cc,$pedido){
            try {
                $p = $pedido == "" ? "%" : $pedido;

                $salida = "";
                
                $sql = $this->db->connect()->prepare("SELECT
                                                        p.nrodoc,
                                                        UPPER(p.concepto) AS concepto,
                                                        p.idreg,
                                                        p.estadodoc,
                                                        p.emision,
                                                        p.vence,
                                                        p.idtipomov,
                                                        pr.ccodproy AS destino,
                                                        p.nivelAten,
                                                        CONCAT_WS(' ', aq.apellidos, aq.nombres) AS nombres,
                                                        est.cdescripcion AS estado,
                                                        ate.cdescripcion AS atencion,
                                                        est.cabrevia,
                                                        p.idcostos,
                                                        pr.ccodproy,
                                                        UPPER(pr.cdesproy) AS cdesproy,
                                                        (SELECT COALESCE(SUM(d.cant_atend), 0)
                                                        FROM ibis.tb_pedidodet d
                                                        WHERE d.idpedido = p.idreg) AS atendido
                                                    FROM ibis.tb_pedidocab p
                                                    LEFT JOIN rrhh.tabla_aquarius aq  ON p.idsolicita = aq.internal
                                                    LEFT JOIN ibis.tb_parametros  est ON p.estadodoc  = est.nidreg
                                                    LEFT JOIN ibis.tb_parametros  ate ON p.nivelAten  = ate.nidreg
                                                    LEFT JOIN ibis.tb_proyectos   pr  ON p.idcostos   = pr.nidreg
                                                    WHERE p.estadodoc IN (52, 54, 58, 59, 60, 62, 84, 230)
                                                    AND p.nflgactivo = 1
                                                    AND p.idtipomov  = 37
                                                    AND p.nrodoc  LIKE :pedido
                                                    AND p.idcostos = :cc
                                                    AND EXISTS (
                                                        SELECT 1
                                                        FROM ibis.tb_pedidodet d
                                                        WHERE d.idpedido = p.idreg
                                                            AND d.cant_atend > 0
                                                    )
                                                    ORDER BY p.emision DESC");

                $sql->execute(["pedido"=>$p,"cc"=>$cc]);
                $rowCount = $sql->rowCount();

                if ($rowCount > 0) {
                    while ($rs = $sql->fetch()) {
                        $tipo = $rs['idtipomov'] == 37 ? "B":"S";
                        $salida .='<tr class="pointer" 
                                        data-indice="'.$rs['idreg'].'" 
                                        data-pedido="'.$rs['nrodoc'].'">
                                        <td class="textoCentro"><strong>'.str_pad($rs['nrodoc'],4,0,STR_PAD_LEFT).'</strong></td>
                                        <td class="textoCentro">'.date("d/m/Y", strtotime($rs['emision'])).'</td>
                                        <td class="pl20px"><strong>'.$rs['concepto'].'</strong></td>
                                        <td class="pl20px">'.utf8_decode($rs['destino']).'</td>
                                        <td class="pl20px">'.$rs['nombres'].'</td>
                                    </tr>';
                    }
                }

                return $salida;
            } catch (PDOException $th) {
                echo $th->getMessage();
                return false;
            }
        }

        public function consultarPedidos($indice, $origen = null){
            try {
                $sql = $this->db->connect()->prepare("SELECT
                        pd.iditem,
                        pd.idpedido,
                        pd.idprod,
                        pd.cant_pedida,
                        pd.cant_orden,
                        pd.cant_aprob,
                        IFNULL(pd.cant_atend, 0) AS cant_atend,
                        cp.ccodprod,
                        UPPER(CONCAT_WS(' ', cp.cdesprod, pd.observaciones)) AS cdesprod,
                        um.cabrevia,
                        pc.idreg,
                        pc.idcostos,
                        LPAD(pc.nrodoc, 6, 0) AS nrodoc,
                        IFNULL(SUM(ad.ncanti), 0) AS total_atendido,
                        pd.estadoItem
                    FROM tb_pedidodet pd
                    INNER JOIN cm_producto  cp ON pd.idprod   = cp.id_cprod
                    INNER JOIN tb_unimed    um ON cp.nund     = um.ncodmed
                    INNER JOIN tb_pedidocab pc ON pd.idpedido = pc.idreg
                    LEFT  JOIN alm_transferdet ad ON pd.iditem = ad.iddetped
                    WHERE pd.idpedido    = :indice
                    AND pd.nflgActivo  = 1
                    AND pd.cant_atend  > 0
                    AND pd.estadoItem  IN (54, 230, 52, 84)
                    GROUP BY pd.iditem
                ");
                $sql->execute(['indice' => $indice]);

                return [
                    'success'     => true,
                    'total_items' => $this->cantidadItemsAtencionPedido($indice),
                    'datos'       => $sql->fetchAll(PDO::FETCH_ASSOC)
                ];

            } catch (PDOException $th) {
                return [
                    'success' => false,
                    'message' => 'Error en el listado: ' . $th->getMessage()
                ];
            }
        }

        private function cantidadItemsAtencionPedido($pedido){
            try {
                $sql = $this->db->connect()->prepare("SELECT SUM(tb_pedidodet.cant_aprob) AS total_items
                                                        FROM tb_pedidodet 
                                                        WHERE tb_pedidodet.nflgactivo = 1
                                                        AND tb_pedidodet.idpedido =:pedido");
                                                        
                $sql->execute(["pedido"=>$pedido]);

                $result = $sql->fetchAll();

                return $result[0]['total_items'];
                                                            
            } catch (PDOException $th) {
                echo "Error: ".$th->getMessage();
                return false;
            }
        }

        public function insertarTransferencia($cabecera,$detalles,$pedido,$atendidos){
            try {
                $mensaje = "Error al grabar el registro";
                $sw = false;

                $sql = $this->db->connect()->prepare("INSERT INTO alm_transfercab 
                                                        SET idcc=:corigen,idaprueba=:aprueba,almorigen=:origen,almdestino=:destino,
                                                            ftraslado=:fecha_traslado,ntipmov=:tipo_movimiento,nestado=:estado,
                                                            idcd=:cdestino,movalma=:motivo_transferencia,cusuario=:usuario_genera");
                
                $sql->execute([
                    "corigen"=>$cabecera['codigo_costos_origen'],
                    "cdestino"=>$cabecera['codigo_costos_destino'],
                    "aprueba"=>$cabecera['codigo_aprueba'],
                    "origen"=>$cabecera['codigo_almacen_origen'],
                    "destino"=>$cabecera['codigo_almacen_destino'],
                    "fecha_traslado"=>$cabecera['fecha'],
                    "tipo_movimiento"=>$cabecera['codigo_movimiento'],
                    "usuario_genera"=>$cabecera['usuario_genera'],
                    "motivo_transferencia"=>$cabecera['motivo_transferencia'],
                    "estado"=>1,
                ]);

                $rowCount = $sql->rowCount();

                if ($rowCount > 0) {
                    $mensaje = "Registro insertado";
                    $sw = true;

                    $indice = $this->lastInsertId("SELECT MAX(idreg) AS id FROM alm_transfercab");
                    
                    $this->insertarDetalles($indice,$detalles);

                    $estado = $atendidos == $cabecera['total_items'] ? 52:54;

                    $this->actualizarCabeceraPedido($pedido,$estado);
                }

                return array("mensaje"=>$mensaje,
                             "estado"=>$sw,
                             "documento"=>str_pad($indice,4,0,STR_PAD_LEFT),
                             "indice"=>$indice);
                
            } catch (PDOException $th) {
                echo $th->getMessage();
                return false;
            }
        }

        private function insertarDetalles($indice,$detalles){
            $datos = json_decode($detalles);
            $nreg = count($datos);

            for ($i=0; $i < $nreg; $i++) { 
               try {

                    $sql = $this->db->connect()->prepare("INSERT INTO alm_transferdet 
                                                                SET idtransfer=:transferencia,iddetped=:iditem,
                                                                    idcprod=:producto,ncanti=:cantidad,nflgactivo=:activo,
                                                                    nEstadoReg=:estado,cobserva=:observa,
                                                                    idPedido=:pedido,idcostos=:costos,
                                                                    fvence=:vence,ccondicion=:condicion");
                    
                    $sql->execute(["transferencia"=>$indice,
                        "iditem"    =>$datos[$i]->iditem,
                        "producto"  =>$datos[$i]->idprod,
                        "cantidad"  =>$datos[$i]->cantidad,
                        "activo"    =>1,
                        "estado"    =>52,
                        "observa"   =>$datos[$i]->obser,
                        "pedido"    =>$datos[$i]->pedido,
                        "costos"    =>$datos[$i]->costos,
                        "vence"     =>$datos[$i]->vence,
                        "condicion" =>$datos[$i]->condicion]);

                    if ( $datos[$i]->cantidad != 0 ){
                        $this->actualizarDetallesPedido($datos[$i]->iditem,$datos[$i]->cantidad,$datos[$i]->aprobado,$datos[$i]->atendido);
                    }
                } catch (PDOException $th) {
                    echo $th->getMessage();
                    return false;
                }
            }
        }

        private function actualizarDetallesPedido($item,$cantidad,$aprobado,$atendido){
            try {
                $total_atendido_almacenes = $cantidad + $atendido;
                $estado = 52;

                $sql = $this->db->connect()->prepare("UPDATE tb_pedidodet 
                                                        SET tb_pedidodet.estadoItem = :estado,
                                                            tb_pedidodet.cant_atend = :cantidad
                                                        WHERE tb_pedidodet.iditem =:item");
                $sql->execute(["item"=>$item,
                                "cantidad"=>$cantidad,
                                "estado"=>$estado]);

            } catch (PDOException $th) {
                echo $th->getMessage();
                return false;
            }
        }

        private function verificarAtendidos($pedido){
            try {
                $sql = $this->db->connect()->prepare("SELECT
                                                            COUNT( tb_pedidodet.estadoItem ) AS pendientes 
                                                        FROM
                                                            tb_pedidodet 
                                                        WHERE
                                                            tb_pedidodet.estadoItem = 54 
                                                            AND tb_pedidodet.idpedido =:pedido");
                $sql->execute(["pedido"=>$pedido]);
                $result = $sql->fetchAll();

                return $result[0]['pendientes'];
            } catch (PDOException $th) {
                echo $th->getMessage();
                return false;
            }
        }

        private function actualizarCabeceraPedido($pedido,$estado){
            try {
                $sql = $this->db->connect()->prepare("UPDATE tb_pedidocab 
                                                        SET tb_pedidocab.estadodoc = :estado
                                                        WHERE tb_pedidocab.idreg=:pedido");

                $sql->execute(["pedido"=>$pedido,"estado"=>$estado]);

            } catch (PDOException $th) {
                echo $th->getMessage();
                return false;
            }
        }

        public function grabarGuiaTransferencia($cabeceraGuia,$nota,$operacion){
            try {
                if ($operacion == "n") {

                    $guiaAutomatica = $this->numeroGuia();

                    $sql = $this->db->connect()->prepare("INSERT INTO lg_guias SET id_regalm=:nota,cnumguia=:guia,corigen=:origen,
                                                                                        cdirorigen=:direccion_origen,cdestino=:destino,
                                                                                        cdirdest=:direccion_destino,centi=:entidad,centidir=:direccion_entidad,
                                                                                        centiruc=:ruc_entidad,ctraslado=:traslado,cenvio=:envio,
                                                                                        cautoriza=:autoriza,cdestinatario=:destinatario,cobserva=:observaciones,
                                                                                        cnombre=:nombres,cmarca=:marca,clicencia=:licencia,cplaca=:placa,
                                                                                        ftraslado=:fecha_traslado,fguia=:fecha_guia,cmotivo=:motivo,
                                                                                        cserie=:serie");

                    $sql->execute([ "nota"=>$nota,
                                        "guia"=>$guiaAutomatica,
                                        "origen"=>$cabeceraGuia['almacen_origen'],
                                        "direccion_origen"=>$cabeceraGuia['almacen_origen_direccion'],
                                        "destino"=>$cabeceraGuia['almacen_destino'],
                                        "direccion_destino"=>$cabeceraGuia['almacen_destino_direccion'],
                                        "entidad"=>$cabeceraGuia['empresa_transporte_razon'],
                                        "direccion_entidad"=>$cabeceraGuia['direccion_proveedor'],
                                        "ruc_entidad"=>$cabeceraGuia['ruc_proveedor'],
                                        "traslado"=>$cabeceraGuia['modalidad_traslado'],
                                        "envio"=>$cabeceraGuia['tipo_envio'],
                                        "autoriza"=>$cabeceraGuia['autoriza'],
                                        "destinatario"=>$cabeceraGuia['destinatario'],
                                        "observaciones"=>$cabeceraGuia['observaciones'],
                                        "nombres"=>$cabeceraGuia['nombre_conductor'],
                                        "marca"=>$cabeceraGuia['marca'],
                                        "licencia"=>$cabeceraGuia['licencia_conducir'],
                                        "placa"=>$cabeceraGuia['placa'],
                                        "fecha_traslado"=>$cabeceraGuia['ftraslado'],
                                        "fecha_guia"=>$cabeceraGuia['fgemision'],
                                        "motivo"=>$cabeceraGuia['motivo_guia'],
                                        "serie"=>"F001"]);
                        
                        $rowCount = $sql->rowcount();

                        if ($rowCount > 0) {
                            $mensaje = "Registro grabado";
                            $this->actualizarGuiaEnNota($cabeceraGuia,$nota,$guiaAutomatica);
                        }else {
                            $mensaje = "No se actualizo el registro";
                        }
                }else {
                    $guiaAutomatica = $cabeceraGuia['numero_guia'];

                    $sql = $this->db->connect()->prepare("UPDATE lg_guias SET corigen=:origen,
                                                                              cdirorigen=:direccion_origen,cdestino=:destino,
                                                                              cdirdest=:direccion_destino,centi=:entidad,centidir=:direccion_entidad,
                                                                              centiruc=:ruc_entidad,ctraslado=:traslado,cenvio=:envio,
                                                                              cautoriza=:autoriza,cdestinatario=:destinatario,cobserva=:observaciones,
                                                                              cnombre=:nombres,cmarca=:marca,clicencia=:licencia,cplaca=:placa,
                                                                              ftraslado=:fecha_traslado,fguia=:fecha_guia
                                                            WHERE cnumguia=:guia
                                                            LIMIT 1");

                    $sql->execute([ "origen"=>$cabeceraGuia['almacen_origen'],
                                    "direccion_origen"=>$cabeceraGuia['almacen_origen_direccion'],
                                    "destino"=>$cabeceraGuia['almacen_destino'],
                                    "direccion_destino"=>$cabeceraGuia['almacen_destino_direccion'],
                                    "entidad"=>$cabeceraGuia['empresa_transporte_razon'],
                                    "direccion_entidad"=>$cabeceraGuia['direccion_proveedor'],
                                    "ruc_entidad"=>$cabeceraGuia['ruc_proveedor'],
                                    "traslado"=>$cabeceraGuia['modalidad_traslado'],
                                    "envio"=>$cabeceraGuia['tipo_envio'],
                                    "autoriza"=>$cabeceraGuia['autoriza'],
                                    "destinatario"=>$cabeceraGuia['destinatario'],
                                    "observaciones"=>$cabeceraGuia['observaciones'],
                                    "nombres"=>$cabeceraGuia['nombre_conductor'],
                                    "marca"=>$cabeceraGuia['marca'],
                                    "licencia"=>$cabeceraGuia['licencia_conducir'],
                                    "placa"=>$cabeceraGuia['placa'],
                                    "fecha_traslado"=>$cabeceraGuia['ftraslado'],
                                    "fecha_guia"=>$cabeceraGuia['fgemision'],
                                    "guia"=>$guiaAutomatica,]);

                    $rowCount = $sql->rowcount();
    
                    if ($rowCount > 0) {
                        $mensaje = "Registro modificado";
                        $this->actualizarGuiaEnNota($cabeceraGuia,$nota,$guiaAutomatica);
                    }else {
                        $mensaje = "No se modifico la guia";
                    }  
                }

                return array("mensaje"=>$mensaje,"guia"=>$guiaAutomatica);              
                
            } catch (PDOException $th) {
                echo "Error: " . $th->getMessage();
                return false;
            }
        }

        private function verificarGuiaTrans($nota,$guia){
            $sql = $this->db->connect()->prepare("SELECT COUNT(alm_transfercab.idreg) AS existe 
                                                    FROM alm_transfercab 
                                                    WHERE alm_transfercab.idreg=:nota 
                                                    AND alm_transfercab.cnumguia=:guia");
            $sql->execute(["nota"=>$nota,"guia"=>$guia]);
            $result = $sql->fetchAll();

            return $result['0']['existe'];
        }

        private function actualizarGuiaEnNota($cabecera,$nota,$guia){
            try {
                $sql = $this->db->connect()->prepare("UPDATE alm_transfercab 
                                                        SET ffreg=:envio,
                                                        cnumguia=:guia
                                                        WHERE idreg =:nota");
                
                $sql->execute(["envio"=>$cabecera['ftraslado'],
                                "guia"=>$guia,
                                "nota"=>$nota]);
            } catch (PDOException $th) {
                echo "Error: " . $th->getMessage();
                return false;
            }
        }
    
        public function generarVistaPreviaGuiaNota($cabecera,$detalles,$proyecto){
            try {
                require_once("public/formatos/guiaremision.php");
                
                $archivo = "public/documentos/guias_remision/".$cabecera['numero_guia'].".pdf";
                $datos = json_decode($detalles);
                $nreg = count($datos);
                $fecha_emision = date("d/m/Y", strtotime($cabecera['fgemision']));
                $fecha_traslado = date("d/m/Y", strtotime($cabecera['ftraslado']));
                $anio = explode('-',$cabecera['fgemision']);

                if ($cabecera['ftraslado'] !== "")
                    $fecha_traslado = date("d/m/Y", strtotime($cabecera['ftraslado']));
                else 
                    $fecha_traslado = "";

                $pdf = new PDF($cabecera['numero_guia'],
                                $fecha_emision,
                                $cabecera['destinatario_ruc'],
                                $cabecera['destinatario_razon'],
                                $cabecera['destinatario_direccion'],
                                $cabecera['empresa_transporte_razon'],
                                $cabecera['ruc_proveedor'],
                                $cabecera['direccion_proveedor'],
                                $cabecera['almacen_origen_direccion'],
                                null,
                                null,
                                null,
                                $fecha_traslado,
                                $cabecera['modalidad_traslado'],
                                $cabecera['almacen_destino_direccion'],
                                null,
                                null,
                                null,
                                $cabecera['marca'],
                                $cabecera['placa'],
                                $cabecera['nombre_conductor'],
                                $cabecera['licencia_conducir'],
                                $cabecera['tipo_envio'],
                                '',
                                $proyecto,
                                $anio[0],
                                $cabecera["observaciones"],
                                $cabecera["destinatario"],
                                $cabecera["tipo_documento"],
                                '',
                                '');
                $pdf->AliasNbPages();
                $pdf->AddPage();
                $pdf->SetWidths(array(10,15,15,147));
                $pdf->SetFillColor(255,255,255);
                $pdf->SetTextColor(0,0,0);
                
                $pdf->SetFont('Arial','',6);
                $lc = 0;
                $rc = 0;
                $item = 1;

                //aca podria sumar la orden

                for($i=1;$i<=$nreg;$i++){

                    $cantidad = floatval($datos[$rc]->cantidad);

                    
                    $pdf->SetX(13);

                    $pdf->SetAligns(array("R","R","C","L"));
                    if ($cantidad > 0){
                         $pdf->Row(array(str_pad($item++,3,"0",STR_PAD_LEFT),
                                        $cantidad,
                                        $datos[$rc]->unidad,
                                        utf8_decode($datos[$rc]->codigo .' '. $datos[$rc]->descprod  .' P : '.$datos[$rc]->nropedido.' '.$datos[$rc]->observaciones)));
                    }
                   
                    $lc++;
                    $rc++;

                    if ($lc >= 16) {
                        $pdf->AddPage();
                        $lc = 0;
                    }
                }

                $pdf->Ln(1);
                $pdf->SetX(13);
                $pdf->Ln(2);
                $pdf->SetX(13);
                $pdf->Output($archivo,'F');
                    
                return array("archivo"=>$archivo);

            } catch (PDOException $th) {
                echo "Error: ".$th->getMessage();
                return false;
            }
        }

        public function imprimirFormatoGuiaTransf($cabecera,$detalles,$proyecto,$nota,$operacion){
            try {
                require_once("public/formatos/grpreimpreso.php");
                
                $archivo = "public/documentos/temp/".uniqid().".pdf";
                $datos = json_decode($detalles);
                $nreg = count($datos);
                
                $fecha_emision = date("d/m/Y", strtotime($cabecera['fgemision']));

                if ($cabecera['ftraslado'] !== "")
                    $fecha_traslado = date("d/m/Y", strtotime($cabecera['ftraslado']));
                else 
                    $fecha_traslado = "";

                $anio = explode('-',$cabecera['fgemision']);

                
                $pdf = new PDF($cabecera['numero_guia'],
                                $fecha_emision,
                                $cabecera['destinatario_ruc'],
                                $cabecera['destinatario_razon'],
                                $cabecera['destinatario_direccion'],
                                $cabecera['empresa_transporte_razon'],
                                $cabecera['ruc_proveedor'],
                                $cabecera['direccion_proveedor'],
                                $cabecera['almacen_origen_direccion'],
                                null,
                                null,
                                null,
                                $fecha_traslado,
                                $cabecera['modalidad_traslado'],
                                $cabecera['almacen_destino_direccion'],
                                null,
                                null,
                                null,
                                $cabecera['marca'],
                                $cabecera['placa'],
                                $cabecera['nombre_conductor'],
                                $cabecera['licencia_conducir'],
                                $cabecera['tipo_envio'],
                                null,
                                $proyecto,
                                $anio[0],
                                $cabecera["observaciones"],
                                $cabecera["destinatario"],
                                'A4');
                $pdf->AliasNbPages();
                $pdf->AddPage();
                $pdf->SetWidths(array(10,15,15,147));
                $pdf->SetFillColor(255,255,255);
                $pdf->SetTextColor(0,0,0);
                
                $pdf->SetFont('Arial','',9);
                $lc = 0;
                $rc = 0;

                for($i=1;$i<=$nreg;$i++){

                    $pdf->SetX(3);
                    $pdf->SetCellHeight(3);
                    //$pdf->SetFont('Arial','',3);

                    if( $datos[$rc]->cantidad > 0) {
                        $pdf->SetAligns(array("R","R","C","L"));
                        $pdf->Row(array(str_pad($i,3,"0",STR_PAD_LEFT),
                                    $datos[$rc]->cantidad,
                                    $datos[$rc]->unidad,
                                    utf8_decode($datos[$rc]->codigo .' '. $datos[$rc]->descripcion  .' P : '.$datos[$rc]->nropedido.' '.$datos[$rc]->observaciones)));
                        $lc++;
                        $rc++;

                        if ($lc == 24) {
                            $pdf->AddPage();
                            $lc = 0;
                        }
                    }
                }

                $pdf->Ln(1);
                    
                    $pdf->Output($archivo,'F');
                    
                    return array("archivo"=>$archivo);

            } catch (PDOException $th) {
                echo "Error: ".$th->getMessage();
                return false;
            }
        }

        public function listarPedidos(){
            try {
                $salida = "";
                $sql = $this->db->connect()->prepare("SELECT
                                                        ibis.tb_costusu.id_cuser,
                                                        ibis.tb_costusu.ncodproy,
                                                        ibis.tb_pedidocab.nrodoc,
                                                        UPPER( ibis.tb_pedidocab.concepto ) AS concepto,
                                                        ibis.tb_pedidocab.idreg,
                                                        ibis.tb_pedidocab.estadodoc,
                                                        ibis.tb_pedidocab.emision,
                                                        ibis.tb_pedidocab.vence,
                                                        ibis.tb_pedidocab.idtipomov,
                                                        UPPER(
                                                        CONCAT_WS( ' ', ibis.tb_proyectos.ccodproy, ibis.tb_proyectos.cdesproy )) AS costos,
                                                        ibis.tb_pedidocab.nivelAten,
                                                        CONCAT_WS(' ',rrhh.tabla_aquarius.apellidos,rrhh.tabla_aquarius.nombres) AS nombres,
                                                        estados.cdescripcion AS estado,
                                                        atencion.cdescripcion AS atencion,
                                                        estados.cabrevia 
                                                    FROM
                                                        ibis.tb_costusu
                                                        INNER JOIN ibis.tb_pedidocab ON tb_costusu.ncodproy = tb_pedidocab.idcostos
                                                        INNER JOIN ibis.tb_proyectos ON tb_costusu.ncodproy = tb_proyectos.nidreg
                                                        INNER JOIN rrhh.tabla_aquarius ON ibis.tb_pedidocab.idsolicita = rrhh.tabla_aquarius.internal
                                                        INNER JOIN ibis.tb_parametros AS estados ON ibis.tb_pedidocab.estadodoc = estados.nidreg
                                                        INNER JOIN ibis.tb_parametros AS atencion ON ibis.tb_pedidocab.nivelAten = atencion.nidreg 
                                                    WHERE
                                                        tb_costusu.id_cuser = :user 
                                                        AND (tb_pedidocab.estadodoc = 54 OR tb_pedidocab.estadodoc = 51) 
                                                        AND tb_pedidocab.idtipomov = 37
                                                        AND tb_costusu.nflgactivo = 1
                                                    ORDER BY tb_pedidocab.emision DESC");
                $sql->execute(["user"=>$_SESSION['iduser']]);
                $rowCount = $sql->rowCount();

                if ($rowCount > 0) {
                    while ($rs = $sql->fetch()) {
                        $tipo = $rs['idtipomov'] == 37 ? "B":"S";
                        $salida .='<tr class="pointer" data-indice="'.$rs['idreg'].'">
                                        <td class="textoCentro">'.str_pad($rs['nrodoc'],6,0,STR_PAD_LEFT).'</td>
                                        <td class="textoCentro">'.date("d/m/Y", strtotime($rs['emision'])).'</td>
                                        <td class="textoCentro">'.$tipo.'</td>
                                        <td class="pl20px">'.$rs['concepto'].'</td>
                                        <td class="pl20px">'.$rs['costos'].'</td>
                                        <td class="pl20px">'.$rs['nombres'].'</td>
                                        <td class="textoCentro '.$rs['cabrevia'].'">'.$rs['estado'].'</td>
                                        <td class="textoCentro '.strtolower($rs['atencion']).'">'.$rs['atencion'].'</td>
                                        <td class="textoCentro"><a href="'.$rs['idreg'].'"><i class="fa fa-trash-alt"></i></a></td>
                                    </tr>';
                    }
                }

                return $salida;
            } catch (PDOException $th) {
                echo $th->getMessage();
                return false;
            }
        }

        public function generarVariosArchivos($id, $guia){
            require_once "public/fpdf/fpdf.php";
            require_once "public/fpdi/src/autoload.php";

            $datos = $this->consultarTransferencia($id, $guia);

            if (empty($datos['cabecera']) || empty($datos['detalles']['datos'])) {
                throw new \RuntimeException("No hay datos para la transferencia id=$id guia=$guia");
            }

            $cabecera = $datos['cabecera'][0];
            $detalles = $datos['detalles']['datos'];
            $idreg    = $cabecera['idreg'];

            // Las 4 copias que debe generar el sistema
            $copias = [
                1 => 'Cargo Almacén',
                2 => 'Cargo Logística SPC',
                3 => 'Cargo Logística PPC/ Seguridad de vigilancia',
                4 => 'Usuario',
            ];

            $pdf         = new Fpdi();
            $temporales  = [];

            try {
                foreach ($copias as $nro => $cargo) {
                    $nombreTemp = "{$idreg}_{$nro}.pdf";

                    $resultado = $this->generarPdfTransferencia(
                        $cabecera,
                        $detalles,
                        $nombreTemp,
                        $cargo          // <- el cargo de esta copia
                    );

                    $rutaTemp = is_array($resultado) ? $resultado['archivo'] : $resultado;

                    if (!$rutaTemp || !is_file($rutaTemp)) {
                        throw new \RuntimeException("No se generó el PDF de la copia '$cargo'");
                    }

                    $temporales[] = $rutaTemp;

                    // Concatenar esta copia al PDF final
                    $pageCount = $pdf->setSourceFile($rutaTemp);
                    for ($pageNo = 1; $pageNo <= $pageCount; $pageNo++) {
                        $templateId = $pdf->importPage($pageNo);
                        $size       = $pdf->getTemplateSize($templateId);
                        $pdf->AddPage($size['orientation'], $size);
                        $pdf->useTemplate($templateId);
                    }
                }

                $filename = "public/documentos/notas_transferencia/emitidas/{$idreg}.pdf";
                $pdf->Output($filename, 'F');

                return $filename;

            } finally {
                foreach ($temporales as $tmp) {
                    if (is_file($tmp)) {
                        @unlink($tmp);
                    }
                }
            }
        }

        public function generarPdfTransferencia($cabecera, $detalles, $archivo, $tipo){
            require_once "public/formatos/transferencia.php";

            try {
                $filename = "public/documentos/temp/" . $archivo;
                if (!is_dir(dirname($filename))) {
                    mkdir(dirname($filename), 0775, true);
                }

                $usuario = strtoupper($_SESSION['user']) ?? '';

                $pdf = new PDF(
                    $cabecera['idreg'],
                    $cabecera['costo_origen'],
                    $cabecera['costo_destino'],
                    $usuario,
                    $cabecera['tipo'],
                    $usuario,
                    $tipo
                );

                $pdf->AliasNbPages();
                $pdf->AddPage('P', 'A5');
                $pdf->SetFont('Arial', '', 5);

                // --- Geometría real del formato transferencia.php ---
                $ALTO_FILA  = 13;
                $Y_INICIO   = 44;   // tras Header() (cabecera de tabla termina en 44)
                $Y_LIMITE   = 184;  // 210 - ~26 del Footer
                $FILAS_POR_HOJA = (int) floor(($Y_LIMITE - $Y_INICIO) / $ALTO_FILA); // = 10

                $filas_en_hoja = 0;
                $item = 1;

                foreach ($detalles as $detalle) {
                    if (($detalle['ncanti'] ?? 0) <= 0) continue;

                    // Si ya no cabe otra fila, rellenar la hoja actual y saltar
                    if ($filas_en_hoja >= $FILAS_POR_HOJA) {
                        $this->rellenarHasta($pdf, $filas_en_hoja, $FILAS_POR_HOJA, $ALTO_FILA);
                        $pdf->AddPage('P', 'A5');
                        $pdf->SetFont('Arial', '', 5);
                        $filas_en_hoja = 0;
                    }

                    $pdf->SetX(4);
                    $pdf->Cell(10, $ALTO_FILA, str_pad($item++, 3, '0', STR_PAD_LEFT), 'BL', 0, 'R');
                    $pdf->Cell(20, $ALTO_FILA, $detalle['ccodprod'], 'BLR', 0, 'C');

                    $y = $pdf->GetY();
                    $pdf->SetXY(35, $y + 1);
                    $pdf->Multicell(88, 2, utf8_decode($detalle['producto']) . " P:" . $detalle['pedido'], 0, 'L');
                    $pdf->Line(34, $y + $ALTO_FILA, 122, $y + $ALTO_FILA);

                    $pdf->SetXY(122, $y);
                    $pdf->Cell(10, $ALTO_FILA, $detalle['cabrevia'], 'BL', 0, 'C');
                    $pdf->Cell(13, $ALTO_FILA, $detalle['ncanti'], 'BRL', 1, 'R');

                    $filas_en_hoja++;
                }

                // Relleno SOLO en la última hoja (para no dejar huecos visuales)
                $this->rellenarHasta($pdf, $filas_en_hoja, $FILAS_POR_HOJA, $ALTO_FILA);

                $pdf->Output($filename, 'F');
                return ['archivo' => $filename];

            } catch (\Throwable $th) {
                error_log("Error generarPdfTransferencia [$archivo]: " . $th->getMessage());
                return false;
            }
        }

        private function rellenarHasta(PDF $pdf, int $ocupadas, int $total, int $alto): void  {
            for ($i = $ocupadas; $i < $total; $i++) {
                $pdf->SetX(4);
                $pdf->Cell(10, $alto, '', 'BL', 0, 'R');
                $pdf->Cell(20, $alto, '', 'BLR', 0, 'C');
                $y = $pdf->GetY();
                $pdf->SetXY(35, $y + 1);
                $pdf->Multicell(88, 2, '', 0, 'L');
                $pdf->Line(34, $y + $alto, 122, $y + $alto);
                $pdf->SetXY(122, $y);
                $pdf->Cell(10, $alto, '', 'BL', 0, 'C');
                $pdf->Cell(13, $alto, '', 1, 1, 'R');
            }
        }

        public function actualizarTransferencia($transferencia, $cGuia){
            try {
                if (empty($transferencia) || empty($cGuia)) {
                    return ["ok" => false, "mensaje" => "Parámetros incompletos"];
                }

                $sql = $this->db->connect()->prepare(
                    "UPDATE alm_transfercab 
                    SET cnumguia = :guia 
                    WHERE idreg = :id_transferencia"
                );
                $sql->execute([
                    'id_transferencia' => $transferencia,
                    'guia'             => $cGuia
                ]);

                // rowCount() puede ser 0 si el valor ya era el mismo; no lo trates como error
                return ["ok" => true, "mensaje" => "Transferencia actualizada", "afectadas" => $sql->rowCount()];

            } catch (Throwable $e) {
                error_log("Error al actualizar el registro: " . $e->getMessage());
                return ["ok" => false, "mensaje" => "Error al actualizar"];
            }
        }

        public function anularRegistro($indice){
            try {
                $sql = $this->db->connect()->prepare(
                    "UPDATE alm_transfercab 
                    SET nflgactivo = 0
                    WHERE idreg = :id_transferencia"
                );
                $sql->execute([
                    'id_transferencia' => $indice,
                ]);

                $this->anularDetallesTransferencia($indice);

                // rowCount() puede ser 0 si el valor ya era el mismo; no lo trates como error
                return ["ok" => true, "mensaje" => "Transferencia anulada", "afectadas" => $sql->rowCount()];
            } catch (Throwable $e) {
                error_log("Error al actualizar el registro: " . $e->getMessage());
                return ["ok" => false, "mensaje" => "Error al actualizar"];
            }
        }

        private function anularDetallesTransferencia($id){
            try {
                $sql = $this->db->connect()->prepare(
                    "UPDATE alm_transferdet 
                    SET nflgactivo = 0
                    WHERE idtransfer = :id_transferencia"
                );
                $sql->execute([
                    'id_transferencia' => $indice,
                ]);

                // rowCount() puede ser 0 si el valor ya era el mismo; no lo trates como error
                return ["ok" => true, "mensaje" => "Transferencia anulada", "afectadas" => $sql->rowCount()];
            } catch (Throwable $e) {
                error_log("Error al actualizar el registro: " . $e->getMessage());
                return ["ok" => false, "mensaje" => "Error al actualizar"];
            }
        }
    }
?>