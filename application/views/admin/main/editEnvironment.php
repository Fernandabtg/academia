<div class="card">
    <div class="card-header">
        <h2><i class="zmdi zmdi-lock-outline"></i> Editor</h2>
    </div>

    <div class="card-body card-padding">
       <form role="form" action="<?=$baseUrl?>adm/edit_envform/" method="POST" enctype="multipart/form-data">

            <div class="form-group fg-line">
                <label for="status" class="ts-label">Arquivo .environment</label>
                <textarea class="tinymce" name="novo_env"> <?=$object?> </textarea>
            </div>
            <hr/>

            <button type="submit" class="btn bgm-cyan m-t-10 button-style">Alterar</button>
            <a href="<?=$this->module->getUrl()?>" class="btn btn-default m-t-10 m-l-10 button-style">Voltar</a>
        </form>
    </div>
</div>
