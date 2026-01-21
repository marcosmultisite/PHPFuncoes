# PHP Utils Helpers

Este pacote contém funções utilitárias em PHP puro, independentes de framework,
criadas para acelerar o desenvolvimento e evitar retrabalho.

## Arquivos e Funções

### ValidadorDocumento.php
- limparDocumento(string): Remove caracteres não numéricos
- validarCPF(string): Valida CPF
- validarCNPJ(string): Valida CNPJ

### StringHelper.php
- slugify(string): Converte texto em slug
- limitarTexto(string, int): Limita tamanho do texto
- randomString(int): Gera string aleatória segura

### ArrayHelper.php
- arrayPluck(array, string): Extrai valores de uma chave
- arrayGroupBy(array, string): Agrupa array por chave

### DateHelper.php
- agora(): Retorna data/hora atual
- diferencaEmDias(string, string): Diferença em dias entre datas

### HttpHelper.php
- get(string): Executa requisição GET simples

## Uso

Inclua os arquivos manualmente ou via autoload e utilize as funções estaticamente.

```
require 'ValidadorDocumento.php';
ValidadorDocumento::validarCPF('12345678909');
```