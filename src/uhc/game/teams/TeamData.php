<?php

namespace uhc\game\teams;

use pocketmine\utils\TextFormat;

enum TeamData: int {

    case RED = 1;
    case DARK_RED = 2;
    case GOLD = 3;
    case YELLOW = 4;
    case GREEN = 5;
    case DARK_GREEN = 6;
    case AQUA = 7;
    case DARK_AQUA = 8;
    case BLUE = 9;
    case DARK_BLUE = 10;
    case PINK = 11;
    case PURPLE = 12;
    case WHITE = 13;
    case GRAY = 14;
    case DARK_GRAY = 15;
    case BLACK = 16;

    public function getName() : string {
        return match($this) {
            self::RED => "Red",
            self::DARK_RED => "Dark Red",
            self::GOLD => "Gold",
            self::YELLOW => "Yellow",
            self::GREEN => "Green",
            self::DARK_GREEN => "Dark Green",
            self::AQUA => "Aqua",
            self::DARK_AQUA => "Dark Aqua",
            self::BLUE => "Blue",
            self::DARK_BLUE => "Dark Blue",
            self::PINK => "Pink",
            self::PURPLE => "Purple",
            self::WHITE => "White",
            self::GRAY => "Gray",
            self::DARK_GRAY => "Dark Gray",
            self::BLACK => "Black",
        };
    }

    public function getColor() : string {
        return match($this) {
            self::RED => TextFormat::RED,
            self::DARK_RED => TextFormat::DARK_RED,
            self::GOLD => TextFormat::GOLD,
            self::YELLOW => TextFormat::YELLOW,
            self::GREEN => TextFormat::GREEN,
            self::DARK_GREEN => TextFormat::DARK_GREEN,
            self::AQUA => TextFormat::AQUA,
            self::DARK_AQUA => TextFormat::DARK_AQUA,
            self::BLUE => TextFormat::BLUE,
            self::DARK_BLUE => TextFormat::DARK_BLUE,
            self::PINK => TextFormat::LIGHT_PURPLE,
            self::PURPLE => TextFormat::DARK_PURPLE,
            self::WHITE => TextFormat::WHITE,
            self::GRAY => TextFormat::GRAY,
            self::DARK_GRAY => TextFormat::DARK_GRAY,
            self::BLACK => TextFormat::BLACK,
        };
    }

    public function getTexture() : string {
        return match($this) {
            self::RED => "blocks/concrete_powder_red.png",
            self::DARK_RED => "blocks/concrete_red.png",
            self::GOLD => "blocks/concrete_yellow.png",
            self::YELLOW => "blocks/concrete_powder_yellow.png",
            self::GREEN => "blocks/concrete_powder_lime.png",
            self::DARK_GREEN => "blocks/concrete_powder_green.png",
            self::AQUA => "blocks/concrete_powder_light_blue.png",
            self::DARK_AQUA => "blocks/concrete_powder_cyan.png",
            self::BLUE => "blocks/concrete_powder_blue.png",
            self::DARK_BLUE => "blocks/concrete_blue.png",
            self::PINK => "blocks/concrete_pink.png",
            self::PURPLE => "blocks/concrete_magenta.png",
            self::WHITE => "blocks/concrete_powder_white.png",
            self::GRAY => "blocks/concrete_powder_silver.png",
            self::DARK_GRAY => "blocks/concrete_powder_gray.png",
            self::BLACK => "blocks/concrete_black.png",
        };
    }
}