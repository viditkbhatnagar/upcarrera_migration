<?php

namespace App\Controllers;

use CodeIgniter\Controller;
use CodeIgniter\HTTP\CLIRequest;
use CodeIgniter\HTTP\IncomingRequest;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Psr\Log\LoggerInterface;

/**
 * Class BaseController
 *
 * BaseController provides a convenient place for loading components
 * and performing functions that are needed by all your controllers.
 * Extend this class in any new controllers:
 *     class Home extends BaseController
 *
 * For security be sure to declare any new methods as protected or private.
 */
abstract class BaseController extends Controller
{
    /**
     * Instance of the main Request object.
     *
     * @var CLIRequest|IncomingRequest
     */
    protected $request;

    /**
     * An array of helpers to be loaded automatically upon
     * class instantiation. These helpers will be available
     * to all other controllers that extend BaseController.
     *
     * @var array
     */
    protected $helpers = [];

    /**
     * Be sure to declare properties for any property fetch you initialized.
     * The creation of dynamic property is deprecated in PHP 8.2.
     */
    // protected $session;

    /**
     * @return void
     */
    public function initController(RequestInterface $request, ResponseInterface $response, LoggerInterface $logger)
    {
        // Do Not Edit This Line
        parent::initController($request, $response, $logger);

        // Preload any models, libraries, etc, here.

        // E.g.: $this->session = \Config\Services::session();
    }

    public function upload_file($upload_folder, $file_name, $allowed_types = null, $full_url = true)
    {
        $file = $this->request->getFile($file_name);
        // log_message('error','$answer_files : '.print_r($file,true));

        if ($file === null) {
            throw new \RuntimeException('No file uploaded with name: ' . $file_name);
        }


        if ($file->isValid() && !$file->hasMoved()) {
            $fileExt = $file->getClientExtension();

            // Check if file type is allowed
            if (!is_null($allowed_types) && !in_array($fileExt, $allowed_types)) {
                log_message('error', 'Disallowed file type: ' . $fileExt);
                return false;
            }
            
            // NEW
            if ($fileExt == 'pdf') {
                $return['file_type'] = 'pdf';
            } elseif (in_array($fileExt, ['mp3', 'aac'])) {
                $return['file_type'] = 'audio';
            } elseif (in_array($fileExt, ['xls', 'xlsx'])) {
                $return['file_type'] = 'excel';
            } elseif ($fileExt == 'csv') {
                $return['file_type'] = 'csv';
            } else {
                $return['file_type'] = 'image';
            }

            $uploadPath = WRITEPATH.'uploads/' . $upload_folder . '/' . date("Ym");
            if (!is_dir($uploadPath)) {
                mkdir($uploadPath, 0777, true);
            }

            // Set file upload options
            $file->move($uploadPath, $file->getRandomName());

            if ($full_url) {
                $return['file'] = 'uploads/' . $upload_folder . '/' . date("Ym") . '/' . $file->getName();
            } else {
                $return['file'] = date("Ym") . '/' . $file->getName();
            }

            return $return;
        } else {
            // Handle error
            log_message('error', $file->getErrorString().'('.$file->getError().')');
            return false;
        }
    }
    
    public function upload_file_multiple($upload_folder, $file_name, $allowed_types = null, $full_url = true): array
    {
        $files = $this->request->getFiles($file_name);
        $return = [];
        // log_message('error','$answer_files : '.print_r($files[$file_name],true));
        if (isset($files[$file_name]) && !empty($files[$file_name])) {
            // UPLOAD FILE
            $uploadPath = WRITEPATH . 'uploads/' . $upload_folder . '/' . date("m-Y") . '/' . date('W');
            if (!is_dir($uploadPath)) {
                mkdir($uploadPath, 0777, true);
            }
    
            // Handle multiple file uploads
            foreach ($files[$file_name] as $file) {
                $fileInfo = [
                    'file' => '',
                    'status' => false,
                    'file_type' => '',
                ];
    
                if ($file->isValid() && !$file->hasMoved()) {
                    $fileExt = $file->getClientExtension();
    
                    if ($fileExt == 'pdf') {
                        $fileInfo['file_type'] = 'pdf';
                    } elseif (in_array($fileExt, ['mp3', 'ogg', 'aac', 'wav', 'm4a', 'wma'])) {
                        $fileInfo['file_type'] = 'audio';
                    } elseif (in_array($fileExt, ['xls', 'xlsx'])) {
                        $fileInfo['file_type'] = 'excel';
                    } elseif ($fileExt == 'csv') {
                        $fileInfo['file_type'] = 'csv';
                    } else {
                        $fileInfo['file_type'] = 'image';
                    }
    
                    // Check if file type is allowed
                    if (!is_null($allowed_types) && !in_array($fileExt, $allowed_types)) {
                        log_message('error', 'Disallowed file type: ' . $fileExt);
                        continue;
                    }
    
                    // Move file to the upload path
                    $file->move($uploadPath, $file->getRandomName());
    
                    if ($full_url) {
                        $fileInfo['file'] = 'uploads/' . $upload_folder . '/' . date("m-Y") . '/' . date('W') . '/' . $file->getName();
                    } else {
                        $fileInfo['file'] = date("mY") . '/' . date('W') . '/' . $file->getName();
                    }
    
                    $fileInfo['status'] = true;
                } else {
                    // Handle error
                    log_message('error', $file->getErrorString() . '(' . $file->getError() . ')');
                }
    
                $return[] = $fileInfo;
            }
        }
    
        return $return;
    }

    
    public function bulk_upload_file($upload_folder, $file_name, $allowed_types = null, $full_url = true)
    {
        $file = $this->request->getFile($file_name);
    
        if ($file === null) {
            throw new \RuntimeException('No file uploaded with name: ' . $file_name);
        }
    
        if ($file->isValid() && !$file->hasMoved()) {
            $fileExt = $file->getClientExtension();
    
            // Check if file type is allowed
            if (!is_null($allowed_types) && !in_array($fileExt, $allowed_types)) {
                log_message('error', 'Disallowed file type: ' . $fileExt);
                return ['error' => 'Disallowed file type'];
            }
    
            $fileType = '';
            if ($fileExt == 'pdf') {
                $fileType = 'pdf';
            } elseif (in_array($fileExt, ['mp3', 'aac'])) {
                $fileType = 'audio';
            } elseif (in_array($fileExt, ['xls', 'xlsx'])) {
                $fileType = 'excel';
            } elseif ($fileExt == 'csv') {
                $fileType = 'csv';
            } else {
                $fileType = 'image';
            }
    
            $uploadPath = WRITEPATH . 'uploads/' . $upload_folder . '/' . date("Ym");
            if (!is_dir($uploadPath)) {
                mkdir($uploadPath, 0777, true);
            }
    
            // Set file upload options
            $file->move($uploadPath, $file->getRandomName());
    
            $return = [
                'file_type' => $fileType,
                'file' => $full_url
                    ? 'uploads/' . $upload_folder . '/' . date("Ym") . '/' . $file->getName()
                    : date("Ym") . '/' . $file->getName()
            ];
    
            return $return;
        } else {
            // Handle error
            log_message('error', $file->getErrorString() . '(' . $file->getError() . ')');
            return ['error' => $file->getErrorString()];
        }
    }
    
    //create slug
    public	function create_slug($string){
       $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '_', $string)));
       return $slug;
    }
    
    //show construction page 
    public	function construction_page(){
        echo view('App/_parts/under_construction', $this->data);
    }
     
    public function custom_upload_file($folder, $file, $allowed_types = null)
    {
        if ($file->isValid() && !$file->hasMoved()) {
            $fileExt = $file->getClientExtension();
    
            if (!is_null($allowed_types) && !in_array($fileExt, $allowed_types)) {
                log_message('error', 'Disallowed file type: ' . $fileExt);
                return false;
            }
    
            $uploadPath = WRITEPATH . 'uploads/' . $folder . '/' . date("Ym");
            if (!is_dir($uploadPath)) {
                mkdir($uploadPath, 0777, true);
            }
    
            // Move the file
            $fileName = $file->getRandomName();
            $file->move($uploadPath, $fileName);
    
            // Return file path
            return [
                'file' => 'uploads/' . $folder . '/' . date("Ym") . '/' . $fileName,
                'file_type' => $fileExt,
            ];
    
            $return['file'] = 'uploads/' . $folder . '/' . date("Ym") . '/' . $file->getName();
        } else {
            log_message('error', $file->getErrorString() . '(' . $file->getError() . ')');
            return false;
        }
    }
    
    public function upload_base64_image($upload_folder, $base64_image)
    {
        // Check if base64 image is provided
        if (empty($base64_image)) {
            throw new \RuntimeException('No base64 image data provided.');
        }
    
        // Decode base64 image
        $imageData = base64_decode(preg_replace('#^data:image/\w+;base64,#i', '', $base64_image));
        if ($imageData === false) {
            throw new \RuntimeException('Invalid base64 image data.');
        }
    
        // Set upload path
        $uploadPath = WRITEPATH . 'uploads/' . $upload_folder . '/' . date("Ym");
        if (!is_dir($uploadPath)) {
            mkdir($uploadPath, 0777, true);
        }
    
        // Generate unique file name
        $fileName = uniqid('image_', true) . '.jpg';
        $filePath = $uploadPath . '/' . $fileName;
    
        // Save image to file
        if (file_put_contents($filePath, $imageData)) {
            return [
                'file' => 'uploads/' . $upload_folder . '/' . date("Ym") . '/' . $fileName,
                'file_type' => 'image',
            ];
        } else {
            throw new \RuntimeException('Failed to save the image.');
        }
    }


}
