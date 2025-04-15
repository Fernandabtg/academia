<?php if (!empty($document)) : ?>
    <!-- <div class="col-md-12"> -->
        <?php 

            $newValue = preg_replace('/\s+(as|ao|de|do|da|a|e|é)\s+/i', ' ', $document['nome']);
            $newValue = str_replace("(", "", str_replace(")", "", $newValue));
            $newValue = strtolower(convert_accented_characters('doc_' . preg_replace('/\s+/i', '_', $newValue)));

            $this->load->view('/prestadores/anexos/inputs-documentos', [
            //    'proposta' => $proposta ?? null,
                'prestador' => $prestador ?? null,
                'label_name' => $document['nome'],
                'file_name' => $document['doc_name'] ?? $newValue,
                'required' => $document['options']['required'] ?? null,
                'class_name_box' => $document['options']['class'] ?? null,
                'tipoDocumentoId' => $document['tipoDocumentoId'] ?? null,
                'expedicao_required' => $document['expedicao_required'] ?? null,
                'facultativo' => $document['facultativo'] ?? null,
            ]);
        ?>
    <!-- </div> -->
<?php else : ?>
    <div class="col-md-12">
        <p>Anexos não foram definidos</p>
    </div>
<?php endif; ?>