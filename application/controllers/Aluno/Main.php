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

           // ---------------- MES ----------------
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


    public function do_login()
    {
        if (!$this->isPostRequest()) {
            $this->redirect();
        }
    
        $cpf = $this->input->post('cpf');               // opcional
        $telefone = $this->input->post('telefone');     // opcional
        $dtNascimento = $this->input->post('dtNascimento');
    
        // Verifica se preencheu data de nascimento
        if (empty($dtNascimento)) {
            $this->setMessage("Informe a data de nascimento.", "error", false);
            $this->redirect();
        }
    
        // Verifica se veio CPF ou WhatsApp
        if (empty($cpf) && empty($telefone)) {
            $this->setMessage("Informe CPF ou WhatsApp para entrar.", "error", false);
            $this->redirect();
        }
     
        
        if (!empty($cpf)) {
            $aluno = $this->doctrine->em->getRepository('Entities\Alunos')->findOneBy([
                'status' => Entities\Base::ACTIVED,
                'cpf'    => $cpf
            ]);
        } else {
            $aluno = $this->doctrine->em->getRepository('Entities\Alunos')->findOneBy([
                'status'   => Entities\Base::ACTIVED,
                'numero' => $telefone
            ]);
        }
        
        // Aluno não encontrado
        if (!$aluno) {
            $this->data['mensagem'] = "Login incorreto. Por favor verifique seu login e tente novamente.";
            return $this->render();
        }
    
        // Valida data de nascimento
        if ($aluno->getDtNascimento() != $dtNascimento) {
            $this->data['mensagem'] = "Data de nascimento incorreta. Por favor verifique e tente novamente.";
            return $this->render();
        }
    
        // Verifica se ativo
        if (!$aluno->isActive()) {
            $this->data['mensagem'] = "Usuário inativo. Entre em contato com a administração do sistema.";
            return $this->render();
        }
    
        // Login baseado na chave usada
        $loginKey = !empty($cpf) ? $cpf : $telefone;
    
        $this->login($loginKey, $dtNascimento);
    
        $this->redirect();
    }
    

    public function do_logout()
    {
        $this->logout();
        $this->redirect();
    }

 
    public function verTreino($id = null)
    {
        setlocale(LC_TIME, 'pt_BR', 'pt_BR.utf-8', 'pt_BR.utf-8', 'portuguese');
        date_default_timezone_set('America/Sao_Paulo');
        $treino = null;
        $exercicios = [];

        if ($id) {
            $treino = $this->doctrine->em->getRepository('Entities\Treino')->findOneBy(['id' => $id, "status" => \Entities\Base::ACTIVED]);
            $exercicios = $this->doctrine->em->getRepository('Entities\TreinoExercicio')->findBy(['treino' => $treino, "status" => \Entities\Base::ACTIVED]);
        }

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
        $aluno = $this->doctrine->em->find('Entities\Alunos', $this->user->getId());
        $this->data['aluno'] = $aluno;
        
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
           $hoje = new DateTime();
           $inicioSemana = (clone $hoje)->modify('last sunday')->setTime(0, 0, 0);
           $fimSemana    = (clone $inicioSemana)->modify('+6 days')->setTime(23, 59, 59);
           
           // Busca presenças do intervalo semanal diretamente
           $presencasSemana = $this->doctrine->em->getRepository('Entities\Presenca')
               ->createQueryBuilder('p')
               ->where('p.aluno = :aluno')
               ->andWhere('p.date_created BETWEEN :inicio AND :fim')
               ->setParameter('aluno', $aluno)
               ->setParameter('inicio', $inicioSemana)
               ->setParameter('fim', $fimSemana)
               ->getQuery()
               ->getResult();
           
           // 3️⃣ Mescla presenças da semana no array principal
           foreach ($presencasSemana as $p) {
               $data = $p->getDateCreated()->format('Y-m-d');
               $presencasAgrupadas[$data] = true;
           }
           
           // 4️⃣ Gera os dias da semana
           $diasSemana = [];
           for ($i = 0; $i < 7; $i++) {
               $data = (clone $inicioSemana)->modify("+$i days")->format('Y-m-d');
               $diasSemana[] = [
                   'data' => $data,
                   'presente' => isset($presencasAgrupadas[$data])
               ];
           }
   
           $this->data['diasSemana'] = $diasSemana;

        $this->render('ver-treino');
    }

    public function verMedidas($id)
    {
        $aluno = $this->doctrine->em->getRepository('Entities\Alunos')->findOneBy(['id' => $id, 'status' => \Entities\Base::ACTIVED]);
       
        $medidas = $this->doctrine->em->getRepository('Entities\Medidas')->findBy(
            ['aluno' => $aluno, 'status' => \Entities\Base::ACTIVED],
            ['date_created' => 'ASC']
        );
        
        $this->data['medidas'] = $medidas;	
        $this->data['aluno'] = $aluno;

        $this->render('ver-medida');
    }


    public function registrarPresenca($id)
    {
        $aluno = $this->doctrine->em->getRepository('Entities\Alunos')
                ->findOneBy(['id' => $id, 'status' => \Entities\Base::ACTIVED]);
    
        $inicio = new \DateTime('today 00:00:00');
        $fim    = new \DateTime('today 23:59:59'); 

        $compartilhouInstagram = isset($_POST['compartilhou_instagram'])
        ? (int) $_POST['compartilhou_instagram']
        : 0;

        $query = $this->doctrine->em->createQuery("
            SELECT p FROM Entities\Presenca p
            WHERE p.aluno = :aluno
            AND p.date_created BETWEEN :inicio AND :fim
        ");

        $query->setParameters([
            'aluno'  => $aluno,
            'inicio' => $inicio,
            'fim'    => $fim,
        ]);

        $presencaHoje = $query->getResult();
       
        if (empty($presencaHoje)) {
            
            $presenca = new \Entities\Presenca();
            $presenca->setAluno($aluno);
            $presenca->setCompartilhou($compartilhouInstagram);

            $pontos = $aluno->getPontos();
            $aluno->setPontos($pontos + 2);
           
            $this->doctrine->em->persist($aluno);
            $this->doctrine->em->persist($presenca);
            $this->doctrine->em->flush();

           
        }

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

    public function verProdutos($id)
    {
        $aluno = $this->doctrine->em->getRepository('Entities\Alunos')->findOneBy(['id' => $id, 'status' => \Entities\Base::ACTIVED]);
       
        $produtos = $this->doctrine->em->getRepository('Entities\Produtos')->findBy(['status' => \Entities\Base::ACTIVED]);
       
        $this->data['aluno'] = $aluno;
        $this->data['produtos'] = $produtos;
        
        $this->render('ver-produtos');
    }

    public function verPontos($id)
    {
        $aluno = $this->doctrine->em->getRepository('Entities\Alunos')->findOneBy(['id' => $id, 'status' => \Entities\Base::ACTIVED]);
        
        $this->data['aluno'] = $aluno;

        $alunos = $this->doctrine->em
        ->createQueryBuilder()
        ->select('a')
        ->from('Entities\Alunos', 'a')
        ->orderBy('a.pontos', 'DESC')
        ->setMaxResults(10)
        ->getQuery()
        ->getResult();
    

        $this->data['alunos'] = $alunos;

        $this->render('ver-pontos');
    }
}
