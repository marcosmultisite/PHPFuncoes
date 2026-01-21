<?php
declare(strict_types=1);

/**
 * Funções utilitárias para validação de documentos brasileiros.
 */
class ValidadorDocumento
{
    public static function limparDocumento(string $valor): string {}
    public static function validarCPF(string $cpf): bool {}
    public static function validarCNPJ(string $cnpj): bool {}
}