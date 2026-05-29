<?php

namespace Amirxd\Forms;

use pocketmine\plugin\PluginBase;
use pocketmine\utils\SingletonTrait;
use pocketmine\utils\TextFormat;

class UltraForms extends PluginBase {
    use SingletonTrait {
        make as private;
        reset as private;
        setInstance as private;
    }
    
    public function onEnable(): void {
        self::setInstance($this);
        $this->getLogger()->info(TextFormat::GREEN . "UltraForms v" . $this->getDescription()->getVersion() . " loaded!");
    }
    
    public function onDisable(): void {
        $this->getLogger()->info(TextFormat::RED . "UltraForms disabled!");
        self::reset();
    }
}