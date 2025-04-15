<?php

namespace Services;

use Doctrine\Common\Collections\ArrayCollection;
use Exception;

class ItemOutorgaSF extends Base
{
    public function enviarItensOutorgaSalesforce($itensOutorga)
    {

        $batchService = new CurlBatchService();

        $body = [];
        foreach ($itensOutorga as $itemOutorga) {
            if ($itemOutorga->getSalesforceId() == null) {
                $body[] = $itemOutorga->serializeToSalesForce();
            }
        }
        $result = $batchService->fazerRequisicao('Grant__c', $body);
        if (isset($result['results'])) {
            for ($i = 0; $i < count($itensOutorga); $i++) {
                if ($itensOutorga[$i]->getSalesforceId() == null) { // Cuidado com essa manipulação pois pode dar erro devido a serialização dos itens, trocando os ids do sf, gerando inconsistência nas outorgas
                    $itensOutorga[$i]->setSalesforceId($result['results'][$i]['id']);
                }
            }
        } else {
            throw new Exception(json_encode($result));
        }
    }

    public function enviarAprovarOutorgaSalesforce($itemOutorga, $userBackoffice)
    {
        $salesforce = new Salesforce();
        $body = [];
        $itemOutorga = $this->em->getRepository('Entities\ItemOutorga')->findOneBy(['salesforce_id' => $itemOutorga]);
            try {
                if ($itemOutorga->getSalesforceId() != null) {
               
                    if ($itemOutorga->getStatusItem() == \Entities\ItemOutorga::APROVADO) {
                        $body = [
                            'Status__c' =>  'Concedida',
                            'Grants__c' => $itemOutorga->getProcedimento()->getSalesforceId(),
                            'RejectionReason__c' => '',
                            'BackofficeUser__c' =>$userBackoffice,
                        ];
                    } elseif ($itemOutorga->getStatusItem() == \Entities\ItemOutorga::REPROVADO) {
                        $body = [
                            'Status__c' => 'Reprovada',
                            'Grants__c' => $itemOutorga->getProcedimento()->getSalesforceId(),
                            'RejectionReason__c' => $itemOutorga->getResposta(),
                            'BackofficeUser__c' =>$userBackoffice,
                        ];
                    }
                }
                $salesforce->crud->update('Grant__c', $itemOutorga->getSalesforceId(), $body);  
            } catch (Exception $e) {
                $this->setMessage('Erro ao sincronizar as outorgas, ' . $e->getMessage());
                
            }   
    } 
}