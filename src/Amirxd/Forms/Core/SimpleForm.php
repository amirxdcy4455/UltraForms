<?php

namespace Amirxd\Forms\Core;

class SimpleForm extends Form{

    private string $content = "";

    public function __construct(?callable $callable = null)
    {
        if($callable !== null){
            $this->setCallable($callable);
        }
        $this->formData["type"] = "form";
        $this->formData["title"] = "";
        $this->formData["content"] = $this->content;
        $this->formData["buttons"] = [];
    }

    public function setTitle(string $title):self{
        $this->formData["title"] = $title;
        return $this;
    }

    public function getTitle() : string {
        return $this->formData["title"];
    }

    public function getContent() : string {
        return $this->formData["content"];
    }

    public function setContent(string $content) : self {
        $this->formData["content"] = $content;
        return $this;
    }

    /**
     * @param string $text
     * @param int $imageType
     * @param string $imagePath
     * @param string|null $label
     * @param callable $handler
     */
    public function addButton(string $text, int $imageType = -1, string $imagePath = "", ?string $label = null, ?callable $handler = null) : self {
        $content = ["text" => $text];
        if($imageType !== -1) {
            $content["image"]["type"] = $imageType === 0 ? "path" : "url";
            $content["image"]["data"] = $imagePath;
        }
        
        $position = count($this->formData["buttons"]);
        $this->formData["buttons"][] = $content;
        
        $label = $label ?? $position;
        $this->indexMap[$position] = $label;
        $this->addHandler($label, $handler);
        
        return $this;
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
}