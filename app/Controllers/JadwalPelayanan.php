<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\JadwalPelayananModel;
use App\Models\PoliModel;

class JadwalPelayanan extends BaseController
{
    protected $jadwalModel;
    protected $poliModel;

    public function __construct()
    {
        $this->jadwalModel = new JadwalPelayananModel();
        $this->poliModel = new PoliModel();
    }

    // Menampilkan seluruh jadwal pelayanan
    public function index()
    {
        $jadwal = $this->jadwalModel
            ->select('jadwal_pelayanan.*, poli.nama_poli')
            ->join('poli', 'poli.id_poli = jadwal_pelayanan.id_poli')
            ->orderBy('jadwal_pelayanan.hari', 'ASC')
            ->findAll();

        $data = [
            'title'  => 'Jadwal Pelayanan',
            'jadwal' => $jadwal
        ];

        return view('jadwal_pelayanan/index', $data);
    }

    // Menampilkan form tambah jadwal
    public function create()
    {
        $data = [
            'title' => 'Tambah Jadwal Pelayanan',
            'poli'  => $this->poliModel
                ->where('status', 'Aktif')
                ->findAll()
        ];

        return view('jadwal_pelayanan/create', $data);
    }

    // Menyimpan jadwal baru
    public function store()
    {
        $rules = [
            'id_poli'     => 'required|integer',
            'hari'        => 'required',
            'jam_mulai'   => 'required',
            'jam_selesai' => 'required'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()
                ->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        $idPoli = $this->request->getPost('id_poli');
        $jamMulai = $this->request->getPost('jam_mulai');
        $jamSelesai = $this->request->getPost('jam_selesai');

        if (!$this->poliModel->find($idPoli)) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Poli tidak ditemukan.');
        }

        if ($jamMulai >= $jamSelesai) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Jam selesai harus lebih besar dari jam mulai.');
        }

        $this->jadwalModel->insert([
            'id_poli'     => $idPoli,
            'hari'        => $this->request->getPost('hari'),
            'jam_mulai'   => $jamMulai,
            'jam_selesai' => $jamSelesai
        ]);

        return redirect()->to('/jadwal-pelayanan')
            ->with('success', 'Jadwal pelayanan berhasil ditambahkan.');
    }

    // Menampilkan form edit jadwal
    public function edit($id)
    {
        $jadwal = $this->jadwalModel->find($id);

        if (!$jadwal) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound(
                'Jadwal pelayanan tidak ditemukan.'
            );
        }

        $data = [
            'title'  => 'Edit Jadwal Pelayanan',
            'jadwal' => $jadwal,
            'poli'   => $this->poliModel->findAll()
        ];

        return view('jadwal_pelayanan/edit', $data);
    }

    // Memperbarui jadwal
    public function update($id)
    {
        $jadwal = $this->jadwalModel->find($id);

        if (!$jadwal) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound(
                'Jadwal pelayanan tidak ditemukan.'
            );
        }

        $rules = [
            'id_poli'     => 'required|integer',
            'hari'        => 'required',
            'jam_mulai'   => 'required',
            'jam_selesai' => 'required'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()
                ->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        $idPoli = $this->request->getPost('id_poli');
        $jamMulai = $this->request->getPost('jam_mulai');
        $jamSelesai = $this->request->getPost('jam_selesai');

        if (!$this->poliModel->find($idPoli)) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Poli tidak ditemukan.');
        }

        if ($jamMulai >= $jamSelesai) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Jam selesai harus lebih besar dari jam mulai.');
        }

        $this->jadwalModel->update($id, [
            'id_poli'     => $idPoli,
            'hari'        => $this->request->getPost('hari'),
            'jam_mulai'   => $jamMulai,
            'jam_selesai' => $jamSelesai
        ]);

        return redirect()->to('/jadwal-pelayanan')
            ->with('success', 'Jadwal pelayanan berhasil diperbarui.');
    }

    // Menghapus jadwal
    public function delete($id)
    {
        $jadwal = $this->jadwalModel->find($id);

        if (!$jadwal) {
            return redirect()->to('/jadwal-pelayanan')
                ->with('error', 'Jadwal tidak ditemukan.');
        }

        $this->jadwalModel->delete($id);

        return redirect()->to('/jadwal-pelayanan')
            ->with('success', 'Jadwal pelayanan berhasil dihapus.');
    }
}
