<?php
// Lokasi.php
defined('BASEPATH') OR exit('No direct script access allowed');

class Lokasi extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('M_lokasi');
        $this->load->library('form_validation');
    }

  public function input() {
    $this->form_validation->set_rules('nama_lokasi','Nama Lokasi','required');
    $this->form_validation->set_rules('latitude','Latitude','required');
    $this->form_validation->set_rules('longitude','Longitude','required');
    $this->form_validation->set_rules('alamat','Alamat','required');
    $this->form_validation->set_rules('kecamatan','Kecamatan','required');
    $this->form_validation->set_rules('npsn','npsn','required');
    $this->form_validation->set_rules('status','status','required');
    $this->form_validation->set_rules('nohp','No HP','required');

    if ($this->form_validation->run() == FALSE) {
        $data = [
            'judul' => 'Input Lokasi Sekolah Kec. Cilacap Tengah',
            'page' => 'lokasi/v_input_lokasi',
        ];
        $this->load->view('v_template', $data, false);
    } else {
        // Konfigurasi upload foto
$config['upload_path'] = FCPATH . 'assets/foto/';
        $config['allowed_types'] = 'jpg|jpeg|png';
        $config['max_size']      = 2048; // 2MB
        $config['file_name']     = time() . '_' . $_FILES['foto']['name'];

$this->load->library('upload');
$this->upload->initialize($config);

        $foto = '';
        if (!empty($_FILES['foto']['name'])) {
            if ($this->upload->do_upload('foto')) {
                $upload_data = $this->upload->data();
                $foto = $upload_data['file_name'];
            } else {
                $this->session->set_flashdata('pesan', 'Upload Foto Gagal: ' . $this->upload->display_errors());
                redirect('lokasi/input');
                return;
            }
        }

        // Simpan data lokasi
        $data = [
            'nama_lokasi' => $this->input->post('nama_lokasi'),
            'latitude'    => $this->input->post('latitude'),
            'longitude'   => $this->input->post('longitude'),
            'alamat'      => $this->input->post('alamat'),
            'kecamatan'   => $this->input->post('kecamatan'),
            'npsn'    => $this->input->post('npsn'),
            'status'      => $this->input->post('status'),
            'nohp'        => $this->input->post('nohp'),
            'foto'        => $foto
        ];

        $this->M_lokasi->input($data);
        $this->session->set_flashdata('pesan', "Data Berhasil Disimpan!!");
        redirect('lokasi/input');
    }
}


    public function pemetaan() {
        $data = [
            'judul' => 'Pemetaan Lokasi Sekolah Kec. Cilacap Tengah',
            'page' => 'lokasi/v_pemetaan_lokasi',
            'lokasi' => $this->M_lokasi->allData(),
        ];
        $this->load->view('v_template', $data, false);
    }



    public function polygon() {
        $data = [
            'judul' => 'Polygon',
            'page' => 'lokasi/v_polygon'
        ];
        $this->load->view('v_template', $data, false);
    }

     public function data() {
        $data = [
            'judul' => 'Data Sekolah Kec. Cilacap Tengah',
            'page' => 'lokasi/v_data',
            'lokasi' => $this->M_lokasi->allData(),
            
        ];
        $this->load->view('v_template', $data, false);
    }


    public function edit($id_lokasi) {
    $this->load->library('form_validation');
    $this->load->library('upload');

    $this->form_validation->set_rules('nama_lokasi','Nama Lokasi','required');
    $this->form_validation->set_rules('latitude','Latitude','required');
    $this->form_validation->set_rules('longitude','Longitude','required');
    $this->form_validation->set_rules('alamat','Alamat','required');
    $this->form_validation->set_rules('kecamatan','Kecamatan','required');
    $this->form_validation->set_rules('npsn','npsn','required');
    $this->form_validation->set_rules('status','status','required');
    $this->form_validation->set_rules('nohp','No HP','required');

    if ($this->form_validation->run() == FALSE) {
        $data = [
            'judul' => 'Edit Lokasi',
            'page' => 'lokasi/v_edit_lokasi',
            'lokasi' => $this->M_lokasi->detail($id_lokasi),
        ];
        $this->load->view('v_template', $data, false);
    } else {
        // Ambil data lokasi lama (untuk ambil foto sebelumnya)
        $lokasi_lama = $this->M_lokasi->detail($id_lokasi);
        $foto = $lokasi_lama->foto; // default: pakai foto lama

        // Jika ada upload file foto baru
        if (!empty($_FILES['foto']['name'])) {
            $config['upload_path']   = './assets/foto/';
            $config['allowed_types'] = 'jpg|jpeg|png';
            $config['max_size']      = 2048; // maksimal 2MB
            $config['file_name']     = time() . '_' . $_FILES['foto']['name'];

            $this->upload->initialize($config);

            if ($this->upload->do_upload('foto')) {
                $upload_data = $this->upload->data();
                $foto = $upload_data['file_name'];

                // Hapus foto lama jika ada
                if (!empty($lokasi_lama->foto) && file_exists('./assets/foto/' . $lokasi_lama->foto)) {
                    unlink('./assets/foto/' . $lokasi_lama->foto);
                }
            } else {
                // Jika upload gagal, kembalikan ke form edit dengan error
                $this->session->set_flashdata('pesan', $this->upload->display_errors('<p>', '</p>'));
                redirect('lokasi/edit/' . $id_lokasi);
                return;
            }
        }

        // Siapkan data untuk update
        $data = [
            'id_lokasi'    => $id_lokasi,
            'nama_lokasi'  => $this->input->post('nama_lokasi'),
            'latitude'     => $this->input->post('latitude'),
            'longitude'    => $this->input->post('longitude'),
            'alamat'       => $this->input->post('alamat'),
            'kecamatan'    => $this->input->post('kecamatan'),
            'npsn'     => $this->input->post('npsn'),
            'status'       => $this->input->post('status'),
            'nohp'         => $this->input->post('nohp'),
            'foto'         => $foto,
        ];

        // Simpan ke database
        $this->M_lokasi->edit($data);

        $this->session->set_flashdata('pesan', "Data Berhasil Di Edit!!");
        redirect('lokasi/pemetaan');
    }
}

    public function detail($id_lokasi) {
        $data = [
            'judul' => 'Detail Lokasi',
            'page' => 'lokasi/v_detail_lokasi',
            'lokasi' => $this->M_lokasi->detail($id_lokasi),
        ];
        $this->load->view('v_template', $data, false);
    }

    public function delete($id_lokasi) {
        $data = ['id_lokasi' => $id_lokasi];
        $this->M_lokasi->delete($data);
        $this->session->set_flashdata('pesan', "Data Berhasil Di Hapus!!");
        redirect('lokasi/pemetaan');
    }
}
