<?php

namespace App\Domain\Auth\Domain\Entity;

class AuthEntity {
    private string $accessToken;
    private string $refreshToken;
    private int $expiresIn;
    private string $tokenType;
    private string $message;

    public function __construct(
        string $accessToken = '',
        string $refreshToken = '',
        int $expiresIn = 0,
        string $tokenType = 'bearer',
        string $message = ''
    ){
        $this->accessToken = $accessToken;
        $this->refreshToken = $refreshToken;
        $this->expiresIn = $expiresIn;
        $this->tokenType = $tokenType;
        $this->message = $message;
    }

    // Access Token
    public function getAccessToken(): string {
        return $this->accessToken;
    }
    public function setAccessToken(string $token){
        $this->accessToken = $token;
    }

    // Refresh Token
    public function getRefreshToken(): string {
        return $this->refreshToken;
    }
    public function setRefreshToken(string $token){
        $this->refreshToken = $token;
    }

    // Expires
    public function getExpiresIn(): int {
        return $this->expiresIn;
    }
    public function setExpiresIn(int $seconds){
        $this->expiresIn = $seconds;
    }

    // Token Type
    public function getTokenType(): string {
        return $this->tokenType;
    }
    public function setTokenType(string $type){
        $this->tokenType = $type;
    }

    // Message
    public function getMessage(): string {
        return $this->message;
    }
    public function setMessage(string $message){
        $this->message = $message;
    }

}
