<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\UserModel;

class User extends BaseController
{
    protected $userModel;

    public function __construct()
    {
        $this->userModel = new UserModel();
    }

    // TAMPILKAN DATA
    public function index()
    {
        $data['users'] = $this->userModel->findAll();
        echo view('admin/user/index', $data);
    }

    // DETAIL
    public function detail($id)
    {
        $data['user'] = $this->userModel->find($id);
        return view('admin/user/detail', $data);
    }

    // FORM TAMBAH
    public function create()
    {
        return view('admin/user/tambah');
    }

    // SIMPAN DATA
    public function store()
    {
        $this->userModel->save([
            'nama_lengkap' => $this->request->getPost('nama_lengkap'),
            'username'     => $this->request->getPost('username'),
            'password'     => password_hash($this->request->getPost('password'), PASSWORD_DEFAULT),
            'role'         => $this->request->getPost('role'),
            'status_aktif' => 1,
            'email'        => $this->request->getPost('email'),
        ]);

        return redirect()->to('/admin/user');
    }

    // FORM EDIT
    public function edit($id)
    {
        $data['user'] = $this->userModel->find($id);
        return view('admin/user/edit', $data);
    }

    // UPDATE
    public function update($id)
    {
        $data = [
            'nama_lengkap' => $this->request->getPost('nama_lengkap'),
            'username'     => $this->request->getPost('username'),
            'role'         => $this->request->getPost('role'),
            'email'        => $this->request->getPost('email'),
        ];

        if ($this->request->getPost('password')) {
            $data['password'] = password_hash($this->request->getPost('password'), PASSWORD_DEFAULT);
        }

        $this->userModel->update($id, $data);

        return redirect()->to('/admin/user');
    }

    // SOFT DELETE
    public function delete($id)
    {
        $this->userModel->delete($id);
        return redirect()->to('/admin/user');
    }

    // DATA YANG DIHAPUS
    public function trash()
    {
        $data['users'] = $this->userModel->onlyDeleted()->findAll();
        return view('admin/user/trash', $data);
    }

    // RESTORE
    public function restore($id)
{
    $this->userModel
         ->builder()
         ->where('id_user', $id)
         ->update(['deleted_at' => null]);

    return redirect()->to('/admin/user/trash');
}


public function deletePermanent($id)
{
    $this->userModel->delete($id, true); // true = force delete

    return redirect()->to('/admin/user/trash')
                     ->with('success', 'User berhasil dihapus permanen');
}


}