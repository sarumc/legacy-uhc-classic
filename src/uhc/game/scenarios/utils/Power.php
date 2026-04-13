<?php

namespace uhc\game\scenarios\utils;

use pocketmine\entity\effect\EffectInstance;
use pocketmine\entity\effect\VanillaEffects;
use uhc\UPlayer;

enum Power: int {

    case STRENGTH = 0;
    case RESISTANCE = 1;
    case JUMP_BOOST = 2;
    case SPEED = 3;
    case DOUBLE_LIFE = 4;

    public static function newRandomInstance(): self {
        $cases = self::cases();
        return $cases[array_rand(self::cases())];
    }

    public function getName(): string {
        return match($this) {
            self::STRENGTH => "Force",
            self::RESISTANCE => "Résistance",
            self::JUMP_BOOST => "Saut Boosté",
            self::SPEED => "Vitesse",
            self::DOUBLE_LIFE => "Double Vie",
        };
    }

    public function getDescription(): string {
        return match($this) {
            self::STRENGTH => "Vous avez un effet de Force I permanent.",
            self::RESISTANCE => "Vous avez un effet de Résistance I permanent.",
            self::JUMP_BOOST => "Vous avez un effet de Jump Boost III permanent.",
            self::SPEED => "Vous avez un effet de Vitesse I permanent.",
            self::DOUBLE_LIFE => "Vous avez 20 coeurs permanents.",
        };
    }

    public function apply(UPlayer $player): void {
        match($this) {
            self::STRENGTH => $player->getEffects()->add(new EffectInstance(VanillaEffects::STRENGTH(), 99999999, 0, false)),
            self::RESISTANCE => $player->getEffects()->add(new EffectInstance(VanillaEffects::RESISTANCE(), 99999999, 0, false)),
            self::JUMP_BOOST => $player->getEffects()->add(new EffectInstance(VanillaEffects::JUMP_BOOST(), 99999999, 2, false)),
            self::SPEED => $player->getEffects()->add(new EffectInstance(VanillaEffects::SPEED(), 99999999, 0, false)),
            self::DOUBLE_LIFE => $player->setMaxHealth(40),
        };
    }
}