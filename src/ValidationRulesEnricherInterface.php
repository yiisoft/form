<?php

declare(strict_types=1);

namespace Yiisoft\Form;

use Yiisoft\Form\Field\Base\BaseField;

/**
 * @phpstan-type Enrichment array{
 *     inputAttributes?: array<string, mixed>,
 *     containerAttributes?: array<string, mixed>,
 *     ...<string, mixed>
 * }
 */
interface ValidationRulesEnricherInterface
{
    /**
     * @return Enrichment|null
     */
    public function process(BaseField $field, mixed $rules): ?array;
}
