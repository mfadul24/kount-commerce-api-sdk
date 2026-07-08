<?php

declare(strict_types=1);

namespace Kount\Serialization;

use Symfony\Component\PropertyInfo\Extractor\PhpStanExtractor;
use Symfony\Component\PropertyInfo\Extractor\ReflectionExtractor;
use Symfony\Component\PropertyInfo\PropertyInfoExtractor;
use Symfony\Component\Serializer\Encoder\JsonEncoder;
use Symfony\Component\Serializer\Mapping\Factory\ClassMetadataFactory;
use Symfony\Component\Serializer\Mapping\Loader\AttributeLoader;
use Symfony\Component\Serializer\NameConverter\MetadataAwareNameConverter;
use Symfony\Component\Serializer\Normalizer\AbstractObjectNormalizer;
use Symfony\Component\Serializer\Normalizer\ArrayDenormalizer;
use Symfony\Component\Serializer\Normalizer\BackedEnumNormalizer;
use Symfony\Component\Serializer\Normalizer\DateTimeNormalizer;
use Symfony\Component\Serializer\Normalizer\ObjectNormalizer;
use Symfony\Component\Serializer\Serializer;
use Symfony\Component\Serializer\SerializerInterface;

/**
 * Builds the one Symfony Serializer instance used for all model
 * (de)serialization. Collection item types (array<T>) are resolved from the
 * models' @var docblocks; null properties are omitted when serializing.
 */
final class SerializerFactory
{
    private static ?SerializerInterface $serializer = null;

    public static function create(): SerializerInterface
    {
        if (self::$serializer instanceof SerializerInterface) {
            return self::$serializer;
        }

        $classMetadataFactory = new ClassMetadataFactory(new AttributeLoader());
        $propertyTypeExtractor = new PropertyInfoExtractor(
            typeExtractors: [new PhpStanExtractor(), new ReflectionExtractor()],
        );

        $objectNormalizer = new ObjectNormalizer(
            classMetadataFactory: $classMetadataFactory,
            nameConverter: new MetadataAwareNameConverter($classMetadataFactory),
            propertyTypeExtractor: $propertyTypeExtractor,
            defaultContext: [
                AbstractObjectNormalizer::SKIP_NULL_VALUES => true,
            ],
        );

        $dateTimeNormalizer = new DateTimeNormalizer([
            DateTimeNormalizer::FORMAT_KEY => \DateTimeInterface::RFC3339,
        ]);

        return self::$serializer = new Serializer(
            [
                new BackedEnumNormalizer(),
                // Ordered before DateTimeNormalizer so it intercepts denormalization
                // of date targets and maps Kount's "" to null; serialization still
                // falls through to $dateTimeNormalizer (which is a NormalizerInterface).
                new EmptyStringToNullDateTimeNormalizer($dateTimeNormalizer),
                $dateTimeNormalizer,
                new ArrayDenormalizer(),
                $objectNormalizer,
            ],
            [new JsonEncoder()],
        );
    }
}
