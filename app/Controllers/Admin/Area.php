<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\AreaModel;

class Area extends BaseController
{
    protected $areaModel;

    public function __construct()
    {
        $this->areaModel = new AreaModel();
    }

    // ================= INDEX
    public function index()
    {
        $data['area'] = $this->areaModel->findAll();
        return view('Admin/Area/index', $data);
    }

    // ================= CREATE
    public function create()
    {
        return view('Admin/Area/create');
    }

    // ================= STORE
    public function store()
    {
        $this->areaModel->save([
            'nama_area' => $this->request->getPost('nama_area'),
            'kapasitas' => $this->request->getPost('kapasitas'),
            'terisi'    => 0
        ]);

        return redirect()->to('/admin/area')
                         ->with('success', 'Area berhasil ditambahkan');
    }

    // ================= EDIT
    public function edit($id)
    {
        $data['area'] = $this->areaModel->find($id);

        if (!$data['area']) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        return view('Admin/Area/edit', $data);
    }

    // ================= UPDATE
    public function update($id)
    {
        $this->areaModel->update($id, [
            'nama_area' => $this->request->getPost('nama_area'),
            'kapasitas' => $this->request->getPost('kapasitas')
        ]);

        return redirect()->to('/admin/area')
                         ->with('success', 'Area berhasil diupdate');
    }

    // ================= DELETE
    public function delete($id)
    {
        $this->areaModel->delete($id);

        return redirect()->to('/admin/area')
                         ->with('success', 'Area berhasil dihapus');
    }
}