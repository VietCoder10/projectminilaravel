<?php
namespace App\Domain\Auth\Domain\Entity\ValueObjects;

use stdClass;

class OrderStatus{
    public const OPEN = 'open';
    public const PAID = 'paid';
    public const CANCELLED = 'cancelled';
    public string $value;

    private function __construct(string $value){
        if(!in_array($value,self::all(),true)){
            throw new \InvalidArgumentException("Trạng thái không hợp lệ: $value");
        }
        $this->value = $value;
    }
    public static function open(){
        return new self(self::OPEN);
    }
    public static function paid(){
        return new self(self::PAID);
    }
    public static function cancelled(){
        return new self(self::CANCELLED);
    }
    public function value(){
        return $this->value;
    }
    public function __toString(): string { return $this->value; }   
    public static function fromString(string $value): self {
        return new self($value);
    } 
    public function isOpen(){
        return $this->value == self::OPEN;
    }
    public function isPaid(){
        return $this->value == self::PAID;
    }
    public function isCancelled(){
        return $this->value ==self::CANCELLED;
    }
    public static function all(){
        return [self::OPEN, self::PAID, self::CANCELLED];
    }
}