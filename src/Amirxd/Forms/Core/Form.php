<?php

namespace Amirxd\Forms\Core;

use Override;
use pocketmine\form\Form as PMForm;
use pocketmine\player\Player;

abstract class Form implements PMForm {

    protected array $formData = [];

    /** @var callable|null */
    private mixed $callable = null;

    /** @var array<mixed,callable> */
    private array $handlers = [];

    protected array $indexMap = [];


    /**
     * @param mixed $buttonIndex 
     * @param callable $handler 
     */
    public function addHandler(mixed $buttonIndex, ?callable $handler = null): void {

        $this->handlers[$buttonIndex] = $handler;
    }

    /**
     * @param callable $callable 
     */
    public function setCallable(callable $callable): void {
        $this->callable = $callable;
    }

   

    public function getHandler(mixed $index = null): mixed {
        if ($index !== null) {
            return $this->handlers[$index] ?? null;
        }
        return null;
    }

    public function getCallable(): ?callable {
        return $this->callable;
    }

    #[Override]
    public function handleResponse(Player $player, mixed $data): void {
        if ($data === null) return;

        $this->validateAndConvert($data);

        if (isset($this->handlers[$data]) and $this->handlers[$data] !== null) {
            $this->handlers[$data]($player);
        }

        if ($this->callable !== null) {
            ($this->callable)($player, $data);
        }
    }

    protected function validateAndConvert(mixed &$data): void {
        if ($data !== null) {
            if (!is_int($data)) {
                throw new \InvalidArgumentException("Expected integer response, got " . gettype($data));
            }

            $count = count($this->formData["buttons"] ?? []);

            if ($data >= $count || $data < 0) {
                throw new \OutOfRangeException("Button $data does not exist");
            }

            $data = $this->indexMap[$data] ?? $data;
        }
    }

    #[Override]
    public function jsonSerialize(): mixed {
        return $this->formData;
    }
}