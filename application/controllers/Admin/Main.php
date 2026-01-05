<?php
use Doctrine\Common\Collections\Criteria;
use Entities\Base;
use Carbon\Carbon;

defined('BASEPATH') or exit('No direct script access allowed');

class Main extends MY_Admin
{

	public $path = 'main/';

	public function index()
	{
		if (!$this->user) {
			$this->render();
		} else {

			$this->data['user_admin'] = $this->user;
			$atendente = $this->user;			

	
			$alunos = $this->doctrine->em->getRepository('Entities\Alunos')->findAll();
			$this->data['alunos'] = count($alunos);
			$hoje = new \DateTime();
			$cincoMesesAtras = (new \DateTime())->modify('-5 months');

			$aluno = $this->doctrine->em->getRepository('Entities\Alunos')
				->createQueryBuilder('a')
				->where('a.date_created BETWEEN :inicio AND :fim')
				->setParameter('inicio', $cincoMesesAtras)
				->setParameter('fim', $hoje)
				->getQuery()
				->getResult();

				$dadosMes = [];

				for ($i = 5; $i >= 0; $i--) {
					$mes = (new \DateTime())->modify("-$i months")->format('m/y');
					$dadosMes[$mes] = 0;
				}
				
				foreach ($aluno as $a) {
					$mes = $a->getDateCreated()->format('m/y');
					if (isset($dadosMes[$mes])) {
						$dadosMes[$mes]++;
					}
				}
				
				$this->data['labelsMes'] = array_keys($dadosMes);
				$this->data['valoresMes'] = array_values($dadosMes);

			$aniversariantesHoje = [];
			$hoje = new \DateTime();

			foreach ($alunos as $aluno) {
				$dtNascimento = $aluno->getDtNascimento(); 

				if ($dtNascimento) {
					$partes = explode('/', $dtNascimento); 

					if (count($partes) === 3) {
						$dia = $partes[0];
						$mes = $partes[1];

						if ($dia == $hoje->format('d') && $mes == $hoje->format('m')) {
							$aniversariantesHoje[] = $aluno;
						}
					}
				}
			}

			$this->data['alunosAniversariantes'] = $aniversariantesHoje;

			$treinos = $this->doctrine->em->getRepository('Entities\Treino')->findAll();
			$this->data['treinos'] = count($treinos);
			
			$exercicios = $this->doctrine->em->getRepository('Entities\Exercicios')->findAll();
			$this->data['exercicios'] = $exercicios;

						// 1) inicializa meses (últimos 5 meses + mês atual)
			$months = [];   // chave interna Y-m -> total em reais
			$labels = [];   // mesma chave -> label para exibir (ex: Abr/25)
			$startOfThisMonth = (new \DateTimeImmutable('first day of this month'));

			for ($i = 5; $i >= 0; $i--) {
				$d = $startOfThisMonth->modify("-{$i} months");
				$key = $d->format('Y-m');      // ex: 2025-09
				$months[$key] = 0;
				$labels[$key] = $d->format('m/y'); // ex: Sep/25 -> se quiser pt-BR veja nota abaixo
			}

			// 2) mapa de preços (normalize strings)
			$priceMap = [
				'integral' => 50,
				'promoção casal' => 45,
				'promocao casal' => 45,
				'promocão casal' => 45, // só por precaução
			];

			// 3) percorrer todos os alunos e todos os pagamentos
			foreach ($alunos as $aluno) {
				$pagamentos = iterator_to_array($aluno->getPagamento()); // collection -> array
				foreach ($pagamentos as $p) {
					if ($p->getProduto() == '') {
						$date = $p->getDateCreated(); // DateTime
						if (! $date instanceof \DateTimeInterface) continue;

						$key = $date->format('Y-m');
						if (! array_key_exists($key, $months)) continue; // fora da janela

						// preferir campo de valor se existir
						$valor = 0.0;
						if (method_exists($p, 'getValor') && $p->getValor() !== null) {
							$valor = (float) $p->getValor();
						} else {
							$tipo = trim(mb_strtolower((string)$p->getTipoPagamento()));
							$valor = $priceMap[$tipo] ?? 0;
						}

						$months[$key] += $valor;
					}
				}
			}

			// 4) preparar arrays para Chart.js (mantendo a ordem)
			$labelsForJs = [];
			$valuesForJs = [];
			foreach ($months as $k => $v) {
				$labelsForJs[] = $labels[$k];
				$valuesForJs[] = $v;
			}

			$this->data['labelsPagamentos'] = $labelsForJs;
			$this->data['valoresPagamentos'] = $valuesForJs;


			$pendentesPagamento = 0;
			$treinosAtualizar = 0;
			$medidasPendentes = 0;
		
			foreach ($alunos as $aluno) {
				// Pagamento pendente
				$pagamento = iterator_to_array($aluno->getPagamento());
				
				$pagamentos = array_filter($pagamento, function ($pg) {
					return empty($pg->getProduto());
				});
					if (!empty($pagamentos)) {
						usort($pagamentos, function ($a, $b) {
							return $b->getDateCreated()->getTimestamp() - $a->getDateCreated()->getTimestamp();
						});
						$ultimoPagamento = $pagamentos[0];
						$diff = (new DateTime())->diff($ultimoPagamento->getDateCreated());
						if ($diff->m >= 1 || $diff->y > 0) {
							$pendentesPagamento++;
						}
					} else {
						$pendentesPagamento++;
					}
				
				// Medidas pendentes
				$medidas = iterator_to_array($aluno->getMedidas());
				if (!empty($medidas)) {
					usort($medidas, function ($a, $b) {
						return $b->getDateCreated()->getTimestamp() - $a->getDateCreated()->getTimestamp();
					});
					$ultimaMedida = $medidas[0];
					$diff = (new DateTime())->diff($ultimaMedida->getDateCreated());
					if ($diff->m >= 1 || $diff->y > 0) {
						$medidasPendentes++;
					}
				} else {
					$medidasPendentes++;
				}
		
				$treinos = $aluno->getTreino();
				$treinoVencido = false;

				foreach ($treinos as $treino) {
					$dataCriacao = $treino->getDateCreated(); 
					$duracaoMeses = $treino->getTempoDuracao(); 

					$dataFinal = clone $dataCriacao;
					$dataFinal->modify("+{$duracaoMeses} weeks");
					
					$hoje = new DateTime();
					if ($hoje > $dataFinal) {
						$treinoVencido = true;
						break; 
					}
				}
			}

		
			// array associativo: chave = id do aluno (ou hash do objeto) => nome
			$alunosPendentes = [];
			$now = new DateTime();

			foreach ($alunos as $aluno) {
				$pagamento = iterator_to_array($aluno->getPagamento());

				$pagamentos = array_filter($pagamento, function ($pg) {
					return empty($pg->getProduto());
				});
				if (!empty($pagamentos)) {
					usort($pagamentos, function ($a, $b) {
						return $b->getDateCreated()->getTimestamp() - $a->getDateCreated()->getTimestamp();
					});
					$ultimoPagamento = $pagamentos[0];
					$lastDate = $ultimoPagamento->getDateCreated();
					if (!($lastDate instanceof \DateTimeInterface)) {
						$lastDate = new \DateTime($lastDate);
					}

					if ($lastDate <= $now) {
						$diff = $now->diff($lastDate);
						$days = (int) $diff->days;

						if ($days > 30) {
							$key = method_exists($aluno, 'getId') ? $aluno->getId() : spl_object_hash($aluno);
							$alunosPendentes[$key] = [
								'nome' => $aluno->getName(),
								'dias' => $days
							];
						}
					}
				} else {
					// nunca pagou → dias pode ser "?" ou total desde o início do cadastro
					$key = method_exists($aluno, 'getId') ? $aluno->getId() : spl_object_hash($aluno);
					$alunosPendentes[$key] = [
						'nome' => $aluno->getName(),
						'dias' => null
					];
				}
			}

			$pendentesPagamento = count($alunosPendentes);

			// agora a contagem é a quantidade de alunos únicos no array
			$pendentesPagamento = count($alunosPendentes);

			$this->data['alunosPendentes'] = $alunosPendentes;
			$this->data['pendentesPagamento'] = $pendentesPagamento;
			$this->data['medidasPendentes'] = $medidasPendentes;
			$this->data['treinosAtualizar'] = $treinosAtualizar;

			$this->render('dashboard');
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
		$user = $this->doctrine->em->getRepository('Entities\User')->findOneBy(['id' => $idUser]);
		$this->object = $user;

		return $this->render('edit-user');
	}

	public function salvarEditUser($idUser)
	{
		$user = $this->doctrine->em->getRepository('Entities\User')->findOneBy(['id' => $idUser]);
		
		$name = $this->input->post('name');
		$email = $this->input->post('email');
		$pass = $this->input->post('password');
		$password_confirm = $this->input->post('senhaConf');
		$bio = $this->input->post('bio');
		
		$user->setName($name);
		$user->setEmail($email);
		$user->setBio($bio);
		
		if (isset($_FILES['picture'])) {
			$arquivo = $_FILES['picture'];
			$nomeTemporario = $arquivo['tmp_name'];
			$nomeOriginal = basename($arquivo['name']);
			$extensao = pathinfo($nomeOriginal, PATHINFO_EXTENSION);

			$novoNome = uniqid('foto_') . "." . $extensao;
			$caminho = "uploads/user/" . $novoNome;

			if (!move_uploaded_file($nomeTemporario, $caminho)) {
				echo json_encode(['status' => false, 'mensagem' => 'Erro ao salvar a foto']);
				return;
			}
			
			$user->setPicture($caminho);
		} else {
			$user->setPicture('');
		}

		if ($pass != '' && $pass == $password_confirm) {
			$user->setPassword($pass);
		}

		$this->doctrine->em->persist($user);
        $this->doctrine->em->flush();

		$this->setMessage("Usuário editado com sucesso.", "success", false);
		return $this->redirect('');
	}


	public function getJsonRegrasDeOutorga()
	{
		// Obter todos os tipos de prestadores
		$tiposPrestadores = $this->doctrine->em->getRepository('Entities\TipoPrestador')->findAll();

		// Obter todas as especializações
		$especializacoes = $this->doctrine->em->getRepository('Entities\Especializacao')->findAll();

		// Inicializar array de regras
		$regras = [];

		// Iterar sobre os tipos de prestadores
		foreach ($tiposPrestadores as $tipoPrestador) {
			// Obter regras de outorga por tipo de prestador
			$regrasPrestador = $this->doctrine->em->getRepository('Entities\RegraOutorga')->procuraRegrasPorPrestador($tipoPrestador->getId());

			// Adicionar regras ao array de regras, evitando duplicatas
			foreach ($regrasPrestador as $key => $value) {
				if (!in_array($value, $regras)) {
					$regras[] = $value;
				}
			}
		}

		// Iterar sobre as especializações
		foreach ($especializacoes as $especializacao) {
			// Obter regras de outorga por especialização
			$regrasEspecializacao = $this->doctrine->em->getRepository('Entities\RegraOutorga')->procuraRegrasPorEspecializacao($especializacao->getId());

			// Adicionar regras ao array de regras, evitando duplicatas
			foreach ($regrasEspecializacao as $key => $value) {
				if (!in_array($value, $regras)) {
					$regras[] = $value;
				}
			}
		}

		// Inicializar array de saída
		$arrayOutput = [];

		// Iterar sobre as regras
		foreach ($regras as $regra) {
			$procedimento = $regra->getProcedimento()->getTitle();
			$especializacoes = $regra->getEspecializacoesArray($regra->getEspecializacoes());
			$tiposPrestadores = $regra->getTiposPrestadoresArray($regra->getPrestadores());

			// Construir o objeto procedimento
			$procedimentoObj = [
				"procedimento" => $procedimento,
				"especializacoes" => $especializacoes,
				"tiposPrestadores" => $tiposPrestadores
			];

			$arrayOutput[] = $procedimentoObj;
		}

		$jsonOutput = json_encode($arrayOutput);

		echo $jsonOutput;

		return;
	}

	public function setRegrasOutorgasByJson()
	{
		header('Content-Type: application/json; charset=utf-8');
		header("access-control-allow-origin: *");

		$json = file_get_contents('php://input');

		$obj = json_decode($json);

		$regrasOutorga = $this->doctrine->em->getRepository('Entities\RegraOutorga')->findActive();
		foreach ($regrasOutorga as $key => $value) {
			$value->setStatus(\Entities\Base::INACTIVED);
			$this->doctrine->em->persist($value);
		}
		$this->doctrine->em->flush();
		$arrayErros = [];
		foreach ($obj as $tupla) {
			$continueForeach = false;
			$procedimento = $this->doctrine->em->getRepository('Entities\Procedimento')->findOneBy(["title" => $tupla->procedimento, "status" => \Entities\Base::ACTIVED]);
			if (!$procedimento) {
				$arrayErros[] = "Procedimento " . $tupla->procedimento . " não encontrado";
				continue;
			}
			$especializacoes = [];
			foreach ($tupla->especializacoes as $key => $value) {
				$especializacao = $this->doctrine->em->getRepository('Entities\Especializacao')->findOneBy(["nome" => $value->nomeEspecializacao, "status" => \Entities\Base::ACTIVED]);
				if (!$especializacao) {
					$arrayErros[] = "Especializacao " . $value->nomeEspecializacao . " não encontrada";
					$continueForeach = true;
					continue;
				}
				$especializacoes[] = $especializacao;
			}
			$tiposPrestadores = [];
			foreach ($tupla->tiposPrestadores as $key => $value) {
				$tiposPrestador = $this->doctrine->em->getRepository('Entities\TipoPrestador')->findOneBy(["nome" => $value->tipoPrestador, "status" => \Entities\Base::ACTIVED]);
				if (!$tiposPrestador) {
					$arrayErros[] = "Tipo de Prestador " . $value->tipoPrestador . " não encontrado";
					$continueForeach = true;
					continue;
				}
				$tiposPrestadores[] = $tiposPrestador;
			}
			if ($continueForeach) {
				continue;
			}
			//	$regraOutorga = $this->doctrine->em->getRepository('Entities\RegraOutorga')->findOneBy(["procedimento" => $procedimento]);
			//	if (!$regraOutorga) {
			$regraOutorga = new \Entities\RegraOutorga();
			//	}
			$regraOutorga->setProcedimento($procedimento);
			$regraOutorga->setEspecializacoes($especializacoes);
			$regraOutorga->setPrestadores($tiposPrestadores);
			$regraOutorga->setStatus(\Entities\Base::ACTIVED);
			$this->doctrine->em->persist($regraOutorga);
			$this->doctrine->em->flush();
		}


		$this->successJson("Sucesso!", $arrayErros);
	}

	public function getJsonRegrasDeDocumentos()
	{
		// Obter todos os tipos de prestadores
		$tiposPrestadores = $this->doctrine->em->getRepository('Entities\TipoPrestador')->findAll();

		// Obter todas as especializações
		$especializacoes = $this->doctrine->em->getRepository('Entities\Especializacao')->findAll();

		// Inicializar array de regras
		$regras = [];

		// Iterar sobre os tipos de prestadores
		foreach ($tiposPrestadores as $tipoPrestador) {
			// Obter regras de outorga por tipo de prestador
			$regrasPrestador = $this->doctrine->em->getRepository('Entities\RegraDocObrigatorio')->procuraRegrasPorPrestador($tipoPrestador->getId());

			// Adicionar regras ao array de regras, evitando duplicatas
			foreach ($regrasPrestador as $key => $value) {
				if (!in_array($value, $regras)) {
					$regras[] = $value;
				}
			}
		}

		// Iterar sobre as especializações
		foreach ($especializacoes as $especializacao) {
			// Obter regras de outorga por especialização
			$regrasEspecializacao = $this->doctrine->em->getRepository('Entities\RegraDocObrigatorio')->procuraRegrasPorEspecializacao($especializacao->getId());

			// Adicionar regras ao array de regras, evitando duplicatas
			foreach ($regrasEspecializacao as $key => $value) {
				if (!in_array($value, $regras)) {
					$regras[] = $value;
				}
			}
		}
		// Inicializar array de saída
		$arrayOutput = [];

		// Iterar sobre as regras
		foreach ($regras as $regra) {
			$documento = $regra->getTipoDocumento()->getTitulo();
			$especializacoes = $regra->getEspecializacoesArray($regra->getEspecializacoes());

			$tiposPrestadores = $regra->getTiposPrestadoresArray($regra->getPrestadores());

			// Construir o objeto procedimento
			$procedimentoObj = [
				"documentos" => $documento,
				"especializacoes" => $especializacoes,
				"tiposPrestadores" => $tiposPrestadores
			];

			$arrayOutput[] = $procedimentoObj;
		}

		$jsonOutput = json_encode($arrayOutput);

		echo $jsonOutput;

		return;
	}

	public function setRegrasDocumentosByJson()
	{
		header('Content-Type: application/json; charset=utf-8');
		header("access-control-allow-origin: *");

		$json = file_get_contents('php://input');

		$obj = json_decode($json);

		$regrasDocumentos = $this->doctrine->em->getRepository('Entities\RegraDocObrigatorio')->findActive();
		foreach ($regrasDocumentos as $key => $value) {
			$value->setStatus(\Entities\Base::INACTIVED);
			$this->doctrine->em->persist($value);
		}
		$this->doctrine->em->flush();
		$arrayErros = [];
		foreach ($obj as $tupla) {
			$continueForeach = false;
			$documentos = $this->doctrine->em->getRepository('Entities\TipoDocumento')->findOneBy(["titulo" => $tupla->documentos, "status" => \Entities\Base::ACTIVED]);
			if (!$documentos) {
				$arrayErros[] = "Documentos " . $tupla->documentos . " não encontrado";
				continue;
			}
			$especializacoes = [];
			foreach ($tupla->especializacoes as $key => $value) {
				$especializacao = $this->doctrine->em->getRepository('Entities\Especializacao')->findOneBy(["nome" => $value->nomeEspecializacao, "status" => \Entities\Base::ACTIVED]);
				if (!$especializacao) {
					$arrayErros[] = "Especializacao " . $value->nomeEspecializacao . " não encontrada";
					$continueForeach = true;
					continue;
				}
				$especializacoes[] = $especializacao;
			}
			$tiposPrestadores = [];
			foreach ($tupla->tiposPrestadores as $key => $value) {
				$tiposPrestador = $this->doctrine->em->getRepository('Entities\TipoPrestador')->findOneBy(["nome" => $value->tipoPrestador, "status" => \Entities\Base::ACTIVED]);
				if (!$tiposPrestador) {
					$arrayErros[] = "Tipo de Prestador " . $value->tipoPrestador . " não encontrado";
					$continueForeach = true;
					continue;
				}
				$tiposPrestadores[] = $tiposPrestador;
			}
			if ($continueForeach) {
				continue;
			}
			$regraDocumento = $this->doctrine->em->getRepository('Entities\RegraDocObrigatorio')->findOneBy(["tipo_documento" => $documentos]);
			if (!$regraDocumento) {
				$regraDocumento = new \Entities\RegraDocObrigatorio();
			}
			$regraDocumento->setTipoDocumento($documentos);
			$regraDocumento->setEspecializacoes($especializacoes);
			$regraDocumento->setPrestadores($tiposPrestadores);
			$regraDocumento->setStatus(\Entities\Base::ACTIVED);
			$this->doctrine->em->persist($regraDocumento);
			$this->doctrine->em->flush();
		}


		$this->successJson("Sucesso!", $arrayErros);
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
		$this->module = $this->doctrine->em->getRepository('Entities\Module')->findOneBy(['controller' => 'Sincronizações']);
		
		return $this->render('sincronizacoes');
	}

	public function adicionarTreino($id = null)
	{
		$this->module = '';
		
		if ($id) {
			$aluno = $this->doctrine->em->getRepository('Entities\Alunos')->findOneBy(['id' => $id, 'status' => \Entities\Base::ACTIVED]);

			$this->data['object'] = $aluno;
		} else {
			$alunos = $this->doctrine->em->getRepository('Entities\Alunos')->findBy(['status' => \Entities\Base::ACTIVED]);

			$this->data['alunos'] = $alunos;
		}

		$exercicios = $this->doctrine->em->getRepository('Entities\Exercicios')->findBy(['status' => \Entities\Base::ACTIVED]);

		$this->data['exercicios'] = $exercicios;

		return $this->render('add-treino');
	}

	public function salvarTreino($id = null)
{

    $alunos = [];


    if ($id) {
        $aluno = $this->doctrine->em->getRepository('Entities\Alunos')->findOneBy([
            'id' => $id,
            'status' => \Entities\Base::ACTIVED
        ]);

        if ($aluno) {
            $alunos[] = $aluno;
        }
    } else {

        $idsAlunos = $this->input->post('alunos[]');

        if (is_array($idsAlunos)) {
            foreach ($idsAlunos as $idAluno) {
                $aluno = $this->doctrine->em->getRepository('Entities\Alunos')->findOneBy([
                    'id' => $idAluno,
                    'status' => \Entities\Base::ACTIVED
                ]);

                if ($aluno) {
                    $alunos[] = $aluno;
                }
            }
        }
    }

    if (empty($alunos)) {
        $this->setMessage("Nenhum aluno válido foi encontrado.", "error", false);
        return $this->redirect('');
    }

    $treinos = [];

    foreach ($this->input->post() as $key => $value) {
        if (preg_match('/^name_treino_(\d+)$/', $key, $matches)) {
            $treino_index = $matches[1];
            if (!isset($treinos[$treino_index])) {
                $grupos = $this->input->post('grupos_' . $treino_index);
                $treinos[$treino_index] = [
                    'name_treino' => $value,
                    'tempo' => $this->input->post('tempo_' . $treino_index),
                    'grupos' => is_array($grupos) ? implode(', ', $grupos) : $grupos,
                    'exercicios' => []
                ];
            }
        }

        if (preg_match('/^exercicio_(\d+)_(\d+)$/', $key, $matches)) {
            $treino_index = $matches[1];
            $exercicio_index = $matches[2];
            if (isset($treinos[$treino_index])) {
                $treinos[$treino_index]['exercicios'][$exercicio_index] = [
                    'exercicio' => $value,
                    'series' => $this->input->post('series_' . $treino_index . '_' . $exercicio_index),
                    'repeticoes' => $this->input->post('repeticoes_' . $treino_index . '_' . $exercicio_index),
                ];
            }
        }
    }

    $biSets = [];
    foreach ($_POST as $key => $value) {
        if (preg_match('/^biset_(\d+)_\d+$/', $key, $matches)) {
            $treinoIndex = $matches[1];
            if (!isset($biSets[$treinoIndex])) {
                $biSets[$treinoIndex] = [];
            }
            if (is_array($value) && count($value) == 2) {
                $biSets[$treinoIndex][] = [$value[0], $value[1]];
            }
        }
    }

    foreach ($alunos as $aluno) {
        foreach ($treinos as $treino_index => $value) {
            $treino = new \Entities\Treino();
            $treino->setName($value['name_treino']);
            $treino->setTempoDuracao($value['tempo']);
            $treino->setGruposMusculares($value['grupos']);
            $treino->setAluno($aluno);

            $this->doctrine->em->persist($treino);
            $this->doctrine->em->flush();
            $exercicioIndexMap = [];

            foreach ($value['exercicios'] as $exercicio_index => $exercicioData) {
                $treinoExercicio = new \Entities\TreinoExercicio();
                $exercicio = $this->doctrine->em->getRepository('Entities\Exercicios')->findOneBy([
                    'id' => $exercicioData['exercicio']
                ]);

                $treinoExercicio->setExercicio($exercicio);
                $treinoExercicio->setTreino($treino);
                $treinoExercicio->setRepeticoes($exercicioData['repeticoes']);
                $treinoExercicio->setSeries($exercicioData['series']);

                $exercicioIndexMap[$exercicio_index] = $treinoExercicio;

                $this->doctrine->em->persist($treinoExercicio);
                $this->doctrine->em->flush();
            }

            if (!empty($biSets[$treino_index])) {
                foreach ($biSets[$treino_index] as [$idx1, $idx2]) {
                    if (isset($exercicioIndexMap[$idx1]) && isset($exercicioIndexMap[$idx2])) {
                        $ex1 = $exercicioIndexMap[$idx1];
                        $ex2 = $exercicioIndexMap[$idx2];

                        $ex1->setBiSet($ex2);
                        $ex2->setBiSet($ex1);
                    }
                }
            }

            $this->doctrine->em->flush();
        }
	}

	$this->setMessage("Treino cadastrado com sucesso.", "success", false);
	return $this->redirect('treino');
}

public function salvarEditTreino($id)
{
    $treino = $this->doctrine->em->getRepository('Entities\Treino')->findOneBy([
        'id' => $id,
        'status' => \Entities\Base::ACTIVED
    ]);

    if (!$treino) {
        $this->setMessage("Treino não encontrado.", "danger", false);
        return $this->redirect('');
    }

    $post = $this->input->post();

    // Atualiza dados do treino
    $treino->setName($post['name_treino']);
    $treino->setTempoDuracao($post['tempo']);
    $treino->setGruposMusculares(implode(', ', $post['grupos'] ?? []));

    // Remove exercícios antigos
	foreach ($treino->getExercicio() as $te) {
		$te->setBiSet(null);	
	}
	$this->doctrine->em->flush();

	foreach ($treino->getExercicio() as $te) {
		$this->doctrine->em->remove($te);
	}
	$this->doctrine->em->flush();

    $exercicioIndexMap = [];

    // Recria exercícios
    foreach ($post as $key => $value) {
        if (preg_match('/^exercicio_(\d+)$/', $key, $matches)) {
            $index = $matches[1];

            $exercicio = $this->doctrine->em->getRepository('Entities\Exercicios')->findOneBy([
                'id' => $value
            ]);

            if ($exercicio) {
                $treinoExercicio = new \Entities\TreinoExercicio();
                $treinoExercicio->setExercicio($exercicio);
                $treinoExercicio->setTreino($treino);
                $treinoExercicio->setRepeticoes($post['repeticoes_' . $index] ?? '');
                $treinoExercicio->setSeries($post['series_' . $index] ?? '');

                $exercicioIndexMap[$index] = $treinoExercicio;

                $this->doctrine->em->persist($treinoExercicio);
            }
        }
    }

    $this->doctrine->em->flush();

    // Monta os BiSets se houver
	$biSets = [];
	foreach ($_POST as $key => $value) {
		if (preg_match('/^biset_(\d+)$/', $key, $matches)) {
			if (is_array($value) && count($value) == 2) {
				$biSets[] = [$value[0], $value[1]];
			}
		}
	}
	
	foreach ($biSets as [$idx1, $idx2]) {
	
		if (isset($exercicioIndexMap[$idx1]) && isset($exercicioIndexMap[$idx2])) {
			
			$ex1 = $exercicioIndexMap[$idx1];
			$ex2 = $exercicioIndexMap[$idx2];
	
			$ex1->setBiSet($ex2);
			$ex2->setBiSet($ex1);
	
			
			$this->doctrine->em->flush();
		} else {

		}
	}
	

    $this->doctrine->em->flush();

    $this->setMessage("Treino atualizado com sucesso.", "success", false);
    return $this->redirect('treino');
}


public function editarTreino($id)
{
	
		$teino = $this->doctrine->em->getRepository('Entities\Treino')->findOneBy(['id' => $id]);
		
		$this->data['object'] = $teino;

	$exercicios = $this->doctrine->em->getRepository('Entities\Exercicios')->findBy(['status' => \Entities\Base::ACTIVED]);

	$this->data['exercicios'] = $exercicios;

	return $this->render('treino/edit');
}
public function copiarTreino()
{
    $treinoId = $_POST['treinoId'];
    $alunoIds = $_POST['alunoIds'] ?? [];

    $treinoRepo = $this->doctrine->em->getRepository('Entities\Treino');
    $alunoRepo  = $this->doctrine->em->getRepository('Entities\Alunos');

    $treinoOriginal = $treinoRepo->find($treinoId);

    // Converte treino original em array compatível com sua função de criação
    $dadosTreino = [
        'name_treino' => $treinoOriginal->getName(),
        'tempo' => $treinoOriginal->getTempoDuracao(),
        'grupos' => $treinoOriginal->getGruposMusculares(),
        'exercicios' => [],
    ];

    $biSetTemp = [];
    $index = 0;
    foreach ($treinoOriginal->getExercicio() as $treinoExercicio) {
        $dadosTreino['exercicios'][] = [
            'exercicio' => $treinoExercicio->getExercicio()->getId(),
            'repeticoes' => $treinoExercicio->getRepeticoes(),
            'series' => $treinoExercicio->getSeries(),
        ];

        $biSet = $treinoExercicio->getBiSet();
        if ($biSet) {
            $biSetIndex = array_search($biSet, $treinoOriginal->getExercicio()->toArray(), true);
            if ($biSetIndex !== false && $biSetIndex > $index) {
                $biSetTemp[] = [$index, $biSetIndex];
            }
        }

        $index++;
    }

    // Agora, use sua lógica atual para cada aluno
    $treinos = [$dadosTreino];
    $biSets = [$biSetTemp];

    $alunos = [];
    foreach ($alunoIds as $id) {
        $alunos[] = $alunoRepo->find($id);
    }

    // Chama sua lógica padrão com os dados montados
    $this->criarTreinosParaAlunos($alunos, $treinos, $biSets);
}


private function criarTreinosParaAlunos(array $alunos, array $treinos, array $biSets = [])
{
    foreach ($alunos as $aluno) {
        foreach ($treinos as $treino_index => $value) {
            $treino = new \Entities\Treino();
            $treino->setName($value['name_treino']);
            $treino->setTempoDuracao($value['tempo']);
            $treino->setGruposMusculares($value['grupos']);
            $treino->setAluno($aluno);

            $this->doctrine->em->persist($treino);
            $this->doctrine->em->flush();

            $exercicioIndexMap = [];

            foreach ($value['exercicios'] as $exercicio_index => $exercicioData) {
                $treinoExercicio = new \Entities\TreinoExercicio();
                $exercicio = $this->doctrine->em->getRepository('Entities\Exercicios')->findOneBy([
                    'id' => $exercicioData['exercicio']
                ]);

                $treinoExercicio->setExercicio($exercicio);
                $treinoExercicio->setTreino($treino);
                $treinoExercicio->setRepeticoes($exercicioData['repeticoes']);
                $treinoExercicio->setSeries($exercicioData['series']);

                $exercicioIndexMap[$exercicio_index] = $treinoExercicio;

                $this->doctrine->em->persist($treinoExercicio);
                $this->doctrine->em->flush();
            }

            if (!empty($biSets[$treino_index])) {
                foreach ($biSets[$treino_index] as [$idx1, $idx2]) {
                    if (isset($exercicioIndexMap[$idx1]) && isset($exercicioIndexMap[$idx2])) {
                        $ex1 = $exercicioIndexMap[$idx1];
                        $ex2 = $exercicioIndexMap[$idx2];

                        $ex1->setBiSet($ex2);
                        $ex2->setBiSet($ex1);
                    }
                }
            }

            $this->doctrine->em->flush();
        }
    }
}
	public function adicionarMedidas($id = null)
	{
		$this->module = '';

		if ($id) {
			$aluno = $this->doctrine->em->getRepository('Entities\Alunos')->findOneBy(['id' => $id, 'status' => \Entities\Base::ACTIVED]);

			$this->data['object'] = $aluno;
		} else {

			$alunos = $this->doctrine->em->getRepository('Entities\Alunos')->findBy(['status' => \Entities\Base::ACTIVED]);

			$this->data['alunos'] = $alunos;
		}

		$exercicios = $this->doctrine->em->getRepository('Entities\Exercicios')->findBy(['status' => \Entities\Base::ACTIVED]);

		
		$this->data['exercicios'] = $exercicios;

		return $this->render('add-medidas');
	}

	public function salvarMedidas($id = null)
	{
		if ($id) {
			$aluno = $this->doctrine->em->getRepository('Entities\Alunos')->findOneBy(['id' => $id, 'status' => \Entities\Base::ACTIVED]);
		} else {
			$idAluno = $this->input->post('alunos');

			$aluno = $this->doctrine->em->getRepository('Entities\Alunos')->findOneBy(['id' => $idAluno, 'status' => \Entities\Base::ACTIVED]);
		}

		$peso = $this->input->post('peso');
		$altura = $this->input->post('altura');
		$imc = $this->input->post('imc');
		$abdomen = $this->input->post('abdomen');
		$cintura = $this->input->post('cintura');
		$quadril = $this->input->post('quadril');
		$peito = $this->input->post('peito');
		$coxa = $this->input->post('coxa');
		$panturrilha = $this->input->post('panturrilha');
		$biceps = $this->input->post('biceps');
		$antebraco = $this->input->post('antebraco');

		
		$medidas = new \Entities\Medidas();

		$medidas->setPeso($peso);
		$medidas->setAltura($altura);
		$medidas->setImc($imc);
		$medidas->setAbdomem($abdomen);
		$medidas->setCintura($cintura);
		$medidas->setQuadril($quadril);
		$medidas->setPeito($peito);
		$medidas->setCoxa($coxa);
		$medidas->setPanturilha($panturrilha);
		$medidas->setBiceps($biceps);
		$medidas->setAntebraco($antebraco);

		$medidas->setAluno($aluno);

		$this->doctrine->em->persist($medidas);
		$this->doctrine->em->flush();

		$this->setMessage("Medidas cadastradas com sucesso.", "success", false);
		 return $this->redirect('');
	}

	public function registrarVenda()
	{
		$valor          = $this->input->post('valor');
		$produto        = $this->input->post('produto');
		$alunos         = $this->input->post('alunos');            // array ou único ID
		$pagamentoFeito = $this->input->post('pagamento');         // 1 ou 0

		if (!$valor || !$produto) {
			echo json_encode(["status" => "error", "msg" => "Dados incompletos."]);
			return;
		}

		
		// Cria pagamento
		$pagamento = new \Entities\Pagamento();
		$pagamento->setTipoPagamento('Venda');
		$pagamento->setProduto($produto);
		$pagamento->setFormaPagamento(floatval($valor));   // ajuste correto aqui

		// Define se foi pago
		$pagamento->setPago($pagamentoFeito == 1 ? true : false);

		// Se veio lista de alunos
		if (!empty($alunos)) {
			// Caso seja um único aluno, transforma em array
			if (!is_array($alunos)) {
				$alunos = [$alunos];
			}

			foreach ($alunos as $alunoId) {
				$aluno = $this->doctrine->em->getRepository('Entities\Alunos')->find($alunoId);
				if ($aluno) {
					$pagamento->setAluno($aluno); // precisa existir o método addAluno()
				}
			}
		}

		// Salva no banco
		$this->doctrine->em->persist($pagamento);
		$this->doctrine->em->flush();

		echo json_encode([
			"status" => "success",
			"msg" => "Venda registrada com sucesso!"
		]);
	}

	public function registrarPagamentoProduto($id = null)
	{
		$produto = $this->doctrine->em->getRepository('Entities\Pagamento')
				->findOneBy(['id' => $id, 'status' => \Entities\Base::ACTIVED]);

		$produto->setPago(true);
		$this->doctrine->em->persist($produto);
		$this->doctrine->em->flush();
	
		echo json_encode([
			"status" => "success",
			"msg" => "Pagamento registrado com sucesso!"
		]);
	}

	
		public function registrarPagamento($id = null)
	{
		if ($id != null) { 
			$aluno = $this->doctrine->em->getRepository('Entities\Alunos')
				->findOneBy(['id' => $id, 'status' => \Entities\Base::ACTIVED]);
		} else {
			$aluno_id = $this->input->post('aluno');
			$aluno = $this->doctrine->em->getRepository('Entities\Alunos')
				->findOneBy(['id' => $aluno_id, 'status' => \Entities\Base::ACTIVED]);
		}
	
		$tipo_pagamento  = $this->input->post('tipo_pagamento');
		$forma_pagamento = $this->input->post('forma_pagamento');
	
		$pagamento = new \Entities\Pagamento();
		$pagamento->setAluno($aluno);
		$pagamento->setTipoPagamento($tipo_pagamento);
		$pagamento->setFormaPagamento($forma_pagamento);
	
		$ultimoPagamento = $this->doctrine->em
			->getRepository('Entities\Pagamento')
			->findOneBy(['aluno' => $aluno, 'produto' => ''], ['id' => 'DESC']);
	
		$isAntecipado = false;
		$hoje = new \DateTime('now');
	
		$diaVencimento = $aluno->getDiaVencimento();
	
		
		if ($ultimoPagamento) {

			// Data base: referente ou created
			$dataBase = $ultimoPagamento->getDataReferente()
				? clone $ultimoPagamento->getDataReferente()
				: clone $ultimoPagamento->getDateCreated();

			// Diferença em dias entre hoje e a data base
			$diffDias = $dataBase->diff($hoje)->days;

			// --- NOVA REGRA ---
			// Se último pagamento foi há +60 dias (2 meses)
			if ($diffDias > 60) {

				// Jogamos a data referente para o mês atual no dia do vencimento
				$dataReferente = new \DateTime('now');
				$dataReferente->setDate(
					$dataReferente->format("Y"),
					$dataReferente->format("m"),
					$diaVencimento
				);

			} else {

				// Continuidade normal: +1 mês para a próxima referência
				$dataReferente = clone $dataBase;
				$dataReferente->modify('+1 month');

				// Ajusta para o dia do vencimento
				$dataReferente->setDate(
					$dataReferente->format("Y"),
					$dataReferente->format("m"),
					$diaVencimento
				);
			}

			// Verificação de pagamento antecipado (igual antes)
			$dataUltimo = $ultimoPagamento->getDateCreated();

			$vencimento = clone $dataUltimo;
			$vencimento->modify('+30 days');

			$limiteAntecipado = clone $vencimento;
			$limiteAntecipado->modify('-5 days');

			if ($hoje <= $limiteAntecipado) {
				$isAntecipado = true;
			}

		} else {
			// Primeiro pagamento
			$dataReferente = new \DateTime('now');

			if ((int)$dataReferente->format("d") <= $diaVencimento) {
				$dataReferente->setDate(
					$dataReferente->format("Y"),
					$dataReferente->format("m"),
					$diaVencimento
				);
			} else {
				$dataReferente->modify('+1 month');
				$dataReferente->setDate(
					$dataReferente->format("Y"),
					$dataReferente->format("m"),
					$diaVencimento
				);
			}
		}


		$pagamento->setDataReferente($dataReferente);
	
		$pontosAtuais = $aluno->getPontos();
	
		if ($isAntecipado) {
			$aluno->setPontos($pontosAtuais + 25);
		} else {
			$aluno->setPontos($pontosAtuais + 15);
		}
		
		$this->doctrine->em->persist($aluno);
		$this->doctrine->em->persist($pagamento);
		$this->doctrine->em->flush();
	
		echo json_encode([
			"status" => "success",
			"msg" => "Pagamento registrado com sucesso!"
		]);
	}

	public function pontos()
	{
		
        $alunos = $this->doctrine->em
        ->createQueryBuilder()
        ->select('a')
        ->from('Entities\Alunos', 'a')
        ->orderBy('a.pontos', 'DESC')
        ->getQuery()
        ->getResult();
    

        $this->data['alunos'] = $alunos;

		return $this->render('pontos');
	}


public function instagramPontos($alunoId)
{
    if (!$alunoId) {
        echo json_encode([
            'success' => false,
            'message' => 'Aluno inválido'
        ]);
        return;
    }

    $aluno = $this->doctrine->em
        ->getRepository('Entities\Alunos')
        ->find($alunoId);

    if (!$aluno) {
        echo json_encode([
            'success' => false,
            'message' => 'Aluno não encontrado'
        ]);
        return;
    }

    // 🔎 pega a última presença
    $presenca = null;
    if (!$aluno->getPresenca()->isEmpty()) {
        $criteria = Criteria::create()
            ->orderBy(['dateCreated' => Criteria::DESC])
            ->setMaxResults(1);

        $presenca = $aluno->getPresenca()
            ->matching($criteria)
            ->first();
    }

    if (!$presenca) {
        echo json_encode([
            'success' => false,
            'message' => 'Nenhuma presença encontrada'
        ]);
        return;
    }

    // ❌ não compartilhou ou já foi usado
    if (!$presenca->getCompartilhou()) {
        echo json_encode([
            'success' => false,
            'message' => 'Compartilhamento não disponível'
        ]);
        return;
    }

    // ➕ soma pontos
    $aluno->setPontos($aluno->getPontos() + 2);

    // 🔒 trava para não pontuar novamente
    $presenca->setCompartilhou(false);

    $this->doctrine->em->persist($aluno);
    $this->doctrine->em->persist($presenca);
    $this->doctrine->em->flush();

    echo json_encode(['success' => true]);
}


	public function pagamento()
	{
		$this->module = '';
		
		$pagamentos = $this->doctrine->em->getRepository('Entities\Pagamento')->findAll();

		$porDia = [];
		$porSemana = [];
		$porMes = [];
	
		foreach ($pagamentos as $pagamento) {
			$data = $pagamento->getDateCreated()->format('Y-m-d');
			$semana = (new DateTime($data))->format("o - W"); // ano - semana
			$mes = (new DateTime($data))->format("m - Y");
	
			if (!isset($porDia[$data])) $porDia[$data] = 0;
			$porDia[$data]++;
	
			if (!isset($porSemana[$semana])) $porSemana[$semana] = 0;
			$porSemana[$semana]++;
	
			if (!isset($porMes[$mes])) $porMes[$mes] = 0;
			$porMes[$mes]++;
		}
	
		$now = new DateTime();
	
		// -------- Por Dia (últimos 6 dias) --------
		$dias = [];
		for ($i = 5; $i >= 0; $i--) {
			$data = (clone $now)->modify("-{$i} days")->format("Y-m-d");
			$dias[$data] = isset($porDia[$data]) ? $porDia[$data] : 0;
		}
	
		// -------- Por Semana (últimas 6 semanas) --------
		$semanas = [];
		for ($i = 5; $i >= 0; $i--) {
			$dataSemana = (clone $now)->modify("-{$i} weeks");
			$semana = $dataSemana->format("o - W");
			$semanas[$semana] = isset($porSemana[$semana]) ? $porSemana[$semana] : 0;
		}
	
		// -------- Por Mês (últimos 6 meses com ordenação correta) --------
		$mesesOrdenados = [];
		for ($i = 5; $i >= 0; $i--) {
			$dataMes = (clone $now)->modify("-{$i} months");
			$mesLabel = $dataMes->format("m - Y");
			$chaveOrdenacao = $dataMes->format("Y-m");
	
			if (!isset($porMes[$mesLabel])) {
				$porMes[$mesLabel] = 0;
			}
	
			$mesesOrdenados[$chaveOrdenacao] = $mesLabel;
		}
	
		ksort($mesesOrdenados);
	
		$meses = [];
		foreach ($mesesOrdenados as $ordenado => $mesLabel) {
			$meses[$mesLabel] = $porMes[$mesLabel];
		}
	
		$this->data['pagamentosDia'] = $dias;
		$this->data['pagamentosSemana'] = $semanas;
		$this->data['pagamentosMes'] = $meses;
	

		$hoje = Carbon::now();
		$inicioSemana = $hoje->copy()->startOfWeek(); 
		$fimSemana = $hoje->copy()->endOfWeek(); 
		$inicioMes = $hoje->copy()->startOfMonth();
		$fimMes = $hoje->copy()->endOfMonth();

		$recebidoDia = 0;
		$recebidoSemana = 0;
		$recebidoMes = 0;
		$pixDia = $cartaoDia = $especieDia = 0;
		$pixSemana = $cartaoSemana = $especieSemana = 0;
		$pixMes = $cartaoMes = $especieMes = 0;
		$vendaDia = $vendaSemana = $vendaMes = 0;

		foreach ($pagamentos as $pagamento) {
			$tipo = $pagamento->getTipoPagamento();
			$forma = $pagamento->getFormaPagamento();
			$dataPagamento = Carbon::instance($pagamento->getDateCreated()); 

			$valor = 0;
			if ($tipo === 'Integral') {
				$valor = 50;
			} elseif ($tipo === 'Promoção Casal') {
				$valor = 45;
			} elseif ($tipo === 'Venda') {
				$valor = is_numeric($forma) ? floatval($forma) : 0;
			}

			if ($dataPagamento->isSameDay($hoje)) {
				if ($tipo === 'Venda') {
					$vendaDia += $valor;
					$recebidoDia += $valor;
		
				} else {
					$recebidoDia += $valor;
		
					if ($forma === 'Pix') $pixDia += $valor;
					elseif ($forma === 'Cartão') $cartaoDia += $valor;
					elseif ($forma === 'Espécie') $especieDia += $valor;
				}
			}

			if ($dataPagamento->between($inicioSemana, $fimSemana)) {
				if ($tipo === 'Venda') {
					$vendaSemana += $valor;
					$recebidoSemana += $valor;
				} else {
					$recebidoSemana += $valor;
		
					if ($forma === 'Pix') $pixSemana += $valor;
					elseif ($forma === 'Cartão') $cartaoSemana += $valor;
					elseif ($forma === 'Espécie') $especieSemana += $valor;
				}
			}

			if ($dataPagamento->between($inicioMes, $fimMes)) {
				if ($tipo === 'Venda') {
					$vendaMes += $valor;
					$recebidoMes += $valor;
				} else {
					$recebidoMes += $valor;
		
					if ($forma === 'Pix') $pixMes += $valor;
					elseif ($forma === 'Cartão') $cartaoMes += $valor;
					elseif ($forma === 'Espécie') $especieMes += $valor;
				}
			}
		}

		$this->data['recebidoDia'] = $recebidoDia;
		$this->data['recebidoSemana'] = $recebidoSemana;
		$this->data['recebidoMes'] = $recebidoMes;
		
		$this->data['pixDia'] = $pixDia;
		$this->data['cartaoDia'] = $cartaoDia;
		$this->data['especieDia'] = $especieDia;
		
		$this->data['pixSemana'] = $pixSemana;
		$this->data['cartaoSemana'] = $cartaoSemana;
		$this->data['especieSemana'] = $especieSemana;
		
		$this->data['pixMes'] = $pixMes;
		$this->data['cartaoMes'] = $cartaoMes;
		$this->data['especieMes'] = $especieMes;

		$this->data['vendaDia'] = $vendaDia;
		$this->data['vendaSemana'] = $vendaSemana;
		$this->data['vendaMes'] = $vendaMes;

		$alunos = $this->doctrine->em->getRepository('Entities\Alunos')->findAll();
		$this->data['alunos'] = $alunos;

		$pagamentosVenda = $this->doctrine->em->getRepository('Entities\Pagamento')->findBy(['tipo' => 'Venda']);
		$this->data['pagamentosVenda'] = $pagamentosVenda;


		$inicioMesAtual = (new DateTime('first day of this month'))->setTime(0, 0, 0);
		$fimMesAtual = (new DateTime('last day of this month'))->setTime(23, 59, 59);

		$inicioMesAnterior = (new DateTime('first day of last month'))->setTime(0, 0, 0);
		$fimMesAnterior = (new DateTime('last day of last month'))->setTime(23, 59, 59);

		$qbAtual = $this->doctrine->em->getRepository('Entities\Pagamento')
			->createQueryBuilder('p');
			

		$qbAtual->where('p.date_created BETWEEN :inicioMesAtual AND :fimMesAtual')
			->andWhere('p.aluno IS NOT NULL') 
			->andWhere('(p.produto IS NULL OR p.produto = :vazio)')
			->setParameter('inicioMesAtual', $inicioMesAtual)
			->setParameter('fimMesAtual', $fimMesAtual)
			->setParameter('vazio', '')
			->orderBy('p.date_created', 'DESC');
	

		$pagamentosMesAtual = $qbAtual->getQuery()->getResult();

		$qbAnterior = $this->doctrine->em->getRepository('Entities\Pagamento')
			->createQueryBuilder('p');

		$qbAnterior->where('p.date_created BETWEEN :inicioMesAnterior AND :fimMesAnterior')
			->andWhere('p.aluno IS NOT NULL') 
			->andWhere('(p.produto IS NULL OR p.produto = :vazio)')
			->setParameter('inicioMesAnterior', $inicioMesAnterior)
			->setParameter('fimMesAnterior', $fimMesAnterior)
			->setParameter('vazio', '')
			->orderBy('p.date_created', 'DESC');

		$pagamentosMesAnterior = $qbAnterior->getQuery()->getResult();

		$this->data['pagamentosMesAtual'] = $pagamentosMesAtual;
		$this->data['pagamentosMesAnterior'] = $pagamentosMesAnterior;

		$hoje = new DateTime();
		$limite = (clone $hoje)->modify('-30 days');
		$qb = $this->doctrine->em->createQueryBuilder();

		$qb->select('p')
			->from('Entities\Pagamento', 'p')
			->join('p.aluno', 'a')
			->where('p.date_created = (
				SELECT MAX(p2.date_created) 
				FROM Entities\Pagamento p2 
				WHERE p2.aluno = a
			)')
			->andWhere('p.date_created < :limite')
			->andWhere('(p.produto IS NULL OR p.produto = :vazio)')
			->setParameter('limite', $limite)
			->setParameter('vazio', '')
			->orderBy('p.date_created', 'ASC');

		$pagamentosPendentes = $qb->getQuery()->getResult();

		$alunosSemPagamento = $this->doctrine->em->createQueryBuilder()
			->select('a')
			->from('Entities\Alunos', 'a')
			->leftJoin('Entities\Pagamento', 'p', 'WITH', 'p.aluno = a')
			->where('p.id IS NULL')
			->getQuery()
			->getResult();

		$this->data['pagamentosPendentes'] = $pagamentosPendentes;
		$this->data['alunosSemPagamento'] = $alunosSemPagamento;

		return $this->render('pagamento');
	}

	public function buscarExercicios()
	{
		$grupos = $this->input->post('grupos'); // array de nomes ou IDs dos grupos musculares

		if (!$grupos || !is_array($grupos)) {
			echo json_encode([]);
			return;
		}

		$qb = $this->doctrine->em->createQueryBuilder();
		$qb->select('e')
		->from('Entities\Exercicios', 'e')
		->where('e.status = :status')
		->andWhere('e.grupo_muscular IN (:grupos)')
		->setParameter('status', \Entities\Base::ACTIVED)
		->setParameter('grupos', $grupos);

		$exercicios = $qb->getQuery()->getResult();

		$retorno = array_map(function ($e) {
			return [
				'id' => $e->getId(),
				'nome' => $e->getName(),
			];
		}, $exercicios);

		echo json_encode($retorno);
	}

	public function desativarTreino($id)
	{
		$treino = $this->doctrine->em->getRepository('Entities\Treino')->findOneBy(['id' => $id]);
		$aluno = $treino->getAluno();
		if ($treino) {
			$treino->setStatus(0);
			
			$this->doctrine->em->persist($treino);
			$this->doctrine->em->flush();

		}
		return $this->redirect('aluno/visualizar/' . $aluno->getId());
	}

	public function consultarExercicio()
	{
		$exercicio = $this->doctrine->em->getRepository('Entities\Exercicios')->findOneBy(['id' => $_POST['id']]);
	
		$image = base_Url() . 'uploads/exercicios/' . $exercicio->getPicture();
		
		$this->successJson($image, "success");
	}


	public function salvarTreinoBiblioteca()
	{
		$treino = new \Entities\Biblioteca();


		$post = $this->input->post();

		// Atualiza dados do treino
		$treino->setName($post['name_treino']);
		$treino->setGruposMusculares(implode(', ', $post['grupos'] ?? []));
		$treino->setGenero($post['genero']);
		$treino->setNivel($post['nivel']);
		
		$exercicioIndexMap = [];

		// Recria exercícios
		foreach ($post as $key => $value) {
			if (preg_match('/^exercicio_(\d+)$/', $key, $matches)) {
				$index = $matches[1];

				$exercicio = $this->doctrine->em->getRepository('Entities\Exercicios')->findOneBy([
					'id' => $value
				]);

				if ($exercicio) {
					$treinoExercicio = new \Entities\TreinoExercicio();
					$treinoExercicio->setExercicio($exercicio);
					$treinoExercicio->setTreinoBibli($treino);
					$treinoExercicio->setRepeticoes($post['repeticoes_' . $index] ?? '');
					$treinoExercicio->setSeries($post['series_' . $index] ?? '');

					$exercicioIndexMap[$index] = $treinoExercicio;

					$this->doctrine->em->persist($treinoExercicio);
				}
			}
		}
		$this->doctrine->em->persist($treino);
		$this->doctrine->em->flush();

		// Monta os BiSets se houver
		$biSets = [];
		foreach ($_POST as $key => $value) {
			if (preg_match('/^biset_(\d+)$/', $key, $matches)) {
				if (is_array($value) && count($value) == 2) {
					$biSets[] = [$value[0], $value[1]];
				}
			}
		}
		
		foreach ($biSets as [$idx1, $idx2]) {
		
			if (isset($exercicioIndexMap[$idx1]) && isset($exercicioIndexMap[$idx2])) {
				
				$ex1 = $exercicioIndexMap[$idx1];
				$ex2 = $exercicioIndexMap[$idx2];
		
				$ex1->setBiSet($ex2);
				$ex2->setBiSet($ex1);
		
				
				$this->doctrine->em->flush();
			} else {

			}
		}
		

		$this->doctrine->em->flush();

		$this->setMessage("Treino da Biblioteca cadastrado com sucesso.", "success", false);
		return $this->redirect('biblioteca');
	}

	public function copiarTreinoBiblioteca()
	{
		$treinoId = $_POST['treinoId'];
		$alunoIds = $_POST['alunoIds'] ?? [];
		$tempo = $_POST['tempo'] ?? [];

		
		$treinoRepo = $this->doctrine->em->getRepository('Entities\Biblioteca');
		$alunoRepo  = $this->doctrine->em->getRepository('Entities\Alunos');

		$treinoOriginal = $treinoRepo->find($treinoId);

		// Converte treino original em array compatível com sua função de criação
		$dadosTreino = [
			'name_treino' => $treinoOriginal->getName(),
			'tempo' => $tempo,
			'grupos' => $treinoOriginal->getGruposMusculares(),
			'exercicios' => [],
		];

		$biSetTemp = [];
		$index = 0;
		foreach ($treinoOriginal->getExercicio() as $treinoExercicio) {
			$dadosTreino['exercicios'][] = [
				'exercicio' => $treinoExercicio->getExercicio()->getId(),
				'repeticoes' => $treinoExercicio->getRepeticoes(),
				'series' => $treinoExercicio->getSeries(),
			];

			$biSet = $treinoExercicio->getBiSet();
			if ($biSet) {
				$biSetIndex = array_search($biSet, $treinoOriginal->getExercicio()->toArray(), true);
				if ($biSetIndex !== false && $biSetIndex > $index) {
					$biSetTemp[] = [$index, $biSetIndex];
				}
			}

			$index++;
		}

		// Agora, use sua lógica atual para cada aluno
		$treinos = [$dadosTreino];
		$biSets = [$biSetTemp];

		$alunos = [];
		foreach ($alunoIds as $id) {
			$alunos[] = $alunoRepo->find($id);
		}

		// Chama sua lógica padrão com os dados montados
		$this->criarTreinosParaAlunos($alunos, $treinos, $biSets);
	}

	public function salvarEditTreinoBiblioteca($id)
	{
		$treino = $this->doctrine->em->getRepository('Entities\Biblioteca')->findOneBy([
			'id' => $id,
			'status' => \Entities\Base::ACTIVED
		]);

		if (!$treino) {
			$this->setMessage("Treino da Biblioteca não encontrado.", "danger", false);
			return $this->redirect('');
		}

		$post = $this->input->post();

		// Atualiza dados do treino
		$treino->setName($post['name_treino']);
			$treino->setGruposMusculares(implode(', ', $post['grupos'] ?? []));

		// Remove exercícios antigos
		foreach ($treino->getExercicio() as $te) {
			$te->setBiSet(null);	
		}
		$this->doctrine->em->flush();

		foreach ($treino->getExercicio() as $te) {
			$this->doctrine->em->remove($te);
		}
		$this->doctrine->em->flush();

		$exercicioIndexMap = [];

		// Recria exercícios
		foreach ($post as $key => $value) {
			if (preg_match('/^exercicio_(\d+)$/', $key, $matches)) {
				$index = $matches[1];

				$exercicio = $this->doctrine->em->getRepository('Entities\Exercicios')->findOneBy([
					'id' => $value
				]);

				if ($exercicio) {
					$treinoExercicio = new \Entities\TreinoExercicio();
					$treinoExercicio->setExercicio($exercicio);
					$treinoExercicio->setTreinoBibli($treino);
					$treinoExercicio->setRepeticoes($post['repeticoes_' . $index] ?? '');
					$treinoExercicio->setSeries($post['series_' . $index] ?? '');

					$exercicioIndexMap[$index] = $treinoExercicio;

					$this->doctrine->em->persist($treinoExercicio);
				}
			}
		}

		$this->doctrine->em->flush();

		// Monta os BiSets se houver
		$biSets = [];
		foreach ($_POST as $key => $value) {
			if (preg_match('/^biset_(\d+)$/', $key, $matches)) {
				if (is_array($value) && count($value) == 2) {
					$biSets[] = [$value[0], $value[1]];
				}
			}
		}
		
		foreach ($biSets as [$idx1, $idx2]) {
		
			if (isset($exercicioIndexMap[$idx1]) && isset($exercicioIndexMap[$idx2])) {
				
				$ex1 = $exercicioIndexMap[$idx1];
				$ex2 = $exercicioIndexMap[$idx2];
		
				$ex1->setBiSet($ex2);
				$ex2->setBiSet($ex1);
		
				
				$this->doctrine->em->flush();
			} else {

			}
		}
		

		$this->doctrine->em->flush();

		$this->setMessage("Treino da Biblioteca atualizado com sucesso.", "success", false);
		return $this->redirect('biblioteca');
	}


}
