<?php

namespace Amirxd\Forms\Core;

use Override;
use pocketmine\player\Player;

class CustomForm extends Form {

    public function __construct(?callable $callable = null) {
        if($callable !== null) {
            $this->setCallable($callable);
        }
        $this->formData["type"] = "custom_form";
        $this->formData["title"] = "";
        $this->formData["content"] = [];
    }

    public function setTitle(string $title): self {
        $this->formData["title"] = $title;
        return $this;
    }

    public function getTitle(): string {
        return $this->formData["title"];
    }

    public function addLabel(string $text, ?string $label = null, ?callable $handler = null): self {
        $this->addContent(["type" => "label", "text" => $text]);
        $index = count($this->indexMap);
        $key = $label ?? $index;
        $this->indexMap[] = $key;
        $this->addHandler($key, $handler);
        return $this;
    }

    public function addToggle(string $text, ?bool $default = null, ?string $label = null, ?callable $handler = null): self {
        $content = ["type" => "toggle", "text" => $text];
        if($default !== null) {
            $content["default"] = $default;
        }
        $this->addContent($content);
        $index = count($this->indexMap);
        $key = $label ?? $index;
        $this->indexMap[] = $key;
        $this->addHandler($key, $handler);
        return $this;
    }

    public function addSlider(string $text, int $min, int $max, int $step = 1, ?int $default = null, ?string $label = null, ?callable $handler = null): self {
        $content = ["type" => "slider", "text" => $text, "min" => $min, "max" => $max];
        if($step > 1) {
            $content["step"] = $step;
        }
        if($default !== null) {
            $content["default"] = $default;
        }
        $this->addContent($content);
        $index = count($this->indexMap);
        $key = $label ?? $index;
        $this->indexMap[] = $key;
        $this->addHandler($key, $handler);
        return $this;
    }

    public function addStepSlider(string $text, array $steps, ?int $defaultIndex = null, ?string $label = null, ?callable $handler = null): self {
        $content = ["type" => "step_slider", "text" => $text, "steps" => $steps];
        if($defaultIndex !== null) {
            $content["default"] = $defaultIndex;
        }
        $this->addContent($content);
        $index = count($this->indexMap);
        $key = $label ?? $index;
        $this->indexMap[] = $key;
        $this->addHandler($key, $handler);
        return $this;
    }

    public function addDropdown(string $text, array $options, ?int $default = null, ?string $label = null, ?callable $handler = null): self {
        $content = ["type" => "dropdown", "text" => $text, "options" => $options];
        if($default !== null) {
            $content["default"] = $default;
        }
        $this->addContent($content);
        $index = count($this->indexMap);
        $key = $label ?? $index;
        $this->indexMap[] = $key;
        $this->addHandler($key, $handler);
        return $this;
    }

    public function addInput(string $text, string $placeholder = "", ?string $default = null, ?string $label = null, ?callable $handler = null): self {
        $content = ["type" => "input", "text" => $text, "placeholder" => $placeholder];
        if($default !== null) {
            $content["default"] = $default;
        }
        $this->addContent($content);
        $index = count($this->indexMap);
        $key = $label ?? $index;
        $this->indexMap[] = $key;
        $this->addHandler($key, $handler);
        return $this;
    }

    private function addContent(array $content): self {
        $this->formData["content"][] = $content;
        return $this;
    }

    #[Override]
    public function handleResponse(Player $player, mixed $data): void {
        if ($data === null) return;

        $this->validateAndConvert($data);

        if (is_array($data)) {
            foreach ($data as $key => $value) {
                $handler = $this->getHandler($key);
                if ($handler !== null) {
                    $handler($player, $value);
                }
            }
        }

        $callable = $this->getCallable();
        if ($callable !== null) {
            $callable($player, $data);
        }
    }

    protected function validateAndConvert(mixed &$data): void {
        if ($data === null) return;
        
        if (!is_array($data)) {
            throw new \InvalidArgumentException("Expected an array response");
        }
        
        if (count($data) !== count($this->formData["content"])) {
            throw new \InvalidArgumentException("Response size mismatch");
        }
        
        $result = [];
        foreach ($data as $i => $v) {
            $key = $this->indexMap[$i] ?? $i;
            $result[$key] = $v;
        }
        $data = $result;
    }
}