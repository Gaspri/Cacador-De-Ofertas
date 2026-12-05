# Caçador de Ofertas 🔎

Projeto em PHP que acompanha preços de produtos no Google Shopping e envia ofertas encontradas para um grupo do Telegram. A busca é feita pela SerpApi, e o monitoramento automático é executado pelo GitHub Actions.

## Como funciona

O projeto possui duas partes principais:

- **Monitor de ofertas (monitor.php):** consulta o Google Shopping pela SerpApi, verifica os preços e aplica os filtros definidos para cada produto.
- **Envio para o Telegram (src/telegram.php):** envia as mensagens usando a API oficial de bots do Telegram.

Atualmente, o monitor acompanha estes produtos:

| Produto | Busca utilizada | Preço máximo |
|---|---|---:|
| Fita LED RGB 5050 | Kit de fita LED RGB 5050 | R$ 30,00 |
| Prateleira preta 120 cm | Prateleira preta de 120 cm | R$ 55,00 |

Quando encontra um item dentro do limite de preço, o sistema verifica algumas informações do anúncio e envia uma mensagem com título, preço, loja e link da oferta. Para prateleiras, também avisa quando a medida de 120 cm não aparece no título, para que seja conferida no anúncio.

O sistema registra os identificadores das ofertas enviadas em `sent_ids.json`, evitando o reenvio do mesmo anúncio nas próximas execuções.

> Os preços e a disponibilidade são obtidos nos resultados retornados pela SerpApi/Google Shopping e podem mudar. Confira o anúncio, o frete e a entrega antes de comprar.

## Tecnologias utilizadas

- PHP 8
- cURL
- SerpApi (Google Shopping)
- Telegram Bot API
- GitHub Actions
- Docker (para executar o serviço web de teste)

## Execução automática

O arquivo `.github/workflows/ofertas.yml` configura o GitHub Actions para executar o monitoramento diariamente, às 12:00 UTC (09:00 no horário de Brasília), e também permite iniciar a busca manualmente pela aba **Actions** do repositório.

Após a execução, o workflow salva no repositório as alterações de `sent_ids.json`, mantendo o histórico dos anúncios já enviados.

## Configuração

No GitHub, acesse **Settings → Secrets and variables → Actions** e cadastre os seguintes secrets:

| Secret | Descrição |
|---|---|
| `TELEGRAM_BOT_TOKEN` | Token do bot criado no Telegram |
| `TELEGRAM_CHAT_ID` | ID do grupo que receberá as ofertas |
| `SERPAPI_KEY` | Chave de acesso da SerpApi |

O bot precisa estar adicionado ao grupo e ter permissão para enviar mensagens.

**Importante:** não coloque tokens, chaves ou senhas diretamente nos arquivos do projeto. Utilize os Secrets do GitHub e mantenha seus dados de acesso privados.

## Serviço web de teste (opcional)

O projeto também possui uma pequena aplicação PHP em `public/index.php`, que pode ser executada com Docker.

Ela disponibiliza:

- `GET /health`: verifica se o serviço está ativo.
- `GET /test`: exibe um formulário para testar o envio de mensagem.
- `POST /test`: valida a senha administrativa e envia uma mensagem de teste ao grupo.

Para esse serviço, configure as variáveis de ambiente `TELEGRAM_BOT_TOKEN`, `TELEGRAM_CHAT_ID` e `ADMIN_SECRET`. O Dockerfile prepara o PHP com a extensão cURL e inicia o servidor na porta definida pela variável `PORT` (por padrão, 10000).

Essa aplicação web é separada do monitoramento agendado pelo GitHub Actions.

## Estrutura do projeto

```text
.
├── .github/
│   └── workflows/
│       └── ofertas.yml     # Agendamento da busca automática
├── public/
│   └── index.php           # Rotas de saúde e teste do Telegram
├── src/
│   └── telegram.php        # Função de envio de mensagens
├── .env.example            # Exemplo de variáveis de ambiente
├── Dockerfile              # Configuração do serviço web
├── monitor.php             # Busca e filtragem de ofertas
└── sent_ids.json           # Registro de ofertas já enviadas
```

## Objetivo

O Caçador de Ofertas foi criado para praticar integração entre PHP e APIs externas, automação de tarefas, uso de variáveis de ambiente e envio de notificações pelo Telegram.
