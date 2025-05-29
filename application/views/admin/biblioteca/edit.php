<?php $this->load->view('header-mobile'); 

use Helpers\List_data_helper;?>

<?php 
$biSets = [];
$cont = 1;
foreach ($this->object->getExercicio() as $exercicio) {
    $biSet = $exercicio->getBiSet();
    if ($biSet) {
        $id = $biSet->getExercicio()->getId();
        $par = [$exercicio->getId(), $id];
        sort($par);

        $found = false;
        foreach ($biSets as $existingPar) {
            if ($existingPar === $par) {
                $found = true;
                break;
            }
        }

        if (!$found) {
            $biSets[$cont] = $par;
        }
    }
    $cont++;
}
?>

<div class="card">
  <div class="card-header">
     <h2 class="titulo-user"> Editar Treino da Biblioteca</h2>
  
  </div>

  <div class="card-body card-padding">
    <form role="form" action="<?= $baseUrl ?>adm/salvar-edit-treino-biblioteca/<?= isset($this->object) ? $this->object->getId() : '' ?>" method="POST" enctype="multipart/form-data">
<?php
  $bsIndex = 1;
     foreach ($biSets as $key => $bisetPair) {
        foreach ($bisetPair as $exId) {
            echo "<input type='hidden' name='biset_{$bsIndex}[]'  value='{$key}' />";
        }
        $bsIndex++;
    }
?>

      <div class="section">
        
          <div class="div-treinos">
          <div id="div-tr" class="col-md-12 div-prin">
            <div id="div-treino" class="col-md-4" style="margin-top: 20px;"> 
              <div class="form-group fg-line" id="div-name"> 
                <label for="title">Nome do Treino</label>
                <input type="text" class="form-control input-sm" required id="name_treino" <?= getRetryInput('name_treino') ?> name="name_treino" value="<?= $this->object->getName() ?>">
              </div>
              
              <?php 
                  // Suponha que esteja assim no objeto: "Peito, Costas, Pernas"
                  $gruposSelecionados = array_map('trim', explode(', ', $this->object->getGruposMusculares()));
                ?>
              <div class="form-group fg-line" id="div-grupo">
                <label for="title">Grupos Musculares</label>
                <select class="form-control selectpicker input-sm" title="Selecione" id="grupos" name="grupos[]" required multiple>
                  <option value="">Selecione uma opção</option>
                  <?php foreach (List_data_helper::grupo_muscular() as $value) : ?>
                    <option value="<?= $value ?>" <?= in_array($value, $gruposSelecionados) ? 'selected' : '' ?>><?= $value ?></option>
                  <?php endforeach ?>
                </select>
              </div>
              <div class="form-group fg-line" id="div-genero">
                <label for="title">Gênero</label>
                <select class="form-control selectpicker input-sm" title="Selecione" id="genero" name="genero" required>
                  <?php foreach (List_data_helper::genero() as $value) : ?>
                    <option value="<?= $value ?>" <?= $this->object->getGenero() == $value ? 'selected' : '' ?>><?= $value ?></option>
                  <?php endforeach ?>
                </select>
              </div>
              <div class="form-group fg-line" id="div-nivel">
                <label for="title">Nivel</label>
                <select class="form-control selectpicker input-sm" title="Selecione" id="nivel" name="nivel" required>
                  <?php foreach (List_data_helper::nivel() as $value) : ?>
                    <option value="<?= $value ?>" <?= $this->object->getNivel() == $value ? 'selected' : '' ?>><?= $value ?></option>
                  <?php endforeach ?>
                </select>
              </div>
            </div>
          <div id="div-exerc" class="col-md-8" style="border-left: 1px solid #fff;"> 
            <div id="div-exe" style="display: flex;justify-content: space-around;margin-bottom: 15px;">
              <h4 style="margin-left: 50px;color: #fff;">Exercicios</h4>
              <div class="col-md-2 div_btns" id="btns-exerc">
                <button type="button" onclick="addExerc()" class="add-button add-exerc" title="Adicionar outro Exercicio" id="addExercicio"><i class="fas fa-plus"></i></button>
              </div>
                <button type="button" onclick="addBiSet()" class="add-button add-exerc" title="Adicionar Bi-Set" style="margin-bottom:10px;float: right;font-size: 16px;"><i class="fas fa-plus"></i> Bi-Set</button>
              
              </div>
              <?php 
                $contador = 1;
                foreach ($this->object->getExercicio() as $exercicio): 
                ?>
                    <div id="div-exercicio-<?= $contador ?>" data-exercicio-id="<?= $exercicio->getId() ?>"  class="col-md-12 div-exerc">
                        <h3 class="col-md-1 div-cont" style="color:#fff;width: 3%;"><?= $contador ?></h3>

                        <!-- Campo oculto com ID do banco -->
                        <input type="hidden" name="exercicio_id_<?= $contador ?>" value="<?= $exercicio->getId() ?>">

                        <!-- Campo Exercício -->
                        <div class="col-md-4" id="campo-<?= $contador ?>">
                            <div class="form-group fg-line" id="div-ex-<?= $contador ?>">
                                <label for="title">Exercício</label>
                                <select class="form-control selectpicker input-sm exercicios" data-live-search="true" id="exercicio_<?= $contador ?>" name="exercicio_<?= $contador ?>" required>
                                    <option value="">Selecione uma opção</option>
                                    <?php 
                                    $grupos = []; 
                                    foreach ($exercicios as $value) { 
                                        $grupo = $value->getGrupoMuscular(); 
                                        $grupos[$grupo][] = $value; 
                                    } 
                                    foreach ($grupos as $grupo => $lista) { 
                                        echo "<optgroup label=\"" . htmlspecialchars($grupo, ENT_QUOTES, 'UTF-8') . "\">"; 
                                        foreach ($lista as $ex) { 
                                            $selected = ($exercicio->getExercicio()->getId() == $ex->getId()) ? 'selected' : '';
                                            echo "<option value=\"" . htmlspecialchars($ex->getId(), ENT_QUOTES, 'UTF-8') . "\" $selected>" . htmlspecialchars($ex->getName(), ENT_QUOTES, 'UTF-8') . "</option>"; 
                                        } 
                                        echo "</optgroup>"; 
                                    } 
                                    ?>
                                </select>
                            </div>
                        </div>

                        <!-- Campo Séries -->
                        <div class="col-md-2" id="campo-ser-<?= $contador ?>">
                            <div class="form-group fg-line" id="div-exerc-ser-<?= $contador ?>">
                                <label for="title">Séries</label>
                                <input type="text" class="form-control input-sm" required name="series_<?= $contador ?>" value="<?= htmlspecialchars($exercicio->getSeries()) ?>">
                            </div>
                        </div>

                        <!-- Campo Repetições -->
                        <div class="col-md-3" id="campo-rep-<?= $contador ?>">
                            <div class="form-group fg-line" id="div-exerc-rep-<?= $contador ?>">
                                <label for="title">Repetições</label>
                                <input type="text" class="form-control input-sm" required name="repeticoes_<?= $contador ?>" value="<?= htmlspecialchars($exercicio->getRepeticoes()) ?>">
                            </div>
                        </div>

                          <div class="col-md-1 icon-rem">
                            <button type="button" class="btn btn-sm" style="color: #fff;margin-top:20px;margin-left: -20px;" onclick="removerExercicio('div-exercicio-<?= $contador ?>')">
                                <i class="fas fa-close"></i>
                            </button>
                          </div>
                            <div class="col-md-1 div-mov" style="margin-left: 0px;">
                              <button type="button" class="btn btn-sm" style="color: #fff;" onclick="moverExercicio('div-exercicio-<?= $contador ?>', 'up')">
                              <i class="fa-solid fa-chevron-up"></i>
                              </button>
                              <button type="button" class="btn btn-sm" style="color: #fff;margin-top:-20px;" onclick="moverExercicio('div-exercicio-<?= $contador ?>', 'down')">
                              <i class="fa-solid fa-chevron-down"></i>
                              </button>
                          </div>
                    </div>
                <?php 
                $contador++; 
                endforeach; 
                ?>

                <input type="hidden" id="contExe" value="<?= count($this->object->getExercicio()); ?>">
            </div>
          </div>
      </div>

      <div class="div-btns">
        <a href="<?= $baseUrl ?>adm/biblioteca" class="btn m-t-10 m-l-10 btnAdd">Voltar</a>
        <button type="button" id="btnFinalizar" class="btn btn-sync m-t-10">Finalizar</button>
      </div>
    </form>
  </div>
</div>

<div class="modal fade" id="modalResumo" tabindex="-1" role="dialog" aria-labelledby="modalResumoLabel">
  <div class="modal-dialog" role="document">
    <div class="modal-content" style="border-radius: 15px;">
      <div class="modal-header">
        <h4 class="modal-title" id="modalResumoLabel">Resumo do Treino</h4>
      </div>
      <div class="modal-body" id="modalResumoBody">
       
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btnAdd" data-dismiss="modal">Voltar</button>
        <button type="submit" class="btn btn-sync" id="confirmarEnvio">Confirmar</button>
      </div>
    </div>
  </div>
</div>

    <div id="imagemModal" class="modal-img" onclick="fecharModal()">
        <span class="fechar">&times;</span>
        <img class="modal-img-conteudo" id="imagemModalConteudo">
    </div>
<script>
document.addEventListener('change', function (e) {
    if (e.target && e.target.classList.contains('exercicios')) {
        const exercicioId = e.target.value;
        if (!exercicioId) return;
  
        $.ajax({
            url: baseUrl + 'Admin/Main/consultarExercicio',
            type: 'POST',
            data: { id: exercicioId },
            success: function(response) {
                document.getElementById("imagemModal").style.display = "block";
                document.getElementById("imagemModalConteudo").src = response.message;
            },
            error: function() {
                document.getElementById('image').innerHTML = `<p>Erro ao carregar a imagem</p>`;
            }
        });
    }
});

function fecharModal() {
   document.getElementById("imagemModal").style.display = "none";
}

function moverExercicio(id, direcao) {
    const div = document.getElementById(id);
    if (!div) return;

    const container = div.parentNode;
    const exercicios = Array.from(container.querySelectorAll('.div-exerc'));
    const index = exercicios.indexOf(div);

    if (direcao === 'up' && index > 0) {
        container.insertBefore(div, exercicios[index - 1]);
    } else if (direcao === 'down' && index < exercicios.length - 1) {
        container.insertBefore(exercicios[index + 1], div);
    }

    atualizarIndices();
}

function atualizarIndices() {
    const exercicios = document.querySelectorAll('.div-exerc');
    exercicios.forEach((div, index) => {
        // Atualiza o número visível
        const h3 = div.querySelector('h3');
        if (h3) h3.textContent = index + 1;

        // Atualiza nomes e ids dos inputs para manter a sequência correta (opcional)
        div.id = 'div-exercicio-' + (index + 1);
        const hiddenInput = div.querySelector('input[type=hidden]');
        if (hiddenInput) hiddenInput.name = 'exercicio_id_' + (index + 1);

        const select = div.querySelector('select.exercicios');
        if (select) {
            select.id = 'exercicio_' + (index + 1);
            select.name = 'exercicio_' + (index + 1);
        }

        const seriesInput = div.querySelector('input[name^="series_"]');
        if (seriesInput) seriesInput.name = 'series_' + (index + 1);

        const repeticoesInput = div.querySelector('input[name^="repeticoes_"]');
        if (repeticoesInput) repeticoesInput.name = 'repeticoes_' + (index + 1);

        // Atualiza os atributos onclick dos botões para refletir o novo id
        const botoes = div.querySelectorAll('button');
        botoes.forEach(btn => {
            if (btn.getAttribute('onclick')) {
                const onclick = btn.getAttribute('onclick');
                // Atualiza o id dentro do onclick
                const novoOnclick = onclick.replace(/div-exercicio-\d+/, div.id);
                btn.setAttribute('onclick', novoOnclick);
            }
        });
    });
}

const biSetRegistry = [];
let bisetCounter = 1;

$(document).ready(function () {
  $('input[name^="biset_"]').each(function () {
    const exercicioId = $(this).val(); 
   
    const name = $(this).attr('name');
    const contador = name.replace('biset_', '').replace(/\[\]$/, ''); 
    
    // Encontra a div com esse ID de exercício
    const div = $(`#div-exercicio-` + exercicioId);

    // Adiciona a marcação visual
    div.addClass('biset-highlight');

    const divId = div.attr('id');

    if (!biSetRegistry.includes('div-exercicio-' + exercicioId)) {
      biSetRegistry.push('div-exercicio-' + exercicioId);
    }
   
    if (parseInt(contador, 10) >= bisetCounter) {
      bisetCounter = parseInt(contador, 10) + 1;
    }

  });
 
});



$(document).on('click', '#btnFinalizar', function () {
  const nomeAluno = $('#name').val()?.trim();

  let valido = true;
  let conteudo = '';
 
    $('.div-prin').each(function(index) {
      const treinoIndex = index + 1;
      const nome = $(this).find('input[name^="name_treino"]').val()?.trim();
      const grupos = $(this).find('select[name^="grupos"]').val();
      const genero = $(this).find('select[name^="genero"]').val();
      const nivel = $(this).find('select[name^="nivel"]').val();

      if (!genero || !nivel || !grupos || grupos.length === 0) {
        notify(`Preencha todos os campos do Treino ${treinoIndex}.`);
        valido = false;
        return false;
      }

      conteudo += `<hr><h4>Treino : ${nome}</h4>`;
      conteudo += `<p><strong>Gênero:</strong> ${genero}</p>`;
      conteudo += `<p><strong>Nível:</strong> ${nivel}</p>`;
    
      conteudo += `<p><strong>Grupos Musculares:</strong> ${grupos.join(', ')}</p>`;
      conteudo += `<h4 class="colorRed"><strong>Exercícios:</strong></h4><ul>`;

      let exercicioVazio = false;
      const jaAdicionados = new Set();

      $(this).find('.div-exerc').each(function () {
        const idDiv = $(this).attr('id');
        if (jaAdicionados.has(idDiv)) return; // pula se já foi processado como parte de um bi-set

        const exercicio = $(this).find('select[name^="exercicio_"] option:selected').text()?.trim();
        const series = $(this).find('input[name^="series_"]').val()?.trim();
        const reps = $(this).find('input[name^="repeticoes_"]').val()?.trim();

        if (!exercicio || !series || !reps || exercicio === 'Selecione uma opção') {
          exercicioVazio = true;
          return false;
        }

        conteudo += `<li><h4>${exercicio}</h4> ${series} séries x ${reps}`;

        // Verifica se é bi-set
        if (biSetRegistry.includes(idDiv)) {
          const pair = biSetRegistry
            .filter(e => e !== idDiv && !jaAdicionados.has(e))
            .find(e => $(`#${e}`).closest('.div-prin')[0] === $(this).closest('.div-prin')[0]);

          if (pair) {
            const $pairElem = $(`#${pair}`);
            const ex2 = $pairElem.find('select[name^="exercicio_"] option:selected').text()?.trim();
            const series2 = $pairElem.find('input[name^="series_"]').val()?.trim();
            const reps2 = $pairElem.find('input[name^="repeticoes_"]').val()?.trim();

            conteudo += `<br><h4 class="colorRed"><strong>Bi-set com:</strong></h4><h4>${ex2}</h4>${series2} séries x ${reps2}`;
            jaAdicionados.add(pair);
          }
        }

        conteudo += `</li>`;
        jaAdicionados.add(idDiv);
      });

      if (exercicioVazio) {
        notify(`Preencha todos os campos dos exercícios do Treino ${treinoIndex}.`);
        valido = false;
        return false;
      }

      conteudo += `</ul><hr>`;
    });

    if (!valido) return;

    $('#modalResumoBody').html(conteudo);
    $('#modalResumo').modal('show');
  });


$(document).on('click', '#confirmarEnvio', function() {
    $('form').submit();
});



  function filtrarExerciciosPorGrupo(selectedGroups) {
     $('select[name^="exercicio"]').each(function () {
        const $select = $(this);

        $select.find('optgroup').each(function () {
            const grupo = $(this).attr('label').trim().toLowerCase();
            const isVisible = selectedGroups.includes(grupo);

             $(this).find('option').each(function () {
                $(this).toggle(isVisible);
            });

            // Mostra ou oculta o grupo completo
            $(this).toggle($(this).find('option:visible').length > 0);
        });

        // Atualiza o dropdown
        $select.selectpicker('refresh');
    });
}

let exercicios = $('#contExe').val();

function addExerc() {

  exercicios++;
    // Adiciona o novo exercício ao DOM
    $('#div-exerc').append('<div id="div-exercicio-' + exercicios + '" class="col-md-12 div-exerc"> </div>');
    $('#div-exercicio-' + exercicios).append('<h3 class="col-md-1 div-cont" style="color:#fff;width: 3%;">' + exercicios + '</h3>');
    $('#div-exercicio-' + exercicios).append('<div class="col-md-4" id="campo-' + exercicios + '"> </div>');
    $('#campo-' + exercicios).append('<div class="form-group fg-line" id="div-ex-' + exercicios + '"> </div>');
    $('#div-ex-' + exercicios).append('<label for="title">Exercício</label>');
    $('#div-ex-' + exercicios).append('<select class="form-control selectpicker input-sm exercicios" id="exercicio_' + exercicios + '" data-live-search="true" name="exercicio_' + exercicios + '" required>' +
    '<option value="">Selecione uma opção</option>' +
        '<?php 
            $grupos = []; 
            foreach ($exercicios as $value) { 
                $grupo = $value->getGrupoMuscular(); 
                $grupos[$grupo][] = $value; 
            } 
            foreach ($grupos as $grupo => $lista) { 
                echo "<optgroup label=\"" . htmlspecialchars($grupo, ENT_QUOTES, 'UTF-8') . "\">"; 
                foreach ($lista as $ex) { 
                    echo "<option value=\"" . htmlspecialchars($ex->getId(), ENT_QUOTES, 'UTF-8') . "\">" . htmlspecialchars($ex->getName(), ENT_QUOTES, 'UTF-8') . "</option>"; 
                } 
                echo "</optgroup>"; 
            } 
        ?>' +
    '</select>');
    $('#div-exercicio-' + exercicios).append('<div class="col-md-2" id="campo-ser-' + exercicios + '"> </div>');
    $('#campo-ser-' + exercicios).append('<div class="form-group fg-line" id="div-exerc-ser-' + exercicios + '"> </div>');
    $('#div-exerc-ser-' + exercicios).append('<label for="title">Séries</label>');
    $('#div-exerc-ser-' + exercicios).append('<input type="text" class="form-control input-sm" required name="series_' + exercicios + '">');

    $('#div-exercicio-' + exercicios).append('<div class="col-md-3" id="campo-rep-' + exercicios + '"> </div>');
    $('#campo-rep-' + exercicios).append('<div class="form-group fg-line" id="div-exerc-rep-' + exercicios + '"> </div>');
    $('#div-exerc-rep-' + exercicios).append('<label for="title">Repetições</label>');
    $('#div-exerc-rep-' + exercicios).append('<input type="text" class="form-control input-sm" required name="repeticoes_' + exercicios + '">');

    $('#div-exercicio-' + exercicios).append(
      '<div class="col-md-1 icon-rem">' +
            '<button type="button" class="btn btn-sm" style="color: #fff; margin-top:20px; margin-left: -20px;" onclick="removerExercicio(\'div-exercicio-' + exercicios + '\')">' +
                '<i class="fas fa-close"></i>' +
            '</button>' +
        '</div>' +
        '<div class="col-md-1 div-mov" style="margin-left: 0px;">' +
            '<button type="button" class="btn btn-sm" style="color: #fff;" onclick="moverExercicio(\'div-exercicio-' + exercicios + '\', \'up\')">' +
                '<i class="fa-solid fa-chevron-up"></i>' +
            '</button>' +
            '<button type="button" class="btn btn-sm" style="color: #fff; margin-top:-20px;" onclick="moverExercicio(\'div-exercicio-' + exercicios + '\', \'down\')">' +
                '<i class="fa-solid fa-chevron-down"></i>' +
            '</button>' +
        '</div>'
    );
    // Filtra as opções do novo select com base nos grupos selecionados
    const selectedGroups = ($('select[name="grupos[]"]').val() || []).map(g => g.trim().toLowerCase());
    filtrarExerciciosPorGrupo(selectedGroups);
    
}

// Atualiza os exercícios ao mudar os grupos musculares
$(document).on('change', 'select[name^="grupos"]', function () {
    const selectedGroups = ($(this).val() || []).map(g => g.trim().toLowerCase());
    filtrarExerciciosPorGrupo(selectedGroups);
});


function addBiSet() {
  const exerciciosDivs = $('#div-exerc .div-exerc');

  // Filtra os exercícios que ainda não foram usados em Bi-Set
  const naoUsados = exerciciosDivs.filter(function () {
    const id = $(this).attr('id');
    return !biSetRegistry.includes(id);
  });

  if (naoUsados.length < 2) {
    alert('Não há exercícios suficientes disponíveis para um novo Bi-Set.');
    return;
  }

  // Pega os dois últimos disponíveis
  const penultimoExDiv = $(naoUsados[naoUsados.length - 2]);
  const ultimoExDiv = $(naoUsados[naoUsados.length - 1]);

  // Marca visualmente
  penultimoExDiv.addClass('biset-highlight');
  ultimoExDiv.addClass('biset-highlight');

  // Salva no registro
  biSetRegistry.push(penultimoExDiv.attr('id'));
  biSetRegistry.push(ultimoExDiv.attr('id'));

  // Pega o número do exercício a partir do ID tipo "div-exercicio-3"
  const id1 = penultimoExDiv.attr('id').split('-').pop();
  const id2 = ultimoExDiv.attr('id').split('-').pop();

  // Insere campos ocultos para enviar com o form
  $('#div-exerc').append(`<input type="hidden" name="biset_${bisetCounter}[]" value="${id1}" />`);
  $('#div-exerc').append(`<input type="hidden" name="biset_${bisetCounter}[]" value="${id2}" />`);

 
  bisetCounter++;
}

function removerExercicio(divId) {
  const $div = $('#' + divId);
  const numId = divId.split('-').pop();
  const index = biSetRegistry.indexOf(divId);

  // Remove visual
  $div.remove();

  if (index !== -1) {
  const outroDivId = (index % 2 === 0) ? biSetRegistry[index + 1] : biSetRegistry[index - 1];

  if (outroDivId) {
    // Remove classes visuais
    $('#' + outroDivId).removeClass('biset-highlight');

    // Remove ambos do registro
    biSetRegistry.splice(index % 2 === 0 ? index : index - 1, 2);

    // Remove campos ocultos
    $('input[type="hidden"]').each(function () {
      const value = $(this).val();
      if (
        $(this).attr('name').startsWith('biset_') &&
        (value === numId || value === outroDivId.split('-').pop())
      ) {
        $(this).remove();
      }
    });

    console.log(`Bi-set removido: ${divId} e ${outroDivId}`);
  } else {
    // Só remove o item único, se necessário
    biSetRegistry.splice(index, 1);
    console.warn(`Bi-set estava incompleto, removido apenas: ${divId}`);
  }
}
}
</script>
<style>
  body {
    font-family: '<?= GTS_CONFIG_ENV['font-roman'] ?>';
  }

  #header,
  footer {
    display: none;
  }

  #main {
    padding: 20px 0 !important;
  }

  section, .card {
    background-color: <?= GTS_CONFIG_ENV['secondary_color'] ?>;
  }
  .section {
    margin-top: 30px;
    padding-bottom: 10px;
  }
  .titulo-user {
    font-size: 29px !important;
    font-family: '<?= GTS_CONFIG_ENV['font-bold'] ?>' !important;
    margin-bottom: 8px !important;
    color: #fff;
  }
 .btnAluno {
        background-color: #000;
        color: #fff;
        padding: 15px 30px;
        border-radius: 10px;
        font-size: 18px;
        margin: 10px;
        width: 100%;
    }
  small {
    font-size: 16px !important;
  }
  .biset-highlight {
    padding: 10px;
    background-color:rgb(220 220 220 / 18%); /* azul claro transparente */
  }
  .div-prin {
    border: 1px solid #fff;
    padding-top: 20px;
    border-radius: 10px;
    margin-top: 20px;
  }
  .bootstrap-select>.btn-default {
    width: 90%;
  }
  .div_btns_drop {
    margin-bottom: 10px;
    text-align: center;
  }
  .div_btns_drop .add-exerc {
    font-size: 14px;
  }
  .div-exerc {
    border: 1px solid #fff;
    border-radius: 10px;
    padding: 20px;
    margin: 3px;
  }
  .sidebar {
    background: <?= GTS_CONFIG_ENV['primary_color'] ?>;
    top: 0px;
    height: 100%;
  }

  .add-exerc {
    color: #fff;
    font-size: 20px;
    border: 1px solid;
    border-radius: 30px;
  }
  .modal-img {
        display: none;
        position: fixed;
        z-index: 999;
        padding-top: 60px;
        left: 0;
        top: 0;
        width: 100%;
        height: 100%;
        overflow: auto;
        background-color: rgba(0,0,0,0.8);
    }
    .modal-img-conteudo {
        margin: auto;
        display: block;
        max-width: 90%;
        max-height: 80vh;
    }
    .fechar {
        position: absolute;
        top: 20px;
        right: 35px;
        color: #fff;
        font-size: 40px;
        font-weight: bold;
        cursor: pointer;
    }
  .card {
    border-left: 1px solid #E4E7EC;
    box-shadow: none !important;
  }
  .toggle-switch:not([data-ts-color]) input:not(:disabled):checked+.ts-helper:before {
        background: <?= GTS_CONFIG_ENV['primary_color'] ?>;
    }
    .toggle-switch:not([data-ts-color]) input:not(:disabled):checked+.ts-helper {
        background: #ffc1c1;
    }
  .form-group,
  .bootstrap-select>.btn-default:before {
    background: #f7f6f6;
    border-radius: 10px;
    padding: 8px;
    padding-left: 20px;
  }

  .section-1,
  .section-2 {
    border-bottom: 1px solid #E4E7EC;
    display: flex;
  }

  .div-btns {
    display: flex;
    justify-content: flex-end;
    padding: 20px;
  }

  .titulo-user {
    margin-top: 20px !important;
    border-bottom: 1px solid #E4E7EC;
    padding-bottom: 15px;
    width: 90%;
    padding-left: 30px;
  }

  form {
    margin: 0px 150px 0px 30px;
  }

  .bootstrap-select {
    height: 20px;
  }

  .form-control {
    border: none !important;
    height: 20px;
    color: #373535;
  }

  label {
    margin-bottom: 0;
    color: #858585;
  }

  .dropdown-toggle {
    height: 30px !important;
  }

  .filter-option {
    font-size: 13px;
  }

  .btn-sync {
    font-size: 18px !important;
    background-color: <?= GTS_CONFIG_ENV['primary_color'] ?> !important;
    color: #FFFFFF !important;
  }

  .btn-sync:hover {
    background-color: #FFFFFF !important;
    border: 1px solid <?= GTS_CONFIG_ENV['primary_color'] ?>;
    color: <?= GTS_CONFIG_ENV['primary_color'] ?> !important;
  }

  .btn {
    font-size: 16px;
    padding: 7px 25px;
    height: 45px;
    border-radius: 10px;
    text-transform: capitalize;
    margin-left: 10px;
  }

  .btnAdd {
    font-size: 18px;
    background-color: #FFFFFF !important;
    border: 1px solid <?= GTS_CONFIG_ENV['primary_color'] ?>;
    color: <?= GTS_CONFIG_ENV['primary_color'] ?> !important;
  }

  .btnAdd:hover {
    background-color: <?= GTS_CONFIG_ENV['secondary_color'] ?> !important;
    color: #FFFFFF !important;
  }

  #header-mobile {
    display: none;
  }

  .toggle-switch .ts-helper:before {
    border-radius: 10px !important;
    box-shadow: none !important;
  }

  .fg-line:not([class*=has-]):after {
    background: none !important;
  }

  .bootstrap-select>.btn-default {
    border-bottom: 0px !important;
  }

  .checkbox .input-helper:before {
    width: 22px;
    height: 22px;
    border-radius: 5px;
  }

  .checkbox input:checked+.input-helper:before {
    background-color: <?= GTS_CONFIG_ENV['primary_color'] ?>;
  }

  .checkbox .input-helper:after {
    font-size: 18px;
  }

  .checkbox input:checked+.input-helper:before,
  .radio input:checked+.input-helper:before {
    border-color: <?= GTS_CONFIG_ENV['primary_color'] ?>;
  }

  @media(max-width: 1004px) {

    .section-1,
    .section-2 {
      display: block !important;
    }

    form {
      margin: 0px;
    }
  }

  @media(max-width: 1280px) {

    #main,
    #content,
    .container {
      padding: 0 !important;
    }

    #header-mobile {
      display: block !important;
    }

    .card {
      margin-top: 20px;
    }

    .pesquisar {
      width: 70%;
    }
  }
  
  @media(max-width: 780px) {
    #div-exe {
      display: grid !important;
      justify-content: unset !important;
    }
    #div-exe h4 {
      margin-left: 0 !important;
      text-align: center !important;
    }
    #btns-exerc {
      text-align: center !important;
      margin: 10px !important;
    }
    #div-exerc, .card {
      border: 0 !important;
    }
    .div-exerc {
      padding: 10px !important;
    }
    .div-cont {
      width: 100% !important;
      text-align: center;
    }
    .icon-rem {
      text-align: center;
    }
    .icon-rem button {
      font-size: 25px !important;
      margin-top: 0 !important;
    }
    .div-mov {
      margin-left: 0px !important;
      display: grid !important;
    }
    .div-mov button{
      margin-left: -10px !important;
      font-size: 25px !important;
    }
    .div-btns {
      justify-content: center !important;
    }
  }
</style>