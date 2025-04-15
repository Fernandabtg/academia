<?php
defined('BASEPATH') or exit('No direct script access allowed');

/*
| -------------------------------------------------------------------------
| URI ROUTING
| -------------------------------------------------------------------------
| This file lets you re-map URI requests to specific controller functions.
|
| Typically there is a one-to-one relationship between a URL string
| and its corresponding controller class/method. The segments in a
| URL normally follow this pattern:
|
|    example.com/class/method/id/
|
| In some instances, however, you may want to remap this relationship
| so that a different class/function is called than the one
| corresponding to the URL.
|
| Please see the user guide for complete details:
|
|    http://codeigniter.com/user_guide/general/routing.html
|
| -------------------------------------------------------------------------
| RESERVED ROUTES
| -------------------------------------------------------------------------
|
| There are three reserved routes:
|
|    $route['default_controller'] = 'welcome';
|
| This route indicates which controller class should be loaded if the
| URI contains no data. In the above example, the "welcome" class
| would be loaded.
|
|    $route['404_override'] = 'errors/page_missing';
|
| This route will tell the Router which controller/method to use if those
| provided in the URL cannot be matched to a valid route.
|
|    $route['translate_uri_dashes'] = FALSE;
|
| This is not exactly a route, but allows you to automatically route
| controller and method names that contain dashes. '-' isn't a valid
| class or method name character, so it requires translation.
| When you set this option to TRUE, it will replace ALL dashes in the
| controller and method URI segments.
|
| Examples:    my-controller/index    -> my_controller/index
|        my-controller/my-method    -> my_controller/my_method
 */

//DEFAULT
$route['default_controller']                                         = 'home';
$route['sitemap.xml']                                                = 'Sitemap/index';
$route['404_override']                                               = 'Empresa/error404';
$route['translate_uri_dashes']                                       = FALSE;

// PORTAL CREDENCIAMENTO


$route['prestador/cadastrar']                                      = 'Prestador/Main/cadastrar';
$route['prestador/atualizar/(:any)']                               = 'Prestador/Main/atualizar/$1';
$route['prestador/preencher-outorga/(:any)']                       = 'Prestador/Main/verPreencherOutorga/$1';
$route['prestador/aprovar-status-outorga/(:any)']                  = 'Prestador/Main/aprovarOutorga/$1';
$route['prestador/atualizar-treinamento/(:any)']                   = 'Prestador/Main/atualizarTreinamento/$1';
$route['prestador/ver-outorga/(:any)']                             = 'Prestador/Main/verOutorga/$1';
$route['prestador/ver-termos/(:any)']                              = 'Prestador/Main/verTermos/$1';
$route['prestador/assinar-termos/(:any)']                          = 'Prestador/Main/assinarTermos/$1';
$route['prestador/cadastrar-form']                                 = 'Prestador/Main/cadastrarPrestador';
$route['prestador/cadastrar-outorga']                              = 'Prestador/Main/cadastrarOutorga';
$route['prestador/pesquisa-outorga/(:any)']                        = 'Prestador/Main/PesquisarOutorga/$1';
$route['prestador/descricao-cargo/(:any)']                         = 'Prestador/Main/DescricaoCargo/$1';
$route['medico/planos']                                            = 'Medico/Planos';
$route['medico/index']                                             = 'Medico/Main/index';
$route['download-termo/(:any)/(:any)']                             = 'Prestador/Main/downloadTermo/$1/$2';


$route['prestador']                                                = 'Prestador/Main/index';
$route['prestador/index']                                          = 'Prestador/Main/index';
$route['prestador/login']                                          = 'Prestador/Main/do_login';
$route['prestador/perfil/(:num)']                                  = 'Prestador/Main/perfil/$1';
$route['prestador/salvar-perfil/(:num)']                           = 'Prestador/Main/salvarPerfil/$1';
$route['primeiro-acesso']                                            = 'Home/primeiroAcesso';
$route['medico/enviar-email']                                        = 'Home/enviarEmailPrimeiroAcesso';
$route['prestador/configuracoes']                                  = 'Prestador/Main/configuracoes';
$route['prestador/configuracoes-edit/(:num)']                      = 'Prestador/Main/configuracoesEditar/$1';
$route['prestador/esqueci-senha']                                  = 'Home/esqueciSenha';
$route['prestador/esqueci-senha-email']                            = 'Home/enviarEmailEsqueciSenha';


$route['paciente']                                                 = 'Paciente/Main/index';
$route['paciente/index']                                           = 'Paciente/Main/index';
$route['paciente/login']                                           = 'Paciente/Main/do_login';
$route['paciente/logout']                                          = 'Paciente/Main/do_logout';



$route['aluno']                                                 = 'Aluno/Main/index';
$route['aluno/index']                                           = 'Aluno/Main/index';
$route['aluno/login']                                           = 'Aluno/Main/do_login';
$route['aluno/logout']                                          = 'Aluno/Main/do_logout';


$route['aluno/treino/(:any)']                                   = 'Aluno/Main/verTreino/$1';
$route['aluno/registrar-presenca/(:any)']                       = 'Aluno/Main/registrarPresenca/$1';

$route['portal']                                                = 'Portal/Main/index';
$route['portal/index']                                          = 'Portal/Main/index';
$route['portal/esqueci-senha']                                  = 'Home/esqueciSenha';
$route['portal/esqueci-senha-email']                            = 'Home/enviarEmailEsqueciSenha';
$route['portal/login']                                          = 'Portal/Main/do_login';
$route['portal/logout']                                         = 'Portal/Main/do_logout';
$route['portal/teste']                                          = 'Portal/Main/qtdPropostaSimulacaoPorMedico';
$route['portal/edit-user/(:num)']                                = 'Portal/Main/editUser/$1';
$route['portal/salvar-edit/(:any)']                              = 'Portal/Main/salvarEditUser/$1';


$route['cirurgico/edit/(:num)']                                    = 'Cirurgico/Main/edit/$1';

// Rotas do fluxo para cirurgico autorizado
$route['cirurgico/cirurgicoAutorizado/cadastrar']                  = 'Cirurgico/CirurgicoAutorizado/cadastrarInicio';
$route['cirurgico/cirurgicoAutorizado/cadastrar/(:num)']           = 'Cirurgico/CirurgicoAutorizado/cadastrarInicio/$1';
$route['cirurgico/cirurgicoAutorizado/autorizacao/(:num)']         = 'Cirurgico/CirurgicoAutorizado/autorizacao/$1';
$route['cirurgico/cirurgicoAutorizado/cad-autorizacao/(:num)']     = 'Cirurgico/CirurgicoAutorizado/cadastrarAutorizacao/$1';
$route['cirurgico/cirurgicoAutorizado/dados-cirurgia/(:num)']      = 'Cirurgico/CirurgicoAutorizado/dadosCirurgia/$1';
$route['cirurgico/cirurgicoAutorizado/definir-horarios/(:num)']    = 'Cirurgico/CirurgicoAutorizado/definirHorarios/$1';
$route['cirurgico/cirurgicoAutorizado/cad-cirurgia/(:num)'] = 'Cirurgico/CirurgicoAutorizado/cadastrarCirurgia/$1';
$route['cirurgico/cirurgicoAutorizado/dados-horarios/(:num)']      = 'Cirurgico/CirurgicoAutorizado/dadosHorarios/$1';
$route['cirurgico/cirurgicoAutorizado/dados-horarios/(:any)']      = 'Cirurgico/CirurgicoAutorizado/dadosHorariosData/$1';
$route['cirurgico/cirurgicoAutorizado/dados-horarios/sala/(:num)/(:num)'] = 'Cirurgico/CirurgicoAutorizado/cadastroSala/$1/$2';
$route['cirurgico/cirurgicoAutorizado/cad-horarios/(:num)']        = 'Cirurgico/CirurgicoAutorizado/cadastrarHorarios/$1';
$route['cirurgico/cirurgicoAutorizado/confirmacao/(:num)']         = 'Cirurgico/CirurgicoAutorizado/confirmacao/$1';

// Rotas do fluxo para cirurgico não autorizado
$route['cirurgico/cirurgicoNaoAutorizado/cadastrar']               = 'Cirurgico/CirurgicoNaoAutorizado/cadastrarInicio';
$route['cirurgico/cirurgicoNaoAutorizado/cadastrar/(:num)']        = 'Cirurgico/CirurgicoNaoAutorizado/cadastrarInicio/$1';
$route['cirurgico/cirurgicoNaoAutorizado/dados-paciente/(:num)']   = 'Cirurgico/CirurgicoNaoAutorizado/dadosPaciente/$1';
$route['cirurgico/cirurgicoNaoAutorizado/cad-paciente/(:num)']     = 'Cirurgico/CirurgicoNaoAutorizado/cadastrarPaciente/$1';
$route['cirurgico/cirurgicoNaoAutorizado/dados-cirurgia/(:num)']   = 'Cirurgico/CirurgicoNaoAutorizado/dadosCirurgia/$1';
$route['cirurgico/cirurgicoNaoAutorizado/cad-cirurgia/(:num)']     = 'Cirurgico/CirurgicoNaoAutorizado/cadastrarCirurgia/$1';
$route['cirurgico/cirurgicoNaoAutorizado/dados-horarios/(:num)']   = 'Cirurgico/CirurgicoNaoAutorizado/dadosHorarios/$1';
$route['cirurgico/cirurgicoNaoAutorizado/cad-horarios/(:num)']     = 'Cirurgico/CirurgicoNaoAutorizado/cadastrarHorarios/$1';
$route['cirurgico/cirurgicoNaoAutorizado/confirmacao/(:num)']      = 'Cirurgico/CirurgicoNaoAutorizado/confirmacao/$1';


// Rotas do fluxo para o modulo médico

$route['medico']                                                 = 'Medico/Main/index';
$route['medico/index']                                           = 'Medico/Main/index';
$route['medico/agendamentos']                                    = 'Medico/Main/agendamentos';
$route['medico/agenda']                                          = 'Medico/Main/agenda';
$route['medico/login']                                           = 'Medico/Main/do_login';
$route['medico/logout']                                          = 'Medico/Main/do_logout';
$route['medico/edit/(:num)']                                     = 'Medico/Main/edit/$1';
$route['medico/edit-user/(:num)']                                = 'Medico/Main/editUser/$1';
$route['medico/salvar-edit/(:any)']                              = 'Medico/Main/salvarEditUser/$1';


$route['prestador/aprovar-cadastro']                               = 'Webservice/aprovarCadastro';
$route['prestador/solicitar-outorga']                              = 'Webservice/solicitarOutorga';
$route['prestador/solicitar-alteracao']                            = 'Webservice/alterarPrestador';
$route['prestador/aprovar-outorgas']                               = 'Webservice/aprovarOutorgas';
$route['prestador/virar-conta']                                    = 'Webservice/virarConta';
$route['prestador/gerar-lead']                                     = 'Webservice/gerarLead';
$route['prestador/concluir-cadastramento']                         = 'Webservice/concluirCadastramento';
$route['prestador/solicitar-treinamentos-expirados']               = 'Webservice/solicitarTreinamentosExpirados';
$route['prestador/finalizar-treinamentos-expirados']               = 'Webservice/finalizarTreinamentosExpirados';

$route['backoffice/enviar-email-quantidade']                       = 'Webservice/enviarEmailContagemBackOffice';

// $route['prestador/acompanhar-credenciamento/(:any)']               = 'Prestador/Main/acompanhaCredenciamento/$1';
$route['prestador/finalizar-correcoes/(:any)']                     = 'Prestador/Main/finalizarCorrecoes/$1';

$route['prestador/documentos-expirados']                           = 'Webservice/documentosExpirados';
$route['prestador/aprovar-documentos']                             = 'Webservice/aprovarDocumentos';
$route['prestador/solicitar-alteracao-expirados']                            = 'Webservice/corrigirDocumentosExpirados';

$route['prestador/importar-prestador']                            = 'Webservice/importarPrestador';

$route['login/(:any)']                                             = 'Prestador/Prestador/viewLogin/$1';
$route['prestador-login/(:any)']                                   = 'Prestador/Prestador/do_login/$1';

// PORTAl AGENDAMENTO

// TO DO

//ADMIN
$route['adm/sincronizacoes']                                         = 'Admin/Main/sincronizacoes';

$route['adm/adicionar-treino/(:num)']                                = 'Admin/Main/adicionarTreino/$1';
$route['adm/adicionar-treino']                                       = 'Admin/Main/adicionarTreino';
$route['adm/salvar-treino/(:any)']                                   = 'Admin/Main/salvarTreino/$1';
$route['adm/salvar-treino']                                          = 'Admin/Main/salvarTreino';

$route['adm/pagamento']                                              = 'Admin/Main/pagamento';

$route['adm/aluno/visualizar/(:any)']                                = 'Admin/Alunos/verAluno/$1';

$route['adm/adicionar-medidas/(:num)']                               = 'Admin/Main/adicionarMedidas/$1';
$route['adm/salvar-medidas/(:any)']                                  = 'Admin/Main/salvarMedidas/$1';
$route['adm/adicionar-medidas']                                      = 'Admin/Main/adicionarMedidas';
$route['adm/salvar-medidas']                                         = 'Admin/Main/salvarMedidas';

$route['adm']                                                        = 'Admin/Main/index';
$route['adm/edit/(:num)']                                            = 'Admin/Main/edit/$1';
$route['adm/edit-user/(:num)']                                       = 'Admin/Main/editUser/$1';
$route['adm/salvar-edit/(:any)']                                     = 'Admin/Main/salvarEditUser/$1';
$route['adm/index']                                                  = 'Admin/Main/index';
$route['adm/agendamento/pesquisa-geral']                             = 'Admin/Agendamento/PesquisarGeral';
$route['adm/agendamento/index/(:any)']                               = 'Admin/Agendamento/index/$1';
$route['adm/prestador/pesquisa-geral']                               = 'Admin/Prestador/PesquisarGeral';
$route['adm/prestador/index/(:any)']                                 = 'Admin/Prestador/index/$1';
$route['adm/login']                                                  = 'Admin/Main/do_login';
$route['adm/logout']                                                 = 'Admin/Main/do_logout';
$route['adm/edit_env']                                               = 'Admin/Main/editEnvironment';
$route['adm/edit_envform']                                           = 'Admin/Main/editEnvironmentForm';
$route['adm/(.*)']                                                   = 'Admin/$1';

//RESIDENTE
$route['backoffice/salvar-residente']                                = 'BackOffice/cadastroResidente/salvarResidente';
$route['prestador/cadastrar-residente/(:any)']                       = 'Prestador/Main/cadastroResidente/$1';

//BACKOFFICE

$route['backoffice']                                                 = 'BackOffice/Main/index';
$route['backoffice/index']                                           = 'BackOffice/Main/index';
$route['backoffice/edit/(:any)']                                     = 'BackOffice/Main/edit/$1';
$route['backoffice/edit-user/(:num)']                                = 'BackOffice/Main/editUser/$1';
$route['backoffice/salvar-edit/(:any)']                              = 'BackOffice/Main/salvarEditUser/$1';
$route['backoffice/login']                                           = 'BackOffice/Main/do_login';
$route['backoffice/logout']                                          = 'BackOffice/Main/do_logout';
$route['backoffice/esqueci-senha']                                   = 'Home/esqueciSenhaBackOffice';
$route['backoffice/esqueci-senha-email']                             = 'Home/enviarEmailEsqueciSenhaBackOffice';
$route['mostrar-gerar-senha-backoffice/(:any)']                      = 'Home/GerarNovaSenhaBackOffice/$1';
$route['backoffice/senha-gerada/(:any)']                             = 'Home/CriarSenhaBackOffice/$1';
$route['backoffice/aprovar-outorgas/(:any)']                         = 'BackOffice/AprovarOutorga/salvarAprovarOutorgas/$1';
$route['backoffice/(.*)']                                            = 'BackOffice/$1';
$route['backoffice/prestador/index/(:any)']                          = 'BackOffice/Prestador/index/$1';



//UPLOAD IFRAME
//upload?user=user_sales&token=123456&id="id_salesforce"
$route['upload']                                                     = 'Upload/enviarDocIframeSales';
$route['upload/doc-form']                                            = 'Upload/enviarDocIframeSalesForm';

$route['usuario-nova-senha/(:any)']                                  = 'Home/gerarSenhaBackOffice/$1';
$route['mostrar-gerar-senha/(:any)']                                 = 'Home/GerarSenhaAtendente/$1';
$route['cirurgico/senha-gerada/(:any)']                              = 'Home/CriarSenhaAtendente/$1';

$route['atendente-nova-senha/(:any)']                                = 'Home/gerarNovaSenhaAtendente/$1';

$route['webservice/(:any)/(:any)/(:any)']                            = 'Webservice/$1/$2/$3';
$route['background/(:any)/(:any)']                                   = 'Backgroundscript/$1/$2';

$route['prestador/logout']                                              = 'Prestador/Main/do_logout';
$route['prestador/(.*)']                                                = 'Prestador/$1';

// Sincronizacoes
$route['sincronizar/(:any)/(:any)/(:any)']                             = 'Sincronizacoes/$1/$2/$3';
$route['sincronizar-instituicoes']                                     = 'Sincronizacoes/sincronizarInstituicoes';
$route['sincronizar-procedimentos']                                    = 'Sincronizacoes/sincronizarProcedimentos';
$route['sincronizar-convenios']                                        = 'Sincronizacoes/sincronizarConvenios';
$route['sincronizar-planos']                                           = 'Sincronizacoes/sincronizarPlanos';
$route['sincronizar-motivos-cancelamento']                             = 'Sincronizacoes/sincronizarMotivosCancelamento';
$route['sincronizar-atendentes']                                       = 'Sincronizacoes/sincronizarAtendentes';

$route['sincronizar/(:any)/(:any)/(:any)']                             = 'Sincronizacoes/$1/$2/$3';
$route['sincronizar-tipos_documentos']                                 = 'Sincronizacoes/sincronizarTiposDocumentos';
$route['sincronizar-instituicoes']                                     = 'Sincronizacoes/sincronizarInstituicoes';
$route['sincronizar-procedimentos']                                    = 'Sincronizacoes/sincronizarProcedimentos';
$route['sincronizar-tipos_prestadores']                                = 'Sincronizacoes/sincronizarTiposPrestadores';
$route['sincronizar-especialidades']                                   = 'Sincronizacoes/sincronizarEspecialidades';
$route['sincronizar-backoffice']                                       = 'Sincronizacoes/sincronizarUsersBackoffice';
