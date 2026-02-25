<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\KendaraanModel;

class Kendaraan extends BaseController
{
    protected $kendaraanModel;

    public function __construct()
    {
        $this->kendaraanModel = new KendaraanModel();
    }

    // ================= INDEX
    public function index()
    {
        $data['kendaraan'] = $this->kendaraanModel->findAll();
        return view('Admin/Kendaraan/index', $data);
    }

    // ================= CREATE
    public function create()
    {
        return view('Admin/Kendaraan/create');
    }

    // ================= STORE
    public function store()
    {
        $this->kendaraanModel->save([
            'plat_nomor'       => strtoupper($this->request->getPost('plat_nomor')),
            'jenis_kendaraan'  => $this->request->getPost('jenis_kendaraan'),
            'warna'            => $this->request->getPost('warna'),
            'pemilik'             => $this->request->getPost('pemilik')
        ]);

        return redirect()->to('/admin/kendaraan')
                         ->with('success', 'Kendaraan berhasil ditambahkan');
    }

    // ================= EDIT
    public function edit($id)
    {
        $data['kendaraan'] = $this->kendaraanModel->find($id);

        if (!$data['kendaraan']) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        return view('Admin/Kendaraan/edit', $data);
    }

    // ================= UPDATE
    public function update($id)
    {
        $this->kendaraanModel->update($id, [
            'plat_nomor'       => strtoupper($this->request->getPost('plat_nomor')),
            'jenis_kendaraan'  => $this->request->getPost('jenis_kendaraan'),
            'warna'            => $this->request->getPost('warna'),
            'pemilik'             => $this->request->getPost('pemilik')
        ]);

        return redirect()->to('/admin/kendaraan')
                         ->with('success', 'Kendaraan berhasil diupdate');
    }

    // ================= DELETE
    public function delete($id)
    {
        $this->kendaraanModel->delete($id);

        return redirect()->to('/admin/kendaraan')
                         ->with('success', 'Kendaraan berhasil dihapus');
    }
}