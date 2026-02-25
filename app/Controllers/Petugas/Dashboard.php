<?php

namespace App\Controllers\Petugas;

use App\Controllers\BaseController;
use App\Models\TransaksiModel;
use App\Models\AreaModel;

class Dashboard extends BaseController
{
    protected $transaksiModel;
    protected $areaModel;

    public function __construct()
    {
        $this->transaksiModel = new TransaksiModel();
        $this->areaModel      = new AreaModel();
    }

    public function index()
    {
        $data['parkirAktif'] = $this->transaksiModel
                                    ->where('status', 'masuk')
                                    ->countAllResults();

        $data['totalArea'] = $this->areaModel->countAll();

        return view('Petugas/dashboard', $data);
    }
}