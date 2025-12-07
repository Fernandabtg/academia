<?php

namespace Factories;

use Doctrine\Common\Collections\ArrayCollection;

class Alunos extends Base
{

	public function __construct($id = null)
	{
		parent::__construct($id);
	
		$name 	            = $this->CI->input->post('name')             or $this->throwAException('Nome Inválido', 101);
		$cpf 	            = $this->CI->input->post('cpf');
		$dtNascimento 	    = $this->CI->input->post('dtNascimento');
		$telefone 	        = $this->CI->input->post('telefone');
		$indicacao 	        = $this->CI->input->post('indicacao');
		$diaVencimento 	    = $this->CI->input->post('diaVencimento');
	
		$status 	        = $this->CI->input->post('status');
		$pagamento          = $this->CI->input->post('pagamento');
		$tipo_pagamento     = $this->CI->input->post('tipo_pagamento');
		$forma_pagamento    = $this->CI->input->post('forma_pagamento');
	
		if (!$id) {

			if (!empty($cpf)) {
				$cpfDuplicado = $this->em
					->getRepository(\Entities\Alunos::class)
					->findOneBy(['cpf' => $cpf]);
			
				if ($cpfDuplicado) {
					$this->throwAException('Já existe um cadastro com esse CPF.', 103);
				}
			}

			if (!empty($telefone)) {
				$telefoneDuplicado = $this->em
					->getRepository(\Entities\Alunos::class)
					->findOneBy(['numero' => $telefone]);
			
				if ($telefoneDuplicado) {
					$this->throwAException('Já existe um cadastro com esse WhatsApp.', 104);
				}
			}

			if (empty($cpf) && empty($telefone)) {
				$this->throwAException('Preencha o CPF ou o WhatsApp.', 105);
			}
			$this->object->setName($name)
						->setCpf($cpf)
						->setNumero($telefone)
						->setDtNascimento($dtNascimento)
						->setDiaVencimento($diaVencimento)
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
					->setNumero($telefone)
					->setDiaVencimento($diaVencimento)
					->setDtNascimento($dtNascimento)
					->setStatus(\Entities\Base::ACTIVED);

			$this->em->persist($aluno);
			$this->em->flush();


		}
		if ($indicacao)	{
			$indic_aluno = $this->em->getRepository(\Entities\Alunos::class)->findOneBy(['id' => $indicacao]);
			$pontos = $indic_aluno->getPontos() + 25;
			$indic_aluno->setPontos($pontos);

			$this->em->persist($indic_aluno);
			$this->em->flush();
		}
	}


}