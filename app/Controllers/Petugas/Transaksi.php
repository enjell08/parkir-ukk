<?php

namespace App\Controllers\Petugas;

use App\Controllers\BaseController;
use App\Models\TransaksiModel;
use App\Models\KendaraanModel;
use App\Models\AreaModel;

class Transaksi extends BaseController
{
	protected $transaksiModel;
	protected $kendaraanModel;
	protected $areaModel;

	public function __construct()
	{
		$this->transaksiModel = new TransaksiModel();
		$this->kendaraanModel = new KendaraanModel();
		$this->areaModel      = new AreaModel();
	}

	public function index()
	{
		$data['transaksi'] = $this->transaksiModel
		->select('tb_transaksi.*, tb_kendaraan.plat_nomor, tb_area_parkir.nama_area')
		->join('tb_kendaraan', 'tb_kendaraan.id_kendaraan = tb_transaksi.id_kendaraan')
		->join('tb_area_parkir', 'tb_area_parkir.id_area = tb_transaksi.id_area')
		->orderBy('id_parkir', 'DESC')
		->findAll();

		return view('Petugas/transaksi_index', $data);
	}

	public function masuk()
	{
		$data['kendaraan'] = $this->kendaraanModel->findAll();
		$data['area']      = $this->areaModel->findAll();

		return view('Petugas/transaksi_masuk', $data);
	}

	public function simpan()
	{
		$this->transaksiModel->save([
			'id_kendaraan' => $this->request->getPost('id_kendaraan'),
			'waktu_masuk'  => date('Y-m-d H:i:s'),
			'status'       => 'masuk',
			'durasi_jam'   => 0,
			'biaya_total'  => 0,
			'id_user'      => session()->get('id_user'),
			'id_area'      => $this->request->getPost('id_area')
		]);

    // tambah terisi area
		$this->areaModel->set('terisi', 'terisi+1', false)
		->where('id_area', $this->request->getPost('id_area'))
		->update();

		return redirect()->to('/petugas/transaksi');
	}

	public function keluar($id)
	{
		$transaksi = $this->transaksiModel->find($id);

    // ambil data kendaraan
		$kendaraan = $this->kendaraanModel->find($transaksi['id_kendaraan']);

    // ambil tarif sesuai jenis kendaraan
		$tarifModel = new \App\Models\TarifModel();
		$tarif = $tarifModel
		->where('jenis_kendaraan', $kendaraan['jenis_kendaraan'])
		->first();

		$waktu_masuk  = strtotime($transaksi['waktu_masuk']);
		$waktu_keluar = time();

		$durasi = ceil(($waktu_keluar - $waktu_masuk) / 3600);
		if ($durasi < 1) $durasi = 1;

		$total = $durasi * $tarif['tarif_per_jam'];

    // update transaksi
		$this->transaksiModel->update($id, [
			'waktu_keluar' => date('Y-m-d H:i:s'),
			'durasi_jam'   => $durasi,
			'biaya_total'  => $total,
			'status'       => 'keluar'
		]);

    // kurangi terisi area
		$this->areaModel->set('terisi', 'terisi-1', false)
		->where('id_area', $transaksi['id_area'])
		->update();

		return redirect()->to('/petugas/transaksi');
	}

	public function struk($id)
	{
		$data['t'] = $this->transaksiModel
		->select('tb_transaksi.*, tb_kendaraan.plat_nomor')
		->join('tb_kendaraan', 'tb_kendaraan.id_kendaraan = tb_transaksi.id_kendaraan')
		->where('id_parkir', $id)
		->first();

		return view('Petugas/struk', $data);
	}


}