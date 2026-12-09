<?php

require_once __DIR__ . '/BaseViewModel.php';

class PeminjamanViewModel extends BaseViewModel
{
    private Peminjaman $model;
    private Anggota $anggotaModel;
    private Buku $bukuModel;

    public function __construct(Peminjaman $model, Anggota $anggotaModel, Buku $bukuModel)
    {
        parent::__construct();
        $this->model = $model;
        $this->anggotaModel = $anggotaModel;
        $this->bukuModel = $bukuModel;
    }

    public function renderList(?string $message = null): string
    {
        $items = $this->model->getAll();
        $rowsHtml = '';

        if (empty($items)) {
            $rowsHtml = '<tr><td colspan="7" class="empty-state">Belum ada data peminjaman.</td></tr>';
        } else {
            foreach ($items as $index => $item) {
                $id = (int) $item['id'];
                $status = $item['status'];
                $statusBadge = $status === 'Dikembalikan'
                    ? '<span class="badge badge-success">Dikembalikan</span>'
                    : '<span class="badge badge-warning">Dipinjam</span>';
                $tglKembali = !empty($item['tanggal_kembali']) ? $this->e($item['tanggal_kembali']) : '-';

                $rowsHtml .= '<tr>'
                    . '<td>' . ($index + 1) . '</td>'
                    . '<td><strong>' . $this->e($item['nama_anggota']) . '</strong></td>'
                    . '<td>' . $this->e($item['judul_buku']) . '</td>'
                    . '<td>' . $this->e($item['tanggal_pinjam']) . '</td>'
                    . '<td>' . $tglKembali . '</td>'
                    . '<td>' . $statusBadge . '</td>'
                    . '<td class="actions">'
                    . '<a href="index.php?entity=peminjaman&action=edit&id=' . $id . '" class="btn btn-sm btn-warning">Edit</a> '
                    . '<a href="index.php?entity=peminjaman&action=delete&id=' . $id . '" class="btn btn-sm btn-danger" onclick="return confirm(\'Hapus catatan peminjaman ini?\')">Hapus</a>'
                    . '</td>'
                    . '</tr>';
            }
        }

        $content = $this->bindTemplate('peminjaman_list.html', [
            'rows' => $rowsHtml,
            'total_count' => count($items),
        ]);

        return $this->renderLayout('Data Peminjaman Buku', 'peminjaman', $content, $message);
    }

    public function renderForm(?int $id = null): string
    {
        $isEdit = $id !== null;
        $data = $isEdit ? $this->model->getById($id) : null;

        if ($isEdit && !$data) {
            return $this->renderList('Data peminjaman tidak ditemukan.');
        }

        $anggotaList = $this->anggotaModel->getAll();
        $selectedAnggotaId = (int) ($data['anggota_id'] ?? 0);
        $anggotaOptions = '';
        foreach ($anggotaList as $anggota) {
            $aId = (int) $anggota['id'];
            $selected = $aId === $selectedAnggotaId ? ' selected' : '';
            $anggotaOptions .= '<option value="' . $aId . '"' . $selected . '>'
                . $this->e($anggota['nama'])
                . '</option>';
        }

        $bukuList = $this->bukuModel->getAll();
        $selectedBukuId = (int) ($data['buku_id'] ?? 0);
        $bukuOptions = '';
        foreach ($bukuList as $buku) {
            $bId = (int) $buku['id'];
            $selected = $bId === $selectedBukuId ? ' selected' : '';
            $bukuOptions .= '<option value="' . $bId . '"' . $selected . '>'
                . $this->e($buku['judul']) . ' (' . $this->e($buku['penulis']) . ')'
                . '</option>';
        }

        $currentStatus = $data['status'] ?? 'Dipinjam';
        $statusOptions = '<option value="Dipinjam"' . ($currentStatus === 'Dipinjam' ? ' selected' : '') . '>Dipinjam</option>'
            . '<option value="Dikembalikan"' . ($currentStatus === 'Dikembalikan' ? ' selected' : '') . '>Dikembalikan</option>';

        $content = $this->bindTemplate('peminjaman_form.html', [
            'form_title' => $isEdit ? 'Edit Data Peminjaman' : 'Catat Peminjaman Baru',
            'form_action' => $isEdit
                ? 'index.php?entity=peminjaman&action=update&id=' . (int) $id
                : 'index.php?entity=peminjaman&action=store',
            'anggota_options' => $anggotaOptions,
            'buku_options' => $bukuOptions,
            'tanggal_pinjam' => $this->e($data['tanggal_pinjam'] ?? date('Y-m-d')),
            'tanggal_kembali' => $this->e($data['tanggal_kembali'] ?? ''),
            'status_options' => $statusOptions,
            'submit_label' => $isEdit ? 'Simpan Perubahan' : 'Catat Peminjaman',
        ]);

        return $this->renderLayout(
            $isEdit ? 'Edit Peminjaman' : 'Tambah Peminjaman',
            'peminjaman',
            $content
        );
    }

    public function save(array $post, ?int $id = null): bool
    {
        $payload = [
            'anggota_id' => (int) ($post['anggota_id'] ?? 0),
            'buku_id' => (int) ($post['buku_id'] ?? 0),
            'tanggal_pinjam' => trim($post['tanggal_pinjam'] ?? ''),
            'tanggal_kembali' => trim($post['tanggal_kembali'] ?? ''),
            'status' => trim($post['status'] ?? 'Dipinjam'),
        ];

        if ($payload['anggota_id'] <= 0 || $payload['buku_id'] <= 0 || $payload['tanggal_pinjam'] === '') {
            return false;
        }

        if (!in_array($payload['status'], ['Dipinjam', 'Dikembalikan'], true)) {
            $payload['status'] = 'Dipinjam';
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
