<?php

declare(strict_types=1);

namespace Yiisoft\Form\Theme;

use Yiisoft\Form\ValidationRulesEnricherInterface;

use function array_key_exists;

/**
 * @phpstan-type ThemeConfig array{
 *     containerTag?: string|null,
 *     containerAttributes?: array<string, mixed>,
 *     containerClass?: string|string[]|null,
 *     useContainer?: bool|null,
 *     template?: string|null,
 *     templateBegin?: string|null,
 *     templateEnd?: string|null,
 *     shouldSetInputId?: bool|null,
 *     inputAttributes?: array<string, mixed>,
 *     inputClass?: string|string[]|null,
 *     inputContainerTag?: string|null,
 *     inputContainerAttributes?: array<string, mixed>,
 *     inputContainerClass?: string|string[]|null,
 *     labelClass?: string|string[]|null,
 *     labelConfig?: array<string, mixed>,
 *     hintClass?: string|string[]|null,
 *     hintConfig?: array<string, mixed>,
 *     errorClass?: string|string[]|null,
 *     errorConfig?: array<string, mixed>,
 *     usePlaceholder?: bool|null,
 *     validClass?: string|null,
 *     invalidClass?: string|null,
 *     inputValidClass?: string|null,
 *     inputInvalidClass?: string|null,
 *     enrichFromValidationRules?: bool|null,
 *     validationRulesEnricher?: ValidationRulesEnricherInterface|null,
 *     fieldConfigs?: array<string, array<string, mixed>>
 * }
 */
final class ThemeContainer
{
    /**
     * @var array<string, ThemeConfig>
     */
    private static array $configs = [];

    private static ?string $defaultConfig = null;

    /**
     * @var array<string, Theme|null>
     */
    private static array $themes = [];

    /**
     * @param array<string, ThemeConfig> $configs Array of configurations with {@see Theme::__construct()}
     * arguments indexed by name. For example:
     * ```php
     * [
     *     'default' => [
     *         'containerClass' => 'formField',
     *     ],
     *     'bulma' => [
     *         'containerClass' => 'field',
     *         'inputClass' => 'input',
     *         'invalidClass' => 'has-background-danger',
     *         'validClass' => 'has-background-success',
     *         'template' => "{label}<div class=\"control\">\n{input}</div>\n{hint}\n{error}",
     *         'labelClass' => 'label',
     *         'errorClass' => 'has-text-danger is-italic',
     *         'hintClass' => 'help',
     *     ],
     *     'bootstrap5' => [
     *         'containerClass' => 'mb-3',
     *         'invalidClass' => 'is-invalid',
     *         'errorClass' => 'text-danger fst-italic',
     *         'hintClass' => 'form-text',
     *         'inputClass' => 'form-control',
     *         'labelClass' => 'form-label',
     *         'validClass' => 'is-valid',
     *     ],
     * ]
     * ```
     * @param string|null $defaultConfig Configuration name that will be used for create fields by default.
     */
    public static function initialize(array $configs = [], ?string $defaultConfig = null): void
    {
        self::$configs = $configs;
        self::$defaultConfig = $defaultConfig;
        self::$themes = [];
    }

    public static function getTheme(?string $name = null): ?Theme
    {
        $name ??= self::$defaultConfig;
        if ($name === null) {
            return null;
        }

        if (!array_key_exists($name, self::$themes)) {
            self::$themes[$name] = array_key_exists($name, self::$configs)
                ? new Theme(...self::$configs[$name])
                : null;
        }

        return self::$themes[$name];
    }
}
