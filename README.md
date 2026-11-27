# Caçador de Ofertas — base para Render

Esta versão é uma base segura para testar o envio de mensagens ao grupo Telegram.
**Ela ainda NÃO pesquisa preços nem publica ofertas automaticamente.** A integração
com uma fonte confiável de ofertas e a rotina de monitoramento serão etapas seguintes.

## Segurança
- Nunca coloque o token do Telegram no código, ZIP ou GitHub.
- Crie um repositório GitHub **privado**.
- Cadastre `TELEGRAM_BOT_TOKEN`, `TELEGRAM_CHAT_ID` e `ADMIN_SECRET` em
  Render > serviço > Environment.
- Use uma senha longa e exclusiva em `ADMIN_SECRET`.
- Não compartilhe o token nem a senha administrativa.

## Deploy no Render
1. Crie um repositório privado no GitHub e envie todos os arquivos desta pasta.
2. No Render, escolha New > Web Service e conecte somente esse repositório.
3. Selecione Runtime: Docker.
4. Crie as três variáveis de ambiente indicadas acima.
5. Faça o deploy.

## Teste
- Abra `https://SEU-SERVICO.onrender.com/health` no navegador. Deve responder `ok: true`.
- Para testar o envio, faça uma requisição POST para `/test` com o cabeçalho
  `X-Admin-Secret: SUA_SENHA_ADMIN`. Não coloque a senha na URL.
- O grupo precisa ter o bot adicionado e permissão para enviar mensagens.

## Próxima etapa
Conectar uma fonte legítima de ofertas/preços e criar a rotina de consulta e publicação.
Não serão inventados preços, links, estoque ou frete.
