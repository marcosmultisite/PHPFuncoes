<?php

namespace App\Services;

use Illuminate\Http\Request;

/**
 * Class ValidadorCNPJ
 *
 * Responsável por validar e consultar dados de CNPJ
 * utilizando APIs públicas (open.cnpja.com e brasilapi.com.br)
 *
 * @package App\Services
 */
class ValidadorCNPJ
{
    /**
     * Consulta dados de um CNPJ na Receita Federal via APIs públicas.
     *
     * Fluxo:
     * 1. Valida formato do CNPJ
     * 2. Consulta API open.cnpja.com
     * 3. Caso falhe, utiliza a API backup brasilapi.com.br
     *
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function consultarCNPJ(Request $request)
    {
        $cnpj = preg_replace('/\D/', '', $request->cnpj);

        // Validação básica do CNPJ
        if (empty($cnpj) || strlen($cnpj) !== 14) {
            return response()->json([
                'error' => "CNPJ inválido ou inexistente: {$request->cnpj}"
            ], 422);
        }

        /**
         * ============================
         * 1ª API - open.cnpja.com
         * ============================
         */
        $url = "https://open.cnpja.com/office/{$cnpj}";
        $resposta = $this->curlGet($url);

        if ($resposta && isset($resposta->company)) {
            return response()->json($this->mapearOpenCNPJA($resposta));
        }

        /**
         * ============================
         * 2ª API (Backup) - brasilapi
         * ============================
         */
        $url = "https://brasilapi.com.br/api/cnpj/v1/{$cnpj}";
        $resposta = $this->curlGet($url, true);

        if (!$resposta || isset($resposta['type'])) {
            return response()->json([
                'error' => "CNPJ inválido ou não encontrado: {$cnpj}"
            ], 404);
        }

        return response()->json($this->mapearBrasilAPI($resposta));
    }

    /**
     * Executa uma requisição GET via cURL
     *
     * @param string $url
     * @param bool $array Retorna array associativo (true) ou objeto (false)
     * @return mixed|null
     */
    private function curlGet(string $url, bool $array = false)
    {
        $ch = curl_init($url);

        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_CUSTOMREQUEST => 'GET',
            CURLOPT_TIMEOUT => 15,
            CURLOPT_HTTPHEADER => [
                'Accept: application/json'
            ],
            CURLOPT_USERAGENT => 'Mozilla/5.0'
        ]);

        $response = curl_exec($ch);
        curl_close($ch);

        if (!$response) {
            return null;
        }

        return json_decode($response, $array);
    }

    /**
     * Mapeia retorno da API open.cnpja.com
     *
     * @param object $resposta
     * @return array
     */
    private function mapearOpenCNPJA(object $resposta): array
    {
        $codMunIbge = $resposta->address->municipality ?? '';

        return [
            'NOME FANTASIA'              => strtoupper($resposta->alias ?? ''),
            'RAZAO SOCIAL'               => strtoupper($resposta->company->name ?? ''),
            'CNPJ'                       => $resposta->taxId ?? '',
            'STATUS'                     => strtoupper($resposta->status->text ?? ''),
            'CNAE PRINCIPAL DESCRICAO'    => strtoupper($resposta->mainActivity->text ?? ''),
            'CNAE PRINCIPAL CODIGO'       => $resposta->mainActivity->id ?? '',
            'CEP'                        => $resposta->address->zip ?? '',
            'DATA ABERTURA'              => $resposta->statusDate ?? '',
            'DDD'                        => $resposta->phones[0]->area ?? '',
            'TELEFONE'                   => $resposta->phones[0]->number ?? '',
            'EMAIL'                      => $resposta->emails[0]->address ?? '',
            'TIPO LOGRADOURO'            => '',
            'LOGRADOURO'                 => strtoupper($resposta->address->street ?? ''),
            'NUMERO'                     => $resposta->address->number ?? '',
            'COMPLEMENTO'                => '',
            'BAIRRO'                     => strtoupper($resposta->address->district ?? ''),
            'MUNICIPIO'                  => strtoupper($resposta->address->city ?? ''),
            'UF'                         => strtoupper($resposta->address->state ?? ''),
            'CODMUN_IBGE'                => substr($codMunIbge, -5),
        ];
    }

    /**
     * Mapeia retorno da API brasilapi.com.br
     *
     * @param array $resposta
     * @return array
     */
    private function mapearBrasilAPI(array $resposta): array
    {
        return [
            'NOME FANTASIA'              => $resposta['nome_fantasia'] ?? '',
            'RAZAO SOCIAL'               => $resposta['razao_social'] ?? '',
            'CNPJ'                       => $resposta['cnpj'] ?? '',
            'STATUS'                     => $resposta['descricao_situacao_cadastral'] ?? '',
            'CNAE PRINCIPAL DESCRICAO'    => $resposta['cnae_fiscal_descricao'] ?? '',
            'CNAE PRINCIPAL CODIGO'       => $resposta['cnae_fiscal'] ?? '',
            'CEP'                        => $resposta['cep'] ?? '',
            'DATA ABERTURA'              => $resposta['data_situacao_cadastral'] ?? '',
            'DDD'                        => '',
            'TELEFONE'                   => $resposta['ddd_telefone_1'] ?? '',
            'EMAIL'                      => $resposta['email'] ?? '',
            'TIPO LOGRADOURO'            => $resposta['descricao_tipo_de_logradouro'] ?? '',
            'LOGRADOURO'                 => $resposta['logradouro'] ?? '',
            'NUMERO'                     => $resposta['numero'] ?? '',
            'COMPLEMENTO'                => $resposta['complemento'] ?? '',
            'BAIRRO'                     => $resposta['bairro'] ?? '',
            'MUNICIPIO'                  => $resposta['municipio'] ?? '',
            'UF'                         => $resposta['uf'] ?? '',
            'CODMUN_IBGE'                => substr($resposta['codigo_municipio_ibge'] ?? '', -5),
        ];
    }
}
