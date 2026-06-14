<?php
namespace App\Controllers\App;

use RecursiveIteratorIterator;
use RecursiveDirectoryIterator;
use App\Models\Folder_model;
use App\Models\File_model;

class Resources extends AppBaseController
{
    protected $folder_model;
    protected $file_model;

    public function __construct()
    {
        parent::__construct();
        $this->folder_model = new Folder_model();
        $this->file_model = new File_model();
    }

    protected function formatFolderSize($path)
    {
        if (!is_dir($path)) return '0 bytes';
        
        $size = 0;
        foreach (new RecursiveIteratorIterator(new RecursiveDirectoryIterator($path)) as $file) {
            $size += $file->getSize();
        }
        
        if ($size >= 1073741824) {
            return round($size / 1073741824, 2) . ' GB';
        } elseif ($size >= 1048576) {
            return round($size / 1048576, 2) . ' MB';
        } elseif ($size >= 1024) {
            return round($size / 1024, 2) . ' KB';
        }
        return $size . ' bytes';
    }

    public function client()
    {
        return $this->index();
    }

    public function index($folder_id = null)
    {

        // echo is_client(); exit;
        $this->data['folder_id'] = $folder_id;
        $this->data['current_folder'] = null;
        $this->data['folders'] = [];
        $this->data['files'] = [];

        if ($folder_id === null) {
            // Show root-level folders
            $folder_where = ['parent_id' => 0];
            $file_where = ['folder_id' => 0];
            if(is_client()){
                $folder_where['user_type'] = '1';
                $file_where['user_type'] = '1';
            } elseif(is_consultant()){
                $folder_where['user_type'] = '2';
                $file_where['user_type'] = '2';
            }
            $this->data['folders'] = $this->folder_model->get($folder_where, ['id', 'name'])->getResultArray();
            $this->data['files'] = $this->file_model->get($file_where, ['id', 'name', 'type', 'size', 'created_at'])->getResultArray();
        } else {
            $folder_where = ['parent_id' => $folder_id];
            $file_where = ['folder_id' => $folder_id];
            if(is_client()){
                $folder_where['user_type'] = '1';
                $file_where['user_type'] = '1';
            } elseif(is_consultant()){
                $folder_where['user_type'] = '2';
                $file_where['user_type'] = '2';
            }

            // print_r($folder_where); exit;
            // Show subfolders and files inside a clicked folder
            $this->data['current_folder'] = $this->folder_model->get(['id' => $folder_id], ['id', 'name'])->getRowArray();
            $this->data['folders'] = $this->folder_model->get($folder_where, ['id', 'name'])->getResultArray();
            $this->data['files'] = $this->file_model->get($file_where, ['id', 'name', 'type', 'size', 'created_at'])->getResultArray();
            
            
            // Add formatted file sizes
            foreach ($this->data['files'] as &$file) {
                $file['formatted_size'] = $this->formatSize($file['size']);
            }
        }

        $this->data['page_title'] = 'Resources' . ($this->data['current_folder'] ? ' - ' . $this->data['current_folder']['name'] : '');
        $this->data['page_name'] = 'Resources/index';

        return view('App/index', $this->data);
    }

    public function ajax_add($folder_id = null)
    {
        $data['parent_id'] = $folder_id; //assigning current folder_id to parent_id
        echo view('App/Resources/ajax_add', $data);
    }
    // ADD FOLDER
    public function add_folder()
    {
        if ($this->request->getMethod() === 'post') {
            $name = $this->request->getPost('name');
            $parent_id = $this->request->getPost('parent_id');
    
            $data = [
                'name'        => $name,
                'parent_id'   => $parent_id,
                // 'user_type'   => is_consultant() ? 2 : (is_client() ? 1 : null),
                'user_type'   => 1,
                'created_at'  => date('Y-m-d H:i:s'),
                'created_by'  => get_user_id(),
            ];
    
            if ($this->folder_model->add($data)) {
                session()->setFlashdata('message_success', 'Folder added successfully!');
            } else {
                session()->setFlashdata('message_danger', 'Something went wrong!');
            }
    
            return redirect()->to(base_url('app/resources/index/' . $parent_id));
        }
    }

    
     public function delete_folder($id)
    {
        $folder = $this->folder_model->get(['id'=>$id])->getRowArray();
        $parent_id = $folder['parent_id']??'';
        if ($id > 0) {
            if ($this->folder_model->remove(['id' => $id])) {
                session()->setFlashdata('message_success', "Folder Deleted Successfully!");
            } else {
                session()->setFlashdata('message_danger', "Something went wrong! Try Again");
            }
        } else {
            session()->setFlashdata('message_danger', "Something went wrong! Try Again");
        }

        return redirect()->to(base_url('app/resources/index/'. ($parent_id ?? '')));
    }
    
    public function ajax_rename($id)
    {
        $folder = $this->folder_model->get(['id' => $id])->getRowArray();
        $data = [
            'folder' => $folder,
            'is_edit' => true       //flag to handle form logic in the modal
        ];
        
        echo view('App/Resources/ajax_add',$data); //reuse same view OF ADD
    }
    
    public function rename_folder($id = null)
    {
        if ($this->request->getMethod() === 'post') {
            $name = $this->request->getPost('name');
            $parent_id = $this->request->getPost('parent_id');
    
            $data = [
                'name'       => $name,
                'updated_at' => date('Y-m-d H:i:s'),
                'updated_by' => get_user_id(),
            ];
    
            if ($this->folder_model->edit($data, ['id' => $id])) {
                session()->setFlashdata('message_success', 'Folder renamed successfully!');
            } else {
                session()->setFlashdata('message_danger', 'Something went wrong!');
            }
    
            if ($parent_id && $parent_id != 0) {
                return redirect()->to(base_url('app/resources/index/' . $parent_id));
            } else {
                return redirect()->to(base_url('app/resources/index'));
            }

        }
    }
    
    // ADD FILE
    public function ajax_add_file($folder_id = null)
    {
        $data['folder_id'] = $folder_id ?? 0;
        return view('App/Resources/ajax_add_file', $data);
    }

    public function add_file()
    {
        if ($this->request->getMethod() === 'post') {
            $folder_id = $this->request->getPost('folder_id');
            $file_info = $this->upload_file('resources', 'file');
    
            if ($file_info) {
                $data = [
                    'folder_id'   => $folder_id,
                    'name'        => $this->request->getFile('file')->getClientName(),
                    'size'        => $this->request->getFile('file')->getSize(),
                    // 'user_type'   => is_consultant() ? 2 : (is_client() ? 1 : null),
                    'user_type'   => 1,
                    'type'        => $file_info['file_type'],
                    'path'        => $file_info['file'],
                    'created_at'  => date('Y-m-d H:i:s'),
                    'created_by'  => get_user_id(), // assuming helper
                ];
    
                if ($this->file_model->add($data)) {
                    session()->setFlashdata('message_success', 'File uploaded successfully!');
                } else {
                    session()->setFlashdata('message_danger', 'Failed to save file info to DB.');
                }
            } else {
                session()->setFlashdata('message_danger', 'File upload failed or disallowed type.');
            }
    
            return redirect()->to(base_url('app/resources/index/' . $folder_id));
        }
    }
    
    public function ajax_view_file($id){
        $this->data['view_data'] = $this->file_model->get(['id' => $id])->getRowArray();
        echo view('App/Resources/ajax_file_view', $this->data);
        
    }
    
    public function delete_file($id)
    {
        $file = $this->file_model->get(['id'=>$id])->getRowArray();
        $file_id = $file['id'];
        // $file = $this->file_model->get(['id'=>$id])->getRowArray();
        $folder_id = $file['folder_id'];
        if ($id > 0) {
            if ($this->file_model->remove(['id' => $file_id])) {
                session()->setFlashdata('message_success', "File Deleted Successfully!");
            } else {
                session()->setFlashdata('message_danger', "Something went wrong! Try Again");
            }
        } else {
            session()->setFlashdata('message_danger', "Something went wrong! Try Again");
        }

        return redirect()->to(base_url('app/resources/index/'. ($folder_id ?? '')));
    }

//     public function view($file_id)
// {
//     $file = $this->file_model->get(['id' => $file_id])->getRowArray();
//     if (!$file) return redirect()->back()->with('error', 'File not found');

//     $file_path = WRITEPATH . 'uploads/' . $file['path'];
//     $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));

//     // For viewable files (images/PDFs)
//     if (in_array($ext, ['jpg', 'jpeg', 'png', 'gif', 'pdf'])) {
//         return view('App/Resources/preview', [
//             'file_url' => base_url('writable/uploads/' . $file['path']),
//             'file_name' => $file['name'],
//             'file_type' => $ext
//         ]);
//     }
    
//     // For non-viewable files - force download
//     return $this->response->download($file_path, null);
// }



    protected function formatSize($bytes)
    {
        if ($bytes >= 1073741824) {
            return round($bytes / 1073741824, 2) . ' GB';
        } elseif ($bytes >= 1048576) {
            return round($bytes / 1048576, 2) . ' MB';
        } elseif ($bytes >= 1024) {
            return round($bytes / 1024, 2) . ' KB';
        }
        return $bytes . ' bytes';
    }
}