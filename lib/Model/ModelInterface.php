<?php
/**
 * Realtime Register api client for php - api version 2.18.1.
 *
 * Generated from the api's OpenAPI document; a change made here is lost when it is generated again.
 */

namespace RealtimeRegister\Model;

/**
 * What every model of this client is: its properties by name, how each is read and written.
 * Its methods are what the client's (de)serializer reads a model through; a caller reads and
 * writes a model through its getters and setters.
 */
interface ModelInterface
{
    /**
     * The original name of the model.
     *
     * @return string
     *
     * @internal
     */
    public function getModelName(): string;

    /**
     * Array of property to type mappings. Used for (de)serialization
     *
     * @return array<string,string>
     *
     * @internal
     */
    public static function openAPITypes(): array;

    /**
     * Array of property to format mappings. Used for (de)serialization
     *
     * @return array<string,string|null>
     *
     * @internal
     */
    public static function openAPIFormats(): array;

    /**
     * Array of attributes where the key is the local name,
     * and the value is the original name
     *
     * @return array<string,string>
     *
     * @internal
     */
    public static function attributeMap(): array;

    /**
     * Array of attributes to setter functions (for deserialization of responses)
     *
     * @return array<string,string>
     *
     * @internal
     */
    public static function setters(): array;

    /**
     * Array of attributes to getter functions (for serialization of requests)
     *
     * @return array<string,string>
     *
     * @internal
     */
    public static function getters(): array;

    /**
     * Checks if a property is nullable
     *
     * @param string $property
     * @return bool
     *
     * @internal
     */
    public static function isNullable(string $property): bool;

    /**
     * Checks if a nullable property is set to null.
     *
     * @param string $property
     * @return bool
     *
     * @internal
     */
    public function isNullableSetToNull(string $property): bool;
}
