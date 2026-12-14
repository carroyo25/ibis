<?php
    class Registros extends Controller{
        function __construct()
        {
            parent::__construct();
        }

        function render(){
            $this->view->listaCostosSelect = $this->model->costosPorUsuarioSelect($_SESSION['iduser']);
            $this->view->listaRecepciona = $this->model->listarPersonalRol(4);
            //$this->view->listaIngresos = $this->model->listarIngresos("");
            $this->view->listaCostos = $this->model->costosPorUsuario($_SESSION['iduser']);
            $this->view->registros = $this->model->numeroRegistros();
            $this->view->render('registros/index');
        }

        function consultaID(){
            if ($_POST['tipo'] == 'S')
                echo json_encode($this->model->importarDespachoSalidas($_POST['indice']));
            else if ($_POST['tipo'] == 'M')
                echo json_encode($this->model->importarDespachoMadres($_POST['indice']));
        }
        
        function nuevoRegistro(){
            echo json_encode($this->model->grabarRegistros($_POST['cabecera'],
                                                            $_POST['detalles'],
                                                            $_POST['tipo']));
        }

        function actualizarRegistros(){
            echo json_encode($this->model->listarIngresos($_POST));
        }

        function despachos() {
            echo json_encode($this->model->listarDespachos($_POST['guia']));
        }

        function registroID(){
            echo json_encode($this->model->consultarID($_POST['id']));
        }

        function transferencias() {
            echo json_encode($this->model->listarTransferencias($_POST['nt']));
        }

        function transferenciasId() {
            echo json_encode($this->model->consultarTransferenciaID($_POST['id']));
        }

        function buscaGuia(){
            echo json_encode($this->model->buscarGuiaTotal($_POST['guia']));
        }

        function buscaGuiaIngresada(){
            echo json_encode($this->model->buscarIngresadas($_POST['guia']));
        }

        function anula(){
            echo json_encode($this->model->anularIngreso($_POST['id']));
        }

        function listaAdjuntos(){
            echo json_encode($this->model->verDocumentosAdjuntos($_POST['codigo'],$_POST['modulo']));
        }

        function subeArchivos(){
            try {
                error_log("=== CONFIGURACIÓN PHP ===");
                error_log("upload_max_filesize: " . ini_get('upload_max_filesize'));
                error_log("post_max_size: " . ini_get('post_max_size'));
                error_log("max_file_uploads: " . ini_get('max_file_uploads'));
    
                // Verificar que lleguen archivos
                if (empty($_FILES)) {
                    echo json_encode([
                        'success' => false,
                        'mensaje' => 'No se recibieron archivos',
                        'debug' => $_FILES,
                        'php_config' => [
                            'upload_max_filesize' => ini_get('upload_max_filesize'),
                            'post_max_size' => ini_get('post_max_size')
                        ]
                    ]);
                    return;
                }

                // Verificar si existe 'file' en $_FILES
                if (!isset($_FILES['file'])) {
                    echo json_encode([
                        'success' => false,
                        'mensaje' => 'No se encontró el campo "file" en FILES',
                        'debug' => $_FILES
                    ]);
                    return;
                }

                $codigo = $_POST['codigo'] ?? null;
                
                if (!$codigo) {
                    echo json_encode([
                        'success' => false,
                        'mensaje' => 'Código de documento no proporcionado'
                    ]);
                    return;
                }
                
                $resultado = $this->model->subirArchivos($codigo, $_FILES, $_POST['modulo'], $_POST['ruta']);
                echo json_encode($resultado);
                
            } catch (Exception $e) {
                echo json_encode([
                    'success' => false,
                    'mensaje' => $e->getMessage()
                ]);
            }
        }

        function agregaFila(){
            echo json_encode($this->model->agregarFila($_POST['indice']));
        }
    }
?>