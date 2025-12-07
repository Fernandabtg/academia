<?php

use Entities\Base;
use Doctrine\Common\Collections\ArrayCollection;

defined('BASEPATH') OR exit('No direct script access allowed');

class Alunos extends MY_AdminActions {

	public $searchFields = [
		'name' => 'Nome',
	];
  public $path = 'alunos/';
  public $documentos = [];
  
	public function __construct()
	{
		parent::__construct();
	

	}  

	public function verAluno($idAluno)
	{
		$aluno = $this->doctrine->em->getRepository('Entities\Alunos')->findOneBy(['id' => $idAluno]);

		$treinos = $this->doctrine->em->getRepository('Entities\Treino')->findBy(['aluno' => $aluno, 'status' => \Entities\Base::ACTIVED]);
		$medidas = $this->doctrine->em->getRepository('Entities\Medidas')->findBy(['aluno' => $aluno, 'status' => \Entities\Base::ACTIVED]);
		$pagamento = $this->doctrine->em->getRepository('Entities\Pagamento')->findBy(['produto' => '', 'aluno' => $aluno, 'status' => \Entities\Base::ACTIVED],  ['id' => 'DESC']);

		$produtos = $this->doctrine->em->getRepository('Entities\Pagamento')->findBy(['tipo' => 'Venda', 'aluno' => $aluno, 'status' => \Entities\Base::ACTIVED],  ['id' => 'DESC']);

		$this->data['treinos'] = $treinos;
		$this->data['pagamento'] = $pagamento;
		$this->data['produtos'] = $produtos;
		$this->data['medidas'] = $medidas;
		$this->data['object'] = $aluno;

		return $this->render('edit');
	}


	public function alterarStatus()
	{

		$aluno = $this->doctrine->em->getRepository('Entities\Alunos')->findOneBy(['id' => $_POST['id']]);

		$aluno->setStatus($_POST['status']);
			
		$this->doctrine->em->persist($aluno);
		$this->doctrine->em->flush();

		$this->successJson("Status alterado com sucesso", "success");
	}

	public function remover($id)
	{
		$aluno = $this->doctrine->em->getRepository('Entities\Alunos')->findOneBy(['id' => $id]);
		$aluno->setStatus(Entities\Base::DELETED);
		$this->doctrine->em->persist($aluno);
		$this->doctrine->em->flush();

		$this->successJson("Aluno removido com sucesso", "success");
	}
}