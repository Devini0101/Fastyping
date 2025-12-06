**Data:** 04/12/
**Etapa do Projeto:** 2 - refatoração da arquitetura, segurança e boas práticas de banco de
dados (PHP/MySQLi)
**Ferramenta de IA utilizada:** Gemini
**Objetivo da Consulta:**
Estávamos com dificuldade para entender o acesso ao banco de dados, e implementar a
transação do banco de dados, para garantir que a remoção de usuários seja feita com total
segurança e integridade, otimizar a query de busca para lidar com padrão vazios, e gerar
um ícone de edição sem a necessidade de arquivos externos. Precisávamos de uma
estratégia robusta para lidar com todos esses pontos da melhor maneira
**Prompts Utilizados:**

1. "Como devo apresentar um FK no Model? devo fazer um join em outro Model?"
2. "como ajustar essa query para não contar com os dados caso venham nulos?"
    [Query de search]
3. "como seria um if verificando se não tem nada na query string ou seja quando entrar
    na página para que faça uma query geral e mostrar todas as guildas disponíveis?"
4. "Whats wrong with this query on my Guild Model? Can I use 2 updates in one
    query?" [Query de removeUser com 2 UPDATES]
5. "i wanna use a pencil icon on my code, but dont want to download a png, how do i
    use a base 64 or something similiar to it"
**Resumo da Resposta da IA:** A IA descobriu que o nosso código não aceitava duas
atualizações no banco de dados (UPDATE) de uma vez. A solução foi usar Transações de
Banco de Dados. Isso é uma regra de segurança que faz com que a operação de remoção
de usuário da guilda, se uma parte da operação falhar, o banco desfaz a outra
automaticamente, garantindo que a informação esteja sempre correta. A IA também ajudou
a simplificar a busca (search), mostrando como checar se o ID ou nome estavam vazios
no PHP antes de enviar a busca para o banco. Por último, conseguimos um código de ícone
de lápis em formato de texto, que podemos usar no HTML sem precisar de arquivos de
imagem baixados


**Análise e Aplicação:** Esta interação resultou em melhorias cruciais na estrutura do projeto,
priorizando as boas práticas de banco de dados. A implementação de Transações na
função removeUser do GuildModel foi essencial; ela garantiu que a remoção de um
usuário da guilda seja feita com total segurança, mantendo a contagem de membros correta
e a integridade de todas as tabelas. A solução de busca também foi simplificada, evitando
que o código SQL ficasse complicado ao lidar com parâmetros vazios. Por fim, o uso de
ícones em SVG melhorou a estética das Views sem adicionar dependências de arquivos
**Referência no Código:**
● **app/Models/Guild.php** : Refatoração da função removeUser() para usar
transações com begin_transaction e commit
● **app/Models/Guild.php** : Otimização da função search() para lidar com
parâmetros de busca nulos
● **app/Views/guild/index.php e outras Views** : Implementação do ícone de lápis