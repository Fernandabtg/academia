#Usage

Instale o XAMPP (Version: 7.4.23)

Instale o Python (Versão 2.7)

Instale o composer na sua máquina

Depois use o comando na pasta principal do projeto:

$ git checkout developer

e depois:
```
$ php composer install
```


**coloque suas configurações de banco de dados no arquivo application/config/config.php**


> ## Instale.
> 
> 1.   install nodejs. (versão 14.16.1)
> 2.   install grunt-cli.
> 3.   install bower


Depois use na pasta principal do projeto
```
$ npm install
```

e vá para pasta:

```
$ cd assets/vendor
```

depois use

```
$ bower install
```

depois volte para pasta principal do projeto

#Copiar credenciais de email e salesforce para o .environment

##*remember to enable mod_rewrite in you apache server.*

#Database 

Vá para o arquivo .environment e altere o seu banco

database: [nome do banco]
user: root
password:root

use os comandos de doctrine para criar seu banco de dados

```
$ php vendor/bin/doctrine orm:schema-tool:update --dump-sql
```
este primeiro comando irá mostrar o que vai acontecer no seu banco

```
$ php vendor/bin/doctrine orm:schema-tool:update --force
```
este irá executar as ações

se você usa windows:

```
"vendor/bin/doctrine.bat" orm:schema-tool:update --dump-sql
"vendor/bin/doctrine.bat" orm:schema-tool:update --force
```

#IMPORTANTE

Use o comando na root do projeto para não comitar o seu .environment
```
$ git update-index --assume-unchanged .environment
```


#Acesso ao administrador

execute o conteudo do arquivo application/datavase/data.sql dentro do seu PHPMYADMIN e depois vá em
http://localhost/[projeto]/adm


agora você poderá logar com
user: super@admin.com
password: 123




Fragamentar o dialogo
Retirar: "Obrigado, um momento estou consultando seu cadastro..."
Confirmar o beneficiário com o nome da mãe ou cpf.
Após a confirmação de solicitação de autorização: Confirmar telefone e email no final da autorização
Outra cidade só vai aparecer ocm beneficiário em intercâmbio
Pedir padrão de protocolo.
Integração de solicitação de autorização (Integração com SGU)


Se for negado vai pedir pra entrar em contato via 0800 (não é falar que é negado).


Fragmentar texto do boleto


Listar boletos em aberto.

