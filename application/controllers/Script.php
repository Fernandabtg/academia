<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Script extends CI_Controller {

    public function aniversarioPontosDiarios()
    {
       

        $alunos = $this->doctrine->em
            ->getRepository('Entities\Alunos')
            ->findBy(['status' => \Entities\Base::ACTIVED]);

        $hoje = new \DateTime('now');

        foreach ($alunos as $aluno) {

            $dataNascStr = $aluno->getDtNascimento();

            if (!$dataNascStr) {
                continue;
            }
            
            $dataNasc = DateTime::createFromFormat('d/m/Y', $dataNascStr);
            $hoje     = new DateTime('now');
            
            // compara apenas mês e dia
            if ($dataNasc->format('m-d') === $hoje->format('m-d')) {

                // soma 20 pontos
                $aluno->setPontos($aluno->getPontos() + 20);

                $this->doctrine->em->persist($aluno);
            }
        }

        // salva tudo
        $this->doctrine->em->flush();

        echo "Execução concluída em ".date('Y-m-d H:i:s');
    }
}
