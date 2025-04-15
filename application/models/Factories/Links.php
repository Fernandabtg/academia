<?php

namespace Factories;

use Doctrine\Common\Collections\ArrayCollection;

class Links extends Base
{

	public function __construct($id = null)
	{
		parent::__construct($id);

		$titulo 	        = $this->CI->input->post('titulo')             or $this->throwAException('Título Inválido', 101);
		$link 	            = $this->CI->input->post('link')            or $this->throwAException('Endereço Inválido', 102);
		$status 	        = $this->CI->input->post('status');
		$instituicoes 		= $this->CI->input->post('instituicoes');
	
		$this->object->setTitulo($titulo)
			->setPicture($this->uploadImage("picture", "getPicture"))
			->setLink($link)
			->setInstituicoes(new ArrayCollection($this->em->getRepository('Entities\Instituicao')->findBy(array('id' => $instituicoes))))
			->setStatus(($status !== null) ? \Entities\Base::ACTIVED : \Entities\Base::INACTIVED);		 
		
	}
}