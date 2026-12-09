<?php

require_once __DIR__ . '/BaseViewModel.php';

class AnggotaViewModel extends BaseViewModel
{
    private Anggota $model;

    public function __construct(Anggota $model)
    {
        parent::__construct();
        $this->model = $model;
    }

    public function renderList(?string $message = null): string
    {
        $items = $this->model->getAll();
        $rowsHtml = '';

        if (empty($items)) {
            $rowsHtml = '<tr><td colspan="6" class="empty-state">Belum ada data anggota.</td></tr>';
        } else {
            foreach ($items as $index => $item) {
                $id = (int) $item['id'];
                $rowsHtml .= '<tr>'
                    . '<td>' . ($index + 1) . '</td>'
                    . '<td><strong>' . $this->e($item['nama']) . '</strong></td>'
                    . '<td>' . $this->e($item['email']) . '</td>'
                    . '<td>' . $this->e($item['telepon']) . '</td>'
                    . '<td>' . $this->e($item['alamat']) . '</td>'
                    . '<td class="actions">'
                    . '<a href="index.php?entity=anggota&action=edit&id=' . $id . '" class="btn btn-sm btn-warning">Edit</a> '
                    . '<a href="index.php?entity=anggota&action=delete&id=' . $id . '" class="btn btn-sm btn-danger" onclick="return confirm(\'Hapus anggota ini?\')">Hapus</a>'
                    . '</td>'
                    . '</tr>';
            }
        }

        $content = $this->bindTemplate('anggota_list.html', [
            'rows' => $rowsHtml,
            'total_count' => count($items),
        ]);

        return $this->renderLayout('Data Anggota Perpustakaan', 'anggota', $content, $message);
    }

    public function renderForm(?int $id = null): string
    {
        $isEdit = $id !== null;
        $data = $isEdit ? $this->model->getById($id) : null;

        if ($isEdit && !$data) {
            return $this->renderList('Data anggota tidak ditemukan.');
        }

        $content = $this->bindTemplate('anggota_form.html', [
            'form_title' => $isEdit ? 'Edit Data Anggota' : 'Tambah Anggota Baru',
            'form_action' => $isEdit
                ? 'index.php?entity=anggota&action=update&id=' . (int) $id
                : 'index.php?entity=anggota&action=store',
            'nama' => $this->e($data['nama'] ?? ''),
            'email' => $this->e($data['email'] ?? ''),
            'telepon' => $this->e($data['telepon'] ?? ''),
            'alamat' => $this->e($data['alamat'] ?? ''),
            'submit_label' => $isEdit ? 'Simpan Perubahan' : 'Tambah Anggota',
        ]);

        return $this->renderLayout(
            $isEdit ? 'Edit Anggota' : 'Tambah Anggota',
            'anggota',
            $content
        );
    }

    public function save(array $post, ?int $id = null): bool
    {
        $payload = [
            'nama' => trim($post['nama'] ?? ''),
            'email' => trim($post['email'] ?? ''),
            'telepon' => trim($post['telepon'] ?? ''),
            'alamat' => trim($post['alamat'] ?? ''),
        ];

        if ($payload['nama'] === '' || $payload['email'] === '' || $payload['telepon'] === '' || $payload['alamat'] === '') {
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
