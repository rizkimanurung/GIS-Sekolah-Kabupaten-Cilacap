<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Auth extends CI_Controller {

   public function __construct()
{
    parent::__construct();
    $this->load->model('M_user');
    $this->load->model('M_lokasi');
}

public function index()
{
    $data['lokasi'] = $this->M_lokasi->get_all(); // pastikan nama model sesuai, M_lokasi bukan Lokasi_model
    $this->load->view('login', $data);
}


    public function login()
    {
        $this->form_validation->set_rules('username', 'Username', 'required');
        $this->form_validation->set_rules('password', 'Password', 'required');

        if ($this->form_validation->run() == FALSE) {
            $this->load->view('v_login');
        } else {
            $username = $this->input->post('username');
            $password = $this->input->post('password');

            $user = $this->M_user->login($username, $password);

            if ($user) {
                $data = [
                    'id' => $user->id,
                    'username' => $user->username,
                    'nama' => $user->nama,
                    'level' => $user->level,
                    'logged_in' => TRUE
                ];
                $this->session->set_userdata($data);
                redirect('lokasi/pemetaan');
            } else {
                $this->session->set_flashdata('error', 'Username atau Password salah!');
                redirect('auth/login');
            }
        }
    }

    public function logout()
    {
        $this->session->sess_destroy();
        redirect('auth/login');
    }
}
