<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class MY_AdminActions extends MY_Admin {

public $operadora = GTS_CONFIG_ENV['project_name'];
	public $user = null;
	public $data = array();
	public $path = "";

	public $entityRepository = null;
	public $entityFactory    = null;
	public $uploadDirectory  = null;

	public $rep;

    public $em;

	public $limitEntries = 10;

	public $object = null;

	public $successSave = null;
	public $errorMessage =  null;

	public $controllerName = null;
	public $controllerNameUpper = null;
	

	public $maxCountPages = 2;

	public $order = ['id' => 'DESC'];

	public function __construct() {
		parent::__construct();
		$this->verifyAccess();

		$this->controllerName = strtolower(get_class($this));
		$this->controllerNameUpper = get_class($this);

		$this->entityRepository = "\Entities\\".get_class($this);
		$this->entityFactory    = "\Factories\\".get_class($this);

        $this->path = from_camel_case(get_class($this)).'/';

		$this->uploadDirectory = 'uploads/'.$this->path;

        $this->em = $this->doctrine->em;

		$this->rep = $this->em->getRepository($this->entityRepository);

		$this->data['action'] = '';

        $this->data['operadora']   =  $this->operadora;
        
        $this->data['adminBaseUrl'] = $this->adminBaseUrl();
		$this->data['baseUrl'] = base_url();
	}

    public function repositorySearch($repository = '')
    {
        return $this->em->getRepository($repository)->findActive();
    }

	public function index($page = 1)
	{
		$this->data['count']   = $this->rep->getCount();
		$this->data['pages'] = ceil($this->data['count'] / $this->limitEntries);

		if($page == 0 || $page == null)
			$page = 1;

			$this->data['criteria'] = 0;
			$this->data['data'] = 0;
		$this->data['page'] = (int) $page;

		$this->data['pageStart']	= (($this->data['page'] - 10) > 0) ? $this->data['page'] - ($this->maxCountPages - 1) : 1;
		$this->data['pageEnd']	    = (($this->data['page'] + 10) < $this->data['pages']) ? $this->data['page'] + $this->maxCountPages : $this->data['pages'];

		$offset = ($page == 1) ? 0 : (($page - 1) * $this->limitEntries);
		$this->data['objects'] = $this->rep->getVisibleEntries($offset, 10, $this->order );
		$this->render('index');
	}

	public function add(){

		if($this->isGetRequest()){
			$this->render('add');
		}
		else {

			$doneSuccefully = true;

			try{

				$factory = new $this->entityFactory();
				$factory->save();

			} catch(Factories\FactoryException $fe){

				$this->setMessage($fe->getMessage(), "error", false);
				$doneSuccefully = false;

			} catch(Exception $ex){

				$doneSuccefully = false;
				$this->setMessage($ex->getMessage(), "error", false);

			}

			if(!$doneSuccefully){
				$this->data['retry'] = $this->input->post();
				
				$this->render('add');
			} else {
				$this->setMessage("Cadastro de $this->controllerName efetuado com sucesso!", "success", true);
				$this->redirect($this->controllerName);
			}
		}

	}

	public function edit($id = null){

		if($id == null)
			$this->notFound();

		$this->object = $this->doctrine->em->find($this->entityRepository, $id);

		if(!$this->object)
			$this->notFound();

		if($this->isPostRequest()){

			try{

				$factory = new $this->entityFactory($this->object->getId());
				$factory->save();
				$doneSuccefully = true;

			} catch(Factories\FactoryException $fe){

				$this->setMessage($fe->getMessage(), "error", false);
				$doneSuccefully = false;

			} catch(Exception $ex){

				$doneSuccefully = false;
				$this->setMessage($ex->getMessage(), "error", false);

			}

			if($doneSuccefully){
				$this->setMessage("Edição realizada com sucesso!", "success", true);
			}

		}
	
		if ($this->entityRepository == '\Entities\Alunos') {
			$aluno = $this->doctrine->em->getRepository('Entities\Alunos')->findOneBy(['id' => $id, 'status' => Entities\Base::ACTIVED]);
			
			$this->redirect('aluno/visualizar/' . $aluno->getId());
		} else if ($this->entityRepository == '\Entities\Produtos') {
			$object = $this->doctrine->em->getRepository('Entities\Produtos')->findOneBy(['id' => $id, 'status' => Entities\Base::ACTIVED]);
			
			$this->redirect('produtos/editar/' . $object->getId());
		}else {
			$this->render('edit');
		}		
	}

	public function update_status()
	{
		if(!$this->input->is_ajax_request())
		{
			die("invalid request");
		}

		$id = $this->input->post('id');

		$this->setObject($id);

		if(!$this->object)
		{
			$this->errorJson("Registro não encontrado, tente com outro.", 102);
		}

		$this->object->switchStatus();
		$this->saveObject();

		if($this->successSave)
		{
			$this->successJson("Alteração concluída com sucesso.", ['status' => $this->object->getStatus() ]);
		}
		else
		{
			$this->errorJson("Não conseguiu salvar o registro.", 103);
		}
	}

	public function remove(){

		if(!$this->isPostRequest()){
			redirect($this->module->getUrl());
		}

		$hasDeletedOne = false;

		foreach ($this->input->post() as $key => $value) {
			if(strstr($key, "remove")){
				$exploded = explode("-", $key);

				if(!isset($exploded[1]))
					continue;

				$id = $exploded[1];

				$this->object = $this->doctrine->em->find($this->entityRepository, $id);

				if($this->object){
					$this->object->deleteEntry();
					$this->doctrine->em->persist($this->object);
					$hasDeletedOne = true;
				}
			}
		}

		if($hasDeletedOne){
			$this->doctrine->em->flush();
		}

		redirect($this->module->getUrl());
	}

	public function order()
	{
		if (!$this->isPostRequest()) {
			$this->objects = $this->rep->findBy(['status' => [Entities\Base::ACTIVED]], ['sequence' => 'ASC']);
			$this->render('order');
		} else {

			$sequences = $this->input->post("sequence");

			foreach($sequences as $sequence => $id){

				$object = $this->doctrine->em->find($this->entityRepository, $id);
				$object->setSequence($sequence);

				$this->doctrine->em->persist($object);
			}

			$this->doctrine->em->flush();

			$this->setMessage("Ordenação realizada com sucesso!", "success", true);
			$this->objects = $this->rep->findBy(['status' => [Entities\Base::ACTIVED]], ['sequence' => 'ASC']);
			$this->render('order');
		}
	}

	public function search($page = 1)
	{
		$tipo = $this->router->fetch_class();

		$criteria = $this->input->get('criteria') or redirect($this->module->getUrl());
		$field = $this->input->get('field') or redirect($this->module->getUrl());

		if($page == 0)
			$page = 1;

		$this->data['page'] = (int) $page;

		$offset = ($page == 1) ? 0 : (($page - 1) * $this->limitEntries);

		if ($tipo != 'treino' || $tipo != 'Treino') {
			$result = $this->rep->search($field, $criteria, $offset, $this->limitEntries);
		} else {
			$qb = $this->em->createQueryBuilder();

			$result = $qb->select('t')
			->from('Entities\Treino', 't')
			->join('t.aluno', 'a');
			if ($field == 'aluno') {
				$qb->where('LOWER(a.name) LIKE LOWER(:criteria)');
			} else {
				$qb->where('LOWER(t.' . $field . ') LIKE LOWER(:criteria)');
			}
			$qb->setParameter('criteria', '%' . $criteria . '%')
			->setFirstResult($offset)
			->setMaxResults($this->limitEntries);
			$qb->orderBy('t.id', 'DESC');
			
			$objects = $qb->getQuery()->getResult();

			$result = [
				'objects' => $objects,
			];
		}
		
		$countQb = $this->em->createQueryBuilder();

		$countQb->select('COUNT(t.id)')
				->from('Entities\Treino', 't')
				->join('t.aluno', 'a');

		if ($field == 'aluno') {
			$countQb->where('LOWER(a.name) LIKE LOWER(:criteria)');
		} else {
			$countQb->where('LOWER(t.' . $field . ') LIKE LOWER(:criteria)');
		}

		$countQb->setParameter('criteria', '%' . $criteria . '%');

		$count = (int) $countQb->getQuery()->getSingleScalarResult();


		$this->data['count']   = $count;
		$this->data['objects'] = $result['objects'];
		$this->data['pages'] = ceil($this->data['count'] / $this->limitEntries);
		$this->data['criteriaUsed'] = $criteria;
		$this->data['fieldUsed'] = $field;
		$this->data['action'] = 'search';
		$this->data['criteria'] = $criteria;
		$this->data['data'] = 0;

		$this->data['pageStart']	= (($this->data['page'] - $this->maxCountPages) > 0) ? $this->data['page'] - ($this->maxCountPages - 1) : 1;
		$this->data['pageEnd']	    = (($this->data['page'] + $this->maxCountPages) < $this->data['pages']) ? $this->data['page'] + $this->maxCountPages : $this->data['pages'];

		$this->render('index');
	}

	public function setObject($id)
	{
		$this->object = $this->doctrine->em->find($this->entityRepository, $id);
	}

	public function saveObject()
	{
		try
		{
			$this->doctrine->em->persist($this->object);
			$this->doctrine->em->flush();

			$this->successSave = true;
		}
		catch (Exception $e)
		{
			$this->successSave = false;
			$this->errorMessageSave = $e->getMessage();
		}
	}

	private function verifyAccess(){
		if($this->user == null)
			return;

		if($this->module == null){
			return $this->redirect();
		}

		if(!$this->user->verifyAccess($this->module)){
			$this->notFound();
		}
	}



    



}
