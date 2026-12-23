<?php

defined('BASEPATH') OR exit('No direct script access allowed');

class Ongkir2422500074_controller extends CI_Controller {
    public function __construct() 
    {
        parent::__construct();
        is_admin_logged_in();
        $this->load->model('Ongkir2422500074_model');
    }

    public function index() {
        $data['list_ongkir'] = $this->Ongkir2422500074_model->get_all();
        $this->load->view('administrator/templates/header');
        $this->load->view('administrator/templates/sidebar');
        $this->load->view('administrator/Ongkir2422500074/index', $data);
        $this->load->view('administrator/templates/footer');
    }

    public function tambah_ongkir()
	{
		$data['title'] = 'Tambah Ongkir';

		$this->form_validation->set_rules('nama_ekspedisi', 'Nama Ekspedisi', 'required');
		$this->form_validation->set_rules('jenis_layanan', 'Jenis Layanan', 'required');
		$this->form_validation->set_rules('tarif_per_kg', 'Tarif per Kg', 'required');
		$this->form_validation->set_rules('status', 'Status', 'required');
		if ($this->form_validation->run() !== FALSE) {
			$this->_simpan_ongkir();
		} else {
			$this->load->view('administrator/templates/header', $data);
			$this->load->view('administrator/templates/sidebar');
			$this->load->view('administrator/Ongkir2422500074/tambah_ongkir');
			$this->load->view('administrator/templates/footer');
		}
	}

    private function _simpan_ongkir()
	{
		$data = [
			'nama_ekspedisi074' => ucwords($this->input->post('nama_ekspedisi')),
			'jenis_layanan074' => ucwords($this->input->post('jenis_layanan')),
			'tarif_per_kg074' => ucwords($this->input->post('tarif_per_kg')),
			'status074' => ucwords($this->input->post('status'))
		];
		$simpan = $this->Ongkir2422500074_model->tambah($data);
		if ($simpan) {
			$this->session->set_flashdata('message', '
				<div class="alert alert-success d-flex align-items-center alert-dismissible fade show" role="alert">
					<svg class="bi flex-shrink-0 me-2" width="24" height="24" role="img" aria-label="Success:">
						<use xlink:href="#check-circle-fill" />
					</svg>
					<div>
						Berhasil menambahkan ongkir!!
					</div>
					<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
				</div>
			');
		} else {
			$this->session->set_flashdata('message', '
				<div class="alert alert-danger d-flex align-items-center alert-dismissible fade show" role="alert">
					<svg class="bi flex-shrink-0 me-2" width="24" height="24" role="img" aria-label="Danger:">
						<use xlink:href="#exclamation-triangle-fill" />
					</svg>
					<div>
						Gagal menambahkan ongkir!!
					</div>
					<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
				</div>
			');
		}
		redirect('administrator/ongkir');
	}

    public function hapus_ongkir($id)
	{
		// check apakah ada ongkir
		$ongkir = $this->Ongkir2422500074_model->get_by_id($id);
		if ($ongkir) {
			$hapus = $this->Ongkir2422500074_model->hapus($id);
			if ($hapus) {
				$this->session->set_flashdata('message', '
					<div class="alert alert-success d-flex align-items-center alert-dismissible fade show" role="alert">
						<svg class="bi flex-shrink-0 me-2" width="24" height="24" role="img" aria-label="Success:">
							<use xlink:href="#check-circle-fill" />
						</svg>
						<div>
							Berhasil menghapus ongkir!!
						</div>
						<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
					</div>
				');
			} else {
				$this->session->set_flashdata('message', '
					<div class="alert alert-danger d-flex align-items-center alert-dismissible fade show" role="alert">
						<svg class="bi flex-shrink-0 me-2" width="24" height="24" role="img" aria-label="Danger:">
							<use xlink:href="#exclamation-triangle-fill" />
						</svg>
						<div>
							Gagal menghapus ongkir!!
						</div>
						<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
					</div>
				');
			}
			redirect('administrator/ongkir');
		} else {
			$this->session->set_flashdata('message', '
				<div class="alert alert-danger d-flex align-items-center alert-dismissible fade show" role="alert">
					<svg class="bi flex-shrink-0 me-2" width="24" height="24" role="img" aria-label="Danger:">
						<use xlink:href="#exclamation-triangle-fill" />
					</svg>
					<div>
						Ongkir tidak ditemukan!!
					</div>
					<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
				</div>
			');
			redirect('administrator/ongkir');
		}
	}

    public function ubah_ongkir($id)
    {
        // check dulu apakah id dengan ongkir ada?
        $ongkir = $this->Ongkir2422500074_model->get_by_id($id);
        if ($ongkir) {
            $this->form_validation->set_rules('nama_ekspedisi', 'Nama Ekspedisi', 'required');
            $this->form_validation->set_rules('jenis_layanan', 'Jenis Layanan', 'required');
            $this->form_validation->set_rules('tarif_per_kg', 'Tarif per Kg', 'required');
            $this->form_validation->set_rules('status', 'Status', 'required');
            if ($this->form_validation->run() !== FALSE) {
                $this->__ubah_ongkir($id);
            } else {
                $data['title'] = 'Ubah Ongkir';
                $data['ongkir'] = $ongkir;
                $this->load->view('administrator/templates/header', $data);
                $this->load->view('administrator/templates/sidebar');
                $this->load->view('administrator/Ongkir2422500074/ubah_ongkir', $data);
                $this->load->view('administrator/templates/footer');
            }
        } else {
            $this->session->set_flashdata('message', '
                <div class="alert alert-danger d-flex align-items-center alert-dismissible fade show" role="alert">
                    <svg class="bi flex-shrink-0 me-2" width="24" height="24" role="img" aria-label="Danger:">
                        <use xlink:href="#exclamation-triangle-fill" />
                    </svg>
                    <div>
                        Ongkir tidak ditemukan!!
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            ');
            redirect('administrator/ongkir');
        }
    }

    private function __ubah_ongkir($id)
    {
        $data = [
            'nama_ekspedisi074' => ucwords($this->input->post('nama_ekspedisi')),
            'jenis_layanan074' => ucwords($this->input->post('jenis_layanan')),
            'tarif_per_kg074' => $this->input->post('tarif_per_kg'),
            'status074' => ucwords($this->input->post('status'))
        ];
        $ubah = $this->Ongkir2422500074_model->ubah($data, $id);
        if ($ubah) {
            $this->session->set_flashdata('message', '
                <div class="alert alert-success d-flex align-items-center alert-dismissible fade show" role="alert">
                    <svg class="bi flex-shrink-0 me-2" width="24" height="24" role="img" aria-label="Success:">
                        <use xlink:href="#check-circle-fill" />
                    </svg>
                    <div>
                        Berhasil mengubah ongkir!!
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            ');
        } else {
            $this->session->set_flashdata('message', '
                <div class="alert alert-danger d-flex align-items-center alert-dismissible fade show" role="alert">
                    <svg class="bi flex-shrink-0 me-2" width="24" height="24" role="img" aria-label="Danger:">
                        <use xlink:href="#exclamation-triangle-fill" />
                    </svg>
                    <div>
                        Gagal mengubah ongkir!!
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            ');
        }
        redirect('administrator/ongkir');
    }
}