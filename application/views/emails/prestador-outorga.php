<td>

  <p style="color: <?= GTS_CONFIG_ENV['primary_color'] ?>  !important;">Olá, <?= $credenciamento->getPrestador()->getName() != null ? $credenciamento->getPrestador()->getName() : '' ?>.</p>
  <p style="margin-top:20px; color: <?= GTS_CONFIG_ENV['primary_color'] ?>  !important;">Sua documentação foi finalizada. Seu credenciamento com a Rede <?= GTS_CONFIG_ENV["project_name"] ?> está em uma nova fase.</p>
  <p style="margin-top: -10px; color: <?= GTS_CONFIG_ENV['primary_color'] ?>  !important;">Solicitamos a outorga do seu credenciamento. </p>
  <p style="margin-top: -10px; color: <?= GTS_CONFIG_ENV['primary_color'] ?>  !important;">Acesse seus dados. Clique abaixo:</p>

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
                  <a style="border-radius: 10px!important;text-align: center;background-color: <?= GTS_CONFIG_ENV['primary_color']; ?>!important;color: #fff!important;text-decoration: none;font-size: 12pt;font-weight: 600;"
                    href="<?= base_url() ?>prestador/" target="_blank">Acompanhar Credenciamento</a>
                </td>
              </tr>
            </tbody>
          </table>
        </td>
      </tr>
    </tbody>
  </table> <!-- </tr> -->

</td>