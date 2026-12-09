<?php

require_once __DIR__ . '/BaseViewModel.php';

class BukuViewModel extends BaseViewModel
{
    private Buku $model;
    private Kategori $kategoriModel;

    public function __construct(Buku $model, Kategori $kategoriModel)
    {
        parent::__construct();
        $this->model = $model;
        $this->kategoriModel = $kategoriModel;
    }

    public function renderList(?string $message = null): string
    {
        $items = $this->model->getAll();
        $rowsHtml = '';

        if (empty($items)) {
            $rowsHtml = '<tr><td colspan="7" class="empty-state">Belum ada data buku.</td></tr>';
        } else {
            foreach ($items as $index => $item) {
                $id = (int) $item['id'];
                $stok = (int) $item['stok'];
                $stokBadge = $stok > 0
                    ? '<span class="badge badge-success">' . $stok . ' tersedia</span>'
                    : '<span class="badge badge-danger">Habis</span>';

                $rowsHtml .= '<tr>'
                    . '<td>' . ($index + 1) . '</td>'
                    . '<td><strong>' . $this->e($item['judul']) . '</strong></td>'
                    . '<td>' . $this->e($item['penulis']) . '</td>'
                    . '<td>' . $this->e($item['tahun_terbit']) . '</td>'
                    . '<td><span class="badge badge-info">' . $this->e($item['nama_kategori']) . ' (' . $this->e($item['rak']) . ')</span></td>'
                    . '<td>' . $stokBadge . '</td>'
                    . '<td class="actions">'
                    . '<a href="index.php?entity=buku&action=edit&id=' . $id . '" class="btn btn-sm btn-warning">Edit</a> '
                    . '<a href="index.php?entity=buku&action=delete&id=' . $id . '" class="btn btn-sm btn-danger" onclick="return confirm(\'Hapus buku ini?\')">Hapus</a>'
                    . '</td>'
                    . '</tr>';
            }
        }

        $content = $this->bindTemplate('buku_list.html', [
            'rows' => $rowsHtml,
            'total_count' => count($items),
        ]);

        return $this->renderLayout('Data Koleksi Buku', 'buku', $content, $message);
    }

    public function renderForm(?int $id = null): string
    {
        $isEdit = $id !== null;
        $data = $isEdit ? $this->model->getById($id) : null;

        if ($isEdit && !$data) {
            return $this->renderList('Data buku tidak ditemukan.');
        }

        $categories = $this->kategoriModel->getAll();
        $selectedKategoriId = (int) ($data['kategori_id'] ?? 0);
        $kategoriOptions = '';

        foreach ($categories as $kat) {
            $katId = (int) $kat['id'];
            $selected = $katId === $selectedKategoriId ? ' selected' : '';
            $kategoriOptions .= '<option value="' . $katId . '"' . $selected . '>'
                . $this->e($kat['nama_kategori']) . ' - ' . $this->e($kat['rak'])
                . '</option>';
        }

        $content = $this->bindTemplate('buku_form.html', [
            'form_title' => $isEdit ? 'Edit Data Buku' : 'Tambah Data Buku',
            'form_action' => $isEdit
                ? 'index.php?entity=buku&action=update&id=' . (int) $id
                : 'index.php?entity=buku&action=store',
            'judul' => $this->e($data['judul'] ?? ''),
            'penulis' => $this->e($data['penulis'] ?? ''),
            'tahun_terbit' => $this->e($data['tahun_terbit'] ?? date('Y')),
            'stok' => $this->e($data['stok'] ?? '1'),
            'kategori_options' => $kategoriOptions,
            'submit_label' => $isEdit ? 'Simpan Perubahan' : 'Tambah Buku',
        ]);

        return $this->renderLayout(
            $isEdit ? 'Edit Buku' : 'Tambah Buku',
            'buku',
            $content
        );
    }

    public function save(array $post, ?int $id = null): bool
    {
        $payload = [
            'judul' => trim($post['judul'] ?? ''),
            'penulis' => trim($post['penulis'] ?? ''),
            'tahun_terbit' => (int) ($post['tahun_terbit'] ?? 0),
            'stok' => (int) ($post['stok'] ?? 0),
            'kategori_id' => (int) ($post['kategori_id'] ?? 0),
        ];

        if ($payload['judul'] === '' || $payload['penulis'] === '' || $payload['kategori_id'] <= 0) {
            return false;
        }

        return $id !== null
            ? $this->model->update($id, $payload)
            : $this->model->create($payload);
    }

    public function delete(int $id): bool
    {
        return $this->model->delete($id);
    }
}
