<?php
defined('BASEPATH') or exit('No direct script access allowed');

use Services\Salesforce;
use Services\GerarPdf;
use Services\CurlBatchService;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\ORM\Mapping\Entity;

class Main extends MY_Aluno
{

    public $path = 'main/';

    public $searchFields = [
        'name' => 'Nome'
    ];



    public function validateAccess($prestador)
    {
        if (is_null($this->user) || is_null($prestador) || $this->user != $prestador) {
            $this->setMessage("Acesso inválido", "error");
            $this->redirect();
        }
    }

    public function configuracoes()
    {
        $this->data['object'] = $this->user;
        $this->render('config');
    }

    public function perfil()
    {
        $this->data['object'] = $this->user->getCredenciamento();
        $this->render('perfil');
    }


   
    public function buscarEmail()
    {
        header('Content-Type: application/json; charset=utf-8');
        header("access-control-allow-origin: *");

        $json = file_get_contents('php://input');
        $obj = json_decode($json);
        $email = $obj->email;

        $query = $this->doctrine->em->createQueryBuilder();

        $query->select("prestador.email, prestador.id");
        $query->from("\Entities\Prestador", "prestador");
        $query->where("prestador.status = :actived");
        $query->andWhere("prestador.email = :email");
        $query->setParameter("email", $email);
        $query->setParameter("actived", \Entities\Base::ACTIVED);

        $qr =  $query->getQuery()->execute();

        $this->successJson($qr);
    }



    public function index()
    {
        if (!$this->user) {
            $this->render();
        } else {

          //  $agendamento = $this->doctrine->em->getRepository('Entities\Agendamento')->findOneBy(['paciente' => $this->user]);
        $treinos = $this->doctrine->em->getRepository('Entities\Treino')->findBy(['aluno' => $this->user, "status" => \Entities\Base::ACTIVED]);
        $pagamentos = $this->doctrine->em->getRepository('Entities\Pagamento')->findBy(['aluno' => $this->user, "status" => \Entities\Base::ACTIVED]);
   
        $medidas = $this->doctrine->em->getRepository('Entities\Medidas')->findBy(
            ['aluno' => $this->user, 'status' => \Entities\Base::ACTIVED],
            ['date_created' => 'DESC'],
            2);
        
        $ultimaMedida = $medidas[0] ?? null;
        $penultimaMedida = $medidas[1] ?? null;
        
        $this->data['ultimaMedida'] = $ultimaMedida;
        $this->data['penultimaMedida'] = $penultimaMedida;

        $this->data['pagamento'] = $pagamentos;
        $this->data['medidas'] = $medidas;
        $this->data['treinos'] = $treinos;
        $this->data['object'] = $this->user;

        $aluno = $this->doctrine->em->find('Entities\Alunos', $this->user->getId());
        $inicioMes = (new DateTime('first day of this month'))->setTime(0, 0);
        $fimMes = (new DateTime('last day of this month'))->setTime(23, 59);

        $presencas = $this->doctrine->em->getRepository('Entities\Presenca')->createQueryBuilder('p')
            ->where('p.aluno = :aluno')
            ->andWhere('p.date_created BETWEEN :inicio AND :fim')
            ->setParameter('aluno', $aluno)
            ->setParameter('inicio', $inicioMes)
            ->setParameter('fim', $fimMes)
            ->getQuery()
            ->getResult();

        $this->data['presencasMes'] = $presencas;

        $this->render('dashboard');
        }
    }


    public function do_login()
    {
       // die(var_dump('test'));
        // if ($this->user)
        //     $this->redirect();

        if (!$this->isPostRequest())
            $this->redirect();

        $cpf = $this->input->post('cpf');
        $dtNascimento = $this->input->post('dtNascimento');

        if (empty($cpf) || empty($dtNascimento)) {
            $this->setMessage("Informe cpf e data de nascimento.", "error", false);
            $this->redirect();
        }

        $aluno = $this->doctrine->em->getRepository('Entities\Alunos')->findOneBy(['status' => Entities\Base::ACTIVED, 'cpf' => $cpf]);

        if (!$aluno || $aluno == null) {
            $this->data['mensagem'] =  "Login incorreto. Por favor verifique seu login e tente novamente";
            return $this->render();
        }

        if ($aluno->getDtNascimento() != $dtNascimento) {
            $this->data['mensagem'] =  "Data de Nascimento incorreta, por favor verifique e tente novamente.";
            return $this->render();
        }

        if (!$aluno->isActive()) {
            $this->data['mensagem'] =  "Usuário inativo, entre em contato com a administração do sistema.";
            return $this->render();
        }

        $this->login($cpf, $dtNascimento);

        $this->redirect();
    }

    public function do_logout()
    {
        $this->logout();
        $this->redirect();
    }

 
    public function verTreino($id)
    {
        setlocale(LC_TIME, 'pt_BR', 'pt_BR.utf-8', 'pt_BR.utf-8', 'portuguese');
        date_default_timezone_set('America/Sao_Paulo');

        $treino = $this->doctrine->em->getRepository('Entities\Treino')->findOneBy(['id' => $id, "status" => \Entities\Base::ACTIVED]);
        $exercicios = $this->doctrine->em->getRepository('Entities\TreinoExercicio')->findBy(['treino' => $treino, "status" => \Entities\Base::ACTIVED]);
        $dias = [
            'Domingo',
            'Segunda-feira',
            'Terça-feira',
            'Quarta-feira',
            'Quinta-feira',
            'Sexta-feira',
            'Sábado'
        ];
        
        $data = date('d/m', time());
        $diaSemana = $dias[date('w')];
        
        $this->data['dataHoje'] = $data;
        $this->data['diaSemana'] = $diaSemana;
      
        $this->data['treino'] = $treino;
        $this->data['exercicios'] = $exercicios;
        $this->data['aluno'] = $treino->getAluno();
        
        $aluno = $this->doctrine->em->find('Entities\Alunos', $this->user->getId());
        $inicioMes = (new DateTime('first day of this month'))->setTime(0, 0);
        $fimMes = (new DateTime('last day of this month'))->setTime(23, 59);

        $presencas = $this->doctrine->em->getRepository('Entities\Presenca')->createQueryBuilder('p')
        ->where('p.aluno = :aluno')
        ->andWhere('p.date_created BETWEEN :inicio AND :fim')
        ->setParameter('aluno', $aluno)
        ->setParameter('inicio', $inicioMes)
        ->setParameter('fim', $fimMes)
        ->getQuery()
        ->getResult();

        $this->data['presencasMes'] = $presencas;

        $this->render('ver-treino');
    }

    public function registrarPresenca($id)
    {
       
        $aluno = $this->doctrine->em->getRepository('Entities\Alunos')->findOneBy(['id' => $id, 'status' => \Entities\Base::ACTIVED]);
        
        $presenca = new \Entities\Presenca();

        $presenca->setAluno($aluno);

		$this->doctrine->em->persist($presenca);
		$this->doctrine->em->flush();

		$this->successJson("Treino finalizado com sucesso.", "success");
		return $this->redirect('');
    }

    public function salvarFotoPerfil($id)
    {
       
        $aluno = $this->doctrine->em->getRepository('Entities\Alunos')->findOneBy(['id' => $id, 'status' => \Entities\Base::ACTIVED]);
        
        $arquivo = $_FILES['foto'];
        $nomeTemporario = $arquivo['tmp_name'];
        $nomeOriginal = basename($arquivo['name']);
        $extensao = pathinfo($nomeOriginal, PATHINFO_EXTENSION);

        // Caminho onde você quer salvar
        $novoNome = uniqid('foto_') . "." . $extensao;
        $caminho = "uploads/fotos_perfil/" . $novoNome;

        if (!move_uploaded_file($nomeTemporario, $caminho)) {
            echo json_encode(['status' => false, 'mensagem' => 'Erro ao salvar a foto']);
            return;
        }
        
        $aluno->setPicture($caminho);
        $this->doctrine->em->persist($aluno);
        $this->doctrine->em->flush();
    
      	$this->successJson("Foto do perfil alterada com sucesso.", "success");
		return $this->redirect('');
    }
}
