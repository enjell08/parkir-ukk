<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\TarifModel;

class Tarif extends BaseController
{
    protected $tarifModel;

    public function __construct()
    {
        $this->tarifModel = new TarifModel();
    }

    // ===============================
    // INDEX
    // ===============================
    public function index()
    {
        $data['tarif'] = $this->tarifModel->findAll();
        return view('Admin/Tarif/index', $data);
    }

    // ===============================
    // CREATE
    // ===============================
    public function create()
    {
        return view('Admin/Tarif/create');
    }

    // ===============================
    // STORE
    // ===============================
    public function store()
    {
        $this->tarifModel->save([
            'jenis_kendaraan' => $this->request->getPost('jenis_kendaraan'),
            'tarif_per_jam'   => $this->request->getPost('tarif_per_jam')
        ]);

        return redirect()->to('/admin/tarif')
                         ->with('success', 'Tarif berhasil ditambahkan');
    }

    // ===============================
    // EDIT
    // ===============================
    public function edit($id)
    {
        $data['tarif'] = $this->tarifModel->find($id);

        if (!$data['tarif']) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        return view('Admin/Tarif/edit', $data);
    }

    // ===============================
    // UPDATE
    // ===============================
    public function update($id)
    {
        $this->tarifModel->update($id, [
            'jenis_kendaraan' => $this->request->getPost('jenis_kendaraan'),
            'tarif_per_jam'   => $this->request->getPost('tarif_per_jam')
        ]);

        return redirect()->to('/admin/tarif')
                         ->with('success', 'Tarif berhasil diupdate');
    }

    // ===============================
    // DELETE
    // ===============================
    public function delete($id)
    {
        $this->tarifModel->delete($id);

        return redirect()->to('/admin/tarif')
                         ->with('success', 'Tarif berhasil dihapus');
    }
}