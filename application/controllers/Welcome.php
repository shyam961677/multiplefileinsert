<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Welcome extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->model('Upload_model');
        $this->load->library('upload');
    }

    public function index()
    {
        $this->load->view('index');
    }

    public function multiple_upload()
    {
        if (!isset($_FILES['files']) || empty($_FILES['files']['name'][0])) {
            $this->session->set_flashdata('error', 'Please select at least one file.');
            redirect(base_url('welcome'));
        }

        $upload_path = FCPATH . 'uploads/';

        if (!is_dir($upload_path)) {
            mkdir($upload_path, 0777, TRUE);
        }

        $config = [
            'upload_path'   => $upload_path,
            'allowed_types' => 'jpg|jpeg|png|gif|pdf|doc|docx',
            'max_size'      => 2048,
            'encrypt_name'  => TRUE,
            'remove_spaces' => TRUE
        ];

        $files = $_FILES['files'];
        $count = count($files['name']);

        $uploaded_count = 0;
        $errors = [];

        for ($i = 0; $i < $count; $i++) {

            // Skip empty slots
            if (empty($files['name'][$i])) {
                continue;
            }

            $_FILES['file'] = [
                'name'     => $files['name'][$i],
                'type'     => $files['type'][$i],
                'tmp_name' => $files['tmp_name'][$i],
                'error'    => $files['error'][$i],
                'size'     => $files['size'][$i]
            ];

            $this->upload->initialize($config);

            if ($this->upload->do_upload('file')) {

                $uploadData = $this->upload->data();
                $data = [
                    'file_name'     => $uploadData['file_name'],
                    'original_name' => $uploadData['orig_name'],
                    'file_type'     => $uploadData['file_type'],
                    'file_size'     => $uploadData['file_size'],
                    'created_at'    => date('Y-m-d H:i:s')
                ];

                $this->Upload_model->insert_file($data);
                $uploaded_count++;

            } else {
                foreach ($this->upload->error_array as $error) {
                    $errors[] = htmlspecialchars($error, ENT_QUOTES, 'UTF-8');
                }
            }
        }

        if ($uploaded_count > 0 && empty($errors)) {
            $this->session->set_flashdata('success', $uploaded_count . ' file(s) uploaded successfully.');
            redirect(base_url('welcome/list_files'));
        } elseif ($uploaded_count > 0 && !empty($errors)) {
            $this->session->set_flashdata('warning', $uploaded_count . ' file(s) uploaded, but ' . count($errors) . ' failed.');
            $this->session->set_flashdata('errors', $errors);
            redirect(base_url('welcome'));

        } else {
            $this->session->set_flashdata('error', 'Upload failed: ' . implode(', ', $errors));
            redirect(base_url('welcome'));
        }

    }


    public function list_files()
    {
        $data = array();
        $data['files'] = $this->Upload_model->get_files();
        $this->load->view('list_files', $data);
    }

    public function delete_file()
    {
        $id = $this->input->post('id');
        $file_name = $this->input->post('file_name');

        if (!$id || !$file_name) {
            $this->session->set_flashdata('error', 'Invalid file.');
            redirect('welcome/list_files');
        }

        $file_path = FCPATH . 'uploads/' . $file_name;

        if (file_exists($file_path)) {
            unlink($file_path);
        }

        $this->Upload_model->delete_file($id);

        $this->session->set_flashdata('success', 'File deleted successfully.');
        redirect('welcome/list_files');
    }
}