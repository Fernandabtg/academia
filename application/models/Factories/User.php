<?php

namespace Factories;

use Doctrine\Common\Collections\ArrayCollection;

class User extends Base
{

	public function __construct($id = null)
	{
		parent::__construct($id);

		$name 	            = $this->CI->input->post('name')             or $this->throwAException('Nome Inválido', 101);
		$email 	            = $this->CI->input->post('email')            or $this->throwAException('Email Inválido', 102);
		$password 	        = $this->CI->input->post('password');
		$password_confirm 	= $this->CI->input->post('password_confirm');
		$bio                = $this->CI->input->post('bio');
		$status 	        = $this->CI->input->post('status');
		$vendedor 	        = $this->CI->input->post('vendedor');
		$modules            = $this->CI->input->post('modules');
		$sistemas           = $this->CI->input->post('sistemas');

		$checkUser = $this->em->getRepository($this->repository)->findOneBy(array('email' => $email));

		if(!empty($checkUser))
		{
			if($id == null || $checkUser->getId() != $id)
			{
				if($checkUser->isDeleted())
				{
					$this->em->remove($checkUser);
					$this->em->flush();
				}
				else
				{
					$this->throwAException("Email já cadastrado: ".$email, 108);
				}
			}
		}

		$hasChangePassword = true;

		if(!$this->isEditing && empty($password)){
			$this->throwAException('Senha Inválida', 104);
		}

		if($password != $password_confirm){
			$this->throwAException("Confirmação de senha inválida.", 109);
		}


		$this->object->setName($name)
					 ->setPicture($this->uploadImage("picture", "getPicture"))
					 ->setEmail($email)
					 ->setBio($bio)
					 //->setIsVendedor(($vendedor !== null) ? true : false)
					 ->setStatus(($status !== null) ? \Entities\Base::ACTIVED : \Entities\Base::INACTIVED)
					 ->setModules(new ArrayCollection($this->em->getRepository('Entities\Module')->findBy(array('id' => $modules))))
					 ->setSistemas(($sistemas !== null) ? true : false);

		if(!empty($password)){
			$this->object->setPassword($password);
		}			 

	}
}