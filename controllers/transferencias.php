<?php
    class Transferencias extends Controller{
        function __construct()
        {
            parent::__construct();
        }

        function render(){
            $this->view->listaCostosSelect  = $this->model->costosPorUsuarioSelect($_SESSION['iduser']);
            $this->view->listaAprueba       = $this->model->apruebaRecepción();
            $this->view->listaAlmacen       = $this->model->listarAlmacenGuia();
            $this->view->listaMovimiento    = $this->model->listarParametros(12);
            $this->view->listaModalidad     = $this->model->listarParametros(14);
            $this->view->listaPersonal      = $this->model->listarPersonalRol(4);
            $this->view->listaEnvio         = $this->model->listarParametros('08');
            //$this->view->listaAtencion      = $this->model->listarPedidosAtendidos();
            $this->view->listaEntidad       = $this->model->listarEntidades();
            //$this->view->listaPedidos       = $this->model->listarPedidos();
            $this->view->listaCriteriosAlmacen = $this->model->listarParametros(22);
            $this->view->listaCostos        = $this->model->costosPorUsuario($_SESSION['iduser']);

            $this->view->render('transferencias/index');
        }

        function existencias(){
            echo $this->model->consultarStocks($_POST['cc'],$_POST['codigo'],$_POST['descripcion']);
        }

        function pedidos(){
            echo $this->model->listarPedidosAtencion($_POST['cc'],$_POST['pedido']);
        }

        function items(){
            echo json_encode($this->model->consultarPedidos($_POST['indice'],$_POST['origen']));
        }

        function registro() {
            echo json_encode($this->model->insertarTransferencia($_POST['cabecera'],
                                                    $_POST['detalles'],
                                                    $_POST['idpedido'],
                                                    $_POST['atendidos'],
                                                    $_POST['estado']));
        }

        function consultID(){
            echo json_encode($this->model->consultarTransferencia($_POST['id'],$_POST['guia']));
        }

        function grabaGuia(){
            echo json_encode($this->model->grabarGuiaTransferencia($_POST['cabecera'],
                                                    $_POST['nota'],
                                                    $_POST['operacion']));
        }

        function vistaPreviaGuiaRemisioNotas(){
            echo json_encode($this->model->generarVistaPreviaGuiaNota($_POST['cabecera'],$_POST['detalles'],$_POST['proyecto']));
        }

        function preImpresoGuiasTransf(){
            echo json_encode($this->model->imprimirFormatoGuiaTransf($_POST['cabecera'],$_POST['detalles'],$_POST['proyecto'],$_POST['nota'],$_POST['operacion']));
        }

        function consultaId(){
            echo json_encode($this->model->consultarReqId($_POST['id'],51,54,49,null));
        }

        function variosPdfs(){
            echo $this->model->generarVariosArchivos($_POST['id'],$_POST['guia']);
        }

        function listaTransferencias(){
            echo json_encode($this->model->listarTransferencias($_POST));
        }

        function guiaRemision() {
            try {
                // 1. Leer el JSON que envía el front
                $raw  = file_get_contents('php://input');
                $data = json_decode($raw, true);

                if (!$data) {
                    echo json_encode(['success' => false, 'error' => 'JSON inválido']);
                    return;
                }

                // 2. Pasar los datos al modelo
                $resultado = $this->model->emitirGuia($data);

                // 3. Devolver la respuesta al front
                echo json_encode($resultado);
            } catch (Exception $e) {
                http_response_code(500);
                echo json_encode(['success' => false, 'error' => $e->getMessage()]);
            }
        }

        function actualizaTransferencia(){
            $transferencia = $_POST['transferencia'] ?? null;
            $guia          = $_POST['guia'] ?? null;
            $res = $this->model->actualizarTransferencia($transferencia, $guia);
            echo json_encode($res);
        }

        function anulaRegistro(){
            echo json_encode($this->model->anularRegistro($_POST['indice']));
        }
    }
?>