<?php

namespace App\Core;

final class Translator
{
    private const DEFAULT_LOCALE = 'fr';
    private const SUPPORTED_LOCALES = ['fr', 'en'];

    private static string $locale = self::DEFAULT_LOCALE;
    private static array $catalogues = [];

    public static function setLocale(string $locale): void
    {
        self::$locale = in_array($locale, self::SUPPORTED_LOCALES, true)
            ? $locale
            : self::DEFAULT_LOCALE;
    }

    public static function locale(): string
    {
        return self::$locale;
    }

    public static function get(string $key): string
    {
        if (!isset(self::$catalogues[self::$locale])) {
            self::$catalogues[self::$locale] = require dirname(__DIR__) . '/Translation/' . self::$locale . '.php';
        }

        if (!isset(self::$catalogues[self::DEFAULT_LOCALE])) {
            self::$catalogues[self::DEFAULT_LOCALE] = require dirname(__DIR__) . '/Translation/' . self::DEFAULT_LOCALE . '.php';
        }

        return self::$catalogues[self::$locale][$key]
            ?? self::$catalogues[self::DEFAULT_LOCALE][$key]
            ?? $key;
    }
}