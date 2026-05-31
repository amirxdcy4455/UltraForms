<?php

namespace Amirxd\Forms;

use Amirxd\Forms\Core\CustomForm;
use Amirxd\Forms\Core\Form;
use Amirxd\Forms\Core\FormTypes;
use Amirxd\Forms\Core\SimpleForm;
use pocketmine\plugin\PluginBase;
use pocketmine\utils\TextFormat as TF;

class UltraForms extends PluginBase {
    
    public function onEnable(): void {
        $this->getLogger()->info(TF::GREEN . "UltraForms v" . $this->getDescription()->getVersion() . " loaded!");
    }
    
    public function onDisable(): void {
        $this->getLogger()->info(TF::RED . "UltraForms disabled!");
    }

    public static function create(string $type, ?callable $handler = null):?Form{
        return match($type){
            FormTypes::SIMPLE => new SimpleForm($handler),
            FormTypes::CUSTOM => new CustomForm($handler),
            default => null
        };
    }


}