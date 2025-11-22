# MyGameSuper

Mini aplicação demonstrativa em PHP + MySQL com frontend em HTML/CSS/JavaScript puro. Inclui:
- Página Introdução (carrega texto de arquivo .txt via Fetch API)
- Página Tier List (consome API PHP que retorna JSON de jogos salvos no MySQL e exibe links externos da Wikipédia nos títulos dos jogos clássicos)
- Página Contato (envia formulário via Fetch para inserir no banco)
- Página Criador (informações do autor + ícones com links para LinkedIn, GitHub e Alura)

## Tecnologias
HTML5, CSS3 (flex/grid, responsivo mobile-first), JavaScript (fetch), PHP (PDO), MySQL.

## Estrutura
```
MyGameSuper/
  index.html
  assets/
    css/style.css
    js/app.js, introducao.js, tierlist.js, contato.js
    upload/ (imagens dos jogos)
    conteudo/intro.txt
  backend/
    conexao.php
    api_games.php
    salvar_contato.php
    setup.sql
  pages/
    introducao.html
    tierlist.html
    contato.html
    criador.html
```

## Pré-requisitos
- XAMPP ou WAMP instalado
- PHP >= 7.4
- MySQL ativo

## Instalação
1. Copie a pasta `MyGameSuper` para o diretório `htdocs` (XAMPP) ou `www` (WAMP).
2. Inicie Apache e MySQL.
3. Acesse `http://localhost/phpmyadmin`.
4. Importe o arquivo `backend/setup.sql` (ou cole seu conteúdo) para criar o banco e tabelas.

## Configuração do Banco
- Banco criado: `mygamesuper`
- Tabelas: `tierlist` e `contato`
- Ajuste credenciais em `backend/conexao.php` se necessário:
```php
const DB_HOST = '127.0.0.1';
const DB_NAME = 'mygamesuper';
const DB_USER = 'root';
const DB_PASS = '';
```

## Executando
1. Abra `http://localhost/MyGameSuper/` no navegador.
2. Navegue pelas páginas:
  - Introdução: lê `assets/conteudo/intro.txt` (edite o arquivo para alterar o conteúdo).
  - Tier List: busca jogos via `backend/api_games.php`. Os títulos dos 12 jogos mapeados possuem links externos (Wikipédia) que abrem em nova aba.
  - Contato: envia POST para `backend/salvar_contato.php`.
  - Criador: apresenta resumo do projeto e ícones clicáveis para redes/perfil.

## Inserindo Novos Jogos
1. Adicione a imagem na pasta `assets/upload/` (ex: `eldenring.jpg`).
2. Insira um registro na tabela `tierlist` (phpMyAdmin ou SQL):
```sql
INSERT INTO tierlist (titulo, descricao, imagem) VALUES ('Novo Jogo', 'Breve descrição', 'imagem.jpg');
```
3. Recarregue a página Tier List.

### Associando jogo a um link externo
Os links da Wikipédia ficam em um objeto dentro de `assets/js/tierlist.js` chamado `wikiLinks`. Para adicionar link a um novo jogo:
```javascript
const wikiLinks = {
  'Super Mario World': 'https://en.wikipedia.org/wiki/Super_Mario_World',
  'Novo Jogo': 'https://exemplo.com/novo-jogo'
};
```
Use exatamente o mesmo texto de `titulo` salvo no banco. Caso não haja entrada, o jogo aparece sem link.

## Segurança e Boas Práticas
- Uso de PDO com prepared statements.
- Sanitização simples para saída HTML (escape básico).
- Evite deixar `DB_PASS` vazio em produção; crie um usuário restrito.
- Para maior segurança, remova `Access-Control-Allow-Origin` se não precisar de acesso externo.
- Links externos (Wikipédia e redes sociais) utilizam `target="_blank"` junto de `rel="noopener noreferrer"` para evitar acesso à `window.opener`.

## Personalização
- Edite estilos em `assets/css/style.css`.
- Ajuste texto inicial em `assets/conteudo/intro.txt`.
- Amplie validações em `salvar_contato.php` conforme necessidade.
- Personalize ícones sociais em `pages/criador.html` alterando o `href` ou substituindo o SVG.

## Próximos Passos (Sugestões)
- Paginação ou filtro na Tier List.
- Upload de imagem via formulário.
- Proteção CSRF no contato.
- Autenticação para área administrativa.
- Interface para gerenciar jogos (CRUD) e seus links externos (Wikipédia ou oficiais).
- Upload de imagem com validação de tipo/tamanho e tratamento de erros.
- Painel resumido mostrando número de contatos enviados.

## Licença
Uso livre para estudo e demonstração.
