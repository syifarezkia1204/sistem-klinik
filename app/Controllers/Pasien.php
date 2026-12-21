<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\PasienModel;

class Pasien extends BaseController
{
    protected $pasienModel;

    public function __construct()
    {
        $this->pasienModel = new PasienModel();
    }

    // Menampilkan seluruh data pasien
    public function index()
    {
        $data = [
            'title'  => 'Data Pasien',
            'pasien' => $this->pasienModel->findAll()
        ];

        return view('pasien/index', $data);
    }

    // Menampilkan form tambah pasien
    public function create()
    {
        $data = [
            'title' => 'Tambah Data Pasien'
        ];

        return view('pasien/create', $data);
    }

    // Menyimpan data pasien baru
    public function store()
    {
        $rules = [
            'no_identitas' => 'required',
            'nama_pasien'  => 'required',
            'alamat'       => 'required',
            'no_telepon'   => 'required'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()
                ->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        $this->pasienModel->insert([
            'no_identitas' => $this->request->getPost('no_identitas'),
            'nama_pasien'  => $this->request->getPost('nama_pasien'),
            'alamat'       => $this->request->getPost('alamat'),
            'no_telepon'   => $this->request->getPost('no_telepon')
        ]);

        return redirect()->to('/pasien')
            ->with('success', 'Data pasien berhasil ditambahkan.');
    }

    // Menampilkan form edit pasien
    public function edit($id)
    {
        $pasien = $this->pasienModel->find($id);

        if (!$pasien) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound(
                'Data pasien tidak ditemukan.'
            );
        }

        $data = [
            'title'  => 'Edit Data Pasien',
            'pasien' => $pasien
        ];

        return view('pasien/edit', $data);
    }

    // Memperbarui data pasien
    public function update($id)
    {
        $pasien = $this->pasienModel->find($id);

        if (!$pasien) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound(
                'Data pasien tidak ditemukan.'
            );
        }

        $rules = [
            'no_identitas' => 'required',
            'nama_pasien'  => 'required',
            'alamat'       => 'required',
            'no_telepon'   => 'required'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()
                ->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        $this->pasienModel->update($id, [
            'no_identitas' => $this->request->getPost('no_identitas'),
            'nama_pasien'  => $this->request->getPost('nama_pasien'),
            'alamat'       => $this->request->getPost('alamat'),
            'no_telepon'   => $this->request->getPost('no_telepon')
        ]);

        return redirect()->to('/pasien')
            ->with('success', 'Data pasien berhasil diperbarui.');
    }

    // Menghapus data pasien
    public function delete($id)
    {
        $pasien = $this->pasienModel->find($id);

        if (!$pasien) {
            return redirect()->to('/pasien')
                ->with('error', 'Data pasien tidak ditemukan.');
        }

        try {
            $this->pasienModel->delete($id);

            return redirect()->to('/pasien')
                ->with('success', 'Data pasien berhasil dihapus.');
        } catch (\CodeIgniter\Database\Exceptions\DatabaseException $e) {
            return redirect()->to('/pasien')
                ->with('error', 'Data pasien tidak dapat dihapus karena masih memiliki data pendaftaran.');
        }
    }
}
