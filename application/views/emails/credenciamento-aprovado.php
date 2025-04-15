<td>
  <p style="margin-top:20px; color: <?= GTS_CONFIG_ENV['primary_color']; ?> !important; text-align: center;">Olá, <b><?= $credenciamento->getPrestador()->getName() ?>.</b></p>
  <p style="margin-top:20px; color: <?= GTS_CONFIG_ENV['primary_color']; ?> !important; text-align: center;"> Parabéns! Informamos que seu credenciamento Hospitalar foi aprovado com sucesso!</p>
  <p style="margin-top:20px; color: <?= GTS_CONFIG_ENV['primary_color']; ?> !important; text-align: center;">Agradecemos pelo seu interesse em fazer parte da nossa equipe. E estamos ansiosos para tê-lo(a) como membro da nossa instituição. </p>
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
                    href="<?= base_url() ?>prestador/" target="_blank">Acompanhar</a> </td>
              </tr>
            </tbody>
          </table>
        </td>
      </tr>
    </tbody>
  </table>
</td>