<?php

namespace Model\DAO;

use Model\Entities\Admin;
use Model\Enum\UserGrade;
use Model\Interfaces\InterfacesDAO\IAdminDAO;
use Model\Interfaces\InterfacesDAO\IDAO;
use PDO;

/**
 * Class AdminDAO
 *
 * Data Access Object for Admin entities.
 *
 * @package Model\DAO
 * @author Mathis DeSousa
 */

class AdminDAO implements IDAO, IAdminDAO
{
    private PDO $db;
    private UserDAO $userDAO;

    /**
     * AdminDAO constructor.
     *
     * @param PDO $db The PDO database connection.
     */
    public function __construct(PDO $db)
    {
        $this->db      = $db;
        $this->userDAO = new UserDAO($db);
    }




    // Methods from IDAO

    /**
     * Creates a new admin in the database.
     *
     * @param Admin $admin The admin to be created.
     * @return void
     */
    public function create(object $admin): void
    {
        if (! ( $admin instanceof Admin ))
        {
            throw new \InvalidArgumentException('Expected Admin instance.');
        }
        $admin->setGrade(UserGrade::ADMIN);
        $this->userDAO->create($admin);
    }

    /**
     * Reads an admin from the database by its ID.
     *
     * @param int $id The ID of the admin.
     * @return ?Admin The admin if found, null otherwise.
     */
    public function read(int $id): ?object
    {
        $user = $this->userDAO->read($id);
        if ($user instanceof Admin)
        {
            return $user;
        }
        return null;
    }

    /**
     * Updates an existing admin in the database.
     *
     * @param Admin $admin The admin to be updated.
     * @return void
     */
    public function update(object $admin): void
    {
        if (! ( $admin instanceof Admin ))
        {
            throw new \InvalidArgumentException('Expected Admin instance.');
        }
        $this->userDAO->update($admin);
    }

    /**
     * Deletes an admin from the database by its ID.
     *
     * @param int $id The ID of the admin to be deleted.
     * @return void
     */
    public function delete(int $id): void
    {
        $user = $this->userDAO->read($id);
        if ($user instanceof Admin)
        {
            $this->userDAO->delete($id);
        }
    }

    /**
     * Retrieves all admins from the database.
     *
     * @return array An array of Admin objects.
     */
    public function getAll(): array
    {
        $users  = $this->userDAO->getAll();
        $admins = [];

        foreach ( $users as $user )
        {
            if ($user instanceof Admin)
            {
                $admins[] = $user;
            }
        }

        return $admins;
    }

}
