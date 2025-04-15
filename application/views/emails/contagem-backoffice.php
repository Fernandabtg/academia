<td>

  <p style="color: <?= GTS_CONFIG_ENV['primary_color'] ?>  !important;">Olá, <?= $usuario->getName() ?>.</p>
  <p style="margin-top:20px; color: <?= GTS_CONFIG_ENV['primary_color'] ?>  !important;">Segue o número de credenciamentos que necessitam de sua atenção:</p>
  <p style="margin-top:20px; color: <?= GTS_CONFIG_ENV['primary_color'] ?>  !important;"><b>Credenciamentos pendentes de aprovação: <?= $pendentes[0] ?></b></p>
  <p style="margin-top:20px; color: <?= GTS_CONFIG_ENV['primary_color'] ?>  !important;"><b>Credenciamentos com outorgas para serem aprovadas:<?= $pendentes[1] ?></b></p>
  <p style="margin-top: -10px; color: <?= GTS_CONFIG_ENV['primary_color'] ?>  !important;">Você pode acompanhar clicando no botão abaixo: </p>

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
                    href="<?= base_url() ?>backoffice/" target="_blank">Acessar</a> </td>
              </tr>
            </tbody>
          </table>
        </td>
      </tr>
    </tbody>
  </table> <!-- </tr> -->

</td>