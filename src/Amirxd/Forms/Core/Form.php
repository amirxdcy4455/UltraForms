<?php

namespace Amirxd\Forms\Core;

use Override;
use pocketmine\form\Form as PMForm;
use pocketmine\player\Player;

abstract class Form implements PMForm {

    protected array $formData = [];

    /** @var callable|null */
    private mixed $callable = null;

    /** @var array<int,callable> */
    private array $handlers = [];


    /**
     * @param int $buttonIndex 
     * @param callable $handler 
     */
    public function addHandler(int $buttonIndex, callable $handler): void {
        $this->handlers[$buttonIndex] = $handler;
    }

    /**
     * @param callable $callable 
     */
    public function setCallable(callable $callable): void {
        $this->callable = $callable;
    }

   

    public function getHandler(?int $index = null): mixed {
        if ($index !== null) {
            return $this->handlers[$index] ?? null;
        }
        return $this->handlers;
    }

    public function getCallable(): ?callable {
        return $this->callable;
    }

    #[Override]
    public function handleResponse(Player $player, mixed $data): void {
        if ($data === null) return;

        if (isset($this->handlers[$data])) {
            $this->handlers[$data]($player);
        }

        if ($this->callable !== null) {
            ($this->callable)($player, $data);
        }
    }

    #[Override]
    public function jsonSerialize(): mixed {
        return $this->formData;
    }
}