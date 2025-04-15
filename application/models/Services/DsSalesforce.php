<?php
namespace Services;

use Doctrine\Common\Collections\ArrayCollection;

class DsSalesforce extends Base
{
    public function enviarDsSalesforce($proposta, $observacoes = null, $medico = null, $beneficiario = null){
        $array_date = [];


        $salesService = new Salesforce();
        $batchService = new CurlBatchService();
        $crud = new \bjsmasth\Salesforce\CRUD();

        $idProp = $proposta->getIdSalesforce();
        $idBenef = $beneficiario->getIdSalesforce();
        $qrPartic = $salesService->execQuery("SELECT Id FROM Beneficiario_da_Proposta__c WHERE Proposta__c = '$idProp' AND  Conta__c = '$idBenef' ");
        $idBeneficiarioDaProposta = null;
        if ($qrPartic != null && $qrPartic['tamanho'] > 0 && isset($qrPartic['records']) && isset($qrPartic['records'][0]) && isset($qrPartic['records'][0]['Id'])) {
            $idBeneficiarioDaProposta = $qrPartic['records'][0]['Id'];
        }
        $body = $beneficiario->serializeRespostas($idBeneficiarioDaProposta, $observacoes, $medico);
        $teste = $batchService->fazerRequisicao('Analise_Tecnica__c', $body);   
        
        $resultado = $crud->update('Account', $beneficiario->getIdSalesforce(), $beneficiario->getPesoAlturaSalesforce());
        $crud->update('Beneficiario_da_Proposta__c', $idBeneficiarioDaProposta, $beneficiario->getContratoOpPlanoSalesforce());
    }

}
