<?php

namespace App\Controllers\Admin;

use App\Core\AdminController;
use App\Core\Uploader;
use App\Models\Supplier;
use App\Models\Attachment;

class SupplierAdminController extends AdminController
{
    protected string $section = 'fornecedores';

    public function index(): void
    {
        $suppliers = Supplier::all();
        $attachmentCounts = [];
        foreach ($suppliers as $s) {
            $attachmentCounts[$s['id']] = Attachment::countForEntity('supplier', (int) $s['id']);
        }

        $this->view('suppliers/index', ['suppliers' => $suppliers, 'attachmentCounts' => $attachmentCounts]);
    }

    public function create(): void
    {
        $this->view('suppliers/form', ['supplier' => null, 'attachments' => []]);
    }

    public function store(): void
    {
        $logo = Uploader::handle('logo');

        $id = Supplier::create([
            'name'        => trim($_POST['name'] ?? ''),
            'logo'        => $logo,
            'description' => trim($_POST['description'] ?? ''),
            'website_url' => trim($_POST['website_url'] ?? ''),
            'sort_order'  => (int) ($_POST['sort_order'] ?? 0),
        ]);

        $this->log('criou o fornecedor "' . trim($_POST['name'] ?? '') . '"');
        $this->flash('success', 'Fornecedor criado. Agora você pode anexar o PDF dele.');
        $this->redirect('/admin/fornecedores/' . $id . '/editar');
    }

    public function edit(string $id): void
    {
        $supplier = Supplier::find((int) $id);
        if (!$supplier) {
            $this->redirect('/admin/fornecedores');
            return;
        }
        $this->view('suppliers/form', [
            'supplier'    => $supplier,
            'attachments' => Attachment::forEntity('supplier', (int) $id),
        ]);
    }

    public function update(string $id): void
    {
        $supplier = Supplier::find((int) $id);
        if (!$supplier) {
            $this->redirect('/admin/fornecedores');
            return;
        }

        $logo = Uploader::handle('logo') ?? $supplier['logo'];

        Supplier::update((int) $id, [
            'name'        => trim($_POST['name'] ?? ''),
            'logo'        => $logo,
            'description' => trim($_POST['description'] ?? ''),
            'website_url' => trim($_POST['website_url'] ?? ''),
            'sort_order'  => (int) ($_POST['sort_order'] ?? 0),
        ]);

        $this->log('editou o fornecedor "' . trim($_POST['name'] ?? '') . '"');
        $this->flash('success', 'Fornecedor atualizado.');
        $this->redirect('/admin/fornecedores');
    }

    public function delete(string $id): void
    {
        $supplier = Supplier::find((int) $id);
        Supplier::delete((int) $id);
        $this->log('excluiu o fornecedor "' . ($supplier['name'] ?? $id) . '"');
        $this->flash('success', 'Fornecedor removido.');
        $this->redirect('/admin/fornecedores');
    }

    public function addAttachments(string $id): void
    {
        $supplierId = (int) $id;
        $files = Uploader::handleMultiplePdf('pdf_files');
        $order = Attachment::countForEntity('supplier', $supplierId);
        $labels = $_POST['pdf_labels'] ?? [];

        foreach ($files as $i => $file) {
            $label = trim($labels[$i] ?? '') ?: null;
            Attachment::create('supplier', $supplierId, $file['path'], $label, $file['size'], $order);
            $order++;
        }

        if (empty($files)) {
            $this->flash('error', 'Nenhum arquivo PDF válido foi enviado.');
        } else {
            $this->flash('success', count($files) . ' arquivo(s) PDF adicionado(s).');
        }

        $this->redirect('/admin/fornecedores/' . $supplierId . '/editar');
    }

    public function deleteAttachment(string $id, string $attachmentId): void
    {
        Attachment::delete((int) $attachmentId);
        $this->flash('success', 'Arquivo removido.');
        $this->redirect('/admin/fornecedores/' . (int) $id . '/editar');
    }
}
