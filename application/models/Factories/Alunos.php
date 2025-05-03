<?php

namespace Factories;

use Doctrine\Common\Collections\ArrayCollection;

class Alunos extends Base
{

	public function __construct($id = null)
	{
		parent::__construct($id);
	
		$name 	            = $this->CI->input->post('name')             or $this->throwAException('Nome Inválido', 101);
		$cpf 	            = $this->CI->input->post('cpf')            or $this->throwAException('CPF Inválido', 102);
		$dtNascimento 	        = $this->CI->input->post('dtNascimento');
		
		$status 	        	= $this->CI->input->post('status');
		$pagamento            = $this->CI->input->post('pagamento');
		$tipo_pagamento            = $this->CI->input->post('tipo_pagamento');
		$forma_pagamento            = $this->CI->input->post('forma_pagamento');
	
		if (!$id) {

			$cpfDuplicado = $this->em->getRepository(\Entities\Alunos::class)->findOneBy(['cpf' => $cpf]);

			if ($cpfDuplicado) {
				$this->throwAException('Já existe um cadastro com esse CPF.', 103);
			}

			$this->object->setName($name)
						->setCpf($cpf)
						->setDtNascimento($dtNascimento)
						->setStatus(\Entities\Base::ACTIVED);

		
				if ($pagamento == 'on') {
					$pagament = new \Entities\Pagamento();


					$pagament->setAluno($this->object);
					$pagament->setTipoPagamento($tipo_pagamento);
					$pagament->setFormaPagamento($forma_pagamento);

					$this->em->persist($this->object);  
					
					$this->em->persist($pagament);
				}	
				$this->em->flush();

		} else {
			$aluno = $this->em->getRepository(\Entities\Alunos::class)->findOneBy(['id' => $id]);

			$aluno->setName($name)
					->setCpf($cpf)
					->setDtNascimento($dtNascimento)
					->setStatus(\Entities\Base::ACTIVED);

			$this->em->persist($aluno);
			$this->em->flush();


		}
				
	}


}