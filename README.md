# README #

## Visão Geral da Solução ##
* Este projeto implementa um pipeline completo de processamento de dados utilizando PHP (CLI), com foco em boas práticas de engenharia de software.

* O programa realiza as seguintes etapas:

* 1. Lê um arquivo `input.csv` contendo municípios e suas populações.
* 2. Consulta a API pública do IBGE para obter dados oficiais dos municípios brasileiros.
* 3. Realiza o enriquecimento dos dados (matching entre input e IBGE), incluindo tratamento de erros e inconsistências.
* 4. Gera um arquivo `resultado.csv` estruturado.
* 5. Calcula estatísticas agregadas com base nos dados processados.
* 6. Envia automaticamente essas estatísticas para uma API de correção autenticada via JWT.

---

## Arquitetura e Decisões Técnicas ##

* A solução foi estruturada com separação de responsabilidades, visando legibilidade, manutenibilidade e testabilidade.

### Principais componentes: ###

* CSVService → leitura e escrita de arquivos CSV
* IBGEService → integração com API externa (IBGE)
* Normalizer → padronização de strings (remoção de acentos, case-insensitive)
* Matcher → lógica de matching entre municípios (inclui fuzzy matching)
* StatsService → cálculo das estatísticas
* HttpClient → comunicação com API externa (envio dos resultados)

### Decisões importantes: ###

* Uso de PHP CLI por ser ideal para processamento batch
* Implementação de fuzzy matching com `similar_text` para tolerar erros de digitação
* Indexação prévia dos dados do IBGE para melhor performance
* Tratamento de falhas externas (API IBGE, HTTP errors)

---

## Lógica de Matching  ##

* O matching entre os municípios do input e os dados do IBGE foi projetado para ser resiliente.

### Estratégia: ###

* 1. Normalização (lowercase + remoção de acentos)
* 2. Tentativa de match exato
* 3. Fallback com fuzzy matching (similaridade > 80%)

### Exemplos tratados: ###

* `Belo Horzionte` → Belo Horizonte
* `Curitba` → Curitiba
* `Santoo Andre` → Santo André

---

## Estrutura do CSV de Saída ##

* O arquivo `resultado.csv` contém:

| Campo           | Descrição                      |
| --------------- | ------------------------------ |
| municipio_input | Nome original do CSV           |
| populacao_input | População informada            |
| municipio_ibge  | Nome oficial                   |
| uf              | Estado                         |
| regiao          | Região                         |
| id_ibge         | Código IBGE                    |
| status          | OK / NAO_ENCONTRADO / ERRO_API |

---

## Estatísticas Calculadas ##

* Após o processamento:

* Total de municípios
* Total com sucesso (OK)
* Total não encontrados
* Total com erro de API
* Soma da população válida
* Média de população por região

* As médias são calculadas apenas com registros válidos.

---

## Autenticação e Envio ##

* A autenticação é feita via Supabase utilizando JWT.

* O sistema:

* 1. Recebe um `ACCESS_TOKEN`
* 2. Envia as estatísticas para a API de correção
* 3. Exibe o score retornado

---

## Como Executar ##

* php index.php

* Pré-requisitos:

* PHP 7.4+
* Extensão cURL habilitada
