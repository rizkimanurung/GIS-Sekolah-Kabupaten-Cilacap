<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class M_user extends CI_Model {

    public function login($username, $password)
    {
        return $this->db->get_where('tbl_user', [
            'username' => $username,
            'password' => md5($password)
        ])->row();
    }

}
