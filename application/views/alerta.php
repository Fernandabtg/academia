    <?php if (isset($message['message']) && !empty($message['message'])): ?>
                        
        <div class="container text-center alerta-<?=$message['class']?>" id="messageError" 
            style="color: white; 
                   font-weight: bold; 
                   background: <?=$message['class']  == 'error' ? '#ff0053;' : '#ffb709;'?> 
                   padding: 15px; 
                   text-transform: uppercase; 
                   margin-bottom: 15px;">
            <?=$message['message']?>
        </div>


        <script type="text/javascript">
            setTimeout(function(){
                document.getElementById('messageError').remove();
            },10000);
        </script>

    <?php endif ?>
