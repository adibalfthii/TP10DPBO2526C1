<?php

require_once __DIR__ . '/BaseViewModel.php';

class KategoriViewModel extends BaseViewModel
{
    private Kategori $model;

    public function __construct(Kategori $model)
    {
        parent::__construct();
        $this->model = $model;
    }

    public function renderList(?string $message = null): string
    {
        $items = $this->model->getAll();
        $rowsHtml = '';

        if (empty($items)) {
            $rowsHtml = '<tr><td colspan="4" class="empty-state">Belum ada data kategori.</td></tr>';
        } else {
            foreach ($items as $index => $item) {
                $id = (int) $item['id'];
                $rowsHtml .= '<tr>'
                    . '<td>' . ($index + 1) . '</td>'
                    . '<td><strong>' . $this->e($item['nama_kategori']) . '</strong></td>'
                    . '<td><span class="badge badge-info">' . $this->e($item['rak']) . '</span></td>'
                    . '<td class="actions">'
                    . '<a href="index.php?entity=kategori&action=edit&id=' . $id . '" class="btn btn-sm btn-warning">Edit</a> '
                    . '<a href="index.php?entity=kategori&action=delete&id=' . $id . '" class="btn btn-sm btn-danger" onclick="return confirm(\'Hapus kategori ini? Buku terkait juga akan terhapus.\')">Hapus</a>'
                    . '</td>'
                    . '</tr>';
            }
        }

        $content = $this->bindTemplate('kategori_list.html', [
            'rows' => $rowsHtml,
            'total_count' => count($items),
        ]);

        return $this->renderLayout('Data Kategori Buku', 'kategori', $content, $message);
    }

    public function renderForm(?int $id = null): string
    {
        $isEdit = $id !== null;
        $data = $isEdit ? $this->model->getById($id) : null;

        if ($isEdit && !$data) {
            return $this->renderList('Data kategori tidak ditemukan.');
        }

        $content = $this->bindTemplate('kategori_form.html', [
            'form_title' => $isEdit ? 'Edit Kategori Buku' : 'Tambah Kategori Buku',
            'form_action' => $isEdit
                ? 'index.php?entity=kategori&action=update&id=' . (int) $id
                : 'index.php?entity=kategori&action=store',
            'nama_kategori' => $this->e($data['nama_kategori'] ?? ''),
            'rak' => $this->e($data['rak'] ?? ''),
            'submit_label' => $isEdit ? 'Simpan Perubahan' : 'Tambah Kategori',
        ]);

        return $this->renderLayout(
            $isEdit ? 'Edit Kategori' : 'Tambah Kategori',
            'kategori',
            $content
        );
    }

    public function save(array $post, ?int $id = null): bool
    {
        $payload = [
            'nama_kategori' => trim($post['nama_kategori'] ?? ''),
            'rak' => trim($post['rak'] ?? ''),
        ];

        if ($payload['nama_kategori'] === '' || $payload['rak'] === '') {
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
