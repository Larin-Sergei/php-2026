
<?php

class User
{
    public int $id;
    public string $login;
    public string $password;

    public function __construct(
        string $login,
        string $password,
        int $id = 0
    ) {
        $this->id = $id;
        $this->login = $login;
        $this->password = $password;
    }
}
