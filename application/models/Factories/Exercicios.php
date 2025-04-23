<?php

namespace Factories;

use Doctrine\Common\Collections\ArrayCollection;

class Exercicios extends Base
{

	public function __construct($id = null)
	{
		parent::__construct($id);

		$name 	            = $this->CI->input->post('name')             or $this->throwAException('Nome Inválido', 101);
		
		$descricao                = $this->CI->input->post('descricao');
		$grupo_muscular           = $this->CI->input->post('grupo_muscular');
		$status 	        	  = $this->CI->input->post('status');
		
		
		$this->object->setName($name)
					 ->setPicture($this->uploadImage("picture", "getPicture"))
					 ->setDescricao($descricao)
					 ->setGrupoMuscular($grupo_muscular)
					
					 //->setIsVendedor(($vendedor !== null) ? true : false)
					 ->setStatus(($status !== null) ? \Entities\Base::ACTIVED : \Entities\Base::INACTIVED);
					
	}
}