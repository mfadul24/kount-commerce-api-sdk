<?php

declare(strict_types=1);

namespace Kount\Serialization;

use Symfony\Component\Serializer\Normalizer\DenormalizerInterface;

/**
 * Denormalization-only decorator around Symfony's DateTimeNormalizer.
 *
 * Kount's API returns an empty string ("") for optional date fields it has no
 * value for (e.g. Order.creationDateTime on a synchronous risk inquiry) instead
 * of omitting them or sending null. DateTimeNormalizer rejects "" with a
 * NotNormalizableValueException, which aborts deserialization of an otherwise
 * valid response. This decorator maps "" to null for any \DateTime(Immutable)
 * target before delegating, so nullable date properties hydrate as null.
 *
 * It intentionally does NOT implement NormalizerInterface: serialization keeps
 * using the wrapped DateTimeNormalizer unchanged, so outbound requests never
 * emit "" for a date field.
 */
final readonly class EmptyStringToNullDateTimeNormalizer implements DenormalizerInterface
{
    public function __construct(private DenormalizerInterface $inner)
    {
    }

    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        if ('' === $data) {
            return null;
        }

        return $this->inner->denormalize($data, $type, $format, $context);
    }

    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $this->inner->supportsDenormalization($data, $type, $format, $context);
    }

    /**
     * @return array<string, bool|null>
     */
    public function getSupportedTypes(?string $format): array
    {
        return $this->inner->getSupportedTypes($format);
    }
}
