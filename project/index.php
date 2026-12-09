<?php

require_once __DIR__ . '/config/Database.php';

require_once __DIR__ . '/Models/Kategori.php';
require_once __DIR__ . '/Models/Buku.php';
require_once __DIR__ . '/Models/Anggota.php';
require_once __DIR__ . '/Models/Peminjaman.php';

require_once __DIR__ . '/ViewModels/KategoriViewModel.php';
require_once __DIR__ . '/ViewModels/BukuViewModel.php';
require_once __DIR__ . '/ViewModels/AnggotaViewModel.php';
require_once __DIR__ . '/ViewModels/PeminjamanViewModel.php';

$database = new Database();
$db = $database->getConnection();

$entity = $_GET['entity'] ?? 'peminjaman';
$action = $_GET['action'] ?? 'index';
$id = isset($_GET['id']) ? (int) $_GET['id'] : null;

$flashMessages = [
    'created' => 'Data berhasil ditambahkan.',
    'updated' => 'Data berhasil diperbarui.',
    'deleted' => 'Data berhasil dihapus.',
    'error'   => 'Terjadi kesalahan atau input tidak valid.',
];
$msgKey = $_GET['msg'] ?? '';
$message = $flashMessages[$msgKey] ?? null;

$kategoriModel = new Kategori($db);
$bukuModel = new Buku($db);
$anggotaModel = new Anggota($db);
$peminjamanModel = new Peminjaman($db);

$viewModels = [
    'kategori'   => new KategoriViewModel($kategoriModel),
    'buku'       => new BukuViewModel($bukuModel, $kategoriModel),
    'anggota'    => new AnggotaViewModel($anggotaModel),
    'peminjaman' => new PeminjamanViewModel($peminjamanModel, $anggotaModel, $bukuModel),
];

if (!array_key_exists($entity, $viewModels)) {
    $entity = 'peminjaman';
}

$vm = $viewModels[$entity];

switch ($action) {
    case 'create':
        echo $vm->renderForm();
        break;

    case 'store':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $ok = $vm->save($_POST);
            $status = $ok ? 'created' : 'error';
            header("Location: index.php?entity={$entity}&msg={$status}");
            exit;
        }
        header("Location: index.php?entity={$entity}");
        exit;

    case 'edit':
        echo $vm->renderForm($id);
        break;

    case 'update':
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && $id !== null) {
            $ok = $vm->save($_POST, $id);
            $status = $ok ? 'updated' : 'error';
            header("Location: index.php?entity={$entity}&msg={$status}");
            exit;
        }
        header("Location: index.php?entity={$entity}");
        exit;

    case 'delete':
        if ($id !== null) {
            $ok = $vm->delete($id);
            $status = $ok ? 'deleted' : 'error';
            header("Location: index.php?entity={$entity}&msg={$status}");
            exit;
        }
        header("Location: index.php?entity={$entity}");
        exit;

    case 'index':
    default:
        echo $vm->renderList($message);
        break;
}
