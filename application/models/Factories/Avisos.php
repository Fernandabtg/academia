<?php

namespace Factories;

use Doctrine\Common\Collections\ArrayCollection;

class Avisos extends Base
{

	public function __construct($id = null)
	{
		parent::__construct($id);

		
		$mensagem                = $this->CI->input->post('mensagem');
	
		$status 	        	  = $this->CI->input->post('status');
		
		
		$this->object->setMensagem($mensagem)
					 ->setStatus(\Entities\Base::ACTIVED);
					
	}
}