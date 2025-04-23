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
        <a href="<?= $baseUrl ?>adm/aluno/visualizar/<?= isset($object) ? $object->getId() : '' ?>" class="btn m-t-10 m-l-10 btnAdd">Voltar</a>
        <button type="submit" class="btn btn-sync m-t-10">Finalizar</button>
      </div>
    </form>
  </div>
</div>

<script>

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


      $('#div-tr-' + treinos).append('<div id="div-exerc-' + treinos + '" class="col-md-8" style="border-left: 1px solid #fff;"> </div>');
      $('#div-exerc-' + treinos).append('<div id="div-exe-' + treinos + '" style="display: flex;justify-content: space-around;margin-bottom: 15px;">');
      $('#div-exe-' + treinos).append('<h4 style="margin-left: 50px;color: #fff;">Exercicios</h4>');
      $('#div-exe-' + treinos).append('<div class="col-md-2 div_btns" id="btns-exerc-' + treinos + '">');
      $('#btns-exerc-' + treinos).append('<button type="button" onclick="addExerc('+ treinos +')" class="add-button add-exerc" title="Adicionar outro Exercicio" id="addExercicio"><i class="fas fa-plus"></i></button>');
      $('#div-exerc-' + treinos).append('<button type="button" onclick="addBiSet('+ treinos +')" class="add-button add-exerc" title="Adicionar Bi-Set" style="margin-bottom:10px;float: right;font-size: 16px;"><i class="fas fa-plus"></i> Bi-Set</button>');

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

function addExerc(idTreino) {
    exercicios += 1;

    // Adiciona o novo exercício ao DOM
    $('#div-exerc-' + idTreino).append('<div id="div-exercicio-' + exercicios + '" class="col-md-12 div-exerc"> </div>');
    $('#div-exercicio-' + exercicios).append('<h3 class="col-md-1" style="color:#fff;width: 3%;">' + exercicios + '</h3>');
    $('#div-exercicio-' + exercicios).append('<div class="col-md-5" id="campo-' + exercicios + '"> </div>');
    $('#campo-' + exercicios).append('<div class="form-group fg-line" id="div-ex-' + exercicios + '"> </div>');
    $('#div-ex-' + exercicios).append('<label for="title">Exercício</label>');
    $('#div-ex-' + exercicios).append('<select class="form-control selectpicker input-sm" id="exercicio_' + exercicios + '" data-live-search="true" name="exercicio_' + idTreino + '_' + exercicios + '" required>' +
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
    $('#div-exercicio-' + exercicios).append('<div class="col-md-3" id="campo-ser-' + exercicios + '"> </div>');
    $('#campo-ser-' + exercicios).append('<div class="form-group fg-line" id="div-exerc-ser-' + exercicios + '"> </div>');
    $('#div-exerc-ser-' + exercicios).append('<label for="title">Séries</label>');
    $('#div-exerc-ser-' + exercicios).append('<input type="text" class="form-control input-sm" required name="series_' + idTreino + '_' + exercicios + '">');

    $('#div-exercicio-' + exercicios).append('<div class="col-md-3" id="campo-rep-' + exercicios + '"> </div>');
    $('#campo-rep-' + exercicios).append('<div class="form-group fg-line" id="div-exerc-rep-' + exercicios + '"> </div>');
    $('#div-exerc-rep-' + exercicios).append('<label for="title">Repetições</label>');
    $('#div-exerc-rep-' + exercicios).append('<input type="text" class="form-control input-sm" required name="repeticoes_' + idTreino + '_' + exercicios + '">');

    // Filtra as opções do novo select com base nos grupos selecionados
    const selectedGroups = ($('select[name="grupos_' + idTreino + '[]"]').val() || []).map(g => g.trim().toLowerCase());
    filtrarExerciciosPorGrupo(idTreino, selectedGroups);
}

// Atualiza os exercícios ao mudar os grupos musculares
$(document).on('change', 'select[name^="grupos_"]', function () {
    const selectedGroups = ($(this).val() || []).map(g => g.trim().toLowerCase());
    const treinoId = this.name.match(/\d+/)[0]; // Extrai o ID do treino
    filtrarExerciciosPorGrupo(treinoId, selectedGroups);
});


  let biSetRegistry = {};
let bisetCounters = {}; // Novo: contador separado por treino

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

  // Filtra os que ainda não estão em um Bi-Set
  const naoUsados = exerciciosDivs.filter(function () {
    const id = $(this).attr('id');
    return !biSetRegistry[treinoIndex].includes(id);
  });

  if (naoUsados.length < 2) {
    alert('Não há exercícios suficientes disponíveis para um novo Bi-Set.');
    return;
  }

  // Pega os dois últimos não usados
  const penultimoExDiv = $(naoUsados[naoUsados.length - 2]);
  const ultimoExDiv = $(naoUsados[naoUsados.length - 1]);

  // Aplica a marcação visual
  penultimoExDiv.addClass('biset-highlight');
  ultimoExDiv.addClass('biset-highlight');

  // Marca como usados
  biSetRegistry[treinoIndex].push(penultimoExDiv.attr('id'));
  biSetRegistry[treinoIndex].push(ultimoExDiv.attr('id'));

  const id1 = penultimoExDiv.attr('id').split('-').pop(); // ex: "div-exercicio-3" → "3"
  const id2 = ultimoExDiv.attr('id').split('-').pop();

  const wrapper = $('#div-exerc-' + treinoIndex);
  wrapper.append(`<input type="hidden" name="biset_${treinoIndex}_${bisetCount}[]" value="${id1}" />`);
  wrapper.append(`<input type="hidden" name="biset_${treinoIndex}_${bisetCount}[]" value="${id2}" />`);

  console.log(`Bi-Set ${bisetCount} entre:`, id1, 'e', id2);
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
      margin: 0px 40px 0px 10px;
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
</style>