INSERT INTO `modules`(`id`, `owner_id`, `name`, `controller`, `class`, `version`, `fontAwesomeClass`, `date_created`, `date_updated`, `status`, `adminUrl`, `sequence`)
VALUES
    (NULL, NULL, 'Página inicial', 'Main',  null,               '1.0', 'zmdi zmdi-home',     '2015-12-29 00:00:00', '2015-12-29 00:00:00', '1', 'index', '0')
    ,(NULL, NULL, 'Usuários (ADMIN)', 'User', '\\Entities\\User',  '1.0', 'zmdi zmdi-accounts', '2015-12-29 00:00:00', '2015-12-29 00:00:00','1', 'user', '1')
    ,(NULL, NULL, 'Alunos', 'Alunos', '\\Entities\\Alunos', '1.0', 'zmdi zmdi-accounts', '2015-12-29 00:00:00', '2015-12-29 00:00:00', '1', 'alunos', '2')
     ,(NULL, NULL, 'Exercicios', 'Exercicios', '\\Entities\\Exercicios', '1.0', 'fa-solid fa-dumbbell', '2015-12-29 00:00:00', '2015-12-29 00:00:00', '1', 'exercicios', '3')
     ,(NULL, NULL, 'Treinos', 'Treino', '\\Entities\\Treino', '1.0', 'fa-solid fa-dumbbell', '2015-12-29 00:00:00', '2015-12-29 00:00:00', '1', 'treino', '4')
     ,(NULL, NULL, 'Biblioteca de Treinos', 'Biblioteca', '\\Entities\\Biblioteca', '1.0', 'fa-solid fa-dumbbell', '2015-12-29 00:00:00', '2015-12-29 00:00:00', '1', 'biblioteca', '5')
     ,(NULL, NULL, 'Avisos', 'Avisos', '\\Entities\\Avisos', '1.0', 'fa-solid fa-triangle-exclamation', '2015-12-29 00:00:00', '2015-12-29 00:00:00', '1', 'avisos', '6')
      ,(NULL, NULL, 'Produtos', 'Produtos', '\\Entities\\Produtos', '1.0', 'fa-solid fa-jar', '2015-12-29 00:00:00', '2015-12-29 00:00:00', '1', 'produtos', '7')
     ;

INSERT INTO `admin_users` (`id`, `owner_id`, `password`, `name`, `email`, `picture`, `bio`, `date_created`, `date_updated`, `sistemas`, `status`)
VALUES
	(1, NULL, '$2y$12$3waToxgqt5gNOl/1LVzEP.fepRqLC84WovsgH2pC98r0q7Qj4h2mu', 'Administrador', 'super@admin.com', NULL, 'Administrador Do Sistema', '2016-06-06 04:23:41', '2016-06-06 04:23:41', false, 1)
;

INSERT INTO `user_module_access` (`user_id`,`module_id`)
VALUES
	(1, 1)
     ,(1, 2)
     ,(1, 3)
     ;
