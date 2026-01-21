<?php
declare(strict_types=1);

/**
 * Funções utilitárias para manipulação de strings.
 */
class StringHelper
{
    public static function slugify(string $texto): string {}
    public static function limitarTexto(string $texto, int $limite): string {}
    public static function randomString(int $tamanho = 16): string {}
}