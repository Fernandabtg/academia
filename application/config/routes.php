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

// PORTAL


$route['aluno']                                                 = 'Aluno/Main/index';
$route['aluno/index']                                           = 'Aluno/Main/index';
$route['aluno/login']                                           = 'Aluno/Main/do_login';
$route['aluno/logout']                                          = 'Aluno/Main/do_logout';

$route['aluno/treino']                                          = 'Aluno/Main/verTreino';
$route['aluno/treino/(:any)']                                   = 'Aluno/Main/verTreino/$1';
$route['aluno/medidas/(:any)']                                  = 'Aluno/Main/verMedidas/$1';
$route['aluno/registrar-presenca/(:any)']                       = 'Aluno/Main/registrarPresenca/$1';
$route['aluno/produtos/(:any)']                                 = 'Aluno/Main/verProdutos/$1';
$route['aluno/alphacoins/(:any)']                               = 'Aluno/Main/verPontos/$1';

$route['portal']                                                = 'Portal/Main/index';
$route['portal/index']                                          = 'Portal/Main/index';
$route['portal/esqueci-senha']                                  = 'Home/esqueciSenha';
$route['portal/esqueci-senha-email']                            = 'Home/enviarEmailEsqueciSenha';
$route['portal/login']                                          = 'Portal/Main/do_login';
$route['portal/logout']                                         = 'Portal/Main/do_logout';
$route['portal/teste']                                          = 'Portal/Main/qtdPropostaSimulacaoPorMedico';
$route['portal/edit-user/(:num)']                                = 'Portal/Main/editUser/$1';
$route['portal/salvar-edit/(:any)']                              = 'Portal/Main/salvarEditUser/$1';


$route['login/(:any)']                                             = 'Prestador/Prestador/viewLogin/$1';

// PORTAl AGENDAMENTO

// TO DO

//ADMIN
$route['adm/sincronizacoes']                                         = 'Admin/Main/sincronizacoes';

$route['adm/treino/add']                                             = 'Admin/Main/adicionarTreino';
$route['adm/treino/editar/(:num)']                                   = 'Admin/Main/editarTreino/$1';
$route['adm/adicionar-treino/(:num)']                                = 'Admin/Main/adicionarTreino/$1';
$route['adm/adicionar-treino']                                       = 'Admin/Main/adicionarTreino';
$route['adm/salvar-treino/(:any)']                                   = 'Admin/Main/salvarTreino/$1';
$route['adm/salvar-treino']                                          = 'Admin/Main/salvarTreino';
$route['adm/salvar-edit-treino/(:any)']                              = 'Admin/Main/salvarEditTreino/$1';

$route['adm/desativar-treino/(:any)']                                = 'Admin/Main/desativarTreino/$1';

$route['adm/buscar-exercicios']                                      = 'Admin/Main/buscarExercicios';

$route['adm/salvar-treino-biblioteca']                               = 'Admin/Main/salvarTreinoBiblioteca';
$route['adm/salvar-edit-treino-biblioteca/(:any)']                   = 'Admin/Main/salvarEditTreinoBiblioteca/$1';

$route['adm/pagamento']                                              = 'Admin/Main/pagamento';
$route['adm/pontos']                                                 = 'Admin/Main/pontos';
$route['adm/instagram-pontos/(:any)']                                = 'Admin/Main/instagramPontos/$1';

$route['adm/aluno/visualizar/(:any)']                                = 'Admin/Alunos/verAluno/$1';

$route['adm/adicionar-medidas/(:num)']                               = 'Admin/Main/adicionarMedidas/$1';
$route['adm/salvar-medidas/(:any)']                                  = 'Admin/Main/salvarMedidas/$1';
$route['adm/adicionar-medidas']                                      = 'Admin/Main/adicionarMedidas';
$route['adm/salvar-medidas']                                         = 'Admin/Main/salvarMedidas';

$route['adm/produtos/editar/(:num)']                                 = 'Admin/Produtos/editar/$1';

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


//UPLOAD IFRAME
//upload?user=user_sales&token=123456&id="id_salesforce"
$route['upload']                                                     = 'Upload/enviarDocIframeSales';
$route['upload/doc-form']                                            = 'Upload/enviarDocIframeSalesForm';

$route['usuario-nova-senha/(:any)']                                  = 'Home/gerarSenhaBackOffice/$1';
$route['mostrar-gerar-senha/(:any)']                                 = 'Home/GerarSenhaAtendente/$1';

$route['webservice/(:any)/(:any)/(:any)']                            = 'Webservice/$1/$2/$3';
$route['background/(:any)/(:any)']                                   = 'Backgroundscript/$1/$2';

