<td>
  <p style="margin-top:20px; color: <?= GTS_CONFIG_ENV['primary_color']; ?> !important; text-align: center;">Olá, <b><?= $credenciamento->getPrestador()->getName() ?>.</b></p>
  <p style="margin-top:20px; color: <?= GTS_CONFIG_ENV['primary_color']; ?> !important; text-align: center;">Solicitação de alteração no nos seus termos de credenciamento.</p>
  <p style="margin-top:20px; color: <?= GTS_CONFIG_ENV['primary_color']; ?> !important; text-align: center;">Olá, fizemos uma análise na assinatura dos seus termos, segue a observação da nossa equipe: </p>
  <?php $mensagemFormatada = str_replace(';', '<br/>', $credenciamento->getAlteracaoSales()); ?>
  <h2 style="margin:20px; color: <?= GTS_CONFIG_ENV['primary_color']; ?> !important; text-align: center;"><?= $mensagemFormatada ?></h2>
  <br>
  <table border="0" cellpadding="0" cellspacing="0" class="btn btn-primary">
    <tbody>
      <tr>
        <td align="center">
          <table border="0" cellpadding="0" cellspacing="0">
            <tbody>
              <tr>
                <td> 
                  <a style="border-radius:10px!important;text-align: center;background-color: <?= GTS_CONFIG_ENV['primary_color']; ?>!important;color: #fff!important;text-decoration: none;font-size: 12pt;font-weight: 600;"
                    href="<?= base_url() ?>prestador/" target="_blank">Acompanhar Credenciamento</a>
                </td>
              </tr>
            </tbody>
          </table>
        </td>
      </tr>
    </tbody>
  </table>
</td>