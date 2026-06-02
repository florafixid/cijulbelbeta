<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Kategori extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('Kategori_model'); // kita akan buat modelnya
        $this->load->library('form_validation');
        // Cek login (opsional, sesuaikan dengan auth Anda)
        if (!$this->session->userdata('username')) {
            redirect('auth/login');
        }
    }

    public function index() {
        $data['kategori'] = $this->Kategori_model->get_all();
        $this->load->view('kategori/index', $data);
    }

    public function tambah() {
        $this->load->view('kategori/tambah');
    }

    public function simpan() {
        $this->form_validation->set_rules('nama_kategori', 'Nama Kategori', 'required');
        if ($this->form_validation->run() == FALSE) {
            $this->session->set_flashdata('error', validation_errors());
            redirect('kategori/tambah');
        } else {
            $data = array('nama_kategori' => $this->input->post('nama_kategori'));
            if ($this->Kategori_model->insert($data)) {
                $this->session->set_flashdata('success', 'Kategori berhasil ditambahkan');
            } else {
                $this->session->set_flashdata('error', 'Gagal menambahkan kategori');
            }
            redirect('kategori');
        }
    }

    public function edit($id) {
        $data['kategori'] = $this->Kategori_model->get_by_id($id);
        if (empty($data['kategori'])) {
            show_404();
        }
        $this->load->view('kategori/edit', $data);
    }

    public function update() {
        $id = $this->input->post('id');
        $this->form_validation->set_rules('nama_kategori', 'Nama Kategori', 'required');
        if ($this->form_validation->run() == FALSE) {
            $this->session->set_flashdata('error', validation_errors());
            redirect('kategori/edit/'.$id);
        } else {
            $data = array('nama_kategori' => $this->input->post('nama_kategori'));
            if ($this->Kategori_model->update($id, $data)) {
                $this->session->set_flashdata('success', 'Kategori berhasil diupdate');
            } else {
                $this->session->set_flashdata('error', 'Gagal update kategori');
            }
            redirect('kategori');
        }
    }

    public function hapus($id) {
        if ($this->Kategori_model->delete($id)) {
            $this->session->set_flashdata('success', 'Kategori berhasil dihapus');
        } else {
            $this->session->set_flashdata('error', 'Gagal menghapus kategori');
        }
        redirect('kategori');
    }
}
?>