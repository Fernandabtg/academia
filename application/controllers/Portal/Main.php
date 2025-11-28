<?php

use Entities\Base;
use Doctrine\ORM\EntityRepository;


defined('BASEPATH') or exit('No direct script access allowed');

class Main extends MY_Aluno
{

	public $path = 'main/';

	public function index()
	{
		if (!$this->user) {
            $this->render();
        } else {

            $treinos = $this->doctrine->em->getRepository('Entities\Treino')->findBy(['aluno' => $this->user, "status" => \Entities\Base::ACTIVED]);
			$pagamentos = $this->doctrine->em->getRepository('Entities\Pagamento')->findBy(['produto' => '', 'aluno' => $this->user, "status" => \Entities\Base::ACTIVED]);
			
			$medidas = $this->doctrine->em->getRepository('Entities\Medidas')->findBy(
				['aluno' => $this->user, 'status' => \Entities\Base::ACTIVED],
				['date_created' => 'DESC']
			);
			
			$this->data['medidas'] = $medidas;		
			$this->data['pagamento'] = $pagamentos;
			$this->data['treinos'] = $treinos;
			$this->data['object'] = $this->user;
	

			$aluno = $this->doctrine->em->find('Entities\Alunos', $this->user->getId());
			$inicioMes = (new DateTime('first day of this month'))->setTime(0, 0);
			$fimMes = (new DateTime('last day of this month'))->setTime(23, 59);
			$hoje = new \DateTime(); 

			$presencas = $this->doctrine->em->getRepository('Entities\Presenca')->createQueryBuilder('p')
				->where('p.aluno = :aluno')
				->andWhere('p.date_created BETWEEN :inicio AND :fim')
				->setParameter('aluno', $aluno)
				->setParameter('inicio', $inicioMes)
				->setParameter('fim', $fimMes)
				->getQuery()
				->getResult();

			$this->data['presencasMes'] = $presencas;
			
			// ---------------- SEMANA ----------------
			$inicioSemanaObj = (clone $hoje)->modify('monday this week');
			$fimSemanaObj    = (clone $hoje)->modify('sunday this week');

			$inicioSemana = $inicioSemanaObj->format('Y-m-d 00:00:00');
			$fimSemana    = $fimSemanaObj->format('Y-m-d 23:59:59');

			// Buscar presenças da semana diretamente no banco
			$presencasSemana = $this->doctrine->em->getRepository('Entities\Presenca')
				->createQueryBuilder('p')
				->where('p.aluno = :aluno')
				->andWhere('p.date_created BETWEEN :inicio AND :fim')
				->setParameter('aluno', $aluno)
				->setParameter('inicio', $inicioSemana)
				->setParameter('fim', $fimSemana)
				->getQuery()
				->getResult();

			// Agrupar por data
			$presencasSemanaAgrupadas = [];
			foreach ($presencasSemana as $p) {
				$data = $p->getDateCreated()->format('Y-m-d');
				$presencasSemanaAgrupadas[$data] = true;
			}

			$presencasSemanaCount = count($presencasSemanaAgrupadas);

			$this->data['presencasSemana'] = $presencasSemanaCount;

			// Meta da semana (ex: 5 dias)
			$metaSemana = 5;
			$percentualSemana = min(100, round(($presencasSemanaCount / $metaSemana) * 100));



			$avisos = $this->doctrine->em->getRepository('Entities\Avisos')->findBy(["status" => \Entities\Base::ACTIVED]);
			$this->data['avisos'] = $avisos;
	
			$this->render('dashboard');
		}
	}


	// public function mapaHorarios()
	// {


	// 	$horarios = $this->doctrine->em->getRepository('Entities\Horario')->findAll(['status' => Base::ACTIVED]);
	// 	$this->data['horarios'] = $horarios;
	// 	var_dump($horarios);

	// 	$this->load->view('cirurgico/mapa_horarios', $this->data);
	// }




	public function qtdPropostaSimulacaoPorMedico()
	{
		$atendente = $this->user;
		$idAtendente = $atendente->getId();
		$idMedico = $this->input->post('idMedico');


		$agendMedSemana = $this->doctrine->em->getRepository('Entities\Agendamento')->getAgendamentoSemanaMed($idAtendente, $idMedico);
		$agendMedAutorizado =  $this->doctrine->em->getRepository('Entities\Agendamento')->getAgendamentoMedicoAutorizado($idAtendente, true, $idMedico, Entities\Agendamento::APROVADO);
		$agendMedReprovado = $this->doctrine->em->getRepository('Entities\Agendamento')->getAgendamentoMedicoAutorizado($idAtendente, false, $idMedico, Entities\Agendamento::REPROVADO);
		$agendMedEletivos = $this->doctrine->em->getRepository('Entities\Agendamento')->getAgendamentoMedicoUrgente($idAtendente, false, $idMedico);
		$agendMedUrgente = $this->doctrine->em->getRepository('Entities\Agendamento')->getAgendamentoMedicoUrgente($idAtendente, true, $idMedico);
		$agendMedPendente = $this->doctrine->em->getRepository('Entities\Agendamento')->countByStatusMed(\Entities\Agendamento::PENDENTE, $idAtendente, $idMedico,);

		if ($idMedico != null && $idMedico != '') {
			$medico = $this->doctrine->em->getRepository('Entities\Medico')->findOneBy(['status' => Entities\Base::ACTIVED, 'id' => $idMedico]);

			if ($idMedico !== null && $idMedico !== ' ' && $medico) {
				if ($agendMedSemana) {
					$totalAgendSemana = count($agendMedSemana);
				}
				if ($agendMedAutorizado) {
					$totalAgendAutorizado  = count($agendMedAutorizado);
				}

				if ($agendMedEletivos) {
					$totalAgendEletivo = count($agendMedEletivos);
				}

				if ($agendMedReprovado) {
					$totalAgendReprovado  = count($agendMedReprovado);
				}
				if ($agendMedUrgente) {
					$totalAgendUrgente = count($agendMedUrgente);
				}
				if ($agendMedPendente) {
					$totalAgendPendente = $agendMedPendente;
				}

				echo json_encode(array("status" => "sucesso", "agendSemana" => $totalAgendSemana, "agendAutorizado" => $totalAgendAutorizado, "agendEletivo" => $totalAgendEletivo, "agendReprovado" => $totalAgendReprovado, "agendUrgente" => $totalAgendUrgente, "agendPendente" => $totalAgendPendente));
			} else {
				echo json_encode(array("status" => "error", "agendSemana" => 0, "agendAutorizado" => 0, "agendEletivo" => 0, "agendReprovado" => 0, "agendUrgente" => 0, "agendPendente" => 0));
			}
		}
	}
	public function do_login()
	{
		if ($this->user)
			$this->redirect();

		if (!$this->isPostRequest())
			$this->redirect();

		$email = $this->input->post('email');
		$pass = $this->input->post('pass');


		if (empty($email) || empty($pass)) {
			$this->setMessage("Informe email e senha.", "danger", false);
			$this->redirect();
		}

		$this->login($email, $pass);
		$this->redirect();
	}

	public function do_logout()
	{
		$this->logout();
		$this->redirect();
	}

	public function editEnvironment()
	{

		if (!$this->user->hasAccessSistemas()) {
			$this->setMessage('Você não tem permissão para acessar essa página', 'error');
			redirect('adm');
		}

		$environment = nl2br(file_get_contents('.environment', true));
		//dd($environment);
		$environment = str_replace("<br />", "</p><p>", $environment);
		$this->data['object'] = $environment;

		//dd($environment);
		//file_put_contents($_SERVER['DOCUMENT_ROOT']. '/phs/pj/.environment', $novo_env);

		return $this->render('editEnvironment');
	}

	public function editUser($idUser)
	{
		$user = $this->doctrine->em->getRepository('Entities\Atendente')->findOneBy(['id' => $idUser]);
		$this->object = $user;

		return $this->render('edit-user');
	}

	public function salvarEditUser($idUser)
	{
		$user = $this->doctrine->em->getRepository('Entities\Atendente')->findOneBy(['id' => $idUser]);
		
		$name = $this->input->post('name');
		$email = $this->input->post('email');
		$pass = $this->input->post('password');
		$password_confirm = $this->input->post('senhaConf');
		$bio = $this->input->post('bio');
		
		$user->setName($name);
		$user->setEmail($email);
		$user->setBio($bio);

		if ($pass != '' && $pass == $password_confirm) {
			$user->setPassword($pass);
		}

		$this->doctrine->em->persist($user);
        $this->doctrine->em->flush();

		$this->setMessage("Usuário editado com sucesso.", "success", false);
		return $this->redirect('');
	}


	public function editEnvironmentForm()
	{

		$novo_env = $this->input->post('novo_env');
		$novo_env = str_replace(["&nbsp;", "<p>", "</p>"], "", $novo_env);
		@chmod('.environment', 0777);
		file_put_contents('.environment', $novo_env);
		$this->setMessage("Ambiente alterado com sucesso.", "success", false);
		$this->redirect();
	}

	public function sincronizacoes()
	{

		return $this->render('sincronizacoes');
	}
	public function edit($id = null)
	{

		$this->data['action'] = "edit";
		$this->module = $this->doctrine->em->getRepository('Entities\ModuleAgendamento')->findOneBy(['controller' => get_class($this)]);
		$this->object =  $this->doctrine->em->getRepository('Entities\Agendamento')->findOneBy(['id' => $id]);

		$this->render('dados-agendamento', true);
	}



	public function salvarComentario($id)
	{
		$credenciamento = $this->doctrine->em->getRepository('Entities\Credenciamento')->findOneBy(['id' => $id]);
		//$usuario = $this->user->getName();
		$mensagem = $_POST;
		$msg = implode(',', $mensagem);

		\Entities\Comentarios::criarComentario($credenciamento, $msg, 'Back Office', $this->user);
	}

	public function DeletarComentario($idCred, $idComentario)
	{
		$credenciamento = $this->doctrine->em->getRepository('Entities\Credenciamento')->findOneBy(['id' => $idCred]);

		\Entities\Comentarios::DeletarComentario($credenciamento, $idComentario);

		$this->doctrine->em->persist($credenciamento);
		$this->doctrine->em->flush();

		$this->successJson("Comentário excluído com sucesso", "success", true);
	}

	public function alterarPrestador()
	{

		header('Content-Type: application/json; charset=utf-8');
		header("access-control-allow-origin: *");

		$json = file_get_contents('php://input');
		$obj = json_decode($json);

		$usuario = $this->doctrine->em->getRepository('Entities\UserBackoffice')->findOneBy(['name' => $obj->user]);
		$this->validateAccess($usuario); //VALIDA SE O ACESSO É DO USER LOGADO

		if (empty($obj->id)) {
			$this->errorJson('Id do credenciamento não pode ser nulo');
		}

		if (empty($obj->message)) {
			$this->errorJson('Mensagem não pode ser nulo');
		}

		if (!isset($obj->dataCorrection) || !is_bool($obj->dataCorrection)) {
			$this->errorJson('Dados deve ser um booleano');
		}

		if (!isset($obj->docsCorrection) || !is_bool($obj->docsCorrection)) {
			$this->errorJson('Documento deve ser um booleano');
		}

		if (!$obj->docsCorrection && !$obj->dataCorrection) {
			$this->errorJson("Informe 'true' para 'dados' ou 'documento'");
		}

		$backofficeService = new \Services\BackOfficeService();

		$result = $backofficeService->alterarPrestador($obj);

		if ($result[0]) {
			$this->successJson($result[1]);
		} else {
			$this->errorJson($result[1]);
		}
	}

	public function aprovarCadastro()
	{
		header('Content-Type: application/json; charset=utf-8');
		header("access-control-allow-origin: *");
		$CI = &get_instance();

		// lê o json diretamente dos dados enviados no POST (input)
		$json = file_get_contents('php://input');
		$obj = json_decode($json);

		$usuario = $this->doctrine->em->getRepository('Entities\UserBackoffice')->findOneBy(['name' => $obj->user]);
		$this->validateAccess($usuario); //VALIDA SE O ACESSO É DO USER LOGADO

		if (empty($obj->records)) {
			$this->errorJson('Id do credenciamento não pode ser nulo');
		}

		$credenciamento = $this->doctrine->em->getRepository('Entities\Credenciamento')->findOneBy(['salesforce_lead_id' => $obj->records[0]->id]);
		$prestador = $credenciamento->getPrestador();

		$tipoVinculo = $obj->tipoVinculo;
		$participacao = $obj->participacao;
		$areaDeAtuacao = implode(';', $obj->areaDeAtuacao);

		$credenciamento->setTipoVinculo($tipoVinculo);
		$credenciamento->setParticipacao($participacao);
		$prestador->setAreaAtuacao($areaDeAtuacao);

		$CI->doctrine->em->persist($prestador);
		$CI->doctrine->em->persist($credenciamento);
		$CI->doctrine->em->flush();

		$backofficeService = new \Services\BackOfficeService();
		$result = $backofficeService->aprovarPrestador($obj);

		if ($result[0]) {
			$backofficeService->atualizarFaseSales($obj, 'Solicitação de Outorga');
			$this->successJson($result[1]);
		} else {
			$this->errorJson($result[1]);
		}
	}

	public function solicitarOutorga()
	{

		header('Content-Type: application/json; charset=utf-8');
		header("access-control-allow-origin: *");

		// lê o json diretamente dos dados enviados no POST (input)
		$json = file_get_contents('php://input');
		$obj = json_decode($json);

		if (empty($obj->records)) {
			$this->errorJson('Id do credenciamento não pode ser nulo');
		}

		$usuario = $this->doctrine->em->getRepository('Entities\UserBackoffice')->findOneBy(['name' => $obj->user]);
		$this->validateAccess($usuario); //VALIDA SE O ACESSO É DO USER LOGADO

		$backofficeService = new \Services\BackOfficeService();
		$result = $backofficeService->solicitarOutorga($obj);

		if ($result[0]) {
			$this->successJson($result[1]);
		} else {
			$this->errorJson($result[1]);
		}
	}

	public function virarConta()
	{

		header('Content-Type: application/json; charset=utf-8');
		header("access-control-allow-origin: *");

		// lê o json diretamente dos dados enviados no POST (input)
		$json = file_get_contents('php://input');
		$obj = json_decode($json);

		$usuario = $this->doctrine->em->getRepository('Entities\UserBackoffice')->findOneBy(['name' => $obj->user]);
		$this->validateAccess($usuario); //VALIDA SE O ACESSO É DO USER LOGADO

		$backofficeService = new \Services\BackOfficeService();
		$result = $backofficeService->virarConta($obj);

		if ($result[0]) {
			$this->successJson($result[1]);
		} else {
			$this->errorJson($result[1]);
		}
	}

	public function concluirCadastramento()
	{
		header('Content-Type: application/json; charset=utf-8');
		header("access-control-allow-origin: *");

		// lê o json diretamente dos dados enviados no POST (input)
		$json = file_get_contents('php://input');
		$obj = json_decode($json);

		if (empty($obj->records)) {
			$this->errorJson('Id do credenciamento não pode ser nulo');
		}

		$backofficeService = new \Services\BackOfficeService();
		$result = $backofficeService->concluirCadastramento($obj);

		if ($result[0]) {
			$this->successJson($result[1]);
		} else {
			$this->errorJson($result[1]);
		}
	}
}
