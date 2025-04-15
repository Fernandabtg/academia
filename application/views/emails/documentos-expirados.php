<td style="padding: 15px">
  <p style="margin-top:20px; color: <?= GTS_CONFIG_ENV['primary_color']; ?> !important; text-align: center;">Olá, <b> <?= $credenciamento->getPrestador()->getName() ?>.</b></p>
  <p style="margin-top:20px; color: <?= GTS_CONFIG_ENV['primary_color']; ?> !important; text-align: center;">Esperamos que esta mensagem o encontre bem. Estamos entrando em contato para informar que alguns dos seus documentos estão prestes a expirar. É importante renová-los para manter sua documentação atualizada e em conformidade com nossos requisitos.</p>
  <p style="margin-top:20px; color: <?= GTS_CONFIG_ENV['primary_color']; ?> !important; text-align: center;">Abaixo está a lista dos documentos que expirarão em breve, juntamente com suas respectivas datas de expiração: </p>
  <?php foreach ($credenciamento->getPrestador()->getDocumentos() as $documento): ?>
    <?php if ($documento->getExpirado() == true): ?>
      <h2 style="margin-top:20px; color: <?= GTS_CONFIG_ENV['primary_color']; ?> !important; text-align: center;">
        <?= $documento->getTipoDocumento()->getTitulo() ?> - <?= $documento->getDataExpiracao()->format("d/m/Y") ?></h2>
    <?php endif; ?>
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
                  <a style="border-radius:10px!important;text-align: center;background-color: <?= GTS_CONFIG_ENV['primary_color']; ?>!important;color: #fff!important;text-decoration: none;font-size: 12pt;font-weight: 600;"
                    href="<?= base_url() ?>prestador/" target="_blank">Corrigir Documentos</a> </td>
              </tr>
            </tbody>
          </table>
        </td>
      </tr>
    </tbody>
  </table>
</td>