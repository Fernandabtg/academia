<td>
  <p style="margin-top:20px; color: <?= GTS_CONFIG_ENV['primary_color']; ?> !important; text-align: center;">Olá, <b><?= $agendamento->getPaciente()->getName() ?>.</b></p>
  <p style="margin-top:20px; color: <?= GTS_CONFIG_ENV['primary_color']; ?> !important; text-align: center;"> Informamos que seu agendamento cirúrgico foi aprovado com sucesso!</p>
  <p style="margin-top:20px; color: <?= GTS_CONFIG_ENV['primary_color']; ?> !important; text-align: center;">Acompanhe os dados e orientações para sua cirurgia! </p>
  <p style="margin-top:20px; color: <?= GTS_CONFIG_ENV['primary_color']; ?> !important; text-align: center;">Utilize o seu Email e a Senha: <?= $agendamento->getPaciente()->getPassword() ?> </p>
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
                    href="<?= base_url() ?>paciente/" target="_blank">Acessar</a> </td>
              </tr>
            </tbody>
          </table>
        </td>
      </tr>
    </tbody>
  </table>
</td>