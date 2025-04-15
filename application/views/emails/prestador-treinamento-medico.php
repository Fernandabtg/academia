<td>

  <p style="color: <?= GTS_CONFIG_ENV['primary_color'] ?>  !important;">Prezado, <?= $credenciamento->getPrestador()->getName() != null ? $credenciamento->getPrestador()->getName() : '' ?>.</p>
  <p style="margin-top:20px; color: <?= GTS_CONFIG_ENV['primary_color'] ?>  !important;">A fase de outorgas foi finalizada. Obrigada pela colaboração.</p>
  <p style="margin-top: -10px; color: <?= GTS_CONFIG_ENV['primary_color'] ?>  !important;">A próxima etapa será a conclusão dos treinamentos institucionais obrigatórios para finalização do seu cadastro.</p>
  <p style="margin-top: -10px; color: <?= GTS_CONFIG_ENV['primary_color'] ?>  !important;">Segue instruções de acesso abaixo:</p>
  <p style="margin-top: -10px; color: <?= GTS_CONFIG_ENV['primary_color'] ?>  !important;">•	Login: E-mail cadastrado.</p>
  <p style="margin-top: -10px; color: <?= GTS_CONFIG_ENV['primary_color'] ?>  !important;">•	Senha: desenvolvimento</p>

  <p style="margin-top: -10px; color: <?= GTS_CONFIG_ENV['primary_color'] ?>  !important;">Atenciosamente, <?= GTS_CONFIG_ENV["project_name"] ?>.</p>

  <p>&nbsp;&nbsp;</p>

  <!-- <tr style="text-align: center;"> -->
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
                    href="" target="_blank">Acessar Treinamento</a>
                </td>
              </tr>
            </tbody>
          </table>
        </td>
      </tr>
    </tbody>
  </table> <!-- </tr> -->

</td>