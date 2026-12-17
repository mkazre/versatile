<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\Files\UploadedFile;

/** Base for all admin controllers (routes are protected by the 'admin' filter). */
abstract class AdminController extends BaseController
{
    protected function render(string $view, array $data = []): string
    {
        return view('admin/' . $view, $data);
    }

    /** Store an uploaded file in public/uploads/{dir}; returns the public path or null. */
    protected function storeUpload(?UploadedFile $file, string $dir, array $allowedExt, int $maxKb = 4096): ?string
    {
        if (! $file || ! $file->isValid() || $file->hasMoved()) {
            return null;
        }
        $ext = strtolower($file->guessExtension() ?: $file->getClientExtension());
        if (! in_array($ext, $allowedExt, true)) {
            throw new \RuntimeException('File type .' . $ext . ' is not allowed (use ' . implode(', ', $allowedExt) . ').');
        }
        if ($file->getSizeByUnit('kb') > $maxKb) {
            throw new \RuntimeException('File is too large (max ' . round($maxKb / 1024, 1) . 'MB).');
        }
        $target = FCPATH . 'uploads/' . $dir;
        if (! is_dir($target)) {
            mkdir($target, 0775, true);
        }
        $name = date('Ymd') . '-' . bin2hex(random_bytes(6)) . '.' . $ext;
        $file->move($target, $name);
        return 'uploads/' . $dir . '/' . $name;
    }

    /** Stream rows as a CSV download. */
    protected function csv(string $filename, array $header, iterable $rows)
    {
        $fh = fopen('php://temp', 'w+');
        fwrite($fh, "\xEF\xBB\xBF"); // UTF-8 BOM for Excel
        fputcsv($fh, $header, ',', '"', '\\');
        foreach ($rows as $r) {
            fputcsv($fh, array_map(static fn ($v) => is_string($v) && preg_match('/^[=+\-@]/', $v) ? "'" . $v : $v, $r), ',', '"', '\\');
        }
        rewind($fh);
        $csv = stream_get_contents($fh);
        fclose($fh);
        return $this->response->setHeader('Content-Type', 'text/csv; charset=utf-8')
            ->setHeader('Content-Disposition', 'attachment; filename="' . $filename . '"')->setBody($csv);
    }
}
