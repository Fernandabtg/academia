<td style="padding: 15px">
  <p style="margin-top:20px; color: <?= GTS_CONFIG_ENV['primary_color']; ?> !important; text-align: center;">Olá, <b> <?= $credenciamento->getPrestador()->getName() ?>.</b></p>
  <p style="margin-top:20px; color: <?= GTS_CONFIG_ENV['primary_color']; ?> !important; text-align: center;">Esperamos que esta mensagem o encontre bem. Estamos entrando em contato para informar que alguns dos seus treinamentos estão prestes a expirar. É importante renová-los para manter seu credenciamento atualizado e em conformidade com nossos requisitos.</p>
  <p style="margin-top:20px; color: <?= GTS_CONFIG_ENV['primary_color']; ?> !important; text-align: center;">Abaixo está a lista dos treinamentos que expirarão em breve, juntamente com suas respectivas datas de expiração: </p>
  <?php foreach ($treinamentosExpirados as $treinamento) : ?>
    <h2 style="margin-top:20px; color: <?= GTS_CONFIG_ENV['primary_color']; ?> !important; text-align: center;">
      <?= $treinamento->name ?> - <?= $treinamento->expiration ?></h2>
  <?php endforeach; ?>
  <br>
  <table border="0" cellpadding="0" cellspacing="0" class="btn btn-primary">
    <tbody>
      <tr>
        <td align="center">
          <table border="0" cellpadding="0" cellspacing="0">
            <tbody>
              <tr>
                <td>
                  <a style="border-radius:10px!important;text-align: center;background-color: <?= GTS_CONFIG_ENV['primary_color']; ?>!important;color: #fff!important;text-decoration: none;font-size: 12pt;font-weight: 600;" href="" target="_blank">Acessar Treinamento</a>
                </td>
              </tr>
            </tbody>
          </table>
        </td>
      </tr>
    </tbody>
  </table>
</td>