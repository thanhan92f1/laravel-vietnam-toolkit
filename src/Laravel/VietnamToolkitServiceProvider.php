<?php

declare(strict_types=1);

namespace VietnamToolkit\Laravel;

use Illuminate\Contracts\Validation\Factory as ValidationFactory;
use Illuminate\Support\ServiceProvider;
use Illuminate\Validation\Validator;
use Illuminate\View\Compilers\BladeCompiler;
use VietnamToolkit\CitizenId\CitizenId;
use VietnamToolkit\Phone\PhoneNumber;
use VietnamToolkit\TaxCode\TaxCode;

final class VietnamToolkitServiceProvider extends ServiceProvider
{
    /** String rule name => translation key. */
    private const RULES = [
        'vn_tax_code' => 'vietnam-toolkit::validation.tax_code',
        'vn_citizen_id' => 'vietnam-toolkit::validation.citizen_id',
        'vn_phone' => 'vietnam-toolkit::validation.phone',
    ];

    public function boot(): void
    {
        $langPath = dirname(__DIR__, 2) . '/lang';
        $this->loadTranslationsFrom($langPath, 'vietnam-toolkit');

        if ($this->app->runningInConsole()) {
            $this->publishes([$langPath => lang_path('vendor/vietnam-toolkit')], 'vietnam-toolkit-lang');
        }

        $this->callAfterResolving('validator', function (ValidationFactory $factory): void {
            $this->registerRules($factory);
        });

        $this->callAfterResolving('blade.compiler', function (BladeCompiler $blade): void {
            $this->registerBladeDirectives($blade);
        });
    }

    private function registerRules(ValidationFactory $factory): void
    {
        $factory->extend(
            'vn_tax_code',
            /** @param list<string> $parameters */
            static fn (string $attribute, mixed $value, array $parameters): bool => is_string($value)
                && TaxCode::isValid($value, !in_array('no_personal_id', $parameters, true)),
            self::RULES['vn_tax_code'],
        );

        $factory->extend(
            'vn_citizen_id',
            static fn (string $attribute, mixed $value): bool => is_string($value) && CitizenId::isValid($value),
            self::RULES['vn_citizen_id'],
        );

        $factory->extend(
            'vn_phone',
            /** @param list<string> $parameters */
            static fn (string $attribute, mixed $value, array $parameters): bool => is_string($value)
                && PhoneNumber::isValid($value, !in_array('no_legacy', $parameters, true)),
            self::RULES['vn_phone'],
        );

        // The fallback message given to extend() is used verbatim, so translate
        // it here, at validation time, in the then-current locale. Messages
        // defined by the application under validation.vn_* take precedence.
        foreach (array_keys(self::RULES) as $rule) {
            $factory->replacer(
                $rule,
                /** @param list<string> $parameters */
                static function (
                    string $message,
                    string $attribute,
                    string $ruleName,
                    array $parameters,
                    Validator $validator,
                ): string {
                    if (!str_starts_with($message, 'vietnam-toolkit::')) {
                        return $message;
                    }

                    $translated = $validator->getTranslator()->get($message, [
                        'attribute' => $validator->getDisplayableAttribute($attribute),
                    ]);

                    return is_string($translated) ? $translated : $message;
                },
            );
        }
    }

    private function registerBladeDirectives(BladeCompiler $blade): void
    {
        $blade->directive(
            'vndWords',
            static fn (string $expression): string =>
                "<?php echo e(\\VietnamToolkit\\Money\\NumberToWords::vnd({$expression})); ?>",
        );

        $blade->directive(
            'vnd',
            static fn (string $expression): string =>
                "<?php echo e(\\VietnamToolkit\\Money\\Vnd::format({$expression})); ?>",
        );
    }
}
