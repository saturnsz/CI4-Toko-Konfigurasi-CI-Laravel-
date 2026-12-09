<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\KaryawanModel;

class KaryawanController extends BaseController
{
    // Mengaktifkan helper 'form' agar fungsi validation_list_errors() bisa dipakai di View
    protected $helpers = ['form'];

    public function index()
    {
        $model = new KaryawanModel();
        $search = $this->request->getGet('search');
        $tmp_lahir = $this->request->getGet('tmp_lahir');

        // Mengambil daftar tempat lahir unik untuk dropdown filter
        $kotaModel = new KaryawanModel();
        $list_kota = $kotaModel->select('tmp_lahir')->distinct()->findAll();

        // Filter pencarian nama atau alamat (dikelompokkan dengan groupStart/groupEnd)
        if ($search) {
            $model->groupStart()
                ->like('nama', $search)
                ->orLike('alamat', $search)
                ->groupEnd();
        }

        // Filter berdasarkan kota tempat lahir
        if ($tmp_lahir) {
            $model->where('tmp_lahir', $tmp_lahir);
        }

        // Hitung nomor urut untuk pagination
        $currentPage = $this->request->getGet('page') ? (int) $this->request->getGet('page') : 1;
        $perPage = 5;
        $nomor = 1 + ($perPage * ($currentPage - 1));

        $data = [
            'title' => 'Data Karyawan',
            'karyawan' => $model->orderBy('id', 'DESC')->paginate($perPage),
            'pager' => $model->pager,
            'list_kota' => $list_kota,
            'search' => $search,
            'tmp_lahir' => $tmp_lahir,
            'nomor' => $nomor,
        ];

        return view('karyawan/index', $data);
    }

    public function create()
    {
        $data = [
            'title' => 'Tambah Data Karyawan',
        ];
        return view('karyawan/create', $data);
    }

    public function store()
    {
        // Aturan validasi + pesan error custom Bahasa Indonesia
        $rules = [
            'nama' => [
                'rules' => 'required|min_length[3]|max_length[100]',
                'errors' => [
                    'required' => 'Nama karyawan wajib diisi.',
                    'min_length' => 'Nama karyawan minimal 3 karakter.',
                ],
            ],
            'tmp_lahir' => [
                'rules' => 'required|max_length[100]',
                'errors' => [
                    'required' => 'Tempat lahir wajib diisi.',
                ],
            ],
            'tgl_lahir' => [
                'rules' => 'required|valid_date',
                'errors' => [
                    'required' => 'Tanggal lahir wajib diisi.',
                    'valid_date' => 'Format tanggal lahir tidak valid.',
                ],
            ],
            'alamat' => [
                'rules' => 'required|max_length[255]',
                'errors' => [
                    'required' => 'Alamat wajib diisi.',
                ],
            ],
            'no_hp' => [
                'rules' => 'required|numeric|min_length[10]|max_length[15]',
                'errors' => [
                    'required' => 'Nomor HP wajib diisi.',
                    'numeric' => 'Nomor HP harus berupa angka.',
                    'min_length' => 'Nomor HP minimal 10 digit.',
                    'max_length' => 'Nomor HP maksimal 15 digit.',
                ],
            ],
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput();
        }

        $model = new KaryawanModel();
        $model->save([
            'nama' => $this->request->getPost('nama'),
            'tmp_lahir' => $this->request->getPost('tmp_lahir'),
            'tgl_lahir' => $this->request->getPost('tgl_lahir'),
            'alamat' => $this->request->getPost('alamat'),
            'no_hp' => $this->request->getPost('no_hp'),
        ]);

        return redirect()->to('/karyawan')
            ->with('success', 'Data Karyawan Berhasil Ditambahkan');
    }

    public function show($id)
    {
        $model = new KaryawanModel();
        $data = [
            'title' => 'Detail Karyawan',
            'karyawan' => $model->find($id),
        ];

        return view('karyawan/detail', $data);
    }

    public function edit($id)
    {
        $model = new KaryawanModel();
        $data = [
            'title' => 'Edit Data Karyawan',
            'karyawan' => $model->find($id),
        ];

        return view('karyawan/edit', $data);
    }

    public function update($id)
    {
        $rules = [
            'nama' => [
                'rules' => 'required|min_length[3]|max_length[100]',
                'errors' => [
                    'required' => 'Nama karyawan wajib diisi.',
                    'min_length' => 'Nama karyawan minimal 3 karakter.',
                ],
            ],
            'tmp_lahir' => [
                'rules' => 'required|max_length[100]',
                'errors' => [
                    'required' => 'Tempat lahir wajib diisi.',
                ],
            ],
            'tgl_lahir' => [
                'rules' => 'required|valid_date',
                'errors' => [
                    'required' => 'Tanggal lahir wajib diisi.',
                    'valid_date' => 'Format tanggal lahir tidak valid.',
                ],
            ],
            'alamat' => [
                'rules' => 'required|max_length[255]',
                'errors' => [
                    'required' => 'Alamat wajib diisi.',
                ],
            ],
            'no_hp' => [
                'rules' => 'required|numeric|min_length[10]|max_length[15]',
                'errors' => [
                    'required' => 'Nomor HP wajib diisi.',
                    'numeric' => 'Nomor HP harus berupa angka.',
                    'min_length' => 'Nomor HP minimal 10 digit.',
                    'max_length' => 'Nomor HP maksimal 15 digit.',
                ],
            ],
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput();
        }

        $model = new KaryawanModel();
        $model->update($id, [
            'nama' => $this->request->getPost('nama'),
            'tmp_lahir' => $this->request->getPost('tmp_lahir'),
            'tgl_lahir' => $this->request->getPost('tgl_lahir'),
            'alamat' => $this->request->getPost('alamat'),
            'no_hp' => $this->request->getPost('no_hp'),
        ]);

        return redirect()->to('/karyawan')
            ->with('success', 'Data Karyawan Berhasil Diupdate');
    }

    public function delete($id)
    {
        $model = new KaryawanModel();
        $model->delete($id);

        return redirect()->to('/karyawan')
            ->with('success', 'Data Karyawan Berhasil Dihapus');
    }
}