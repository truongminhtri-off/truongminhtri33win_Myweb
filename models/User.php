<?php
class User
{
    public ?string $createdAt = null, $updatedAt = null;
    public ?int $id = null;
    public string $fullname = "", $username = "", $email = "", $passwordHash = "";
    public ?string $phone = null, $address = null, $avatar = null;
    public string $role = "customer";
    public int $status = 1;
}
