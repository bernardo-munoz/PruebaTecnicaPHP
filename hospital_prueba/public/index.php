<?php
// public/index.php
declare(strict_types=1);

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require_once __DIR__ . '/../app/Controllers/CuentaController.php';
require_once __DIR__ . '/../app/Controllers/CuentaDetalleController.php';

$route  = $_GET['route']  ?? 'cuentas';
$action = $_GET['action'] ?? 'index';
$method = $_SERVER['REQUEST_METHOD'];

$cuentaController  = new CuentaController();
$detalleController = new CuentaDetalleController();

switch ($route) {

    case 'cuentas':

        if ($action === 'index') {
            $cuentaController->index();
            return;
        }

        elseif ($action === 'create') {
            if ($method === 'POST') {
                $cuentaController->create($_POST);
            } else {
                $cuentaController->create([]);
            }
            return;
        }

        elseif ($action === 'edit') {
            if (isset($_GET['id'])) {
                if ($method === 'POST') {
                    $cuentaController->edit($_GET, $_POST);
                } else {
                    $cuentaController->edit($_GET, []);
                }
            } else {
                echo "Falta parámetro ID";
            }
            return;
        }

        elseif ($action === 'delete') {
            $cuentaController->delete($_GET);
            return;
        }

        elseif ($action === 'show') {
            $cuentaController->show($_GET);
            return;
        }

        break;



    case 'cuentas_detalle':

    if ($action === 'index') {
        $detalleController->index($_GET);
        return;
    }

    elseif ($action === 'create') {
        $detalleController->create($_GET);
        return;
    }

    elseif ($action === 'store') {
        if ($method === 'POST') {
            $detalleController->store($_POST);
        }
        return;
    }

    elseif ($action === 'edit') {
        $detalleController->edit($_GET);
        return;
    }

    elseif ($action === 'update') {
        if ($method === 'POST') {
            $detalleController->update($_POST);
        }
        return;
    }

    elseif ($action === 'delete') {
        $detalleController->delete($_GET);
        return;
    }

    break;


    default:
        echo "Ruta no encontrada";
        break;
}
