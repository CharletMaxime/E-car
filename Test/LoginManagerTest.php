<?php

namespace Test;

require_once('../Model/Interfaces/InterfacesEntities/CanBeArray.php');
require_once('../Model/DAO/LoginDAO.php');
require_once('../Model/Manager/LoginManager.php');
require_once('../Model/Entities/Logins.php');
require_once('../Model/Connexion/Connexion.php');

use PHPUnit\Framework\MockObject\Exception;
use PHPUnit\Framework\TestCase;
use Model\DAO\LoginDAO;
use Model\Manager\LoginManager;
use Model\Entities\Logins;
use Model\Connexion\Connexion;
use Model\Interfaces\InterfacesDAO\ILoginDAO;

class LoginManagerTest extends TestCase
{
    private LoginManager $loginManager;
    private $loginDAOMock;

    /**
     * @throws Exception
     */
    protected function setUp(): void
    {
        $this -> loginDAOMock = $this -> createMock(ILoginDAO::class);
        $this -> loginManager = new LoginManager($this -> loginDAOMock);
    }

    public function testAuthenticate(): void
    {
        $username = 'testuser';
        $password = 'password123';
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
        $loginInfo = new Logins(1, $username, $hashedPassword);
        $loginInfo -> setIDUser(42);

        $this -> loginDAOMock -> expects($this -> once())
            -> method('getByUsername')
            -> with($username)
            -> willReturn($loginInfo);

        $result = $this -> loginManager -> authenticate($password, $username);

        $this -> assertInstanceOf(Logins::class, $result);
        $this -> assertEquals(1, $result -> getIDLogin());
        $this -> assertEquals($username, $result -> getUsername());
        $this -> assertEquals(42, $result -> getIDUser());
    }

    public function testAuthenticateWithInvalidCredentials(): void
    {
        $username = 'testuser';
        $password = 'wrongpassword';

        $this -> loginDAOMock -> expects($this -> once())
            -> method('getByUsername')
            -> with($username)
            -> willReturn(null);

        $result = $this -> loginManager -> authenticate($password, $username);

        $this -> assertNull($result);
    }

    public function testCreate(): void
    {
        $username = 'newuser';
        $password = 'newpassword';
        $hashedPassword = Connexion ::hashPassword($password);
        $login = new Logins(null, $username, $hashedPassword);

        $this -> loginDAOMock -> expects($this -> once())
            -> method('existsByUsername')
            -> with($username)
            -> willReturn(false);

        $this -> loginDAOMock -> expects($this -> once())
            -> method('create')
            -> with($login);

        $this -> loginManager -> create($login);
    }

    public function testCreateWithExistingUsername(): void
    {
        $username = 'existinguser';
        $password = 'password';
        $hashedPassword = Connexion ::hashPassword($password);
        $login = new Logins(null, $username, $hashedPassword);

        $this -> loginDAOMock -> expects($this -> once())
            -> method('existsByUsername')
            -> with($username)
            -> willReturn(true);

        $this -> expectException(\Exception::class);
        $this -> expectExceptionMessage('Username already exists');

        $this -> loginManager -> create($login);
    }

    public function testDelete(): void
    {
        $id = 1;

        $this -> loginDAOMock -> expects($this -> once())
            -> method('delete')
            -> with($id);

        $this -> loginManager -> delete($id);
    }

    public function testUpdate(): void
    {
        $idLogin = 1;
        $username = 'testuser';
        $params = [
            'username' => $username,
            'password' => 'newpassword'
        ];

        $existingLogin = new Logins($idLogin, $username, 'oldhash');

        $this -> loginDAOMock -> expects($this -> once())
            -> method('getByUsername')
            -> with($username)
            -> willReturn($existingLogin);

        $this -> loginDAOMock -> expects($this -> once())
            -> method('update')
            -> with($this -> isInstanceOf(Logins::class));

        $this -> loginManager -> update($params);
    }

    public function testGetByIdLogin(): void
    {
        $idLogin = 1;
        $expectedLogin = new Logins($idLogin, 'testuser', 'hashedpassword');

        $this -> loginDAOMock -> expects($this -> once())
            -> method('read')
            -> with($idLogin)
            -> willReturn($expectedLogin);

        $result = $this -> loginManager -> getByIdLogin($idLogin);

        $this -> assertSame($expectedLogin, $result);
    }

    public function testGetByIDUser(): void
    {
        $idUser = 42;
        $expectedLogin = new Logins(1, 'testuser', 'hashedpassword');
        $expectedLogin -> setIDUser($idUser);

        $this -> loginDAOMock -> expects($this -> once())
            -> method('getByIDUser')
            -> with($idUser)
            -> willReturn($expectedLogin);

        $result = $this -> loginManager -> getByIDUser($idUser);

        $this -> assertSame($expectedLogin, $result);
    }

    public function testGetAll(): void
    {
        $expectedLogins = [
            new Logins(1, 'user1', 'hash1'),
            new Logins(2, 'user2', 'hash2')
        ];

        $this -> loginDAOMock -> expects($this -> once())
            -> method('getAll')
            -> willReturn($expectedLogins);

        $result = $this -> loginManager -> getAll();

        $this -> assertSame($expectedLogins, $result);
    }

    public function testToArray(): void
    {
        $login1 = new Logins(1, 'user1', 'hash1');
        $login2 = new Logins(2, 'user2', 'hash2');
        $logins = [$login1, $login2];

        $expectedArray = [
            $login1 -> toArray(),
            $login2 -> toArray()
        ];

        $result = $this -> loginManager -> toArray($logins);

        $this -> assertEquals($expectedArray, $result);
    }
}