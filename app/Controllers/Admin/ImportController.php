<?php

namespace App\Controllers\Admin;

use App\Libraries\WooImporter;

/** Import / update products from a WooCommerce product-export CSV. */
class ImportController extends AdminController
{
    public function index()
    {
        return $this->render('import', [
            'title' => 'WooCommerce import',
            'categories' => db_connect()->table('categories')->orderBy('name')->get()->getResultArray(),
            'report' => session()->getFlashdata('import_report'),
        ]);
    }

    public function run()
    {
        $file = $this->request->getFile('csv');
        if (! $file || ! $file->isValid()) {
            return redirect()->back()->with('error', 'Choose a CSV file to import.');
        }
        if (! in_array(strtolower($file->getClientExtension()), ['csv', 'txt'], true) || $file->getSizeByUnit('mb') > 20) {
            return redirect()->back()->with('error', 'Upload a .csv file under 20MB.');
        }
        $report = (new WooImporter())->import(
            $file->getTempName(),
            (int) $this->request->getPost('category_id') ?: null,
            (bool) $this->request->getPost('update_existing')
        );
        log_activity('products.import', 'product', null, $report);
        return redirect()->to('admin/import')->with('import_report', $report)
            ->with($report['errors'] ? 'error' : 'success', $report['errors'] ? 'Import failed.' : 'Import finished.');
    }
}
