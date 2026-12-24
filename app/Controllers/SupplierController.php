<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Supplier;
use App\Models\Attachment;

class SupplierController extends Controller
{
    public function index(): void
    {
        $suppliers = Supplier::all();

        foreach ($suppliers as &$s) {
            $s['pdfs'] = Attachment::forEntity('supplier', (int) $s['id']);
        }
        unset($s);

        $this->view('suppliers', [
            'suppliers'          => $suppliers,
            'pageMetaDescription' => 'Conheça os fornecedores parceiros.',
        ]);
    }
}
