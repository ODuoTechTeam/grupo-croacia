# Deploy — Grupo Croácia

**URL de produção:** https://clientes.oduo.com.br/croacia/

## 1) Banco de dados (já feito)

Banco de produção já está populado. As credenciais (host/usuário/senha) ficam em `config/database.php` (fora do repositório — veja `config/database.example.php`).

> Se precisar reimportar do zero: importar o dump SQL local no phpMyAdmin. A senha padrão do usuário admin criado pelo `database/schema.sql` deve ser **trocada imediatamente** após o primeiro login.

## 2) Upload via FTP

Subir o conteúdo desta pasta pra **`/public_html/croacia/`** no servidor:

```
admin/        assets/      config/      database/
includes/     pages/       uploads/
.htaccess     DEPLOY.md    index.php    robots.txt
```

> **Atenção**: o arquivo `config/database.php` está no `.gitignore` e precisa ser criado manualmente no servidor a partir do `config/database.example.php` com as credenciais reais.

`.htaccess` está configurado pra rodar em `/croacia/` (subdiretório).

## 3) Permissões

Pasta `uploads/` precisa ser **gravável** pelo PHP (chmod `755` ou `775`). Subdirs `equipamentos/`, `guindastes/`, `blog/` precisam existir com as mesmas permissões — o repositório já contém as imagens dos sites originais (94 arquivos, ~22MB).

## 4) Primeira verificação

1. https://clientes.oduo.com.br/croacia/ → home com hero, cards de unidades, equipamentos em destaque
2. https://clientes.oduo.com.br/croacia/equipamentos → listagem com filtros
3. https://clientes.oduo.com.br/croacia/guindastes → listagem PK + MD
4. https://clientes.oduo.com.br/croacia/admin/login.php → login admin
5. **Trocar senha admin** em Configurações
6. Testar criar/editar um equipamento (valida permissão de `uploads/`)

## 5) Personalização (opcional)

Editar `config/config.php`:

```php
// WhatsApp (substitua pelos números reais)
define('WHATSAPP_EQ_RAW',     '556536141461');
define('WHATSAPP_GD_RAW',     '556536141461');

// Mensagem padrão dos botões WhatsApp
define('WHATSAPP_MSG', 'Olá, gostaria de mais informações! [Por favor, enviar essa mensagem]');
```

Mapas Google e endereços das duas unidades também ficam neste arquivo.

## 6) URLs amigáveis disponíveis

- `/croacia/` → home
- `/croacia/equipamentos` · `/croacia/equipamentos/concretagem`
- `/croacia/equipamento/betoneira-400-lts`
- `/croacia/guindastes` · `/croacia/guindaste/pk13-501-sld`
- `/croacia/servicos` · `/croacia/sobre` · `/croacia/contato` · `/croacia/trabalhe-conosco`
- `/croacia/blog` · `/croacia/blog/categoria/equipamentos`
- `/croacia/blog/como-escolher-guindaste-articulado`
- `/croacia/admin/` (autenticado)
- `/croacia/sitemap.xml` (dinâmico)

## 7) Stack

- PHP 7.4+ (PDO/MySQL, GD, mbstring)
- MySQL 5.7+ / MariaDB 10.x
- Apache com mod_rewrite, mod_deflate, mod_expires
- Zero composer · zero npm · zero build step

---

## Backup recomendado

- **Banco**: phpMyAdmin → Exportar (mensal)
- **Imagens**: pasta `uploads/` via FTP

## Mover pra outro domínio depois

Se um dia for migrar pra `https://grupocroacia.com.br/` (raiz):

1. Trocar `RewriteBase /croacia/` no `.htaccess` por `RewriteBase /`
2. Trocar `^/croacia/admin` por `^/admin` na linha do `RewriteCond`
3. Trocar `ErrorDocument 404 /croacia/index.php?...` por `ErrorDocument 404 /index.php?...`
4. Atualizar `Sitemap:` em `robots.txt`
