<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\PoliModel;

class Poli extends BaseController
{
    protected $poliModel;

    public function __construct()
    {
        $this->poliModel = new PoliModel();
    }

    // Menampilkan seluruh data poli
    public function index()
    {
        $data = [
            'title' => 'Data Layanan / Poli',
            'poli'  => $this->poliModel->findAll()
        ];

        return view('poli/index', $data);
    }

    // Menampilkan form tambah poli
    public function create()
    {
        $data = [
            'title' => 'Tambah Layanan / Poli'
        ];

        return view('poli/create', $data);
    }

    // Menyimpan data poli baru
    public function store()
    {
        $rules = [
            'nama_poli'  => 'required',
            'keterangan' => 'permit_empty',
            'status'     => 'required'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()
                ->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        $this->poliModel->insert([
            'nama_poli'  => $this->request->getPost('nama_poli'),
            'keterangan' => $this->request->getPost('keterangan'),
            'status'     => $this->request->getPost('status')
        ]);

        return redirect()->to('/poli')
            ->with('success', 'Data poli berhasil ditambahkan.');
    }

    // Menampilkan form edit poli
    public function edit($id)
    {
        $poli = $this->poliModel->find($id);

        if (!$poli) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound(
                'Data poli tidak ditemukan.'
            );
        }

        $data = [
            'title' => 'Edit Layanan / Poli',
            'poli'  => $poli
        ];

        return view('poli/edit', $data);
    }

    // Memperbarui data poli
    public function update($id)
    {
        $poli = $this->poliModel->find($id);

        if (!$poli) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound(
                'Data poli tidak ditemukan.'
            );
        }

        $rules = [
            'nama_poli'  => 'required',
            'keterangan' => 'permit_empty',
            'status'     => 'required'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()
                ->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        $this->poliModel->update($id, [
            'nama_poli'  => $this->request->getPost('nama_poli'),
            'keterangan' => $this->request->getPost('keterangan'),
            'status'     => $this->request->getPost('status')
        ]);

        return redirect()->to('/poli')
            ->with('success', 'Data poli berhasil diperbarui.');
    }

    // Menghapus data poli
    public function delete($id)
    {
        $poli = $this->poliModel->find($id);

        if (!$poli) {
            return redirect()->to('/poli')
                ->with('error', 'Data poli tidak ditemukan.');
        }

        try {
            $this->poliModel->delete($id);

            return redirect()->to('/poli')
                ->with('success', 'Data poli berhasil dihapus.');
        } catch (\CodeIgniter\Database\Exceptions\DatabaseException $e) {
            return redirect()->to('/poli')
                ->with('error', 'Data poli tidak dapat dihapus karena masih digunakan pada jadwal atau pendaftaran.');
        }
    }
}
