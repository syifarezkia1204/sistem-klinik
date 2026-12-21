<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\PendaftaranModel;
use App\Models\PasienModel;
use App\Models\PoliModel;

class Pendaftaran extends BaseController
{
    protected $pendaftaranModel;
    protected $pasienModel;
    protected $poliModel;

    public function __construct()
    {
        $this->pendaftaranModel = new PendaftaranModel();
        $this->pasienModel = new PasienModel();
        $this->poliModel = new PoliModel();
    }

    // Menampilkan seluruh data pendaftaran
    public function index()
    {
        $pendaftaran = $this->pendaftaranModel
            ->select('pendaftaran.*, pasien.nama_pasien, pasien.no_identitas, poli.nama_poli')
            ->join('pasien', 'pasien.id_pasien = pendaftaran.id_pasien')
            ->join('poli', 'poli.id_poli = pendaftaran.id_poli')
            ->orderBy('pendaftaran.tanggal_pendaftaran', 'DESC')
            ->findAll();

        $data = [
            'title'        => 'Data Pendaftaran',
            'pendaftaran'  => $pendaftaran
        ];

        return view('pendaftaran/index', $data);
    }

    // Menampilkan form tambah pendaftaran
    public function create()
    {
        $data = [
            'title'  => 'Tambah Pendaftaran Pasien',
            'pasien' => $this->pasienModel->findAll(),
            'poli'   => $this->poliModel
                ->where('status', 'Aktif')
                ->findAll()
        ];

        return view('pendaftaran/create', $data);
    }

    // Menyimpan pendaftaran baru
    public function store()
    {
        $rules = [
            'id_pasien' => 'required|integer',
            'id_poli'   => 'required|integer'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()
                ->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        $idPasien = $this->request->getPost('id_pasien');
        $idPoli = $this->request->getPost('id_poli');

        if (!$this->pasienModel->find($idPasien)) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Data pasien tidak ditemukan.');
        }

        $poli = $this->poliModel->find($idPoli);

        if (!$poli || $poli['status'] !== 'Aktif') {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Poli tidak tersedia atau tidak aktif.');
        }

        $this->pendaftaranModel->insert([
            'id_pasien'          => $idPasien,
            'id_poli'            => $idPoli,
            'tanggal_pendaftaran'=> date('Y-m-d H:i:s'),
            'status_pendaftaran' => 'Menunggu'
        ]);

        return redirect()->to('/pendaftaran')
            ->with('success', 'Pendaftaran pasien berhasil ditambahkan.');
    }

    // Menampilkan form edit pendaftaran
    public function edit($id)
    {
        $pendaftaran = $this->pendaftaranModel->find($id);

        if (!$pendaftaran) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound(
                'Data pendaftaran tidak ditemukan.'
            );
        }

        $data = [
            'title'       => 'Edit Data Pendaftaran',
            'pendaftaran' => $pendaftaran,
            'pasien'      => $this->pasienModel->findAll(),
            'poli'        => $this->poliModel->findAll()
        ];

        return view('pendaftaran/edit', $data);
    }

    // Memperbarui data pendaftaran
    public function update($id)
    {
        $pendaftaran = $this->pendaftaranModel->find($id);

        if (!$pendaftaran) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound(
                'Data pendaftaran tidak ditemukan.'
            );
        }

        $rules = [
            'id_pasien'          => 'required|integer',
            'id_poli'            => 'required|integer',
            'status_pendaftaran' => 'required|in_list[Menunggu,Diproses,Selesai,Dibatalkan]'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()
                ->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        $idPasien = $this->request->getPost('id_pasien');
        $idPoli = $this->request->getPost('id_poli');

        if (!$this->pasienModel->find($idPasien)) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Data pasien tidak ditemukan.');
        }

        if (!$this->poliModel->find($idPoli)) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Data poli tidak ditemukan.');
        }

        $this->pendaftaranModel->update($id, [
            'id_pasien'          => $idPasien,
            'id_poli'            => $idPoli,
            'status_pendaftaran' => $this->request->getPost('status_pendaftaran')
        ]);

        return redirect()->to('/pendaftaran')
            ->with('success', 'Data pendaftaran berhasil diperbarui.');
    }

    // Menghapus data pendaftaran
    public function delete($id)
    {
        $pendaftaran = $this->pendaftaranModel->find($id);

        if (!$pendaftaran) {
            return redirect()->to('/pendaftaran')
                ->with('error', 'Data pendaftaran tidak ditemukan.');
        }

        $this->pendaftaranModel->delete($id);

        return redirect()->to('/pendaftaran')
            ->with('success', 'Data pendaftaran berhasil dihapus.');
    }
}
