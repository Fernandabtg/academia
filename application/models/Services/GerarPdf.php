<?php

namespace Services;

use Exception;
use PhpOffice\PhpWord\Exception\CopyFileException;
use PhpOffice\PhpWord\Exception\CreateTemporaryFileException;
use PhpOffice\PhpWord\TemplateProcessor;
use Clegginabox\PDFMerger\PDFMerger;
use Throwable;

class GerarPdf extends Base
{

    public function gerarPdf($prestador = null, $nome_termo = null, $assinado = null, $path = null): ?string
    {
        $pdf = null;
        try {  
            $file = "";
            switch ($nome_termo) {
                case 'adesao_corpo_clinico':
                    $file = "termos_docx/adesao_corpo_clinico.docx";
                    break;
                case 'codigo_e_conduta':
                    $file = "termos_docx/codigo_e_conduta.docx";
                    break;
                default:
                    return false;
                    break;
            }
            $nomeDocumento = $this->createDocx($file, $prestador, $path, $assinado);
            $base_pdf = $this->createPDF($nomeDocumento, $path);

            $pdf = $base_pdf;
            return $path.$base_pdf.".pdf";


            $result = ob_get_contents();
            if (ob_get_length())  ob_end_clean();


        } catch (Throwable $e) {
            throw new Exception($e->getMessage());
            
        }
        return $pdf;
    }


    /**
     * @throws CopyFileException
     * @throws CreateTemporaryFileException
     */
    public function createDocx($file, $prestador, $path, $assinado = false): string
    {
        try {
            $phpword = new TemplateProcessor($file);
            $instituicao = $prestador->getInstituicoes()[0];
            
            #Hospital
            $phpword->setValue('${NOME_EMPRESARIAL_HSP}',$instituicao->getNome() ?? "");        
            $phpword->setValue('${CNPJ_HSP}', $instituicao->getCnpj() ?? "");
            $phpword->setValue('${TELEFONE_HSP}', $instituicao->getTelefone() ?? "");
            $phpword->setValue('${ENDERECO_HSP}', $instituicao->getEndereco() ?? "");
            $phpword->setValue('${CREMESP_HSP}', $instituicao->getRegistroCrm() ?? "");
            $phpword->setValue('${CNES_HSP}', $instituicao->getCnes() ?? "");
            $phpword->setValue('${EMAIL_HSP}', $instituicao->getEmail() ?? "");
    
            #Prestador
            $phpword->setValue('${NOME}',  $prestador->getName() ?? "");
            $phpword->setValue('${ESTADO_CIVIL}',$prestador->getEstadoCivil() ?? "");
            $phpword->setValue('${DT_NASC}', $prestador->getDataNascimentoFormated() ?? "");
            $phpword->setValue('${CPF}', $prestador->getCpf() ?? "");
            $phpword->setValue('${RG}', $prestador->getRg() ?? "");
            $phpword->setValue('${NAT}', $prestador->getNacionalidade() ?? "");
            $phpword->setValue('${CRM}', $prestador->getCrm() ?? "");
            $endereco = $prestador->getAddress();
            $enderecoString = $endereco->getAddress().", Nº ". $endereco->getNumber();
            $phpword->setValue('${END_RESIDENCIAL}', $enderecoString ?? "");
            $phpword->setValue('${CEP}', $prestador->getAddress()->getCep() ?? "");
            $phpword->setValue('${COMP}', $prestador->getAddress()->getComplement() ?? " ");
            $phpword->setValue('${CIDADE}', $prestador->getAddress()->getCity() ?? "");
            $phpword->setValue('${UF}', $prestador->getAddress()->getState() ?? "");
            $phpword->setValue('${EMAIL}', $prestador->getEmail() ?? "");
            $phpword->setValue('${TELEFONE}', $prestador->getContatoResidencial() ?? "");               
            
            #Empresa médica
            $phpword->setValue('${NOME_EMPRESARIAL_EMP}',"");
            $phpword->setValue('${CNPJ_EMP}',"");
            $phpword->setValue('${TELEFONE_EMP}',"");
            $phpword->setValue('${ENDERECO_EMP}',"");
            $phpword->setValue('${CREMESP_EMP}',"");
            $phpword->setValue('${CNES_EMP}',"");
            $phpword->setValue('${EMAIL_EMP}',"");
            $phpword->setValue('${ESPECIALIDADE_EMP}', $prestador->getEspecializacao()->getNome() ?? "");
    
            $phpword->setValue('${DT_REPASSE}', "");
            $phpword->setValue(' ${DT_VIGENCIA}', "");
            $phpword->setValue('${CONDICOES_COM_ESP}',"");
    
            $phpword->setValue('${TITASS}',  $assinado ? "Dados da Assinatura Eletrônica" : "");
            $phpword->setValue('${NOME_ASSINANTE_LABEL}', $assinado && $prestador->getName() ? "Nome do Assinante:" : "");
            $phpword->setValue('${CPF_ASSINANTE_LABEL}',  $assinado && $prestador->getCpf() ? "CPF do Assinante:" : "");
            $phpword->setValue('${EMAIL_ASSINANTE_LABEL}', $assinado && $prestador->getEmail() ? "Email do Assinante:" : "");
            $phpword->setValue('${CARGO_ASSINANTE_LABEL}',  $assinado && $prestador->getTipoPrestador()->getNome() ? "Cargo:" : "");
            $phpword->setValue('${IP_ASSINANTE_LABEL}', $assinado && $prestador->getCredenciamento()->getIpAssinatura() ? "IP da Máquina do Assinante:" : "");
            $phpword->setValue('${HORA_ASSINATURA_LABEL}', $assinado && $prestador->getCredenciamento()->getHoraAssinatura() ? "Hora da Assinatura:" : "");
    
            $phpword->setValue('${NOME_ASSINANTE}', $assinado ? $prestador->getName() : '');
            $phpword->setValue('${CPF_ASSINANTE}', $assinado ? $prestador->getCpf() : '');
            $phpword->setValue('${EMAIL_ASSINANTE}', $assinado ? $prestador->getEmail() : '');
            $phpword->setValue('${CARGO_ASSINANTE}', $assinado ? $prestador->getTipoPrestador()->getNome() : '');
            $phpword->setValue('${IP_ASSINANTE}', $assinado ? $prestador->getCredenciamento()->getIpAssinatura() : '');
            $phpword->setValue('${HORA_ASSINATURA}', $assinado ? $prestador->getCredenciamento()->getHoraAssinatura()->format("d/m/Y H:i:s") : '');
    
            setlocale(LC_TIME, 'pt_BR', 'pt_BR.utf-8', 'pt_BR.utf-8', 'portuguese');
            date_default_timezone_set('America/Sao_Paulo');
    
    
            if ($assinado) {
                $phpword->setImageValue('IMG_SELO', [
                    'path' => 'assets/img/authentic.png',
                    'width' => '100px',
                    'height' => '150px',
                    'ratio' => false
                ]);
            } else {
                $phpword->setValue('${IMG_SELO}', '');
                $phpword->setValue('${IMGSELO}', '');
                $phpword->setValue('${IMGASS}', '');
            }
    
            $nomeDocumento = uniqid();
            $dir = "{$path}/{$nomeDocumento}.docx";
            $saved = @chmod($phpword->saveAs($dir), 0775);
    
            return $nomeDocumento;
        } catch (\Throwable $th) {
            throw new Exception($th->getMessage());
        }
    }

    public function createPDF(string $nome_documento, $path): ?string
    {
        
        $cmd = GTS_CONFIG_ENV['rota_criar_pdf'];        
        // propostaplanos/temp/61a1033926df3.dox
        if (file_exists("{$path}/{$nome_documento}.docx")) {
            $cmd = str_replace('{nomeDocumento}', $path . '/' . $nome_documento, $cmd);
            $cmd = str_replace('{path_output_pdf}', $path, $cmd);
        } else {
            $msg = 'O documento base não foi encontrado para gerar o PDF';
        }

        exec($cmd . " 2>&1", $output);

        if (file_exists("{$path}/{$nome_documento}.pdf")) {
            @unlink("{$path}/{$nome_documento}.docx");

            return  $nome_documento;
        } else {
            $msg = 'Erro: não foi possível gerar o PDF';
        }

        return null;
    }
}
