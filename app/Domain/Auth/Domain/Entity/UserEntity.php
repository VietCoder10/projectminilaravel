<?php

namespace App\Domain\Auth\Domain\Entity;

use App\Models\User;
/**
 * @package App\Domain\Auth\Domain\Entity;
 */

class UserEntity{
    private User $user;
    public function __construct(User $user){
        $this->setUser(user: $user);
    }
    public function getUser(){
        return $this->user;
    }
    public function setUser(User $user){
        $this->user = $user;
    }
}