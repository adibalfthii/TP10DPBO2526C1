<?php

abstract class BaseViewModel
{
    protected string $viewsDir;

    public function __construct(string $viewsDir = __DIR__ . '/../Views')
    {
        $this->viewsDir = rtrim($viewsDir, '/\\');
    }

    /**
     * Sanitasi output untuk mencegah XSS.
     */
    protected function e(mixed $value): string
    {
        return htmlspecialchars((string) ($value ?? ''), ENT_QUOTES, 'UTF-8');
    }

    /**
     * Melakukan data binding dari array associative ke template HTML murni.
     */
    protected function bindTemplate(string $templateName, array $data): string
    {
        $path = $this->viewsDir . DIRECTORY_SEPARATOR . $templateName;
        if (!file_exists($path)) {
            return "<p>Template tidak ditemukan: " . $this->e($templateName) . "</p>";
        }

        $html = file_get_contents($path);
        $placeholders = [];
        $values = [];

        foreach ($data as $key => $value) {
            $placeholders[] = '{{' . $key . '}}';
            $values[] = (string) $value;
        }

        return str_replace($placeholders, $values, $html);
    }

    /**
     * Membungkus konten halaman ke dalam layout utama HTML murni.
     */
    protected function renderLayout(string $pageTitle, string $activeEntity, string $content, ?string $message = null): string
    {
        $flashHtml = '';
        if (!empty($message)) {
            $flashHtml = '<div class="alert alert-success">' . $this->e($message) . '</div>';
        }

        return $this->bindTemplate('layout.html', [
            'page_title' => $this->e($pageTitle),
            'active_kategori' => $activeEntity === 'kategori' ? 'active' : '',
            'active_buku' => $activeEntity === 'buku' ? 'active' : '',
            'active_anggota' => $activeEntity === 'anggota' ? 'active' : '',
            'active_peminjaman' => $activeEntity === 'peminjaman' ? 'active' : '',
            'flash_message' => $flashHtml,
            'content' => $content,
        ]);
    }
}
