<?php

namespace uhc\game\scenarios\list;

use pocketmine\item\enchantment\EnchantmentInstance;
use pocketmine\item\enchantment\VanillaEnchantments;
use pocketmine\item\VanillaItems;
use uhc\game\scenarios\Scenario;
use uhc\game\scenarios\ScenarioId;
use uhc\listeners\custom\UPlayerDeathEvent;

class BookceptionScenario extends Scenario {

    public function getId() : ScenarioId {
        return ScenarioId::BOOKCEPTION;
    }

    public function getName() : string {
        return "Bookception";
    }

    public function getDescription() : string {
        return "Bookception";
    }

    public function onUPlayerDeath(UPlayerDeathEvent $event) : void {
        $enchantments = VanillaEnchantments::getAll();
        $enchantment = $enchantments[array_rand($enchantments)];
        $level = rand(1, $enchantment->getMaxLevel());
        $book = VanillaItems::BOOK()->addEnchantment(new EnchantmentInstance($enchantment, $level));
        $event->setDrops([...$event->getDrops(), $book]);
    }
}