<form name="formLogin" id="formLogin" >
    <div class="card">
        <div class="card-header">
            <h4>
                <h4>Para iniciar a Entrevista Médica Qualificada, Valide seus dados</h4>
            </h4>
        </div>
        <div class="card-body card-padding row" style = "padding:3em; padding-top: 25px;">
            <div class="col-lg-12">
                <div class="row ">
                        <div class="col-md-6">
                            <div class="form-group">
                                <div class="qty-buttons">
                                    <label style="color: #0b5270;font-weight:bold">Informa seu Cpf*</label>
                                    <input type="text" name="cpf" required class="form-control required cpf" placeholder="Digite seu Cpf">
                                </div>
                            </div>
                        </div>

                        <input type="hidden" name="idProposta" value="<?=isset($proposta) && $proposta != null ? $proposta->getId() : '' ?>">

                        <div class="col-md-6">
                            <div class="form-group">
                                <div class="qty-buttons">
                                    <label style="color: #0b5270;font-weight:bold">Informa seu crm*</label>
                                    <input type="text" name="crm" required class="form-control required" placeholder="Digite seu Crm">
                                </div>
                            </div>
                        </div>

                        <div class="col-md-12" style="margin-top: 20px;">
                                       
                            <div class="card-header" style="background: #fff; border-radius: 17px; display: flex; justify-content: center;">
                                <button class="btn bgm-green waves-effect" style="display: flex; justify-content: center;" type="button" id="tentarLogar" >Salvar Informações</button>
                            </div>
                            
                        </div>
                </div>
            </div>
        </div>
    </div>
</div>

</form>
