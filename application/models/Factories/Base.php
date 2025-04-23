<?php

use \Doctrine\ORM\EntityManager;

namespace Factories;

class FactoryException extends \Exception
{
	public function __construct($message = "Um erro desconhecido ocorreu", $code = 100)
	{
		$this->message = $message;
		$this->code    = $code;
	}
}

abstract class Base
{

	protected $object;
	protected $em;	
	protected $changes;
	protected $repository;
	protected $oldObject;
	protected $params;
	protected $CI;
	protected $isEditing;

	public function getObject(){
		return $this->object;
	}

	public function throwAException($message = "", $code = 100){

		throw new FactoryException($message, $code);
	}

	public function getChanges()
	{
		return $this->changes;
	}

	public function post($field){
		return $this->CI->input->post($field);
	}

	public function setChanges()
	{

		$this->changes = array();

		$uow = $this->em->getUnitOfWork();
		$uow->computeChangeSets();
		$this->changes = $uow->getEntityChangeSet($this->object);
		
		return;
	}

	public function __construct($id = null)
	{

		$this->CI = & get_instance();
		$this->em = $this->CI->doctrine->em;
		
		if($this->repository == null)
			$this->repository = $this->CI->entityRepository;


		if(!empty($id)){

			$obj = $this->em->find($this->repository, $id) or $this->throwAException("invalid Id", 100);

			if($this->isDuplicate()){
				
				$this->object = new $this->repository();
				$this->oldObject = $obj;

			} else {
				$this->object = $obj;
			}

			$this->isEditing = true;

		} else {

			$this->object = new $this->repository();

			if(isset($this->CI->user) && $this->CI->user)
				$this->object->setOwner($this->CI->user);
		
			$this->isEditing = false;
		}

		return;
	}

	public function isDuplicate()
	{
		return $this->CI->input->post('duplicate') == 'on';
	}

	public function uploadImage($field, $getMethod, $widthParam = null, $heightParam = null, $thumbWidthParam = null, $thumbHeightParam = null)
	{
		$imageName = $this->_uploadImage($field, $widthParam, $heightParam, $thumbWidthParam, $thumbHeightParam);
		

        //Usuario nao enviou imagem
        if($imageName === false){
            //Usuario clicou em remover imagem
            if($this->post($field) === ''){
                $imageName = false;
            //Terá de ser mantida a foto
            } else if ($this->post($field) === null){
                $imageName = $this->object->{$getMethod}();
            }
        }

        if(empty($imageName)) {
            if($this->isDuplicate()) {
                $imageName = $this->oldObject->{$getMethod}();
            }
        }
        return $imageName;
	}

	private function _uploadImage($field, $widthParam = null, $heightParam = null, $thumbWidthParam = null, $thumbHeightParam = null)
	{

		$this->CI->load->library('upload');
		$this->CI->load->library('image_lib');

		if(!is_writable($this->CI->uploadDirectory) || !is_writable($this->CI->uploadDirectory.'/small/'))
			die('Você precisa conceder permissões de escrita na pasta de uploads.');
		

		$config_upload['upload_path']   = $this->CI->uploadDirectory;
		$config_upload['allowed_types'] = 'png|gif|jpg|jpeg';
		$config_upload['encrypt_name']  = false;

        if($widthParam !== null && isset($this->CI->imageWidth)){
            $this->CI->imageWidth  = $widthParam;
        }
        if($heightParam !== null && isset($this->CI->imageHeight)){
            $this->CI->imageHeight = $heightParam;
        }
        if($thumbWidthParam !== null && isset($this->CI->imageThumbWidth)){
            $this->CI->imageThumbWidth = $thumbWidthParam;
        }
        if($thumbHeightParam !== null && isset($this->CI->imageThumbHeight)){
            $this->CI->imageThumbHeight = $thumbHeightParam;
        }

		$this->CI->upload->initialize($config_upload);
		
		if ($this->CI->upload->do_upload($field)) {

			$data = $this->CI->upload->data();

			$sourceName = $this->CI->upload->file_name;
			$fullSourceName = $config_upload['upload_path'].'/'.$sourceName;

			if(!empty($title)) {

				$newName = urlTitle($title);

				while (file_exists($config_upload['upload_path'].'/'.$newName.$data['file_ext']))
					$newName = increment_string($newName);

				$newName       .= $data['file_ext'];
				$fullNewName    = $config_upload['upload_path'].'/'.$newName;

				rename($fullSourceName, $fullNewName);

			} else {

				$newName     = $this->CI->upload->file_name;
				$fullNewName = $config_upload['upload_path'].'/'.$newName;
			
			}
			
			// Configurações
			$config_image['source_image']   = $fullNewName;
			$config_image['maintain_ratio'] = false;
			
            // Original
            if (isset($this->CI->imageWidth) && $this->CI->imageWidth) {
                $config_image['width']  = $this->CI->imageWidth;
            } else if($widthParam){
                $config_image['width']  = $widthParam;
            }

            if (isset($this->CI->imageHeight) && $this->CI->imageHeight) {
                $config_image['height'] = $this->CI->imageHeight;
            } else if($heightParam){
                $config_image['height'] = $heightParam;
            }

			$this->CI->image_lib->initialize($config_image);
			$this->CI->image_lib->resize();

			if(isset($this->CI->imageThumbWidth) && isset($this->CI->imageThumbHeight)){
				// Thumb
				$config_image['width']     = $this->CI->imageThumbWidth;
				$config_image['height']    = $this->CI->imageThumbHeight;
				$config_image['new_image'] = $this->CI->uploadDirectory.'/small/'.$newName;

							
				$this->CI->image_lib->initialize($config_image);
				$this->CI->image_lib->resize();
			} else if($thumbHeightParam && $thumbWidthParam){
                
                $config_image['width']     = $thumbWidthParam;
                $config_image['height']    = $thumbHeightParam;
                $config_image['new_image'] = $this->CI->uploadDirectory.'/small/'.$newName;

                $this->CI->image_lib->initialize($config_image);

                $this->CI->image_lib->resize();

            }

            $this->CI->image_lib->clear();
             


			return $newName;

		} else {

			return false;
		
		}
	}

    public function upload_file($fileName, $path)
    {
        $config['upload_path']          = 'uploads/'.$path;
        $config['allowed_types']        = 'gif|jpg|png|jpeg|pdf';
        // $config['max_size']             = 100;
        // $config['max_width']            = 1024;
        // $config['max_height']           = 768;

        $this->CI->load->library('upload', $config);

        if ( ! $this->CI->upload->do_upload($fileName))
        {
            die(var_dump($this->CI->upload->display_errors()));
        }

        $data = $this->CI->upload->data();

        return $data['file_name'];
    }

    public function validateFile($filed, $message){
        if(!isset($_FILES[$filed]) || empty($_FILES[$filed]['name'])){
            $this->throwAException($message, 813);
        }
    }

	public function save($flush = true)
	{

		$this->em->persist($this->object);
		
		if($flush)
			$this->em->flush();

		return;
	}

	public function getEntityRepository()
	{
		return $this->em->getRepository($this->repository);
	}
}
