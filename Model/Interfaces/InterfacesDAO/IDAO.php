<?php

namespace Model\Interfaces\InterfacesDAO;

interface IDAO
{
    /**
     * Creates a new object in the database.
     *
     * @param object $object The object to be created.
     * @return void
     */
    public function create(object $object): void;

    /**
     * Reads an object from the database by its ID.
     *
     * @param int $id The ID of the object.
     * @return ?object The object if found, null otherwise.
     */
    public function read(int $id): ?object;

    /**
     * Updates an existing object in the database.
     *
     * @param object $object The object to be updated.
     * @return void
     */
    public function update(object $object): void;

    /**
     * Deletes an object from the database by its ID.
     *
     * @param int $id The ID of the object to be deleted.
     * @return void
     */
    public function delete(int $id): void;

    /**
     * Retrieves all objects from the database.
     *
     * @return array An array of objects.
     */
    public function getAll(): array;
}