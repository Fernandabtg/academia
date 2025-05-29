<?php $this->load->view('header-mobile'); 

use Helpers\List_data_helper;?>

<div class="card">
  <div class="card-header">
     <h2 class="titulo-user"> Adicionar Treino</h2>
  
  </div>

  <div class="card-body card-padding">
    <form role="form" action="<?= $baseUrl ?>adm/salvar-treino/<?= isset($object) ? $object->getId() : '' ?>" method="POST" enctype="multipart/form-data">
      <div class="section-1">
        <div class="col-md-4">
          <h4 style="margin-left: 50px;color: #fff;">Definições</h4>
          <p style="margin-left: 50px;color: #fff;">Preencha o treino para os alunos</p>
        </div>
        <div class="col-md-7" style="margin-left: 7%;">
          <div class="col-md-12">
            <div class="form-group fg-line">
              <label for="name">Nome</label>
              <?php if (isset($object)) : ?>
                <input type="text" class="form-control input-sm" required id="name" <?= getRetryInput('name') ?> name="name" value="<?= $object->getName() ?>" readonly>
              <?php else : ?>
                <select class="form-control input-sm selectpicker descRequired doclimpa" id="alunos" title="Selecione" data-live-search="true" name="alunos[]" multiple>
                  <?php foreach ($alunos as $value) : ?>
                      <option value="<?= $value->getId() ?>"><?= $value->getName() ?></option>
                  <?php endforeach ?>
                </select>
              <?php endif; ?>
            </div>
          </div>
        </div>
      </div>
      <div class="section">
        <div class="col-md-12" style="text-align: center;">
          <div class="link-header" style="margin: 15px;">
              <a class="btn btnAdd novo-treino"><i class="zmdi zmdi-plus" style="margin: 5px;"></i> Adicionar Novo Treino</a>
          </div>
        </div>
          <div class="div-treinos">
            
          </div>
      </div>

      <div class="div-btns">
        <a href="<?= $baseUrl ?>adm/treino" class="btn m-t-10 m-l-10 btnAdd">Voltar</a>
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

$(document).on('click', '#btnFinalizar', function() {
  const nomesAlunos = [];
  $('#alunos option:selected').each(function () {
      nomesAlunos.push($(this).text());
  });

    if (nomesAlunos.length === 0) {
        notify("Selecione pelo menos um aluno.");
        return;
    }
    let valido = true;
    let conteudo = "";
    conteudo += `<h5><strong>Aluno(s):</strong> ${nomesAlunos.join(', ')}</h4=5><hr>`;

    $('.div-prin').each(function(index) {

      const treinoIndex = index + 1;
      const nome = $(this).find('input[name^="name_treino_"]').val()?.trim();
      const tempo = $(this).find('input[name^="tempo_"]').val()?.trim();
      const grupos = $(this).find('select[name^="grupos_"]').val();

      if (!nome || !tempo || !grupos || grupos.length === 0) {
          notify(`Preencha todos os campos do Treino ${treinoIndex}.`);
          valido = false;
          return false;
      }

      conteudo += `<h4>Treino ${treinoIndex}: ${nome}</h4>`;
      conteudo += `<p><strong>Duração:</strong> ${tempo} meses</p>`;
      conteudo += `<p><strong>Grupos Musculares:</strong> ${grupos.join(', ')}</p>`;
      conteudo += `<h4 class="colorRed">Exercícios:</h4><ul>`;

      let exercicioVazio = false;

      // Prepara um mapa com IDs usados em bi-sets e seus pares
      const biSetMap = {};
      const biSetIds = biSetRegistry[treinoIndex] || [];
      for (let i = 0; i < biSetIds.length; i += 2) {
          const id1 = biSetIds[i].split('-').pop();
          const id2 = biSetIds[i + 1].split('-').pop();
          biSetMap[id1] = id2;
          biSetMap[id2] = id1;
      }

      $(this).find('.div-exerc').each(function() {
          const exercicioSelect = $(this).find('select[name^="exercicio_"]');
          const exercicioId = exercicioSelect.attr('id')?.split('_').pop();
          const exercicioNome = exercicioSelect.find('option:selected').text()?.trim();
          const series = $(this).find('input[name^="series_"]').val()?.trim();
          const reps = $(this).find('input[name^="repeticoes_"]').val()?.trim();

          if (!exercicioNome || !series || !reps || exercicioNome === 'Selecione uma opção') {
              exercicioVazio = true;
              return false;
          }

          let biSetTexto = '';
          if (biSetMap[exercicioId]) {
              const outroId = biSetMap[exercicioId];
              const outroNome = $(this).closest('.div-prin')
                  .find(`#exercicio_${outroId} option:selected`)
                  .text()
                  .trim();

              biSetTexto = `<br><h4><strong class="colorRed">Bi-set com:</strong></h4>`;
             
              delete biSetMap[outroId];
          }

          conteudo += `<li><h4>${exercicioNome}</h4> ${series} séries x ${reps} ${biSetTexto}</li>`;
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

  let treinos = 0;                
  $(document).on("click", ".novo-treino", function() {
    treinos += 1;
      $('.div-treinos').append('<div id="div-tr-' + treinos + '" class="col-md-12 div-prin"> </div>');
      $('#div-tr-' + treinos).append('<div id="div-treino-' + treinos + '" class="col-md-4" style="margin-top: 20px;"> </div>');
      $('#div-treino-' + treinos).append('<div class="form-group fg-line" id="div-name-' + treinos + '"> </div>');
      $('#div-name-' + treinos).append('<label for="title">Nome do Treino</label>');
      $('#div-name-' + treinos).append('<input type="text" class="form-control input-sm" required id="name_treino" <?= getRetryInput('name_treino') ?> name="name_treino_' + treinos + '">');
      $('#div-treino-' + treinos).append('<div class="form-group fg-line" id="div-tempo-' + treinos + '"> </div>');
      $('#div-tempo-' + treinos).append('<label for="title">Tempo de Duração (meses)</label>');
      $('#div-tempo-' + treinos).append('<input type="number" class="form-control input-sm" required id="tempo" <?= getRetryInput('tempo') ?> name="tempo_' + treinos + '">');
      $('#div-treino-' + treinos).append('<div class="form-group fg-line" id="div-grupo-' + treinos + '"> </div>');
      $('#div-grupo-' + treinos).append('<label for="title">Grupos Musculares</label>');
      $('#div-grupo-' + treinos).append('<select class="form-control selectpicker input-sm" title="Selecione" id="grupos_' + treinos + '" name="grupos_' + treinos + '[]" required multiple><option value="">Selecione uma opção</option><?php foreach (List_data_helper::grupo_muscular() as $value) : ?><option value="<?= $value ?>"><?= $value ?></option><?php endforeach ?></select>');


      $('#div-tr-' + treinos).append('<div id="div-exerc-' + treinos + '" class="col-md-8 div-bor" style="border-left: 1px solid #fff;"> </div>');
      $('#div-exerc-' + treinos).append('<div class="div-org" id="div-exe-' + treinos + '" style="display: flex;justify-content: space-around;margin-bottom: 15px;">');
      $('#div-exe-' + treinos).append('<h4 style="margin-left: 50px;color: #fff;">Exercicios</h4>');
      $('#div-exe-' + treinos).append('<div class="col-md-2 div_btns" id="btns-exerc-' + treinos + '">');
      $('#btns-exerc-' + treinos).append('<button type="button" onclick="addExerc('+ treinos +')" class="add-button add-exerc" title="Adicionar outro Exercicio" id="addExercicio"><i class="fas fa-plus"></i></button>');
      $('#div-exe-' + treinos).append('<button type="button" onclick="addBiSet('+ treinos +')" class="add-button add-exerc" title="Adicionar Bi-Set" style="margin-bottom:10px;float: right;font-size: 16px;"><i class="fas fa-plus"></i> Bi-Set</button>');

      $('.selectpicker').selectpicker('refresh');

  });
  let exercicios = 0;
  function filtrarExerciciosPorGrupo(idTreino, selectedGroups) {
    // Filtrar exercícios de acordo com os grupos selecionados
    $('select[name^="exercicio_' + idTreino + '_"]').each(function () {
        const $select = $(this);

        $select.find('optgroup').each(function () {
            const grupo = $(this).attr('label').trim().toLowerCase();
            const isVisible = selectedGroups.includes(grupo);

            // Mostra ou oculta as opções dentro do grupo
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
let exerciciosPorTreino = {}; // contador local por treino
let exercicioGlobalId = 0;    // contador único global

function addExerc(idTreino) {
    if (!exerciciosPorTreino[idTreino]) {
        exerciciosPorTreino[idTreino] = 1;
    } else {
        exerciciosPorTreino[idTreino]++;
    }

    exercicioGlobalId++; // sempre único para IDs
    const localId = exerciciosPorTreino[idTreino];

    // Adiciona o novo exercício ao DOM
    $('#div-exerc-' + idTreino).append('<div id="div-exercicio-' + exercicioGlobalId + '" class="col-md-12 div-exerc"> </div>');
    $('#div-exercicio-' + exercicioGlobalId).append('<h3 class="col-md-1 div-cont" style="color:#fff;width: 3%;">' + localId + '</h3>');
    $('#div-exercicio-' + exercicioGlobalId).append('<div class="col-md-4" id="campo-' + exercicioGlobalId + '"> </div>');
    $('#campo-' + exercicioGlobalId).append('<div class="form-group fg-line" id="div-ex-' + exercicioGlobalId + '"> </div>');
    $('#div-ex-' + exercicioGlobalId).append('<label for="title">Exercício</label>');
    $('#div-ex-' + exercicioGlobalId).append('<select class="form-control selectpicker input-sm exercicios" id="exercicio_' + exercicioGlobalId + '" data-live-search="true" name="exercicio_' + idTreino + '_' + exercicioGlobalId + '" required>' +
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

    $('#div-exercicio-' + exercicioGlobalId).append('<div class="col-md-2" id="campo-ser-' + exercicioGlobalId + '"> </div>');
    $('#campo-ser-' + exercicioGlobalId).append('<div class="form-group fg-line" id="div-exerc-ser-' + exercicioGlobalId + '"> </div>');
    $('#div-exerc-ser-' + exercicioGlobalId).append('<label for="title">Séries</label>');
    $('#div-exerc-ser-' + exercicioGlobalId).append('<input type="text" class="form-control input-sm" required name="series_' + idTreino + '_' + exercicioGlobalId + '">');

    $('#div-exercicio-' + exercicioGlobalId).append('<div class="col-md-3" id="campo-rep-' + exercicioGlobalId + '"> </div>');
    $('#campo-rep-' + exercicioGlobalId).append('<div class="form-group fg-line" id="div-exerc-rep-' + exercicioGlobalId + '"> </div>');
    $('#div-exerc-rep-' + exercicioGlobalId).append('<label for="title">Repetições</label>');
    $('#div-exerc-rep-' + exercicioGlobalId).append('<input type="text" class="form-control input-sm" required name="repeticoes_' + idTreino + '_' + exercicioGlobalId + '">');

    $('#div-exercicio-' + exercicioGlobalId).append(
      '<div class="col-md-1 icon-rem">' +
        '<button type="button" class="btn btn-sm" style="color: #fff; margin-top:20px; margin-left: -20px;" onclick="removerExercicio(\'div-exercicio-' + exercicios + '\')">' +
            '<i class="fas fa-close"></i>' +
        '</button>' +
        '</div>' +
        '<div class="col-md-1 div-mov" style="margin-left: 0px;">' +
            '<button type="button" class="btn btn-sm" style="color: #fff;" onclick="moverExercicio(\'div-exercicio-' + exercicioGlobalId  + '\', \'up\', ' + idTreino + ')">' +
                '<i class="fa-solid fa-chevron-up"></i>' +
            '</button>' +
            '<button type="button" class="btn btn-sm" style="color: #fff; margin-top:-20px;" onclick="moverExercicio(\'div-exercicio-' + exercicioGlobalId  + '\', \'down\', ' + idTreino + ')">' +
                '<i class="fa-solid fa-chevron-down"></i>' +
            '</button>' +
        '</div>'
    );

    const selectedGroups = ($('select[name="grupos_' + idTreino + '[]"]').val() || []).map(g => g.trim().toLowerCase());
    filtrarExerciciosPorGrupo(idTreino, selectedGroups);
}

function moverExercicio(idDivExercicio, direction, idTreino) {
    const exercicio = $('#' + idDivExercicio);
    const parent = $('#div-exerc-' + idTreino);

    if (direction === 'up') {
        const prev = exercicio.prev('.div-exerc');
        if (prev.length) {
            exercicio.insertBefore(prev);
        }
    } else if (direction === 'down') {
        const next = exercicio.next('.div-exerc');
        if (next.length) {
            exercicio.insertAfter(next);
        }
    }

    atualizarIndicesExercicios(idTreino);
}
function atualizarIndicesExercicios(idTreino) {
    const parent = $('#div-exerc-' + idTreino);
    let index = 1;

    parent.children('.div-exerc').each(function() {
        const div = $(this);
        const idDiv = div.attr('id');

        // Atualiza o número exibido no contador (H3)
        div.find('.div-cont').text(index);

        // Atualiza os atributos name dos inputs e selects
        div.find('select.exercicios').attr('name', 'exercicio_' + idTreino + '_' + index);
        div.find('input[name^="series_"]').attr('name', 'series_' + idTreino + '_' + index);
        div.find('input[name^="repeticoes_"]').attr('name', 'repeticoes_' + idTreino + '_' + index);

        index++;
    });
}

$(document).on('change', 'select[name^="grupos_"]', function () {
    const selectedGroups = ($(this).val() || []).map(g => g.trim().toLowerCase());
    const treinoId = this.name.match(/\d+/)[0]; 
    filtrarExerciciosPorGrupo(treinoId, selectedGroups);
});


  let biSetRegistry = {};
let bisetCounters = {}; 

function addBiSet(treinoIndex) {
  if (!biSetRegistry[treinoIndex]) {
    biSetRegistry[treinoIndex] = [];
  }

  if (!bisetCounters[treinoIndex]) {
    bisetCounters[treinoIndex] = 1;
  } else {
    bisetCounters[treinoIndex]++;
  }

  const bisetCount = bisetCounters[treinoIndex];

  const exerciciosDivs = $('#div-exerc-' + treinoIndex + ' .div-exerc');

  const naoUsados = exerciciosDivs.filter(function () {
    const id = $(this).attr('id');
    return !biSetRegistry[treinoIndex].includes(id);
  });

  if (naoUsados.length < 2) {
    alert('Não há exercícios suficientes disponíveis para um novo Bi-Set.');
    return;
  }

  const penultimoExDiv = $(naoUsados[naoUsados.length - 2]);
  const ultimoExDiv = $(naoUsados[naoUsados.length - 1]);

  penultimoExDiv.addClass('biset-highlight');
  ultimoExDiv.addClass('biset-highlight');


  biSetRegistry[treinoIndex].push(penultimoExDiv.attr('id'));
  biSetRegistry[treinoIndex].push(ultimoExDiv.attr('id'));

  const id1 = penultimoExDiv.attr('id').split('-').pop(); 
  const id2 = ultimoExDiv.attr('id').split('-').pop();

  const wrapper = $('#div-exerc-' + treinoIndex);
  wrapper.append(`<input type="hidden" name="biset_${treinoIndex}_${bisetCount}[]" value="${id1}" />`);
  wrapper.append(`<input type="hidden" name="biset_${treinoIndex}_${bisetCount}[]" value="${id2}" />`);

}
function removerExercicio(idExercicio, idTreino) {
    const exercicioDivId = 'div-exercicio-' + idExercicio;

    // 1. Verifica e remove bi-set se o exercício fizer parte
    if (biSetRegistry[idTreino]) {
        const registro = biSetRegistry[idTreino];

        // Verifica se o exercício está em algum par
        const index = registro.indexOf(exercicioDivId);
        if (index !== -1) {
            // Descobre o par
            const isPar = index % 2 === 0; // pares sempre são inseridos em dupla
            const outroExercicioId = isPar ? registro[index + 1] : registro[index - 1];

            // Remove classe highlight do outro exercício
            $('#' + outroExercicioId).removeClass('biset-highlight');

            // Remove ambos do registro
            registro.splice(isPar ? index : index - 1, 2);

            // Remove os inputs hidden relacionados
            $(`input[name^="biset_${idTreino}_"]`).each(function () {
                const val = $(this).val();
                if (val === idExercicio.toString() || val === outroExercicioId.split('-').pop()) {
                    $(this).remove();
                }
            });
        }
    }

    // 2. Remove visualmente o exercício
    $('#' + exercicioDivId).remove();

    // 3. Reorganiza a numeração visual dos exercícios no treino
    let count = 1;
    $('#div-exerc-' + idTreino + ' .div-exerc').each(function () {
        $(this).find('h3').text(count);
        count++;
    });

    // 4. Atualiza o contador interno
    exerciciosPorTreino[idTreino] = $('#div-exerc-' + idTreino + ' .div-exerc').length;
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
  .div-exerc {
    border: 1px solid #fff;
    border-radius: 10px;
    padding: 20px;
    margin: 3px;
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
  .sidebar {
    background: <?= GTS_CONFIG_ENV['primary_color'] ?>;
    top: 0px;
    height: 100%;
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
  .add-exerc {
    color: #fff;
    font-size: 20px;
    border: 1px solid;
    border-radius: 30px;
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
    .col-md-1 {
      width: 100% !important;
      text-align: center;
    }
    .div-org {
      display: grid !important;
      justify-content: unset !important;
    }
    .div-org  h4 {
      margin-left: 0 !important;
      text-align: center !important;
    }
    .div_btns {
      text-align: center !important;
      margin: 10px !important;
    }
    .div_btns, .card, .div-bor {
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